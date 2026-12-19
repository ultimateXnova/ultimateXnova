{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}
<form action="game.php?page=fleetStep3" method="post">
<input type="hidden" name="token" value="{$token}">
   	<table class="table table-gow table-sm fs-12">
        <tr>
        	<th colspan="2">[{$galaxy}:{$system}:{$planet}] - {$LNG["type_planet_{$type}"]}</th>
        </tr>
		<tr>
			<td class="text-center">{$LNG.fl_mission}</td>
      		<td class="text-center">{$LNG.fl_resources}</td>
    	</tr>
		<tr>
			<td {if $stay_selector} rowspan="5"{/if}>
				<table class="table table-gow table-sm fs-12">
					{foreach $mission_selector as $mission_id}
						<tr>
							<td>
							<input id="radio_{$mission_id}" type="radio" name="mission" value="{$mission_id}" {if $mission == $mission_id || $mission_id@total == 1}checked="checked"{/if} >
							<label for="radio_{$mission_id}">{$LNG["type_mission_{$mission_id}"]}</label>
							{if $mission_id == 17}
							<div>{$LNG.fl_transfer_alert_message}</div>
							{/if}
							{if $mission_id == 15}
							<div>{$LNG.fl_expedition_alert_message}</div>
							{/if}
							{if $mission_id == 11}
							<div>{$fl_dm_alert_message}</div>
							{/if}
							</td>
						</tr>
					{/foreach}
				</table>
      		</td>
      		<td>
				<table class="table table-gow table-sm fs-12">
              		<tr colspan="5">
						<td colspan="1">{$LNG.tech.901}</td>
        				<td colspan="1">
                  			<button type="button" onclick="maxResource('metal');">{$LNG.fl_max}</button>
                		</td>
						<td colspan="1">
							<button type="button" onclick="minResource('metal');">min</button>
						</td>
        				<td colspan="2">
                  			<input id="metal_to_transport" class="bg-black " name="metal" onchange="calculateTransportCapacity();" type="text">
                		</td>
        			</tr>
              		<tr>
        				<td colspan="1">{$LNG.tech.902}</td>
        				<td colspan="1">
                  		<button type="button" class="" onclick="maxResource('crystal');">{$LNG.fl_max}</button>
                		</td>
						<td colspan="1">
							<button type="button" class="" onclick="minResource('crystal');">min</button>
						</td>
        				<td colspan="2">
                  			<input id="crystal_to_transport" class="bg-black " name="crystal" onchange="calculateTransportCapacity();" type="text">
                		</td>
        			</tr>
              		<tr>
        				<td colspan="1">{$LNG.tech.903}</td>
        				<td colspan="1">
                  			<button type="button" onclick="maxResource('deuterium');">{$LNG.fl_max}</button>
                		</td>
						<td colspan="1">
							<button type="button" onclick="minResource('deuterium');">min</button>
						</td>
        				<td colspan="2">
                  			<input id="deuterium_to_transport" class="form-control bg-black " name="deuterium" onchange="calculateTransportCapacity();" type="text">
                		</td>
        			</tr>
              		<tr>
        				<td colspan="1">{$LNG.fl_resources_left}</td>
        				<td colspan="4">
                  			<input id="remainingresources" class="form-control bg-black " readonly>
                		</td>
        			</tr>
              		<tr>
        				<td colspan="5" class="text-center">
                  			<button type="button" class="" onclick="maxResources();">{$LNG.fl_all_resources}</button>
                		</td>
        			</tr>
              		<tr>
        				<td colspan="5" class="text-center">
                  			<button type="button" class="" onclick="minResources();">reset</button>
                		</td>
        			</tr>
              		<tr>
        				<td colspan="5">{$LNG.fl_fuel_consumption}: <span id="consumption" class="consumption">{$consumption}</span></td>
        			</tr>
				</table>
			</td>
		</tr>
		{if $exchange}
		<tr>
			<th>{$LNG.fl_exchange}</th>
		</tr>
		<tr>
			<td>
				<table class="table table-gow table-sm fs-12">
					<tr class="no-border">
						<td >
							<select name="resEx">
								<option value="1">{$LNG.tech.901}</option>
								<option value="2">{$LNG.tech.902}</option>
								<option value="3">{$LNG.tech.903}</option>
							</select>
						</td>
						<td>
							<input name="exchange" size="10" type="text">
						</td>
					</tr>
					<tr class="no-border">
						<td>
							{$LNG.fl_visibility}
						</td>
						<td>
							<select name="visibility">
								<option value="2" selected>{$LNG.fl_visibility_no_enemies}</option>
								<option value="1">{$LNG.fl_visibility_alliance}</option>
								<option value="0">{$LNG.fl_visibility_all}</option>
							</select>
						</td>
					</tr>
					<tr class="no-border">
						<td>
							{$LNG.fl_market_type}
						</td>
						<td>
							<select name="markettype">
								<option value="0" selected>{$LNG.fl_mt_resources}</option>
								<option value="1">{$LNG.fl_mt_fleet}</option>
							</select>
						</td>
					</tr>
				</table>
			<!--
			Max flight time (0 = unlimited):
			<input name="maxFlightTime" size="10" type="text" value="0"> hours<br/>
			-->
			</td>
		</tr>
		{/if}

		{if $stay_selector}
		<tr>
			<th class="text-center">{$LNG.fl_hold_time}</th>
		</tr>
		<tr>
			<td>
			{html_options name=staytime options=$stay_selector} {$LNG.fl_hours}
			</td>
		</tr>
		{/if}
        <tr>
			<td class="text-center" colspan="2">
				<input class="button-upgrade" value="{$LNG.fl_continue}" type="submit" />
			</td>
        </tr>
    </table>
</form>
<script type="text/javascript">
data	= {$fleet_data|json};
</script>
{/block}
