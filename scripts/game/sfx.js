// ultimateXnova: sound effects for clicks and actions, synthesized with the Web Audio API (no sound files).
// Switch: settings page (stored in this browser). API: window.uxnSfx.play(name), .on(), .set(bool)
(function () {
	'use strict';
	if (window.uxnSfx) return;
	var KEY = 'uxn-sfx', ctx = null, master = null, last = 0;

	function on() { try { return localStorage.getItem(KEY) !== '0'; } catch (e) { return true; } }
	function set(v) { try { localStorage.setItem(KEY, v ? '1' : '0'); } catch (e) {} sync(); }

	function audio() {
		if (!ctx) {
			var AC = window.AudioContext || window.webkitAudioContext;
			if (!AC) return null;
			ctx = new AC();
			master = ctx.createGain();
			master.gain.value = 0.5;
			var lp = ctx.createBiquadFilter();
			lp.type = 'lowpass';
			lp.frequency.value = 7000;
			master.connect(lp);
			lp.connect(ctx.destination);
		}
		if (ctx.state === 'suspended') ctx.resume();
		return ctx;
	}
	// one tone: frequency (and slide), length, wave, volume, start delay
	function tone(f, dur, type, vol, at, to) {
		var t = ctx.currentTime + (at || 0), o = ctx.createOscillator(), g = ctx.createGain();
		o.type = type || 'sine';
		o.frequency.setValueAtTime(f, t);
		if (to) o.frequency.exponentialRampToValueAtTime(to, t + dur);
		g.gain.setValueAtTime(0.0001, t);
		g.gain.exponentialRampToValueAtTime(vol, t + 0.006);
		g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
		o.connect(g);
		g.connect(master);
		o.start(t);
		o.stop(t + dur + 0.02);
	}
	// filtered noise sweep (whoosh)
	function swish(from, to, dur, vol, at) {
		var t = ctx.currentTime + (at || 0), n = Math.floor(ctx.sampleRate * dur), buf = ctx.createBuffer(1, n, ctx.sampleRate), d = buf.getChannelData(0);
		for (var i = 0; i < n; i++) d[i] = Math.random() * 2 - 1;
		var src = ctx.createBufferSource(), bp = ctx.createBiquadFilter(), g = ctx.createGain();
		src.buffer = buf;
		bp.type = 'bandpass';
		bp.Q.value = 1.4;
		bp.frequency.setValueAtTime(from, t);
		bp.frequency.exponentialRampToValueAtTime(to, t + dur);
		g.gain.setValueAtTime(0.0001, t);
		g.gain.exponentialRampToValueAtTime(vol, t + dur * 0.3);
		g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
		src.connect(bp);
		bp.connect(g);
		g.connect(master);
		src.start(t);
	}

	var SOUNDS = {
		tick:    function () { tone(1700, 0.045, 'sine', 0.16, 0, 1150); tone(3400, 0.02, 'triangle', 0.03); },
		soft:    function () { tone(1100, 0.04, 'sine', 0.11, 0, 900); },
		nav:     function () { swish(700, 2600, 0.13, 0.09); tone(520, 0.09, 'sine', 0.07, 0, 820); },
		confirm: function () { tone(660, 0.07, 'triangle', 0.13); tone(990, 0.11, 'triangle', 0.12, 0.06); },
		toggleOn:  function () { tone(700, 0.05, 'sine', 0.13, 0, 1050); },
		toggleOff: function () { tone(900, 0.05, 'sine', 0.11, 0, 560); },
		warn:    function () { tone(360, 0.14, 'triangle', 0.15, 0, 220); },
		success: function () { tone(523, 0.1, 'sine', 0.12); tone(659, 0.1, 'sine', 0.12, 0.07); tone(784, 0.18, 'sine', 0.12, 0.14); },
		error:   function () { tone(240, 0.1, 'square', 0.05); tone(170, 0.16, 'square', 0.05, 0.09); },
		launch:  function () { swish(300, 3200, 0.45, 0.11); tone(180, 0.4, 'sawtooth', 0.03, 0, 520); },
		fanfare: function () { [523, 659, 784, 1047].forEach(function (f, i) { tone(f, i === 3 ? 0.5 : 0.14, 'triangle', 0.12, i * 0.09); }); tone(1568, 0.6, 'sine', 0.04, 0.27); }
	};

	function play(name, force) {
		if ((!on() && !force) || !SOUNDS[name]) return;
		if (document.documentElement.classList.contains('ng-stealth')) return; // stealth mode stays silent
		var now = Date.now();
		if (now - last < 45) return; // one click, one sound
		last = now;
		if (!audio()) return;
		try { SOUNDS[name](); } catch (e) {}
	}

	// what kind of control was pressed
	function kind(el) {
		var own = el.getAttribute('data-sfx');
		if (own) return own === 'off' ? null : own;
		if (el.matches('input[type="checkbox"], input[type="radio"]')) return el.checked ? 'toggleOn' : 'toggleOff';
		if (el.matches('.btn-danger, .is-del, .is-danger') || el.querySelector('.bi-trash, .bi-trash3, .bi-trash3-fill')) return 'warn';
		if (el.querySelector('.bi-x-lg, .bi-x, .bi-x-circle') || el.matches('.btn-close, [data-bs-dismiss], [data-dismiss]')) return 'soft';
		if (el.matches('[type="submit"], input[type="submit"]')) {
			var f = el.form;
			if (f && /page=fleet(Step3|Ajax)|mode=send/i.test(f.getAttribute('action') || '')) return 'launch';
			return 'confirm';
		}
		if (el.tagName === 'A') {
			var h = el.getAttribute('href') || '';
			if (h === '' || h.charAt(0) === '#' || /^javascript:/i.test(h)) return 'tick';
			return el.closest('nav, #leftmenu, .ng-side, .ng-menu, .ng-mnav, [class*="nav"]') ? 'nav' : 'tick';
		}
		return 'tick';
	}

	document.addEventListener('click', function (e) {
		var el = e.target.closest && e.target.closest('button, a[href], [role="button"], [role="tab"], input[type="submit"], input[type="button"], input[type="checkbox"], input[type="radio"], summary');
		if (!el || el.disabled || el.getAttribute('aria-disabled') === 'true') return;
		if (el.matches('[data-sfx-toggle]')) return; // has its own sound
		var k = kind(el);
		if (k) play(k);
	}, true);
	document.addEventListener('change', function (e) {
		var t = e.target;
		if (t.matches && t.matches('[data-sfx-toggle]')) {
			set(t.checked);
			if (t.checked) play('toggleOn', true);
		} else if (t.tagName === 'SELECT') {
			play('soft');
		}
	}, true);

	// toasts, notices and achievements that pop up
	function watch(node) {
		if (node.nodeType !== 1) return;
		var c = typeof node.className === 'string' ? node.className : '';
		if (/\bng-ach-pop\b/.test(c)) play('fanfare');
		else if (/toast|notify/i.test(c)) play(/is-bad|is-err|danger|error/i.test(c) ? 'error' : 'success');
		if (node.querySelector && node.querySelector('[data-sfx-toggle]')) sync();
	}
	function sync() {
		document.querySelectorAll('[data-sfx-toggle]').forEach(function (x) { x.checked = on(); });
	}
	function start() {
		sync();
		new MutationObserver(function (list) {
			list.forEach(function (m) {
				m.addedNodes.forEach(watch);
				if (m.type === 'attributes' && m.target.id === 'tooltipNotify' && /notify/.test(m.target.className)) play('success');
			});
		}).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['class'] });
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();

	window.uxnSfx = { play: play, on: on, set: set };
}());
