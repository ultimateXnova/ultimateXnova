// ultimateXnova login background - 3D recreation of the spaceship interior.
// Geometry is built procedurally from primitives and textures are drawn at startup
// (see textures.js); there are no model or image downloads.
//
// Exports:
//   mount(canvas, options)  start rendering into a <canvas> (browser only)
//   buildScene(options)     build the THREE.Scene graph (works in Node too, then untextured)
//   exportGLB()             ArrayBuffer of the static interior as binary glTF
//   getStats()              triangle / vertex counts per mesh
//
// If the page contains <canvas data-uxn-login-3d>, the scene mounts itself. Loaded as scene.js?lib=1 it only offers the functions.
// options.room({ parts, camera, renderer }) furnishes the cabin for another view (what is outside the window is up to it, too);
// the function it returns is called for every picture with (t, turn).

import * as THREE from './vendor/three/build/three.module.min.js';
import { ACCENT, hasCanvas, makeHullTextures, makeScreenTexture, makeGlowTexture, makeConsoleScreens, consoleUV, makeGlassWear } from './textures.js';
import { loadShip } from './shipmesh.js';

// Light of the tubes: orange as it comes, or worked out from the key colour of the page
const LAMP = (() => {
	const own = ACCENT.join() !== '255,128,0', c = new THREE.Color().setRGB(ACCENT[0] / 255, ACCENT[1] / 255, ACCENT[2] / 255, THREE.SRGBColorSpace);
	if (!own) return { light: c, glow: new THREE.Color(0xff4000), dim: new THREE.Color(0x4a2206), full: new THREE.Color(1, 0.2, 0), glass: [1, 0.32, 0.05], hot: [1.7, 1.5, 1.25], wall: [1, 0.29, 0.022], dust: [1, 0.82, 0.62] };
	const top = Math.max(c.r, c.g, c.b, 0.001), n = [c.r / top, c.g / top, c.b / top], rgb = (f) => new THREE.Color(...n.map(f));
	return { light: c, glow: rgb((v) => v ** 1.5), dim: rgb((v) => v * 0.07), full: rgb((v) => v), glass: n.map((v) => 0.08 + 0.92 * v), hot: n.map((v) => 1.2 + 0.5 * v), wall: n, dust: n.map((v) => 0.62 + 0.38 * v) };
})();

const CAM_Z = 6.4;            // camera distance from the window plane (z = 0)
const WALL_Z = 1.8;           // bulkhead the tunnel opens into
const T_FAR = 2.25;           // tunnel apothem at the window
const T_NEAR = 2.5;           // tunnel apothem at the bulkhead
const DRIFT_PERIOD = 80;      // seconds, same as the CSS moveAnimation
const PULSE_PERIOD = 7;       // seconds, same as the CSS fadeAnimation
const UVS = 1 / 3;            // the hull texture covers 3 x 3 m
const SUN_AZ = 15, SUN_EL = 14; // bright star outside, degrees right / up of the window axis
const SPEED = 14;             // forward speed of the ship, scene units per second
const SIDE_X = 7.4;           // right side wall, the camera turns to it for the registration
const TERM = { y: 0.15, z: CAM_Z, w: 4.6, h: 2.9 }; // terminal on the side wall (z = straight right of the camera)

const DEG = Math.PI / 180;
const V3 = (x, y, z) => new THREE.Vector3(x, y, z);
const RGB = (r, g, b) => new THREE.Color().setRGB(r, g, b);
const dirOf = (az, el) => V3(Math.cos(el) * Math.sin(az), Math.sin(el), -Math.cos(el) * Math.cos(az));
const SUN_DIR = dirOf(SUN_AZ * DEG, SUN_EL * DEG);

// ---------------------------------------------------------------- utilities

function mulberry32(a) {
	return function () {
		a |= 0; a = a + 0x6D2B79F5 | 0;
		let t = Math.imul(a ^ a >>> 15, 1 | a);
		t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
		return ((t ^ t >>> 14) >>> 0) / 4294967296;
	};
}

const _e1 = V3(), _e2 = V3(), _n = V3(), _p = V3();
const _m = new THREE.Matrix4(), _q = new THREE.Quaternion(), _s = V3(1, 1, 1);

/** Box-projection UV for a point on a face whose normal is mostly along one axis. */
function boxUV(p, nx, ny, nz) {
	const ax = Math.abs(nx), ay = Math.abs(ny), az = Math.abs(nz);
	if (az >= ax && az >= ay) return [nz > 0 ? p.x : -p.x, p.y];
	if (ax >= ay) return [nx > 0 ? -p.z : p.z, p.y];
	return [p.x, ny > 0 ? -p.z : p.z];
}

/**
 * Collects parts into one indexed geometry with these vertex attributes:
 *   position, normal   smooth across bevels and tubes, hard across real edges
 *   color              tint x baked ambient occlusion
 *   uv                 box projection in the part's local space, random offset per part
 *   aux                x = edge wear (1 on bevels and corners), y = ambient occlusion
 */
class Soup {
	constructor(seed = 1) { this.p = []; this.n = []; this.c = []; this.t = []; this.x = []; this.i = []; this.rnd = mulberry32(seed); }

	get count() { return this.p.length / 3; }
	get triangles() { return this.i.length / 3; }

	_v(pos, nrm, col, ao, tu, tv, edge) {
		this.p.push(pos.x, pos.y, pos.z);
		this.n.push(nrm.x, nrm.y, nrm.z);
		this.c.push(col.r * ao, col.g * ao, col.b * ao);
		this.t.push(tu, tv);
		this.x.push(Math.min(1, Math.max(0, edge)), ao);
		return this.p.length / 3 - 1;
	}

	/**
	 * Box with rounded edges and corners (one bevel segment, smooth normals).
	 * options: r bevel radius, ao(localPoint) darkening, skip e.g. '-z' to leave a face out,
	 * wear 0..1 strength of the edge wear.
	 */
	rbox(sx, sy, sz, matrix, col, { r = 0.03, ao, skip, wear = 1 } = {}) {
		const h = [sx / 2, sy / 2, sz / 2];
		r = Math.min(r, 0.45 * Math.min(sx, sy, sz));
		const ou = this.rnd() * 9, ov = this.rnd() * 9;
		const raw = [0, 0, 0], nrm = V3(), pos = V3(), rawV = V3();
		for (const [k, s, i, j] of Soup.FACES) {
			if (skip === (s > 0 ? '+' : '-') + 'xyz'[k]) continue;
			const ki = [-h[i], -h[i] + r, h[i] - r, h[i]], kj = [-h[j], -h[j] + r, h[j] - r, h[j]];
			const base = this.count;
			const fn = [0, 0, 0]; fn[k] = s;
			for (let b = 0; b < 4; b++) for (let a = 0; a < 4; a++) {
				raw[k] = s * h[k]; raw[i] = ki[a]; raw[j] = kj[b];
				let dx = 0, dy = 0, dz = 0;
				const cx = Math.min(h[0] - r, Math.max(-h[0] + r, raw[0])), cy = Math.min(h[1] - r, Math.max(-h[1] + r, raw[1])), cz = Math.min(h[2] - r, Math.max(-h[2] + r, raw[2]));
				dx = raw[0] - cx; dy = raw[1] - cy; dz = raw[2] - cz;
				const len = Math.hypot(dx, dy, dz) || 1;
				nrm.set(dx / len, dy / len, dz / len);
				pos.set(cx + nrm.x * r, cy + nrm.y * r, cz + nrm.z * r);
				rawV.set(raw[0], raw[1], raw[2]);
				const onEdge = (a === 0 || a === 3) || (b === 0 || b === 3);
				const [tu, tv] = boxUV(rawV, fn[0], fn[1], fn[2]);
				const f = ao ? ao(rawV) : 1;
				pos.applyMatrix4(matrix); nrm.transformDirection(matrix);
				this._v(pos, nrm, col, f, tu * UVS + ou, tv * UVS + ov, (onEdge ? 1 : 0.06) * wear);
			}
			for (let b = 0; b < 3; b++) for (let a = 0; a < 3; a++) {
				const v0 = base + b * 4 + a;
				this.i.push(v0, v0 + 1, v0 + 5, v0, v0 + 5, v0 + 4);
			}
		}
	}

	/**
	 * Adds any geometry. Normals are recomputed with a crease angle, so bevels, tubes and
	 * cylinders shade smoothly while real edges stay hard; the spread of the smoothed
	 * normals gives the edge-wear value.
	 */
	add(geometry, matrix, col, { ao, wear = 1, crease = 62 } = {}) {
		const g = geometry.index ? geometry.toNonIndexed() : geometry;
		const P = g.attributes.position.array, nT = P.length / 9;
		const an = new Float32Array(nT * 3), un = new Float32Array(nT * 3);
		const at = new Map(), keys = new Array(nT * 3);
		for (let f = 0; f < nT; f++) {
			const o = f * 9;
			_e1.set(P[o + 3] - P[o], P[o + 4] - P[o + 1], P[o + 5] - P[o + 2]);
			_e2.set(P[o + 6] - P[o], P[o + 7] - P[o + 1], P[o + 8] - P[o + 2]);
			_n.crossVectors(_e1, _e2);
			an[f * 3] = _n.x; an[f * 3 + 1] = _n.y; an[f * 3 + 2] = _n.z;
			_n.normalize();
			un[f * 3] = _n.x; un[f * 3 + 1] = _n.y; un[f * 3 + 2] = _n.z;
			for (let j = 0; j < 3; j++) {
				const key = Math.round(P[o + j * 3] * 5000) + '_' + Math.round(P[o + j * 3 + 1] * 5000) + '_' + Math.round(P[o + j * 3 + 2] * 5000);
				keys[f * 3 + j] = key;
				const list = at.get(key);
				if (list) list.push(f); else at.set(key, [f]);
			}
		}
		const cosC = Math.cos(crease * DEG), ou = this.rnd() * 9, ov = this.rnd() * 9;
		const local = new Map(), nrm = V3(), pos = V3();
		for (let f = 0; f < nT; f++) {
			const fx = un[f * 3], fy = un[f * 3 + 1], fz = un[f * 3 + 2];
			if (fx === 0 && fy === 0 && fz === 0) continue; // degenerate triangle (e.g. the pole of a lathe)
			for (let j = 0; j < 3; j++) {
				const key = keys[f * 3 + j];
				let nx = 0, ny = 0, nz = 0, minDot = 1;
				for (const o of at.get(key)) {
					const d = fx * un[o * 3] + fy * un[o * 3 + 1] + fz * un[o * 3 + 2];
					if (d > cosC) { nx += an[o * 3]; ny += an[o * 3 + 1]; nz += an[o * 3 + 2]; if (d < minDot) minDot = d; }
				}
				nrm.set(nx, ny, nz).normalize();
				const vkey = key + '|' + Math.round(nrm.x * 40) + '_' + Math.round(nrm.y * 40) + '_' + Math.round(nrm.z * 40) + '|' + (Math.abs(fz) >= Math.abs(fx) && Math.abs(fz) >= Math.abs(fy) ? (fz > 0 ? 0 : 1) : Math.abs(fx) >= Math.abs(fy) ? (fx > 0 ? 2 : 3) : (fy > 0 ? 4 : 5));
				let id = local.get(vkey);
				if (id === undefined) {
					pos.set(P[f * 9 + j * 3], P[f * 9 + j * 3 + 1], P[f * 9 + j * 3 + 2]);
					const [tu, tv] = boxUV(pos, fx, fy, fz);
					const a = ao ? ao(pos) : 1;
					let e = Math.min(1, Math.max(0, (0.985 - minDot) / 0.26));
					e = e * e * (3 - 2 * e) * wear;
					if (matrix) { pos.applyMatrix4(matrix); nrm.transformDirection(matrix); }
					id = this._v(pos, nrm, col, a, tu * UVS + ou, tv * UVS + ov, e);
					local.set(vkey, id);
				}
				this.i.push(id);
			}
		}
		if (g !== geometry) g.dispose();
		geometry.dispose();
	}

	/** Flat quad a-b-c-d facing `target`, textured in the planar frame { o, u, v, ou, ov }. */
	quad(a, b, c, d, col, target, frame, ao = [1, 1, 1, 1]) {
		_n.crossVectors(_e1.subVectors(b, a), _e2.subVectors(c, a)).normalize();
		let pts = [a, b, c, d], f = ao;
		if (_n.dot(_e1.subVectors(target, a)) < 0) { pts = [a, d, c, b]; f = [ao[0], ao[3], ao[2], ao[1]]; _n.negate(); }
		const base = this.count;
		for (let i = 0; i < 4; i++) {
			_e2.subVectors(pts[i], frame.o);
			this._v(pts[i], _n, col, f[i], _e2.dot(frame.u) * UVS + frame.ou, _e2.dot(frame.v) * UVS + frame.ov, 0);
		}
		this.i.push(base, base + 1, base + 2, base, base + 2, base + 3);
	}

	build() {
		const geo = new THREE.BufferGeometry();
		const q16 = (arr) => Uint16Array.from(arr, (v) => Math.round(Math.min(1, Math.max(0, v)) * 65535));
		geo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(this.p), 3));
		geo.setAttribute('normal', new THREE.BufferAttribute(new Float32Array(this.n), 3));
		geo.setAttribute('color', new THREE.BufferAttribute(q16(this.c), 3, true));
		geo.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(this.t), 2));
		geo.setAttribute('aux', new THREE.BufferAttribute(Uint8Array.from(this.x, (v) => Math.round(Math.min(1, Math.max(0, v)) * 255)), 2, true));
		geo.setIndex(new THREE.BufferAttribute(this.count > 65535 ? new Uint32Array(this.i) : new Uint16Array(this.i), 1));
		geo.computeBoundingSphere();
		return geo;
	}
}
// face axis k, sign, and the two in-plane axes i, j with i x j = sign * k
Soup.FACES = [[0, 1, 1, 2], [0, -1, 2, 1], [1, 1, 2, 0], [1, -1, 0, 2], [2, 1, 0, 1], [2, -1, 1, 0]];

/** Plain list of textured, coloured quads (halos, light shafts, screens). */
class Quads {
	constructor() { this.p = []; this.t = []; this.c = []; }

	quad(o, ax, ay, x0, x1, y0, y1, u0, u1, v0, v1, col) {
		const P = (x, y) => o.clone().addScaledVector(ax, x).addScaledVector(ay, y);
		const a = P(x0, y0), b = P(x1, y0), c = P(x1, y1), d = P(x0, y1);
		for (const [p, u, v] of [[a, u0, v0], [b, u1, v0], [c, u1, v1], [a, u0, v0], [c, u1, v1], [d, u0, v1]]) {
			this.p.push(p.x, p.y, p.z); this.t.push(u, v); this.c.push(col.r, col.g, col.b);
		}
	}

	build() {
		const geo = new THREE.BufferGeometry();
		geo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(this.p), 3));
		geo.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(this.t), 2));
		geo.setAttribute('color', new THREE.BufferAttribute(new Float32Array(this.c), 3));
		geo.computeBoundingSphere();
		return geo;
	}
}

// ambient-occlusion presets: the side of a part that touches its support is darkened
const aoBaseZ = (p) => (p.z < 0 ? 0.38 : 1);      // boxes standing on the bulkhead
const aoBaseY = (p) => (p.y > 0 ? 0.38 : 1);      // boxes standing on a tunnel panel

function zMatrix(x, y, z, rotZ) {
	_q.setFromAxisAngle(V3(0, 0, 1), rotZ);
	return new THREE.Matrix4().compose(V3(x, y, z), _q, _s);
}

/** Plain box of size (sx, sy, sz) rotated around Z and moved to (x, y, z). */
function boxZ(soup, sx, sy, sz, x, y, z, rotZ, col, ao = aoBaseZ) {
	soup.add(new THREE.BoxGeometry(sx, sy, sz), zMatrix(x, y, z, rotZ), col, { ao });
}

/** Rounded box, same placement. The face that sits on the support is left out. */
function rboxZ(soup, sx, sy, sz, x, y, z, rotZ, col, r = 0.035, ao = aoBaseZ, skip = '-z') {
	soup.rbox(sx, sy, sz, zMatrix(x, y, z, rotZ), col, { r, ao, skip });
}

/** Cylinder between two points. */
function rod(soup, from, to, radius, sides, col, opt) {
	const dir = to.clone().sub(from);
	const len = dir.length();
	_q.setFromUnitVectors(V3(0, 1, 0), dir.normalize());
	_m.compose(from.clone().add(to).multiplyScalar(0.5), _q, _s);
	soup.add(new THREE.CylinderGeometry(radius, radius, len, sides, 1, false), _m.clone(), col, opt);
}

/** Bent tube through a list of points (cables, pipes). */
function tube(soup, points, radius, sides, segments, col, wear = 0) {
	soup.add(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(points), segments, radius, sides, false), null, col, { wear });
}

function octagon(apothem) {
	const r = apothem / Math.cos(22.5 * DEG), pts = [];
	for (let k = 0; k < 8; k++) pts.push(new THREE.Vector2(Math.cos((22.5 + 45 * k) * DEG) * r, Math.sin((22.5 + 45 * k) * DEG) * r));
	return pts;
}

function circle(r, n) {
	const pts = [];
	for (let k = 0; k < n; k++) pts.push(new THREE.Vector2(Math.cos(k / n * 2 * Math.PI) * r, Math.sin(k / n * 2 * Math.PI) * r));
	return pts;
}

function roundedRect(cx, cy, w, h, r, seg = 6) {
	const pts = [];
	const corners = [[cx + w / 2 - r, cy + h / 2 - r, 0], [cx - w / 2 + r, cy + h / 2 - r, 90], [cx - w / 2 + r, cy - h / 2 + r, 180], [cx + w / 2 - r, cy - h / 2 + r, 270]];
	for (const [x, y, a0] of corners) {
		for (let i = 0; i <= seg; i++) {
			const a = (a0 + 90 * i / seg) * DEG;
			pts.push(new THREE.Vector2(x + Math.cos(a) * r, y + Math.sin(a) * r));
		}
	}
	return pts;
}

