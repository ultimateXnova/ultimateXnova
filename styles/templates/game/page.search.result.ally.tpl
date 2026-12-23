{block name="content"}
<section class="ng-ally-card" id="resulttable">
	{if $searchList}
	<ul class="ng-aa-list">
		{foreach $searchList as $r}
		<li><a href="game.php?page=alliance&amp;mode=info&amp;tag={$r.allytag|escape:'url'}"><span class="ng-ally-tag">{$r.allytag}</span><b>{$r.allyname}</b><span><i class="bi bi-people" aria-hidden="true"></i> {$r.allymembers} · {$r.allypoints}</span><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
		{/foreach}
	</ul>
	{else}
	<p class="ng-aa-empty">–</p>
	{/if}
</section>
{/block}
