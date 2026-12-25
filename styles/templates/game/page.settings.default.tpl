{block name="title" prepend}{$LNG.lm_options}{/block}
{block name="content"}
<div class="ng-set" id="ng-set">
	<header class="ng-set-hero">
		<div class="ng-set-hero-ico"><i class="bi bi-gear-wide-connected" aria-hidden="true"></i></div>
		<div><h1>{$LNG.lm_options}</h1><p><i class="bi bi-person-circle" aria-hidden="true"></i>{$username}<span>{$permaEmail}</span></p></div>
	</header>
	<nav class="ng-set-nav" aria-label="{$LNG.lm_options}">
		<a href="#set-account"><i class="bi bi-person" aria-hidden="true"></i>{$LNG.op_sec_account}</a>
		<a href="#set-look"><i class="bi bi-palette" aria-hidden="true"></i>{$LNG.op_sec_look}</a>
		<a href="#set-game"><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.op_sec_game}</a>
		<a href="#set-galaxy"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.op_sec_galaxy}</a>
		<a href="#set-push"><i class="bi bi-bell" aria-hidden="true"></i>{$LNG.op_sec_push}</a>
		{if $settings_top}<a href="#set-coupon"><i class="bi bi-ticket-perforated" aria-hidden="true"></i>{$LNG.op_sec_coupon}</a>{/if}
		<a href="#set-vacation"><i class="bi bi-airplane" aria-hidden="true"></i>{$LNG.op_sec_vacation}</a>
	</nav>

	<div class="ng-set-grid">
	<form action="game.php?page=settings" method="post" id="ng-set-form" class="ng-set-form"
		data-t-vac="{$LNG.op_activate_vacation_mode}" data-t-vac-hint="{$LNG.op_activate_vacation_mode_descrip}"
		data-t-del="{$LNG.op_dlte_account}" data-t-del-hint="{$LNG.op_dlte_account_descrip|sprintf:$delete_days}" data-t-cancel="{$LNG.bd_cancel}">
	<input type="hidden" name="mode" value="send">

		<section class="ng-set-card ng-set-account">
			<span class="ng-set-anchor" id="set-account"></span>
			<h2><i class="bi bi-person" aria-hidden="true"></i>{$LNG.op_user_data}</h2>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_username}</b></div><div class="ng-set-ctl">{if $changeNickTime < 0}<input class="ng-set-input" name="username" type="text" value="{$username}" maxlength="20">{else}<span class="ng-set-val">{$username}</span>{/if}</div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_email_adress} <i class="bi bi-info-circle ng-set-tip" title="{$LNG.op_email_adress_descrip}"></i></b></div><div class="ng-set-ctl"><input class="ng-set-input" name="email" type="email" value="{$email}" maxlength="64"></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_permanent_email_adress}</b></div><div class="ng-set-ctl"><span class="ng-set-val">{$permaEmail}</span></div></div>
			{if $twofa_available}
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_twofa}</b><small>{$LNG.op_twofa_hint}</small></div><div class="ng-set-ctl"><label class="ng-switch"><input name="twofa_mail" type="checkbox" value="1" {if $twofa_mail}checked{/if}><i></i></label></div></div>
			{/if}
			{$settings_extra nofilter}
			{$settings_logins nofilter}
			<h3><i class="bi bi-key" aria-hidden="true"></i>{$LNG.op_pw_change}</h3>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_old_pass}</b></div><div class="ng-set-ctl"><input class="ng-set-input" name="password" type="password" autocomplete="current-password"></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_new_pass}</b><small>{$pw_hint}</small></div><div class="ng-set-ctl"><input class="ng-set-input" name="newpassword" type="password" maxlength="128" autocomplete="new-password"></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_repeat_new_pass}</b></div><div class="ng-set-ctl"><input class="ng-set-input" name="newpassword2" type="password" maxlength="128" autocomplete="new-password"></div></div>
		</section>

		<section class="ng-set-card ng-set-game">
			<span class="ng-set-anchor" id="set-game"></span>
			<h2><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.op_general_settings}</h2>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_timezone}</b></div><div class="ng-set-ctl">{html_options class="ng-set-input" name=timezone options=$Selectors.timezones selected=$timezone}</div></div>
			{if count($Selectors.lang) > 1}
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_lang}</b></div><div class="ng-set-ctl">{html_options class="ng-set-input" name=language options=$Selectors.lang selected=$userLang}</div></div>
			{/if}
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_sort_planets_by}</b></div><div class="ng-set-ctl"><span class="ng-set-pair">{html_options class="ng-set-input" name=planetSort options=$Selectors.Sort selected=$planetSort}{html_options class="ng-set-input" name=planetOrder options=$Selectors.SortUpDown selected=$planetOrder}</span></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_active_build_messages}</b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="queueMessages" type="checkbox" value="1" {if $queueMessages == 1}checked{/if}><i></i></label></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_active_spy_messages_mode}</b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="spy_message_mode" type="checkbox" value="1" {if $spy_message_mode == 1}checked{/if}><i></i></label></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_sfx}</b><small>{$LNG.op_sfx_hint}</small></div><div class="ng-set-ctl"><label class="ng-switch"><input type="checkbox" data-sfx-toggle checked><i></i></label></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_block_pm}</b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="blockPM" type="checkbox" value="1" {if $blockPM == 1}checked{/if}><i></i></label></div></div>
			{if $userAuthlevel > 0}
			<h3><i class="bi bi-shield-lock" aria-hidden="true"></i>{$LNG.op_admin_title_options}</h3>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_admin_planets_protection}</b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="adminprotection" type="checkbox" value="1" {if $adminProtection > 0}checked{/if}><i></i></label></div></div>
			{/if}
		</section>

		<section class="ng-set-card ng-set-look">
			<span class="ng-set-anchor" id="set-look"></span>
			<h2><i class="bi bi-palette" aria-hidden="true"></i>{$LNG.op_sec_look}</h2>
			{if $theme_choice}
			<script src="./scripts/game/theme.js?v=1"></script>
			<div class="ng-set-row is-block">
				<div class="ng-set-txt"><b>{$LNG.op_theme}</b><small>{$LNG.op_theme_hint}</small></div>
				<div class="ng-set-theme">
					<div class="ng-set-seg">
						<label><input type="radio" name="theme_mode" value="uni" {if $theme_own == ''}checked{/if} onchange="ngThemePreview('{$theme_uni}')"><span><i class="ng-swatch-dot" style="--sw:{$theme_uni}"></i>{$LNG.op_theme_uni}</span></label>
						<label><input type="radio" name="theme_mode" value="own" id="themeOwn" {if $theme_own != ''}checked{/if}><span><i class="bi bi-brush" aria-hidden="true"></i>{$LNG.op_theme_own}</span></label>
					</div>
					<div class="ng-swatches">
					{foreach $theme_presets as $color => $name}
						<label class="ng-swatch" title="{$name}">
							<input type="radio" name="theme_preset" value="{$color}" {if $color == $theme_own}checked{/if}
								onchange="document.getElementById('themeColor').value=this.value;document.getElementById('themeOwn').checked=true;ngThemePreview(this.value);">
							<span style="--sw:{$color}"></span>
							<small>{$name}</small>
						</label>
					{/foreach}
						<label class="ng-swatch ng-colorpick" title="{$LNG.op_theme_custom}">
							<input id="themeColor" type="color" name="theme_color" value="{if $theme_own != ''}{$theme_own}{else}{$theme_uni}{/if}" aria-label="{$LNG.op_theme_custom}"
								oninput="document.getElementById('themeOwn').checked=true;ngThemePreview(this.value);">
							<small>{$LNG.op_theme_custom}</small>
						</label>
					</div>
				</div>
			</div>
			{/if}
			<div class="ng-set-row is-block">
				<div class="ng-set-txt"><b>{$LNG.op_background_image}</b></div>
				<div class="ng-set-bgs">
					<label class="ng-set-bg"><input type="radio" name="user_background_image" value="auto" {if $bg_img == ''}checked{/if}><img src="{$bg_auto}" alt="" loading="lazy"><span>{$LNG.op_background_auto}</span></label>
					<label class="ng-set-bg"><input type="radio" name="user_background_image" value="space3d" {if $bg_img == 'space3d'}checked{/if}><img src="styles/theme/nextgen/img/background/deep_space.webp" alt="" loading="lazy"><span>{$LNG.op_background_3d}</span></label>
					{foreach $bg_list as $file => $name}
					<label class="ng-set-bg"><input type="radio" name="user_background_image" value="{$file}" {if $bg_img == $file}checked{/if}><img src="styles/theme/nextgen/img/background/{$file}.webp" alt="" loading="lazy"><span>{$name}</span></label>
					{/foreach}
				</div>
			</div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.tour_name}</b></div><div class="ng-set-ctl"><a class="ng-mv-btn" data-noajax href="game.php?page=onboarding&amp;mode=again"><i class="bi bi-signpost-split" aria-hidden="true"></i>{$LNG.tour_again}</a></div></div>
			<div class="ng-set-row is-block" id="ng-gfx">
				<div class="ng-set-txt"><b>{$LNG.op_gfx}</b><small>{$LNG.op_gfx_hint}</small></div>
				<div class="ng-set-seg ng-gfx-seg" role="radiogroup" aria-label="{$LNG.op_gfx}">
					<label><input type="radio" name="gfx_mode" value="auto" checked><span><i class="bi bi-magic" aria-hidden="true"></i>{$LNG.op_gfx_auto}</span></label>
					<label><input type="radio" name="gfx_mode" value="perf"><span><i class="bi bi-lightning-charge" aria-hidden="true"></i>{$LNG.op_gfx_perf}</span></label>
					<label><input type="radio" name="gfx_mode" value="quality"><span><i class="bi bi-gem" aria-hidden="true"></i>{$LNG.op_gfx_quality}</span></label>
					<label><input type="radio" name="gfx_mode" value="eco"><span><i class="bi bi-battery-half" aria-hidden="true"></i>{$LNG.op_gfx_eco}</span></label>
				</div>
				<small class="ng-gfx-say" aria-live="polite" data-auto="{$LNG.op_gfx_auto_say}" data-perf="{$LNG.op_gfx_perf_say}" data-quality="{$LNG.op_gfx_quality_say}" data-eco="{$LNG.op_gfx_eco_say}"></small>
				<script>
				(function () { // kept on the device only, the 3D views read it (pace3d.js)
					var box = document.getElementById('ng-gfx'), say = box.querySelector('.ng-gfx-say'), now = 'auto';
					try { now = localStorage.getItem('ng_gfx') || 'auto'; } catch (e) {}
					function show(v) { var r = box.querySelector('input[value="' + v + '"]') || box.querySelector('input'); r.checked = true; say.textContent = say.getAttribute('data-' + r.value); }
					show(now);
					box.addEventListener('change', function (e) { e.stopPropagation(); try { localStorage.setItem('ng_gfx', e.target.value); } catch (x) {} show(e.target.value); });
				})();
				</script>
			</div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_no3d}</b><small>{$LNG.op_no3d_hint}</small></div><div class="ng-set-ctl"><label class="ng-switch"><input name="no3d" type="checkbox" value="1" {if $no3d}checked{/if}><i></i></label></div></div>
		</section>

		<section class="ng-set-card ng-set-galaxy">
			<span class="ng-set-anchor" id="set-galaxy"></span>
			<h2><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.op_galaxy_settings}</h2>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_spy_probes_number} <i class="bi bi-info-circle ng-set-tip" title="{$LNG.op_spy_probes_number_descrip}"></i></b></div><div class="ng-set-ctl"><input class="ng-set-input is-num" name="spycount" type="number" value="{$spycount}" min="1"></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_max_fleets_messages}</b></div><div class="ng-set-ctl"><input class="ng-set-input is-num" name="fleetactions" type="number" value="{$fleetActions}" min="1" max="99"></div></div>
			<h3><i class="bi bi-hand-index" aria-hidden="true"></i>{$LNG.op_galaxy_icons}</h3>
			<div class="ng-set-chips">
				<label class="ng-set-chip"><input name="galaxySpy" type="checkbox" value="1" {if $galaxySpy == 1}checked{/if}><span><i class="bi bi-eye" aria-hidden="true"></i>{$LNG.op_spy}</span></label>
				<label class="ng-set-chip"><input name="galaxyMessage" type="checkbox" value="1" {if $galaxyMessage == 1}checked{/if}><span><i class="bi bi-envelope" aria-hidden="true"></i>{$LNG.op_write_message}</span></label>
				<label class="ng-set-chip"><input name="galaxyBuddyList" type="checkbox" value="1" {if $galaxyBuddyList == 1}checked{/if}><span><i class="bi bi-person-plus" aria-hidden="true"></i>{$LNG.op_add_to_buddy_list}</span></label>
				<label class="ng-set-chip"><input name="galaxyMissle" type="checkbox" value="1" {if $galaxyMissle == 1}checked{/if}><span><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.op_missile_attack}</span></label>
			</div>
		</section>

		<section class="ng-set-card ng-set-vacation">
			<span class="ng-set-anchor" id="set-vacation"></span>
			<h2><i class="bi bi-airplane" aria-hidden="true"></i>{$LNG.op_vacation_delete_mode}</h2>
			<div class="ng-set-row"><div class="ng-set-txt"><b>{$LNG.op_activate_vacation_mode} <i class="bi bi-info-circle ng-set-tip" title="{$LNG.op_activate_vacation_mode_descrip}"></i></b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="vacation" type="checkbox" value="1"><i></i></label></div></div>
			<div class="ng-set-row is-danger"><div class="ng-set-txt"><b>{$LNG.op_dlte_account} <i class="bi bi-info-circle ng-set-tip" title="{$LNG.op_dlte_account_descrip|sprintf:$delete_days}"></i></b></div><div class="ng-set-ctl"><label class="ng-switch"><input name="delete" type="checkbox" value="1" {if $delete > 0}checked{/if}><i></i></label></div></div>
		</section>

		{if isModuleAvailable($smarty.const.MODULE_BANNER)}
		<section class="ng-set-card ng-set-wide">
			<h2><i class="bi bi-image" aria-hidden="true"></i>{$LNG.ov_userbanner}</h2>
			<img src="userpic.php?id={$userid}&amp;s={$banner_style}" alt="" width="560" height="95" class="ng-set-banner" id="ng-banner-now">
			<div class="ng-set-txt ng-set-sub"><b>{$LNG.ub_style}</b></div>
			<div class="ng-set-banners">
				{foreach $banner_styles as $bs => $bsName}
				<label class="ng-set-bnr"><input type="radio" name="banner_style" value="{$bs}" {if $bs == $banner_style}checked{/if}><img src="userpic.php?id={$userid}&amp;s={$bs}" alt="" width="560" height="95" loading="lazy"><span>{$bsName}</span></label>
				{/foreach}
			</div>
			<script>document.querySelectorAll('input[name="banner_style"]').forEach(function (r) { r.addEventListener('change', function () { var i = document.getElementById('ng-banner-now'); if (i) i.src = 'userpic.php?id={$userid}&s=' + encodeURIComponent(r.value); }); });</script>
			<div class="ng-set-row"><div class="ng-set-txt"><b>HTML</b></div><div class="ng-set-ctl"><input class="ng-set-input" type="text" readonly value='<a href="{$SELF_URL}{if $ref_active}index.php?ref={$userid}{/if}"><img src="{$SELF_URL}userpic.php?id={$userid}"></a>'></div></div>
			<div class="ng-set-row"><div class="ng-set-txt"><b>BBCode</b></div><div class="ng-set-ctl"><input class="ng-set-input" type="text" readonly value="[url={$SELF_URL}{if $ref_active}index.php?ref={$userid}{/if}][img]{$SELF_URL}userpic.php?id={$userid}[/img][/url]"></div></div>
		</section>
		{/if}

		<div class="ng-set-save">
			<span class="ng-set-dirty"><i class="bi bi-dot" aria-hidden="true"></i>{$LNG.op_unsaved}</span>
			<button type="submit" class="ng-set-submit"><i class="bi bi-check2-circle" aria-hidden="true"></i>{$LNG.op_save_changes}</button>
		</div>
	</form>

	{if $settings_top}<div class="ng-set-coupon"><span class="ng-set-anchor" id="set-coupon"></span>{$settings_top nofilter}</div>{/if}

	<section class="ng-push ng-set-card ng-set-push" id="ng-push" data-ok="{if $push_ok}1{else}0{/if}"
		data-t-on="{$LNG.push_device_on}" data-t-off="{$LNG.push_device_off}" data-t-enable="{$LNG.push_enable}" data-t-disable="{$LNG.push_disable}"
		data-t-denied="{$LNG.push_denied}" data-t-unsupported="{$LNG.push_unsupported}" data-t-ios="{$LNG.push_ios}" data-t-server="{$LNG.push_server}"
		data-t-saved="{$LNG.push_saved}" data-t-none="{$LNG.push_test_none}">
		<span class="ng-set-anchor" id="set-push"></span>
		<header class="ng-push-head">
			<i class="bi bi-bell" aria-hidden="true"></i>
			<div><h2>{$LNG.push_title}</h2><span class="ng-push-state" data-state>…</span></div>
			<div class="ng-push-acts">
				<button type="button" class="ng-push-btn is-main" data-toggle disabled>{$LNG.push_enable}</button>
				<button type="button" class="ng-push-btn" data-test hidden><i class="bi bi-send" aria-hidden="true"></i> {$LNG.push_test}</button>
			</div>
		</header>
		<p class="ng-push-note" data-note hidden></p>
		<div class="ng-push-body">
			<h3>{$LNG.push_events}</h3>
			<div class="ng-push-events">
				{foreach $push_events as $ev => $e}
				<label class="ng-push-ev"><input type="checkbox" name="push_ev" value="{$ev}"{if $e.on} checked{/if}><span><i class="bi {$e.icon}" aria-hidden="true"></i>{$e.label}</span></label>
				{/foreach}
			</div>
			<div class="ng-push-quiet">
				<span><i class="bi bi-moon-stars" aria-hidden="true"></i> {$LNG.push_quiet}</span>
				<select class="form-select" name="push_qf"><option value="-1">{$LNG.push_quiet_off}</option>{foreach $push_hours as $h}<option value="{$h}"{if $push_prefs.quiet_from == $h} selected{/if}>{$h|string_format:"%02d"}:00</option>{/foreach}</select>
				<span>{$LNG.push_quiet_to}</span>
				<select class="form-select" name="push_qt"><option value="-1">{$LNG.push_quiet_off}</option>{foreach $push_hours as $h}<option value="{$h}"{if $push_prefs.quiet_to == $h} selected{/if}>{$h|string_format:"%02d"}:00</option>{/foreach}</select>
				<label class="ng-push-check"><input type="checkbox" name="push_qa"{if $push_prefs.quiet_attacks} checked{/if}> {$LNG.push_quiet_attacks}</label>
			</div>
			<span class="ng-push-saved" data-saved hidden><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.push_saved}</span>
		</div>
	</section>
	<script>
	(function () {
		var box = document.getElementById('ng-push'); if (!box) return;
		var T = box.dataset, btn = box.querySelector('[data-toggle]'), test = box.querySelector('[data-test]'), state = box.querySelector('[data-state]'), note = box.querySelector('[data-note]');
		var supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
		var standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone;
		var ios = /iPhone|iPad|iPod/.test(navigator.userAgent);
		function say(t) { note.hidden = !t; note.textContent = t || ''; }
		function post(mode, data) {
			return fetch('game.php?page=push&mode=' + mode, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data || { }) }).then(function (r) { return r.json(); });
		}
		function b64(s) { s = s.replace(/-/g, '+').replace(/_/g, '/'); while (s.length % 4) s += '='; var raw = atob(s), out = new Uint8Array(raw.length); for (var i = 0; i < raw.length; i++) out[i] = raw.charCodeAt(i); return out; }
		function reg() { return window.ngWorker().then(function () { return navigator.serviceWorker.ready; }); }
		function show(sub) {
			var on = !!sub;
			box.classList.toggle('is-on', on);
			state.textContent = on ? T.tOn : T.tOff;
			btn.textContent = on ? T.tDisable : T.tEnable;
			btn.disabled = false; test.hidden = !on;
		}
		if (T.ok !== '1') { state.textContent = T.tOff; say(T.tServer); return; }
		if (!supported) { state.textContent = T.tOff; say(ios && !standalone ? T.tIos : T.tUnsupported); return; }
		if (Notification.permission === 'denied') say(T.tDenied);
		reg().then(function (r) { return r.pushManager.getSubscription(); }).then(show).catch(function () { show(null); });
		btn.addEventListener('click', function () {
			btn.disabled = true; say('');
			reg().then(function (r) {
				return r.pushManager.getSubscription().then(function (sub) {
					if (sub) return sub.unsubscribe().then(function () { return post('unsubscribe', { endpoint: sub.endpoint }); }).then(function () { show(null); });
					return Notification.requestPermission().then(function (p) {
						if (p !== 'granted') { say(T.tDenied); show(null); return; }
						return fetch('game.php?page=push', { credentials: 'same-origin' }).then(function (x) { return x.json(); }).then(function (k) {
							if (!k.ok) { say(T.tServer); show(null); return; }
							return r.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: b64(k.key) }).then(function (s) {
								return post('subscribe', s.toJSON()).then(function (res) { show(res.ok ? s : null); });
							});
						});
					});
				});
			}).catch(function () { say(T.tUnsupported); show(null); });
		});
		test.addEventListener('click', function () { test.disabled = true; post('test').then(function (r) { test.disabled = false; if (!r.ok) say(T.tNone); }); });
		var savedT;
		function save() {
			var ev = [].map.call(box.querySelectorAll('[name=push_ev]:checked'), function (i) { return i.value; });
			post('prefs', { events: ev, quiet_from: +box.querySelector('[name=push_qf]').value, quiet_to: +box.querySelector('[name=push_qt]').value, quiet_attacks: box.querySelector('[name=push_qa]').checked })
				.then(function () { var s = box.querySelector('[data-saved]'); s.hidden = false; clearTimeout(savedT); savedT = setTimeout(function () { s.hidden = true; }, 1600); });
		}
		box.querySelectorAll('input, select').forEach(function (el) { el.addEventListener('change', save); });
	})();
	</script>
	</div>