/**
 * Ring (outer outline with one hole) extruded towards +z over `depth`, with rounded
 * (two-segment) bevels on all edges. The back of the ring sits at local z = -bevel.
 */
function ringGeometry(outer, inner, depth, bevel = 0.035) {
	const shape = new THREE.Shape(outer);
	shape.holes.push(new THREE.Path(inner));
	const b = Math.min(bevel, depth * 0.3);
	return new THREE.ExtrudeGeometry(shape, { depth: depth - 2 * b, bevelEnabled: true, bevelThickness: b, bevelSize: b, bevelOffset: -b, bevelSegments: 2, curveSegments: 1 });
}

// ---------------------------------------------------------------- interior

// Vertex tints. They multiply the base-colour texture, so they sit near white.
const HULL = {
	dark: [0.5, 0.52, 0.56], mid: [0.8, 0.82, 0.86], steel: [0.62, 0.76, 0.9], brown: [0.9, 0.7, 0.54], rust: [1, 0.62, 0.4],
	frame: [0.82, 0.9, 1], port: [1, 1, 1], bare: [0.3, 0.31, 0.34], rubber: [0.14, 0.14, 0.16],
};

function buildInterior(seed = 7) {
	const rnd = mulberry32(seed);
	const hull = new Soup(seed + 1);
	const strips = new Soup(seed + 2);
	const glow = new Quads(), screens = new Quads(), consoles = new Quads();
	const stripList = [];
	// status LEDs: own random stream, so the rest of the layout stays the same
	const ledRnd = mulberry32(seed + 9), leds = [];
	// fewer LEDs towards the window: most near the middle are dropped, the outer walls keep more
	const ledKeep = mulberry32(seed + 77);
	const led = (p, type = Math.floor(ledRnd() * 4)) => {
		const r = Math.hypot(p.x, p.y), keep = r < 2.7 ? 0.15 : r < 3.4 ? 0.4 : 0.7;
		if (ledKeep() < keep) leds.push({ p, type });
	};
	const col = (t) => RGB(t[0], t[1], t[2]);
	const tint = (t, lo = 0.75, hi = 1.15) => col(t).multiplyScalar(lo + rnd() * (hi - lo));
	const pick = (...list) => list[Math.floor(rnd() * list.length)];
	// extruded rings: back face at z, front face at z + depth
	const ring = (outer, inner, depth, z, c, bevel = 0.035) => {
		const b = Math.min(bevel, depth * 0.3);
		hull.add(ringGeometry(outer, inner, depth, bevel), new THREE.Matrix4().makeTranslation(0, 0, z + b), c, { ao: (p) => (p.z < 1e-3 ? 0.42 : 1) });
	};
	const WHITE = RGB(1, 1, 1);

	const apo = (z) => T_FAR + (T_NEAR - T_FAR) * z / WALL_Z;
	const edge = (z) => 2 * apo(z) * Math.tan(22.5 * DEG);
	const radial = (k) => V3(Math.cos(k * 45 * DEG), Math.sin(k * 45 * DEG), 0);
	const tangent = (k) => V3(-Math.sin(k * 45 * DEG), Math.cos(k * 45 * DEG), 0);

	/** Box on the inside of tunnel panel k (0 = right, 2 = top, ...) at depth z; r > 0 rounds it. */
	const panelBox = (k, z, along, thick, deep, c, shift = 0, r = 0) => {
		const a = k * 45 * DEG, rr = apo(z) - thick / 2;
		const x = Math.cos(a) * rr - Math.sin(a) * shift, y = Math.sin(a) * rr + Math.cos(a) * shift;
		if (r > 0) rboxZ(hull, along, thick, deep, x, y, z, a - Math.PI / 2, c, r, aoBaseY, '+y');
		else boxZ(hull, along, thick, deep, x, y, z, a - Math.PI / 2, c, aoBaseY);
	};

	const addStrip = (center, u, n, len, width, halo) => {
		const v = n.clone().cross(u).normalize();
		// a fluorescent tube: milky glass cylinder between two metal end caps, a little off the wall
		const r = width * 0.42, id = stripList.length / 64;
		const m = new THREE.Matrix4().makeBasis(u, v, n).setPosition(center.clone().addScaledVector(n, r * 0.5));
		const glass = new THREE.CylinderGeometry(r, r, len * 0.9, 16, 1, true); glass.rotateZ(-Math.PI / 2);
		strips.add(glass, m, new THREE.Color(id, 1, 0), { wear: 0, crease: 80 });
		for (const sgn of [-1, 1]) {
			const cap = new THREE.CylinderGeometry(r * 1.2, r * 1.2, len * 0.05, 16); cap.rotateZ(-Math.PI / 2); cap.translate(sgn * len * 0.475, 0, 0);
			strips.add(cap, m, new THREE.Color(id, 0, 0), { wear: 0, crease: 80 });
		}
		stripList.push({ center, u, n, v, len, width, halo });
	};

	/** Small display: a textured quad. cell = 0..3 picks one of the four layouts in the atlas. */
	const addScreen = (center, u, v, w, h, cell) => {
		const u0 = (cell % 2) * 0.5, v0 = Math.floor(cell / 2) * 0.5;
		screens.quad(center, u, v, -w / 2, w / 2, -h / 2, h / 2, u0 + 0.02, u0 + 0.48, v0 + 0.02, v0 + 0.48, WHITE);
	};

	const boltZ = new THREE.Matrix4().makeRotationX(Math.PI / 2);
	const bolt = (x, y, z, r = 0.04) => hull.add(new THREE.CylinderGeometry(r * 0.85, r, 0.06, 6), new THREE.Matrix4().makeTranslation(x, y, z).multiply(boltZ), col(HULL.port), { wear: 0.9, crease: 50 });

	/** Grab handle: a bent tube on two feet. */
	const handle = (x, y, z, rotZ, len) => {
		const dx = Math.cos(rotZ) * len / 2, dy = Math.sin(rotZ) * len / 2, h = 0.13;
		tube(hull, [V3(x - dx, y - dy, z), V3(x - dx, y - dy, z + h * 0.8), V3(x - dx * 0.8, y - dy * 0.8, z + h), V3(x + dx * 0.8, y + dy * 0.8, z + h), V3(x + dx, y + dy, z + h * 0.8), V3(x + dx, y + dy, z)], 0.022, 6, 12, col(HULL.port), 0.5);
		for (const s of [-1, 1]) hull.add(new THREE.CylinderGeometry(0.04, 0.045, 0.03, 8), new THREE.Matrix4().makeTranslation(x + s * dx, y + s * dy, z + 0.015).multiply(boltZ), col(HULL.dark), { wear: 0.6 });
	};

	// --- octagonal tunnel leading to the window
	const rF = T_FAR / Math.cos(22.5 * DEG), rN = T_NEAR / Math.cos(22.5 * DEG);
	for (let k = 0; k < 8; k++) {
		const a0 = (k * 45 - 22.5) * DEG, a1 = (k * 45 + 22.5) * DEG;
		const P = (s, t) => {
			const r = rF + (rN - rF) * t, z = WALL_Z * t;
			return V3(Math.cos(a0) * r, Math.sin(a0) * r, z).lerp(V3(Math.cos(a1) * r, Math.sin(a1) * r, z), s);
		};
		const frame = { o: P(0, 0), u: tangent(k), v: P(0.5, 1).sub(P(0.5, 0)).normalize(), ou: rnd() * 9, ov: rnd() * 9 };
		const base = tint(k % 2 ? HULL.brown : HULL.mid, 0.85, 1.05);
		const S = [0, 0.14, 0.86, 1], B = [0, 0.12, 0.5, 0.9, 1];
		const ao = (s, t) => (s === 0 || s === 1 ? 0.36 : 1) * (t === 0 ? 0.5 : t === 1 ? 0.75 : 1);
		for (let b = 0; b < B.length - 1; b++) for (let s = 0; s < 3; s++) {
			hull.quad(P(S[s], B[b]), P(S[s + 1], B[b]), P(S[s + 1], B[b + 1]), P(S[s], B[b + 1]), base, V3(0, 0, WALL_Z * (B[b] + B[b + 1]) / 2), frame,
				[ao(S[s], B[b]), ao(S[s + 1], B[b]), ao(S[s + 1], B[b + 1]), ao(S[s], B[b + 1])]);
		}
		// round struts along the tunnel edges, with collars
		const e0 = V3(Math.cos(a1) * (rF - 0.05), Math.sin(a1) * (rF - 0.05), 0.2), e1 = V3(Math.cos(a1) * (rN - 0.05), Math.sin(a1) * (rN - 0.05), WALL_Z + 0.1);
		rod(hull, e0, e1, 0.1, 12, tint(HULL.steel), { wear: 0.25 });
		for (const t of [0.22, 0.6, 0.93]) {
			const c = e0.clone().lerp(e1, t), d = e1.clone().sub(e0).normalize();
			rod(hull, c.clone().addScaledVector(d, -0.05), c.clone().addScaledVector(d, 0.05), 0.135, 12, col(HULL.frame), { wear: 0.7 });
		}

		if (k % 2 === 0) {
			// louvred cardinal panels
			for (let i = 0; i < 6; i++) {
				const z = 0.36 + i * 0.25;
				if (Math.abs(z - 1.2) < 0.16) continue; // room for the light strip
				panelBox(k, z, edge(z) * 0.86, 0.07, 0.1, tint(HULL.brown, 0.85, 1.1), 0, 0.022);
				panelBox(k, z, 0.06, 0.1, 0.16, col(HULL.dark), -edge(z) * 0.4);
				panelBox(k, z, 0.06, 0.1, 0.16, col(HULL.dark), edge(z) * 0.4);
			}
			const z = 1.2;
			if (k === 0 || k === 4) {
				// side walls stay dark: a few LEDs instead of a light strip
				for (let j = -1; j <= 1; j++) led(radial(k).multiplyScalar(apo(z) - 0.056).addScaledVector(tangent(k), j * 0.09).setZ(z));
			} else {
				addStrip(radial(k).multiplyScalar(apo(z) - 0.06).setZ(z), tangent(k), radial(k).negate(), edge(z) * 0.6, 0.075, 0.34);
			}
			panelBox(k, z, edge(z) * 0.72, 0.05, 0.2, col(HULL.bare));
			panelBox(k, z, 0.07, 0.09, 0.26, col(HULL.frame), -edge(z) * 0.34, 0.02);
			panelBox(k, z, 0.07, 0.09, 0.26, col(HULL.frame), edge(z) * 0.34, 0.02);
		} else {
			// chunkier diagonal panels with equipment boxes
			panelBox(k, 0.98, edge(0.98) * 0.8, 0.12, 0.42, tint(HULL.mid), 0, 0.03);
			const sh = (rnd() - 0.5) * 0.5;
			panelBox(k, 1.45, edge(1.45) * 0.55, 0.22, 0.4, tint(HULL.steel), sh, 0.045);
			const bx = sh + (rnd() < 0.5 ? -0.42 : 0.42);
			panelBox(k, 1.42, edge(1.42) * 0.2, 0.34, 0.26, tint(HULL.dark), bx, 0.04);
			for (let j = 0; j < 3; j++) led(radial(k).multiplyScalar(apo(1.42) - 0.345).addScaledVector(tangent(k), bx).setZ(1.34 + j * 0.06));
			// ribs across the equipment box
			for (const dz of [-0.12, 0, 0.12]) panelBox(k, 1.45 + dz, edge(1.45) * 0.5, 0.25, 0.03, col(HULL.dark), sh);
			const z = 0.5;
			addStrip(radial(k).multiplyScalar(apo(z) - 0.06).setZ(z), tangent(k), radial(k).negate(), edge(z) * 0.56, 0.065, 0.3);
			panelBox(k, z, edge(z) * 0.68, 0.05, 0.18, col(HULL.bare));
			// instrument display on the mid plate
			if (k === 1 || k === 3 || k === 7) {
				const zs = 0.98, r = apo(zs) - 0.2;
				panelBox(k, zs, 0.52, 0.19, 0.3, col(HULL.dark), 0, 0.03);
				addScreen(radial(k).multiplyScalar(r - 0.004).setZ(zs), tangent(k), V3(0, 0, -1), 0.44, 0.22, k % 4);
			}
			// cable running along the panel
			const side = k % 4 === 1 ? 0.62 : -0.62, pts = [];
			for (let i = 0; i <= 5; i++) {
				const zc = 0.25 + i * 0.33, r = apo(zc) - 0.05 - (i % 2 ? 0.07 : 0);
				pts.push(radial(k).multiplyScalar(r).addScaledVector(tangent(k), edge(zc) * side * 0.5 + (i % 2 ? 0.04 : -0.03)).setZ(zc));
			}
			tube(hull, pts, 0.028, 6, 14, col(HULL.rubber));
		}
	}

	// --- window frame (two nested octagonal rings with rounded edges), bolts and mullion blocks
	ring(octagon(2.34), octagon(1.98), 0.3, -0.04, col(HULL.frame), 0.045);
	ring(octagon(2.0), octagon(1.9), 0.1, -0.12, col(HULL.steel), 0.02);
	for (const s of [-1, 1]) for (const x of [-0.42, 0.42]) {
		rboxZ(hull, 0.07, 0.3, 0.12, x, s * 2.12, 0.28, 0, col(HULL.dark), 0.02);
		rboxZ(hull, 0.3, 0.07, 0.12, s * 2.12, x, 0.28, 0, col(HULL.dark), 0.02);
	}
	for (let k = 0; k < 8; k++) for (const s of [-0.62, -0.2, 0.2, 0.62]) {
		const p = radial(k).multiplyScalar(2.17).addScaledVector(tangent(k), s);
		bolt(p.x, p.y, 0.27, 0.032);
	}

	// --- bulkhead around the tunnel mouth, with the two side portholes cut out
	const ports = [-1, 1].map((s) => ({ x: s * 5.6, y: -0.35, s }));
	const wall = new THREE.Shape([new THREE.Vector2(-16, -10), new THREE.Vector2(16, -10), new THREE.Vector2(16, 10), new THREE.Vector2(-16, 10)]);
	wall.holes.push(new THREE.Path(octagon(T_NEAR)));
	for (const p of ports) wall.holes.push(new THREE.Path(roundedRect(p.x, p.y, 1.95, 1.75, 0.5)));
	hull.add(new THREE.ShapeGeometry(wall, 1), new THREE.Matrix4().makeTranslation(0, 0, WALL_Z), col(HULL.bare), { ao: () => 0.55 });
	for (const p of ports) {
		ring(roundedRect(p.x, p.y, 2.6, 2.4, 0.8), roundedRect(p.x, p.y, 1.7, 1.5, 0.42), 1.0, WALL_Z - 0.6, col(HULL.port), 0.07);
		ring(roundedRect(p.x, p.y, 3.0, 2.8, 0.95), roundedRect(p.x, p.y, 2.5, 2.3, 0.75), 0.25, WALL_Z, col(HULL.frame), 0.04);
		// bolts around the porthole frame, a grab handle and a status display below it
		for (const [dx, dy] of [[-1.37, -0.7], [-1.37, 0], [-1.37, 0.7], [1.37, -0.7], [1.37, 0], [1.37, 0.7], [-0.6, 1.27], [0.6, 1.27], [-0.6, -1.27], [0.6, -1.27]]) bolt(p.x + dx, p.y + dy, WALL_Z + 0.27);
		handle(p.x - p.s * 1.02, p.y, WALL_Z + 0.4, Math.PI / 2, 0.8);
		const hx = p.x - p.s * 0.75, hy = p.y - 1.95;
		rboxZ(hull, 0.95, 0.52, 0.85, hx, hy, WALL_Z + 0.425, 0, col(HULL.dark), 0.06);
		rboxZ(hull, 1.05, 0.08, 0.95, hx, hy + 0.3, WALL_Z + 0.475, 0, col(HULL.steel), 0.025);
		addScreen(V3(hx, hy, WALL_Z + 0.856), V3(1, 0, 0), V3(0, 1, 0), 0.8, 0.4, p.s > 0 ? 1 : 2);
	}

	// --- lip of the tunnel mouth and the big circular ring
	ring(octagon(2.76), octagon(T_NEAR), 0.16, WALL_Z, col(HULL.frame), 0.035);
	ring(circle(3.8, 56), circle(3.5, 56), 0.7, WALL_Z, col(HULL.dark), 0.06);
	ring(circle(4.02, 56), circle(3.8, 56), 0.3, WALL_Z, col(HULL.steel), 0.04);
	for (let k = 0; k < 8; k++) {
		const a = (22.5 + k * 45) * DEG;
		rboxZ(hull, 0.5, 0.42, 0.86, Math.cos(a) * 3.66, Math.sin(a) * 3.66, WALL_Z + 0.43, a, tint(HULL.mid), 0.06);
		rboxZ(hull, 0.3, 0.5, 0.06, Math.cos(a) * 3.66, Math.sin(a) * 3.66, WALL_Z + 0.89, a, col(HULL.dark), 0.02);
		const b = (k * 45) * DEG;
		rboxZ(hull, 0.2, 0.7, 0.2, Math.cos(b) * 3.14, Math.sin(b) * 3.14, WALL_Z + 0.1, b, tint(HULL.steel), 0.035);
	}
	for (let i = 0; i < 32; i++) {
		const a = (i + 0.5) / 32 * 2 * Math.PI;
		if (Math.abs(((a / DEG + 22.5) % 45) - 22.5) > 16) continue; // clamps sit there
		bolt(Math.cos(a) * 3.65, Math.sin(a) * 3.65, WALL_Z + 0.72, 0.045);
	}
	for (let i = 0; i < 16; i++) {
		const a = (i + 0.5) / 16 * 2 * Math.PI;
		boxZ(hull, 0.34, 0.1, 0.1, Math.cos(a) * 3.03, Math.sin(a) * 3.03, WALL_Z + 0.05, a, col(HULL.dark));
	}

	// --- side consoles next to the window (left / right, slightly below centre)
	for (const s of [-1, 1]) {
		const r = s * -0.12;
		rboxZ(hull, 0.75, 0.34, 0.6, s * 2.62, -0.5, WALL_Z + 0.15, r, col(HULL.mid), 0.05);
		rboxZ(hull, 0.42, 0.24, 0.3, s * 2.8, -0.18, WALL_Z + 0.25, r, col(HULL.steel), 0.04);
		// no light strip on the side consoles any more, just a row of LEDs
		for (let j = 0; j < 4; j++) led(V3(s * (2.44 + j * 0.1), -0.5 + s * (j * 0.1 - 0.18) * Math.sin(r), WALL_Z + 0.457));
		addScreen(V3(s * 2.8, -0.18, WALL_Z + 0.406), V3(Math.cos(r), Math.sin(r), 0), V3(-Math.sin(r), Math.cos(r), 0), 0.34, 0.17, s > 0 ? 3 : 0);
		// cable from the console down to the ring
		tube(hull, [V3(s * 2.9, -0.66, WALL_Z + 0.3), V3(s * 3.05, -1.0, WALL_Z + 0.34), V3(s * 3.0, -1.5, WALL_Z + 0.2), V3(s * 3.3, -1.9, WALL_Z + 0.16), V3(s * 3.42, -2.3, WALL_Z + 0.5)], 0.03, 6, 14, col(HULL.rubber));
	}

	// --- radial plating on the bulkhead, getting thicker towards the outside
	const inPort = (x, y, pad) => ports.some((p) => Math.abs(x - p.x) < 1.5 + pad && Math.abs(y - p.y) < 1.4 + pad)
		|| ports.some((p) => Math.abs(x - (p.x - p.s * 0.75)) < 0.55 + pad && Math.abs(y - (p.y - 1.95)) < 0.35 + pad);
	const tiers = [[4.06, 4.8, 18], [4.8, 6.1, 22], [6.1, 8, 24], [8, 11, 28], [11, 16, 30]];
	for (const [r0, r1, n] of tiers) {
		const off = rnd() * Math.PI;
		for (let i = 0; i < n; i++) {
			const a = off + i / n * 2 * Math.PI;
			const rm = (r0 + r1) / 2, x = Math.cos(a) * rm, y = Math.sin(a) * rm;
			const rad = (r1 - r0) * (0.86 + rnd() * 0.1), tang = rm * 2 * Math.PI / n * (0.72 + rnd() * 0.22);
			if (inPort(x, y, Math.max(rad, tang) * 0.55)) continue;
			const thick = 0.1 + 0.2 * (rm - 3.9) + rnd() * 0.22;
			const c = tint(pick(HULL.dark, HULL.mid, HULL.steel, HULL.brown, HULL.dark));
			if (rm < 11) rboxZ(hull, rad, tang, thick, x, y, WALL_Z + thick / 2, a, c, Math.min(0.06, thick * 0.4));
			else boxZ(hull, rad, tang, thick, x, y, WALL_Z + thick / 2, a, c);
			const top = WALL_Z + thick;
			const local = (dr, dt) => [Math.cos(a) * (rm + dr) - Math.sin(a) * dt, Math.sin(a) * (rm + dr) + Math.cos(a) * dt];
			if (rnd() < 0.6) {
				const [px, py] = local((rnd() - 0.5) * rad * 0.4, (rnd() - 0.5) * tang * 0.3), h = 0.14 + rnd() * 0.2;
				const c2 = tint(pick(HULL.mid, HULL.steel, HULL.rust));
				if (rm < 8.5) rboxZ(hull, rad * (0.25 + rnd() * 0.3), tang * (0.25 + rnd() * 0.4), h, px, py, top + h / 2, a, c2, 0.035);
				else boxZ(hull, rad * (0.25 + rnd() * 0.3), tang * (0.25 + rnd() * 0.4), h, px, py, top + h / 2, a, c2);
			}
			if (rm < 8.5 && ledRnd() < 0.5) { // a few LEDs near the outer edge of the plate
				const n = 1 + Math.floor(ledRnd() * 3), type = Math.floor(ledRnd() * 4);
				for (let j = 0; j < n; j++) {
					const [px, py] = local(rad * 0.38, -tang * 0.3 + j * 0.07);
					led(V3(px, py, top + 0.012), ledRnd() < 0.7 ? type : Math.floor(ledRnd() * 4));
				}
			}
			if (rnd() < 0.35) { // ribbed vents
				for (let j = -2; j <= 2; j++) {
					const [px, py] = local(j * rad * 0.13, 0);
					boxZ(hull, rad * 0.06, tang * 0.7, 0.08, px, py, top + 0.04, a, col(HULL.frame));
				}
			}
			if (rm < 6.5) { // corner bolts
				for (const [sr, st] of [[-1, -1], [1, -1], [1, 1], [-1, 1]]) {
					const [px, py] = local(sr * (rad / 2 - 0.1), st * (tang / 2 - 0.1));
					bolt(px, py, top + 0.02, 0.035);
				}
			}
			if (rm < 8.5 && rnd() < 0.22) { // grab handle
				const [px, py] = local(rad * 0.3, 0);
				handle(px, py, top, a + Math.PI / 2, Math.min(0.6, tang * 0.5));
			}
		}
	}

	// --- pipe runs arcing over the plating above and below the ring, with flanges and standoffs
	for (const [a0, a1, r, z, rad] of [[52, 128, 4.42, 0.62, 0.075], [58, 122, 4.62, 0.56, 0.05], [232, 308, 4.42, 0.62, 0.075], [238, 302, 4.62, 0.56, 0.05], [-18, 18, 8.4, 1.75, 0.09], [162, 198, 8.4, 1.75, 0.09]]) {
		const at = (t, zz = z) => { const a = (a0 + (a1 - a0) * t) * DEG; return V3(Math.cos(a) * r, Math.sin(a) * r, WALL_Z + zz); };
		const pts = [];
		for (let i = 0; i <= 10; i++) pts.push(at(i / 10));
		// rounded bends down into the wall at both ends
		pts.unshift(at(-0.02, z * 0.55), at(-0.035, 0.02)); pts.reverse();
		pts.unshift(at(1.02, z * 0.55), at(1.035, 0.02)); pts.reverse();
		tube(hull, pts, rad, 10, 36, tint(HULL.steel, 0.9, 1.1), 0.2);
		for (const t of [0.12, 0.37, 0.63, 0.88]) {
			const c = at(t), d = at(t + 0.01).sub(at(t - 0.01)).normalize();
			rod(hull, c.clone().addScaledVector(d, -0.03), c.clone().addScaledVector(d, 0.03), rad * 1.55, 10, col(HULL.frame), { wear: 0.8 });
		}
		for (const t of [0.25, 0.5, 0.75]) {
			const a = (a0 + (a1 - a0) * t) * DEG;
			boxZ(hull, rad * 3.2, rad * 3.2, z + rad, Math.cos(a) * r, Math.sin(a) * r, WALL_Z + (z + rad) / 2, a, col(HULL.dark));
		}
	}

	// --- junction boxes with cables wandering off across the plating
	for (let i = 0; i < 14; i++) {
		const a = rnd() * 2 * Math.PI, r = 4.3 + rnd() * 2.6, x = Math.cos(a) * r, y = Math.sin(a) * r;
		if (inPort(x, y, 0.5)) continue;
		const h = 0.55 + 0.2 * (r - 3.9);
		rboxZ(hull, 0.26, 0.2, h, x, y, WALL_Z + h / 2, a, col(HULL.dark), 0.03);
		boxZ(hull, 0.3, 0.24, 0.03, x, y, WALL_Z + h + 0.015, a, col(HULL.rust));
		led(V3(x, y, WALL_Z + h + 0.042));
		const pts = [V3(x, y, WALL_Z + h * 0.8)];
		let ca = a, cr = r;
		for (let j = 1; j <= 4; j++) {
			ca += (rnd() - 0.5) * 0.22; cr += 0.35 + rnd() * 0.3;
			pts.push(V3(Math.cos(ca) * cr, Math.sin(ca) * cr, WALL_Z + h * (0.8 - j * 0.1) + 0.2 * (cr - r) + (j % 2 ? -0.06 : 0.05)));
		}
		tube(hull, pts, 0.03, 6, 14, col(HULL.rubber));
	}

	// --- round valves / lamp housings
	for (const [x, y] of [[-4.3, -2.45], [4.3, -2.45], [-5.5, -3.0], [5.5, -3.0], [-2.5, 3.6], [2.5, 3.6], [-7.1, 2.8], [7.1, 2.8]]) {
		const lathe = new THREE.LatheGeometry([[0.36, 0], [0.36, 0.1], [0.3, 0.16], [0.3, 0.8], [0.27, 0.88], [0.2, 0.9], [0.2, 0.84], [0, 0.84]].map(([r, h]) => new THREE.Vector2(r, h)), 16);
		hull.add(lathe, new THREE.Matrix4().makeTranslation(x, y, WALL_Z).multiply(boltZ), tint(HULL.mid), { ao: (p) => (p.y < 0.12 ? 0.4 : p.y > 0.86 && Math.hypot(p.x, p.z) < 0.21 ? 0.35 : 1), wear: 0.8, crease: 40 });
		for (let j = 0; j < 6; j++) bolt(x + Math.cos(j * 60 * DEG) * 0.33, y + Math.sin(j * 60 * DEG) * 0.33, WALL_Z + 0.12, 0.022);
	}

	// --- radial light rails in the four corners (two tiers, the outer one for wide screens)
	for (const [deg, r0, r1, top] of [[30, 4.25, 5.6, 0.8], [150, 4.25, 5.6, 0.8], [210, 4.25, 5.6, 0.8], [330, 4.25, 5.6, 0.8],
		[14, 7.0, 9.0, 1.6], [166, 7.0, 9.0, 1.6], [194, 7.0, 9.0, 1.6], [346, 7.0, 9.0, 1.6]]) {
		const a = deg * DEG, rm = (r0 + r1) / 2, len = r1 - r0;
		const dir = V3(Math.cos(a), Math.sin(a), 0);
		rboxZ(hull, len + 0.25, 0.3, top, dir.x * rm, dir.y * rm, WALL_Z + top / 2, a, col(HULL.bare), 0.05);
		for (const e of [-1, 1]) rboxZ(hull, 0.1, 0.38, top + 0.05, dir.x * (rm + e * (len / 2 + 0.1)), dir.y * (rm + e * (len / 2 + 0.1)), WALL_Z + (top + 0.05) / 2, a, col(HULL.frame), 0.03);
		// the rails no longer carry light strips (the sides stay dark); a dark cover instead
		rboxZ(hull, len, 0.12, 0.04, dir.x * rm, dir.y * rm, WALL_Z + top + 0.02, a, col(HULL.rubber), 0.015);
		led(dir.clone().multiplyScalar(r0 + 0.1).setZ(WALL_Z + top + 0.05), 0);
	}

	// --- wall consoles with animated displays, left side only, in the gap between tunnel lip and ring
	const camAt = V3(0, 0, CAM_Z);
	for (const [x, y, z, w, h, cellName] of [[-3.12, 0.74, WALL_Z + 0.78, 0.56, 0.42, 'radar'], [-2.36, 2.3, WALL_Z + 0.78, 0.34, 0.58, 'log'], [-2.36, -2.3, WALL_Z + 0.78, 0.56, 0.385, 'graph']]) {
		const c = V3(x, y, z), n = camAt.clone().sub(c).normalize();
		const u = V3(0, 1, 0).cross(n).normalize(), v = n.clone().cross(u);
		const m = new THREE.Matrix4().makeBasis(u, v, n).setPosition(c);
		// housing with a bezel, a strip of buttons under the screen and a bracket to the wall
		hull.rbox(w + 0.12, h + 0.2, 0.14, m, col(HULL.dark), { r: 0.035, skip: '-z' });
		hull.rbox(w + 0.04, h + 0.04, 0.02, m.clone().multiply(new THREE.Matrix4().makeTranslation(0, 0.04, 0.075)), col(HULL.rubber), { r: 0.01, skip: '-z' });
		for (let j = 0; j < 4; j++) {
			hull.rbox(0.07, 0.04, 0.03, m.clone().multiply(new THREE.Matrix4().makeTranslation(-w / 2 + 0.08 + j * 0.1, -h / 2 - 0.04, 0.075)), col(j === 3 ? HULL.rust : HULL.steel), { r: 0.01, skip: '-z' });
		}
		rod(hull, c.clone().addScaledVector(n, -0.05), V3(x, y, WALL_Z + 0.05), 0.05, 8, col(HULL.frame), { wear: 0.6 });
		const [u0, u1, v0, v1] = consoleUV(cellName);
		consoles.quad(c.clone().addScaledVector(n, 0.092).addScaledVector(v, 0.04), u, v, -w / 2, w / 2, -h / 2, h / 2, u0, u1, v0, v1, WHITE);
		for (let j = 0; j < 3; j++) led(c.clone().addScaledVector(n, 0.08).addScaledVector(u, w / 2 - 0.05 - j * 0.06).addScaledVector(v, -h / 2 - 0.04), j === 0 ? 1 : Math.floor(ledRnd() * 4));
	}

	// --- right side wall: plating between ribs, a big terminal with light tubes, pipes and small consoles.
	// Boxes on it use rotZ = -90 deg: local x runs along -y, local y into the wall (+x), local z along z.
	{
		const X = SIDE_X, Z0 = WALL_Z, Z1 = 22, ROT = -Math.PI / 2;
		const onWall = (sy, sx, sz, y, z, c, r = 0.035, depth = 0) => {
			if (r > 0) rboxZ(hull, sy, sx, sz, X - depth - sx / 2, y, z, ROT, c, r, aoBaseY, '+y');
			else boxZ(hull, sy, sx, sz, X - depth - sx / 2, y, z, ROT, c, aoBaseY);
		};
		const wallGeo = new THREE.PlaneGeometry(Z1 - Z0, 20);
		wallGeo.rotateY(-Math.PI / 2);
		hull.add(wallGeo, new THREE.Matrix4().makeTranslation(X, 0, (Z0 + Z1) / 2), col(HULL.bare), { ao: () => 0.55 });

		const T = TERM, tz0 = T.z - T.w / 2, tz1 = T.z + T.w / 2, ty0 = T.y - T.h / 2, ty1 = T.y + T.h / 2;
		const inTerm = (y, z, pad) => z > tz0 - 0.95 - pad && z < tz1 + 0.95 + pad && y > ty0 - 1.0 - pad && y < ty1 + 1.0 - (-pad);

		// ribs from floor to ceiling, with collars and bolts
		const ribs = [Z0 + 0.35, tz0 - 1.5, tz1 + 1.5, tz1 + 5.0, tz1 + 8.5, tz1 + 12];
		for (const z of ribs) {
			onWall(20, 0.42, 0.5, 0, z, tint(HULL.frame, 0.85, 1.05), 0.06);
			for (const y of [-6.2, -2.6, 2.9, 6.4]) {
				onWall(0.36, 0.52, 0.62, y, z, col(HULL.dark), 0.03);
				for (const dz of [-0.2, 0.2]) bolt(X - 0.53, y, z + dz, 0.03);
			}
		}

		// plating in the bays between the ribs
		for (let b = 0; b < ribs.length - 1; b++) {
			const za = ribs[b] + 0.3, zb = ribs[b + 1] - 0.3;
			let y = -9.6;
			while (y < 9.6) {
				const hgt = 0.9 + rnd() * 1.1, yc = y + hgt / 2;
				let z = za;
				while (z < zb - 0.3) {
					const len = Math.min(zb - z, 0.9 + rnd() * 1.6), zc = z + len / 2;
					if (!inTerm(yc, zc, 0)) {
						const thick = 0.06 + rnd() * 0.2;
						onWall(hgt * 0.92, thick, len * 0.92, yc, zc, tint(pick(HULL.dark, HULL.mid, HULL.steel, HULL.brown, HULL.dark)), Math.min(0.05, thick * 0.4));
						const top = thick;
						if (rnd() < 0.45) onWall(hgt * (0.2 + rnd() * 0.3), 0.1 + rnd() * 0.16, len * (0.2 + rnd() * 0.35), yc + (rnd() - 0.5) * hgt * 0.4, zc + (rnd() - 0.5) * len * 0.3, tint(pick(HULL.mid, HULL.steel, HULL.rust)), 0.03, top);
						if (rnd() < 0.3) for (let j = -2; j <= 2; j++) onWall(hgt * 0.6, 0.07, 0.05, yc, zc + j * len * 0.12, col(HULL.frame), 0, top);
						if (ledRnd() < 0.35) for (let j = 0; j < 1 + Math.floor(ledRnd() * 3); j++) led(V3(X - top - 0.012, yc + hgt * 0.32, zc - len * 0.3 + j * 0.07));
						if (rnd() < 0.5) for (const [sy, sz] of [[-1, -1], [1, -1], [1, 1], [-1, 1]]) bolt(X - top - 0.02, yc + sy * (hgt * 0.46 - 0.1), zc + sz * (len * 0.46 - 0.1), 0.03);
					}
					z += len;
				}
				y += hgt;
			}
		}

		// the terminal: a heavy frame around a dark glass screen, a console shelf below it
		onWall(T.h + 0.6, 0.18, T.w + 0.6, T.y, T.z, col(HULL.frame), 0.06);
		onWall(T.h + 0.3, 0.12, T.w + 0.3, T.y, T.z, col(HULL.dark), 0.03, 0.18);
		onWall(T.h, 0.06, T.w, T.y, T.z, RGB(0.012, 0.016, 0.024), 0.02, 0.3);
		for (const s of [-1, 1]) {
			onWall(0.32, 0.42, T.w + 0.9, T.y + s * (T.h / 2 + 0.42), T.z, tint(HULL.steel), 0.05);
			onWall(T.h + 1.2, 0.42, 0.3, T.y, T.z + s * (T.w / 2 + 0.45), tint(HULL.steel), 0.05);
			for (const dy of [-1, 0, 1]) bolt(X - 0.43, T.y + dy * T.h * 0.38, T.z + s * (T.w / 2 + 0.45), 0.035);
		}
		onWall(0.28, 0.75, T.w + 0.4, ty0 - 0.75, T.z, tint(HULL.mid), 0.05);
		onWall(0.08, 0.8, T.w + 0.5, ty0 - 0.6, T.z, col(HULL.steel), 0.02);
		for (let j = 0; j < 9; j++) led(V3(X - 0.76, ty0 - 0.75, T.z - T.w / 2 + 0.4 + j * (T.w - 0.8) / 8), j % 4);
		// light tubes above and below the terminal
		addStrip(V3(X - 0.5, ty1 + 0.42, T.z), V3(0, 0, 1), V3(-1, 0, 0), T.w * 0.92, 0.075, 0.34);
		addStrip(V3(X - 0.82, ty0 - 0.92, T.z), V3(0, 0, 1), V3(-1, 0, 0), T.w * 0.8, 0.06, 0.28);

		// small consoles with displays left and right of the terminal
		for (const s of [-1, 1]) {
			const z = T.z + s * (T.w / 2 + 1.05), y = T.y - 0.2;
			onWall(1.0, 0.36, 0.7, y, z, col(HULL.dark), 0.05);
			onWall(1.08, 0.08, 0.78, y + 0.4, z, col(HULL.steel), 0.025, 0.36);
			addScreen(V3(X - 0.365, y - 0.05, z), V3(0, 0, 1), V3(0, 1, 0), 0.55, 0.36, s > 0 ? 1 : 3);
			for (let j = 0; j < 3; j++) led(V3(X - 0.37, y - 0.38, z - 0.15 + j * 0.15));
		}

		// pipe runs along the wall, on brackets
		for (const [y, r, d] of [[-3.05, 0.09, 0.72], [-3.35, 0.06, 0.62], [3.55, 0.08, 0.7]]) {
			rod(hull, V3(X - d, y, Z0 + 0.4), V3(X - d, y, Z1), r, 12, tint(HULL.steel, 0.9, 1.1), { wear: 0.25 });
			for (let z = Z0 + 1.2; z < Z1; z += 1.7) {
				onWall(0.14, d - 0.1, 0.1, y, z, col(HULL.dark), 0.02);
				rod(hull, V3(X - d, y, z - 0.07), V3(X - d, y, z + 0.07), r * 1.35, 12, col(HULL.frame), { wear: 0.7 });
			}
		}
		// a cable from the terminal down into the floor
		tube(hull, [V3(X - 0.5, ty0 - 0.9, T.z + T.w / 2 + 0.1), V3(X - 0.75, ty0 - 1.6, T.z + T.w / 2 + 0.5), V3(X - 0.6, -4.5, T.z + T.w / 2 + 0.7), V3(X - 0.4, -7, T.z + T.w / 2 + 0.4)], 0.035, 6, 14, col(HULL.rubber));
	}

	// --- additive halos for every strip: a tight one and a wide soft one (cap, body, cap)
	const halo = (o, ax, ay, len, g, c) => {
		glow.quad(o, ax, ay, -len / 2 - g, -len / 2, -g, g, 0, 0.5, 0, 1, c);
		glow.quad(o, ax, ay, -len / 2, len / 2, -g, g, 0.5, 0.5, 0, 1, c);
		glow.quad(o, ax, ay, len / 2, len / 2 + g, -g, g, 0.5, 1, 0, 1, c);
	};
	const tight = RGB(1, 1, 1), wide = RGB(0.4, 0.4, 0.4);
	for (const s of stripList) {
		const o = s.center.clone().addScaledVector(s.n, 0.045);
		halo(o, s.u, s.v, s.len, s.halo, tight);
		halo(o, s.u, s.v, s.len, s.halo * 2.6, wide);
		// camera-facing bloom for strips that are seen edge-on
		if (Math.abs(s.n.z) < 0.9) {
			const up = V3(0, 0, 1).cross(s.u).normalize(), o2 = s.center.clone().addScaledVector(s.n, 0.07);
			halo(o2, s.u, up, s.len, s.halo * 0.7, tight);
			halo(o2, s.u, up, s.len, s.halo * 2.0, wide);
		}
	}

	return { hull: hull.build(), strips: strips.build(), glow: glow.build(), screens: screens.build(), consoles: consoles.build(), leds: buildLeds(leds, ledRnd) };
}

