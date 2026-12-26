<a class="ng-ally-row" href="game.php?page=alliance&amp;mode=apply&amp;id={$a.id}">
	{if isset($rank)}<span class="ng-ally-rank">{$rank}</span>{/if}
	{if !empty($a.emblem)}<span class="ng-ally-emblem">{$a.emblem nofilter}</span>{/if}
	<span class="ng-ally-tag">{$a.tag|escape:'html'}</span>
	<span class="ng-ally-name">{$a.name|escape:'html'}</span>
	{if !empty($a.lang)}<span class="ng-ally-lang" title="{$LNG.op_lang}">{$a.lang}</span>{/if}
	<span class="ng-ally-meta"><i class="bi bi-people" aria-hidden="true"></i>{$a.members}</span>
	<span class="ng-ally-meta"><i class="bi {$statIcon}" aria-hidden="true"></i>{$stat}</span>
	{if $a.open}<i class="bi bi-door-open ng-ally-open" title="{$LNG.al_find_submit}" aria-hidden="true"></i>{else}<i class="bi bi-lock ng-ally-closed" aria-hidden="true"></i>{/if}
</a>
