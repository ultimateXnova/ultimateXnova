{block name="content"}
{assign var="act" value="admin.php?page=alliances&amp;id=`$ally.id`&amp;mode="}
<div class="adm-page pa-file">
<header class="pa-head">
	<div class="pa-head-text"><h2>[{$ally.tag}] {$ally.name}</h2><p>#{$ally.id} · {$LNG.pa_founded}: {$ally.founded}</p></div>
	<a class="btn" href="admin.php?page=alliances"><i class="bi bi-arrow-left" aria-hidden="true"></i> {$LNG.pa_nav_alliances}</a>
</header>
<div class="adm-tiles">
	<div class="adm-tile"><i class="bi bi-trophy" aria-hidden="true"></i><span class="adm-tile-value">{$ally.points}</span><span class="adm-tile-label">{$LNG.pa_points}{if $ally.rank} · #{$ally.rank}{/if}</span></div>
	<div class="adm-tile"><i class="bi bi-people" aria-hidden="true"></i><span class="adm-tile-value">{$members|count}</span><span class="adm-tile-label">{$LNG.pa_members}</span></div>
</div>
<div class="adm-grid">
	<div class="adm-panel"><h3><i class="bi bi-flag" aria-hidden="true"></i> {$LNG.pa_alliance}</h3>
		<form class="adm-form" method="post" action="{$act}save"><input type="hidden" name="token" value="{$adm_token}"><fieldset{if !$may_edit} disabled{/if}>
			<label>{$LNG.pa_name}<input class="form-control" name="name" value="{$ally.name}" maxlength="50" required></label>
			<label>{$LNG.pa_tag}<input class="form-control" name="tag" value="{$ally.tag}" maxlength="20" required></label>
			<label>{$LNG.pa_log_owner}<select class="form-control" name="owner">{if !isset($leaders[$ally.owner])}<option value="0">–</option>{/if}{html_options options=$leaders selected=$ally.owner}</select></label>
			<label>{$LNG.pa_web}<input class="form-control" type="url" name="web" value="{$ally.web}" maxlength="255"></label>
			<label>{$LNG.pa_about}<textarea class="form-control" name="about" rows="4">{$ally.about}</textarea></label>
			<label>{$LNG.pa_internal}<textarea class="form-control" name="text" rows="4">{$ally.text}</textarea></label>
			<label>{$LNG.pa_request}<textarea class="form-control" name="request" rows="3" maxlength="1000">{$ally.request}</textarea></label>
			<label class="adm-check"><input type="checkbox" name="closed" value="1"{if $ally.closed} checked{/if}> {$LNG.pa_closed}</label>
			{if $may_edit}<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
		</fieldset></form>
	</div>
	<div class="adm-panel"><h3><i class="bi bi-people" aria-hidden="true"></i> {$LNG.pa_members}</h3>
		<ul class="pa-list">{foreach $members as $m}<li><i class="pa-dot {$m.state}" aria-hidden="true"></i><span class="pa-list-main">{if $may_players}<a href="admin.php?page=players&amp;mode=view&amp;id={$m.id}">{$m.name}</a>{else}<b>{$m.name}</b>{/if}{if $m.owner} <span class="pa-tag is-info">{$LNG.pa_log_owner}</span>{elseif $m.rank} <span class="pa-tag is-muted">{$m.rank}</span>{/if}<small>{$m.points} · {$m.since}</small></span><small>{$m.ago}</small>
			{if $may_edit && !$m.owner}<form method="post" action="{$act}kick" data-confirm="{$LNG.pa_sure_kick}"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="user" value="{$m.id}"><button class="pa-mini is-danger" type="submit" title="{$LNG.pa_kick}" aria-label="{$LNG.pa_kick}"><i class="bi bi-person-dash" aria-hidden="true"></i></button></form>{/if}</li>{/foreach}</ul>
		{if $may_edit}<form class="pa-inline" method="post" action="{$act}addMember"><input type="hidden" name="token" value="{$adm_token}"><input class="form-control" name="player" placeholder="{$LNG.pa_name_or_id}" aria-label="{$LNG.pa_player}" required><button class="btn" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.pa_add}</button></form>{/if}
	</div>
	{if $may_edit}<div class="adm-panel is-danger"><h3><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</h3>
		<form class="adm-form" method="post" action="{$act}delete"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_delete_confirm|sprintf:$ally.tag}<input class="form-control" name="confirm" autocomplete="off" required data-match="{$ally.tag}"></label>
			<div class="adm-form-actions"><button class="btn is-danger" type="submit" disabled><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</button></div>
		</form></div>{/if}
</div>
</div>
{/block}
