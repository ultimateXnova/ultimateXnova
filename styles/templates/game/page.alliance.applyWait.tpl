{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
	<form action="game.php?page=alliance&amp;mode=cancelApply" method="post" class="ng-ally-card">
		<h2><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.al_your_request_title}</h2>
		<p style="margin:0">{$request_text nofilter}</p>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn is-danger"><i class="bi bi-x-lg" aria-hidden="true"></i>{$LNG.al_apply_cancel}</button></div>
	</form>
</div>
{/block}
