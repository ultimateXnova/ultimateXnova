{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=alliance"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.al_back}</span></a>
		<h1><i class="bi bi-search" aria-hidden="true"></i>{$LNG.al_find_alliances}</h1>
	</header>
	<form action="game.php?page=alliance&amp;mode=search" method="post" class="ng-ally-card ng-aa-searchbar">
		<input type="search" name="searchtext" value="{$searchText}" placeholder="{$LNG.al_find_text}" aria-label="{$LNG.al_find_text}" autofocus>
		<button type="submit" class="ng-aa-btn"><i class="bi bi-search" aria-hidden="true"></i>{$LNG.al_find_submit}</button>
	</form>
	{if $searchText != ''}
	<section class="ng-ally-card">
		{if $searchList}
		<ul class="ng-aa-list">
			{foreach $searchList as $row}
			<li><a href="game.php?page=alliance&amp;mode=apply&amp;id={$row.id}"><span class="ng-ally-tag">{$row.tag}</span><b>{$row.name}</b><span><i class="bi bi-people" aria-hidden="true"></i> {$row.members}</span><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
			{/foreach}
		</ul>
		{else}
		<p class="ng-aa-empty">{$LNG.al_find_no_alliances}</p>
		{/if}
	</section>
	{/if}
</div>
{/block}
