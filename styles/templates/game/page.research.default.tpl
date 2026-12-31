{block name="title" prepend}{$LNG.lm_research}{/block}
{block name="content"}
{include file="research.tabs.tpl"}
<script>
  function showItem(id) {
    var big = $('#item_big_' + id), open = big.hasClass('hidden');
    $('.items_wrapper .item_big').addClass('hidden');
    $('.items_wrapper .item_small').removeClass('border-color-active');
    if (open) {
      var small = $('#item_small_' + id).addClass('border-color-active')[0];
      big.removeClass('hidden');
      if (small && small.hidden) ngLabTab(small.dataset.cat); // chosen in the 3D view
    }
    $('.items_wrapper > .top').toggleClass('has-info', open);
  }
</script>

{if $IsLabinBuild}
<div class="ng-sy-alert"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>{$LNG.bd_building_lab}</div>
{/if}

<div class="items_wrapper ng-rs">
  <div class="top ng-rs-top{if isset($premium_views.lab)} top-base top-hangar{/if}"{if !isset($premium_views.lab)} style="background:url('{$dpath}images/research.webp?v={$REV|default:'1'}');"{/if}>
    {if isset($premium_views.lab)}<div class="ng-stage">{include file=$premium_views.lab}</div>{/if}
    {foreach $ResearchList as $ID => $Element}
    <div class="item_big hidden ng-bi" id="item_big_{$ID}">
      <header class="ng-bi-head">
        <img class="ng-bi-thumb hover-pointer" onclick="return Dialog.info({$ID})" src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}" width="64" height="64">
        <div class="ng-bi-title">
          <h3>{$LNG.tech.{$ID}}</h3>
          <span class="ng-lvl">{$LNG.bd_lvl}&nbsp;{$Element.level}{if $Element.levelToBuild < $Element.maxLevel}<i class="bi bi-arrow-right" aria-hidden="true"></i><b>{$Element.levelToBuild + 1}</b>{/if}{if $Element.maxLevel != 255}<small>/{$Element.maxLevel}</small>{/if}</span>
        </div>
        <button type="button" class="ng-bi-info" onclick="return Dialog.info({$ID})" title="{$LNG.fcm_info}" aria-label="{$LNG.fcm_info}"><i class="bi bi-info-lg" aria-hidden="true"></i></button>
        <button type="button" class="ng-bi-close button_close" onclick="showItem({$ID});" title="{$LNG.mn_close}" aria-label="{$LNG.mn_close}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      </header>
      <p class="ng-bi-desc">{$LNG.shortDescription[$ID]}</p>
      <div class="ng-bi-stats">
        <div class="ng-bi-stat"><i class="bi bi-hourglass-split" aria-hidden="true"></i><span><small>{$LNG.fgf_time}</small><b>{pretty_time($Element.elementTime)}</b></span></div>
        {foreach $Element.effects.stats as $fx}
        <div class="ng-bi-stat{if $fx.now != $fx.next} is-good{/if}"><i class="bi {$fx.icon}" aria-hidden="true"></i><span><small>{$fx.label}</small><b>{$fx.now}{if $fx.now != $fx.next} <i class="bi bi-arrow-right" aria-hidden="true"></i> {$fx.next}{/if}</b></span></div>
        {/foreach}
      </div>
      {if !empty($Element.effects.ships)}
      <div class="ng-bi-req is-fx">
        <small><i class="bi bi-speedometer2" aria-hidden="true"></i>{$LNG.rs_ships}</small>
        <div class="ng-bi-req-list">
          {foreach $Element.effects.ships as $sp}<span title="{$LNG.tech.{$sp.id}}" onclick="return Dialog.info({$sp.id})"><img src="{$dpath}{$sp.id|ngimg}" alt=""><em>{$LNG.tech.{$sp.id}}</em><b>{$sp.now} <i class="bi bi-arrow-right" aria-hidden="true"></i> {$sp.next}</b></span>{/foreach}
        </div>
      </div>
      {/if}
      {if !empty($Element.unlocks)}
      <div class="ng-bi-req is-fx">
        <small><i class="bi bi-unlock" aria-hidden="true"></i>{$LNG.rs_unlocks}</small>
        <div class="ng-bi-req-list">
          {foreach $Element.unlocks as $uid => $ulv}<span{if $ulv <= $Element.level} class="is-ok"{/if} title="{$LNG.tech.{$uid}}" onclick="return Dialog.info({$uid})"><img src="{$dpath}{$uid|ngimg}" alt=""><em>{$LNG.tech.{$uid}}</em><b>{$LNG.bd_lvl} {$ulv}</b></span>{/foreach}
        </div>
      </div>
      {/if}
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
      {$Element.cost_eta nofilter}
      <div class="ng-bi-actions">
        {if $Element.maxLevel == $Element.levelToBuild}
          <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-check2-all" aria-hidden="true"></i>{$LNG.bd_maxlevel}</button>
        {elseif $IsLabinBuild}
          <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.bd_building_lab}</button>
        {elseif !$IsFullQueue && $Element.buyable && $Element.technologySatisfied}
          <form action="game.php?page=research" method="post" class="build_form">
            <input type="hidden" name="cmd" value="insert">
            <input type="hidden" name="tech" value="{$ID}">
            <button type="submit" class="button-upgrade"><i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.bd_research}<span class="ng-btn-lvl">{$Element.levelToBuild}<i class="bi bi-arrow-up-short" aria-hidden="true"></i>{$Element.levelToBuild + 1}</span></button>
          </form>
        {else}
          <button type="button" class="button-upgrade" disabled title="{$LNG.bd_tech_next_level}{$Element.levelToBuild + 1}"><i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.bd_research}<span class="ng-btn-lvl">{$Element.levelToBuild}<i class="bi bi-arrow-up-short" aria-hidden="true"></i>{$Element.levelToBuild + 1}</span></button>
        {/if}
      </div>
    </div>
    {/foreach}
    <span class="page_title">{$LNG.lm_research}</span>
    {if !empty($Queue)}
      <aside id="buildlist" class="ng-q" aria-label="{$LNG.lm_research}">
        {foreach $Queue as $List}
          {$id = $List.element}
          {if $List@first}
            <div class="ng-q-now" data-el="{$id}" title="{$LNG.tech.{$id}}" onclick="if (!event.target.closest('form')) showItem({$id})">
              <div class="ng-q-ring" style="--p:0">
                <svg viewBox="0 0 100 100" aria-hidden="true"><circle class="ng-q-track" cx="50" cy="50" r="45"/><circle class="ng-q-arc" cx="50" cy="50" r="45" pathLength="100"/></svg>
                <img src="{$dpath}{$id|ngimg}" alt="{$LNG.tech.{$id}}" width="72" height="72">
                <span class="ng-q-pct">0%</span>
              </div>
              <div class="ng-q-info">
                <small class="ng-q-label"><i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.bd_in_progress}</small>
                <strong>{$LNG.tech.{$id}}</strong>
                <span class="ng-q-lvl">{$LNG.bd_lvl} {$List.level - 1}<i class="bi bi-arrow-right" aria-hidden="true"></i><b>{$List.level}</b></span>
                <span class="ng-q-k">{$LNG.bd_q_left}</span>
                <span class="ng-q-time" id="time" data-time="{$List.time}"></span>
                <span class="ng-q-end"><i class="bi bi-flag-fill" aria-hidden="true"></i>{$LNG.bd_q_done} {$List.display}</span>
                <div id="progressbar" class="ng-q-bar" data-time="{$List.resttime}"></div>
              </div>
              <button type="button" class="ng-q-min" title="{$LNG.bd_q_min}" aria-label="{$LNG.bd_q_min}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
              <form action="game.php?page=research" method="post" class="ng-q-cancel" onsubmit="return ngRsCancelAsk(this, event)">
                <input type="hidden" name="cmd" value="cancel">
                <button type="submit"><i class="bi bi-slash-circle" aria-hidden="true"></i>{$LNG.bd_cancel}</button>
              </form>
            </div>
            {if !$List@last}<div class="ng-q-next">{/if}
          {else}
              <div class="ng-q-chip" title="{$LNG.tech.{$id}} · {$List.display}">
                <img src="{$dpath}{$id|ngimg}" alt="" width="34" height="34">
                <span class="ng-q-chip-txt"><span>{$LNG.tech.{$id}}</span><b>{$LNG.bd_lvl} {$List.level}</b></span>
                <form action="game.php?page=research" method="post">
                  <input type="hidden" name="listid" value="{$List@iteration}">
                  <input type="hidden" name="cmd" value="remove">
                  <button type="submit" aria-label="{$LNG.bd_cancel}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </form>
              </div>
            {if $List@last}</div>{/if}
          {/if}
        {/foreach}
      </aside>
      <script>
