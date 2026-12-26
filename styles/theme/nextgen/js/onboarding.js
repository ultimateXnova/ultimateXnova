/* ultimateXnova: the choices of a new player, one step at a time. Without a script error the form is sent once at the end. */
(function () {
	'use strict';
	var form = document.getElementById('ob'); if (!form) return;
	var all = [].slice.call(form.querySelectorAll('.ob-step')), at = 0, sent = false;
	var bar = form.querySelectorAll('.ob-bar i'), of = form.querySelector('.ob-of'), back = form.querySelector('.is-back'), next = form.querySelector('.is-main span');
	var checked = function (name) { return form.querySelector('input[name="' + name + '"]:checked'); };

	// a universe may not allow own colours: they are left out then, and the step with them when there is nothing else on it
	var tint = form.querySelector('.ob-tint');
	function steps() {
		var uni = checked('uni'), own = !uni || uni.dataset.own === '1'; if (tint) tint.hidden = !own;
		return all.filter(function (s) { return s.dataset.step !== 'design' || own || !!s.querySelector('.ob-cards'); });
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
	// name, address and password are checked by the server before the step is left
	var asking = false;
	function ask(step, then) {
		var data = new URLSearchParams(), fields = step.querySelectorAll('.ob-field input');
		[].forEach.call(fields, function (i) { data.set(i.name, i.value.trim()); });
		if (asking) return; asking = true; form.classList.add('is-asking');
		fetch('game.php?page=onboarding&mode=check&ajax=1', { method: 'POST', body: data, credentials: 'same-origin' }).then(function (r) { return r.json(); }).catch(function () { return {}; }).then(function (bad) {
			asking = false; form.classList.remove('is-asking');
			var first = null;
			[].forEach.call(fields, function (i) {
				var text = bad[i.name] || '', p = step.querySelector('.ob-bad[data-for="' + i.name + '"]');
				p.textContent = text; p.hidden = !text; i.setAttribute('aria-invalid', text ? 'true' : 'false');
				if (text && !first) first = i;
			});
			if (first) first.focus(); else then();
		});
	}
	var checkedAll = false;
	form.addEventListener('submit', function (e) {
		var step = steps()[at], kind = step.dataset.step, last = at === steps().length - 1;
		var later = e.submitter && e.submitter.name === 'later';
		// nothing typed: the game can be saved later as well
		if (kind === 'save' && step.dataset.must !== '1' && !form.elements.email.value.trim() && !form.elements.password.value) later = true;
		if (later) form.elements.email.value = form.elements.password.value = '';
		var on = function () { if (last) { checkedAll = true; form.requestSubmit ? form.requestSubmit() : form.submit(); } else show(at + 1, 1); };
		if (!checkedAll && !later && (kind === 'name' || kind === 'save')) { e.preventDefault(); ask(step, on); return; }
		if (!last) { e.preventDefault(); show(at + 1, 1); return; }
		if (sent) { e.preventDefault(); return; }
		sent = true; form.classList.add('is-sent');
		try { sessionStorage.removeItem('uxnTour'); } catch (x) {}
	});
	// back from the game through the browser history: usable again
	addEventListener('pageshow', function (e) { if (e.persisted) location.reload(); });
	show(0, 0); paint();
})();
