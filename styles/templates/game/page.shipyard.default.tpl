{block name="title" prepend}{if $mode == "defense"}{$LNG.lm_defenses}{else}{$LNG.lm_shipyard}{/if}{/block}
{block name="content"}
<script src="./scripts/base/avoid_submit_on_refresh.js?v={$REV}" type="text/javascript"></script>
<script>
  function showItem(id) {
    var big = $('#item_big_' + id), open = big.hasClass('hidden');
    $('.items_wrapper .item_big').addClass('hidden');
    $('.items_wrapper .item_small').removeClass('border-color-active');
    if (open) { big.removeClass('hidden'); $('#item_small_' + id).addClass('border-color-active'); }
    $('.items_wrapper > .top').toggleClass('has-info', open);
    var stage = document.getElementById('ng-hangar');
    if (stage && stage.__base3d) stage.__base3d[open ? 'focus' : 'unfocus'](id);
    if (open && stage && window.innerWidth >= 768) stage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  function ngSyAmount(id, step, max) {
    var i = document.getElementById('input_' + id); if (!i) return;
    var v = step === 'max' ? max : Math.max(0, (parseInt(i.value, 10) || 0) + step);
    i.value = Math.min(v, max);
  }
</script>

{if !$NotBuilding}
<div class="ng-sy-alert"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>{$LNG.bd_building_shipyard}</div>
{/if}

{if $mode == "defense" && isModuleAvailable($smarty.const.MODULE_COLLECT_MINES)}
<form class="ng-collect" action="game.php?page=collectMines" method="post">
  <input type="hidden" name="from" value="defense">
  <i class="bi bi-box-arrow-in-down ng-collect-icon" aria-hidden="true"></i>
  <span class="ng-collect-text">{$LNG.cm_collect_hint}</span>
  <button class="ng-btn ng-btn-primary" type="submit"><i class="bi bi-shield-check" aria-hidden="true"></i> {$LNG.cm_collect_mines_submit|replace:'!':''}</button>
</form>
{/if}

<div class="items_wrapper ng-sy">
  <div class="top{if isset($premium_views.hangar)} top-base top-hangar{/if}"{if !isset($premium_views.hangar)} style="background:url('{$dpath}images/{if $mode == "defense"}defense{else}hangar{/if}.webp?v={$REV|default:'1'}');"{/if}>
    {if isset($premium_views.hangar)}<div class="ng-stage">{include file=$premium_views.hangar}</div>{/if}
    {foreach $elementList as $ID => $Element}
    <div class="item_big hidden ng-bi" id="item_big_{$ID}">
      <header class="ng-bi-head">
        <img class="ng-bi-thumb hover-pointer" onclick="return Dialog.info({$ID})" src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}" width="64" height="64">
        <div class="ng-bi-title">
          <h3>{$LNG.tech.{$ID}}</h3>
          <span class="ng-lvl"><i class="bi bi-stack" aria-hidden="true"></i><span id="val_{$ID}"> ({$LNG.bd_available}{$Element.available|number})</span></span>
        </div>
        <button type="button" class="ng-bi-info" onclick="return Dialog.info({$ID})" title="{$LNG.fcm_info}"><i class="bi bi-info-circle" aria-hidden="true"></i></button>
        <button type="button" class="ng-bi-close button_close" onclick="showItem({$ID});" aria-label="X"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      </header>
      <p class="ng-bi-desc">{$LNG.shortDescription[$ID]}</p>
      <div class="ng-bi-stats">
        <div class="ng-bi-stat"><i class="bi bi-hourglass-split" aria-hidden="true"></i><span><small>{$LNG.fgf_time}</small><b>{pretty_time($Element.elementTime)}</b></span></div>
        {if $Element.attack > 0}<div class="ng-bi-stat"><i class="bi bi-bullseye" aria-hidden="true"></i><span><small>{$LNG.in_attack_pt}</small><b>{$Element.attack|number}</b></span></div>{/if}
        {if $Element.shield > 0}<div class="ng-bi-stat"><i class="bi bi-shield-shaded" aria-hidden="true"></i><span><small>{$LNG.in_shield_pt}</small><b>{$Element.shield|number}</b></span></div>{/if}
        {if $Element.structure > 0}<div class="ng-bi-stat"><i class="bi bi-bricks" aria-hidden="true"></i><span><small>{$LNG.in_struct_pt}</small><b>{$Element.structure|number}</b></span></div>{/if}
        {if $Element.capacity > 0}<div class="ng-bi-stat"><i class="bi bi-box-seam" aria-hidden="true"></i><span><small>{$LNG.in_capacity}</small><b>{$Element.capacity|number}</b></span></div>{/if}
        {if $ID == 212}<div class="ng-bi-stat is-good"><i class="bi bi-lightning-charge" aria-hidden="true"></i><span><small>{$LNG.tech.911}</small><b>+{$SolarEnergy}</b></span></div>{/if}
      </div>
      {if !empty($Element.requirements)}
      <div class="ng-bi-req{if $Element.technologySatisfied} is-ok{/if}">
        <small><i class="bi {if $Element.technologySatisfied}bi-check2-circle{else}bi-lock{/if}" aria-hidden="true"></i>{$LNG.bd_requirements}</small>
        <div class="ng-bi-req-list">
          {foreach $Element.requirements as $req}
            <span class="{if $req.currentLevel >= $req.neededLevel}is-ok{else}is-miss{/if}" title="{$LNG.tech.{$req.requireID}}" onclick="return Dialog.info({$req.requireID})">
              <img src="{$dpath}{$req.requireID|ngimg}" alt="">
              <em>{$LNG.tech.{$req.requireID}}</em>
              <b>{$req.currentLevel}/{$req.neededLevel}</b>
            </span>
          {/foreach}
        </div>
      </div>
      {/if}
      <div class="ng-bi-costs">
        {foreach $Element.costResources as $RessID => $RessAmount}
          <div class="ng-bi-res{if $Element.costOverflow[$RessID] > 0} is-short{/if}" title="{$LNG.tech.$RessID}">
            <img src="{if isset($ngResIco[$RessID])}{$dpath}img/res/{$ngResIco[$RessID]}.webp{else}{$dpath}{$RessID|ngimg}{/if}" alt="">
            <span><small>{$LNG.tech.$RessID}</small><b>{$RessAmount|number}</b>{if $Element.costOverflow[$RessID] > 0}<em>−{$Element.costOverflow[$RessID]|number}</em>{/if}</span>
          </div>
        {/foreach}
      </div>
      <div class="ng-bi-actions">
        {if $Element.AlreadyBuild}
          <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-shield-check" aria-hidden="true"></i>{$LNG.bd_protection_shield_only_one}</button>
        {elseif !$Element.technologySatisfied}
          <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-lock" aria-hidden="true"></i>{$LNG.tech_not_satisfied}</button>
        {elseif $NotBuilding && $Element.buyable}
          <form class="ng-sy-form" action="game.php?page=shipyard&amp;mode={$mode}" method="post" id="s{$ID}">
            <div class="ng-sy-amount">
              <button type="button" onclick="ngSyAmount({$ID}, -1, {$Element.maxBuildable})" aria-label="-"><i class="bi bi-dash" aria-hidden="true"></i></button>
              <input type="number" min="0" max="{$Element.maxBuildable}" name="fmenge[{$ID}]" id="input_{$ID}" value="1" inputmode="numeric">
              <button type="button" onclick="ngSyAmount({$ID}, 1, {$Element.maxBuildable})" aria-label="+"><i class="bi bi-plus" aria-hidden="true"></i></button>
              <button type="button" class="ng-sy-max" onclick="ngSyAmount({$ID}, 'max', {$Element.maxBuildable})" title="{$LNG.bd_max_ships_long}">{$LNG.bd_max_ships} <b>{$Element.maxBuildable|number}</b></button>
            </div>
            <button type="submit" class="button-upgrade"><i class="bi bi-{if $mode == "defense"}shield-plus{else}rocket-takeoff{/if}" aria-hidden="true"></i>{$LNG.bd_build_ships}</button>
          </form>
        {elseif !$NotBuilding}
          <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.bd_building_shipyard}</button>
        {else}
          <button type="button" class="button-upgrade" disabled><i class="bi bi-{if $mode == "defense"}shield-plus{else}rocket-takeoff{/if}" aria-hidden="true"></i>{$LNG.bd_build_ships}</button>
        {/if}
      </div>
    </div>
    {/foreach}
    <span class="page_title">{if $mode == "defense"}{$LNG.lm_defenses}{else}{$LNG.lm_shipyard}{/if}</span>
    {if !empty($BuildList)}
    <aside id="buildlist" class="ng-q ng-sy-queue" aria-label="{if $mode == "defense"}{$LNG.lm_defenses}{else}{$LNG.lm_shipyard}{/if}">
      {foreach $BuildList.queue as $q}
      {if $q@first}
      <div class="ng-q-now" data-el="{$q[3]}">
        <div class="ng-q-ring" id="syq-ring" style="--p:0">
          <svg viewBox="0 0 100 100" aria-hidden="true"><circle class="ng-q-track" cx="50" cy="50" r="45"/><circle class="ng-q-arc" cx="50" cy="50" r="45" pathLength="100"/></svg>
          <img src="{$dpath}{$q[3]|ngimg}" alt="{$q[0]}" width="72" height="72">
          <span class="ng-q-pct" id="syq-pct">0%</span>
        </div>
        <div class="ng-q-info">
          <small class="ng-q-label"><i class="bi bi-gear-wide-connected ng-sy-gear" aria-hidden="true"></i>{$LNG.bd_operating}</small>
          <strong>{$q[0]}</strong>
          <span class="ng-q-lvl">× <b id="syq-count">{$q[1]|number_format:0:',':'.'}</b></span>
          <span class="ng-q-k">{$LNG.bd_q_left}</span>
          <span class="ng-q-time" id="bx"></span>
          <span class="ng-q-end"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.sy_q_all} <b id="timeleft"></b></span>
        </div>
        <button type="button" class="ng-q-min" title="{$LNG.bd_q_min}" aria-label="{$LNG.bd_q_min}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
        <form action="game.php?page=shipyard&amp;mode={$mode}" method="post" class="ng-q-cancel" onsubmit="return ngSyCancelAsk(this, event)">
          <input type="hidden" name="action" value="delete"><input type="hidden" name="auftr[]" value="0">
          <button type="submit"><i class="bi bi-slash-circle" aria-hidden="true"></i>{$LNG.bd_cancel}</button>
        </form>
      </div>
      {if !$q@last}<div class="ng-q-next">{/if}
      {else}
        <div class="ng-q-chip" title="{$q[0]}">
          <img src="{$dpath}{$q[3]|ngimg}" alt="" width="34" height="34">
          <span class="ng-q-chip-txt"><span>{$q[0]}</span><b>× {$q[1]|number_format:0:',':'.'}</b></span>
          <form action="game.php?page=shipyard&amp;mode={$mode}" method="post" onsubmit="return ngSyCancelAsk(this, event)">
            <input type="hidden" name="action" value="delete"><input type="hidden" name="auftr[]" value="{$q@index}">
            <button type="submit" aria-label="{$LNG.bd_cancel}"><i class="bi bi-x" aria-hidden="true"></i></button>
          </form>
        </div>
      {if $q@last}</div>{/if}
      {/if}
      {/foreach}
    </aside>
    {/if}
  </div>

  <div class="bottom">
    <div class="title ng-bstats">
      <div class="ng-bstat ng-bstat-fields">
        <i class="bi bi-{if $mode == "defense"}shield-shaded{else}rocket-takeoff{/if}" aria-hidden="true"></i>
        <div class="ng-bstat-body">
          
          <div class="ng-bstat-row"><span>{if $mode == "defense"}{$LNG.lm_defenses}{else}{$LNG.lm_shipyard}{/if}</span><b>{$syTotal|number}</b></div>
        </div>
      </div>
      <div class="ng-bstat ng-bstat-points">
        <i class="bi bi-trophy" aria-hidden="true"></i>
        <div class="ng-bstat-body">
          <div class="ng-bstat-row"><span>{$LNG.st_points}</span><b>{if $mode == "defense"}{$userDefensePoints}{else}{$userFleetPoints}{/if}</b></div>
        </div>
      </div>
    </div>

    <div class="list">
      {foreach $elementList as $ID => $Element}
        <div class="item_small" onclick="showItem({$ID})" id="item_small_{$ID}">
          <div class="tooltip tooltip_top">
            <table class="table table-gow table-sm fs-12">
              <thead><tr><th colspan="2">{$LNG.tech.{$ID}}</th></tr></thead>
              <tbody>
                {if !$Element.technologySatisfied && !empty($Element.requirements)}
                  <tr><th colspan="2" class="color-red">{$LNG.tech_not_satisfied}</th></tr>
                  {foreach $Element.requirements as $req}
                    <tr>
                      <td class="color-red"><img class="mx-2" src="{$dpath}{$req.requireID|ngimg}" alt="" width="30" height="30"></td>
                      <td class="color-red align-middle text-end"><span class="color-blue">{$LNG.tech.{$req.requireID}}</span>&nbsp;(<span class="color-yellow">{$req.currentLevel}</span>&nbsp;/&nbsp;{$req.neededLevel})</td>
                    </tr>
                  {/foreach}
                {/if}
              </tbody>
            </table>
          </div>
          <div class="level_info">{shortly_number($Element.available)}</div>
          {if !$Element.buyable || !$Element.technologySatisfied || $Element.AlreadyBuild}<div class="black-screen"></div>{/if}
          <img class="hover-pointer" src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}" width="90" height="90">
          <div class="name_info">{$LNG.tech.{$ID}}</div>
        </div>
      {/foreach}
    </div>
  </div>
