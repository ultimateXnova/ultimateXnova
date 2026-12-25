{* the head of the command centre: situation, figures and its areas (reports, and what modules add) *}
<div class="ng-cc">
	<header class="ng-cc-hero{if $cc_incoming} is-alert{/if}">
		<div class="ng-cc-hero-ico"><i class="bi bi-broadcast-pin" aria-hidden="true"></i></div>
		<div class="ng-cc-hero-txt">
			<h1>{$LNG.cc_title}</h1>
			<p>
				<button type="button" class="ng-cc-pill is-planet" onclick="return Dialog.PlanetAction();" title="{$LNG.ov_planet_rename}"><i class="bi bi-globe2" aria-hidden="true"></i>{$cc_planet|escape}<i class="bi bi-pencil-square" aria-hidden="true"></i></button>
				<span class="ng-cc-pill {if $cc_incoming}is-alert{else}is-ok{/if}"><i class="bi {if $cc_incoming}bi-exclamation-triangle-fill{else}bi-shield-check{/if}" aria-hidden="true"></i>{if $cc_incoming}{$LNG.cc_threat|sprintf:count($cc_incoming)}{else}{$LNG.cc_quiet}{/if}</span>
				{if $cc_unread > 0}<span class="ng-cc-pill is-new"><i class="bi bi-envelope-paper" aria-hidden="true"></i>{$LNG.cc_new_reports|sprintf:$cc_unread}</span>{/if}
			</p>
		</div>
		<div class="ng-cc-hero-stats">
			<div><b>{$cc_rate}%</b><span>{$LNG.cc_rate}</span></div>
			<div><b>{$cc_balance.wins|number}</b><span>{$LNG.cc_wins}</span></div>
			<div><b>{$cc_probes|number}</b><span>{$LNG.tech.210}</span></div>
		</div>
	</header>
	{if count($cc_sections) > 1}
	<nav class="ng-cc-areas" aria-label="{$LNG.cc_title}">
		{foreach $cc_sections as $a}
		<a href="game.php?page={$a.page}"{if $a.page == $page} class="is-on" aria-current="page"{/if}><i class="bi {$a.icon}" aria-hidden="true"></i><span>{$a.label|escape:'html'}</span>{if $a.badge}<b>{$a.badge}</b>{/if}</a>
		{/foreach}
	</nav>
	{/if}
</div>
