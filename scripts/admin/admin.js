/* Admin centre: live search in lists, tabs, confirmations and unsaved changes. */
(function () {
	'use strict';

	/* ---------- lists: search, filter, sort and pages swap only the result box ---------- */
	document.querySelectorAll('form[data-finder]').forEach(function (form) {
		var id = form.dataset.finder, timer = null, ctrl = null;

		function load(url, push) {
			var box = document.getElementById(id);
			if (ctrl) ctrl.abort();
			ctrl = new AbortController();
			box.classList.add('is-loading');
			fetch(url, { credentials: 'same-origin', signal: ctrl.signal }).then(function (r) { return r.text(); }).then(function (html) {
				var fresh = new DOMParser().parseFromString(html, 'text/html').getElementById(id);
				if (!fresh) { location.href = url; return; }
				box.innerHTML = fresh.innerHTML;
				box.classList.remove('is-loading');
				history[push ? 'pushState' : 'replaceState'](null, '', url);
				var now = new URL(url, location.href).searchParams;
				form.querySelectorAll('input[type=hidden]').forEach(function (field) {
					if (now.has(field.name)) field.value = now.get(field.name);
				});
			}).catch(function (e) { if (e.name !== 'AbortError') box.classList.remove('is-loading'); });
		}
		function url() {
			var data = new URLSearchParams(new FormData(form)), now = new URLSearchParams(location.search);
			['sort', 'dir'].forEach(function (key) { if (now.has(key) && !data.has(key)) data.set(key, now.get(key)); });
			return 'admin.php?' + data.toString();
		}

		form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); load(url(), true); });
		form.addEventListener('input', function (e) {
			clearTimeout(timer);
			timer = setTimeout(function () { load(url(), false); }, e.target.type === 'search' ? 300 : 0);
		});
		document.addEventListener('click', function (e) {
			var a = e.target.closest('#' + id + ' .pa-chips a, #' + id + ' th a, #' + id + ' .adm-pager a');
			if (!a || e.ctrlKey || e.metaKey || e.shiftKey) return;
			e.preventDefault();
			load(a.href, true);
		});
		window.addEventListener('popstate', function () { location.reload(); });
	});

	/* a click anywhere in a row opens it */
	document.addEventListener('click', function (e) {
		var row = e.target.closest('tr[data-href]');
		if (!row || e.target.closest('a, button, input, select, form') || String(getSelection()) !== '') return;
		if (e.ctrlKey || e.metaKey) window.open(row.dataset.href); else location.href = row.dataset.href;
	});

	/* ---------- tabs ---------- */
	document.querySelectorAll('[data-tabs]').forEach(function (bar) {
		var tabs = Array.from(bar.querySelectorAll('[data-tab]')), root = bar.parentNode;
		function open(name, remember) {
			if (!tabs.some(function (t) { return t.dataset.tab === name; })) name = tabs[0].dataset.tab;
			tabs.forEach(function (t) {
				var on = t.dataset.tab === name;
				t.setAttribute('aria-selected', on);
				t.tabIndex = on ? 0 : -1;
			});
			root.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = p.dataset.panel !== name; });
			var kept = bar.parentNode.querySelector(':scope > input[name=tab]'); if (kept) kept.value = name;
			if (remember) {
				var url = new URL(location.href);
				url.searchParams.set('t', name);
				history.replaceState(null, '', url);
			}
		}
		bar.addEventListener('click', function (e) { var t = e.target.closest('[data-tab]'); if (t) open(t.dataset.tab, true); });
		bar.addEventListener('keydown', function (e) {
			var step = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
			if (!step) return;
			var next = tabs[(tabs.indexOf(document.activeElement) + step + tabs.length) % tabs.length];
			open(next.dataset.tab, true);
			next.focus();
		});
		open(bar.dataset.tabs, false);
	});

	/* ---------- forms ---------- */
	document.addEventListener('submit', function (e) {
		var ask = (e.submitter && e.submitter.dataset.confirm) || e.target.dataset.confirm;
		if (ask && !confirm(ask)) e.preventDefault();
	});
	// deleting needs the name typed in
	document.querySelectorAll('input[data-match]').forEach(function (field) {
		field.addEventListener('input', function () { field.form.querySelector('[type=submit]').disabled = field.value !== field.dataset.match; });
	});
	// only changed values are sent, and they are marked
	document.querySelectorAll('form[data-changes]').forEach(function (form) {
		var bar = form.querySelector('.pa-savebar'), leaving = false;
		var whole = form.dataset.changes === 'all';
		function differs(f) {
			if (f.type === 'checkbox') return f.checked !== f.defaultChecked;
			if (f.tagName === 'SELECT') { var was = Array.from(f.options).find(function (o) { return o.defaultSelected; }) || f.options[0]; return !!was && f.value !== was.value; }
			return f.value !== f.defaultValue;
		}
		function changed() { return Array.from(form.elements).filter(function (f) { return f.name && f.type !== 'hidden' && differs(f); }); }
		form.addEventListener('input', function (e) {
			var box = e.target.closest('.pa-element, .pa-field, .pa-values td'), n = changed().length;
			if (box) box.classList.toggle('is-changed', differs(e.target));
			if (bar) { bar.classList.toggle('is-active', n > 0); var c = bar.querySelector('[data-count]'); if (c) c.textContent = n || ''; }
		});
		form.addEventListener('submit', function (e) {
			if (e.defaultPrevented) return;
			leaving = true;
			if (whole) return;
			Array.from(form.elements).forEach(function (f) { if (f.name && f.type !== 'hidden' && f.tagName === 'INPUT' && f.value === f.defaultValue) f.disabled = true; });
		});
		window.addEventListener('beforeunload', function (e) { if (!leaving && changed().length) e.preventDefault(); });
	});
	// removes a rule: 0 deletes it when the form is saved
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-zero]'); if (!btn) return;
		var f = btn.parentNode.querySelector('input'); f.value = f.value === '0' ? f.defaultValue : '0';
		btn.parentNode.classList.toggle('is-gone', f.value === '0');
		f.dispatchEvent(new Event('input', { bubbles: true }));
	});
	// default values of a settings tab: filled in, saved only with the button
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-defaults]'); if (!btn) return;
		btn.closest('[data-panel]').querySelectorAll('[data-default]').forEach(function (f) {
			if (f.type === 'checkbox') f.checked = f.dataset.default === '1'; else f.value = f.dataset.default;
			f.dispatchEvent(new Event('input', { bubbles: true }));
		});
	});
	// settings search: looks through every tab at once
	document.querySelectorAll('input[data-filter]').forEach(function (field) {
		var root = document.querySelector(field.dataset.filter); if (!root) return;
		field.addEventListener('input', function () {
			var q = field.value.trim().toLowerCase();
			root.classList.toggle('is-searching', q !== '');
			root.querySelectorAll('.pa-field, .pa-elements .pa-element').forEach(function (el) { el.hidden = q !== '' && el.textContent.toLowerCase().indexOf(q) === -1; });
			root.querySelectorAll('.pa-group').forEach(function (g) { g.hidden = q !== '' && !g.querySelector('.pa-field:not([hidden]), .pa-element:not([hidden])'); });
		});
		field.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
	});
	// names of countries in the language of the page
	document.querySelectorAll('[data-region]').forEach(function (el) {
		try { el.textContent = new Intl.DisplayNames([document.documentElement.lang.replace('bar', 'de') || 'en'], { type: 'region' }).of(el.dataset.region); } catch (e) { /* the code stays */ }
	});
})();
