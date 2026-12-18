{block name="title" prepend}{$LNG.ti_read} - {$LNG.lm_support}{/block}
{block name="content"}
<form action="game.php?page=ticket&mode=send" method="post" id="form">
<input type="hidden" name="id" value="{$ticket_id}">
<table class="table table-gow">
	{foreach $answer_list as $answer_id => $answer_row}
	{if $answer_row@first}
	<tr>
		<th colspan="2">
			<span class="color-blue fs-14">{$LNG.ti_read}:{$answer_row.subject}</span>
		</th>
	</tr>
	{/if}
	<tr>
		<td colspan="2">
			<span class="fs-14 color-blue fw-bold">
				{$LNG.ti_msgtime} {$answer_row.time} {$LNG.ti_from} {$answer_row.owner_name}
			</span>
			<br>
			{if $answer_row@first}
			<span class="fs-14 color-blue fw-bold">
				{$LNG.ti_category}: {$category_list[$answer_row.category_id]}
			</span>
			<br>
			{/if}
			<hr>
			<p class="fs-14 text-white" style="word-break: break-word;overflow-wrap: break-word;white-space: normal;">
				{$answer_row.message}
			</p>
		</td>
	</tr>
	{/foreach}
	{if $status < 2}
	<tr>
		<th colspan="2">{$LNG.ti_answer}</th>
	</tr>
	<tr>
		<td style="width:30%"><label for="message">{$LNG.ti_message}</label></td>
		<td style="width:70%"><textarea class="validate[required] form-control bg-dark text-white" id="message" name="message" rows="60" cols="8" style="height:100px;resize:none;"></textarea></td>
	</tr>
	<tr>
		<td colspan="2"><input class="btn btn-primary text-white btn-block w-100 p-0 m-0" type="submit" value="{$LNG.ti_submit}"></td>
	</tr>
	{/if}
</table>
</form>
<script>
$(document).ready(function() {
	$("#form").validationEngine('attach');
});
</script>
{/block}
