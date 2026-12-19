{block name="title" prepend}{$LNG.lm_fleettrader}{/block}
{block name="content"}
	<form action="game.php?page=fleetDealer" method="post">
		<input type="hidden" name="mode" value="send">
		<table class="table table-gow table-sm fs-12">
			<tr>
				<th>{$LNG.ft_head}</th>
			</tr>
			<tr>
				<td>
					<div class="transparent" style="text-align:left;float:left;"><img id="img" alt=""
							data-src="{$dpath}gebaeude/"></div>
					<div class="transparent" style="text-align:right;float:right;padding:5px">
						<select class="text-center text-yellow" name="shipID" id="shipID" onchange="updateVars()">
							{foreach $ship_ids as $shipID}
								<option value="{$shipID}">{$LNG.tech.$shipID}</option>
							{/foreach}
						</select>
					</div>
					<div style="clear:right;margin-top:20px;margin-left:125px;">
						<h2 id="traderHead"></h2>
						<p>{$LNG.ft_count}: <input type="text" class="text-center text-yellow" id="count" name="count"
								onkeyup="Total();"><button class="text-center text-yellow"
								onclick="MaxShips();return false;">{$LNG.ft_max}</button></p>
						<p>{$LNG.tech.901}: <span id="metal" style="font-weight:800;"></span> &bull; {$LNG.tech.902}: <span
								id="crystal" style="font-weight:800;"></span> &bull; {$LNG.tech.903}: <span id="deuterium"
								style="font-weight:800;"></span> &bull; {$LNG.tech.921}: <span id="darkmatter"
								style="font-weight:800;"></span></p>
						<p>{$LNG.ft_total}: {$LNG.tech.901}: <span id="total_metal" style="font-weight:800;"></span> &bull;
							{$LNG.tech.902}: <span id="total_crystal" style="font-weight:800;"></span> &bull;
							{$LNG.tech.903} <span id="total_deuterium" style="font-weight:800;"></span> &bull;
							{$LNG.tech.921}: <span id="total_darkmatter" style="font-weight:800;"></span></�>
						<p><input class="text-center text-yellow" type="submit" value="{$LNG.ft_absenden}"></p>
						<p>{$LNG.ft_charge}: {$charge}%</p>
					</div>
				</td>
			</tr>
		</table>
	</form>
	{block name="script" append}
		<script src="scripts/game/fleettrader.js"></script>
		<script>
			var CostInfo = {$cost_infos|json};
			var Charge = {$charge};
			$(function() {
				updateVars();
			});
		</script>
	{/block}
{/block}