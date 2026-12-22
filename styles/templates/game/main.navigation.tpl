<div class="dark-blur-bg box-border box-shadow-large main-menu-container" id="main-menu-container">
  <div class="ng-more-head">
    <a href="game.php?page=overview" class="ng-more-logo" aria-label="{$LNG.lm_overview}"><img src="./styles/resource/images/ultimatexnova.svg" alt="ultimateXnova"></a>
    <button type="button" class="ng-more-edit" onclick="if (window.ngMnavEdit) ngMnavEdit();"><i class="bi bi-layout-three-columns" aria-hidden="true"></i>{$LNG.mn_edit}</button>
    <button type="button" onclick="ngMore(false)" aria-label="{$LNG.mn_close}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
  </div>
  <div class="ng-more-quick">
    {if isModuleAvailable($smarty.const.MODULE_STATISTICS)}<a href="game.php?page=statistics"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>{$LNG.lm_statistics}</span></a>{/if}
    {if isModuleAvailable($smarty.const.MODULE_SEARCH)}<a href="game.php?page=search"><i class="bi bi-search" aria-hidden="true"></i><span>{$LNG.lm_search}</span></a>{/if}
    <a href="game.php?page=settings"><i class="bi bi-gear" aria-hidden="true"></i><span>{$LNG.lm_options}</span></a>
    <a href="game.php?page=logout" class="is-out"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>{$LNG.lm_logout}</span></a>
  </div>
  {if !empty($mv_bar)}
  <div class="ng-more-unis" role="group" aria-label="{$LNG.mv_title}">
    <div class="ng-more-unis-t"><i class="bi bi-diagram-3" aria-hidden="true"></i>{$LNG.mv_title}</div>
    {foreach $mv_bar as $u}
      {if $u.current}<span class="ng-more-uni is-current" aria-current="true"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><b>{$u.name}</b><small>{$u.username}</small></span>
      {elseif $u.member}<a class="ng-more-uni" href="game.php?page=multiverse&amp;mode=switch&amp;uni={$u.id}"><i class="bi bi-arrow-left-right" aria-hidden="true"></i><b>{$u.name}</b><small>{$u.username}</small></a>
      {else}<a class="ng-more-uni is-join" href="game.php?page=multiverse"><i class="bi bi-plus-circle" aria-hidden="true"></i><b>{$u.name}</b><small>{$LNG.mv_join}</small></a>{/if}
    {/foreach}
  </div>
  {/if}
  <ul class="main-menu">
      <li>
        <a class="{if $page == 'overview'}menuActive{/if}" href="game.php?page=overview"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>{$LNG.lm_overview}</span></a>
      </li>
      <li>
        <a class="{if $page == 'command'}menuActive{/if}" href="game.php?page=command"><i class="bi bi-broadcast-pin" aria-hidden="true"></i><span>{$LNG.cc_title}</span>{if $new_attacks > 0}<b class="ng-nav-badge is-attack" title="{$LNG.cc_f_defense|default:''}">{$new_attacks}</b>{elseif $new_reports > 0}<b class="ng-nav-badge is-soft">{$new_reports}</b>{/if}</a>
      </li>
      <li class="menu-group" role="presentation"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.lm_group_planet}</li>
      {if isModuleAvailable($smarty.const.MODULE_BUILDING)}
      <li>
        <a class="{if $page == 'buildings' || $page == 'facilities'}menuActive{/if}" href="game.php?page=buildings"><i class="bi bi-building" aria-hidden="true"></i><span>{$LNG.lm_buildings}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_RESEARCH)}
      <li>
        {if $nav_locks.research}<a class="is-locked" role="link" aria-disabled="true" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="right" title="{$LNG.nav_need_lab}"><i class="bi bi-cpu" aria-hidden="true"></i><span>{$LNG.lm_research}</span><i class="bi bi-lock-fill ng-nav-lock" aria-hidden="true"></i></a>{else}<a class="{if $page == 'research' || $page == 'techtree'}menuActive{/if}" href="game.php?page=research"><i class="bi bi-cpu" aria-hidden="true"></i><span>{$LNG.lm_research}</span></a>{/if}
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_FLEET)}
      <li>
        {if $nav_locks.shipyard}<a class="is-locked" role="link" aria-disabled="true" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="right" title="{$LNG.nav_need_shipyard}"><i class="bi bi-rocket" aria-hidden="true"></i><span>{$LNG.lm_shipyard}</span><i class="bi bi-lock-fill ng-nav-lock" aria-hidden="true"></i></a>{else}<a class="{if $page == 'shipyard' && $mode == 'fleet'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=fleet"><i class="bi bi-rocket" aria-hidden="true"></i><span>{$LNG.lm_shipyard}</span></a>{/if}
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SHIPYARD_DEFENSIVE)}
      <li>
        {if $nav_locks.shipyard}<a class="is-locked" role="link" aria-disabled="true" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="right" title="{$LNG.nav_need_shipyard}"><i class="bi bi-shield" aria-hidden="true"></i><span>{$LNG.lm_defenses}</span><i class="bi bi-lock-fill ng-nav-lock" aria-hidden="true"></i></a>{else}<a class="{if $page == 'shipyard' && $mode == 'defense'}menuActive{/if}" href="game.php?page=shipyard&amp;mode=defense"><i class="bi bi-shield" aria-hidden="true"></i><span>{$LNG.lm_defenses}</span></a>{/if}
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        {if $nav_locks.fleet && $page != 'fleetTable'}<a class="is-locked" role="link" aria-disabled="true" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="right" title="{$LNG.nav_need_ships}"><i class="bi bi-send" aria-hidden="true"></i><span>{$LNG.lm_fleet}</span><i class="bi bi-lock-fill ng-nav-lock" aria-hidden="true"></i></a>{else}<a class="{if $page == 'fleetTable' || $page == 'fleetDispatch' || $page == 'fleetStep1' || $page == 'fleetStep2' || $page == 'fleetStep3'}menuActive{/if}" href="game.php?page=fleetTable"><i class="bi bi-send" aria-hidden="true"></i><span>{$LNG.lm_fleet}</span></a>{/if}
      </li>
      {/if}
      <li class="menu-group" role="presentation"><i class="bi bi-stars" aria-hidden="true"></i>{$LNG.lm_group_universe}</li>
      {if isModuleAvailable($smarty.const.MODULE_GALAXY)}
      <li>
        <a class="{if $page == 'galaxy'}menuActive{/if}" href="game.php?page=galaxy"><i class="bi bi-hurricane" aria-hidden="true"></i><span>{$LNG.lm_galaxy}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_IMPERIUM)}
      <li>
        <a class="{if $page == 'empire'}menuActive{/if}" href="game.php?page=empire" target="_blank"><i class="bi bi-bank2" aria-hidden="true"></i><span>{$LNG.lm_empire}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_ALLIANCE)}
      <li>
        <a class="{if $page == 'alliance'}menuActive{/if}" href="game.php?page=alliance"><i class="bi bi-flag" aria-hidden="true"></i><span>{$LNG.lm_alliance}</span></a>
      </li>
      {/if}
      {foreach $nav_extra|default:[] as $nx}{if !empty($nx.group) && $nx.group == 'empire'}
      <li>
        <a class="{if $page == $nx.page}menuActive{/if}" href="game.php?page={$nx.page}"><i class="bi {$nx.icon}" aria-hidden="true"></i><span>{$nx.label}</span>{if $nx.badge}<em class="ng-nav-badge is-soft">{$nx.badge}</em>{/if}</a>
      </li>
      {/if}{/foreach}
      <li class="menu-group" role="presentation"><i class="bi bi-currency-exchange" aria-hidden="true"></i>{$LNG.lm_group_trade}</li>
      {if isModuleAvailable($smarty.const.MODULE_OFFICERS) || isModuleAvailable($smarty.const.MODULE_DMEXTRAS)}
      <li>
        <a class="{if $page == 'officers'}menuActive{/if}" href="game.php?page=officers"><i class="bi bi-award" aria-hidden="true"></i><span>{$LNG.lm_officers}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_TRADER)}
      <li>
        <a class="{if $page == 'trader'}menuActive{/if}" href="game.php?page=trader"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>{$LNG.lm_trader}</span></a>
      </li>
      {/if}
      {foreach $nav_extra|default:[] as $nx}{if empty($nx.group) || $nx.group == 'trade'}
      <li>
        <a class="{if $page == $nx.page}menuActive{/if}" href="game.php?page={$nx.page}"><i class="bi {$nx.icon}" aria-hidden="true"></i><span>{$nx.label}</span>{if $nx.badge}<em class="ng-nav-badge">{$nx.badge}</em>{/if}</a>
      </li>
      {/if}{/foreach}
      {if isModuleAvailable($smarty.const.MODULE_FLEET_TRADER)}
      <li>
        <a class="{if $page == 'fleetDealer'}menuActive{/if}" href="game.php?page=fleetDealer"><i class="bi bi-recycle" aria-hidden="true"></i><span>{$LNG.lm_fleettrader}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_MARKET_PLACE)}
      <li>
        <a class="{if $page == 'marketPlace'}menuActive{/if}" href="game.php?page=marketPlace"><i class="bi bi-shop" aria-hidden="true"></i><span>{$LNG.lm_market_place}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SIMULATOR) || isModuleAvailable($smarty.const.MODULE_FLIGHT_SIMULATOR)}
      <li class="menu-group" role="presentation"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i>{$LNG.lm_group_tools}</li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_SIMULATOR)}
      <li>
        <a class="{if $page == 'battleSimulator'}menuActive{/if}" href="game.php?page=battleSimulator"><i class="bi bi-bullseye" aria-hidden="true"></i><span>{$LNG.lm_battlesim}</span></a>
      </li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_FLIGHT_SIMULATOR)}
      <li>
        <a class="{if $page == 'flightSimulator'}menuActive{/if}" href="game.php?page=flightSimulator"><i class="bi bi-stopwatch" aria-hidden="true"></i><span>{$LNG.lm_flight_simulator}</span></a>
      </li>
      {/if}
      {* phones have no footer: its links live here *}
      <li class="menu-group ng-mob-only" role="presentation"><i class="bi bi-info-circle" aria-hidden="true"></i>{$LNG.lm_group_info}</li>
      <li class="ng-mob-only"><a href="index.php?page=rules" onclick="ngMore(false); Dialog.modal(this.href, 820); return false;"><i class="bi bi-journal-text" aria-hidden="true"></i><span>{$LNG.lm_rules}</span></a></li>
      {if isModuleAvailable($smarty.const.MODULE_SUPPORT) || isModuleAvailable($smarty.const.MODULE_QUESTIONS)}
      <li class="ng-mob-only"><a href="game.php?page={if isModuleAvailable($smarty.const.MODULE_SUPPORT)}ticket{else}questions{/if}" onclick="ngMore(false); Dialog.modal(this.href, 900); return false;"><i class="bi bi-life-preserver" aria-hidden="true"></i><span>{$LNG.lm_help}</span></a></li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_DISCORD)}
      <li class="ng-mob-only"><a href="{$discord_url}" target="_blank" rel="noopener"><i class="bi bi-discord" aria-hidden="true"></i><span>Discord</span></a></li>
      {/if}
      {if isModuleAvailable($smarty.const.MODULE_CHANGELOG)}
      <li class="ng-mob-only"><a href="game.php?page=changelog" onclick="ngMore(false); Dialog.modal(this.href, 820); return false;"><i class="bi bi-clock-history" aria-hidden="true"></i><span>{$LNG.lm_changelog}</span></a></li>
      {/if}
      <li class="ng-mob-only"><a href="index.php?page=disclaimer" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><span>{$LNG.lm_imprint}</span></a></li>
      <li class="ng-mob-only"><a href="index.php?page=privacy" target="_blank" rel="noopener"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>{$LNG.lm_privacy}</span></a></li>
      {if $authlevel > 0}
      <li class="menu-group" role="presentation"><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.lm_administration}</li>
      <li>
        <a class="menu-admin" href="./admin.php"><i class="bi bi-gear-wide-connected" aria-hidden="true"></i><span>{$LNG.lm_administration} ({$VERSION})</span></a>
      </li>
      {/if}
  </ul>
  <div class="toggle-menu-button-container"> 
    <div class="toggle-menu-button dark-blur-bg" role="button" tabindex="0" aria-label="Menu" onclick="document.getElementById('main-navigation').classList.toggle('main-menu-hidden'); saveMenuStateToSession();">
      <div class="toggle-menu-button-icon"><i class="bi bi-chevron-up" aria-hidden="true"></i></div>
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
{if isset($ngDailyBonus)}
<script>
$(function () {
  if (!window.Dialog || !Dialog.ask) return;
  var b = {$ngDailyBonus|json}, dots = '';
  for (var i = 1; i <= b.max; i++) dots += '<i class="' + (i <= b.streak ? 'is-on' : '') + '"></i>';
  ngQueueAsk({
    icon: 'bi-gift',
    title: "{$LNG.db_title|escape:'javascript'}",
    html: '<div class="ng-daily"><img src="{$dpath}img/res/darkmatter.webp" alt=""><b>+' + b.amount + '</b><span>{$LNG.tech.921|escape:'javascript'}</span>'
      + '<div class="ng-daily-streak">' + dots + '</div>'
      + '<small>' + "{$LNG.db_streak|escape:'javascript'}".replace('%d', b.streak).replace('%m', b.max) + '</small>'
      + '<small>' + "{$LNG.db_next|escape:'javascript'}".replace('%s', b.next) + '</small></div>',
    ok: "{$LNG.db_ok|escape:'javascript'}", cancel: false
  });
});
</script>
{/if}
