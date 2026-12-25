	<footer>
		{foreach $cronjobs as $cronjob}<img src="cronjob.php?cronjobID={$cronjob}" alt="">{/foreach}

		<div style="z-index:9999;" class="dark-blur-bg footer-container box-shadow-large">
			<span class="font-size-12 px-2 border-end footer-time"><i class="bi bi-clock" aria-hidden="true"></i> <span class="servertime">{$servertime}</span></span>
			{if isModuleAvailable($smarty.const.MODULE_SERVER_INFO)}
			<button type="button" class="font-size-12 px-2 border-end text-white ng-uni-btn" id="ng-uni-btn" aria-expanded="false" aria-controls="ng-uni-panel">{$LNG.si_universe_info}</button>
			{/if}

			<a class="font-size-12 px-2 border-end text-white hover-underline" href="index.php?page=rules" onclick="Dialog.modal(this.href, 820); return false;">{$LNG.lm_rules}</a>
			<a class="font-size-12 px-2 border-end text-white hover-underline" href="game.php?page=wiki">{$LNG.wiki}</a>
			{if isModuleAvailable($smarty.const.MODULE_SUPPORT) || isModuleAvailable($smarty.const.MODULE_QUESTIONS)}
			<a class="font-size-12 px-2 border-end text-white hover-underline" href="game.php?page={if isModuleAvailable($smarty.const.MODULE_SUPPORT)}ticket{else}questions{/if}" onclick="Dialog.modal(this.href, 900); return false;">{$LNG.lm_help}</a>
			{/if}

			{if isModuleAvailable($smarty.const.MODULE_DISCORD)}
			<a class="font-size-12 px-2 border-end text-white hover-underline" href="{$discord_url}" target="copy">Discord</a>
			{/if}
			{if isModuleAvailable($smarty.const.MODULE_CHANGELOG)}
			<a class="font-size-12 px-2 border-end text-white hover-underline" href="game.php?page=changelog" onclick="Dialog.modal(this.href, 820); return false;">{$LNG.lm_changelog}</a>
			{/if}
			<a class="font-size-12 px-2 border-end text-white hover-underline" href="index.php?page=privacy" target="_blank" rel="noopener">{$LNG.lm_privacy}</a>
			<a href="https://github.com/Pfahli" target="_blank" class="font-size-12 px-2 text-white{if !empty($commit)} border-end{/if}">Designed by Pfahli</a>
			{if !empty($commit)}
			<a href="https://github.com/ultimateXnova/ultimateXnova/commit/{$commit}" target="_blank" rel="noopener" class="font-size-12 px-2 text-white hover-underline footer-commit" title="{$commit}"><i class="bi bi-git" aria-hidden="true"></i> {$commit_short}</a>
			{/if}
		</div>
		{if isModuleAvailable($smarty.const.MODULE_SERVER_INFO)}
		<div class="ng-uni-panel" id="ng-uni-panel" role="dialog" aria-labelledby="ng-uni-title" hidden>
			<div class="ng-uni-head"><i class="bi bi-globe2" aria-hidden="true"></i><span id="ng-uni-title">{$uni_name}</span><small>{$LNG.si_universe_info}</small></div>
			<div class="ng-uni-speeds">
				{foreach $uni_info.speed as $r}
				<div class="ng-uni-tile"><i class="bi {$r[0]}" aria-hidden="true"></i><b>{$r[2]}</b><span>{$r[1]}</span></div>
				{/foreach}
			</div>
			<dl class="ng-uni-rules">
				{foreach $uni_info.rules as $r}
				<div><dt><i class="bi {$r[0]}" aria-hidden="true"></i>{$r[1]}</dt><dd>{$r[2]}</dd></div>
				{/foreach}
			</dl>
		</div>
		<script>
		(function () {
			var btn = document.getElementById('ng-uni-btn'), panel = document.getElementById('ng-uni-panel'), timer = 0, pinned = false;
			if (!btn || !panel) return;
			// straight in the page: the menu of the Immersive Mode would cut it off
			document.querySelectorAll('body > .ng-uni-panel').forEach(function (p) { if (p !== panel) p.remove(); });
			document.body.appendChild(panel);
			function place() {
				var r = btn.getBoundingClientRect(), w = panel.offsetWidth;
				panel.style.left = Math.max(8, Math.min(window.innerWidth - w - 8, r.left + r.width / 2 - w / 2)) + 'px';
				panel.style.bottom = (window.innerHeight - r.top + 12) + 'px';
			}
			function open() { clearTimeout(timer); if (!panel.hidden) return; panel.hidden = false; place(); btn.setAttribute('aria-expanded', 'true'); requestAnimationFrame(function () { panel.classList.add('is-open'); }); }
			function close() { pinned = false; panel.classList.remove('is-open'); panel.hidden = true; btn.setAttribute('aria-expanded', 'false'); }
			function later() { if (pinned) return; clearTimeout(timer); timer = setTimeout(close, 180); }
			btn.addEventListener('mouseenter', open);
			btn.addEventListener('mouseleave', later);
			panel.addEventListener('mouseenter', function () { clearTimeout(timer); });
			panel.addEventListener('mouseleave', later);
			btn.addEventListener('click', function () { if (pinned) { close(); } else { open(); pinned = true; } });
			document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { close(); btn.focus(); } });
			document.addEventListener('click', function (e) { if (!panel.hidden && !panel.contains(e.target) && e.target !== btn) close(); });
			window.addEventListener('resize', function () { if (!panel.hidden) place(); });
		})();
		</script>
		{/if}
	</footer>

{if $ga_active}
<script type="text/javascript">
	var _gaq = _gaq || [];
	_gaq.push(['_setAccount', '{$ga_key}']);
	_gaq.push(['_trackPageview']);

	(function() {
	var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
	ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
	var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
	})();
</script>
{/if}
{if $debug == 1}
<script type="text/javascript">
	onerror = handleErr;
</script>
{/if}
