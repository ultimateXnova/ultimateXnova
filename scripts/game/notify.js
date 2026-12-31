/* The bell in the top bar: the newest messages of the command centre. The top bar is swapped with every page
   (ajaxnav.js), so everything here listens on the document and looks its elements up when needed. */
(function () {
  'use strict';
  var known = null, seq = 0;
  function el(id) { return document.getElementById(id); }
  function esc(s) { var i = document.createElement('i'); i.textContent = s == null ? '' : s; return i.innerHTML; }
  function open() { var p = el('ng-notify-panel'); return !!p && !p.hidden; }
  function post(mode, data) {
    var body = new URLSearchParams(data || {});
    return fetch('game.php?page=command&mode=' + mode + '&ajax=1', { method: 'POST', body: body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); });
  }

  // the number on the bell and the one in the menu
  function count(n) {
    var b = el('ng-notify-count'), all = el('ng-notify-read');
    if (!b) return;
    b.textContent = n > 99 ? '99+' : n; b.hidden = n < 1;
    if (all) all.hidden = n < 1;
    var menu = document.querySelector('#main-navigation a[href="game.php?page=command"]'), m = menu && menu.querySelector('.ng-nav-badge');
    if (m && n < 1) m.remove();
    else if (m && !m.classList.contains('is-attack')) m.textContent = n;
    else if (!m && menu && n > 0) { m = document.createElement('b'); m.className = 'ng-nav-badge is-soft'; m.textContent = n; menu.appendChild(m); }
    known = n;
  }

  function row(m) {
    return '<a class="ng-notify-row is-' + esc(m.tone) + (m.unread ? ' is-new' : '') + '" data-id="' + (+m.id) + '" href="game.php?page=command#cc-' + (+m.id) + '">'
      + '<i class="bi ' + esc(m.icon) + '" aria-hidden="true"></i><span><small>' + esc(m.label) + (m.badge ? '<em>' + esc(m.badge) + '</em>' : '') + '<time>' + esc(m.when) + '</time></small>'
      + '<b>' + esc(m.title) + '</b>' + (m.gain ? '<strong class="ng-notify-gain is-' + esc(m.gained) + '">' + esc(m.gain) + '</strong>' : '') + (m.text ? '<p>' + esc(m.text) + '</p>' : '') + '</span></a>';
  }

  function load() {
    var box = el('ng-notify-list'), my = ++seq;
    if (!box) return;
    if (!box.children.length) box.classList.add('is-loading');
    post('notify').then(function (d) {
      if (my !== seq || !(box = el('ng-notify-list'))) return;
      box.classList.remove('is-loading');
      box.innerHTML = d.list.length ? d.list.map(row).join('') : '<div class="ng-notify-empty"><i class="bi bi-inbox" aria-hidden="true"></i>' + esc(box.dataset.empty) + '</div>';
      count(d.unread);
    }).catch(function () { if ((box = el('ng-notify-list'))) box.classList.remove('is-loading'); });
  }

  function toggle(on) {
    if (typeof window.ngTogglePanel !== 'function' || !el('ng-notify-panel')) return;
    window.ngTogglePanel('notify', on);
    if (open()) load();
  }

  document.addEventListener('click', function (e) {
    if (!e.target.closest) return;
    if (e.target.closest('#ng-notify-btn')) return toggle();
    if (e.target.closest('#ng-notify-read')) {
      post('read').then(function () { document.querySelectorAll('.ng-notify-row.is-new').forEach(function (r) { r.classList.remove('is-new'); }); count(0); }).catch(function () {});
      return;
    }
    if (open() && (!e.target.closest('.ng-notify') || e.target.closest('.ng-notify a'))) toggle(false);
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && open()) { toggle(false); el('ng-notify-btn').focus(); } });

  // called by the poll for fleets on their way (attackAlert.js)
  window.ngNews = function (n) {
    if (typeof n !== 'number') return;
    var b = el('ng-notify-count'), old = known === null && b ? (b.hidden ? 0 : parseInt(b.textContent, 10) || 0) : known;
    count(n);
    if (n > old) {
      var btn = el('ng-notify-btn');
      if (btn) { btn.classList.remove('is-ring'); void btn.offsetWidth; btn.classList.add('is-ring'); }
      if (open()) load();
    }
  };

  // a message opened from the bell: show which one it is
  function found() {
    known = null;
    var c = /^#cc-\d+$/.test(location.hash) && el(location.hash.slice(1));
    if (c) { c.scrollIntoView({ block: 'center' }); c.classList.add('is-found'); }
  }
  document.addEventListener('ng:page', found);
  document.addEventListener('DOMContentLoaded', found);
})();
