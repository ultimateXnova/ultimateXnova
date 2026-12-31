{block name="content"}
<div class="adm-page aw-wiki" id="aw-wiki">
<div class="pa-bar"><label class="pa-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" id="aw-find" placeholder="{$LNG.aw_find}" aria-label="{$LNG.aw_find}" autocomplete="off"></label></div>
<p class="adm-empty" id="aw-none" hidden>{$LNG.aw_none}</p>
{foreach $areas as $area => $pages}
<section class="aw-area">
	<h2>{$area}</h2>
	{foreach $pages as $id => $page}
	<details class="aw-page" id="{$id}">
		<summary><i class="bi {$page.icon}" aria-hidden="true"></i><span>{$page.title}</span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
		<div class="aw-body">
			<p>{$page.text}</p>
			<a class="btn btn-secondary btn-sm" href="{$page.url|escape}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> {$LNG.aw_page}</a>
			{foreach $page.sections as $section}
			<div class="aw-section">
				{if $section.title != ''}<h3>{$section.title}</h3>{/if}
				<dl>{foreach $section.entries as $entry}<div class="aw-entry" id="{$entry.id}"><dt><a href="{$entry.url|escape}">{$entry.label}</a></dt><dd>{$entry.text}</dd></div>{/foreach}</dl>
			</div>
			{/foreach}
		</div>
	</details>
	{/foreach}
</section>
{/foreach}
</div>
{/block}
