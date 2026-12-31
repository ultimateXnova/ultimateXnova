{* load of a producing building with what it uses and makes: $load from ResourceUpdate::loadOf() *}
{if !empty($load)}
<div class="ng-load" data-id="{$load.id}">
	<div class="ng-load-flow">
		{foreach $load.flow as $rid => $full}
		<span class="{if $full < 0}is-down{else}is-up{/if}"><img src="{$dpath}img/res/{$load.icons.$rid}.webp" alt=""><span><small>{$LNG.tech.$rid}{if $rid != 911} {$LNG.per_hour}{/if}</small><b data-full="{$full}">{if $full < 0}−{else}+{/if}{(abs($full) * $load.load / 10)|number}</b></span></span>
		{if $full < 0 && !$full@last}<i class="bi bi-arrow-right" aria-hidden="true"></i>{/if}
		{/foreach}
	</div>
	<label><span>{$LNG.rs_load}</span><input type="range" min="0" max="10" step="1" value="{$load.load}" style="--v:{$load.load * 10}%"{if $load.fixed} disabled{/if}><output>{$load.load * 10} %</output><i class="bi bi-check2" aria-hidden="true"></i></label>
</div>
{/if}
