{block name="content"}
{assign var="act" value="admin.php?page=planets&amp;id=`$planet.id`&amp;mode="}
<div class="adm-page pa-file">
<header class="pa-head">
	<img src="./styles/theme/nextgen/planeten/s/{$planet.image}.webp" alt="" width="84" height="84">
	<div class="pa-head-text">
		<h2>{$planet.name}</h2>
		<p>#{$planet.id} · [{$planet.coords}]{if $owner} · {if $may_players}<a href="admin.php?page=players&amp;mode=view&amp;id={$owner.id}">{$owner.name}</a>{else}{$owner.name}{/if}{/if}{if $other} · <a href="admin.php?page=planets&amp;mode=edit&amp;id={$other.id}"><i class="bi {if $planet.moon}bi-globe{else}bi-moon{/if}" aria-hidden="true"></i> {$other.name}</a>{elseif !$planet.moon && $may_create} · <a href="admin.php?page=players&amp;mode=create&amp;at={$planet.coords}"><i class="bi bi-moon" aria-hidden="true"></i> {$LNG.pa_add_moon}</a>{/if}</p>
		<div>{if $planet.home}<span class="pa-tag is-info"><i class="bi bi-house-fill" aria-hidden="true"></i> {$LNG.pa_home}</span>{/if}{if $planet.moon}<span class="pa-tag is-muted"><i class="bi bi-moon-fill" aria-hidden="true"></i> {$LNG.pa_moon}</span>{/if}</div>
	</div>
	<a class="btn" href="admin.php?page=planets"><i class="bi bi-arrow-left" aria-hidden="true"></i> {$LNG.mu_planet_list}</a>
</header>
<div class="adm-tiles">
	<div class="adm-tile"><i class="bi bi-grid-3x3" aria-hidden="true"></i><span class="adm-tile-value">{$planet.fields}</span><span class="adm-tile-label">{$LNG.pa_fields}</span></div>
	<div class="adm-tile"><i class="bi bi-lightning-charge" aria-hidden="true"></i><span class="adm-tile-value">{$planet.energy}</span><span class="adm-tile-label">{$LNG.tech.911}</span></div>
	<div class="adm-tile"><i class="bi bi-thermometer-half" aria-hidden="true"></i><span class="adm-tile-value">{$planet.temp}</span><span class="adm-tile-label">{$LNG.pa_temp}</span></div>
	<div class="adm-tile" title="{$planet.updated}"><i class="bi bi-clock-history" aria-hidden="true"></i><span class="adm-tile-value">{$planet.ago}</span><span class="adm-tile-label">{$LNG.pa_seen}</span></div>
</div>
<div class="pa-tabs" role="tablist" data-tabs="{$tab|escape}">
	{foreach $groups as $g}<button type="button" role="tab" data-tab="{$g.key}"><i class="bi {if $g.key == 'build'}bi-building{elseif $g.key == 'fleet'}bi-rocket-takeoff{else}bi-shield{/if}" aria-hidden="true"></i> {$g.label}</button>{/foreach}
	<button type="button" role="tab" data-tab="stock"><i class="bi bi-box-seam" aria-hidden="true"></i> {$LNG.pa_resources}</button>
	<button type="button" role="tab" data-tab="more"><i class="bi bi-tools" aria-hidden="true"></i> {$LNG.pa_actions}</button>
</div>
{foreach $groups as $g}
<section data-panel="{$g.key}"><form method="post" action="{$act}save" data-changes><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="{$g.key}"><fieldset{if !$may_edit} disabled{/if}>
	<div class="adm-panel"><div class="pa-elements">
	{foreach $g.items as $e}<label class="pa-element{if $g.key != 'build'} is-wide{/if}{if $e.level == '0'} is-zero{/if}"><img src="{"./styles/theme/nextgen/"|cat:($e.id|ngimg)}" alt="" loading="lazy" width="44" height="44"><span>{$e.name}</span><input class="form-control" {if $g.key == 'build'}type="number" min="0" max="255"{else}inputmode="numeric"{/if} name="e[{$e.id}]" value="{$e.level}"></label>{/foreach}
	</div></div>
	{if $may_edit}<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
