/* ultimateXnova: the unseen check against bots (includes/classes/BotShield.php). Forms with an input
   [data-shield] get a small calculation from the server; it is solved in a worker as soon as somebody
   touches the page, so the button never has to wait on a normal device. */
(function () {
	'use strict';
	if (window.uxnShield) { window.uxnShield.scan(); return; }

	// sha256 of one block ("salt:number" always fits) until enough zero bits are in front
	function solver() {
		var K = [], H0 = [], n = 2, c = 0;
		for (; c < 64; n++) { for (var p = true, d = 2; d * d <= n; d++) if (n % d === 0) { p = false; break; } if (p) { if (c < 8) H0[c] = (Math.pow(n, .5) % 1 * 4294967296) | 0; K[c++] = (Math.pow(n, 1 / 3) % 1 * 4294967296) | 0; } }
		var W = new Int32Array(64), B = new Uint8Array(64);
		return function (salt, bits, from, count) {
			var pre = salt + ':', i, len;
			for (i = 0; i < pre.length; i++) B[i] = pre.charCodeAt(i);
			for (var num = from; num < from + count; num++) {
				var s = String(num); len = pre.length + s.length;
				for (i = 0; i < s.length; i++) B[pre.length + i] = s.charCodeAt(i);
				B[len] = 128; for (i = len + 1; i < 64; i++) B[i] = 0;
				B[62] = (len * 8) >> 8; B[63] = (len * 8) & 255;
				for (i = 0; i < 16; i++) W[i] = (B[i * 4] << 24) | (B[i * 4 + 1] << 16) | (B[i * 4 + 2] << 8) | B[i * 4 + 3];
				for (; i < 64; i++) { var x = W[i - 15], y = W[i - 2]; W[i] = (W[i - 16] + ((x >>> 7 | x << 25) ^ (x >>> 18 | x << 14) ^ (x >>> 3)) + W[i - 7] + ((y >>> 17 | y << 15) ^ (y >>> 19 | y << 13) ^ (y >>> 10))) | 0; }
				var a = H0[0], b = H0[1], c2 = H0[2], d2 = H0[3], e = H0[4], f = H0[5], g = H0[6], h = H0[7];
				for (i = 0; i < 64; i++) {
					var t1 = (h + ((e >>> 6 | e << 26) ^ (e >>> 11 | e << 21) ^ (e >>> 25 | e << 7)) + ((e & f) ^ (~e & g)) + K[i] + W[i]) | 0;
					var t2 = (((a >>> 2 | a << 30) ^ (a >>> 13 | a << 19) ^ (a >>> 22 | a << 10)) + ((a & b) ^ (a & c2) ^ (b & c2))) | 0;
					h = g; g = f; f = e; e = (d2 + t1) | 0; d2 = c2; c2 = b; b = a; a = (t1 + t2) | 0;
				}
				if (((a + H0[0]) >>> (32 - bits)) === 0) return num;
			}
			return -1;
		};
	}

	function solve(salt, bits) {
		return new Promise(function (ok, no) {
			var slow = function () { // no worker: in small pieces between the frames
				var run = solver(), at = 0;
				(function step() { var r = run(salt, bits, at, 4000); if (r >= 0) ok(r); else { at += 4000; setTimeout(step, 0); } })();
			};
			try {
				var url = URL.createObjectURL(new Blob(['var run=(' + solver + ')();onmessage=function(e){var at=0,r;do{r=run(e.data[0],e.data[1],at,50000);at+=50000}while(r<0);postMessage(r)}'], { type: 'text/javascript' }));
				var w = new Worker(url);
				w.onmessage = function (e) { ok(e.data); w.terminate(); URL.revokeObjectURL(url); };
				w.onerror = function () { w.terminate(); slow(); };
				w.postMessage([salt, bits]);
			} catch (e) { slow(); }
		});
	}

	var open = {}; // form => { promise, time }
	function answer(form) {
		var o = open[form];
		if (!o || Date.now() - o.time > 900000) {
			o = open[form] = { time: Date.now() };
			o.promise = fetch('index.php?page=register&mode=task&ajax=1&form=' + form, { credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (t) {
				return solve(t.task.split('.')[0], t.bits).then(function (n) {
					var rest = 1500 - (Date.now() - o.time); // faster than any person looks like a bot
					return new Promise(function (ok) { setTimeout(function () { ok(t.task + ':' + n); }, Math.max(0, rest)); });
				});
			});
			o.promise.catch(function () { delete open[form]; });
		}
		return o.promise;
	}
	// one answer counts once
	function take(form) { return answer(form).then(function (a) { delete open[form]; return a; }); }

	function scan() { [].forEach.call(document.querySelectorAll('input[data-shield]'), function (i) { answer(i.dataset.shield).catch(function () {}); }); }

	// plain forms: hold the first submit until the answer is there
	document.addEventListener('submit', function (e) {
		var i = e.target.querySelector && e.target.querySelector('input[data-shield]');
		if (!i || i.value || e.target.hasAttribute('data-shield-own')) return;
		e.preventDefault();
		var b = e.target.querySelector('[type=submit]'); if (b) b.classList.add('is-loading');
		var go = function (a) { i.value = a || 'none'; e.target.submit(); };
		take(i.dataset.shield).then(go, go);
	}, true);
	addEventListener('pageshow', function (e) { if (e.persisted) [].forEach.call(document.querySelectorAll('input[data-shield]'), function (i) { i.value = ''; }); });

	window.uxnShield = { take: take, scan: scan };
	['pointerdown', 'pointermove', 'keydown', 'focusin', 'touchstart'].forEach(function (t) { document.addEventListener(t, scan, { once: true, passive: true }); });
	document.addEventListener('ng-nav-done', scan);
	// signing in is quick with saved passwords: be ready by then
	if (document.querySelector('input[data-shield="login"]')) setTimeout(scan, 700);
})();
