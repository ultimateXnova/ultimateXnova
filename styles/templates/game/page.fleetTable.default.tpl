{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}

	<table class="table table-gow table-sm fs-12">
		<thead>
			<tr>
				<th colspan="9">
					<div style="text-align:left;float:left;">{$LNG.fl_fleets}: ({$active_fleet_slots} /
						{$max_fleet_slots})</div>
					<div style="text-align:right;float:right;">{$LNG.fl_expeditions}:
						({$active_expedition} / {$max_expedition}) </div>
				</th>
			</tr>
		</thead>
		<tbody>
			{if $max_fleet_slots == $active_fleet_slots}
				<tr>
					<td colspan="9">{$LNG.fl_no_more_slots}</td>
				</tr>
			{/if}
		</tbody>
	</table>

	{if  isModuleAvailable($smarty.const.MODULE_AUTOEXPEDITION) && empty($target_mission)}
		<form action="?page=AutoExpedition" method="post">
			<table class="table table-gow table-sm fs-12">
				<thead>
					<th colspan="2">{$LNG.ae_autoexp}</th>
				</thead>
				<tbody>
					<tr>
						<td class="text-center" style="display:flex;justify-content:center;align-items:center;">
							<i class="galaxy_icon">
								<span class="tooltip tooltip_top">{$LNG.gl_galaxy}</span>
							</i>
							<input class="galaxy_input" name="expedition_galaxy" value="{$galaxy}">
							<i class="system_icon">
								<span class="tooltip tooltip_top">{$LNG.gl_solar_system}</span>
							</i>
							<input class="galaxy_input" name="expedition_system" value="{$system}">
							<input class="galaxy_input" name="expedition_planet" value="16">
						</td>
						<td class="text-center">
							<span>{$LNG.fl_hold_time}&nbsp;({$LNG.fl_hours})</span>
							<select name="">
								{foreach $stay_selector as $cKey => $cSelector}
									<option value="{$cKey}">{$cSelector}</option>
								{/foreach}
							</select>
						</td>
					</tr>
					<tr>
						{if $recaptcha_active}
							<td>
								<div class="g-recaptcha" data-theme="dark"
									data-sitekey="{$recaptcha_public_key}">
								</div>
							</td>
						{else}
							<td></td>
						{/if}
						<td class="text-center">
							<button class="button-upgrade"
								type="submit">{$LNG.ae_send}</button>
						</td>
					</tr>
				</tbody>
			</table>
		</form>
	{/if}


	{if !empty($acs_data)}
		{include file="shared.fleetTable.acsTable.tpl"}
	{/if}
	<form action="?page=fleetStep1" method="post">
		<input type="hidden" name="galaxy" value="{$target_galaxy}">
		<input type="hidden" name="system" value="{$target_system}">
		<input type="hidden" name="planet" value="{$target_planet}">
		<input type="hidden" name="type" value="{$target_type}">
		<input type="hidden" name="target_mission" value="{$target_mission}">
		<table class="table table-gow table-sm fs-12">
			<thead>
				<tr>
					<th class="text-center  border border-secondary" colspan="5">{$LNG.fl_new_mission_title}</th>
				</tr>
			</thead>
			<tbody>
				<tr style="height:20px;">
					<td>{$LNG.fl_ship_type}</td>
					<td>{$LNG.fl_ship_available}</td>
					<td>-</td>
					<td>-</td>
				</tr>
				{foreach $fleets_on_planet as $FleetRow}
					<tr style="height:20px;">
						<td>
							{if $FleetRow.speed != 0}
								<a class="hover-underline hover-pointer" data-bs-toggle="tooltip" data-bs-placement="left"
									data-bs-html="true" title='
				 <table class="table-tooltip">
					 <thead>
						 <tr>
							 <td>{$LNG.fl_speed_title}</td>
						 </tr>
					 </thead>
					 <tbody>
						 <tr>
							 <td>{$FleetRow.speed}</td>
						 </tr>
					 </tbody>
				 </table>'>{$LNG.tech.{$FleetRow.id}}</a>
							{else}
								{$LNG.tech.{$FleetRow.id}}
							{/if}
						</td>
						<td id="ship{$FleetRow.id}_value">{$FleetRow.count}</td>
						{if $FleetRow.speed != 0}
							<td>
								<button type="button" class="text-yellow"
									onclick="maxShip('ship{$FleetRow.id}');">{$LNG.fl_max}</button>
							</td>
							<td>
								<button type="button" class="text-yellow"
									onclick="minShip('ship{$FleetRow.id}');">{$LNG.fl_min}</button>
							</td>
							<td>
								<input class=""
									name="ship{$FleetRow.id}" id="ship{$FleetRow.id}_input" size="10" value="0">
							</td>
						{else}

						{/if}
					</tr>
				{/foreach}
				<tr style="height:20px;">
					{if count($fleets_on_planet) == 0}
						<td colspan="4">{$LNG.fl_no_ships}</td>
					{else}
						<td colspan="2">
							<button type="button" class="btn btn-dark py-0 px-1 border border-secondary fs-12 text-yellow"
								onclick="noShips();">{$LNG.fl_remove_all_ships}</a>
						</td>
						<td colspan="3">
							<button type="button" class="text-yellow"
								onclick="maxShips();">{$LNG.fl_select_all_ships}</a>
						</td>
					{/if}
				</tr>
				{if $max_fleet_slots != $active_fleet_slots}
					<tr style="height:20px;">
						<td class="text-center" colspan="5">
							<input class="button-upgrade" type="submit" value="{$LNG.fl_continue}">
						</td>
					{/if}
			</tbody>
		</table>
	</form>
	<table class="table table-gow table-sm fs-12">
		<thead>
			<tr>
				<th colspan="3">{$LNG.fl_bonus}</th>
			</tr>
			<tr>
				<th style="width:33%;">{$LNG.fl_bonus_attack}</th>
				<th style="width:33%;">{$LNG.fl_bonus_defensive}</th>
				<th style="width:33%;">{$LNG.fl_bonus_shield}</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td class="text-center">+{$bonus_attack} %</td>
				<td class="text-center">+{$bonus_defensive} %</td>
				<td class="text-center">+{$bonus_shield} %</td>
			</tr>
			<tr>
				<th>{$LNG.tech.115}</th>
				<th>{$LNG.tech.117}</th>
				<th>{$LNG.tech.118}</th>
			</tr>
			<tr>
				<td class="text-center">+{$bonus_combustion} %</td>
				<td class="text-center">+{$bonus_impulse} %</td>
				<td class="text-center">+{$bonus_hyperspace} %</td>
			</tr>
		</tbody>
	</table>

	{block name="script" append}
		<script src="scripts/game/fleetTable.js"></script>
		<script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl={$lang}"></script>
	{/block}

{/block}