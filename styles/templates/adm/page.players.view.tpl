{block name="content"}
{assign var="act" value="admin.php?page=players&amp;id=`$player.id`&amp;mode="}
<div class="adm-page pa-file">
<header class="pa-head">
	<img src="./styles/theme/nextgen/planeten/s/{$player.image}.webp" alt="" width="84" height="84">
	<div class="pa-head-text">
		<h2><i class="pa-dot {$player.state}" aria-hidden="true"></i>{$player.name}</h2>
		<p>#{$player.id} · {if $player.tag}{$player.tag} · {/if}<a href="admin.php?page=planets&amp;q={$player.coords}">[{$player.coords}]</a>{if $player.ally} · {if $may_allies}<a href="admin.php?page=alliances&amp;mode=view&amp;id={$player.ally_id}">[{$player.ally}] {$player.ally_name}</a>{else}[{$player.ally}] {$player.ally_name}{/if}{/if}</p>
		<div>{include file="part.badges.tpl" badges=$player.badges}</div>
	</div>
	{if $may_ban}{if $player.banned}<form method="post" action="{$act}unban"><input type="hidden" name="token" value="{$adm_token}"><button class="btn" type="submit"><i class="bi bi-unlock" aria-hidden="true"></i> {$LNG.pa_unban}</button></form>{else}<a class="btn is-danger" href="{$act}view&amp;t=actions"><i class="bi bi-slash-circle" aria-hidden="true"></i> {$LNG.ipb_player}</a>{/if}{/if}
	<a class="btn" href="admin.php?page=players"><i class="bi bi-arrow-left" aria-hidden="true"></i> {$LNG.mu_user_list}</a>
</header>
{if $player.banned}<div class="alert alert-danger pa-ban"><i class="bi bi-slash-circle" aria-hidden="true"></i> <b>{$LNG.pa_banned}</b>{if $ban} · {$LNG.pa_until}: {$ban.until} · {$ban.by}, {$ban.since}{if $ban.reason}<br>{$ban.reason}{/if}{/if}</div>{/if}
<div class="adm-tiles">
	<div class="adm-tile"><i class="bi bi-trophy" aria-hidden="true"></i><span class="adm-tile-value">{$player.points}</span><span class="adm-tile-label">{$LNG.pa_points}{if $player.rank} · #{$player.rank}{/if}</span></div>
	<div class="adm-tile"><i class="bi bi-globe" aria-hidden="true"></i><span class="adm-tile-value">{$planets|count}</span><span class="adm-tile-label">{$LNG.pa_planets}</span></div>
	<div class="adm-tile"><i class="bi bi-gem" aria-hidden="true"></i><span class="adm-tile-value">{$player.dm}</span><span class="adm-tile-label">{$LNG.tech.921}</span></div>
	<div class="adm-tile" title="{$player.seen}"><i class="bi bi-clock-history" aria-hidden="true"></i><span class="adm-tile-value">{$player.ago}</span><span class="adm-tile-label">{$LNG.pa_seen}</span></div>
</div>
<div class="pa-tabs" role="tablist" data-tabs="{$tab|escape}">
	<button type="button" role="tab" data-tab="overview"><i class="bi bi-person-vcard" aria-hidden="true"></i> {$LNG.adm_grp_overview}</button>
	<button type="button" role="tab" data-tab="planets"><i class="bi bi-globe" aria-hidden="true"></i> {$LNG.pa_planets} <b>{$planets|count}</b></button>
	<button type="button" role="tab" data-tab="levels"><i class="bi bi-lightbulb" aria-hidden="true"></i> {$LNG.pa_levels}</button>
	<button type="button" role="tab" data-tab="fleets"><i class="bi bi-send" aria-hidden="true"></i> {$LNG.pa_fleets} <b>{$fleets|count}</b></button>
	<button type="button" role="tab" data-tab="history"><i class="bi bi-journal-text" aria-hidden="true"></i> {$LNG.pa_history} <b>{$history|count}</b></button>
	<button type="button" role="tab" data-tab="actions"><i class="bi bi-tools" aria-hidden="true"></i> {$LNG.pa_actions}</button>
</div>

