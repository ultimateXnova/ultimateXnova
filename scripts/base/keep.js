/* Short addresses (includes/classes/Route.php): the address bar shows /game/shipyard/fleet, scripts and links go on using game.php?page=shipyard&mode=fleet. */
(function () {
	'use strict';
	var tag = document.querySelector('base[data-nice]'), root = tag ? new URL('.', tag.href).pathname : '/';
	var PUBLIC = ['register', 'news', 'wiki', 'rules', 'disclaimer', 'privacy', 'ban-list', 'battle-hall', 'screens', 'lost-password'];
	function slug(p) { return p.replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase(); }
	function name(s) { return s.replace(/-([a-z0-9])/g, function (m, c) { return c.toUpperCase(); }); }
	function build(u, file, first) {
		var q = new URLSearchParams(first); u.searchParams.forEach(function (v, k) { if (!(k in first)) q.append(k, v); });
		u.pathname = root + file; u.search = q.toString(); return u.href;
	}
	/** the long address of any address of the game */
	window.ngPlain = function (href) {
		var u = new URL(href, document.baseURI); if (!tag || u.origin !== location.origin || u.pathname.indexOf(root) !== 0) return u.href;
		var rest = u.pathname.slice(root.length), m = /^game\/([\w-]+)(?:\/([\w-]+))?\/?$/.exec(rest);
		if (m) return build(u, 'game.php', m[2] ? { page: name(m[1]), mode: m[2] } : { page: name(m[1]) });
		rest = rest.replace(/\/$/, '');
		return PUBLIC.indexOf(rest) < 0 ? u.href : build(u, 'index.php', { page: name(rest) });
	};
	/** the short address, for the address bar */
	window.ngNice = function (href) {
		var u = new URL(window.ngPlain(href)); if (!tag || u.origin !== location.origin) return u.href;
		var file = u.pathname.slice(root.length), q = u.searchParams, page = q.get('page') || '', mode = q.get('mode') || '';
		if (u.pathname.indexOf(root) !== 0 || q.has('ajax') || !/^\w+$/.test(page)) return u.href;
		if (file === 'game.php') { q.delete('page'); var path = 'game/' + slug(page); if (/^[\w-]+$/.test(mode)) { path += '/' + mode; q.delete('mode'); } u.pathname = root + path; }
		else if ((file === 'index.php' || file === '') && (page === 'index' || PUBLIC.indexOf(slug(page)) >= 0)) { q.delete('page'); u.pathname = root + (page === 'index' ? '' : slug(page)); }
		return u.href;
	};
	/** the parameters of the page that is open */
	window.ngQuery = function () { return new URL(window.ngPlain(location.href)).searchParams; };
	if (!tag) return;
	var nice = window.ngNice(location.href); if (nice !== location.href) try { history.replaceState(history.state, '', nice); } catch (e) {}
	// jumps inside the page: with a base address they would leave it
	window.addEventListener('click', function (e) {
		var a = !e.defaultPrevented && e.button === 0 && !e.ctrlKey && !e.metaKey && !e.shiftKey && e.target.closest && e.target.closest('a[href^="#"]'); if (!a || a.target === '_blank') return;
		e.preventDefault(); var h = a.getAttribute('href'); if (h === '#') { window.scrollTo(0, 0); return; }
		if (location.hash === h) { var t = document.getElementById(decodeURIComponent(h.slice(1))); if (t) t.scrollIntoView(); } else location.hash = h;
	});
})();
/* Notifications on this device, for the settings and the offer above the pages. A browser gets them by web push, the iPhone
 * app through Apple: the app answers to "uxn" (state, on, off, widgets, apple) and names the device, see PushService. */
