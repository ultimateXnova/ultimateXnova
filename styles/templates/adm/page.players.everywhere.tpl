{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="players">
	<input type="hidden" name="mode" value="everywhere">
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
		<tr>
			<td class="pa-main"><img src="./styles/theme/nextgen/planeten/s/{$row.image}.webp" alt="" loading="lazy" width="40" height="40">
				<div><a href="admin.php?uni={$row.uni}&amp;page=players&amp;mode=view&amp;id={$row.id}">{$row.name}</a> {include file="part.badges.tpl" badges=$row.badges}
				<small>{$row.email}</small></div></td>
			{foreach $row.in as $players}<td class="pa-where">{foreach $players as $p}<a href="admin.php?uni={$p.uni}&amp;page=players&amp;mode=view&amp;id={$p.id}" title="{$p.name} · {$p.online}"><i class="pa-dot {$p.state}" aria-hidden="true"></i>{$p.ago}<small>{$p.points}{if $p.rank} · #{$p.rank}{/if}</small></a>{foreachelse}<span class="pa-nowhere" aria-hidden="true">–</span>{/foreach}</td>{/foreach}
			<td title="{$row.online}"><i class="pa-dot {$row.state}" aria-hidden="true"></i>{$row.ago}</td>
			<td class="pa-date">{$row.joined}</td>
		</tr>
		{/foreach}
		</tbody>
	</table></div>
	<div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_nobody}</p>{/if}
</div>
</div>
{/block}
