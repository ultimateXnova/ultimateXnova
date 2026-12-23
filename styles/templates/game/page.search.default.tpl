{block name="title" prepend}{$LNG.lm_search}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head"><h1><i class="bi bi-search" aria-hidden="true"></i>{$LNG.sh_search_in_the_universe}</h1></header>
	<form class="ng-ally-card ng-aa-searchbar" id="ng-search-form" role="search">
		{html_options options=$modeSelector name="type" id="type" selected=$seachMode}
		<input type="search" name="searchtext" id="searchtext" autocomplete="off" placeholder="{$LNG.sh_search}…" aria-label="{$LNG.sh_search}" autofocus>
		<button type="submit" class="ng-aa-btn"><i class="bi bi-search" aria-hidden="true"></i>{$LNG.sh_search}</button>
	</form>
	<div id="ng-search-results" aria-live="polite"></div>
	<p id="loading" class="ng-aa-muted" hidden>{$LNG.sh_loading}</p>
</div>
{/block}
