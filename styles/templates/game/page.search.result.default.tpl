{block name="content"}
<section class="ng-ally-card" id="resulttable">
	{if $searchList}
	<div class="ng-aa-scroll">
	<table class="ng-aa-table">
		<thead><tr>
			<th>{$LNG.sh_name}</th><th>{$LNG.sh_alliance}</th><th>{$LNG.sh_planet}</th><th>{$LNG.sh_coords}</th><th class="is-num">{$LNG.sh_position}</th><th class="is-icon"><span class="visually-hidden">{$LNG.sh_write_message}</span></th>
		</tr></thead>
		<tbody>
		{foreach $searchList as $r}
		<tr>
			<td><a href="#" onclick="return Dialog.Playercard({$r.userid});"><b>{$r.username}</b></a></td>
			<td>{if $r.allyname}<a href="game.php?page=alliance&amp;mode=info&amp;id={$r.allyid}">{$r.allyname}</a>{else}–{/if}</td>
			<td>{$r.planetname}</td>
			<td><a href="game.php?page=galaxy&amp;galaxy={$r.galaxy}&amp;system={$r.system}">{$r.galaxy}:{$r.system}:{$r.planet}</a></td>
			<td class="is-num">{$r.rank}</td>
			<td class="is-icon ng-aa-acts">
				<a class="ng-aa-icon" href="#" onclick="return Dialog.PM({$r.userid}, '', '', '{$r.username|escape:'javascript'}');" title="{$LNG.sh_write_message}" aria-label="{$LNG.sh_write_message}"><i class="bi bi-chat-dots" aria-hidden="true"></i></a>
				<a class="ng-aa-icon" href="#" onclick="return Dialog.Buddy({$r.userid});" title="{$LNG.sh_buddy_request}" aria-label="{$LNG.sh_buddy_request}"><i class="bi bi-person-plus" aria-hidden="true"></i></a>
			</td>
		</tr>
		{/foreach}
		</tbody>
	</table>
	</div>
	{else}
	<p class="ng-aa-empty">–</p>
	{/if}
</section>
{/block}