// LED colours (linear, a little over 1 so the core saturates): red, green, amber, cyan
const LED_COLORS = [[2.2, 0.12, 0.06], [0.25, 2.0, 0.4], [2.2, 1.0, 0.1], [0.3, 1.5, 2.2]];

/**
 * Fluorescent tubes: the vertex colour carries the tube id (r) and glass / end cap (g).
 * The glass glows in the key colour of the page and gets a white-hot line along the middle facing the viewer;
 * now and then a single tube flickers like a worn starter.
 */
function tubeMaterial() {
	return new THREE.ShaderMaterial({
		name: 'strip_emissive', vertexColors: true,
		uniforms: { uPulse: { value: 1 }, uTime: { value: 0 }, uSig: { value: new THREE.Vector3(0.12, 1.0, 0.35) }, uSigAmt: { value: 0 }, uDim: { value: 0 }, uGlass: { value: V3(...LAMP.glass) }, uHot: { value: V3(...LAMP.hot) } },
		vertexShader: /* glsl */`
			varying vec3 vNv, vV, vC;
			void main() {
				vC = color;
				vNv = normalize( normalMatrix * normal );
				vec4 mv = modelViewMatrix * vec4( position, 1.0 );
				vV = - mv.xyz;
				gl_Position = projectionMatrix * mv;
			}`,
		fragmentShader: /* glsl */`
			uniform float uPulse, uTime, uSigAmt, uDim; uniform vec3 uSig, uGlass, uHot; varying vec3 vNv, vV, vC;
			float hh( float x ) { return fract( sin( x * 91.37 ) * 43758.5453 ); }
			void main() {
				float face = abs( dot( normalize( vNv ), normalize( vV ) ) );
				float id = floor( vC.r * 64.0 + 0.5 );
				// flicker: every few seconds a tube may stutter for a moment
				float t = uTime + hh( id ) * 37.0, cyc = floor( t / 5.0 ), ph = fract( t / 5.0 );
				float burst = step( 0.72, hh( cyc * 13.1 + id ) ) * step( ph, 0.09 );
				float flick = mix( 1.0, 0.12 + 0.88 * step( 0.45, hh( floor( t * 34.0 ) + id * 7.0 ) ), burst );
				float on = mix( 0.3, 1.0, uPulse ) * flick * ( 1.0 - 0.92 * uDim );
				vec3 col;
				if ( vC.g < 0.5 ) {
					// end caps: dark metal catching a bit of the tube's light
					col = vec3( 0.05, 0.045, 0.04 ) + uGlass * 0.5 * pow( face, 4.0 ) * on * 0.4;
				} else {
					float core = pow( face, 7.0 ), body = 0.35 + 0.65 * face;
					// uSig: a signal colour (green after a successful login, red after a wrong one)
					vec3 glassCol = mix( uGlass, uSig, uSigAmt ) * body * 1.3;
					vec3 hot = mix( uHot, uSig * 1.1 + 0.55, uSigAmt );
					col = mix( glassCol, hot, core * ( 0.4 + 0.6 * uPulse ) ) * on;
				}
				gl_FragColor = vec4( col, 1.0 );
				#include <colorspace_fragment>
			}`,
	});
}