(function () {
	'use strict';
	var phone = /uxnApp-iOS/.test(navigator.userAgent) && window.webkit && window.webkit.messageHandlers && window.webkit.messageHandlers.uxn;
	function post(mode, data) {
		return fetch('game.php?page=push&mode=' + mode, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data || {}) }).then(function (r) { return r.json(); });
	}
	function server() { return fetch('game.php?page=push', { credentials: 'same-origin' }).then(function (x) { return x.json(); }); }
	function no() { return false; }
	var player = document.currentScript.getAttribute('data-player') || '';
	if (phone) {
		/* The widgets on the home screen read with a key of their own: for every other player a new one, none after signing out */
		var widgets = function () {
			var bye = /[?&]bye=1/.test(location.search), store = window.sessionStorage;
			if (bye) { store.removeItem('uxnWidgets'); return phone.postMessage({ do: 'widgets', key: '' }); }
			if (!+player || store.getItem('uxnWidgets') === player) return;
			return phone.postMessage({ do: 'widgets' }).then(function (key) {
				return fetch('game.php?page=widget', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ key: key || '' }) });
			}).then(function (r) { return r.json(); }).then(function (r) {
				return r.key && phone.postMessage({ do: 'widgets', key: r.key }).then(function () { store.setItem('uxnWidgets', player); });
			});
		};
		window.addEventListener('load', function () { try { Promise.resolve(widgets()).catch(no); } catch (e) {} });
		/* "Continue with Apple" opens the sheet of the iPhone; where the game is not set up for it, the link opens as usual */
		document.addEventListener('click', function (e) {
			var a = e.target.closest && e.target.closest('a[href*="page=oauth"][href*="p=apple"]');
			if (!a || a.dataset.web || /mode=unlink/.test(a.href)) return;
			e.preventDefault();
			if (a.classList.contains('is-loading')) return;
			a.classList.add('is-loading');
			var q = new URLSearchParams(a.href.split('?')[1]), form = { page: 'oauth', mode: 'app', ajax: 1 };
			if (q.get('mode') === 'link') { form.to = 'link'; form.k = q.get('k'); } else if (q.get('new')) form['new'] = 1;
			fetch('index.php?' + new URLSearchParams(form), { credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (r) {
				if (!r.nonce) { a.dataset.web = 1; location.href = a.href; return; }
				return phone.postMessage({ do: 'apple', nonce: r.nonce }).then(function (got) {
					a.classList.remove('is-loading');
					if (!got || !got.token) return;
					var f = document.createElement('form');
					f.method = 'post'; f.action = 'index.php?page=oauth&mode=appdone';
					['token', 'code', 'name'].forEach(function (n) { var i = document.createElement('input'); i.type = 'hidden'; i.name = n; i.value = got[n] || ''; f.appendChild(i); });
					document.body.appendChild(f); f.submit();
				});
			}).catch(function () { a.classList.remove('is-loading'); });
		}, true);
		var ask = function (what) { return phone.postMessage({ do: what }); };
		var device = function (s) { return s && s.on && s.token ? { endpoint: 'apns:' + s.way + ':' + s.token } : null; };
		window.ngPush = {
			app: true, supported: true, post: post,
			blocked: function () { return ask('state').then(function (s) { return s.permission === 'denied'; }).catch(no); },
			sub: function () { return ask('state').then(device); },
			possible: function () { return Promise.all([ask('state'), server()]).then(function (a) { return a[1].ok && a[1].ios && !a[0].on && a[0].permission !== 'denied'; }).catch(no); },
			on: function () {
				return server().then(function (k) {
					if (!k.ok || !k.ios) return 'server';
					return ask('on').then(function (s) {
						if (s.permission === 'denied') return 'denied';
						return device(s) ? post('subscribe', device(s)).then(function (r) { return r.ok ? 'on' : ask('off').then(function () { return 'server'; }); }) : 'server';
					});
				}).catch(function () { return 'server'; });
			},
			off: function () { return this.sub().then(function (d) { return ask('off').then(function () { return d && post('unsubscribe', d); }); }); }
		};
		// Apple changes the name of a device now and then, and another player may have signed in: tell the game once per visit
		window.addEventListener('load', function () {
			var inside = /^\/(?:game\/|game\.php)/.test(location.pathname);
			try { if (!inside) return sessionStorage.removeItem('uxnDevice'); if (sessionStorage.getItem('uxnDevice')) return; } catch (e) { return; }
			window.ngPush.sub().then(function (d) { return d && post('subscribe', d); }).then(function () { sessionStorage.setItem('uxnDevice', '1'); }).catch(function () {});
		});
		return;
	}
	/* Android: a tap on a widget without a player opens the game with #widgets=<number of the app>. The number waits until somebody
	 * is signed in; after a yes the key goes to the app, which only takes it together with this number. */
	(function () {
		var store = window.sessionStorage, m = /^#widgets=([a-f0-9]{32})$/.exec(location.hash);
		if (m) { store.setItem('uxnLink', m[1]); history.replaceState(history.state, '', location.href.split('#')[0]); }
		var state = store.getItem('uxnLink');
		if (!state || !+player) return;
		var page = function (data) { return fetch('game.php?page=widget', data ? { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) } : { credentials: 'same-origin' }).then(function (r) { return r.json(); }); };
		document.addEventListener('DOMContentLoaded', function () {
			page().then(function (t) {
				var at = document.querySelector('.content-wrapper'), box = document.createElement('section'); if (!at || !t.title) return;
				box.className = 'ng-moment';
				box.innerHTML = '<i class="bi bi-phone ng-moment-ico" aria-hidden="true"></i><div class="ng-moment-text"><strong></strong><span></span></div><div class="ng-moment-acts"><button type="button" class="ng-moment-yes"></button><button type="button" class="ng-moment-no"></button></div>';
				[['strong', t.title], ['span', t.text], ['.ng-moment-yes', t.yes], ['.ng-moment-no', t.no]].forEach(function (p) { box.querySelector(p[0]).textContent = p[1]; });
				var end = function () { store.removeItem('uxnLink'); box.remove(); };
				box.querySelector('.ng-moment-no').addEventListener('click', end);
				box.querySelector('.ng-moment-yes').addEventListener('click', function (e) {
					var b = e.currentTarget; b.disabled = true;
					page({ app: 'android' }).then(function (r) {
						if (!r.key) { b.disabled = false; return; }
						end(); location.href = 'intent://link?state=' + state + '&key=' + r.key + '#Intent;scheme=uxn;package=de.ultimatexnova.game;end';
					}).catch(function () { b.disabled = false; });
				});
				at.prepend(box); box.scrollIntoView({ block: 'nearest' });
			}).catch(no);
		});
	})();
	function reg() { return window.ngWorker().then(function () { return navigator.serviceWorker.ready; }); }
	window.ngPush = {
		app: false, supported: 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window, reg: reg, post: post,
		blocked: function () { return Promise.resolve(this.supported && Notification.permission === 'denied'); },
		sub: function () { return reg().then(function (r) { return r.pushManager.getSubscription(); }); },
		/* could be switched on here and is not yet */
		possible: function () {
			if (!this.supported || Notification.permission === 'denied') return Promise.resolve(false);
			return this.sub().then(function (s) { return !s; }).catch(no);
		},
		/* 'on', 'denied' or 'server' */
		on: function () {
			return Notification.requestPermission().then(function (p) {
				if (p !== 'granted') return 'denied';
				return server().then(function (k) {
					if (!k.ok) return 'server';
					var s = k.key.replace(/-/g, '+').replace(/_/g, '/'); while (s.length % 4) s += '=';
					return reg().then(function (r) { return r.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: Uint8Array.from(atob(s), function (c) { return c.charCodeAt(0); }) }); })
						.then(function (sub) { return post('subscribe', sub.toJSON()); }).then(function (res) { return res.ok ? 'on' : 'server'; });
				});
			}).catch(function () { return 'server'; });
		},
		off: function () { return this.sub().then(function (s) { return s && s.unsubscribe().then(function () { return post('unsubscribe', { endpoint: s.endpoint }); }); }); }
	};
})();
/* Files of the game stay on the device (sw.js). data-v is the version of the files: a new one renews the store. */
(function () {
	'use strict';
	if (!('serviceWorker' in navigator)) return;
	var v = document.currentScript.getAttribute('data-v') || '0', app = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
	var sent = {};
	window.ngWorker = function () { return navigator.serviceWorker.register('/sw.js?v=' + encodeURIComponent(v)); };
	function keep() {
		if (navigator.connection && navigator.connection.saveData) return;
		navigator.serviceWorker.ready.then(function (reg) {
			var urls = performance.getEntriesByType('resource').map(function (r) { return r.name; }).filter(function (u) { return u.indexOf(location.origin) === 0 && !sent[u] && (sent[u] = 1); });
			if (urls.length && reg.active) reg.active.postMessage({ type: 'keep', urls: urls });
		});
	}
	window.addEventListener('load', function () {
		window.ngWorker().then(function () { setTimeout(keep, 4000); setTimeout(keep, 20000); }).catch(function () {});
		if (app && navigator.storage && navigator.storage.persist) navigator.storage.persist().catch(function () {});
	});
})();
