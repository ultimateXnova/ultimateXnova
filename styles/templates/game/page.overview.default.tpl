{block name="title" prepend}{$LNG.lm_overview}{/block}
{block name="content"}
<div class="ng-dash">
	{if !empty($away)}{include file="shared.away.tpl"}{/if}
	{if !empty($news)}
	<div class="ng-pins" id="ng-pins">
		{foreach $news as $n}
		<article class="ng-pin is-{$n.style}" data-key="{$n.key}">
			<i class="bi {$n.icon} ng-pin-ico" aria-hidden="true"></i>
			<div class="ng-pin-body"><span class="ng-pin-cat"><i class="bi {$n.cat_icon}" aria-hidden="true"></i>{$n.cat_label}</span><h3>{$n.title nofilter}</h3><div class="ng-pin-text ng-rich">{$n.text nofilter}</div><span class="ng-pin-meta">{$n.date} · {$n.user}</span></div>
			<button type="button" class="ng-pin-close" aria-label="{$LNG.ov_news_close}" title="{$LNG.ov_news_close}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
		</article>
		{/foreach}
	</div>
	<script data-ng-run>(function () {
		var box = document.getElementById('ng-pins'); if (!box) return;
		function close(keys) {
			fetch('game.php?page=overview&mode=closeNews&ajax=1', { method: 'POST', credentials: 'same-origin', keepalive: true, body: new URLSearchParams({ keys: keys.join(',') }) });
		}
		// closed in this browser before the account remembered it
		var old = {}, late = [];
		try { old = JSON.parse(localStorage.getItem('ngNewsClosed') || '{}') || {}; localStorage.removeItem('ngNewsClosed'); } catch (e) {}
		box.querySelectorAll('.ng-pin').forEach(function (n) {
			if (old[n.dataset.key]) { late.push(n.dataset.key); n.hidden = true; }
			n.querySelector('.ng-pin-close').addEventListener('click', function () {
				close([n.dataset.key]);
				n.classList.add('is-gone'); setTimeout(function () { n.hidden = true; }, 220);
			});
		});
		if (late.length) close(late);
	})();</script>
	{/if}

	{$overview_top nofilter}
	{* ---------- Planet ---------- *}
	<section class="ng-dash-hero">
		<a class="ng-dash-planet{if !$no3d && isset($premium_views.galaxy_system)} is-3dwait{/if}" data-g="{$galaxy}" data-s="{$system}" data-p="{$planet}" href="game.php?page=galaxy&amp;galaxy={$galaxy}&amp;system={$system}" title="{$LNG.lm_galaxy}">
			<img src="{$dpath}planeten/s/{$planet_image}.webp" alt="{$planet_name}" width="170" height="170">
		</a>
		{if !$no3d && isset($premium_views.galaxy_system)}<script type="module">
			// rotating 3D globe when the 3D views are installed; the picture stays otherwise
			import('{$smarty.const.HTTP_BASE}premium/views3d/js/system3d.js?v={$REV|default:1}').then(function (m) { m.mountGlobe(document.querySelector('.ng-dash-planet'), '{$dpath}planeten/tex/'); }).catch(function () { document.querySelector('.ng-dash-planet').classList.remove('is-3dwait'); });
		</script>{/if}
		<div class="ng-dash-hero-info">
			<span class="ng-dash-kicker">{$LNG["type_planet_{$planet_type}"]}</span>
			<h2 class="ng-dash-name">
				<a href="#" onclick="return Dialog.PlanetAction();" title="{$LNG.ov_planetmenu}">{$planet_name}</a>
				<i class="bi bi-pencil-square" aria-hidden="true"></i>
			</h2>
			<a class="ng-dash-coords" href="game.php?page=galaxy&amp;galaxy={$galaxy}&amp;system={$system}"><i class="bi bi-geo-alt" aria-hidden="true"></i> [{$galaxy}:{$system}:{$planet}]</a>

			<dl class="ng-dash-facts">
				<div>
					<dt>{$LNG.ov_fields}</dt>
					<dd>{$planet_field_current} / {$planet_field_max}
						<span class="ng-dash-bar{if $planet_field_pct >= 90} is-warn{/if}" role="progressbar" aria-valuenow="{$planet_field_pct}" aria-valuemin="0" aria-valuemax="100"><i style="width:{$planet_field_pct}%"></i></span>
					</dd>
				</div>
				<div><dt>{$LNG.ov_temperature}</dt><dd class="ng-temp" style="--t-a:{$planet_temp_a}%;--t-b:{$planet_temp_b}%;--t-col:{$planet_temp_col}">
					<span class="ng-temp-vals"><i class="bi bi-thermometer-half" aria-hidden="true"></i><b>{$planet_temp_min}{$LNG.ov_temp_unit}</b><span>–</span><b>{$planet_temp_max}{$LNG.ov_temp_unit}</b></span>
					<span class="ng-temp-scale" aria-hidden="true"><i class="ng-temp-range"></i></span>
				</dd></div>
				<div><dt>{$LNG.ov_diameter}</dt><dd>{$planet_diameter} km</dd></div>
			</dl>

			<div class="ng-dash-hero-links">
				{if $moon}
				<a class="ng-dash-chip" href="game.php?page=overview&amp;cp={$moon.id}" title="{$moon.name}">
					<img src="{$dpath}planeten/s/{$moon.image}.webp" alt="" width="22" height="22">
					{$moon.name}{if $moon.planet_type == 3} ({$LNG.fcm_moon}){/if}
				</a>
				{/if}
			</div>
		</div>
	</section>

	{* ---------- Key figures ---------- *}
	<section class="ng-dash-stats">
		<a class="ng-dash-stat" href="game.php?page=statistics">
			<i class="bi bi-trophy" aria-hidden="true"></i>
			<strong>{if $stat_rank > 0}#{$stat_rank}{else}–{/if}</strong>
			<span>{$LNG.ov_place} {$LNG.ov_of} {$stat_players}</span>
		</a>
		<a class="ng-dash-stat" href="game.php?page=statistics">
			<i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
			<strong>{$stat_points}</strong>
			<span>{$LNG.ov_points}</span>
		</a>
		<a class="ng-dash-stat{if $hostile_fleets > 0} is-alert{/if}" href="game.php?page=fleetTable">
			<i class="bi {if $hostile_fleets > 0}bi-exclamation-octagon{else}bi-rocket-takeoff{/if}" aria-hidden="true"></i>
			<strong>{$own_fleets}{if $hostile_fleets > 0} <small>+{$hostile_fleets}</small>{/if}</strong>
			<span>{if $hostile_fleets > 0}{$LNG.ov_dash_hostile}{else}{$LNG.ov_dash_fleets}{/if}</span>
		</a>
		<div class="ng-dash-stat">
			<i class="bi bi-people" aria-hidden="true"></i>
			<strong>{$users_online}</strong>
			<span>{$LNG.ov_dash_online}</span>
		</div>
	</section>

	{if !empty($fleet_groups)}
	<section class="ng-dash-panel ng-dash-fleets">
		<h3><i class="bi bi-rocket-takeoff" aria-hidden="true"></i> {$LNG.fc_moving} <span class="ng-fc-count">{$fleet_groups|@count}</span></h3>
		{include file="fleet.events.tpl"}
	</section>
	{/if}

	{* ---------- Running orders ---------- *}
	<section class="ng-dash-panel">
		<h3><i class="bi bi-activity" aria-hidden="true"></i> {$LNG.ov_dash_activity}</h3>
		<div class="ng-dash-queues">
		{foreach $dash_queues as $q}
			{assign var="job" value=$q.job}
			<a class="ng-dash-queue{if !$job} is-idle{/if}" href="{$q.url}">
				<div class="ng-q-ring{if $job} is-live{/if}" style="--p:{if $job}{$job.pct}{else}0{/if}"{if $job} data-total="{$job.total}" data-left="{$job.timeleft}"{/if}>
					<svg viewBox="0 0 100 100" aria-hidden="true"><circle class="ng-q-track" cx="50" cy="50" r="45"/><circle class="ng-q-arc" cx="50" cy="50" r="45" pathLength="100"/></svg>
					{if $job}<img src="{$dpath}{$job.id|ngimg}" alt="" width="58" height="58"><span class="ng-q-pct">{$job.pct|string_format:'%d'}%</span>{else}<i class="bi {$q.icon}" aria-hidden="true"></i>{/if}
				</div>
				<div class="ng-q-info">
					<small class="ng-q-label"><i class="bi {$q.icon}" aria-hidden="true"></i>{$q.label}</small>
				{if $job}
					<strong>{$LNG.tech[$job.id]}</strong>
					<span class="ng-q-lvl">{if $q.key == 'fleet'}× {$job.level}{else}{$LNG.ov_dash_level} <b>{$job.level}</b>{/if}{if $job.queued > 1} <span class="ng-dash-more">+{$job.queued - 1} {$LNG.ov_dash_queued}</span>{/if}</span>
					<span class="ng-q-time timer" data-time="{$job.timeleft}">{$job.starttime}</span>
				{else}
					<strong class="ng-dash-free">{$LNG.ov_free}</strong>
					<span class="ng-dash-cta">{$LNG.ov_dash_start} <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
				{/if}
				</div>
			</a>
		{/foreach}
		</div>
	</section>

	{$overview_extra nofilter}

	{* ---------- Production ---------- *}
	<section class="ng-dash-panel">
		<h3><i class="bi bi-boxes" aria-hidden="true"></i> {$LNG.ov_dash_production}</h3>
		<div class="ng-dash-res">
		{foreach $production as $res_id => $res}
			<div class="ng-dash-res-card{if $res.fill >= 100} is-full{elseif $res.fill >= 90} is-warn{/if}">
				<div class="ng-dash-res-head">
					<img src="{$dpath}img/res/{$res.name}.webp" alt="" width="42" height="42">
					<div>
						<span class="ng-dash-res-name">{$LNG.tech.$res_id}</span>
						<span class="ng-dash-res-rate">+{$res.per_hour|number_format:0:',':'.'} {$LNG.per_hour} <em>· {$res.per_day|number_format:0:',':'.'}/{$LNG.ov_dash_day}</em></span>
					</div>
				</div>
				<strong class="ng-dash-res-amount">{$res.current|number_format:0:',':'.'}</strong>
				<span class="ng-dash-bar{if $res.fill >= 90} is-warn{/if}"><i style="width:{$res.fill}%"></i></span>
				<div class="ng-dash-res-bottom">
					<span>{$LNG.ov_dash_cap} {$res.max|number_format:0:',':'.'}</span>
					<span class="ng-dash-res-state">{if $res.fill >= 100}<i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$LNG.ov_dash_full}{elseif $res.full_in != ''}{$LNG.ov_dash_full_in} {$res.full_in}{/if}</span>
				</div>
			</div>
		{/foreach}
			<div class="ng-dash-res-card is-energy{if $energy.net < 0} is-full{/if}">
				<div class="ng-dash-res-head">
					<img src="{$dpath}img/res/energy.webp" alt="" width="42" height="42">
					<div>
						<span class="ng-dash-res-name">{$LNG.tech.911}</span>
						<span class="ng-dash-res-rate{if $energy.net < 0} is-bad{/if}">{$LNG.ov_dash_balance} {if $energy.net > 0}+{/if}{$energy.net|number_format:0:',':'.'}</span>
					</div>
				</div>
				<strong class="ng-dash-res-amount">{$energy.used|number_format:0:',':'.'} <small>/ {$energy.max|number_format:0:',':'.'}</small></strong>
				<span class="ng-dash-bar{if $energy.net < 0} is-warn{/if}"><i style="width:{if $energy.max > 0}{min(100, $energy.used / $energy.max * 100)}{else}100{/if}%"></i></span>
				<div class="ng-dash-res-bottom">
					<span>{$LNG.ov_dash_used}</span>
					<a href="game.php?page=resources">{$LNG.lm_resources} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
				</div>
			</div>
		</div>
	</section>

	{* ---------- Recruiting ---------- *}
	{if $referral}
	<section class="ng-dash-panel ng-ref">
		<h3><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.ref_card_title}</h3>
		<p class="ng-ref-lead">{$LNG.ref_card_text|sprintf:$referral.bonus:$referral.bonus:$referral.level}</p>
		<div class="ng-ref-link">
			<input type="text" readonly value="{$referral.link}" id="ng-ref-input" aria-label="{$LNG.ref_card_title}" onclick="this.select()">
			<button type="button" class="ng-ref-copy" data-done="{$LNG.ref_copied}" onclick="var b=this,i=document.getElementById('ng-ref-input');(navigator.clipboard?navigator.clipboard.writeText(i.value):Promise.reject()).catch(function(){ i.select(); document.execCommand('copy'); }).then(function(){ var t=b.innerHTML; b.textContent=b.dataset.done; setTimeout(function(){ b.innerHTML=t; },1600); });"><i class="bi bi-clipboard" aria-hidden="true"></i> {$LNG.ref_copy}</button>
			<button type="button" class="ng-ref-copy" hidden data-ref-share onclick="navigator.share({ title: 'ultimateXnova', url: document.getElementById('ng-ref-input').value }).catch(function () {})"><i class="bi bi-box-arrow-up" aria-hidden="true"></i> {$LNG.ref_share}</button>
			<script data-ng-run>if (navigator.share && matchMedia('(pointer: coarse)').matches) document.querySelector('[data-ref-share]').hidden = false;</script>
		</div>
		{if $ref_links}
		<ul class="ng-ref-list">
			{foreach $ref_links as $r}
			<li><span>{$r.name}</span>{if $r.paid}<em class="is-paid"><i class="bi bi-check2-circle" aria-hidden="true"></i> {$LNG.ref_paid}</em>{else}<em>{$LNG.ref_level|sprintf:$r.level:$referral.level}</em>{/if}</li>
			{/foreach}
		</ul>
		{/if}
	</section>
	{/if}

	{* ---------- News & team ---------- *}
	{if !empty($admins_online)}
	<section class="ng-dash-panel">
		{if !empty($admins_online)}
		<p class="ng-dash-team"><i class="bi bi-shield-check" aria-hidden="true"></i> {$LNG.ov_admins_online}
			{foreach $admins_online as $admin_id => $admin_name}
				<a href="#" onclick="return Dialog.PM({$admin_id});">{$admin_name}</a>{if !$admin_name@last}, {/if}
			{/foreach}
		</p>
		{/if}
	</section>
	{/if}
</div>
{/block}
{block name="script" append}
<script>
// progress bars of the running orders follow the countdown
(function () {
	var started = Date.now();
	var rings = document.querySelectorAll('.ng-dash-queue .ng-q-ring.is-live');
	if (!rings.length) return;
	setInterval(function () {
		var passed = (Date.now() - started) / 1000;
		rings.forEach(function (ring) {
			var total = +ring.dataset.total, left = +ring.dataset.left - passed;
			var p = Math.max(0, Math.min(100, 100 - left / total * 100));
			ring.style.setProperty('--p', p.toFixed(1));
			var pct = ring.querySelector('.ng-q-pct');
			if (pct) pct.textContent = Math.floor(p) + '%';
		});
	}, 1000);
})();
</script>
{/block}
