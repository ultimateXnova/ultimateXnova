{block name="title" prepend}{$LNG.siteTitleDisclaimer}{/block}
{block name="content"}
<div class="ng-imprint">
	<h1 class="ng-imprint-title">{$LNG.siteTitleDisclaimer}</h1>
	<div class="ng-imprint-grid">
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-building" aria-hidden="true"></i>{$LNG.imprintProvider}</h2>
			{if $disclaimer_name}<p class="ng-imprint-name">{$disclaimer_name}</p>{/if}
			{if $disclaimer_address}<address>{$disclaimer_address}</address>{/if}
			{if !$disclaimer_name && !$disclaimer_address}<p class="ng-imprint-empty">{$LNG.imprintMissing}</p>{/if}
		</section>
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-envelope" aria-hidden="true"></i>{$LNG.imprintContact}</h2>
			<dl>
				{if $disclaimer_mail}<dt>{$LNG.imprintMail}</dt><dd><a href="mailto:{$disclaimer_mail}">{$disclaimer_mail}</a></dd>{/if}
				{if $disclaimer_phone}<dt>{$LNG.imprintPhone}</dt><dd><a href="tel:{$disclaimer_phone|replace:' ':''}">{$disclaimer_phone}</a></dd>{/if}
			</dl>
		</section>
		{if $disclaimer_register || $disclaimer_vat}
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-journal-check" aria-hidden="true"></i>{$LNG.imprintRegister}</h2>
			<dl>
				{if $disclaimer_register}<dt>{$LNG.imprintRegisterEntry}</dt><dd>{$disclaimer_register}</dd>{/if}
				{if $disclaimer_vat}<dt>{$LNG.imprintVat}</dt><dd>{$disclaimer_vat}</dd>{/if}
			</dl>
		</section>
		{/if}
		<section class="ng-imprint-card box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-person-badge" aria-hidden="true"></i>{$LNG.imprintResponsible}</h2>
			<p>{if $disclaimer_responsible}{$disclaimer_responsible}{else}{$disclaimer_name}{if $disclaimer_address}<br>{$disclaimer_address}{/if}{/if}</p>
		</section>
		<section class="ng-imprint-card ng-imprint-wide box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-shield-check" aria-hidden="true"></i>{$LNG.imprintDispute}</h2>
			<p>{$LNG.imprintDisputeText}</p>
		</section>
		{if $disclaimer_notice}
		<section class="ng-imprint-card ng-imprint-wide box-border dark-blur-bg box-shadow-large">
			<h2><i class="bi bi-info-circle" aria-hidden="true"></i>{$LNG.disclamerLabelNotice}</h2>
			<p>{$disclaimer_notice}</p>
		</section>
		{/if}
	</div>
</div>
{/block}
