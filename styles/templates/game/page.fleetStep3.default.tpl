{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}
<div class="ng-aa ng-fl">
	<section class="ng-ally-card ng-fl-done">
		<h2><i class="bi bi-check2-circle" aria-hidden="true"></i>{$LNG.fl_fleet_sended}</h2>
		<div class="ng-fl-route">
			<span><i class="bi bi-geo-alt" aria-hidden="true"></i>{$from}</span>
			<i class="bi bi-arrow-right" aria-hidden="true"></i>
			<span class="is-target"><i class="bi bi-crosshair" aria-hidden="true"></i>{$destination}</span>
			<span class="ng-aa-chip">{$LNG["type_mission_{$target_mission}"]}</span>
		</div>
		<div class="ng-fl-kpis">
			<div><span>{$LNG.fl_arrival_time}</span><b>{$fleet_start_time}</b></div>
			<div><span>{$LNG.fl_return_time}</span><b>{$fleet_end_time}</b></div>
			<div><span>{$LNG.fl_distance}</span><b>{$distance|number}</b></div>
			<div><span>{$LNG.fl_fleet_speed}</span><b>{$max_fleet_speed|number}</b></div>
			<div><span>{$LNG.fl_fuel_consumption}</span><b>{$consumption|number}</b></div>
		</div>
		<h3><i class="bi bi-rocket" aria-hidden="true"></i>{$LNG.fl_fleet}</h3>
		<div class="ng-fl-chips">
			{foreach $fleet_list as $ShipID => $ShipCount}
			<span class="ng-fl-chip is-static"><img src="{$dpath}{$ShipID|ngimg}" alt="" width="22" height="22">{$LNG.tech.{$ShipID}}<em>{$ShipCount|number}</em></span>
			{/foreach}
		</div>
		<div class="ng-aa-save">
			<a class="ng-aa-btn is-ghost" href="game.php?page=command"><i class="bi bi-broadcast" aria-hidden="true"></i>{$LNG.cc_title}</a>
			<a class="ng-aa-btn" href="game.php?page=fleetTable"><i class="bi bi-plus-lg" aria-hidden="true"></i>{$LNG.lm_fleet}</a>
		</div>
	</section>
</div>
{/block}
