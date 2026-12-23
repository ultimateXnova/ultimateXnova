{block name="content"}
{assign var="act" value="admin.php?page=players&amp;mode="}
<div class="adm-page"><div class="adm-grid">
	<div class="adm-panel">
		<h3><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.pa_player}</h3>
		<form class="adm-form" method="post" action="{$act}createPlayer" autocomplete="off"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.adm_username}<input class="form-control" name="name" maxlength="32" required></label>
			<label>{$LNG.pa_mail}<input class="form-control" type="email" name="email" maxlength="64" required></label>
			<label>{$LNG.pa_password}<input class="form-control" type="text" name="password" required><small>{$pw_hint}</small></label>
			<label>{$LNG.pa_coords}<input class="form-control" name="coords" pattern="\d+:\d+:\d+" placeholder="{$LNG.pa_auto}"><small>1:1:1 – {$max_g}:{$max_s}:{$max_p}</small></label>
			<label>{$LNG.pa_lang}<select class="form-control" name="lang">{html_options options=$langs selected=$lang_now}</select></label>
			{if $ranks|count > 1}<label>{$LNG.pa_rank}<select class="form-control" name="rank">{html_options options=$ranks selected=0}</select></label>{/if}
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.pa_create}</button></div>
		</form>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-globe" aria-hidden="true"></i> {$LNG.pa_planet}</h3>
		<form class="adm-form" method="post" action="{$act}createPlanet" autocomplete="off"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_owner}<input class="form-control" name="owner" value="{$for}" placeholder="{$LNG.pa_name_or_id}" required></label>
			<label>{$LNG.pa_coords}<input class="form-control" name="coords" pattern="\d+:\d+:\d+" placeholder="1:1:1" required></label>
			<label>{$LNG.pa_name}<input class="form-control" name="name" maxlength="20" placeholder="{$LNG.pa_auto}"></label>
			<label>{$LNG.pa_fields}<input class="form-control" type="number" name="fields" min="0" max="65535" placeholder="{$LNG.pa_auto}"></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.pa_create}</button></div>
		</form>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-moon" aria-hidden="true"></i> {$LNG.pa_moon}</h3>
		<form class="adm-form" method="post" action="{$act}createMoon" autocomplete="off"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_coords}<input class="form-control" name="coords" value="{$at}" pattern="\d+:\d+:\d+" placeholder="1:1:1" required></label>
			<label>{$LNG.pa_name}<input class="form-control" name="name" maxlength="20" placeholder="{$LNG.pa_auto}"></label>
			<label>{$LNG.pa_diameter}<input class="form-control" type="number" name="diameter" min="0" max="20000" placeholder="{$LNG.pa_auto}"></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.pa_create}</button></div>
		</form>
	</div>
</div></div>
{/block}
