{if $pager}<nav class="adm-pager">{foreach $pager as $link}{if $link.1}<a href="{$link.1|escape}">{$link.0}</a>{else}<span class="{$link.2}">{$link.0}</span>{/if}{/foreach}</nav>{/if}
