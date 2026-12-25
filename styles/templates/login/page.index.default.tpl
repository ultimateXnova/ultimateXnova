{block name="title" prepend}{$LNG.siteTitleIndex}{/block}
{block name="content"}

<script type="text/javascript">
	// after a successful login: fly out through the window towards the main planet; the last frame
	// becomes the game background (players with their own background picture fade into that instead)
	function ngLaunch(url, bg, home) {
		var scene = window.uxnLogin3d;
		if (!scene || !scene.flyOut || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			location.href = url;
			return;
		}
		var own = /^styles\/theme\/nextgen\/img\/background\/[\w\/.-]+$/.test(bg || '');
		document.documentElement.classList.add('ng-launch');
		try { sessionStorage.setItem('ngArrive', '1'); } catch (e) {}
		var fade = null;
		if (own) {
			var img = bg;
			new Image().src = img;
			fade = document.createElement('div');
			fade.className = 'ng-launch-fade';
			fade.style.backgroundImage = 'url("' + img + '")';
			document.body.appendChild(fade);
			setTimeout(function () { fade.classList.add('is-on'); }, 4000);
		}
		scene.flyOut(3800, home || null).then(function () {
			if (!own) {
				// the game page goes on with the same sky: same clock, and this frame below it until it is ready
				try {
					var tEnd = scene.time(); sessionStorage.setItem('ngSpaceT', JSON.stringify({ t: tEnd, h: tEnd, at: Date.now() }));
					localStorage.setItem('ngHomeBg', scene.snapshotFrame('image/jpeg', 0.85));
				} catch (e) {}
			}
			location.href = url;
		});
	}

	function loginSubmit(activeRecaptcha, use_recaptcha_on_login) {
		var recaptchaResponse = false;

		if (activeRecaptcha == 1 && use_recaptcha_on_login == 1 && !(window.grecaptcha && grecaptcha.getResponse)) {
			// still loading: send as soon as it is there
			setTimeout(function () { loginSubmit(activeRecaptcha, use_recaptcha_on_login); }, 250);
			return;
		}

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
				universe: 0, // the universe played last
			},
			success: function(data) {

				var dataParsed = jQuery.parseJSON(data);
				$('.alert').remove();

				if (dataParsed.status == 'fail') {
					// the tubes flash red and the ship shakes a little
					if (window.uxnLogin3d && window.uxnLogin3d.signalError) window.uxnLogin3d.signalError();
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
					ngLaunch(dataParsed.url || "game.php?page=overview", dataParsed.bg, dataParsed.home);
				}

			},
			error: function(xhr, status, error) {
				console.log(status, error, xhr.responseText);
			}

		});
	}

	function sendLoginLink(form) {
		var hint = form.querySelector('.ng-hint');
		var button = form.querySelector('button');
		button.disabled = true;
		$.post('index.php?page=oauth&mode=mail&ajax=1', {
			email: form.email.value,
			uni: $('#universe').val()
		}, function(data) {
			var r = typeof data === 'string' ? JSON.parse(data) : data;
			hint.textContent = r.message;
			button.disabled = false;
		});
		return false;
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

{if !empty($login_news)}
<style>/* pinned news on top of the overview and the login page (designs: default, info, warn, alert) */
.ng-pins { display: grid; gap: 8px; width: min(980px, calc(100% - 24px)); margin: 0 auto 14px; position: relative; z-index: 2; }
.ng-pin { --c: #a78bfa; position: relative; display: flex; gap: 12px; align-items: flex-start; padding: 12px 44px 12px 14px; color: #fff;
	background: linear-gradient(90deg, color-mix(in srgb, var(--c) 16%, rgba(8, 10, 18, .88)), rgba(8, 10, 18, .82)); border: 1px solid color-mix(in srgb, var(--c) 40%, transparent);
	border-left: 3px solid var(--c); box-shadow: 0 0 18px color-mix(in srgb, var(--c) 12%, transparent); transition: opacity .2s, transform .2s; }
.ng-pin.is-info { --c: #4ea8ff; } .ng-pin.is-warn { --c: #f5c542; } .ng-pin.is-alert { --c: #ff5a5a; }
.ng-pin.is-gone { opacity: 0; transform: translateY(-6px); }
.ng-pin-ico { font-size: 1.35rem; line-height: 1; color: var(--c); margin-top: 2px; }
.ng-pin-body { min-width: 0; flex: 1; }
.ng-pin-body h3 { margin: 0 0 3px; font-size: .95rem; font-weight: 700; letter-spacing: .02em; }
.ng-pin-cat { display: inline-flex; align-items: center; gap: 4px; margin-bottom: 3px; font-size: .66rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--c); }
.ng-rich > :first-child { margin-top: 0; } .ng-rich > :last-child { margin-bottom: 0; } .ng-rich p { margin: 0 0 .6em; } .ng-rich h3, .ng-rich h4 { margin: .8em 0 .35em; padding: 0; font-size: 1.05em; font-weight: 700; color: #fff; text-transform: none; letter-spacing: .01em; border: 0; background: none; } .ng-rich h4 { font-size: .95em; } .ng-rich h3::before, .ng-rich h3::after, .ng-rich h4::before, .ng-rich h4::after { display: none; } .ng-rich ul, .ng-rich ol { margin: 0 0 .6em; padding-left: 1.4em; } .ng-rich li { margin: .15em 0; } .ng-rich ul li { list-style: disc; } .ng-rich ol li { list-style: decimal; } .ng-rich blockquote { margin: 0 0 .6em; padding: .3em 0 .3em .8em; border-left: 3px solid rgba(167, 139, 250, .55); color: rgba(255, 255, 255, .75); font-style: italic; } .ng-rich a { color: #c4b5fd; text-decoration: underline; text-underline-offset: 2px; } .ng-rich a:hover { color: #fff; }
.ng-pin-text { font-size: .86rem; line-height: 1.45; color: rgba(255, 255, 255, .85); overflow-wrap: anywhere; }
.ng-pin-meta { display: block; margin-top: 4px; font-size: .72rem; color: rgba(255, 255, 255, .45); }
.ng-pin-close { position: absolute; top: 8px; right: 8px; width: 28px; height: 28px; display: grid; place-items: center; padding: 0; color: rgba(255, 255, 255, .7); background: transparent; border: 0; cursor: pointer; }
.ng-pin-close:hover, .ng-pin-close:focus-visible { color: #fff; background: rgba(255, 255, 255, .08); }</style>
<div class="ng-pins" id="ng-login-news" role="region" aria-label="News">
	{foreach $login_news as $n}
	<article class="ng-pin is-{$n.style}" data-key="{$n.key}">
		<i class="bi {$n.icon} ng-pin-ico" aria-hidden="true"></i>
		<div class="ng-pin-body"><span class="ng-pin-cat"><i class="bi {$n.cat_icon}" aria-hidden="true"></i>{$n.cat_label}</span><h3>{$n.title nofilter}</h3><div class="ng-pin-text ng-rich">{$n.text nofilter}</div></div>
		<button type="button" class="ng-pin-close" aria-label="{$LNG.news_close}" title="{$LNG.news_close}" onclick="this.parentNode.hidden = true;"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
	</article>
	{/foreach}
</div>
{/if}
<div class="login-stage">
	<section class="box-border description-container dark-blur-bg box-shadow-large">
		<p class="description-text">{sprintf($LNG.loginServerDesc, $gameName)}</p>
		<a class="ng-btn ng-btn-primary w-100" href="index.php?page=register">{$LNG.buttonRegister}</a>
	</section>

	<section class="box-border login-container dark-blur-bg box-shadow-large" aria-labelledby="login-heading">
		<h1 id="login-heading" class="login-heading">{$LNG.loginHeader}</h1>
		{if !empty($logged_out)}<div class="ng-bye" role="status"><i class="bi bi-check2-circle" aria-hidden="true"></i><div><b>{$LNG.login_bye_title}</b><span>{$LNG.login_bye_text}</span></div></div>{/if}
		<form id="login" action="" method="post" novalidate
			onsubmit="loginSubmit('{$recaptchaEnable}', '{$use_recaptcha_on_login}'); return false;">

			{* no universe choice: the server sends the player to the universe played last;
			   the field only carries a default for the e-mail link and the social logins *}
			<input type="hidden" name="universe" id="universe" value="{if !empty($mem_uni_id)}{$mem_uni_id}{else}{foreach $universeSelect as $universeID => $currentUniverse}{if $currentUniverse@first}{$universeID}{/if}{/foreach}{/if}">

			{* login with e-mail address or username *}
			<div class="ng-field">
				<i class="bi bi-person" aria-hidden="true"></i>
				<label class="visually-hidden" for="email">{$LNG.login_email}</label>
				<input class="ng-input" id="email" type="text" name="email" autocomplete="username" autocapitalize="none" spellcheck="false"
					placeholder="{$LNG.login_email}">
			</div>
			<div class="ng-field">
				<i class="bi bi-lock" aria-hidden="true"></i>
				<label class="visually-hidden" for="password">{$LNG.loginPassword}</label>
				<input class="ng-input" id="password" type="password" name="password" autocomplete="current-password"
					placeholder="{$LNG.loginPassword}">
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
					<input id="remember_me" type="checkbox" name="remember_me">
					<span>{$LNG.loginRememberMe}</span>
				</label>
				{if $mailEnable}
					<a class="ng-link" href="index.php?page=lostPassword">{$LNG.buttonLostPassword}</a>
				{/if}
			</div>
			<script>
			// the installed app stays signed in unless the player unticks the box; social sign-ins take the box along in a short-lived cookie
			(function () {
				var box = document.getElementById('remember_me'), app = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
				if (app) box.checked = true;
				document.addEventListener('click', function (e) {
					if (!e.target.closest || !e.target.closest('.ng-btn-social')) return;
					document.cookie = 'uxn_stay=' + (box.checked ? 1 : 0) + '; path=' + location.pathname.replace(/[^\/]*$/, '') + '; max-age=900; samesite=lax' + (location.protocol === 'https:' ? '; secure' : '');
				}, true);
			})();
			</script>

			{if !empty($code)}<div class="alert ng-alert" role="alert">{$code}</div>{/if}
			<button id="loginButton" class="ng-btn ng-btn-primary w-100" type="submit">{$LNG.loginButton}</button>
		</form>

		{if $google_auth_enabled || $discord_auth_enabled || !empty($oauth_providers) || $mail_link_enabled}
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
		{if !empty($oauth_providers)}
			<div class="ng-social-grid">
			{foreach $oauth_providers as $key => $provider}
				<a href="index.php?page=oauth&amp;mode=show&amp;p={$key}" class="ng-btn ng-btn-social" onclick="this.href += '&amp;uni=' + encodeURIComponent($('#universe').val() || '');">
					<i class="bi {$provider.icon}" aria-hidden="true"></i>
					<span>{$provider.name}</span>
				</a>
			{/foreach}
			</div>
		{/if}
		{if $mail_link_enabled}
			<details class="ng-maillink">
				<summary class="ng-link"><i class="bi bi-envelope-paper" aria-hidden="true"></i> {$LNG.oauth_link_toggle}</summary>
				<form class="ng-maillink-form" onsubmit="return sendLoginLink(this);">
					<label class="visually-hidden" for="link_email">{$LNG.oauth_link_mail}</label>
					<input class="ng-input" id="link_email" type="email" name="email" placeholder="{$LNG.oauth_link_mail}" required autocomplete="email">
					<button class="ng-btn ng-btn-social" type="submit">{$LNG.oauth_link_send}</button>
					<p class="ng-hint" role="status" aria-live="polite"></p>
				</form>
			</details>
		{/if}
	</section>
</div>

{/block}

{if $recaptchaEnable && $use_recaptcha_on_login}
	{block name="script" append}
		<script type="text/javascript">
		// the captcha comes after the page, or at once when somebody turns to the form
		(function () {
			var done = false, go = function () {
				if (done) return; done = true;
				var s = document.createElement('script'); s.async = true; s.src = 'https://www.google.com/recaptcha/api.js?hl={$lang}'; document.head.appendChild(s);
			};
			['pointerdown', 'keydown', 'focusin'].forEach(function (t) { document.addEventListener(t, go, { once: true, passive: true }); });
			if (document.readyState === 'complete') setTimeout(go, 1500); else addEventListener('load', function () { setTimeout(go, 1500); });
		})();
		</script>
	{/block}
{/if}

{block name="script" append}
	<script type="text/javascript" src="./scripts/base/avoid_submit_on_refresh.js?v={$REV}"></script>
{/block}