function ngRsCancelAsk(form, ev) {
  if (form.dataset.ok) return true;
  ev.preventDefault();
  Dialog.ask({
    icon: 'bi-exclamation-triangle', title: '{$LNG.bd_cancel}?', html: '<p class="ng-ask-lead"><b>' + form.closest('.ng-q-now').querySelector('strong').textContent + '</b></p>',
    ok: '{$LNG.bd_cancel|escape:"javascript"}', cancel: '{$LNG.gl_no|escape:"javascript"}', danger: true
  }).then(function (yes) { if (yes) { form.dataset.ok = 1; form.submit(); } });
  return false;
}
        (function () {
          var q = document.getElementById('buildlist'); if (!q) return;
          var ring = q.querySelector('.ng-q-ring'), pct = q.querySelector('.ng-q-pct'), t = q.querySelector('#time'), bar = q.querySelector('#progressbar');
          var total = +t.dataset.time || 0, rest = +bar.dataset.time || 0, t0 = Date.now();
          function tick() {
            var left = Math.max(0, rest - (Date.now() - t0) / 1000), p = total > 0 ? Math.min(100, Math.max(0, 100 - left / total * 100)) : 100;
            ring.style.setProperty('--p', p.toFixed(2)); pct.textContent = Math.floor(p) + '%';
          }
          tick(); setInterval(tick, 1000);
        })();
      </script>
    {/if}
  </div>

  <div class="bottom">
    <div class="title ng-bstats">
      <div class="ng-bstat ng-bstat-fields">
        <i class="bi bi-cpu" aria-hidden="true"></i>
        <div class="ng-bstat-body">
          
          <div class="ng-bstat-row"><span>{$LNG.lm_research}</span><b>{$rsTotal|number}</b></div>
        </div>
      </div>
      <div class="ng-bstat ng-bstat-points">
        <i class="bi bi-trophy" aria-hidden="true"></i>
        <div class="ng-bstat-body">
          <div class="ng-bstat-row"><span>{$LNG.st_points}</span><b>{$userTechPoints}</b></div>
        </div>
      </div>
    </div>
    <div class="ng-btabs" role="tablist">
      <button type="button" role="tab" class="ng-btab" data-group="all" onclick="ngLabTab('all')"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>{$LNG.rs_cat_all}<span>{count($ResearchList)}</span></button>
      {foreach $rs_cats as $cat => $c}<button type="button" role="tab" class="ng-btab" data-group="{$cat}" onclick="ngLabTab('{$cat}')"><i class="bi {$c.icon}" aria-hidden="true"></i>{$c.name}<span>{$c.count}</span></button>{/foreach}
    </div>
    <div class="list">
      {foreach $ResearchList as $ID => $Element}
        <div class="item_small" onclick="showItem({$ID})" id="item_small_{$ID}" data-cat="{$Element.cat}">
          <div class="tooltip tooltip_top">
            <table class="table table-gow table-sm fs-12">
              <thead><tr><th colspan="2">{$LNG.tech.{$ID}}</th></tr></thead>
              <tbody>
                {if $Element.cost_eta}<tr><td colspan="2">{$Element.cost_eta nofilter}</td></tr>{/if}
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
          <div class="level_info">{$Element.level}</div>
          {if !(!$IsLabinBuild && !$IsFullQueue && $Element.buyable && $Element.technologySatisfied && $Element.maxLevel != $Element.levelToBuild)}<div class="black-screen"></div>{/if}
          <img class="hover-pointer" src="{$dpath}{$ID|ngimg}" alt="{$LNG.tech.{$ID}}" width="90" height="90">
          {if !$IsLabinBuild && !$IsFullQueue && $Element.buyable && $Element.technologySatisfied && $Element.maxLevel != $Element.levelToBuild}
            <form action="game.php?page=research" method="post">
              <input type="hidden" name="cmd" value="insert">
              <input type="hidden" name="tech" value="{$ID}">
              <button type="submit" class="button_upgrade_small" onclick="event.stopPropagation()">
                <div class="tooltip tooltip_top">{$LNG.bd_build_next_level}{$Element.levelToBuild + 1}</div>
              </button>
            </form>
          {/if}
          <div class="name_info">{$LNG.tech.{$ID}}</div>
        </div>
      {/foreach}
    </div>
  </div>
</div>
<script>
  function ngLabTab(g) {
    document.querySelectorAll('.ng-btab').forEach(function (b) { var on = b.dataset.group === g; b.classList.toggle('is-active', on); b.setAttribute('aria-selected', on); });
    document.querySelectorAll('.items_wrapper .item_small[data-cat]').forEach(function (i) { i.hidden = g !== 'all' && i.dataset.cat !== g; });
    try { localStorage.setItem('ngLabTab', g); } catch (e) {}
  }
  (function () {
    var g = null; try { g = localStorage.getItem('ngLabTab'); } catch (e) {}
    ngLabTab(g && document.querySelector('.ng-btab[data-group="' + g + '"]') ? g : 'all');
  })();
</script>
{/block}
