// Procedural textures for the ultimateXnova login scene. Everything is drawn into 2D canvases
// once at startup; nothing is downloaded. Apart from makeGlowTexture() this needs <canvas>.

import * as THREE from './vendor/three/build/three.module.min.js';

/** Key colour of the page (admin centre > design), [r, g, b]: tubes, room light and displays take it. */
export const ACCENT = (() => {
	try {
		const c = getComputedStyle(document.documentElement).getPropertyValue('--ng-a').split(',').map(Number);
		if (c.length === 3 && c.every((v) => v >= 0 && v <= 255)) return c;
	} catch (e) { /* no page, for example when the scene is exported */ }
	return [255, 128, 0];
})();

export const hasCanvas = typeof document !== 'undefined';

function mulberry32(a) {
	return function () {
		a |= 0; a = a + 0x6D2B79F5 | 0;
		let t = Math.imul(a ^ a >>> 15, 1 | a);
		t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
		return ((t ^ t >>> 14) >>> 0) / 4294967296;
	};
}

function canvas(w, h = w) {
	const c = document.createElement('canvas');
	c.width = w; c.height = h;
	return c;
}

/**
 * Worn, panelled sci-fi metal. Returns three tiling textures:
 *   map        base colour (sRGB)
 *   ormMap     G = roughness, B = metalness (glTF layout, usable for both slots), R = wear noise
 *   normalMap  tangent-space normals derived from a height canvas (seams, rivets, brushing)
 * The texture is meant to cover about 3 x 3 m.
 */
