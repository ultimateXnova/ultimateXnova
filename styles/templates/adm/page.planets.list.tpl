{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="planets"><input type="hidden" name="t" value="{$type}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_planet}" aria-label="{$LNG.pa_search_planet}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips">
		<a href="admin.php?page=planets&amp;t=planet{if $q}&amp;q={$q|escape:'url'}{/if}"{if $type == 'planet'} class="is-active"{/if}><i class="bi bi-globe" aria-hidden="true"></i> {$LNG.pa_planets}</a>
		<a href="admin.php?page=planets&amp;t=moon{if $q}&amp;q={$q|escape:'url'}{/if}"{if $type == 'moon'} class="is-active"{/if}><i class="bi bi-moon" aria-hidden="true"></i> {$LNG.pa_moons}</a>
	</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table"><thead>{include file="part.heads.tpl"}</thead><tbody>
	{foreach $rows as $row}<tr data-href="admin.php?page=planets&amp;mode=edit&amp;id={$row.id}">
		<td class="pa-main"><img src="./styles/theme/nextgen/planeten/s/{$row.image}.webp" alt="" loading="lazy" width="40" height="40"><div><a href="admin.php?page=planets&amp;mode=edit&amp;id={$row.id}">{$row.name}</a>{if $row.moon} <a class="pa-tag is-muted" href="admin.php?page=planets&amp;mode=edit&amp;id={$row.moon}" title="{$LNG.pa_moon}"><i class="bi bi-moon-fill" aria-hidden="true"></i></a>{/if}<small>#{$row.id}</small></div></td>
		<td class="is-num">[{$row.coords}]</td>
		<td>{if $row.owner_id}<a href="admin.php?page=players&amp;mode=view&amp;id={$row.owner_id}">{$row.owner}</a>{if $row.bot} <span class="pa-tag is-muted"><i class="bi bi-robot" aria-hidden="true"></i></span>{/if}{else}–{/if}</td>
		<td class="is-num">{$row.fields}</td>
		<td class="is-num"><span title="{$LNG.tech.901}"><i class="pa-res is-901"></i>{$row.metal}</span> <span title="{$LNG.tech.902}"><i class="pa-res is-902"></i>{$row.crystal}</span> <span title="{$LNG.tech.903}"><i class="pa-res is-903"></i>{$row.deuterium}</span></td>
		<td title="{$row.updated}">{$row.ago}</td></tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
