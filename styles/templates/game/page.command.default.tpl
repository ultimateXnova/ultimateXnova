{block name="title" prepend}{$LNG.cc_title}{/block}
{block name="content"}
<div class="ng-cc" id="ng-cc" data-filter="{$cc_filter}" data-ask="{$LNG.cc_ask_delete}" data-cancel="{$LNG.cc_cancel}">
	{include file="shared.command.head.tpl"}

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
				<article class="ng-cc-card is-{$c.tone}{if $c.unread} is-new{/if}" id="cc-{$c.id}" data-id="{$c.id}" data-g="{$c.g}" data-s="{$c.s}" data-p="{$c.p}">
					<div class="ng-cc-ico"><i class="bi {$c.icon}" aria-hidden="true"></i></div>
					<div class="ng-cc-main">
						<header>
							<span class="ng-cc-kind">{if !empty($c.kind_icon)}<i class="bi {$c.kind_icon}" aria-hidden="true"></i>{/if}{$c.label}</span>
							{if !empty($c.badge)}<span class="ng-cc-badge">{$c.badge}</span>{/if}
							{if $c.unread}<span class="ng-cc-new">{$LNG.cc_hint_new}</span>{/if}
							<time title="{$c.date}">{$c.clock}</time>
						</header>
						{if !empty($c.photo)}<figure class="ng-cc-aerial"><img src="{$c.photo}" alt=""></figure>{/if}
						{if !empty($c.aerial)}<figure class="ng-cc-aerial"><canvas class="ng-aerial" width="320" height="200" data-seed="{$c.aerial.seed}" data-kind="{$c.aerial.kind}" data-img="{if $c.aerial.img}{$dpath}planeten/{$c.aerial.img}.webp{/if}" data-build="{$c.aerial.build}"{if !empty($c.aerial.base)} data-base="{$c.aerial.base|escape:'html'}" data-base3d="{$cc_aerial3d}" data-models="./premium/views3d/models/"{/if} data-shield="{$c.aerial.shield}" data-def="{$c.aerial.def}" data-fleet="{$c.aerial.fleet}" data-label="{$c.aerial.label}" data-time="{$c.aerial.time}"></canvas></figure>{/if}
						<h3>{$c.title}</h3>
						{if $c.gain}<div class="ng-cc-gain is-{$c.gain.tone}">{if $c.gain.items}{if $c.gain.label}<span>{$c.gain.label}</span>{/if}<ul>{foreach $c.gain.items as $x}<li title="{$x.name}"><img src="{$dpath}{$x.img}" alt="{if !$x.ship}{$x.name}{/if}"><b>{$x.value}</b>{if $x.ship} {$x.name}{/if}</li>{/foreach}</ul>{else}<span>{$LNG.cc_no_loot}</span>{/if}</div>{/if}
						{if $c.sub}<p class="ng-cc-sub">{$c.sub|escape}</p>{/if}
						{if !empty($c.note)}<p class="ng-cc-note">{$c.note|escape}</p>{/if}
						{if $c.res}<ul class="ng-cc-res">{foreach $c.res as $x}<li title="{$x.name}"><img src="{$dpath}img/res/{$x.icon}.webp" alt="{$x.name}">{$x.value}</li>{/foreach}</ul>{/if}
						{if $c.chips}<ul class="ng-cc-chips">{foreach $c.chips as $x}<li{if !empty($x.tone)} class="is-{$x.tone}"{/if}><i class="bi {$x.icon}" aria-hidden="true"></i>{if $x.label}<span>{$x.label}</span>{/if}<b>{$x.value}</b></li>{/foreach}</ul>{/if}
						<div class="ng-cc-actions">
							{foreach $c.actions as $a}
							{if $a.act == 'link'}<a class="ng-cc-act{if !empty($a.more)} is-more{/if}" href="{$a.href}"{if !empty($a.blank)} target="_blank" rel="noopener"{/if}><i class="bi {$a.icon}" aria-hidden="true"></i>{$a.label}</a>
							{elseif $a.act == 'sim'}<button type="button" class="ng-cc-act{if !empty($a.more)} is-more{/if}" data-sim="{$a.at}"><i class="bi {$a.icon}" aria-hidden="true"></i>{$a.label}</button>
							{else}<button type="button" class="ng-cc-act{if !empty($a.more)} is-more{/if}" data-cc="{$a.act}"{if !empty($a.uid)} data-uid="{$a.uid}" data-name="{$a.name|escape}"{/if}{if !empty($a.at)} data-g="{$a.at.0}" data-s="{$a.at.1}" data-p="{$a.at.2}"{/if}><i class="bi {$a.icon}" aria-hidden="true"></i>{$a.label}</button>{/if}
							{/foreach}
							{if $c.more}<button type="button" class="ng-cc-act ng-cc-dots" data-cc="more" aria-expanded="false" title="{$LNG.mn_more}" aria-label="{$LNG.mn_more}"><i class="bi bi-three-dots" aria-hidden="true"></i></button>{/if}
							<span class="ng-cc-tools">
								{if $c.html}<button type="button" class="ng-cc-tool" data-cc="details" title="{$LNG.cc_details}" aria-label="{$LNG.cc_details}"><i class="bi bi-chevron-down" aria-hidden="true"></i></button>{/if}
								<button type="button" class="ng-cc-tool is-del" data-cc="delete" title="{$LNG.cc_delete}" aria-label="{$LNG.cc_delete}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
							</span>
						</div>
						{if $c.html}<template class="ng-cc-full">{$c.html nofilter}</template>{/if}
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
				<h2><i class="bi bi-broadcast" aria-hidden="true"></i>{$LNG.cc_situation}</h2>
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
					<input type="number" min="1" name="g" value="{$cc_home.g}" aria-label="{$LNG.gl_galaxy}"><span>:</span>
					<input type="number" min="1" name="s" value="{$cc_home.s}" aria-label="{$LNG.gl_solar_system}"><span>:</span>
					<input type="number" min="1" name="p" value="{$cc_home.p}" aria-label="{$LNG.gl_planet}">
				</form>
				{if $cc_favs !== null}
				<div class="ng-cc-favs">
					<span class="ng-cc-lbl"><i class="bi bi-star-fill" aria-hidden="true"></i> {$LNG.fv_title}</span>
					{foreach $cc_favs as $f}
					<span class="ng-cc-fav"><button type="button" data-cc="fav" data-at="{':'|implode:$f.at}"><b>{$f.name|escape:'html'}</b><small dir="ltr">{if $f.at[3] == 3}<i class="bi bi-moon" aria-hidden="true"></i> {elseif $f.at[3] == 2}<i class="bi bi-recycle" aria-hidden="true"></i> {/if}{$f.at[0]}:{$f.at[1]}:{$f.at[2]}</small></button><button type="button" class="ng-cc-unfav" data-cc="unfav" data-id="{$f.id}" title="{$LNG.fv_drop}" aria-label="{$LNG.fv_drop}"><i class="bi bi-x-lg" aria-hidden="true"></i></button></span>
					{/foreach}
					<a class="ng-cc-favhint" href="game.php?page=galaxy"{if $cc_favs} hidden{/if}><i class="bi bi-star" aria-hidden="true"></i>{$LNG.fv_hint}</a>
				</div>
				{/if}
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
