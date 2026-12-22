{block name="content"}
<div class="adm-page">
<header class="pa-head">
	<div class="pa-head-text"><h2>{$ticket.subject}</h2>
		<p>#{$ticket.id}{if $ticket.category} · {$ticket.category}{/if} · {if $may_players}<a href="admin.php?page=players&amp;mode=view&amp;id={$ticket.player_id}">{$ticket.player}</a>{else}{$ticket.player}{/if}</p>
		<div><span class="pa-tag {$ticket.class}">{$ticket.state}</span></div></div>
	<a class="btn" href="admin.php?page=support"><i class="bi bi-arrow-left" aria-hidden="true"></i> {$LNG.pa_nav_support}</a>
</header>
<ol class="pa-talk">
	{foreach $answers as $a}<li{if $a.own} class="is-own"{/if}><header><b>{$a.name}</b> <time title="{$a.time}">{$a.ago}</time></header><div>{$a.text}</div></li>{/foreach}
</ol>
<form class="adm-panel adm-form" method="post" action="admin.php?page=support&amp;mode=send"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="id" value="{$ticket.id}">
	<label>{$LNG.pa_answer}<textarea class="form-control" name="message" rows="5"></textarea></label>
	<div class="adm-form-actions"><button class="btn btn-primary" type="submit"><i class="bi bi-send" aria-hidden="true"></i> {$LNG.pa_send}</button>
		<button class="btn" type="submit" name="turn" value="1"><i class="bi {if $ticket.closed}bi-unlock{else}bi-check2-circle{/if}" aria-hidden="true"></i> {if $ticket.closed}{$LNG.ti_open}{else}{$LNG.ti_close}{/if}</button></div>
</form>
</div>
{/block}
