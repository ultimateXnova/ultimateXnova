/* ultimateXnova: once, on iPhone/iPad Safari, show how to put the game on the home screen as an app.
 * Nothing on other browsers, in the installed app, or after it was closed once. */
(function () {
	'use strict';
	var KEY = 'uxnA2hsSeen';
	var ua = navigator.userAgent || '';
	var ios = /iPhone|iPad|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
	var safari = /Safari/.test(ua) && !/CriOS|FxiOS|EdgiOS|OPiOS|GSA|Instagram|FBAN|FBAV/.test(ua);
	var standalone = navigator.standalone || (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches);
	if (!ios || !safari || standalone) return;
	try { if (localStorage.getItem(KEY)) return; } catch (e) { return; }

	// Safari 26 (iOS 26) hides Share behind the page menu at the bottom left of the address bar
	var ver = parseInt((ua.match(/Version\/(\d+)/) || [0, 0])[1], 10);
	var menuFirst = ver >= 26;
	var de = (document.documentElement.lang || navigator.language || 'de').slice(0, 2) === 'de';
	var T = de ? {
		title: 'Als App installieren', lead: 'Spiele ultimateXnova im Vollbild direkt vom Home-Bildschirm, mit Push-Benachrichtigungen.',
		s0: 'Tippe unten links auf das <b>Menü-Symbol</b>', s1: menuFirst ? 'Tippe auf <b>Teilen</b>' : 'Tippe unten auf <b>Teilen</b>', s2: 'Wähle <b>Zum Home-Bildschirm</b>', s3: 'Tippe oben rechts auf <b>Hinzufügen</b>', ok: 'Verstanden', close: 'Schließen'
	} : {
		title: 'Install as an app', lead: 'Play ultimateXnova full screen from your home screen, with push notifications.',
		s0: 'Tap the <b>menu icon</b> at the bottom left', s1: menuFirst ? 'Tap <b>Share</b>' : 'Tap <b>Share</b> below', s2: 'Choose <b>Add to Home Screen</b>', s3: 'Tap <b>Add</b> in the top right', ok: 'Got it', close: 'Close'
	};

	function show() {
		if (document.getElementById('ng-a2hs')) return;
		var css = document.createElement('style');
		css.textContent = '#ng-a2hs{position:fixed;inset:0;z-index:100001;display:flex;align-items:flex-end;justify-content:center;background:rgba(2,3,6,.55);'
			+ '-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);animation:ngA2fade .3s ease both;font-family:inherit}'
			+ '#ng-a2hs .box{position:relative;width:min(440px,calc(100% - 20px));margin:0 0 calc(14px + env(safe-area-inset-bottom));padding:22px 20px 18px;color:#e9edf5;'
			+ 'background:linear-gradient(180deg,rgba(18,22,32,.98),rgba(8,10,16,.98));border:1px solid rgba(255,128,0,.45);'
			+ 'clip-path:polygon(0 0,calc(100% - 16px) 0,100% 16px,100% 100%,16px 100%,0 calc(100% - 16px));animation:ngA2up .45s cubic-bezier(.2,.8,.2,1) both}'
			+ '#ng-a2hs .head{display:flex;align-items:center;gap:12px;margin-bottom:8px}'
			+ '#ng-a2hs .head img{width:48px;height:48px;border-radius:11px}'
			+ '#ng-a2hs h2{margin:0;font-size:1.05rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#fff}'
			+ '#ng-a2hs p{margin:0 0 14px;font-size:.92rem;line-height:1.45;color:rgba(233,237,245,.75)}'
			+ '#ng-a2hs ol{list-style:none;margin:0 0 16px;padding:0;display:grid;gap:8px}'
			+ '#ng-a2hs li{display:flex;align-items:center;gap:12px;padding:9px 12px;font-size:.95rem;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)}'
			+ '#ng-a2hs li .n{flex:0 0 26px;height:26px;display:grid;place-items:center;font-weight:800;color:#ff8000;border:1px solid rgba(255,128,0,.5)}'
			+ '#ng-a2hs li svg{flex:0 0 22px;margin-left:auto;color:#5aa9ff}'
			+ '#ng-a2hs li b{color:#fff}'
			+ '#ng-a2hs .ok{width:100%;padding:12px;font:inherit;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#fff;background:rgba(255,128,0,.2);border:1px solid #ff8000}'
			+ '#ng-a2hs .x{position:absolute;top:8px;right:10px;width:34px;height:34px;font-size:22px;line-height:1;color:rgba(255,255,255,.6);background:none;border:0}'
			+ '#ng-a2hs .arrow{position:absolute;left:50%;bottom:-2px;transform:translateX(-50%);width:0;height:0}'
			+ '@keyframes ngA2fade{from{opacity:0}}@keyframes ngA2up{from{opacity:0;transform:translateY(40px)}}';
		document.head.appendChild(css);
		var share = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12M7.5 7.5 12 3l4.5 4.5"/><path d="M8 11H6a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8a1 1 0 0 0-1-1h-2"/></svg>';
		var add = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M12 8.5v7M8.5 12h7"/></svg>';
		var menu = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>';
		var steps = (menuFirst ? [[T.s0, menu]] : []).concat([[T.s1, share], [T.s2, add], [T.s3, '']]);
		var list = steps.map(function (st, i) { return '<li><span class="n">' + (i + 1) + '</span><span>' + st[0] + '</span>' + st[1] + '</li>'; }).join('');
		var el = document.createElement('div');
		el.id = 'ng-a2hs'; el.setAttribute('role', 'dialog'); el.setAttribute('aria-modal', 'true'); el.setAttribute('aria-label', T.title);
		el.innerHTML = '<div class="box"><button type="button" class="x" aria-label="' + T.close + '">×</button>'
			+ '<div class="head"><img src="/styles/resource/pwa/apple-touch-icon.png" alt=""><h2>' + T.title + '</h2></div>'
			+ '<p>' + T.lead + '</p><ol>'
			+ list
			+ '</ol><button type="button" class="ok">' + T.ok + '</button></div>';
		function close() { try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {} el.remove(); }
		el.addEventListener('click', function (e) { if (e.target === el || e.target.closest('.ok, .x')) close(); });
		document.body.appendChild(el);
	}
	function later() { setTimeout(show, 3500); }
	if (document.readyState === 'complete') later(); else window.addEventListener('load', later);
})();
