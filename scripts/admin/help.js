/* Admin centre: a question mark at every field the wiki explains, and the wiki page itself. Data: includes/classes/AdminWiki.php */
(function () {
	'use strict';

	/* ---------- the fields of the open page ---------- */
	var data = document.getElementById('adm-help'), help = data ? JSON.parse(data.textContent) : null, box = null, from = null;

	/** all inputs a key of the wiki stands for */
	function find(key) {
		var cut = key.split('|'), mode = cut.length > 1 ? cut[0] : '', name = cut[cut.length - 1], value = null;
		if (/=/.test(name)) { value = name.split('=')[1]; name = name.split('=')[0]; }
		var rule = new RegExp('^' + name.replace(/[.+?^${}()|[\]\\]/g, '\\$&').replace(/\*(?!$)/g, '[^\\]]*').replace(/\*$/, '.*') + '$');
		return fields.filter(function (f) {
			return rule.test(f.name) && (value === null || f.value === value) && (!mode || (f.form && new RegExp('[?&]mode=' + mode + '(&|$)').test(f.form.getAttribute('action') || '')));
		});
	}
	/** where the question mark of an input belongs: [element, put it into this element or behind it] */
	function place(field, group) {
		if (field.type === 'hidden') { var send = field.form.querySelector('button'); return send && [send, false]; }
		var cell = field.closest('td');
		if (cell) {
			var head = field.closest('table').querySelector('thead tr');
			return head && head.cells[cell.cellIndex] ? [head.cells[cell.cellIndex], true] : null;
		}
		var label = field.closest('label') || (field.id && document.querySelector('label[for="' + field.id + '"]'));
		if (group || field.type === 'radio' || !label) {
			for (var up = field.parentNode; up && up !== document.body; up = up.parentNode) {
				var title = up.querySelector(':scope > h3, :scope > legend, :scope > .adm-page-head h2');
				if (title) return [title, true];
			}
		}
		if (!label) return null;
		var text = label.querySelector(':scope > span:not(.pa-unit):not(.adm-switch), :scope > .adm-mod-name');
		if (text && text.textContent.trim()) return [text, !text.classList.contains('adm-mod-name')];
		var node = Array.from(label.childNodes).find(function (n) { return n.nodeType === 3 && n.nodeValue.trim(); });
		return node ? [node, false] : [label, true];
	}

	function close() {
		if (!box) return;
		box.remove();
		box = null;
		if (from) from.setAttribute('aria-expanded', 'false');
	}
	function open(button, entry) {
		var again = box && from === button;
		close();
		if (again) return;
		from = button;
		button.setAttribute('aria-expanded', 'true');
		box = document.createElement('div');
		box.className = 'aw-box';
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-label', entry[1]);
		var title = document.createElement('b'), text = document.createElement('p'), link = document.createElement('a'), x = document.createElement('button');
		title.textContent = entry[1];
		text.textContent = entry[2];
		link.href = 'admin.php?page=wiki#' + entry[3];
		link.textContent = help.more;
		x.type = 'button';
		x.className = 'aw-x';
		x.setAttribute('aria-label', help.close);
		x.innerHTML = '<i class="bi bi-x-lg" aria-hidden="true"></i>';
		x.addEventListener('click', function () { close(); button.focus(); });
		box.append(title, x, text, link);
		document.body.appendChild(box);
		var at = button.getBoundingClientRect(), wide = document.documentElement.clientWidth;
		box.style.left = Math.max(10, Math.min(at.left - 20, wide - box.offsetWidth - 10)) + scrollX + 'px';
		box.style.top = (at.bottom + box.offsetHeight + 12 > innerHeight && at.top > box.offsetHeight + 12 ? at.top - box.offsetHeight - 8 : at.bottom + 8) + scrollY + 'px';
	}

	var fields = Array.from(document.querySelectorAll('.adm-content [name]')).filter(function (f) { return f.form; });
	if (help) {
		help.fields.forEach(function (entry) {
			var used = [];
			find(entry[0]).forEach(function (field) {
				// a switch sends a hidden 0 beside it
				if (field.type === 'hidden' && !/=/.test(entry[0])) return;
				var spot = place(field, /\*$/.test(entry[0]));
				if (!spot || used.indexOf(spot[0]) !== -1) return;
				used.push(spot[0]);
				var button = document.createElement('button');
				button.type = 'button';
				button.className = 'aw-q';
				button.title = help.help;
				button.setAttribute('aria-label', help.help + ' ' + entry[1]);
				button.setAttribute('aria-expanded', 'false');
				button.innerHTML = '<i class="bi bi-question-circle" aria-hidden="true"></i>';
				button.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); open(button, entry); });
				// the short hint that was there before says less than the wiki
				var old = (spot[0].nodeType === 1 ? spot[0] : spot[0].parentNode).querySelector('.bi-question-circle');
				if (old && !old.closest('.aw-q')) old.remove();
				var row = field.closest('.pa-field, label');
				if (row) row.removeAttribute('title');
				// the text and its question mark share one line, the marks of a list stand below each other
				if (spot[1]) { spot[0].append(' ', button); if (/^(SPAN|LABEL)$/.test(spot[0].tagName) && !spot[0].querySelector('input, select, textarea')) spot[0].classList.add('aw-line'); }
				else if (spot[0].nodeType === 3) { var line = document.createElement('span'); line.className = 'aw-line'; spot[0].before(line); line.append(spot[0], button); }
				else spot[0].after(button);
			});
		});
		document.addEventListener('click', function (e) { if (box && !box.contains(e.target)) close(); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && box) { close(); from.focus(); } });

		/* a link from the wiki leads to one field */
		var wanted = new URLSearchParams(location.search).get('f'), hit = wanted && find(wanted).filter(function (f) { return f.type !== 'hidden'; })[0];
		if (hit) {
			for (var d = hit.closest('details'); d; d = d.parentNode.closest('details')) d.open = true;
			var row = hit.closest('.pa-field, .adm-mod, label') || hit;
			setTimeout(function () { row.scrollIntoView({ block: 'center' }); row.classList.add('aw-hit'); }, 60);
		}
	}

	/* ---------- the wiki ---------- */
	var wiki = document.getElementById('aw-wiki');
	if (!wiki) return;
	var search = document.getElementById('aw-find'), pages = Array.from(wiki.querySelectorAll('.aw-page'));

	function go() {
		var target = location.hash.length > 1 && document.getElementById(decodeURIComponent(location.hash.slice(1)));
		if (!target || !wiki.contains(target)) return;
		target.closest('.aw-page').open = true;
		wiki.querySelectorAll('.aw-hit').forEach(function (el) { el.classList.remove('aw-hit'); });
		if (target.classList.contains('aw-entry')) target.classList.add('aw-hit');
		target.scrollIntoView({ block: target.classList.contains('aw-entry') ? 'center' : 'start' });
	}
	search.addEventListener('input', function () {
		var words = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean), any = false;
		function has(text) { text = text.toLowerCase(); return words.every(function (w) { return text.indexOf(w) !== -1; }); }
		pages.forEach(function (page) {
			var whole = has(page.querySelector('summary').textContent), shown = whole;
			page.querySelectorAll('.aw-section').forEach(function (section) {
				var some = false;
				section.querySelectorAll('.aw-entry').forEach(function (entry) {
					entry.hidden = !whole && !has(entry.textContent);
					some = some || !entry.hidden;
				});
				section.hidden = !some;
				shown = shown || some;
			});
			shown = shown || has(page.querySelector('.aw-body > p').textContent);
			page.hidden = !shown;
			page.open = words.length > 0 && shown;
			any = any || shown;
		});
		wiki.querySelectorAll('.aw-area').forEach(function (area) { area.hidden = !area.querySelector('.aw-page:not([hidden])'); });
		document.getElementById('aw-none').hidden = any;
	});
	addEventListener('hashchange', go);
	go();
})();
