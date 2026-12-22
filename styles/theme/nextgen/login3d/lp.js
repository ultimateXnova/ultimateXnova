// Decoder for the game's ".lp" low-poly ship models (one colour per triangle).
// Layout: u32 magic, u32 triangle count n, f32 min[3], f32 size[3],
// then n * 9 u16 quantised positions and n * 3 u8 sRGB colours.
import * as THREE from './vendor/three/build/three.module.min.js';

const cache = new Map();

/** Fetches and decodes an .lp file. Resolves to a non-indexed BufferGeometry with linear vertex colours. */
export function loadLP(url) {
	if (!cache.has(url)) {
		cache.set(url, fetch(url).then((r) => {
			if (!r.ok) throw new Error(`loadLP: ${url} ${r.status}`);
			return r.arrayBuffer();
		}).then(decodeLP));
	}
	return cache.get(url);
}

export function decodeLP(buf) {
	const dv = new DataView(buf), n = dv.getUint32(4, true);
	const mn = [dv.getFloat32(8, true), dv.getFloat32(12, true), dv.getFloat32(16, true)];
	const sz = [dv.getFloat32(20, true), dv.getFloat32(24, true), dv.getFloat32(28, true)];
	const q = new Uint16Array(buf, 32, n * 9), c = new Uint8Array(buf, 32 + n * 18, n * 3);
	const pos = new Float32Array(n * 9), col = new Float32Array(n * 9), tmp = new THREE.Color();
	for (let i = 0; i < n * 9; i++) pos[i] = mn[i % 3] + q[i] / 65535 * sz[i % 3];
	for (let t = 0; t < n; t++) {
		tmp.setRGB(c[t * 3] / 255, c[t * 3 + 1] / 255, c[t * 3 + 2] / 255, THREE.SRGBColorSpace);
		for (let v = 0; v < 3; v++) col.set([tmp.r, tmp.g, tmp.b], t * 9 + v * 3);
	}
	const g = new THREE.BufferGeometry();
	g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
	g.setAttribute('color', new THREE.BufferAttribute(col, 3));
	g.computeBoundingBox();
	return g;
}
