<div class="dark-blur-bg top-bar ">{if $ng_alarm > 0}<i hidden data-ng-alarm="{$ng_alarm}"></i>{/if}
  <div class="uk-container">
    <ul class="uk-navbar-nav ng-top-left">
              {if !empty($mv_bar)}
              <li class="d-flex align-items-center h-100">
                <div class="dropdown ng-mv-bar">
                  <button class="ng-topbtn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{$LNG.mv_title}">
                    {include file="icon.universe.tpl"}
                    <span>{foreach $mv_bar as $u}{if $u.current}{$u.name}{/if}{/foreach}</span>
                  </button>
                  <ul class="dropdown-menu ng-mv-menu">
                    {foreach $mv_bar as $u}
                    <li>
                      {if $u.current}<span class="dropdown-item is-current"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> {$u.name}</span>
                      {elseif $u.member}<a class="dropdown-item" href="game.php?page=multiverse&amp;mode=switch&amp;uni={$u.id}"><i class="bi bi-arrow-left-right" aria-hidden="true"></i> {$u.name}</a>
                      {else}<a class="dropdown-item is-join" href="game.php?page=multiverse"><i class="bi bi-plus-circle" aria-hidden="true"></i> {$u.name}<small>{$LNG.mv_join}</small></a>{/if}
                    </li>
                    {/foreach}
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="game.php?page=multiverse"><i class="bi bi-grid" aria-hidden="true"></i> {$LNG.mv_all}</a></li>
                  </ul>
                </div>
              </li>
              {/if}
              <li class="ng-user">
                <div class="dropdown">
                  <button class="ng-topbtn ng-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="ng-user-av" aria-hidden="true">{$username|truncate:1:''|upper}</span>
                    <span class="ng-user-name">{$username}</span>
                  </button>
                  <ul class="dropdown-menu ng-mv-menu ng-user-menu">
                    <li><a class="dropdown-item{if $page == 'settings'} is-current{/if}" href="game.php?page=settings"><i class="bi bi-gear" aria-hidden="true"></i> {$LNG.lm_options}</a></li>
                    {if isModuleAvailable($smarty.const.MODULE_BUDDYLIST)}<li><a class="dropdown-item{if $page == 'buddyList'} is-current{/if}" href="game.php?page=buddyList"><i class="bi bi-people" aria-hidden="true"></i> {$LNG.lm_buddylist}</a></li>{/if}
                    {if isModuleAvailable($smarty.const.MODULE_SUPPORT) || isModuleAvailable($smarty.const.MODULE_QUESTIONS)}<li><a class="dropdown-item" href="game.php?page={if isModuleAvailable($smarty.const.MODULE_SUPPORT)}ticket{else}questions{/if}"><i class="bi bi-life-preserver" aria-hidden="true"></i> {$LNG.lm_help}</a></li>{/if}
                    <li><a class="dropdown-item{if $page == 'wiki'} is-current{/if}" href="game.php?page=wiki"><i class="bi bi-book" aria-hidden="true"></i> {$LNG.wiki}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item ng-user-out" href="game.php?page=logout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> {$LNG.lm_logout}</a></li>
                  </ul>
                </div>
              </li>
    </ul>
    <div class="uk-navbar-center">
      <ul class="uk-navbar-nav">
              {if $ngDaily && $daily_own}
              <li class="ng-topdaily d-flex align-items-center h-100"><div class="dropdown">
                <button class="ng-topbtn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{$LNG.db_title}">
                  <i class="bi bi-gift" aria-hidden="true"></i><b>{$ngDaily.streak}</b>
                </button>
                <div class="dropdown-menu ng-mv-menu ng-topdaily-menu">
                  <div class="ng-topach-head"><i class="bi bi-gift"></i> {$LNG.db_title}</div>
                  <div class="ng-daily-streak">{for $i=1 to $ngDaily.max}<i class="{if $i <= $ngDaily.streak}is-on{/if}"></i>{/for}</div>
                  <div class="ng-topdaily-row"><span>{$LNG.db_streak|replace:'%d':$ngDaily.streak|replace:'%m':$ngDaily.max}</span></div>
                  <div class="ng-topdaily-row"><span>{$LNG.db_today}</span><b>+{$ngDaily.today}</b></div>
                  <div class="ng-topdaily-row"><span>{$LNG.db_tomorrow}</span><b>+{$ngDaily.next}</b></div>
                </div>
              </div></li>
              {/if}
              {$topbar_extra nofilter}
              <!--{if isModuleAvailable($smarty.const.MODULE_ATTACK_ALERT)}
                <div style="width:15px;" class="">
                <img id="attack_alert" src="" alt="">
              </div>
              {/if} -->
              {if isModuleAvailable($smarty.const.MODULE_NOTICE)}
              <li class="hover-underline d-flex align-items-center h-100">
                <a class="text-white" href="game.php?page=notes" onclick="return Dialog.open('game.php?page=notes', 720, 420);" data-bs-toggle="tooltip"
                data-bs-placement="bottom"
                data-bs-html="true" title="{$LNG.lm_notes}">
                  <i style="font-size:20px;" class="bi bi-journal-check"></i>
                </a>
              </li>
              {/if}
              {if isModuleAvailable($smarty.const.MODULE_STATISTICS)}
              <li class="hover-underline d-flex align-items-center h-100">
                <a class="text-white" href="game.php?page=statistics"   data-tip="{$LNG.lm_statistics}" aria-label="{$LNG.lm_statistics}">
                  <i style="font-size:20px;" class="bi bi-graph-up-arrow {if $page == 'statistics'}text-danger{/if}"></i>
                </a>
              </li>
              {/if}
              {if isModuleAvailable($smarty.const.MODULE_SEARCH)}
              <li class="hover-underline d-flex align-items-center h-100">
                <a class="text-white" href="game.php?page=search"   data-tip="{$LNG.lm_search}" aria-label="{$LNG.lm_search}">
                  <i style="font-size:20px;" class="bi bi-search {if $page == 'search'}text-danger{/if}"></i>
                </a>
              </li>
              {/if}
            </ul>
    </div>
    <ul class="uk-navbar-nav ng-top-right">
        {if $all_planets}
        <li class="ng-planets">
          {foreach $all_planets as $p}{if $p.selected || (isset($p.moonInfo) && $p.moonInfo[0].selected)}{$cur = $p}{/if}{/foreach}
          <button type="button" class="ng-fleets-btn ng-planets-btn" id="ng-planets-btn" aria-expanded="false" aria-controls="ng-planets-panel" onclick="ngTogglePanel('planets')">
            {if isset($cur)}<span class="ng-pl-globe{if !$no3d && isset($premium_views.galaxy_system)} is-3dwait{/if}" data-g="{$cur.galaxy}" data-s="{$cur.system}" data-p="{$cur.planet}"><img src="{$dpath}planeten/s/{if isset($cur.moonInfo) && $cur.moonInfo[0].selected}mond{else}{$cur.image}{/if}.webp" alt=""></span>
            <span class="ng-planets-name">{if isset($cur.moonInfo) && $cur.moonInfo[0].selected}{$cur.moonInfo[0].name}{else}{$cur.name}{/if}</span>
            <small>[{$cur.galaxy}:{$cur.system}:{$cur.planet}]</small>{/if}
            <span class="ng-fleets-count">{$all_planets|@count}</span>
            <i class="bi bi-chevron-down ng-fleets-caret" aria-hidden="true"></i>
          </button>
          <script type="module">
            // the same rotating globe as in the overview and the 3D view; the picture stays without the 3D module
            var b = document.querySelector('.ng-pl-globe');
            if (b{if $no3d || !isset($premium_views.galaxy_system)} && false{/if}) import('{$smarty.const.HTTP_BASE}premium/views3d/js/system3d.js?v={$REV|default:1}').then(function (m) {
              m.mountGlobe(b, '{$dpath}planeten/tex/');
              // the list draws the same globes, once, when it is opened the first time
              var btn = document.getElementById('ng-planets-btn');
              btn && btn.addEventListener('click', function () {
                m.paintGlobes([].slice.call(document.querySelectorAll('#ng-planets-panel .ng-pl-main img[data-g]')).map(function (img) {
                  return { img: img, g: +img.dataset.g, s: +img.dataset.s, p: +img.dataset.p };
                }), '{$dpath}planeten/tex/', 128);
              }, { once: true });
            }).catch(function () { document.querySelectorAll('.ng-planets .is-3dwait').forEach(function (el) { el.classList.remove('is-3dwait'); }); });
          </script>
          <div class="ng-fleets-panel ng-planets-panel" id="ng-planets-panel" hidden>
            <div class="ng-pl-head"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.lm_planet|default:'Planeten'}<span>{$all_planets|@count}</span></div>
            {foreach $all_planets as $p}
            <div class="ng-pl-row{if $p.selected} is-current{/if}">
              <a class="ng-pl-main" href="game.php?page={if empty($page)}overview{else}{$page}{/if}&amp;cp={$p.id}">
                <img{if !$no3d && isset($premium_views.galaxy_system)} class="is-3dwait"{/if} src="{$dpath}planeten/s/{$p.image}.webp" alt="" data-g="{$p.galaxy}" data-s="{$p.system}" data-p="{$p.planet}">
                <span class="ng-pl-text">
                  <b>{$p.name}{if $p.selected}<i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{/if}</b>
                  <small><span class="ng-pl-coord">{$p.galaxy}:{$p.system}:{$p.planet}</span>{$p.field_current} / {$p.field_max} {$LNG.pm_fields}</small>
                  <span class="ng-pl-bar"><span style="width:{if $p.field_max > 0}{min(100, $p.field_current * 100 / $p.field_max)}{else}0{/if}%"></span></span>
                </span>
              </a>
              {if isset($p.moonInfo)}{foreach $p.moonInfo as $m}
              <a class="ng-pl-moon{if $m.selected} is-current{/if}" href="game.php?page={if empty($page)}overview{else}{$page}{/if}&amp;cp={$m.id}" title="{$m.name}"><img src="{$dpath}planeten/s/{$m.image}.webp" alt="{$m.name}"></a>
              {/foreach}{/if}
            </div>
            {/foreach}
          </div>
        </li>
        {/if}
        <li class="ng-fleets{if !empty($fleet_groups)} has-fleets{/if}">
          <button type="button" class="ng-fleets-btn" id="ng-fleets-btn" aria-expanded="false" aria-controls="ng-fleets-panel" onclick="ngToggleFleets()">
            <i class="bi bi-rocket-takeoff" aria-hidden="true"></i>
            <span class="ng-fleets-label">{$LNG.fm_fleets}</span>
            <span class="ng-fleets-count">{$fleet_groups|@count}</span>
            <i class="bi bi-chevron-down ng-fleets-caret" aria-hidden="true"></i>
          </button>
          <div class="ng-fleets-panel" id="ng-fleets-panel" hidden>
            {if empty($fleets)}
            <div class="ng-fleets-empty">{$LNG.fm_no_fleet_movements}</div>
            {else}
            {include file="fleet.events.tpl"}
            {/if}
          </div>
        </li>
        <script>
        function ngTogglePanel(name, force) {
          var p = document.getElementById('ng-' + name + '-panel'), b = document.getElementById('ng-' + name + '-btn');
          if (!p) return;
          var open = typeof force === 'boolean' ? force : p.hidden;
          if (open) ['fleets', 'planets', 'notify'].forEach(function (n) { if (n !== name) ngTogglePanel(n, false); });
          p.hidden = !open; b.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        document.addEventListener('click', function (e) { if (!e.target.closest('.ng-planets')) ngTogglePanel('planets', false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') ngTogglePanel('planets', false); });
        function ngToggleFleets(force) {
          var p = document.getElementById('ng-fleets-panel'), b = document.getElementById('ng-fleets-btn');
          var open = typeof force === 'boolean' ? force : p.hidden;
          p.hidden = !open; b.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        document.addEventListener('click', function (e) { if (!e.target.closest('.ng-fleets')) { var p = document.getElementById('ng-fleets-panel'); if (p && !p.hidden) ngToggleFleets(false); } });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') ngToggleFleets(false); });
        </script>
        <li class="ng-notify">
          <button type="button" class="ng-fleets-btn ng-notify-btn" id="ng-notify-btn" aria-expanded="false" aria-controls="ng-notify-panel" aria-label="{$LNG.nt_title}" title="{$LNG.nt_title}">
            <i class="bi bi-bell" aria-hidden="true"></i><b id="ng-notify-count"{if $new_reports < 1} hidden{/if}>{if $new_reports > 99}99+{else}{$new_reports}{/if}</b>
          </button>
          <div class="ng-fleets-panel ng-planets-panel ng-notify-panel" id="ng-notify-panel" hidden>
            <div class="ng-pl-head"><i class="bi bi-bell" aria-hidden="true"></i>{$LNG.nt_title}<button type="button" id="ng-notify-read"{if $new_reports < 1} hidden{/if}><i class="bi bi-check2-all" aria-hidden="true"></i>{$LNG.nt_read}</button></div>
            <div class="ng-notify-list" id="ng-notify-list" data-empty="{$LNG.cc_empty}" aria-live="polite"></div>
            <a class="ng-notify-all" href="game.php?page=command"><i class="bi bi-broadcast-pin" aria-hidden="true"></i>{$LNG.cc_title}</a>
          </div>
        </li>
              {if isModuleAvailable($smarty.const.MODULE_ATTACK_ALERT)}
              <li class="d-flex align-items-center">
                <span id="attack_alert" class="ng-status" data-state="calm" role="status" tabindex="0" data-calm="{$LNG.aa_status_calm}" data-spy="{$LNG.aa_status_spy}" data-attack="{$LNG.aa_status_attack}" data-none="{$LNG.aa_none}" data-own="{$LNG.aa_own}" data-ships="{$LNG.aa_ships}" data-moon="{$LNG.aa_moon}"><i class="bi bi-shield-check" aria-hidden="true"></i><span class="visually-hidden">{$LNG.aa_status_calm}</span></span>
              </li>
              {/if}
    </ul>
  </div>
</div>
<div class="dark-blur-bg menu-container box-shadow-large">
	<div class="uk-container">
    <div class="uk-grid">
      <div class="uk-width-1-1 uk-width-1-5@m uk-text-center"><a href="game.php?page=overview"><img class="logo" src="./styles/resource/images/ultimatexnova.svg" alt="ultimateXnova"/></a></div>
      <div class="uk-grid uk-width-1-1 uk-flex-middle uk-flex-center uk-width-4-5@m uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-expand@m uk-grid-small uk-grid-row-collapse uk-padding-top-remove uk-margin-remove-top">
        <!-- New Resource panel -->
       
        {foreach $resource_table as $resourceID => $resourceData}
          {if !isset($resourceData.current)}
            {$resourceData.currentt = $resourceData.max + $resourceData.used}
          {else}
            {$resourceData.currentt = 1}
          {/if}
          <div class="">
            <div class="uk-flex-middle resource {$resourceData.name} {if $resourceData.currentt > 0}resource-positive{else}resource-negative{/if} 
              {if in_array($resourceID,array(901,902,903))}  {$resourceData.production}
                {if $resourceData.current >= $resourceData.max }resource-negative{/if}
              {/if}
                ">
          
              <!-- Picture -->
              <div class="resource-picture">
                <img onclick="return Dialog.info({$resourceID});" src="{$dpath}img/res/{$resourceData.name}.webp" alt="{$LNG.tech.$resourceID}">
              </div>
              <!-- Text -->
              <div class="resource-content">
                <div class="resource-name">
                {$LNG.tech.$resourceID}
                </div>
              
                {if !isset($resourceData.current)}
                {$resourceData.currentt = $resourceData.max + $resourceData.used}
                  <div class="res_current fs-10 {if $resourceData.currentt > 0}color-green{else}color-red{/if}">
                    {$resourceData.currentt|number}
                  </div>
                {else}
                  <div class="res_current fs-10 {if isset($resourceData.max)}{if $resourceData.current >= $resourceData.max}color-red res_current_max{/if}{/if}" id="current_{$resourceData.name}" data-real="{$resourceData.current}">{if $shortly_number}{shortly_number($resourceData.current)}{else}{$resourceData.current|number}{/if}</div>
                {/if}
              </div>
              <!-- Tooltip -->
              <div class="resource-tooltip">
              {if in_array($resourceID,array(901,902,903))}
                {$LNG.resource_available}: <span id="tip_current_{$resourceData.name}">{$resourceData.current|number}</span><br>
                {$LNG.resource_capacity}: {$resourceData.max|number}<br>
                {$LNG.resource_production}: <span class="{if $resourceData.current < $resourceData.max}color-green{else}color-red{/if}">
                  {if $resourceData.current < $resourceData.max}
                  {$resourceData.production|number}&nbsp;/&nbsp;{$LNG.short_hour}
                  {else}
                  0
                  {/if}
                </span>
              {elseif $resourceID == 911}
                {$LNG.energy_available}: {($resourceData.max + $resourceData.used)|number}&nbsp;/&nbsp;{$LNG.short_hour}<br>
                {$LNG.energy_used}: {$resourceData.used|number}&nbsp;/&nbsp;{$LNG.short_hour}<br>
                {$LNG.energy_produced}: {$resourceData.max|number}&nbsp;/&nbsp;{$LNG.short_hour}<br>
              {elseif $resourceID == 921}
                {$LNG.darkmatter_available}: {$resourceData.current|number}
              {/if}
              </div>
            </div>
          </div>
        {/foreach}
        
      </div>
    </div>
   
  </div>
</div>

{if !$vmode}
<script type="text/javascript" data-ng-run>
var view_shortly_number	= {$shortly_number|json};
var vacation			= {$vmode};
$(function() {
{foreach $resource_table as $resource_data}
{if isset($resource_data.production)}
	resourceTicker({
		available: {$resource_data.current|json},
		limit: [0, {$resource_data.max|json}],
		production: {$resource_data.production|json},
		valueElem: "current_{$resource_data.name}",
		valueTooltip: "tip_current_{$resource_data.name}"
	}, true);
{/if}
{/foreach}
});
</script>
<script src="scripts/game/topnav.js?v={$REV}"></script>
{if $has_gate}<script src="scripts/game/gate.js?v={$REV}"></script>{/if}
{/if}
