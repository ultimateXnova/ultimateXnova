/* ultimateXnova: the tour for new players. Shows one part of the interface after the other, on the overview only.
 * The steps come from the server (Onboarding::tour): sel = what is shown, m_* = the same for phones, live = stays usable,
 * cls = class on <html> during the step (an opened menu). */
(function () {
	'use strict';
	var T = window.UXN_TOUR; if (!T || !T.steps || window.ngTour) return;
	var KEY = 'uxnTour', at = 0, root = null, hole, card, over = false, cur = null, raf = 0;
	var phone = function () { return innerWidth < 768; };
	var mem = function (v) { try { if (v === undefined) return +sessionStorage.getItem(KEY) || 0; if (v === null) sessionStorage.removeItem(KEY); else sessionStorage.setItem(KEY, v); } catch (e) {} return 0; };
	var el = function (tag, cls, text) { var n = document.createElement(tag); n.className = cls; if (text) n.textContent = text; return n; };
	var icon = function (name) { var i = el('i', 'bi ' + name); i.setAttribute('aria-hidden', 'true'); return i; };

	// rewards of the first visit wait until the tour is over
	var free; if (window.ngAskChain) window.ngAskChain = Promise.all([window.ngAskChain, new Promise(function (ok) { free = ok; })]);

	function target(s) {
		var sel = phone() && s.m_sel ? s.m_sel : s.sel; if (!sel) return null;
		var list = []; try { list = document.querySelectorAll(sel); } catch (e) {}
		for (var i = 0; i < list.length; i++) { var r = list[i].getBoundingClientRect(); if (r.width > 4 && r.height > 4 && getComputedStyle(list[i]).visibility !== 'hidden') return list[i]; }
		return null;
	}
	var usable = function (s) { return !s.sel && !s.m_sel || !!target(s); };
	function find(from, dir) { for (var i = from; i >= 0 && i < T.steps.length; i += dir) if (usable(T.steps[i])) return i; return -1; }

	function build() {
		root = el('div', 'ngt'); root.setAttribute('role', 'dialog'); root.setAttribute('aria-modal', 'true'); root.setAttribute('aria-labelledby', 'ngt-t');
		hole = el('div', 'ngt-hole'); card = el('div', 'ngt-card'); root.append(hole, card); document.body.appendChild(root);
		document.addEventListener('keydown', keys, true); addEventListener('resize', place); addEventListener('scroll', place, true);
		document.documentElement.classList.add('ngt-on');
	}
	function keys(e) {
		if (!root) return;
		if (e.key === 'Escape') { e.preventDefault(); e.stopImmediatePropagation(); finish(); }
		else if (e.key === 'ArrowRight') { e.preventDefault(); step(1); }
		else if (e.key === 'ArrowLeft') { e.preventDefault(); step(-1); }
		else if (e.key === 'Tab') { // the focus stays in the card
			var b = card.querySelectorAll('button, a'), first = b[0], last = b[b.length - 1];
			if (e.shiftKey && document.activeElement === first || !card.contains(document.activeElement)) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
		}
	}
	var lent = '';
	function lend(cls) {
		var h = document.documentElement.classList; if (cls === lent) return;
		if (lent) h.remove(lent); lent = '';
		if (cls && !h.contains(cls)) { h.add(cls); lent = cls; }
	}
	function show(i, focus) {
		var s = T.steps[i]; at = i; mem(i); if (!root) build();
		var m = phone(), n = 0, k = 0; lend(!m && s.cls || '');
		T.steps.forEach(function (x, j) { if (usable(x)) { n++; if (j <= i) k++; } });
		var last = find(i + 1, 1) < 0;
		card.textContent = '';
		var head = el('div', 'ngt-head'); head.append(icon(s.icon)); var h = el('h2', '', m && s.m_title || s.title); h.id = 'ngt-t'; head.append(h);
		var v = [k, n]; var dots = el('div', 'ngt-dots'); dots.setAttribute('role', 'img'); dots.setAttribute('aria-label', T.t.of.replace(/%d/g, function () { return v.shift(); }));
		for (var d = 0; d < n; d++) dots.append(el('i', d < k ? 'is-on' : ''));
		var foot = el('div', 'ngt-foot');
		if (find(i - 1, -1) >= 0) { var b = el('button', 'ngt-btn', T.t.back); b.type = 'button'; b.onclick = function () { step(-1); }; foot.append(b); }
		var main = el('button', 'ngt-btn is-main', last ? (s.go ? s.go_text : T.t.done) : T.t.next); main.type = 'button';
		main.onclick = function () { if (last) finish(s.go); else step(1); }; foot.append(main);
		card.append(head, el('p', '', m && s.m_text || s.text), dots, foot);
		if (!last || s.go) { var skip = el('button', 'ngt-skip', last ? T.t.done : T.t.skip); skip.type = 'button'; skip.onclick = function () { finish(); }; card.append(skip); }
		root.classList.toggle('is-live', !!s.live); document.documentElement.classList.toggle('ngt-live', !!s.live);
		card.classList.remove('is-in'); void card.offsetWidth; card.classList.add('is-in');
		cur = target(s);
		if (cur && !s.live && getComputedStyle(cur).position !== 'fixed') { var r = cur.getBoundingClientRect(); if (r.top < 0 || r.bottom > innerHeight && r.height < innerHeight) cur.scrollIntoView({ block: 'center' }); }
		place(); clearInterval(raf); raf = setInterval(place, 250); // menus and panels that still move
		if (focus !== false) main.focus({ preventScroll: true });
	}
	function place() {
		if (!root) return;
		var s = T.steps[at], W = innerWidth, H = innerHeight, g = 14, cw = card.offsetWidth, ch = card.offsetHeight, x, y;
		if (cur && !cur.isConnected) cur = target(s);
		root.classList.toggle('is-free', !cur || !!s.live);
		if (!cur || s.live) {
			x = (W - cw) / 2; y = s.live ? H - ch - (phone() ? 84 : 28) : (H - ch) / 2;
		} else {
			var r = cur.getBoundingClientRect(), p = 6;
			var l = Math.max(4, r.left - p), t = Math.max(4, r.top - p), w = Math.min(W - 4, r.right + p) - l, h = Math.min(H - 4, r.bottom + p) - t;
			hole.style.cssText = 'left:' + l + 'px;top:' + t + 'px;width:' + w + 'px;height:' + h + 'px';
			x = l + w / 2 - cw / 2;
			if (t + h + g + ch <= H - 8) y = t + h + g;
			else if (t - g - ch >= 8) y = t - g - ch;
			else { y = Math.min(Math.max(t, 8), H - ch - 8); x = l + w + g + cw <= W - 8 ? l + w + g : l - g - cw; if (x < 8) { x = (W - cw) / 2; y = H - ch - 12; } }
		}
		card.style.left = Math.max(8, Math.min(x, W - cw - 8)) + 'px'; card.style.top = Math.max(8, y) + 'px';
	}
	function step(d) { var i = find(at + d, d); if (i >= 0) show(i); }
	function close() {
		clearInterval(raf); lend(''); if (!root) return;
		document.removeEventListener('keydown', keys, true); removeEventListener('resize', place); removeEventListener('scroll', place, true);
		root.remove(); root = cur = null; document.documentElement.classList.remove('ngt-on', 'ngt-live');
	}
	function finish(go) {
		if (over) return; over = true; close(); mem(null);
		var done = fetch('game.php?page=onboarding&mode=done&ajax=1', { method: 'POST', credentials: 'same-origin', keepalive: true }).catch(function () {});
		if (go) { done.then(function () { var a = el('a', ''); a.href = go; a.hidden = true; document.body.appendChild(a); a.click(); a.remove(); if (free) free(); }); return; }
		if (free) free();
	}
	function start() {
		close(); if (over || !/^(overview)?$/i.test(window.currentPage || '')) return;
		var i = find(mem(), 1); show(i < 0 ? 0 : i);
	}
	window.ngTour = { start: start };
	// after the fly-in of the interface
	function soon() { var n = 0; (function wait() { if (document.documentElement.classList.contains('ng-arrive') && n++ < 30) { setTimeout(wait, 150); return; } setTimeout(start, 500); })(); }
	if (document.readyState === 'complete') soon(); else addEventListener('load', soon);
	document.addEventListener('ng:page', function () { close(); if (!over) setTimeout(start, 400); });
})();
