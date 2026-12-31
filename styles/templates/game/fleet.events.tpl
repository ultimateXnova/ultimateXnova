<div class="fleet_events ng-fc-list">
  {foreach $fleet_groups as $fleet}
    <div class="ng-fc is-{$fleet.kind} ph-{$fleet.phase}" data-rests="{$fleet.rests}">
      <div class="ng-fc-ico"><i class="bi {$fleet.icon}" aria-hidden="true"></i></div>
      <div class="ng-fc-main">
        <div class="ng-fc-top">
          <b class="ng-fc-mission">{$fleet.mission_name}{if $fleet.turned} {$LNG.fl_r}{/if}</b>
          {if $fleet.kind == 'hostile'}<span class="ng-fc-alert"><i class="bi bi-exclamation-octagon"></i> {$LNG.fc_hostile}</span>{/if}
          <span class="ng-fc-route">
            <span>{$fleet.from.name|default:'-'|escape:'html'} <small>[{$fleet.from.g}:{$fleet.from.s}:{$fleet.from.p}]</small></span>
            <i class="bi bi-chevron-double-{if $fleet.turned}left{else}right{/if} ng-fc-arrow" aria-hidden="true"></i>
            <span>{$fleet.to.name|default:'-'|escape:'html'} <small>[{$fleet.to.g}:{$fleet.to.s}:{$fleet.to.p}]</small></span>
          </span>
          <span class="ng-fc-time" title="{$LNG.fc_next}">--:--:--</span>
        </div>
        <ol class="ng-fc-tl" style="--n:{$fleet.steps|@count}">
          <span class="ng-fc-tl-track" aria-hidden="true"><span class="ng-fc-tl-fill"></span></span>
          {foreach $fleet.steps as $st}
          <li class="ng-fc-step">
            <span class="ng-fc-dot"><i class="bi {$st.icon}" aria-hidden="true"></i></span>
            <span class="ng-fc-step-l">{$st.label}</span>
            {if $st.where}<a class="ng-fc-step-w" href="game.php?page=galaxy&amp;galaxy={$st.where.g}&amp;system={$st.where.s}">{$st.where.name|default:'-'|escape:'html'} [{$st.where.g}:{$st.where.s}:{$st.where.p}]</a>{/if}
            <span class="ng-fc-step-t">{$st.clock}</span>
          </li>
          {/foreach}
        </ol>
        {if !empty($fleet.ships) || !empty($fleet.res)}
        <div class="ng-fc-ships">
          {foreach $fleet.ships as $ship}<span class="ng-fc-chip"><b>{$ship.count}</b> {$ship.name}</span>{/foreach}
          {foreach $fleet.res as $r}<span class="ng-fc-chip is-res is-{$r.key}"><b>{$r.amount}</b> {$r.name}</span>{/foreach}
        </div>
        {/if}
      </div>
      {if !empty($recall) && !empty($fleet.extra)}{$fleet.extra nofilter}{/if}
      {if !empty($recall) && !empty($fleet.group)}<a class="ng-fc-acs" href="game.php?page=fleetTable&amp;mode=acs&amp;fleetID={$fleet.id}"><i class="bi bi-people" aria-hidden="true"></i><span>{$LNG.type_mission_2}</span></a>{/if}
      {if !empty($recall) && $fleet.returnable}
      <form class="ng-fc-recall" action="game.php?page=fleetTable&amp;mode=recall" method="post">
        <input name="fleetID" value="{$fleet.id}" type="hidden">
        <button type="submit" title="{$LNG.fc_recall}"><i class="bi bi-arrow-counterclockwise"></i><span>{$LNG.fc_recall}</span></button>
      </form>
      {/if}
    </div>
  {/foreach}
</div>
<script>
// one ticker for all fleet cards: the next step's countdown, done / current steps and the line between them
// it starts anew with every list: a page change stops the timers of the old page, and the times count from this page on
(function () {
  var t0 = Date.now();
  function fmt(s) { s = Math.max(0, Math.floor(s)); var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60), x = s % 60; return (d ? d + (document.documentElement.dataset.day || 'd') + ' ' : '') + (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m + ':' + (x < 10 ? '0' : '') + x; }
  function tick() {
    var el = (Date.now() - t0) / 1000;
    document.querySelectorAll('.ng-fc[data-rests]').forEach(function (c) {
      var r = c.dataset.rests.split(',').map(function (v) { return +v - el; }), steps = c.querySelectorAll('.ng-fc-step'), n = r.length, next = -1;
      for (var i = 0; i < n; i++) if (r[i] > 0) { next = i; break; }
      steps.forEach(function (s, i) { s.classList.toggle('is-done', next < 0 || i < next); s.classList.toggle('is-next', i === next); });
      c.querySelector('.ng-fc-time').textContent = next < 0 ? '-' : fmt(r[next]);
      // the line: whole segments for the steps done, plus the share of the running one
      var f = 1;
      if (next > 0) { var span = r[next] - r[next - 1]; f = (next - 1 + (span > 0 ? Math.min(1, -r[next - 1] / span) : 1)) / (n - 1); }
      else if (next === 0) f = 0;
      c.querySelector('.ng-fc-tl-fill').style.width = (f * 100) + '%';
    });
  }
  if (window.ngFcTimer) clearInterval(window.ngFcTimer);
  tick(); window.ngFcTimer = setInterval(tick, 1000);
})();
</script>
