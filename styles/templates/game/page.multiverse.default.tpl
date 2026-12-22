{block name="title" prepend}{$LNG.mv_title}{/block}
{block name="content"}
<div class="dark-blur-bg box-border ng-mv">
	<h2 class="ng-mv-title"><i class="bi bi-diagram-3" aria-hidden="true"></i> {$LNG.mv_title}</h2>
	{if $mv_msg == 'join_failed'}<p class="ng-mv-alert">{$LNG.mv_join_failed}</p>
	{elseif $mv_msg == 'no_account'}<p class="ng-mv-alert">{$LNG.mv_no_account}</p>{/if}
	<div class="ng-mv-grid">
	{foreach $mv_list as $u}
		<article class="ng-mv-card{if $u.current} is-current{elseif $u.member} is-member{/if}">
			<header>
				<span class="ng-mv-orb" aria-hidden="true"></span>
				<div>
					<h3>{$u.name}</h3>
					<small>{$LNG.mv_players|sprintf:$u.players} · {$LNG.mv_speed|sprintf:$u.speed}</small>
				</div>
			</header>
			{if $u.current}
				<p class="ng-mv-state"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> {$LNG.mv_here|sprintf:$u.username}</p>
			{elseif $u.member}
				<p class="ng-mv-state"><i class="bi bi-person-check" aria-hidden="true"></i> {$LNG.mv_member|sprintf:$u.username}</p>
				{if $u.closed}<span class="ng-mv-note">{$LNG.mv_closed}</span>
				{else}<a class="ng-mv-btn" href="game.php?page=multiverse&amp;mode=switch&amp;uni={$u.id}"><i class="bi bi-arrow-left-right" aria-hidden="true"></i> {$LNG.mv_switch}</a>{/if}
			{elseif $u.reg_closed || $u.closed}
				<span class="ng-mv-note">{$LNG.mv_reg_closed}</span>
			{else}
				<form method="post" action="game.php?page=multiverse&amp;mode=join" onsubmit="return confirm({$LNG.mv_join_confirm|sprintf:$u.name|json|escape:'html'});">
					<input type="hidden" name="uni" value="{$u.id}">
					<button class="ng-mv-btn is-join" type="submit"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.mv_join}</button>
				</form>
			{/if}
		</article>
	{/foreach}
	</div>
</div>
{/block}
