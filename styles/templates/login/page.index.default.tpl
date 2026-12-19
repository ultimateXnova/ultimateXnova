{block name="title" prepend}{$LNG.siteTitleIndex}{/block}
{block name="content"}

<script type="text/javascript">
	function loginSubmit(activeRecaptcha, use_recaptcha_on_login) {
		var recaptchaResponse = false;

		if (activeRecaptcha == 1 && use_recaptcha_on_login == 1) {
			recaptchaResponse = grecaptcha.getResponse();
		}

		$.ajax({
			type: "POST",
			url: 'index.php?page=login&mode=validate&ajax=1',
			data: {
				email: $("#email").val(),
				password: $("#password").val(),
				g_recaptcha_response: recaptchaResponse,
				remember_me: $('#remember_me').is(':checked'),
				universe: $('#universe').val(),
				remembered_token_validator: $('#remembered_token_validator').val(),
				remembered_token_selector: $('#remembered_token_selector').val(),
				remembered_email: $('#remembered_email').val(),
			},
			success: function(data) {

				var dataParsed = jQuery.parseJSON(data);
				$('.alert').remove();

				if (dataParsed.status == 'fail') {
					if (activeRecaptcha == 1 &&
						use_recaptcha_on_login == 1) {
						grecaptcha.reset();
					}

					$.each(dataParsed, function(typeError, errorText) {

						if (typeError == 'status' || errorText == '') {
							return;
						}
						$('#loginButton').before($("<div class='alert ng-alert' role='alert'></div>").html(errorText))

					});

				} else if (dataParsed.status == 'redirect') {
					location.href = "game.php?page=overview";
				}

			},
			error: function(xhr, status, error) {
				console.log(status, error, xhr.responseText);
			}

		});
	}

	function changeUni(value) {
		$.ajax({
			type: "POST",
			url: 'index.php?page=index&mode=changeUni&ajax=1',
			data: {
				uni: value,
			},
			error: function(xhr, status, error) {
				console.log(status, error, xhr.responseText);
			}
		});
	}
</script>

<div class="login-stage">
	<section class="box-border description-container dark-blur-bg box-shadow-large">
		<p class="description-text">{sprintf($LNG.loginServerDesc, $gameName)}</p>
		<a class="ng-btn ng-btn-primary w-100" href="index.php?page=register">{$LNG.buttonRegister}</a>
	</section>

	<section class="box-border login-container dark-blur-bg box-shadow-large" aria-labelledby="login-heading">
		<h1 id="login-heading" class="login-heading">{$LNG.loginHeader}</h1>
		<form id="login" action="" method="post" novalidate
			onsubmit="loginSubmit('{$recaptchaEnable}', '{$use_recaptcha_on_login}'); return false;">
			<input id="remembered_email" type="hidden" name="remembered_email" value="{$mem_email}">
			<input id="remembered_token_selector" type="hidden" name="remembered_token_selector" value="{$mem_token_sel}">
			<input id="remembered_token_validator" type="hidden" name="remembered_token_validator" value="{$mem_token_valid}">

			{if $isMultiUniverse}
				<label class="visually-hidden" for="universe">Universe</label>
				<select onchange="changeUni(this.value);" class="ng-input" name="universe" id="universe">
					{foreach $universeSelect as $universeID => $currentUniverse}
						<option {if $universeID == $mem_uni_id}selected{/if} value="{$universeID}">{$currentUniverse}</option>
					{/foreach}
				</select>
			{else}
				{* single universe: no selection, but the universe id must still be sent *}
				{foreach $universeSelect as $universeID => $currentUniverse}
					<input type="hidden" name="universe" id="universe" value="{$universeID}">
				{/foreach}
			{/if}

			{* login with e-mail address or username *}
			<div class="ng-field">
				<i class="bi bi-person" aria-hidden="true"></i>
				<label class="visually-hidden" for="email">{$LNG.login_email}</label>
				<input class="ng-input" id="email" type="text" name="email" autocomplete="username" autocapitalize="none" spellcheck="false"
					placeholder="{$LNG.login_email}" value="{if !empty($mem_email) && $mem_email}{$mem_email}{/if}">
			</div>
			<div class="ng-field">
				<i class="bi bi-lock" aria-hidden="true"></i>
				<label class="visually-hidden" for="password">{$LNG.loginPassword}</label>
				<input class="ng-input" id="password" type="password" name="password" autocomplete="current-password"
					placeholder="{$LNG.loginPassword}" value="{if $mem_pass}password{/if}">
				<button type="button" class="ng-field-toggle" aria-label="{$LNG.loginShowPassword}" title="{$LNG.loginShowPassword}"
					onclick="var p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.firstElementChild.className = p.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';">
					<i class="bi bi-eye" aria-hidden="true"></i>
				</button>
			</div>

			{if $recaptchaEnable && $use_recaptcha_on_login}
				<div class="g-recaptcha ng-recaptcha" data-sitekey="{$recaptchaPublicKey}"></div>
			{/if}

			<div class="login-options">
				<label class="ng-check" for="remember_me">
					<input id="remember_me" type="checkbox" name="remember_me" {if $mem_pass}checked{/if} value="">
					<span>{$LNG.loginRememberMe}</span>
				</label>
				{if $mailEnable}
					<a class="ng-link" href="index.php?page=lostPassword">{$LNG.buttonLostPassword}</a>
				{/if}
			</div>

			<button id="loginButton" class="ng-btn ng-btn-primary w-100" type="submit">{$LNG.loginButton}</button>
		</form>

		{if $google_auth_enabled || $discord_auth_enabled}
			<div class="ng-divider"><span>{$LNG.loginOr}</span></div>
		{/if}
		{if $google_auth_enabled}
			<a href="index.php?page=googleAuth&amp;mode=show" class="ng-btn ng-btn-social w-100">
				<img src="https://developers.google.com/identity/images/g-logo.png" alt="" width="18" height="18">
				<span>{$LNG.auth_google_btn_text}</span>
			</a>
		{/if}
		{if $discord_auth_enabled}
			<a href="index.php?page=discordAuth&amp;mode=show" class="ng-btn ng-btn-social w-100">
				<img src="styles/theme/nextgen/img/social/discord-mark-white.svg" alt="" width="18" height="18">
				<span>{$LNG.auth_discord_btn_text}</span>
			</a>
		{/if}
	</section>
</div>

{/block}

{if $recaptchaEnable && $use_recaptcha_on_login}
	{block name="script" append}
		<script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl={$lang}"></script>
	{/block}
{/if}

{block name="script" append}
	<script type="text/javascript" src="./scripts/base/avoid_submit_on_refresh.js"></script>
{/block}
