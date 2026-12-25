{block name="title" prepend}{$LNG.lm_playercard}{/block}
{block name="content"}
<div class="ng-aa ng-pc">
	<header class="ng-pc-hero">
		<div class="ng-pc-avatar" aria-hidden="true">{$name|truncate:1:''|upper}</div>
		<div class="ng-pc-who">
			<h1>{$name}</h1>
			<p>
				{if $player_tag}{$player_tag}{/if}
				<span><i class="bi bi-globe2" aria-hidden="true"></i>{$homeplanet} <a href="#" onclick="parent.location = 'game.php?page=galaxy&amp;galaxy={$galaxy}&amp;system={$system}';return false;">[{$galaxy}:{$system}:{$planet}]</a></span>
				<span><i class="bi bi-shield" aria-hidden="true"></i>{if $allyname}<a href="#" onclick="parent.location = 'game.php?page=alliance&amp;mode=info&amp;id={$allyid}';return false;">{$allyname}</a>{else}–{/if}</span>
			</p>
		</div>
		{if $id != $yourid}
		<div class="ng-pc-acts">
			<a class="ng-aa-btn" href="#" onclick="return Dialog.PM({$id}, '', '', '{$name|escape:'javascript'}');"><i class="bi bi-chat-dots" aria-hidden="true"></i>{$LNG.pl_message}</a>
			<a class="ng-aa-btn is-ghost" href="#" onclick="return Dialog.Buddy({$id})"><i class="bi bi-person-plus" aria-hidden="true"></i>{$LNG.pl_buddy}</a>
		</div>
		{/if}
	</header>

	<section class="ng-ally-card">
		<h2><i class="bi bi-bar-chart" aria-hidden="true"></i>{$LNG.pl_points}</h2>
		<div class="ng-pc-tiles">
			<div><span>{$LNG.pl_builds}</span><b>{$build_points}</b><em>#{$build_rank}</em></div>
			<div><span>{$LNG.pl_tech}</span><b>{$tech_points}</b><em>#{$tech_rank}</em></div>
			<div><span>{$LNG.pl_fleet}</span><b>{$fleet_points}</b><em>#{$fleet_rank}</em></div>
			<div><span>{$LNG.pl_def}</span><b>{$defs_points}</b><em>#{$defs_rank}</em></div>
			<div class="is-total"><span>{$LNG.pl_total}</span><b>{$total_points}</b><em>#{$total_rank}</em></div>
		</div>
	</section>

	<section class="ng-ally-card">
		<h2><i class="bi bi-bullseye" aria-hidden="true"></i>{$LNG.pl_fightstats}<small class="ng-aa-muted">{$totalfights} {$LNG.pl_fights}</small></h2>
		<div class="ng-pc-bar" role="img" aria-label="{$LNG.pl_fightwon} {$siegprozent} %, {$LNG.pl_fightdraw} {$drawsprozent} %, {$LNG.pl_fightlose} {$loosprozent} %">
			<i class="is-won" style="width:{$siegprozent}%"></i><i class="is-draw" style="width:{$drawsprozent}%"></i><i class="is-lost" style="width:{$loosprozent}%"></i>
		</div>
		<div class="ng-pc-legend">
			<span class="is-won"><b>{$wons}</b> {$LNG.pl_fightwon} · {$siegprozent} %</span>
			<span class="is-draw"><b>{$draws}</b> {$LNG.pl_fightdraw} · {$drawsprozent} %</span>
			<span class="is-lost"><b>{$loos}</b> {$LNG.pl_fightlose} · {$loosprozent} %</span>
		</div>
		<div class="ng-aa-facts ng-pc-facts">
			<div><span>{$LNG.pl_unitsshot}</span><b>{$desunits}</b></div>
			<div><span>{$LNG.pl_unitslose}</span><b>{$lostunits}</b></div>
			<div><span>{$LNG.pl_dermetal}</span><b>{$kbmetal}</b></div>
			<div><span>{$LNG.pl_dercrystal}</span><b>{$kbcrystal}</b></div>
		</div>
	</section>
</div>
{/block}
