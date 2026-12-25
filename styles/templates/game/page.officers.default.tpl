{block name="title" prepend}{$LNG.lm_officers}{/block}
{block name="content"}
{if !empty($darkmatter_list)}
<section class="ng-panel">
	<h2 class="ng-panel-title"><img class="ng-panel-ico" src="{$dpath}img/res/darkmatter.webp" alt="">{$of_dm_trade}</h2>
	<div class="ng-offer-grid">
	{foreach $darkmatter_list as $ID => $Element}
		<article class="ng-offer{if $Element.time_left > 0} is-active{/if}">
			<a class="ng-offer-img" href="#" onclick="return Dialog.info({$ID});"><img src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}"></a>
			<div class="ng-offer-body">
				<a class="ng-offer-name" href="#" onclick="return Dialog.info({$ID});">{$LNG.tech.{$ID}}</a>
				<ul class="ng-offer-bonus">{foreach $Element.element_bonus as $BonusName => $Bonus}<li>{if $Bonus[0] < 0}-{else}+{/if}{if $Bonus[1] == 0}{abs($Bonus[0] * 100)}%{else}{$Bonus[0]}{/if} {$LNG.bonus.$BonusName}</li>{/foreach}</ul>
				<div class="ng-offer-meta">
					{foreach $Element.cost_resources as $RessID => $RessAmount}<span class="ng-cost{if $Element.cost_overflow[$RessID] != 0} is-short{/if}"><img src="{$dpath}img/res/darkmatter.webp" alt="">{$RessAmount|number}</span>{/foreach}
					<span class="ng-dur"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$Element.time|time}</span>
				</div>
			</div>
			<div class="ng-offer-act">
				{if $Element.time_left > 0}<span class="ng-offer-left"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i><span id="time_{$ID}">-</span></span>{/if}
				{if $Element.buyable}
				<form action="game.php?page=officers" method="post" class="build_form"><input type="hidden" name="id" value="{$ID}"><button type="submit" class="ng-btn ng-btn-primary build_submit">{$LNG.of_recruit}</button></form>
				{else}<button type="button" class="ng-btn" disabled>{$LNG.of_recruit}</button>{/if}
			</div>
		</article>
	{/foreach}
	</div>
</section>
{/if}
{if $officer_list}
<section class="ng-panel">
	<h2 class="ng-panel-title"><i class="bi bi-person-badge" aria-hidden="true"></i>{$LNG.of_offi}</h2>
	<div class="ng-offer-grid">
	{foreach $officer_list as $ID => $Element}
		<article class="ng-offer{if $Element.level > 0} is-active{/if}">
			<a class="ng-offer-img" href="#" onclick="return Dialog.info({$ID})"><img src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}"></a>
			<div class="ng-offer-body">
				<a class="ng-offer-name" href="#" onclick="return Dialog.info({$ID})">{$LNG.tech.{$ID}}</a>
				<div class="ng-offer-level"><span style="width:{if $Element.max_level > 0}{min(100, $Element.level / $Element.max_level * 100)}{else}0{/if}%"></span><small>{$LNG.of_lvl} {$Element.level}/{$Element.max_level}</small></div>
				<ul class="ng-offer-bonus">{foreach $Element.element_bonus as $BonusName => $Bonus}<li>{if $Bonus[0] < 0}-{else}+{/if}{if $Bonus[1] == 0}{abs($Bonus[0] * 100)}%{else}{floatval($Bonus[0])}{/if} {$LNG.bonus.$BonusName}</li>{/foreach}</ul>
				<div class="ng-offer-meta">
					{foreach $Element.cost_resources as $RessID => $RessAmount}<span class="ng-cost{if $Element.cost_overflow[$RessID] != 0} is-short{/if}"><img src="{$dpath}img/res/darkmatter.webp" alt="">{$RessAmount|number}</span>{/foreach}
				</div>
			</div>
			<div class="ng-offer-act">
				{if $Element.max_level <= $Element.level}<span class="ng-badge-max">{$LNG.bd_maxlevel}</span>
				{elseif $Element.buyable}
				<form action="game.php?page=officers" method="post" class="build_form"><input type="hidden" name="id" value="{$ID}"><button type="submit" class="ng-btn ng-btn-primary build_submit">{$LNG.of_recruit}</button></form>
				{else}<button type="button" class="ng-btn" disabled>{$LNG.of_recruit}</button>{/if}
			</div>
		</article>
	{/foreach}
	</div>
</section>
{/if}
<script src="scripts/game/officers.js?v={$REV}"></script>
{/block}
