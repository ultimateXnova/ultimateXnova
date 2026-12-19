<div class="dark-blur-bg box-border box-shadow-large main-menu-container" id="main-menu-container">
  <ul class="main-menu">
      <li>
        <a class="{if $page == 'overview'}menuActive{/if}" href="game.php?page=overview"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>{$LNG.lm_overview}</span></a>
      </li>
      <li class="menu-group" role="presentation"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.lm_group_planet}</li>
      {if isModuleAvailable($smarty.const.MODULE_BUILDING)}
      <li>
        <a class="{if $page == 'buildings'}menuActive{/if}" href="game.php?page=buildings"><i class="bi bi-building" aria-hidden="true"></i><span>{$LNG.lm_buildings}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_BUILDING)}
      <li>
        <a class="{if $page == 'facilities'}menuActive{/if}" href="game.php?page=facilities"><i class="bi bi-buildings" aria-hidden="true"></i><span>{$LNG.lm_facilities}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_RESSOURCE_LIST)}
      <li>
        <a class="{if $page == 'resources'}menuActive{/if}" href="game.php?page=resources"><i class="bi bi-box-seam" aria-hidden="true"></i><span>{$LNG.lm_resources}</span></a>
      </li>
      {/if}
      <li class="menu-group" role="presentation"><i class="bi bi-shield-shaded" aria-hidden="true"></i>{$LNG.lm_group_military}</li>
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_FLEET)}
      <li>
        <a class="{if $page == 'shipyard' && $mode == 'fleet'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=fleet"><i class="bi bi-rocket" aria-hidden="true"></i><span>{$LNG.lm_shipyard}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_DEFENSIVE)}
      <li>
        <a class="{if $page == 'shipyard' && $mode == 'defense'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=defense"><i class="bi bi-shield" aria-hidden="true"></i><span>{$LNG.lm_defenses}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        <a class="{if $page == 'fleetTable' || $page == 'fleetDispatch' || $page == 'fleetStep1' || $page == 'fleetStep2' || $page == 'fleetStep3'}menuActive{/if}" href="game.php?page=fleetTable"><i class="bi bi-send" aria-hidden="true"></i><span>{$LNG.lm_fleet}</span></a>
      </li>
      {/if}
      <li class="menu-group" role="presentation"><i class="bi bi-lightbulb" aria-hidden="true"></i>{$LNG.lm_group_research}</li>
      {if isModuleAvailable($smarty.const.MODULE_RESEARCH)}
      <li>
        <a class="{if $page == 'research'}menuActive{/if}" href="game.php?page=research"><i class="bi bi-cpu" aria-hidden="true"></i><span>{$LNG.lm_research}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TECHTREE)}
      <li>
        <a class="{if $page == 'techtree'}menuActive{/if}" href="game.php?page=techtree"><i class="bi bi-diagram-3" aria-hidden="true"></i><span>{$LNG.lm_technology}</span></a>
      </li>
      {/if}
      <li class="menu-group" role="presentation"><i class="bi bi-stars" aria-hidden="true"></i>{$LNG.lm_group_universe}</li>
      {if isModuleAvailable($smarty.const.MODULE_GALAXY)}
      <li>
        <a class="{if $page == 'galaxy'}menuActive{/if}" href="game.php?page=galaxy"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i><span>{$LNG.lm_galaxy}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_IMPERIUM)}
      <li>
        <a class="{if $page == 'empire'}menuActive{/if}" href="game.php?page=empire" target="_blank"><i class="bi bi-collection" aria-hidden="true"></i><span>{$LNG.lm_empire}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_ALLIANCE)}
      <li>
        <a class="{if $page == 'alliance'}menuActive{/if}" href="game.php?page=alliance"><i class="bi bi-people" aria-hidden="true"></i><span>{$LNG.lm_alliance}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_FIND_DEBRIS)}
      <li>
        <a class="{if $page == 'findDebris'}menuActive{/if}" href="game.php?page=findDebris"><i class="bi bi-recycle" aria-hidden="true"></i><span>{$LNG.lm_find_debris}</span></a>
      </li>
      {/if}
      <li class="menu-group" role="presentation"><i class="bi bi-currency-exchange" aria-hidden="true"></i>{$LNG.lm_group_trade}</li>
      {if isModuleAvailable($smarty.const.MODULE_OFFICERS) || isModuleAvailable($smarty.const.MODULE_DMEXTRAS)}
      <li>
        <a class="{if $page == 'officers'}menuActive{/if}" href="game.php?page=officers"><i class="bi bi-person-badge" aria-hidden="true"></i><span>{$LNG.lm_officers}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        <a class="{if $page == 'trader'}menuActive{/if}" href="game.php?page=trader"><i class="bi bi-arrow-left-right" aria-hidden="true"></i><span>{$LNG.lm_trader}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_FLEET_TRADER)}
      <li>
        <a class="{if $page == 'fleetDealer'}menuActive{/if}" href="game.php?page=fleetDealer"><i class="bi bi-tools" aria-hidden="true"></i><span>{$LNG.lm_fleettrader}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_MARKET_PLACE)}
      <li>
        <a class="{if $page == 'marketPlace'}menuActive{/if}" href="game.php?page=marketPlace"><i class="bi bi-shop" aria-hidden="true"></i><span>{$LNG.lm_market_place}</span></a>
      </li>
      {/if}
      {if $authlevel > 0}
      <li class="menu-group" role="presentation"><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.lm_administration}</li>
      <li>
        <a class="menu-admin" href="./admin.php"><i class="bi bi-gear-wide-connected" aria-hidden="true"></i><span>{$LNG.lm_administration} ({$VERSION})</span></a>
      </li>
      <li>
        <a class="menu-admin" href="game.php?page=testBattle" target="_blank"><i class="bi bi-crosshair" aria-hidden="true"></i><span>Test Battle</span></a>
      </li>
      {/if}
      {if !empty($commit)}
      <li>
        <a href="https://github.com/ultimateXnova/ultimateXnova/commit/{$commit}" class="menu-commit" target="copy"><i class="bi bi-git" aria-hidden="true"></i><span>ultimateXnova {$commit_short}</span></a>
      </li>
      {/if}
  </ul>
  <div class="toggle-menu-button-container"> 
    <div class="toggle-menu-button dark-blur-bg" onclick="document.getElementById('main-navigation').classList.toggle('main-menu-hidden'); saveMenuStateToSession();">
      <div class="toggle-menu-button-icon"><img src="{$dpath}img/menu-button.svg" alt="menu"></div>
      <script>
       function checkMobileScreen() {
        var screenWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
        var mainNavigation = document.getElementById('main-navigation');
        
        if (screenWidth < 960) {
          mainNavigation.classList.add('main-menu-hidden');
        }
      }
      checkMobileScreen();
     
      // Function to save the last state of menu hidden to the session
      function saveMenuStateToSession() {
        var mainNavigation = document.getElementById('main-navigation');
        var isMenuHidden = mainNavigation.classList.contains('main-menu-hidden');
        
        // Save the menu state to the session
        sessionStorage.setItem('menuHidden', isMenuHidden);
      }

      

      // Function to restore the last state of menu hidden from the session
      function restoreMenuStateFromSession() {
        var mainNavigation = document.getElementById('main-navigation');
        var isMenuHidden = sessionStorage.getItem('menuHidden');
        
        // Restore the menu state from the session
        if (isMenuHidden === 'true') {
          mainNavigation.classList.add('main-menu-hidden');
        } 
      }

      // Call the function to restore the menu state from the session
      restoreMenuStateFromSession();

      </script>
    </div>
  </div>
</div>