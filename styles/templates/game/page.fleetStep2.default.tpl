{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}
<form action="game.php?page=fleetStep3" method="post" class="ng-aa ng-fl">
<input type="hidden" name="token" value="{$token}">

	<nav class="ng-fl-steps" aria-label="{$LNG.fl_send_fleet}">
		<span><b>1</b>{$LNG.lm_fleet}</span>
		<span><b>2</b>{$LNG.fl_destiny}</span>
		<span class="is-active" aria-current="step"><b>3</b>{$LNG.fl_mission}</span>
	</nav>

	<div class="ng-fl-route">
		<span><i class="bi bi-geo-alt" aria-hidden="true"></i>{$fl_from_coords}</span>
		<i class="bi bi-arrow-right" aria-hidden="true"></i>
		<span class="is-target"><i class="bi bi-bullseye" aria-hidden="true"></i>{$fl_to_coords} · {$LNG["type_planet_{$fl_to_type}"]}</span>
	</div>

	<div class="ng-aa-cols">
	<section class="ng-ally-card">
		<h2><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.fl_mission}</h2>
		<div class="ng-fl-missions" role="radiogroup" aria-label="{$LNG.fl_mission}">
			{foreach $mission_selector as $mission_id}
			<label>
				<input id="radio_{$mission_id}" type="radio" name="mission" value="{$mission_id}"{if $mission == $mission_id || $mission_id@total == 1} checked{/if}>
				<span><i class="bi {$mission_icons[$mission_id]|default:'bi-send'}" aria-hidden="true"></i>{$LNG["type_mission_{$mission_id}"]}</span>
				{if $mission_id == 17}<small>{$LNG.fl_transfer_alert_message}</small>{/if}
				{if $mission_id == 15}<small>{$LNG.fl_expedition_alert_message}</small>{/if}
				{if $mission_id == 11}<small>{$fl_dm_alert_message}</small>{/if}
			</label>
			{/foreach}
		</div>
		{if $stay_selector}
		<div class="ng-aa-grid" style="margin-top:12px">
			<label class="is-wide"><span>{$LNG.fl_hold_time} ({$LNG.fl_hours})</span>{html_options name=staytime options=$stay_selector}</label>
		</div>
		{/if}
	</section>

	<section class="ng-ally-card">
		<h2><i class="bi bi-box-seam" aria-hidden="true"></i>{$LNG.fl_resources}</h2>
		<div class="ng-fl-res">
			<div class="ng-fl-resrow">
				<img src="{$dpath}img/res/metal.webp" alt="" width="34" height="34">
				<span>{$LNG.tech.901}</span>
				<input id="metal_to_transport" name="metal" type="text" inputmode="numeric" placeholder="0" oninput="calculateTransportCapacity();" aria-label="{$LNG.tech.901}">
				<button type="button" onclick="minResource('metal');" title="0" aria-label="0 {$LNG.tech.901}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
				<button type="button" onclick="maxResource('metal');">{$LNG.fl_max}</button>
			</div>
			<div class="ng-fl-resrow">
				<img src="{$dpath}img/res/crystal.webp" alt="" width="34" height="34">
				<span>{$LNG.tech.902}</span>
				<input id="crystal_to_transport" name="crystal" type="text" inputmode="numeric" placeholder="0" oninput="calculateTransportCapacity();" aria-label="{$LNG.tech.902}">
				<button type="button" onclick="minResource('crystal');" title="0" aria-label="0 {$LNG.tech.902}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
				<button type="button" onclick="maxResource('crystal');">{$LNG.fl_max}</button>
			</div>
			<div class="ng-fl-resrow">
				<img src="{$dpath}img/res/deuterium.webp" alt="" width="34" height="34">
				<span>{$LNG.tech.903}</span>
				<input id="deuterium_to_transport" name="deuterium" type="text" inputmode="numeric" placeholder="0" oninput="calculateTransportCapacity();" aria-label="{$LNG.tech.903}">
				<button type="button" onclick="minResource('deuterium');" title="0" aria-label="0 {$LNG.tech.903}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
				<button type="button" onclick="maxResource('deuterium');">{$LNG.fl_max}</button>
			</div>
		</div>
		<div class="ng-fl-kpis is-two">
			<div><span>{$LNG.fl_resources_left}</span><b><input id="remainingresources" readonly tabindex="-1" aria-label="{$LNG.fl_resources_left}"></b></div>
			<div><span>{$LNG.fl_fuel_consumption}</span><b id="consumption" class="consumption">{$consumption}</b></div>
		</div>
		<div class="ng-aa-save">
			<button type="button" class="ng-aa-btn is-ghost" onclick="minResources();"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>{$LNG.al_circular_reset}</button>
			<button type="button" class="ng-aa-btn is-ghost" onclick="maxResources();"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>{$LNG.fl_all_resources}</button>
		</div>
	</section>
	</div>

	{if $exchange}
	<section class="ng-ally-card">
		<h2><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.fl_exchange}</h2>
		<div class="ng-aa-grid">
			<label><span>{$LNG.fl_resources}</span><select name="resEx"><option value="1">{$LNG.tech.901}</option><option value="2">{$LNG.tech.902}</option><option value="3">{$LNG.tech.903}</option></select></label>
			<label><span>{$LNG.fl_exchange_amount}</span><input name="exchange" type="text" inputmode="numeric"></label>
			<label><span>{$LNG.fl_visibility}</span><select name="visibility"><option value="2" selected>{$LNG.fl_visibility_no_enemies}</option><option value="1">{$LNG.fl_visibility_alliance}</option><option value="0">{$LNG.fl_visibility_all}</option></select></label>
			<label><span>{$LNG.fl_market_type}</span><select name="markettype"><option value="0" selected>{$LNG.fl_mt_resources}</option><option value="1">{$LNG.fl_mt_fleet}</option></select></label>
		</div>
	</section>
	{/if}

	<div class="ng-aa-save">
		<a class="ng-aa-btn is-ghost" href="game.php?page=fleetTable"><i class="bi bi-x-lg" aria-hidden="true"></i>{$LNG.al_back}</a>
		{if isModuleAvailable($smarty.const.MODULE_SIMULATOR) && (in_array(1, $mission_selector) || in_array(2, $mission_selector) || in_array(9, $mission_selector))}<button type="button" class="ng-sim-btn" data-sim="form" data-sim-at="{$sim_at}" data-sim-ships="{$sim_ships|json_encode|escape:'html'}"><i class="bi bi-controller" aria-hidden="true"></i>{$LNG.sim_run}</button>{/if}
		<button type="submit" class="ng-aa-btn"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.fl_send_fleet}</button>
	</div>
</form>
<script>
data = {$fleet_data|json nofilter};
$(function () { calculateTransportCapacity(); });
</script>
{/block}
