{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.adm_unis_title}</h2>
</div>
{if $saved}<div class="alert alert-success">{$LNG.adm_unis_saved}</div>{/if}

<form action="admin.php?page=universe&amp;mode=rename" method="post" class="adm-panel adm-unis">
	<table class="adm-unis-table">
		<thead><tr><th>#</th><th>{$LNG.adm_unis_name}</th><th>{$LNG.adm_unis_players}</th><th>{$LNG.adm_unis_active}</th><th>{$LNG.adm_unis_state}</th><th></th></tr></thead>
		<tbody>
		{foreach $universes as $u}
			<tr>
				<td><span class="adm-unis-id">{$u.uni}</span></td>
				<td><input class="form-control" type="text" name="uni_name[{$u.uni}]" value="{$u.uni_name|escape}" maxlength="60" required aria-label="{$LNG.adm_unis_name} {$u.uni}"></td>
				<td>{$u.players}</td>
				<td>{$u.active}</td>
				<td>{if $u.game_disable}<span class="adm-badge is-warn">{$LNG.adm_unis_closed}</span>{else}<span class="adm-badge is-ok">{$LNG.adm_unis_open}</span>{/if}{if $u.uni == $root_uni} <span class="adm-badge is-muted">{$LNG.adm_unis_main}</span>{/if}</td>
				<td><a class="btn adm-unis-set" href="admin.php?page=universe&amp;uni={$u.uni}"><i class="bi bi-sliders" aria-hidden="true"></i> {$LNG.adm_unis_settings}</a></td>
			</tr>
		{/foreach}
		</tbody>
	</table>
	<div class="adm-unis-foot">
		<button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.adm_unis_save}</button>
	</div>
</form>

<form action="admin.php?page=universe&amp;mode=sendCreate" method="post" class="adm-unis-new" onsubmit="return confirm('{$LNG.adm_unis_create_q|escape:"javascript"}')">
	<button type="submit" class="btn"><i class="bi bi-plus-circle" aria-hidden="true"></i> {$LNG.mu_create_universe}</button>
</form>
</div>
{/block}
