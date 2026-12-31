// Command centre: launch espionage, attacks and recyclers from the reports, open details, delete reports
(function () {
	var root = document.getElementById('ng-cc');
	if (!root) return;
	var t0 = Date.now();

	function toast(text, bad) {
		var el = document.createElement('div');
		el.className = 'ng-cc-toast' + (bad ? ' is-bad' : '');
		el.textContent = text;
		document.body.appendChild(el);
		setTimeout(function () { el.classList.add('is-out'); }, 2600);
		setTimeout(function () { el.remove(); }, 3200);
	}
	function fleetAjax(mission, g, s, p, type) {
		return fetch('game.php?page=fleetAjax&ajax=1&mission=' + mission + '&galaxy=' + g + '&system=' + s + '&planet=' + p + '&planet_type=' + type, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (r) { toast(r.mess || '', r.code !== 600); })
			.catch(function () { toast('Error', true); });
	}
	function target(btn) {
		if (btn.dataset.fromForm) {
			var f = root.querySelector('.ng-cc-coords');
			return { g: +f.g.value || 1, s: +f.s.value || 1, p: +f.p.value || 1, t: +f.dataset.t || 1 };
		}
		if (btn.dataset.g) return { g: +btn.dataset.g, s: +btn.dataset.s, p: +btn.dataset.p };
		var c = btn.closest('.ng-cc-card');
		return { g: +c.dataset.g, s: +c.dataset.s, p: +c.dataset.p };
	}
	function post(data) {
		return fetch('game.php?page=command&mode=delete', { method: 'POST', body: new URLSearchParams(data), credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (r) { return r.json(); });
	}

	root.addEventListener('click', function (e) {
		var b = e.target.closest('[data-cc]'); if (!b) return;
		var act = b.dataset.cc, card = b.closest('.ng-cc-card'), t;
		if (act === 'spy') { t = target(b); fleetAjax(6, t.g, t.s, t.p, t.t || 1); }
		else if (act === 'recycle') { t = target(b); fleetAjax(8, t.g, t.s, t.p, 2); }
		else if (act === 'attack' || act === 'galaxy') {
			t = target(b);
			location.href = act === 'attack'
				? 'game.php?page=fleetTable&galaxy=' + t.g + '&system=' + t.s + '&planet=' + t.p + '&planettype=' + (t.t || 1) + '&target_mission=1'
				: 'game.php?page=galaxy&galaxy=' + t.g + '&system=' + t.s;
		}
		else if (act === 'reply') { if (window.Dialog && Dialog.PM) Dialog.PM(+b.dataset.uid, '', '', b.dataset.name || ''); }
		else if (act === 'details') {
			var raw = card.querySelector('.ng-cc-raw'), full = card.querySelector('.ng-cc-full');
			if (!raw && full) { // the full report only becomes part of the page when it is opened
				raw = document.createElement('div'); raw.className = 'ng-cc-raw'; raw.hidden = true;
				raw.appendChild(document.importNode(full.content, true));
				raw.querySelectorAll('img:not([alt])').forEach(function (i) { i.alt = ''; }); // older reports; the name stands beside it
				full.replaceWith(raw);
			}
			if (!raw) return;
			raw.hidden = !raw.hidden;
			b.classList.toggle('is-open', !raw.hidden);
		}
		else if (act === 'fav') { // a favourite fills in the target
			var to = b.dataset.at.split(':'), form = root.querySelector('.ng-cc-coords');
			form.g.value = to[0]; form.s.value = to[1]; form.p.value = to[2]; form.dataset.t = to[3] === '3' ? 3 : 1;
			chosen(b);
		}
		else if (act === 'unfav') {
			fetch('game.php?page=fleetTable&mode=deleteShortCut&ajax=1', { method: 'POST', body: new URLSearchParams({ id: b.dataset.id }), credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
				.then(function (r) { return r.json(); }).then(function () {
					b.parentNode.remove();
					if (!root.querySelector('.ng-cc-fav')) root.querySelector('.ng-cc-favhint').hidden = false;
				}).catch(function () { toast('Error', true); });
		}
		else if (act === 'more') { b.setAttribute('aria-expanded', b.parentNode.classList.toggle('is-open')); }
		else if (act === 'delete') {
			card.classList.add('is-gone');
			post({ ids: card.dataset.id }).then(function () { setTimeout(function () { card.remove(); }, 250); });
		}
		else if (act === 'clear') {
			Dialog.ask({ icon: 'bi-trash3', title: b.textContent.trim(), html: '<p class="ng-ask-lead">' + (root.dataset.ask || '') + '</p>', ok: b.textContent.trim(), cancel: root.dataset.cancel, danger: true })
				.then(function (yes) { if (yes) post({ f: root.dataset.filter }).then(function () { location.reload(); }); });
		}
	});

	function chosen(b) { root.querySelectorAll('.ng-cc-fav [data-at]').forEach(function (f) { f.classList.toggle('is-on', f === b); }); }
	// typed coordinates mean a planet again
	root.querySelector('.ng-cc-coords').addEventListener('input', function () { this.dataset.t = 1; chosen(null); });

	function tick() {
		root.querySelectorAll('[data-cc-left]').forEach(function (el) {
			var s = Math.max(0, Math.round(+el.dataset.ccLeft - (Date.now() - t0) / 1000));
			el.textContent = String(Math.floor(s / 3600)).padStart(2, '0') + ':' + String(Math.floor(s % 3600 / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
		});
	}
	tick();
	// the page script runs again after each page swap: keep one timer
	if (window.ngCcTimer) clearInterval(window.ngCcTimer);
	window.ngCcTimer = setInterval(tick, 1000);
})();
