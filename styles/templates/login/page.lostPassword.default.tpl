{block name="title" prepend}{$LNG.siteTitleLostPassword}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large" aria-labelledby="lost-heading">
		<h1 id="lost-heading" class="login-heading">{$LNG.siteTitleLostPassword}</h1>
		<p class="ng-hint">{$LNG.passwordInfo}</p>
		<form class="ng-form" action="index.php?page=lostPassword" method="post">
			<input type="hidden" value="send" name="mode">
			{$lost_shield nofilter}
			<div class="ng-field">
				<i class="bi bi-person" aria-hidden="true"></i>
				<label class="visually-hidden" for="username">{$LNG.passwordUsername}</label>
				<input class="ng-input" type="text" name="username" id="username" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="{$LNG.passwordUsername}" required>
			</div>
			<div class="ng-field">
				<i class="bi bi-envelope" aria-hidden="true"></i>
				<label class="visually-hidden" for="mail">{$LNG.passwordMail}</label>
				<input class="ng-input" type="email" name="mail" id="mail" autocomplete="email" placeholder="{$LNG.passwordMail}" required>
			</div>
			{if $recaptchaEnable}<div class="g-recaptcha ng-recaptcha" data-sitekey="{$recaptchaPublicKey}"></div>{/if}
			<button class="ng-btn ng-btn-primary w-100" type="submit">{$LNG.passwordSubmit}</button>
		</form>
		<div class="login-options"><a class="ng-link" href="index.php">{$LNG.passwordBack}</a></div>
	</section>
</div>
{/block}
{block name="script" append}
<script src="scripts/login/shield.js?v={$REV}"></script>
{if $recaptchaEnable}
<script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl={$lang}"></script>
{/if}
{/block}
