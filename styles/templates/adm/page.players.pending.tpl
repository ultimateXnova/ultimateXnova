{block name="content"}
<div class="adm-page">
{if $rows}<div class="pa-scroll"><table class="pa-table"><thead><tr><th>{$LNG.pa_player}</th><th>{$LNG.pa_joined}</th><th>IP</th><th>{$LNG.pa_lang}</th><th></th></tr></thead><tbody>
{foreach $rows as $r}<tr><td>{$r.name}<small>{$r.email}</small></td><td title="{$r.date}">{$r.ago}</td><td><a class="pa-ip" href="admin.php?page=players&amp;f=all&amp;q={$r.ip|escape:'url'}">{$r.ip}</a></td><td>{$r.lang}</td>
	<td class="is-end">{if $may_edit}<form method="post" action="admin.php?page=players&amp;mode=dropPending&amp;id={$r.id}" data-confirm="{$LNG.pa_sure}"><input type="hidden" name="token" value="{$adm_token}"><button class="pa-mini is-danger" type="submit" title="{$LNG.button_delete}" aria-label="{$LNG.button_delete}"><i class="bi bi-trash3" aria-hidden="true"></i></button></form>{/if}</td></tr>{/foreach}
</tbody></table></div>{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
{/block}
