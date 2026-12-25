{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}

	<div class="ng-fl">
	<div class="ng-fl-stats">
		<div class="ng-fl-stat">
			<i class="bi bi-rocket-takeoff" aria-hidden="true"></i>
			<div><small>{$LNG.fl_fleets}</small><b>{$active_fleet_slots} / {$max_fleet_slots}</b>
			<span class="ng-fl-bar"><span style="width:{if $max_fleet_slots > 0}{min(100, $active_fleet_slots * 100 / $max_fleet_slots)}{else}0{/if}%"></span></span></div>
		</div>
		<div class="ng-fl-stat">
			<i class="bi bi-compass" aria-hidden="true"></i>
			<div><small>{$LNG.fl_expeditions}</small><b>{$active_expedition} / {$max_expedition}</b>
			<span class="ng-fl-bar"><span style="width:{if $max_expedition > 0}{min(100, $active_expedition * 100 / $max_expedition)}{else}0{/if}%"></span></span></div>
		</div>
		{if !empty($target_mission)}<div class="ng-fl-stat">
			<i class="bi bi-bullseye" aria-hidden="true"></i>
			<div><small>{$LNG.fl_target}</small><b>[{$target_galaxy}:{$target_system}:{$target_planet}]</b></div>
		</div>{/if}
	</div>
	{if !empty($fleet_groups)}
	<div class="ng-fl-moving">
		<h3><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.fc_moving} <span class="ng-fc-count">{$fleet_groups|@count}</span></h3>
		{include file="fleet.events.tpl" recall=true}
	</div>
	{/if}
	{if $max_fleet_slots == $active_fleet_slots}<div class="ng-fl-note"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$LNG.fl_no_more_slots}</div>{/if}

	{if  isModuleAvailable($smarty.const.MODULE_AUTOEXPEDITION) && empty($target_mission)}
		<form action="?page=AutoExpedition" method="post" class="ng-fl-auto">
			<h3><i class="bi bi-compass" aria-hidden="true"></i> {$LNG.ae_autoexp}</h3>
			<label><small>{$LNG.gl_galaxy}</small><input name="expedition_galaxy" value="{$galaxy}" inputmode="numeric"></label>
			<label><small>{$LNG.gl_solar_system}</small><input name="expedition_system" value="{$system}" inputmode="numeric"></label>
			<label><small>{$LNG.gl_pos|default:'Pos'}</small><input name="expedition_planet" value="16" inputmode="numeric"></label>
			<label><small>{$LNG.fl_hold_time} ({$LNG.fl_hours})</small><select name="staytime">{foreach $stay_selector as $cKey => $cSelector}<option value="{$cKey}">{$cSelector}</option>{/foreach}</select></label>
			{if $recaptcha_active}<div class="g-recaptcha" data-theme="dark" data-sitekey="{$recaptcha_public_key}"></div>{/if}
			<button class="button-upgrade" type="submit">{$LNG.ae_send}</button>
		</form>
	{/if}


	{if !empty($acs_data)}
		{include file="shared.fleetTable.acsTable.tpl"}
	{/if}
	<form action="?page=fleetStep1" method="post" class="ng-fl-pick">
		<input type="hidden" name="galaxy" value="{$target_galaxy}">
		<input type="hidden" name="system" value="{$target_system}">
		<input type="hidden" name="planet" value="{$target_planet}">
		<input type="hidden" name="type" value="{$target_type}">
		<input type="hidden" name="target_mission" value="{$target_mission}">
		<div class="ng-fl-head">
			<h2><i class="bi bi-ui-checks-grid" aria-hidden="true"></i> {$LNG.fl_new_mission_title}</h2>
			{if count($fleets_on_planet) > 0}<div class="ng-fl-all">
				<button type="button" onclick="maxShips();"><i class="bi bi-check2-all" aria-hidden="true"></i> {$LNG.fl_select_all_ships}</button>
				<button type="button" onclick="noShips();"><i class="bi bi-x-lg" aria-hidden="true"></i> {$LNG.fl_remove_all_ships}</button>
			</div>{/if}
		</div>
		{if count($fleets_on_planet) == 0}
			<div class="ng-fl-empty"><i class="bi bi-rocket" aria-hidden="true"></i><span>{$LNG.fl_no_ships}</span></div>
		{else}
		<div class="ng-fl-grid">
			{foreach $fleets_on_planet as $FleetRow}
			<div class="ng-fl-ship{if $FleetRow.speed == 0} is-static{/if}">
				<img src="{$dpath}{$FleetRow.id|ngimg}" onerror="this.onerror=null;this.src='{$dpath}{$FleetRow.id|ngimg}'" alt="">
				<div class="ng-fl-ship-info">
					<b>{$LNG.tech.{$FleetRow.id}}</b>
					<span><span id="ship{$FleetRow.id}_value">{$FleetRow.count}</span> {$LNG.fl_ship_available}</span>
					{if $FleetRow.speed != 0}<small><i class="bi bi-speedometer2" aria-hidden="true"></i> {$FleetRow.speed}</small>{/if}
				</div>
				{if $FleetRow.speed != 0}
				<div class="ng-fl-ship-in">
					<button type="button" onclick="minShip('ship{$FleetRow.id}');" title="{$LNG.fl_min}">0</button>
					<input name="ship{$FleetRow.id}" id="ship{$FleetRow.id}_input" value="0" inputmode="numeric" aria-label="{$LNG.tech.{$FleetRow.id}}">
					<button type="button" onclick="maxShip('ship{$FleetRow.id}');">{$LNG.fl_max}</button>
				</div>
				{/if}
			</div>
			{/foreach}
		</div>
		{/if}
		{if $max_fleet_slots != $active_fleet_slots && count($fleets_on_planet) > 0}
		<div class="ng-fl-go">{if in_array($target_mission, [1, 2, 9]) && isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<button class="ng-sim-btn" type="button" data-sim="form"><i class="bi bi-controller" aria-hidden="true"></i>{$LNG.sim_run}</button>{/if}<button class="button-upgrade" type="submit">{$LNG.fl_continue} <i class="bi bi-arrow-right" aria-hidden="true"></i></button></div>
		{/if}
	</form>

	<div class="ng-fl-bonus">
		<div class="ng-fl-bgroup">
			<h3><i class="bi bi-shield-shaded" aria-hidden="true"></i> {$LNG.fl_combat}</h3>
			<div><span>{$LNG.fl_bonus_attack}</span><b>+{$bonus_attack} %</b></div>
			<div><span>{$LNG.fl_bonus_defensive}</span><b>+{$bonus_defensive} %</b></div>
			<div><span>{$LNG.fl_bonus_shield}</span><b>+{$bonus_shield} %</b></div>
		</div>
		<div class="ng-fl-bgroup">
			<h3><i class="bi bi-fire" aria-hidden="true"></i> {$LNG.fl_engines}</h3>
			<div><span>{$LNG.tech.115}</span><b>+{$bonus_combustion} %</b></div>
			<div><span>{$LNG.tech.117}</span><b>+{$bonus_impulse} %</b></div>
			<div><span>{$LNG.tech.118}</span><b>+{$bonus_hyperspace} %</b></div>
		</div>
	</div>
	</div>

	{block name="script" append}
		<script src="scripts/game/fleetTable.js?v={$REV}"></script>
		{if $recaptcha_active}<script src="https://www.google.com/recaptcha/api.js?hl={$lang}"></script>{/if}
	{/block}

{/block}