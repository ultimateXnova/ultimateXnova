{block name="title" prepend}{$LNG.lm_fleet}{/block}
{block name="content"}
<div class="ng-fl ng-fg">
	{if $fl_sent}
	<div class="ng-fg-sent" role="status"><i class="bi bi-check2-circle" aria-hidden="true"></i><span><b>{$LNG.fl_fleet_sended}{if $fl_sent.fleets > 1} ({$fl_sent.fleets}){/if}</b> {$LNG["type_mission_{$fl_sent.mission}"]} [{$fl_sent.at}]</span></div>
	{/if}

	<div class="ng-fl-stats">
		<div class="ng-fl-stat">
			<i class="bi bi-rocket-takeoff" aria-hidden="true"></i>
			<div><small>{$LNG.fl_fleets}</small><b>{$fl_slots[0]} / {$fl_slots[1]}</b>
			<span class="ng-fl-bar"><span style="width:{min(100, $fl_slots[0] * 100 / max(1, $fl_slots[1]))}%"></span></span></div>
		</div>
		<div class="ng-fl-stat">
			<i class="bi bi-compass" aria-hidden="true"></i>
			<div><small>{$LNG.fl_expeditions}</small><b>{$fl_expeditions[0]} / {$fl_expeditions[1]}</b>
			<span class="ng-fl-bar"><span style="width:{min(100, $fl_expeditions[0] * 100 / max(1, $fl_expeditions[1]))}%"></span></span></div>
		</div>
	</div>

	{if $fl_acs}
	<section class="ng-ally-card ng-aa">
		<h2><i class="bi bi-people" aria-hidden="true"></i>{$LNG.fl_sac_of_fleet}</h2>
		<form action="game.php?page=fleetTable&amp;mode=acs" method="post" class="ng-aa-grid">
			<input type="hidden" name="fleetID" value="{$fl_acs.fleet}">
			<label><span>{$LNG.fl_modify_sac_name}</span><input name="acsName" value="{$fl_acs.name|escape:'html'}" maxlength="50"></label>
			<label><span>{$LNG.fl_invite_members}</span><input name="username" autocomplete="off" placeholder="{$LNG.fl_shortcut_name}"></label>
			<div class="is-wide ng-fl-chips">{foreach $fl_acs.players as $name}<span class="ng-fl-chip is-static"><i class="bi bi-person" aria-hidden="true"></i>{$name|escape:'html'}</span>{/foreach}</div>
			<div class="is-wide ng-aa-save"><button class="ng-aa-btn" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i>{$LNG.fl_shortcut_add}</button></div>
		</form>
	</section>
	{/if}

	{if !empty($fleet_groups)}
	<div class="ng-fl-moving">
		<h3><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.fc_moving} <span class="ng-fc-count">{$fleet_groups|@count}</span></h3>
		{include file="fleet.events.tpl" recall=true}
	</div>
	{/if}

	{if !$fl_can_fly}
	<div class="ng-fl-pick ng-fl-empty"><i class="bi bi-rocket" aria-hidden="true"></i><span>{$LNG.fl_no_ships}</span><a class="ng-aa-btn" href="game.php?page=shipyard&amp;mode=fleet">{$LNG.fs_go}</a></div>
	{elseif $fl_full}
	<div class="ng-fl-pick ng-fl-note"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$LNG.fl_no_slots}</div>
	{else}
	<form action="game.php?page=fleetTable&amp;mode=send" method="post" class="ng-fl-pick ng-aa" id="ng-fg" autocomplete="off">
		<input type="hidden" name="fleet_group" value="0">

		<div class="ng-fg-to">
			<h2>{$LNG.fg_where}</h2>
			{if $fl_planets|@count > 1}
			<div class="ng-fg-move">
				<div data-from><h3>{$LNG.fl_from}</h3><div class="ng-fg-planets">
					{foreach $fl_planets as $p}<button type="button" data-id="{$p.id}" data-at="{':'|implode:$p.at}"{if $p.here} class="is-on" aria-pressed="true"{/if}><img src="{$p.image}" alt="" loading="lazy" onerror="this.remove()"><span><b>{$p.name|escape:'html'}</b><small>{if $p.moon}<i class="bi bi-moon" aria-hidden="true"></i> {/if}{$p.at[0]}:{$p.at[1]}:{$p.at[2]}</small></span></button>{/foreach}
				</div></div>
				<button type="button" class="ng-fg-swap is-off" title="{$LNG.fg_swap}" aria-label="{$LNG.fg_swap}"><i class="bi bi-arrow-left-right" aria-hidden="true"></i></button>
				<div data-to><h3>{$LNG.fg_to}</h3><div class="ng-fg-planets">
					{foreach $fl_planets as $p}{if !$p.here}<button type="button" data-id="{$p.id}" data-at="{':'|implode:$p.at}"><img src="{$p.image}" alt="" loading="lazy" onerror="this.remove()"><span><b>{$p.name|escape:'html'}</b><small>{if $p.moon}<i class="bi bi-moon" aria-hidden="true"></i> {/if}{$p.at[0]}:{$p.at[1]}:{$p.at[2]}</small></span></button>{/if}{/foreach}
				</div></div>
			</div>
			{/if}
			<div class="ng-fg-places">
				{foreach $fl_places as $p}
				<span class="ng-fg-chip"{if $p.saved} data-saved="{$p.saved}"{/if}><button type="button" data-at="{':'|implode:$p.at}" data-group="{$p.group}" data-want="{$p.want}"><i class="bi {$p.icon}" aria-hidden="true"></i>{$p.text|escape:'html'}{if $p.at[3] == 3 && $p.saved} {$LNG.fl_moon_shortcut}{/if}<em>{$p.at[0]}:{$p.at[1]}:{$p.at[2]}</em></button>{if $p.saved}<button type="button" class="ng-fg-drop" title="{$LNG.al_dlte}" aria-label="{$LNG.al_dlte}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>{/if}</span>
				{/foreach}
			</div>
			<div class="ng-fg-target">
				<span class="ng-fl-coords" dir="ltr">
					<input name="galaxy" maxlength="2" inputmode="numeric" aria-label="{$LNG.gl_galaxy}"><i>:</i>
					<input name="system" maxlength="3" inputmode="numeric" aria-label="{$LNG.gl_solar_system}"><i>:</i>
					<input name="planet" maxlength="2" inputmode="numeric" aria-label="{$LNG.gl_pos}">
					<select name="type" aria-label="{$LNG.fl_destiny}" hidden>{html_options options=$fl_type_select}</select>
				</span>
				<output class="ng-fg-place"></output>
				{if isModuleAvailable($smarty.const.MODULE_SHORTCUTS)}<button type="button" class="ng-aa-btn is-ghost ng-fg-keep" hidden><i class="bi bi-bookmark-plus" aria-hidden="true"></i>{$LNG.fg_save}</button>{/if}
			</div>
			<p class="ng-fg-why" data-note role="status"></p>
		</div>

		<div class="ng-fg-do" hidden>
			<h2>{$LNG.fg_goal}</h2>
			<div class="ng-fg-goals" role="radiogroup" aria-label="{$LNG.fg_goal}">
				{foreach $fl_goals as $id => $goal}
				<label hidden><input type="radio" name="mission" value="{$id}"><i class="bi {$goal.icon}" aria-hidden="true"></i><b>{$goal.name}</b><small>{$goal.hint}</small></label>
				{/foreach}
			</div>
		</div>

		<div class="ng-fg-rest" hidden>
			<section class="ng-fg-fleet">
			<h2>{$LNG.fg_ships}</h2>
			<div class="ng-fl-all">
				<button type="button" data-pick="move" data-for="4">{$LNG.fg_all}</button>
				<button type="button" data-pick="all" data-for="1 4 5 9 17">{$LNG.fl_select_all_ships}</button>
				<button type="button" data-pick="combat" data-for="1 5 9 15 17">{$LNG.fg_combat}</button>
				<button type="button" data-pick="cargo" data-for="3 7 15 16">{$LNG.fg_freight}</button>
				<button type="button" data-pick="none" data-for="1 3 4 5 7 9 15 16 17">{$LNG.fl_remove_all_ships}</button>
			</div>
			<div class="ng-fl-grid">
				{foreach $fl_ships as $id => $ship}{if $ship.speed > 0}
				<div class="ng-fl-ship" data-ship="{$id}">
					<img src="{$dpath}{$id|ngimg}" alt="" loading="lazy">
					<div class="ng-fl-ship-info"><b>{$LNG.tech.$id}</b><span>{$ship.amount|number} {$LNG.fl_ship_available}</span></div>
					<div class="ng-fl-ship-in"><input name="ship{$id}" id="ship{$id}_input" value="" placeholder="0" inputmode="numeric" aria-label="{$LNG.tech.$id}"><button type="button" data-max="{$id}">{$LNG.fl_max}</button></div>
					<input type="range" class="ng-fg-slide" data-slide="{$id}" min="0" max="{$ship.amount|string_format:'%.0f'}" step="1" value="0" aria-label="{$LNG.tech.$id}">
				</div>
				{/if}{/foreach}
			</div>
			</section>

			<details class="ng-fg-cargo" data-for="3 4 7 16 17">
				<summary><h2>{$LNG.fg_cargo}</h2><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
				<div class="ng-fl-res">
					{foreach $fl_res as $res}
					<div class="ng-fl-resrow"><img src="{$dpath}img/res/{$res.0}.webp" alt="" width="34" height="34"><span>{$LNG.tech.{$res.1}}</span>
						<input name="{$res.0}" inputmode="numeric" placeholder="0" aria-label="{$LNG.tech.{$res.1}}"><button type="button" data-res="{$res.0}">{$LNG.fl_max}</button></div>
					{/foreach}
				</div>
				<div class="ng-fl-all"><button type="button" data-res="all">{$LNG.fl_all_resources}</button><button type="button" data-res="none">{$LNG.al_circular_reset}</button></div>
			</details>

			<div class="ng-aa-grid ng-fg-more" data-for="16">
				<label><span>{$LNG.fl_market_type}</span><select name="markettype"><option value="0">{$LNG.fl_mt_resources}</option><option value="1">{$LNG.fl_mt_fleet}</option></select></label>
				<label><span>{$LNG.fl_exchange}</span><select name="resEx"><option value="1">{$LNG.tech.901}</option><option value="2">{$LNG.tech.902}</option><option value="3">{$LNG.tech.903}</option></select></label>
				<label><span>{$LNG.fl_exchange_amount}</span><input name="exchange" inputmode="numeric"></label>
				<label><span>{$LNG.fl_visibility}</span><select name="visibility"><option value="2">{$LNG.fl_visibility_no_enemies}</option><option value="1">{$LNG.fl_visibility_alliance}</option><option value="0">{$LNG.fl_visibility_all}</option></select></label>
			</div>

			<div class="ng-aa-grid ng-fg-more">
				<label><span>{$LNG.fl_fleet_speed} <output>100 %</output></span><input type="range" class="ng-fg-slide" name="speed" min="1" max="10" step="1" value="10"></label>
				<label data-stay><span>{$LNG.fl_hold_time} ({$LNG.fl_hours})</span><select name="staytime"></select></label>
				{if $fl_split > 1}<label data-for="15"><span>{$LNG.fg_split}</span><select name="fleets">{for $n=1 to $fl_split}<option value="{$n}">{$n}</option>{/for}</select></label>{/if}
			</div>

			<div class="ng-fg-bar">
				<dl>
					<div><dt>{$LNG.fg_time}</dt><dd data-out="time">-</dd></div>
					<div><dt>{$LNG.fl_flying_arrival}</dt><dd data-out="there">-</dd></div>
					<div data-return><dt>{$LNG.fl_flying_return}</dt><dd data-out="back">-</dd></div>
					<div><dt>{$LNG.tech.903}</dt><dd data-out="fuel">-</dd></div>
					<div><dt>{$LNG.fl_resources_left}</dt><dd data-out="room">-</dd></div>
				</dl>
				<p class="ng-fg-why" data-why role="status"></p>
				<div class="ng-fg-go">
					{if isModuleAvailable($smarty.const.MODULE_SIMULATOR)}<button class="ng-sim-btn" type="button" data-sim="form" data-for="1 9"><i class="bi bi-controller" aria-hidden="true"></i>{$LNG.sim_run}</button>{/if}
					<button class="button-upgrade" type="submit" disabled><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.fd_go}</button>
				</div>
			</div>
		</div>
	</form>
	<script type="application/json" id="ng-fg-data">{$fl_data|json nofilter}</script>
	{/if}

	<div class="ng-fl-bonus">
		{foreach $fl_bonus as $group}
		<div class="ng-fl-bgroup"><h3><i class="bi {$group.1}" aria-hidden="true"></i> {$group.0}</h3>{foreach $group.2 as $row}<div><span>{$row.0}</span><b>+{$row.1} %</b></div>{/foreach}</div>
		{/foreach}
	</div>
</div>
{/block}
