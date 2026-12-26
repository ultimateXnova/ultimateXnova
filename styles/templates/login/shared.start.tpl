{* a new game: at once as a guest, with address and password while guests are switched off, or with one of the services *}
<form method="post" action="index.php?page=register&amp;mode=start" class="ng-start-form" data-nav-skip>
	<input type="hidden" name="universe" value="{$reg_uni}">
	{$reg_shield nofilter}
	{if !$reg_guest}
	<div class="ng-field">
		<i class="bi bi-envelope" aria-hidden="true"></i>
		<label class="visually-hidden" for="reg_email">{$LNG.registerEmail}</label>
		<input class="ng-input" id="reg_email" type="email" name="email" value="{$reg_mail|default:''|escape}" maxlength="64" autocomplete="email" placeholder="{$LNG.registerEmail}" required>
	</div>
	<div class="ng-field">
		<i class="bi bi-lock" aria-hidden="true"></i>
		<label class="visually-hidden" for="reg_password">{$LNG.registerPassword}</label>
		<input class="ng-input" id="reg_password" type="password" name="password" maxlength="128" autocomplete="new-password" placeholder="{$LNG.registerPassword}" required>
	</div>
	{/if}
	{if !empty($reg_error)}<div class="alert ng-alert" role="alert">{$reg_error}</div>{/if}
	{if $reg_captcha}<div class="g-recaptcha ng-recaptcha" data-sitekey="{$recaptchaPublicKey}"></div><script src="https://www.google.com/recaptcha/api.js?hl={$lang}" async defer></script>{/if}
	<button type="submit" class="ng-btn ng-btn-primary ng-start-btn w-100"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i><span>{if $reg_guest}{$LNG.regStart}{else}{$LNG.siteTitleRegister}{/if}</span></button>
	{if $reg_guest}<p class="ng-hint">{$LNG.regStartHint}</p>{/if}
</form>
{if $reg_services}
<div class="ng-divider"><span>{$LNG.regWith}</span></div>
{include file="shared.services.tpl" services=$reg_services}
{/if}
<p class="ng-hint ng-start-consent">{$reg_consent nofilter}</p>
