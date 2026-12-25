<table class="ng-stats-table is-cards">
	<thead><tr>
		<th class="is-rank">{$LNG.st_position}</th>
		<th>{$LNG.st_player}</th>
		{if $player_tags.tags}<th class="is-tag">{$player_tags.label}</th>{/if}
		<th>{$LNG.st_alliance}</th>
		<th class="is-num">{$LNG.st_points}</th>
		<th class="is-act"></th>
	</tr></thead>
	<tbody>
	{foreach name=RangeList item=RangeInfo from=$RangeList}
	{$pos = $RangeInfo@iteration + $range - 1}
	<tr class="{if $RangeInfo.id == $CUser_id}is-me{/if}{if $pos <= 3} is-top is-top{$pos}{/if}">
		<td class="is-rank">
			<span class="ng-rank">{$pos}</span>
			{if $RangeInfo.ranking > 0}<span class="ng-move is-up" title="+{$RangeInfo.ranking}"><i class="bi bi-caret-up-fill"></i>{$RangeInfo.ranking}</span>
			{elseif $RangeInfo.ranking < 0}<span class="ng-move is-down" title="{$RangeInfo.ranking}"><i class="bi bi-caret-down-fill"></i>{0 - $RangeInfo.ranking}</span>
			{else}<span class="ng-move"><i class="bi bi-dash"></i></span>{/if}
		</td>
		<td class="is-name">
			<a class="ng-stats-name{if $RangeInfo.id != $CUser_id && !empty($RangeInfo.class)}{foreach $RangeInfo.class as $class} galaxy-short-{$class}{break}{/foreach}{/if}" href="#" onclick="return Dialog.Playercard({$RangeInfo.id}, '{$RangeInfo.name|escape:'javascript'}');">{$RangeInfo.name}</a>
			{if !empty($RangeInfo.level)}<span class="ng-stats-lvl" title="{$LNG.st_level} {$RangeInfo.level}"><small>{$LNG.st_level_short}</small>{$RangeInfo.level}</span>{/if}
			{if $RangeInfo.is_leader}<i class="bi bi-star-fill ng-stats-leader" data-bs-toggle="tooltip" title="{$RangeInfo.ally_owner_range|default:$LNG.st_alliance|escape} – {$RangeInfo.allyname|escape}"></i>{/if}
			{if $RangeInfo.id != $CUser_id && !empty($RangeInfo.class)}{foreach $RangeInfo.class as $class}<span class="ng-pill galaxy-short-{$class}">{$ShortStatus.$class}</span>{break}{/foreach}{/if}
		</td>
		{if $player_tags.tags}<td class="is-tag">{$player_tags.tags[$RangeInfo.id]|default:'<span class="ng-muted">–</span>'}</td>{/if}
		<td class="is-ally">{if $RangeInfo.allyid != 0}<a class="ng-stats-ally{if $RangeInfo.allyid == $CUser_ally} is-mine{/if}" href="game.php?page=alliance&amp;mode=info&amp;id={$RangeInfo.allyid}">{$RangeInfo.allyname}</a>{else}<span class="ng-muted">–</span>{/if}</td>
		<td class="is-num">{$RangeInfo.points}</td>
		<td class="is-act">{if $RangeInfo.id != $CUser_id}<button type="button" class="ng-icon-btn" onclick="return Dialog.PM({$RangeInfo.id});" data-bs-toggle="tooltip" title="{$LNG.st_write_message}" aria-label="{$LNG.st_write_message}"><i class="bi bi-envelope"></i></button>{/if}</td>
	</tr>
	{/foreach}
	</tbody>
</table>