/** Points for the status LEDs. blink = (rate in Hz, phase, duty); duty 1 means steady with a slow breath. */
function buildLeds(list, rnd) {
	const pos = new Float32Array(list.length * 3), col = new Float32Array(list.length * 3), blink = new Float32Array(list.length * 3);
	list.forEach(({ p, type }, i) => {
		pos.set([p.x, p.y, p.z], i * 3);
		col.set(LED_COLORS[type], i * 3);
		const steady = rnd() < 0.3;
		blink.set([steady ? 0.05 + rnd() * 0.15 : 0.25 + rnd() * 2.2, rnd(), steady ? 1 : 0.08 + rnd() * 0.7], i * 3);
	});
	const geo = new THREE.BufferGeometry();
	geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
	geo.setAttribute('color', new THREE.BufferAttribute(col, 3));
	geo.setAttribute('blink', new THREE.BufferAttribute(blink, 3));
	return geo;
}

function ledMaterial() {
	return new THREE.ShaderMaterial({
		name: 'leds', transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
		uniforms: { uTime: { value: 0 }, uPx: { value: 600 } },
		vertexShader: /* glsl */`
			attribute vec3 color; attribute vec3 blink;
			uniform float uTime, uPx;
			varying vec3 vC;
			void main() {
				float s = fract( uTime * blink.x + blink.y );
				float on = blink.z >= 1.0
					? 0.7 + 0.3 * sin( 6.2832 * s )
					: smoothstep( 0.0, 0.04, s ) * ( 1.0 - smoothstep( blink.z, blink.z + 0.04, s ) );
				vC = color * mix( 0.05, 1.0, on );
				vec4 mv = modelViewMatrix * vec4( position, 1.0 );
				gl_Position = projectionMatrix * mv;
				gl_PointSize = clamp( 0.1 * uPx / - mv.z, 2.0, 36.0 );
			}`,
		fragmentShader: /* glsl */`
			varying vec3 vC;
			void main() {
				vec2 q = gl_PointCoord * 2.0 - 1.0;
				float r2 = dot( q, q );
				gl_FragColor = vec4( vC * ( exp( - r2 * 45.0 ) * 1.5 + exp( - r2 * 7.0 ) * 0.25 ), 1.0 );
				#include <colorspace_fragment>
			}`,
	});

}

/** Adds chipped edges and crevice grime to the standard material, driven by the `aux` attribute. */
function addWearShader(material) {
	material.onBeforeCompile = (sh) => {
		sh.vertexShader = sh.vertexShader
			.replace('#include <common>', '#include <common>\nattribute vec2 aux;\nvarying vec2 vAux;')
			.replace('#include <common>', '#include <common>\nvarying float vRad;')
			.replace('#include <begin_vertex>', '#include <begin_vertex>\nvAux = aux;\nvRad = length( transformed.xy );');
		sh.fragmentShader = sh.fragmentShader
			.replace('#include <common>', '#include <common>\nvarying vec2 vAux;\nvarying float vRad;\nfloat gWear;\nfloat gGrime;\nfloat gFine;')
			// only the middle glows: the hull gets darker with distance from the window axis
			.replace('#include <opaque_fragment>', 'outgoingLight *= 1.0 - 0.9 * smoothstep( 2.9, 6.2, vRad );\n#include <opaque_fragment>')
			.replace('#include <color_fragment>', `#include <color_fragment>
	{
		// red channel of the ORM texture is blotchy noise; two scales break up the masks
		float chip = texture2D( roughnessMap, vMapUv * 1.7 ).r;
		float fine = texture2D( roughnessMap, vMapUv * 6.1 + 0.37 ).r;
		gFine = fine;
		// paint and oxide are gone where the geometry is convex (bevels, corners) ...
		gWear = smoothstep( 0.42, 0.6, vAux.x * 0.66 + ( chip - 0.5 ) * 1.1 + ( fine - 0.5 ) * 0.5 );
		// ... and in a few scattered chips on the flat faces
		gWear = max( gWear, smoothstep( 0.8, 0.84, chip * 0.55 + fine * 0.45 ) * 0.85 );
		// dirt collects where the baked occlusion is dark
		gGrime = clamp( ( 1.0 - vAux.y ) * ( 0.4 + 1.3 * chip ), 0.0, 1.0 ) * ( 1.0 - gWear );
		vec3 bare = vec3( 0.34, 0.36, 0.4 ) * ( 0.7 + 0.6 * fine );
		diffuseColor.rgb = mix( diffuseColor.rgb, bare, gWear );
		diffuseColor.rgb *= mix( vec3( 1.0 ), vec3( 0.4, 0.33, 0.27 ), gGrime );
	}`)
			.replace('#include <roughnessmap_fragment>', `#include <roughnessmap_fragment>
	roughnessFactor = mix( roughnessFactor, 0.4 + 0.22 * gFine, gWear );
	roughnessFactor = mix( roughnessFactor, 0.96, gGrime * 0.8 );`)
			.replace('#include <metalnessmap_fragment>', `#include <metalnessmap_fragment>
	metalnessFactor = mix( metalnessFactor, 1.0, gWear );
	metalnessFactor *= 1.0 - 0.6 * gGrime;`);
	};
}

// ---------------------------------------------------------------- outside

const GALAXY_N = V3(0.5, 0.86, 0.08).normalize();                       // normal of the Milky Way plane
const GALAXY_C = V3(1.0, -0.5, -0.75).projectOnPlane(GALAXY_N).normalize(); // direction of its bright centre

const NEBULA_FRAG = /* glsl */`
precision highp float;
varying vec2 vUv;
uniform vec3 uN, uC, uSun;
float hash( vec3 p ) { p = fract( p * 0.3183099 + 0.1 ); p *= 17.0; return fract( p.x * p.y * p.z * ( p.x + p.y + p.z ) ); }
float noise( vec3 x ) {
	vec3 i = floor( x ), f = fract( x ); f = f * f * ( 3.0 - 2.0 * f );
	return mix( mix( mix( hash( i ), hash( i + vec3( 1, 0, 0 ) ), f.x ), mix( hash( i + vec3( 0, 1, 0 ) ), hash( i + vec3( 1, 1, 0 ) ), f.x ), f.y ),
		mix( mix( hash( i + vec3( 0, 0, 1 ) ), hash( i + vec3( 1, 0, 1 ) ), f.x ), mix( hash( i + vec3( 0, 1, 1 ) ), hash( i + vec3( 1, 1, 1 ) ), f.x ), f.y ), f.z );
}
float fbm( vec3 p ) { float a = 0.5, s = 0.0; for ( int i = 0; i < 5; i ++ ) { s += a * noise( p ); p = p * 2.03 + vec3( 1.7, 9.2, 4.1 ); a *= 0.5; } return s; }
void main() {
	float lon = ( vUv.x - 0.5 ) * 6.28318530718, lat = ( vUv.y - 0.5 ) * 3.14159265359;
	vec3 d = vec3( cos( lat ) * sin( lon ), sin( lat ), - cos( lat ) * cos( lon ) );
	float b = dot( d, uN );                                  // sine of the galactic latitude
	float cl = dot( normalize( d - b * uN ), uC );           // cosine of the longitude from the centre
	vec3 w = d * 2.4 + 0.5 * vec3( noise( d * 3.1 + 11.0 ), noise( d * 3.1 + 23.0 ), noise( d * 3.1 + 37.0 ) );
	float n1 = fbm( w * 1.7 ), n2 = fbm( w * 6.0 + 5.0 ), n3 = fbm( w * 3.3 + vec3( 4.0, 9.0, 2.0 ) ), n4 = fbm( w * 13.0 + 13.0 );
	float width = mix( 0.06, 0.15, smoothstep( - 0.6, 1.0, cl ) );
	float band = exp( - b * b / ( width * width ) );
	float bulge = exp( - ( 1.0 - cl ) * 6.0 ) * exp( - b * b / 0.03 );
	// unresolved starlight: clumpy, brighter and warmer towards the centre
	float light = band * ( 0.2 + 2.4 * n1 * n1 ) * ( 0.45 + 0.55 * smoothstep( - 1.0, 1.0, cl ) ) + bulge * 1.3;
	light *= 0.55 + 0.9 * n2 * n2 * 2.0;
	vec3 col = mix( vec3( 0.42, 0.58, 1.0 ), vec3( 1.0, 0.74, 0.5 ), clamp( bulge * 1.4 + smoothstep( 0.0, 1.0, cl ) * 0.5, 0.0, 1.0 ) ) * light * 0.034;
	// dust lanes hugging the plane: they block the light and redden what is left
	float lane = smoothstep( 0.42, 0.58, n3 * 0.7 + n4 * 0.3 ) * exp( - pow( ( b + 0.02 ) / ( width * 0.7 ), 2.0 ) );
	float thin = smoothstep( 0.5, 0.66, n4 ) * band * 0.7;
	float dust = clamp( lane * 1.2 + thin, 0.0, 1.0 );
	col *= mix( vec3( 1.0 ), vec3( 0.16, 0.07, 0.04 ), dust );
	// sparse emission regions: hydrogen pink near the plane, a little teal further out
	float e1 = smoothstep( 0.56, 0.74, fbm( w * 2.6 + 31.0 ) ) * exp( - b * b / 0.012 );
	col += vec3( 0.7, 0.12, 0.2 ) * e1 * 0.02 * ( 0.3 + 1.4 * n2 ) * ( 1.0 - 0.7 * dust );
	float e2 = smoothstep( 0.55, 0.8, 1.0 - n1 ) * exp( - b * b / 0.2 );
	col += vec3( 0.05, 0.17, 0.24 ) * e2 * 0.012 * n2;
	// faint general background and the glare of the bright star
	col += vec3( 0.0012, 0.0016, 0.003 ) * ( 0.4 + n1 );
	float sd = max( dot( d, uSun ), 0.0 );
	col += vec3( 0.4, 0.55, 1.0 ) * ( pow( sd, 2500.0 ) * 0.8 + pow( sd, 220.0 ) * 0.03 + pow( sd, 24.0 ) * 0.003 );
	gl_FragColor = vec4( col, 1.0 );
}`;

/** Renders the Milky Way / nebula once into an equirectangular float texture. */
function bakeNebula(renderer, width) {
	const target = new THREE.WebGLRenderTarget(width, width / 2, { type: THREE.HalfFloatType, depthBuffer: false, magFilter: THREE.LinearFilter, minFilter: THREE.LinearFilter, generateMipmaps: false });
	target.texture.name = 'nebula';
	target.texture.wrapS = THREE.RepeatWrapping;
	const mat = new THREE.ShaderMaterial({
		uniforms: { uN: { value: GALAXY_N }, uC: { value: GALAXY_C }, uSun: { value: SUN_DIR } },
		vertexShader: 'varying vec2 vUv; void main() { vUv = uv; gl_Position = vec4( position.xy, 0.0, 1.0 ); }',
		fragmentShader: NEBULA_FRAG, depthTest: false, depthWrite: false,
	});
	const quad = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), mat);
	quad.frustumCulled = false;
	const scene = new THREE.Scene();
	scene.add(quad);
	const prev = renderer.getRenderTarget();
	renderer.setRenderTarget(target);
	renderer.render(scene, new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1));
	renderer.setRenderTarget(prev);
	quad.geometry.dispose(); mat.dispose();
	return target;
}

