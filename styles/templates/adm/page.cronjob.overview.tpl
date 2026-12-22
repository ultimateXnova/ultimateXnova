{block name="content"}
<div class="adm-page">
<div class="pa-scroll"><table class="pa-table pa-log"><thead><tr><th>{$LNG.cronjob_name}</th><th>{$LNG.pa_c_times}</th><th>{$LNG.pa_c_next}</th><th>{$LNG.pa_c_last}</th><th></th></tr></thead><tbody>
{foreach $jobs as $job}<tr{if !$job.on} class="is-dim"{/if}>
	<td><details class="pa-more"><summary><b>{$job.name}</b></summary>{include file="part.cronform.tpl" job=$job times=$job.times}</details><small>{$job.class}</small></td>
	<td><code title="{foreach $job.times as $t}{$t.label} {/foreach}">{foreach $job.times as $t}{$t.value} {/foreach}</code></td>
	<td>{if $job.on}{$job.next}{if $job.late} <span class="pa-tag is-alert">{$LNG.pa_c_late}</span>{/if}{else}–{/if}{if $job.locked} <span class="pa-tag is-warn">{$LNG.pa_c_running}</span>{/if}</td>
	<td title="{$job.last}">{$job.ago}</td>
	<td class="is-end"><form method="post" action="admin.php?page=cronjob&amp;mode=change"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="id" value="{$job.id}">
		{if $job.locked}<button class="pa-mini" name="do" value="release" title="{$LNG.pa_c_release}" aria-label="{$LNG.pa_c_release}"><i class="bi bi-unlock" aria-hidden="true"></i></button>{/if}
		<button class="pa-mini{if $job.on} is-on{/if}" name="do" value="switch" title="{if $job.on}{$LNG.pa_c_off}{else}{$LNG.pa_c_on}{/if}" aria-label="{if $job.on}{$LNG.pa_c_off}{else}{$LNG.pa_c_on}{/if}"><i class="bi bi-power" aria-hidden="true"></i></button>
		<button class="pa-mini is-danger" name="do" value="delete" data-confirm="{$LNG.pa_sure}" title="{$LNG.pa_delete}" aria-label="{$LNG.pa_delete}"><i class="bi bi-trash3" aria-hidden="true"></i></button></form></td>
</tr>{/foreach}
</tbody></table></div>
<details class="adm-panel pa-more"><summary><b><i class="bi bi-plus-lg" aria-hidden="true"></i> {$LNG.cronjob_new}</b></summary>{include file="part.cronform.tpl" job=null times=$empty}</details>
</div>
{/block}
