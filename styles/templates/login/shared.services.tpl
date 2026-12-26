{if !empty($services)}
<div class="ng-social-grid">
{foreach $services as $p}
	<a href="{$p.url|escape}" class="ng-btn ng-btn-social{if $p.own} is-own{/if}" data-service="{$p.key}" title="{$p.name}"><i class="bi {$p.icon}" aria-hidden="true"></i><span>{if $p.own}{$LNG.regGoOn|sprintf:$p.name}{else}{$p.name}{/if}</span></a>
{/foreach}
</div>
{/if}
