<section class="ng-away" aria-label="{$LNG.aw_title}">
	<header><i class="bi bi-clock-history" aria-hidden="true"></i><h3>{$LNG.aw_title}</h3><span>{$away.time}</span>
		<button type="button" class="ng-away-close" aria-label="{$LNG.aw_close}" title="{$LNG.aw_close}"><i class="bi bi-x-lg" aria-hidden="true"></i></button></header>
	<div class="ng-away-tiles">
		{foreach $away.tiles as $t}
		<a href="{$t.link|escape}" class="{if $t.alert}is-alert{/if}"><i class="bi {$t.icon}" aria-hidden="true"></i><b>{$t.n}</b><span>{$t.text}</span></a>
		{/foreach}
	</div>
	{if $away.names || $away.res}
	<div class="ng-away-more">
		{foreach $away.names as $n}<span class="ng-away-item"><img src="{$dpath}{$n.image}" alt="" width="30" height="30"><b>{$n.name}</b>{if $n.where}<small>{$n.where|escape:'html'}</small>{/if}</span>{/foreach}
		{if $away.more}<span class="ng-away-item"><b>+{$away.more}</b></span>{/if}
		{foreach $away.res as $r}<span class="ng-away-item is-res"><img src="{$dpath}img/res/{$r.image}.webp" alt="{$r.name}" title="{$r.name}" width="26" height="26"><b>+{$r.n}</b></span>{/foreach}
	</div>
	{/if}
</section>
<script data-ng-run>(function () {
	var box = document.querySelector('.ng-away'); if (!box) return;
	box.querySelector('.ng-away-close').addEventListener('click', function () {
		box.remove();
		fetch('game.php?page=overview&mode=closeAway&ajax=1', { method: 'POST', credentials: 'same-origin' });
	});
})();</script>
