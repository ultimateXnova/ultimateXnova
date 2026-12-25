{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-ally-start">
	<section class="ng-ally-card ng-ally-create">
		<h2><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_make_alliance}</h2>
		{if $canCreate}
		<form action="game.php?page=alliance&amp;mode=create&amp;action=send" method="post" class="ng-ally-form">
			<label><span>{$LNG.al_make_ally_tag_required}</span>
				<input type="text" name="atag" minlength="3" maxlength="8" required autocomplete="off" placeholder="{$LNG.al_ally_info_tag}"></label>
			<label class="is-wide"><span>{$LNG.al_make_ally_name_required}</span>
				<input type="text" name="aname" minlength="3" maxlength="30" required autocomplete="off"></label>
			<button type="submit" class="button-upgrade"><i class="bi bi-plus-lg" aria-hidden="true"></i>{$LNG.al_make_submit}</button>
		</form>
		{else}
		<p class="ng-ally-note"><i class="bi bi-lock" aria-hidden="true"></i>{$createMinPoints} {$LNG.st_points}</p>
		{/if}
	</section>

	<section class="ng-ally-card">
		<h2><i class="bi bi-search" aria-hidden="true"></i>{$LNG.al_find_alliances}</h2>
		<form action="game.php?page=alliance&amp;mode=search" method="post" class="ng-ally-search">
			<input type="search" name="searchtext" placeholder="{$LNG.al_find_text} …" required>
			<button type="submit"><i class="bi bi-search" aria-hidden="true"></i>{$LNG.al_find_submit}</button>
		</form>

		<div class="ng-ally-cols">
			<div>
				<h3><i class="bi bi-people" aria-hidden="true"></i>{$LNG.al_suggest_title} <small>Ø {$myPoints}</small></h3>
				{foreach $allySuggest as $a}
					{include file="page.alliance.row.tpl" a=$a stat=$a.avg statIcon="bi-person"}
				{foreachelse}
					<p class="ng-ally-empty">{$LNG.al_find_no_alliances}</p>
				{/foreach}
			</div>
			<div>
				<h3><i class="bi bi-trophy" aria-hidden="true"></i>{$LNG.al_top_title}</h3>
				{foreach $allyTop as $a}
					{include file="page.alliance.row.tpl" a=$a stat=$a.points statIcon="bi-bar-chart" rank=$a@iteration}
				{foreachelse}
					<p class="ng-ally-empty">{$LNG.al_find_no_alliances}</p>
				{/foreach}
			</div>
		</div>
	</section>
</div>
{/block}
