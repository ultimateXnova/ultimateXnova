{block name="title" prepend}{$LNG.lm_faq}{/block}
{block name="content"}
<section class="ng-panel">
	<h2 class="ng-panel-title"><i class="bi bi-question-circle" aria-hidden="true"></i>{$LNG.lm_faq}
		<a class="ng-btn ng-panel-act" href="game.php?page=wiki"><i class="bi bi-book" aria-hidden="true"></i>{$LNG.wiki}</a></h2>
	{include file="faq.list.tpl"}
</section>
{/block}
