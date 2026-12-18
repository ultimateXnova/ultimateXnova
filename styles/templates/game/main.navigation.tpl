<div class="dark-blur-bg box-border box-shadow-large main-menu-container" id="main-menu-container">
  <ul class="main-menu">
      <li>
        <a class="{if $page == 'overview'}menuActive{/if}" href="game.php?page=overview">{$LNG.lm_overview}</a>
      </li>
      {if isModuleAvailable($smarty.const.MODULE_BUILDING)}
      <li>
        <a class="{if $page == 'buildings'}menuActive{/if}" href="game.php?page=buildings">{$LNG.lm_buildings}</a>
      </li>
      <li>
        <a class="{if $page == 'facilities'}menuActive{/if}" href="game.php?page=facilities">{$LNG.lm_facilities}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_FLEET)}
      <li>
        <a class="{if $page == 'shipyard' && $mode == 'fleet'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=fleet">{$LNG.lm_shipyard}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_DEFENSIVE)}
      <li>
        <a class="{if $page == 'shipyard' && $mode == 'defense'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=defense">{$LNG.lm_defenses}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_RESEARCH)}
      <li>
        <a class="{if $page == 'research'}menuActive{/if}" href="game.php?page=research">{$LNG.lm_research}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        <a class="{if $page == 'fleetTable' || $page == 'fleetDispatch' || $page == 'fleetStep1' || $page == 'fleetStep2' || $page == 'fleetStep3'}menuActive{/if}" href="game.php?page=fleetTable">{$LNG.lm_fleet}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_GALAXY)}
      <li>
        <a class="{if $page == 'galaxy'}menuActive{/if}" href="game.php?page=galaxy">{$LNG.lm_galaxy}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_IMPERIUM)}
      <li>
        <a target="_blank" class="{if $page == 'empire'}menuActive{/if}" href="game.php?page=empire">{$LNG.lm_empire}</a>
      </li>
      {/if}

      {if isModuleAvailable($smarty.const.MODULE_TECHTREE)}
      <li>
        <a class="{if $page == 'techtree'}menuActive{/if}" href="game.php?page=techtree">{$LNG.lm_technology}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_RESSOURCE_LIST)}
      <li>
        <a class="{if $page == 'resources'}menuActive{/if}" href="game.php?page=resources">{$LNG.lm_resources}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_OFFICERS) || isModuleAvailable($smarty.const.MODULE_DMEXTRAS)}
      <li>
        <a class="{if $page == 'officers'}menuActive{/if}" href="game.php?page=officers">{$LNG.lm_officers}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        <a class="{if $page == 'trader'}menuActive{/if}" href="game.php?page=trader">{$LNG.lm_trader}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_FLEET_TRADER)}
      <li>
        <a class="{if $page == 'fleetDealer'}menuActive{/if}" href="game.php?page=fleetDealer">{$LNG.lm_fleettrader}</a>
      </li>
      {/if}

      {if isModuleAvailable($smarty.const.MODULE_ALLIANCE)}
      <li>
        <a class="{if $page == 'alliance'}menuActive{/if}" href="game.php?page=alliance">{$LNG.lm_alliance}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_FIND_DEBRIS)}
      <li>
        <a class="{if $page == 'findDebris'}menuActive{/if}" href="game.php?page=findDebris">{$LNG.lm_find_debris}</a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_MARKET_PLACE)}
      <li>
        <a class="{if $page == 'marketPlace'}menuActive{/if}" href="game.php?page=marketPlace">{$LNG.lm_market_place}</a>
      </li>
      {/if}
      {if $authlevel > 0}
      <li>
        <a class="blur-bg-danger" href="./admin.php" style="">{$LNG.lm_administration} ({$VERSION})</a>
      </li>
      <li>
        <a class="blur-bg-danger" href="game.php?page=testBattle" target="_blank">Test Battle</a>
      </li>
      {/if}
      {if !empty($commit)}
      <li>
        <a href="https://github.com/ultimateXnova/ultimateXnova/commit/{$commit}" class="" target="copy">ultimateXnova {$commit_short}</a>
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