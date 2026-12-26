{include file="main.header.tpl" bodyclass="full"}

<div class="">

		{include file="main.topnav.tpl"}
		<div class="uk-container">
			<div class="uk-margin uk-grid">

					<div class="uk-width-1-5@m uk-text-center" id="main-navigation">
						{include file="main.navigation.tpl"}
					</div>

						<div class="uk-width-expand@m center-content-box">

							<div class="loading dark-blur-bg box-border" style="display: none;">
								<div class="spinner-box">
								<div class="blue-orbit leo">
								</div>

								<div class="green-orbit leo">
								</div>

								<div class="red-orbit leo">
								</div>

								<div class="white-orbit w1 leo">
								</div><div class="white-orbit w2 leo">
								</div><div class="white-orbit w3 leo">
								</div>
								</div>
							</div>
							<content class="content-wrapper" if="content">
								{if $closed}
								<div class="infobox">{$LNG.ov_closed}</div>
								{elseif $delete}
								<div class="infobox">{$delete}</div>
								{elseif $vacation}
								<div class="infobox">{$LNG.tn_vacation_mode} {$vacation}</div>
								{elseif $ng_guest && $page != 'secure'}
								<div class="ng-guest"><i class="bi bi-shield-exclamation" aria-hidden="true"></i><span>{$LNG.sec_guest}</span><a href="game.php?page=secure">{$LNG.sec_go}</a></div>
								{/if}
								{if !empty($ng_first)}{include file="shared.firststeps.tpl"}{/if}
								{if !empty($ng_ask)}{include file="shared.ask.tpl"}{/if}
								<div class="dark-blur-bg box-border">
									{block name="content"}{/block}
								</div>
								<table class="hack"></table>
							</content>
						</div>
			</div>
		</div>

	{include file="main.footer.tpl" nocache}

	{* phone: a fixed bar with the four places used most, everything else under "more" *}
	<nav class="ng-mnav" aria-label="{$LNG.mn_nav}" data-fleets="{$fleet_groups|@count}" data-msgs="{$new_message}" data-t-edit="{$LNG.mn_edit}" data-t-done="{$LNG.mn_done}" data-t-reset="{$LNG.mn_reset}">
		<a href="game.php?page=overview" class="ng-mnav-item {if $page == 'overview' || $page == ''}is-on{/if}"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>{$LNG.lm_overview}</span></a>
		<a href="game.php?page=buildings" class="ng-mnav-item {if $page == 'buildings' || $page == 'facilities'}is-on{/if}"><i class="bi bi-building" aria-hidden="true"></i><span>{$LNG.lm_buildings}</span></a>
		<a href="game.php?page=fleetTable" class="ng-mnav-item {if $page == 'fleetTable' || $page == 'fleetStep1' || $page == 'fleetStep2' || $page == 'fleetStep3' || $page == 'fleetDispatch'}is-on{/if}"><i class="bi bi-send" aria-hidden="true"></i><span>{$LNG.lm_fleet}</span>{if !empty($fleet_groups)}<b class="ng-mnav-badge">{$fleet_groups|@count}</b>{/if}</a>
		<a href="game.php?page=galaxy" class="ng-mnav-item {if $page == 'galaxy'}is-on{/if}"><i class="bi bi-stars" aria-hidden="true"></i><span>{$LNG.lm_galaxy}</span></a>
		<button type="button" class="ng-mnav-more" onclick="ngMore()" aria-expanded="false" aria-controls="main-navigation"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i><span>{$LNG.mn_more}</span>{if $new_message > 0}<b class="ng-mnav-badge">{$new_message}</b>{/if}</button>
	</nav>
	<script data-ng-keep>
	function ngMore(force) {
		var open = typeof force === 'boolean' ? force : !document.body.classList.contains('ng-more-open');
		document.body.classList.toggle('ng-more-open', open);
		var b = document.querySelector('.ng-mnav-more'); if (b) b.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') ngMore(false); });
	// phone: a tap outside an open detail sheet closes it; in the 3D view only when the sheet was open before and the view was not turned
	var ngDown = null;
	document.addEventListener('pointerdown', function (e) { var o = document.querySelector('.items_wrapper .item_big:not(.hidden)'); ngDown = [o && o.id, e.clientX, e.clientY]; }, true);
	document.addEventListener('click', function (e) {
		if (window.innerWidth >= 768 || typeof showItem !== 'function') return;
		var open = document.querySelector('.items_wrapper .item_big:not(.hidden)');
		if (!open || open.contains(e.target) || e.target.closest('.item_small, .ng-mnav, .ng-q, .modal, .ui-dialog')) return;
		if (e.target.nodeName === 'CANVAS' && ngDown && (ngDown[0] !== open.id || Math.hypot(e.clientX - ngDown[1], e.clientY - ngDown[2]) > 8)) return;
		showItem(open.id.replace('item_big_', ''));
	}, true);
	</script>
	<script src="{$dpath}js/mnav.js?v={$REV}" defer></script>
	<link rel="stylesheet" href="{$dpath}css/onboarding.css?v={$REV}" data-ng-keep>
	<script data-ng-run>window.UXN_TOUR = {$ng_tour|json}; window.UXN_AREA = {$ng_area|json};</script>
	<script src="{$dpath}js/tour.js?v={$REV}" defer data-ng-keep></script>

	{if isset($premium_views.chat_dock)}{include file=$premium_views.chat_dock}{/if}

</div>

{if !empty($execscript)}
<script type="text/javascript" data-ng-run>
{$execscript}
</script>
{/if}
</body>
</html>
