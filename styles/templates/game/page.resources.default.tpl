{block name="title" prepend}{$LNG.lm_resources}{/block}
{block name="content"}

<form action="?page=resources" method="post" class="ng-rs" id="ng-rs-form">
<input type="hidden" name="mode" value="send">
<div class="ng-rs-head">
	<h2><i class="bi bi-sliders" aria-hidden="true"></i>{$header}</h2>
	<button type="submit" class="ng-rs-save"><i class="bi bi-arrow-repeat" aria-hidden="true"></i>{$LNG.rs_calculate}</button>
</div>
{include file="shared.collect.tpl"}
<div class="ng-rs-sum">
	{foreach $ngRes as $rid => $ico}
	<div class="ng-rs-tile">
		<img src="{$dpath}img/res/{$ico}.webp" alt="" onclick="return Dialog.info({$rid})">
		<span><small>{$LNG.tech.$rid}{if $rid != 911} {$LNG.per_hour}{/if}</small>
		<b class="{if $totalProduction.$rid > 0}is-up{elseif $totalProduction.$rid < 0}is-down{/if}">{$totalProduction.$rid|number}</b>
		{if $rid != 911}<em>{$LNG.rs_daily} {$dailyProduction.$rid|number} · {$LNG.rs_storage_capacity} {$storage.$rid}</em>{/if}</span>
	</div>
	{/foreach}
</div>
<div class="ng-rs-wrap">
<table class="ng-rs-table">
	<thead>
		<tr>
			<th></th>
			{foreach $ngRes as $rid => $ico}<th><span><img src="{$dpath}img/res/{$ico}.webp" alt="">{$LNG.tech.$rid}</span></th>{/foreach}
			<th>{$LNG.rs_load}</th>
		</tr>
	</thead>
	<tbody>
		<tr class="is-base">
			<td>{$LNG.rs_basic_income}</td>
			{foreach $ngRes as $rid => $ico}<td>{$basicProduction.$rid|number}</td>{/foreach}
			<td></td>
		</tr>
		{foreach $productionList as $productionID => $productionRow}
		<tr>
			<td class="ng-rs-name">
				<img src="{$dpath}{$productionID|ngimg}" onerror="this.onerror=null;this.src='{$dpath}gebaeude/{$productionID}.{if $productionID >=600 && $productionID <= 699}jpg{else}gif{/if}'" alt="" onclick="return Dialog.info({$productionID})">
				<span><b>{$LNG.tech.$productionID}</b><small>{if $productionID > 200}{$LNG.rs_amount}{else}{$LNG.rs_lvl}{/if} {$productionRow.elementLevel}</small></span>
			</td>
			{foreach $ngRes as $rid => $ico}
			<td class="{if $productionRow.production.$rid > 0}is-up{elseif $productionRow.production.$rid < 0}is-down{else}is-zero{/if}">{$productionRow.production.$rid|number}</td>
			{/foreach}
			<td class="ng-rs-ctl">
				<input type="range" min="0" max="10" step="1" name="prod[{$productionID}]" value="{$productionRow.prodLevel}" style="--v:{$productionRow.prodLevel * 10}%" oninput="this.style.setProperty('--v', this.value * 10 + '%'); this.nextElementSibling.textContent = this.value * 10 + '%'">
				<output>{$productionRow.prodLevel * 10}%</output>
			</td>
		</tr>
		{/foreach}
		<tr class="is-bonus">
			<td>{$LNG.rs_ress_bonus}</td>
			{foreach $ngRes as $rid => $ico}<td class="{if $bonusProduction.$rid > 0}is-up{elseif $bonusProduction.$rid < 0}is-down{/if}">{$bonusProduction.$rid|number}</td>{/foreach}
			<td></td>
		</tr>
		<tr class="is-total">
			<td>{$LNG.rs_sum}</td>
			{foreach $ngRes as $rid => $ico}<td class="{if $totalProduction.$rid > 0}is-up{elseif $totalProduction.$rid < 0}is-down{/if}">{$totalProduction.$rid|number}</td>{/foreach}
			<td></td>
		</tr>
		<tr class="is-week">
			<td>{$LNG.rs_weekly}</td>
			{foreach $ngRes as $rid => $ico}<td>{$weeklyProduction.$rid|number}</td>{/foreach}
			<td></td>
		</tr>
	</tbody>
</table>
</div>
</form>
{/block}
