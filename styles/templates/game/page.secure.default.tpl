{block name="title" prepend}{$LNG.sec_title}{/block}
{block name="content"}
<div class="ng-secure">
	<h1><i class="bi bi-shield-lock" aria-hidden="true"></i>{$LNG.sec_title}</h1>
	{if $sec_guest}<p>{$LNG.sec_why}</p>{/if}
	{if $sec_services}<div class="ng-secure-with">{$sec_services nofilter}</div><div class="ng-secure-or"><span>{$LNG.sec_or}</span></div>{/if}
	<form method="post" action="game.php?page=secure&amp;mode=store" data-noajax>
		<label><span>{$LNG.op_email_adress}</span><input class="ng-set-input" type="email" name="email" value="{$sec_email|escape}" maxlength="64" autocomplete="email" required></label>
		{if !empty($sec_bad.email)}<p class="ng-secure-bad" role="alert">{$sec_bad.email}</p>{/if}
		<label><span>{$LNG.sec_password}</span><input class="ng-set-input" type="password" name="password" maxlength="128" autocomplete="new-password" required></label>
		{if !empty($sec_bad.password)}<p class="ng-secure-bad" role="alert">{$sec_bad.password}</p>{/if}
		<small>{$sec_hint}</small>
		{$sec_extra nofilter}
		<button class="ng-secure-go" type="submit">{$LNG.sec_save}</button>
	</form>
</div>
{/block}
