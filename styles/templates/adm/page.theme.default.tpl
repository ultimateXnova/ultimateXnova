{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.theme_adm_title}</h2>
</div>
{if $theme_msg == 'saved'}<div class="alert alert-success">{$LNG.sec_msg_saved}</div>
{elseif $theme_msg == 'upload_failed'}<div class="alert alert-danger">{$LNG.theme_adm_upload_failed|sprintf:$theme_upload_max}</div>{/if}

<form action="admin.php?page=theme&amp;mode=save" method="post" enctype="multipart/form-data">
<div class="adm-grid">
	<section class="adm-panel">
		<h3><i class="bi bi-palette" aria-hidden="true"></i> {$LNG.theme_adm_color}</h3>
		<div class="adm-form">
			<div class="ng-swatches" role="radiogroup" aria-label="{$LNG.theme_adm_color}">
			{foreach $theme_presets as $color => $name}
				<label class="ng-swatch" title="{$name}">
					<input type="radio" name="theme_preset" value="{$color}" {if $color == $theme_color}checked{/if}
						onchange="document.getElementById('themeColor').value=this.value;ngThemePreview(this.value);">
					<span style="--sw:{$color}"></span>
					<small>{$name}</small>
				</label>
			{/foreach}
			</div>
			<label>{$LNG.theme_adm_custom}
				<span class="ng-colorpick">
					<input id="themeColor" type="color" name="theme_color" value="{$theme_color}" oninput="ngThemePreview(this.value);document.querySelectorAll('input[name=theme_preset]').forEach(r=>r.checked=r.value===this.value);">
					<code id="themeColorText">{$theme_color}</code>
				</span>
			</label>
		</div>
	</section>
	<section class="adm-panel">
		<h3><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> {$LNG.theme_adm_login}</h3>
		<div class="adm-form">
			<label class="adm-check"><input type="checkbox" name="login_same" value="1" {if !$theme_login}checked{/if}
				onchange="document.getElementById('loginColorRow').hidden=this.checked;"> {$LNG.theme_adm_login_same}</label>
			<div id="loginColorRow" {if !$theme_login}hidden{/if}>
				<div class="ng-swatches" role="radiogroup" aria-label="{$LNG.theme_adm_login}">
				{foreach $theme_presets as $color => $name}
					<label class="ng-swatch" title="{$name}">
						<input type="radio" name="login_preset" value="{$color}" {if $color == $theme_login}checked{/if}
							onchange="document.getElementById('loginColor').value=this.value;">
						<span style="--sw:{$color}"></span>
						<small>{$name}</small>
					</label>
				{/foreach}
				</div>
				<label>{$LNG.theme_adm_custom}
					<span class="ng-colorpick">
						<input id="loginColor" type="color" name="login_theme_color" value="{$theme_login|default:$theme_color}" oninput="document.querySelectorAll('input[name=login_preset]').forEach(r=>r.checked=r.value===this.value);">
					</span>
				</label>
			</div>
		</div>
	</section>
	<section class="adm-panel">
		<h3><i class="bi bi-person-gear" aria-hidden="true"></i> {$LNG.theme_adm_players}</h3>
		<div class="adm-form">
			<label class="adm-check"><input type="checkbox" name="theme_user_choice" value="1" {if $theme_user}checked{/if}> {$LNG.theme_adm_user_choice}</label>
			<label class="adm-check"><input type="checkbox" name="reset_players" value="1"> {$LNG.theme_adm_reset}</label>
		</div>
	</section>
</div>
{$theme_extra}
<section class="adm-panel adm-panel-wide">
	<h3><i class="bi bi-image" aria-hidden="true"></i> {$LNG.theme_adm_bg}</h3>
	<div class="ng-bg-picks" role="radiogroup" aria-label="{$LNG.theme_adm_bg}" data-dir="./{$theme_bg_dir}" data-map='{$theme_bg_map|json_encode}'>
		<label class="ng-bg-pick is-3d">
			<input type="radio" name="theme_bg" value="space3d" {if $theme_bg == 'space3d'}checked{/if}>
			<img src="./{$theme_bg_dir}{$theme_space3d}.webp" alt="">
			<span><i class="bi bi-badge-3d" aria-hidden="true"></i> {$LNG.theme_adm_bg_3d}</span>
		</label>
		<label class="ng-bg-pick">
			<input type="radio" name="theme_bg" value="" {if $theme_bg == ''}checked{/if}>
			<img id="bgAutoImg" src="./{$theme_bg_dir}{$theme_bg_auto}.webp" alt="">
			<span><i class="bi bi-magic" aria-hidden="true"></i> {$LNG.theme_adm_bg_auto}</span>
		</label>
		{foreach $theme_bg_list as $bg}
		<label class="ng-bg-pick">
			<input type="radio" name="theme_bg" value="{$bg}" {if $theme_bg == $bg}checked{/if}>
			<img src="./{$theme_bg_dir}{$bg}.webp" alt="" loading="lazy">
			<span>{$LNG["theme_bg_`$bg`"]|default:$bg}</span>
		</label>
		{/foreach}
		<label class="ng-bg-pick is-upload">
			<input type="radio" name="theme_bg" value="custom" {if $theme_bg == 'custom'}checked{/if} {if !$theme_bg_custom}disabled{/if}>
			{if $theme_bg_custom}<img id="bgCustomImg" src="./{$theme_bg_custom}" alt="">{else}<img id="bgCustomImg" alt="" hidden><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>{/if}
			<span>{$LNG.theme_adm_bg_custom}</span>
		</label>
	</div>
	<label class="adm-upload">{$LNG.theme_adm_bg_upload} <small>{$LNG.theme_adm_bg_upload_hint|sprintf:$theme_upload_max}</small>
		<input class="form-control" type="file" name="theme_bg_file" accept="image/jpeg,image/png,image/webp" id="bgFile">
	</label>
</section>
<div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button></div>
</form>
<script>
(function () {
	var picks = document.querySelector('.ng-bg-picks'), map = JSON.parse(picks.dataset.map), dir = picks.dataset.dir;
	function show(src) { document.documentElement.style.setProperty('background-image', 'url("' + src + '")', 'important'); }
	function current() {
		var r = picks.querySelector('input:checked'); if (!r) return;
		var img = r.parentNode.querySelector('img');
		if (img && img.getAttribute('src')) show(img.getAttribute('src'));
	}
	// the "by colour" thumbnail follows the colour picker
	document.getElementById('themeColor').addEventListener('input', function () {
		var c = this.value.toLowerCase(), bg = map[c];
		if (bg) { document.getElementById('bgAutoImg').src = dir + bg + '.webp'; current(); }
	});
	picks.addEventListener('change', current);
	document.getElementById('bgFile').addEventListener('change', function () {
		if (!this.files[0]) return;
		var img = document.getElementById('bgCustomImg'), radio = img.parentNode.querySelector('input');
		img.src = URL.createObjectURL(this.files[0]); img.hidden = false;
		radio.disabled = false; radio.checked = true; current();
	});
})();
</script>
</div>
<script src="./scripts/game/theme.js?v=1"></script>
{/block}
