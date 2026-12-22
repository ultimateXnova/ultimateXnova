{block name="content"}
<div class="adm-page">
<div class="adm-panel"><h3><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.pa_staff_add}</h3>
	<form class="pa-inline" method="post" action="admin.php?page=staff&amp;mode=add"><input type="hidden" name="token" value="{$adm_token}">
		<input class="form-control" name="player" placeholder="{$LNG.pa_name_or_id}" aria-label="{$LNG.pa_player}" required>
		{if $unis|count > 1}<select class="form-control" name="uni" aria-label="{$LNG.log_universe}">{html_options options=$unis selected=$uni_now}</select>{/if}
		<select class="form-control" name="level" aria-label="{$LNG.pa_rank}">{html_options options=$ranks selected=1}</select>
		<button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg" aria-hidden="true"></i> {$LNG.pa_add}</button></form>
</div>
<div class="pa-scroll"><table class="pa-table"><thead><tr><th>{$LNG.pa_name}</th><th>{$LNG.pa_rank}</th><th>{$LNG.pa_rights}</th><th>{$LNG.log_universe}</th><th>{$LNG.pa_seen}</th></tr></thead><tbody>
{foreach $staff as $s}<tr data-href="admin.php?page=staff&amp;mode=view&amp;id={$s.id}">
	<td><a href="admin.php?page=staff&amp;mode=view&amp;id={$s.id}">{$s.name}</a><small>#{$s.id}</small></td>
	<td><span class="pa-tag {if $s.level == 3}is-alert{elseif $s.level == 2}is-warn{else}is-info{/if}"><i class="bi {if $s.level == 3}bi-shield-fill{else}bi-shield{/if}" aria-hidden="true"></i> {$s.rank}</span>{if $s.fixed} <i class="bi bi-lock-fill" title="{$LNG.pa_err_fixed}" aria-hidden="true"></i>{/if}</td>
	<td>{$s.rights}</td><td>{$s.uni}</td><td>{$s.ago}</td></tr>{/foreach}
</tbody></table></div>
</div>
{/block}
