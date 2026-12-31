{block name="title" prepend}{$LNG.lm_info}{/block}
{block name="content"}
{$ngResIco = [901 => "metal", 902 => "crystal", 903 => "deuterium", 911 => "energy", 921 => "darkmatter"]}
<div class="ng-inf">
<header class="ng-inf-head">
	<div class="ng-inf-img"><img src="{$dpath}{$element_id|ngimg}" alt=""></div>
	<div class="ng-inf-text">
		<h2>{$LNG.tech.$element_id}</h2>
		{if !empty($production_table)}<span class="ng-inf-chip"><i class="bi bi-layers" aria-hidden="true"></i>{$LNG.in_level} {$current_level}</span>{/if}
		<p>{$LNG.longDescription.$element_id}</p>
		{if !empty($bonus)}
		<div class="ng-inf-bonus">
			{foreach $bonus as $BonusName => $elementBouns}<span class="{if $elementBouns[0] < 0}is-down{else}is-up{/if}">{if $elementBouns[0] < 0}−{else}+{/if}{if $elementBouns[1] == 0}{abs($elementBouns[0] * 100)}%{else}{floatval($elementBouns[0])}{/if} {$LNG.bonus.$BonusName}</span>{/foreach}
		</div>
		{/if}
		{if !empty($fleet_info.rapidfire.to) || !empty($fleet_info.rapidfire.from)}
		<div class="ng-inf-bonus">
			{foreach $fleet_info.rapidfire.to as $rapidfireID => $shoots}<span class="is-up">{$LNG.in_rf_again} {$LNG.tech.$rapidfireID}: {$shoots|number}</span>{/foreach}
			{foreach $fleet_info.rapidfire.from as $rapidfireID => $shoots}<span class="is-down">{$LNG.in_rf_from} {$LNG.tech.$rapidfireID}: {$shoots|number}</span>{/foreach}
		</div>
		{/if}
	</div>
</header>
{include file="shared.load.tpl" load=$load}
{if !empty($fleet_info)}
{include file="shared.information.shipInfo.tpl"}
{/if}
{if !empty($gate_data)}
{include file="shared.information.gate.tpl"}
{/if}
{if !empty($missile_list)}
{include file="shared.information.missiles.tpl"}
{/if}
{if !empty($production_table.production)}
{include file="shared.information.levels.tpl" kind="production"}
{/if}
{if !empty($production_table.storage)}
{include file="shared.information.levels.tpl" kind="storage"}
{/if}
</div>
{/block}
