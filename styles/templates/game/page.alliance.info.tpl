{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-ah">
	<section class="ng-ally-card ng-ah-hero">
		<div class="ng-ah-badge">{if $ally_emblem}{$ally_emblem nofilter}{else}<span class="ng-ah-tagbadge">{$ally_tag}</span>{/if}</div>
		<div class="ng-ah-id">
			<span class="ng-ally-tag">{$ally_tag}</span>
			<h1>{$ally_name}</h1>
			<div class="ng-ah-meta">
				<span><i class="bi bi-people" aria-hidden="true"></i>{$LNG.al_ally_info_members}: <b>{$ally_member_scount} / {$ally_max_members}</b></span>
				{if $ally_web}<a href="{$ally_web}" target="_blank" rel="noopener"><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.al_web_text}</a>{/if}
			</div>
		</div>
		{if $ally_request}
		<div class="ng-ah-actions">
			{if $ally_request_min_points}
			<a href="game.php?page=alliance&amp;mode=apply&amp;id={$ally_id}" class="is-main"><i class="bi bi-person-plus" aria-hidden="true"></i><span>{$LNG.al_click_to_send_request}</span></a>
			{else}
			<p class="ng-aa-muted" style="margin:0;max-width:260px">{$ally_request_min_points_info}</p>
			{/if}
		</div>
		{/if}
	</section>

	{if $ally_image}<div class="ng-ah-banner"><img src="{$ally_image}" alt="{$ally_tag}"></div>{/if}

	<section class="ng-ally-card">
		<h2><i class="bi bi-file-text" aria-hidden="true"></i>{$LNG.al_ally_information}</h2>
		<div class="bbcode ng-ah-text">{if !empty($ally_description)}{$ally_description nofilter}{else}<p class="ng-ah-empty">{$LNG.al_description_message}</p>{/if}</div>
	</section>

	<div class="ng-aa-cols">
	{if $ally_diplo}
	<section class="ng-ally-card">
		<h2><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_diplo}</h2>
		{if $diplomaticData}
			{foreach $diplomaticData as $level => $pacts}
			<h3 class="ng-ah-diplo-h is-{$level}">{$LNG.al_diplo_level.$level}</h3>
			<div class="ng-ah-chips">{foreach $pacts as $pakt}<a href="?page=alliance&amp;mode=info&amp;id={$pakt.1}">{$pakt.0}</a>{/foreach}</div>
			{/foreach}
		{else}
			<p class="ng-ah-empty"><i class="bi bi-dash-circle" aria-hidden="true"></i>{$LNG.al_no_diplo}</p>
		{/if}
	</section>
	{/if}

	{if !empty($statisticData)}
	<section class="ng-ally-card">
		<h2><i class="bi bi-crosshair" aria-hidden="true"></i>{$LNG.pl_fightstats}<small class="ng-aa-muted">{$statisticData.totalfight|number} {$LNG.pl_fights}</small></h2>
		{if $statisticData.totalfight}
		<div class="ng-pc-bar" role="img" aria-label="{$LNG.pl_fightstats}">
			<i class="is-won" style="width:{round($statisticData.fightwon / $statisticData.totalfight * 100, 2)}%"></i><i class="is-draw" style="width:{round($statisticData.fightdraw / $statisticData.totalfight * 100, 2)}%"></i><i class="is-lost" style="width:{round($statisticData.fightlose / $statisticData.totalfight * 100, 2)}%"></i>
		</div>
		{/if}
		<div class="ng-pc-legend">
			<span class="is-won"><b>{$statisticData.fightwon|number}</b> {$LNG.pl_fightwon}</span>
			<span class="is-draw"><b>{$statisticData.fightdraw|number}</b> {$LNG.pl_fightdraw}</span>
			<span class="is-lost"><b>{$statisticData.fightlose|number}</b> {$LNG.pl_fightlose}</span>
		</div>
		<div class="ng-aa-facts ng-pc-facts">
			<div><span>{$LNG.pl_unitsshot}</span><b>{$statisticData.unitsshot}</b></div>
			<div><span>{$LNG.pl_unitslose}</span><b>{$statisticData.unitslose}</b></div>
			<div><span>{$LNG.pl_dermetal}</span><b>{$statisticData.dermetal}</b></div>
			<div><span>{$LNG.pl_dercrystal}</span><b>{$statisticData.dercrystal}</b></div>
		</div>
	</section>
	{/if}
	</div>
</div>
{/block}