<section data-panel="overview" class="adm-grid">
	<div class="adm-panel">
		<h3><i class="bi bi-person-vcard" aria-hidden="true"></i> {$LNG.pa_account}</h3>
		<form class="adm-form" method="post" action="{$act}saveAccount"><input type="hidden" name="token" value="{$adm_token}">
			<fieldset{if !$may_edit} disabled{/if}>
			<label>{$LNG.adm_username}<input class="form-control" name="name" value="{$player.name}" maxlength="32" required></label>
			<label>{$LNG.pa_mail}<input class="form-control" type="email" name="email" value="{$player.email}" maxlength="64"></label>
			<label>{$LNG.pa_mail_2}<input class="form-control" type="email" name="email_2" value="{$player.email_2}" maxlength="64"></label>
			<label>{$LNG.pa_lang}<select class="form-control" name="lang">{html_options options=$langs selected=$player.lang}</select></label>
			{if $may_edit}<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
			</fieldset>
		</form>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-toggles" aria-hidden="true"></i> {$LNG.pa_state}</h3>
		<div class="pa-flags">
		{foreach $flags as $flag}
		<form method="post" action="{$act}saveFlag"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="flag" value="{$flag.0}"><input type="hidden" name="on" value="{if $flag.2}0{else}1{/if}">
			<button type="submit" class="pa-flag{if $flag.2} is-on{/if}" aria-pressed="{if $flag.2}true{else}false{/if}"{if !$may_edit} disabled{/if}><span class="pa-switch" aria-hidden="true"></span><span>{$flag.1}{if $flag.3}<small>{$flag.3}</small>{/if}</span></button>
		</form>
		{/foreach}
		</div>
		<h4>{$LNG.pa_signin}</h4>
		<dl class="pa-facts">
			<dt>{$LNG.pa_joined}</dt><dd>{$player.joined}</dd>
			<dt>{$LNG.pa_seen}</dt><dd>{$player.seen}</dd>
			<dt>{$LNG.pa_ip_last}</dt><dd>{if $player.ip}<a href="admin.php?page=players&amp;f=all&amp;q={$player.ip|escape:'url'}">{$player.ip}</a>{else}–{/if}</dd>
			<dt>{$LNG.pa_ip_reg}</dt><dd>{if $player.ip_reg}<a href="admin.php?page=players&amp;f=all&amp;q={$player.ip_reg|escape:'url'}">{$player.ip_reg}</a>{else}–{/if}</dd>
			{foreach $links as $link}<dt>{$link.0}</dt><dd>{$link.1|default:'✓'} <small>{$link.2}</small></dd>{/foreach}
		</dl>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-bar-chart" aria-hidden="true"></i> {$LNG.pa_points}</h3>
		<div class="pa-bars">{foreach $bars as $bar}<div><span>{$bar.0}{if $bar.2} <small>#{$bar.2}</small>{/if}</span><b>{$bar.1}</b><i style="width:{$bar.3}%"></i></div>{/foreach}</div>
		<dl class="pa-facts"><dt>{$LNG.pa_wins}</dt><dd>{$player.wins}</dd><dt>{$LNG.pa_losses}</dt><dd>{$player.losses}</dd><dt>{$LNG.pa_draws}</dt><dd>{$player.draws}</dd></dl>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-diagram-3" aria-hidden="true"></i> {$LNG.pa_related}</h3>
		{if $related}<ul class="pa-list">
		{foreach $related as $r}<li><i class="pa-dot {$r.state}" aria-hidden="true"></i>{if $r.here}<a href="admin.php?page=players&amp;mode=view&amp;id={$r.id}">{$r.name}</a>{else}<a href="admin.php?page=players&amp;mode=view&amp;id={$r.id}&amp;uni={$r.uni}">{$r.name}</a> <small>{$LNG.adm_dash_universe} {$r.uni}</small>{/if}
			<span class="pa-tag {if $r.why == 'ip'}is-warn{else}is-info{/if}">{if $r.why == 'ip'}{$LNG.pa_same_ip}{else}{$LNG.pa_same_account}{/if}</span><small>{$r.ago}</small></li>{/foreach}
		</ul>{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
	</div>
</section>

<section data-panel="planets">
	<div class="pa-cards">
	{foreach $planets as $p}
	<{if $may_planets}a href="admin.php?page=planets&amp;mode=edit&amp;id={$p.id}"{else}div{/if} class="pa-planet{if $p.gone} is-gone{/if}">
		<img src="./styles/theme/nextgen/planeten/s/{$p.image}.webp" alt="" loading="lazy" width="72" height="72">
		<div><b>{$p.name}</b> <span>[{$p.coords}]</span>{if $p.home} <span class="pa-tag is-info"><i class="bi bi-house-fill" aria-hidden="true"></i></span>{/if}{if $p.moon} <span class="pa-tag is-muted"><i class="bi bi-moon-fill" aria-hidden="true"></i></span>{/if}{if $p.busy} <span class="pa-tag is-warn"><i class="bi bi-hammer" aria-hidden="true"></i></span>{/if}
		<small>{$LNG.pa_fields}: {$p.fields}</small>
		<ul><li title="{$LNG.tech.901}"><i class="pa-res is-901"></i>{$p.metal}</li><li title="{$LNG.tech.902}"><i class="pa-res is-902"></i>{$p.crystal}</li><li title="{$LNG.tech.903}"><i class="pa-res is-903"></i>{$p.deuterium}</li></ul></div>
	</{if $may_planets}a{else}div{/if}>
	{/foreach}
	</div>
</section>

<section data-panel="levels">
	<form method="post" action="{$act}saveLevels" data-changes><input type="hidden" name="token" value="{$adm_token}"><fieldset{if !$may_edit} disabled{/if}>
	{foreach $levels as $group}
	<div class="adm-panel"><h3>{$group.label}</h3><div class="pa-elements">
		{foreach $group.items as $e}<label class="pa-element{if !$e.level} is-zero{/if}"><img src="{"./styles/theme/nextgen/"|cat:($e.id|ngimg)}" alt="" loading="lazy" width="44" height="44"><span>{$e.name}</span><input class="form-control" type="number" min="0" max="255" name="level[{$e.id}]" value="{$e.level}"></label>{/foreach}
	</div></div>
	{/foreach}
	{if $may_edit}<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
	</fieldset></form>
</section>

<section data-panel="fleets">
	{if $fleets}<div class="pa-scroll"><table class="pa-table"><thead><tr><th>{$LNG.pa_mission}</th><th>{$LNG.pa_from}</th><th>{$LNG.pa_to}</th><th>{$LNG.pa_ships}</th><th>{$LNG.pa_arrival}</th></tr></thead><tbody>
	{foreach $fleets as $f}<tr><td><span class="pa-tag {if $f.own}is-info{else}is-warn{/if}">{$f.mission}</span>{if $f.back} <i class="bi bi-arrow-return-left" aria-hidden="true"></i>{/if}</td>
		<td>[{$f.from}]<small>{if $f.owner_id}<a href="admin.php?page=players&amp;mode=view&amp;id={$f.owner_id}">{$f.owner}</a>{/if}</small></td>
		<td>[{$f.to}]<small>{if $f.target_id}<a href="admin.php?page=players&amp;mode=view&amp;id={$f.target_id}">{$f.target}</a>{/if}</small></td>
		<td class="is-num">{$f.ships}</td><td>{$f.arrival}</td></tr>{/foreach}
	</tbody></table></div>{else}<p class="adm-empty">{$LNG.pa_no_fleets}</p>{/if}
</section>

<section data-panel="history">
	{if $history}<ol class="pa-history">
	{foreach $history as $h}<li><time>{$h.time}</time> <b>{$h.admin}</b>{if $h.planet} <span>{$h.planet}</span>{/if}
		<ul>{foreach $h.changes as $c}<li>{$c.0}: <del>{$c.1}</del> <i class="bi bi-arrow-right" aria-hidden="true"></i> <ins>{$c.2}</ins></li>{/foreach}</ul></li>{/foreach}
	</ol>{else}<p class="adm-empty">{$LNG.pa_none}</p>{/if}
</section>

<section data-panel="actions" class="adm-grid">
	{if $may_ban}
	<div class="adm-panel">
		<h3><i class="bi bi-slash-circle" aria-hidden="true"></i> {$LNG.pa_ban}</h3>
		<form class="adm-form" method="post" action="{$act}ban"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_duration}<select class="form-control" name="hours">{html_options options=$durations selected=24}</select></label>
			<label>{$LNG.pa_reason}<textarea class="form-control" name="reason" rows="2" maxlength="500">{if $ban}{$ban.reason}{/if}</textarea></label>
			<label class="adm-check"><input type="checkbox" name="vacation" value="1"> {$LNG.pa_ban_vacation}</label>
			<div class="adm-form-actions"><button class="btn is-danger" type="submit"><i class="bi bi-slash-circle" aria-hidden="true"></i> {$LNG.pa_ban}</button></div>
		</form>
		{if $player.banned}<form method="post" action="{$act}unban"><input type="hidden" name="token" value="{$adm_token}"><button class="btn" type="submit"><i class="bi bi-unlock" aria-hidden="true"></i> {$LNG.pa_unban}</button></form>{/if}
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-shield-x" aria-hidden="true"></i> {$LNG.ipb_add}</h3>
		<form class="adm-form" method="post" action="admin.php?page=players&amp;mode=banIp"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.ipb_address}<input class="form-control" name="ip" value="{$player.ip}" maxlength="50" autocomplete="off" required></label>
			<label>{$LNG.pa_duration}<select class="form-control" name="hours">{html_options options=$durations selected=168}</select></label>
			<label>{$LNG.pa_reason}<input class="form-control" name="reason" maxlength="200"></label>
			<div class="adm-form-actions"><button class="btn is-danger" type="submit"><i class="bi bi-shield-x" aria-hidden="true"></i> {$LNG.pa_ban}</button></div>
		</form>
	</div>
	{/if}
	{if $may_edit}
	<div class="adm-panel">
		<h3><i class="bi bi-envelope" aria-hidden="true"></i> {$LNG.pa_message}</h3>
		<form class="adm-form" method="post" action="{$act}message"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_subject}<input class="form-control" name="subject" maxlength="200"></label>
			<label>{$LNG.pa_text}<textarea class="form-control" name="text" rows="4" required></textarea></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-send" aria-hidden="true"></i> {$LNG.pa_send}</button></div>
		</form>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-gem" aria-hidden="true"></i> {$LNG.tech.921}: {$player.dm}</h3>
		<form class="adm-form" method="post" action="{$act}darkmatter"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_amount}<input class="form-control" name="amount" inputmode="numeric" required></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit" name="way" value="give"><i class="bi bi-plus-lg" aria-hidden="true"></i> {$LNG.pa_give}</button><button class="btn" type="submit" name="way" value="take"><i class="bi bi-dash-lg" aria-hidden="true"></i> {$LNG.pa_take}</button></div>
		</form>
	</div>
	<div class="adm-panel">
		<h3><i class="bi bi-key" aria-hidden="true"></i> {$LNG.pa_password}</h3>
		<form class="adm-form" method="post" action="{$act}savePassword"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_password_new}<input class="form-control" type="text" name="password" autocomplete="off" required><small>{$pw_hint}</small></label>
			<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>
		</form>
		<form method="post" action="{$act}signOut"><input type="hidden" name="token" value="{$adm_token}"><button class="btn" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> {$LNG.pa_signout}</button></form>
	</div>
	{/if}
	{if $may_delete}
	<div class="adm-panel is-danger">
		<h3><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</h3>
		<form class="adm-form" method="post" action="{$act}delete"><input type="hidden" name="token" value="{$adm_token}">
			<label>{$LNG.pa_delete_confirm|sprintf:$player.name}<input class="form-control" name="confirm" autocomplete="off" required data-match="{$player.name}"></label>
			<div class="adm-form-actions"><button class="btn is-danger" type="submit" disabled><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.pa_delete}</button></div>
		</form>
	</div>
	{/if}
	{if !$may_ban && !$may_edit && !$may_delete}<p class="adm-empty">{$LNG.pa_no_right}</p>{/if}
</section>
</div>
{/block}
