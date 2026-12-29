{include file="main.header.tpl" bodyclass="full"}

<div class="adm-shell">
	{include file="main.topnav.tpl"}

	<div class="adm-body">
		<aside class="adm-side" aria-label="{$LNG.adm_center}">
			{include file="main.navigation.tpl"}
		</aside>
		<main class="adm-content">
			{if !empty($adm_section) && count($adm_section.items) > 1}
			<nav class="adm-subnav" aria-label="{$adm_section.label}">
				<span class="adm-subnav-title"><i class="bi {$adm_section.icon}" aria-hidden="true"></i> {$adm_section.label}</span>
				{foreach $adm_section.items as $item}
				<a class="{if $item.active}is-active{/if}" href="{$item.url}"{if $item.confirm} onclick="return confirm({$item.confirm|json|escape:'html'});"{/if}><i class="bi {$item.icon}" aria-hidden="true"></i>{$item.label}{if $item.badge > 0}<b class="adm-badge">{$item.badge}</b>{/if}</a>
				{/foreach}
			</nav>
			{/if}
			{if !empty($adm_help)}<a class="aw-open" href="admin.php?page=wiki#{$adm_help.page}"><i class="bi bi-book" aria-hidden="true"></i> {$LNG.aw_menu}</a>
			<script type="application/json" id="adm-help">{$adm_help_data nofilter}</script>{/if}
			{if !empty($adm_section.scope)}
			<p class="adm-scope is-{$adm_section.scope}">
				{if $adm_section.scope == 'uni' && $adm_page_scope != 'global'}<i class="bi bi-globe2" aria-hidden="true"></i> {$LNG.adm_scope_uni|sprintf:$adm_uni_name}
				{else}<i class="bi bi-hdd-network" aria-hidden="true"></i> {$LNG.adm_scope_global}{/if}
			</p>
			{/if}
			{if !empty($adm_section)}{foreach $adm_section.items as $item}{if $item.active && !empty($item.children)}
			<nav class="pa-chips adm-children" aria-label="{$item.label}">{foreach $item.children as $c}<a href="{$c.url}"{if $c.active} class="is-active"{/if}><i class="bi {$c.icon}" aria-hidden="true"></i> {$c.label}</a>{/foreach}</nav>
			{/if}{/foreach}{/if}
			{if !empty($adm_flash)}<div class="alert {if $adm_flash.1}alert-success{else}alert-danger{/if} adm-flash" role="status"><i class="bi {if $adm_flash.1}bi-check-circle{else}bi-exclamation-triangle{/if}" aria-hidden="true"></i> {$adm_flash.0}</div>{/if}
			{block name="content"}{/block}
		</main>
	</div>

	{include file="overall_footer.tpl"}
</div>

</body>
</html>
