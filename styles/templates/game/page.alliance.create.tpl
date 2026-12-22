{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=alliance"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.al_back}</span></a>
		<h1><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_make_alliance}</h1>
	</header>
	<form action="game.php?page=alliance&amp;mode=create&amp;action=send" method="post" class="ng-ally-card">
		<div class="ng-aa-grid">
			<label><span>{$LNG.al_make_ally_tag_required}</span><input type="text" name="atag" maxlength="8" minlength="3" required autofocus></label>
			<label class="is-half"><span>{$LNG.al_make_ally_name_required}</span><input type="text" name="aname" maxlength="30" minlength="3" required></label>
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_make_submit}</button></div>
	</form>
</div>
{/block}
