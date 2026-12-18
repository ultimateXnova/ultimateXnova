{block name="title" prepend}{$LNG.siteTitleNews}{/block}
{block name="content"}<h1>{$LNG.siteTitleNews}</h1>
{foreach $news_list as $c_news}
{if !$c_news@first}<hr>{/if}
<div class="box-border dark-blur-bg box-shadow-large">
    <h1 class="login-heading">{$c_news.title}</h1>
    <div class="info">{$c_news.from}</div>
    <br><div><p>{$c_news.text}</p></div>
</div>
    {foreachelse}
<div class="box-border dark-blur-bg box-shadow-large">
    <h1 class="login-heading">{$LNG.news_does_not_exist}</h1>
</div>
{/foreach}
{/block}
