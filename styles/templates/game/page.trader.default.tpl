{block name="title" prepend}{$LNG.lm_trader}{/block}
{block name="content"}
<div class="ng-panel">
	<h2 class="ng-panel-title"><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.tr_call_trader}</h2>
	{if $requiredDarkMatter}
	<div class="ng-alert is-warn"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>{$requiredDarkMatter}</div>
	{/if}
	<p class="ng-panel-sub">{$LNG.tr_call_trader_who_buys}</p>
	<div class="ng-trade-grid">
		{foreach $charge as $resourceID => $chageData}
		<form class="ng-trade-card{if $requiredDarkMatter} is-disabled{/if}" action="game.php?page=trader" method="post">
			<input type="hidden" name="mode" value="trade">
			<input type="hidden" name="resource" value="{$resourceID}">
			<img src="{$dpath}img/res/{$resource.$resourceID}.webp" alt="">
			<strong>{$LNG.tech.$resourceID}</strong>
			<span class="ng-trade-rate">{foreach $chageData as $toID => $factor}{if $toID != $resourceID}<span>1 → {$factor} {$LNG.tech.$toID}</span>{/if}{/foreach}</span>
			<button type="submit" class="ng-btn ng-btn-primary"{if $requiredDarkMatter} disabled{/if}><i class="bi bi-bell" aria-hidden="true"></i>{$LNG.tr_call_trader}</button>
		</form>
		{/foreach}
	</div>
	<div class="ng-trade-foot">
		<span><img src="{$dpath}img/res/darkmatter.webp" alt="">{$tr_cost_dm_trader}</span>
		<span><i class="bi bi-graph-up" aria-hidden="true"></i>{$LNG.tr_exchange_quota}: <b>{$charge.901.903}/{$charge.902.903}/{$charge.903.903}</b></span>
	</div>
</div>
{/block}
