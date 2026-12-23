// ultimateXnova: sci-fi ambience for the login screen, synthesized with the Web Audio API (no sound files).
// Browsers allow sound only after a click or key press: it starts on the first one, unless muted.
(function () {
	'use strict';
	var KEY = 'uxn-ambient', VOL = 0.22;
	var ctx = null, master = null, verb = null, running = false, pingTimer = 0;
	var de = (document.documentElement.lang || navigator.language || '').toLowerCase().indexOf('de') === 0;

	function muted() { try { return localStorage.getItem(KEY) === '0'; } catch (e) { return false; } }
	function store(on) { try { localStorage.setItem(KEY, on ? '1' : '0'); } catch (e) {} }

	// reverb from a generated impulse (decaying noise)
	function reverb(sec) {
		var n = Math.floor(ctx.sampleRate * sec), ir = ctx.createBuffer(2, n, ctx.sampleRate);
		for (var c = 0; c < 2; c++) {
			var d = ir.getChannelData(c);
			for (var i = 0; i < n; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / n, 2.6);
		}
		var conv = ctx.createConvolver();
		conv.buffer = ir;
		return conv;
	}
	function lfo(rate, depth, target, type) {
		var o = ctx.createOscillator(), g = ctx.createGain();
		o.type = type || 'sine';
		o.frequency.value = rate;
		g.gain.value = depth;
		o.connect(g);
		g.connect(target);
		o.start();
	}

	function build() {
		var AC = window.AudioContext || window.webkitAudioContext;
		if (!AC) return false;
		ctx = new AC();
		master = ctx.createGain();
		master.gain.value = 0.0001;
		var comp = ctx.createDynamicsCompressor();
		master.connect(comp);
		comp.connect(ctx.destination);
		verb = reverb(4.5);
		var wet = ctx.createGain();
		wet.gain.value = 0.55;
		verb.connect(wet);
		wet.connect(master);

		// deep drone: detuned saws through a slowly breathing low-pass
		var lp = ctx.createBiquadFilter();
		lp.type = 'lowpass';
		lp.frequency.value = 320;
		lp.Q.value = 5;
		lfo(0.045, 140, lp.frequency);
		var dg = ctx.createGain();
		dg.gain.value = 0.07;
		[55, 55.35, 82.41, 41.2].forEach(function (f, i) {
			var o = ctx.createOscillator();
			o.type = i === 3 ? 'sine' : 'sawtooth';
			o.frequency.value = f;
			o.connect(i === 3 ? dg : lp);
			o.start();
		});
		lp.connect(dg);
		lfo(0.07, 0.02, dg.gain);
		dg.connect(master);
		dg.connect(verb);

		// space wind: noise through a wandering band-pass
		var n = ctx.sampleRate * 3, buf = ctx.createBuffer(1, n, ctx.sampleRate), d = buf.getChannelData(0), last = 0;
		for (var i = 0; i < n; i++) { last = (last + 0.02 * (Math.random() * 2 - 1)) / 1.02; d[i] = last * 3.5; }
		var src = ctx.createBufferSource();
		src.buffer = buf;
		src.loop = true;
		var bp = ctx.createBiquadFilter();
		bp.type = 'bandpass';
		bp.frequency.value = 700;
		bp.Q.value = 0.9;
		lfo(0.031, 450, bp.frequency);
		var wg = ctx.createGain();
		wg.gain.value = 0.32;
		lfo(0.019, 0.14, wg.gain);
		src.connect(bp);
		bp.connect(wg);
		wg.connect(master);
		wg.connect(verb);
		src.start();

		// soft pad, every voice swelling at its own pace
		[220, 277.18, 329.63, 415.3].forEach(function (f, i) {
			var o = ctx.createOscillator(), g = ctx.createGain();
			o.type = 'triangle';
			o.frequency.value = f;
			o.detune.value = (i - 1.5) * 6;
			g.gain.value = 0.006;
			lfo(0.05 + i * 0.023, 0.005, g.gain);
			o.connect(g);
			g.connect(verb);
			o.start();
		});
		return true;
	}

	// sonar / computer pings now and then
	var NOTES = [880, 1046.5, 1318.5, 1568, 1760, 2093];
	function ping() {
		if (!running) return;
		var t = ctx.currentTime, f = NOTES[Math.floor(Math.random() * NOTES.length)];
		var o = ctx.createOscillator(), g = ctx.createGain(), pan = ctx.createStereoPanner ? ctx.createStereoPanner() : null;
		o.type = 'sine';
		o.frequency.setValueAtTime(f, t);
		o.frequency.exponentialRampToValueAtTime(f * 0.985, t + 2.5);
		g.gain.setValueAtTime(0.0001, t);
		g.gain.exponentialRampToValueAtTime(0.035, t + 0.01);
		g.gain.exponentialRampToValueAtTime(0.0001, t + 2.6);
		o.connect(g);
		if (pan) { pan.pan.value = Math.random() * 1.4 - 0.7; g.connect(pan); pan.connect(verb); pan.connect(master); }
		else { g.connect(verb); }
		o.start(t);
		o.stop(t + 2.7);
		if (Math.random() < 0.35) setTimeout(ping, 180); // an echoing double ping sometimes
		pingTimer = setTimeout(ping, 4000 + Math.random() * 6000);
	}

	function fade(to, sec) {
		var t = ctx.currentTime;
		master.gain.cancelScheduledValues(t);
		master.gain.setValueAtTime(Math.max(master.gain.value, 0.0001), t);
		master.gain.exponentialRampToValueAtTime(Math.max(to, 0.0001), t + sec);
	}
	function start() {
		if (running) return;
		if (!ctx && !build()) return;
		ctx.resume();
		running = true;
		fade(VOL, 4);
		clearTimeout(pingTimer);
		pingTimer = setTimeout(ping, 2500);
		paint();
	}
	function stop(sec) {
		if (!running) return;
		running = false;
		clearTimeout(pingTimer);
		fade(0.0001, sec || 0.8);
		setTimeout(function () { if (!running && ctx) ctx.suspend(); }, (sec || 0.8) * 1000 + 100);
		paint();
	}

	// speaker button in the corner
	var btn = document.createElement('button');
	btn.type = 'button';
	btn.className = 'ng-ambient';
	btn.innerHTML = '<i class="bi" aria-hidden="true"></i><span class="ng-ambient-bars" aria-hidden="true"><i></i><i></i><i></i></span>';
	function paint() {
		var off = muted();
		btn.classList.toggle('is-off', off);
		btn.classList.toggle('is-live', running);
		btn.classList.toggle('is-wait', !off && !running);
		btn.querySelector('.bi').className = 'bi ' + (off ? 'bi-volume-mute-fill' : 'bi-volume-up-fill');
		var label = off ? (de ? 'Ton an' : 'Sound on') : (de ? 'Ton aus' : 'Sound off');
		btn.title = label;
		btn.setAttribute('aria-label', label);
		btn.setAttribute('aria-pressed', off ? 'false' : 'true');
	}
	btn.addEventListener('click', function () {
		if (muted()) { store(true); start(); }
		else if (!running) { start(); } // allowed but not yet started: this click starts it
		else { store(false); stop(); }
		paint();
	});

	function firstGesture(e) {
		if (e.target && e.target.closest && e.target.closest('.ng-ambient')) return;
		window.removeEventListener('pointerdown', firstGesture, true);
		window.removeEventListener('keydown', firstGesture, true);
		if (!muted()) start();
	}
	window.addEventListener('pointerdown', firstGesture, true);
	window.addEventListener('keydown', firstGesture, true);

	// quiet in a background tab
	document.addEventListener('visibilitychange', function () {
		if (!ctx || !running) return;
		if (document.hidden) ctx.suspend(); else ctx.resume();
	});
	// launching into the game: the ambience fades with the flight
	new MutationObserver(function () {
		if (document.documentElement.classList.contains('ng-launch')) stop(3.5);
	}).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

	function mount() { document.body.appendChild(btn); paint(); }
	if (document.body) mount(); else document.addEventListener('DOMContentLoaded', mount);
}());
