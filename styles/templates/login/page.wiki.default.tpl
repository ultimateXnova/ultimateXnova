{block name="title" prepend}{$LNG.wiki}{/block}
{block name="script"}<link rel="stylesheet" href="styles/theme/nextgen/css/wiki.css?v={$smarty.const.ASSET_REV}">{/block}
{block name="content"}
<div class="ng-page ng-wiki-page">
	{if count($wiki_unis) > 1}
	<nav class="ng-wk-unis" aria-label="{$LNG.universe}">{foreach $wiki_unis as $id => $name}<a href="index.php?page=wiki&amp;uni={$id}" onclick="this.hash=location.hash"{if $id == $wiki_uni} class="is-on" aria-current="page"{/if}>{$name|escape:'html'}</a>{/foreach}</nav>
	{/if}
	{include file="wiki.body.tpl"}
</div>
{/block}
