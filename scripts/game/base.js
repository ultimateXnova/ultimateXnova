function number_format (number, decimals) {
    number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = '.',
        dec = ',',
        s = '',
        toFixedFix = function (n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');    }
    return s.join(dec);
}

function NumberGetHumanReadable(value, dec) {
	if(typeof dec === "undefined") {
		dec = 0;
	}
	if(dec == 0)
	{
		value	= removeE(Math.floor(value));
	}
	return number_format(value, dec);
}

function shortly_number(number)
{
    var unit	= ["", "K", "M", "B", "T", "Q", "Q+", "S", "S+", "O", "N"];
	var negate	= number < 0 ? -1 : 1;
	var key		= 0;
	number		= Math.abs(number);

	if(number >= 1000000) {
		++key;
		while(number >= 1000000)
		{
			++key;
			number = number / 1000000;
		}
	} else if(number >= 1000) {
		++key;
		number = number / 1000;
	}

	decial	= key != 0 && number != 0 && number < 100;
	return NumberGetHumanReadable(negate * number, decial)+(key !== 0 ? ''+unit[key] : '');
}

function removeE(Number) {
	Number = String(Number);
	if (Number.search(/e\+/) == -1)
		return Number;
	var e = parseInt(Number.replace(/\S+.?e\+/g, ''));
	if (isNaN(e) || e == 0)
		return Number;
	else if ($.browser.webkit || $.browser.msie)
		return parseFloat(Number).toPrecision(Math.min(e + 1, 21));
	else
		return parseFloat(Number).toPrecision(e + 1);
}

function getFormatedDate(timestamp, format) {
	var currTime = new Date();
	currTime.setTime(timestamp + (ServerTimezoneOffset * 1000));
	str = format;
	str = str.replace('[d]', dezInt(currTime.getDate(), 2));
	str = str.replace('[D]', days[currTime.getDay()]);
	str = str.replace('[m]', dezInt(currTime.getMonth() + 1, 2));
	str = str.replace('[M]', months[currTime.getMonth()]);
	str = str.replace('[j]', parseInt(currTime.getDate()));
	str = str.replace('[Y]', currTime.getFullYear());
	str = str.replace('[y]', currTime.getFullYear().toString().substr(2, 4));
	str = str.replace('[G]', currTime.getHours());
	str = str.replace('[H]', dezInt(currTime.getHours(), 2));
	str = str.replace('[i]', dezInt(currTime.getMinutes(), 2));
	str = str.replace('[s]', dezInt(currTime.getSeconds(), 2));
	return str;
}
function dezInt(num, size, prefix) {
	prefix = (prefix) ? prefix : "0";
	var minus = (num < 0) ? "-" : "",
	result = (prefix == "0") ? minus : "";
	num = Math.abs(parseInt(num, 10));
	size -= ("" + num).length;
	for (var i = 1; i <= size; i++) {
		result += "" + prefix;
	}
	result += ((prefix != "0") ? minus : "") + num;
	return result;
}

function GetRestTimeFormat(Secs) {
	var s = Secs;
	var m = 0;
	var h = 0;
	if (s > 59) {
		m = Math.floor(s / 60);
		s = s - m * 60;
	}
	if (m > 59) {
		h = Math.floor(m / 60);
		m = m - h * 60;
	}
	return dezInt(h, 2) + ':' + dezInt(m, 2) + ":" + dezInt(s, 2);
}

function OpenPopup(target_url, win_name, width, height) {
	if (/page=phalanx/.test(target_url)) { Dialog.modal(target_url, width); return false; }
	var new_win = window.open(target_url+'&ajax=1', win_name, 'scrollbars=yes,statusbar=no,toolbar=no,location=no,directories=no,resizable=no,menubar=no,width='+width+',height='+height+',screenX='+((screen.width-width) / 2)+",screenY="+((screen.height-height) / 2)+",top="+((screen.height-height) / 2)+",left="+((screen.width-width) / 2));
	new_win.focus();
}

function DestroyMissiles() {
	$.getJSON('?page=information&mode=destroyMissiles&'+$('.missile').serialize(), function(data) {
		$('#missile_502').text(NumberGetHumanReadable(data[0]));
		$('#missile_503').text(NumberGetHumanReadable(data[1]));
		$('.missile').val('');
	});
}

function handleErr(errMessage, url, line)
{
	error = "There is an error at this page.\n";
	error += "Error: " + errMessage+ "\n";
	error += "URL: " + url + "\n";
	error += "Line: " + line + "\n\n";
	error += "Click OK to continue viewing this page,\n";
	alert(error);
	if(typeof console == "object")
		console.log(error);

	return true;
}

var Dialog	= {
	// information opens in an in-page modal (no iframe): the page is fetched and its content placed in the modal
	info: function(ID){
		Dialog.modal('game.php?page=information&id='+ID);
		return false;
	},

	modal: function(url, width) {
		var m = document.getElementById('ng-modal');
		if (!m) {
			m = document.createElement('div'); m.id = 'ng-modal'; m.className = 'ng-modal'; m.setAttribute('role', 'dialog'); m.setAttribute('aria-modal', 'true');
			m.innerHTML = '<div class="ng-modal-box"><button type="button" class="ng-modal-x" aria-label="Close"><i class="bi bi-x-lg"></i></button><div class="ng-modal-body"></div></div>';
			document.body.appendChild(m);
			m.addEventListener('click', function (ev) { if (ev.target === m || ev.target.closest('.ng-modal-x')) Dialog.closeModal(); });
			document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && m.classList.contains('is-open')) Dialog.closeModal(); });
		}
		var body = m.querySelector('.ng-modal-body');
		m.querySelector('.ng-modal-box').style.width = width ? 'min(' + Math.max(width + 80, 560) + 'px, 100%)' : '';
		body.innerHTML = '<div class="ng-modal-load"><i class="bi bi-arrow-repeat"></i></div>';
		m.classList.add('is-open'); document.documentElement.classList.add('ng-modal-open');
		Dialog._load(url, { credentials: 'same-origin' });
	},

	// loads a page into the modal; forms inside it are sent in place so the modal stays open
	_load: function(url, init) {
		var m = document.getElementById('ng-modal'), body = m.querySelector('.ng-modal-body');
		fetch(url, init).then(function (r) { return r.text(); }).then(function (html) {
			var doc = new DOMParser().parseFromString(html, 'text/html'), c = doc.querySelector('content.content-wrapper') || doc.querySelector('#content') || doc.body;
			c.querySelectorAll('.blur-bg-danger, .hack').forEach(function (x) { x.remove(); });
			body.innerHTML = c.innerHTML; body.scrollTop = 0;
			body.querySelectorAll('script').forEach(function (s) { if (s.src) { s.remove(); return; } var n = document.createElement('script'); n.textContent = s.textContent; s.replaceWith(n); });
			body.querySelectorAll('form').forEach(function (f) {
				if (f.target && f.target !== '_self') return;
				f.addEventListener('submit', function (ev) {
					if (ev.defaultPrevented) return; ev.preventDefault();
					var a = f.getAttribute('action') || url, get = (f.method || 'get').toLowerCase() === 'get', fd = new FormData(f);
					if (ev.submitter && ev.submitter.name) fd.append(ev.submitter.name, ev.submitter.value);
					body.classList.add('is-busy');
					if (get) Dialog._load(a + (a.indexOf('?') < 0 ? '?' : '&') + new URLSearchParams(fd), { credentials: 'same-origin' });
					else Dialog._load(a, { method: 'POST', body: fd, credentials: 'same-origin' });
				});
			});
			body.classList.remove('is-busy');
		}).catch(function () { body.innerHTML = '<div class="ng-modal-load"><i class="bi bi-exclamation-triangle"></i></div>'; });
	},

	closeModal: function() {
		var m = document.getElementById('ng-modal'); if (!m) return;
		m.classList.remove('is-open'); document.documentElement.classList.remove('ng-modal-open');
	},

	alert: function(msg, callback){
		alert(msg);
		if(typeof callback === "function") {
			callback();
		}
	},

	PM: function(ID, Subject, Message, Name) {
		// private messages are chat conversations now
		var chat = window.ngChat || (window.parent && window.parent !== window && window.parent.ngChat);
		if (chat && chat.openDm) {
			Dialog.closeModal();
			chat.openDm(ID, typeof Name === 'string' ? Name : '');
			return false;
		}
		if(typeof Subject !== 'string')
			Subject	= '';

		return Dialog.open('game.php?page=messages&mode=write&id='+ID+'&subject='+encodeURIComponent(Subject)+'&message='+encodeURIComponent(Subject), 650, 420);
	},

	Playercard: function(ID) {
		return isPlayerCardActive && Dialog.open('game.php?page=playerCard&id='+ID, 650, 600);
	},

	Buddy: function(ID) {
		return Dialog.open('game.php?page=buddyList&mode=request&id='+ID, 650, 380);
	},

	PlanetAction: function() {
		return Dialog.open('game.php?page=overview&mode=actions', 400, 400);
	},

	AllianceChat: function() {
		// the chat dock at the bottom right, alliance room; the old window only without the dock
		if (window.ngChat && window.ngChat.openRoom) { window.ngChat.openRoom('ally'); return false; }
		return OpenPopup('game.php?page=chat&action=alliance', "alliance_chat", 960, 900);
	},

	// every in-game popup now opens in the page modal (no iframe)
	open: function (url, width, height) {
		Dialog.modal(url, width);
		return false;
	},

}