/** Full sky sphere in longitude / latitude, with matching equirectangular UVs. */
function buildSky(R = 900) {
	const NX = 40, NY = 20, pos = [], uv = [], idx = [];
	for (let j = 0; j <= NY; j++) for (let i = 0; i <= NX; i++) {
		const u = i / NX, v = j / NY;
		const p = dirOf((u - 0.5) * 2 * Math.PI, (v - 0.5) * Math.PI).multiplyScalar(R);
		pos.push(p.x, p.y, p.z); uv.push(u, v);
	}
	for (let j = 0; j < NY; j++) for (let i = 0; i < NX; i++) {
		const a = j * (NX + 1) + i, b = a + 1, c = a + NX + 1, d = c + 1;
		idx.push(a, b, d, a, d, c);
	}
	const geo = new THREE.BufferGeometry();
	geo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(pos), 3));
	geo.setAttribute('uv', new THREE.BufferAttribute(new Float32Array(uv), 2));
	geo.setIndex(idx);
	return geo;
}

/**
 * Stars as points. `speed` 0: fixed background on a sphere. `speed` 1: nearer stars in a long
 * tube ahead of the ship; position.z holds a phase and the shader moves them towards the camera,
 * so they come out of the centre of the window, spread outwards and wrap back to the far end.
 */
const STAR_L = 900, STAR_NEAR = 8;
function buildStars(seed = 23) {
	const rnd = mulberry32(seed), pos = [], col = [], size = [], speed = [];
	// approximate colours by spectral class (linear RGB) with rough frequencies among visible stars
	const classes = [[0.45, 0.6, 1.0, 0.1], [0.7, 0.8, 1.0, 0.22], [1.0, 0.95, 0.88, 0.22], [1.0, 0.85, 0.6, 0.2], [1.0, 0.65, 0.35, 0.17], [1.0, 0.42, 0.22, 0.09]];
	const star = (layerSpeed, front, bright) => {
		let d;
		for (;;) {
			const z = rnd() * 2 - 1, a = rnd() * 2 * Math.PI, r = Math.sqrt(1 - z * z);
			d = V3(r * Math.cos(a), z, r * Math.sin(a));
			if (front && d.z > 0.35) continue;
			// more stars near the galactic plane
			const b = d.dot(GALAXY_N);
			if (rnd() < 0.3 + 0.7 * Math.exp(-b * b / 0.06)) break;
		}
		// brightness: many faint stars, very few bright ones
		const m = Math.pow(rnd(), 14), lum = (0.012 + 0.22 * Math.pow(rnd(), 3) + 1.5 * Math.pow(m, 0.6)) * bright;
		let t = rnd(), ci = 0;
		while (ci < classes.length - 1 && t > classes[ci][3]) { t -= classes[ci][3]; ci++; }
		if (m > 0.5 && rnd() < 0.6) ci = Math.floor(rnd() * 3); // the brightest ones are mostly hot
		const c = classes[ci];
		if (layerSpeed > 0) {
			// flying star: disc of radius 3..140 around the axis, phase along the tube
			const r = Math.sqrt(9 + rnd() * (140 * 140 - 9)), a = rnd() * 2 * Math.PI;
			pos.push(Math.cos(a) * r, Math.sin(a) * r, rnd() * STAR_L);
		} else {
			pos.push(d.x * 800, d.y * 800, d.z * 800);
		}
		col.push(c[0] * lum, c[1] * lum, c[2] * lum);
		size.push(0.55 + 1.7 * Math.pow(m, 0.9));
		speed.push(layerSpeed);
	};
	for (let i = 0; i < 11000; i++) star(0, true, 1);
	for (let i = 0; i < 3500; i++) star(1, false, 1.2);
	// the bright star that lights the cabin
	pos.push(SUN_DIR.x * 800, SUN_DIR.y * 800, SUN_DIR.z * 800); col.push(3, 4, 6); size.push(11); speed.push(0);
	const geo = new THREE.BufferGeometry();
	geo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(pos), 3));
	geo.setAttribute('color', new THREE.BufferAttribute(new Float32Array(col), 3));
	geo.setAttribute('size', new THREE.BufferAttribute(new Float32Array(size), 1));
	geo.setAttribute('speed', new THREE.BufferAttribute(new Float32Array(speed), 1));
	return geo;
}

function starMaterial() {
	return new THREE.ShaderMaterial({
		name: 'stars', transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
		uniforms: { uTravel: { value: 0 }, uScale: { value: 1 } },
		vertexShader: /* glsl */`
			attribute vec3 color; attribute float size; attribute float speed;
			uniform float uTravel, uScale;
			varying vec3 vColor;
			void main() {
				vec3 p = position;
				float gain = 1.0, grow = 1.0;
				if ( speed > 0.0 ) {
					// distance ahead shrinks with travel, then wraps to the far end
					float d = ${STAR_NEAR.toFixed(1)} + mod( position.z - uTravel, ${STAR_L.toFixed(1)} );
					p.z = - d;
					gain = smoothstep( ${(STAR_NEAR + STAR_L).toFixed(1)}, ${(STAR_NEAR + STAR_L * 0.7).toFixed(1)}, d ) * smoothstep( ${STAR_NEAR.toFixed(1)}, ${(STAR_NEAR + 30).toFixed(1)}, d );
					grow = clamp( 160.0 / d, 0.7, 1.4 );
					gain *= clamp( 260.0 / d, 0.5, 2.0 );
				}
				float px = size * uScale * grow;
				// stars smaller than a pixel keep their size and lose brightness instead
				vColor = color * min( 1.0, px * px / 1.6 ) * gain;
				gl_Position = projectionMatrix * modelViewMatrix * vec4( p, 1.0 );
				gl_PointSize = max( px * 1.35, 1.2 );
			}`,
		fragmentShader: /* glsl */`
			varying vec3 vColor;
			void main() {
				vec2 q = gl_PointCoord * 2.0 - 1.0;
				float r2 = dot( q, q );
				float core = exp( - r2 * 9.0 ) + 0.07 * exp( - r2 * 2.5 ) * ( 1.0 - r2 );
				core = max( core, 0.0 );
				gl_FragColor = vec4( vColor * core, 1.0 );
				#include <colorspace_fragment>
			}`,
	});
}

/**
 * Nearest layer: sparse dust and ice grains the ship flies through. Like the flying stars they
 * come towards the camera from far ahead and wrap around; each sprite is a short streak that
 * points away from the vanishing point and gets longer the faster it moves across the screen.
 */
const DEBRIS_L = 420, DEBRIS_NEAR = 10;
function buildDebris(seed = 31, count = 1100) {
	const rnd = mulberry32(seed), pos = new Float32Array(count * 3), info = new Float32Array(count * 2);
	for (let i = 0; i < count; i++) {
		const r = 4 + 110 * Math.sqrt(rnd()), a = rnd() * 2 * Math.PI;
		pos[i * 3] = Math.cos(a) * r; pos[i * 3 + 1] = Math.sin(a) * r; pos[i * 3 + 2] = rnd() * DEBRIS_L;
		info[i * 2] = 1;                        // unused (kept for the attribute layout)
		info[i * 2 + 1] = 0.25 + rnd() * rnd(); // brightness
	}
	const geo = new THREE.BufferGeometry();
	geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
	geo.setAttribute('info', new THREE.BufferAttribute(info, 2));
	return geo;
}
function debrisMaterial() {
	return new THREE.ShaderMaterial({
		name: 'debris', transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
		uniforms: { uTravel: { value: 0 }, uScale: { value: 1 } },
		vertexShader: /* glsl */`
			attribute vec2 info;
			uniform float uTravel, uScale;
			varying float vB, vStretch;
			varying vec2 vDir;
			void main() {
				float d = ${DEBRIS_NEAR.toFixed(1)} + mod( position.z - uTravel, ${DEBRIS_L.toFixed(1)} );
				vec4 mv = modelViewMatrix * vec4( position.xy, - d, 1.0 );
				gl_Position = projectionMatrix * mv;
				// screen direction away from the vanishing point (the travel axis in view space)
				vec3 ax = ( modelViewMatrix * vec4( 0.0, 0.0, - 1.0, 0.0 ) ).xyz;
				vec2 dir = mv.xy / - mv.z - ax.xy / max( - ax.z, 1e-3 );
				float rl = length( dir );
				vDir = rl > 1e-5 ? dir / rl : vec2( 0.0, 1.0 );
				vStretch = clamp( 1.0 + 6.0 * rl * ${SPEED.toFixed(1)} / d, 1.0, 4.0 );
				float px = clamp( 200.0 / d, 0.8, 3.2 ) * uScale;
				vB = info.y * min( 1.0, 110.0 / d )
					* smoothstep( ${(DEBRIS_NEAR + DEBRIS_L).toFixed(1)}, ${(DEBRIS_NEAR + DEBRIS_L * 0.8).toFixed(1)}, d ) * smoothstep( ${DEBRIS_NEAR.toFixed(1)}, ${(DEBRIS_NEAR + 6).toFixed(1)}, d );
				gl_PointSize = px * 2.4 * vStretch;
			}`,
		fragmentShader: /* glsl */`
			varying float vB, vStretch;
			varying vec2 vDir;
			void main() {
				vec2 q = gl_PointCoord * 2.0 - 1.0;
				q.y = - q.y;
				float along = dot( q, vDir ), across = dot( q, vec2( - vDir.y, vDir.x ) ) * 3.0 * vStretch;
				float a = exp( - ( along * along + across * across ) * 5.0 );
				gl_FragColor = vec4( vec3( 0.55, 0.66, 0.85 ) * vB * a, 1.0 );
				#include <colorspace_fragment>
			}`,
	});
}

/** A small tumbling rock that drifts past the window now and then. */
function buildRock(seed = 41) {
	const rnd = mulberry32(seed);
	const geo = new THREE.IcosahedronGeometry(1, 3);
	const p = geo.attributes.position, v = V3();
	const bumps = Array.from({ length: 14 }, () => ({ d: V3(rnd() - 0.5, rnd() - 0.5, rnd() - 0.5).normalize(), a: (rnd() - 0.5) * 0.5, w: 2 + rnd() * 5 }));
	for (let i = 0; i < p.count; i++) {
		v.fromBufferAttribute(p, i);
		let r = 1;
		for (const b of bumps) r += b.a * Math.exp(-(1 - v.dot(b.d)) * b.w);
		v.multiplyScalar(r).multiply(_p.set(1.35, 0.85, 1));
		p.setXYZ(i, v.x, v.y, v.z);
	}
	geo.computeVertexNormals();
	return geo;
}

function rockMaterial() {
	return new THREE.ShaderMaterial({
		name: 'rock', uniforms: { uLight: sunView },
		vertexShader: 'varying vec3 vP; void main() { vec4 mv = modelViewMatrix * vec4( position, 1.0 ); vP = mv.xyz; gl_Position = projectionMatrix * mv; }',
		fragmentShader: /* glsl */`
			uniform vec3 uLight; varying vec3 vP;
			void main() {
				vec3 n = normalize( cross( dFdx( vP ), dFdy( vP ) ) );
				float l = max( dot( n, uLight ), 0.0 );
				gl_FragColor = vec4( vec3( 0.2, 0.19, 0.18 ) * ( 0.035 + 1.6 * l ) * vec3( 0.85, 0.93, 1.1 ), 1.0 );
				#include <colorspace_fragment>
			}`,
	});
}

/** Shared view-space light direction of the bright star, for the rock and the ships. */
const sunView = { value: V3(0, 0, 1) };

/** Smooth vertex-coloured material for the passing ships, lit by the bright star only. */
function shipMaterial() {
	return new THREE.ShaderMaterial({
		name: 'ship', vertexColors: true, side: THREE.DoubleSide, uniforms: { uLight: sunView },
		vertexShader: 'attribute float glow; varying vec3 vP; varying vec3 vC; varying vec3 vN; varying float vG; void main() { vC = color; vG = glow; vN = normalMatrix * normal; vec4 mv = modelViewMatrix * vec4( position, 1.0 ); vP = mv.xyz; gl_Position = projectionMatrix * mv; }',
		fragmentShader: /* glsl */`
			uniform vec3 uLight; varying vec3 vP; varying vec3 vC; varying vec3 vN; varying float vG;
			void main() {
				vec3 n = normalize( vN );
				if ( dot( n, vP ) > 0.0 ) n = - n;
				vec3 v = normalize( - vP );
				float nl = dot( n, uLight );
				float l = smoothstep( -0.02, 0.35, nl ) * max( nl, 0.0 ) * 1.6 + smoothstep( -0.02, 0.2, nl ) * 0.35;
				float spec = pow( max( dot( reflect( - uLight, n ), v ), 0.0 ), 24.0 ) * step( 0.0, nl ) * 0.5;
				float rim = pow( 1.0 - abs( dot( n, v ) ), 4.0 ) * smoothstep( 0.0, 0.4, nl ) * 0.3;
				// faint fill from the nebula so the shadow side is not pure black
				vec3 col = vC * ( 0.035 + l ) + vec3( 1.0, 0.96, 0.9 ) * spec + vec3( 0.75, 0.85, 1.0 ) * rim;
				gl_FragColor = vec4( mix( col, vC, vG ), 1.0 ); // lights of the ship shine by themselves
				#include <colorspace_fragment>
			}`,
	});
}

// distant planets: direction (x, y per unit -z), distance, radius, kind (0 banded gas, 1 rocky), colours, atmosphere, tilt
// the light comes from the bright star (SUN_DIR, far behind the planets), so every planet shows a lit side and a dark night side
const PLANETS = [
	{ dir: [-0.19, 0.12], d: 700, r: 38, kind: 0, a: [0.5, 0.33, 0.2], b: [0.92, 0.78, 0.6], atmo: [0.9, 0.6, 0.35], tilt: 0.35, spin: 0.004 },
	{ dir: [-0.09, -0.15], d: 780, r: 19, kind: 0, a: [0.62, 0.55, 0.42], b: [0.9, 0.84, 0.7], atmo: [0.85, 0.75, 0.55], tilt: -0.3, spin: 0.006,
		ring: { inner: 1.35, outer: 2.35, normal: [0.18, 0.93, 0.32], color: [0.86, 0.78, 0.64] } },
	{ dir: [0.17, -0.15], d: 760, r: 28, kind: 1, a: [0.12, 0.2, 0.34], b: [0.55, 0.6, 0.62], atmo: [0.35, 0.6, 1.0], tilt: -0.2, spin: 0.01,  },
	{ dir: [0.05, 0.21], d: 830, r: 11, kind: 1, a: [0.4, 0.3, 0.26], b: [0.75, 0.7, 0.65], atmo: [0.6, 0.6, 0.7], tilt: 0.1, spin: 0.015,  },
];

const NOISE_GLSL = /* glsl */`
	float h3( vec3 p ) { return fract( sin( dot( p, vec3( 127.1, 311.7, 74.7 ) ) ) * 43758.5453 ); }
	float vn( vec3 p ) {
		vec3 i = floor( p ), f = fract( p ); f = f * f * ( 3.0 - 2.0 * f );
		return mix( mix( mix( h3( i ), h3( i + vec3( 1, 0, 0 ) ), f.x ), mix( h3( i + vec3( 0, 1, 0 ) ), h3( i + vec3( 1, 1, 0 ) ), f.x ), f.y ),
			mix( mix( h3( i + vec3( 0, 0, 1 ) ), h3( i + vec3( 1, 0, 1 ) ), f.x ), mix( h3( i + vec3( 0, 1, 1 ) ), h3( i + vec3( 1, 1, 1 ) ), f.x ), f.y ), f.z );
	}
	float fbm( vec3 p ) { float s = 0.0, a = 0.5; for ( int i = 0; i < 5; i++ ) { s += a * vn( p ); p *= 2.03; a *= 0.5; } return s; }`;

/** Planet body: procedural surface, soft terminator towards the bright star, atmosphere rim. */
function planetMaterial(cfg) {
	const c = Math.cos(cfg.tilt), s = Math.sin(cfg.tilt);
	return new THREE.ShaderMaterial({
		name: 'planet',
		uniforms: {
			uSun: { value: cfg.light }, uSpin: { value: 0 }, uKind: { value: cfg.kind },
			uRingN: { value: cfg.ring ? V3(...cfg.ring.normal).normalize() : V3(0, 1, 0) }, uRingR: { value: new THREE.Vector3(cfg.ring ? cfg.ring.inner : 0, cfg.ring ? cfg.ring.outer : 0, cfg.ring ? 1 : 0) },
			uTilt: { value: new THREE.Matrix3().set(c, -s, 0, s, c, 0, 0, 0, 1) },
			uA: { value: RGB(...cfg.a) }, uB: { value: RGB(...cfg.b) }, uAtmo: { value: RGB(...cfg.atmo) },
		},
		vertexShader: /* glsl */`
			varying vec3 vN, vVN, vV;
			void main() {
				vN = normal;
				vVN = normalize( normalMatrix * normal );
				vec4 mv = modelViewMatrix * vec4( position, 1.0 );
				vV = normalize( - mv.xyz );
				gl_Position = projectionMatrix * mv;
			}`,
		fragmentShader: /* glsl */`
			uniform vec3 uSun, uA, uB, uAtmo, uRingN, uRingR; uniform float uSpin, uKind; uniform mat3 uTilt;
			varying vec3 vN, vVN, vV;
			${NOISE_GLSL}
			void main() {
				vec3 n = normalize( vN ), q = uTilt * n;
				float cs = cos( uSpin ), sn = sin( uSpin );
				vec3 qs = vec3( cs * q.x - sn * q.z, q.y, sn * q.x + cs * q.z );
				vec3 base;
				if ( uKind < 0.5 ) {
					// banded gas giant with turbulent edges
					float t = q.y * 7.0 + 0.9 * fbm( qs * 3.0 + 1.7 );
					base = mix( uA, uB, 0.5 + 0.5 * sin( t * 3.0 ) ) * ( 0.8 + 0.4 * fbm( qs * 9.0 ) );
				} else {
					float f = fbm( qs * 3.5 );
					base = mix( uA, uB, smoothstep( 0.35, 0.68, f ) ) * ( 0.85 + 0.3 * fbm( qs * 14.0 ) );
				}
				float l = dot( n, uSun );
				float lit = smoothstep( -0.03, 0.3, l );
				// shadow of the ring on the body: does the ray towards the star cross the ring?
				if ( uRingR.z > 0.5 ) {
					float dn = dot( uSun, uRingN );
					if ( abs( dn ) > 1e-3 ) {
						float t = - dot( n, uRingN ) / dn;
						float rr = length( n + uSun * t );
						if ( t > 0.0 ) lit *= 1.0 - 0.75 * smoothstep( uRingR.x - 0.04, uRingR.x + 0.04, rr ) * ( 1.0 - smoothstep( uRingR.y - 0.06, uRingR.y, rr ) );
					}
				}
				vec3 col = base * ( lit * 0.9 + 0.002 );
				float rim = pow( 1.0 - max( dot( normalize( vVN ), vV ), 0.0 ), 3.0 );
				col += uAtmo * rim * smoothstep( -0.05, 0.5, l ) * 0.55;
				gl_FragColor = vec4( col, 1.0 );
				#include <colorspace_fragment>
			}`,
	});
}

