{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="fleets"><input type="hidden" name="m" value="{$mission}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_fleet}" aria-label="{$LNG.pa_search_fleet}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips"><a href="admin.php?page=fleets{if $q}&amp;q={$q|escape:'url'}{/if}"{if !$mission} class="is-active"{/if}>{$LNG.pa_all} <b>{$all}</b></a>
	{foreach $chips as $c}<a href="admin.php?page=fleets&amp;m={$c.id}{if $q}&amp;q={$q|escape:'url'}{/if}"{if $mission == $c.id} class="is-active"{/if}>{$c.label} <b>{$c.count}</b></a>{/foreach}</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table"><thead>{include file="part.heads.tpl"}</thead><tbody>
	{foreach $rows as $f}<tr>
		<td><b>{$f.mission}</b>{if $f.hostile} <i class="bi bi-crosshair pa-hot" aria-hidden="true"></i>{/if}<small>#{$f.id}{if $f.acs} · {$f.acs}{/if}</small>{if $f.locked}<span class="pa-tag is-warn"><i class="bi bi-lock-fill" aria-hidden="true"></i> {$LNG.pa_locked}</span>{/if}{if $f.broken}<span class="pa-tag is-alert">{$LNG.pa_fl_broken}</span>{/if}</td>
		<td><a href="admin.php?page=players&amp;mode=view&amp;id={$f.owner_id}">{$f.owner}</a>{if $f.target && $f.target_id != $f.owner_id}<small>→ <a href="admin.php?page=players&amp;mode=view&amp;id={$f.target_id}">{$f.target}</a></small>{/if}</td>
		<td><span class="pa-way"><span>{if $f.from.id}<a href="admin.php?page=planets&amp;mode=edit&amp;id={$f.from.id}">{$f.from.name}</a>{/if}<small>{if $f.from.type == 3}<i class="bi bi-moon-fill" aria-hidden="true"></i> {/if}[{$f.from.coords}]</small></span><i class="bi {$f.icon}" title="{$f.state}" aria-label="{$f.state}"></i><span>{if $f.to.id}<a href="admin.php?page=planets&amp;mode=edit&amp;id={$f.to.id}">{$f.to.name}</a>{/if}<small>{if $f.to.type == 3}<i class="bi bi-moon-fill" aria-hidden="true"></i> {elseif $f.to.type == 2}<i class="bi bi-recycle" aria-hidden="true"></i> {/if}[{$f.to.coords}]</small></span></span></td>
		<td><details class="pa-more"><summary>{$f.amount}{foreach $f.cargo as $r} <i class="pa-res is-{$r.id}" title="{$r.name}"></i>{/foreach}</summary><ul>{foreach $f.ships as $s}<li>{$s.name}<b>{$s.count}</b></li>{/foreach}{foreach $f.cargo as $r}<li><span><i class="pa-res is-{$r.id}"></i>{$r.name}</span><b>{$r.count}</b></li>{/foreach}</ul></details></td>
		<td title="{$f.time}">{if $f.left}{$f.left}{else}{$f.time}{/if}<small>{$f.state}</small></td>
		<td class="is-end"><form method="post" action="admin.php?page=fleets&amp;mode=lock"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="id" value="{$f.id}"><input type="hidden" name="lock" value="{if $f.locked}0{else}1{/if}"><button class="pa-mini{if $f.locked} is-on{/if}" type="submit" title="{if $f.locked}{$LNG.pa_unlock}{else}{$LNG.pa_lock}{/if}" aria-label="{if $f.locked}{$LNG.pa_unlock}{else}{$LNG.pa_lock}{/if}"><i class="bi {if $f.locked}bi-unlock{else}bi-lock{/if}" aria-hidden="true"></i></button></form></td>
	</tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
