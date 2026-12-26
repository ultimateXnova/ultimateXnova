<div class="ng-wiki" id="ng-wiki">
	<div class="ng-wk-head">
		<h1><button type="button" class="ng-wk-home" data-wk=""><i class="bi bi-arrow-left" aria-hidden="true"></i><i class="bi bi-book" aria-hidden="true"></i>{$LNG.wiki}</button></h1>
		<label class="ng-faqx-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" id="ng-wk-q" autocomplete="off" placeholder="{$LNG.wiki_search}" aria-label="{$LNG.wiki_search}"></label>
	</div>
	<div class="ng-wk-hits" id="ng-wk-hits" data-none="{$LNG.wiki_none}" aria-live="polite" hidden></div>
	<div class="ng-wk-start" id="ng-wk-start">
		{foreach $wiki as $section}
		<h2>{$section.label}</h2>
		<div class="ng-wk-tiles">
			{foreach $section.topics as $t}
			{$pic = $t.img|default:''}
			{if $pic == '' && !empty($t.items)}{$pic = $t.items[0].img}{/if}
			<button type="button" class="ng-wk-tile{if !empty($t.img)} is-wide{/if}" data-wk="{$t.key}"{if !empty($t.color)} style="--k:{$t.color}"{/if}>
				<span class="ng-wk-pic">{if $pic}<img src="{$pic}" alt="" loading="lazy">{else}<i class="bi {$t.icon}" aria-hidden="true"></i>{/if}</span>
				<b>{$t.title|escape:'html'}</b>
			</button>
			{/foreach}
		</div>
		{/foreach}
	</div>
	<div class="ng-wk-read" id="ng-wk-read" hidden>
		<nav class="ng-wk-nav" aria-label="{$LNG.wiki}">
			{foreach $wiki as $section}
			<span>{$section.label}</span>
			{foreach $section.topics as $t}<button type="button" data-wk="{$t.key}"><i class="bi {$t.icon}" aria-hidden="true"></i>{$t.title|escape:'html'}</button>{/foreach}
			{/foreach}
		</nav>
		<div class="ng-wk-pages">
			{foreach $wiki as $section}
			{foreach $section.topics as $t}
			<article class="ng-wk-page" data-key="{$t.key}"{if !empty($t.color)} style="--k:{$t.color}"{/if} hidden>
				<header class="{if !empty($t.img)}has-pic{/if}{if !empty($t.figure)} is-figure{/if}">
					{if !empty($t.img)}<img src="{$t.img}" alt="" loading="lazy">{/if}
					<div>
						<small>{$t.sub|default:$section.label|escape:'html'}</small>
						<h2><i class="bi {$t.icon}" aria-hidden="true"></i>{$t.title|escape:'html'}</h2>
						{if !empty($t.text)}<p>{$t.text|escape:'html'}</p>{/if}
						{if !empty($t.page)}<a class="ng-btn" href="game.php?page={$t.page}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>{$LNG.wiki_open}</a>{/if}
					</div>
				</header>
				{if !empty($t.facts)}
				<dl class="ng-wk-facts">{foreach $t.facts as $f}<div><dt>{$f[0]|escape:'html'}</dt><dd>{$f[1]|escape:'html'}</dd></div>{/foreach}</dl>
				{/if}
				{if !empty($t.blocks)}
				<div class="ng-wk-blocks">{foreach $t.blocks as $b}<section class="ng-wk-block" data-hit>{if $b[0]}<h3>{$b[0] nofilter}</h3>{/if}{$b[1] nofilter}</section>{/foreach}</div>
				{/if}
				{if !empty($t.items)}
				<div class="ng-wk-items">
					{foreach $t.items as $i}
					<{if empty($i.link)}button type="button" onclick="return Dialog.info({$i.id});"{else}div{/if} class="ng-wk-item" data-hit>
						<img src="{$i.img}" alt="" loading="lazy" width="72" height="72"><span><b>{$i.name|escape:'html'}{if !empty($i.note)}<small>{$i.note|escape:'html'}</small>{/if}</b><em>{$i.text|escape:'html'}</em></span>
					</{if empty($i.link)}button{else}div{/if}>
					{/foreach}
				</div>
				{/if}
			</article>
			{/foreach}
			{/foreach}
		</div>
	</div>
