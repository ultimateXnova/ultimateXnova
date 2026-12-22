{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<section class="ng-ally-card">
	<h2><i class="bi bi-person-plus" aria-hidden="true"></i>{$LNG.al_request_list}</h2>
	{if $applyList}
	<ul class="ng-aa-list">
		{foreach $applyList as $a}
		<li><a href="game.php?page=alliance&amp;mode=admin&amp;action=detailApply&amp;id={$a.id}"><i class="bi bi-person-circle" aria-hidden="true"></i><b>{$a.username}</b><span>{$a.time}</span><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
		{/foreach}
	</ul>
	{else}
	<p class="ng-aa-empty">{$LNG.al_no_requests}</p>
	{/if}
</section>
</div>
{/block}
