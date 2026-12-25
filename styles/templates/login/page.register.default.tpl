{block name="title" prepend}{$LNG.siteTitleRegister}{/block}
{block name="content"}

<script>
	function registerSubmit(activeRecaptcha, use_recaptcha_on_register,referralID){
		var recaptchaResponse = false;

		if (activeRecaptcha == 1 && use_recaptcha_on_register == 1) {
			recaptchaResponse = grecaptcha.getResponse();
		}


		$.ajax({
				type: "POST",
				url: 'index.php?page=register&mode=send&ajax=1',
				data: {
					userName: $("#username").val(),
					password: $("#password").val(),
					email: $("#email").val(),
					secretQuestion: $("#secretQuestion").val(),
					secretQuestionAnswer: $('#secretQuestionAnswer').val(),
					language: $('#language option:selected').val(),
					rules: $('#rules').is(':checked') ? 1 : 0,
					privacy: $('#privacy').is(':checked') ? 1 : 0,
					referralID : $('#referralID').val(),
					universe: $('#universe').val(),
					g_recaptcha_response: recaptchaResponse,
					// fields added by premium packages
					extra: $('[data-register-extra]').map(function () {
						return this.name + '=' + (this.type === 'checkbox' ? (this.checked ? 1 : 0) : encodeURIComponent(this.value));
					}).get().join('&'),
				},
				success: function(data) {
					var dataParsed = jQuery.parseJSON(data);

					$('.alert').remove();

					if (dataParsed.status == 'fail') {
						if (activeRecaptcha == 1 && use_recaptcha_on_register == 1) {
							grecaptcha.reset();
						}

						$('#registerButton').before($("<div class='alert ng-alert' role='alert'></div>").html(dataParsed.msg))

					}else if (dataParsed.status == 'success') {
						$('#registerButton').before($("<div class='alert ng-alert ng-alert-success' role='status'></div>").html(dataParsed.msg))
					}else if (dataParsed.status == 'redirect') {
						location.href = dataParsed.url;
					}

				},
				error: function(xhr, status, error) {
					console.log(status, error, xhr.responseText);
				}

		});

	}
</script>
<div class="box-border dark-blur-bg box-shadow-large register-container">
	<h1 class="login-heading">{$LNG.siteTitleRegister}</h1>
	<form id="registerForm" class="ng-form" method="post" action="index.php?page=register" data-action="index.php?page=register" novalidate
		onsubmit="registerSubmit('{$recaptchaEnable}', '{$use_recaptcha_on_register}', '{$referral_data.id}'); return false;">
		<input type="hidden" value="send" name="mode">
		<input id="referralID" type="hidden" value="{$referral_data.id}" name="referralID">

		{if $isMultiUniverse && !$uni_later}
			<div class="ng-form-row">
				<label class="ng-label" for="universe">{$LNG.universe}</label>
				<select class="ng-input" name="universe" id="universe">
					{html_options options=$universeSelect selected=$UNI}
				</select>
			</div>
		{else}
			<input type="hidden" name="universe" id="universe" value="{$register_uni}">
		{/if}

		<fieldset class="ng-fieldset">
			<legend class="ng-legend"><i class="bi bi-person-badge" aria-hidden="true"></i>{$LNG.registerSectionAccount}</legend>
			<div class="ng-grid">
				<div class="ng-form-row">
					<label class="ng-label" for="username">{$LNG.registerUsername}</label>
					<div class="ng-field">
						<i class="bi bi-person" aria-hidden="true"></i>
						<input type="text" class="ng-input" name="username" id="username" maxlength="32" autocomplete="username" autocapitalize="none" spellcheck="false">
					</div>
					<small class="ng-hint">{$LNG.registerUsernameDesc}</small>
				</div>
				<div class="ng-form-row">
					<label class="ng-label" for="email">{$LNG.registerEmail}</label>
					<div class="ng-field">
						<i class="bi bi-envelope" aria-hidden="true"></i>
						<input type="email" class="ng-input" name="email" id="email" autocomplete="email">
					</div>
				</div>
				<div class="ng-form-row">
					<label class="ng-label" for="password">{$LNG.registerPassword}</label>
					<div class="ng-field">
						<i class="bi bi-lock" aria-hidden="true"></i>
						<input type="password" class="ng-input" name="password" id="password" autocomplete="new-password">
						<button type="button" class="ng-field-toggle" aria-label="{$LNG.loginShowPassword}" title="{$LNG.loginShowPassword}"
							onclick="var p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.firstElementChild.className = p.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';">
							<i class="bi bi-eye" aria-hidden="true"></i>
						</button>
					</div>
					<small class="ng-hint">{$register_password_desc}</small>
				</div>
				{if count($languages) > 1}
					<div class="ng-form-row">
						<label class="ng-label" for="language">{$LNG.registerLanguage}</label>
						<select class="ng-input" name="lang" id="language">
							{html_options options=$languages selected=$lang}
						</select>
					</div>
				{/if}
			</div>
		</fieldset>

		<fieldset class="ng-fieldset">
			<legend class="ng-legend"><i class="bi bi-shield-lock" aria-hidden="true"></i>{$LNG.registerSectionSecurity}</legend>
			<div class="ng-grid">
				<div class="ng-form-row">
					<label class="ng-label" for="secretQuestion">{$LNG.registerSecretQuestionText}</label>
					<select id="secretQuestion" class="ng-input" name="secretQuestion">
						{foreach $LNG.registerSecretQuestionArray as $id => $currentQuestion}
							<option value="{$id}">{$currentQuestion}</option>
						{/foreach}
					</select>
				</div>
				<div class="ng-form-row">
					<label class="ng-label" for="secretQuestionAnswer">{$LNG.registerSecretQuestionAnswerText}</label>
					<div class="ng-field">
						<i class="bi bi-key" aria-hidden="true"></i>
						<input id="secretQuestionAnswer" type="text" class="ng-input" name="secretQuestionAnswer" autocomplete="off">
					</div>
				</div>
			</div>
		</fieldset>

		{if !empty($referral_data.name)}
			<div class="ng-form-row">
				<span class="ng-label">{$LNG.registerReferral}</span>
				<span>{$referral_data.name}</span>
			</div>
		{/if}

		{if $recaptchaEnable && $use_recaptcha_on_register}
			<div class="ng-form-row" id="captchaRow">
				<span class="ng-label">{$LNG.registerCaptcha}</span>
				<div class="g-recaptcha ng-recaptcha" data-sitekey="{$recaptchaPublicKey}"></div>
			</div>
		{/if}

		{$register_extra nofilter}
		<label class="ng-check ng-check-rules" for="rules">
			<input type="checkbox" name="rules" id="rules" value="">
			<span>{$register_rules_desc}</span>
		</label>
		<label class="ng-check ng-check-privacy" for="privacy">
			<input type="checkbox" name="privacy" id="privacy" value="">
			<span>{$register_privacy_desc}</span>
		</label>

		<button id="registerButton" type="submit" class="ng-btn ng-btn-primary w-100">{$LNG.buttonRegister}</button>
	</form>
</div>
{/block}
{block name="script" append}
<link rel="stylesheet" type="text/css" href="styles/resource/css/login/register.css?v={$REV}">
{if $recaptchaEnable && $use_recaptcha_on_register}
<script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl={$lang}"></script>
{/if}
<script type="text/javascript" src="scripts/login/register.js?v={$REV}"></script>
{/block}

{block name="script" append}
<script type="text/javascript" src="./scripts/base/avoid_submit_on_refresh.js?v={$REV}"></script>
{/block}
