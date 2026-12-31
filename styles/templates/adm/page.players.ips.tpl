{block name="content"}
<div class="adm-page">
{if $may_ban}<section class="adm-panel">
	<h3><i class="bi bi-shield-x" aria-hidden="true"></i> {$LNG.ipb_add}</h3>
	<form class="adm-form" method="post" action="admin.php?page=players&amp;mode=banIp"><input type="hidden" name="token" value="{$adm_token}">
		<label>{$LNG.ipb_address}<input class="form-control" name="ip" value="{$ip}" maxlength="50" placeholder="203.0.113.7" autocomplete="off" required></label>
		<label>{$LNG.pa_duration}<select class="form-control" name="hours">{html_options options=$durations selected=168}</select></label>
		<label>{$LNG.pa_reason}<input class="form-control" name="reason" maxlength="200"></label>
		<div class="adm-form-actions"><button class="btn is-danger" type="submit"><i class="bi bi-shield-x" aria-hidden="true"></i> {$LNG.pa_ban}</button></div>
	</form>
</section>{/if}
{if $rows}<div class="pa-scroll"><table class="pa-table"><thead><tr><th>{$LNG.ipb_address}</th><th>{$LNG.pa_until}</th><th>{$LNG.pa_reason}</th><th></th></tr></thead><tbody>
{foreach $rows as $r}<tr><td>{$r.network}<small>{$r.by}, {$r.since}</small></td><td>{$r.until}</td><td>{$r.reason}</td>
	<td class="is-end">{if $may_ban}<form method="post" action="admin.php?page=players&amp;mode=unbanIp"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="network" value="{$r.network}"><button class="btn" type="submit"><i class="bi bi-unlock" aria-hidden="true"></i> {$LNG.pa_unban}</button></form>{/if}</td></tr>{/foreach}
</tbody></table></div>{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
{/block}
