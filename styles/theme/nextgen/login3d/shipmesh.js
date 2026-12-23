// Decoder for the ship models of the login scene (".mesh"), made from the game's own ships.
// Layout: u32 magic, u32 vertex count n, u32 index count m, f32 min[3], f32 size[3], then n * 3 u16 quantised positions,
// n * 3 i8 normals, n * 4 u8 (sRGB colour, light 0/255), padding to 2 bytes and m u16 indices.
import * as THREE from './vendor/three/build/three.module.min.js';

const cache = new Map();

/** Fetches and decodes a ship. Resolves to an indexed BufferGeometry with normals, linear vertex colours and a glow attribute. */
export function loadShip(url) {
	if (!cache.has(url)) {
		cache.set(url, fetch(url).then((r) => {
			if (!r.ok) throw new Error(`loadShip: ${url} ${r.status}`);
			return r.arrayBuffer();
		}).then(decodeShip));
	}
	return cache.get(url);
}

export function decodeShip(buf) {
	const dv = new DataView(buf), n = dv.getUint32(4, true), m = dv.getUint32(8, true), f = (i) => dv.getFloat32(12 + i * 4, true);
	let o = 36;
	const q = new Uint16Array(buf, o, n * 3); o += n * 6;
	const nn = new Int8Array(buf, o, n * 3); o += n * 3;
	const c = new Uint8Array(buf, o, n * 4); o += n * 4; o += o % 2;
	const idx = new Uint16Array(buf, o, m);
	const pos = new Float32Array(n * 3), nor = new Float32Array(n * 3), col = new Float32Array(n * 3), glow = new Float32Array(n), tmp = new THREE.Color();
	for (let i = 0; i < n * 3; i++) { pos[i] = f(i % 3) + q[i] / 65535 * f(3 + i % 3); nor[i] = nn[i] / 127; }
	for (let i = 0; i < n; i++) { tmp.setRGB(c[i * 4] / 255, c[i * 4 + 1] / 255, c[i * 4 + 2] / 255, THREE.SRGBColorSpace); col.set([tmp.r, tmp.g, tmp.b], i * 3); glow[i] = c[i * 4 + 3] / 255; }
	const g = new THREE.BufferGeometry();
	g.setAttribute('position', new THREE.BufferAttribute(pos, 3)); g.setAttribute('normal', new THREE.BufferAttribute(nor, 3));
	g.setAttribute('color', new THREE.BufferAttribute(col, 3)); g.setAttribute('glow', new THREE.BufferAttribute(glow, 1));
	g.setIndex(new THREE.BufferAttribute(idx, 1)); g.computeBoundingBox();
	return g;
}
