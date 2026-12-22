{block name="title" prepend}{$LNG.lm_marketplace}{/block}
{block name="content"}
<div class="ng-mp">
	<div class="ng-mp-head">
		<h2><i class="bi bi-shop" aria-hidden="true"></i> {$LNG.market_info_header}</h2>
		<div class="ng-mp-notes">
			<span><i class="bi bi-lock" aria-hidden="true"></i> {$LNG.market_note_final}</span>
			<span><i class="bi bi-arrow-left-right" aria-hidden="true"></i> {$LNG.market_note_ratio}</span>
		</div>
	</div>

	<div class="ng-tabs ng-mp-tabs">
		<button type="button" id="resourceMBtn" class="ng-tab marketOption selected is-active"><i class="bi bi-box-seam" aria-hidden="true"></i> {$LNG.market_tab_res} <em>{$mp_res_count}</em></button>
		<button type="button" id="fleetMBtn" class="ng-tab marketOption"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.market_tab_fleet} <em>{$mp_fleet_count}</em></button>
	</div>

	<div class="ng-mp-tools">
		<label class="ng-mp-field">
			<span>{$LNG.market_ship}</span>
			<select id="shipT">
				<option value="1">{$LNG.shortNames[202]}</option>
				<option value="2" selected>{$LNG.shortNames[203]}</option>
			</select>
		</label>
		<div class="ng-mp-field ng-mp-ratio">
			<span>{$LNG.market_ref}</span>
			<div>
				<label><img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt="{$LNG.tech.901}"><input type="number" min="1" name="ratio-metal" value="4"></label>
				<b>:</b>
				<label><img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt="{$LNG.tech.902}"><input type="number" min="1" name="ratio-cristal" value="2"></label>
				<b>:</b>
				<label><img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt="{$LNG.tech.903}"><input type="number" min="1" name="ratio-deuterium" value="1"></label>
			</div>
		</div>
	</div>

	{if $message}<div class="ng-mp-msg"><i class="bi bi-info-circle" aria-hidden="true"></i> {$message}</div>{/if}

	<div id="resourceMarketBox">
		<section class="ng-mp-card">
			<h3>{$LNG.market_offers}</h3>
			{if $mp_res_count}
			<div class="ng-mp-scroll">
			<table id="tradeList" class="ng-mp-table tablesorter">
				<thead>
					<tr>
						<th>#</th>
						<th>{$LNG.gl_player}</th>
						<th class="is-num"><img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt=""> {$LNG.tech.901}</th>
						<th class="is-num"><img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt=""> {$LNG.tech.902}</th>
						<th class="is-num"><img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt=""> {$LNG.tech.903}</th>
						<th class="is-num">{$LNG.market_p_total}</th>
						<th class="is-num">{$LNG.market_p_ratio}</th>
						<th>{$LNG.market_p_end}</th>
						<th class="is-num">{$LNG.market_price}</th>
						<th>{$LNG.market_p_from_duration}</th>
						<th class="LC">{$LNG.market_p_to_duration}</th>
						<th class="HC">{$LNG.market_p_to_duration}</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
				{foreach name=FlyingFleets item=row from=$flying_fleet_fist}
				{if $row.type == 0}
				<tr class="{if $row.diplo == 5}trade-enemy{elseif ($row.diplo != NULL && $row.diplo <= 3) || $row.from_alliance == 1}trade-ally{/if}{if !$row.possible_to_buy} trade-disallowed{/if}">
					<td class="is-muted">{$smarty.foreach.FlyingFleets.iteration}</td>
					<td class="table_username">{$row.username}</td>
					<td class="is-num resource_metal">{$row.fleet_resource_metal|number}</td>
					<td class="is-num resource_crystal">{$row.fleet_resource_crystal|number}</td>
					<td class="is-num resource_deuterium">{$row.fleet_resource_deuterium|number}</td>
					<td class="is-num total_value"></td>
					<td class="is-num ratio"></td>
					<td data-time="{$row.end}">{pretty_fly_time({$row.end})}</td>
					<td class="is-num ng-mp-price wanted-resource-{$row.fleet_wanted_resource_id}">{if $row.fleet_wanted_resource_id == 1}<img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt="">{elseif $row.fleet_wanted_resource_id == 2}<img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt="">{elseif $row.fleet_wanted_resource_id == 3}<img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt="">{/if}<span class="wanted-resource-amount">{$row.fleet_wanted_resource_amount|number}</span></td>
					<td>{pretty_fly_time({$row.from_duration})}</td>
					<td class="LC">{pretty_fly_time({$row.to_lc_duration})}</td>
					<td class="HC">{pretty_fly_time({$row.to_hc_duration})}</td>
					<td class="ng-mp-act">
						{if $row.possible_to_buy}
						<form class="market_form" action="game.php?page=marketPlace&amp;action=buy" method="post">
							<input name="fleetID" value="{$row.id}" type="hidden">
							<button type="submit" class="ng-mp-buy">{$LNG.market_p_buy}</button>
						</form>
						{else}<span class="ng-mp-no">{$row.reason}</span>{/if}
					</td>
				</tr>
				{/if}
				{/foreach}
				</tbody>
			</table>
			</div>
			{else}
			<div class="ng-mp-empty"><i class="bi bi-inbox" aria-hidden="true"></i> {$LNG.market_empty}</div>
			{/if}
		</section>

		<section class="ng-mp-card">
			<h3>{$LNG.market_history}</h3>
			{if $resource_history}
			<div class="ng-mp-scroll">
			<table id="resourceHistoryList" class="ng-mp-table tablesorter">
				<thead>
					<tr>
						<th>#</th>
						<th>{$LNG.tkb_datum}</th>
						<th class="is-num">{$LNG.tech.901}</th>
						<th class="is-num">{$LNG.tech.902}</th>
						<th class="is-num">{$LNG.tech.903}</th>
						<th class="is-num">{$LNG.market_price}</th>
					</tr>
				</thead>
				<tbody>
				{foreach name=History item=row from=$resource_history}
				<tr>
					<td class="is-muted">{$smarty.foreach.History.iteration}</td>
					<td>{$row.time}</td>
					<td class="is-num">{$row.metal}</td>
					<td class="is-num">{$row.crystal}</td>
					<td class="is-num">{$row.deuterium}</td>
					<td class="is-num ng-mp-price">{if $row.res_type == 1}<img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt="">{elseif $row.res_type == 2}<img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt="">{elseif $row.res_type == 3}<img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt="">{/if}<span>{$row.amount}</span></td>
				</tr>
				{/foreach}
				</tbody>
			</table>
			</div>
			{else}
			<div class="ng-mp-empty"><i class="bi bi-clock-history" aria-hidden="true"></i> {$LNG.market_hist_empty}</div>
			{/if}
		</section>
	</div>

	<div id="fleetMarketBox" hidden>
		<section class="ng-mp-card">
			<h3>{$LNG.market_offers}</h3>
			{if $mp_fleet_count}
			<div class="ng-mp-scroll">
			<table id="tradeFleetList" class="ng-mp-table tablesorter">
				<thead>
					<tr>
						<th>#</th>
						<th>{$LNG.gl_player}</th>
						<th>{$LNG.market_fleet}</th>
						<th>{$LNG.market_p_end}</th>
						<th class="is-num">{$LNG.market_price}</th>
						<th>{$LNG.market_p_from_duration}</th>
						<th class="LC">{$LNG.market_p_to_duration}</th>
						<th class="HC">{$LNG.market_p_to_duration}</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
				{foreach name=FlyingFleets item=row from=$flying_fleet_fist}
				{if $row.type == 1}
				<tr class="{if $row.diplo == 5}trade-enemy{elseif ($row.diplo != NULL && $row.diplo <= 3) || $row.from_alliance == 1}trade-ally{/if}{if !$row.possible_to_buy} trade-disallowed{/if}">
					<td class="is-muted">{$smarty.foreach.FlyingFleets.iteration}</td>
					<td class="table_username">{$row.username}</td>
					<td class="ng-mp-fleet">{$row.fleet}</td>
					<td data-time="{$row.end}">{pretty_fly_time({$row.end})}</td>
					<td class="is-num ng-mp-price">{if $row.fleet_wanted_resource_id == 1}<img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt="">{elseif $row.fleet_wanted_resource_id == 2}<img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt="">{elseif $row.fleet_wanted_resource_id == 3}<img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt="">{/if}<span>{$row.fleet_wanted_resource_amount|number}</span></td>
					<td>{pretty_fly_time({$row.from_duration})}</td>
					<td class="LC">{pretty_fly_time({$row.to_lc_duration})}</td>
					<td class="HC">{pretty_fly_time({$row.to_hc_duration})}</td>
					<td class="ng-mp-act">
						{if $row.possible_to_buy}
						<form class="market_form" action="game.php?page=marketPlace&amp;action=buy" method="post">
							<input name="fleetID" value="{$row.id}" type="hidden">
							<button type="submit" class="ng-mp-buy">{$LNG.market_p_buy}</button>
						</form>
						{else}<span class="ng-mp-no">{$row.reason}</span>{/if}
					</td>
				</tr>
				{/if}
				{/foreach}
				</tbody>
			</table>
			</div>
			{else}
			<div class="ng-mp-empty"><i class="bi bi-inbox" aria-hidden="true"></i> {$LNG.market_empty}</div>
			{/if}
		</section>

		<section class="ng-mp-card">
			<h3>{$LNG.market_history}</h3>
			{if $fleet_history}
			<div class="ng-mp-scroll">
			<table id="fleetHistoryList" class="ng-mp-table tablesorter">
				<thead>
					<tr>
						<th>#</th>
						<th>{$LNG.tkb_datum}</th>
						<th>{$LNG.market_fleet}</th>
						<th class="is-num">{$LNG.market_price}</th>
					</tr>
				</thead>
				<tbody>
				{foreach name=History item=row from=$fleet_history}
				<tr>
					<td class="is-muted">{$smarty.foreach.History.iteration}</td>
					<td>{$row.time}</td>
					<td class="ng-mp-fleet">{$row.fleet_str}</td>
					<td class="is-num ng-mp-price">{if $row.res_type == 1}<img src="{$dpath}img/res/metal.webp" class="ng-res-ico" alt="">{elseif $row.res_type == 2}<img src="{$dpath}img/res/crystal.webp" class="ng-res-ico" alt="">{elseif $row.res_type == 3}<img src="{$dpath}img/res/deuterium.webp" class="ng-res-ico" alt="">{/if}<span>{$row.amount}</span></td>
				</tr>
				{/foreach}
				</tbody>
			</table>
			</div>
			{else}
			<div class="ng-mp-empty"><i class="bi bi-clock-history" aria-hidden="true"></i> {$LNG.market_hist_empty}</div>
			{/if}
		</section>
	</div>
