{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-ah">
	<section class="ng-ally-card ng-ah-hero">
		<div class="ng-ah-badge">{if $ally_emblem}{$ally_emblem nofilter}{else}<span class="ng-ah-tagbadge">{$ally_tag}</span>{/if}</div>
		<div class="ng-ah-id">
			<span class="ng-ally-tag">{$ally_tag}</span>
			<h1>{$ally_name}</h1>
			<div class="ng-ah-meta">
				<span><i class="bi bi-person-badge" aria-hidden="true"></i>{$LNG.al_ah_your_rank}: <b>{$rankName}</b></span>
				<span><i class="bi bi-calendar3" aria-hidden="true"></i>{$LNG.al_ah_founded} {$ah_founded}</span>
				{if $ah_web_host}<a href="{$ally_web}" target="_blank" rel="noopener"><i class="bi bi-globe2" aria-hidden="true"></i>{$ah_web_host}</a>{/if}
			</div>
		</div>
		<nav class="ng-ah-actions" aria-label="{$LNG.lm_alliance}">
			{if $rights.member_list}<a href="?page=alliance&amp;mode=memberList"><i class="bi bi-people" aria-hidden="true"></i><span>{$LNG.al_user_list}</span></a>{/if}
			{if isModuleAvailable($smarty.const.MODULE_CHAT)}<a href="#" onclick="return Dialog.AllianceChat();"><i class="bi bi-chat-dots" aria-hidden="true"></i><span>{$LNG.al_ah_chat}</span></a>{/if}
			{if $rights.round_mail}<a href="game.php?page=alliance&amp;mode=circular" onclick="return Dialog.open(this.href, 650, 300);"><i class="bi bi-envelope-paper" aria-hidden="true"></i><span>{$LNG.al_ah_mail}</span></a>{/if}
			{if $rights.see_apply}<a href="?page=alliance&amp;mode=admin&amp;action=mangeApply"><i class="bi bi-person-plus" aria-hidden="true"></i><span>{$LNG.al_requests}</span>{if $applyCount > 0}<b>{$applyCount}</b>{/if}</a>{/if}
			{foreach $ah_actions as $x}<a href="{$x.href}"><i class="bi {$x.icon}" aria-hidden="true"></i><span>{$x.label}</span>{if $x.badge}<b>{$x.badge}</b>{/if}</a>{/foreach}
			{if $rights.admin}<a href="?page=alliance&amp;mode=admin" class="is-main"><i class="bi bi-sliders" aria-hidden="true"></i><span>{$LNG.al_ah_manage}</span></a>{/if}
		</nav>
	</section>

	{if $ally_image}<div class="ng-ah-banner"><img src="{$ally_image}" alt="{$ally_tag}"></div>{/if}

	<div class="ng-ah-kpis">
		<a class="ng-ah-kpi" href="game.php?page=statistics&amp;who=2">
			<i class="bi bi-trophy" aria-hidden="true"></i>
			<b>{if $ah_rank}#{$ah_rank}{else}–{/if}{if $ah_rank_move > 0} <em class="is-up"><i class="bi bi-caret-up-fill" aria-hidden="true"></i>{$ah_rank_move}</em>{elseif $ah_rank_move < 0} <em class="is-down"><i class="bi bi-caret-down-fill" aria-hidden="true"></i>{$ah_rank_move|abs}</em>{/if}</b>
			<span>{$LNG.al_ah_place} · {$LNG.al_ah_of} {$ah_ally_count}</span>
		</a>
		<div class="ng-ah-kpi"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><b>{$ah_points}</b><span>{$LNG.st_points}</span></div>
		<div class="ng-ah-kpi"><i class="bi bi-person" aria-hidden="true"></i><b>{$ah_avg}</b><span>{$LNG.al_ah_avg}</span></div>
		<div class="ng-ah-kpi"><i class="bi bi-people" aria-hidden="true"></i><b>{$ally_members} <small>/ {$ally_max_members}</small></b><span><i class="ng-ah-dot{if $ah_online > 0} is-on{/if}" aria-hidden="true"></i>{$ah_online} {$LNG.al_ah_online}</span></div>
	</div>

	{$ah_cards nofilter}

	<div class="ng-ah-grid">
		<section class="ng-ally-card">
			<h2><i class="bi bi-stars" aria-hidden="true"></i>{$LNG.al_ah_top}</h2>
			<ol class="ng-ah-members">
				{foreach $ah_top as $m}
				<li class="{if $m.me}is-me{/if}">
					<span class="ng-ah-pos">{$m@iteration}</span>
					{if $rights.online_state || $isOwner}<i class="ng-ah-dot{if $m.on} is-on{/if}" aria-hidden="true"></i>{/if}
					<span class="ng-ah-name">{$m.name}{if $m.me} <small>({$LNG.al_ah_you})</small>{/if}</span>
					<a class="ng-ah-coords" href="game.php?page=galaxy&amp;galaxy={$m.g}&amp;system={$m.s}">{$m.coords}</a>
					<span class="ng-ah-pts">{$m.points}</span>
				</li>
				{/foreach}
			</ol>
			{if $ah_more > 0 && $rights.member_list}<a class="ng-ah-more" href="?page=alliance&amp;mode=memberList">{$ah_more|string_format:$LNG.al_ah_more} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>{/if}
		</section>

		<section class="ng-ally-card">
			<h2><i class="bi bi-pie-chart" aria-hidden="true"></i>{$LNG.al_ah_areas}</h2>
			<div class="ng-ah-stack" role="img" aria-label="{$LNG.al_ah_areas}">{foreach $ah_areas as $a}<i class="is-{$a.key}" style="width:{$a.pct}%"></i>{/foreach}</div>
			<ul class="ng-ah-legend">
				{foreach $ah_areas as $a}
				<li class="is-{$a.key}"><i class="bi {$a.icon}" aria-hidden="true"></i><span>{$a.label}</span><b>{$a.value}</b><em>{$a.pct}%</em></li>
				{/foreach}
			</ul>
		</section>

		<section class="ng-ally-card">
			<h2><i class="bi bi-bullseye" aria-hidden="true"></i>{$LNG.pl_fightstats}</h2>
			<div class="ng-ah-rate"><b>{$ah_rate}%</b><span>{$LNG.al_ah_rate} · {$totalfight|number} {$LNG.pl_totalfight}</span></div>
			<div class="ng-ah-bar" role="img" aria-label="{$LNG.al_ah_rate} {$ah_rate}%"><i class="is-win" style="width:{$ah_bar.w}%"></i><i class="is-draw" style="width:{$ah_bar.d}%"></i><i class="is-lose" style="width:{$ah_bar.l}%"></i></div>
			<div class="ng-ah-fights">
				<span class="is-win"><b>{$fightwon|number}</b>{$LNG.pl_fightwon}</span>
				<span class="is-draw"><b>{$fightdraw|number}</b>{$LNG.pl_fightdraw}</span>
				<span class="is-lose"><b>{$fightlose|number}</b>{$LNG.pl_fightlose}</span>
			</div>
			<dl class="ng-ah-units">
				<div><dt>{$LNG.pl_unitsshot}</dt><dd>{$unitsshot}</dd></div>
				<div><dt>{$LNG.pl_unitslose}</dt><dd>{$unitslose}</dd></div>
				<div><dt>{$LNG.pl_dermetal}</dt><dd>{$dermetal}</dd></div>
				<div><dt>{$LNG.pl_dercrystal}</dt><dd>{$dercrystal}</dd></div>
			</dl>
		</section>

		<section class="ng-ally-card">
			<h2><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_diplo}</h2>
			{if $ah_diplo}
				{foreach $ah_diplo as $level => $pacts}
				<h3 class="ng-ah-diplo-h is-{$level}">{$LNG.al_diplo_level.$level}</h3>
				<div class="ng-ah-chips">{foreach $pacts as $pakt}<a href="?page=alliance&amp;mode=info&amp;id={$pakt.1}">{$pakt.0}</a>{/foreach}</div>
				{/foreach}
			{else}
				<p class="ng-ah-empty"><i class="bi bi-dash-circle" aria-hidden="true"></i>{$LNG.al_ah_no_diplo}</p>
			{/if}
		</section>
	</div>

	{if $rights.events}
	<section class="ng-ally-card">
		<h2><i class="bi bi-broadcast" aria-hidden="true"></i>{$LNG.al_events}</h2>
		{if $ally_events}
			{foreach $ally_events as $member => $events}
			<h3>{$member}</h3>
			<ul class="ng-ah-events">
				{foreach $events as $index => $fleet}
				<li><span class="ng-ah-time" id="fleettime_{$index}">-</span><span>{$fleet.text}</span></li>
				{/foreach}
			</ul>
			{/foreach}
		{else}
			<p class="ng-ah-empty"><i class="bi bi-moon-stars" aria-hidden="true"></i>{$LNG.al_no_events}</p>
		{/if}
	</section>
	{/if}

	<div class="ng-ah-grid">
		<section class="ng-ally-card">
			<h2><i class="bi bi-megaphone" aria-hidden="true"></i>{$LNG.al_ah_public}</h2>
			<div class="bbcode ng-ah-text">{if $ally_description}{$ally_description}{else}<p class="ng-ah-empty">{$LNG.al_description_message}</p>{/if}</div>
		</section>
		<section class="ng-ally-card">
			<h2><i class="bi bi-lock" aria-hidden="true"></i>{$LNG.al_inside_section}</h2>
			<div class="bbcode ng-ah-text">{if $ally_text}{$ally_text}{else}<p class="ng-ah-empty">–</p>{/if}</div>
		</section>
	</div>

	{if !$isOwner}
	<div class="ng-ah-leave">
		<a href="game.php?page=alliance&amp;mode=close" onclick="return confirm('{$LNG.al_leave_ally}');"><i class="bi bi-box-arrow-left" aria-hidden="true"></i>{$LNG.al_leave_alliance}</a>
	</div>
	{/if}
</div>
{/block}
