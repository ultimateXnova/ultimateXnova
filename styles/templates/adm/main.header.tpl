<!DOCTYPE html>
<!--[if lt IE 7 ]> <html lang="{$lang}" class="no-js ie6"> <![endif]-->
<!--[if IE 7 ]>    <html lang="{$lang}" class="no-js ie7"> <![endif]-->
<!--[if IE 8 ]>    <html lang="{$lang}" class="no-js ie8"> <![endif]-->
<!--[if IE 9 ]>    <html lang="{$lang}" class="no-js ie9"> <![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--> <html lang="{$lang}" class="no-js"> <!--<![endif]-->
<head>
	<title>{$title}</title>
	{if !empty($goto)}
	<meta http-equiv="refresh" content="{$gotoinsec};URL={$goto}">
	{/if}

	{assign var="REV" value=$smarty.const.ASSET_REV nocache}

	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#05070c">
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/admin/main.css?v={$REV}">
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/base/jquery.css?v={$REV}">
	<link rel="stylesheet" type="text/css" href="./styles/resource/css/base/jquery.fancybox.css?v={$REV}">
	<link rel="stylesheet" type="text/css" href="styles/resource/css/login/icon-font/style.css?v={$REV}">
		<link rel="shortcut icon" href="./favicon.ico" type="image/x-icon">
		<link rel="apple-touch-icon" href="/styles/resource/pwa/apple-touch-icon.png">
	<link rel="stylesheet" href="./styles/theme/nextgen/css/fonts.css?v={$REV}">

	<!-- Bootstrap 5 - No IE support -->
	<link rel="stylesheet" href="./styles/resource/bootstrap/bootstrap.min.css?v={$REV}">
	<script src="./styles/resource/bootstrap/bootstrap.bundle.min.js?v={$REV}"></script>
	<link rel="stylesheet" href="./styles/resource/bootstrap/bootstrap-icons.css?v={$REV}">
	<!-- Admin-Center in the in-game NextGen look; loaded after Bootstrap so it wins -->
	<link rel="stylesheet" type="text/css" href="./styles/theme/nextgen/css/admin.css?v={$REV}">
	{if !empty($theme_style)}<style id="ng-theme">{$theme_style}</style>{/if}

	<!-- -->

	<script type="text/javascript" src="./scripts/base/jquery.min.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.ui.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.cookie.js?v={$REV}"></script>
	<script type="text/javascript" src="./scripts/base/jquery.fancybox.js?v={$REV}"></script>

	{foreach item=scriptname from=$scripts}
	<script type="text/javascript" src="{$scriptname}.js?v={$REV}"></script>
	{/foreach}

	<script type="text/javascript">
	$(function() {
		{$execscript}
	});
	</script>

<script defer src="./scripts/admin/admin.js?v={$REV}"></script>
<script defer src="./scripts/admin/settings.js?v={$REV}"></script>
<script defer src="./scripts/admin/help.js?v={$REV}"></script>

</head>
<body id="{if isset($smarty.get.page)}{$smarty.get.page|htmlspecialchars|default:'overview'}{/if}" class="{$bodyclass}">
	<div id="tooltip" class="tip"></div>
