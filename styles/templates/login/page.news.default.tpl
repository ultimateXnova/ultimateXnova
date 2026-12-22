{block name="title" prepend}{$LNG.siteTitleNews}{/block}
{block name="content"}
<div class="ng-page ng-news-page">
	<h1 class="ng-page-title">{$LNG.siteTitleNews}</h1>
	<style>
		.ng-news-cats { display: flex; flex-wrap: wrap; gap: 6px; margin: 0 0 16px; }
		.ng-news-cats a { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; color: rgba(255, 255, 255, .75); text-decoration: none; font-size: .85rem;
			background: rgba(10, 12, 22, .7); border: 1px solid rgba(167, 139, 250, .25); }
		.ng-news-cats a:hover, .ng-news-cats a:focus-visible { color: #fff; border-color: rgba(167, 139, 250, .6); }
		.ng-news-cats a.is-on { color: #fff; background: rgba(124, 58, 237, .35); border-color: #a78bfa; }
		.ng-news-cats em { font-style: normal; font-size: .72rem; opacity: .6; }
		.ng-news-cat { display: inline-flex; align-items: center; gap: 5px; margin-bottom: 6px; padding: 2px 8px; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
			color: #c4b5fd; background: rgba(124, 58, 237, .18); border: 1px solid rgba(167, 139, 250, .35); text-decoration: none; }
		.ng-news-cat:hover { color: #fff; }
		.ng-rich > :first-child { margin-top: 0; } .ng-rich > :last-child { margin-bottom: 0; } .ng-rich p { margin: 0 0 .6em; } .ng-rich h3, .ng-rich h4 { margin: .8em 0 .35em; padding: 0; font-size: 1.05em; font-weight: 700; color: #fff; text-transform: none; letter-spacing: .01em; border: 0; background: none; } .ng-rich h4 { font-size: .95em; } .ng-rich h3::before, .ng-rich h3::after, .ng-rich h4::before, .ng-rich h4::after { display: none; } .ng-rich ul, .ng-rich ol { margin: 0 0 .6em; padding-left: 1.4em; } .ng-rich li { margin: .15em 0; } .ng-rich ul li { list-style: disc; } .ng-rich ol li { list-style: decimal; } .ng-rich blockquote { margin: 0 0 .6em; padding: .3em 0 .3em .8em; border-left: 3px solid rgba(167, 139, 250, .55); color: rgba(255, 255, 255, .75); font-style: italic; } .ng-rich a { color: #c4b5fd; text-decoration: underline; text-underline-offset: 2px; } .ng-rich a:hover { color: #fff; }
		.ng-page.ng-news-page { max-width: min(1240px, 100%); width: 100%; }
		table.box-out:has(.ng-news-page), table.box-inner:has(.ng-news-page) { width: 100%; }
		.ng-news-grid { display: flex; flex-wrap: wrap; gap: 18px; align-items: flex-start; }
		.ng-news-grid > .ng-card { flex: 1 1 360px; margin: 0; min-width: 0; }
		.ng-news-grid > .ng-card.is-lead { flex-basis: 100%; }
		.ng-news-grid > .ng-card.is-lead .ng-card-title { font-size: 1.7rem; }
		.ng-news-grid > .ng-card.is-lead .ng-card-body { font-size: 1.02rem; max-width: 980px; }
	</style>
	{if $news_cats}
	<nav class="ng-news-cats" aria-label="{$LNG.siteTitleNews}">
		{foreach $news_cats as $c}<a data-cat="{$c.key}" href="index.php?page=news{if $c.key}&amp;cat={$c.key}{/if}"{if $c.on} class="is-on" aria-current="page"{/if}><i class="bi {$c.icon}" aria-hidden="true"></i>{$c.label}<em>{$c.count}</em></a>{/foreach}
	</nav>
	{/if}
	<div class="ng-news-grid">
	{foreach $news_list as $c_news}
		<article class="ng-card box-border dark-blur-bg box-shadow-large" data-cat="{$c_news.category}"{if $c_news.hidden} hidden{/if}{if $c_news.color} style="border-left: 3px solid {$c_news.color};"{/if}>
			<a class="ng-news-cat" data-cat="{$c_news.category}" href="index.php?page=news&amp;cat={$c_news.category}"><i class="bi {$c_news.cat_icon}" aria-hidden="true"></i>{$c_news.cat_label}</a>
			<h2 class="ng-card-title">{$c_news.title}</h2>
			<div class="ng-card-meta"><i class="bi bi-broadcast" aria-hidden="true"></i> {$c_news.from}</div>
			<div class="ng-card-body ng-rich">{$c_news.text nofilter}</div>
		</article>
	{foreachelse}
		<div class="ng-card ng-card-empty box-border dark-blur-bg box-shadow-large">
			<i class="bi bi-inbox" aria-hidden="true"></i>
			<p>{$LNG.news_does_not_exist}</p>
		</div>
	{/foreach}
	</div>
	<script>
	(function () {
		// the newest visible news spans the whole width, the rest share the columns
		function lead() {
			var first = true;
			document.querySelectorAll('.ng-news-grid > article').forEach(function (n) {
				n.classList.toggle('is-lead', first && !n.hidden);
				if (!n.hidden) first = false;
			});
		}
		lead();
		// the page can come in again by Ajax: bind the click only once
		if (window.ngNewsFilter) return;
		window.ngNewsFilter = true;
		document.addEventListener('click', function (e) {
			var a = e.target.closest('.ng-news-cats a, .ng-news-cat'), nav = document.querySelector('.ng-news-cats');
			if (!a || !nav || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
			e.preventDefault();
			var cat = a.getAttribute('data-cat') || '';
			document.querySelectorAll('article[data-cat]').forEach(function (n) { n.hidden = cat !== '' && n.getAttribute('data-cat') !== cat; });
			lead();
			nav.querySelectorAll('a').forEach(function (n) {
				var on = (n.getAttribute('data-cat') || '') === cat;
				n.classList.toggle('is-on', on);
				if (on) n.setAttribute('aria-current', 'page'); else n.removeAttribute('aria-current');
			});
			history.replaceState(history.state, '', a.getAttribute('href'));
			if (a.classList.contains('ng-news-cat')) nav.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
		});
	})();
	</script>
</div>
{/block}
