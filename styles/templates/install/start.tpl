{block name="content"}
<h1>{$LNG.ins_welcome}</h1>
<p class="su-sub">{$LNG.ins_version|sprintf:$version}</p>
<nav class="su-langs" aria-label="{$LNG.ins_language}">
	{foreach $langs as $code => $name}<a href="?lang={$code}" lang="{$code}"{if $code == $lang} class="is-on" aria-current="true"{/if}>{$name}</a>{/foreach}
</nav>
<footer class="su-foot"><a class="su-btn is-main" href="?page=install&amp;step=server">{$LNG.ins_begin}</a></footer>
<p class="su-note"><a href="https://www.gnu.org/licenses/gpl-3.0.html" target="_blank" rel="noopener">{$LNG.ins_licence|sprintf:'GNU GPL v3'}</a></p>
{/block}
