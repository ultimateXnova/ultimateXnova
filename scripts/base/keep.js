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
/* Files of the game stay on the device (sw.js). data-v is the version of the files: a new one renews the store. */
(function () {
	'use strict';
	if (!('serviceWorker' in navigator)) return;
	var v = document.currentScript.getAttribute('data-v') || '0', app = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
	var sent = {};
	window.ngWorker = function () { return navigator.serviceWorker.register('/sw.js?v=' + encodeURIComponent(v)); };
	/* Notifications on this device, for the settings and the offer above the pages */
	window.ngPush = {
		supported: 'PushManager' in window && 'Notification' in window,
		reg: function () { return window.ngWorker().then(function () { return navigator.serviceWorker.ready; }); },
		post: function (mode, data) {
			return fetch('game.php?page=push&mode=' + mode, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data || {}) }).then(function (r) { return r.json(); });
		},
		/* could be switched on here and is not yet */
		possible: function () {
			if (!this.supported || Notification.permission === 'denied') return Promise.resolve(false);
			return this.reg().then(function (r) { return r.pushManager.getSubscription(); }).then(function (s) { return !s; }).catch(function () { return false; });
		},
		/* 'on', 'denied' or 'server' */
		on: function () {
			var me = this;
			return Notification.requestPermission().then(function (p) {
				if (p !== 'granted') return 'denied';
				return fetch('game.php?page=push', { credentials: 'same-origin' }).then(function (x) { return x.json(); }).then(function (k) {
					if (!k.ok) return 'server';
					var s = k.key.replace(/-/g, '+').replace(/_/g, '/'); while (s.length % 4) s += '=';
					return me.reg().then(function (r) { return r.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: Uint8Array.from(atob(s), function (c) { return c.charCodeAt(0); }) }); })
						.then(function (sub) { return me.post('subscribe', sub.toJSON()); }).then(function (res) { return res.ok ? 'on' : 'server'; });
				});
			}).catch(function () { return 'server'; });
		}
	};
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
