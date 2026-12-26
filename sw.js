/* ultimateXnova web app: files of the game are kept on the device, an offline page when the network is gone, push notifications.
 * Files are kept by their address without the version, together with the version they were last checked for. After raising
 * ASSET_VERSION (includes/constants.php) or "clear cache" in the admin centre every file is asked for once: the server only
 * sends those that have really changed, the others (3D models, textures) stay on the device.
 * Game pages are never kept: they always come fresh from the server. */
var CACHE = 'uxn-files-1', MARK = 'x-kept-for';
var OFFLINE = '/offline.html', BASICS = [OFFLINE, '/styles/resource/pwa/icon-192.png', '/styles/resource/images/ultimatexnova.svg'];
var MAX = 1200, DAY = 864e5, puts = 0;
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

function key(url) { return url.origin + url.pathname; }
function look(c, url) { return c.match(key(url), { ignoreVary: true }); }
function mark(res) { return res.headers.get(MARK) || ''; }

// the answer with the version it is good for; the body stays as it is, already unpacked
function stamped(res, version) {
	var h = new Headers(res.headers);
	h.set(MARK, version); h.set('date', new Date().toUTCString()); h.delete('content-encoding'); h.delete('content-length');
	return new Response(res.body, { status: 200, headers: h });
}

// a kept file of an earlier version: has it changed since? The server answers 304 without the file when it has not
function renew(c, url, old, req) {
	var since = old.headers.get('last-modified');
	if (!since) return load(c, url, req);
	return fetch(url.href, { credentials: 'same-origin', cache: 'no-store', headers: { 'If-Modified-Since': since } }).then(function (res) {
		if (res.status !== 304) return store(c, url, res);
		var good = stamped(old, url.searchParams.get('v') || ''), copy = good.clone();
		c.put(key(url), copy).catch(function () {});
		return good;
	}, function () { return old; }); // no answer: the kept file is better than none
}

// fetches a file and stores it; without a version in its address the server is asked whether it has changed
function load(c, url, req) {
	var versioned = url.searchParams.has('v');
	return fetch(req ? new Request(req, versioned ? {} : { cache: 'no-cache' }) : new Request(url.href, { credentials: 'same-origin', cache: versioned ? 'default' : 'no-cache' })).then(function (res) { return store(c, url, res); });
}
function store(c, url, res) {
	if (res.status !== 200 || res.type !== 'basic' || /text\/html/.test(res.headers.get('content-type') || '')) return res;
	var copy = res.clone();
	c.put(key(url), stamped(copy, url.searchParams.get('v') || '')).then(function () {
		if (++puts % 40) return;
		return c.keys().then(function (keys) { return Promise.all(keys.slice(0, Math.max(0, keys.length - MAX)).map(function (k) { return c.delete(k); })); });
	}).catch(function () {}); // storage full: the game works without
	return res;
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
		return look(c, url).then(function (hit) {
			if (!hit) return load(c, url, r);
			if (url.searchParams.has('v') && mark(hit) !== url.searchParams.get('v')) return renew(c, url, hit, r);
			// files without a version are looked at again once a day, in the background
			if (!url.searchParams.has('v') && Date.now() - Date.parse(hit.headers.get('date') || 0) > DAY) e.waitUntil(look(c, url).then(function (own) { return own ? renew(c, url, own) : null; }).catch(function () {}));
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
			return look(c, url).then(function (hit) { return hit ? null : load(c, url).catch(function () {}); }).then(next);
		}
		return Promise.all([next(), next(), next()]);
	}));
});

// a picture for the notification: the building, ship or research in front of its scene
function picture(d) {
	if (!d.image || !d.art || !self.OffscreenCanvas || !self.createImageBitmap) return Promise.resolve(d.image);
	var load = function (u) { return fetch(u).then(function (r) { return r.ok ? r.blob() : Promise.reject(); }).then(createImageBitmap); };
	var late = new Promise(function (ok) { setTimeout(ok, 6000, d.image); });
	return Promise.race([late, Promise.all([load(d.image), load(d.art)]).then(function (p) {
		var W = 960, H = 480, c = new OffscreenCanvas(W, H), g = c.getContext('2d'), S = 400, x = W - S - 60, y = (H - S) / 2;
		g.filter = 'blur(5px) brightness(.62)'; g.drawImage(p[0], -12, -6, W + 24, H + 12); g.filter = 'none';
		var glow = g.createRadialGradient(x + S / 2, H / 2, 20, x + S / 2, H / 2, S * .72);
		glow.addColorStop(0, 'rgba(110,190,255,.5)'); glow.addColorStop(1, 'rgba(110,190,255,0)');
		g.fillStyle = glow; g.fillRect(0, 0, W, H);
		var k = Math.min(S / p[1].width, S / p[1].height), w = p[1].width * k, h = p[1].height * k;
		g.shadowColor = 'rgba(0,0,0,.6)'; g.shadowBlur = 24; g.shadowOffsetY = 10;
		g.drawImage(p[1], x + (S - w) / 2, y + (S - h) / 2, w, h);
		return c.convertToBlob({ type: 'image/jpeg', quality: .85 });
	}).then(function (b) { return b.arrayBuffer(); }).then(function (a) {
		var u = new Uint8Array(a), s = '';
		for (var i = 0; i < u.length; i += 8192) s += String.fromCharCode.apply(null, u.subarray(i, i + 8192));
		return 'data:image/jpeg;base64,' + btoa(s);
	})]).catch(function () { return d.image; });
}

// push: the server sends { title, body, url, tag, image, art }
self.addEventListener('push', function (e) {
	var d = {};
	try { d = e.data ? e.data.json() : {}; } catch (x) { d = { body: e.data ? e.data.text() : '' }; }
	e.waitUntil(picture(d).then(function (image) { return self.registration.showNotification(d.title || 'ultimateXnova', {
		body: d.body || '',
		image: image || undefined,
		icon: '/styles/resource/pwa/icon-192.png',
		badge: '/styles/resource/pwa/maskable-192.png',
		tag: d.tag || undefined,
		renotify: !!d.tag,
		data: { url: d.url || '/game.php?page=overview' }
	}); }));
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
