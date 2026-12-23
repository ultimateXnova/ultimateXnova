{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.bk_title}</h2>
</div>

{if $bk_msg != ''}
	{assign var="bk_msg_key" value="bk_msg_`$bk_msg`"}
	<div class="alert {if $bk_msg == 'failed' || $bk_msg == 'partial'}alert-danger{else}alert-success{/if}">{$LNG.$bk_msg_key|default:$bk_msg}</div>
{/if}

<div class="adm-tiles">
	<div class="adm-tile"><span class="adm-tile-value">{count($bk_files)}</span><span class="adm-tile-label">{$LNG.bk_tile_local}</span></div>
	<div class="adm-tile"><span class="adm-tile-value">{if $bk.last_run > 0}{$bk.last_run|date_format:'%d.%m. %H:%M'}{else}–{/if}</span><span class="adm-tile-label">{$LNG.bk_tile_last}</span></div>
	<div class="adm-tile"><span class="adm-tile-value">{if $bk_next > 0}{$bk_next|date_format:'%d.%m. %H:%M'}{else}{$LNG.bk_off}{/if}</span><span class="adm-tile-label">{$LNG.bk_tile_next}</span></div>
	<div class="adm-tile"><span class="adm-tile-value">{(($bk.sftp_active|default:0) + ($bk.s3_active|default:0) + ($bk.dav_active|default:0))}</span><span class="adm-tile-label">{$LNG.bk_tile_targets}</span></div>
</div>

{if $bk_last}
<div class="adm-panel adm-panel-wide adm-bk-last">
	<strong>{$LNG.bk_last_result}</strong> {$bk_last.file|escape} · {($bk_last.size / 1024)|number_format:0:',':'.'} KB ·
	{foreach $bk_last.targets as $target => $result}
		<span class="adm-badge {if $result == 'ok'}is-ok{/if}" title="{$result|escape}">{$LNG["bk_target_`$target`"]|default:$target}: {if $result == 'ok'}OK{else}{$LNG.bk_error}{/if}</span>
	{/foreach}
	{foreach $bk_last.targets as $target => $result}{if $result != 'ok'}<p class="adm-note is-warn">{$target}: {$result|escape}</p>{/if}{/foreach}
</div>
{/if}

