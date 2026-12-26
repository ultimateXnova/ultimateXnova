/* ultimateXnova: the tour for new players. Shows one part of the interface after the other, on the overview only.
 * The steps come from the server (Onboarding::tour): sel = what is shown, m_* = the same for phones, live = stays usable,
 * img = a picture on the card, cls = class on <html> during the step (an opened menu), guide = who speaks (picture, name, title, colour).
 * The same cards show an area once when it opens (Onboarding::area): first where it is in the menu, then the page itself. */
(function () {
	'use strict';
	if (window.ngTour) return;
	var T = window.UXN_TOUR || { steps: [], t: {} }, area = null, WENT = 'uxnArea';
	var KEY = 'uxnTour', at = 0, root = null, hole, card, over = false, cur = null, raf = 0;
	var phone = function () { return innerWidth < 768; };
	var mem = function (v) { try { if (v === undefined) return +sessionStorage.getItem(KEY) || 0; if (v === null) sessionStorage.removeItem(KEY); else sessionStorage.setItem(KEY, v); } catch (e) {} return 0; };
	var el = function (tag, cls, text) { var n = document.createElement(tag); n.className = cls; if (text) n.textContent = text; return n; };
	var icon = function (name) { var i = el('i', 'bi ' + name); i.setAttribute('aria-hidden', 'true'); return i; };

	// rewards of the first visit wait until the tour is over
	var free; if (window.UXN_TOUR && window.ngAskChain) window.ngAskChain = Promise.all([window.ngAskChain, new Promise(function (ok) { free = ok; })]);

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
		if (e.key === 'Escape') { e.preventDefault(); e.stopImmediatePropagation(); finish(null, true); }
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
		var s = T.steps[i]; at = i; if (!area) mem(i); if (!root) build();
		var m = phone(), n = 0, k = 0; lend(!m && s.cls || '');
		T.steps.forEach(function (x, j) { if (usable(x)) { n++; if (j <= i) k++; } });
		var last = find(i + 1, 1) < 0;
		card.textContent = '';
		var g = s.guide, w = g && el('div', 'ngt-who');
		card.classList.toggle('has-guide', !!g); card.classList.toggle('is-photo', !!(g && g.photo));
		if (g) {
			card.style.setProperty('--g', g.color || ''); var f = el(g.flat ? 'span' : 'img', 'ngt-fig' + (g.flat ? ' is-flat' : ''));
			if (g.flat) f.style.webkitMaskImage = f.style.maskImage = 'url("' + g.img + '")'; else { f.src = g.img; f.alt = ''; f.onload = place; }
			w.append(el('b', '', g.name), el('span', '', g.title)); card.append(f, w);
		}
		var head = el('div', 'ngt-head'); head.append(icon(s.icon)); var h = el('h2', '', m && s.m_title || s.title); h.id = 'ngt-t'; head.append(h);
		var pic = s.img && el('img', 'ngt-pic'); if (pic) { pic.src = s.img; pic.alt = ''; pic.onload = place; }
		var v = [k, n]; var dots = el('div', 'ngt-dots'); dots.setAttribute('role', 'img'); dots.setAttribute('aria-label', T.t.of.replace(/%d/g, function () { return v.shift(); }));
		for (var d = 0; d < n; d++) dots.append(el('i', d < k ? 'is-on' : ''));
		var foot = el('div', 'ngt-foot');
		if (find(i - 1, -1) >= 0) { var b = el('button', 'ngt-btn', T.t.back); b.type = 'button'; b.onclick = function () { step(-1); }; foot.append(b); }
		var push = last && s.press && document.querySelector(s.press); // the card presses a button of the page
		var main = el('button', 'ngt-btn is-main', last ? (s.go || push ? s.go_text : T.t.done) : T.t.next); main.type = 'button';
		main.onclick = function () { if (last) finish(s.go, false, push); else step(1); }; foot.append(main);
		card.append(head); if (pic) card.append(pic); card.append(el('p', '', m && s.m_text || s.text)); if (n > 1) card.append(dots); card.append(foot);
		if (!last || s.go || push) { var skip = el('button', 'ngt-skip', last && !area ? T.t.done : T.t.skip); skip.type = 'button'; skip.onclick = function () { finish(null, !last || !!area); }; card.append(skip); }
		if (area && T.t.off) { var off = el('button', 'ngt-skip is-off', T.t.off); off.type = 'button'; off.onclick = function () { mute = true; finish(); }; card.append(off); }
		root.classList.toggle('is-live', !!s.live); document.documentElement.classList.toggle('ngt-live', !!s.live);
		card.classList.remove('is-in'); void card.offsetWidth; card.classList.add('is-in');
		cur = target(s);
		if (cur && !s.live && getComputedStyle(cur).position !== 'fixed') { var r = cur.getBoundingClientRect(); if (r.top < 0 || r.bottom > innerHeight - (m ? 90 : 0) && r.height < innerHeight) cur.scrollIntoView({ block: 'center' }); }
		place(); clearInterval(raf); raf = setInterval(place, 250); // menus and panels that still move
		if (focus !== false) main.focus({ preventScroll: true });
	}
	function place() {
		if (!root) return;
		var s = T.steps[at], W = innerWidth, H = innerHeight, g = 14, cw = card.offsetWidth, fig = card.querySelector('.ngt-fig'), up = fig ? Math.max(0, -fig.offsetTop) : 0, ch = card.offsetHeight + up, x, y; // up = the head that looks over the card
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
		card.style.left = Math.max(8, Math.min(x, W - cw - 8)) + 'px'; card.style.top = Math.max(8, y) + up + 'px';
	}
	function step(d) { var i = find(at + d, d); if (i >= 0) show(i); }
	function close() {
		clearInterval(raf); lend(''); if (!root) return;
		document.removeEventListener('keydown', keys, true); removeEventListener('resize', place); removeEventListener('scroll', place, true);
		root.remove(); root = cur = null; document.documentElement.classList.remove('ngt-on', 'ngt-live');
	}
	function follow(go) { var a = el('a', ''); a.href = go; a.hidden = true; document.body.appendChild(a); a.click(); a.remove(); }
	function post(mode, data) { return fetch('game.php?page=onboarding&mode=' + mode + '&ajax=1', { method: 'POST', body: data, credentials: 'same-origin', keepalive: true }).catch(function () {}); }
	var mute = false; // no more explanations
	function finish(go, skipped, push) {
		if (area) {
			var A = area; close(); area = null;
			if (go) { try { sessionStorage.setItem(WENT, A.key); } catch (e) {} if (A.steps.length) { follow(go); return; } }
			window.UXN_AREA = null; var d = new FormData(); d.append('key', A.key); if (mute) d.append('off', 1); var sent = post('area', d); if (go) sent.then(function () { follow(go); });
			return;
		}
		if (over) return; over = true; close(); mem(null);
		var how = new FormData(); if (skipped) how.append('skip', 1); var done = post('done', how);
		if (push) { done.then(function () { if (push.isConnected) push.click(); if (free) free(); }); return; }
		if (go) { done.then(function () { follow(go); if (free) free(); }); return; }
		if (free) free();
	}
	function here(page) { // is that the page we are on
		var a = new URLSearchParams('page=' + page), b = ngQuery(), ok = true;
		a.forEach(function (v, k) { if ((b.get(k) || (k === 'mode' ? 'fleet' : '')).toLowerCase() !== v.toLowerCase()) ok = false; }); return ok;
	}
	function showArea() {
		var A = window.UXN_AREA; if (!A || root) return;
		var came = ''; try { came = sessionStorage.getItem(WENT); sessionStorage.removeItem(WENT); } catch (e) {}
		var steps = [A.intro];
		if (A.page && here(A.page)) steps = came === A.key && A.steps.length ? A.steps : steps.concat(A.steps);
		else if (A.page) steps = [Object.assign({}, A.intro, { sel: A.nav, m_sel: A.m_nav, go: 'game.php?page=' + A.page, go_text: A.t.go, cls: 'im-pin' })];
		area = A; T = { steps: steps, t: A.t }; var i = find(0, 1); show(i < 0 ? 0 : i);
	}
	function start() {
		close(); area = null;
		if (window.UXN_TOUR) {
			if (over || !/^(overview)?$/i.test(window.currentPage || '')) return;
			T = window.UXN_TOUR; var i = find(mem(), 1); show(i < 0 ? 0 : i); return;
		}
		over = false; var A = window.UXN_AREA; if (!A) return;
		// rewards and questions first
		(window.ngAskChain || Promise.resolve()).then(function () { if (window.UXN_AREA === A && !document.querySelector('dialog[open], .modal.show, .ngt')) showArea(); });
	}
	window.ngTour = { start: start };
	// after the fly-in of the interface
	function soon() { var n = 0; (function wait() { if (document.documentElement.classList.contains('ng-arrive') && n++ < 30) { setTimeout(wait, 150); return; } setTimeout(start, 500); })(); }
	if (document.readyState === 'complete') soon(); else addEventListener('load', soon);
	document.addEventListener('ng:page', function () { close(); setTimeout(start, 400); });
})();
