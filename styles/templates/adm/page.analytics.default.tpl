{block name="content"}
<div class="adm-page adm-an">
<div class="adm-page-head">
	<h2>{$LNG.an_title}</h2>
	<div class="adm-an-range" role="group" aria-label="{$LNG.an_range}">
		{foreach $an_ranges as $r}<a class="adm-an-chip{if $r == $an_days} is-active{/if}" href="admin.php?page=analytics&amp;days={$r}">{$r} {$LNG.an_days}</a>{/foreach}
	</div>
</div>
{include file="page.analytics.tabs.tpl"}

<div class="adm-tiles adm-an-tiles">
	{foreach $an_tiles as $t}
	<div class="adm-tile"><i class="bi {$t.icon}" aria-hidden="true"></i><span class="adm-tile-value">{$t.value}</span><span class="adm-tile-label">{$LNG[$t.label]}</span></div>
	{/foreach}
</div>

<div class="adm-grid">
	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi bi-globe2" aria-hidden="true"></i> {$LNG.an_chart_visits}</h3>
		<div class="adm-an-legend"><span class="is-a">{$LNG.an_uniques}</span><span class="is-b">{$LNG.an_views}</span></div>
		<div class="adm-an-chart" style="--n: {count($an_series)}">
			<span class="adm-an-max">{$an_max_visits}</span>
			{foreach $an_series as $s}
			<div class="adm-an-col" title="{$s.label}: {$s.uniques} {$LNG.an_uniques} · {$s.views} {$LNG.an_views}">
				<span class="adm-an-bar is-b" style="height: {$s.h_views}%"></span>
				<span class="adm-an-bar is-a" style="height: {$s.h_uniques}%"></span>
				<small>{$s.label}</small>
			</div>
			{/foreach}
		</div>
	</section>

	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi bi-activity" aria-hidden="true"></i> {$LNG.an_chart_players}</h3>
		<div class="adm-an-legend"><span class="is-a">{$LNG.an_active}</span><span class="is-c">{$LNG.an_regs}</span></div>
		<div class="adm-an-chart" style="--n: {count($an_series)}">
			<span class="adm-an-max">{$an_max_players}</span>
			{foreach $an_series as $s}
			<div class="adm-an-col is-pair" title="{$s.label}: {$s.active} {$LNG.an_active} · {$s.regs} {$LNG.an_regs}">
				<span class="adm-an-bar is-a" style="height: {$s.h_active}%"></span>
				<span class="adm-an-bar is-c" style="height: {$s.h_regs}%"></span>
				<small>{$s.label}</small>
			</div>
			{/foreach}
		</div>
	</section>

	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi bi-trophy" aria-hidden="true"></i> {$LNG.an_top}</h3>
		{if $an_top}
		<div class="table-responsive">
		<table class="table table-dark adm-table adm-an-table">
			<thead><tr><th>#</th><th>{$LNG.an_player}</th><th>{$LNG.an_days_active}</th><th>{$LNG.an_views}</th><th>{$LNG.an_points}</th><th>{$LNG.an_last}</th></tr></thead>
			<tbody>
			{foreach $an_top as $t}
				<tr>
					<td>{$t@iteration}</td>
					<td><a href="admin.php?page=players&amp;mode=view&amp;id={$t.user_id}">{$t.username}</a>{if $t.ally_tag} <small class="adm-an-tag">[{$t.ally_tag}]</small>{/if}</td>
					<td><div class="adm-an-meter"><span style="width: {$t.share}%"></span></div> {$t.days} / {$an_days}</td>
					<td>{$t.hits|number_format:0:',':'.'}</td>
					<td>{($t.total_points|default:0)|number_format:0:',':'.'}{if $t.total_rank} <small>(#{$t.total_rank})</small>{/if}</td>
					<td>{$t.last}</td>
				</tr>
			{/foreach}
			</tbody>
		</table>
		</div>
		{else}<p class="adm-note">{$LNG.an_empty}</p>{/if}
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-calendar3-week" aria-hidden="true"></i> {$LNG.an_weekdays}</h3>
		<div class="adm-an-chart is-small" style="--n: 7">
			{foreach $an_week as $w}
			<div class="adm-an-col" title="{$w.label}: {$w.n}"><span class="adm-an-bar is-a" style="height: {$w.h}%"></span><small>{$w.label}</small></div>
			{/foreach}
		</div>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-file-earmark-text" aria-hidden="true"></i> {$LNG.an_pages}</h3>
		{if $an_pages}
		<table class="table table-dark adm-table">
			<thead><tr><th>{$LNG.an_page}</th><th>{$LNG.an_uniques}</th><th>{$LNG.an_views}</th></tr></thead>
			<tbody>{foreach $an_pages as $p}<tr><td>{$LNG["an_page_`$p.page`"]|default:$p.page}</td><td>{$p.uniques|number_format:0:',':'.'}</td><td>{$p.views|number_format:0:',':'.'}</td></tr>{/foreach}</tbody>
		</table>
		{else}<p class="adm-note">{$LNG.an_empty}</p>{/if}
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> {$LNG.an_refs}</h3>
		{if $an_refs}
		<table class="table table-dark adm-table">
			<thead><tr><th>{$LNG.an_source}</th><th>{$LNG.an_uniques}</th></tr></thead>
			<tbody>{foreach $an_refs as $r}<tr><td>{$r.host|escape}</td><td>{$r.views|number_format:0:',':'.'}</td></tr>{/foreach}</tbody>
		</table>
		{else}<p class="adm-note">{$LNG.an_no_refs}</p>{/if}
	</section>
</div>
<p class="adm-note adm-an-privacy"><i class="bi bi-shield-check" aria-hidden="true"></i> {$LNG.an_privacy}</p>
</div>
{/block}
