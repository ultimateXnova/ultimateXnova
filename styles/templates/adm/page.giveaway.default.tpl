{block name="content"}
<div class="adm-page pa-file">
<form method="post" action="admin.php?page=giveaway&amp;mode=send" data-changes="all" data-confirm="{$LNG.pa_gift_sure}"><input type="hidden" name="token" value="{$adm_token}">
	<div class="adm-panel"><h3>{$LNG.pa_gift_for}</h3><div class="pa-flags">
		<label class="pa-field is-switch"><span>{$LNG.pa_planets}</span><input type="checkbox" name="planet" value="1" checked><i class="pa-switch" aria-hidden="true"></i></label>
		<label class="pa-field is-switch"><span>{$LNG.pa_moons}</span><input type="checkbox" name="moon" value="1"><i class="pa-switch" aria-hidden="true"></i></label>
		<label class="pa-field is-switch"><span>{$LNG.pa_gift_home}</span><input type="checkbox" name="home" value="1" checked><i class="pa-switch" aria-hidden="true"></i></label>
		<label class="pa-field is-switch"><span>{$LNG.pa_gift_active}</span><input type="checkbox" name="active" value="1"><i class="pa-switch" aria-hidden="true"></i></label>
		<label class="pa-field is-switch"><span>{$LNG.pa_gift_bots}</span><input type="checkbox" name="bots" value="1"><i class="pa-switch" aria-hidden="true"></i></label>
	</div></div>
	{foreach $groups as $g}<div class="adm-panel"><h3>{$g.label}</h3><div class="pa-elements">
		{foreach $g.items as $e}<label class="pa-element is-zero"><img src="{"./styles/theme/nextgen/"|cat:($e.id|ngimg)}" alt="" loading="lazy" width="44" height="44"><span>{$e.name}</span><input class="form-control" inputmode="numeric" name="element_{$e.id}" value="" placeholder="0"></label>{/foreach}
	</div></div>{/foreach}
	<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-gift" aria-hidden="true"></i> {$LNG.pa_gift_send}</button></div>
</form>
</div>
{/block}
