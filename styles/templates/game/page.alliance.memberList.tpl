{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=alliance"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.aa_back}</span></a>
		<h1><i class="bi bi-people" aria-hidden="true"></i>{$al_users_list}</h1>
	</header>
	<section class="ng-ally-card">
		<div class="ng-aa-scroll">
		<table class="ng-aa-table" data-ng-sort>
			<thead><tr>
				<th data-sort="num">#</th>
				<th data-sort="text">{$LNG.al_member}</th>
				<th data-sort="text">{$LNG.al_position}</th>
				<th data-sort="num" class="is-num">{$LNG.al_points}</th>
				<th>{$LNG.al_coords}</th>
				<th>{$LNG.al_member_since}</th>
				<th data-sort="num">{$LNG.al_estate}</th>
				<th class="is-icon"><span class="visually-hidden">{$LNG.write_message}</span></th>
			</tr></thead>
			<tbody>
			{foreach $memberList as $uid => $m}
			<tr>
				<td class="ng-aa-muted" data-v="{$m@iteration}">{$m@iteration}</td>
				<td><a href="#" onclick="return Dialog.Playercard({$uid});">{$m.username}</a>{foreach $m.class as $class}<span class="galaxy-short-{$class} galaxy-short">{$ShortStatus.$class}</span>{/foreach}</td>
				<td><span class="ng-aa-chip">{$m.rankName}</span></td>
				<td class="is-num" data-v="{floor($m.points)}">{floor($m.points)|number}</td>
				<td><a href="game.php?page=galaxy&amp;galaxy={$m.galaxy}&amp;system={$m.system}">{$m.galaxy}:{$m.system}:{$m.planet}</a></td>
				<td class="ng-aa-muted">{$m.register_time}</td>
				<td data-v="{if $rights.online_state}{$m.onlinetime}{else}0{/if}">
					{if $rights.online_state}
						{if $m.onlinetime < 4}<span class="ng-aa-on is-on">{$LNG.al_memberlist_on}</span>
						{elseif $m.onlinetime <= 15}<span class="ng-aa-on is-idle">{$m.onlinetime} {$LNG.al_memberlist_min}</span>
						{else}<span class="ng-aa-on">{$LNG.al_memberlist_off}</span>{/if}
					{else}–{/if}
				</td>
				<td class="is-icon"><a class="ng-aa-icon" href="#" onclick="return Dialog.PM({$uid}, '', '', '{$m.username|escape:'javascript'}');" title="{$LNG.write_message}" aria-label="{$LNG.write_message}"><i class="bi bi-chat-dots" aria-hidden="true"></i></a></td>
			</tr>
			{/foreach}
			</tbody>
		</table>
		</div>
	</section>
</div>
<script>
// click a column head to sort; a second click turns the order around
document.querySelectorAll('table[data-ng-sort]').forEach(function (t) {
	t.querySelectorAll('th[data-sort]').forEach(function (th, col) {
		th.style.cursor = 'pointer';
		th.addEventListener('click', function () {
			var idx = Array.prototype.indexOf.call(th.parentNode.children, th), num = th.dataset.sort === 'num', dir = th.dataset.dir === 'asc' ? -1 : 1;
			th.parentNode.querySelectorAll('th').forEach(function (x) { delete x.dataset.dir; });
			th.dataset.dir = dir === 1 ? 'asc' : 'desc';
			var rows = Array.prototype.slice.call(t.tBodies[0].rows);
			rows.sort(function (a, b) {
				var x = a.cells[idx], y = b.cells[idx], vx = x.dataset.v != null ? x.dataset.v : x.textContent.trim(), vy = y.dataset.v != null ? y.dataset.v : y.textContent.trim();
				return (num ? (parseFloat(vx) || 0) - (parseFloat(vy) || 0) : vx.localeCompare(vy)) * dir;
			});
			rows.forEach(function (r) { t.tBodies[0].appendChild(r); });
		});
	});
});
</script>
{/block}
