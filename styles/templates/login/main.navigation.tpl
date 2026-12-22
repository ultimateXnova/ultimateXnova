<header>
	<div class="dark-blur-bg menu-container box-shadow-large">
		<div class="uk-container">

		<nav id="navbar" class="uk-navbar">
			<div class="uk-navbar-left"><a class="logo-link" href="index.php" title="{$LNG.siteTitleIndex}"><img class="logo" src="styles/resource/images/ultimatexnova.svg" alt="{$gameName}"/></a></div>
				<div class="uk-navbar-right">
				<ul class="uk-navbar-nav">
					<li class="menu-item">
						<a class="uk-preserve-width {if $page == 'index' || $page == ''}uk-active{/if}" href="index.php?page=index">{$LNG.siteTitleIndex}</a>
					</li>
					<li class="menu-item">
						<a class="uk-preserve-width {if $page == 'register'}uk-active{/if}" href="index.php?page=register">{$LNG.siteTitleRegister}</a>
					</li>
					{if isModuleAvailable(MODULE_LOGIN_NEWS)}
					<li class="menu-item">
						<a class="uk-preserve-width {if $page == 'news'}uk-active{/if}" href="index.php?page=news">{$LNG.siteTitleNews}</a>
					</li>
					{/if}
					<li class="menu-item">
						<a class="uk-preserve-width {if $page == 'rules'}uk-active{/if}" href="index.php?page=rules">{$LNG.siteTitleRules}</a>
					</li>
					<li class="menu-item">
						<a class="uk-preserve-width" href="https://discord.gg/9zRCUUaHaR" target="_blank" rel="noopener"><img src="styles/theme/nextgen/img/social/discord-mark-white.svg" width="30px" alt="Discord"></a>
					</li>
				</ul>

				{if count($languages) > 1}
				<i class="bi bi-list d-flex d-md-none px-3 fs-2 menu_icon" data-bs-toggle="offcanvas"
					data-bs-target="#phoneMenu"></i>

				<div class="dropdown ng-lang">
				<button class="ng-lang-btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{$LNG.registerLanguage}">
					<img src="styles/theme/nextgen/img/lang/{$lang}.svg" class="lang-flag" alt="">
					<span>{$lang|upper}</span>
				</button>
				<ul class="dropdown-menu dropdown-menu-end ng-lang-menu" aria-labelledby="dropdownMenuButton1">
						{foreach $languages as $langKey => $langName}
						<li>
								<a class="{if $langKey == $lang}is-current{/if}" href="?page={$page}&amp;lang={$langKey}" rel="alternate" hreflang="{$langKey}" title="{$langName}">
									<img src="styles/theme/nextgen/img/lang/{$langKey}.svg" class="lang-flag" alt="">
									<span>{$langName}</span>
									{if $langKey == $lang}<i class="bi bi-check2" aria-hidden="true"></i>{/if}
								</a>
							</li>
						{/foreach}
				</ul>
				</div>

				{/if}

				</div>

			</nav>
		</div>
	</div>

	<div class="offcanvas offcanvas-start dark-blur-bg box-shadow" id="phoneMenu">
	  <div class="offcanvas-header">
	    <span class="offcanvas-title fs-2">{$gameName}</span>
			<button type="button" class="btn-close btn-close-white" aria-label="Close"
				data-bs-dismiss="offcanvas"></button>
	  </div>
	  <div class="offcanvas-body p-0">

	    <ul style="list-style:none;" class="main-menu p-0 m-0">
				<li class="menu-item">
	  				<a class="fs-6 w-100 hover-color-yellow text-decoration-none py-2 border-light {if $page == 'index'}active{/if}" href="index.php?page=index">{$LNG.siteTitleIndex}</a>
	  			</li>
				<li class="menu-item">
					<a class="fs-6 w-100 hover-color-yellow text-decoration-none py-2 border-light {if $page == 'register'}active{/if}" href="index.php?page=register">{$LNG.siteTitleRegister}</a>
				</li>
				{if isModuleAvailable(MODULE_LOGIN_NEWS)}
	  			<li class="menu-item">
	  				<a class="fs-6 w-100 hover-color-yellow text-decoration-none py-2 border-light {if $page == 'news'}active{/if}" href="index.php?page=news">{$LNG.siteTitleNews}</a>
	  			</li>
				{/if}
	  			<li class="menu-item">
	  				<a class="fs-6 w-100 hover-color-yellow text-decoration-none py-2 border-light {if $page == 'rules'}active{/if}" href="index.php?page=rules">{$LNG.siteTitleRules}</a>
	  			</li>
				{if isModuleAvailable(MODULE_LOGIN_DISCLAIMER)}
	  			<li class="menu-item">
	  				<a class="fs-6 w-100 hover-color-yellow text-decoration-none py-2 border-light {if $page == 'disclaimer'}active{/if}" href="index.php?page=disclaimer">{$LNG.siteTitleDisclaimer}</a>
	  			</li>
				{/if}
	      </ul>
	  </div>
	</div>

</header>
<div class="uk-container">
