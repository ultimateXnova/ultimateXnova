<!DOCTYPE html>
<html lang="{$lang}"{if $lang == 'ar'} dir="rtl"{/if}>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#05070c">
	<meta name="robots" content="noindex">
	<title>{$LNG.ins_title} · ultimateXnova</title>
	<link rel="icon" type="image/png" sizes="32x32" href="../styles/resource/favicon/favicon-32x32.png">
	<link rel="stylesheet" href="../styles/theme/nextgen/css/fonts.css">
	<link rel="stylesheet" href="../styles/theme/nextgen/css/install.css?v={$asset}">
	<script type="module" src="../styles/theme/nextgen/login3d/scene.js?v={$asset}"></script>
	<script src="../scripts/base/install.js?v={$asset}" defer></script>
</head>
<body>
<div class="su-sky" aria-hidden="true"><canvas data-uxn-login-3d data-ships=""></canvas></div>
{include file="icons.tpl"}
<main class="su" id="setup" data-busy="{$LNG.ins_busy}">
	<div class="su-box">
		<header class="su-head">
			<img src="../styles/resource/images/ultimatexnova.svg" alt="ultimateXnova">
			{if $steps}
			<ol class="su-steps">
				{foreach $steps as $s}<li class="is-{$s.state}"{if $s.state == 'now'} aria-current="step"{/if}><i>{if $s.state == 'done'}<svg><use href="#i-check"/></svg>{else}{$s@iteration}{/if}</i><span>{$s.name}</span></li>{/foreach}
			</ol>
			<p class="su-of"><b>{$LNG.ins_step_of|sprintf:$step_nr:$step_all}</b>{if $left > 1} · {$LNG.ins_left|sprintf:$left}{elseif $left == 1} · {$LNG.ins_left_last}{/if}</p>
			{/if}
		</header>
		{block name="content"}{/block}
	</div>
</main>
</body>
</html>
