{block name="content"}
<h1>{$LNG.ins_step_database}</h1>
{if $error}{include file="error.tpl"}{/if}
<form method="post" action="?page=install&amp;step=database">
	<div class="su-form">
		<label class="is-wide"><span>{$LNG.ins_db_host}</span><input type="text" name="host" value="{$host|escape}" required spellcheck="false" autocapitalize="none"></label>
		<label class="is-slim"><span>{$LNG.ins_db_port}</span><input type="number" name="port" value="{$port|escape}" min="1" max="65535" required></label>
		<label class="is-wide"><span>{$LNG.ins_db_name}</span><input type="text" name="name" value="{$name|escape}" required spellcheck="false" autocapitalize="none" autocomplete="off"></label>
		<label class="is-slim"><span>{$LNG.ins_db_prefix}</span><input type="text" name="prefix" value="{$prefix|escape}" required maxlength="36" spellcheck="false" autocapitalize="none"></label>
		<label><span>{$LNG.ins_db_user}</span><input type="text" name="user" value="{$user|escape}" required spellcheck="false" autocapitalize="none" autocomplete="off"></label>
		<label><span>{$LNG.ins_db_password}</span>{include file="password.tpl" required=""}</label>
	</div>
	<footer class="su-foot">
		<a class="su-btn" href="?page=install&amp;step=server">{$LNG.ins_back}</a>
		<button class="su-btn is-main" type="submit">{$LNG.ins_db_go}</button>
	</footer>
</form>
{/block}