/** Planet ring: fine bands with gaps, lit by the star, with the planet's shadow falling across it. */
function ringMaterial(cfg) {
	return new THREE.ShaderMaterial({
		name: 'planet_ring', transparent: true, depthWrite: false, side: THREE.DoubleSide,
		uniforms: { uSun: { value: cfg.light }, uN: { value: V3(...cfg.ring.normal).normalize() }, uC: { value: RGB(...cfg.ring.color) }, uR: { value: new THREE.Vector2(cfg.ring.inner, cfg.ring.outer) }, uOpacity: { value: 1 } },
		vertexShader: 'varying vec3 vP; void main() { vP = position; gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 ); }',
		fragmentShader: /* glsl */`
			uniform vec3 uSun, uN, uC; uniform vec2 uR; uniform float uOpacity; varying vec3 vP;
			float h1( float x ) { return fract( sin( x * 127.1 ) * 43758.5453 ); }
			void main() {
				float r = length( vP ), u = ( r - uR.x ) / ( uR.y - uR.x );
				// many fine bands, a dark gap (Cassini-like) and soft edges
				float k = u * 90.0, band = mix( h1( floor( k ) ), h1( floor( k ) + 1.0 ), smoothstep( 0.0, 1.0, fract( k ) ) );
				float a = ( 0.25 + 0.75 * band ) * smoothstep( 0.0, 0.06, u ) * ( 1.0 - smoothstep( 0.9, 1.0, u ) );
				a *= 1.0 - 0.9 * smoothstep( 0.58, 0.6, u ) * ( 1.0 - smoothstep( 0.66, 0.68, u ) );
				a *= 0.55 + 0.45 * smoothstep( 0.2, 0.5, u );
				// planet shadow: the ray from this point towards the star hits the unit sphere
				float b = dot( vP, uSun ), c = dot( vP, vP ) - 1.0, disc = b * b - c;
				float shadow = ( b < 0.0 ) ? smoothstep( -0.02, 0.06, disc ) : 0.0;
				float lit = ( 0.35 + 0.65 * abs( dot( uN, uSun ) ) ) * ( 1.0 - 0.95 * shadow );
				gl_FragColor = vec4( uC * ( 0.35 + 0.65 * band ) * lit * 0.9, a * 0.85 * uOpacity );
				#include <colorspace_fragment>
			}`,
	});
}

/** Soft additive glow just outside the planet limb, brighter on the side facing the star. */
function planetHaloMaterial(cfg) {
	return new THREE.ShaderMaterial({
		name: 'planet_halo', transparent: true, depthWrite: false, blending: THREE.AdditiveBlending, side: THREE.BackSide,
		uniforms: { uSun: { value: cfg.light }, uAtmo: { value: RGB(...cfg.atmo) }, uFade: { value: 1 } },
		vertexShader: /* glsl */`
			varying vec3 vN; varying float vA;
			void main() {
				vN = normal;
				vec4 mv = modelViewMatrix * vec4( position, 1.0 );
				vA = abs( dot( normalize( normalMatrix * normal ), normalize( - mv.xyz ) ) );
				gl_Position = projectionMatrix * mv;
			}`,
		fragmentShader: /* glsl */`
			uniform vec3 uSun, uAtmo; uniform float uFade; varying vec3 vN; varying float vA;
			void main() {
				// the planet limb sits at |n.v| = 0.37 on a halo 1.08 times the planet radius
				float g = smoothstep( 0.0, 0.37, vA ) * ( 1.0 - smoothstep( 0.37, 0.55, vA ) );
				g *= smoothstep( -0.1, 0.6, dot( normalize( vN ), uSun ) );
				gl_FragColor = vec4( uAtmo * g * 0.35 * uFade, 1.0 );

				#include <colorspace_fragment>
			}`,
	});
}

function buildPlanets() {
	const group = new THREE.Group(); group.name = 'planets';
	const body = new THREE.SphereGeometry(1, 48, 32), shell = new THREE.SphereGeometry(1.08, 32, 20);
	const list = PLANETS.map((cfg) => {
		const p = V3(cfg.dir[0], cfg.dir[1], -1).normalize().multiplyScalar(cfg.d);
		cfg.light = SUN_DIR.clone().multiplyScalar(1000).sub(p).normalize();
		const m = new THREE.Mesh(body, planetMaterial(cfg));
		if (cfg.ring) {
			const geo = new THREE.RingGeometry(cfg.ring.inner, cfg.ring.outer, 160, 1);
			geo.applyQuaternion(new THREE.Quaternion().setFromUnitVectors(V3(0, 0, 1), V3(...cfg.ring.normal).normalize()));
			const ring = new THREE.Mesh(geo, ringMaterial(cfg));
			ring.position.copy(p); ring.scale.setScalar(cfg.r); ring.frustumCulled = false; ring.renderOrder = 0; ring.name = 'planet_ring';
			group.add(ring);
		}
		const h = new THREE.Mesh(shell, planetHaloMaterial(cfg));
		for (const o of [m, h]) { o.position.copy(p); o.scale.setScalar(cfg.r); o.frustumCulled = false; }
		m.name = 'planet'; h.name = 'planet_halo'; m.renderOrder = -1; h.renderOrder = -1;
		group.add(m, h);
		return { mesh: m, spin: cfg.spin };
	});
	group.userData.list = list;
	return group;
}

// ---------------------------------------------------------------- atmosphere inside


/** Cool veil around the window plus a few light shafts falling into the room. */
function buildHaze() {
	const q = new Quads(), cool = (i) => RGB(0.42 * i, 0.62 * i, 1.0 * i);
	q.quad(V3(0, 0, 0.32), V3(1, 0, 0), V3(0, 1, 0), -4.2, 4.2, -4.2, 4.2, 0, 1, 0, 1, cool(0.1));
	const d = V3(-0.3, -0.3, 0.9).normalize(), eye = V3(0, 0, CAM_Z);
	for (const [x, y, w, len, i] of [[1.2, 1.25, 0.5, 5.2, 0.55], [0.55, 1.5, 0.8, 5.6, 0.4], [-0.2, 1.1, 0.42, 4.8, 0.5], [1.55, 0.5, 0.65, 5.0, 0.42], [0.7, 0.35, 1.0, 5.4, 0.3], [-0.9, 0.9, 0.6, 4.6, 0.32], [1.3, -0.4, 0.5, 4.4, 0.3]]) {
		const o = V3(x, y, 0.1), mid = o.clone().addScaledVector(d, len / 2);
		const side = d.clone().cross(eye.clone().sub(mid)).normalize();
		// the falloff texture fades the shaft in behind the window and out again towards the room
		q.quad(o, side, d, -w / 2, w / 2, 0, len, 0, 1, 0.12, 1, cool(i * 0.5));
	}
	return q.build();
}

/** Dust motes hanging in the room. */
function buildDust(seed = 5, count = 240) {
	const rnd = mulberry32(seed), pos = new Float32Array(count * 3);
	for (let i = 0; i < count; i++) {
		pos[i * 3] = (rnd() * 2 - 1) * 3.4; pos[i * 3 + 1] = (rnd() * 2 - 1) * 2.6; pos[i * 3 + 2] = 0.6 + rnd() * 3.8;
	}
	const geo = new THREE.BufferGeometry();
	geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
	return geo;
}

/**
 * Small lighting environment that is baked into a PMREM cube map, so the metal has
 * something to reflect: a cool window, warm strips all around and a dim room.
 */
function buildEnvironment(renderer) {
	const env = new THREE.Scene();
	const geo = new THREE.BoxGeometry(1, 1, 1), strip = (k) => LAMP.wall.map((v) => v * k);
	const add = (w, h, d, x, y, z, r, g, b, side = THREE.FrontSide) => {
		const m = new THREE.Mesh(geo, new THREE.MeshBasicMaterial({ color: RGB(r, g, b), side }));
		m.scale.set(w, h, d); m.position.set(x, y, z);
		env.add(m);
	};
	add(24, 24, 24, 0, 0, 0, 0.012, 0.014, 0.018, THREE.BackSide);       // dim room
	add(6, 6, 0.2, 0, 0, -11, 0.9, 1.4, 2.4);                              // window light
	add(2.4, 2.4, 0.2, 3, 3, -10.8, 6, 8, 12);                             // the bright star
	for (const s of [-1, 1]) {
		add(7, 0.5, 0.2, 0, s * 7, -9, ...strip(9));                       // strips around the window
		add(0.5, 7, 0.2, s * 7, 0, -9, ...strip(9));
		add(0.2, 0.6, 9, s * 11.5, 5, 0, ...strip(1.2));                 // side walls, dim now
		add(0.2, 0.6, 9, s * 11.5, -5, 0, ...strip(1.2));
		add(8, 0.2, 0.6, 0, s * 11.5, 3, ...strip(6));                    // ceiling / floor
		add(6, 0.5, 0.2, s * 5, s * 6, 11.5, ...strip(6));                // behind the camera
	}
	add(9, 4, 0.2, 0, 1, 11.6, 0.2, 0.26, 0.36);                           // dim cool panel behind the camera
	const pmrem = new THREE.PMREMGenerator(renderer);
	const target = pmrem.fromScene(env, 0.035);
	pmrem.dispose();
	geo.dispose();
	env.traverse((o) => o.material?.dispose());
	return target;
}

// ---------------------------------------------------------------- scene graph

const now = () => (typeof performance !== 'undefined' ? performance.now() : 0);

/**
 * Builds the complete scene.
 *   forExport   glTF-friendly graph: interior only, no effects, lights or sky
 *   textures    false to skip texture generation (always skipped where there is no <canvas>)
 *   textureSize edge length of the hull textures, 1024 or 512
 *   shadows     whether the window light casts shadows
 */
// cabin = false: only what is outside, the rooms of the ship stay empty (game background)
export function buildScene({ forExport = false, textures = true, textureSize = 1024, shadows = true, cabin = true } = {}) {
	const t0 = now();
	const tex = textures && hasCanvas && cabin ? { hull: makeHullTextures(textureSize), screens: makeScreenTexture() } : null;
	const t1 = now();
	const none = () => new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute([], 3));
	const interior = cabin ? buildInterior() : { hull: none(), strips: none(), glow: none(), screens: none(), consoles: none(), leds: none() };
	const scene = new THREE.Scene();
	scene.name = 'uxn_spaceship_interior';
	scene.background = new THREE.Color(0x000002);

	const hullMat = new THREE.MeshStandardMaterial({ name: 'hull', vertexColors: true, roughness: tex ? 1 : 0.55, metalness: tex ? 1 : 0.7 });
	if (tex) {
		hullMat.map = tex.hull.map;
		hullMat.roughnessMap = hullMat.metalnessMap = tex.hull.ormMap;
		hullMat.normalMap = tex.hull.normalMap;
		hullMat.normalScale.set(1.1, 1.1);
		if (!forExport) addWearShader(hullMat);
	}
	const stripMat = forExport
		? new THREE.MeshStandardMaterial({ name: 'strip_emissive', color: 0x000000, emissive: LAMP.light, emissiveIntensity: 1 })
		: tubeMaterial();
	const screenMat = new THREE.MeshBasicMaterial({ name: 'screens', map: tex ? tex.screens : null, color: tex ? 0xffffff : 0x12303a });

	const hull = new THREE.Mesh(interior.hull, hullMat); hull.name = 'hull';
	const strips = new THREE.Mesh(interior.strips, stripMat); strips.name = 'light_strips';
	const screens = new THREE.Mesh(interior.screens, screenMat); screens.name = 'screens';
	const ship = new THREE.Group(); ship.name = 'interior';
	ship.add(hull, strips, screens);
	scene.add(ship);

	const parts = { scene, ship, hull, strips, screens, textures: tex, timing: { textures: t1 - t0, geometry: now() - t1 } };
	if (forExport) {
		interior.glow.dispose();
		interior.consoles.dispose();
		interior.leds.dispose();
		// the wear / occlusion helper attribute means nothing to a glTF viewer
		hull.geometry.deleteAttribute('aux');
		strips.geometry.deleteAttribute('aux');
		return parts;
	}

	// --- outside: sky sphere (texture is baked in mount), stars, passing dust, a rock
	const view = new THREE.Group(); view.name = 'outside';
	view.position.set(0, 0, CAM_Z);
	const sky = new THREE.Mesh(buildSky(), new THREE.MeshBasicMaterial({ name: 'nebula', color: 0x000000, toneMapped: false, depthWrite: false }));
	sky.name = 'nebula'; sky.renderOrder = -3;
	const stars = new THREE.Points(buildStars(), starMaterial()); stars.name = 'stars'; stars.renderOrder = -2;
	const debris = new THREE.Points(buildDebris(), debrisMaterial()); debris.name = 'debris'; debris.renderOrder = -1;
	const rock = new THREE.Mesh(buildRock(), rockMaterial()); rock.name = 'rock';
	for (const o of [sky, stars, debris, rock]) o.frustumCulled = false;
	const planets = buildPlanets();
	// passing ships are loaded later (see loadShips) and fly inside this group
	const traffic = new THREE.Group(); traffic.name = 'traffic';
	view.add(sky, stars, planets, debris, rock, traffic);
	scene.add(view);

	// --- wall consoles on the left with animated displays, and blinking status LEDs
	const consoleScreens = hasCanvas && cabin ? makeConsoleScreens() : null;
	const consoles = new THREE.Mesh(interior.consoles, new THREE.MeshBasicMaterial({ name: 'console_screens', map: consoleScreens ? consoleScreens.texture : null, color: consoleScreens ? 0xffffff : 0x12303a }));
	consoles.name = 'console_screens';
	const leds = new THREE.Points(interior.leds, ledMaterial());
	leds.name = 'leds'; leds.renderOrder = 5; leds.frustumCulled = false;
	ship.add(consoles, leds);

	// --- effects inside
	const glowTex = makeGlowTexture();
	const additive = { map: glowTex, vertexColors: true, transparent: true, blending: THREE.AdditiveBlending, depthWrite: false, side: THREE.DoubleSide, forceSinglePass: true };
	const glow = new THREE.Mesh(interior.glow, new THREE.MeshBasicMaterial({ name: 'glow', color: LAMP.glow, ...additive, toneMapped: false }));
	glow.name = 'glow'; glow.renderOrder = 3;
	const haze = new THREE.Mesh(buildHaze(), new THREE.MeshBasicMaterial({ name: 'haze', ...additive, toneMapped: false }));
	haze.name = 'haze'; haze.renderOrder = 2;
	const dust = new THREE.Points(buildDust(), new THREE.PointsMaterial({ name: 'dust', map: glowTex, color: RGB(...LAMP.dust), size: 0.02, sizeAttenuation: true, transparent: true, opacity: 0.4, blending: THREE.AdditiveBlending, depthWrite: false }));
	dust.name = 'dust'; dust.renderOrder = 4;
	ship.add(haze, glow, dust);

	// --- the window pane itself: scratched, dusty glass with grime towards the frame
	if (hasCanvas && cabin) {
		const R = 1.99 / Math.cos(22.5 * DEG);
		const paneGeo = new THREE.ShapeGeometry(new THREE.Shape(octagon(1.99)));
		const pp = paneGeo.attributes.position, uv = paneGeo.attributes.uv;
		for (let i = 0; i < pp.count; i++) uv.setXY(i, pp.getX(i) / (2 * R) + 0.5, pp.getY(i) / (2 * R) + 0.5);
		const pane = new THREE.Mesh(paneGeo, new THREE.MeshBasicMaterial({ name: 'glass_wear', map: makeGlassWear(1024, 23, { x: 0.73, y: 0.68 }), transparent: true, depthWrite: false, toneMapped: false }));
		pane.name = 'glass'; pane.position.z = -0.07; pane.renderOrder = 1;
		ship.add(pane);
	}

	// --- lights
	const hemi = new THREE.HemisphereLight(0x8fa3b8, 0x241a12, 0.12);
	// the bright star outside: a spot light shining in through the window, with shadows
	const windowLight = new THREE.SpotLight(0xb9d0ff, 280, 18, 0.9, 0.6, 2);
	windowLight.position.set(1.15, 1.1, -3.4);
	windowLight.target.position.set(-0.55, -0.55, 3);
	if (shadows) {
		windowLight.castShadow = true;
		windowLight.shadow.mapSize.set(1024, 1024);
		windowLight.shadow.camera.near = 1.5; windowLight.shadow.camera.far = 14;
		windowLight.shadow.bias = -0.0012; windowLight.shadow.normalBias = 0.025;
		windowLight.shadow.radius = 3;
		hull.castShadow = hull.receiveShadow = true;
	}
	// warm light of the strips: one in the tunnel, a weak one on each side. They have a
	// limited range, so the outer plating stays dark and only the middle glows.
	const tunnelLight = new THREE.PointLight(LAMP.light, 0, 6.5, 2);
	tunnelLight.position.set(0, 0, 1.0);
	const sideLights = [-1, 1].map((s) => {
		const l = new THREE.PointLight(LAMP.light, 0, 5, 2);
		l.position.set(s * 2.9, 0, 3.0);
		return l;
	});
	// the terminal on the right side wall: warm light of its tubes and a cool glow of the screen
	const termLight = new THREE.PointLight(LAMP.light, 0, 6.5, 2);
	termLight.position.set(SIDE_X - 1.4, TERM.y + 0.6, TERM.z);
	const screenLight = new THREE.PointLight(0x7fb4ff, 14, 7, 2);
	screenLight.position.set(SIDE_X - 1.8, TERM.y, TERM.z);
	// a lamp above the camera lights the side wall
	const wallLight = new THREE.SpotLight(0xc9d6ee, 220, 16, 0.85, 0.75, 2);
	wallLight.position.set(1.2, 4.2, CAM_Z + 2.2);
	wallLight.target.position.set(SIDE_X, -0.4, CAM_Z - 0.6);
	scene.add(hemi, windowLight, windowLight.target, tunnelLight, ...sideLights, termLight, screenLight, wallLight, wallLight.target);

	return Object.assign(parts, { view, sky, stars, debris, rock, planets, traffic, consoles, consoleScreens, leds, glow, haze, dust, windowLight, tunnelLight, sideLights, termLight, screenLight, wallLight, flyby: null });
}

