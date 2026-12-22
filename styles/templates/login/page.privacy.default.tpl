{block name="title" prepend}{$LNG.siteTitlePrivacy}{/block}
{block name="content"}
<div class="ng-imprint ng-privacy">
	<h1 class="ng-imprint-title">{$LNG.privacyTitle}</h1>
	<div class="ng-imprint-grid">
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-building" aria-hidden="true"></i>{$LNG.privacyController}</h2>
			{if $privacy_controller}<address>{$privacy_controller}</address>{else}<p class="ng-imprint-empty">{$LNG.privacyMissing}</p>{/if}
		</section>
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-envelope" aria-hidden="true"></i>{$LNG.privacyContact}</h2>
			<p>{$privacy_contact}</p>
		</section>
		{foreach $privacy_sections as $s}
		<section class="ng-imprint-card ng-imprint-wide box-border dark-blur-bg box-shadow-large" id="privacy-{$s.key}">
			<h2><i class="bi {$s.icon}" aria-hidden="true"></i>{$s.title}</h2>
			<p>{$s.text}</p>
		</section>
		{/foreach}
	</div>
	<p class="ng-privacy-updated">{$LNG.privacyUpdated}: {$privacy_updated}</p>
</div>
{/block}
