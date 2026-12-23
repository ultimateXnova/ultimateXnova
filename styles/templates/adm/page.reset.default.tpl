{block name="content"}
<div class="adm-page">
<form method="post" action="admin.php?page=reset&amp;mode=send" class="pa-reset" data-confirm="{$LNG.pa_reset_sure}"><input type="hidden" name="token" value="{$adm_token}">
	<div class="adm-grid">
	{foreach $groups as $g}<div class="adm-panel"><h3>{$g.label}</h3>
		{foreach $g.options as $name => $label}<label class="pa-field is-switch"><span>{$label}</span><input type="checkbox" name="do[]" value="{$name}"><i class="pa-switch" aria-hidden="true"></i></label>{/foreach}
	</div>{/foreach}
	</div>
	<div class="adm-panel is-danger"><h3><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$LNG.pa_nav_reset}</h3><div class="adm-form">
		<label>{$LNG.pa_reset_confirm|sprintf:$uni}<input class="form-control" name="confirm" autocomplete="off" required data-match="{$uni}"></label>
		<div class="adm-form-actions"><button class="btn is-danger" type="submit" disabled><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> {$LNG.pa_nav_reset}</button></div>
	</div></div>
</form>
</div>
{/block}