export function makeHullTextures(S = 1024, seed = 11) {
	const rnd = mulberry32(seed);
	const k = S / 1024;
	const ca = canvas(S), cr = canvas(S), ch = canvas(S);
	const A = ca.getContext('2d', { willReadFrequently: true }), R = cr.getContext('2d'), H = ch.getContext('2d', { willReadFrequently: true });
	const rm = (rough, metal, a = 1) => `rgba(0,${Math.round(rough * 255)},${Math.round(metal * 255)},${a})`;
	const grey = (v, a = 1) => { const b = Math.round(v * 255); return `rgba(${b},${b},${b},${a})`; };
	const pick = (list) => list[Math.floor(rnd() * list.length)];
	/** Runs a drawing function nine times so that whatever crosses an edge wraps around. */
	const wrapped = (ctxs, fn) => {
		for (const c of ctxs) for (const dx of [-S, 0, S]) for (const dy of [-S, 0, S]) {
			c.save(); c.translate(dx, dy); fn(c); c.restore();
		}
	};

	// --- seams: what shows between the panels
	A.fillStyle = '#0e0f11'; A.fillRect(0, 0, S, S);
	R.fillStyle = rm(0.9, 0.2); R.fillRect(0, 0, S, S);
	H.fillStyle = grey(0.18); H.fillRect(0, 0, S, S);

	// --- panel layout by recursive splitting (stays inside the tile, so it wraps cleanly)
	const panels = [];
	(function split(x, y, w, h, depth) {
		const min = 105 * k;
		const canSplit = depth > 0 && (w > min * 2 || h > min * 2) && (depth > 2 || rnd() < 0.8);
		if (!canSplit) { panels.push({ x, y, w, h }); return; }
		const r = 0.36 + rnd() * 0.28;
		if (w > h * (0.8 + rnd() * 0.4)) { const c = Math.round(w * r); split(x, y, c, h, depth - 1); split(x + c, y, w - c, h, depth - 1); }
		else { const c = Math.round(h * r); split(x, y, w, c, depth - 1); split(x, y + c, w, h - c, depth - 1); }
	})(0, 0, S, S, 5);

	const KINDS = [
		{ name: 'steel', rgb: [142, 147, 153], rough: 0.4, metal: 0.92, w: 3 },
		{ name: 'gun', rgb: [92, 101, 111], rough: 0.36, metal: 0.9, w: 3 },
		{ name: 'dark', rgb: [56, 60, 66], rough: 0.6, metal: 0.4, w: 3 },
		{ name: 'warm', rgb: [98, 80, 64], rough: 0.64, metal: 0.35, w: 2 },
		{ name: 'olive', rgb: [80, 84, 78], rough: 0.6, metal: 0.4, w: 1.5 },
	];
	const kindPool = KINDS.flatMap((kd) => Array(Math.round(kd.w * 2)).fill(kd));
	const gap = Math.max(1.5, 3 * k);

	for (const p of panels) {
		const kd = p.kind = pick(kindPool);
		const j = 0.85 + rnd() * 0.3;
		const [r, g, b] = kd.rgb.map((v) => Math.round(Math.min(255, v * j)));
		const x = p.x + gap, y = p.y + gap, w = p.w - 2 * gap, h = p.h - 2 * gap;
		A.fillStyle = `rgb(${r},${g},${b})`; A.fillRect(x, y, w, h);
		R.fillStyle = rm(kd.rough + (rnd() - 0.5) * 0.1, kd.metal); R.fillRect(x, y, w, h);
		H.fillStyle = grey(0.58 + rnd() * 0.08); H.fillRect(x, y, w, h);
		// soft vertical shading inside each panel: slightly darker towards the bottom
		const sh = A.createLinearGradient(0, y, 0, y + h);
		sh.addColorStop(0, 'rgba(255,255,255,0.05)'); sh.addColorStop(1, 'rgba(0,0,0,0.16)');
		A.fillStyle = sh; A.fillRect(x, y, w, h);
	}

	// --- brushed finish: one-pixel rows plus longer streaks (rows tile horizontally by nature)
	for (let y = 0; y < S; y++) {
		const a = rnd() - 0.5;
		A.fillStyle = a > 0 ? `rgba(255,255,255,${a * 0.09})` : `rgba(0,0,0,${-a * 0.13})`;
		A.fillRect(0, y, S, 1);
		H.fillStyle = a > 0 ? grey(1, a * 0.07) : grey(0, -a * 0.07);
		H.fillRect(0, y, S, 1);
	}
	for (let i = 0; i < 520; i++) {
		const y = Math.floor(rnd() * S), x = rnd() * S, len = (40 + rnd() * 320) * k, a = rnd() - 0.45;
		for (const dx of [0, -S]) {
			A.fillStyle = a > 0 ? `rgba(255,255,255,${a * 0.1})` : `rgba(0,0,0,${-a * 0.16})`;
			A.fillRect(x + dx, y, len, 1);
			R.fillStyle = rm(a > 0 ? 0.25 : 0.75, 0.8, 0.12);
			R.fillRect(x + dx, y, len, 1);
		}
	}

	// --- per-panel details
	const rivet = (x, y, r, slot) => {
		A.fillStyle = 'rgba(0,0,0,0.5)'; A.beginPath(); A.arc(x + r * 0.35, y + r * 0.45, r * 1.25, 0, 7); A.fill();
		A.fillStyle = '#7c8289'; A.beginPath(); A.arc(x, y, r, 0, 7); A.fill();
		A.fillStyle = 'rgba(255,255,255,0.45)'; A.beginPath(); A.arc(x - r * 0.3, y - r * 0.35, r * 0.42, 0, 7); A.fill();
		R.fillStyle = rm(0.3, 1); R.beginPath(); R.arc(x, y, r, 0, 7); R.fill();
		const g = H.createRadialGradient(x, y, 0, x, y, r * 1.15);
		g.addColorStop(0, grey(1)); g.addColorStop(0.6, grey(0.9)); g.addColorStop(1, grey(0.6, 0));
		H.fillStyle = g; H.beginPath(); H.arc(x, y, r * 1.15, 0, 7); H.fill();
		if (slot) {
			const a = rnd() * Math.PI;
			for (const c of [A, H]) {
				c.strokeStyle = c === A ? 'rgba(0,0,0,0.7)' : grey(0.45); c.lineWidth = Math.max(1, 1.4 * k);
				c.beginPath(); c.moveTo(x - Math.cos(a) * r * 0.8, y - Math.sin(a) * r * 0.8); c.lineTo(x + Math.cos(a) * r * 0.8, y + Math.sin(a) * r * 0.8); c.stroke();
			}
		}
	};
	const roundRect = (c, x, y, w, h, r) => {
		c.beginPath(); c.moveTo(x + r, y); c.arcTo(x + w, y, x + w, y + h, r); c.arcTo(x + w, y + h, x, y + h, r); c.arcTo(x, y + h, x, y, r); c.arcTo(x, y, x + w, y, r); c.closePath();
	};
	const STENCILS = ['UXN-07', '04', 'A-12', 'LOCK', 'VENT 3', 'EVA', 'O2', '21', 'DECK 2', 'NO STEP'];
	let hazards = 0, labels = 0;

	for (const p of panels) {
		const x = p.x + gap, y = p.y + gap, w = p.w - 2 * gap, h = p.h - 2 * gap;
		const painted = p.kind.metal < 0.6;

		// edge wear: paint and oxide rubbed off along the borders
		const wear = (x0, y0, x1, y1) => {
			const len = Math.hypot(x1 - x0, y1 - y0), n = Math.floor(len / (9 * k));
			for (let i = 0; i < n; i++) {
				if (rnd() > (painted ? 0.62 : 0.4)) continue;
				const t0 = i / n, t1 = Math.min(1, t0 + (0.5 + rnd() * 1.6) / n), wd = (1 + rnd() * (painted ? 3.2 : 1.8)) * k;
				for (const c of [A, R]) {
					c.strokeStyle = c === A ? `rgba(${185 + rnd() * 40 | 0},${190 + rnd() * 35 | 0},${198 + rnd() * 30 | 0},${0.35 + rnd() * 0.45})` : rm(0.2, 1, 0.85);
					c.lineWidth = wd; c.lineCap = 'round';
					c.beginPath(); c.moveTo(x0 + (x1 - x0) * t0, y0 + (y1 - y0) * t0); c.lineTo(x0 + (x1 - x0) * t1, y0 + (y1 - y0) * t1); c.stroke();
				}
			}
		};
		const e = 1.5 * k;
		wear(x + e, y + e, x + w - e, y + e); wear(x + e, y + h - e, x + w - e, y + h - e);
		wear(x + e, y + e, x + e, y + h - e); wear(x + w - e, y + e, x + w - e, y + h - e);
		// chipped paint
		if (painted) for (let i = 0; i < 7; i++) {
			const cx = x + rnd() * w, cy = y + (rnd() < 0.5 ? rnd() * 14 * k : h - rnd() * 14 * k), r = (1.5 + rnd() * 4) * k;
			for (const c of [A, R]) {
				c.fillStyle = c === A ? 'rgba(170,176,184,0.75)' : rm(0.25, 1, 0.9);
				c.beginPath();
				for (let a = 0; a < 6; a++) c.lineTo(cx + Math.cos(a) * r * (0.5 + rnd()), cy + Math.sin(a) * r * (0.4 + rnd() * 0.8));
				c.fill();
			}
		}

		const roll = rnd();
		const big = w > 120 * k && h > 90 * k;
		if (roll < 0.16 && big) {
			// vent slats
			const n = Math.max(3, Math.floor((h * 0.55) / (13 * k))), vw = w * 0.62, vx = x + (w - vw) / 2, vy = y + (h - n * 13 * k) / 2;
			for (let i = 0; i < n; i++) {
				const sy = vy + i * 13 * k;
				A.fillStyle = '#060708'; roundRect(A, vx, sy, vw, 6 * k, 3 * k); A.fill();
				A.fillStyle = 'rgba(255,255,255,0.16)'; A.fillRect(vx + 2 * k, sy + 7 * k, vw - 4 * k, 1.2 * k);
				R.fillStyle = rm(0.95, 0.1); roundRect(R, vx, sy, vw, 6 * k, 3 * k); R.fill();
				H.fillStyle = grey(0.05); roundRect(H, vx, sy, vw, 6 * k, 3 * k); H.fill();
			}
		} else if (roll < 0.34 && big) {
			// access hatch with slotted screws
			const m = 16 * k;
			for (const c of [A, H]) {
				c.strokeStyle = c === A ? 'rgba(0,0,0,0.7)' : grey(0.25); c.lineWidth = 2.6 * k;
				roundRect(c, x + m, y + m, w - 2 * m, h - 2 * m, 9 * k); c.stroke();
			}
			A.strokeStyle = 'rgba(255,255,255,0.12)'; A.lineWidth = k; roundRect(A, x + m + 2 * k, y + m + 2 * k, w - 2 * m, h - 2 * m, 9 * k); A.stroke();
			for (const [sx, sy] of [[x + m + 11 * k, y + m + 11 * k], [x + w - m - 11 * k, y + m + 11 * k], [x + m + 11 * k, y + h - m - 11 * k], [x + w - m - 11 * k, y + h - m - 11 * k]]) rivet(sx, sy, 4.2 * k, true);
		} else if (roll < 0.42 && hazards < 2 && w > 150 * k) {
			// hazard band along the lower edge
			hazards++;
			const bh = 24 * k, by = y + h - bh - 9 * k;
			A.save(); A.beginPath(); A.rect(x + 9 * k, by, w - 18 * k, bh); A.clip();
			A.fillStyle = '#b98a10'; A.fillRect(x, by, w, bh);
			A.fillStyle = '#15130f';
			for (let sx = x - bh; sx < x + w; sx += 30 * k) { A.beginPath(); A.moveTo(sx, by + bh); A.lineTo(sx + bh, by); A.lineTo(sx + bh + 15 * k, by); A.lineTo(sx + 15 * k, by + bh); A.fill(); }
			for (let i = 0; i < 50; i++) { A.fillStyle = rnd() < 0.5 ? 'rgba(70,74,80,0.7)' : 'rgba(0,0,0,0.35)'; A.fillRect(x + rnd() * w, by + rnd() * bh, (2 + rnd() * 14) * k, (1 + rnd() * 2) * k); }
			A.restore();
			R.fillStyle = rm(0.72, 0.08); R.fillRect(x + 9 * k, by, w - 18 * k, bh);
		}

		// rivets along the top and bottom edge, or just in the corners
		if (w > 70 * k && h > 60 * k && rnd() < 0.8) {
			const inset = 11 * k, rr = (3.2 + rnd() * 1.3) * k;
			const n = rnd() < 0.55 ? Math.max(1, Math.round(w / (58 * k))) : 1;
			for (let i = 0; i <= n; i++) {
				const rx = x + inset + (w - 2 * inset) * i / n;
				rivet(rx, y + inset, rr); rivet(rx, y + h - inset, rr);
			}
		}

		// stencilled markings
		if (rnd() < 0.22 && w > 110 * k && h > 70 * k) {
			const txt = pick(STENCILS), size = (20 + rnd() * 16) * k;
			const tx = x + 18 * k + rnd() * Math.max(0, w - 150 * k), ty = y + h * (0.35 + rnd() * 0.3);
			for (const c of [A, R]) {
				c.font = `bold ${size}px "Arial Narrow", "Roboto Condensed", Arial, sans-serif`;
				c.textBaseline = 'middle';
				c.fillStyle = c === A ? `rgba(206,212,214,${0.5 + rnd() * 0.25})` : rm(0.7, 0.05, 0.9);
				c.fillText(txt, tx, ty);
			}
			// wear the paint off again
			for (let i = 0; i < 26; i++) { A.fillStyle = `rgba(${p.kind.rgb.join(',')},0.75)`; A.fillRect(tx + rnd() * size * txt.length * 0.6, ty - size / 2 + rnd() * size, (2 + rnd() * 9) * k, (0.8 + rnd() * 1.6) * k); }
		} else if (rnd() < 0.1 && labels < 3 && w > 90 * k) {
			// small orange data plate
			labels++;
			const lx = x + 16 * k + rnd() * (w - 90 * k), ly = y + 20 * k + rnd() * Math.max(0, h - 60 * k);
			A.fillStyle = '#b4560d'; A.fillRect(lx, ly, 46 * k, 15 * k);
			A.fillStyle = 'rgba(20,10,0,0.75)';
			for (let i = 0; i < 3; i++) A.fillRect(lx + 4 * k, ly + (3 + i * 4) * k, (14 + rnd() * 22) * k, 1.6 * k);
			R.fillStyle = rm(0.55, 0.1); R.fillRect(lx, ly, 46 * k, 15 * k);
			H.fillStyle = grey(0.68); H.fillRect(lx, ly, 46 * k, 15 * k);
		}

		// grime running down from the upper seam, some of it rusty
		if (rnd() < 0.7) {
			const n = 2 + Math.floor(rnd() * 5);
			for (let i = 0; i < n; i++) {
				const dx = x + 6 * k + rnd() * (w - 12 * k), len = Math.min(h - 6 * k, (25 + rnd() * 120) * k), wd = (2 + rnd() * 7) * k;
				const rust = rnd() < 0.3;
				const g = A.createLinearGradient(0, y, 0, y + len);
				g.addColorStop(0, rust ? `rgba(110,52,18,${0.25 + rnd() * 0.3})` : `rgba(6,6,7,${0.25 + rnd() * 0.3})`); g.addColorStop(1, 'rgba(0,0,0,0)');
				A.fillStyle = g; A.fillRect(dx, y, wd, len);
				const g2 = R.createLinearGradient(0, y, 0, y + len);
				g2.addColorStop(0, rm(0.95, 0.15, 0.7)); g2.addColorStop(1, rm(0.95, 0.15, 0));
				R.fillStyle = g2; R.fillRect(dx, y, wd, len);
			}
		}
	}

	// --- scratches (bright, smooth metal showing through)
	for (let i = 0; i < 170; i++) {
		const x = rnd() * S, y = rnd() * S, a = rnd() < 0.6 ? (rnd() - 0.5) * 0.5 : rnd() * Math.PI, len = (12 + rnd() * rnd() * 150) * k;
		const alpha = 0.12 + rnd() * 0.33, lw = (0.6 + rnd() * 0.9) * k;
		wrapped([A, R, H], (c) => {
			c.strokeStyle = c === A ? `rgba(214,220,226,${alpha})` : c === R ? rm(0.18, 1, 0.55) : grey(0.42, 0.35);
			c.lineWidth = lw; c.lineCap = 'round';
			c.beginPath(); c.moveTo(x, y); c.lineTo(x + Math.cos(a) * len, y + Math.sin(a) * len); c.stroke();
		});
	}

	// --- large soft grime and oil patches
	for (let i = 0; i < 64; i++) {
		const x = rnd() * S, y = rnd() * S, r = (30 + rnd() * 150) * k, alpha = 0.1 + rnd() * 0.26, warm = rnd() < 0.25;
		wrapped([A, R], (c) => {
			const g = c.createRadialGradient(x, y, 0, x, y, r);
			g.addColorStop(0, c === A ? (warm ? `rgba(60,34,14,${alpha})` : `rgba(5,6,7,${alpha})`) : rm(0.92, 0.25, alpha * 1.6));
			g.addColorStop(1, c === A ? 'rgba(5,6,7,0)' : rm(0.92, 0.25, 0));
			c.fillStyle = g; c.fillRect(x - r, y - r, 2 * r, 2 * r);
		});
	}

	// --- fingerprints and wipe marks: roughness only
	for (let i = 0; i < 46; i++) {
		const x = rnd() * S, y = rnd() * S, rx = (14 + rnd() * 46) * k, ry = rx * (0.35 + rnd() * 0.5), rot = rnd() * Math.PI, glossy = rnd() < 0.55;
		wrapped([R], (c) => {
			c.translate(x, y); c.rotate(rot); c.scale(1, ry / rx);
			const g = c.createRadialGradient(0, 0, 0, 0, 0, rx);
			g.addColorStop(0, rm(glossy ? 0.22 : 0.8, 0.75, 0.3)); g.addColorStop(1, rm(glossy ? 0.22 : 0.8, 0.75, 0));
			c.fillStyle = g; c.fillRect(-rx, -rx, 2 * rx, 2 * rx);
		});
	}

	// --- red channel of the ORM map: tileable blotchy noise. The hull shader uses it to break
	//     up the edge wear and the grime (glTF keeps occlusion there, which stays unused).
	{
		const NS = 256, nc = canvas(NS), ng = nc.getContext('2d'), nimg2 = ng.createImageData(NS, NS), nd2 = nimg2.data;
		const octaves = [[8, 0.5], [20, 0.3], [56, 0.2]].map(([cells, amp]) => ({ cells, amp, grid: Float32Array.from({ length: cells * cells }, () => rnd()) }));
		for (let y = 0; y < NS; y++) for (let x = 0; x < NS; x++) {
			let v = 0;
			for (const o of octaves) {
				const fx = x / NS * o.cells, fy = y / NS * o.cells, x0 = Math.floor(fx), y0 = Math.floor(fy);
				let tx = fx - x0, ty = fy - y0; tx = tx * tx * (3 - 2 * tx); ty = ty * ty * (3 - 2 * ty);
				const x1 = (x0 + 1) % o.cells, y1 = (y0 + 1) % o.cells, g = o.grid;
				v += o.amp * ((g[y0 * o.cells + x0] * (1 - tx) + g[y0 * o.cells + x1] * tx) * (1 - ty) + (g[y1 * o.cells + x0] * (1 - tx) + g[y1 * o.cells + x1] * tx) * ty);
			}
			const i = (y * NS + x) * 4;
			nd2[i] = v * 255; nd2[i + 1] = 0; nd2[i + 2] = 0; nd2[i + 3] = 255;
		}
		ng.putImageData(nimg2, 0, 0);
		R.globalCompositeOperation = 'lighter';
		R.drawImage(nc, 0, 0, S, S);
		R.globalCompositeOperation = 'source-over';
	}

	// --- fine grain, then the normal map from the height canvas
	const img = A.getImageData(0, 0, S, S), d = img.data;
	for (let i = 0; i < d.length; i += 4) {
		const n = (rnd() - 0.5) * 14;
		d[i] += n; d[i + 1] += n; d[i + 2] += n;
	}
	A.putImageData(img, 0, 0);

	const hd = H.getImageData(0, 0, S, S).data;
	const cn = canvas(S), N = cn.getContext('2d'), nimg = N.createImageData(S, S), nd = nimg.data;
	const strength = 3.2;
	const hAt = (x, y) => hd[(((y + S) % S) * S + ((x + S) % S)) * 4] / 255;
	for (let y = 0; y < S; y++) for (let x = 0; x < S; x++) {
		// two-pixel taps soften the bevels a little
		const dx = (hAt(x + 1, y) - hAt(x - 1, y)) * 0.6 + (hAt(x + 2, y) - hAt(x - 2, y)) * 0.2;
		const dy = (hAt(x, y + 1) - hAt(x, y - 1)) * 0.6 + (hAt(x, y + 2) - hAt(x, y - 2)) * 0.2;
		// canvas y runs downwards, texture v upwards: flip the green channel
		const nx = -dx * strength, ny = dy * strength;
		const inv = 1 / Math.sqrt(nx * nx + ny * ny + 1);
		const i = (y * S + x) * 4;
		nd[i] = (nx * inv * 0.5 + 0.5) * 255; nd[i + 1] = (ny * inv * 0.5 + 0.5) * 255; nd[i + 2] = (inv * 0.5 + 0.5) * 255; nd[i + 3] = 255;
	}
	N.putImageData(nimg, 0, 0);

	const tex = (c, srgb, name) => {
		const t = new THREE.CanvasTexture(c);
		t.name = name;
		t.wrapS = t.wrapT = THREE.RepeatWrapping;
		t.colorSpace = srgb ? THREE.SRGBColorSpace : THREE.NoColorSpace;
		return t;
	};
	return { map: tex(ca, true, 'hull_basecolor'), ormMap: tex(cr, false, 'hull_orm'), normalMap: tex(cn, false, 'hull_normal') };
}

