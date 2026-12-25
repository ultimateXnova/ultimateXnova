/* Shield in the top bar: state plus a list of what is on the way (shown on hover/focus) */
$(document).ready(function () {
  attackAlert();
});

var aaData = null;

function aaTime(sec) {
  sec = Math.max(0, sec);
  var h = Math.floor(sec / 3600), m = Math.floor(sec % 3600 / 60), s = sec % 60;
  return (h ? h + ':' + ('0' + m).slice(-2) : m) + ':' + ('0' + s).slice(-2);
}

function aaRender() {
  var $el = $('#attack_alert');
  if (!aaData || !$el.length) return;
  var $wrap = $el.parent().addClass('ng-status-wrap');
  var $pop = $wrap.find('.ng-status-pop');
  if (!$pop.length) $pop = $('<div class="ng-status-pop" role="tooltip"></div>').appendTo($wrap);
  var T = $el.data();
  var html = '<div class="ng-status-pop-head is-' + aaData.state + '">' + $('<i>').text(T[aaData.state] || '').html() + '</div>';
  if (aaData.incoming.length) {
    html += '<ul>';
    aaData.incoming.forEach(function (f) {
      var icon = { attack: 'bi-bullseye', spy: 'bi-eye', friendly: 'bi-box-seam' }[f.kind];
      html += '<li class="is-' + f.kind + '"><i class="bi ' + icon + '"></i><span><b>' + $('<i>').text(f.mission).html() + '</b> '
        + $('<i>').text(f.coords + (f.target ? ' ' + f.target : '') + (f.moon ? ' (' + (T.moon || 'Mond') + ')' : '')).html()
        + '<small>' + $('<i>').text((f.from ? f.from + ' · ' : '') + f.ships + ' ' + (T.ships || '')).html() + '</small></span>'
        + '<time data-in="' + f.in + '">' + aaTime(f.in) + '</time></li>';
    });
    html += '</ul>';
  } else {
    html += '<p>' + $('<i>').text(T.none || '').html() + '</p>';
  }
  html += '<div class="ng-status-pop-foot"><i class="bi bi-send"></i> ' + $('<i>').text((T.own || '%d').replace('%d', aaData.own)).html() + '</div>';
  $pop.html(html);
}

function attackAlert() {
  $.ajax({
    type: 'POST',
    url: 'game.php?page=attackAlert&mode=show&ajax=1',
    dataType: 'json',
    success: function (data) {
      if (typeof data !== 'object' || !data) return;
      if (window.ngNews) window.ngNews(data.news); // the bell (notify.js)
      aaData = data;
      aaData.loaded = Date.now();
      var state = data.state;
      var $el = $('#attack_alert');
      var icon = { calm: 'bi-shield-check', spy: 'bi-eye', attack: 'bi-exclamation-triangle-fill' }[state];
      var text = $el.data(state) || '';
      $el.attr('data-state', state).removeAttr('title').attr('aria-label', text);
      $el.find('> i').attr('class', 'bi ' + icon);
      $el.find('.visually-hidden').text(text);
      $el.parent().find('.ng-status-count').remove();
      if (data.incoming.length) $('<b class="ng-status-count"></b>').text(data.incoming.length).appendTo($el.parent());
      aaRender();
    }
  });
}

// countdowns in the open list
setInterval(function () {
  if (!aaData) return;
  var gone = Math.floor((Date.now() - aaData.loaded) / 1000);
  $('.ng-status-wrap .ng-status-pop time').each(function () {
    $(this).text(aaTime(parseInt($(this).attr('data-in'), 10) - gone));
  });
}, 1000);

jQuery(function ($) {
  setInterval(function () {
    attackAlert();
  }, attackListenTime);
});
