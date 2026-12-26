{block name="title" prepend}{$LNG.lm_empire}{/block}
{block name="content"}
<div class="ng-emp">
	<header class="ng-emp-head">
		<h2><i class="bi bi-bank2" aria-hidden="true"></i>{$LNG.lv_imperium_title}</h2>
		{if !empty($myPoints)}<span class="ng-emp-rank"><small>{$LNG.emp_rank}</small><b>#{$myPoints.total_rank|number}</b>{if $myPoints.total_old_rank && $myPoints.total_old_rank != $myPoints.total_rank}{if $myPoints.total_old_rank > $myPoints.total_rank}<em class="is-up"><i class="bi bi-caret-up-fill"></i>{$myPoints.total_old_rank - $myPoints.total_rank}</em>{else}<em class="is-down"><i class="bi bi-caret-down-fill"></i>{$myPoints.total_rank - $myPoints.total_old_rank}</em>{/if}{/if}</span>{/if}
	</header>

	{* key figures *}
	<div class="ng-emp-kpis">
		<div class="ng-emp-kpi"><i class="bi bi-trophy"></i><span><small>{$LNG.st_points}</small><b>{($myPoints.total_points|default:0)|number}</b></span></div>
		<div class="ng-emp-kpi"><i class="bi bi-globe2"></i><span><small>{$LNG.emp_planets}</small><b>{$empireSum.planets}{if $empireSum.moons} <em>+ {$empireSum.moons} {if $empireSum.moons == 1}{$LNG.fcm_moon}{else}{$LNG.emp_moons}{/if}</em>{/if}</b></span></div>
		<div class="ng-emp-kpi"><i class="bi bi-grid-3x3"></i><span><small>{$LNG.lv_fields}</small><b>{$empireSum.fields} <em>/ {$empireSum.fieldsMax}</em></b></span></div>
		<div class="ng-emp-kpi"><i class="bi bi-rocket"></i><span><small>{$LNG.lv_ships}</small><b>{$empireSum.fleet|number}</b></span></div>
		<div class="ng-emp-kpi"><i class="bi bi-shield"></i><span><small>{$LNG.lv_defenses}</small><b>{$empireSum.defense|number}</b></span></div>
	</div>

	<div class="ng-emp-grid">
		{* production *}
		<section class="ng-emp-card">
			<h3><i class="bi bi-graph-up-arrow"></i>{$LNG.emp_production}</h3>
			{foreach $prodIds as $rid}
			<div class="ng-emp-prod">
				<img src="{$dpath}img/res/{$resIco.$rid}.webp" alt="">
				<span class="ng-emp-prod-name">{$LNG.tech.$rid}<small>{$empireSum.res.$rid|number}</small></span>
				<span class="ng-emp-prod-v"><b>{$empireSum.perHour.$rid|number}</b><small>{$LNG.per_hour}</small></span>
				<span class="ng-emp-prod-v"><b>{($empireSum.perHour.$rid * 24)|number}</b><small>/ {$LNG.emp_day}</small></span>
			</div>
			{/foreach}
		</section>

		{* points split *}
		<section class="ng-emp-card">
			<h3><i class="bi bi-pie-chart"></i>{$LNG.st_points}</h3>
			{$tp = max(1, $myPoints.total_points|default:0)}
			{foreach $splitIcons as $k => $ico}
			{$v = $myPoints["{$k}_points"]|default:0}
			<div class="ng-emp-split">
				<span class="ng-emp-split-l"><i class="bi bi-{$ico}"></i>{if $k == 'build'}{$LNG.st_buildings}{elseif $k == 'tech'}{$LNG.lv_technology}{elseif $k == 'fleet'}{$LNG.st_fleets}{else}{$LNG.st_defenses}{/if}</span>
				<span class="ng-emp-bar"><span style="width:{min(100, $v * 100 / $tp)}%"></span></span>
				<b>{$v|number}</b>
				<small>#{$myPoints["{$k}_rank"]|default:'-'}</small>
			</div>
			{/foreach}
		</section>
	</div>

	{* alliance comparison *}
	{if !empty($allyMembers)}
	<section class="ng-emp-card ng-emp-ally">
		<h3><i class="bi bi-people"></i>{$LNG.emp_ally}<span class="ng-emp-ally-me">{$LNG.emp_place}: <b>{$allyRank.total} / {$allyMembers|@count}</b></span></h3>
		<div class="ng-emp-ally-wrap">
		<table>
			<thead><tr><th>#</th><th>{$LNG.lv_name}</th><th>{$LNG.st_points}</th><th>{$LNG.st_buildings}</th><th>{$LNG.lv_technology}</th><th>{$LNG.st_fleets}</th><th>{$LNG.st_defenses}</th></tr></thead>
			<tbody>
			{foreach $allyMembers as $m}
				<tr{if $m.id == $myId} class="is-me"{/if}>
					<td>{$m@iteration}</td>
					<td class="ng-emp-ally-name">{$m.username}</td>
					{foreach $pointKinds as $k}
					<td><span class="ng-emp-cell"><b>{$m["{$k}_points"]|number}</b><span class="ng-emp-bar"><span style="width:{min(100, $m["{$k}_points"] * 100 / $allyMax.$k)}%"></span></span></span></td>
					{/foreach}
				</tr>
			{/foreach}
			</tbody>
			<tfoot><tr><td colspan="2">{$LNG.emp_place}</td>{foreach $pointKinds as $k}<td><b>{$allyRank.$k}.</b></td>{/foreach}</tr></tfoot>
		</table>
		</div>
	</section>
	{/if}

	{* planets *}
	<section class="ng-emp-planets">
		{foreach $planet_list.name as $pid => $pname}
		<a class="ng-emp-planet" href="game.php?page=overview&amp;cp={$pid}">
			<img src="{$dpath}planeten/s/{$planet_list.image.$pid}.webp" alt="">
			<span class="ng-emp-planet-t"><b>{$pname}</b><small>{$planet_list.coords.$pid.galaxy}:{$planet_list.coords.$pid.system}:{$planet_list.coords.$pid.planet}</small></span>
			<span class="ng-emp-planet-f"><span class="ng-emp-bar"><span style="width:{if $planet_list.field.$pid.max > 0}{min(100, $planet_list.field.$pid.current * 100 / $planet_list.field.$pid.max)}{else}0{/if}%"></span></span><small>{$planet_list.field.$pid.current} / {$planet_list.field.$pid.max}</small></span>
			<span class="ng-emp-planet-r">
				{foreach $prodIds as $rid}<span><img src="{$dpath}img/res/{$resIco.$rid}.webp" alt="">{$planet_list.resource.$rid.$pid|number}<em>+{$planet_list.resourcePerHour.$rid.$pid|number}</em></span>{/foreach}
				<span><img src="{$dpath}img/res/energy.webp" alt="">{$planet_list.resource.911.$pid|number}</span>
			</span>
		</a>
		{/foreach}
	</section>

	{* detail matrix *}
	<section class="ng-emp-card ng-emp-detail">
		<div class="ng-btabs ng-emp-tabs" role="tablist">
			<button type="button" role="tab" class="ng-btab is-active" data-t="build" onclick="ngEmpTab(this)"><i class="bi bi-building" aria-hidden="true"></i>{$LNG.lv_buildings}</button>
			<button type="button" role="tab" class="ng-btab" data-t="tech" onclick="ngEmpTab(this)"><i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.lv_technology}</button>
			<button type="button" role="tab" class="ng-btab" data-t="fleet" onclick="ngEmpTab(this)"><i class="bi bi-rocket" aria-hidden="true"></i>{$LNG.lv_ships}</button>
			<button type="button" role="tab" class="ng-btab" data-t="defense" onclick="ngEmpTab(this)"><i class="bi bi-shield" aria-hidden="true"></i>{$LNG.lv_defenses}</button>
			<label class="ng-emp-only"><input type="checkbox" checked onchange="document.querySelector('.ng-emp-detail').classList.toggle('show-zero', !this.checked)">{$LNG.emp_only_owned}</label>
		</div>
		<div class="ng-emp-matrix-wrap">
		<table class="ng-emp-matrix">
			<thead><tr><th></th><th>&Sigma;</th>{foreach $planet_list.name as $pid => $pname}<th title="{$pname}"><img src="{$dpath}planeten/s/{$planet_list.image.$pid}.webp" alt=""><span>{$pname}</span></th>{/foreach}</tr></thead>
			{foreach $matrixSects as $sect}
			<tbody data-t="{if $sect == 'missiles'}defense{else}{$sect}{/if}"{if $sect != 'build'} hidden{/if}>
			{foreach $planet_list.$sect as $elementID => $row}
				{$total = array_sum($row)}
				<tr{if $total == 0} class="is-zero"{/if}>
					<td class="ng-emp-el" onclick="return Dialog.info({$elementID})"><img src="{$dpath}{$elementID|ngimg}" alt="" loading="lazy">{$LNG.tech.$elementID}</td>
					<td class="ng-emp-sum">{$total|number}</td>
					{foreach $row as $pid => $v}<td{if $v == 0} class="is-0"{/if}>{$v|number}</td>{/foreach}
				</tr>
			{/foreach}
			</tbody>
			{/foreach}
			<tbody data-t="tech" hidden>
			{foreach $planet_list.tech as $elementID => $lvl}
				<tr{if $lvl == 0} class="is-zero"{/if}>
					<td class="ng-emp-el" onclick="return Dialog.info({$elementID})"><img src="{$dpath}{$elementID|ngimg}" alt="" loading="lazy">{$LNG.tech.$elementID}</td>
					<td class="ng-emp-sum">{$lvl}</td>
					<td colspan="{$planet_list.name|@count}"></td>
				</tr>
			{/foreach}
			</tbody>
		</table>
		</div>
	</section>
</div>
<script>
function ngEmpTab(b) {
	document.querySelectorAll('.ng-emp-tabs .ng-btab').forEach(function (x) { x.classList.toggle('is-active', x === b); });
	document.querySelectorAll('.ng-emp-matrix tbody').forEach(function (t) { t.hidden = t.dataset.t !== b.dataset.t; });
}
</script>
{/block}