/** 2 x 2 atlas of small instrument displays (dim orange / cyan UI on near-black). */
export function makeScreenTexture(S = 256, seed = 3) {
	const rnd = mulberry32(seed);
	const c = canvas(S), g = c.getContext('2d'), h = S / 2;
	const ORANGE = `rgb(${ACCENT.join()})`, CYAN = '#5fd2e8';
	for (let cell = 0; cell < 4; cell++) {
		const ox = (cell % 2) * h, oy = Math.floor(cell / 2) * h;
		g.save(); g.beginPath(); g.rect(ox, oy, h, h); g.clip(); g.translate(ox, oy);
		g.fillStyle = '#03090d'; g.fillRect(0, 0, h, h);
		g.strokeStyle = 'rgba(95,210,232,0.12)'; g.lineWidth = 1;
		for (let i = 8; i < h; i += 12) { g.beginPath(); g.moveTo(i, 0); g.lineTo(i, h); g.moveTo(0, i); g.lineTo(h, i); g.stroke(); }
		const main = cell % 2 ? CYAN : ORANGE, alt = cell % 2 ? ORANGE : CYAN;
		g.fillStyle = main; g.fillRect(6, 6, h * 0.45, 5);
		g.fillStyle = alt; g.fillRect(h - 26, 6, 20, 5);
		if (cell === 0 || cell === 3) {
			// bar graph
			for (let i = 0; i < 9; i++) { const bh = 8 + rnd() * (h * 0.45); g.fillStyle = i === 6 ? alt : main; g.globalAlpha = 0.85; g.fillRect(8 + i * 12, h - 12 - bh, 8, bh); }
			g.globalAlpha = 1;
		} else {
			// radar rings and a trace
			g.strokeStyle = main; g.lineWidth = 1.5;
			for (const r of [14, 28, 42]) { g.beginPath(); g.arc(h * 0.38, h * 0.58, r, 0, 7); g.stroke(); }
			g.strokeStyle = alt; g.beginPath();
			for (let x = 0; x < h * 0.4; x += 4) g.lineTo(h * 0.58 + x, h * 0.55 + Math.sin(x * 0.4) * 12 * rnd());
			g.stroke();
		}
		for (let i = 0; i < 5; i++) { g.fillStyle = `rgba(200,235,240,${0.35 + rnd() * 0.4})`; g.fillRect(h * 0.58, 20 + i * 6, 10 + rnd() * 34, 2.5); }
		g.restore();
	}
	// scanlines
	g.fillStyle = 'rgba(0,0,0,0.28)';
	for (let y = 0; y < S; y += 3) g.fillRect(0, y, S, 1);
	const t = new THREE.CanvasTexture(c);
	t.name = 'screens'; t.colorSpace = THREE.SRGBColorSpace;
	return t;
}

