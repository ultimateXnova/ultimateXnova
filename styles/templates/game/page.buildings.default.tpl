{block name="title" prepend}{$LNG.lm_buildings}{/block}
{block name="content"}

  <script>
    function showItem(id) {

      if ($('#item_big_' + id).hasClass('hidden')) {
        $('.item_big').addClass('hidden');
        $('.link_resources').addClass('hidden');
        $('.item_small').removeClass('border-color-active').removeClass('border-color-passive');
        $('#item_big_' + id).removeClass('hidden');
        $('#item_small_' + id).addClass('border-color-active');
      } else {
        $('.link_resources').removeClass('hidden');
        $('#item_big_' + id).addClass('hidden');
        $('#item_small_' + id).addClass('border-color-passive').removeClass('border-color-active');
      }
      // the 3D base flies to the opened building, and back out when it closes
      var base = document.getElementById('ng-base'), open = !$('#item_big_' + id).hasClass('hidden');
      // with the info panel open the build queue shrinks to a small chip, so the 3D view stays free
      $('.items_wrapper > .top').toggleClass('has-info', open);
      if (base) {
        if (base.__base3d) base.__base3d[open ? 'focus' : 'unfocus'](id);
        else base.__base3dPending = open ? id : null;
        if (open && window.innerWidth >= 768) base.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }
  </script>

  <div class="items_wrapper">
    <div class="top{if isset($premium_views.base_view)} top-base{/if}"{if !isset($premium_views.base_view)} style="background:url('{$dpath}images/buildings.webp?v={$REV|default:'1'}');"{/if}>
      {if isset($premium_views.base_view)}{include file=$premium_views.base_view}{/if}
      {foreach $build_info_list as $id => $element}
        <div class="item_big hidden ng-bi" id="item_big_{$id}">
          <header class="ng-bi-head">
            <img class="ng-bi-thumb hover-pointer" onclick="return Dialog.info({$id})" src="{$dpath}{$id|ngimg}" alt="{$LNG.tech.{$id}}" width="64" height="64">
            <div class="ng-bi-title">
              <h3>{$LNG.tech.{$id}}</h3>
              <span class="ng-lvl">{$LNG.bd_lvl}&nbsp;{$element.level}{if $element.level_to_build < $element.max_level}<i class="bi bi-arrow-right" aria-hidden="true"></i><b>{$element.level_to_build + 1}</b>{/if}{if $element.max_level != 255}<small>/{$element.max_level}</small>{/if}</span>
            </div>
            <button type="button" class="ng-bi-info" onclick="return Dialog.info({$id})" title="{$LNG.fcm_info}" aria-label="{$LNG.fcm_info}"><i class="bi bi-info-lg" aria-hidden="true"></i></button>
            <button type="button" class="ng-bi-close button_close" onclick="showItem({$id});" title="{$LNG.mn_close}" aria-label="{$LNG.mn_close}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
          </header>
          <p class="ng-bi-desc">{$LNG.shortDescription[$id]}</p>
          <div class="ng-bi-stats">
            <div class="ng-bi-stat"><i class="bi bi-hourglass-split" aria-hidden="true"></i><span><small>{$LNG.fgf_time}</small><b>{pretty_time($element.element_time)}</b></span></div>
            {if !empty($element.info_energy_long)}
            <div class="ng-bi-stat {if $element.info_energy_short > 0}is-good{else}is-bad{/if}"><i class="bi bi-lightning-charge" aria-hidden="true"></i><span><small>{$LNG.tech.911}</small><b>{$element.info_energy_long}</b></span></div>
            {/if}
          </div>
          {include file="shared.load.tpl" load=$element.load}
          {if !empty($element.requirements)}
          <div class="ng-bi-req{if $element.technology_satisfied} is-ok{/if}">
            <small><i class="bi {if $element.technology_satisfied}bi-check2-circle{else}bi-lock{/if}" aria-hidden="true"></i>{$LNG.bd_requirements}</small>
            <div class="ng-bi-req-list">
              {foreach $element.requirements as $req}
                <span class="{if $req.current_level >= $req.needed_level}is-ok{else}is-miss{/if}" title="{$LNG.tech.{$req.require_id}}" onclick="return Dialog.info({$req.require_id})">
                  <img src="{$dpath}{$req.require_id|ngimg}" onerror="this.onerror=null;this.src='{$dpath}{$req.require_id|ngimg}'" alt="">
                  <em>{$LNG.tech.{$req.require_id}}</em>
                  <b>{$req.current_level}/{$req.needed_level}</b>
                </span>
              {/foreach}
            </div>
          </div>
          {/if}
          <div class="ng-bi-costs">
            {foreach $element.cost_resources as $RessID => $RessAmount}
              <div class="ng-bi-res{if $element.cost_overflow[$RessID] > 0} is-short{/if}" title="{$LNG.tech.$RessID}">
                <img src="{if isset($ngResIco[$RessID])}{$dpath}img/res/{$ngResIco[$RessID]}.webp{else}{$dpath}{$RessID|ngimg}{/if}" alt="">
                <span><small>{$LNG.tech.$RessID}</small><b>{$RessAmount|number}</b>{if $element.cost_overflow[$RessID] > 0}<em>−{$element.cost_overflow[$RessID]|number}</em>{/if}</span>
              </div>
            {/foreach}
          </div>
          {$element.cost_eta nofilter}
          <div class="ng-bi-actions">
            {if $id == 21 && $element.level > 0}<a class="button-upgrade ng-bi-go" href="game.php?page=shipyard"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.bd_to_shipyard}</a>
            {elseif $id == 31 && $element.level > 0}<a class="button-upgrade ng-bi-go" href="game.php?page=research"><i class="bi bi-radioactive" aria-hidden="true"></i>{$LNG.bd_to_research}</a>{/if}
            {if $element.max_level == $element.level_to_build}
              <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-check2-all" aria-hidden="true"></i>{$LNG.bd_maxlevel}</button>
            {elseif ($is_busy.research && ($id == 6 || $id == 31)) || ($is_busy.shipyard && ($id == 15 || $id == 21))}
              <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$LNG.bd_working}</button>
            {elseif !$room_is_ok}
              <button type="button" class="button-upgrade ng-bi-note" disabled aria-disabled="true"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>{$LNG.bd_no_more_fields}</button>
            {elseif $can_build_element && $element.buyable && $element.technology_satisfied}
              <form action="game.php?page=buildings" method="post" class="build_form">
                <input type="hidden" name="cmd" value="insert">
                <input type="hidden" name="building" value="{$id}">
                <button type="submit" class="button-upgrade"><i class="bi bi-building-up" aria-hidden="true"></i>{$LNG.bd_build}<span class="ng-btn-lvl">{$element.level_to_build}<i class="bi bi-arrow-up-short" aria-hidden="true"></i>{$element.level_to_build + 1}</span></button>
              </form>
            {else}
              <button type="button" class="button-upgrade" disabled title="{$LNG.bd_build_next_level}{$element.level_to_build + 1}"><i class="bi bi-building-up" aria-hidden="true"></i>{$LNG.bd_build}<span class="ng-btn-lvl">{$element.level_to_build}<i class="bi bi-arrow-up-short" aria-hidden="true"></i>{$element.level_to_build + 1}</span></button>
            {/if}
            {if $element.level > 0}
              {if $id == 43}<a class="ng-bi-link" href="#" onclick="return Dialog.info({$id})">{$LNG.bd_jump_gate_action}</a>{/if}
              {if ($id == 44 && !$have_missiles) || $id != 44}
                <form action="game.php?page=buildings" method="post" class="destroy_form ng-bi-destroy">
                  <input type="hidden" name="cmd" value="destroy">
                  <input type="hidden" name="building" value="{$id}">
                  <button type="submit" class="button-downgrade"><i class="bi bi-hammer" aria-hidden="true"></i>{$LNG.bd_dismantle}<span class="ng-btn-lvl">{$element.level}<i class="bi bi-arrow-down-short" aria-hidden="true"></i>{$element.level - 1}</span></button>
                  <div class="ng-bi-pop">
                    <b>{$LNG.bd_price_for_destroy}</b>
                    {foreach $element.destroy_resources as $ResType => $ResCount}
                      <span>{$LNG.tech.{$ResType}} <b class="{if empty($element.destroy_overflow[$ResType])}is-good{else}is-bad{/if}">{$ResCount|number}</b></span>
                    {/foreach}
                    <span>{$LNG.bd_destroy_time} <b>{$element.destroy_time|time}</b></span>
                  </div>
                </form>
              {/if}
            {/if}
          </div>
        </div>
      {/foreach}
      <span class="page_title">{$current_pname} - {$LNG.lm_buildings}</span>
      {if !empty($queue)}
        <aside id="buildlist" class="ng-q" aria-label="{$LNG.lm_buildings}">
          {foreach $queue as $List}
            {$id = $List.element}
            {if $List@first}
              <div class="ng-q-now" data-el="{$id}" title="{$LNG.tech.{$id}}" onclick="if (!event.target.closest('form')) ngQueueFocus({$id})">
                <div class="ng-q-ring" style="--p:0">
                  <svg viewBox="0 0 100 100" aria-hidden="true"><circle class="ng-q-track" cx="50" cy="50" r="45"/><circle class="ng-q-arc" cx="50" cy="50" r="45" pathLength="100"/></svg>
                  <img src="{$dpath}{$id|ngimg}" alt="{$LNG.tech.{$id}}" width="72" height="72">
                  <span class="ng-q-pct">0%</span>
                </div>
                <div class="ng-q-info">
                  <small class="ng-q-label"><i class="bi bi-cone-striped" aria-hidden="true"></i>{$LNG.bd_in_progress}</small>
                  <strong>{$LNG.tech.{$id}}</strong>
                  <span class="ng-q-lvl">{$LNG.bd_lvl} {$List.level - 1}<i class="bi bi-arrow-right" aria-hidden="true"></i><b>{$List.level}</b></span>
                  <span class="ng-q-k">{$LNG.bd_q_left}</span>
                  <span class="ng-q-time" id="time" data-time="{$List.time}"></span>
                  <span class="ng-q-end"><i class="bi bi-flag-fill" aria-hidden="true"></i>{$LNG.bd_q_done} {$List.display}</span>
                  <div id="progressbar" class="ng-q-bar" data-time="{$List.resttime}"></div>
                </div>
                <button type="button" class="ng-q-min" title="{$LNG.bd_q_min}" aria-label="{$LNG.bd_q_min}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
                <form action="game.php?page=buildings" method="post" class="ng-q-cancel" onsubmit="return ngCancelAsk(this, event)">
                  <input type="hidden" name="cmd" value="cancel">
                  <button type="submit"><i class="bi bi-slash-circle" aria-hidden="true"></i>{$LNG.bd_cancel}</button>
                </form>
              </div>
              {if !$List@last}<div class="ng-q-next">{/if}
            {else}
                <div class="ng-q-chip" title="{$LNG.tech.{$id}} · {$List.display}" onclick="if (!event.target.closest('form')) ngQueueFocus({$id})">
                  <img src="{$dpath}{$id|ngimg}" alt="" width="34" height="34">
                  <span class="ng-q-chip-txt"><span>{$LNG.tech.{$id}}</span><b>{$LNG.bd_lvl} {$List.level}</b></span>
                  <form action="game.php?page=buildings" method="post">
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
      {$fpct = 0}{if $max_field > 0}{$fpct = min(100, $used_field * 100 / $max_field)}{/if}
      <div class="title ng-bstats">
        <div class="ng-bstat ng-bstat-fields{if $fpct >= 90} is-full{elseif $fpct >= 70} is-tight{/if}">
          <i class="bi bi-grid-3x3" aria-hidden="true"></i>
          <div class="ng-bstat-body">
            <div class="ng-bstat-row"><span>{$LNG.pm_fields}</span><b>{$used_field} <small>/ {$max_field}</small></b><em>{max(0, $max_field - $used_field)} {$LNG.ov_free}</em></div>
            <div class="ng-bstat-bar" role="progressbar" aria-valuenow="{$used_field}" aria-valuemin="0" aria-valuemax="{$max_field}"><span style="width:{$fpct}%"></span></div>
          </div>
        </div>
        <div class="ng-bstat ng-bstat-points">
          <i class="bi bi-trophy" aria-hidden="true"></i>
          <div class="ng-bstat-body">
            <div class="ng-bstat-row"><span>{$LNG.st_points}</span><b>{$user_build_points}</b></div>
          </div>
        </div>
      </div>
      <div class="ng-btabs" role="tablist">
        {foreach $build_groups as $build_group}
          {$cnt = 0}{foreach $build_info_list as $e}{if $e.group == $build_group}{$cnt = $cnt + 1}{/if}{/foreach}
          {if $cnt > 0}
          <button type="button" role="tab" class="ng-btab" data-group="{$build_group}" onclick="ngBuildTab({$build_group})">{if $build_group == 1}<i class="bi bi-lightning-charge" aria-hidden="true"></i>{$LNG.bd_tab_production}{elseif $build_group == 3}<i class="bi bi-box-seam" aria-hidden="true"></i>{$LNG.in_storage}{elseif $build_group == 4}<i class="bi bi-stars" aria-hidden="true"></i>{$own_group}{else}<i class="bi bi-buildings" aria-hidden="true"></i>{$LNG.lm_facilities}{/if}<span>{$cnt}</span></button>
          {/if}
        {/foreach}
        <button type="button" role="tab" class="ng-btab" data-group="res" onclick="ngBuildTab('res')"><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.lm_resources}</button>
        {if $jump_gate_level > 0}<a class="ng-btab-link" href="#" onclick="return Dialog.info(43)">{$LNG.bd_jump_gate_action}</a>{/if}
      </div>
      {foreach $build_groups as $build_group}
      <div class="list" data-group="{$build_group}" role="tabpanel">
        {foreach $build_info_list as $id => $element}
          {if $element.group != $build_group}{continue}{/if}
          <div class="item_small" onclick="showItem({$id})" id="item_small_{$id}">
            <div class="tooltip tooltip_top">
              <table class="table table-gow table-sm fs-12">
                <thead>
                  <tr>
                    <th colspan="2">
                      {$LNG.tech.{$id}}
                    </th>
                  </tr>
                </thead>
                <tbody>
                  {if $element.cost_eta}<tr><td colspan="2">{$element.cost_eta nofilter}</td></tr>{/if}
                  {if !$element.technology_satisfied && !empty($element.requirements)}
                    <tr>
                      <th colspan='2' class='color-red'>{$LNG.tech_not_satisfied}</th>
                    </tr>
                    {foreach $element.requirements as $currentRequire}
                      <tr>
                        <td class='color-red'>
                          <img class='mx-2 hover-pointer' src='{$dpath}{$currentRequire.require_id|ngimg}'
                            alt='{$LNG.tech.{$currentRequire.require_id}}' width='30' height='30'>
                        </td>
                        <td class='color-red align-middle text-end'><span
                            class='color-blue'>{$LNG.tech.{$currentRequire.require_id}}</span>&nbsp;(<span
                            class='color-yellow'>{$currentRequire.current_level}</span>&nbsp;/&nbsp;{$currentRequire.needed_level})</td>
                      </tr>
                    {/foreach}
                  {/if}
                </tbody>
              </table>
            </div>
            <div class="level_info">
              {$element.level}
            </div>
            {if !$can_build_element || !$room_is_ok || !$element.buyable || !$element.technology_satisfied || ($is_busy.research && ($id == 6 || $id == 31)) || ($is_busy.shipyard && ($id == 15 || $id == 21))}
              <div class="black-screen"></div>
            {/if}
            <img class="hover-pointer" src="{$dpath}{$id|ngimg}" alt="{$LNG.tech.{$id}}" width="90" height="90">
            {if $can_build_element && $room_is_ok && $element.buyable && $element.technology_satisfied && !($is_busy.research && ($id == 6 || $id == 31)) && !($is_busy.shipyard && ($id == 15 || $id == 21))}
              <form action="game.php?page=buildings" method="post">
                <input type="hidden" name="cmd" value="insert">
                <input type="hidden" name="building" value="{$id}">
                <button type="submit" class="button_upgrade_small">
                  <div class="tooltip tooltip_top">
                    {$LNG.bd_build_next_level}{$element.level_to_build + 1}
                  </div>
                </button>
              </form>
            {/if}
            <div class="name_info">
              {$LNG.tech.{$id}}
            </div>
          </div>
        {/foreach}
      </div>
      {/foreach}
      <div class="list ng-rs-panel" data-group="res" role="tabpanel" hidden></div>
      <script>
        // resource settings live in their own tab: loaded on demand, saved without leaving the page
        function ngLoadRes(html) {
          var p = document.querySelector('.ng-rs-panel'); if (!p) return;
          var c = new DOMParser().parseFromString(html, 'text/html').querySelector('#ng-rs-form');
          p.innerHTML = ''; if (!c) return; p.appendChild(c); p.dataset.loaded = 1;
          c.addEventListener('submit', function (ev) {
            ev.preventDefault(); c.classList.add('is-busy');
            fetch(c.action, { method: 'POST', body: new FormData(c), credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(ngLoadRes);
          });
        }
        // a click on the build queue flies the camera to that building and opens its panel
        function ngCancelAsk(form, ev) {
  if (form.dataset.ok) return true;
  ev.preventDefault();
  var refund = {$cancelRefund|default:[]|json_encode};
  var name = document.querySelector('.ng-q-now strong') ? document.querySelector('.ng-q-now strong').textContent : '';
  var rows = refund.map(function (r) { return '<li><img src="{$dpath}img/res/' + r.ico + '.webp" alt=""><span>' + r.name + '</span><b>+' + r.amount + '</b></li>'; }).join('');
  Dialog.ask({
    icon: 'bi-exclamation-triangle', title: '{$LNG.bd_cancel_q|escape:"javascript"}',
    html: '<p class="ng-ask-lead"><b>' + name + '</b></p>' + (rows ? '<p class="ng-ask-k">{$LNG.bd_cancel_refund|escape:"javascript"}</p><ul class="ng-ask-refund">' + rows + '</ul>' : '<p class="ng-ask-k">{$LNG.bd_cancel_norefund|escape:"javascript"}</p>'),
    ok: '{$LNG.bd_cancel_do|escape:"javascript"}', cancel: '{$LNG.bd_cancel_keep|escape:"javascript"}', danger: true
  }).then(function (yes) { if (yes) { form.dataset.ok = 1; form.submit(); } });
  return false;
}
function ngQueueFocus(id) {
          if (!document.getElementById('item_big_' + id)) return;
          if ($('#item_big_' + id).hasClass('hidden')) showItem(id);
          var b = document.getElementById('ng-base'); if (b) b.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        function ngBuildTab(g) {
          if (g === 'res') { var p = document.querySelector('.ng-rs-panel'); if (p && !p.dataset.loaded) { p.innerHTML = '<div class="ng-modal-load"><i class="bi bi-arrow-repeat"></i></div>'; fetch('game.php?page=resources&embed=1', { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(ngLoadRes); } }
          document.querySelectorAll('.ng-btab').forEach(function (b) { var on = b.dataset.group == g; b.classList.toggle('is-active', on); b.setAttribute('aria-selected', on); });
          document.querySelectorAll('.items_wrapper .bottom > .list[data-group]').forEach(function (l) { l.hidden = l.dataset.group != g; });
          var hd = document.querySelector('.items_wrapper > .top:not(.top-base)'); if (hd) hd.style.backgroundImage = "url('{$dpath}images/" + (g == 2 ? 'facilities' : 'buildings') + ".webp?v={$REV|default:'1'}')";
          try { localStorage.setItem('ngBuildTab', g); } catch (e) {}
        }
        (function () {
          var g = null; try { g = localStorage.getItem('ngBuildTab'); } catch (e) {}
          if (location.hash === '#res') g = 'res';
          if (!g || !document.querySelector('.ng-btab[data-group="' + g + '"]')) { var f = document.querySelector('.ng-btab'); g = f ? f.dataset.group : 1; }
          ngBuildTab(g);
        })();
      </script>
    </div>
  </div>

{/block}
