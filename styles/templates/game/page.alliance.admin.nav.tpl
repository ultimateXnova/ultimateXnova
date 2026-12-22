<header class="ng-aa-head">
	<a class="ng-aa-back" href="game.php?page=alliance"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.aa_back}</span></a>
	<h1><i class="bi bi-shield-shaded" aria-hidden="true"></i>{$LNG.al_manage_alliance}</h1>
</header>
{if $aa_tabs|@count > 1}
<nav class="ng-aa-tabs" aria-label="{$LNG.al_manage_alliance}">
	{foreach $aa_tabs as $t}
	<a href="{$t.href}"{if $aa_active == $t.key} class="is-active" aria-current="page"{/if}><i class="bi {$t.icon}" aria-hidden="true"></i><span>{$t.label}</span>{if $t.badge > 0}<b>{$t.badge}</b>{/if}</a>
	{/foreach}
</nav>
{/if}
