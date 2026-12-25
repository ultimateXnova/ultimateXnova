{block name="content"}
<div class="adm-page adm-an is-search">
<div class="adm-page-head">
	<h2>{$LNG.an_title}</h2>
	{if isset($gsc.tiles)}<div class="adm-an-range" role="group" aria-label="{$LNG.an_range}">
		{foreach $an_ranges as $r}<a class="adm-an-chip{if $r == $an_days} is-active{/if}" href="admin.php?page=analytics&amp;mode=search&amp;days={$r}">{$r} {$LNG.an_days}</a>{/foreach}
	</div>{/if}
</div>
{include file="page.analytics.tabs.tpl"}

{if $gsc.error}
<div class="adm-panel gsc-error"><h3><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$gsc.error}</h3>{if $gsc.detail}<p class="adm-note" dir="ltr">Google: {$gsc.detail}</p>{/if}</div>
{elseif $gsc.email && !$gsc.site}
<div class="adm-panel gsc-error"><h3><i class="bi bi-person-plus" aria-hidden="true"></i> {$LNG.gsc_none}</h3>
	<p><code class="gsc-mail">{$gsc.email|escape}</code></p>
	<p><a class="btn" href="https://search.google.com/search-console/users" target="_blank" rel="noopener noreferrer">{$LNG.gsc_open} <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></p></div>
{/if}

{if isset($gsc.tiles)}
<div class="adm-tiles adm-an-tiles">
	{foreach $gsc.tiles as $t}
	<div class="adm-tile"><i class="bi {$t.0}" aria-hidden="true"></i><span class="adm-tile-value">{$t.1}{if $t.3.0} <small class="gsc-change {$t.3.1}" title="{$LNG.gsc_versus}">{$t.3.0}</small>{/if}</span><span class="adm-tile-label">{$t.2}</span></div>
	{/foreach}
</div>
<div class="adm-grid">
	{foreach $gsc.kinds as $kind}
	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi {if $kind == 'clicks'}bi-cursor{else}bi-eye{/if}" aria-hidden="true"></i> {$LNG["gsc_`$kind`"]}</h3>
		<div class="adm-an-chart" style="--n: {count($gsc.series)}">
			<span class="adm-an-max">{$gsc["top_`$kind`"]}</span>
			{foreach $gsc.series as $s}<div class="adm-an-col" title="{$s.label}: {$s[$kind]} {$LNG["gsc_`$kind`"]}"><span class="adm-an-bar is-a" style="height: {$s["h_`$kind`"]}%"></span><small>{$s.label}</small></div>{/foreach}
		</div>
	</section>
	{/foreach}
	{foreach $gsc.lists as $l}
	<section class="adm-panel{if $l.key == 'queries' || $l.key == 'pages'} adm-panel-wide{/if}">
		<h3><i class="bi {$l.icon}" aria-hidden="true"></i> {$l.title}</h3>
		{if $l.rows}
		<div class="table-responsive">
		<table class="table table-dark adm-table gsc-table">
			<thead><tr><th>{$l.head}</th><th>{$LNG.gsc_clicks}</th><th>{$LNG.gsc_shown}</th>{if $l.key == 'queries' || $l.key == 'pages'}<th>{$LNG.gsc_ctr}</th><th>{$LNG.gsc_place}</th>{/if}</tr></thead>
			<tbody>{foreach $l.rows as $r}<tr>
				<td>{if $l.key == 'pages'}<a href="{$r.key|escape}" target="_blank" rel="noopener noreferrer" dir="ltr">{$r.name|escape}</a>{elseif $l.key == 'countries'}<span data-region="{$r.key|escape}">{$r.name|escape}</span>{else}{$r.name|escape}{/if}</td>
				<td>{$r.clicks|number_format:0:',':'.'}</td><td>{$r.shown|number_format:0:',':'.'}</td>{if $l.key == 'queries' || $l.key == 'pages'}<td>{$r.ctr} %</td><td>{$r.place}</td>{/if}
			</tr>{/foreach}</tbody>
		</table>
		</div>
		{else}<p class="adm-note">{$LNG.an_empty}</p>{/if}
	</section>
	{/foreach}
	{if $gsc.sitemaps}
	<section class="adm-panel adm-panel-wide">
		<h3><i class="bi bi-diagram-3" aria-hidden="true"></i> Sitemaps</h3>
		<div class="table-responsive">
		<table class="table table-dark adm-table gsc-table">
			<thead><tr><th>Sitemap</th><th>{$LNG.an_pages}</th><th>{$LNG.gsc_map_errors}</th><th>{$LNG.gsc_map_read}</th></tr></thead>
			<tbody>{foreach $gsc.sitemaps as $m}<tr><td dir="ltr">{$m.path|escape}</td><td>{$m.urls|number_format:0:',':'.'}</td><td>{$m.errors} / {$m.warnings}</td><td>{$m.read}</td></tr>{/foreach}</tbody>
		</table>
		</div>
	</section>
	{/if}