function NotifyBox(text) {
	tip = $('#tooltipNotify')
	tip.html(text).addClass('notify').css({
		left : (($(window).width() - $('#leftmenu').width()) / 2 - tip.outerWidth() / 2) + $('#leftmenu').width(),
	}).show();
	window.setTimeout(function(){tip.fadeOut(1000, function() {tip.removeClass('notify')})}, 500);
}


// the footer clock shows the player's own local time (browser time zone)
var ngClockFmt = null;
function UhrzeitAnzeigen() {
   if (!ngClockFmt) {
      var lang = document.documentElement.lang || navigator.language;
      ngClockFmt = new Intl.DateTimeFormat(lang, { weekday: 'short', day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit', second: '2-digit' });
   }
   $(".servertime").text(ngClockFmt.format(new Date()));
}
$(UhrzeitAnzeigen);


/** the bar of a running order: value in per cent, then on to 100 % within `rest` seconds */
function ngOrderBar(el, value, rest) {
	el = $(el); if (!el.length) return;
	el.addClass('ui-progressbar ui-widget ui-widget-content ui-corner-all').html('<div class="ui-progressbar-value ui-widget-header ui-corner-left ui-corner-right"></div>');
	var b = el.children()[0], t0 = Date.now(), short = rest < 120;
	b.style.width = value + '%';
	if (short) { b.offsetWidth; b.style.transition = 'width ' + rest + 's linear'; b.style.width = '100%'; return; }
	var iv = setInterval(function () { if (!b.isConnected) { clearInterval(iv); return; } b.style.width = Math.min(100, value + (100 - value) * (Date.now() - t0) / 1000 / rest) + '%'; }, 1000);
}

$(function() {
	$('#drop-admin').on('click', function() {
		$.get('admin.php?page=logout', function() {
			$('.globalWarning').animate({
				'height' :0,
				'padding' :0,
				'opacity' :0
			}, function() {
				$(this).hide();
        $(this).addClass('d-none');
			});
		});
	});


	window.setInterval(function() {
		$('.countdown').each(function() {
			var s		= $(this).data('time') - (serverTime.getTime() - startTime) / 1000;
			if(s <= 0) {
				$(this).text('-');
			} else {
				$(this).text(GetRestTimeFormat(s));
			}
		});
	}, 1000);

	$('#planetSelector').on('change', function() {
		document.location = '?'+queryString+'&cp='+$(this).val();
	});

	UhrzeitAnzeigen();
	setInterval(UhrzeitAnzeigen, 1000);


});

// resource bar: the details of a box show in one floating card below it (outside the clipped box)
(function () {
	var tip = null, cur = null;
	function show(box) {
		var src = box.querySelector('.resource-tooltip'); if (!src) return;
		if (!tip) { tip = document.createElement('div'); tip.className = 'ng-res-tip'; document.body.appendChild(tip); }
		var name = (box.querySelector('.resource-name') || {}).textContent || '', img = box.querySelector('.resource-picture img');
		var rows = src.innerHTML.split(/<br\s*\/?>/i).map(function (r) { return r.trim(); }).filter(Boolean).map(function (r) {
			var i = r.indexOf(':'); if (i < 0) return '<dt>' + r + '</dt><dd></dd>';
			var v = r.slice(i + 1).trim(), cls = /^-/.test(v.replace(/<[^>]+>/g, '').trim()) ? ' class="is-down"' : '';
			return '<dt>' + r.slice(0, i) + '</dt><dd' + cls + '>' + v + '</dd>';
		}).join('');
		tip.innerHTML = '<h4>' + (img ? '<img src="' + img.src + '" alt="">' : '') + name.trim() + '</h4><dl>' + rows + '</dl>';
		var r = box.getBoundingClientRect();
		tip.style.top = (r.bottom + 6) + 'px';
		tip.style.left = Math.max(8, Math.min(r.left, window.innerWidth - tip.offsetWidth - 8)) + 'px';
		tip.classList.add('is-on'); cur = box;
	}
	document.addEventListener('mouseover', function (e) {
		var box = e.target.closest && e.target.closest('.menu-container .resource');
		if (box && box !== cur) show(box);
		else if (!box && cur) { cur = null; if (tip) tip.classList.remove('is-on'); }
	});
	window.addEventListener('scroll', function () { if (cur) { cur = null; tip.classList.remove('is-on'); } }, { passive: true });
})();

// cut corners: clip-path cuts the border off at the diagonal; draw that diagonal in the border colour
(function () {
	var SKIP = { IMG: 1, INPUT: 1, TEXTAREA: 1, SELECT: 1, CANVAS: 1, VIDEO: 1, IFRAME: 1, SVG: 1, svg: 1, OPTION: 1, BR: 1, HR: 1 };
	function line(deg, pos, n, c) {
		c = c === 'var' ? 'var(--ngcl)' : c;
		return 'linear-gradient(' + deg + 'deg, transparent calc(50% - 0.6px), ' + c + ' calc(50% - 0.6px), ' + c + ' calc(50% + 0.6px), transparent calc(50% + 0.6px)) ' + pos + ' / ' + n + 'px ' + n + 'px no-repeat';
	}
	var jobs = null; // while a part of the page is read: what has to be written afterwards
	function fix(el) {
		if (SKIP[el.tagName] || el.classList.contains('ng-cornerline')) return;
		if (el.dataset.ngCut === '2' || (el.dataset.ngCut && el.querySelector(':scope > .ng-cornerline'))) return;
		var cs = getComputedStyle(el), cp = cs.clipPath;
		if (!cp || cp.indexOf('polygon') !== 0) return;
		var side = parseFloat(cs.borderTopWidth) ? 'Top' : (parseFloat(cs.borderLeftWidth) ? 'Left' : (parseFloat(cs.borderRightWidth) ? 'Right' : (parseFloat(cs.borderBottomWidth) ? 'Bottom' : '')));
		if (!side) return;
		var c = cs['border' + side + 'Color'], bw = parseFloat(cs['border' + side + 'Width']);
		if (!c || /rgba\([^)]*,\s*0\)$/.test(c) || c === 'transparent') return;
		var p = cp.replace(/\s+/g, ' '), m, layers = [];
		if ((m = p.match(/^polygon\((?:evenodd, |nonzero, )?([\d.]+)px 0px/)) && p.indexOf('0px ' + m[1] + 'px') > 0) layers.push(line(135, 'top left', +m[1], c));
		if ((m = p.match(/100% calc\(100% - ([\d.]+)px\), calc\(100% - \1px\) 100%/))) layers.push(line(315, 'bottom right', +m[1], c));
		if ((m = p.match(/calc\(100% - ([\d.]+)px\) 0px, 100% \1px/))) layers.push(line(225, 'top right', +m[1], c));
		if ((m = p.match(/([\d.]+)px 100%, 0px calc\(100% - \1px\)/))) layers.push(line(45, 'bottom left', +m[1], c));
		if (!layers.length) return;
		var scrolls = /auto|scroll/.test(cs.overflowX + cs.overflowY), still = cs.position === 'static';
		write(function () { el.dataset.ngCut = scrolls ? 2 : 1; });
		if (scrolls) {
			// a scroll container would move a child with its content: paint the lines as its own background layers
			var was = { i: cs.backgroundImage, p: cs.backgroundPosition, s: cs.backgroundSize, r: cs.backgroundRepeat, o: cs.backgroundOrigin, a: cs.backgroundAttachment };
			write(function () {
			var n = layers.length, rep = function (v) { return Array(n + 1).join(v + ', '); };
			el.style.backgroundImage = layers.map(function (l) { return l.replace(/\) (top|bottom).*$/, ')'); }).join(', ') + ', ' + was.i;
			el.style.backgroundPosition = layers.map(function (l) { return l.match(/\) ((?:top|bottom) (?:left|right))/)[1]; }).join(', ') + ', ' + was.p;
			el.style.backgroundSize = layers.map(function (l) { return l.match(/\/ (\S+ \S+) no-repeat/)[1]; }).join(', ') + ', ' + was.s;
			el.style.backgroundRepeat = rep('no-repeat') + was.r;
			el.style.backgroundOrigin = rep('border-box') + was.o;
			el.style.backgroundAttachment = rep('scroll') + was.a;
			});
			return;
		}
		write(function () {
		if (still) el.style.position = 'relative';
		var s = document.createElement('ng-cl'); s.className = 'ng-cornerline'; s.setAttribute('aria-hidden', 'true');
		s.style.cssText = 'position:absolute;inset:-' + bw + 'px;pointer-events:none;z-index:6;background:' + layers.join(',').split(c).join('var(--ngcl)');
		s.style.setProperty('--ngcl', c); el.dataset.ngSide = side;
		el.appendChild(s);
		});
	}
	function write(f) { if (jobs) jobs.push(f); else f(); }
	function scan(roots) {
		var own = jobs = [];
		roots.forEach(function (root) {
			if (root.nodeType !== 1 || !root.isConnected) return;
			fix(root);
			var all = root.getElementsByTagName('*');
			for (var i = 0; i < all.length; i++) fix(all[i]);
		});
		jobs = null; own.forEach(function (f) { f(); });
	}
	var queue = [], pending = false;
	function flush() { pending = false; var q = queue; queue = []; scan(q.filter(function (n, i) { return q.indexOf(n) === i && !q.some(function (o) { return o !== n && o.contains && o.contains(n); }); })); }
	function later(n) { queue.push(n); if (!pending) { pending = true; setTimeout(flush, 120); } }
	function start() {
		scan([document.body]);
		new MutationObserver(function (list) {
			list.forEach(function (r) { if (r.target.nodeType === 1 && r.target.dataset.ngCut === '1' && !r.target.querySelector(':scope > .ng-cornerline')) fix(r.target); r.addedNodes.forEach(function (n) { if (n.nodeType === 1 && !n.classList.contains('ng-cornerline')) later(n); }); });
		}).observe(document.body, { childList: true, subtree: true });
	}
	// the border colour changes on hover, focus and active states: let the diagonal follow it
	function recolor(el) {
		var line = el.querySelector(':scope > .ng-cornerline'); if (!line) return;
		var c = getComputedStyle(el)['border' + (el.dataset.ngSide || 'Top') + 'Color'];
		if (line.ngc !== c) { line.ngc = c; line.style.setProperty('--ngcl', c); }
	}
	function follow(e) {
		var el = e.target && e.target.closest && e.target.closest('[data-ng-cut="1"]'); if (!el) return;
		recolor(el); setTimeout(function () { recolor(el); }, 60); setTimeout(function () { recolor(el); }, 260);
	}
	['mouseover', 'mouseout', 'focusin', 'focusout', 'click'].forEach(function (t) { document.addEventListener(t, follow, true); });
	document.addEventListener('transitionend', function (e) { if (e.target.dataset && e.target.dataset.ngCut === '1') recolor(e.target); }, true);
	setInterval(function () {
		if (document.hidden) return;
		var todo = [];
		document.querySelectorAll('[data-ng-cut="1"]').forEach(function (el) {
			var line = el.querySelector(':scope > .ng-cornerline'); if (!line) return;
			var c = getComputedStyle(el)['border' + (el.dataset.ngSide || 'Top') + 'Color'];
			if (line.ngc !== c) todo.push([line, c]);
		});
		todo.forEach(function (t) { t[0].ngc = t[1]; t[0].style.setProperty('--ngcl', t[1]); });
	}, 1500);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();

// confirm dialog in the game style: Dialog.ask({title, html, ok, cancel, icon, danger}).then(yes => …)
Dialog.ask = function (o) {
	return new Promise(function (done) {
		var w = document.createElement('div');
		w.className = 'ng-modal ng-ask is-open'; w.setAttribute('role', 'alertdialog'); w.setAttribute('aria-modal', 'true');
		w.innerHTML = '<div class="ng-modal-box ng-ask-box' + (o.danger ? ' is-danger' : '') + '"><div class="ng-ask-head"><i class="bi ' + (o.icon || 'bi-question-circle') + '"></i><h3></h3></div>'
			+ '<div class="ng-ask-body">' + (o.html || '') + '</div><div class="ng-ask-foot' + (o.danger ? ' is-danger' : '') + '"><button type="button" class="ng-ask-yes"></button><button type="button" class="ng-ask-no"></button></div></div>';
		w.querySelector('h3').textContent = o.title || '';
		w.querySelector('.ng-ask-no').textContent = o.cancel || 'Cancel';
		w.querySelector('.ng-ask-yes').textContent = o.ok || 'OK';
		function close(v) { document.removeEventListener('keydown', key); w.remove(); document.documentElement.classList.remove('ng-modal-open'); done(v); }
		function key(e) { if (e.key === 'Escape') close(false); }
		w.addEventListener('click', function (e) { if (e.target === w || e.target.closest('.ng-ask-no')) close(false); else if (e.target.closest('.ng-ask-yes')) close(true); });
		document.addEventListener('keydown', key);
		document.body.appendChild(w); document.documentElement.classList.add('ng-modal-open');
		if (o.cancel === false) { w.querySelector('.ng-ask-no').remove(); w.querySelector('.ng-ask-yes').focus(); } else w.querySelector('.ng-ask-no').focus();
	});
};

// popups one after another (daily bonus, achievements ...)
var ngAskChain = Promise.resolve();
function ngQueueAsk(o) { ngAskChain = ngAskChain.then(function () { return Dialog.ask(o); }); return ngAskChain; }
$(function () {
	var list = window.ngAchNotices, t = window.ngAchT;
	if (list && list.length && t) {
		var icon = { ach: 'bi-trophy', obj: 'bi-bullseye', bonus: 'bi-stars', level: 'bi-arrow-up-circle' };
		// several unlocks at once become one list
		var html = '<ul class="ng-ach-pop">' + list.map(function (n) {
			return '<li><i class="bi ' + (icon[n.kind] || 'bi-trophy') + '"></i><span>' + $('<i>').text(n.title).html() + '</span>'
				+ (n.points ? '<em>+' + n.points + ' ' + t.ach_points + '</em>' : '') + (n.reward ? '<b>' + $('<i>').text(n.reward).html() + '</b>' : '') + '</li>';
		}).join('') + '</ul>';
		var first = list[0];
		ngQueueAsk({ icon: icon[first.kind] || 'bi-trophy', title: first.kind === 'level' ? first.title : (first.kind === 'obj' ? t.got_obj : first.kind === 'bonus' ? t.got_bonus : t.got_ach), html: html, ok: t.ok, cancel: false });
	}
	// countdowns in dropdowns
	document.querySelectorAll('.top-bar [data-ng-left]').forEach(function (el) {
		var end = Date.now() + (+el.dataset.ngLeft) * 1000;
		(function tick() {
			var s = Math.max(0, Math.round((end - Date.now()) / 1000)), d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60);
			el.textContent = (d ? d + (document.documentElement.dataset.day || 'd') + ' ' : '') + String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
			if (s > 0) setTimeout(tick, 30000);
		})();
	});
});

// the build queue is a small chip; a tap opens it, and it stays open on this device until it is folded again
(function () {
	var root = document.documentElement;
	var wide = false; try { wide = localStorage.getItem('ng_qopen') === '1'; } catch (e) {}
	root.classList.toggle('ng-qmin', !wide);
	document.addEventListener('click', function (e) {
		var q = e.target.closest && e.target.closest('.items_wrapper > .top > .ng-q');
		if (!q) return;
		var min = root.classList.contains('ng-qmin');
		if (!min && !e.target.closest('.ng-q-min')) return;
		e.preventDefault(); e.stopPropagation();
		root.classList.toggle('ng-qmin', !min);
		try { if (min) localStorage.setItem('ng_qopen', '1'); else localStorage.removeItem('ng_qopen'); } catch (err) {}
	}, true);
})();

// battle simulator: [data-sim="galaxy:system:planet:type"], or "form" to read target and ships from the form around it
(function () {
	var me = document.currentScript, v = me && me.src.split('?')[1] || '1', wait = null;
	function load() {
		return wait || (wait = new Promise(function (ok, no) {
			var c = document.createElement('link'); c.rel = 'stylesheet'; c.href = './styles/theme/nextgen/css/battlesim.css?' + v; document.head.appendChild(c);
			var s = document.createElement('script'); s.src = './scripts/game/battlesim.js?' + v; s.onload = ok; s.onerror = function () { wait = null; no(); }; document.head.appendChild(s);
		}));
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('[data-sim]'); if (!b) return;
		e.preventDefault(); e.stopPropagation();
		var o = { at: b.dataset.sim, ships: {} }, f = o.at === 'form' ? b.closest('form') : null;
		if (b.dataset.simShips) o.ships = JSON.parse(b.dataset.simShips);
		if (b.dataset.simUnits) o.units = JSON.parse(b.dataset.simUnits);
		if (f) {
			var val = function (n) { return f.elements[n] ? f.elements[n].value : ''; };
			o.at = b.dataset.simAt || [val('galaxy'), val('system'), val('planet'), val('type') || 1].join(':'); o.form = f;
			f.querySelectorAll('input[name^="ship"]').forEach(function (i) { var n = +String(i.value).replace(/[^\d]/g, ''); if (n > 0) o.ships[i.name.slice(4)] = n; });
		}
		load().then(function () { ngSim.open(o); });
	}, true);
})();