/** Radial falloff used for halos, light shafts and dust (plain data, works without a canvas). */
export function makeGlowTexture(N = 64) {
	const data = new Uint8Array(N * N * 4);
	for (let y = 0; y < N; y++) for (let x = 0; x < N; x++) {
		const dx = (x + 0.5) / N * 2 - 1, dy = (y + 0.5) / N * 2 - 1;
		const v = Math.round(Math.pow(Math.max(0, 1 - Math.hypot(dx, dy)), 2.2) * 255), i = (y * N + x) * 4;
		data[i] = data[i + 1] = data[i + 2] = v; data[i + 3] = 255;
	}
	const tex = new THREE.DataTexture(data, N, N, THREE.RGBAFormat);
	tex.name = 'glow';
	tex.magFilter = tex.minFilter = THREE.LinearFilter;
	tex.needsUpdate = true;
	return tex;
}

/**
 * Animated displays for the wall consoles on the left: radar sweep, live graph, scrolling log.
 * One 384 px canvas; cells are pixel rects [x, y, w, h]. Call update(t) to redraw.
 */
export const CONSOLE_CELLS = { radar: [0, 0, 256, 192], graph: [0, 200, 256, 176], log: [264, 0, 112, 191] };
export const CONSOLE_SIZE = 384;

/** UV rect [u0, u1, v0, v1] of a console cell (the texture is flipped in Y). */
export function consoleUV(name) {
	const [x, y, w, h] = CONSOLE_CELLS[name], S = CONSOLE_SIZE;
	return [x / S, (x + w) / S, 1 - (y + h) / S, 1 - y / S];
}

