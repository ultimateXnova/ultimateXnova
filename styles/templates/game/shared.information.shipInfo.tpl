<section class="ng-inf-card">
	<div class="ng-aa-facts ng-inf-facts">
		{if !empty($fleet_info.tech)}<div><span>{$LNG.in_engine}</span><b>{if $fleet_info.tech == 1}{$LNG.tech.115}{elseif $fleet_info.tech == 2}{$LNG.tech.117}{elseif $fleet_info.tech == 3}{$LNG.tech.118}{elseif $fleet_info.tech == 4}{$LNG.tech.115} <small class="ng-aa-muted">({$LNG.tech.117})</small>{elseif $fleet_info.tech == 5}{$LNG.tech.117} <small class="ng-aa-muted">({$LNG.tech.118})</small>{else}–{/if}</b></div>{/if}
		<div><span>{$LNG.in_struct_pt}</span><b>{$fleet_info.structure|number}</b></div>
		<div><span>{$LNG.in_attack_pt}</span><b>{$fleet_info.attack|number}</b></div>
		<div><span>{$LNG.in_shield_pt}</span><b>{$fleet_info.shield|number}</b></div>
		{if !empty($fleet_info.capacity)}<div><span>{$LNG.in_capacity}</span><b>{$fleet_info.capacity|number}</b></div>{/if}
		{if !empty($fleet_info.speed1)}<div><span>{$LNG.in_base_speed}</span><b>{$fleet_info.speed1|number}{if $fleet_info.speed1 != $fleet_info.speed2} <small class="ng-aa-muted">({$fleet_info.speed2|number})</small>{/if}</b></div>{/if}
		{if !empty($fleet_info.consumption1)}<div><span>{$LNG.in_consumption}</span><b>{$fleet_info.consumption1|number}{if $fleet_info.consumption1 != $fleet_info.consumption2} <small class="ng-aa-muted">({$fleet_info.consumption2|number})</small>{/if}</b></div>{/if}
	</div>
</section>
