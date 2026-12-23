<!DOCTYPE html>
<html lang="{$lang}" class="no-js {$bg_img}">
<head>
	<script>try {
		if (sessionStorage.getItem('ngArrive')) {
			sessionStorage.removeItem('ngArrive');
			// the interface waits until the background has drawn its first frame, then slides in
			var ngR = document.documentElement; ngR.classList.add('ng-arrive', 'ng-arrive-hold');
			var ngGo = function () {
				if (!ngR.classList.contains('ng-arrive-hold')) return;
				requestAnimationFrame(function () { ngR.classList.remove('ng-arrive-hold'); setTimeout(function () { ngR.classList.remove('ng-arrive'); }, 1800); });
			};
			document.addEventListener('uxn-space-ready', ngGo);
			addEventListener('load', function () { if (!document.querySelector('canvas[data-uxn-space]')) requestAnimationFrame(ngGo); });
			setTimeout(ngGo, 1800);
		}
		{if $space3d}// 3D background: the view of the main planet from the login fly-out
		var ngBg = localStorage.getItem('ngHomeBg');
		if (ngBg && ngBg.indexOf('data:image/') === 0) document.documentElement.style.backgroundImage = 'url("' + ngBg + '")';{/if}
	} catch (e) {}</script>
	<title>{block name="title"} - {$uni_name} - {$game_name}{/block}</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<meta name="theme-color" content="#05070c">

	<!-- Bootstrap 5 - No IE support -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

	{if !empty($goto)}
	<meta http-equiv="refresh" content="{$gotoinsec};URL={$goto}">
	{/if}
	{assign var="REV" value="1.0.0.474" nocache}

	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/base/boilerplate.css?v={$REV}">
	<!-- jquery.css required for progress bar -->
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/base/jquery.css?v={$REV}">
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/base/validationEngine.jquery.css?v={$REV}">
	<link rel="stylesheet" type="text/css" href="{$dpath}formate.css?v={$REV}">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.12/css/all.css">
	<link rel="shortcut icon" href="./favicon.ico" type="image/x-icon">

	<!-- NG Fonts -->
	<link rel="stylesheet" href="{$dpath}css/fonts.css">
	<!-- NG Libraries -->
	<link rel="stylesheet" href="{$dpath}css/uikit.min.css">
	<script src="{$dpath}js/uikit.min.js"></script>
	<script src="{$dpath}js/uikit-icons.min.js"></script>
	<!-- NG CSS -->
	<link rel="stylesheet" href="{$dpath}css/style.css">
	<link rel="stylesheet" href="{$dpath}css/mobile.css">
	<link rel="stylesheet" href="{$dpath}css/game-elements.css?v={$REV}">
	<link rel="stylesheet" href="{$dpath}css/game.css?v={$REV}">
	<link rel="stylesheet" href="{$dpath}css/game-mobile.css?v={$REV}">
	{if !empty($theme_style)}<style id="ng-theme">{$theme_style}</style>{/if}
	<!-- Favicons  -->
	<link rel="shortcut icon" href="/styles/resource/favicon/favicon.ico" type="image/x-icon">
	<link rel="icon" type="image/png" sizes="32x32" href="/styles/resource/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/styles/resource/favicon/favicon-16x16.png">
	<link rel="manifest" href="/manifest.json">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black">
	<meta name="apple-mobile-web-app-title" content="uXnova">
	<link rel="apple-touch-icon" href="/styles/resource/pwa/apple-touch-icon.png">
	<link rel="apple-touch-icon" sizes="152x152" href="/styles/resource/pwa/apple-touch-icon-152.png">
	<link rel="apple-touch-icon" sizes="167x167" href="/styles/resource/pwa/apple-touch-icon-167.png">
	<link rel="apple-touch-icon" sizes="180x180" href="/styles/resource/pwa/apple-touch-icon.png">
	<script data-ng-keep>if ('serviceWorker' in navigator) window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); });</script>
	<script src="/scripts/base/a2hs.js?v={$REV}" defer></script>

	<script type="text/javascript">
	var ServerTimezoneOffset = {$Offset};
	var serverTime 	= new Date({$date.0}, {$date.1 - 1}, {$date.2}, {$date.3}, {$date.4}, {$date.5});
	var startTime	= serverTime.getTime();
	var localTime 	= serverTime;
	var localTS 	= startTime;
	var Gamename	= document.title;
	var Ready		= "{$LNG.ready}";
	var Skin		= "{$dpath}";
	var Lang		= "{$lang}";
	var head_info	= "{$LNG.fcm_info}";
	var auth		= {$authlevel|default:'0'};
	var days 		= {$LNG.week_day|json|default:'[]'}
	var months 		= {$LNG.months|json|default:'[]'} ;
	var tdformat	= "{$LNG.js_tdformat}";
	var queryString	= "{$queryString|escape:'javascript'}";
	var isPlayerCardActive	= "{$is_player_card_active|json}";
	var relativeTime = Math.floor(Date.now() / 1000);
	var attackListenTime = {$attack_listen_time};
	var currentPage = "{$page}";

	setInterval(function() {
		if(relativeTime < Math.floor(Date.now() / 1000)) {
		serverTime.setSeconds(serverTime.getSeconds()+1);
		relativeTime++;
		}
	}, 1);
	</script>

	<script type="text/javascript" src="./scripts/base/jquery.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.ui.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.cookie.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.validationEngine.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/l18n/validationEngine/jquery.validationEngine-{$lang}.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/tooltip.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/game/base.js?v={$REV}"></script>
	{if $bodyclass == 'full'}<script type="text/javascript" src="./scripts/game/ajaxnav.js?v={$REV}"></script>{/if}
	<script src="./scripts/game/sfx.js?v={$REV}" data-ng-keep></script>
	<script src="./scripts/game/aerial.js?v={$REV}" data-ng-keep></script>
