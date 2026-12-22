{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<section class="ng-ally-card ng-aa-danger">
	<h2><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.al_transfer_alliance}</h2>
	{if $transferUserList}
	<form action="game.php?page=alliance&amp;mode=admin&amp;action=transfer" method="post" class="ng-aa-grid">
		<label class="is-wide"><span>{$LNG.al_transfer_to}</span>{html_options name=newleader options=$transferUserList}</label>
		<div class="ng-aa-save is-wide">
			<a class="ng-aa-btn is-ghost" href="game.php?page=alliance&amp;mode=admin">{$LNG.al_back}</a>
			<button type="submit" class="ng-aa-btn is-danger" onclick="return confirm('{$LNG.al_transfer_submit|escape:'javascript'}?');"><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.al_transfer_submit}</button>
		</div>
	</form>
	{else}
	<p class="ng-aa-empty">{$LNG.aa_no_transfer}</p>
	{/if}
</section>
</div>
{/block}
