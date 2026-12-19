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
						$('#loginButton').before("<span class='alert alert-danger fs-6 py-1 my-1'>" +
							errorText + "</span>")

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

	<div style="max-width:300px;" class="box-border description-container dark-blur-bg box-shadow-large">
		{sprintf($LNG.loginServerDesc, $gameName)}
		<a class="hover-bg-color-grey btn btn-block w-100 bg-dark text-white my-2 fs-6" href="index.php?page=register">{$LNG.buttonRegister}</a>
	</div>
	<div style="max-width:300px;" class="box-border login-container dark-blur-bg box-shadow-large">

				<h1 class="login-heading">{$LNG.loginHeader}</h1>
				<form id="login" action="" method="post">
					<input id="remembered_email" type="hidden" name="remembered_email" value="{$mem_email}">
					<input id="remembered_token_selector" type="hidden" name="remembered_token_selector" value="{$mem_token_sel}">
					<input id="remembered_token_validator" type="hidden" name="remembered_token_validator" value="{$mem_token_valid}">
					<div class="d-flex flex-column form-group">

						{if $isMultiUniverse}
						<select onchange="changeUni(this.value);" class="form-select my-2 w-100" name="universe" id="universe">
							{foreach $universeSelect as $universeID => $currentUniverse}
								<option class="fs-6" {if $universeID == $mem_uni_id}selected{/if} value="{$universeID}">{$currentUniverse}</option>
							{/foreach}
						</select>
						{else}
							{* single universe: no selection, but the universe id must still be sent *}
							{foreach $universeSelect as $universeID => $currentUniverse}
								<input type="hidden" name="universe" id="universe" value="{$universeID}">
							{/foreach}
						{/if}

						{* login with e-mail address or username *}
						<input class="form-control fs-6 my-2 w-100" id="email" type="text" name="email" autocomplete="username" placeholder="{$LNG.login_email}" value="{if !empty($mem_email) && $mem_email}{$mem_email}{/if}">
						<input class="form-control fs-6 my-2 w-100" id="password" type="password" name="password" placeholder="{$LNG.loginPassword}" value="{if $mem_pass}password{/if}">
						{if $recaptchaEnable && $use_recaptcha_on_login}
								<div style="overflow:hidden;" class="g-recaptcha form-group w-100 fs-6 my-2 mx-auto d-flex justify-content-start" data-sitekey="{$recaptchaPublicKey}"></div>
						{/if}

						<div class="form-group d-flex align-items-center justify-content-start my-2">
							<input id="remember_me" type="checkbox" name="remember_me" {if $mem_pass}checked{/if} value="">
							<span class="fs-6 px-2">Remember me</span>
						</div>

						<button id="loginButton" class="hover-bg-color-grey btn bg-dark text-white w-100" type="button" onclick="loginSubmit(activeRecaptcha = '{$recaptchaEnable}', use_recaptcha_on_login = '{$use_recaptcha_on_login}');">{$LNG.loginButton}</button>

					</div>

				</form>

				{if isModuleAvailable(MODULE_AUTH_GOOGLE)}
					<a href="index.php?page=googleAuth&amp;mode=show"
						class="btn btn-light my-2 d-flex align-items-center border text-dark w-100 fs-6">
						<img src="https://developers.google.com/identity/images/g-logo.png" alt="Google"
							style="width:18px; height:18px; margin-right:8px;">
						<span>{$LNG.auth_google_btn_text}</span>
					</a>
				{/if}
				{if isModuleAvailable(MODULE_AUTH_DISCORD)}
					<a href="index.php?page=discordAuth&amp;mode=show"
						class="btn btn-light my-2 d-flex align-items-center border text-dark w-100 fs-6">
						<img src="styles/theme/nextgen/img/social/discord-mark-white.svg" alt="Discord"
							style="width:18px; height:18px; margin-right:8px; filter:invert(1);">
						<span>Continue with Discord</span>
					</a>
				{/if}

				{if $mailEnable}
					<a class="hover-bg-color-grey btn btn-block w-100 bg-dark text-white my-2 fs-6" href="index.php?page=lostPassword">{$LNG.buttonLostPassword}</a>
				{/if}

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
