{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="log"><input type="hidden" name="a" value="{$area}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_log}" aria-label="{$LNG.pa_search_log}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips"><a href="admin.php?page=log{if $q}&amp;q={$q|escape:'url'}{/if}"{if !$area} class="is-active"{/if}>{$LNG.pa_all} <b>{$all}</b></a>
	{foreach $chips as $c}<a href="admin.php?page=log&amp;a={$c.id}{if $q}&amp;q={$q|escape:'url'}{/if}"{if $area == $c.id} class="is-active"{/if}><i class="bi {$c.icon}" aria-hidden="true"></i> {$c.label} <b>{$c.count}</b></a>{/foreach}</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table pa-log"><thead><tr><th>{$LNG.log_time}</th><th>{$LNG.pa_staff_member}</th><th>{$LNG.pa_target}</th><th>{$LNG.pa_changes}</th></tr></thead><tbody>
	{foreach $rows as $r}<tr>
		<td title="{$r.time}">{$r.ago}<small>{$r.time}</small></td>
		<td><a href="admin.php?page=players&amp;mode=view&amp;id={$r.admin_id}">{$r.admin}</a></td>
		<td>{if $r.url}<a href="{$r.url|escape}">{$r.target}</a>{else}<b>{$r.target}</b>{/if}<small><i class="bi {$r.icon}" aria-hidden="true"></i> {$r.area}{if $many_unis} · {$r.uni}{/if}</small></td>
		<td>{if $r.changes}{if $r.changes|count > 3}<details class="pa-more"><summary>{$r.changes.0.0}, {$r.changes.1.0}, {$r.changes.2.0} +{$r.changes|count - 3}</summary>{/if}<ul class="pa-diff">{foreach $r.changes as $c}<li><span>{$c.0}</span><del>{$c.1|default:'–'}</del><i class="bi bi-arrow-right" aria-hidden="true"></i><ins>{$c.2|default:'–'}</ins></li>{/foreach}</ul>{if $r.changes|count > 3}</details>{/if}{else}–{/if}</td>
	</tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
