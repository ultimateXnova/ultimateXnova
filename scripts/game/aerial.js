/*
 * Aerial views for spy reports: a satellite shot of the scanned planet, seen from straight above and from far away.
 * It matches the target: the colours come from the planet's own picture (the one the galaxy view shows), the base is
 * laid out from the buildings the probes saw (solar fields, mine pits, tanks, hangar, domes, sized by level), the ring
 * of turrets and the landing pad follow the reported defence and fleet, a shield dome shows when one was seen.
 * Everything else comes from a seed (the coordinates), so one planet always looks the same.
 * <canvas class="ng-aerial" data-seed data-kind data-img data-build="1:12,4:15" data-shield data-def data-fleet data-label data-time>
 */
(function () {
	'use strict';
	if (window.uxnAerial) return;

	var W = 320, H = 200, LW = 160, LH = 100;

	function rng(a) {
		return function () {
			a |= 0; a = a + 0x6D2B79F5 | 0;
			var t = Math.imul(a ^ a >>> 15, 1 | a);
			t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
			return ((t ^ t >>> 14) >>> 0) / 4294967296;
		};
	}

	function noise(seed) {
		var r = rng(seed), P = new Float32Array(65536);
		for (var i = 0; i < 65536; i++) P[i] = r();
		function g(a, b) { return P[((a & 255) << 8) | (b & 255)]; }
		function n(x, y) {
			var xi = Math.floor(x), yi = Math.floor(y), xf = x - xi, yf = y - yi;
			var u = xf * xf * (3 - 2 * xf), v = yf * yf * (3 - 2 * yf);
			var a = g(xi, yi) + (g(xi + 1, yi) - g(xi, yi)) * u;
			var b = g(xi, yi + 1) + (g(xi + 1, yi + 1) - g(xi, yi + 1)) * u;
			return a + (b - a) * v;
		}
		return function (x, y, oct) {
			var s = 0, amp = 0.5, f = 1, tot = 0;
			for (var o = 0; o < (oct || 5); o++) { s += n(x * f, y * f) * amp; tot += amp; amp *= 0.5; f *= 2; }
			return s / tot;
		};
	}

	function hex(h) { return [parseInt(h.slice(1, 3), 16), parseInt(h.slice(3, 5), 16), parseInt(h.slice(5, 7), 16)]; }

	// fallback colours by planet kind; "sea" is the water line
	var PAL = {
		desert: { sea: -1, stops: [[0, '#6e4f2e'], [0.42, '#b0834c'], [0.68, '#d3ad74'], [1, '#efdaa9']] },
		dry:    { sea: 0.27, deep: '#2c3c42', shallow: '#4b5f60', stops: [[0.27, '#6a5640'], [0.5, '#8d7254'], [0.8, '#a9967a'], [1, '#cbbfa8']] },
		jungle: { sea: 0.34, deep: '#163c48', shallow: '#2b6066', stops: [[0.34, '#46602c'], [0.55, '#28491f'], [0.82, '#3f5f2a'], [1, '#77774f']] },
		normal: { sea: 0.4, deep: '#1d4563', shallow: '#3d7896', stops: [[0.4, '#c4b585'], [0.43, '#5f803b'], [0.68, '#3f5f2c'], [0.88, '#7c725f'], [1, '#e2e2da']] },
		water:  { sea: 0.6, deep: '#123553', shallow: '#2f7898', stops: [[0.6, '#d1bf8c'], [0.66, '#5b7e3d'], [1, '#3d5c2c']] },
		ice:    { sea: -1, stops: [[0, '#6f8597'], [0.38, '#b3c4d2'], [0.7, '#dce5ed'], [1, '#f7fafc']] },
		gas:    { sea: -1, stops: [[0, '#6b4a3a'], [0.4, '#a9805e'], [0.7, '#d6b48c'], [1, '#efe0c4']] },
		moon:   { sea: -1, stops: [[0, '#454547'], [0.5, '#737276'], [1, '#a6a5a9']] }
	};

	function ramp(stops, h) {
		for (var i = 1; i < stops.length; i++) {
			if (h <= stops[i][0]) {
				var a = stops[i - 1], b = stops[i], t = (h - a[0]) / Math.max(0.0001, b[0] - a[0]);
				var ca = a[2] || (a[2] = hex(a[1])), cb = b[2] || (b[2] = hex(b[1]));
				return [ca[0] + (cb[0] - ca[0]) * t, ca[1] + (cb[1] - ca[1]) * t, ca[2] + (cb[2] - ca[2]) * t];
			}
		}
		var l = stops[stops.length - 1];
		return l[2] || (l[2] = hex(l[1]));
	}

	function toHex(c) { return '#' + c.map(function (v) { return ('0' + Math.max(0, Math.min(255, Math.round(v))).toString(16)).slice(-2); }).join(''); }

	/*
	 * Palette for this planet: the surface type's own colours, tinted with the mood colour of the planet's picture
	 * (its average colour, dark sky left out), so a teal world gets a teal touch and a red one a red touch.
	 */
	function paletteFrom(img, kind) {
		var c = document.createElement('canvas'); c.width = c.height = 40;
		var x = c.getContext('2d');
		x.drawImage(img, 0, 0, 40, 40);
		var d = x.getImageData(0, 0, 40, 40).data, sum = [0, 0, 0], n = 0;
		for (var k = 0; k < d.length; k += 4) {
			var l = d[k] * 0.3 + d[k + 1] * 0.59 + d[k + 2] * 0.11;
			if (l < 40) continue;
			sum[0] += d[k]; sum[1] += d[k + 1]; sum[2] += d[k + 2]; n++;
		}
		if (n < 30) return null;
		var avg = [sum[0] / n, sum[1] / n, sum[2] / n], al = Math.max(1, avg[0] * 0.3 + avg[1] * 0.59 + avg[2] * 0.11);
		var base = PAL[kind] || PAL.normal;
		function tint(h, f) {
			var c0 = hex(h), l0 = c0[0] * 0.3 + c0[1] * 0.59 + c0[2] * 0.11;
			return toHex(c0.map(function (v, i) { return v * (1 - f) + avg[i] * (l0 / al) * f; }));
		}
		var pal = { sea: base.sea, stops: base.stops.map(function (st) { return [st[0], tint(st[1], 0.3)]; }) };
		if (base.deep) { pal.deep = tint(base.deep, 0.25); pal.shallow = tint(base.shallow, 0.25); }
		return pal;
	}

	function terrain(ctx, kind, pal, seed, b) {
		var n = noise(seed), ridge = noise(seed ^ 0x5bd1e995);
		var img = ctx.createImageData(LW, LH), d = img.data, deep = pal.deep && hex(pal.deep), shallow = pal.shallow && hex(pal.shallow);
		for (var y = 0; y < LH; y++) {
			for (var x = 0; x < LW; x++) {
				var h = kind === 'gas' ? 0.5 + (n(x / 60, y / 7, 3) - 0.5) * 1.4 : n(x / 38, y / 38, 5);
				var dx = x - b.x / 2, dy = y - b.y / 2, dist = Math.sqrt(dx * dx + dy * dy) / (b.r / 2);
				if (pal.sea > 0 && dist < 1.7) h = Math.max(h, pal.sea + 0.06 * (1.7 - dist));   // the base sits on land
				var c;
				if (h < pal.sea) {
					var t = Math.min(1, (pal.sea - h) / 0.18);
					c = [shallow[0] + (deep[0] - shallow[0]) * t, shallow[1] + (deep[1] - shallow[1]) * t, shallow[2] + (deep[2] - shallow[2]) * t];
				} else {
					c = ramp(pal.stops, Math.max(0, Math.min(1, h)));
					var detail = (n(x / 6, y / 6, 2) - 0.5) * 24;
					if (kind === 'ice') { var rr = Math.abs(ridge(x / 22, y / 22, 3) - 0.5); if (rr < 0.018) detail -= 55; }
					c = [c[0] + detail, c[1] + detail, c[2] + detail];
				}
				var i = (y * LW + x) * 4;
				d[i] = c[0]; d[i + 1] = c[1]; d[i + 2] = c[2]; d[i + 3] = 255;
			}
		}
		ctx.putImageData(img, 0, 0);
		if (kind === 'moon') {
			var r = rng(seed ^ 77);
			for (var k = 0; k < 26; k++) {
				var cx = r() * LW, cy = r() * LH, rad = 1.5 + Math.pow(r(), 3) * 14;
				ctx.beginPath(); ctx.arc(cx, cy, rad, 0, 7); ctx.fillStyle = 'rgba(30,30,32,.35)'; ctx.fill();
				ctx.beginPath(); ctx.arc(cx - rad * 0.15, cy - rad * 0.15, rad * 0.85, 0, 7); ctx.strokeStyle = 'rgba(200,200,205,.25)'; ctx.lineWidth = 1; ctx.stroke();
			}
		}
	}

	// ---------- the base, at full resolution ----------

	var SH = 'rgba(0,0,0,.45)';

	function box(ctx, w, h, fill) { ctx.fillStyle = SH; ctx.fillRect(-w / 2 + 2, -h / 2 + 2, w, h); ctx.fillStyle = fill; ctx.fillRect(-w / 2, -h / 2, w, h); }
	function disc(ctx, x, y, r, fill, rim) {
		ctx.fillStyle = SH; ctx.beginPath(); ctx.arc(x + 1.5, y + 1.5, r, 0, 7); ctx.fill();
		var g = ctx.createRadialGradient(x - r * 0.3, y - r * 0.3, r * 0.1, x, y, r); g.addColorStop(0, rim || '#f2f4f2'); g.addColorStop(1, fill);
		ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r, 0, 7); ctx.fill();
	}

	// one footprint per building type; s grows with the level
	var DRAW = {
		1: function (c, s) { pit(c, s, '#5d5a55', '#8a857c'); },                                        // metal mine: open pit
		2: function (c, s, r) { pit(c, s, '#4d5862', '#7f93a3'); for (var i = 0; i < 6; i++) { c.fillStyle = 'rgba(170,225,255,.9)'; c.fillRect((r() - 0.5) * s * 0.8, (r() - 0.5) * s * 0.5, 1.5, 1.5); } },
		3: function (c, s) { var n = Math.min(6, 2 + Math.floor(s / 6)); for (var i = 0; i < n; i++) disc(c, (i % 3 - 1) * 6, Math.floor(i / 3) * 6 - 3, 2.6, '#3c7f78', '#bff3ea'); },
		4: function (c, s) {                                                                            // solar plant: blue panel field
			var cols = Math.max(2, Math.round(s / 4)), rows = Math.max(2, Math.round(s / 6));
			c.fillStyle = SH; c.fillRect(-cols * 2 + 1.5, -rows * 2.5 + 1.5, cols * 4, rows * 5);
			for (var y = 0; y < rows; y++) for (var x = 0; x < cols; x++) { c.fillStyle = (x + y) % 2 ? '#2a4f8a' : '#335d9e'; c.fillRect(-cols * 2 + x * 4, -rows * 2.5 + y * 5, 3.4, 4.2); }
		},
		6: function (c, s) { box(c, s * 0.9, s * 0.6, '#9aa2a8'); c.fillStyle = '#6fd1ff'; c.fillRect(-1, -s * 0.3, 2, s * 0.6); },   // university / tech
		12: function (c, s) { disc(c, 0, 0, s * 0.42, '#8d8f93', '#ffffff'); c.strokeStyle = 'rgba(255,150,60,.9)'; c.lineWidth = 1.2; c.beginPath(); c.arc(0, 0, s * 0.22, 0, 7); c.stroke(); },
		14: function (c, s) { box(c, s, s * 0.7, '#a7a9a5'); c.fillStyle = '#e0b83a'; c.fillRect(-s / 2, -s * 0.35, s, 1.2); },
		15: function (c, s) { box(c, s, s * 0.7, '#3e464d'); c.fillStyle = '#62e6ff'; c.fillRect(-s / 2 + 2, -0.5, s - 4, 1); },
		21: function (c, s) { box(c, s * 1.6, s * 0.55, '#b9bcb8'); c.fillStyle = 'rgba(0,0,0,.25)'; for (var i = -2; i <= 2; i++) c.fillRect(i * s * 0.3, -s * 0.27, 0.8, s * 0.55); },   // shipyard: long hangar
		22: function (c, s) { disc(c, 0, 0, s * 0.36, '#8b8e91'); },
		23: function (c, s) { disc(c, 0, 0, s * 0.36, '#7fa6c4', '#e6f6ff'); },
		24: function (c, s) { disc(c, 0, 0, s * 0.36, '#3f8a80', '#d4fff6'); },
		31: function (c, s) { disc(c, 0, 0, s * 0.38, '#c6ccd1', '#ffffff'); c.fillStyle = '#4fa3ff'; c.beginPath(); c.arc(0, 0, 1.6, 0, 7); c.fill(); },   // research lab
		33: function (c, s) { c.strokeStyle = '#d0d4d6'; c.lineWidth = 2; c.beginPath(); c.arc(0, 0, s * 0.4, 0, 7); c.stroke(); },
		34: function (c, s) { box(c, s * 0.8, s * 0.8, '#9aa0a3'); c.fillStyle = '#ffcc4d'; c.fillRect(-0.6, -s * 0.3, 1.2, s * 0.6); c.fillRect(-s * 0.3, -0.6, s * 0.6, 1.2); },
		41: function (c, s) { box(c, s, s, '#a9adb0'); },
		42: function (c, s) { disc(c, 0, 0, s * 0.35, '#9ca3a8', '#ffffff'); c.strokeStyle = '#e6e9eb'; c.lineWidth = 1; c.beginPath(); c.moveTo(0, 0); c.lineTo(s * 0.35, -s * 0.35); c.stroke(); },
		43: function (c, s) { c.strokeStyle = '#8fd0ff'; c.lineWidth = 2.4; c.beginPath(); c.arc(0, 0, s * 0.45, 0, 7); c.stroke(); },
		44: function (c, s) { var n = Math.min(9, 2 + Math.floor(s / 4)); box(c, s, s * 0.7, '#6c7074'); c.fillStyle = '#2b2e31'; for (var i = 0; i < n; i++) c.fillRect(-s / 2 + 2 + (i % 3) * (s / 3), -s * 0.3 + Math.floor(i / 3) * (s * 0.22), 2.4, 2.4); }
	};

	function pit(c, s, dark, light) {
		for (var i = 3; i >= 0; i--) {
			c.fillStyle = i % 2 ? dark : light;
			c.beginPath(); c.ellipse(0, 0, s * 0.5 * (i + 1) / 4, s * 0.36 * (i + 1) / 4, 0, 0, 7); c.fill();
		}
	}

	function size(id, lv) {
		var big = { 4: 1.25, 21: 1, 1: 1.1, 2: 1.05, 12: 0.95 }[id] || 0.85;
		return Math.min(32, (11 + Math.sqrt(lv) * 3.4) * big);
	}

	function base(ctx, b, r, build, def, fleet, shield) {
		var rot = (Math.floor(r() * 4) * Math.PI / 2) + (r() - 0.5) * 0.5, cx = b.x, cy = b.y;
		var list = Object.keys(build).map(function (id) { return { id: +id, s: size(+id, build[id]) }; })
			.sort(function (a, c) { return c.s - a.s; });
		if (!list.length) {
			// no buildings in the report: a plain settlement from the seed
			for (var k = 0; k < 9; k++) list.push({ id: [1, 2, 3, 4, 14, 22, 23, 24, 21][k], s: 8 + r() * 6 });
		}
		// lay the footprints out on a spiral, no overlaps
		var placed = [], maxR = 10;
		list.forEach(function (it) {
			var half = it.s * (it.id === 21 ? 0.85 : 0.55) + 3;
			for (var t = 0; t < 400; t++) {
				var ang = t * 0.62, rad = 6 + t * 0.55, x = cx + Math.cos(ang + rot) * rad, y = cy + Math.sin(ang + rot) * rad * 0.8;
				if (placed.every(function (p) { return Math.abs(p.x - x) > p.h + half || Math.abs(p.y - y) > p.h + half; })) {
					placed.push({ x: x, y: y, h: half, it: it }); maxR = Math.max(maxR, rad + half); break;
				}
			}
		});
		b.r = Math.max(36, maxR + 6);
		// ground and roads
		var g = ctx.createRadialGradient(cx, cy, b.r * 0.2, cx, cy, b.r * 1.08);
		g.addColorStop(0, 'rgba(146,146,140,.92)'); g.addColorStop(0.8, 'rgba(126,126,120,.7)'); g.addColorStop(1, 'rgba(126,126,120,0)');
		ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, b.r * 1.08, 0, 7); ctx.fill();
		ctx.strokeStyle = 'rgba(84,84,80,.85)'; ctx.lineWidth = 1.6;
		placed.forEach(function (p) { ctx.beginPath(); ctx.moveTo(cx, cy); ctx.lineTo(p.x, p.y); ctx.stroke(); });
		placed.forEach(function (p) {
			ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(rot);
			(DRAW[p.it.id] || function (c, s) { box(c, s * 0.8, s * 0.6, '#a3a8ab'); })(ctx, p.it.s, r);
			ctx.restore();
		});
		// landing pad with the reported fleet
		if (fleet >= 0) {
			var pa = rot + Math.PI * 0.25, px = cx + Math.cos(pa) * (b.r + 14), py = cy + Math.sin(pa) * (b.r + 14);
			ctx.save(); ctx.translate(px, py); ctx.rotate(rot);
			box(ctx, 30, 20, '#45484b');
			ctx.strokeStyle = 'rgba(235,205,90,.75)'; ctx.lineWidth = 0.8; ctx.strokeRect(-13.5, -8.5, 27, 17);
			for (var s = 0; s < Math.min(fleet, 24); s++) {
				var sx = -11 + (s % 6) * 4.4, sy = -6 + Math.floor(s / 6) * 4;
				ctx.fillStyle = SH; tri(ctx, sx + 1, sy + 1); ctx.fillStyle = '#e4e8eb'; tri(ctx, sx, sy);
			}
			ctx.restore();
		}
		// turret ring with the reported defence
		if (def > 0) {
			var dn = Math.min(def, 40);
			for (var j = 0; j < dn; j++) {
				var aa = j / dn * Math.PI * 2 + r() * 0.1, rd = b.r * (1.12 + r() * 0.16);
				var tx = cx + Math.cos(aa) * rd, ty = cy + Math.sin(aa) * rd * 0.92;
				ctx.fillStyle = SH; ctx.beginPath(); ctx.arc(tx + 1.2, ty + 1.2, 2.2, 0, 7); ctx.fill();
				ctx.fillStyle = '#474c50'; ctx.beginPath(); ctx.arc(tx, ty, 2.2, 0, 7); ctx.fill();
				ctx.strokeStyle = '#c9ced1'; ctx.lineWidth = 0.9; ctx.beginPath(); ctx.moveTo(tx, ty); ctx.lineTo(tx + Math.cos(aa) * 3.2, ty + Math.sin(aa) * 3.2); ctx.stroke();
			}
		}
		// shield dome seen by the probes
		if (shield > 0) {
			var sr = b.r * (shield > 1 ? 1.4 : 1.3), sg = ctx.createRadialGradient(cx, cy, sr * 0.6, cx, cy, sr);
			sg.addColorStop(0, 'rgba(120,200,255,0)'); sg.addColorStop(0.85, 'rgba(120,200,255,.14)'); sg.addColorStop(1, 'rgba(170,225,255,.5)');
			ctx.fillStyle = sg; ctx.beginPath(); ctx.arc(cx, cy, sr, 0, 7); ctx.fill();
		}
	}

	function tri(ctx, x, y) { ctx.beginPath(); ctx.moveTo(x, y - 2); ctx.lineTo(x + 1.6, y + 1.6); ctx.lineTo(x - 1.6, y + 1.6); ctx.closePath(); ctx.fill(); }

	// cloud layer (with its shadow) at low resolution; the sky over the target is mostly clear
	function clouds(seed, kind, b) {
		var c = document.createElement('canvas'); c.width = LW; c.height = LH;
		var x = c.getContext('2d'), img = x.createImageData(LW, LH), d = img.data, n = noise(seed ^ 0x27d4eb2f);
		var cover = kind === 'jungle' || kind === 'water' ? 0.58 : kind === 'desert' || kind === 'moon' ? 1 : kind === 'gas' ? 0.55 : 0.62;
		for (var y = 0; y < LH; y++) {
			for (var i = 0; i < LW; i++) {
				var bx = i - b.x / 2, by = y - b.y / 2, near = Math.max(0, 1 - Math.sqrt(bx * bx + by * by) / (b.r * 0.75));
				var cl = n(i / 30, y / 30, 4) - cover - near * 0.3, sh = n((i - 3) / 30, (y - 3) / 30, 4) - cover - near * 0.3, k = (y * LW + i) * 4;
				if (cl > 0) { d[k] = 242; d[k + 1] = 244; d[k + 2] = 248; d[k + 3] = Math.min(220, cl * 4 * 255); }
				else if (sh > 0) { d[k] = d[k + 1] = d[k + 2] = 0; d[k + 3] = Math.min(90, sh * 2.2 * 255); }
			}
		}
		x.putImageData(img, 0, 0);
		return c;
	}

	// the "from far away" look: desaturated, cool tint, grain, scanlines, a few torn lines, vignette
	function film(ctx, r) {
		var img = ctx.getImageData(0, 0, W, H), d = img.data, row = new Uint8ClampedArray(W * 4);
		for (var y = 0; y < H; y++) {
			var scan = y % 3 === 0 ? 0.82 : 1, line = (r() - 0.5) * 10;
			for (var x = 0; x < W; x++) {
				var i = (y * W + x) * 4, l = d[i] * 0.3 + d[i + 1] * 0.59 + d[i + 2] * 0.11;
				var gr = (r() - 0.5) * 42 + line;
				var vx = (x - W / 2) / (W / 2), vy = (y - H / 2) / (H / 2), vig = 1 - Math.min(0.55, (vx * vx + vy * vy) * 0.3);
				d[i] = ((d[i] * 0.62 + l * 0.38) * 0.93 + gr) * scan * vig;
				d[i + 1] = ((d[i + 1] * 0.62 + l * 0.38) + gr) * scan * vig;
				d[i + 2] = ((d[i + 2] * 0.62 + l * 0.38) * 1.04 + gr) * scan * vig;
			}
		}
		for (var t = 0; t < 3; t++) {
			var ty = Math.floor(r() * H), shf = 2 + Math.floor(r() * 5), hgt = 1 + Math.floor(r() * 2);
			for (var yy = ty; yy < Math.min(H, ty + hgt); yy++) {
				row.set(d.subarray(yy * W * 4, (yy + 1) * W * 4));
				for (var xx = 0; xx < W; xx++) {
					var src = Math.min(W - 1, xx + shf) * 4, dst = (yy * W + xx) * 4;
					d[dst] = row[src] + 18; d[dst + 1] = row[src + 1] + 18; d[dst + 2] = row[src + 2] + 18;
				}
			}
		}
		ctx.putImageData(img, 0, 0);
	}

	function hud(ctx, b, label, time, alt) {
		ctx.save();
		ctx.strokeStyle = 'rgba(220,255,235,.7)'; ctx.fillStyle = 'rgba(220,255,235,.85)'; ctx.lineWidth = 1;
		var m = 8, s = 14;
		[[m, m, 1, 1], [W - m, m, -1, 1], [m, H - m, 1, -1], [W - m, H - m, -1, -1]].forEach(function (c) {
			ctx.beginPath(); ctx.moveTo(c[0], c[1] + s * c[3]); ctx.lineTo(c[0], c[1]); ctx.lineTo(c[0] + s * c[2], c[1]); ctx.stroke();
		});
		var r = Math.min(H * 0.46, b.r * 1.55);
		ctx.beginPath(); ctx.arc(b.x, b.y, r, 0, 7); ctx.strokeStyle = 'rgba(255,140,40,.7)'; ctx.stroke();
		[[0, -1], [0, 1], [-1, 0], [1, 0]].forEach(function (v) {
			ctx.beginPath(); ctx.moveTo(b.x + v[0] * (r - 5), b.y + v[1] * (r - 5)); ctx.lineTo(b.x + v[0] * (r + 6), b.y + v[1] * (r + 6)); ctx.stroke();
		});
		ctx.font = '700 9px ui-monospace, Consolas, monospace'; ctx.textBaseline = 'top';
		ctx.fillText('SAT-FEED ' + label, m + 6, m + 4);
		ctx.textBaseline = 'bottom';
		if (time) ctx.fillText(time, m + 6, H - m - 3);
		ctx.textAlign = 'right'; ctx.fillText('ALT ' + alt + ' KM', W - m - 6, H - m - 3);
		ctx.beginPath(); ctx.arc(W - m - 8, m + 9, 3, 0, 7); ctx.fillStyle = 'rgba(255,70,60,.9)'; ctx.fill();
		ctx.restore();
	}

	function parseBuild(s) {
		var out = {};
		(s || '').split(',').forEach(function (p) { var kv = p.split(':'); if (kv.length === 2 && +kv[1] > 0) out[+kv[0]] = +kv[1]; });
		return out;
	}

	function draw(cv, pal) {
		var seed = parseInt(cv.getAttribute('data-seed'), 10) || 1, kind = cv.getAttribute('data-kind') || 'normal';
		var def = parseInt(cv.getAttribute('data-def'), 10), fleet = parseInt(cv.getAttribute('data-fleet'), 10);
		var r = rng(seed), b = { x: W * (0.4 + r() * 0.2), y: H * (0.42 + r() * 0.16), r: 50 };
		var ctx = cv.getContext('2d');
		cv.width = W; cv.height = H;
		var low = document.createElement('canvas'); low.width = LW; low.height = LH;
		// a gas giant has no ground: the base floats as a platform over the cloud bands
		terrain(low.getContext('2d'), kind, pal || PAL[kind] || PAL.normal, seed, b);
		ctx.imageSmoothingEnabled = true; ctx.imageSmoothingQuality = 'high';
		ctx.drawImage(low, 0, 0, W, H);
		ctx.filter = 'blur(0.35px)';
		base(ctx, b, r, parseBuild(cv.getAttribute('data-build')), isNaN(def) ? -1 : def, isNaN(fleet) ? -1 : fleet, parseInt(cv.getAttribute('data-shield'), 10) || 0);
		ctx.filter = 'blur(0.8px)';
		ctx.drawImage(clouds(seed, kind, b), 0, 0, W, H);
		ctx.filter = 'none';
		film(ctx, rng(seed ^ 0x9e3779b9));
		hud(ctx, b, cv.getAttribute('data-label') || '', cv.getAttribute('data-time') || '', 380 + Math.floor(r() * 260));
		cv.classList.add('is-on');
	}

	/*
	 * Satellite photo from the 3D base view (premium): the very same scene the player knows, filmed from straight above,
	 * then clouds, grain and the HUD on top. One snapshot at a time, so only one WebGL context is open.
	 */
	var queue = Promise.resolve();
	function shoot3d(cv) {
		var data;
		try { data = JSON.parse(cv.getAttribute('data-base')); } catch (e) { return Promise.reject(e); }
		var seed = parseInt(cv.getAttribute('data-seed'), 10) || 1, kind = cv.getAttribute('data-kind') || 'normal';
		return import(new URL(cv.getAttribute('data-base3d'), document.baseURI).href).then(function (mod) {
			return new Promise(function (ok, fail) {
				var host = document.createElement('div');
				host.style.cssText = 'position:fixed;left:-10000px;top:0;width:640px;height:400px;pointer-events:none;';
				host.dataset.models = cv.getAttribute('data-models');
				document.body.appendChild(host);
				var done = false, timer = setTimeout(function () { if (!done) { done = true; host.remove(); fail(new Error('timeout')); } }, 20000);
				mod.mountBase3D(host, data, {
					names: {},
					snapshot: function (gl) {
						if (done) return;
						done = true; clearTimeout(timer);
						try {
						var ctx = cv.getContext('2d'), r = rng(seed), b = { x: W / 2, y: H / 2, r: 46 };
						cv.width = W; cv.height = H;
						ctx.filter = 'blur(0.7px) saturate(0.85)';
						ctx.drawImage(gl, 0, 0, W, H);
						ctx.filter = 'blur(0.8px)';
						ctx.drawImage(clouds(seed, kind === 'desert' || kind === 'moon' ? kind : 'normal', b), 0, 0, W, H);
						ctx.filter = 'none';
						film(ctx, rng(seed ^ 0x9e3779b9));
						hud(ctx, b, cv.getAttribute('data-label') || '', cv.getAttribute('data-time') || '', 380 + Math.floor(r() * 260));
						cv.classList.add('is-on');
						} catch (e) { if (window.console) console.warn('aerial', e); setTimeout(function () { host.remove(); }, 0); fail(e); return; }
						setTimeout(function () { host.remove(); }, 0);
						ok();
					}
				}).then(function () { if (!done) { done = true; clearTimeout(timer); host.remove(); fail(new Error('no snapshot')); } }, function (e) { if (!done) { done = true; clearTimeout(timer); host.remove(); fail(e); } });
			});
		});
	}

	function render(cv) {
		cv.setAttribute('data-done', '1');
		if (cv.getAttribute('data-base') && cv.getAttribute('data-base3d')) {
			queue = queue.then(function () { return shoot3d(cv); }).catch(function () { draw2d(cv); });
			return;
		}
		draw2d(cv);
	}

	function draw2d(cv) {
		var src = cv.getAttribute('data-img'), kind = cv.getAttribute('data-kind') || 'normal';
		if (!src) { draw(cv, null); return; }
		var img = new Image();
		img.onload = function () { var p = null; try { p = paletteFrom(img, kind); } catch (e) { p = null; } draw(cv, p); };
		img.onerror = function () { draw(cv, null); };
		img.src = src;
	}

	var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (list) {
		list.forEach(function (e) { if (e.isIntersecting) { io.unobserve(e.target); render(e.target); } });
	}, { rootMargin: '200px' }) : null;

	function scan() {
		document.querySelectorAll('canvas.ng-aerial:not([data-done]):not([data-seen])').forEach(function (cv) {
			cv.setAttribute('data-seen', '1');
			if (io) io.observe(cv); else render(cv);
		});
	}

	var t = 0;
	new MutationObserver(function () { clearTimeout(t); t = setTimeout(scan, 60); }).observe(document.documentElement, { childList: true, subtree: true });
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan); else scan();
	window.uxnAerial = { scan: scan, render: render };
})();
