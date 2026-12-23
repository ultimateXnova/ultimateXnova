{block name="title" prepend}{$LNG.lm_statistics}{/block}
{block name="content"}
<div class="ng-stats">
	<form class="ng-stats-bar" name="stats" id="stats" method="post" action="game.php?page=statistics">
		<input type="hidden" name="who" value="{$who}">
		<div class="ng-seg" role="tablist">
			{foreach $Selectors.who as $wid => $wname}
			<button type="submit" role="tab" class="{if $wid == $who}is-active{/if}" onclick="this.form.who.value='{$wid}'"><i class="bi {if $wid == 1}bi-person{elseif $wid == 2}bi-people{elseif $wid == 3}bi-trophy{elseif $wid == 4}bi-award{else}bi-slash-circle{/if}" aria-hidden="true"></i>{$wname}</button>
			{/foreach}
		</div>
		{if $who < 3}
		<label class="ng-stats-sel"><span>{$LNG.st_per}</span>
			<select class="form-select" name="type" onchange="this.form.submit();">{html_options options=$Selectors.type selected=$type}</select>
		</label>
		<label class="ng-stats-sel"><span>{$LNG.st_in_the_positions}</span>
			<select class="form-select" name="range" onchange="this.form.submit();">{html_options options=$Selectors.range selected=$range}</select>
		</label>
		{/if}
		<span class="ng-stats-date"><i class="bi bi-clock-history" aria-hidden="true"></i>{$stat_date}</span>
	</form>

	{if $who == 1}
		{include file="shared.statistics.playerTable.tpl"}
	{elseif $who == 2}
		{include file="shared.statistics.allianceTable.tpl"}
	{elseif $who == 5}
		<table class="ng-stats-table">
			<thead><tr><th>{$LNG.bn_player}</th><th>{$LNG.bn_reason}</th><th>{$LNG.bn_from}</th><th>{$LNG.bn_until}</th><th>{$LNG.bn_by}</th></tr></thead>
			<tbody>
			{foreach $ban_list as $ban_row}
			<tr>
				<td><span class="ng-stats-name">{$ban_row.player}</span></td>
				<td>{$ban_row.theme}</td>
				<td class="ng-muted">{$ban_row.from}</td>
				<td class="ng-muted">{$ban_row.to}</td>
				<td><a class="ng-stats-ally" href="mailto:{$ban_row.mail}" title="{$ban_row.info}">{$ban_row.admin}</a></td>
			</tr>
			{foreachelse}
			<tr><td colspan="5" class="ng-muted">{$LNG.bn_no_players_banned}</td></tr>
			{/foreach}
			</tbody>
		</table>
		{if $max_page > 1}
		<nav class="ng-pager">{for $site=1 to $max_page}<a href="game.php?page=statistics&amp;who=5&amp;side={$site}"{if $site == $page_number} class="is-active"{/if}>{$site}</a>{/for}</nav>
		{/if}
	{elseif $who == 4}
		<table class="ng-stats-table">
			<thead><tr><th class="is-rank">{$LNG.tkb_platz}</th><th>{$LNG.tkb_owners}</th><th>{$LNG.tkb_datum}</th><th class="is-num">{$LNG.tkb_units}</th></tr></thead>
			<tbody>
			{foreach $top_kb_list as $row}
			<tr class="{if $row@iteration <= 3}is-top is-top{$row@iteration}{/if}">
				<td class="is-rank"><span class="ng-rank">{$row@iteration}</span></td>
				<td><a class="ng-hof" href="report.php?page=report&amp;mode=battlehall&amp;id={$row.rid}" target="_blank">
					<span class="{if $row.result == 'a'}is-win{elseif $row.result == 'r'}is-lose{/if}">{$row.attacker}</span>
					<i class="bi bi-lightning-charge-fill" aria-hidden="true"></i>
					<span class="{if $row.result == 'r'}is-win{elseif $row.result == 'a'}is-lose{/if}">{$row.defender}</span>
				</a></td>
				<td class="ng-muted">{$row.date}</td>
				<td class="is-num">{$row.units|number}</td>
			</tr>
			{foreachelse}
			<tr><td colspan="4" class="ng-muted">–</td></tr>
			{/foreach}
			</tbody>
		</table>
		<p class="ng-hof-legend"><span class="is-win">{$LNG.tkb_gewinner}</span><span class="is-lose">{$LNG.tkb_verlierer}</span></p>
	{else}
		{foreach $rec_groups as $cat => $grp}
		<h3 class="ng-rec-head">{$grp.name}</h3>
		<div class="ng-rec-grid">
			{foreach $grp.items as $elementID => $rows}
			<div class="ng-rec{if empty($rows)} is-empty{/if}">
				<img src="{$dpath}{$elementID|ngimg}" alt="" loading="lazy" onclick="return Dialog.info({$elementID})">
				<div class="ng-rec-body">
					<a href="#" class="ng-rec-name" onclick="return Dialog.info({$elementID})">{$LNG.tech.{$elementID}}</a>
					{if !empty($rows)}
					<span class="ng-rec-who">{foreach $rows as $user}<a href="#" onclick="return Dialog.Playercard({$user.user_id});"{if $user.user_id == $CUser_id} class="is-me"{/if}>{$user.username}</a>{if !$user@last}, {/if}{/foreach}</span>
					{else}<span class="ng-rec-who">–</span>{/if}
				</div>
				{if !empty($rows)}<b class="ng-rec-lvl">{$rows[0].level|number}</b>{/if}
			</div>
			{/foreach}
		</div>
		{/foreach}
	{/if}
</div>
{/block}
