/* ultimateXnova nextgen: the phone's bottom bar shows the groups of the main menu (Planet, Military, ...).
   A tap on a group opens its entries; the player picks which groups sit in the bar (up to four), kept on this device. */
(function () {
	var KEY = 'ngMnavGroups2', MAX = 4, DEF = ['command', 'bi-globe2', 'bi-stars', 'bi-currency-exchange'];
	var nav = document.querySelector('.ng-mnav'), menu = document.getElementById('main-navigation');
	if (!nav || !menu) return;
	var more = nav.querySelector('.ng-mnav-more'), T = nav.dataset;

	// the groups, read from the menu itself: a heading and the links below it
	var groups = {}, order = [], cur = null, solo = 0;
	menu.querySelectorAll('.main-menu > li').forEach(function (li) {
		if (li.classList.contains('menu-group')) {
			var i = li.querySelector('i.bi'), k = i ? (i.className.match(/bi-[\w-]+/) || ['g' + order.length])[0] : 'g' + order.length;
			cur = groups[k] = { k: k, icon: i ? i.className : 'bi bi-folder', label: li.textContent.trim(), links: [] };
			order.push(k);
			return;
		}
		var a = li.querySelector('a');
		if (!a) return;
		if (!cur) { // entries above the first heading (overview, command centre) stand on their own, keyed by their page
			var ic = a.querySelector('i.bi'), pg = ((a.getAttribute('href') || '').match(/page=(\w+)/) || [0, 'top' + order.length])[1];
			if (groups[pg]) return;
			groups[pg] = { k: pg, solo: true, icon: ic ? ic.className : 'bi bi-house', label: (a.querySelector('span') || a).textContent.trim(), href: a.getAttribute('href'), links: [a] };
			order.splice(solo++, 0, pg);
			return;
		}
		cur.links.push(a);
	});
	order = order.filter(function (k) { return groups[k].links.length; });

	function load() {
		try {
			var v = JSON.parse(localStorage.getItem(KEY));
			// the old list called the command centre "overview"
			if (!Array.isArray(v)) { v = JSON.parse(localStorage.getItem('ngMnavGroups')); if (Array.isArray(v)) v = v.map(function (k) { return k === 'overview' ? 'command' : k; }); }
			if (Array.isArray(v)) return v.filter(function (k, i) { return order.indexOf(k) >= 0 && v.indexOf(k) === i; }).slice(0, MAX);
		} catch (e) {}
		return DEF.filter(function (k) { return order.indexOf(k) >= 0; });
	}
	var sel = load();
	function isHere(g) { return g.links.some(function (a) { return a.classList.contains('menuActive'); }); }
	function hasFleet(g) { return g.links.some(function (a) { return /page=fleetTable/.test(a.getAttribute('href') || ''); }); }
	function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

	// one sheet above the bar, used for a group's entries and for choosing the groups
	var sheet = document.createElement('div');
	sheet.className = 'ng-mnav-sheet'; sheet.hidden = true;
	document.body.appendChild(sheet);
	var openKey = null;
	function closeSheet() {
		sheet.hidden = true; openKey = null;
		nav.querySelectorAll('.is-open').forEach(function (b) { b.classList.remove('is-open'); });
	}
	function openGroup(k, btn) {
		if (openKey === k) { closeSheet(); return; }
		ngMore(false);
		var g = groups[k];
		sheet.innerHTML = '<div class="ng-mnav-sheet-head"><i class="' + g.icon + '" aria-hidden="true"></i><span>' + esc(g.label) + '</span></div><ul class="main-menu ng-mnav-list"></ul>';
		// the same buttons as the desktop menu, one per row in full width
		var list = sheet.querySelector('.ng-mnav-list');
		g.links.forEach(function (a) {
			var c = a.cloneNode(true), li = document.createElement('li');
			c.removeAttribute('data-bs-toggle'); c.removeAttribute('data-bs-original-title');
			li.appendChild(c); list.appendChild(li);
		});
		sheet.hidden = false; openKey = k;
		nav.querySelectorAll('.is-open').forEach(function (b) { b.classList.remove('is-open'); });
		btn.classList.add('is-open');
	}

	function render() {
		nav.querySelectorAll('.ng-mnav-item').forEach(function (b) { b.remove(); });
		sel.forEach(function (k) {
			var g = groups[k], el;
			if (g.solo) { el = document.createElement('a'); el.href = g.href; }
			else { el = document.createElement('button'); el.type = 'button'; el.addEventListener('click', function () { openGroup(k, el); }); }
			el.className = 'ng-mnav-item' + (isHere(g) ? ' is-on' : '');
			var n = hasFleet(g) ? +T.fleets : 0;
			el.innerHTML = '<i class="' + g.icon + '" aria-hidden="true"></i><span>' + esc(g.label) + '</span>' + (n > 0 ? '<b class="ng-mnav-badge">' + n + '</b>' : '');
			nav.insertBefore(el, more);
		});
		nav.style.gridTemplateColumns = 'repeat(' + (sel.length + 1) + ', minmax(0, 1fr))';
	}
	window.ngMnavRender = function () { render(); };
	function save() { try { localStorage.setItem(KEY, JSON.stringify(sel)); } catch (e) {} render(); }

	// choosing the groups: a list with a switch per group, at most four on
	window.ngMnavEdit = function () {
		ngMore(false);
		function draw() {
			var h = '<div class="ng-mnav-sheet-head"><i class="bi bi-layout-three-columns" aria-hidden="true"></i><span>' + esc(T.tEdit) + '</span><em>' + sel.length + ' / ' + MAX + '</em></div>';
			// the bar as it will look: drag a tile sideways to change the order
			h += '<div class="ng-mnav-order">' + sel.map(function (k) { var g = groups[k]; return '<span data-k="' + k + '"><i class="' + g.icon + '" aria-hidden="true"></i><em>' + esc(g.label) + '</em></span>'; }).join('') + '</div><div class="ng-mnav-pick">';
			order.forEach(function (k) {
				var g = groups[k], i = sel.indexOf(k);
				h += '<button type="button" class="' + (i >= 0 ? 'is-on' : '') + '" data-k="' + k + '"><i class="' + g.icon + '" aria-hidden="true"></i><span>' + esc(g.label) + '</span><b>' + (i >= 0 ? i + 1 : '') + '</b></button>';
			});
			h += '</div><div class="ng-mnav-pick-foot"><button type="button" data-act="reset">' + esc(T.tReset) + '</button><button type="button" data-act="done" class="is-main">' + esc(T.tDone) + '</button></div>';
			sheet.innerHTML = h;
		}
		sheet.onclick = function (e) {
			var b = e.target.closest('button'); if (!b || openKey !== '#edit' || Date.now() - dropped < 500) return;
			if (b.dataset.act === 'done') { closeSheet(); return; }
			if (b.dataset.act === 'reset') sel = DEF.filter(function (k) { return order.indexOf(k) >= 0; });
			else if (b.dataset.k) {
				var i = sel.indexOf(b.dataset.k);
				if (i >= 0) sel.splice(i, 1); else { if (sel.length >= MAX) sel.shift(); sel.push(b.dataset.k); }
			}
			save(); draw();
		};
		draw(); sheet.hidden = false; openKey = '#edit';
	};

	// drag and drop in the order row (mouse and finger alike)
	var drag = null, dropped = 0;
	sheet.addEventListener('pointerdown', function (e) {
		var t = openKey === '#edit' && e.target.closest('.ng-mnav-order [data-k]');
		if (!t) return;
		drag = { el: t, off: e.clientX - t.getBoundingClientRect().left, x: e.clientX, moved: false };
		t.setPointerCapture(e.pointerId);
	});
	sheet.addEventListener('pointermove', function (e) {
		if (!drag) return;
		if (!drag.moved && Math.abs(e.clientX - drag.x) < 6) return;
		drag.moved = true;
		var el = drag.el, row = el.parentNode, idx = 0;
		el.classList.add('is-drag');
		// slot under the finger: how many other tiles have their middle left of it
		Array.prototype.forEach.call(row.children, function (c) {
			if (c === el) return;
			var r = c.getBoundingClientRect();
			if (r.left + r.width / 2 < e.clientX) idx++;
		});
		var at = sel.indexOf(el.dataset.k);
		if (idx !== at) {
			sel.splice(at, 1); sel.splice(idx, 0, el.dataset.k);
			var others = Array.prototype.filter.call(row.children, function (c) { return c !== el; });
			row.insertBefore(el, others[idx] || null);
		}
		el.style.transform = '';
		el.style.transform = 'translateX(' + (e.clientX - drag.off - el.getBoundingClientRect().left) + 'px)';
	});
	function drop() {
		if (!drag) return;
		var moved = drag.moved;
		drag.el.classList.remove('is-drag'); drag.el.style.transform = '';
		drag = null;
		if (moved && openKey === '#edit') { dropped = Date.now(); save(); window.ngMnavEdit(); }
	}
	sheet.addEventListener('pointerup', drop);
	sheet.addEventListener('pointercancel', drop);

	document.addEventListener('click', function (e) {
		if (sheet.hidden || sheet.contains(e.target) || e.target.closest('.ng-mnav, .ng-more-edit')) return;
		closeSheet();
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSheet(); });
	more.addEventListener('click', closeSheet);
	// a tap on an entry closes the drop-up right away (the page swap or dialog follows)
	sheet.addEventListener('click', function (e) {
		if (openKey !== '#edit' && e.target.closest('a[href]')) closeSheet();
	});
	menu.addEventListener('click', function (e) {
		if (document.body.classList.contains('ng-more-open') && e.target.closest('a[href]')) ngMore(false);
	});
	render();
})();

/* phones: a table wider than the screen gets its own frame that scrolls sideways with a finger */
(function () {
	if (window.innerWidth >= 768) return;
	function wrap() {
		document.querySelectorAll('.content-wrapper table').forEach(function (t) {
			// stacked form tables (label above field) and the galaxy cards stay as they are
			if (t.closest('.ng-tscroll, .ng-mnav-sheet') || t.matches('.ng-gx-table, .is-cards') || !t.querySelector('tr > :nth-child(3)')) return;
			var p = t.parentElement; if (!p) return;
			var w = document.createElement('div'); w.className = 'ng-tscroll';
			p.insertBefore(w, t); w.appendChild(t);
			function edge() { w.classList.toggle('at-end', w.scrollLeft + w.clientWidth >= w.scrollWidth - 2); w.classList.toggle('at-start', w.scrollLeft <= 2); }
			w.addEventListener('scroll', edge, { passive: true }); edge();
		});
	}
	if (document.readyState === 'complete') wrap(); else window.addEventListener('load', wrap);
})();
