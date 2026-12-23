// Setup: the steps are swapped in place so that the 3D background keeps running. Without JavaScript the pages load normally.
(function () {
	var busy = false;

	function load(url, body, push) {
		if (busy) return;
		busy = true;
		var box = document.getElementById('setup');
		box.classList.add('is-busy');
		fetch(url, body ? { method: 'POST', body: body } : {}).then(function (r) {
			return r.text().then(function (html) { return { html: html, url: r.url }; });
		}).then(function (r) {
			var page = new DOMParser().parseFromString(r.html, 'text/html'), next = page.getElementById('setup');
			if (!next) { document.open(); document.write(r.html); document.close(); return; } // an error page
			box.replaceWith(next);
			document.title = page.title;
			document.documentElement.lang = page.documentElement.lang;
			document.documentElement.dir = page.documentElement.dir;
			if (push) history.pushState(null, '', r.url);
			window.scrollTo(0, 0);
			var first = next.querySelector('.su-error') ? null : next.querySelector('input');
			if (first && matchMedia('(hover: hover)').matches) first.focus();
		}).catch(function () { box.classList.remove('is-busy'); }).then(function () { busy = false; });
	}

	document.addEventListener('click', function (e) {
		var eye = e.target.closest('[data-eye]');
		if (eye) {
			var input = eye.parentNode.querySelector('input'), hidden = input.type === 'password';
			input.type = hidden ? 'text' : 'password';
			eye.classList.toggle('is-on', hidden);
			return;
		}
		var a = e.target.closest('#setup a');
		if (!a || a.target || a.hasAttribute('data-leave') || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
		e.preventDefault();
		load(a.href, null, true);
	});
	document.addEventListener('submit', function (e) {
		var form = e.target.closest('#setup form');
		if (!form) return;
		e.preventDefault();
		var button = form.querySelector('[type=submit]');
		button.textContent = document.getElementById('setup').dataset.busy;
		load(form.action, new FormData(form), true);
	});
	window.addEventListener('popstate', function () { load(location.href, null, false); });
})();