</div>
<script src="scripts/base/jquery.tablesorter.js"></script>
<script>
$(function () {
	function show(which) {
		$('#resourceMarketBox').prop('hidden', which !== 'res');
		$('#fleetMarketBox').prop('hidden', which !== 'fleet');
		$('#resourceMBtn').toggleClass('selected is-active', which === 'res');
		$('#fleetMBtn').toggleClass('selected is-active', which === 'fleet');
		try { localStorage.setItem('uxnMarketTab', which); } catch (e) {}
	}
	$('#resourceMBtn').on('click', function () { show('res'); });
	$('#fleetMBtn').on('click', function () { show('fleet'); });
	try { if (localStorage.getItem('uxnMarketTab') === 'fleet') show('fleet'); } catch (e) {}

	$('#tradeList, #tradeFleetList').tablesorter({ headers: {}, debug: false });

	$('#shipT').on('change', function () {
		var lc = this.value == 1;
		$('.ng-mp .LC').toggle(lc);
		$('.ng-mp .HC').toggle(!lc);
	}).trigger('change');

	$('.market_form').on('submit', function () {
		var c = confirm({$LNG.market_confirm_are_you_sure|json});
		if (c) $(this).append('<input type="hidden" name="shipType" value="' + $('#shipT').val() + '">');
		return c;
	});
});
</script>
{/block}
