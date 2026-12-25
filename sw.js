/* ultimateXnova web app: files of the game are kept on the device, an offline page when the network is gone, push notifications.
 * Registered as sw.js?v=<version of the files>. A new version builds a new store and drops the old one, so raising
 * ASSET_VERSION (includes/constants.php) or "clear cache" in the admin centre renews everything on every device.
 * Game pages are never kept: they always come fresh from the server. */
var CACHE = 'uxn-' + (new URL(self.location.href).searchParams.get('v') || '0');
var OFFLINE = '/offline.html', BASICS = [OFFLINE, '/styles/resource/pwa/icon-192.png', '/styles/resource/images/ultimatexnova.svg'];
var MAX = 900, DAY = 864e5, puts = 0;
var FILES = /\.(?:css|m?js|woff2?|ttf|otf|eot|webp|avif|png|jpe?g|gif|svg|ico|mp3|ogg|wav)$/i;
var NOT_KEPT = /^\/(?:sw\.js|cache\/|premium\/races\/upload\/)/;

self.addEventListener('install', function (e) {
	e.waitUntil(caches.open(CACHE).then(function (c) {
		return Promise.all(BASICS.map(function (u) { return c.add(new Request(u, { cache: 'reload' })).catch(function () {}); }));
	}));
	self.skipWaiting();
});

self.addEventListener('activate', function (e) {
	e.waitUntil(Promise.all([
		caches.keys().then(function (keys) { return Promise.all(keys.map(function (k) { return k !== CACHE && k.indexOf('uxn-') === 0 ? caches.delete(k) : null; })); }),
		self.registration.navigationPreload ? self.registration.navigationPreload.enable().catch(function () {}) : null
	]).then(function () { return self.clients.claim(); }));
});

function kept(url) { return url.origin === self.location.origin && FILES.test(url.pathname) && !NOT_KEPT.test(url.pathname); }

// fetches a file and stores it; without a version in its address the server is asked whether it has changed
function load(c, url, req) {
	var versioned = url.searchParams.has('v');
	return fetch(req ? new Request(req, versioned ? {} : { cache: 'no-cache' }) : new Request(url.href, { credentials: 'same-origin', cache: versioned ? 'default' : 'no-cache' })).then(function (res) {
		if (res.status !== 200 || res.type !== 'basic' || /text\/html/.test(res.headers.get('content-type') || '')) return res;
		var copy = res.clone();
		c.put(url.href, copy).then(function () {
			if (++puts % 40) return;
			return c.keys().then(function (keys) { return Promise.all(keys.slice(0, Math.max(0, keys.length - MAX)).map(function (k) { return c.delete(k); })); });
		}).catch(function () {}); // storage full: the game works without
		return res;
	});
}

self.addEventListener('fetch', function (e) {
	var r = e.request;
	if (r.method !== 'GET') return;
	if (r.mode === 'navigate') {
		e.respondWith(Promise.resolve(e.preloadResponse).then(function (p) { return p || fetch(r); }).catch(function () { return caches.match(OFFLINE, { ignoreVary: true }); }));
		return;
	}
	var url = new URL(r.url);
	if (!kept(url) || r.headers.has('range') || r.cache === 'no-store') return;
	e.respondWith(caches.open(CACHE).then(function (c) {
		if (r.cache === 'reload' || r.cache === 'no-cache') return load(c, url, r);
		return c.match(url.href, { ignoreVary: true }).then(function (hit) {
			if (!hit) return load(c, url, r);
			// files without a version are looked at again once a day, in the background
			if (!url.searchParams.has('v') && Date.now() - Date.parse(hit.headers.get('date') || 0) > DAY) e.waitUntil(load(c, url).catch(function () {}));
			return hit;
		});
	}).catch(function () { return fetch(r); }));
});

// the page names the files it has used: whatever was loaded before this worker was there is kept as well
self.addEventListener('message', function (e) {
	if (!e.data || e.data.type !== 'keep' || !Array.isArray(e.data.urls)) return;
	e.waitUntil(caches.open(CACHE).then(function (c) {
		var list = e.data.urls.slice(0, 400);
		function next() {
			var u = list.shift(); if (!u) return;
			var url = new URL(u, self.location.origin); if (!kept(url)) return next();
			return c.match(url.href, { ignoreVary: true }).then(function (hit) { return hit ? null : load(c, url).catch(function () {}); }).then(next);
		}
		return Promise.all([next(), next(), next()]);
	}));
});

// push: the server sends { title, body, url, tag }
self.addEventListener('push', function (e) {
	var d = {};
	try { d = e.data ? e.data.json() : {}; } catch (x) { d = { body: e.data ? e.data.text() : '' }; }
	e.waitUntil(self.registration.showNotification(d.title || 'ultimateXnova', {
		body: d.body || '',
		icon: '/styles/resource/pwa/icon-192.png',
		badge: '/styles/resource/pwa/maskable-192.png',
		tag: d.tag || undefined,
		renotify: !!d.tag,
		data: { url: d.url || '/game.php?page=overview' }
	}));
});

self.addEventListener('notificationclick', function (e) {
	e.notification.close();
	var url = new URL((e.notification.data && e.notification.data.url) || '/game.php', self.location.origin).href;
	e.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (list) {
		for (var i = 0; i < list.length; i++) {
			if (list[i].url.indexOf(self.location.origin) === 0 && 'focus' in list[i]) {
				return list[i].focus().then(function (c) { return c && 'navigate' in c ? c.navigate(url) : c; });
			}
		}
		return self.clients.openWindow(url);
	}));
});
