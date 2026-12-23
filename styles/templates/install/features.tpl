{block name="content"}
<h1>{$LNG.ins_step_features}</h1>
<section class="su-part">
	<h2>{$LNG.ins_base}</h2>
	<ul class="su-base">{foreach $base as $f}<li><svg><use href="#i-{$f.icon}"/></svg>{$f.name}</li>{/foreach}</ul>
</section>
<section class="su-part is-premium">
	<h2>{$LNG.ins_premium}</h2>
	<ul class="su-mods">
		{foreach $premium as $m}<li class="{if $m.image}has-image{/if}{if $m.there} is-there{/if}">{if $m.image}<img src="../styles/theme/nextgen/img/setup/{$m.image}.webp" alt="" width="480" height="270">{/if}<span><svg><use href="#i-{$m.icon}"/></svg>{$m.name}{if $m.there}<em>{$LNG.ins_premium_there}</em>{/if}</span></li>{/foreach}
	</ul>
	<a class="su-more" href="{$site}" target="_blank" rel="noopener">{$LNG.ins_premium_more}<svg><use href="#i-out"/></svg></a>
</section>
<footer class="su-foot"><a class="su-btn is-main" href="?page=install&amp;step=admin">{$LNG.ins_next}</a></footer>
{/block}
