{block name="title" prepend}{$LNG.lm_help}{/block}
{block name="content"}
{if $show_faq}
<section class="ng-panel">
	<h2 class="ng-panel-title"><i class="bi bi-question-circle" aria-hidden="true"></i>{$LNG.lm_faq}
		<a class="ng-btn ng-panel-act" href="game.php?page=wiki"><i class="bi bi-book" aria-hidden="true"></i>{$LNG.wiki}</a></h2>
	{include file="faq.list.tpl"}
</section>
{/if}
<section class="ng-panel">
	<h2 class="ng-panel-title"><i class="bi bi-life-preserver" aria-hidden="true"></i>{$LNG.ti_header}
		<a class="ng-btn ng-btn-primary ng-panel-act" href="game.php?page=ticket&amp;mode=create"><i class="bi bi-plus-lg" aria-hidden="true"></i>{$LNG.ti_new}</a>
	</h2>
	{if !empty($ticket_list)}
	<table class="ng-stats-table">
		<thead><tr><th>{$LNG.ti_id}</th><th>{$LNG.ti_subject}</th><th class="is-num">{$LNG.ti_answers}</th><th>{$LNG.ti_date}</th><th>{$LNG.ti_status}</th></tr></thead>
		<tbody>
		{foreach $ticket_list as $ticket_id => $ticket_info}
		<tr>
			<td><a class="ng-stats-name" href="game.php?page=ticket&amp;mode=view&amp;id={$ticket_id}">#{$ticket_id}</a></td>
			<td><a class="ng-stats-name" href="game.php?page=ticket&amp;mode=view&amp;id={$ticket_id}">{$ticket_info.subject}</a></td>
			<td class="is-num">{$ticket_info.answer - 1}</td>
			<td class="ng-muted">{$ticket_info.time}</td>
			<td>{if $ticket_info.status == 0}<span class="ng-pill is-open">{$LNG.ti_status_open}</span>{elseif $ticket_info.status == 1}<span class="ng-pill is-answer">{$LNG.ti_status_answer}</span>{else}<span class="ng-pill is-closed">{$LNG.ti_status_closed}</span>{/if}</td>
		</tr>
		{/foreach}
		</tbody>
	</table>
	{else}
	<p class="ng-muted">{$LNG.ti_none}</p>
	{/if}
</section>
{/block}
