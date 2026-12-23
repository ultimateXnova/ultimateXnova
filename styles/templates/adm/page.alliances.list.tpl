{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="alliances">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_alliance}" aria-label="{$LNG.pa_search_alliance}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table"><thead>{include file="part.heads.tpl"}</thead><tbody>
	{foreach $rows as $row}<tr data-href="admin.php?page=alliances&amp;mode=view&amp;id={$row.id}">
		<td><a href="admin.php?page=alliances&amp;mode=view&amp;id={$row.id}">[{$row.tag}] {$row.name}</a><small>#{$row.id}</small></td>
		<td class="is-num">{$row.points}<small>{if $row.rank}#{$row.rank}{/if}</small></td>
		<td class="is-num">{$row.members}</td>
		<td>{if $row.owner}<a href="admin.php?page=players&amp;mode=view&amp;id={$row.owner_id}">{$row.owner}</a>{else}<span class="pa-tag is-alert">{$LNG.pa_no_leader}</span>{/if}</td>
		<td class="pa-date">{$row.founded}</td></tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
