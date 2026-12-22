{block name="title" prepend}{$LNG.lm_find_debris}{/block}
{block name="content"}
<div class="ng-debris">
	<header class="ng-debris-head">
		<h2><i class="bi bi-recycle" aria-hidden="true"></i>{$LNG.lm_find_debris}</h2>
		<span class="ng-debris-chip"><i class="bi bi-broadcast" aria-hidden="true"></i>{$LNG.fd_range} ±{$range}</span>
		<span class="ng-debris-chip"><img src="{$dpath}gebaeude3d/209.webp" alt="">{$LNG.tech.209} <b>{$num_recycler}</b></span>
		<span class="ng-debris-chip"><img src="{$dpath}gebaeude3d/219.webp" alt="">{$LNG.tech.219} <b>{$num_giga_recycler}</b></span>
		<a href="game.php?page=findDebris" class="ng-debris-refresh" title="{$LNG.fd_refresh}" onclick="Dialog.modal(this.href, 760); return false;"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></a>
	</header>
	<div class="ng-debris-list">
		{foreach $debris_data as $c_row}
		<div class="ng-debris-row">
			<a class="ng-debris-coord" href="game.php?page=galaxy&amp;galaxy={$c_row.galaxy}&amp;system={$c_row.system}">{$c_row.galaxy}:{$c_row.system}:{$c_row.planet}</a>
			<span class="ng-debris-res"><img src="{$dpath}img/res/metal.webp" alt="{$LNG.tech.901}">{$c_row.debris_metal}</span>
			<span class="ng-debris-res"><img src="{$dpath}img/res/crystal.webp" alt="{$LNG.tech.902}">{$c_row.debris_crystal}</span>
			<span class="ng-debris-need" title="{$LNG.fd_recyclers_need} / {$LNG.fd_giga_recyclers_need}"><i class="bi bi-truck" aria-hidden="true"></i>{$c_row.need_recycler} <em>/</em> {$c_row.need_giga_recycler}</span>
			<button type="button" class="ng-debris-go" onclick="doit(8, {$c_row.galaxy}, {$c_row.system}, {$c_row.planet}, 1);"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.fd_go}</button>
		</div>
		{foreachelse}
		<div class="ng-debris-empty"><i class="bi bi-stars" aria-hidden="true"></i>{$LNG.fd_no_debris}</div>
		{/foreach}
	</div>
	<table id="fleetstatusrow" class="hidden table table-gow table-sm fs-12"><thead><tr><th colspan="6">{$LNG.cff_fleet_target}</th></tr></thead><tbody></tbody></table>
	<script>MaxFleetSetting = {$user_maxfleetsettings};</script>
</div>
{/block}
