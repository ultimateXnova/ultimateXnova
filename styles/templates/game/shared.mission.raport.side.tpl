{* one player in one round of a battle report: side a (attacker) or d (defender) *}
<article class="ng-rep-card is-{$side}">
	<header>
		<span class="ng-rep-role">{if $side == "a"}{$LNG.sys_attack_attacker_pos}{else}{$LNG.sys_attack_defender_pos}{/if}</span>
		<b>{$PlayerInfo.name}</b>
		<small>{if $hall}[XX:XX:XX]{else}[{$PlayerInfo.koords[0]}:{$PlayerInfo.koords[1]}:{$PlayerInfo.koords[2]}]{if isset($PlayerInfo.koords[3])} ({$LNG["type_planet_short_{$PlayerInfo.koords[3]}"]}){/if}{/if}</small>
		<span class="ng-rep-tech" title="{$LNG.sys_ship_weapon} / {$LNG.sys_ship_shield} / {$LNG.sys_ship_armour}"><i class="bi bi-bullseye" aria-hidden="true"></i>{$PlayerInfo.tech[0]}% <i class="bi bi-shield" aria-hidden="true"></i>{$PlayerInfo.tech[1]}% <i class="bi bi-hexagon" aria-hidden="true"></i>{$PlayerInfo.tech[2]}%</span>
	</header>
	{if empty($Player.rows) || $Player.alive == 0}
	<p class="ng-rep-gone"><i class="bi bi-x-octagon" aria-hidden="true"></i> {$LNG.sys_destroyed}</p>
	{/if}
	{if !empty($Player.rows)}
	<table class="ng-rep-table">
		<thead><tr><th>{$LNG.sys_ship_type}</th><th>{$LNG.sys_ship_count}</th>{if !$first}<th>{$LNG.rep_lost}</th>{/if}<th>{$LNG.sys_ship_weapon}</th><th>{$LNG.sys_ship_shield}</th><th>{$LNG.sys_ship_armour}</th></tr></thead>
		<tbody>
		{foreach $Player.rows as $row}
		<tr class="{if $row.count <= 0}is-gone{/if}">
			<td>{$LNG.tech.{$row.id}}</td>
			<td class="is-num"><b>{$row.count|number:0:',':'.'}</b></td>
			{if !$first}<td class="is-num is-lost">{if $row.lost > 0}-{$row.lost|number:0:',':'.'}{/if}</td>{/if}
			<td class="is-num">{$row.weapon|number:0:',':'.'}</td>
			<td class="is-num">{$row.shield|number:0:',':'.'}</td>
			<td class="is-num">{$row.armour|number:0:',':'.'}</td>
		</tr>
		{/foreach}
		</tbody>
	</table>
	{/if}
</article>
