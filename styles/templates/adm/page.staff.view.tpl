{block name="content"}
{assign var="act" value="admin.php?page=staff&amp;id=`$member.id`&amp;mode="}
<div class="adm-page pa-file">
<header class="pa-head"><div class="pa-head-text"><h2>{$member.name}</h2><p>#{$member.id} · <a href="admin.php?page=players&amp;mode=view&amp;id={$member.id}&amp;uni={$member.uni}">{$LNG.pa_open_player}</a></p></div>
	<a class="btn" href="admin.php?page=staff"><i class="bi bi-arrow-left" aria-hidden="true"></i> {$LNG.pa_nav_staff}</a></header>
<form method="post" action="{$act}save"><input type="hidden" name="token" value="{$adm_token}"><fieldset{if $member.fixed} disabled{/if}>
	<div class="adm-panel"><div class="adm-form"><label>{$LNG.pa_rank}<select class="form-control" name="level" id="pa-rank">{html_options options=$ranks selected=$member.level}</select></label></div></div>
	<p class="adm-empty" id="pa-all-rights"{if $member.level != 3} hidden{/if}>{$LNG.pa_all_rights}</p>
	<div class="adm-grid" id="pa-rights"{if $member.level == 3} hidden{/if}>
	{foreach $groups as $g}<div class="adm-panel pa-right-group"><h3><i class="bi {$g.icon}" aria-hidden="true"></i> {$g.label}<button class="pa-mini" type="button" data-all title="{$LNG.pa_all}" aria-label="{$LNG.pa_all}"><i class="bi bi-check2-all" aria-hidden="true"></i></button></h3>
		{foreach $g.rights as $right => $label}<label class="adm-check"><input type="checkbox" name="r[{$right|escape}]" value="1"{if isset($stored[$right])} checked{/if}> {$label}</label>{/foreach}</div>{/foreach}
	</div>
	{if !$member.fixed}<div class="pa-savebar"><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button></div>{/if}
</fieldset></form>
{if !$member.fixed}<form method="post" action="{$act}remove" data-confirm="{$LNG.pa_sure_staff}"><input type="hidden" name="token" value="{$adm_token}"><button class="btn is-danger" type="submit"><i class="bi bi-person-dash" aria-hidden="true"></i> {$LNG.pa_staff_remove}</button></form>{/if}
</div>
<script>
(function () {
	var rank = document.getElementById('pa-rank');
	rank.addEventListener('change', function () { document.getElementById('pa-rights').hidden = rank.value === '3'; document.getElementById('pa-all-rights').hidden = rank.value !== '3'; });
	document.querySelectorAll('.pa-right-group [data-all]').forEach(function (b) {
		b.addEventListener('click', function () {
			var boxes = [].slice.call(b.closest('.pa-right-group').querySelectorAll('input[type=checkbox]')), on = boxes.some(function (x) { return !x.checked; });
			boxes.forEach(function (x) { x.checked = on; });
		});
	});
})();
</script>
{/block}