</div>
<script>
{literal}(function () {
	const root = document.getElementById('ng-wiki'), q = document.getElementById('ng-wk-q'), hits = document.getElementById('ng-wk-hits');
	const start = document.getElementById('ng-wk-start'), read = document.getElementById('ng-wk-read');
	const pages = [...root.querySelectorAll('.ng-wk-page')];
	const plain = s => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
	let index = null;

	// '' = the start with all topics
	function open(key, el, quiet) {
		const page = pages.find(p => p.dataset.key === key);
		hits.hidden = true;
		start.hidden = !!page; read.hidden = !page;
		root.classList.toggle('is-in', !!page);
		pages.forEach(p => { p.hidden = p !== page; });
		root.querySelectorAll('.ng-wk-nav button').forEach(b => { b.classList.toggle('is-on', b.dataset.wk === key); });
		history.replaceState(history.state, '', location.pathname + location.search + (page ? '#' + key : ''));
		if (quiet) return;
		if (el) el.scrollIntoView({ block: 'center', behavior: 'smooth' });
		else if (root.getBoundingClientRect().top < 0) root.scrollIntoView();
		if (el) { el.classList.remove('is-hit'); void el.offsetWidth; el.classList.add('is-hit'); }
	}

	function search() {
		const words = plain(q.value.trim()).split(/\s+/).filter(Boolean);
		if (!words.length) { hits.hidden = true; const on = pages.find(p => !p.hidden); root.classList.toggle('is-in', !!on); start.hidden = !!on; read.hidden = !on; return; }
		if (!index) {
			index = [];
			pages.forEach(p => {
				const name = p.querySelector('h2').textContent.trim();
				const add = (el, title, text) => index.push({ key: p.dataset.key, el: el, title: title, text: text, topic: name, a: plain(title), b: plain(title + ' ' + text) });
				add(null, name, (p.querySelector('header p') || { textContent: '' }).textContent);
				p.querySelectorAll('[data-hit]').forEach(el => {
					const h = el.querySelector('h3, b'), t = h ? h.textContent.trim() : name;
					add(el, t, el.textContent.replace(h ? h.textContent : '', '').replace(/\s+/g, ' ').trim());
				});
			});
		}
		const found = index.filter(e => words.every(w => e.b.includes(w)))
			.sort((x, y) => words.some(w => y.a.includes(w)) - words.some(w => x.a.includes(w))).slice(0, 30);
		start.hidden = read.hidden = true; hits.hidden = false; root.classList.add('is-in'); hits.textContent = '';
		if (!found.length) { const p = document.createElement('p'); p.className = 'ng-muted'; p.textContent = hits.dataset.none; hits.append(p); }
		found.forEach(e => {
			const b = document.createElement('button'), t = document.createElement('b'), s = document.createElement('small'), x = document.createElement('span');
			b.type = 'button'; t.textContent = e.title; s.textContent = e.topic === e.title ? '' : e.topic; x.textContent = e.text;
			b.append(t, s, x); b.addEventListener('click', () => open(e.key, e.el)); hits.append(b);
		});
	}

	root.addEventListener('click', e => { const b = e.target.closest('[data-wk]'); if (b) { q.value = ''; open(b.dataset.wk); } });
	q.addEventListener('input', search);
	open(decodeURIComponent(location.hash.slice(1)), null, true);
	window.ngWikiOpen = open;
	// bound anew with every wiki page: a page change in the game takes the listeners of the old page away
	if (window.ngWikiHash) window.removeEventListener('hashchange', window.ngWikiHash);
	window.ngWikiHash = () => { if (document.getElementById('ng-wiki')) window.ngWikiOpen(location.hash.slice(1)); };
	window.addEventListener('hashchange', window.ngWikiHash);
})();{/literal}
</script>
