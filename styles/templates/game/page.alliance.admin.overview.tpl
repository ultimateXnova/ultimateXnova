{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}
{if $aa_saved}<div class="ng-aa-flash" role="status"><i class="bi bi-check2-circle" aria-hidden="true"></i>{$LNG.aa_saved}</div>{/if}

<form action="game.php?page=alliance&amp;mode=admin" method="post" class="ng-aa-form">
<input type="hidden" name="textMode" value="{$textMode}">
<input type="hidden" name="send" value="1">

<section class="ng-ally-card">
	<h2><i class="bi bi-file-text" aria-hidden="true"></i>{$LNG.al_texts}</h2>
	<div class="ng-aa-seg" role="tablist">
		{foreach $aa_text_modes as $mk => $ml}
		<a role="tab" href="game.php?page=alliance&amp;mode=admin&amp;textMode={$mk}"{if $textMode == $mk} class="is-active" aria-selected="true"{else} aria-selected="false"{/if}>{$ml}</a>
		{/foreach}
	</div>
	<div class="ng-bb" data-bb>
		<div class="ng-bb-bar" role="toolbar" aria-label="{$LNG.al_texts}">
			<button type="button" data-bb-tag="b" title="{$LNG.aa_ed_b}" aria-label="{$LNG.aa_ed_b}"><i class="bi bi-type-bold" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="i" title="{$LNG.aa_ed_i}" aria-label="{$LNG.aa_ed_i}"><i class="bi bi-type-italic" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="u" title="{$LNG.aa_ed_u}" aria-label="{$LNG.aa_ed_u}"><i class="bi bi-type-underline" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="s" title="{$LNG.aa_ed_s}" aria-label="{$LNG.aa_ed_s}"><i class="bi bi-type-strikethrough" aria-hidden="true"></i></button>
			<span class="ng-bb-sep"></span>
			<button type="button" data-bb-tag="color" data-bb-ask="#c4b5fd" title="{$LNG.aa_ed_color}" aria-label="{$LNG.aa_ed_color}"><i class="bi bi-palette" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="quote" title="{$LNG.aa_ed_quote}" aria-label="{$LNG.aa_ed_quote}"><i class="bi bi-quote" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="list" data-bb-list title="{$LNG.aa_ed_list}" aria-label="{$LNG.aa_ed_list}"><i class="bi bi-list-ul" aria-hidden="true"></i></button>
			<span class="ng-bb-sep"></span>
			<button type="button" data-bb-tag="url" data-bb-ask="https://" title="{$LNG.aa_ed_url}" aria-label="{$LNG.aa_ed_url}"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>
			<button type="button" data-bb-tag="img" data-bb-wrapask="https://" title="{$LNG.aa_ed_img}" aria-label="{$LNG.aa_ed_img}"><i class="bi bi-image" aria-hidden="true"></i></button>
		</div>
		<textarea name="text" id="text" rows="12" aria-label="{$aa_text_modes[$textMode]}">{$text nofilter}</textarea>
	</div>
</section>

