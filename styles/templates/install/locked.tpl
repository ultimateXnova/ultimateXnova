{block name="content"}
<div class="su-big is-lock"><svg><use href="#i-lock"/></svg></div>
<h1>{$LNG.ins_locked}</h1>
<p class="su-sub">{if $other}{$LNG.ins_locked_other}{else}{$LNG.ins_locked_how}{/if}<code>{$key_file}</code></p>
<footer class="su-foot is-mid">
	{if $installed}<a class="su-btn" href="../index.php" data-leave>{$LNG.ins_done_game}</a>{/if}
	<a class="su-btn is-main" href="">{$LNG.ins_retry}</a>
</footer>
{/block}
