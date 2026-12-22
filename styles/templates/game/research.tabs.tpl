<nav class="ng-tabs" aria-label="{$LNG.lm_research}">
  <a class="ng-tab{if $page == 'research'} is-active{/if}" href="game.php?page=research"{if $page == 'research'} aria-current="page"{/if}><i class="bi bi-cpu"></i>{$LNG.lm_research}</a>
  {if isModuleAvailable($smarty.const.MODULE_TECHTREE)}<a class="ng-tab{if $page == 'techtree'} is-active{/if}" href="game.php?page=techtree"{if $page == 'techtree'} aria-current="page"{/if}><i class="bi bi-diagram-3"></i>{$LNG.lm_technology}</a>{/if}
</nav>
