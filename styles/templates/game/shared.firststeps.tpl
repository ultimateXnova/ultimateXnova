<section class="ng-first{if $ng_first.done} is-done{/if}" aria-label="{$LNG.fs_title}">
	{if $ng_first.image}<img class="ng-first-img" src="{$dpath}{$ng_first.image}" alt="">{else}<i class="bi {$ng_first.icon} ng-first-img" aria-hidden="true"></i>{/if}
	<div class="ng-first-text">
		<small>{$LNG.fs_title} · {$ng_first.n}/{$ng_first.of}</small>
		<strong>{$ng_first.title}</strong>
		{if $ng_first.why}<span class="ng-first-why">{$ng_first.why|escape:'html':'UTF-8':false}</span>{/if}
		<span class="ng-first-bar" aria-hidden="true"><i style="width:{($ng_first.n - 1) / $ng_first.of * 100}%"></i></span>
	</div>
	<ul class="ng-first-get">{foreach $ng_first.reward as $r}<li><img src="{$dpath}img/res/{$r.img}.webp" alt="{$r.name}" title="{$r.name}">+{$r.amount}</li>{/foreach}</ul>
	{if $ng_first.done}
	<form action="game.php?page=onboarding&amp;mode=step" method="post"><input type="hidden" name="from" value="{$ng_first.page}"><button type="submit"><i class="bi bi-gift" aria-hidden="true"></i>{$LNG.fs_take}</button></form>
	{elseif $ng_first.left}
	<span class="ng-first-note"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.fs_busy} <time data-fs-left="{$ng_first.left}"></time></span>
	{elseif $ng_first.form}
	<form action="game.php?page={$ng_first.form}" method="post"><input type="hidden" name="cmd" value="insert"><input type="hidden" name="{$ng_first.field}" value="{$ng_first.id}"><button type="submit">{if $ng_first.form == 'research'}<i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.bd_research}{else}<i class="bi bi-hammer" aria-hidden="true"></i>{$LNG.bd_build}{/if}</button></form>
	{elseif $ng_first.link}
	<a href="{$ng_first.link|escape}"><i class="bi bi-arrow-right" aria-hidden="true"></i>{$LNG.fs_go}</a>
	{elseif $ng_first.note}
	<span class="ng-first-note">{$ng_first.note}</span>
	{/if}
</section>
{if $ng_first.left}
<script data-ng-run>(function () {
	var el = document.querySelector('[data-fs-left]'); if (!el) return;
	var end = Date.now() + (+el.dataset.fsLeft) * 1000;
	(function tick() {
		if (!el.isConnected) return;
		var s = Math.max(0, Math.round((end - Date.now()) / 1000)), p = function (n) { return (n < 10 ? '0' : '') + n; };
		el.textContent = (s >= 3600 ? Math.floor(s / 3600) + ':' + p(Math.floor(s / 60) % 60) : Math.floor(s / 60)) + ':' + p(s % 60);
		if (s > 0) return setTimeout(tick, 1000);
		// finished: the reward is ready
		setTimeout(function () { if (el.isConnected) { if (window.ngReload) window.ngReload(); else location.reload(); } }, 1200);
	})();
})();</script>
{/if}
