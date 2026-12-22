{block name="title" prepend}{$LNG.lm_buddylist}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head"><h1><i class="bi bi-person-heart" aria-hidden="true"></i>{$LNG.bu_buddy_list}</h1></header>

	{if !empty($otherRequestList)}
	<section class="ng-ally-card">
		<h2><i class="bi bi-inbox" aria-hidden="true"></i>{$LNG.bu_requests}<small class="ng-aa-muted">{$otherRequestList|@count}</small></h2>
		<ul class="ng-aa-list">
			{foreach $otherRequestList as $rid => $r}
			<li>
				<div><i class="bi bi-person-circle" aria-hidden="true"></i><a href="#" onclick="return Dialog.Playercard({$r.id});"><b>{$r.username}</b></a>{if $r.ally_name}<a href="game.php?page=alliance&amp;mode=info&amp;id={$r.ally_id}" class="ng-aa-muted">{$r.ally_name}</a>{/if}<a href="game.php?page=galaxy&amp;galaxy={$r.galaxy}&amp;system={$r.system}" class="ng-aa-muted">{$r.galaxy}:{$r.system}:{$r.planet}</a>{if $r.text}<span>„{$r.text}“</span>{/if}</div>
				<span class="ng-aa-acts">
					<a class="ng-aa-icon is-ok" href="game.php?page=buddyList&amp;mode=accept&amp;id={$rid}" title="{$LNG.bu_accept}" aria-label="{$LNG.bu_accept}"><i class="bi bi-check-lg" aria-hidden="true"></i></a>
					<a class="ng-aa-icon is-danger" href="game.php?page=buddyList&amp;mode=delete&amp;id={$rid}" title="{$LNG.bu_decline}" aria-label="{$LNG.bu_decline}"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
				</span>
			</li>
			{/foreach}
		</ul>
	</section>
	{/if}

	{if !empty($myRequestList)}
	<section class="ng-ally-card">
		<h2><i class="bi bi-send" aria-hidden="true"></i>{$LNG.bu_my_requests}</h2>
		<ul class="ng-aa-list">
			{foreach $myRequestList as $rid => $r}
			<li>
				<div><i class="bi bi-hourglass-split" aria-hidden="true"></i><a href="#" onclick="return Dialog.Playercard({$r.id});"><b>{$r.username}</b></a>{if $r.ally_name}<span>{$r.ally_name}</span>{/if}<span>{$r.galaxy}:{$r.system}:{$r.planet}</span></div>
				<span class="ng-aa-acts"><a class="ng-aa-icon is-danger" href="game.php?page=buddyList&amp;mode=delete&amp;id={$rid}" title="{$LNG.bu_cancel_request}" aria-label="{$LNG.bu_cancel_request}"><i class="bi bi-x-lg" aria-hidden="true"></i></a></span>
			</li>
			{/foreach}
		</ul>
	</section>
	{/if}

	<section class="ng-ally-card">
		<h2><i class="bi bi-people" aria-hidden="true"></i>{$LNG.bu_partners}<small class="ng-aa-muted">{$myBuddyList|@count}</small></h2>
		{if $myBuddyList}
		<ul class="ng-aa-list">
			{foreach $myBuddyList as $bid => $b}
			<li>
				<div>
					<i class="bi bi-circle-fill ng-bu-dot{if $b.onlinetime < 4} is-on{elseif $b.onlinetime <= 15} is-idle{/if}" aria-hidden="true"></i>
					<a href="#" onclick="return Dialog.Playercard({$b.id});"><b>{$b.username}</b></a>
					{if $b.ally_name}<a href="game.php?page=alliance&amp;mode=info&amp;id={$b.ally_id}" class="ng-aa-muted">{$b.ally_name}</a>{/if}
					<a href="game.php?page=galaxy&amp;galaxy={$b.galaxy}&amp;system={$b.system}" class="ng-aa-muted">{$b.galaxy}:{$b.system}:{$b.planet}</a>
					<span>{if $b.onlinetime < 4}{$LNG.bu_connected}{elseif $b.onlinetime <= 15}{$b.onlinetime} {$LNG.bu_minutes}{else}{$LNG.bu_disconnected}{/if}</span>
				</div>
				<span class="ng-aa-acts">
					<a class="ng-aa-icon" href="#" onclick="return Dialog.PM({$b.id}, '', '', '{$b.username|escape:'javascript'}');" title="{$LNG.write_message}" aria-label="{$LNG.write_message}"><i class="bi bi-chat-dots" aria-hidden="true"></i></a>
					<a class="ng-aa-icon is-danger" href="game.php?page=buddyList&amp;mode=delete&amp;id={$bid}" onclick="return confirm('{$LNG.bu_delete|escape:'javascript'}?');" title="{$LNG.bu_delete}" aria-label="{$LNG.bu_delete}"><i class="bi bi-person-dash" aria-hidden="true"></i></a>
				</span>
			</li>
			{/foreach}
		</ul>
		{else}
		<p class="ng-aa-empty">{$LNG.bu_no_buddys}</p>
		{/if}
	</section>
</div>
{/block}
