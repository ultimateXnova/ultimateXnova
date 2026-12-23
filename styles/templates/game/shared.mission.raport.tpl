{block name="title" prepend}{$pageTitle}{/block}
{block name="content"}
<div class="ng-rep{if $embed} is-embed{/if}">
<header class="ng-rep-head">
	{if $hall}
	<div class="ng-rep-vs">
		<b class="{if $Raport.result == "a"}is-win{elseif $Raport.result == "r"}is-lose{/if}">{$Info.0}</b>
		<em>VS</em>
		<b class="{if $Raport.result == "r"}is-win{elseif $Raport.result == "a"}is-lose{/if}">{$Info.1}</b>
	</div>
	{/if}
	<div class="ng-rep-when"><i class="bi bi-clock" aria-hidden="true"></i> {$Raport.time}</div>
	{if $replayUrl}<a class="ng-br-open" href="{$replayUrl}"><i class="bi bi-play-circle-fill" aria-hidden="true"></i> {$LNG.br_open}</a>{/if}
</header>

<nav class="ng-rep-tl" aria-label="{$LNG.br_round}">
	<button type="button" class="ng-rep-tl-arrow" data-tl="-1" aria-label="&lsaquo;"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
	<ol>
	{foreach $Raport.rounds as $Round => $RoundInfo}
		<li><button type="button" data-step="{$RoundInfo@index}"{if $RoundInfo@first} class="is-on"{/if}>
			<i aria-hidden="true"></i>
			<span>{if $RoundInfo@first}{$LNG.rep_start}{else}{$LNG.br_round} {$Round}{/if}</span>
			<small><em class="is-a">{$RoundInfo.sum.a|number:0:',':'.'}</em> : <em class="is-d">{$RoundInfo.sum.d|number:0:',':'.'}</em></small>
		</button></li>
	{/foreach}
	</ol>
	<button type="button" class="ng-rep-tl-arrow" data-tl="1" aria-label="&rsaquo;"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
</nav>

{foreach $Raport.rounds as $Round => $RoundInfo}
<section class="ng-rep-round{if $RoundInfo@first} is-on{/if}" data-step="{$RoundInfo@index}">
	<h2>{if $RoundInfo@first}{$LNG.rep_start}{else}{$LNG.br_round} {$Round}{/if}</h2>
	<div class="ng-rep-sides">
	{foreach $RoundInfo.attacker as $Player}{include file="shared.mission.raport.side.tpl" side="a" Player=$Player PlayerInfo=$Raport.players[$Player.userID] first=$RoundInfo@first}{/foreach}
	{foreach $RoundInfo.defender as $Player}{include file="shared.mission.raport.side.tpl" side="d" Player=$Player PlayerInfo=$Raport.players[$Player.userID] first=$RoundInfo@first}{/foreach}
	</div>
	{if !$RoundInfo@last}
	<div class="ng-rep-shots">
		<span class="is-a"><i class="bi bi-bullseye" aria-hidden="true"></i> {$LNG.br_att_shot} <b>{$RoundInfo.info[0]|number:0:',':'.'}</b> {$LNG.rep_damage} · {$RoundInfo.info[3]|number:0:',':'.'} {$LNG.rep_absorbed}</span>
		<span class="is-d"><i class="bi bi-shield-shaded" aria-hidden="true"></i> {$LNG.br_def_shot} <b>{$RoundInfo.info[2]|number:0:',':'.'}</b> {$LNG.rep_damage} · {$RoundInfo.info[1]|number:0:',':'.'} {$LNG.rep_absorbed}</span>
	</div>
	{/if}
</section>
{/foreach}

