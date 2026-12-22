/*
 * ultimateXnova admin centre: sliders and live previews of the settings pages.
 * A slider moves the number field next to it; only the number field is sent.
 * [data-live] holds what the server knows (costs, formulas, texts), the rest is worked out here.
 */
(function () {
	'use strict';
	var root = document.getElementById('pa-settings');
	if (!root) return;
	var form = root.querySelector('form');
	var data = {};
	try { data = JSON.parse(root.dataset.known || '{}'); } catch (e) { data = {}; }
	var L = data.l || {};
	var num = new Intl.NumberFormat(document.documentElement.lang || 'de', { maximumFractionDigits: 2 });
	var short = new Intl.NumberFormat(document.documentElement.lang || 'de', { notation: 'compact', maximumFractionDigits: 1 });

	function field(name) { return form.elements['s[' + name + ']']; }
	function val(name) {
		var f = field(name); if (!f) return 0;
		if (f.length && !f.tagName) f = f[f.length - 1]; // hidden 0 + checkbox
		return f.type === 'checkbox' ? (f.checked ? 1 : 0) : parseFloat(String(f.value).replace(',', '.')) || 0;
	}
	function set(f, v) { f.value = v; f.dispatchEvent(new Event('input', { bubbles: true })); }
	function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }
	function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }
	function span(sec) {
		sec = Math.round(sec);
		var d = Math.floor(sec / 86400), h = Math.floor(sec % 86400 / 3600), m = Math.floor(sec % 3600 / 60), s = sec % 60;
		if (d) return num.format(d) + ' ' + L.d + (h ? ' ' + h + ' ' + L.h : '');
		if (h) return h + ' ' + L.h + (m ? ' ' + m + ' ' + L.m : '');
		return m ? m + ' ' + L.m + (s ? ' ' + s + ' ' + L.s : '') : s + ' ' + L.s;
	}

	/* ---------- sliders ---------- */
	root.querySelectorAll('input[data-slide]').forEach(function (slide) {
		var f = slide.closest('.pa-field').querySelector('input[type=number]');
		var stops = slide.dataset.slide ? slide.dataset.slide.split(',').map(Number) : null;
		function where(v) { // position of a value on the slider
			if (!stops) return clamp(v, +slide.min, +slide.max);
			for (var i = 1; i < stops.length; i++) if (v < stops[i]) return i - 1 + clamp((v - stops[i - 1]) / (stops[i] - stops[i - 1]), 0, 1);
			return stops.length - 1;
		}
		function part(v) { return (where(v) - slide.min) / (slide.max - slide.min) * 100; }
		function show() {
			var v = parseFloat(f.value) || 0;
			slide.value = where(v);
			slide.style.setProperty('--p', part(v) + '%');
			slide.setAttribute('aria-valuetext', num.format(v) + ' ' + (slide.dataset.unit || ''));
		}
		slide.style.setProperty('--was', part(parseFloat(f.defaultValue) || 0) + '%');
		slide.addEventListener('input', function (e) {
			e.stopPropagation();
			set(f, stops ? stops[Math.round(slide.value)] : slide.value);
		});
		if (stops) slide.addEventListener('keydown', function (e) { // the arrow keys go from stop to stop
			var up = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1 }[e.key]; if (!up) return;
			e.preventDefault();
			var v = parseFloat(f.value) || 0, next = up > 0 ? stops.find(function (n) { return n > v; }) : stops.filter(function (n) { return n < v; }).pop();
			if (next !== undefined) set(f, next);
		});
		f.addEventListener('input', show);
		show();
	});

	/* ---------- two handles on one track ---------- */
	root.querySelectorAll('.pa-range[data-top]').forEach(function (box) {
		var fs = box.querySelectorAll('input[type=number]'), top = +box.dataset.top, step = box.dataset.step || 1;
		var track = el('div', 'pa-duo'), a = el('input'), b = el('input');
		[a, b].forEach(function (s, i) {
			s.type = 'range'; s.min = 0; s.max = top; s.step = step; s.setAttribute('aria-label', fs[i].getAttribute('aria-label'));
			track.appendChild(s);
			s.addEventListener('input', function (e) {
				e.stopPropagation();
				if (i === 0 && +a.value > +b.value) a.value = b.value;
				if (i === 1 && +b.value < +a.value) b.value = a.value;
				set(fs[i], Math.max(fs[i].min || 0, s.value));
			});
			fs[i].addEventListener('input', show);
		});
		function show() {
			a.value = fs[0].value; b.value = fs[1].value;
			track.style.setProperty('--a', clamp(fs[0].value / top * 100, 0, 100) + '%');
			track.style.setProperty('--b', clamp(fs[1].value / top * 100, 0, 100) + '%');
			box.classList.toggle('is-wrong', +fs[0].value > +fs[1].value);
		}
		box.appendChild(track);
		show();
	});

	/* ---------- back to the saved value ---------- */
	form.addEventListener('input', function (e) {
		var f = e.target, row = f.closest('.pa-field'); if (!row || !f.name || row.classList.contains('is-tall')) return;
		var back = row.querySelector('.pa-undo'), on = row.classList.contains('is-changed');
		if (on && !back) {
			back = el('button', 'pa-undo'); back.type = 'button'; back.title = L.undo; back.setAttribute('aria-label', L.undo);
			back.innerHTML = '<i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>';
			row.appendChild(back);
		} else if (!on && back) back.remove();
	});
	form.addEventListener('click', function (e) {
		var back = e.target.closest('.pa-undo'); if (!back) return;
		e.preventDefault();
		back.closest('.pa-field').querySelectorAll('input[name], select[name], textarea[name]').forEach(function (f) {
			if (f.type === 'hidden') return;
			if (f.type === 'checkbox') f.checked = f.defaultChecked;
			else if (f.tagName === 'SELECT') Array.from(f.options).forEach(function (o) { o.selected = o.defaultSelected; });
			else f.value = f.defaultValue;
			f.dispatchEvent(new Event('input', { bubbles: true }));
		});
	});

	/* ---------- previews ---------- */
	function tile(box, icon, title) {
		var t = el('div', 'pa-tile'); t.innerHTML = '<i class="bi ' + icon + '" aria-hidden="true"></i>';
		t.appendChild(el('small', '', title)); t.appendChild(el('strong')); t.appendChild(el('span'));
		box.appendChild(t);
		return function (main, sub) { t.children[2].textContent = main; t.children[3].textContent = sub || ''; };
	}
	function presets(box, list) {
		var bar = el('div', 'pa-presets'); bar.appendChild(el('span', '', L.presets));
		(list || []).forEach(function (p) {
			var b = el('button', '', p.name); b.type = 'button';
			b.addEventListener('click', function () { Object.keys(p.set).forEach(function (k) {
				var f = field(k); if (!f) return; if (f.length && !f.tagName) f = f[f.length - 1];
				if (f.type === 'checkbox') { f.checked = !!p.set[k]; f.dispatchEvent(new Event('input', { bubbles: true })); } else set(f, p.set[k]);
			}); });
			b.fits = function () { return Object.keys(p.set).every(function (k) { return Math.abs(val(k) - p.set[k]) < 0.0001; }); };
			bar.appendChild(b);
		});
		box.appendChild(bar);
		return function () { bar.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b.fits()); }); };
	}
	// a slider of the preview itself, it belongs to no setting
	function example(box, text, min, max, start, stops, write, draw) {
		var row = el('label', 'pa-example'), out = el('b'), s = el('input');
		s.type = 'range'; s.min = min; s.max = max; s.value = start; s.step = 1;
		row.appendChild(el('span', '', text)); row.appendChild(s); row.appendChild(out); box.appendChild(row);
		var get = function () { return stops ? stops[+s.value] : +s.value; };
		var show = function () { out.textContent = write(get()); s.style.setProperty('--p', (s.value - min) / (max - min) * 100 + '%'); };
		s.addEventListener('input', function (e) { e.stopPropagation(); show(); draw(); });
		show();
		return get;
	}
	var SVG = 'http://www.w3.org/2000/svg';
	function svg(tag, at) { var n = document.createElementNS(SVG, tag); Object.keys(at || {}).forEach(function (k) { n.setAttribute(k, at[k]); }); return n; }

	var views = {
		economy: function (box) {
			var fit = presets(box, data.presets.economy), draw = function () { redraw(); };
			var level = example(box, L.mine, 1, 40, 12, null, function (v) { return v; }, draw);
			var tiles = el('div', 'pa-tiles'); box.appendChild(tiles);
			var build = tile(tiles, 'bi-hammer', L.build), prod = tile(tiles, 'bi-gem', L.prod), full = tile(tiles, 'bi-box-seam', L.full), fly = tile(tiles, 'bi-rocket-takeoff', L.fly), far = tile(tiles, 'bi-stars', L.far);
			function flight(distance) { return Math.max(5, (3500 * Math.sqrt(distance * 10 / data.cargo) + 10) / Math.max(1, Math.floor(val('fleet_speed')))); }
			function redraw() {
				var n = level(), robo = Math.min(10, Math.round(n / 3)), store = Math.round(n / 4);
				var cost = data.mine.cost * Math.pow(data.mine.factor, n - 1);
				build(span(Math.max(val('min_build_time') || 1, Math.floor(cost / (2500 * Math.max(0.0001, val('game_speed')) * (1 + robo)) * 3600))), L.robo.replace('%s', robo));
				var hour = (data.mine.prod[n] + val('metal_basic_income')) * val('resource_multiplier');
				prod(num.format(Math.round(hour)) + ' ' + L.per_h, short.format(hour * 24) + ' ' + L.per_d);
				var room = data.store[store] * val('storage_multiplier') * val('max_overflow');
				full(hour > 0 ? span(room / hour * 3600) : '–', L.store.replace('%s', store) + ' · ' + short.format(room));
				fly(span(flight(2795)), L.cargo); far(span(flight(20000)), L.cargo);
				fit();
			}
			return redraw;
		},
		combat: function (box) {
			var fit = presets(box, data.presets.combat), draw = function () { redraw(); };
			var S = [100000, 250000, 500000, 1000000, 2500000, 5000000, 10000000, 25000000, 50000000, 100000000];
			var P = [100, 500, 1000, 2500, 5000, 10000, 25000, 50000, 100000, 500000];
			var loss = example(box, L.loss, 0, S.length - 1, 4, S, function (v) { return short.format(v); }, draw);
			var pts = example(box, L.points, 0, P.length - 1, 2, P, function (v) { return num.format(v); }, draw);
			var tiles = el('div', 'pa-tiles'); box.appendChild(tiles);
			var field1 = tile(tiles, 'bi-recycle', L.debris), field2 = tile(tiles, 'bi-shield-shaded', L.debris_def), moon = tile(tiles, 'bi-moon-stars', L.moon), noob = tile(tiles, 'bi-shield-check', L.noob);
			function redraw() {
				var v = loss(), d = v * val('debris_percentage_fleet') / 100;
				field1(short.format(d), num.format(val('debris_percentage_fleet')) + ' %');
				field2(short.format(v * val('debris_percentage_defense') / 100), num.format(val('debris_percentage_defense')) + ' %');
				moon(num.format(Math.min(val('moon_chance'), Math.round(d / 100000 * val('moon_factor')))) + ' %', L.at_most.replace('%s', num.format(val('moon_chance')) + ' %'));
				var p = pts(), safe = val('noob_protection') && val('noob_protection_multiplier') > 0 && p <= val('noob_protection_max_points');
				noob(safe ? L.safe : L.open, safe ? L.safe_from.replace('%s', num.format(p * val('noob_protection_multiplier'))) : L.open_all);
				fit();
			}
			return redraw;
		},
		planets: function (box) {
			var scene = el('div', 'pa-orbit'); box.appendChild(scene);
			var side = el('div', 'pa-orbit-side'), tiles = el('div', 'pa-tiles'); box.appendChild(side); side.appendChild(tiles);
			var all = tile(tiles, 'bi-globe2', L.planets), size = tile(tiles, 'bi-bounding-box', L.size);
			side.appendChild(el('small', 'pa-cap', L.colonies));
			var bars = el('div', 'pa-colbars'); side.appendChild(bars);
			for (var i = 1; i <= 20; i++) { var b = el('div'); b.appendChild(el('i')); b.appendChild(el('small', '', i % 5 === 0 || i === 1 ? String(i) : '')); bars.appendChild(b); }
			var tints = ['#c96f3b', '#d98a4a', '#d8b067', '#7fae6a', '#5fa58f', '#4f8fc7', '#4c7fd1', '#5b76c9', '#6a86b8', '#7c93b3', '#8aa3b5', '#9bb0bd', '#a9bcc7', '#bccbd3', '#d3dde2'];
			return function () {
				var n = clamp(Math.round(val('max_planets')), 1, 40), f = val('planet_factor') || 1, W = 900, H = 190, s = svg('svg', { viewBox: '0 0 ' + W + ' ' + H, role: 'img', 'aria-label': L.planets });
				var sum = 0, count = 0;
				s.appendChild(svg('circle', { cx: -58, cy: H / 2, r: 100, fill: '#ffb347' })); s.appendChild(svg('circle', { cx: -58, cy: H / 2, r: 116, fill: '#ff8000', opacity: .22 }));
				for (var i = 1; i <= n; i++) {
					var k = Math.min(i, 15), lo = val('planet_' + k + '_field_min') * f, hi = val('planet_' + k + '_field_max') * f, x = 78 + (W - 110) * (n > 1 ? (i - 1) / (n - 1) : 0);
					var room = (W - 110) / Math.max(1, n) / 2 - 1, r = function (v) { return clamp(Math.sqrt(v) * 1.6, 2, Math.max(3, room)); };
					s.appendChild(svg('path', { d: 'M' + (x - 14) + ' 0 Q' + (x + 14) + ' ' + H / 2 + ' ' + (x - 14) + ' ' + H, fill: 'none', stroke: 'rgba(255,255,255,.1)' }));
					s.appendChild(svg('circle', { cx: x, cy: H / 2, r: r(hi), fill: tints[k - 1], opacity: .35 }));
					var c = svg('circle', { cx: x, cy: H / 2, r: r(lo), fill: tints[k - 1] }), t = svg('title'); t.textContent = i + ': ' + num.format(Math.floor(lo)) + '–' + num.format(Math.floor(hi)); c.appendChild(t); s.appendChild(c);
					if (n <= 20) { var cap = svg('text', { x: x, y: H - 8, 'text-anchor': 'middle' }); cap.textContent = i; s.appendChild(cap); }
					sum += (lo + hi) / 2; count++;
				}
				scene.replaceChildren(s);
				all(num.format(val('max_galaxy') * val('max_system') * val('max_planets')), num.format(val('max_galaxy')) + ' × ' + num.format(val('max_system')) + ' × ' + num.format(val('max_planets')));
				size('Ø ' + num.format(Math.round(sum / count)), L.fields);
				var base = val('min_player_planets'), cap2 = base === 0 ? 999 : val('planets_tech'), list = [], top = 1;
				for (var a = 1; a <= 20; a++) { var v = Math.ceil(base + Math.min(cap2, a * val('planets_per_tech'))); list.push(v); top = Math.max(top, v); }
				list.forEach(function (v, x) { var b = bars.children[x]; b.firstChild.style.height = v / top * 100 + '%'; b.firstChild.dataset.n = v; b.title = L.astro.replace('%s', x + 1) + ': ' + v; });
			};
		},
		expedition: function (box) {
			var bar = el('div', 'pa-stack'), key = el('ul', 'pa-key'), note = el('p', 'pa-warn'); box.appendChild(bar); box.appendChild(key); box.appendChild(note); note.textContent = L.over; note.hidden = true;
			var parts = [['resources', '#ffa040', 'expedition_allow_resources_find'], ['darkmatter', '#b46cff', 'expedition_allow_darkmatter_find'], ['ships', '#4fb3ff', 'expedition_allow_ships_find'], ['pirates', '#ff5d4d', 'expedition_allow_expedition_war']];
			return function () {
				var left = 100, rows = [], sum = 0;
				function add(name, color, want, on) { var v = clamp(want, 0, left); left -= v; rows.push([name, color, v, on]); }
				parts.forEach(function (p) { var w = val('expedition_chances_percent_' + p[0]); sum += w; add(L['x_' + p[0]], p[1], w, val(p[2])); });
				add(L.x_loss, '#a02418', 0.3, val('expedition_allow_fleet_loss'));
				add(L.x_time, '#8a94a6', 9, val('expedition_allow_fleet_delay') || val('expedition_allow_fleet_speedup'));
				rows.push([L.x_none, 'rgba(255,255,255,.14)', left, 1]);
				bar.replaceChildren(); key.replaceChildren();
				rows.forEach(function (r) {
					var s = el('i', r[3] ? '' : 'is-off'); s.style.width = r[2] + '%'; s.style.background = r[1]; s.title = r[0] + ': ' + num.format(r[2]) + ' %'; bar.appendChild(s);
					var li = el('li', r[3] ? '' : 'is-off'), dot = el('i'); dot.style.background = r[1]; li.appendChild(dot); li.appendChild(document.createTextNode(r[0] + ' ')); li.appendChild(el('b', '', num.format(r[2]) + ' %')); key.appendChild(li);
				});
				note.hidden = sum <= 100.0001;
			};
		},
		bonus: function (box) {
			box.appendChild(el('small', 'pa-cap', L.daily));
			var bars = el('div', 'pa-colbars is-tall'), tiles = el('div', 'pa-tiles'); box.appendChild(bars); box.appendChild(tiles);
			for (var i = 1; i <= 30; i++) { var b = el('div'); b.appendChild(el('i')); b.appendChild(el('small', '', i % 5 === 0 || i === 1 ? String(i) : '')); bars.appendChild(b); }
			var week = tile(tiles, 'bi-calendar-week', L.week), month = tile(tiles, 'bi-calendar3', L.month), friend = tile(tiles, 'bi-person-plus', L.friend);
			return function () {
				var base = val('daily_bonus_dm'), add = val('daily_bonus_streak_dm'), max = Math.max(1, val('daily_bonus_streak_max')), list = [], sum = 0, seven = 0;
				for (var d = 1; d <= 30; d++) { var v = base > 0 ? base + (Math.min(d, max) - 1) * add : 0; list.push(v); sum += v; if (d <= 7) seven += v; }
				var top = Math.max.apply(null, list.concat([1]));
				list.forEach(function (v, x) { var b = bars.children[x]; b.firstChild.style.height = v / top * 100 + '%'; b.title = L.day.replace('%s', x + 1) + ': ' + num.format(v) + ' ' + L.dm; });
				week(num.format(seven) + ' ' + L.dm); month(num.format(sum) + ' ' + L.dm); friend(val('ref_active') ? num.format(val('ref_bonus')) + ' ' + L.dm : '–', val('ref_active') ? L.friend_at.replace('%s', num.format(val('ref_minpoints'))) : L.off);
			};
		}
	};
	var draws = [];
	root.querySelectorAll('[data-live]').forEach(function (box) { if (views[box.dataset.live]) draws.push(views[box.dataset.live](box)); });
	var due = 0;
	function all() { due = 0; draws.forEach(function (d) { d(); }); }
	form.addEventListener('input', function () { if (!due) due = requestAnimationFrame(all); });
	all();
})();