</fieldset></form></section>
{/foreach}
<section data-panel="stock"><form method="post" action="{$act}save" data-changes><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="stock"><fieldset{if !$may_edit} disabled{/if}>
	<div class="adm-panel"><h3>{$LNG.pa_resources}</h3><div class="pa-elements">
	{foreach $resources as $r}<label class="pa-element is-wide"><img src="{"./styles/theme/nextgen/"|cat:($r.id|ngimg)}" alt="" width="44" height="44"><span>{$r.name}<br><small>+{$r.hour} / h</small></span><input class="form-control" inputmode="numeric" name="{$r.column}" value="{$r.value}"></label>{/foreach}
	</div><h4 class="pa-gap">{$LNG.pa_debris}</h4><div class="pa-elements">
	<label class="pa-element is-wide"><img src="{"./styles/theme/nextgen/"|cat:(901|ngimg)}" alt="" width="44" height="44"><span>{$LNG.tech.901}</span><input class="form-control" inputmode="numeric" name="debris_metal" value="{$planet.debris_metal}"></label>
	<label class="pa-element is-wide"><img src="{"./styles/theme/nextgen/"|cat:(902|ngimg)}" alt="" width="44" height="44"><span>{$LNG.tech.902}</span><input class="form-control" inputmode="numeric" name="debris_crystal" value="{$planet.debris_crystal}"></label>
	</div></div>
	{if $may_edit}<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
</fieldset></form></section>
<section data-panel="more" class="adm-grid">
	<div class="adm-panel"><h3>{if $planet.moon}{$LNG.pa_moon}{else}{$LNG.pa_planet}{/if}</h3>
		<form class="adm-form" method="post" action="{$act}save"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="more"><fieldset{if !$may_edit} disabled{/if}>
			<label>{$LNG.pa_name}<input class="form-control" name="name" value="{$planet.name}" maxlength="20" required></label>
			<label>{$LNG.pa_fields_max}<input class="form-control" type="number" name="field_max" min="0" max="65535" value="{$planet.field_max}"></label>
			<label>{$LNG.pa_diameter}<input class="form-control" type="number" name="diameter" min="0" value="{$planet.diameter}"></label>
			{if $may_edit}<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
		</fieldset></form>
	</div>
	{foreach $queues as $queue}<div class="adm-panel"><h3>{$queue.label}</h3>
		{if $queue.items}<ul class="pa-list">{foreach $queue.items as $i}<li>{$i}</li>{/foreach}</ul>
		{if $may_edit}<form method="post" action="{$act}clearQueue" data-confirm="{$LNG.pa_sure_queue}"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="queue" value="{$queue.key}"><div class="adm-form-actions"><button class="btn" type="submit"><i class="bi bi-x-lg" aria-hidden="true"></i> {$LNG.pa_empty_queue}</button></div></form>{/if}
		{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
	</div>{/foreach}
	{if $may_edit}
	{if !$planet.moon}<div class="adm-panel"><h3>{$LNG.pa_move}</h3>
		<form class="adm-form" method="post" action="{$act}move"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_coords}<input class="form-control" name="coords" value="{$planet.coords}" pattern="\d+:\d+:\d+" required></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-arrows-move" aria-hidden="true"></i> {$LNG.pa_move}</button></div>
		</form>
	</div>{/if}
	{if !$planet.home}<div class="adm-panel is-danger"><h3><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</h3>
		<form class="adm-form" method="post" action="{$act}delete"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_delete_confirm|sprintf:$planet.name}<input class="form-control" name="confirm" autocomplete="off" required data-match="{$planet.name}"></label>
			<div class="adm-form-actions"><button class="btn is-danger" type="submit" disabled><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</button></div>
		</form>
	</div>{/if}
	{/if}
</section>
</div>
{/block}
