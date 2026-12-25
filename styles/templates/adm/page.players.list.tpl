{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="players">
	<input type="hidden" name="f" value="{$filter}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search}" aria-label="{$LNG.pa_search}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips">
	{foreach $chips as $chip}<a href="{$chip.1|escape}{if $q}&amp;q={$q|escape:'url'}{/if}" class="{if $chip.3}is-active{/if}" data-value="{$chip.4}">{$chip.0} <b>{$chip.2}</b></a>{/foreach}
	</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}
	<div class="pa-scroll"><table class="pa-table">
		<thead>{include file="part.heads.tpl"}</thead>
		<tbody>
		{foreach $rows as $row}
		<tr data-href="admin.php?page=players&amp;mode=view&amp;id={$row.id}">
			<td class="pa-main"><img src="./styles/theme/nextgen/planeten/s/{$row.image}.webp" alt="" loading="lazy" width="40" height="40">
				<div><a href="admin.php?page=players&amp;mode=view&amp;id={$row.id}"><i class="pa-dot {$row.state}" aria-hidden="true"></i>{$row.name}</a>{if $row.ally} <a class="pa-ally" href="admin.php?page=alliances&amp;mode=view&amp;id={$row.ally_id}">[{$row.ally}]</a>{/if} {include file="part.badges.tpl" badges=$row.badges}
				<small>{if !empty($tags[$row.id])}{$tags[$row.id]} · {/if}#{$row.id} · {$row.email}{if $row.reason} · {$row.reason}{/if}</small></div></td>
			<td class="is-num">{$row.points}<small>{if $row.rank}#{$row.rank}{/if}</small></td>
			<td class="is-num">{$row.planets}<small>{$row.coords}</small></td>
			<td class="is-num">{$row.dm}</td>
			<td title="{$row.online}">{$row.ago}</td>
			<td class="pa-date">{$row.joined}</td>
			<td>{if $row.ip}<a class="pa-ip" href="admin.php?page=players&amp;f=all&amp;q={$row.ip|escape:'url'}">{$row.ip}</a>{/if}</td>
		</tr>
		{/foreach}
		</tbody>
	</table></div>
	<div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_nobody}</p>{/if}
</div>
</div>
{/block}