/* load of a building: what goes in and what comes out follows the slider, letting go saves it */
document.addEventListener('input', function (e) {
	var box = e.target.closest && e.target.closest('.ng-load'); if (!box) return;
	document.querySelectorAll('.ng-load[data-id="' + box.dataset.id + '"]').forEach(function (b) {
		var r = b.querySelector('input'), part = e.target.value / 10;
		r.value = e.target.value; r.style.setProperty('--v', part * 100 + '%');
		b.querySelector('output').textContent = Math.round(part * 100) + ' %';
		b.querySelectorAll('[data-full]').forEach(function (n) { var v = Math.round(n.dataset.full * part); n.textContent = (v < 0 ? '−' : v > 0 ? '+' : '') + NumberGetHumanReadable(Math.abs(v)); });
	});
});
document.addEventListener('change', function (e) {
	var box = e.target.closest && e.target.closest('.ng-load'); if (!box) return;
	var data = new FormData(); data.append('mode', 'send'); data.append('json', 1); data.append('prod[' + box.dataset.id + ']', e.target.value);
	box.classList.remove('is-saved');
	fetch('game.php?page=resources', { method: 'POST', body: data, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (r) {
		if (!r.done) return;
		box.classList.add('is-saved');
		r.rates.forEach(function (x) { if (window.ngResRate) ngResRate(x[0], x[1]); });
		var list = document.querySelector('.ng-rs-panel'); if (list) { delete list.dataset.loaded; }
	}).catch(function () { location.reload(); });
});
