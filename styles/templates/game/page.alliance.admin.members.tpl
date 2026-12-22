{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
{include file="page.alliance.admin.nav.tpl"}

<section class="ng-ally-card">
	<h2><i class="bi bi-people" aria-hidden="true"></i>{$al_users_list}</h2>
	<div class="ng-aa-scroll">
	<table id="memberList" class="ng-aa-table">
		<thead><tr>
			<th>#</th>
			<th>{$LNG.al_member}</th>
			<th>{$LNG.al_position}</th>
			<th class="is-num">{$LNG.al_points}</th>
			<th>{$LNG.al_coords}</th>
			<th>{$LNG.al_member_since}</th>
			<th>{$LNG.al_estate}</th>
			<th class="is-icon"><span class="visually-hidden">{$LNG.al_actions}</span></th>
		</tr></thead>
		<tbody>
		{foreach $memberList as $uid => $m}
		<tr>
			<td class="ng-aa-muted">{$m@iteration}</td>
			<td>
				<a href="#" onclick="return Dialog.Playercard({$uid},'{$m.username|escape:'javascript'}');">{$m.username}</a>
				{foreach $m.class as $class}<span class="galaxy-short-{$class} galaxy-short">{$ShortStatus.$class}</span>{/foreach}
			</td>
			<td>
				{if $m.rankID == -1}<span class="ng-aa-chip is-lead"><i class="bi bi-star-fill" aria-hidden="true"></i>{$founder}</span>
				{elseif $rankSelectList|@count > 1}{html_options class="rankSelect" name="rank[{$uid}]" options=$rankSelectList selected=$m.rankID}
				{else}<span class="ng-aa-chip">{$rankList[$m.rankID]|default:'–'}</span>{/if}
			</td>
			<td class="is-num" title="{floor($m.points)|number}">{shortly_number(floor($m.points))}</td>
			<td><a href="game.php?page=galaxy&amp;galaxy={$m.galaxy}&amp;system={$m.system}">{$m.galaxy}:{$m.system}:{$m.planet}</a></td>
			<td class="ng-aa-muted">{$m.register_time}</td>
			<td>
				{if $rights.online_state}
					{if $m.onlinetime < 4}<span class="ng-aa-on is-on">{$LNG.al_memberlist_on}</span>
					{elseif $m.onlinetime <= 15}<span class="ng-aa-on is-idle">{$m.onlinetime} {$LNG.al_memberlist_min}</span>
					{else}<span class="ng-aa-on">{$LNG.al_memberlist_off}</span>{/if}
				{else}–{/if}
			</td>
			<td class="is-icon ng-aa-acts">
				<a class="ng-aa-icon" href="#" onclick="return Dialog.PM({$uid}, '', '', '{$m.username|escape:'javascript'}');" title="{$LNG.write_message}" aria-label="{$LNG.write_message}"><i class="bi bi-chat-dots" aria-hidden="true"></i></a>
				{if $m.rankID != -1 && $canKick && $uid != $self_id}<a class="ng-aa-icon is-danger" href="game.php?page=alliance&amp;mode=admin&amp;action=membersKick&amp;id={$uid}" onclick="return confirm('{$m.kickQuestion|escape:'javascript'}');" title="{$LNG.aa_kick}" aria-label="{$LNG.aa_kick}"><i class="bi bi-person-x" aria-hidden="true"></i></a>{/if}
			</td>
		</tr>
		{/foreach}
		</tbody>
	</table>
	</div>
</section>
</div>
<script>
$(function () {
	$('.rankSelect').on('change', function () {
		$.post('game.php?page=alliance&mode=admin&action=rank&ajax=1', $(this).serialize(), function (data) { NotifyBox(data); }, 'json');
	});
});
</script>
{/block}
