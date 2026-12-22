{block name="title" prepend}{$LNG.ti_read} - {$LNG.lm_support}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=ticket"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.lm_support}</span></a>
		{foreach $answer_list as $a}{if $a@first}<h1><i class="bi bi-life-preserver" aria-hidden="true"></i>{$a.subject}</h1><span class="ng-aa-chip">{$category_list[$a.category_id]}</span>{/if}{/foreach}
	</header>
	<section class="ng-ally-card">
		<ol class="ng-ti-thread">
			{foreach $answer_list as $answer_id => $a}
			<li>
				<header><b>{$a.owner_name}</b><time>{$a.time}</time></header>
				<div class="ng-ti-msg">{$a.message}</div>
			</li>
			{/foreach}
		</ol>
	</section>
	{if $status < 2}
	<form action="game.php?page=ticket&amp;mode=send" method="post" id="form" class="ng-ally-card">
		<input type="hidden" name="id" value="{$ticket_id}">
		<h2><i class="bi bi-reply" aria-hidden="true"></i>{$LNG.ti_answer}</h2>
		<textarea id="message" name="message" rows="5" required aria-label="{$LNG.ti_message}"></textarea>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.ti_submit}</button></div>
	</form>
	{/if}
</div>
{/block}
