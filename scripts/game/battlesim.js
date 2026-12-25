// Battle simulator on an old tube screen: set up both sides, let the real battle engine calculate, watch it as a pixel fight.
// Opened by any element with data-sim="galaxy:system:planet:type" (see base.js) or ngSim.open({ at, ships, form }).
(function () {
	if (window.ngSim) return;
	// ---------- pixel ships: seen from above, nose to the right; only the upper half, the last row is the middle. a dark, b plate, c light, d glass, e engine ----------
	var S = {
		204: '..bb.....|..abb....|eabbbc...|eabccdccc',
		205: '.bbb........|..abb.......|..abbbb.....|eabbbcccc...|eabbccddcccc',
		206: '...bbbb..........|..aabbb.....cc...|.eaabbbbbbbbbb...|.eabbbccccccbbbb.|eeabbccddccbbcccc',
		207: '....bbbbbb............|...aabbbb....bb.......|..aaabbbbbbbbbbcc.....|eeaabbbbccbbbbbbb.....|.aaabbbccccbbbbbbbb...|eeaabbccddccbbccbbbbb.|eeaabbccddddccccccbccc',
		202: '..bbbbbb....|.aabccbb....|eaabccbbbb..|.aabbbbbbbc.|eaabbbbcddcc',
		203: '..bbbbbbbbb......|.aabccbbccbb.....|eaabccbbccbbb....|.aabccbbccbbbbb..|eaabbbbbbbbbbbcc.|eaabbbbbbbbbcddcc',
		208: '....bbbb........|..aabbbbbb......|.aabbccccbbb....|eaabccccccbbb...|eabbccddccbbbbb.|eabbcddddcbbbccc',
		209: '..bbbbbbbbbbbbb..|.aabbbbbbb..bbbb.|eaabccccb.....bbb|eaabccbbb......bb|.aabbbbbb........|eaabbcddb........',
		210: '..b..|abcb.|abcdc',
		211: '.......bb.......|......bbbb......|.....bbbbb......|...aabbbbbb.....|eaaabbccbbbb....|eaabbccccbbbbb..|eaabbccddccbbccc',
		212: '.bbbbb...|..aaa....|...b.....|..bcb....|..bcdcc..',
		213: '......bbbbbbb.............|...aabbbbbbbbbb...........|eeaabbbbccccbbbbbb........|.aaabbbccccccbbbbbbbbb....|eeaabbbccddccbbbccbbbbbb..|.aaabbccddddccbbccccbbbbb.|eeaabbccddddccccccccccbccc',
		215: '..bbb...................|..aabbbb................|.eaabbbbbbbb......bb....|..aabbccccbbbbbbbbbbbb..|eeaabbccddcccbbbbccbbbb.|eeaabbcddddccccccccccccc',
		231: '..........bbbb................|....bbb..aabbbbb......bb......|...aabbbbbbbbbbbbbbbbbbbb.....|.eeaabbbbccbbbbbccbbbbbbbbb...|..aaabbbccccbbbccccbbb...bbbb.|eeaaabbccddccbbbccbbbbbb......|.eaaabbccddccbbbbbbbccbbbbb...|eeaaabbbccccccccccccddcccccccc'
	};
	// guns seen from the side, barrel to the left, whole picture
	var G = {
		401: '.c.c....|bcbcb...|bbbbb...|.aaaa...|aaaaaa..', 402: 'cccc....|...bbb..|..abbba.|..aaaa..|.aaaaaa.', 403: 'ccccbb....|....bbbb..|ccccbbbba.|...abbbba.|..aaaaaaa.',
		404: 'ccccccbbb...|ccccccbbbbb.|.....abbbba.|....aabbbaa.|...aaaaaaaaa', 405: '.dd.......|dccd.bbb..|.ddbbbbbb.|...abbbba.|..aaaaaaa.',
		406: '..dddd......|.dccccbbbb..|.dccccbbbbb.|..ddddabbba.|....aaabbaa.|...aaaaaaaaa', 410: '...cccccc.......|dddccbbbbbbb....|ddddcbbccbbbb...|dddccbbbbbbbba..|...ccccabbbbaa..|......aaabbbaaa.|.....aaaaaaaaaaa'
	};
	var SAME = { 217: 203, 219: 209, 220: 208, 232: 204, 233: 206, 234: 202, 411: 410 }, DOME = { 407: 13, 408: 20, 409: 28 };
	var PAL = { a: { a: '#0e5a33', b: '#2ea55e', c: '#8dffb4', d: '#f2fff6', e: '#62e4ff' }, d: { a: '#6a3109', b: '#d3741c', c: '#ffc56e', d: '#fff6e6', e: '#ff5b3c' } };
	var made = {};
	function base(id) { var u = D && D.units[id]; id = u && u.like ? u.like : +id; id = SAME[id] || id; return S[id] || G[id] || DOME[id] || id === 214 || id === 216 || id === 218 ? id : (id > 400 ? 404 : u && u.w > 150000 ? 213 : u && u.w > 40000 ? 207 : 204); }
	function sprite(id, side) {
		var k = base(id), key = k + side; if (made[key]) return made[key];
		var c = document.createElement('canvas'), x = c.getContext('2d'), P = PAL[side], rows, i, j;
		if (DOME[k]) { c.width = 7; c.height = 6; x.fillStyle = P.a; x.fillRect(0, 4, 7, 2); x.fillStyle = P.b; x.fillRect(1, 2, 5, 2); x.fillStyle = P.d; x.fillRect(3, 0, 1, 3); }
		else if (k === 214 || k === 216 || k === 218) {
			var r = k === 214 ? 17 : 13; c.width = c.height = r * 2 + 1;
			for (j = -r; j <= r; j++) for (i = -r; i <= r; i++) {
				var q = i * i + j * j; if (q > r * r) continue;
				if (k === 216 && (i - 9) * (i - 9) + j * j < 90) continue; // a crescent
				var l = (i * 0.6 - j * 0.8) / r, h = l > 0.35 ? 'c' : l > -0.3 ? 'b' : 'a';
				if (k === 214) { if (Math.abs(j) < 1) h = 'a'; var u = (i - 6) * (i - 6) + (j + 7) * (j + 7); if (u < 18) h = u < 3 ? 'd' : 'a'; } else if (k === 218) { if (Math.abs(i) + Math.abs(j) < 6) h = 'd'; else if ((i + j + 60) % 6 === 0) h = 'a'; } else if ((i * 3 + j * 5 + 200) % 11 === 0) h = 'd';
				x.fillStyle = P[h]; x.fillRect(i + r, j + r, 1, 1);
			}
		} else {
			rows = (S[k] || G[k]).split('|'); if (S[k]) rows = rows.concat(rows.slice(0, -1).reverse());
			c.width = rows[0].length; c.height = rows.length;
			rows.forEach(function (row, yy) { for (var xx = 0; xx < row.length; xx++) if (P[row[xx]]) { x.fillStyle = P[row[xx]]; x.fillRect(xx, yy, 1, 1); } });
		}
		if (side === 'd' && (S[k] || k === 216)) { var m = document.createElement('canvas'); m.width = c.width; m.height = c.height; x = m.getContext('2d'); x.scale(-1, 1); x.drawImage(c, -c.width, 0); c = m; }
		return (made[key] = c);
	}
	function icon(id, side) { return sprite(id, side).toDataURL(); }

	// ---------- the tube: the small picture goes through a shader that does what the glass did: curved, line by line, three beams that miss each other a little, phosphor dots, glow, noise ----------
	var FS = 'precision highp float;varying vec2 v;uniform sampler2D T;uniform vec2 S,R;uniform float t,on,dim,burst,tear,calm,dot_;'
		+ 'float h(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}'
		+ 'vec2 bend(vec2 u){u=u*2.-1.;u+=u*(u.yx*u.yx)*vec2(.055,.075);return u*.5+.5;}'
		+ 'vec3 lin(vec2 u){return pow(texture2D(T,u).rgb,vec3(2.2));}'
		// one beam: sharp from left to right, a soft line from top to bottom that grows with its brightness
		+ 'vec3 beam(vec2 u){float y=u.y*S.y-.5,b=floor(y),f=y-b;float px=u.x*S.x-.5,i=floor(px),g=smoothstep(.2,.8,px-i);float x=(i+g+.5)/S.x;'
		+ 'vec3 a=lin(vec2(x,(b+.5)/S.y)),c=lin(vec2(x,(b+1.5)/S.y));vec3 wa=mix(vec3(11.),vec3(3.2),sqrt(a)),wc=mix(vec3(11.),vec3(3.2),sqrt(c));'
		+ 'vec3 line=a*exp(-wa*f*f)+c*exp(-wc*(1.-f)*(1.-f));return mix(mix(a,c,f),line*1.25,on);}'
		+ 'void main(){vec2 u=bend(v);vec2 e=smoothstep(vec2(0.),vec2(.006),u)*smoothstep(vec2(0.),vec2(.006),1.-u);float in_=e.x*e.y;'
		+ 'float ln=floor(u.y*S.y),k=floor(t*25.);'
		+ 'u.x+=((h(vec2(ln,k))-.5)*.0016+sin(u.y*7.+t*1.3)*.0005)*calm;'
		+ 'float band=smoothstep(.06,0.,abs(u.y-fract(k*.137+h(vec2(k,3.)))));u.x+=tear*(band*.05+(h(vec2(ln,k+9.))-.5)*.014);'
		+ 'vec2 m=(u-.5);float miss=(.8+3.2*dot(m,m)*2.)/S.x*.55*(1.+tear*4.);'
		+ 'vec3 c=vec3(beam(u+vec2(miss,0.)).r,beam(u).g,beam(u-vec2(miss,0.)).b);'
		+ 'vec3 g=vec3(0.);vec2 q=1./S;g+=lin(u+q*vec2(2.,0.))+lin(u-q*vec2(2.,0.))+lin(u+q*vec2(0.,2.))+lin(u-q*vec2(0.,2.));g+=.7*(lin(u+q*vec2(4.,3.))+lin(u+q*vec2(-4.,3.))+lin(u+q*vec2(4.,-3.))+lin(u+q*vec2(-4.,-3.)));g+=.22*(lin(u+q*vec2(8.,0.))+lin(u-q*vec2(8.,0.))+lin(u+q*vec2(0.,8.))+lin(u-q*vec2(0.,8.)));'
		+ 'c+=g*.075;'
		// stripes of red, green and blue dots, every second column half a dot lower
		+ 'vec2 fc=gl_FragCoord.xy/dot_;float col=mod(fc.x,3.);vec3 mk=vec3(.62)+vec3(1.-step(1.,col),step(1.,col)-step(2.,col),step(2.,col))*.95;float gap=mod(fc.y+step(3.,mod(fc.x,6.))*2.,4.);mk*=gap<1.?.8:1.04;'
		+ 'c*=mix(vec3(1.),mk,on);'
		+ 'float n=h(v*R+fract(t)*vec2(91.7,37.3));float n2=h(floor(v*S*vec2(.6,1.))+k);'
		+ 'c+=vec3(.0035,.0085,.0055)+(n-.5)*.014*calm;'
		+ 'c*=1.+calm*(.10*smoothstep(.16,0.,abs(fract(u.y+t*.11)-.5))-.03*step(.5,fract(k*.5)));'
		+ 'c=mix(c,vec3(.55,.62,.58)*n2*n2*(.5+.5*step(.3,fract(u.y*3.+t*4.))),burst);'
		+ 'float vg=pow(clamp(20.*u.x*u.y*(1.-u.x)*(1.-u.y),0.,1.),.32);c*=vg*in_*dim;'
		+ 'c=pow(max(c,0.),vec3(1./2.2));vec2 l=(v-vec2(.26,.86))*vec2(1.,1.9);c+=vec3(.05,.06,.06)*smoothstep(.36,0.,length(l))*in_;gl_FragColor=vec4(c,1.);}';
	var gl = null, tex = null, U = {}, pic = null, old = null, burst = 0;
	function tube() { // null when the device has no WebGL: then the plain picture is shown, with the lines of the style sheet
		gl = null; pic = document.createElement('canvas'); old = document.createElement('canvas');
		try { gl = cv.getContext('webgl', { alpha: false, antialias: false, depth: false, powerPreference: 'low-power' }); } catch (e) {}
		if (!gl) return;
		var part = function (type, src) { var o = gl.createShader(type); gl.shaderSource(o, src); gl.compileShader(o); return o; }, p = gl.createProgram();
		gl.attachShader(p, part(gl.VERTEX_SHADER, 'attribute vec2 a;varying vec2 v;void main(){v=a*.5+.5;gl_Position=vec4(a,0.,1.);}')); gl.attachShader(p, part(gl.FRAGMENT_SHADER, FS)); gl.linkProgram(p);
		if (!gl.getProgramParameter(p, gl.LINK_STATUS)) { var c = cv.cloneNode(); cv.replaceWith(c); cv = c; gl = null; return; }
		gl.useProgram(p); gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer()); gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW); gl.enableVertexAttribArray(0); gl.bindAttribLocation(p, 0, 'a'); var at = gl.getAttribLocation(p, 'a'); gl.enableVertexAttribArray(at); gl.vertexAttribPointer(at, 2, gl.FLOAT, false, 0, 0);
		tex = gl.createTexture(); gl.bindTexture(gl.TEXTURE_2D, tex); [[gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE], [gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE], [gl.TEXTURE_MIN_FILTER, gl.LINEAR], [gl.TEXTURE_MAG_FILTER, gl.LINEAR]].forEach(function (x) { gl.texParameteri(gl.TEXTURE_2D, x[0], x[1]); });
		gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);
		['S', 'R', 't', 'on', 'dim', 'burst', 'tear', 'calm', 'dot_'].forEach(function (n) { U[n] = gl.getUniformLocation(p, n); });
		box.classList.add('has-tube');
	}
	function show(t) {
		if (!gl) return;
		// phosphor glows on: what was bright a moment ago fades instead of vanishing
		var o = old.getContext('2d'); o.globalCompositeOperation = 'source-over'; o.fillStyle = 'rgba(0,0,0,' + (still ? 1 : 0.42) + ')'; o.fillRect(0, 0, W, H); o.globalCompositeOperation = 'lighten'; o.drawImage(pic, 0, 0);
		gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, old); gl.viewport(0, 0, cv.width, cv.height);
		var end = box.classList.contains('is-end'), busy = end || box.classList.contains('is-setup');
		gl.uniform2f(U.S, W, H); gl.uniform2f(U.R, cv.width, cv.height); gl.uniform1f(U.t, t % 997); gl.uniform1f(U.on, busy ? 0 : 1); gl.uniform1f(U.dim, end ? 0.1 : busy ? 0.3 : 1.25); gl.uniform1f(U.burst, still ? 0 : burst); gl.uniform1f(U.tear, still || !fight ? 0 : Math.min(1, (fight.shake || 0) / 3)); gl.uniform1f(U.calm, still ? 0 : 1); gl.uniform1f(U.dot_, Math.max(1, Math.round((window.devicePixelRatio || 1) * 0.8)));
		gl.drawArrays(gl.TRIANGLES, 0, 3); burst = burst > 0.03 ? burst * 0.74 : 0;
	}

	// ---------- the set ----------
	var D = null, box = null, ui, cv, T, opt = null, state = null, raf = 0, seq = 0, last = null, still = matchMedia('(prefers-reduced-motion: reduce)').matches;
	var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
	var num = function (n) { return Math.round(+n || 0).toLocaleString(document.documentElement.lang || undefined); };
	var int = function (v) { return Math.min(1e12, +String(v).replace(/[^\d]/g, '') || 0); };
	var snd = function (n) { if (window.uxnSfx && uxnSfx.play) uxnSfx.play(n); };
	var fmt = function (s) { var a = [].slice.call(arguments, 1), i = 0; return String(s).replace(/%s/g, function () { return a[i++]; }); };

	function build() {
		box = document.createElement('div'); box.className = 'sim'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true');
		box.innerHTML = '<div class="sim-set"><div class="sim-top"><i class="sim-led"></i><b class="sim-name"></b><span class="sim-vent"></span><button type="button" class="sim-x" data-do="close"><i class="bi bi-x-lg" aria-hidden="true"></i></button></div>'
			+ '<div class="sim-tube"><canvas class="sim-cv"></canvas><div class="sim-ui" tabindex="-1"></div><div class="sim-crt"><i></i></div></div><div class="sim-keys"></div></div>';
		document.body.appendChild(box); document.documentElement.classList.add('sim-open');
		ui = box.querySelector('.sim-ui'); cv = box.querySelector('.sim-cv'); tube();
		box.addEventListener('click', click); box.addEventListener('input', input); box.addEventListener('change', change);
		box.addEventListener('mousedown', function (e) { if (e.target === box) close(); });
	}
	function close(now) {
		if (now !== true && box && !still) { var b = box; b.classList.add('is-off'); b.removeAttribute('role'); var g = gl; done(); setTimeout(function () { b.remove(); if (g && g.getExtension('WEBGL_lose_context')) g.getExtension('WEBGL_lose_context').loseContext(); }, 420); return; }
		var k = gl; if (box) box.remove(); if (k && k.getExtension('WEBGL_lose_context')) k.getExtension('WEBGL_lose_context').loseContext(); done();
	}
	function done() { cancelAnimationFrame(raf); seq++; gl = null; fight = null; box = null; document.documentElement.classList.remove('sim-open'); document.removeEventListener('keydown', key, true); if (last && last.focus) last.focus(); }
	function key(e) { if (e.key === 'Escape') { e.stopPropagation(); close(); } }
	function keys(html) { box.querySelector('.sim-keys').innerHTML = html; }
	function knob(act, text, cls, ic) { return '<button type="button" class="sim-key ' + (cls || '') + '" data-do="' + act + '">' + (ic ? '<i class="bi ' + ic + '" aria-hidden="true"></i>' : '') + '<span>' + esc(text) + '</span></button>'; }

	// the red button with its price; without enough dark matter it stays dark
	function fire() {
		var c = D.cost, poor = c > D.dm;
		return (c ? '<span class="sim-purse' + (poor ? ' is-poor' : '') + '" title="' + esc(D.dmn) + '">' + DM + '<b>' + num(D.dm) + '</b>' + (poor ? '<em>' + esc(T.poor) + '</em>' : '') + '</span>' : '')
			+ '<button type="button" class="sim-key is-fire" data-do="run"' + (poor ? ' disabled' : '') + '><i class="bi bi-play-fill" aria-hidden="true"></i><span>' + esc(T.run) + '</span>' + (c ? '<small title="' + esc(D.dmn) + '">' + DM + num(c) + '</small>' : '') + '</button>';
	}
	var DM = '<img src="./styles/theme/nextgen/img/res/darkmatter.webp" alt="">';
	function paid(dm) { // the bar of the page shows the new amount too
		if (dm === undefined) return; D.dm = dm;
		document.querySelectorAll('#current_darkmatter').forEach(function (e) { e.textContent = window.view_shortly_number && window.shortly_number ? shortly_number(dm) : num(dm); e.dataset.real = dm; });
	}

	function open(o) {
		if (box) close(true);
		opt = o || {}; last = document.activeElement; build(); document.addEventListener('keydown', key, true);
		box.classList.add('is-boot'); idle(); snd('launch');
		var mine = ++seq, a = String(opt.at || '').split(':');
		fetch('game.php?page=battleSimulator&mode=data&ajax=1&galaxy=' + (+a[0] || 0) + '&system=' + (+a[1] || 0) + '&planet=' + (+a[2] || 0) + '&type=' + (+a[3] || 1), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); }).then(function (d) {
				if (mine !== seq) return;
				D = d; T = d.txt; made = {};
				box.querySelector('.sim-name').textContent = T.title; box.querySelector('.sim-x').setAttribute('aria-label', T.close);
				state = { a: {}, d: {}, at: Object.assign({}, d.me.tech), dt: Object.assign({}, d.foe.tech), res: Object.assign({ 901: 0, 902: 0, 903: 0 }, d.foe.res) };
				var given = opt.ships || {}, any = Object.keys(given).some(function (k) { return given[k] > 0; });
				d.me.ships.forEach(function (s) { state.a[s[0]] = any ? int(given[s[0]] || 0) : 0; });
				Object.keys(given).forEach(function (k) { if (given[k] > 0) state.a[k] = int(given[k]); });
				Object.keys(d.foe.units || {}).forEach(function (k) { state.d[k] = +d.foe.units[k]; });
				if (opt.units) Object.keys(opt.units).forEach(function (k) { if (D.units[k]) state.d[k] = int(opt.units[k]); });
				setTimeout(function () { if (mine === seq && box) { box.classList.remove('is-boot'); setup(); } }, still ? 0 : 500);
			}).catch(function () { if (box) ui.innerHTML = '<p class="sim-line is-bad">ERR</p>'; });
	}

	// ---------- setting up ----------
	function rows(side) {
		var set = state[side], have = {}; if (side === 'a') D.me.ships.forEach(function (s) { have[s[0]] = s[1]; });
		var ids = Object.keys(set).map(Number).filter(function (id) { return D.units[id] && (side === 'a' || !(id > 400 && id > 499)); }).sort(function (x, y) { return x - y; });
		return ids.map(function (id) {
			return '<li><img src="' + icon(id, side) + '" alt=""><label for="sim-' + side + id + '">' + esc(D.units[id].n) + '</label>'
				+ (have[id] !== undefined ? '<button type="button" class="sim-max" data-do="max" data-id="' + id + '" data-n="' + have[id] + '">/' + num(have[id]) + '</button>' : '')
				+ '<input id="sim-' + side + id + '" data-side="' + side + '" data-id="' + id + '" inputmode="numeric" autocomplete="off" value="' + set[id] + '"></li>';
		}).join('');
	}
	function more(side) {
		var out = Object.keys(D.units).filter(function (id) { return state[side][id] === undefined && !(side === 'a' && (id > 400 || D.units[id].npc)); }).map(function (id) { return '<option value="' + id + '">' + esc(D.units[id].n) + '</option>'; });
		return out.length ? '<select class="sim-add" data-add="' + side + '" aria-label="' + esc(T.add) + '"><option value="">+ ' + esc(T.add) + '</option>' + out.join('') + '</select>' : '';
	}
	function tech(side) {
		var guess = side === 'd' && !D.foe.known.tech;
		return '<div class="sim-tech' + (guess ? ' is-guess' : '') + '">' + [109, 110, 111].map(function (id) { return '<label><span>' + esc(D.tech[id]) + '</span><input data-tech="' + side + '" data-id="' + id + '" inputmode="numeric" maxlength="3" value="' + state[side + 't'][id] + '"></label>'; }).join('') + (guess ? '<em>' + esc(T.guess) + '</em>' : '') + '</div>';
	}
	function setup() {
		stopFight(); burst = 0.9; idle(); box.classList.remove('is-fight', 'is-end'); box.classList.add('is-setup');
		var f = D.foe;
		ui.innerHTML = '<div class="sim-cols"><section class="is-a"><h3>' + esc(T.you) + '<small>' + esc(D.me.name) + '</small></h3><ul>' + rows('a') + '</ul>' + more('a') + tech('a') + '</section>'
			+ '<section class="is-d"><h3>' + esc(f.name || T.foe) + '<small>' + esc(f.sub || '') + '</small></h3>'
			+ '<p class="sim-spy' + (f.when ? '' : ' is-bad') + '">' + (f.when ? esc(fmt(T.spy_at, f.when)) : esc(T.no_spy)) + '</p><ul>' + rows('d') + '</ul>' + more('d') + tech('d')
			+ '<div class="sim-tech is-res">' + [901, 902, 903].map(function (id) { return '<label><span>' + esc(D.tech[id]) + '</span><input data-res="' + id + '" inputmode="numeric" value="' + state.res[id] + '"></label>'; }).join('') + '</div></section></div>';
		keys(knob('all', T.all, '', 'bi-check2-all') + knob('clear', T.clear, '', 'bi-eraser') + fire());
		ui.scrollTop = 0;
	}
	function input(e) {
		var i = e.target, v = int(i.value); if (i.dataset.side) state[i.dataset.side][i.dataset.id] = v; else if (i.dataset.tech) state[i.dataset.tech + 't'][i.dataset.id] = Math.min(999, v); else if (i.dataset.res) state.res[i.dataset.res] = v; else return;
	}
	function change(e) { var s = e.target; if (!s.dataset.add || !s.value) return; var side = s.dataset.add, id = s.value, top = ui.scrollTop; state[side][id] = 0; setup(); ui.scrollTop = top; var n = box.querySelector('#sim-' + side + id); if (n) { n.focus(); n.select(); } }
	function click(e) {
		var b = e.target.closest('[data-do]'); if (!b) return; var act = b.dataset.do;
		if (act === 'close') close();
		else if (act === 'max') { var i = box.querySelector('#sim-a' + b.dataset.id); i.value = state.a[b.dataset.id] = +b.dataset.n; snd('tick'); }
		else if (act === 'all') { D.me.ships.forEach(function (s) { state.a[s[0]] = s[1]; }); setup(); }
		else if (act === 'clear') { Object.keys(state.a).forEach(function (k) { state.a[k] = 0; }); setup(); }
		else if (act === 'run') run();
		else if (act === 'skip') { if (fight) { fight.skip = true; } }
		else if (act === 'edit') setup();
		else if (act === 'again') play(opt.result);
		else if (act === 'take') take();
	}
	// the chosen ships go into the fleet form: here if it is open, else on the fleet page of this target
	function take() {
		var form = opt.form && document.body.contains(opt.form) ? opt.form : null, picks = form && form.querySelector('input[name^="ship"]');
		if (picks) { form.querySelectorAll('input[name^="ship"]').forEach(function (i) { var id = i.name.slice(4), h = D.me.ships.filter(function (s) { return s[0] == id; })[0]; i.value = Math.min(state.a[id] || 0, h ? h[1] : 0); i.dispatchEvent(new Event('input', { bubbles: true })); }); close(); return; }
		if (form) { close(); return; }
		try { sessionStorage.setItem('ng_sim_ships', JSON.stringify(state.a)); } catch (e) {}
		var a = String(opt.at).split(':'), url = 'game.php?page=fleetTable&galaxy=' + a[0] + '&system=' + a[1] + '&planet=' + a[2] + '&planettype=' + (a[3] || 1) + '&target_mission=1';
		close(); if (window.ngReload) window.ngReload(url); else location.href = url;
	}

	function run() {
		var body = new URLSearchParams(), n = 0, a = String(opt.at || '').split(':');
		Object.keys(state.a).forEach(function (k) { if (state.a[k] > 0) { body.append('a[' + k + ']', state.a[k]); n++; } });
		if (!n) { snd('error'); var h = box.querySelector('.is-a h3'); h.classList.remove('is-shake'); void h.offsetWidth; h.classList.add('is-shake'); h.querySelector('small').textContent = T.need; ui.scrollTop = 0; return; }
		Object.keys(state.d).forEach(function (k) { if (state.d[k] > 0) body.append('d[' + k + ']', state.d[k]); });
		[109, 110, 111].forEach(function (k) { body.append('at[' + k + ']', state.at[k]); body.append('dt[' + k + ']', state.dt[k]); });
		[901, 902, 903].forEach(function (k) { body.append('r[' + k + ']', state.res[k]); });
		['galaxy', 'system', 'planet', 'type'].forEach(function (k, i) { body.append(k, +a[i] || (i === 3 ? 1 : 0)); });
		box.classList.remove('is-setup'); ui.innerHTML = '<p class="sim-line is-type">&gt; ' + esc(T.busy) + '<i>_</i></p>'; keys(''); snd('confirm');
		var mine = ++seq;
		Promise.all([fetch('game.php?page=battleSimulator&mode=run&ajax=1', { method: 'POST', body: body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (r) { return r.json(); }), new Promise(function (r) { setTimeout(r, still ? 0 : 900); })])
			.then(function (r) { if (mine !== seq || !box) return; paid(r[0].dm); if (!r[0].ok) throw 0; opt.result = r[0]; play(r[0]); })
			.catch(function () { if (mine === seq && box) { setup(); snd('error'); } });
	}

	// ---------- the picture ----------
	var W = 320, H = 180, X, fight = null, stars = [];
	function size() {
		var r = cv.getBoundingClientRect(), k = Math.max(2, Math.round(r.width / (r.width < 560 ? 190 : 256)));
		W = Math.max(120, Math.ceil(r.width / k)); H = Math.max(90, Math.ceil(r.height / k)); if (gl) { var q = Math.min(2, window.devicePixelRatio || 1); cv.width = Math.round(r.width * q); cv.height = Math.round(r.height * q); }
		else { pic = cv; }
		pic.width = old.width = W; pic.height = old.height = H; X = pic.getContext('2d'); X.imageSmoothingEnabled = false;
		stars = []; for (var i = 0; i < W * H / 420; i++) stars.push([Math.random() * W, Math.random() * H, 1 + Math.random() * 2.4 | 0]);
	}
	function sky(t) { X.fillStyle = '#020a06'; X.fillRect(0, 0, W, H); for (var i = 0; i < stars.length; i++) { var s = stars[i]; X.fillStyle = s[2] === 3 ? '#4fae78' : s[2] === 2 ? '#256a45' : '#123c27'; X.fillRect((s[0] - t * s[2] * 4) % W + (((s[0] - t * s[2] * 4) % W) < 0 ? W : 0) | 0, s[1] | 0, 1, 1); } }
	var eco = false; try { eco = localStorage.getItem('ng_gfx') === 'eco'; } catch (e) {}
	function loop(draw) { // an old screen: 25 pictures a second are plenty
		cancelAnimationFrame(raf); size(); var t0 = performance.now(), at = -1, step = eco ? 80 : 40;
		(function go(now) { if (!box) return; raf = requestAnimationFrame(go); if (document.hidden || now - at < step) return; at = now; draw(Math.max(0, (now - t0) / 1000)); show(now / 1000); })(t0);
	}
	function idle() { loop(function (t) { sky(still ? 0 : t); }); }
	function stopFight() { fight = null; }

	function play(r) {
		var rs = r.rounds, mine = ++seq; burst = 1; box.classList.remove('is-setup', 'is-end'); box.classList.add('is-fight');
		ui.innerHTML = '<div class="sim-hud"><b class="is-a">' + esc(T.you) + '<i></i></b><span></span><b class="is-d">' + esc(D.foe.name || T.foe) + '<i></i></b></div>';
		keys(knob('skip', T.skip, '', 'bi-skip-end-fill'));
		size();
		var F = fight = { units: [], shots: [], booms: [], skip: false }, ground = r.ground, gy = H - Math.round(H * 0.16), narrow = W < 230;
		// how many pictures stand for a kind of unit: grows slowly with its number
		var shown = function (n) { return n <= 0 ? 0 : Math.min(7, Math.max(1, Math.round(Math.log2(n + 1)))); };
		var place = function (side, ids, guns) {
			var list = []; ids.forEach(function (id) { var k = shown(rs[0][side][id]); for (var i = 0; i < k; i++) list.push({ id: id, side: side, i: i, k: k, n0: rs[0][side][id], sp: sprite(id, side), gun: guns }); });
			if (guns) { // along the ground, big ones behind
				var dm = list.filter(function (u) { return DOME[base(u.id)]; }), g = list.filter(function (u) { return !DOME[base(u.id)]; }), from = W * (narrow ? 0.42 : 0.5), room = W - from - 6;
				dm = dm.filter(function (u) { return u.i === 0; }); g.forEach(function (u, i) { u.x = from + room * (g.length < 2 ? 0.5 : i / (g.length - 1)) - u.sp.width / 2; u.y = gy - u.sp.height + 1 + (i % 2) * 3; });
				dm.forEach(function (u, i) { u.k = 1; u.dome = DOME[base(u.id)] * (narrow ? 0.8 : 1); u.x = from + room * (0.28 + 0.36 * i) - 3; u.y = gy - 5; }); return g.concat(dm);
			}
			var top = 16, h = (ground ? gy - 24 : H - 14) - top, x = side === 'a' ? W * 0.42 : W * 0.6, dir = side === 'a' ? -1 : 1, y = top, colw = 0;
			list.sort(function (p, q) { return p.sp.height * p.sp.width - q.sp.height * q.sp.width; }).forEach(function (u) { // small ones in front
				if (y + u.sp.height > top + h && y > top) { y = top + (Math.random() * 6 | 0); x += dir * (colw + 5); colw = 0; }
				u.x = side === 'a' ? x - u.sp.width : x; u.y = y; y += u.sp.height + 3; colw = Math.max(colw, u.sp.width);
			});
			var by = {}; list.forEach(function (u) { (by[Math.round(side === 'a' ? u.x + u.sp.width : u.x)] = by[Math.round(side === 'a' ? u.x + u.sp.width : u.x)] || []).push(u); });
			Object.keys(by).forEach(function (k) { var c = by[k], e = c[c.length - 1], add = (top + h - e.y - e.sp.height) / 2; if (add > 0) c.forEach(function (u) { u.y += add; }); });
			var edge = Math.min.apply(null, list.map(function (u) { return side === 'a' ? u.x : W - u.x - u.sp.width; }).concat([4])); if (edge < 4) list.forEach(function (u) { u.x += (side === 'a' ? 1 : -1) * Math.min(4 - edge, W * 0.3); });
			return list;
		};
		var ida = Object.keys(rs[0].a), idd = Object.keys(rs[0].d);
		F.units = place('a', ida, false).concat(place('d', idd.filter(function (i) { return i < 400; }), false), place('d', idd.filter(function (i) { return i > 400; }), true));
		F.units.forEach(function (u) { u.on = true; u.w = Math.random() * 6; });
		var worth = function (s) { return Object.keys(s).reduce(function (m, id) { return m + s[id] * D.units[id].w; }, 0); }, full = { a: worth(rs[0].a) || 1, d: worth(rs[0].d) || 1 };
		var bars = ui.querySelectorAll('.sim-hud i'), mid = ui.querySelector('.sim-hud span');
		var boom = function (u) { u.on = false; var big = Math.sqrt(u.sp.width * u.sp.height); for (var i = 0; i < 8 + big; i++) F.booms.push({ x: u.x + Math.random() * u.sp.width, y: u.y + Math.random() * u.sp.height, vx: (Math.random() - 0.5) * 34, vy: (Math.random() - 0.5) * 34, t: Math.random() * -0.25, l: 0.4 + Math.random() * 0.5, c: PAL[u.side] }); F.shake = Math.max(F.shake || 0, big > 14 ? 3 : 1); };
		var volley = function (side, part) { // a few shots stand for thousands
			var from = F.units.filter(function (u) { return u.on && u.side === side && !u.dome && base(u.id) !== 212; }), to = F.units.filter(function (u) { return u.on && u.side !== side; }); if (!from.length || !to.length) return;
			for (var i = 0; i < Math.min(16, 4 + from.length); i++) { var a = from[Math.random() * from.length | 0], b = to[Math.random() * to.length | 0], big = a.sp.width > 16 || a.id > 403; F.shots.push({ a: a, b: b, t: -Math.random() * part, big: big, miss: Math.random() < 0.25, s: side, rocket: base(a.id) === 401 || base(a.id) === 211 }); }
		};
		var fall = function (side, n) { // the losses of this round
			var next = rs[n][side]; Object.keys(rs[0][side]).forEach(function (id) { var mineU = F.units.filter(function (u) { return u.on && u.side === side && u.id == id; }), left = next[id] || 0, keep = left <= 0 ? 0 : Math.max(1, Math.ceil((mineU[0] ? mineU[0].k : 0) * left / rs[0][side][id])); mineU.slice(keep).forEach(boom); });
			var v = worth(next) / full[side]; bars[side === 'a' ? 0 : 1].style.setProperty('--v', Math.max(0, Math.min(1, v)));
		};
		var beats = [], t = still ? 0.2 : 1.5, R = rs.length - 1, len = R > 4 ? 1.7 : 2.1;
		for (var n = 1; n <= R; n++) (function (n) {
			beats.push([t, function () { mid.textContent = fmt(T.round, n) + '/' + R; snd('tick'); volley('a', 0.5); }], [t + len * 0.3, function () { volley('d', 0.5); }], [t + len * 0.45, function () { fall('d', n); if (rs[n - 1].d && worth(rs[n].d) < worth(rs[n - 1].d)) snd('soft'); }], [t + len * 0.7, function () { fall('a', n); }]); t += len;
		})(n);
		var end = t + 0.6, prev = 0;
		loop(function (now) {
			if (mine !== seq) return; var dt = Math.min(0.1, now - prev); prev = now;
			while (beats.length && beats[0][0] <= now && !F.skip) beats.shift()[1]();
			X.save(); if (F.shake > 0.2) { X.translate((Math.random() - 0.5) * F.shake * 2 | 0, (Math.random() - 0.5) * F.shake * 2 | 0); F.shake *= 0.86; }
			sky(now);
			if (ground) { X.fillStyle = '#3b1c07'; X.fillRect(0, gy + 2, W, H); X.fillStyle = '#7a3d10'; for (var i = 0; i < W; i += 2) X.fillRect(i, gy + 1 + Math.round(Math.sin(i * 0.09) + Math.sin(i * 0.23)), 2, 2); X.fillStyle = '#54290b'; for (i = 0; i < W; i += 7) X.fillRect(i + (i * 13 % 5), gy + 7 + (i * 29 % Math.max(3, H - gy - 8)), 3, 1); }
			var come = Math.min(1, now / 1.3), e = 1 - (1 - come) * (1 - come);
			F.units.forEach(function (u) {
				var dx = u.gun ? 0 : (u.side === 'a' ? -1 : 1) * (1 - (still ? 1 : e)) * W * 0.6, dy = u.gun || still ? 0 : Math.round(Math.sin(now * 1.6 + u.w) * 1.2); u.px = Math.round(u.x + dx); u.py = Math.round(u.y + dy); if (!u.on) return;
				X.drawImage(u.sp, u.px, u.py); if (u.hit > now) { X.globalCompositeOperation = 'lighter'; X.drawImage(u.sp, u.px, u.py); X.globalCompositeOperation = 'source-over'; }
				if (u.dome) { X.fillStyle = u.hit > now ? '#fff6e6' : '#d3741c'; for (var a = 0; a <= 36; a++) if (u.hit > now || a % 2) X.fillRect(u.px + 3 + Math.cos(Math.PI * a / 36) * u.dome | 0, gy - Math.sin(Math.PI * a / 36) * u.dome * 0.8 | 0, 1, 1); }
			});
			F.shots = F.shots.filter(function (s) {
				s.t += dt; if (s.t < 0) return true; var x0 = s.a.px + (s.s === 'a' ? s.a.sp.width : 0), y0 = s.a.py + (s.a.gun ? 1 : s.a.sp.height / 2 | 0), x1 = s.b.px + s.b.sp.width / 2, y1 = s.b.py + s.b.sp.height / 2 + (s.miss ? 14 : 0), P = PAL[s.s];
				var L = s.rocket ? 0.5 : s.big ? 0.22 : 0.3, p = s.t / L; if (p >= 1) { if (!s.miss) { s.b.hit = now + 0.12; F.booms.push({ x: x1, y: y1, vx: 0, vy: 0, t: 0, l: 0.2, c: PAL[s.b.side] }); } return false; }
				var steps = Math.max(2, Math.hypot(x1 - x0, y1 - y0) / 1.5 | 0), q0 = s.big ? 0 : p, q1 = s.big ? Math.min(1, p * 2.2) : Math.min(1, p + (s.rocket ? 0.03 : 0.12)); X.fillStyle = s.big ? P.d : P.c;
				for (var k = q0 * steps | 0; k < q1 * steps; k++) { if (s.big && k % 7 === 6) continue; X.fillRect(x0 + (x1 - x0) * k / steps | 0, y0 + (y1 - y0) * k / steps - (s.rocket ? Math.sin(Math.PI * k / steps) * 12 : 0) | 0, s.big || s.rocket ? 2 : 1, s.rocket ? 2 : 1); } return true;
			});
			F.booms = F.booms.filter(function (b) { b.t += dt; if (b.t < 0) return true; if (b.t > b.l) return false; var p = b.t / b.l, z = p < 0.4 ? 3 : p < 0.7 ? 2 : 1; X.fillStyle = p < 0.3 ? b.c.d : p < 0.6 ? b.c.c : b.c.a; X.fillRect(b.x + b.vx * b.t - z / 2 | 0, b.y + b.vy * b.t - z / 2 | 0, z, z); return true; });
			X.restore();
			if (!F.done && (now > end || F.skip)) { F.done = true; F.shots = []; if (F.skip) { F.units.forEach(function (u) { var n1 = rs[R][u.side][u.id] || 0; if (n1 <= 0 || u.i >= Math.max(1, Math.ceil(u.k * n1 / u.n0))) u.on = false; }); } result(r); }
		});
	}

	// ---------- the result ----------
	function result(r) {
		burst = 1;
		box.classList.remove('is-fight'); box.classList.add('is-end'); var win = r.won === 'a', R = r.rounds, z = R[R.length - 1];
		var loss = function (side) { var ids = Object.keys(R[0][side]); return ids.length ? '<ul>' + ids.map(function (id) { var n = R[0][side][id], l = n - (z[side][id] || 0); return '<li><img src="' + icon(id, side) + '" alt=""><span>' + esc(D.units[id].n) + '</span><em>' + num(n) + '</em><b' + (l > 0 ? ' class="is-bad"' : '') + '>' + (l > 0 ? '−' + num(l) : '0') + '</b></li>'; }).join('') + '</ul>' : ''; };
		var fact = function (k, v, more, cls) { return '<div class="' + (cls || '') + '"><span>' + esc(k) + '</span><b>' + v + '</b>' + (more ? '<small>' + more + '</small>' : '') + '</div>'; };
		ui.innerHTML = '<div class="sim-end"><h2 class="' + (win ? 'is-good' : r.won === 'w' ? '' : 'is-bad') + '">' + esc(win ? T.win : r.won === 'w' ? T.draw : T.lose) + '</h2>'
			+ '<div class="sim-facts">' + fact(T.chance, r.chance + ' %', '', r.chance >= 70 ? 'is-good' : r.chance < 40 ? 'is-bad' : '') + fact(T.loot, num(r.loot), r.cargo ? esc(fmt(T.cargo, num(r.cargo[0]), r.cargo[1])) : '') + fact(T.debris, num(r.debris), r.recycler ? esc(num(r.recycler[0]) + ' × ' + r.recycler[1]) : '') + fact(T.moon, r.moon + ' %') + '</div>'
			+ '<div class="sim-cols"><section class="is-a"><h3>' + esc(T.you) + '<small>' + esc(T.losses) + ': ' + num(r.lost[0]) + '</small></h3>' + loss('a') + '</section><section class="is-d"><h3>' + esc(D.foe.name || T.foe) + '<small>' + esc(T.losses) + ': ' + num(r.lost[1]) + '</small></h3>' + loss('d') + '</section></div></div>';
		var form = opt.form && document.body.contains(opt.form), picks = form && opt.form.querySelector('input[name^="ship"]');
		keys(knob('edit', T.edit, '', 'bi-sliders') + knob('again', T.again, '', 'bi-arrow-counterclockwise') + (opt.at ? knob('take', picks ? T.take : form ? T.back : T.attack, 'is-fire', 'bi-bullseye') : ''));
		ui.scrollTop = 0; snd(win ? 'success' : 'warn');
	}
	var rz = 0; addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(function () { if (box && !fight) idle(); }, 200); });
	window.ngSim = { open: open, close: close };
})();