export function getStats(parts = buildScene({ forExport: true, textures: false })) {
	const out = { meshes: {}, triangles: 0, vertices: 0 };
	parts.scene.traverse((o) => {
		if (!o.isMesh) return;
		const tris = (o.geometry.index ? o.geometry.index.count : o.geometry.attributes.position.count) / 3;
		out.meshes[o.name] = tris;
		out.triangles += tris;
		out.vertices += o.geometry.attributes.position.count;
	});
	return out;
}

/**
 * Binary glTF of the static interior (hull, light strips, displays).
 * In a browser the procedural textures are embedded (512 px hull maps unless textureSize is
 * given); in Node there is no canvas, so the file then carries geometry, normals, UVs and
 * vertex colours only. The shader-based edge wear, the sky and all effects are not exported.
 */
export async function exportGLB({ textureSize = 512 } = {}) {
	const { GLTFExporter } = await import('./vendor/three/examples/jsm/exporters/GLTFExporter.js');
	const { scene } = buildScene({ forExport: true, textureSize });
	scene.background = null;
	scene.updateMatrixWorld(true);
	return new GLTFExporter().parseAsync(scene, { binary: true });
}

// ---------------------------------------------------------------- animation

/** 0..1..0 over the drift period (the CSS animation zooms in and back out). */
const driftAt = (t) => 0.5 - 0.5 * Math.cos(2 * Math.PI * t / DRIFT_PERIOD);

/** Orange lights: rise for 70 % of the period, hold 10 %, fall 20 % (CSS fadeAnimation). */
function pulseAt(t) {
	const u = (((t % PULSE_PERIOD) + PULSE_PERIOD) % PULSE_PERIOD) / PULSE_PERIOD;
	const k = u < 0.7 ? u / 0.7 : u < 0.8 ? 1 : 1 - (u - 0.8) / 0.2;
	return k * k * (3 - 2 * k);
}

// strip colour (not tone mapped): from a dull ember to the accent orange
const DIM = LAMP.dim, HOT = LAMP.full;
const ROCK_PERIOD = 64;

const _look = V3(), _up = V3(0, 1, 0);
function applyState(parts, camera, t, drift, pulse, turn = 0) {
	// camera: slow push-in with a slight sideways slide, always looking at the window;
	// turn 0..1 swings it 90 deg to the right, to the terminal on the side wall
	camera.position.set(0.25 * drift + 0.9 * turn, 0.08 * drift, CAM_Z - 0.4 * drift * (1 - turn));
	if (turn <= 0) camera.lookAt(0.1 * drift, 0, 0);
	else {
		_look.set(-0.15 * drift, -0.08 * drift, -(CAM_Z - 0.4 * drift)).normalize().applyAxisAngle(_up, -turn * Math.PI / 2);
		_look.y += (TERM.y - camera.position.y) / (SIDE_X - camera.position.x) * turn * 0.5;
		camera.lookAt(_look.add(camera.position));
	}

	// the ship rolls and sways gently, so the whole sky moves behind the window ...
	const roll = Math.sin(t * 0.19) * 1.3 + Math.sin(t * 0.071 + 1) * 0.6;
	const pitch = Math.sin(t * 0.15 + 2) * 0.7, yaw = Math.sin(t * 0.11) * 0.8;
	parts.view.rotation.set((-1 + 2.5 * drift + pitch) * DEG, (3 * drift + yaw) * DEG, roll * DEG);
	// ... and it flies straight ahead: stars, dust and the rock come towards the camera
	// parts.cruise: slower travel from second `from` on (game background), without a jump at that moment
	const cr = parts.cruise;
	let travel = t * SPEED;
	if (cr && t > cr.from) travel = (cr.until !== undefined && t > cr.until ? cr.from + (cr.until - cr.from) * cr.k + (t - cr.until) : cr.from + (t - cr.from) * cr.k) * SPEED;
	parts.stars.material.uniforms.uTravel.value = travel % STAR_L;
	parts.debris.material.uniforms.uTravel.value = travel % DEBRIS_L;
	const cycle = Math.floor((t + 26) / ROCK_PERIOD), u = ((t + 26) % ROCK_PERIOD) / ROCK_PERIOD;
	const ra = (cycle * 2.4 + 0.7) % (2 * Math.PI), rd = 820 - 900 * u;
	parts.rock.visible = rd > 6;
	parts.rock.position.set(Math.cos(ra) * 16, Math.sin(ra) * 11, -rd);
	parts.rock.rotation.set(t * 0.13, t * 0.21, t * 0.05);
	parts.rock.scale.setScalar(2.5);
	for (const p of parts.planets.userData.list) p.mesh.material.uniforms.uSpin.value = t * p.spin;
	// light direction of the bright star in view space, for the rock and the ships
	camera.updateMatrixWorld();
	sunView.value.copy(SUN_DIR).applyQuaternion(parts.view.quaternion).transformDirection(camera.matrixWorldInverse);
	updateFlyby(parts, t);
	// the light falling through the window shifts with the sway
	parts.windowLight.position.set(1.15 - roll * 0.14 + yaw * 0.1, 1.1 + pitch * 0.16, -3.4);

	// orange lights
	if (parts.strips.material.uniforms) { parts.strips.material.uniforms.uPulse.value = pulse; parts.strips.material.uniforms.uTime.value = t; }
	else parts.strips.material.color.copy(DIM).lerp(HOT, pulse);
	parts.glow.material.opacity = 0.04 + 0.5 * pulse;
	parts.tunnelLight.intensity = 1.5 + 30 * pulse;
	for (const l of parts.sideLights) l.intensity = 0.5 + 7 * pulse;
	// the side wall's lights only while the camera looks there (they would spill onto the bulkhead)
	parts.termLight.intensity = (10 + 40 * pulse) * turn;
	parts.screenLight.intensity = 60 * turn;
	parts.wallLight.intensity = 1400 * turn;
	parts.hull.material.envMapIntensity = 0.5 + 0.7 * pulse;

	// atmosphere
	parts.haze.material.opacity = 0.2 + 0.04 * Math.sin(t * 0.37);
	parts.dust.position.set(Math.sin(t * 0.05) * 0.25, Math.sin(t * 0.031 + 1) * 0.2, Math.sin(t * 0.043) * 0.2);
	parts.dust.rotation.z = Math.sin(t * 0.02) * 0.06;
	parts.screens.material.color.setScalar(0.85 + 0.15 * Math.sin(t * 9) * Math.sin(t * 1.3));
	parts.leds.material.uniforms.uTime.value = t;
	// redraw the console displays about 8 times a second
	const cs = parts.consoleScreens;
	if (cs && (cs.last === undefined || Math.abs(t - cs.last) > 0.12)) { cs.last = t; cs.update(t); }
}

// ---------------------------------------------------------------- passing ships

// the game's ship models (nose along +Z, centred)
const SHIP_MODELS = [202, 203, 204, 205, 206, 208, 209, 215, 217, 220];

/** Loads the ship models in the background. Until they arrive (or if fetch fails) nothing flies. */
function loadShips(parts, base) {
	const glowTex = makeGlowTexture(32), mat = shipMaterial();
	const ships = [];
	parts.flyby = { ships, active: null, next: 6 + Math.random() * 6 };
	for (const id of SHIP_MODELS) {
		loadShip(new URL(`ship${id}.mesh`, new URL(base.endsWith('/') ? base : base + '/', location.href)).href).then((geo) => {
			const b = geo.boundingBox, size = b.getSize(V3()), c = b.getCenter(V3());
			geo.translate(-c.x, -c.y, -c.z);
			const mesh = new THREE.Mesh(geo, mat); mesh.name = `ship${id}`;
			const inner = new THREE.Group(); inner.add(mesh);
			inner.scale.setScalar(1 / Math.max(size.x, size.z)); // unit length
			// engine glow at the tail
			const glow = new THREE.Sprite(new THREE.SpriteMaterial({ map: glowTex, color: 0x8fd8ff, blending: THREE.AdditiveBlending, depthWrite: false, toneMapped: false }));
			glow.position.set(0, 0, -0.52); glow.scale.setScalar(0.11);
			const holder = new THREE.Group(); holder.name = 'passing_ship'; holder.visible = false;
			holder.add(inner, glow);
			parts.traffic.add(holder);
			ships.push({ holder, glow });
		}).catch(() => {});
	}
}

/**
 * One ship at a time crosses the window at mid distance, with long random pauses. Its path is
 * relative to our ship: it drifts towards us at part of our speed (it flies roughly the same way,
 * a bit slower) while crossing sideways. The nose points along its own velocity.
 */
function updateFlyby(parts, t) {
	const f = parts.flyby;
	if (!f || !f.ships.length) return;
	let a = f.active;
	if (!a && t >= f.next) {
		const R = Math.random, side = R() < 0.5 ? -1 : 1, dur = 14 + R() * 8;
		const d0 = 120 + R() * 80;
		// it closes in at 15..45 % of our speed, but never nearer than 45 units
		const k = Math.min(0.15 + R() * 0.3, (d0 - 45) / (SPEED * dur)), d1 = d0 - SPEED * k * dur;
		const y0 = (R() - 0.5) * 0.26 * d0, y1 = y0 * (0.6 + R() * 0.6) + (R() - 0.5) * 0.1 * d1;
		const from = V3(-side * 0.42 * d0, y0, -d0), to = V3(side * 0.42 * d1, y1, -d1);
		const vel = to.clone().sub(from).divideScalar(dur);
		a = f.active = {
			s: f.ships[Math.floor(R() * f.ships.length)], t0: t, dur, from, to,
			heading: vel.clone().add(V3(0, 0, -SPEED)).normalize(), len: 10 + R() * 8, bank: (R() - 0.5) * 0.5,
		};
		a.s.holder.visible = true;
	}
	if (!a) return;
	const u = (t - a.t0) / a.dur;
	if (u > 1 || u < 0) {
		a.s.holder.visible = false;
		f.active = null;
		f.next = t + 25 + Math.random() * 35;
		return;
	}
	const h = a.s.holder;
	h.position.lerpVectors(a.from, a.to, u);
	h.scale.setScalar(a.len);
	// orient in the local space of the view group: +Z (the nose) along the heading
	h.quaternion.setFromRotationMatrix(_m.lookAt(a.heading, _p.set(0, 0, 0), _e1.set(0, 1, 0)));
	h.rotateZ(a.bank);

	a.s.glow.material.opacity = 0.32 + 0.08 * Math.sin(t * 23);
}

// ---------------------------------------------------------------- the player's main planet

// where the fly-out ends: the main planet ahead, a little right of and below the centre
const HOME_POS = V3(85, -20, -285), HOME_R = 46, HOME_STOP = 82;
const HOME_LIGHT = V3(0.75, 0.42, -0.5).normalize();

/** Textured globe like the 3D views of the game: triplanar ground for solid worlds, bands for gas. */
function homeMaterial(map, look) {
	const h = (n) => { const x = Math.sin(n * 127.1) * 43758.5453; return x - Math.floor(x); };
	return new THREE.ShaderMaterial({
		name: 'home_planet', transparent: true,
		uniforms: { map: { value: map }, uLight: { value: HOME_LIGHT }, uTri: { value: look.tri ? 1 : 0 }, uOff: { value: h(look.seed + 7) }, uSpin: { value: 0 }, uFade: { value: 0 },
			uTint: { value: V3(0.9 + h(look.seed) * 0.2, 0.94 + h(look.seed + 3) * 0.12, 0.9 + h(look.seed) * 0.2) } },
		vertexShader: /* glsl */`
			varying vec3 vN, vVN, vV; varying vec2 vUv;
			void main() {
				vN = normal; vUv = uv;
				vVN = normalize( normalMatrix * normal );
				vec4 mv = modelViewMatrix * vec4( position, 1.0 );
				vV = normalize( - mv.xyz );
				gl_Position = projectionMatrix * mv;
			}`,
		fragmentShader: /* glsl */`
			uniform sampler2D map; uniform vec3 uLight, uTint; uniform float uTri, uOff, uSpin, uFade;
			varying vec3 vN, vVN, vV; varying vec2 vUv;
			void main() {
				vec3 n = normalize( vN );
				float cs = cos( uSpin ), sn = sin( uSpin );
				vec3 q = vec3( cs * n.x - sn * n.z, n.y, sn * n.x + cs * n.z );
				vec3 c;
				if ( uTri < 0.5 ) c = texture2D( map, vec2( vUv.x + uOff + uSpin / 6.2832, vUv.y ) ).rgb;
				else {
					vec3 w = pow( abs( q ), vec3( 4.0 ) ); w /= w.x + w.y + w.z;
					float k = 1.4;
					c = texture2D( map, q.zy * k + vec2( uOff, 0.0 ) ).rgb * w.x
						+ texture2D( map, q.xz * k + vec2( uOff + 0.37, 0.21 ) ).rgb * w.y
						+ texture2D( map, q.xy * k + vec2( uOff + 0.71, 0.53 ) ).rgb * w.z;
				}
				c *= uTint;
				float l = dot( n, uLight );
				vec3 col = c * ( smoothstep( -0.04, 0.32, l ) * 1.15 + 0.012 );
				float rim = pow( 1.0 - max( dot( normalize( vVN ), vV ), 0.0 ), 3.0 );
				col += vec3( 0.45, 0.65, 1.0 ) * rim * smoothstep( -0.1, 0.5, l ) * 0.5;
				gl_FragColor = vec4( col, uFade );
				#include <colorspace_fragment>
			}`,
	});
}

function buildHome(map, look) {
	const group = new THREE.Group(); group.name = 'home_planet';
	const cfg = { light: HOME_LIGHT, atmo: [0.45, 0.65, 1.0] };
	const body = new THREE.Mesh(new THREE.SphereGeometry(1, 96, 64), homeMaterial(map, look));
	const halo = new THREE.Mesh(new THREE.SphereGeometry(1.08, 48, 32), planetHaloMaterial(cfg));
	group.add(body, halo);
	if (look.ring !== null && look.ring !== undefined) {
		// like the game: a ring seen slightly from above, turned by the planet's tilt
		const nrm = V3(0, Math.sin(1.25), Math.cos(1.25)).applyAxisAngle(V3(0, 0, 1), -look.ring * DEG);
		const rc = { light: HOME_LIGHT, ring: { inner: 1.35, outer: 2.15, normal: nrm.toArray(), color: [0.86, 0.78, 0.64] } };
		const geo = new THREE.RingGeometry(1.35, 2.15, 160, 1);
		geo.applyQuaternion(new THREE.Quaternion().setFromUnitVectors(V3(0, 0, 1), nrm));
		const ring = new THREE.Mesh(geo, ringMaterial(rc)); ring.renderOrder = 1;
		group.add(ring);
		group.userData.ring = ring;
	}
	for (const o of group.children) o.frustumCulled = false;
	group.userData.body = body; group.userData.halo = halo;
	group.position.copy(HOME_POS); group.scale.setScalar(HOME_R);
	group.visible = false;
	return group;
}

/**
 * Renders the scene into `canvas` as a page background.
 * options: { maxPixelRatio = 1.5, fps = 30, textureSize = auto (512 on small screens, else 1024),
 *            shadows = auto (off on small screens), reducedMotion = (media query),
 *            preserveDrawingBuffer = false }
 * Returns { dispose(), renderer, parts, camera, renderAt(t, drift, pulse), startup }.
 */
