{block name="title" prepend}{$LNG.fcm_info}{/block}
{block name="content"}
<div class="login-stage login-stage-single">
	<section class="box-border login-container dark-blur-bg box-shadow-large ng-notice" role="status">
		<i class="bi bi-info-circle ng-notice-ico" aria-hidden="true"></i>
		<p class="ng-notice-text">{if isset($message)}{$message}{/if}</p>
		{if !empty($redirect_buttons)}
			{foreach $redirect_buttons as $button}{if is_array($button) && isset($button.label)}
			<a class="ng-btn ng-btn-primary w-100" href="{$button.url}">{$button.label}</a>
			{/if}{/foreach}
		{else}
			<a class="ng-btn ng-btn-primary w-100" href="index.php">{$LNG.siteTitleIndex}</a>
		{/if}
	</section>
</div>
{/block}
