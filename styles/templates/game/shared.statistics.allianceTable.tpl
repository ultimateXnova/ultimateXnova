<table class="ng-stats-table">
	<thead><tr>
		<th class="is-rank">{$LNG.st_position}</th>
		<th>{$LNG.st_alliance}</th>
		<th class="is-num">{$LNG.st_members}</th>
		<th class="is-num">{$LNG.st_points}</th>
		<th class="is-num">{$LNG.st_per_member}</th>
	</tr></thead>
	<tbody>
	{foreach name=RangeList item=RangeInfo from=$RangeList}
	<tr class="{if $RangeInfo.id == $CUser_ally}is-me{/if}{if $RangeInfo.rank <= 3} is-top is-top{$RangeInfo.rank}{/if}">
		<td class="is-rank">
			<span class="ng-rank">{$RangeInfo.rank}</span>
			{if $RangeInfo.ranking > 0}<span class="ng-move is-up"><i class="bi bi-caret-up-fill"></i>{$RangeInfo.ranking}</span>
			{elseif $RangeInfo.ranking < 0}<span class="ng-move is-down"><i class="bi bi-caret-down-fill"></i>{0 - $RangeInfo.ranking}</span>
			{else}<span class="ng-move"><i class="bi bi-dash"></i></span>{/if}
		</td>
		<td><a class="ng-stats-name" href="game.php?page=alliance&amp;mode=info&amp;id={$RangeInfo.id}">{if !empty($RangeInfo.emblem)}<span class="ng-stats-emblem">{$RangeInfo.emblem nofilter}</span>{/if}{$RangeInfo.name}</a></td>
		<td class="is-num">{$RangeInfo.members}</td>
		<td class="is-num">{$RangeInfo.points}</td>
		<td class="is-num ng-muted">{$RangeInfo.mppoints}</td>
	</tr>
	{/foreach}
	</tbody>
</table>
