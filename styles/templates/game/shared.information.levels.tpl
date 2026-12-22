{* level table for production or storage: $kind = production|storage *}
{$rows = $production_table.$kind}
<section class="ng-inf-card">
	<h3><i class="bi {if $kind == 'production'}bi-graph-up-arrow{else}bi-box-seam{/if}" aria-hidden="true"></i>{if $kind == 'production'}{$LNG.in_prod_p_hour}{else}{$LNG.in_storage}{/if}</h3>
	<div class="ng-inf-scroll">
	<table class="ng-inf-lv">
		<thead>
			<tr>
				<th>{$LNG.in_level}</th>
				{foreach $production_table.usedResource as $rid}
				<th><span class="ng-inf-rh">{if isset($ngResIco[$rid])}<img src="{$dpath}img/res/{$ngResIco[$rid]}.webp" alt="">{/if}{$LNG.tech.$rid}</span></th>
				{/foreach}
			</tr>
		</thead>
		<tbody>
		{foreach $rows as $lvl => $data}
			<tr class="{if $current_level == $lvl}is-now{elseif $lvl == $current_level + 1}is-next{elseif $lvl < $current_level}is-past{/if}">
				<td class="ng-inf-lvl"><b>{$lvl}</b>{if $current_level == $lvl}<em>{$LNG.in_now}</em>{elseif $lvl == $current_level + 1}<em>{$LNG.in_next}</em>{/if}</td>
				{foreach $data as $rid => $val}
				{$diff = $val - $rows.$current_level.$rid}
				{$w = min(100, abs($val) / $production_table.max.$kind.$rid * 100)}
				<td>
					<div class="ng-inf-cell {if $val < 0}is-neg{else}is-pos{/if}">
						<span class="ng-inf-bar" style="width:{$w|string_format:'%.1f'}%"></span>
						<b>{$val|number}</b>
						{if $diff != 0}<small class="{if $diff > 0}is-up{else}is-down{/if}">{if $diff > 0}+{/if}{$diff|number}</small>{/if}
					</div>
				</td>
				{/foreach}
			</tr>
		{/foreach}
		</tbody>
	</table>
	</div>
</section>
