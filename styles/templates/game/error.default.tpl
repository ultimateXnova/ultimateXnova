{block name="title" prepend}{$LNG.fcm_info}{/block}
{block name="content"}
<div class="ng-aa ng-msg">
	<section class="ng-ally-card">
		<i class="bi bi-info-circle ng-msg-ico" aria-hidden="true"></i>
		<div class="ng-msg-text">{$message nofilter}</div>
		{if !empty($redirect_buttons)}
		<div class="ng-aa-save">
			{foreach $redirect_buttons as $button}{if isset($button.url) && $button.label}<a class="ng-aa-btn{if !$button@first} is-ghost{/if}" href="{$button.url}">{$button.label}</a>{/if}{/foreach}
		</div>
		{/if}
	</section>
</div>
{/block}
