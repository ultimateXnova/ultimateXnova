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
{if $analyticsEnable}
<script type="text/javascript" src="http://www.google-analytics.com/ga.js"></script>
<script type="text/javascript">
try{
var pageTracker = _gat._getTracker("{$analyticsUID}");
pageTracker._trackPageview();
} catch(err) {}</script>
{/if}
</body>
</html>