</div>

{block name="script" append}
<script type="text/javascript">
data			= {$BuildList|json};
bd_operating	= '{$LNG.bd_operating}';
bd_available	= '{$LNG.bd_available}';
function ngSyCancelAsk(form, ev) {
  if (form.dataset.ok) return true;
  ev.preventDefault();
  var chip = form.closest('.ng-q-chip, .ng-q-now'), name = chip ? (chip.querySelector('strong, .ng-q-chip-txt span') || {}).textContent : '';
  Dialog.ask({
    icon: 'bi-exclamation-triangle', title: '{$LNG.bd_cancel_q|escape:"javascript"}',
    html: '<p class="ng-ask-lead"><b>' + (name || '') + '</b></p><p class="ng-ask-k">{$LNG.bd_cancel_warning|escape:"javascript"}</p>',
    ok: '{$LNG.bd_cancel_do|escape:"javascript"}', cancel: '{$LNG.bd_cancel_keep|escape:"javascript"}', danger: true
  }).then(function (yes) { if (yes) { form.dataset.ok = 1; form.submit(); } });
  return false;
}
</script>
{if !empty($BuildList)}
<script src="scripts/base/bcmath.js?v={$REV}"></script>
<script src="scripts/game/shipyard.js?v={$REV|default:1}"></script>
<script type="text/javascript">
$(function() { ShipyardInit(); });
</script>
{/if}
{/block}
{/block}
