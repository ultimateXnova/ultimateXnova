{block name="title" prepend}{$LNG.lm_faq}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=questions"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.faq_overview}</span></a>
		<h1><i class="bi bi-question-circle" aria-hidden="true"></i>{$question_row.title}</h1>
	</header>
	<section class="ng-ally-card"><div class="ng-ti-msg">{$question_row.body nofilter}</div></section>
</div>
{/block}
