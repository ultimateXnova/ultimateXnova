{block name="content"}
<div class="adm-page adm-info">
<div class="adm-page-head adm-info-head">
	<h2>{$LNG.ad_infos_title}</h2>
	<button type="button" class="btn adm-info-copy" onclick="admInfoCopy(this)"><i class="bi bi-clipboard" aria-hidden="true"></i> <span>{$LNG.ad_infos_copy}</span></button>
</div>

<div class="adm-tiles">
	<div class="adm-tile"><i class="bi bi-filetype-php" aria-hidden="true"></i><span class="adm-tile-value">{$php_version}</span><span class="adm-tile-label">PHP</span></div>
	<div class="adm-tile"><i class="bi bi-database" aria-hidden="true"></i><span class="adm-tile-value">{$mysql_server_version}</span><span class="adm-tile-label">MySQL</span></div>
	<div class="adm-tile"><i class="bi bi-layers" aria-hidden="true"></i><span class="adm-tile-value">{$db_version}</span><span class="adm-tile-label">{$LNG.ad_infos_db_version}</span></div>
	<div class="adm-tile{if $errorloglines > 0} is-alert{/if}"><i class="bi bi-bug" aria-hidden="true"></i><span class="adm-tile-value">{$errorloglines}</span><span class="adm-tile-label">{$LNG.ad_infos_error_log}</span></div>
</div>

<div class="adm-grid">
	<section class="adm-panel">
		<h3><i class="bi bi-stars" aria-hidden="true"></i> {$LNG.pa_y_care}</h3>
		<form class="pa-inline" method="post" action="admin.php?page=infos"><input type="hidden" name="token" value="{$adm_token}">
			<button class="btn" type="submit" formaction="admin.php?page=infos&amp;mode=clearCache"><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_y_cache}</button>
			<button class="btn" type="submit" formaction="admin.php?page=infos&amp;mode=updateStats"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> {$LNG.pa_y_stats}</button>
		</form>
	</section>
	<section class="adm-panel">
		<h3><i class="bi bi-hdd-network" aria-hidden="true"></i> {$LNG.ad_infos_server}</h3>
		<dl class="adm-kv">
			<dt>{$LNG.ad_infos_server_infos}</dt><dd>{$info}</dd>
			<dt>{$LNG.ad_infos_php_version}</dt><dd>{$php_version} <small>{$php_api_version}</small></dd>
			<dt>{$LNG.ad_infos_memory_limit}</dt><dd>{$memory}</dd>
			<dt>{$LNG.ad_infos_timezone}</dt><dd>{$php_tz} / {$conf_tz} / {$user_tz}</dd>
			<dt>{$LNG.ad_infos_error_log}</dt><dd>{$errorlog} <span class="adm-badge{if $log_errors == $LNG.ad_infos_active} is-ok{/if}">{$log_errors}</span></dd>
		</dl>
	</section>
	<section class="adm-panel">
		<h3><i class="bi bi-database" aria-hidden="true"></i> MySQL</h3>
		<dl class="adm-kv">
			<dt>{$LNG.ad_infos_mysql_server_version}</dt><dd>{$mysql_server_version}</dd>
			<dt>{$LNG.ad_infos_mysql_cli_version}</dt><dd>{$mysql_client_version}</dd>
			<dt>{$LNG.ad_infos_db_version}</dt><dd>{$db_version}</dd>
		</dl>
		<h3 class="adm-info-sub"><i class="bi bi-plug" aria-hidden="true"></i> {$LNG.ad_infos_ext}</h3>
		<div class="adm-info-flags">
			{foreach $info_flags as $k => $v}
			<span class="adm-badge {if $v[0] == $v[1]}is-ok{else}is-bad{/if}" title="{if $v[0]}{$LNG.ad_infos_yes}{else}{$LNG.ad_infos_no}{/if}"><i class="bi {if $v[0]}bi-check-lg{else}bi-x-lg{/if}" aria-hidden="true"></i> {$k}</span>
			{/foreach}
		</div>
	</section>
	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi bi-controller" aria-hidden="true"></i> {$LNG.ad_infos_game}</h3>
		<dl class="adm-kv">
			<dt>{$LNG.ad_infos_game_version}</dt><dd>{$game_version}</dd>
			<dt>{$LNG.ad_infos_game_address}</dt><dd>http://{$root}/</dd>
			<dt>{$LNG.ad_infos_game_pfad}</dt><dd>http://{$gameroot}/index.php</dd>
			<dt>{$LNG.ad_infos_browser}</dt><dd class="adm-kv-small">{$browser}</dd>
		</dl>
	</section>
</div>
<p class="adm-note">{$info_information}</p>
</div>
<script>
function admInfoCopy(btn) {
	var out = [];
	document.querySelectorAll('.adm-info .adm-panel').forEach(function (p) {
		out.push('-- ' + p.querySelector('h3').textContent.trim() + ' --');
		p.querySelectorAll('dt').forEach(function (dt) { out.push(dt.textContent.trim() + ': ' + dt.nextElementSibling.textContent.replace(/\s+/g, ' ').trim()); });
		var f = p.querySelectorAll('.adm-info-flags .adm-badge');
		f.forEach(function (b) { out.push(b.textContent.trim() + ': ' + b.title); });
		out.push('');
	});
	navigator.clipboard.writeText(out.join('\n')).then(function () {
		var s = btn.querySelector('span'), t = s.textContent; s.textContent = '{$LNG.ad_infos_copied|escape:"javascript"}'; btn.classList.add('is-done');
		setTimeout(function () { s.textContent = t; btn.classList.remove('is-done'); }, 1800);
	});
}
</script>
{/block}
