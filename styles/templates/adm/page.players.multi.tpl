{block name="content"}
<div class="adm-page">
{if $groups}<div class="adm-grid">
{foreach $groups as $g}
<div class="adm-panel{if !$g.open} is-done{/if}">
	<h3><i class="bi bi-hdd-network" aria-hidden="true"></i> {$g.ip} <small>{$g.players|count}</small></h3>
	<ul class="pa-list">
	{foreach $g.players as $p}<li><i class="pa-dot {$p.state}" aria-hidden="true"></i><span class="pa-list-main"><a href="admin.php?page=players&amp;mode=view&amp;id={$p.id}">{$p.name}</a>{if $p.banned} <span class="pa-tag is-alert">{$LNG.pa_banned}</span>{/if}<small>{$p.email} · {$p.joined}</small></span><small>{$p.ago}</small>
		{if $may_edit}<form method="post" action="admin.php?page=players&amp;mode=markMulti&amp;id={$p.id}"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="on" value="{if $p.multi}0{else}1{/if}"><button class="pa-mini{if $p.multi} is-on{/if}" type="submit" title="{$LNG.pa_multi_known}" aria-label="{$LNG.pa_multi_known}" aria-pressed="{if $p.multi}true{else}false{/if}"><i class="bi {if $p.multi}bi-check-circle-fill{else}bi-check-circle{/if}" aria-hidden="true"></i></button></form>{/if}</li>{/foreach}
	</ul>
</div>
{/foreach}
</div>{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</div>
{/block}