<script src="./scripts/game/reportpop.js?v={$REV}" data-ng-keep data-close="{$LNG.rep_close}"></script>
	{if isset($premium_views.chat_dock)}<script type="text/javascript" src="./premium/chat/js/chat.js?v={$REV}" defer></script>{/if}
	{foreach item=scriptname from=$scripts}
	<script type="text/javascript" src="./scripts/game/{$scriptname}.js?v={$REV}"></script>
	{/foreach}
	{if isModuleAvailable($smarty.const.MODULE_ATTACK_ALERT)}
	<script type="text/javascript" src="./scripts/game/attackAlert.js?v={$REV}"></script>
	{/if}
	<!-- fancybox 5.0 -->
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
	<script src="scripts/game/overview.js"></script>

<script>
		var myDefaultWhiteList = bootstrap.Tooltip.Default.allowList
		myDefaultWhiteList.table = ['class','style'];
		myDefaultWhiteList.tbody = [];
		myDefaultWhiteList.thead = [];
		myDefaultWhiteList.th = ['colspan'];
		myDefaultWhiteList.tr = [];
		myDefaultWhiteList.td = ['colspan','style'];
		myDefaultWhiteList.span = ['class','onclick'];
		myDefaultWhiteList.img = ['src','alt','width','height'];
		myDefaultWhiteList.form = ['class','action','method'];
		myDefaultWhiteList.input = ['type','name','value'];
		myDefaultWhiteList.button = ['type','class','onclick','style'];
		myDefaultWhiteList.font = ['color'];
		myDefaultWhiteList.a = ['href','class','onclick'];
		myDefaultWhiteList.br = [];

			//initialize bootstrap tooltips
			$(document).ready(function(){
			  $('[data-bs-toggle="tooltip"]').tooltip({
					container: 'body',
				  html: true,
				  whiteList: myDefaultWhiteList
				});
			});

			// To allow elements
			//popovers

			$(document).ready(function(){
				$('[data-bs-toggle="popover"]').popover({
					container: 'body',
				  html: true,
					whiteList: myDefaultWhiteList
				});

			});
</script>

{if !empty($head_extra)}{$head_extra nofilter}{/if}
</head>
<body id="{if isset($smarty.get.page)}{$smarty.get.page|htmlspecialchars|default:'overview'}{/if}" class="{$bodyclass}" data-player="{$userID|default:0}">
	<div id="tooltipNotify" class="tip"></div>
	{if $bodyclass == 'full'}
	<script data-ng-keep>
	// logout: the interface slides out to its sides, then the login page flies back into the cabin
	document.addEventListener('click', function (ev) {
		var a = ev.target.closest && ev.target.closest('a[href*="page=logout"]');
		if (!a || ev.ctrlKey || ev.metaKey || ev.shiftKey || ev.button !== 0) return;
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		ev.preventDefault();
		var space = window.uxnSpace, c = document.querySelector('canvas.ng-space');
		try {
			if (space && c) {
				var t = space.time();
				var saved = JSON.parse(sessionStorage.getItem('ngSpaceT') || 'null');
				sessionStorage.setItem('ngReturn', JSON.stringify({ t: t, h: saved && saved.h >= 0 ? saved.h : t, look: JSON.parse(c.getAttribute('data-home') || 'null'), at: Date.now() }));
			} else sessionStorage.removeItem('ngReturn');
		} catch (e) {}
		document.documentElement.classList.add('ng-leave');
		setTimeout(function () { location.href = a.href; }, 650);
	});
	</script>
	{/if}
	{if $space3d && !$no3d && ($bodyclass == 'full' || $bodyclass == 'onboard')}
	{* live open space with the main planet behind the interface; the rendered picture stays below it
	   for devices without WebGL, with reduced motion or with little power *}
	<script data-ng-keep>
	(function () {
		var weak = (navigator.deviceMemory !== undefined && navigator.deviceMemory < 4) || (navigator.hardwareConcurrency || 8) < 4;
		if (weak || document.documentElement.classList.contains('ng-immersive') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var c = document.createElement('canvas');
		c.className = 'ng-space'; c.setAttribute('aria-hidden', 'true');
		c.setAttribute('data-uxn-space', ''); c.setAttribute('data-home', {$space_home|default:'null'|json_encode});
		document.body.insertBefore(c, document.body.firstChild);
		var m = document.createElement('script');
		m.type = 'module'; m.src = 'styles/theme/nextgen/login3d/scene.js?v={$REV}';
		document.body.appendChild(m);
	})();
	</script>
	{/if}
	{if !empty($bot_control)}
	<div class="ng-botcontrol" role="status">
		<i class="bi bi-robot" aria-hidden="true"></i>
		<span>{$LNG.bot_control_banner|default:'Du steuerst diesen Bot.'}</span>
		<a href="game.php?bot_control_end=1"><i class="bi bi-box-arrow-left" aria-hidden="true"></i> {$LNG.bot_control_back|default:'Zurück zum Admin-Center'}</a>
	</div>
	{/if}
