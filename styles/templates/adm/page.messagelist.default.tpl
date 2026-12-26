{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="messagelist"><input type="hidden" name="type" value="{$type}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_message}" aria-label="{$LNG.pa_search_message}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips">{foreach $chips as $c}<a href="admin.php?page=messagelist&amp;type={$c.id}{if $q}&amp;q={$q|escape:'url'}{/if}" data-value="{$c.id}"{if $type == $c.id} class="is-active"{/if}>{$c.label} <b>{$c.count}</b></a>{/foreach}</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table pa-log"><thead><tr><th>{$LNG.pa_subject}</th><th>{$LNG.pa_sender}</th><th>{$LNG.pa_recipient}</th><th>{$LNG.log_time}</th></tr></thead><tbody>
	{foreach $rows as $r}<tr>
		<td><details class="pa-more"><summary>{$r.subject}</summary><p class="pa-plain">{$r.text}</p></details><small>{$r.type}{if $r.deleted} · {$LNG.ml_deleted}{/if}</small></td>
		<td>{if $r.from_id && $may_players}<a href="admin.php?page=players&amp;mode=view&amp;id={$r.from_id}">{$r.from}</a>{else}{$r.from}{/if}</td>
		<td>{if $may_players}<a href="admin.php?page=players&amp;mode=view&amp;id={$r.to_id}">{$r.to}</a>{else}{$r.to}{/if}</td>
		<td title="{$r.time}">{$r.ago}<small>{$r.time}</small></td>
	</tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
