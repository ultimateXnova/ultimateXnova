{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<section class="ng-ally-card">
	<h2><i class="bi bi-diagram-3" aria-hidden="true"></i>{$LNG.al_configura_ranks}</h2>
	<form action="game.php?page=alliance&amp;mode=admin&amp;action=permissionsSend" method="post">
	<input type="hidden" value="1" name="send">
	{if $rankList}
	<div class="ng-aa-scroll">
	<table class="ng-aa-table ng-aa-ranks">
		<thead><tr>
			<th>{$LNG.al_rank_name}</th>
			{foreach $availableRanks as $rankName}<th class="is-icon"><i class="bi {$rankIcons[$rankName]}" title="{$rankDesc[$rankName]}" aria-label="{$rankDesc[$rankName]}"></i></th>{/foreach}
			<th class="is-icon"><span class="visually-hidden">{$LNG.al_dlte}</span></th>
		</tr></thead>
		<tbody>
		{foreach $rankList as $rowId => $rankRow}
		<tr>
			<td><input type="text" name="rank[{$rowId}][rank_name]" value="{$rankRow.rank_name}" maxlength="32" aria-label="{$LNG.al_rank_name}" required></td>
			{foreach $availableRanks as $rankId => $rankName}
			<td class="is-icon"><input type="checkbox" name="rank[{$rowId}][{$rankId}]" value="1" aria-label="{$rankRow.rank_name}: {$rankDesc[$rankName]}"{if $rankRow[$rankName]} checked{/if}{if !$ownRights[$rankName]} disabled{/if}></td>
			{/foreach}
			<td class="is-icon"><a class="ng-aa-icon is-danger" href="game.php?page=alliance&amp;mode=admin&amp;action=permissionsSend&amp;deleteRank={$rowId}" onclick="return confirm('{$LNG.al_dlte|escape:'javascript'}: {$rankRow.rank_name|escape:'javascript'}?');" title="{$LNG.al_dlte}" aria-label="{$LNG.al_dlte}"><i class="bi bi-trash3" aria-hidden="true"></i></a></td>
		</tr>
		{/foreach}
		</tbody>
	</table>
	</div>
	<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-check2" aria-hidden="true"></i>{$LNG.al_save}</button></div>
	{else}
	<p class="ng-aa-empty">{$LNG.al_no_ranks_defined}</p>
	{/if}
	</form>
</section>

<section class="ng-ally-card">
	<h2><i class="bi bi-plus-circle" aria-hidden="true"></i>{$LNG.al_create_new_rank}</h2>
	<form action="game.php?page=alliance&amp;mode=admin&amp;action=permissionsSend" method="post">
		<div class="ng-aa-grid"><label class="is-wide"><span>{$LNG.al_rank_name}</span><input type="text" name="newrank[rankName]" maxlength="32" required></label></div>
		<div class="ng-aa-rights">
			{foreach $availableRanks as $rankId => $rankName}
			<label><input type="checkbox" name="newrank[{$rankId}]" value="1"><i class="bi {$rankIcons[$rankName]}" aria-hidden="true"></i><span>{$rankDesc[$rankName]}</span></label>
			{/foreach}
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i>{$LNG.al_create}</button></div>
	</form>
</section>

<section class="ng-ally-card">
	<h2><i class="bi bi-info-circle" aria-hidden="true"></i>{$LNG.gl_legend}</h2>
	<ul class="ng-aa-legend">
		{foreach $availableRanks as $rankName}<li><i class="bi {$rankIcons[$rankName]}" aria-hidden="true"></i>{$rankDesc[$rankName]}</li>{/foreach}
	</ul>
</section>
</div>
{/block}
