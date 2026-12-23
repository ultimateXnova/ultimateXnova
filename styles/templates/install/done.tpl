{block name="content"}
<div class="su-big"><svg><use href="#i-check"/></svg></div>
<h1>{$LNG.ins_done_head}</h1>
<p class="su-sub{if $key_file} is-warn{/if}">{if $key_file}{$LNG.ins_key_left|sprintf:$key_file}{else}{$LNG.ins_key_gone}{/if}</p>
<footer class="su-foot is-mid">
	<a class="su-btn" href="../admin.php" data-leave>{$LNG.ins_done_admin}</a>
	<a class="su-btn is-main" href="../game.php" data-leave>{$LNG.ins_done_game}</a>
</footer>
{/block}