</div>
{/if}

{if !$gsc.email && $gsc.may}
<div class="adm-panel gsc-setup">
	<h3><i class="bi bi-plug" aria-hidden="true"></i> {$LNG.gsc_setup}</h3>
	{if !$gsc.ready}<p class="adm-note">{$LNG.gsc_missing}</p>{else}
	<ol>
		<li>{$LNG.gsc_step1} <a href="https://console.cloud.google.com/apis/library/searchconsole.googleapis.com" target="_blank" rel="noopener noreferrer">Google Cloud <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></li>
		<li>{$LNG.gsc_step2} <a href="https://console.cloud.google.com/iam-admin/serviceaccounts" target="_blank" rel="noopener noreferrer">Google Cloud <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></li>
		<li>{$LNG.gsc_step3}
			<form method="post" action="admin.php?page=analytics&amp;mode=change" enctype="multipart/form-data" class="gsc-form">
				<input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="what" value="connect">
				<input class="form-control" type="file" name="key" accept=".json,application/json" required aria-label="{$LNG.gsc_file}">
				<button class="btn btn-primary" type="submit">{$LNG.gsc_connect}</button>
			</form></li>
		<li>{$LNG.gsc_step4} <a href="https://search.google.com/search-console/users" target="_blank" rel="noopener noreferrer">Search Console <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></li>
	</ol>{/if}
</div>
{elseif !$gsc.email}<p class="adm-note">{$LNG.gsc_not_connected}</p>{/if}

{if $gsc.email}
<div class="gsc-foot">
	{if isset($gsc.last)}<span class="adm-note">{$LNG.gsc_asof|sprintf:$gsc.last}</span>{/if}
	{if $gsc.may && count($gsc.sites) > 1}
	<form method="post" action="admin.php?page=analytics&amp;mode=change"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="what" value="site">
		<select class="form-control form-select" name="site" onchange="this.form.submit()" aria-label="{$LNG.gsc_site}" dir="ltr">{foreach $gsc.sites as $s}<option value="{$s|escape}"{if $s == $gsc.site} selected{/if}>{$s|replace:'sc-domain:':''|escape}</option>{/foreach}</select></form>
	{elseif $gsc.site}<span class="adm-note" dir="ltr">{$gsc.site|replace:'sc-domain:':''|escape}</span>{/if}
	<form method="post" action="admin.php?page=analytics&amp;mode=change"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="what" value="refresh"><button class="btn" type="submit"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i> {$LNG.gsc_refresh}</button></form>
	{if $gsc.may}<form method="post" action="admin.php?page=analytics&amp;mode=change" onsubmit="return confirm(this.dataset.ask)" data-ask="{$LNG.gsc_disconnect}?"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="what" value="disconnect"><button class="btn" type="submit"><i class="bi bi-x-lg" aria-hidden="true"></i> {$LNG.gsc_disconnect}</button></form>{/if}
</div>
{/if}
</div>
{/block}
