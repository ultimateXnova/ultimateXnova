{block name="title" prepend}{$LNG.lm_support}{/block}
{block name="content"}
<table class="table table-gow">
	<tr>
		<th class="text-center" colspan="5">{$LNG.ti_header}</th>
	</tr>
	<tr style="height:20px;">
		<td class="text-center" colspan="5"><a href="game.php?page=ticket&amp;mode=create">{$LNG.ti_new}</a></td>
	</tr>
	{if !empty($ticket_list)}
	<tr>
		<th style="width:10%">{$LNG.ti_id}</th>
		<th style="width:45%">{$LNG.ti_subject}</th>
		<th style="width:15%">{$LNG.ti_answers}</th>
		<th style="width:15%">{$LNG.ti_date}</th>
		<th style="width:15%">{$LNG.ti_status}</th>
	</tr>
	{/if}
	{foreach $ticket_list as $ticket_id => $ticket_info}
	<tr>
		<td><a href="game.php?page=ticket&amp;mode=view&amp;id={$ticket_id}">#{$ticket_id}</a></td>
		<td><a href="game.php?page=ticket&amp;mode=view&amp;id={$ticket_id}">{$ticket_info.subject}</a></td>
		<td>{$ticket_info.answer - 1}</td>
		<td>{$ticket_info.time}</td>
		<td>{if $ticket_info.status == 0}<span style="color:green">{$LNG.ti_status_open}</span>{elseif $ticket_info.status == 1}<span style="color:orange">{$LNG.ti_status_answer}</span>{else}<span style="color:red">{$LNG.ti_status_closed}</span>{/if}</td>
	</tr>
	{/foreach}
</table>
{/block}
