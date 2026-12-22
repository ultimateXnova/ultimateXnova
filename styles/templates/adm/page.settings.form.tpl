{block name="content"}
<div class="adm-page pa-settings" id="pa-settings" data-known="{$known|escape}">
<div class="pa-bar"><label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" data-filter="#pa-settings" placeholder="{$LNG.pa_search_setting}" aria-label="{$LNG.pa_search_setting}" autocomplete="off"></label></div>
<form method="post" action="admin.php?page={$address}&amp;mode=save" data-changes="all" autocomplete="off">
<input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="{$tab}">
<div class="pa-tabs" role="tablist" data-tabs="{$tab}">
	{foreach $tabs as $t}<button type="button" role="tab" data-tab="{$t.key}"><i class="bi {$t.icon}" aria-hidden="true"></i> {$t.label}</button>{/foreach}
</div>
{foreach $tabs as $t}
<section data-panel="{$t.key}" class="pa-panels">
	{if in_array($t.key, $live)}<div class="adm-panel is-full pa-live" data-live="{$t.key}"></div>{/if}
	{foreach $t.panels as $panel}
	<div class="adm-panel pa-group{if $panel.layout} is-full{/if}">
		<h3>{$panel.title}</h3>
		{if $panel.layout == 'elements'}
		<div class="pa-elements">{foreach $panel.fields as $f}<label class="pa-element{if $f.value == '0'} is-zero{/if}"><img src="{"./styles/theme/nextgen/"|cat:($f.id|ngimg)}" alt="" loading="lazy" width="44" height="44"><span>{$f.label}</span><input class="form-control" type="number" name="s[{$f.name}]" value="{$f.value}" min="0"{if $f.max} max="{$f.max}"{/if}></label>{/foreach}</div>
		{elseif $panel.layout == 'range'}
		<div class="pa-ranges">{foreach $panel.fields as $f}{if $f@index % 2 == 0}<div class="pa-range pa-field" data-top="{$f.top}"><b>{$f.title}</b>{else}<i aria-hidden="true">–</i>{/if}<input class="form-control" type="number" name="s[{$f.name}]" value="{$f.value}" min="1" max="{$f.max}" data-default="{$f.default}" aria-label="{$f.label}">{if $f@index % 2 == 1}</div>{/if}{/foreach}</div>
		{else}
		{foreach $panel.fields as $f}
		{if $f.type == 'bool'}
		<label class="pa-field is-switch"{if $f.info} title="{$f.info|escape}"{/if}><span>{$f.label}{if $f.info} <i class="bi bi-question-circle" aria-hidden="true"></i>{/if}</span><input type="hidden" name="s[{$f.name}]" value="0"><input type="checkbox" name="s[{$f.name}]" value="1"{if $f.on} checked{/if}{if $f.default !== null} data-default="{$f.default}"{/if}><i class="pa-switch" aria-hidden="true"></i></label>
		{elseif $f.type == 'ships'}
		<div class="pa-field is-tall"><span>{$f.label}</span><input type="hidden" name="s[{$f.name}][]" value=""><div class="pa-picks">{foreach $f.ships as $s}<label title="{$s.name}"><input type="checkbox" name="s[{$f.name}][]" value="{$s.id}"{if $s.on} checked{/if}><img src="{"./styles/theme/nextgen/"|cat:($s.id|ngimg)}" alt="{$s.name}" loading="lazy" width="52" height="52"></label>{/foreach}</div></div>
		{elseif $f.slide}
		<div class="pa-field has-slide"{if $f.info} title="{$f.info|escape}"{/if}><label for="s-{$f.name}">{$f.label}{if $f.info} <i class="bi bi-question-circle" aria-hidden="true"></i>{/if}</label>
			<input type="range" data-slide="{$f.stops}" data-unit="{$f.unit}" min="{$f.slide.0}" max="{$f.slide.1}" step="{$f.slide.2}" aria-label="{$f.label}">
			<span class="pa-unit"><input class="form-control" type="number" id="s-{$f.name}" name="s[{$f.name}]" value="{$f.value}" step="{if $f.type == 'float'}any{else}1{/if}" min="{$f.min}"{if $f.max !== ''} max="{$f.max}"{/if}{if $f.default !== null} data-default="{$f.default}"{/if} required>{if $f.unit}<em>{$f.unit}</em>{/if}</span></div>
		{else}
		<label class="pa-field{if $f.type == 'area'} is-tall{elseif $f.type != 'int' && $f.type != 'float'} is-text{/if}"{if $f.info} title="{$f.info|escape}"{/if}><span>{$f.label}{if $f.info} <i class="bi bi-question-circle" aria-hidden="true"></i>{/if}</span>
			{if $f.type == 'select'}<select class="form-control form-select" name="s[{$f.name}]">{html_options options=$f.options selected=$f.current}</select>
			{elseif $f.type == 'area'}<textarea class="form-control" name="s[{$f.name}]" rows="4" maxlength="{$f.len}">{$f.value}</textarea>
			{elseif $f.type == 'secret'}<input class="form-control" type="password" name="s[{$f.name}]" value="" maxlength="{$f.len}" autocomplete="new-password" placeholder="{if $f.set}{$LNG.pa_s_set}{/if}">
			{elseif $f.type == 'text'}<input class="form-control" type="text" name="s[{$f.name}]" value="{$f.value}" maxlength="{$f.len}">
			{else}<span class="pa-unit"><input class="form-control" type="number" name="s[{$f.name}]" value="{$f.value}" step="{if $f.type == 'float'}any{else}1{/if}" min="{$f.min}"{if $f.max !== ''} max="{$f.max}"{/if}{if $f.default !== null} data-default="{$f.default}"{/if} required>{if $f.unit}<em>{$f.unit}</em>{/if}</span>{/if}</label>
		{/if}
		{/foreach}
		{/if}
	</div>
	{/foreach}
	{if $t.defaults}<div class="pa-inline is-full"><button type="button" class="btn" data-defaults><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> {$LNG.pa_g_defaults}</button></div>{/if}
</section>
{/foreach}
<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save} <b data-count></b></button></div>
</form>
</div>
{/block}
