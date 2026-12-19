{block name="title" prepend}{$LNG.siteTitleNews}{/block}
{block name="content"}
<div class="ng-page">
	<h1 class="ng-page-title">{$LNG.siteTitleNews}</h1>
	{foreach $news_list as $c_news}
		<article class="ng-card box-border dark-blur-bg box-shadow-large">
			<h2 class="ng-card-title">{$c_news.title}</h2>
			<div class="ng-card-meta"><i class="bi bi-broadcast" aria-hidden="true"></i> {$c_news.from}</div>
			<div class="ng-card-body">{$c_news.text}</div>
		</article>
	{foreachelse}
		<div class="ng-card ng-card-empty box-border dark-blur-bg box-shadow-large">
			<i class="bi bi-inbox" aria-hidden="true"></i>
			<p>{$LNG.news_does_not_exist}</p>
		</div>
	{/foreach}
</div>
{/block}
