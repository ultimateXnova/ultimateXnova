{block name="title" prepend}{$LNG.siteTitleBanList}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large ng-list-box">
		<h1 class="login-heading">{$LNG.bn_players_banned_list}</h1>
		{if $isMultiUniverse}
		<select class="ng-input ng-list-uni" aria-label="{$LNG.universe}" onchange="location.href='index.php?page=banList&amp;uni=' + this.value;">{html_options options=$universe_select selected=$UNI}</select>
		{/if}
		{if $ban_count}
		<div class="ng-list-scroll"><table class="ng-list">
			<thead><tr><th>{$LNG.bn_player}</th><th>{$LNG.bn_reason}</th><th>{$LNG.bn_from}</th><th>{$LNG.bn_until}</th><th>{$LNG.bn_by}</th></tr></thead>
			<tbody>
			{foreach $ban_list as $c_ban}
				<tr><td data-l="{$LNG.bn_player}"><b>{$c_ban.player}</b></td><td data-l="{$LNG.bn_reason}">{$c_ban.theme}</td><td data-l="{$LNG.bn_from}">{$c_ban.from}</td><td data-l="{$LNG.bn_until}">{$c_ban.to}</td><td data-l="{$LNG.bn_by}"><a class="ng-link" href="mailto:{$c_ban.mail}" title="{$c_ban.info}">{$c_ban.admin}</a></td></tr>
			{/foreach}
			</tbody>
		</table></div>
		{if $max_page > 1}
		<nav class="ng-list-pages" aria-label="{$LNG.mg_page}">
			{for $site=1 to $max_page}<a href="index.php?page=banList&amp;side={$site}"{if $site == $page_number} class="is-on" aria-current="page"{/if}>{$site}</a>{/for}
		</nav>
		{/if}
		{else}
		<p class="ng-list-none"><i class="bi bi-shield-check" aria-hidden="true"></i>{$LNG.bn_no_players_banned}</p>
		{/if}
	</section>
</div>
{/block}
