{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}
<form action="game.php?page=fleetStep2" method="post" onsubmit="return CheckTarget()" id="form" class="ng-aa ng-fl">
	<input type="hidden" name="token" value="{$token}">
	<input type="hidden" name="fleet_group" value="0">
	<input type="hidden" name="target_mission" value="{$mission}">

	<nav class="ng-fl-steps" aria-label="{$LNG.fl_send_fleet}">
		<a href="game.php?page=fleetTable"><b>1</b>{$LNG.lm_fleet}</a>
		<span class="is-active" aria-current="step"><b>2</b>{$LNG.fl_destiny}</span>
		<span><b>3</b>{$LNG.fl_mission}</span>
	</nav>

	<section class="ng-ally-card">
		<h2><i class="bi bi-bullseye" aria-hidden="true"></i>{$LNG.fl_send_fleet}</h2>
		<div class="ng-fl-target">
			<label><span>{$LNG.fl_destiny}</span>
				<span class="ng-fl-coords">
					<input type="text" id="galaxy" name="galaxy" maxlength="2" inputmode="numeric" onkeyup="updateVars()" value="{$galaxy}" aria-label="{$LNG.gl_galaxy}">
					<i>:</i>
					<input type="text" id="system" name="system" maxlength="3" inputmode="numeric" onkeyup="updateVars()" value="{$system}" aria-label="{$LNG.gl_solar_system}">
					<i>:</i>
					<input type="text" id="planet" name="planet" maxlength="2" inputmode="numeric" onkeyup="updateVars()" value="{$planet}" aria-label="{$LNG.gl_pos}">
					<select id="type" name="type" onchange="updateVars()" aria-label="{$LNG.fl_destiny}">{html_options options=$type_select selected=$type}</select>
				</span>
			</label>
			<label><span>{$LNG.fl_fleet_speed}</span>
				<select id="speed" name="speed" onchange="updateVars(false)">{html_options options=$speed_select}</select>
			</label>
		</div>
		<div class="ng-fl-kpis">
			<div><span>{$LNG.fl_distance}</span><b id="distance">-</b></div>
			<div><span>{$LNG.fl_flying_time}</span><b id="duration">-</b></div>
			<div><span>{$LNG.fl_flying_arrival}</span><b id="arrival">-</b></div>
			<div><span>{$LNG.fl_flying_return}</span><b id="return">-</b></div>
			<div><span>{$LNG.fl_fuel_consumption}</span><b id="consumption">-</b></div>
			<div><span>{$LNG.fl_max_speed}</span><b id="maxspeed">-</b></div>
			<div><span>{$LNG.fl_cargo_capacity}</span><b id="storage">-</b></div>
		</div>
	</section>

	<section class="ng-ally-card">
		<h2><i class="bi bi-signpost-split" aria-hidden="true"></i>{$LNG.fl_system_places}</h2>
		<div class="ng-fl-chips">
			<a class="ng-fl-chip" href="javascript:setTarget({$galaxy},{$system},16,1);updateVars();"><i class="bi bi-compass" aria-hidden="true"></i>{$LNG.type_mission_15}<em>{$galaxy}:{$system}:16</em></a>
			<a class="ng-fl-chip" href="javascript:setTarget({$galaxy},{$system},17,1);updateVars();"><i class="bi bi-shop" aria-hidden="true"></i>{$LNG.type_mission_16}<em>{$galaxy}:{$system}:17</em></a>
		</div>

		<h3><i class="bi bi-globe2" aria-hidden="true"></i>{$LNG.fl_my_planets}</h3>
		<div class="ng-fl-chips">
			{foreach $colony_list as $c_row}
			<a class="ng-fl-chip" href="javascript:setTarget({$c_row.galaxy},{$c_row.system},{$c_row.planet},{$c_row.type});updateVars();"><i class="bi {if $c_row.type == 3}bi-moon{else}bi-globe{/if}" aria-hidden="true"></i>{$c_row.name}{if $c_row.type == 3} {$LNG.fl_moon_shortcut}{/if}<em>{$c_row.galaxy}:{$c_row.system}:{$c_row.planet}</em></a>
			{foreachelse}
			<span class="ng-aa-muted">{$LNG.fl_no_colony}</span>
			{/foreach}
		</div>

		{if $acs_list}
		<h3><i class="bi bi-people" aria-hidden="true"></i>{$LNG.fl_acs_title}</h3>
		<div class="ng-fl-chips">
			{foreach $acs_list as $ACSRow}
			<a class="ng-fl-chip" href="javascript:setACSTarget({$ACSRow.galaxy},{$ACSRow.system},{$ACSRow.planet},{$ACSRow.planet_type},{$ACSRow.id});"><i class="bi bi-people" aria-hidden="true"></i>{$ACSRow.name}<em>{$ACSRow.galaxy}:{$ACSRow.system}:{$ACSRow.planet}</em></a>
			{/foreach}
		</div>
		{/if}

		{if isModuleAvailable($smarty.const.MODULE_SHORTCUTS)}
		<h3><i class="bi bi-bookmark-star" aria-hidden="true"></i>{$LNG.fl_shortcut}</h3>
		<div class="ng-fl-chips" id="shortcut_list">
			{foreach $shortcut_list as $id => $c_row}
			<span class="ng-fl-chip" id="sc_{$id}">
				<a href="javascript:setTarget({$c_row.galaxy},{$c_row.system},{$c_row.planet},{$c_row.type});updateVars();"><i class="bi bi-bookmark" aria-hidden="true"></i>{$c_row.name}{if $c_row.type == 2} {$LNG.fl_debris_shortcut}{elseif $c_row.type == 3} {$LNG.fl_moon_shortcut}{/if}<em>{$c_row.galaxy}:{$c_row.system}:{$c_row.planet}</em></a>
				<button type="button" onclick="deleteShortCut({$id})" title="{$LNG.al_dlte}" aria-label="{$LNG.al_dlte}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
			</span>
			{foreachelse}
			<span class="ng-aa-muted" id="sc_none">{$LNG.fl_no_shortcuts}</span>
			{/foreach}
		</div>
		<div class="ng-fl-scadd">
			<input id="sc_name" type="text" name="sc_name" placeholder="{$LNG.fl_shortcut_name}" aria-label="{$LNG.fl_shortcut_name}">
			<input id="sc_galaxy" type="text" name="sc_galaxy" maxlength="2" placeholder="G" inputmode="numeric" aria-label="{$LNG.gl_galaxy}">
			<input id="sc_system" type="text" name="sc_system" maxlength="3" placeholder="S" inputmode="numeric" aria-label="{$LNG.gl_solar_system}">
			<input id="sc_planet" type="text" name="sc_planet" maxlength="2" placeholder="P" inputmode="numeric" aria-label="{$LNG.gl_pos}">
			<select id="sc_type" name="sc_type" aria-label="{$LNG.fl_destiny}">{html_options options=$type_select}</select>
			<button type="button" class="ng-aa-btn is-ghost" onclick="AddShortCut();"><i class="bi bi-plus-lg" aria-hidden="true"></i>{$LNG.fl_shortcut_add}</button>
		</div>
		{/if}
	</section>

	<div class="ng-aa-save">
		<a class="ng-aa-btn is-ghost" href="game.php?page=fleetTable"><i class="bi bi-arrow-left" aria-hidden="true"></i>{$LNG.al_back}</a>
		{if isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<button type="button" class="ng-sim-btn" data-sim="form" data-sim-ships="{$sim_ships|json_encode|escape:'html'}"><i class="bi bi-controller" aria-hidden="true"></i>{$LNG.sim_run}</button>{/if}
		<button type="submit" class="ng-aa-btn"><i class="bi bi-arrow-right" aria-hidden="true"></i>{$LNG.fl_continue}</button>
	</div>
</form>
<script>
data = {$fleet_data|json nofilter};
shortCutRows = 0;
fl_no_shortcuts = '{$LNG.fl_no_shortcuts|escape:'javascript'}';
$(function () { updateVars(); });
</script>
{/block}
