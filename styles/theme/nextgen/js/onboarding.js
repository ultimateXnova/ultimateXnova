/* ultimateXnova: the choices of a new player, one step at a time. Without a script error the form is sent once at the end. */
(function () {
	'use strict';
	var form = document.getElementById('ob'); if (!form) return;
	var all = [].slice.call(form.querySelectorAll('.ob-step')), at = 0, sent = false;
	var bar = form.querySelectorAll('.ob-bar i'), of = form.querySelector('.ob-of'), back = form.querySelector('.is-back'), next = form.querySelector('.is-main span');
	var checked = function (name) { return form.querySelector('input[name="' + name + '"]:checked'); };

	// a universe may not allow own colours: that step is left out then
	function steps() {
		var uni = checked('uni');
		return all.filter(function (s) { return s.dataset.step !== 'color' || !uni || uni.dataset.own === '1'; });
	}
	function show(n, dir) {
		var list = steps(); at = Math.max(0, Math.min(n, list.length - 1));
		all.forEach(function (s) { s.hidden = s !== list[at]; s.classList.remove('is-next', 'is-prev'); });
		if (dir) { void list[at].offsetWidth; list[at].classList.add(dir > 0 ? 'is-next' : 'is-prev'); }
		bar.forEach(function (b, i) { b.hidden = i >= list.length; b.className = i <= at ? 'is-on' : ''; });
		var v = [at + 1, list.length]; of.textContent = form.dataset.of.replace(/%d/g, function () { return v.shift(); });
		back.style.visibility = at ? '' : 'hidden';
		next.textContent = at === list.length - 1 ? form.dataset.start : form.dataset.next;
		if (dir) { form.scrollTop = 0; var f = list[at].querySelector('input:checked') || list[at].querySelector('input'); if (f) f.focus({ preventScroll: true }); }
	}
	function paint() {
		var uni = checked('uni'), pick = checked('color'), base = form.querySelector('.is-uni');
		if (uni && base) base.style.setProperty('--c', uni.dataset.color);
		var own = !uni || uni.dataset.own === '1';
		var c = own && pick && pick.value ? (pick.value === 'own' ? form.color_own.value : pick.value) : (uni ? uni.dataset.color : base ? base.style.getPropertyValue('--c').trim() : '');
		if (c) window.ngThemePreview(c);
	}
	form.addEventListener('change', function (e) { if (e.target.name === 'uni') show(at, 0); paint(); });
	form.addEventListener('input', function (e) {
		if (e.target.name !== 'color_own') return;
		form.querySelector('input[name="color"][value="own"]').checked = true;
		e.target.closest('.ob-color').style.setProperty('--c', e.target.value); paint();
	});
	back.addEventListener('click', function () { show(at - 1, -1); });
	form.addEventListener('submit', function (e) {
		if (at < steps().length - 1) { e.preventDefault(); show(at + 1, 1); return; }
		if (sent) { e.preventDefault(); return; }
		sent = true; form.classList.add('is-sent');
		try { sessionStorage.removeItem('uxnTour'); } catch (x) {}
	});
	// back from the game through the browser history: usable again
	addEventListener('pageshow', function (e) { if (e.persisted) location.reload(); });
	show(0, 0); paint();
})();
