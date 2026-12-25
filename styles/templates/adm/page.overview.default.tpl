{block name="content"}
<div class="adm-page">
	<div class="adm-page-head">
		<h2>{$LNG.ow_overview}</h2>
	</div>

	<div class="adm-tiles">
		<a class="adm-tile" href="?page=players">
			<i class="bi bi-people" aria-hidden="true"></i>
			<span class="adm-tile-value">{$adm_stats.players|number_format:0:',':'.'}</span>
			<span class="adm-tile-label">{$LNG.adm_dash_players}</span>
		</a>
		<a class="adm-tile" href="?page=players&amp;f=online">
			<i class="bi bi-broadcast" aria-hidden="true"></i>
			<span class="adm-tile-value">{$adm_stats.online|number_format:0:',':'.'}</span>
			<span class="adm-tile-label">{$LNG.adm_dash_online}</span>
		</a>
		<a class="adm-tile" href="?page=fleets">
			<i class="bi bi-send" aria-hidden="true"></i>
			<span class="adm-tile-value">{$adm_stats.fleets|number_format:0:',':'.'}</span>
			<span class="adm-tile-label">{$LNG.mu_flying_fleets}</span>
		</a>
		<a class="adm-tile{if $adm_stats.tickets > 0} is-alert{/if}" href="?page=support">
			<i class="bi bi-life-preserver" aria-hidden="true"></i>
			<span class="adm-tile-value">{$adm_stats.tickets|number_format:0:',':'.'}</span>
			<span class="adm-tile-label">{$LNG.adm_dash_tickets}</span>
		</a>
	</div>

	<div class="adm-grid">
		<section class="adm-panel">
			<h3><i class="bi bi-activity" aria-hidden="true"></i> {$LNG.adm_dash_status}</h3>
			{if empty($Messages)}
				<p class="adm-status is-ok"><i class="bi bi-check-circle" aria-hidden="true"></i> {$LNG.ow_none}</p>
			{else}
				<ul class="adm-status-list">
				{foreach item=Message from=$Messages}
					<li class="adm-status is-warn"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> {$Message}</li>
				{/foreach}
				</ul>
			{/if}
		</section>

		<section class="adm-panel">
			<h3><i class="bi bi-lightning-charge" aria-hidden="true"></i> {$LNG.adm_dash_quick}</h3>
			<div class="adm-quicklinks">
				{if allowedTo('ShowNewsPage')}<a href="?page=news"><i class="bi bi-newspaper" aria-hidden="true"></i>{$LNG.mu_news}</a>{/if}
				{if allowedTo('ShowPlayersPage')}<a href="?page=players"><i class="bi bi-people" aria-hidden="true"></i>{$LNG.mu_user_list}</a>{/if}
				{if allowedTo('ShowUniversePage')}<a href="?page=universe"><i class="bi bi-sliders" aria-hidden="true"></i>{$LNG.pa_l_settings}</a>{/if}
				{if allowedTo('ShowGameSettingsPage')}<a href="?page=gameSettings"><i class="bi bi-joystick" aria-hidden="true"></i>{$LNG.pa_nav_rules}</a>{/if}
				{if allowedTo('ShowInfosPage')}<a href="?page=infos"><i class="bi bi-cpu" aria-hidden="true"></i>{$LNG.pa_nav_system}</a>{/if}
			</div>
		</section>

		<section class="adm-panel">
			<h3><i class="bi bi-github" aria-hidden="true"></i> {$LNG.adm_dash_project}</h3>
			<div class="adm-quicklinks">
				<a href="https://github.com/ultimateXnova/ultimateXnova/" target="_blank" rel="noopener"><i class="bi bi-house-door" aria-hidden="true"></i>{$LNG.adm_project_home}</a>
				<a href="https://github.com/ultimateXnova/ultimateXnova/issues" target="_blank" rel="noopener"><i class="bi bi-bug" aria-hidden="true"></i>GitHub Issues</a>
				<a href="https://github.com/ultimateXnova/ultimateXnova/commits/master" target="_blank" rel="noopener"><i class="bi bi-clock-history" aria-hidden="true"></i>{$LNG.ow_updates}</a>
				<a href="https://discord.gg/TUzu8AWPKM" target="_blank" rel="noopener"><i class="bi bi-discord" aria-hidden="true"></i>Discord</a>
			</div>
		</section>

		<section class="adm-panel adm-panel-wide">
			<h3><i class="bi bi-award" aria-hidden="true"></i> {$LNG.adm_dash_credits}</h3>
			<div class="adm-credits">
				<div>
					<h4>{$LNG.ow_proyect_leader}</h4>
					<p><a href="https://github.com/Pfahli" target="_blank" rel="noopener">Pfahli</a></p>
					<h4>{$LNG.ow_developers}</h4>
					<p>
						<a href="https://github.com/Pfahli" target="_blank" rel="noopener">Pfahli</a><br>
						<a href="https://github.com/koraykarakus" target="_blank" rel="noopener">koraykarakus</a><br>
						<a href="https://github.com/IntinteDAO" target="_blank" rel="noopener">IntinteDAO</a><br>
						<a href="https://github.com/mys" target="_blank" rel="noopener">mys</a><br>
						<a href="https://github.com/jkroepke" target="_blank" rel="noopener">Jan</a>
					</p>
				</div>
				<div>
					<h4>{$LNG.ow_translator}</h4>
					<ul class="adm-flags">
						<li><img src="styles/resource/images/login/flags/us.png" alt="English"> QwataKayean</li>
						<li><img src="styles/resource/images/login/flags/pt.png" alt="Português"> QwataKayean</li>
						<li><img src="styles/resource/images/login/flags/fr.png" alt="Français"> <a href="https://github.com/BigTwoProduction" target="_blank" rel="noopener">BigTwoProduction</a></li>
						<li><img src="styles/resource/images/login/flags/ru.png" alt="Русский"> InquisitorEA</li>
						<li><img src="styles/resource/images/login/flags/es.png" alt="Español"> Orion</li>
						<li><img src="styles/resource/images/login/flags/tr.png" alt="Türkçe"> romansmac</li>
						<li><img src="styles/resource/images/login/flags/it.png" alt="Italiano"> Dany92</li>
					</ul>
				</div>
				<div>
					<h4>{$LNG.ow_special_thanks}</h4>
					<p class="adm-thanks">
						<a href="https://github.com/Hilarious001" target="_blank" rel="noopener">Hilarious001</a> · Ralf M. · InquisitorEA · lucky · Metusalem · Meikel · Phil · Schnippi · Vobi · Sycrog · Raito · Chlorel · e-Zobar · Flousedid · jstar · scrippi
					</p>
				</div>
			</div>
		</section>
	</div>
</div>
{/block}
