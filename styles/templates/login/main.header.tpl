<!DOCTYPE html>
<html lang="{$lang}" class="no-js">
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#05070c">
	{assign var="REV" value="1.0.0.66" nocache}

	<!-- Bootstrap 5 - No IE support -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
		integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
	</script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
		integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
	</script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

	<!-- NG Fonts (hosted locally for data protection) -->
	<link rel="stylesheet" href="styles/theme/nextgen/css/fonts.css?v={$REV}">
	<!-- NG Libraries -->
	<link rel="stylesheet" href="styles/theme/nextgen/css/uikit.min.css?v={$REV}">
	<link rel="stylesheet" href="styles/theme/nextgen/css/uikit-rtl.min.css?v={$REV}">
	<script src="styles/theme/nextgen/js/uikit.min.js?v={$REV}"></script>
	<script src="styles/theme/nextgen/js/uikit-icons.min.js?v={$REV}"></script>
	<!-- NG CSS -->
	<link rel="stylesheet" href="styles/resource/css/base/jquery.fancybox.css?v={$REV}">
	<link rel="stylesheet" href="styles/theme/nextgen/css/login.css?v={$REV}">
	<link rel="stylesheet" href="styles/theme/nextgen/css/style.css?v={$REV}">
	{if !empty($theme_style)}<style id="ng-theme">{$theme_style}</style>{/if}
	<!-- Favicons  -->
	<link rel="shortcut icon" href="styles/resource/favicon/favicon.ico" type="image/x-icon">
	<link rel="icon" type="image/png" sizes="32x32" href="styles/resource/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="styles/resource/favicon/favicon-16x16.png">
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

	<!-- Meta  -->
	<title>{block name="title"} - {$gameName}{/block}</title>
	<meta name="keywords" content="{$gameName}, ultimateXnova, Browsergame, Weltraum, Strategie, MMOG, Space">
	<meta name="description" content="Kostenloses Weltraum-Strategiespiel im Browser: Planeten ausbauen, Flotten bauen, mit Allianzen kämpfen. Am PC und auf dem Handy.">
	<!-- open graph protocol -->
	<meta property="og:site_name" content="ultimateXnova">
	<meta property="og:title" content="ultimateXnova | Weltraum-Strategie im Browser">
	<meta property="og:type" content="website">
	<meta property="og:url" content="{$siteUrl}">
	<meta property="og:description" content="Kostenloses Weltraum-Strategiespiel im Browser: Planeten ausbauen, Flotten bauen, mit Allianzen kämpfen.">
	<meta property="og:image" content="{$siteUrl}styles/resource/images/og-ultimatexnova.jpg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:image:alt" content="ultimateXnova">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:image" content="{$siteUrl}styles/resource/images/og-ultimatexnova.jpg">

	<script src="scripts/base/jquery.js?v={$REV}"></script>
	<script src="scripts/base/jquery.cookie.js?v={$REV}"></script>
	<script src="scripts/base/jquery.fancybox.js?v={$REV}"></script>
	<script src="scripts/login/main.js?v={$REV}"></script>
	<script src="scripts/login/ambient.js?v={$REV}" defer></script>
	<script>
		{if isset($code)}var loginError = {$code|json};{/if}
	</script>
	<script src="scripts/login/ajaxnav.js?v={$REV}.5" defer></script>
	<style>#content.ng-content-light { display: contents; } #content > * { transition: opacity .18s ease; } html.ng-nav-busy #content > * { opacity: .35; pointer-events: none; } html.ng-turn-out-right #content > *, html.ng-turn-out-left #content > * { opacity: 0; transition: transform .42s cubic-bezier(.55, 0, .8, .2), opacity .38s ease; } html.ng-turn-out-right #content > * { transform: translateX(-38vw); } html.ng-turn-out-left #content > * { transform: translateX(38vw); } @keyframes ngTurnInR { from { transform: translateX(46vw); opacity: 0; } 30% { opacity: 0; } to { transform: none; opacity: 1; } } @keyframes ngTurnInL { from { transform: translateX(-46vw); opacity: 0; } 30% { opacity: 0; } to { transform: none; opacity: 1; } } html.ng-turn-in-right #content > * { animation: ngTurnInR 1.15s cubic-bezier(.2, .75, .25, 1) both; } html.ng-turn-in-left #content > * { animation: ngTurnInL 1.15s cubic-bezier(.2, .75, .25, 1) both; } html.ng-turn-out-right, html.ng-turn-out-left, html.ng-turn-in-right, html.ng-turn-in-left { overflow-x: hidden; } @media (prefers-reduced-motion: reduce) { #content > * { transition: none; } }</style>
	<meta name="ng-page-assets" content="">
	{block name="script"}{/block}
</head>
<body id="{if isset($smarty.get.page)}{$smarty.get.page|htmlspecialchars|default:'overview'}{/if}" class="{$bodyclass} login">
	<div class="login-background is-3d">
		<canvas data-uxn-login-3d data-ships="{$login3d_ships|default:''}" aria-hidden="true"></canvas>
		<div class="bg-1"></div>
		<div class="bg-2"></div>
		<div class="bg-3"></div>
	</div>
	<script>
	// back from the game's logout: the last game frame covers the scene until the planet is loaded,
	// then the camera flies back into the cabin and the login view comes in
	(function () {
		var ret = null;
		try { ret = JSON.parse(sessionStorage.getItem('ngReturn') || 'null'); } catch (e) {}
		if (!ret || !(Date.now() - ret.at < 20000) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var root = document.documentElement, cover = null, shown = false;
		root.classList.add('ng-return');
		try {
			var img = localStorage.getItem('ngHomeBg');
			if (img && img.indexOf('data:image/') === 0) {
				cover = document.createElement('div');
				cover.className = 'ng-return-cover';
				cover.style.backgroundImage = 'url("' + img + '")';
				document.body.appendChild(cover);
			}
		} catch (e) {}
		var show = function () {
			if (shown) return; shown = true;
			if (cover) cover.remove();
			root.classList.remove('ng-return');
			root.classList.add('ng-return-in');
		};
		document.addEventListener('uxn-return', function (ev) {
			var scene = ev.detail;
			scene.ready.then(function () {
				requestAnimationFrame(function () {
					if (cover) cover.classList.add('is-off');
					scene.flyBack(3400).then(show);
				});
			});
		});
		// no 3D or something went wrong: show the login view anyway
		setTimeout(function () { if (root.classList.contains('uxn-login-3d-failed') || !window.uxnLogin3d) show(); }, 2500);
		setTimeout(show, 9000);
	})();
	</script>
	<script type="module" src="styles/theme/nextgen/login3d/scene.js?v={$REV}.2"></script>
	<div id="page">
