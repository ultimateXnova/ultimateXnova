{block name="title" prepend}{$LNG.lm_changelog}{/block}
{block name="content"}
<div class="ng-cl">
	<h2 class="ng-cl-title"><i class="bi bi-journal-code" aria-hidden="true"></i>{$LNG.lm_changelog}</h2>
	{foreach $changelog_versions as $ver}
	<section class="ng-cl-ver">
		<header class="ng-cl-head">
			<span class="ng-cl-badge">v{$ver.version}</span>
			<span class="ng-cl-name">{$ver.name}</span>
			{if $ver.status}<span class="ng-cl-status"><i></i>{$ver.status}</span>{/if}
			<span class="ng-cl-count">{$ver.count} <i class="bi bi-check2-all" aria-hidden="true"></i></span>
		</header>
		<div class="ng-cl-grid">
			{foreach $ver.sections as $sec}
			<div class="ng-cl-sec{if $sec.fix} is-fix{/if}">
				<h3><i class="bi {$sec.icon}" aria-hidden="true"></i>{$sec.title}<small>{$sec.items|@count}</small></h3>
				<ul>{foreach $sec.items as $it}<li>{$it}</li>{/foreach}</ul>
			</div>
			{/foreach}
		</div>
	</section>
	{/foreach}
</div>
{/block}
