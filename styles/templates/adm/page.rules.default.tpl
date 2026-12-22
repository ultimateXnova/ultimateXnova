{block name="content"}
<div class="adm-page pa-file">
<div class="pa-tabs" role="tablist" data-tabs="{$tab}">
	{foreach $tabs as $t}<button type="button" role="tab" data-tab="{$t.key}"><i class="bi {$t.icon}" aria-hidden="true"></i> {$t.label}</button>{/foreach}
</div>
{foreach $lists as $l}
<section data-panel="{$l.key}">
<form method="post" action="admin.php?page=gameSettings&amp;mode=save" data-changes><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="{$l.key}">
	<div class="pa-scroll"><table class="pa-table pa-values"><thead><tr><th></th>{foreach $l.heads as $h}<th>{$h}</th>{/foreach}</tr></thead><tbody>
	{foreach $l.rows as $r}<tr><td><span class="pa-thing"><img src="{"./styles/theme/nextgen/"|cat:($r.id|ngimg)}" alt="" loading="lazy" width="36" height="36"> {$r.name}</span></td>
		{foreach $r.values as $column => $value}<td>{if $value !== null}<input class="form-control" type="number" step="any" min="0" name="v[{$r.id}][{$column}]" value="{$value}" aria-label="{$r.name}: {$l.heads[$value@index]}">{else}–{/if}</td>{/foreach}</tr>{/foreach}
	</tbody></table></div>
	<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save} <b data-count></b></button><button class="btn" type="submit" formaction="admin.php?page=gameSettings&amp;mode=restore" formnovalidate data-confirm="{$LNG.pa_g_sure}"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> {$LNG.pa_g_defaults}</button></div>
</form>
</section>
{/foreach}
{foreach $rules as $l}
<section data-panel="{$l.key}">
<form method="post" action="admin.php?page=gameSettings&amp;mode=saveRules" data-changes><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="tab" value="{$l.key}">
	<div class="adm-panel"><h3>{$LNG.pa_add}</h3><div class="pa-inline pa-newrule">
		<select class="form-control form-select" name="add_left" aria-label="{$LNG.pa_g_element}">{foreach $l.left as $o}<option value="{$o.0}">{$o.1}</option>{/foreach}</select><i class="bi bi-arrow-right" aria-hidden="true"></i>
		<select class="form-control form-select" name="add_right" aria-label="{if $l.key == 'require'}{$LNG.pa_g_needs}{else}{$LNG.pa_target}{/if}">{foreach $l.right as $o}<option value="{$o.0}">{$o.1}</option>{/foreach}</select>
		<input class="form-control" type="number" min="1" name="add_value" value="" placeholder="{if $l.key == 'require'}{$LNG.pa_g_level}{else}{$LNG.pa_g_shots}{/if}" aria-label="{if $l.key == 'require'}{$LNG.pa_g_level}{else}{$LNG.pa_g_shots}{/if}">
	</div></div>
	<div class="pa-scroll"><table class="pa-table pa-rules"><tbody>
	{foreach $l.rows as $r}<tr><td><span class="pa-thing"><img src="{"./styles/theme/nextgen/"|cat:($r.id|ngimg)}" alt="" loading="lazy" width="36" height="36"> {$r.name}</span></td>
		<td><div class="pa-rulelist">{foreach $r.list as $o}<label class="pa-element pa-rule"><span>{$o.name}</span><input class="form-control" type="number" min="0" name="r[{$r.id}][{$o.id}]" value="{$o.value}"><button type="button" class="pa-mini is-danger" data-zero title="{$LNG.pa_kick}" aria-label="{$LNG.pa_kick}: {$o.name}"><i class="bi bi-x-lg" aria-hidden="true"></i></button></label>{/foreach}</div></td></tr>{/foreach}
	</tbody></table></div>
	<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save} <b data-count></b></button><button class="btn" type="submit" formaction="admin.php?page=gameSettings&amp;mode=restore" formnovalidate data-confirm="{$LNG.pa_g_sure}"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> {$LNG.pa_g_defaults}</button></div>
</form>
</section>
{/foreach}
</div>
{/block}
