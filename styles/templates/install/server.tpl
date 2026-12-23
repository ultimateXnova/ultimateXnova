{block name="content"}
<h1>{if $ready}{$LNG.ins_server_ok}{else}{$LNG.ins_server_bad}{/if}</h1>
<ul class="su-checks">
	{foreach $checks as $c}<li class="is-{$c.state}"><svg><use href="#i-{if $c.state == 'ok'}check{elseif $c.state == 'bad'}cross{else}warn{/if}"/></svg><b>{$c.name}</b><span>{$c.value}</span></li>{/foreach}
</ul>
<footer class="su-foot">
	<a class="su-btn" href="index.php">{$LNG.ins_back}</a>
	{if $ready}<a class="su-btn is-main" href="?page=install&amp;step=database">{$LNG.ins_next}</a>{else}<a class="su-btn is-main" href="?page=install&amp;step=server">{$LNG.ins_retry}</a>{/if}
</footer>
{/block}