</div>
<script>
(function () {
	var root = document.getElementById('ng-set'); if (!root) return;
	var form = document.getElementById('ng-set-form'), save = root.querySelector('.ng-set-save');
	// every setting saves itself the moment it changes; name, e-mail and password wait for the button
	var ACCOUNT = /^(username|email|password|newpassword2?)$/, RELOAD = /^(language|vacation|stealth_mode|immersive_mode|no3d|user_background_image)$/;
	var T = form.dataset, timer = null, pending = { }, busy = false;
	var pop = document.createElement('div'); pop.className = 'ng-set-toast'; pop.setAttribute('role', 'status'); document.body.appendChild(pop);
	var popT;
	function say(text, ok) {
		pop.innerHTML = '<i class="bi ' + (ok ? 'bi-check2-circle' : 'bi-exclamation-triangle') + '" aria-hidden="true"></i>';
		pop.appendChild(document.createTextNode(text));
		pop.className = 'ng-set-toast is-on ' + (ok ? 'is-ok' : 'is-bad');
		clearTimeout(popT); popT = setTimeout(function () { pop.classList.remove('is-on'); }, ok ? 1800 : 4500);
	}
	function data(withAccount) {
		var fd = new FormData(form);
		fd.set('ajax', '1');
		if (!withAccount) {
			['password', 'newpassword', 'newpassword2'].forEach(function (n) { fd.delete(n); });
			['username', 'email'].forEach(function (n) { var el = form.elements[n]; if (el && el.tagName === 'INPUT') fd.set(n, el.defaultValue); });
		}
		return fd;
	}
	function send(withAccount, reload) {
		if (busy) { pending.again = true; pending.reload = pending.reload || reload; return Promise.resolve(); }
		busy = true;
		return fetch('game.php?page=settings', { method: 'POST', credentials: 'same-origin', body: data(withAccount), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				say(res.msg || '', !!res.ok);
				if (res.ok && withAccount) {
					['password', 'newpassword', 'newpassword2'].forEach(function (n) { if (form.elements[n]) form.elements[n].value = ''; });
					var name = form.elements.username, mail = form.elements.email;
					if (name && name.tagName === 'INPUT' && name.value !== name.defaultValue) reload = true;
					if (mail) mail.defaultValue = mail.value;
					save.classList.remove('is-dirty');
				}
				if (res.ok && reload) setTimeout(function () { location.reload(); }, 600);
			})
			.catch(function () { location.reload(); })
			.then(function () {
				busy = false;
				if (pending.again) { var r = pending.reload; pending = { }; send(false, r); }
			});
	}
	function ask(el) {
		if (!el.checked || (el.name !== 'vacation' && el.name !== 'delete') || !window.Dialog || !Dialog.ask) return Promise.resolve(true);
		var vac = el.name === 'vacation';
		return Dialog.ask({ icon: vac ? 'bi-airplane' : 'bi-trash3', title: vac ? T.tVac : T.tDel, html: '<p class="ng-ask-lead">' + (vac ? T.tVacHint : T.tDelHint) + '</p>',
			ok: vac ? T.tVac : T.tDel, cancel: T.tCancel, danger: true });
	}
	form.addEventListener('input', function (e) { if (ACCOUNT.test(e.target.name || '')) save.classList.add('is-dirty'); });
	form.addEventListener('change', function (e) {
		var el = e.target, n = el.name || '';
		if (!n || el.closest('.ng-push') || ACCOUNT.test(n)) return;
		ask(el).then(function (yes) {
			if (!yes) { el.checked = false; return; }
			var reload = RELOAD.test(n);
			clearTimeout(timer);
			timer = setTimeout(function () { send(false, reload); }, el.type === 'color' ? 150 : 250);
		});
	});
	form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); send(true, false); });
	var links = root.querySelectorAll('.ng-set-nav a');
	links.forEach(function (a) { a.addEventListener('click', function (e) { var t = document.getElementById(a.getAttribute('href').slice(1)); if (!t) return; e.preventDefault(); t.parentElement.scrollIntoView({ behavior: 'smooth', block: 'start' }); }); });
	var cards = [].slice.call(root.querySelectorAll('.ng-set-anchor'));
	function mark() {
		var cur = cards[0], best = -1e9;
		cards.forEach(function (c) { var top = c.parentElement.getBoundingClientRect().top; if (top < 180 && top > best) { best = top; cur = c; } });
		links.forEach(function (a) { a.classList.toggle('is-on', cur && a.getAttribute('href') === '#' + cur.id); });
	}
	window.addEventListener('scroll', mark, { passive: true }); mark();
})();
</script>
{/block}