<section class="ng-rep-result is-{$Raport.result}">
	<h2>{$LNG.br_result}</h2>
	<strong>{if $viewer && $Raport.result != "w"}{if $viewer == "a" && $Raport.result == "a" || $viewer == "d" && $Raport.result == "r"}{$LNG.rep_you_won}{else}{$LNG.rep_you_lost}{/if}{elseif $Raport.result == "a"}{$LNG.sys_attacker_won}{elseif $Raport.result == "r"}{$LNG.sys_defender_won}{else}{$LNG.sys_both_won}{/if}</strong>
	<dl>
		<div><dt>{$LNG.br_lost_a}</dt><dd>{$Raport['units'][0]|number:0:',':'.'}</dd></div>
		<div><dt>{$LNG.br_lost_d}</dt><dd>{$Raport['units'][1]|number:0:',':'.'}</dd></div>
		<div><dt>{$LNG.br_debris}</dt><dd>{foreach $Raport.debris as $elementID => $amount}<span>{$amount|number:0:',':'.'} <small>{$LNG.tech.$elementID}</small></span>{/foreach}</dd></div>
		{if $Raport.result == "a"}<div><dt>{$LNG.br_loot}</dt><dd>{foreach $Raport.steal as $elementID => $amount}<span>{$amount|number:0:',':'.'} <small>{$LNG.tech.$elementID}</small></span>{/foreach}</dd></div>{/if}
	</dl>
	<p class="ng-rep-moon">
{if $Raport.mode == 1}
	{* Destruction *}
	{if $Raport.moon.moonDestroySuccess == -1}
		{* Attack not win *}
		{$LNG.sys_destruc_stop}<br>
	{else}
		{* Attack win *}
		{sprintf($LNG.sys_destruc_lune, "{$Raport.moon.moonDestroyChance}")}<br>{$LNG.sys_destruc_mess1}
		{if $Raport.moon.moonDestroySuccess == 1}
			{* Destroy success *}
			{$LNG.sys_destruc_reussi}
		{elseif $Raport.moon.moonDestroySuccess == 0}
			{* Destroy failed *}
			{$LNG.sys_destruc_null}
		{/if}
		<br>
		{sprintf($LNG.sys_destruc_rip, "{$Raport.moon.fleetDestroyChance}")}
		{if $Raport.moon.fleetDestroySuccess == 1}
			{* Fleet destroyed *}
			<br>{$LNG.sys_destruc_echec}
		{/if}
	{/if}
{else}
	{* Normal Attack *}
	<span>{$LNG.sys_moonproba} {$Raport.moon.moonChance} %</span>
	<br>
	{if !empty($Raport.moon.moonName)}
		{if $hall}
			{* Moon created (HoF Mode) *}
			{sprintf($LNG.sys_moonbuilt, "{$Raport.moon.moonName}", "XX", "XX", "XX")}
		{else}
			{* Moon created *}
			{sprintf($LNG.sys_moonbuilt, "{$Raport.moon.moonName}", "{$Raport.koords[0]}", "{$Raport.koords[1]}", "{$Raport.koords[2]}")}
		{/if}
	{/if}
{/if}

	</p>
	{if !empty($Raport.additionalInfo)}<p class="ng-rep-extra">{$Raport.additionalInfo}</p>{/if}
</section>
</div>
<script>
{literal}
(function () {
	var root = document.querySelector('.ng-rep'), tl = root && root.querySelector('.ng-rep-tl');
	if (!tl) return;
	var dots = [].slice.call(tl.querySelectorAll('[data-step]')), secs = [].slice.call(root.querySelectorAll('section.ng-rep-round')), cur = 0;
	root.classList.add('has-tl');
	function go(i) {
		cur = Math.max(0, Math.min(secs.length - 1, i));
		secs.forEach(function (s, n) { s.classList.toggle('is-on', n === cur); });
		dots.forEach(function (d, n) { d.classList.toggle('is-on', n === cur); d.classList.toggle('is-past', n < cur); });
		tl.querySelector('[data-tl="-1"]').disabled = cur === 0;
		tl.querySelector('[data-tl="1"]').disabled = cur === secs.length - 1;
		dots[cur].scrollIntoView({ block: 'nearest', inline: 'center' });
	}
	tl.addEventListener('click', function (e) {
		var b = e.target.closest('button');
		if (!b) return;
		go(b.hasAttribute('data-tl') ? cur + parseInt(b.getAttribute('data-tl'), 10) : parseInt(b.getAttribute('data-step'), 10));
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowLeft') go(cur - 1);
		else if (e.key === 'ArrowRight') go(cur + 1);
	});
	go(0);
})();
{/literal}
</script>
{/block}
