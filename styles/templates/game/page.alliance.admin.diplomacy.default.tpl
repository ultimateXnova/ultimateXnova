{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<div class="ng-aa-cols">
<section class="ng-ally-card">
	<h2><i class="bi bi-flag" aria-hidden="true"></i>{$LNG.al_diplo_head}</h2>
	<div class="ng-aa-pacts">
	{foreach $diploList.0 as $lvl => $allies}
		<div class="ng-aa-pact is-l{$lvl}">
			<h3><i class="bi {$diploIcons[$lvl]}" aria-hidden="true"></i>{$diploLevels[$lvl]}<small>{$allies|@count}</small></h3>
			{if $allies}
			<ul>
				{foreach $allies as $did => $dname}
				<li><span>{$dname}</span><a class="ng-aa-icon is-danger" href="game.php?page=alliance&amp;mode=admin&amp;action=diplomacyDelete&amp;id={$did}" onclick="return confirm('{$LNG.al_diplo_confirm_delete|escape:'javascript'}');" title="{$LNG.al_dlte}" aria-label="{$LNG.al_dlte}"><i class="bi bi-x-lg" aria-hidden="true"></i></a></li>
				{/foreach}
			</ul>
			{/if}
		</div>
	{/foreach}
	</div>
</section>

<div class="ng-aa-stack">
<section class="ng-ally-card">
	<h2><i class="bi bi-plus-circle" aria-hidden="true"></i>{$LNG.al_diplo_create}</h2>
	{if $diploAllies}
	<form id="ng-diplo-form" class="ng-aa-grid">
		<label class="is-wide"><span>{$LNG.al_diplo_ally}</span>{html_options name=ally_id options=$diploAllies}</label>
		<label class="is-wide"><span>{$LNG.al_diplo_level_des}</span>{html_options name=level options=$diploLevels}</label>
		<label class="is-wide"><span>{$LNG.al_diplo_text} <em class="ng-aa-muted"><span id="ng-diplo-cnt">0</span>/5000</em></span><textarea name="text" rows="4" maxlength="5000" required oninput="document.getElementById('ng-diplo-cnt').textContent=this.value.length"></textarea></label>
		<div class="ng-aa-save is-wide"><button type="submit" class="ng-aa-btn"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.al_circular_send_submit}</button></div>
	</form>
	{else}
	<p class="ng-aa-empty">{$LNG.al_diplo_no_entry}</p>
	{/if}
</section>

<section class="ng-ally-card">
	<h2><i class="bi bi-inbox" aria-hidden="true"></i>{$LNG.al_diplo_accept}</h2>
	<ul class="ng-aa-list">
	{foreach $diploList.1 as $lvl => $allies}{foreach $allies as $did => $dname}
		<li><div><i class="bi {$diploIcons[$lvl]}" aria-hidden="true"></i><b>{$dname}</b><span>{$diploLevels[$lvl]}</span></div>
			<span class="ng-aa-acts">
				<a class="ng-aa-icon is-ok" href="game.php?page=alliance&amp;mode=admin&amp;action=diplomacyAccept&amp;id={$did}" onclick="return confirm('{$LNG.al_diplo_accept_yes_confirm|escape:'javascript'}');" title="{$LNG.al_acept_request}" aria-label="{$LNG.al_acept_request}"><i class="bi bi-check-lg" aria-hidden="true"></i></a>
				<a class="ng-aa-icon is-danger" href="game.php?page=alliance&amp;mode=admin&amp;action=diplomacyDelete&amp;id={$did}" onclick="return confirm('{$LNG.al_diplo_accept_no_confirm|escape:'javascript'}');" title="{$LNG.al_decline_request}" aria-label="{$LNG.al_decline_request}"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
			</span></li>
	{/foreach}{/foreach}
	</ul>
	{if !$diploHasIn}<p class="ng-aa-empty">{$LNG.al_diplo_no_accept}</p>{/if}
</section>

<section class="ng-ally-card">
	<h2><i class="bi bi-send" aria-hidden="true"></i>{$LNG.al_diplo_accept_send}</h2>
	<ul class="ng-aa-list">
	{foreach $diploList.2 as $lvl => $allies}{foreach $allies as $did => $dname}
		<li><div><i class="bi {$diploIcons[$lvl]}" aria-hidden="true"></i><b>{$dname}</b><span>{$diploLevels[$lvl]}</span></div>
			<span class="ng-aa-acts"><a class="ng-aa-icon is-danger" href="game.php?page=alliance&amp;mode=admin&amp;action=diplomacyDelete&amp;id={$did}" onclick="return confirm('{$LNG.al_diplo_confirm_delete|escape:'javascript'}');" title="{$LNG.al_dlte}" aria-label="{$LNG.al_dlte}"><i class="bi bi-x-lg" aria-hidden="true"></i></a></span></li>
	{/foreach}{/foreach}
	</ul>
	{if !$diploHasOut}<p class="ng-aa-empty">{$LNG.al_diplo_no_accept}</p>{/if}
</section>
</div>
</div>
</div>
<script>
(function () {
	var f = document.getElementById('ng-diplo-form');
	if (!f) return;
	f.addEventListener('submit', function (e) {
		e.preventDefault();
		$.post('game.php?page=alliance&mode=admin&action=diplomacyCreateProcessor&ajax=1', $(f).serialize(), function (data) {
			NotifyBox(data.message);
			if (!data.error) setTimeout(function () { location.reload(); }, 600);
		}, 'json');
	});
})();
</script>
{/block}
