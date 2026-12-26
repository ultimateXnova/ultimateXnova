{block name="title" prepend}{$LNG.siteTitleRegister}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large ng-start" aria-labelledby="start-heading">
		<h1 id="start-heading" class="login-heading">{$LNG.regTitle}</h1>
		{if $reg_referral}<p class="ng-start-ref"><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.registerReferral} <b>{$reg_referral|escape}</b></p>{/if}
		{include file="shared.start.tpl"}
		<p class="ng-start-login"><a class="ng-link" href="index.php">{$LNG.regHave}</a></p>
	</section>
</div>
{/block}
{block name="script" append}
<script src="scripts/login/shield.js?v={$REV}"></script>
<script src="scripts/login/services.js?v={$REV}"></script>
{/block}