export function mount(canvas, options = {}) {
	const tStart = performance.now();
	// outside: only open space with the main planet, where the login fly-out ends (game background)
	const outside = options.outside ?? null;
	// the mode this device has in the settings of the game (see pace3d.js)
	let gfx = null; try { gfx = localStorage.getItem('ng_gfx'); } catch (e) { /* no storage */ }
	const maxPixelRatio = options.maxPixelRatio ?? (gfx === 'quality' ? 2 : gfx === 'eco' ? 1 : outside ? 1 : 1.5);
	const frameInterval = 1000 / (options.fps ?? (gfx === 'eco' ? 20 : gfx === 'perf' ? 60 : outside ? 24 : 30));
	const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false, powerPreference: 'high-performance', preserveDrawingBuffer: options.preserveDrawingBuffer === true }); renderer.debug.checkShaderErrors = false;
	renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
	renderer.toneMapping = THREE.ACESFilmicToneMapping;
	renderer.toneMappingExposure = 1.15;
	const small = Math.min(window.innerWidth, window.innerHeight) < 600 || (navigator.deviceMemory !== undefined && navigator.deviceMemory < 4);
	const shadows = options.shadows ?? (!small && !outside);
	renderer.shadowMap.enabled = shadows;
	renderer.shadowMap.type = THREE.PCFSoftShadowMap;
	const parts = buildScene({ textureSize: options.textureSize ?? (outside ? 256 : small ? 512 : 1024), shadows, cabin: !outside });
	if (outside) for (const o of [...parts.scene.children]) if (o !== parts.view) parts.scene.remove(o);
	const aniso = Math.min(4, renderer.capabilities.getMaxAnisotropy());
	if (parts.textures) for (const t of Object.values(parts.textures.hull)) t.anisotropy = aniso;
	const tEnv = performance.now();
	const envTarget = outside ? null : buildEnvironment(renderer);
	if (envTarget) parts.scene.environment = envTarget.texture;
	const nebulaTarget = options.room ? null : bakeNebula(renderer, small ? 2048 : 4096);
	if (nebulaTarget) { parts.sky.material.map = nebulaTarget.texture; parts.sky.material.color.set(0xffffff); }
	else parts.scene.remove(parts.view);
	const tEnvDone = performance.now();

	const camera = new THREE.PerspectiveCamera(70, 1, 0.1, 2000);
	const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
	let reduced = options.reducedMotion ?? motionQuery.matches;
	let raf = 0, last = 0, disposed = false, baseFov = 70;
	const room = options.room ? options.room({ parts, camera, renderer }) : null;
	// options.time: start the clock there, so the sky goes on where the previous page left it
	const t0 = performance.now() - (options.time ?? 0) * 1000;

	// fly-out after a successful login: the camera speeds up, passes through the window pane and
	// slows down again in front of the main planet; the stars rush past on the way
	let fly = null, signal = null, onBackDone = null;
	// turn to the side wall (registration): 0 = window, 1 = terminal
	let turn = options.turn ?? 0, turnAnim = null;
	const turnNow = () => {
		if (!turnAnim) return turn;
		const q = Math.min(1, (performance.now() - turnAnim.t0) / turnAnim.dur);
		const e = q * q * q * (q * (q * 6 - 15) + 10);
		turn = turnAnim.from + (turnAnim.to - turnAnim.from) * e;
		if (q >= 1) { const done = turnAnim.resolve; turnAnim = null; done(); }
		return turn;
	};
	const sigCol = new THREE.Color(), GLOW_BASE = LAMP.glow.clone(), LIGHT_BASE = LAMP.light.clone();
	const applyFly = (t) => {
		const q = Math.min(1, (performance.now() - fly.t0) / fly.dur);
		const p = fly.back ? 1 - q : q; // back: from the planet through the window into the cabin (logout)
		const e = p * p * p * (p * (p * 6 - 15) + 10); // smootherstep: starts and stops gently
		if (fly.z0 === undefined) { fly.z0 = camera.position.z; fly.x0 = camera.position.x; fly.y0 = camera.position.y; }
		const home = parts.home;
		const zEnd = HOME_POS.z + HOME_STOP;
		const z = fly.z0 + (zEnd - fly.z0) * e;
		const c = 1 - Math.min(1, e * 4);
		camera.position.set(fly.x0 * c, fly.y0 * c, z);
		// turn right towards the main planet, slowly over most of the flight; it ends in the middle of the view
		const k0 = Math.min(1, Math.max(0, (p - 0.15) / 0.85)), k = k0 * k0 * k0 * (k0 * (k0 * 6 - 15) + 10);
		camera.lookAt(HOME_POS.x * k, HOME_POS.y * k, (z - 10) + (HOME_POS.z - z + 10) * k);
		if (home) {
			// it fades in late in the turn, and never faster than 0.8 s after its texture arrived
			const f0 = Math.min(1, Math.max(0, (p - 0.5) / 0.4)), fp = f0 * f0 * (3 - 2 * f0);
			const fl = Math.min(1, (performance.now() - home.userData.born) / 800);
			const fade = Math.min(fp, fl * fl * (3 - 2 * fl));
			home.visible = fade > 0;
			const u = home.userData.body.material.uniforms;
			u.uFade.value = fade;
			u.uSpin.value = t * 0.012;
			// the atmosphere comes up softly with the planet (squared: it trails the body a little)
			home.userData.halo.visible = fade > 0;
			home.userData.halo.material.uniforms.uFade.value = fade * fade;
			if (home.userData.ring) { home.userData.ring.visible = fade > 0.02; home.userData.ring.material.uniforms.uOpacity.value = fade; }
		}
		camera.fov = baseFov + 16 * Math.sin(Math.min(1, p * 1.3) * Math.PI / 2);
		camera.updateProjectionMatrix();
		// the stars cover extra ground while the camera moves: an offset that grows with the flight
		parts.stars.material.uniforms.uTravel.value = (parts.stars.material.uniforms.uTravel.value + e * 1500) % STAR_L;
		parts.debris.material.uniforms.uTravel.value = (parts.debris.material.uniforms.uTravel.value + e * 1000) % DEBRIS_L;
	};
	// the main planet, textured like in the game; resolves when it is in the scene (or could not load)
	const addHome = (look, wait = 900) => new Promise((resolve) => {
		let done = false;
		const finish = (map) => {
			if (done) return; done = true;
			if (map && !disposed) {
				map.colorSpace = THREE.SRGBColorSpace; map.wrapS = map.wrapT = THREE.RepeatWrapping;
				map.anisotropy = Math.min(4, renderer.capabilities.getMaxAnisotropy());
				parts.home = buildHome(map, look);
				parts.home.userData.born = outside || back ? -1e9 : performance.now();
				parts.scene.add(parts.home);
				parts.home.visible = true; renderer.compile(parts.scene, camera); parts.home.visible = false;
			}
			resolve();
		};
		new THREE.TextureLoader().load(look.tex, finish, undefined, () => finish(null));
		if (wait) setTimeout(() => finish(null), wait);
	});
	const renderAt = (t, drift = driftAt(t), pulse = pulseAt(t)) => {
		applyState(parts, camera, t, drift, pulse, outside ? 0 : turnNow());
		if (signal) {
			// three flashes in the signal colour with dark gaps, then back to the own colour
			const s = (performance.now() - signal.t0) / 1000, u = parts.strips.material.uniforms;
			if (u) {
				u.uSig.value.copy(signal.col);
				if (s < 1.25) { const on = (s % 0.42) < 0.26; u.uSigAmt.value = on ? 1 : 0.6; u.uDim.value = on ? 0 : 1; }
				else { u.uSigAmt.value = Math.max(0, 1 - (s - 1.25) * 2); u.uDim.value = 0; }
				// the room light and the glow around the tubes take the colour too
				const amt = u.uSigAmt.value, lit = 1 - 0.9 * u.uDim.value;
				sigCol.setRGB(signal.col.x, signal.col.y, signal.col.z);
				parts.glow.material.color.copy(GLOW_BASE).lerp(sigCol, amt);
				parts.glow.material.opacity *= lit;
				for (const l of [parts.tunnelLight, ...parts.sideLights]) { l.color.copy(LIGHT_BASE).lerp(sigCol, amt); l.intensity *= lit * (1 + amt * 0.4); }
				if (s > 1.8) { signal = null; parts.glow.material.color.copy(GLOW_BASE); for (const l of [parts.tunnelLight, ...parts.sideLights]) l.color.copy(LIGHT_BASE); }
			}
			// the ship shakes a little (wrong login)
			if (signal && signal.shake && s < 0.9) {
				const a = 0.035 * (1 - s / 0.9);
				camera.position.x += a * Math.sin(s * 57); camera.position.y += a * Math.sin(s * 71 + 1.3);
				camera.rotation.z += a * 0.35 * Math.sin(s * 49 + 0.5);
			}
		}
		if (fly) {
			applyFly(t);
			if (fly.back && performance.now() - fly.t0 >= fly.dur) {
				fly = null;
				if (parts.home) parts.home.visible = false;
				camera.fov = baseFov; camera.updateProjectionMatrix();
				if (fly === null && onBackDone) { const f = onBackDone; onBackDone = null; f(); }
			}
		}
		if (room) room(t, turn, reduced);
		renderer.render(parts.scene, camera);
	};
	const renderStatic = () => renderAt(outside ? (performance.now() - t0) / 1000 : 0, 0.35, 0.7);

	const resize = () => {
		const w = canvas.clientWidth || window.innerWidth, h = canvas.clientHeight || window.innerHeight;
		renderer.setSize(w, h, false);
		camera.aspect = w / h;
		// 70 deg vertical on landscape screens; widen on portrait so the whole window stays in view
		const tanV = Math.max(Math.tan(35 * DEG), 0.43 / camera.aspect);
		camera.fov = baseFov = 2 * Math.atan(tanV) / DEG;
		camera.updateProjectionMatrix();
		// LED sprites are sized in world units: pixels per unit at distance 1
		parts.leds.material.uniforms.uPx.value = h * renderer.getPixelRatio() / (2 * tanV);
		// star sizes are in CSS pixels of a 900 px high view
		const scale = renderer.getPixelRatio() * Math.min(1.5, Math.max(0.75, h / 900));
		parts.stars.material.uniforms.uScale.value = scale;
		parts.debris.material.uniforms.uScale.value = scale;
		if (reduced) renderStatic();
	};

	const frame = (time) => {
		raf = requestAnimationFrame(frame);
		if (time - last < frameInterval - 1) return;
		last = time;
		renderAt((time - t0) / 1000);
	};
	const start = () => {
		cancelAnimationFrame(raf);
		if (disposed) return;
		if (reduced) renderStatic(); else raf = requestAnimationFrame(frame);
	};
	const onMotionChange = (e) => { if (options.reducedMotion === undefined) { reduced = e.matches; start(); } };

	window.addEventListener('resize', resize);
	motionQuery.addEventListener?.('change', onMotionChange);
	resize();
	// first frame right away (compiles the shaders and uploads the textures), then the loop
	renderStatic();
	renderer.getContext().finish();
	const tDone = performance.now();
	// ship models: data-ships on the canvas names their folder ("" = no passing ships)
	const shipBase = canvas.dataset.ships !== undefined ? canvas.dataset.ships : new URL('./ships/', import.meta.url).href;
	if (!reduced && shipBase && !outside) loadShips(parts, shipBase);
	if (outside) {
		fly = { t0: -1e9, dur: 1 };
		// cruise: the stars drift past slowly behind the interface (from the moment the login flight ended)
		parts.cruise = { from: options.cruiseFrom ?? (options.time ?? 0), k: options.cruiseSpeed ?? 0.12 };
	}
	// back (logout): start at the end pose of the fly-out, with the main planet, until flyBack() is called
	const back = options.back ?? null;
	if (back) {
		fly = { t0: -1e9, dur: 1 };
		parts.cruise = { from: back.cruiseFrom ?? (options.time ?? 0), k: 0.12 };
	}
	// outside: resolves once the main planet is in the scene, so the page shows the canvas only then
	const homeLook = outside || (back && back.look);
	const ready = homeLook && homeLook.tex ? addHome(homeLook, back ? 2500 : 0).then(() => { if (reduced) renderStatic(); }) : Promise.resolve();
	const startup = {
		total: Math.round(tDone - tStart), textures: Math.round(parts.timing.textures), geometry: Math.round(parts.timing.geometry),
		environment: Math.round(tEnvDone - tEnv), firstFrame: Math.round(tDone - tEnvDone),
	};
	start();

	return {
		renderer, parts, camera, renderAt, startup, ready, resize,
		/** Reduced motion: draws the picture again after something changed. */
		refresh() { if (reduced && !disposed) renderStatic(); },
		/** Renders the last frame of the fly-out (open space) at w x h and returns it as an image data URL. */
		snapshotOutside(w = 2560, h = 1440, t = 40, type = 'image/webp', quality = 0.92) {
			cancelAnimationFrame(raf);
			const prevRatio = renderer.getPixelRatio(), prevFly = fly;
			renderer.setPixelRatio(1);
			renderer.setSize(w, h, false);
			camera.aspect = w / h;
			camera.fov = baseFov = 2 * Math.atan(Math.max(Math.tan(35 * DEG), 0.43 / camera.aspect)) / DEG;
			camera.updateProjectionMatrix();
			// no passing ship in the still picture
			const fb = parts.flyby, nextFlyby = fb ? fb.next : 0;
			if (fb) { if (fb.active) { fb.active.s.holder.visible = false; fb.active = null; } fb.next = Infinity; }
			fly = { t0: -1e9, dur: 1 };
			renderAt(t);
			const url = canvas.toDataURL(type, quality);
			fly = prevFly;
			if (fb) fb.next = nextFlyby;
			renderer.setPixelRatio(prevRatio);
			resize();
			start();
			return url;
		},
		/** Flies out through the window; resolves after `dur` ms (at once with reduced motion). */
		flyOut(dur = 3800, look = null) {
			if (reduced || disposed) return Promise.resolve();
			// the planet's texture loads during the green signal and the first half of the flight
			if (look && look.tex) addHome(look, 0);
			signal = { t0: performance.now(), col: new THREE.Vector3(0.12, 1.0, 0.35) };
			start();
			return new Promise((resolve) => setTimeout(() => {
				fly = { t0: performance.now(), dur };
				setTimeout(resolve, dur);
			}, 1300));
		},
		/** Logout: fly back from the planet through the window into the cabin; resolves when inside. */
		flyBack(dur = 3400) {
			if (!back || disposed) return Promise.resolve();
			if (parts.cruise) parts.cruise.until = (performance.now() - t0) / 1000;
			if (reduced) { fly = null; renderStatic(); return Promise.resolve(); }
			fly = { t0: performance.now(), dur, back: true };
			start();
			return new Promise((resolve) => { onBackDone = resolve; });
		},
		/** Swings the camera to the side wall (1) or back to the window (0); resolves at the end. */
		turnTo(to, dur = 1700) {
			to = to ? 1 : 0;
			if (turnAnim) { turnAnim.resolve(); turnAnim = null; }
			if (disposed || turn === to) return Promise.resolve();
			if (reduced) { turn = to; renderStatic(); return Promise.resolve(); }
			return new Promise((resolve) => { turnAnim = { from: turn, to, t0: performance.now(), dur, resolve }; start(); });
		},
		/** 0 = looking at the window, 1 = at the side wall. */
		get turn() { return turn; },
		/** Wrong login: the tubes flash red and the ship shakes a little. */
		signalError() {
			if (disposed) return;
			signal = { t0: performance.now(), col: new THREE.Vector3(1.0, 0.06, 0.04), shake: !reduced };
			start();
			if (reduced) { const tick = () => { renderStatic(); if (signal) setTimeout(tick, 60); }; tick(); }
		},
		/** Seconds on the scene clock (hand it to the next page as options.time). */
		time() { return (performance.now() - t0) / 1000; },
		/** The frame on screen right now as an image (used as the game background after the fly-out). */
		snapshotFrame(type = 'image/webp', quality = 0.86) {
			if (!reduced) renderAt((performance.now() - t0) / 1000);
			return canvas.toDataURL(type, quality);
		},
		dispose() {
			disposed = true;
			cancelAnimationFrame(raf);
			window.removeEventListener('resize', resize);
			motionQuery.removeEventListener?.('change', onMotionChange);
			parts.scene.traverse((o) => {
				if (!o.isMesh && !o.isPoints && !o.isSprite) return;

				o.geometry.dispose();
				for (const key of ['map', 'normalMap', 'roughnessMap']) o.material[key]?.dispose();
				o.material.dispose();
			});
			parts.windowLight.shadow?.map?.dispose();
			if (envTarget) envTarget.dispose();
			if (nebulaTarget) nebulaTarget.dispose();
			renderer.dispose();
		},
	};
}

if (typeof document !== 'undefined' && !new URL(import.meta.url).searchParams.has('lib')) {
	// game background: open space with the main planet, going on from page to page
	const space = document.querySelector('canvas[data-uxn-space]');
	if (space) {
		try {
			let time = 0, from = 0;
			try {
				const saved = JSON.parse(sessionStorage.getItem('ngSpaceT') || 'null');
				if (saved && saved.t >= 0) {
					time = saved.t + Math.min(30, Math.max(0, (Date.now() - saved.at) / 1000));
					from = saved.h >= 0 ? Math.min(saved.h, time) : time;
				}
			} catch (e) { /* private mode */ }
			let look = null;
			try { look = JSON.parse(space.dataset.home || 'null'); } catch (e) { /* no planet */ }
			const scene = window.uxnSpace = mount(space, { outside: look || {}, time, cruiseFrom: from });
			// the last frame of the previous page (with the planet) stays until the planet is loaded here too
			scene.ready.then(() => requestAnimationFrame(() => requestAnimationFrame(() => {
				space.classList.add('is-ready');
				document.dispatchEvent(new CustomEvent('uxn-space-ready'));
			})));
			// leaving the page: keep the clock and the last frame, the next page starts from both
			addEventListener('pagehide', () => {
				try {
					sessionStorage.setItem('ngSpaceT', JSON.stringify({ t: scene.time(), h: from, at: Date.now() }));
					localStorage.setItem('ngHomeBg', scene.snapshotFrame('image/jpeg', 0.82));
				} catch (e) { /* storage full or blocked */ }
			});
		} catch (err) {
			space.remove(); // no WebGL: the rendered picture behind it stays
			document.dispatchEvent(new CustomEvent('uxn-space-ready'));
		}
	}

	const auto = document.querySelector('canvas[data-uxn-login-3d]');
	if (auto) {
		try {
			// coming from the game's logout: the same sky and planet, then back into the cabin
			let ret = null;
			try { ret = JSON.parse(sessionStorage.getItem('ngReturn') || 'null'); sessionStorage.removeItem('ngReturn'); } catch (e) { /* private mode */ }
			if (ret && !(Date.now() - ret.at < 20000)) ret = null;
			const time = ret ? ret.t + (Date.now() - ret.at) / 1000 : 0;
			window.uxnLogin3d = ret ? mount(auto, { time, back: { look: ret.look, cruiseFrom: ret.h } }) : mount(auto, { turn: document.body.id === 'register' ? 1 : 0 });
			if (ret) document.dispatchEvent(new CustomEvent('uxn-return', { detail: window.uxnLogin3d }));
		} catch (err) {
			// no WebGL: let the page fall back to whatever is behind the canvas
			auto.style.display = 'none';
			document.documentElement.classList.add('uxn-login-3d-failed');
			console.warn('uxn-login-3d: WebGL unavailable, background disabled.', err);
		}
	}
}
