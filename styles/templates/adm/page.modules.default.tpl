{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.mod_module}</h2>
</div>
{if $module_msg == 'saved'}<div class="alert alert-success">{$LNG.sec_msg_saved}</div>{/if}

<form action="admin.php?page=module&amp;mode=save" method="post">
<div class="adm-mod-tools">
	<input class="form-control" type="search" id="modSearch" placeholder="{$LNG.mod_search}" aria-label="{$LNG.mod_search}">
	<label class="adm-check"><input type="checkbox" id="modOnlyOff"> {$LNG.mod_only_off}</label>
	{if $module_unis > 1}<label class="adm-check"><input type="checkbox" name="all_universes" value="1"> {$LNG.mod_all_unis}</label>{/if}
	<button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button>
</div>

{foreach $module_groups as $group => $modules}
<section class="adm-panel adm-panel-wide adm-mod-group">
	<h3><i class="bi {$module_icons[$group]|default:'bi-puzzle'}" aria-hidden="true"></i> {$LNG["mod_group_`$group`"]|default:$group}
		<small class="adm-muted">{$modules|count}</small>
		{if in_array($group, $module_global_groups)}<span class="adm-badge is-global"><i class="bi bi-hdd-network" aria-hidden="true"></i> {$LNG.adm_tag_global}</span>{/if}</h3>
	<div class="adm-mod-grid">
	{foreach $modules as $id => $m}
		{if isset($m.bundle)}
		<div class="adm-mod adm-mod-bundle{if !$m.on} is-off{/if}" data-name="{$m.name|escape}{foreach $m.children as $c} {$c.name|escape}{/foreach}">
			<details>
				<summary>
					<span class="adm-switch"><input type="checkbox" class="adm-bundle-all" {if $m.on}checked{/if} {if $m.locked}disabled{/if} aria-label="{$m.name|escape}"><i aria-hidden="true"></i></span>
					<span class="adm-mod-name">{$m.name}</span>
					<span class="adm-badge adm-bundle-count">{$m.on}/{$m.children|count}</span>
					<i class="bi bi-chevron-down adm-bundle-caret" aria-hidden="true"></i>
				</summary>
				<div class="adm-mod-sub">
				{foreach $m.children as $cid => $c}
					<label class="adm-mod{if !$c.state} is-off{/if}{if !$c.installed} is-missing{/if}{if $c.core} is-core{/if}"{if $c.core} title="{$LNG.mod_core_hint}"{/if}>
						{if $c.image}<img class="adm-mod-pic" src="./styles/theme/nextgen/img/setup/{$c.image}.webp" alt="" width="480" height="270" loading="lazy">{/if}
						<span class="adm-switch">
							<input type="checkbox" class="adm-bundle-item" name="module[{$cid}]" value="1" {if $c.state}checked{/if} {if !$c.installed || $c.core}disabled{/if}>
							<i aria-hidden="true"></i>
						</span>
						<span class="adm-mod-name">{$c.name}</span>
						{if $c.core}<span class="adm-badge is-core"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>{/if}
						{if $c.premium}<span class="adm-badge is-premium" title="{$LNG.mod_premium_hint}"><i class="bi bi-gem" aria-hidden="true"></i></span>{/if}
						{if !$c.installed}<small class="adm-muted">{$LNG.mod_not_installed}</small>{/if}
					</label>
				{/foreach}
				</div>
			</details>
		</div>
		{continue}
		{/if}
		<label class="adm-mod{if !$m.state} is-off{/if}{if !$m.installed} is-missing{/if}{if $m.core} is-core{/if}" data-name="{$m.name|escape}"{if $m.core} title="{$LNG.mod_core_hint}"{/if}>
			{if $m.image}<img class="adm-mod-pic" src="./styles/theme/nextgen/img/setup/{$m.image}.webp" alt="" width="480" height="270" loading="lazy">{/if}
			<span class="adm-switch">
				<input type="checkbox" name="module[{$id}]" value="1" {if $m.state}checked{/if} {if !$m.installed || $m.core}disabled{/if}
					onchange="this.closest('.adm-mod').classList.toggle('is-off', !this.checked)">
				<i aria-hidden="true"></i>
			</span>
			<span class="adm-mod-name">{$m.name}</span>
			{if $m.core}<span class="adm-badge is-core"><i class="bi bi-lock-fill" aria-hidden="true"></i> {$LNG.mod_core}</span>{/if}
			{if $m.premium}<span class="adm-badge is-premium" title="{$LNG.mod_premium_hint}"><i class="bi bi-gem" aria-hidden="true"></i> Premium</span>{/if}
			{if !$m.installed}<small class="adm-muted">{$LNG.mod_not_installed}</small>{/if}
		</label>
	{/foreach}
	</div>
</section>
{/foreach}
<div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button></div>
</form>
</div>
<script>
(function () {
	var search = document.getElementById('modSearch'), onlyOff = document.getElementById('modOnlyOff');
	function filter() {
		var q = search.value.trim().toLowerCase();
		document.querySelectorAll('.adm-mod').forEach(function (el) {
			var hit = el.dataset.name.toLowerCase().indexOf(q) !== -1 && (!onlyOff.checked || el.classList.contains('is-off'));
			el.hidden = !hit;
		});
		document.querySelectorAll('.adm-mod-group').forEach(function (g) {
			g.hidden = !g.querySelector('.adm-mod:not([hidden])');
		});
	}
	// bundles: the main switch sets every free part, the parts keep the main switch and the count up to date
	document.querySelectorAll('.adm-mod-bundle').forEach(function (b) {
		var all = b.querySelector('.adm-bundle-all'), items = b.querySelectorAll('.adm-bundle-item'), count = b.querySelector('.adm-bundle-count');
		function sync() {
			var on = 0;
			items.forEach(function (i) { if (i.checked) on++; i.closest('.adm-mod').classList.toggle('is-off', !i.checked); });
			count.textContent = on + '/' + items.length;
			all.checked = on > 0;
			b.classList.toggle('is-off', on === 0);
		}
		all.addEventListener('click', function (e) { e.stopPropagation(); });
		all.addEventListener('change', function () { items.forEach(function (i) { if (!i.disabled) i.checked = all.checked; }); sync(); });
		items.forEach(function (i) { i.addEventListener('change', sync); });
	});
	search.addEventListener('input', filter);
	onlyOff.addEventListener('change', filter);
})();
</script>
{/block}
