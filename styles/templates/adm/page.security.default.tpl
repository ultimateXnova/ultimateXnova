{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.sec_title}</h2>
</div>

{if $sec_msg != ''}
	{assign var="sec_msg_key" value="sec_msg_`$sec_msg`"}
	<div class="alert {if $sec_msg == 'testfail'}alert-danger{else}alert-success{/if}">{$LNG.$sec_msg_key|default:$sec_msg}</div>
{/if}

<div class="adm-tiles">
	<div class="adm-tile"><span class="adm-tile-value">{$sec.pw_min_len}</span><span class="adm-tile-label">{$LNG.sec_tile_len}</span></div>
	<div class="adm-tile"><span class="adm-tile-value">{$twofa_users}</span><span class="adm-tile-label">{$LNG.sec_tile_twofa}</span></div>
	<div class="adm-tile{if $locked_now > 0} is-alert{/if}"><span class="adm-tile-value">{$locked_now}</span><span class="adm-tile-label">{$LNG.sec_tile_locked}</span></div>
	<div class="adm-tile{if !$smtp.mail_active} is-alert{/if}"><span class="adm-tile-value"><i class="bi {if $smtp.mail_active}bi-envelope-check{else}bi-envelope-slash{/if}" aria-hidden="true"></i></span><span class="adm-tile-label">{if $smtp.mail_active}{$LNG.sec_tile_mail_on}{else}{$LNG.sec_tile_mail_off}{/if}</span></div>
</div>

<div class="adm-grid">
	<section class="adm-panel">
		<h3><i class="bi bi-key" aria-hidden="true"></i> {$LNG.sec_rules}</h3>
		<form action="admin.php?page=security&amp;mode=saveRules" method="post" class="adm-form">
			<label>{$LNG.sec_min_len}
				<input class="form-control" type="number" name="pw_min_len" min="6" max="64" value="{$sec.pw_min_len}"></label>
			<label class="adm-check"><input type="checkbox" name="pw_mixed" {if $sec.pw_mixed}checked{/if}> {$LNG.sec_mixed}</label>
			<label class="adm-check"><input type="checkbox" name="pw_common" {if $sec.pw_common}checked{/if}> {$LNG.sec_common}</label>

			<h4>{$LNG.sec_lockout}</h4>
			<label title="{$LNG.sec_max_fail_hint}"><span class="adm-label">{$LNG.sec_max_fail} <i class="bi bi-question-circle adm-hint" aria-hidden="true"></i></span>
				<input class="form-control" type="number" name="max_failures" min="0" max="50" value="{$sec.max_failures}"></label>
			<label>{$LNG.sec_lock_minutes}
				<input class="form-control" type="number" name="lock_minutes" min="1" max="1440" value="{$sec.lock_minutes}"></label>

			<h4>{$LNG.sec_twofa}</h4>
			<label class="adm-check"><input type="checkbox" name="twofa_players" {if $sec.twofa_players}checked{/if}> {$LNG.sec_twofa_players}</label>
			<label class="adm-check"><input type="checkbox" name="twofa_staff" {if $sec.twofa_staff}checked{/if}> {$LNG.sec_twofa_staff}</label>
			{if !$smtp.mail_active}<p class="adm-note is-warn"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$LNG.sec_twofa_needs_mail}</p>{/if}

			<div class="adm-form-actions">
				<button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button>
				{if $locked_now > 0}<a class="btn btn-secondary" href="admin.php?page=security&amp;mode=unlockAll"><i class="bi bi-unlock" aria-hidden="true"></i> {$LNG.sec_unlock_all}</a>{/if}
			</div>
		</form>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-envelope-at" aria-hidden="true"></i> {$LNG.sec_mail}</h3>
		<form action="admin.php?page=security&amp;mode=saveMail" method="post" class="adm-form" autocomplete="off">
			<label class="adm-check"><input type="checkbox" name="mail_active" {if $smtp.mail_active}checked{/if}> {$LNG.sec_mail_active}</label>
			{if $smtp.fixed}
			<p class="adm-note"><i class="bi bi-lock" aria-hidden="true"></i> {$LNG.sec_mail_fixed}</p>
			{else}
			<label>{$LNG.sec_mail_use}
				<select class="form-control" name="mail_use">
					<option value="2" {if $smtp.mail_use == 2}selected{/if}>SMTP</option>
					<option value="0" {if $smtp.mail_use == 0}selected{/if}>PHP mail()</option>
				</select></label>
			<label>{$LNG.sec_smtp_host}
				<input class="form-control" type="text" name="smtp_host" value="{$smtp.smtp_host|escape}" placeholder="smtp.example.com"></label>
			<span class="adm-inline">
				<label>{$LNG.sec_smtp_port}
					<input class="form-control" type="number" name="smtp_port" min="1" max="65535" value="{if $smtp.smtp_port > 0}{$smtp.smtp_port}{else}587{/if}"></label>
				<label>{$LNG.sec_smtp_ssl}
					<select class="form-control" name="smtp_ssl">
						<option value="tls" {if $smtp.smtp_ssl == 'tls'}selected{/if}>STARTTLS (587)</option>
						<option value="ssl" {if $smtp.smtp_ssl == 'ssl'}selected{/if}>SSL/TLS (465)</option>
						<option value="" {if $smtp.smtp_ssl == ''}selected{/if}>{$LNG.sec_smtp_ssl_none}</option>
					</select></label>
			</span>
			<label>{$LNG.sec_smtp_user}
				<input class="form-control" type="text" name="smtp_user" value="{$smtp.smtp_user|escape}" autocomplete="off"></label>
			<label>{$LNG.sec_smtp_pass} <small>{if $smtp.smtp_pass_set}{$LNG.sec_smtp_pass_set}{/if}</small>
				<input class="form-control" type="password" name="smtp_pass" value="" placeholder="{if $smtp.smtp_pass_set}••••••••{/if}" autocomplete="new-password"></label>
			<label>{$LNG.sec_smtp_from}
				<input class="form-control" type="email" name="smtp_sendmail" value="{$smtp.smtp_sendmail|escape}" placeholder="noreply@example.com"></label>
			{/if}
			<div class="adm-form-actions">
				<button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button>
				<a class="btn btn-secondary" href="admin.php?page=security&amp;mode=testMail"><i class="bi bi-send" aria-hidden="true"></i> {$LNG.sec_test_mail}</a>
			</div>
		</form>
	</section>
</div>
</div>
{/block}
