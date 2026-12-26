{block name="title" prepend}{$LNG.lm_galaxy}{/block}
{block name="content"}

<script type="text/javascript">
	function closePopovers(){
			$('.popover').not(this).popover('hide');
	}
	function closePopover(){
		$('.popover').removeClass('show');
	}
</script>

	<form action="?page=galaxy" method="post" id="galaxy_form">
	<input type="hidden" id="auto" value="dr">
	<div class="ng-gx-nav">
		<div class="ng-gx-step">
			<span class="ng-gx-label">{$LNG.gl_galaxy}</span>
			<button class="ng-gx-arrow" type="button" name="galaxyLeft" onclick="galaxy_submit('galaxyLeft')" aria-label="{$LNG.gl_galaxy} -1"><i class="bi bi-chevron-left"></i></button>
			<input class="ng-gx-input" type="text" name="galaxy" value="{$galaxy}" size="3" maxlength="3" tabindex="1" inputmode="numeric" aria-label="{$LNG.gl_galaxy}">
			<button class="ng-gx-arrow" type="button" name="galaxyRight" onclick="galaxy_submit('galaxyRight')" aria-label="{$LNG.gl_galaxy} +1"><i class="bi bi-chevron-right"></i></button>
		</div>
		<div class="ng-gx-step">
			<span class="ng-gx-label">{$LNG.gl_solar_system}</span>
			<button class="ng-gx-arrow" type="button" name="systemLeft" onclick="galaxy_submit('systemLeft')" aria-label="{$LNG.gl_solar_system} -1"><i class="bi bi-chevron-left"></i></button>
			<input class="ng-gx-input" type="text" name="system" value="{$system}" size="3" maxlength="3" tabindex="2" inputmode="numeric" aria-label="{$LNG.gl_solar_system}">
			<button class="ng-gx-arrow" type="button" name="systemRight" onclick="galaxy_submit('systemRight')" aria-label="{$LNG.gl_solar_system} +1"><i class="bi bi-chevron-right"></i></button>
		</div>
		<button class="btn ng-gx-go" id="galaxySubmit" type="submit"><i class="bi bi-search"></i> {$LNG.gl_show}</button>
		{if isModuleAvailable($smarty.const.MODULE_FIND_DEBRIS)}<button class="btn ng-gx-debris" type="button" onclick="Dialog.modal('game.php?page=findDebris', 760)"><i class="bi bi-recycle"></i> {$LNG.lm_find_debris}</button>{/if}
	</div>
	<div class="ng-gx-hint"><i class="bi bi-keyboard"></i> {$LNG.gl_hint}</div>
	</form>

	<div id="ng-gx-extra">{$galaxy_extra}</div>
	{if isset($premium_views.galaxy_system)}{include file=$premium_views.galaxy_system}{/if}
	{if $action == 'sendMissle'}
    <form action="?page=fleetMissile" method="post">
			<input type="hidden" name="galaxy" value="{$galaxy}">
			<input type="hidden" name="system" value="{$system}">
			<input type="hidden" name="planet" value="{$planet}">
			<input type="hidden" name="type" value="{$type}">
		<section class="ng-ally-card ng-aa" style="margin:8px 0">
			<h2><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.gl_missil_launch} [{$galaxy}:{$system}:{$planet}]</h2>
			<div class="ng-aa-grid">
				<label><span>{$missile_count}</span><input type="text" name="SendMI" maxlength="7" inputmode="numeric" required></label>
				<label class="is-half"><span>{$LNG.gl_objective}</span>{html_options name=Target options=$missile_selector}</label>
			</div>
			<div class="ng-aa-save"><button type="submit" class="ng-aa-btn is-danger"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.gl_missil_launch_action}</button></div>
		</section>
	</form>
    {/if}
	<div id="ng-gx-list" class="ng-gx-list"{if isset($premium_views.galaxy_system)} hidden{/if}>
	<table class="table table-sm table-gow ng-gx-table">
	<tr>
		<th>{$LNG.gl_pos}</th>
		<th>{$LNG.gl_planet}</th>
		<th>{$LNG.gl_name_activity}</th>
		<th>{$LNG.gl_moon}</th>
		<th>{$LNG.gl_debris}</th>
		<th>{$LNG.gl_player_estate}</th>
		<th>{$LNG.gl_alliance}</th>
		<th>{$LNG.gl_actions}</th>
	</tr>
    {for $planet=1 to $max_planets}
	<tr id="gx-row-{$planet}" class="{if !isset($galaxy_rows[$planet]) || $galaxy_rows[$planet] === false}is-empty{elseif $galaxy_rows[$planet].ownPlanet}is-own{else}is-taken{/if}">
    {if !isset($galaxy_rows[$planet])}
		<td class="text-center align-middle">
			{$planet}
		</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td class="text-center align-middle" style="white-space: nowrap;">
			{if $colony_ships > 0 && isset($allowed_col_pos_arr[$planet]) && $allowed_col_pos_arr[$planet] === true}
			<a class='hover-pointer text-decoration-none text-yellow' data-bs-toggle="tooltip"
			data-bs-placement="top"
			title="{$LNG.gl_mission_colonize}" onclick='doit(7,{$galaxy},{$system},{$planet},1);'>
				<i class="bi bi-flag-fill"></i>
			</a>
			{else}
			<span class='text-secondary' data-bs-toggle="tooltip"
			data-bs-placement="top"
			title="{$LNG.gl_mission_colonize_not_possible}">
				<i class="bi bi-flag"></i>
			</span>
			{/if}
		</td>
    {elseif $galaxy_rows[$planet] === false}
		<td class="text-center align-middle">
			{$planet}
		</td>
        <td></td>
        <td style="white-space: nowrap;">{$LNG.gl_planet_destroyed}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    {else}
		<td class="text-center align-middle">
			{$planet}
		</td>
        {$currentPlanet = $galaxy_rows[$planet]}
		<td class="text-center align-middle">
			<a onclick="closePopovers();" class="hover-pointer" data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			title ="
			<table class='table table-gow position-relative fs-11' style='width:220px'>
				<tr>
					<th colspan='2'>
						<span>{$LNG.gl_planet} {$currentPlanet.planet.name} [{$galaxy}:{$system}:{$planet}]</span>
						<button style='height:18px;width:18px;bottom:3px;right:3px;' class='position-absolute p-0 m-0' onclick='closePopover();'>X</button>
					</th>
				</tr>
				{if $user_auth_level == 3}
				<tr>
					<td>{$LNG.gl_admin_user_id}</td>
					<td>{$currentPlanet['user']['id']}</td>
				</tr>
				<tr>
					<td>{$LNG.gl_admin_planet_id}</td>
					<td>{$currentPlanet['planet']['id']}</td>
				</tr>
				{/if}
				<tr>
					<td style='width:80px'><img src='{$dpath}planeten/s/{$currentPlanet.planet.image}.webp' height='75' width='75' alt=''></td>
					<td>
						<div class='d-flex flex-column'>
						{if $currentPlanet.missions.6}
						<a class='hover-underline my-1 hover-pointer' onclick='doit(6,{$galaxy},{$system},{$planet},1);'>{$LNG.type_mission_6}</a>
						{/if}
						{foreach $currentPlanet.user.class as $class}
						{if $class != 'vacation' && $currentPlanet.planet.phalanx}
						<a class='hover-underline my-1 hover-pointer' onclick='OpenPopup(&quot;?page=phalanx&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&quot;, &quot;&quot;, 640, 510);'>
							{$LNG.gl_phalanx}
						</a>
						{/if}
						{foreachelse}
						{if $currentPlanet.planet.phalanx}
						<a class='hover-underline my-1 hover-pointer' onclick='OpenPopup(&quot;?page=phalanx&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&quot;, &quot;&quot;, 640, 510);'>{$LNG.gl_phalanx}</a>
						{/if}
						{/foreach}
						{if $currentPlanet.missions.1}
						<a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&amp;target_mission=1'>
							{$LNG.type_mission_1}
						</a>
						{if isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<a class='hover-underline my-1 hover-pointer' data-sim='{$galaxy}:{$system}:{$planet}:1'>{$LNG.sim_run}</a>{/if}
						{/if}
						{if $currentPlanet.missions.5}
						<a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&amp;target_mission=5'>
							{$LNG.type_mission_5}
						</a>
						{/if}
						{if $currentPlanet.missions.4}
						<a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&amp;target_mission=4'>
							{$LNG.type_mission_4}
						</a>
						{/if}
						{if $currentPlanet.missions.3}
						<a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&amp;target_mission=3'>
							{$LNG.type_mission_3}
						</a>
						{/if}
						<a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1&amp;target_mission=17'>
							{$LNG.type_mission_17}
						</a>
						{if $currentPlanet.missions.10}
						<a class='hover-underline my-1 hover-pointer' href='?page=galaxy&amp;action=sendMissle&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}'>{$LNG["type_mission_10"]}</a>
						{/if}
					</div>
					</td>
				</tr>
			</table>">
				<img class="hover-border-yellow{if !$no3d && isset($premium_views.galaxy_system)} is-3dwait{/if}" src="{$dpath}planeten/s/{$currentPlanet.planet.image}.webp" height="40" width="40" alt="">
			</a>
			<i id="iap_{$planet}" class="bi bi-bullseye text-danger incoming_attack{if $currentPlanet.planet.incoming_fleets == 1} show{/if}"></i>
			<i id="inp_{$planet}" class="bi bi-arrow-right-circle text-info incoming_neutral{if $currentPlanet.planet.incoming_fleets == 2} show{/if}"></i>
		</td>
		<td class="text-center align-middle" style="white-space: nowrap;">{if mb_strlen($currentPlanet.planet.name, 'UTF-8') > 12}<span title="{$currentPlanet.planet.name}">{limitText($currentPlanet.planet.name, 12)}</span>{else}{$currentPlanet.planet.name}{/if} {$currentPlanet.lastActivity}</td>
		<td class="text-center align-middle" style="white-space: nowrap;">
			{if $currentPlanet.moon}
			<a onclick="closePopovers();" class="hover-pointer" data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			 title="<table class='table table-gow table-sm fs-11' style='width:240px'>
				 <tr>
					 <th colspan='2'>{$LNG.gl_moon} {$currentPlanet.moon.name} [{$galaxy}:{$system}:{$planet}]</th>
					 <button style='height:18px;width:18px;bottom:3px;right:3px;' class='position-absolute p-0 m-0 text-white fs-11' onclick='closePopover();'>X</button>
				 </tr>
				 {if $user_auth_level == 3}
 				<tr>
 					<td>{$LNG.gl_admin_user_id}</td>
 					<td>{$currentPlanet['user']['id']}</td>
 				</tr>
 				<tr>
 					<td>{$LNG.gl_admin_planet_id}</td>
 					<td>{$currentPlanet['moon']['id']}</td>
 				</tr>
 				{/if}
				 <tr>
					 <td style='width:80px'>
						 <img src='{$dpath}planeten/s/mond.webp' height='75' width='75' alt=''>
					 </td>
					 <td>
						 <table class='table table-gow table-sm fs-11' style='width:100%'>
							 <tr>
								 <th colspan='2'>{$LNG.gl_features}</th>
							 </tr>
							 <tr>
								 <td>{$LNG.gl_diameter}</td>
								 <td>{$currentPlanet.moon.diameter|number}</td>
							 </tr>
							 <tr>
								 <td>{$LNG.gl_temperature}</td>
								 <td>{$currentPlanet.moon.temp_min}</td>
							 </tr>
							 <tr>
								 <th colspan='2'>{$LNG.gl_actions}</th>
							 </tr>
							 <tr>
								 <td colspan='2'>
									 <div class='d-flex flex-column'>
									 {if $currentPlanet.missions.1}
									 <a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&galaxy={$galaxy}&system={$system}&planet={$planet}&planettype=3&target_mission=1'>
										 {$LNG.type_mission_1}
									 </a>
									 {if isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<a class='hover-underline my-1 hover-pointer' data-sim='{$galaxy}:{$system}:{$planet}:3'>{$LNG.sim_run}</a>{/if}
									 {/if}
									 {if $currentPlanet.missions.3}
									 <a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&galaxy={$galaxy}&system={$system}&planet={$planet}&planettype=3&target_mission=3'>
										 {$LNG.type_mission_3}
									 </a>
									 {/if}
									 {if $currentPlanet.missions.4}
									 <a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&galaxy={$galaxy}&system={$system}&planet={$planet}&planettype=3&target_mission=4'>
										 {$LNG.type_mission_4}
									 </a>
									 {/if}
									 {if $currentPlanet.missions.5}
									 <a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&galaxy={$galaxy}&system={$system}&planet={$planet}&planettype=3&target_mission=5'>
										 {$LNG.type_mission_5}
									 </a>
									 {/if}
									 {if $currentPlanet.missions.6}
									 <a class='hover-underline my-1 hover-pointer' onclick='doit(6,{$galaxy},{$system},{$planet},3);'>
										 {$LNG.type_mission_6}
									 </a>
									 {/if}
									 {if $currentPlanet.missions.9}
									 <a class='hover-underline my-1 hover-pointer' href='?page=fleetTable&galaxy={$galaxy}&system={$system}&planet={$planet}&planettype=3&target_mission=9'>
										 {$LNG.type_mission_9}
									 </a>
										{/if}
									 {if $currentPlanet.missions.10}
									 <a class='hover-underline my-1 hover-pointer' href='?page=galaxy&action=sendMissle&galaxy={$galaxy}&system={$system}&planet={$planet}&type=3'>
										 {$LNG.type_mission_10}
									 </a>
									 {/if}
								 </div>
								</td>
							</tr>
						</table>
					</td>
			</table>">
				<img class="hover-border-yellow" src="{$dpath}planeten/s/mond.webp" height="28" width="28" alt="{$currentPlanet.moon.name}">
			</a>
			{if !empty($currentPlanet.moon.lastActivity)}<span class="last_activity">{$currentPlanet.moon.lastActivity}</span>{/if}
			<i id="iam_{$planet}" class="bi bi-bullseye text-danger incoming_attack{if $currentPlanet.moon.incoming_fleets == 1} show{/if}"></i>
			<i id="inm_{$planet}" class="bi bi-arrow-right-circle text-info incoming_neutral{if $currentPlanet.moon.incoming_fleets == 2} show{/if}"></i>
			{/if}
		</td>
		<td class="text-center align-middle" style="white-space: nowrap;">
        {if $currentPlanet.debris}
			<a onclick="closePopovers();" class="hover-pointer" data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			 title="<table class='table table-gow fs-11' style='width:240px'>
				 <tr>
					 <th colspan='2'>{$LNG.gl_debris_field} [{$galaxy}:{$system}:{$planet}]</th>
					 <button style='height:18px;width:18px;bottom:3px;right:3px;' class='position-absolute p-0 m-0 text-white fs-11' onclick='closePopover();'>X</button>
				 </tr>
				 <tr>
					 <td style='width:80px'><img src='{$dpath}planeten/s/debris.webp' height='75' width='75' alt=''></td>
					 <td>
						 <table style='width:100%'>
							 <tr>
								 <th colspan='2'>{$LNG.gl_resources}:</th>
							 </tr>
							 <tr>
								 <td>{$LNG.tech.901}: </td>
								 <td>{$currentPlanet.debris.metal|number}</td>
							 </tr>
							 <tr>
								 <td>{$LNG.tech.902}: </td>
								 <td>{$currentPlanet.debris.crystal|number}</td>
							 </tr>{if $currentPlanet.missions.8 and $recyclers|number > 0}<tr>
								 <th colspan='2'>{$LNG.gl_actions}</th></tr><tr><td colspan='2'>
									 <a class='hover-underline my-1 hover-pointer' onclick='doit(8,{$galaxy},{$system},{$planet},1);'>{$LNG["type_mission_8"]}</a>
								 </td>
							 </tr>
							 {/if}
						 </table>
					 </td>
				 </tr>
			 </table>">
			<img class="hover-border-yellow" src="{$dpath}planeten/s/debris.webp" height="28" width="28" alt="">
			</a>
			<i id="ind_{$planet}" class="bi bi-arrow-right-circle text-info incoming_neutral{if $currentPlanet.debris.incoming_fleets != 0} show{/if}"></i>
        {/if}
		</td>
		<td class="text-center align-middle">
			<a onclick="closePopovers();" class="hover-underline hover-pointer user-select-none" data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			 title="<table class='table table-gow fs-11 w-100'>
				 <tr>
					 <th colspan='2'>{$currentPlanet.user.playerrank}</th>
				 </tr>
				 {if !$currentPlanet.ownPlanet}
				 	{if $currentPlanet.user.isBuddy}
					 <tr class='text-center py-1'>
						 <td>
							 <a class='hover-underline hover-pointer user-select-none' href='#' onclick='return Dialog.Buddy({$currentPlanet.user.id})'>{$LNG.gl_buddy_request}</a>
						 </td>
					 </tr>
					 {/if}
					 <tr class='text-center py-1'>
						 <td>
							 <a class='hover-underline hover-pointer user-select-none' href='#' onclick='return Dialog.Playercard({$currentPlanet.user.id});'>{$LNG.gl_playercard}</a>
						 </td>
					 </tr>
					{/if}
					 <tr class='text-center py-1'>
						 <td>
							 <a class='hover-underline hover-pointer user-select-none' href='?page=statistics&amp;who=1&amp;start={$currentPlanet.user.rank}'>{$LNG.gl_see_on_stats}</a>
						 </td>
					 </tr>
					 <button style='height:18px;width:18px;bottom:3px;right:3px;' class='position-absolute p-0 m-0 text-white fs-11' onclick='closePopover();'>X</button>
				 </table>">
				<span class="{foreach $currentPlanet.user.class as $class}{if !$class@first} {/if}galaxy-username-{$class}{/foreach} galaxy-username">{limitText($currentPlanet.user.username, 15)}</span>

				{if !empty($currentPlanet.user.class)}
				<span>(</span>{foreach $currentPlanet.user.class as $class}{if !$class@first}&nbsp;{/if}<span class="galaxy-short-{$class} galaxy-short">{if isset($short_status.$class)}{$short_status.$class}{/if}</span>{/foreach}<span>)</span>
				{/if}
			</a>
		</td>
		<td class="text-center align-middle" style="white-space: nowrap;">
			{if $currentPlanet.alliance}
			<a onclick="closePopovers();" class="hover-underline hover-pointer user-select-none" data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			 title="<table class='table table-gow fs-11 w-100 px-0'>
				 <tr>
					 <th>{$LNG.gl_alliance} {$currentPlanet.alliance.name} {$currentPlanet.alliance.member}</th>
				 </tr>
				 <tr class='text-center py-1'>
					 <td>
						 <a class='hover-underline hover-pointer' href='?page=alliance&amp;mode=info&amp;id={$currentPlanet.alliance.id}'>{$LNG.gl_alliance_page}</a>
					 </td>
				 </tr>
				 <tr class='text-center py-1'>
					 <td>
						 <a class='hover-underline hover-pointer' href='?page=statistics&amp;start={$currentPlanet.alliance.rank}&amp;who=2'>{$LNG.gl_see_on_stats}</a>
					 </td>
				 </tr>
				 {if $currentPlanet.alliance.web}
				 <tr  class='text-center py-1'>
					 <td>
						 <a class='hover-underline hover-pointer' href='{$currentPlanet.alliance.web}' target='allyweb'>{$LNG.gl_alliance_web_page}</a>
						</td>
					</tr>
					{/if}
				 </table>">
				<span class="{foreach $currentPlanet.alliance.class as $class}{if !$class@first} {/if}galaxy-alliance-{$class}{/foreach} galaxy-alliance">{limitText($currentPlanet.alliance.tag, 10)}</span>
			</a>
			{else}-{/if}
		</td>
		<td class="text-center align-middle" style="white-space: nowrap;">
			{if $currentPlanet.action}
				{if $currentPlanet.missions.1 && isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<a class='hover-pointer text-decoration-none' data-bs-toggle="tooltip" data-bs-placement="top" title="{$LNG.sim_run}" data-sim="{$galaxy}:{$system}:{$planet}:1"><i class="bi bi-controller ng-ico" aria-hidden="true"></i></a>{/if}
				{if $currentPlanet.action.esp}
				<a class='hover-pointer text-decoration-none' data-bs-toggle="tooltip"
				data-bs-placement="top"
				data-bs-html="true"
				title="{$LNG.gl_spy}" class='hover-underline my-1 hover-pointer' onclick="doit(6,{$galaxy},{$system},{$planet},1)">
					<i class="bi bi-eye ng-ico" aria-hidden="true"></i>
				</a>{/if}
				{if $currentPlanet.action.message}
				<a class='hover-pointer text-decoration-none' data-bs-toggle="tooltip"
				data-bs-placement="top"
				data-bs-html="true"
				title="{$LNG.write_message}" onclick="return Dialog.PM({$currentPlanet.user.id})">
					<i class="bi bi-envelope ng-ico" title="{$LNG.write_message}" aria-hidden="true"></i>
				</a>{/if}
				{if $currentPlanet.action.buddy}
        <a class='hover-pointer text-decoration-none' data-bs-toggle="tooltip"
				data-bs-placement="top"
				data-bs-html="true"
				title="{$LNG.gl_buddy_request}" onclick="return Dialog.Buddy({$currentPlanet.user.id})">
					<i class="bi bi-person-plus ng-ico" title="{$LNG.gl_buddy_request}" aria-hidden="true"></i>
				</a>
				{/if}
				{if $currentPlanet.action.missle}
				<a data-bs-toggle="tooltip"
				data-bs-placement="top"
				data-bs-html="true"
				title="{$LNG.gl_missile_attack}" class='hover-pointer text-decoration-none' href="?page=galaxy&amp;action=sendMissle&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;type=1">
					<i class="bi bi-rocket-takeoff ng-ico" title="{$LNG.gl_missile_attack}" aria-hidden="true"></i>
				</a>
				{/if}

			{/if}
			{if $currentPlanet.planet.phalanx}
			<a data-bs-toggle="tooltip"
			data-bs-placement="top"
			data-bs-html="true"
			title="{$LNG.gl_phalanx}" class='hover-pointer text-decoration-none' onclick="OpenPopup('?page=phalanx&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$planet}&amp;planettype=1','',640,510);return false;">
				<i class="bi bi-broadcast ng-ico" title="{$LNG.gl_phalanx}" aria-hidden="true"></i>
			</a>
			{/if}
		</td>
	{/if}
	</tr>
	{/for}
	<tr class="is-special">
		<td class="text-center align-middle">{$max_planets + 1}</td>
		<td class="text-center align-middle" colspan="7"><a href="?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$max_planets + 1}&amp;planettype=1&amp;target_mission=15">{$LNG.gl_out_space}</a></td>
	</tr>
	<tr class="is-special">
		<td class="text-center align-middle">{$max_planets + 2}</td>
		<td class="text-center align-middle" colspan="7"><a href="?page=fleetTable&amp;galaxy={$galaxy}&amp;system={$system}&amp;planet={$max_planets + 2}&amp;planettype=1&amp;target_mission=16">{$LNG.gl_trade_space}</a></td>
	</tr>

	<tr class="is-foot">
		<td class="text-center align-middle" colspan="6">({$planet_count})</td>
		<td colspan="2">
			<a data-bs-toggle="popover"
			data-bs-placement="right"
			data-bs-html="true"
			 title="<table class='table table-gow fs-11' style='width:240px'><tr><th colspan='2'>{$LNG.gl_legend}</td></tr><tr><td style='width:220px'>{$LNG.gl_strong_player}</td><td><span class='galaxy-short-strong'>{$LNG.gl_short_strong}</span></td></tr><tr><td style='width:220px'>{$LNG.gl_week_player}</td><td><span class='galaxy-short-noob'>{$LNG.gl_short_newbie}</span></td></tr><tr><td style='width:220px'>{$LNG.gl_vacation}</td><td><span class='galaxy-short-vacation'>{$LNG.gl_short_vacation}</span></td></tr><tr><td style='width:220px'>{$LNG.gl_banned}</td><td><span class='galaxy-short-banned'>{$LNG.gl_short_ban}</span></td></tr><tr><td style='width:220px'>{$LNG.gl_inactive_seven}</td><td><span class='galaxy-short-inactive'>{$LNG.gl_short_inactive}</span></td></tr><tr><td style='width:220px'>{$LNG.gl_inactive_twentyeight}</td><td><span class='galaxy-short-longinactive'>{$LNG.gl_short_long_inactive}</span></td></tr></table>">{$LNG.gl_legend}</a>
		</td>
	</tr>
	</table>
	<div class="ng-gx-stats">
		<span><i class="bi bi-send" aria-hidden="true"></i><b><span id="slots">{$max_fleet_count}</span>/{$fleet_max}</b> {$LNG.gl_fleets}</span>
		<span><i class="bi bi-eye" aria-hidden="true"></i><b id="elementID210">{$spy_probes|number}</b> {$LNG.gl_avaible_spyprobes}</span>
		<span><i class="bi bi-recycle" aria-hidden="true"></i><b id="elementID209">{$recyclers|number}</b> {$LNG.gl_avaible_recyclers}</span>
		<span><i class="bi bi-rocket-takeoff" aria-hidden="true"></i><b id="missiles">{$current_mip|number}</b> {$LNG.gl_avaible_missiles}</span>
	</div>
	</div>
	<table id="fleetstatusrow" class="hidden table table-sm table-gow fs-12">
		<thead>
			<tr>
				<th class="text-center" colspan="8">{$LNG.cff_fleet_target}</th>
			</tr>
		</thead>
		<tbody>
		</tbody>
	</table>
	<style>
		.incoming_attack, .incoming_neutral { display: none; }
		.incoming_attack.show, .incoming_neutral.show { display: inline-block; }
		#fleetstatusrow.hidden { display: none; }
	</style>
	<script type="text/javascript">
		status_ok		= '{$LNG.gl_ajax_status_ok}';
		status_fail		= '{$LNG.gl_ajax_status_fail}';
		MaxFleetSetting = {$settings_fleetactions};
	</script>
{/block}
