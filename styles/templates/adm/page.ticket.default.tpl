{block name="content"}
<div class="adm-page">
<form class="pa-bar" action="admin.php" method="get" role="search" data-finder="pa-results">
	<input type="hidden" name="page" value="support"><input type="hidden" name="f" value="{$filter}">
	<label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="q" value="{$q}" placeholder="{$LNG.pa_search_ticket}" aria-label="{$LNG.pa_search_ticket}" autocomplete="off"></label>
</form>
<div id="pa-results" class="pa-results" aria-live="polite">
	<nav class="pa-chips">{foreach $chips as $c}<a href="admin.php?page=support&amp;f={$c.key}{if $q}&amp;q={$q|escape:'url'}{/if}" data-value="{$c.key}"{if $filter == $c.key} class="is-active"{/if}>{$c.label} <b>{$c.count}</b></a>{/foreach}</nav>
	<div class="pa-count">{$total}{include file="part.pager.tpl"}</div>
	{if $rows}<div class="pa-scroll"><table class="pa-table"><thead><tr><th>{$LNG.ti_subject}</th><th>{$LNG.pa_player}</th><th>{$LNG.ti_status}</th><th>{$LNG.ti_answers}</th><th>{$LNG.pa_last_answer}</th></tr></thead><tbody>
	{foreach $rows as $r}<tr data-href="admin.php?page=support&amp;mode=view&amp;id={$r.id}">
		<td><a href="admin.php?page=support&amp;mode=view&amp;id={$r.id}">{$r.subject}</a><small>#{$r.id}{if $r.category} · {$r.category}{/if}</small></td>
		<td>{$r.player}</td><td><span class="pa-tag {$r.class}">{$r.state}</span></td><td class="is-num">{$r.answers}</td><td title="{$r.last}">{$r.ago}</td>
	</tr>{/foreach}
	</tbody></table></div><div class="pa-count is-foot">{include file="part.pager.tpl"}</div>
	{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
</div>
{/block}
