{block name="title" prepend}{$LNG.twofa_title}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large" aria-labelledby="twofa-heading">
		<h1 id="twofa-heading" class="login-heading">{$LNG.twofa_title}</h1>
		<p class="ng-hint">{$LNG.twofa_intro|sprintf:($twofa_mail|escape)}</p>
		{if $twofa_error}<div class="alert ng-alert" role="alert">{$twofa_error}</div>{/if}
		{if $twofa_sent}<div class="alert ng-alert ng-alert-ok" role="status">{$LNG.twofa_resent}</div>{/if}
		<form action="index.php?page=twofa&amp;mode=check" method="post" autocomplete="off">
			<div class="ng-field">
				<label class="visually-hidden" for="code">{$LNG.twofa_code}</label>
				<input class="ng-input ng-code" id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
					pattern="[0-9 ]*" maxlength="7" placeholder="000000" required autofocus>
			</div>
			<button class="ng-btn ng-btn-primary w-100" type="submit">{$LNG.twofa_submit}</button>
		</form>
		<div class="login-options">
			<a class="ng-link" href="index.php?page=twofa&amp;mode=resend">{$LNG.twofa_resend}</a>
			<a class="ng-link" href="index.php">{$LNG.sys_back}</a>
		</div>
	</section>
</div>
{/block}
