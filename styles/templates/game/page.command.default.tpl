{block name="title" prepend}{$LNG.cc_title}{/block}
{block name="content"}
<div class="ng-cc" id="ng-cc" data-filter="{$cc_filter}" data-ask="{$LNG.cc_ask_delete}" data-cancel="{$LNG.cc_cancel}">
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

	<div class="ng-cc-layout">
		<div class="ng-cc-feed">
			<nav class="ng-cc-tabs" aria-label="{$LNG.cc_title}">
				{foreach $cc_tabs as $t}
				<a href="game.php?page=command&amp;f={$t.key}" class="{if $t.on}is-on{/if}"><i class="bi {$t.icon}" aria-hidden="true"></i><span>{$t.label}</span><em>{$t.total}</em>{if $t.unread > 0}<b>{$t.unread}</b>{/if}</a>
				{/foreach}
				{if $cc_cards}<button type="button" class="ng-cc-clear" data-cc="clear" title="{$LNG.cc_delete_all}"><i class="bi bi-trash3" aria-hidden="true"></i><span>{$LNG.cc_delete_all}</span></button>{/if}
			</nav>

			{foreach $cc_groups as $grp}
			<h2 class="ng-cc-day"><span>{$grp.label}</span><em>{count($grp.cards)}</em></h2>
			<div class="ng-cc-list">
				{foreach $grp.cards as $c}
				<article class="ng-cc-card is-{$c.tone}{if $c.unread} is-new{/if}" data-id="{$c.id}" data-g="{$c.g}" data-s="{$c.s}" data-p="{$c.p}">
					<div class="ng-cc-ico"><i class="bi {$c.icon}" aria-hidden="true"></i></div>
					<div class="ng-cc-main">
						<header>
							<span class="ng-cc-kind">{if !empty($c.kind_icon)}<i class="bi {$c.kind_icon}" aria-hidden="true"></i>{/if}{$c.label}</span>
							{if !empty($c.badge)}<span class="ng-cc-badge">{$c.badge}</span>{/if}
							{if $c.unread}<span class="ng-cc-new">{$LNG.cc_hint_new}</span>{/if}
							<time title="{$c.date}">{$c.clock}</time>
						</header>
						{if !empty($c.aerial)}<figure class="ng-cc-aerial"><canvas class="ng-aerial" width="320" height="200" data-seed="{$c.aerial.seed}" data-kind="{$c.aerial.kind}" data-img="{if $c.aerial.img}{$dpath}planeten/{$c.aerial.img}.webp{/if}" data-build="{$c.aerial.build}"{if !empty($c.aerial.base)} data-base="{$c.aerial.base|escape:'html'}" data-base3d="{$cc_aerial3d}" data-models="./premium/views3d/models/"{/if} data-shield="{$c.aerial.shield}" data-def="{$c.aerial.def}" data-fleet="{$c.aerial.fleet}" data-label="{$c.aerial.label}" data-time="{$c.aerial.time}"></canvas></figure>{/if}
						<h3>{$c.title}</h3>
						{if $c.sub}<p class="ng-cc-sub">{$c.sub|escape}</p>{/if}
						{if !empty($c.note)}<p class="ng-cc-note">{$c.note|escape}</p>{/if}
						{if $c.res}<ul class="ng-cc-res">{foreach $c.res as $x}<li title="{$x.name}"><img src="{$dpath}img/res/{$x.icon}.webp" alt="{$x.name}">{$x.value}</li>{/foreach}</ul>{/if}
						{if $c.chips}<ul class="ng-cc-chips">{foreach $c.chips as $x}<li{if !empty($x.tone)} class="is-{$x.tone}"{/if}><i class="bi {$x.icon}" aria-hidden="true"></i>{if $x.label}<span>{$x.label}</span>{/if}<b>{$x.value}</b></li>{/foreach}</ul>{/if}
						<div class="ng-cc-actions">
							{foreach $c.actions as $a}
							{if $a.act == 'link'}<a class="ng-cc-act" href="{$a.href}"{if !empty($a.blank)} target="_blank" rel="noopener"{/if}><i class="bi {$a.icon}" aria-hidden="true"></i>{$a.label}</a>
							{else}<button type="button" class="ng-cc-act" data-cc="{$a.act}"{if !empty($a.uid)} data-uid="{$a.uid}" data-name="{$a.name|escape}"{/if}{if !empty($a.at)} data-g="{$a.at.0}" data-s="{$a.at.1}" data-p="{$a.at.2}"{/if}><i class="bi {$a.icon}" aria-hidden="true"></i>{$a.label}</button>{/if}
							{/foreach}
							<span class="ng-cc-tools">
								{if $c.html}<button type="button" class="ng-cc-tool" data-cc="details" title="{$LNG.cc_details}" aria-label="{$LNG.cc_details}"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>{/if}
								<button type="button" class="ng-cc-tool is-del" data-cc="delete" title="{$LNG.cc_delete}" aria-label="{$LNG.cc_delete}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
							</span>
						</div>
						{if $c.html}<div class="ng-cc-raw" hidden>{$c.html nofilter}</div>{/if}
					</div>
				</article>
				{/foreach}
			</div>
			{foreachelse}
			<p class="ng-cc-empty"><i class="bi bi-inbox" aria-hidden="true"></i>{$LNG.cc_empty}</p>
			{/foreach}

			{if $cc_pages > 1}
			<nav class="ng-cc-pages">{foreach $cc_pagelist as $n}<a href="game.php?page=command&amp;f={$cc_filter}&amp;side={$n}" class="{if $n == $cc_page}is-on{/if}">{$n}</a>{/foreach}</nav>
			{/if}
		</div>

		<aside class="ng-cc-side">
			<section class="ng-cc-box ng-cc-situation{if $cc_incoming} is-alert{/if}">
				<h2><i class="bi bi-radar" aria-hidden="true"></i>{$LNG.cc_situation}</h2>
				<div class="ng-cc-radar" aria-hidden="true"><i></i>{foreach $cc_incoming as $f}<b style="--a:{$f@index * 67 + 30}deg;--r:{30 + $f@index * 11 % 55}"></b>{/foreach}</div>
				{if $cc_incoming}
				<ul class="ng-cc-incoming">
					{foreach $cc_incoming as $f}
					<li><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i><div><b>{$f.label}</b><span>{$f.from} {$f.start} ⟶ {$f.target}</span><em>{$f.ships}</em></div><time data-cc-left="{$f.left}">-</time></li>
					{/foreach}
				</ul>
				{else}
				<p class="ng-cc-calm"><i class="bi bi-shield-check" aria-hidden="true"></i>{$LNG.cc_calm}</p>
				{/if}
			</section>

			<section class="ng-cc-box ng-cc-launch">
				<h2><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.cc_launch}</h2>
				<label class="ng-cc-lbl">{$LNG.cc_target}</label>
				<form class="ng-cc-coords" onsubmit="return false">
					<input type="number" min="1" name="g" value="{$cc_home.g}" aria-label="Galaxy"><span>:</span>
					<input type="number" min="1" name="s" value="{$cc_home.s}" aria-label="System"><span>:</span>
					<input type="number" min="1" name="p" value="{$cc_home.p}" aria-label="Planet">
				</form>
				<div class="ng-cc-launch-btns">
					<button type="button" class="ng-btn" data-cc="spy" data-from-form="1"><i class="bi bi-binoculars" aria-hidden="true"></i>{$LNG.cc_spy}</button>
					<button type="button" class="ng-btn ng-btn-primary" data-cc="attack" data-from-form="1"><i class="bi bi-bullseye" aria-hidden="true"></i>{$LNG.cc_attack}</button>
					<button type="button" class="ng-btn" data-cc="galaxy" data-from-form="1"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.cc_galaxy}</button>
				</div>
			</section>

			<section class="ng-cc-box ng-cc-balance">
				<h2><i class="bi bi-trophy" aria-hidden="true"></i>{$LNG.cc_balance}<small>{$LNG.cc_fights|sprintf:$cc_fights}</small></h2>
				<div class="ng-cc-bar" role="img" aria-label="{$LNG.cc_rate} {$cc_rate}%"><i class="is-win" style="width:{$cc_bar.w}%"></i><i class="is-draw" style="width:{$cc_bar.d}%"></i><i class="is-lose" style="width:{$cc_bar.l}%"></i></div>
				<div class="ng-cc-score">
					<span class="is-win"><b>{$cc_balance.wins|number}</b>{$LNG.cc_wins}</span>
					<span class="is-draw"><b>{$cc_balance.draws|number}</b>{$LNG.cc_draws}</span>
					<span class="is-lose"><b>{$cc_balance.losses|number}</b>{$LNG.cc_losses}</span>
				</div>
			</section>
		</aside>
	</div>
</div>
<script src="./scripts/game/command.js?v={$REV}"></script>
{/block}
