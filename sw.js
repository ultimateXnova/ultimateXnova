/* ultimateXnova web app: an offline page when the network is gone, and push notifications.
 * Game pages are never cached: they always come fresh from the server. */
var CACHE = 'uxn-pwa-1';
var OFFLINE = '/offline.html';

self.addEventListener('install', function (e) {
	e.waitUntil(caches.open(CACHE).then(function (c) {
		return c.addAll([OFFLINE, '/styles/resource/pwa/icon-192.png', '/styles/resource/images/ultimatexnova.svg']);
	}));
	self.skipWaiting();
});

self.addEventListener('activate', function (e) {
	e.waitUntil(caches.keys().then(function (keys) {
		return Promise.all(keys.filter(function (k) { return k !== CACHE; }).map(function (k) { return caches.delete(k); }));
	}).then(function () { return self.clients.claim(); }));
});

self.addEventListener('fetch', function (e) {
	var r = e.request;
	if (r.method !== 'GET' || r.mode !== 'navigate') return;
	e.respondWith(fetch(r).catch(function () { return caches.match(OFFLINE); }));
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
