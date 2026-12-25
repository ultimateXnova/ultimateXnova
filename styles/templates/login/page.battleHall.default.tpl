{block name="title" prepend}{$LNG.siteTitleBattleHall}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large ng-list-box">
		<h1 class="login-heading">{$LNG.siteTitleBattleHall}</h1>
		{if $isMultiUniverse}
		<select class="ng-input ng-list-uni" aria-label="{$LNG.universe}" onchange="location.href='index.php?page=battleHall&amp;uni=' + this.value;">{html_options options=$universe_select selected=$UNI}</select>
		{/if}
		{if !empty($hall_list)}
		<div class="ng-list-scroll"><table class="ng-list">
			<thead><tr><th>{$LNG.tkb_platz}</th><th>{$LNG.tkb_owners}</th><th>{$LNG.tkb_datum}</th><th class="is-num">{$LNG.tkb_units}</th></tr></thead>
			<tbody>
			{foreach $hall_list as $c_hall}
				<tr><td data-l="{$LNG.tkb_platz}">{$c_hall@iteration}</td><td data-l="{$LNG.tkb_owners}"><a href="report.php?page=report&amp;id={$c_hall.rid}"><span class="{if $c_hall.result == 'a'}is-won{elseif $c_hall.result == 'r'}is-lost{/if}">{$c_hall.attacker}</span> <i>vs.</i> <span class="{if $c_hall.result == 'r'}is-won{elseif $c_hall.result == 'a'}is-lost{/if}">{$c_hall.defender}</span></a></td><td data-l="{$LNG.tkb_datum}">{$c_hall.time}</td><td data-l="{$LNG.tkb_units}" class="is-num">{$c_hall.units|number}</td></tr>
			{/foreach}
			</tbody>
		</table></div>
		{else}
		<p class="ng-list-none"><i class="bi bi-trophy" aria-hidden="true"></i>{$LNG.bh_no_battles}</p>
		{/if}
	</section>
</div>
{/block}
