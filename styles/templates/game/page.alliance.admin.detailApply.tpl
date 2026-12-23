{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<section class="ng-ally-card">
	<h2><i class="bi bi-person-badge" aria-hidden="true"></i>{$applyDetail.username}<small class="ng-aa-muted">{$apply_time}</small></h2>
	<div class="ng-aa-facts">
		<div><span>{$LNG.pl_homeplanet}</span><b>{$applyDetail.name} <a href="game.php?page=galaxy&amp;galaxy={$applyDetail.galaxy}&amp;system={$applyDetail.system}">[{$applyDetail.coordinates}]</a></b></div>
		<div><span>{$LNG.al_request_register_time}</span><b>{$register_time}</b></div>
		<div><span>{$LNG.al_request_last_onlinetime}</span><b>{$onlinetime}</b></div>
	</div>
	{if !empty($applyDetail.text)}<blockquote class="ng-aa-quote">{$applyDetail.text nofilter}</blockquote>{/if}
</section>

<div class="ng-aa-cols">
<section class="ng-ally-card">
	<h2><i class="bi bi-bar-chart" aria-hidden="true"></i>{$LNG.pl_points}</h2>
	<table class="ng-aa-table">
		<thead><tr><th></th><th class="is-num">{$LNG.pl_points}</th><th class="is-num">{$LNG.pl_range}</th></tr></thead>
		<tbody>
			<tr><td>{$LNG.pl_tech}</td><td class="is-num">{$applyDetail.tech_points|number}</td><td class="is-num">{$applyDetail.tech_rank}</td></tr>
			<tr><td>{$LNG.pl_builds}</td><td class="is-num">{$applyDetail.build_points|number}</td><td class="is-num">{$applyDetail.build_rank}</td></tr>
			<tr><td>{$LNG.pl_def}</td><td class="is-num">{$applyDetail.defs_points|number}</td><td class="is-num">{$applyDetail.defs_rank}</td></tr>
			<tr><td>{$LNG.pl_fleet}</td><td class="is-num">{$applyDetail.fleet_points|number}</td><td class="is-num">{$applyDetail.fleet_rank}</td></tr>
			<tr class="is-total"><td>{$LNG.pl_total}</td><td class="is-num">{$applyDetail.total_points|number}</td><td class="is-num">{$applyDetail.total_rank}</td></tr>
		</tbody>
	</table>
</section>
<section class="ng-ally-card">
	<h2><i class="bi bi-crosshair" aria-hidden="true"></i>{$LNG.pl_fightstats}</h2>
	<table class="ng-aa-table">
		<thead><tr><th></th><th class="is-num">{$LNG.pl_fights}</th><th class="is-num">{$LNG.pl_fprocent}</th></tr></thead>
		<tbody>
			<tr><td>{$LNG.pl_fightwon}</td><td class="is-num">{$applyDetail.wons}</td><td class="is-num">{$applyDetail.wons_percentage|default:0} %</td></tr>
			<tr><td>{$LNG.pl_fightdraw}</td><td class="is-num">{$applyDetail.draws}</td><td class="is-num">{$applyDetail.draws_percentage|default:0} %</td></tr>
			<tr><td>{$LNG.pl_fightlose}</td><td class="is-num">{$applyDetail.loos}</td><td class="is-num">{$applyDetail.loos_percentage|default:0} %</td></tr>
			<tr class="is-total"><td>{$LNG.pl_totalfight}</td><td class="is-num">{$applyDetail.total_fights}</td><td class="is-num">100 %</td></tr>
			<tr><td>{$LNG.pl_unitsshot}</td><td class="is-num" colspan="2">{$applyDetail.desunits}</td></tr>
			<tr><td>{$LNG.pl_unitslose}</td><td class="is-num" colspan="2">{$applyDetail.lostunits}</td></tr>
			<tr><td>{$LNG.pl_dermetal}</td><td class="is-num" colspan="2">{$applyDetail.kbmetal}</td></tr>
			<tr><td>{$LNG.pl_dercrystal}</td><td class="is-num" colspan="2">{$applyDetail.kbcrystal}</td></tr>
		</tbody>
	</table>
</section>
</div>

<section class="ng-ally-card">
	<h2><i class="bi bi-reply" aria-hidden="true"></i>{$LNG.al_reply_to_request}</h2>
	<form action="game.php?page=alliance&amp;mode=admin&amp;action=sendAnswerToApply&amp;id={$applyDetail.applyID}" method="post">
		<textarea name="text" rows="4" class="ng-aa-area" aria-label="{$LNG.al_reply_to_request}"></textarea>
		<div class="ng-aa-save">
			<a class="ng-aa-btn is-ghost" href="game.php?page=alliance&amp;mode=admin&amp;action=mangeApply">{$LNG.al_back}</a>
			<button type="submit" name="answer" value="no" class="ng-aa-btn is-danger"><i class="bi bi-x-lg" aria-hidden="true"></i>{$LNG.al_decline_request}</button>
			<button type="submit" name="answer" value="yes" class="ng-aa-btn is-ok"><i class="bi bi-check-lg" aria-hidden="true"></i>{$LNG.al_acept_request}</button>
		</div>
	</form>
</section>
</div>
{/block}