export function makeConsoleScreens() {
	const S = CONSOLE_SIZE, c = canvas(S), g = c.getContext('2d');
	const tex = new THREE.CanvasTexture(c);
	tex.name = 'console_screens'; tex.colorSpace = THREE.SRGBColorSpace;
	const rnd = mulberry32(17);
	const blips = Array.from({ length: 7 }, () => [rnd() * 2 * Math.PI, 0.25 + rnd() * 0.7]);
	const hash = (n) => { const s = Math.sin(n * 91.7 + 3.1) * 43758.5453; return s - Math.floor(s); };
	const CYAN = '95,210,232', ORANGE = ACCENT.join();
	const cell = (name) => {
		const [x, y, w, h] = CONSOLE_CELLS[name];
		g.save(); g.beginPath(); g.rect(x, y, w, h); g.clip(); g.translate(x, y);
		g.fillStyle = '#02080b'; g.fillRect(0, 0, w, h);
		g.strokeStyle = `rgba(${CYAN},0.1)`; g.lineWidth = 1;
		for (let i = 8; i < Math.max(w, h); i += 16) { g.beginPath(); g.moveTo(i, 0); g.lineTo(i, h); g.moveTo(0, i); g.lineTo(w, i); g.stroke(); }
		return [w, h];
	};

	function update(t) {
		g.fillStyle = '#000'; g.fillRect(0, 0, S, S);
		g.font = 'bold 11px monospace';

		// radar with a sweep and blips that fade after the sweep passed
		let [w, h] = cell('radar');
		const cx = w * 0.4, cy = h * 0.55, R = h * 0.4, a = t * 1.1;
		g.strokeStyle = `rgba(${CYAN},0.4)`;
		for (const r of [0.33, 0.66, 1]) { g.beginPath(); g.arc(cx, cy, R * r, 0, 7); g.stroke(); }
		g.beginPath(); g.moveTo(cx - R, cy); g.lineTo(cx + R, cy); g.moveTo(cx, cy - R); g.lineTo(cx, cy + R); g.stroke();
		for (let i = 0; i < 12; i++) {
			g.fillStyle = `rgba(${CYAN},${0.28 * (1 - i / 12)})`;
			g.beginPath(); g.moveTo(cx, cy); g.arc(cx, cy, R, a - (i + 1) * 0.07, a - i * 0.07); g.fill();
		}
		for (const [ba, br] of blips) {
			const age = (((a - ba) % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI), k = 1 - age / 4;
			if (k <= 0) continue;
			g.fillStyle = `rgba(${ORANGE},${k})`;
			g.fillRect(cx + Math.cos(ba) * R * br - 2.5, cy + Math.sin(ba) * R * br - 2.5, 5, 5);
		}
		g.fillStyle = `rgb(${ORANGE})`; g.fillRect(6, 6, w * 0.4, 5);
		g.fillStyle = `rgba(${CYAN},0.9)`; g.fillText('NAV', w * 0.78, 22);
		g.fillStyle = 'rgba(200,235,240,0.8)';
		g.fillText(String(1200 + Math.round(40 * Math.sin(t * 0.3))), w * 0.78, 40);
		g.fillText(`${(97 + 2 * Math.sin(t * 0.7)).toFixed(1)}%`, w * 0.78, 56);
		for (let i = 0; i < 5; i++) { g.fillStyle = `rgba(200,235,240,${0.3 + 0.4 * hash(i)})`; g.fillRect(w * 0.78, 70 + i * 9, 12 + hash(i + 9) * 34, 3); }
		g.restore();

		// live line graph and a bar row underneath
		[w, h] = cell('graph');
		g.strokeStyle = `rgb(${CYAN})`; g.lineWidth = 1.6; g.beginPath();
		for (let i = 0; i <= w; i += 3) {
			const u = i * 0.05 + t * 1.8;
			const v = Math.sin(u) * 0.5 + Math.sin(u * 2.3 + 1) * 0.25 + (hash(Math.floor(u * 2)) - 0.5) * 0.3;
			g.lineTo(i, h * 0.4 - v * h * 0.22);
		}
		g.stroke();
		for (let i = 0; i < 14; i++) {
			const bh = (0.25 + 0.75 * Math.abs(Math.sin(t * (0.8 + hash(i) * 1.5) + i))) * h * 0.3;
			g.fillStyle = i === 9 ? `rgba(${ORANGE},0.9)` : `rgba(${CYAN},0.75)`;
			g.fillRect(8 + i * 17, h - 8 - bh, 11, bh);
		}
		g.fillStyle = `rgb(${ORANGE})`; g.fillRect(6, 6, w * 0.3, 5);
		g.fillStyle = 'rgba(200,235,240,0.8)'; g.fillText('PWR', w - 34, 14);
		g.restore();

		// log lines scrolling upwards
		[w, h] = cell('log');
		const rowH = 10, s = t * 12, first = Math.floor(s / rowH), off = s - first * rowH;
		for (let r = 0; r <= h / rowH + 1; r++) {
			const n = first + r, y = r * rowH - off + 4;
			g.fillStyle = hash(n * 3.7) < 0.12 ? `rgba(${ORANGE},0.9)` : `rgba(200,235,240,${0.35 + 0.4 * hash(n * 1.3)})`;
			g.fillRect(6, y, 8, 3);
			g.fillRect(18, y, 10 + hash(n) * (w - 34), 3);
		}
		g.restore();

		// scanlines
		g.fillStyle = 'rgba(0,0,0,0.25)';
		for (let y = 0; y < S; y += 3) g.fillRect(0, y, S, 1);
		tex.needsUpdate = true;
	}
	update(0);
	return { texture: tex, update };
}

/**
 * Worn window pane: hairline scratches that catch the starlight, wipe marks, dust, grime that
 * collects towards the frame, a few pits and one small crack. Transparent RGBA, drawn once;
 * the pane mesh maps it square over the octagonal glass. `sun` is the screen direction of the
 * bright star (x right, y up), scratches facing it come out brighter.
 */
export function makeGlassWear(S = 1024, seed = 23, sun = { x: 0.7, y: 0.7 }) {
	const rnd = mulberry32(seed), c = canvas(S), g = c.getContext('2d');
	const C = S / 2, R = S / 2;
	const lit = (x, y) => 0.55 + 0.45 * Math.max(0, ((x - C) * sun.x - (y - C) * sun.y) / R);

	// faint fogging, stronger where the starlight hits the glass
	let gr = g.createRadialGradient(C + sun.x * R * 0.55, C - sun.y * R * 0.55, 0, C + sun.x * R * 0.55, C - sun.y * R * 0.55, R * 1.1);
	gr.addColorStop(0, 'rgba(185,205,235,0.07)'); gr.addColorStop(1, 'rgba(185,205,235,0.015)');
	g.fillStyle = gr; g.fillRect(0, 0, S, S);

	// grime collecting towards the frame: soft gradient plus blotches near the edge
	gr = g.createRadialGradient(C, C, R * 0.55, C, C, R * 1.02);
	gr.addColorStop(0, 'rgba(20,16,12,0)'); gr.addColorStop(0.7, 'rgba(26,20,14,0.3)'); gr.addColorStop(1, 'rgba(18,13,9,0.75)');
	g.fillStyle = gr; g.fillRect(0, 0, S, S);
	for (let i = 0; i < 900; i++) {
		const a = rnd() * Math.PI * 2, r = R * (0.72 + 0.3 * Math.pow(rnd(), 0.5));
		const x = C + Math.cos(a) * r, y = C + Math.sin(a) * r, s = 4 + rnd() * 26 * (r / R);
		gr = g.createRadialGradient(x, y, 0, x, y, s);
		gr.addColorStop(0, `rgba(${30 + rnd() * 20 | 0},${24 + rnd() * 12 | 0},16,${0.06 + rnd() * 0.12})`); gr.addColorStop(1, 'rgba(20,16,12,0)');
		g.fillStyle = gr; g.fillRect(x - s, y - s, s * 2, s * 2);
	}

	// haze: the glass fogs up a little towards the frame, brighter on the side the star lights
	gr = g.createRadialGradient(C, C, R * 0.5, C, C, R * 1.0);
	gr.addColorStop(0, 'rgba(170,190,215,0)'); gr.addColorStop(0.55, 'rgba(170,190,215,0.05)'); gr.addColorStop(0.85, 'rgba(175,195,220,0.13)'); gr.addColorStop(1, 'rgba(180,198,222,0.2)');
	g.fillStyle = gr; g.fillRect(0, 0, S, S);
	for (let i = 0; i < 160; i++) {
		const a = rnd() * Math.PI * 2, r = R * (0.78 + 0.22 * rnd());
		const x = C + Math.cos(a) * r, y = C + Math.sin(a) * r, s = 40 + rnd() * 110;
		gr = g.createRadialGradient(x, y, 0, x, y, s);
		gr.addColorStop(0, `rgba(180,198,222,${(0.025 + rnd() * 0.04) * lit(x, y)})`); gr.addColorStop(1, 'rgba(180,198,222,0)');
		g.fillStyle = gr; g.fillRect(x - s, y - s, s * 2, s * 2);
	}

	// wipe marks: wide, very faint arcs where someone cleaned the glass
	g.lineCap = 'round';
	for (let i = 0; i < 7; i++) {
		const cx = C + (rnd() - 0.5) * R * 0.8, cy = C + (rnd() - 0.2) * R * 0.9, rr = R * (0.35 + rnd() * 0.5);
		const a0 = Math.PI * (1.05 + rnd() * 0.3), a1 = a0 + Math.PI * (0.35 + rnd() * 0.35);
		for (let k = 0; k < 14; k++) {
			g.strokeStyle = `rgba(200,212,228,${0.006 + rnd() * 0.012})`;
			g.lineWidth = 3 + rnd() * 12;
			g.beginPath(); g.arc(cx, cy, rr + (k - 7) * 5, a0, a1); g.stroke();
		}
	}
	// smudges and dried drops
	for (let i = 0; i < 26; i++) {
		const x = rnd() * S, y = rnd() * S, s = 20 + rnd() * 90;
		g.save(); g.translate(x, y); g.rotate(rnd() * Math.PI); g.scale(1, 0.4 + rnd() * 0.6);
		gr = g.createRadialGradient(0, 0, 0, 0, 0, s);
		gr.addColorStop(0, `rgba(205,215,230,${0.02 + rnd() * 0.04})`); gr.addColorStop(1, 'rgba(205,215,230,0)');
		g.fillStyle = gr; g.beginPath(); g.arc(0, 0, s, 0, Math.PI * 2); g.fill(); g.restore();
	}
	for (let i = 0; i < 40; i++) {
		const x = rnd() * S, y = S * (0.15 + rnd() * 0.85), r = 2 + rnd() * 7;
		g.strokeStyle = `rgba(215,222,235,${0.05 + rnd() * 0.08})`; g.lineWidth = 0.8 + rnd();
		g.beginPath(); g.ellipse(x, y, r, r * (0.8 + rnd() * 0.3), rnd() * 3, 0, Math.PI * 2); g.stroke();
	}

	// scratches: lots of hairlines, some groups of parallel ones, a few long curved ones
	const scratch = (x, y, len, ang, w, al, bend = 0) => {
		const x1 = x + Math.cos(ang) * len, y1 = y + Math.sin(ang) * len;
		const mx = (x + x1) / 2 - Math.sin(ang) * bend, my = (y + y1) / 2 + Math.cos(ang) * bend;
		g.strokeStyle = `rgba(225,235,250,${Math.min(0.3, al * 0.5 * lit(mx, my))})`; g.lineWidth = w * 0.85;
		g.beginPath(); g.moveTo(x, y); g.quadraticCurveTo(mx, my, x1, y1); g.stroke();
	};
	for (let i = 0; i < 900; i++) scratch(rnd() * S, rnd() * S, 4 + Math.pow(rnd(), 2) * 70, rnd() * Math.PI * 2, 0.5 + rnd() * 0.6, 0.05 + rnd() * 0.14);
	for (let i = 0; i < 16; i++) {
		const x = rnd() * S, y = rnd() * S, ang = rnd() * Math.PI, n = 4 + rnd() * 10 | 0, len = 40 + rnd() * 160;
		for (let k = 0; k < n; k++) scratch(x + Math.sin(ang) * k * (2 + rnd() * 3), y - Math.cos(ang) * k * (2 + rnd() * 3), len * (0.5 + rnd() * 0.5), ang + (rnd() - 0.5) * 0.04, 0.6, 0.08 + rnd() * 0.12);
	}
	for (let i = 0; i < 10; i++) scratch(rnd() * S, rnd() * S, 150 + rnd() * 380, rnd() * Math.PI * 2, 0.8 + rnd() * 0.8, 0.16 + rnd() * 0.16, (rnd() - 0.5) * 120);

	// dust specks and small pits from micrometeorites
	for (let i = 0; i < 2600; i++) {
		const x = rnd() * S, y = rnd() * S, r = 0.4 + Math.pow(rnd(), 3) * 1.8, light = rnd() < 0.6;
		g.fillStyle = light ? `rgba(220,228,240,${0.05 + rnd() * 0.14})` : `rgba(15,12,10,${0.1 + rnd() * 0.2})`;
		g.beginPath(); g.arc(x, y, r, 0, Math.PI * 2); g.fill();
	}
	for (let i = 0; i < 14; i++) {
		const x = rnd() * S, y = rnd() * S, r = 2 + rnd() * 4;
		g.strokeStyle = `rgba(230,238,250,${0.14 + rnd() * 0.12})`; g.lineWidth = 1;
		g.beginPath(); g.arc(x, y, r, 0, Math.PI * 2); g.stroke();
		g.fillStyle = 'rgba(10,10,12,0.35)'; g.beginPath(); g.arc(x, y, r * 0.5, 0, Math.PI * 2); g.fill();
		for (let k = 0; k < 4; k++) scratch(x, y, r + rnd() * 10, rnd() * Math.PI * 2, 0.6, 0.3);
	}

	// one small crack star near the lower left edge, with branches
	const cx = C - R * 0.52, cy = C + R * 0.5;
	g.fillStyle = 'rgba(235,240,250,0.5)'; g.beginPath(); g.arc(cx, cy, 3, 0, Math.PI * 2); g.fill();
	const crack = (x, y, ang, len, depth) => {
		let px = x, py = y;
		g.beginPath(); g.moveTo(px, py);
		const steps = 6 + rnd() * 6 | 0;
		for (let s = 0; s < steps; s++) {
			ang += (rnd() - 0.5) * 0.5;
			px += Math.cos(ang) * len / steps; py += Math.sin(ang) * len / steps;
			g.lineTo(px, py);
			if (depth > 0 && rnd() < 0.18) { g.stroke(); crack(px, py, ang + (rnd() < 0.5 ? -1 : 1) * (0.5 + rnd() * 0.6), len * 0.4, depth - 1); g.beginPath(); g.moveTo(px, py); }
		}
		g.stroke();
	};
	for (let k = 0; k < 7; k++) {
		g.strokeStyle = `rgba(230,238,250,${0.3 + rnd() * 0.2})`; g.lineWidth = 0.9;
		crack(cx, cy, k / 7 * Math.PI * 2 + rnd() * 0.5, 30 + rnd() * 90, 2);
	}
	g.strokeStyle = 'rgba(230,238,250,0.18)'; g.lineWidth = 0.8;
	g.beginPath(); g.arc(cx, cy, 14 + rnd() * 6, 0, Math.PI * 2); g.stroke();

	const t = new THREE.CanvasTexture(c);
	t.name = 'glass_wear'; t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4;
	return t;
}
