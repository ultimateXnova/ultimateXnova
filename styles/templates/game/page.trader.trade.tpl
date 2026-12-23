{block name="title" prepend}{$LNG.lm_trader}{/block}
{block name="content"}
<form id="trader" action="" method="post" class="ng-aa">
	<input type="hidden" name="mode" value="send">
	<input type="hidden" name="resource" value="{$tradeResourceID}">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=trader"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.lm_trader}</span></a>
		<h1><img src="{$dpath}{$tradeResourceID|ngimg}" alt="" width="28" height="28">{$LNG.tr_sell} {$LNG.tech.$tradeResourceID}</h1>
	</header>
	<section class="ng-ally-card">
		<div class="ng-fl-res">
			{foreach $tradeResources as $tradeResource}
			<label class="ng-fl-resrow" for="resource{$tradeResource}">
				<img src="{$dpath}{$tradeResource|ngimg}" alt="" width="32" height="32">
				<span><b>{$LNG.tech[$tradeResource]}</b><small class="ng-aa-muted">{$LNG.tr_quota_exchange} {$charge[$tradeResource]} : 1</small></span>
				<input name="trade[{$tradeResource}]" id="resource{$tradeResource}" class="trade_input" type="text" inputmode="numeric" value="0" data-resource="{$tradeResource}">
				<em id="resource{$tradeResource}Shortly" class="ng-aa-muted"></em>
			</label>
			{/foreach}
		</div>
		<div class="ng-fl-kpis" style="margin-top:12px">
			<div><span>{$LNG.tr_amount} {$LNG.tech.$tradeResourceID}</span><b><input readonly id="ress" value="0" class="ng-tr-cost" aria-label="{$LNG.tr_amount}"></b></div>
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.tr_exchange}</button></div>
	</section>
</form>
<script>var charge = {$charge|json nofilter};</script>
{/block}
