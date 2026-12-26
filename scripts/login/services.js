/* ultimateXnova: sign-in with Google through the account chooser of the browser (Android, Chrome):
   choose the account, done. No script of Google is loaded; where the browser cannot do it, the link opens as usual. */
(function () {
	'use strict';
	if (window.uxnServices) return; window.uxnServices = true;
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[data-service="google"]');
		if (!a || !window.IdentityCredential || a.dataset.tried || a.href.indexOf('page=oauth') < 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
		e.preventDefault();
		a.dataset.tried = 1; a.classList.add('is-loading');
		var asked = 0;
		fetch('index.php?page=oauth&mode=quick&ajax=1' + (a.href.indexOf('new=1') > 0 ? '&new=1' : ''), { credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (q) {
			asked = Date.now();
			return navigator.credentials.get({ identity: { context: 'signin', mode: 'active', providers: [{ configURL: 'https://accounts.google.com/gsi/fedcm.json', clientId: q.id, nonce: q.nonce, params: { nonce: q.nonce } }] } });
		}).then(function (c) {
			if (!c || !c.token) throw 0;
			var f = document.createElement('form'), i = document.createElement('input');
			f.method = 'post'; f.action = 'index.php?page=oauth&mode=quickdone'; i.type = 'hidden'; i.name = 'token'; i.value = c.token;
			f.appendChild(i); document.body.appendChild(f); f.submit();
		}).catch(function () {
			a.classList.remove('is-loading');
			// refused at once: not possible here. Later: the player closed the chooser, a second tap takes the link
			if (!asked || Date.now() - asked < 1200) location.href = a.href;
		});
	});
})();