<section class="ng-ally-card">
	<h2><i class="bi bi-gear" aria-hidden="true"></i>{$LNG.al_manage_options}</h2>
	<div class="ng-aa-grid">
		<label><span>{$LNG.al_tag}</span><input type="text" name="ally_tag" value="{$ally_tag}" maxlength="8" required></label>
		<label><span>{$LNG.al_name}</span><input type="text" name="ally_name" value="{$ally_name}" maxlength="30" required></label>
		<label><span>{$LNG.al_manage_founder_rank}</span><input type="text" name="owner_range" value="{$ally_owner_range}" maxlength="32"></label>
		<label class="is-half"><span>{$LNG.al_web_site}</span><input type="url" name="web" value="{$ally_web}" placeholder="https://"></label>
		<label class="is-half"><span>{$LNG.al_manage_image}</span><input type="url" name="image" value="{$ally_image}" placeholder="https://"></label>
	</div>

	<h3><i class="bi bi-shield" aria-hidden="true"></i>{$LNG.al_emblem}</h3>
	<div class="ng-emblem-field" style="--emblem:{$emblem_colors[$emblem_now.1]}">
		<div class="ng-emblem-pick">
			<label class="is-none"><input type="radio" name="emblem" value=""{if $emblem_now.0 == ''} checked{/if}><span><i class="bi bi-slash-circle" aria-hidden="true"></i></span></label>
			{foreach $emblem_motifs as $ek => $esvg}<label title="{$ek}"><input type="radio" name="emblem" value="{$ek}"{if $emblem_now.0 == $ek} checked{/if}><span>{$esvg nofilter}</span></label>{/foreach}
		</div>
		<div class="ng-emblem-colors">
			{foreach $emblem_colors as $ck => $chex}<label style="--c:{$chex}" title="{$ck}"><input type="radio" name="emblem_color" value="{$ck}"{if $emblem_now.1 == $ck} checked{/if} onchange="this.closest('.ng-emblem-field').style.setProperty('--emblem', '{$chex}')"><span></span></label>{/foreach}
		</div>
	</div>

	<h3><i class="bi bi-person-plus" aria-hidden="true"></i>{$LNG.al_manage_requests}</h3>
	<div class="ng-aa-grid">
		<label><span>{$LNG.al_manage_requests}</span>{html_options name=request_notallow options=$RequestSelector selected=$ally_request_notallow}</label>
		<label><span>{$LNG.al_set_max_members}</span><span class="ng-aa-inline"><em>{$ally_members} /</em><input type="number" min="{$ally_members}" name="ally_max_members" value="{$ally_max_members}"></span></label>
		<label><span>{$LNG.al_manage_request_min_points}</span><input type="number" min="0" name="request_min_points" value="{$ally_request_min_points}"></label>
	</div>

	<h3><i class="bi bi-eye" aria-hidden="true"></i>{$LNG.aa_visibility}</h3>
	<div class="ng-aa-grid">
		<label class="is-half"><span>{$LNG.al_view_stats}</span>{html_options name=stats options=$YesNoSelector selected=$ally_stats_data}</label>
		<label class="is-half"><span>{$LNG.al_view_diplo}</span>{html_options name=diplo options=$YesNoSelector selected=$ally_diplo_data}</label>
	</div>
	<fieldset class="ng-aa-events">
		<legend>{$LNG.al_view_events}</legend>
		{foreach $available_events as $eid => $mission}
		<label><input type="checkbox" name="events[]" value="{$eid}"{if isset($aa_events_sel[$eid])} checked{/if}><span>{$mission}</span></label>
		{/foreach}
	</fieldset>
</section>

<div class="ng-aa-save">
	<button type="reset" class="ng-aa-btn is-ghost"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>{$LNG.al_circular_reset}</button>
	<button type="submit" class="ng-aa-btn"><i class="bi bi-check2" aria-hidden="true"></i>{$LNG.al_save}</button>
</div>
</form>

{if $AllianceOwner}
<section class="ng-ally-card ng-aa-danger">
	<h2><i class="bi bi-exclamation-octagon" aria-hidden="true"></i>{$LNG.aa_danger}</h2>
	<div class="ng-aa-danger-row">
		<div><b>{$LNG.al_transfer_alliance}</b></div>
		<a class="ng-aa-btn is-ghost" href="game.php?page=alliance&amp;mode=admin&amp;action=transfer"><i class="bi bi-arrow-left-right" aria-hidden="true"></i>{$LNG.al_continue}</a>
	</div>
	<div class="ng-aa-danger-row">
		<div><b>{$LNG.al_disolve_alliance}</b></div>
		<form action="game.php?page=alliance&amp;mode=admin&amp;action=close" method="post">
			<button type="submit" class="ng-aa-btn is-danger" onclick="return confirm('{$LNG.al_close_ally|escape:'javascript'}');"><i class="bi bi-trash3" aria-hidden="true"></i>{$LNG.al_disolve_alliance}</button>
		</form>
	</div>
</section>
{/if}
</div>
<script>
// small BBCode helper of our own: wraps the selection in the tag of the button
(function () {
	document.querySelectorAll('[data-bb]').forEach(function (box) {
		var area = box.querySelector('textarea');
		box.querySelectorAll('[data-bb-tag]').forEach(function (b) {
			b.addEventListener('click', function () {
				var tag = b.dataset.bbTag, s = area.selectionStart, e = area.selectionEnd, sel = area.value.slice(s, e), open = '[' + tag + ']', close = '[/' + tag + ']';
				if (b.hasAttribute('data-bb-ask')) {
					var v = window.prompt(b.title, b.dataset.bbAsk);
					if (v === null || v === '' || v === b.dataset.bbAsk) return;
					open = '[' + tag + '=' + v.replace(/[\[\]]/g, '') + ']';
					if (!sel) sel = v;
				} else if (b.hasAttribute('data-bb-wrapask') && !sel) {
					var u = window.prompt(b.title, b.dataset.bbWrapask);
					if (!u || u === b.dataset.bbWrapask) return;
					sel = u.replace(/[\[\]]/g, '');
				} else if (b.hasAttribute('data-bb-list')) {
					sel = (sel || ' ').split('\n').map(function (l) { return '[*]' + l; }).join('\n');
					open = '[list]\n'; close = '\n[/list]';
				}
				area.setRangeText(open + sel + close, s, e, 'end');
				area.focus();
			});
		});
	});
})();
</script>
{/block}
