{block name="content"}
<h1>{$LNG.ins_step_admin}</h1>
{if $error}{include file="error.tpl"}{/if}
<form method="post" action="?page=install&amp;step=admin">
	<div class="su-form">
		<label class="is-full"><span>{$LNG.ins_admin_name}</span><input type="text" name="name" value="{$name|escape}" required minlength="3" maxlength="20" autocomplete="username"></label>
		<label class="is-full"><span>{$LNG.ins_admin_mail}</span><input type="email" name="mail" value="{$mail|escape}" required autocomplete="email"></label>
		<label class="is-full"><span>{$LNG.ins_db_password}</span>{include file="password.tpl" required="required"}<small>{$hint}</small></label>
	</div>
	<footer class="su-foot">
		<a class="su-btn" href="?page=install&amp;step=features">{$LNG.ins_back}</a>
		<button class="su-btn is-main" type="submit">{$LNG.ins_admin_go}</button>
	</footer>
</form>
{/block}
