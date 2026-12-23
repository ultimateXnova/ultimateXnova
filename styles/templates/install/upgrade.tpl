{block name="content"}
{if $done || $pending == 0}
<div class="su-big"><svg><use href="#i-check"/></svg></div>
<h1>{if $done}{$LNG.ins_update_done}{else}{$LNG.ins_update_none}{/if}</h1>
<p class="su-sub">{$LNG.ins_version|sprintf:$to}</p>
{if $skipped}<p class="su-sub is-warn">{$LNG.ins_update_skipped|sprintf:$skipped}</p>{/if}
{if $key_left}<p class="su-sub is-warn">{$LNG.ins_key_left|sprintf:'includes/ENABLE_INSTALL_TOOL'}</p>{/if}
<footer class="su-foot is-mid"><a class="su-btn is-main" href="../index.php" data-leave>{$LNG.ins_done_game}</a></footer>
{else}
<h1>{$LNG.ins_update}</h1>
{if $error}{include file="error.tpl"}{/if}
<p class="su-jump"><b>{$from}</b><svg><use href="#i-arrow"/></svg><b>{$to}</b></p>
<p class="su-sub">{$LNG.ins_update_backup}</p>
<form method="post" action="?page=upgrade">
	<div class="su-form">
		<label class="is-full"><span>{$LNG.ins_step_admin}</span><input type="text" name="name" value="{$name|escape}" required autocomplete="username"></label>
		<label class="is-full"><span>{$LNG.ins_db_password}</span>{include file="password.tpl" required="required" fill="current-password"}</label>
	</div>
	<footer class="su-foot is-mid"><button class="su-btn is-main" type="submit">{$LNG.ins_update_go}</button></footer></form>
{/if}
{/block}
