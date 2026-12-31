/* Sending ships: target, mission, ships. Only the missions that fit the target are shown. The page only suggests and counts, the rules are in includes/classes/FleetOrder.php */
$(function () {
	'use strict';
	var form = document.getElementById('ng-fg'), raw = document.getElementById('ng-fg-data');
	if (!form || !raw) return;
	var D = JSON.parse(raw.textContent), T = D.text, el = form.elements, rest = form.querySelector('.ng-fg-rest'), goals = form.querySelector('.ng-fg-do'), send = form.querySelector('[type=submit]');
	var mission = 0, auto = true, want = 0, place = {}, why = '', asked = 0, looking = false, timer = 0, busy = false, flight = {};
	var ids = Object.keys(D.ships);

	function num(v) { return +String(v).replace(/[^\d]/g, '') || 0; }
	function all(q, root) { return Array.from((root || form).querySelectorAll(q)); }
	function own(name) { return Math.max(0, window.getRessource ? getRessource(name) || 0 : 0); }
	function out(name, text) { form.querySelector('[data-out="' + name + '"]').textContent = text; }
	function picked() { var s = {}; ids.forEach(function (id) { var n = Math.min(num(el['ship' + id].value), +D.ships[id].amount); if (n > 0) s[id] = n; }); return s; }
	function at() { return ['galaxy', 'system', 'planet', 'type'].map(function (n) { return num(el[n].value); }); }
	function cargo() { return num(el.metal.value) + num(el.crystal.value) + num(el.deuterium.value); }

	/* ---------- flight ---------- */
	function count(ships) {
		var a = at(), f = D.from, list = Object.keys(ships), room = 0, slow = Infinity, fuel = 0;
		if (!list.length || !a[2]) return null;
		var far = a[0] !== f[0] ? Math.abs(a[0] - f[0]) * 20000 : a[1] !== f[1] ? Math.abs(a[1] - f[1]) * 95 + 2700 : a[2] !== f[2] ? Math.abs(a[2] - f[2]) * 5 + 1000 : 5;
		list.forEach(function (id) { room += ships[id] * D.ships[id].room; slow = Math.min(slow, D.ships[id].speed); });
		var time = Math.max(Math.round((3500 / (el.speed.value * 0.1) * Math.sqrt(far * 10 / slow) + 10) / D.speed) * D.factor, D.shortest);
		list.forEach(function (id) {
			var s = 35000 / Math.max(time * D.speed - 10, 1) * Math.sqrt(far * 10 / D.ships[id].speed);
			fuel += D.ships[id].consumption * ships[id] * far / 35000 * (s / 10 + 1) * (s / 10 + 1);
		});
		return { time: time, fuel: Math.round(fuel) + 1, room: room };
	}
	/* cargo ships for an amount: the big ones first, the rest in the smallest that holds it */
	function carriers(amount, kind) {
		var list = ids.filter(function (id) { return D.ships[id].kind === kind; }).sort(function (a, b) { return D.ships[b].room - D.ships[a].room; }), s = {}, left = amount;
		list.forEach(function (id, i) {
			var n = Math.min(+D.ships[id].amount, i < list.length - 1 ? Math.floor(left / D.ships[id].room) : Math.ceil(left / D.ships[id].room));
			if (n > 0) { s[id] = n; left -= n * D.ships[id].room; }
		});
		for (var i = list.length - 1; i >= 0 && left > 0; i--) if ((s[list[i]] || 0) < +D.ships[list[i]].amount) { s[list[i]] = (s[list[i]] || 0) + 1; left -= D.ships[list[i]].room; }
		return s;
	}
	function kinds(kind) { var s = {}; ids.forEach(function (id) { if (kind === 'all' || D.ships[id].kind === kind) s[id] = +D.ships[id].amount; }); return s; }
	function fill(ships) { ids.forEach(function (id) { el['ship' + id].value = ships[id] || ''; }); }

	/* what usually flies on this mission */
	function suggest() {
		if (!auto || !mission) return;
		var s = {}, need = (D.needs[mission] || []).filter(function (id) { return D.ships[id]; });
		if (mission === 6) s[need[0]] = Math.min(D.probes, D.ships[need[0]].amount);
		else if (mission === 7 || mission === 11) s[need[0]] = 1;
		else if (mission === 9) s[need[0]] = +D.ships[need[0]].amount;
		else if (mission === 8) { s = carriers(place.debris || 1, 'recycler'); }
		else if (mission === 1 || mission === 5) s = kinds('combat');
		else if (mission === 15) s = kinds('cargo');
		else if (mission === 3 || mission === 16) {
			var load = cargo();
			for (var i = 0; load && i < 4; i++) { var c = count(s); s = carriers(load + (c ? c.fuel : 0), 'cargo'); }
		}
		fill(s);
	}

	/* ---------- the bar at the bottom ---------- */
	function duration(s) { s = Math.round(s); var d = Math.floor(s / 86400), p = function (n) { return ('0' + n).slice(-2); }; return (d ? d + (document.documentElement.dataset.day || 'd') + ' ' : '') + p(Math.floor(s % 86400 / 3600)) + ':' + p(Math.floor(s % 3600 / 60)) + ':' + p(s % 60); }
	function clock(s) { return getFormatedDate(serverTime.getTime() + 1000 * s, tdformat); }
	function times() {
		if (!document.body.contains(form)) return;
		var stay = el.staytime.value && !form.querySelector('[data-stay]').hidden ? (D.stay[mission] || {})[el.staytime.value] * 3600 : 0;
		out('there', flight.time ? clock(flight.time) : '-');
		out('back', flight.time ? clock(flight.time * 2 + stay) : '-');
	}
	function slide(s, v) { if (+s.value !== +v) s.value = v; s.style.setProperty('--v', ((s.value - s.min) / Math.max(1, s.max - s.min) * 100) + '%'); }
	function show() {
		var ships = picked(), split = el.fleets && mission === 15 ? +el.fleets.value : 1;
		flight = count(ships) || {};
		out('time', flight.time ? duration(flight.time) : '-');
		out('fuel', flight.time ? NumberGetHumanReadable(flight.fuel) : '-');
		out('room', flight.time ? NumberGetHumanReadable(flight.room - flight.fuel - cargo()) : '-');
		form.querySelector('[data-out="fuel"]').classList.toggle('is-bad', flight.fuel > own('deuterium'));
		form.querySelector('[data-out="room"]').classList.toggle('is-bad', flight.room < flight.fuel + cargo());
		all('.ng-fl-ship').forEach(function (s) { s.classList.toggle('is-on', !!ships[s.dataset.ship]); });
		times();
		ids.forEach(function (id) { var s = form.querySelector('[data-slide="' + id + '"]'); if (s) slide(s, ships[id] || 0); });
		slide(el.speed, el.speed.value);
		el.speed.parentNode.querySelector('output').textContent = el.speed.value * 10 + ' %';
		var text = why || (Object.keys(ships).length ? '' : T.pick);
		form.querySelector('[data-why]').textContent = asked === -1 ? '' : text;
		send.disabled = busy || looking || asked === -1 || text !== '' || !mission || !at()[2];
		form.classList.toggle('is-split', split > 1);
	}
	function body() {
		var b = new URLSearchParams();
		Array.from(el).forEach(function (f) {
			if (!f.name || f.disabled || (f.type === 'radio' && !f.checked)) return;
			b.append(f.name, /^(ship\d+|metal|crystal|deuterium|exchange|galaxy|system|planet)$/.test(f.name) ? num(f.value) : f.value);
		});
		return b;
	}
	function post(mode, data) {
		return fetch('game.php?page=fleetTable&mode=' + mode + '&ajax=1', { method: 'POST', body: data, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (r) { return r.json(); });
	}
	var turn = 0;
	/* the server looks at the whole order: is it allowed like this */
	function ask() {
		clearTimeout(timer);
		if (!mission || !at()[2]) { why = ''; asked = 0; show(); return; }
		asked = -1; show();
		var mine = ++turn;
		timer = setTimeout(function () {
			post('check', body()).then(function (r) { if (mine === turn) { why = r.why; asked = 1; show(); } })
				.catch(function () { if (mine === turn) { asked = 1; show(); } });
		}, 220);
	}
	function change() { suggest(); show(); ask(); }

	/* ---------- target and mission ---------- */
	function target(a, group) {
		['galaxy', 'system', 'planet', 'type'].forEach(function (n, i) { el[n].value = a[i] || ''; });
		if (!el.type.value) el.type.value = 1;
		el.fleet_group.value = group || 0;
	}
	function mark() {
		var key = at().join(':'), home = false;
		all('.ng-fg-places [data-at], [data-to] [data-at]').forEach(function (b) {
			var on = b.dataset.at === key && (!+b.dataset.want || +b.dataset.want === mission);
			b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on);
			if (on && b.closest('[data-to]')) home = true;
		});
		var swap = form.querySelector('.ng-fg-swap');
		if (swap) swap.classList.toggle('is-off', !home);
	}
	/* who lives there, and what can be done there */
	var seen = 0, wait = 0;
	function look(then) {
		clearTimeout(wait);
		var a = at(), mine = ++seen;
		mark();
		if (!a[0] || !a[1] || !a[2]) { looking = false; offer({ goals: [], why: '' }); return; }
		looking = true; show();
		wait = setTimeout(function () {
			post('look', new URLSearchParams({ galaxy: a[0], system: a[1], planet: a[2], type: a[3], want: want })).then(function (r) {
				if (mine !== seen) return;
				looking = false; el.type.value = r.type;
				offer(r);
				if (then) then();
			}).catch(function () { if (mine === seen) { looking = false; show(); } });
		}, then ? 0 : 250);
	}
	function offer(r) {
		var fits = function (id) { return r.goals.indexOf(id) !== -1; }, next = fits(want) ? want : fits(mission) ? mission : r.goals.length === 1 ? r.goals[0] : 0;
		place = r; want = 0;
		form.querySelector('.ng-fg-place').textContent = [r.name, r.own ? T.own : r.player].filter(Boolean).join(' · ');
		form.querySelector('[data-note]').textContent = r.why;
		el.type.hidden = !r.moon;
		goals.hidden = !r.goals.length;
		all('[name=mission]').forEach(function (i) {
			i.checked = +i.value === next;
			i.parentNode.hidden = !fits(+i.value);
			if (+i.value === 8) { var hint = i.parentNode.querySelector('small'); hint.dataset.text = hint.dataset.text || hint.textContent; hint.textContent = hint.dataset.text + ' (' + NumberGetHumanReadable(r.debris || 0) + ')'; }
		});
		var save = form.querySelector('.ng-fg-keep'), key = at().join(':');
		if (save) save.hidden = !r.name || r.own || all('[data-saved] [data-at]').some(function (b) { return b.dataset.at === key; });
		if (!next) { mission = 0; rest.hidden = true; clearTimeout(timer); show(); }
		else if (next !== mission) choose(next);
		else change();
		mark();
	}
	function choose(id) {
		mission = id; auto = true;
		rest.hidden = false;
		all('[data-for]', rest).forEach(function (e) { e.hidden = e.dataset.for.split(' ').indexOf(String(id)) === -1; });
		all('.ng-fl-ship').forEach(function (s) { // only what is of use on this mission
			var need = D.needs[id] || [], kind = D.ships[s.dataset.ship].kind;
			s.hidden = (id === 6 || id === 8 || id === 11) && need.indexOf(+s.dataset.ship) === -1 || (id === 1 || id === 9) && kind === 'colony' || id === 7 && kind !== 'colony' && kind !== 'cargo';
			if (s.hidden) el['ship' + s.dataset.ship].value = '';
		});
		var hours = D.stay[id], stay = form.querySelector('[data-stay]');
		stay.hidden = !hours;
		el.staytime.innerHTML = '';
		Object.keys(hours || {}).forEach(function (v) { el.staytime.add(new Option(hours[v], v)); });
		var box = form.querySelector('.ng-fg-cargo'), load = id === 3 || id === 16;
		if (box.hidden) ['metal', 'crystal', 'deuterium'].forEach(function (n) { el[n].value = ''; });
		box.open = load || box.open && !box.hidden;
		form.classList.toggle('is-load', load);
		form.querySelector('[data-return]').hidden = id === 4 || id === 17;
		mark();
		change();
		if (list) { // ships chosen in the simulator
			auto = false;
			Object.keys(list).forEach(function (s) { if (!D.ships[s]) delete list[s]; else list[s] = Math.min(list[s], D.ships[s].amount); });
			fill(list); list = null; show(); ask();
		}
	}

	form.addEventListener('change', function (e) {
		if (e.target.name === 'mission') { choose(+e.target.value); near(rest); return; }
		if (e.target.name === 'type') { el.fleet_group.value = 0; look(); }
		else if (/^(speed|staytime|fleets|markettype)$/.test(e.target.name)) change();
	});
	form.addEventListener('input', function (e) {
		var n = e.target.name || '', s = e.target.dataset.slide;
		if (s) { auto = false; el['ship' + s].value = +e.target.value || ''; show(); ask(); return; }
		if (n === 'speed') { show(); return; }
		if (/^ship\d+$/.test(n)) { auto = false; var max = +D.ships[n.slice(4)].amount; if (num(e.target.value) > max) e.target.value = max; show(); ask(); }
		else if (/^(galaxy|system|planet)$/.test(n)) { el.fleet_group.value = 0; el.type.value = 1; look(); }
		else if (/^(metal|crystal|deuterium|exchange)$/.test(n)) change();
	});
	function load(name) {
		var ships = auto && (mission === 3 || mission === 16) ? kinds('cargo') : picked(), c = count(ships) || { room: Object.keys(ships).reduce(function (s, id) { return s + ships[id] * D.ships[id].room; }, 0), fuel: 0 };
		el[name].value = 0;
		el[name].value = Math.max(0, Math.floor(Math.min(own(name) - (name === 'deuterium' ? c.fuel : 0), c.room - c.fuel - cargo()))) || '';
	}
	function loadAll() { ['metal', 'crystal', 'deuterium'].forEach(function (n) { el[n].value = ''; }); ['deuterium', 'crystal', 'metal'].forEach(load); }
	form.addEventListener('click', function (e) {
		var b = e.target.closest('button'), d = b && b.dataset;
		if (!b || b.type === 'submit') return;
		if (d.pick) {
			auto = false; fill(d.pick === 'none' ? {} : kinds(d.pick === 'move' ? 'all' : d.pick));
			if (d.pick === 'move') { form.querySelector('.ng-fg-cargo').open = true; loadAll(); }
			show(); ask();
		} else if (d.max) { auto = false; var i = el['ship' + d.max], m = D.ships[d.max].amount; i.value = +i.value === +m ? '' : m; show(); ask(); }
		else if (d.res) { if (d.res === 'none') ['metal', 'crystal', 'deuterium'].forEach(function (n) { el[n].value = ''; }); else if (d.res === 'all') loadAll(); else load(d.res); change(); }
		else if (b.classList.contains('ng-fg-swap')) {
			start(form.querySelector('[data-to] .is-on').dataset.id, D.from);
		} else if (b.closest('[data-from]')) { if (!b.classList.contains('is-on')) start(d.id, d.at === at().join(':') ? D.from : at()); }
		else if (b.classList.contains('ng-fg-drop')) {
			var chip = b.closest('[data-saved]');
			post('deleteShortCut', new URLSearchParams({ id: chip.dataset.saved })).then(function (r) { chip.remove(); if (window.NotifyBox) NotifyBox(r.msg); });
		} else if (b.classList.contains('ng-fg-keep')) keep();
		else if (d.at) { target(d.at.split(':').map(Number), +d.group || 0); want = +d.want || 0; look(function () { near(rest.hidden ? goals : rest); }); }
	});
	/* on a small screen the next question comes into view */
	function near(box) { if (!box.hidden && box.getBoundingClientRect().top > innerHeight * 0.6) box.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
	/* another planet to start from: the page comes back with its ships and the same order */
	function start(planet, a) {
		ngReload('game.php?page=fleetTable&cp=' + planet + '&galaxy=' + a[0] + '&system=' + a[1] + '&planet=' + (a[2] || 0) + '&planettype=' + (a[3] || 1) + '&target_mission=' + mission);
	}
	function keep() {
		var a = at(); if (!a[2]) return;
		Dialog.ask({ icon: 'bi-bookmark-plus', title: T.save, html: '<label class="ng-fg-name"><span></span><input maxlength="32"></label>', ok: T.save, cancel: T.back }).then(function (yes) {
			if (!yes) return;
			post('addShortCut', new URLSearchParams({ name: name, galaxy: a[0], system: a[1], planet: a[2], type: a[3] })).then(function (r) {
				if (r.why) { form.querySelector('[data-note]').textContent = r.why; return; }
				ngReload('game.php?page=fleetTable&galaxy=' + a[0] + '&system=' + a[1] + '&planet=' + a[2] + '&planettype=' + a[3] + '&target_mission=' + mission);
			});
		});
		var box = document.querySelector('.ng-fg-name'), input = box.querySelector('input'), name = input.value = place.name || '';
		box.querySelector('span').textContent = T.name;
		input.addEventListener('input', function () { name = input.value; });
		input.focus();
	}
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (busy || send.disabled) return;
		busy = true; show();
		post('send', body()).then(function (r) {
			busy = false;
			if (r.why) { why = r.why; show(); return; }
			ngReload('game.php?page=fleetTable');
			window.scrollTo({ top: 0 });
		}).catch(function () { busy = false; show(); });
	});

	/* ---------- start ---------- */
	var list = null;
	try { list = JSON.parse(sessionStorage.getItem('ng_sim_ships')); sessionStorage.removeItem('ng_sim_ships'); } catch (e) {}
	want = D.mission;
	target(D.at, D.group);
	setInterval(times, 1000);
	look(want ? function () { near(rest.hidden ? goals : rest); } : null);
});
