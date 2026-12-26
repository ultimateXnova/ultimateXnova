{block name="title" prepend}{$LNG.lm_technology}{/block}
{block name="content"}
{include file="research.tabs.tpl"}
<div class="ng-tt">
  <div class="ng-tt-cats" role="tablist">
    {foreach $tree_cats as $c}<button type="button" role="tab" data-cat="{$c.id}" class="ng-tt-cat{if $c.id == $tree_cat} is-active{/if}">{$c.name}</button>{/foreach}
    <span class="ng-tt-legend"><i class="is-ok"></i>{$LNG.tt_legend_ok}<i class="is-open"></i>{$LNG.tt_legend_open}<i class="is-built"></i>{$LNG.tt_legend_built}</span>
  </div>
  <div class="ng-tt-scroll"><div class="ng-tt-canvas"><svg class="ng-tt-lines" aria-hidden="true"></svg></div></div>
</div>
<script>
(function () {
  var NODES = {$tree_nodes|json}, CAT = {$tree_cat|json}, LVL = {$LNG.tt_lvl|json};
  var dpath = {$dpath|json};
  var byId = {}; NODES.forEach(function (n) { byId[n.id] = n; });
  var canvas = document.querySelector('.ng-tt-canvas'), svg = canvas.querySelector('.ng-tt-lines');
  var W = 200, H = 64, GX = 70, GY = 14;

  // the new pictures for everything; the old one only where no new one exists
  var PV = '{4|ngimg}'.split('?')[1] || '';
  function img(id) { return dpath + (byId[id] && byId[id].img || 'gebaeude3d/' + id + '.webp?' + PV); }
  function oldImg(id) { return dpath + 'gebaeude/' + id + (id >= 600 && id < 700 ? '.jpg' : '.gif'); }
  function ok(n) { return n.req.every(function (r) { return r[2] >= r[1]; }); }
  function esc(t) { var d = document.createElement('i'); d.textContent = t; return d.innerHTML; }

  function render(cat) {
    // the category's elements plus everything they need, layered by depth
    var set = {}, depth = {};
    function add(id) { if (set[id] || !byId[id]) return; set[id] = 1; byId[id].req.forEach(function (r) { add(r[0]); }); }
    NODES.forEach(function (n) { if (n.cat === cat) add(n.id); });
    function d(id) {
      if (depth[id] !== undefined) return depth[id];
      depth[id] = 0;
      var m = -1; byId[id].req.forEach(function (r) { if (set[r[0]]) m = Math.max(m, d(r[0])); });
      return depth[id] = m + 1;
    }
    var cols = [];
    Object.keys(set).forEach(function (k) { var id = +k, l = d(id); (cols[l] = cols[l] || []).push(id); });
    var pos = {}, maxRows = 0;
    cols.forEach(function (col, x) {
      col.sort(function (a, b) { return (byId[a].cat !== cat) - (byId[b].cat !== cat) || a - b; });
      col.forEach(function (id, y) { pos[id] = { x: x * (W + GX), y: y * (H + GY) }; });
      maxRows = Math.max(maxRows, col.length);
    });
    var cw = cols.length * (W + GX) - GX, ch = maxRows * (H + GY) - GY;
    canvas.style.width = cw + 'px'; canvas.style.height = ch + 'px';
    svg.setAttribute('width', cw); svg.setAttribute('height', ch);
    canvas.querySelectorAll('.ng-tt-node').forEach(function (e) { e.remove(); });
    var paths = '';
    Object.keys(pos).forEach(function (k) {
      var n = byId[k], p = pos[k];
      n.req.forEach(function (r) {
        var q = pos[r[0]]; if (!q) return;
        var x1 = q.x + W, y1 = q.y + H / 2, x2 = p.x, y2 = p.y + H / 2, mx = (x1 + x2) / 2;
        paths += '<path data-from="' + r[0] + '" data-to="' + n.id + '" class="' + (r[2] >= r[1] ? 'is-ok' : 'is-open') + '" d="M' + x1 + ' ' + y1 + ' C' + mx + ' ' + y1 + ' ' + mx + ' ' + y2 + ' ' + x2 + ' ' + y2 + '"/>';
      });
      var el = document.createElement('button');
      el.type = 'button';
      el.className = 'ng-tt-node' + (n.cat !== cat ? ' is-foreign' : '') + (n.level > 0 ? ' is-built' : (ok(n) ? ' is-ok' : ' is-open'));
      el.style.left = p.x + 'px'; el.style.top = p.y + 'px';
      el.dataset.id = n.id;
      var reqs = n.req.map(function (r) { return '<span class="' + (r[2] >= r[1] ? 'is-ok' : 'is-open') + '">' + esc((byId[r[0]] ? byId[r[0]].name : r[0]) + ' ' + Math.min(r[2], r[1]) + '/' + r[1]) + '</span>'; }).join('');
      el.title = n.name;
      el.innerHTML = '<img src="' + img(n.id) + '" data-old="' + oldImg(n.id) + '" onerror="this.onerror=null;this.src=this.dataset.old" alt="" loading="lazy"><span class="ng-tt-body"><b>' + esc(n.name) + '</b>'
        + (n.cat === 0 || n.cat === 100 ? '<small>' + esc(LVL + n.level) + '</small>' : (n.level > 0 ? '<small>' + n.level + ' ×</small>' : ''))
        + '</span>' + (n.req.length ? '<span class="ng-tt-req">' + reqs + '</span>' : '');
      el.addEventListener('click', function () { Dialog.info(n.id); });
      el.addEventListener('mouseenter', function () { focus(n.id); });
      el.addEventListener('mouseleave', function () { focus(null); });
      canvas.appendChild(el);
    });
    svg.innerHTML = paths;
  }

  // hovering a node lights up everything it needs and everything that needs it
  function focus(id) {
    canvas.classList.toggle('has-focus', id !== null);
    if (id === null) { canvas.querySelectorAll('.is-lit').forEach(function (e) { e.classList.remove('is-lit'); }); return; }
    var lit = {}; lit[id] = 1;
    (function up(i) { (byId[i] ? byId[i].req : []).forEach(function (r) { if (!lit[r[0]]) { lit[r[0]] = 1; up(r[0]); } }); })(id);
    (function down(i) { NODES.forEach(function (n) { if (!lit[n.id] && n.req.some(function (r) { return r[0] === i; })) { lit[n.id] = 1; down(n.id); } }); })(id);
    canvas.querySelectorAll('.ng-tt-node').forEach(function (e) { e.classList.toggle('is-lit', !!lit[e.dataset.id]); });
    svg.querySelectorAll('path').forEach(function (e) { e.classList.toggle('is-lit', !!(lit[e.dataset.from] && lit[e.dataset.to])); });
  }

  document.querySelectorAll('.ng-tt-cat').forEach(function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('.ng-tt-cat').forEach(function (x) { x.classList.toggle('is-active', x === b); });
      CAT = +b.dataset.cat;
      history.replaceState(null, '', ngNice('game.php?page=techtree&cat=' + CAT));
      render(CAT);
    });
  });
  render(CAT);
})();
</script>
{/block}