<form action="admin.php?page=backup&amp;mode=save" method="post" autocomplete="off">
<div class="adm-grid">
	<section class="adm-panel">
		<h3><i class="bi bi-clock-history" aria-hidden="true"></i> {$LNG.bk_schedule}</h3>
		<div class="adm-form">
			<label title="{$LNG.bk_interval_hint}"><span class="adm-label">{$LNG.bk_interval} <i class="bi bi-question-circle adm-hint" aria-hidden="true"></i></span>
				<input class="form-control" type="number" name="interval_hours" min="0" max="720" value="{$bk.interval_hours}"></label>
			<label title="{$LNG.bk_keep_hint}"><span class="adm-label">{$LNG.bk_keep} <i class="bi bi-question-circle adm-hint" aria-hidden="true"></i></span>
				<input class="form-control" type="number" name="keep_local" min="1" max="365" value="{$bk.keep_local}"></label>
		</div>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-hdd-network" aria-hidden="true"></i> SFTP / FTP</h3>
		<div class="adm-form">
			<label class="adm-check"><input type="checkbox" name="sftp_active" {if $bk.sftp_active}checked{/if}> {$LNG.bk_use_target}</label>
			<span class="adm-inline">
				<label>{$LNG.bk_protocol}
					<select class="form-control" name="sftp_protocol">
						<option value="sftp" {if $bk.sftp_protocol == 'sftp'}selected{/if} {if !$bk_support.sftp}disabled{/if}>SFTP (SSH)</option>
						<option value="ftps" {if $bk.sftp_protocol == 'ftps'}selected{/if} {if !$bk_support.ftps}disabled{/if}>FTPS</option>
						<option value="ftp" {if $bk.sftp_protocol == 'ftp'}selected{/if} {if !$bk_support.ftp}disabled{/if}>FTP ({$LNG.bk_unencrypted})</option>
					</select></label>
				<label>{$LNG.bk_port}
					<input class="form-control" type="number" name="sftp_port" min="1" max="65535" value="{$bk.sftp_port}"></label>
			</span>
			<label>{$LNG.bk_host}<input class="form-control" type="text" name="sftp_host" value="{$bk.sftp_host|escape}" placeholder="backup.example.com"></label>
			<label>{$LNG.bk_user}<input class="form-control" type="text" name="sftp_user" value="{$bk.sftp_user|escape}"></label>
			<label>{$LNG.bk_pass} <small>{if $bk_secret.sftp_pass}{$LNG.bk_stored}{/if}</small>
				<input class="form-control" type="password" name="sftp_pass" value="" placeholder="{if $bk_secret.sftp_pass}••••••••{/if}" autocomplete="new-password"></label>
			<label>{$LNG.bk_path}<input class="form-control" type="text" name="sftp_path" value="{$bk.sftp_path|escape}"></label>
			<label title="{$LNG.bk_hostkey_hint}"><span class="adm-label">{$LNG.bk_hostkey} <i class="bi bi-question-circle adm-hint" aria-hidden="true"></i></span>
				<input class="form-control" type="text" name="sftp_hostkey" value="{$bk.sftp_hostkey|escape}" placeholder="a1:b2:c3:…"></label>
		</div>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-bucket" aria-hidden="true"></i> S3</h3>
		<div class="adm-form">
			<label class="adm-check"><input type="checkbox" name="s3_active" {if $bk.s3_active}checked{/if}> {$LNG.bk_use_target}</label>
			<label title="{$LNG.bk_s3_endpoint_hint}"><span class="adm-label">{$LNG.bk_s3_endpoint} <i class="bi bi-question-circle adm-hint" aria-hidden="true"></i></span>
				<input class="form-control" type="url" name="s3_endpoint" value="{$bk.s3_endpoint|escape}" placeholder="https://s3.eu-central-1.amazonaws.com"></label>
			<span class="adm-inline">
				<label>{$LNG.bk_s3_region}<input class="form-control" type="text" name="s3_region" value="{$bk.s3_region|escape}" placeholder="eu-central-1"></label>
				<label>{$LNG.bk_s3_bucket}<input class="form-control" type="text" name="s3_bucket" value="{$bk.s3_bucket|escape}"></label>
			</span>
			<label>{$LNG.bk_s3_prefix}<input class="form-control" type="text" name="s3_prefix" value="{$bk.s3_prefix|escape}"></label>
			<label>{$LNG.bk_s3_key}<input class="form-control" type="text" name="s3_key" value="{$bk.s3_key|escape}"></label>
			<label>{$LNG.bk_s3_secret} <small>{if $bk_secret.s3_secret}{$LNG.bk_stored}{/if}</small>
				<input class="form-control" type="password" name="s3_secret" value="" placeholder="{if $bk_secret.s3_secret}••••••••{/if}" autocomplete="new-password"></label>
		</div>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> WebDAV</h3>
		<div class="adm-form">
			<label class="adm-check"><input type="checkbox" name="dav_active" {if $bk.dav_active}checked{/if}> {$LNG.bk_use_target}</label>
			<label>{$LNG.bk_dav_url}<input class="form-control" type="url" name="dav_url" value="{$bk.dav_url|escape}" placeholder="https://cloud.example.com/remote.php/dav/files/user/backups"></label>
			<label>{$LNG.bk_user}<input class="form-control" type="text" name="dav_user" value="{$bk.dav_user|escape}"></label>
			<label>{$LNG.bk_pass} <small>{if $bk_secret.dav_pass}{$LNG.bk_stored}{/if}</small>
				<input class="form-control" type="password" name="dav_pass" value="" placeholder="{if $bk_secret.dav_pass}••••••••{/if}" autocomplete="new-password"></label>
		</div>
	</section>
</div>
<div class="adm-form-actions">
	<button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button>
	<a class="btn btn-secondary" href="admin.php?page=backup&amp;mode=run"><i class="bi bi-play-fill" aria-hidden="true"></i> {$LNG.bk_run_now}</a>
</div>
</form>

<section class="adm-panel adm-panel-wide">
	<h3><i class="bi bi-archive" aria-hidden="true"></i> {$LNG.bk_files} ({count($bk_files)})</h3>
	{if empty($bk_files)}
		<p class="adm-note">{$LNG.bk_none}</p>
	{else}
	<table class="table table-dark">
		<thead><tr><th>{$LNG.bk_col_file}</th><th>{$LNG.bk_col_date}</th><th>{$LNG.bk_col_size}</th><th></th></tr></thead>
		<tbody>
		{foreach $bk_files as $f}
			<tr>
				<td>{$f.name}</td>
				<td>{$f.time|date_format:'%d.%m.%Y %H:%M'}</td>
				<td>{($f.size / 1024)|number_format:0:',':'.'} KB</td>
				<td class="adm-actions">
					<a class="btn btn-secondary btn-sm" href="admin.php?page=backup&amp;mode=download&amp;file={$f.name|escape:'url'}" title="{$LNG.bk_download}"><i class="bi bi-download" aria-hidden="true"></i></a>
					<a class="btn btn-danger btn-sm" href="admin.php?page=backup&amp;mode=delete&amp;file={$f.name|escape:'url'}" title="{$LNG.bk_delete}" onclick="return confirm({$LNG.bk_delete_confirm|json_encode|escape:'html'});"><i class="bi bi-trash3" aria-hidden="true"></i></a>
				</td>
			</tr>
		{/foreach}
		</tbody>
	</table>
	{/if}
</section>
</div>
{/block}
