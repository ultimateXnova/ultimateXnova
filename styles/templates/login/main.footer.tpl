</div>
<footer class="dark-blur-bg footer-container login-footer box-shadow-large">
	<a class="footer-brand" href="https://ultimatexnova.de/" title="ultimateXnova" target="_blank" rel="noopener">ultimateXnova</a>
	<span class="footer-version" title="Version">v{$VERSION}</span>
	<span class="footer-sep" aria-hidden="true">·</span>
	<span>Designed by <a href="https://github.com/Pfahli" target="_blank" rel="noopener">Pfahli</a></span>
	{if isModuleAvailable(MODULE_LOGIN_DISCLAIMER)}
		<span class="footer-sep" aria-hidden="true">·</span>
		<a href="index.php?page=disclaimer">{$LNG.siteTitleDisclaimer}</a>
	{/if}
	<span class="footer-sep" aria-hidden="true">·</span>
	<a href="index.php?page=privacy">{$LNG.siteTitlePrivacy}</a>
</footer>
</div>
<div id="dialog" style="display:none;"></div>
<script>
var LoginConfig = {
    'isMultiUniverse': {$isMultiUniverse|json},
	'unisWildcast': {$unisWildcast|json},
	'referralEnable' : {$referralEnable|json},
	'basePath' : {$basepath|json}
};
</script>
<div class="ng-consent{if !$analyticsEnable} is-note{/if}" id="ngConsent" role="dialog" aria-live="polite" aria-label="{$LNG.consentTitle}" hidden>
	<div class="ng-consent-text">
		<strong><i class="bi bi-shield-check" aria-hidden="true"></i>{$LNG.consentTitle}</strong>
		<p>{if $analyticsEnable}{$LNG.consentTextStats}{else}{$LNG.consentText}{/if} <a href="index.php?page=privacy#privacy-cookies">{$LNG.consentMore}</a></p>
	</div>
	<div class="ng-consent-actions">
		{if $analyticsEnable}<button type="button" class="ng-btn ng-btn-secondary" data-consent="essential">{$LNG.consentEssential}</button>{/if}
		<button type="button" class="ng-btn ng-btn-primary" data-consent="all">{if $analyticsEnable}{$LNG.consentAll}{else}{$LNG.consentOk}{/if}</button>
	</div>
</div>
<script>
(function () {
	// the choice is kept in localStorage, not in a cookie; statistics scripts load only after consent
	var KEY = 'ngConsent', box = document.getElementById('ngConsent'), stats = {$analyticsEnable|json};
	function loadStats() {
		if (!stats) return;
		var s = document.createElement('script');
		s.src = 'https://www.google-analytics.com/ga.js';
		s.onload = function () { try { _gat._getTracker({$analyticsUID|json})._trackPageview(); } catch (e) {} };
		document.head.appendChild(s);
	}
	var choice = null;
	try { choice = localStorage.getItem(KEY); } catch (e) {}
	if (choice === 'all') { loadStats(); return; }
	if (choice === 'essential') return;
	box.hidden = false;
	box.addEventListener('click', function (e) {
		var b = e.target.closest('[data-consent]');
		if (!b) return;
		try { localStorage.setItem(KEY, b.dataset.consent); } catch (err) {}
		box.classList.add('is-leaving');
		setTimeout(function () { box.hidden = true; }, 250);
		if (b.dataset.consent === 'all') loadStats();
	});
})();
</script>
</body>
</html>
