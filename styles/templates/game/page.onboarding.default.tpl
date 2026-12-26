{block name="title" prepend}{$LNG.tour_name}{/block}
{block name="content"}
<link rel="stylesheet" href="{$dpath}css/onboarding.css?v={$REV}">
<script src="./scripts/game/theme.js?v={$REV}"></script>
<main class="ob">
	<form class="ob-box" id="ob" method="post" novalidate action="game.php?page=onboarding&amp;mode=choose" data-of="{$LNG.ob_step}" data-next="{$LNG.ob_next}" data-start="{$LNG.ob_start}">
		<header class="ob-head">
			<img class="ob-logo" src="./styles/resource/images/ultimatexnova.svg" alt="{$game_name}">
			<p class="ob-hello">{$LNG.ob_hello}</p>
			<div class="ob-bar" aria-hidden="true">{foreach $ob_steps as $s}<i></i>{/foreach}</div>
			<p class="ob-of" aria-live="polite"></p>
		</header>

		<div class="ob-steps">
		{foreach $ob_steps as $s}
			{if $s == 'name'}
			<fieldset class="ob-step" data-step="name" hidden>
				<legend>{$LNG.ob_name}</legend>
				<div class="ob-fields">
					<label class="ob-field"><i class="bi bi-person" aria-hidden="true"></i><input type="text" name="username" value="{$ob_user|escape}" minlength="3" maxlength="25" autocomplete="off" autocapitalize="words" spellcheck="false" aria-label="{$LNG.ob_name}" required></label>
					<p class="ob-bad" data-for="username" role="alert" hidden></p>
				</div>
				<p class="ob-note">{$LNG.ob_name_hint}</p>
			</fieldset>
			{elseif $s == 'save'}
			<fieldset class="ob-step" data-step="save" data-must="{if $ob_must_save}1{else}0{/if}" hidden>
				<legend>{$LNG.sec_title}</legend>
				<p class="ob-lead">{$LNG.sec_why}</p>
				<div class="ob-fields">
					<label class="ob-field"><i class="bi bi-envelope" aria-hidden="true"></i><input type="email" name="email" maxlength="64" autocomplete="email" placeholder="{$LNG.op_email_adress}" aria-label="{$LNG.op_email_adress}"></label>
					<p class="ob-bad" data-for="email" role="alert" hidden></p>
					<label class="ob-field"><i class="bi bi-lock" aria-hidden="true"></i><input type="password" name="password" maxlength="128" autocomplete="new-password" placeholder="{$LNG.sec_password}" aria-label="{$LNG.sec_password}"></label>
					<p class="ob-bad" data-for="password" role="alert" hidden></p>
					<small class="ob-small">{$ob_pw_hint}</small>
					{$ob_extra nofilter}
				</div>
				{if !$ob_must_save}<p class="ob-note"><button type="submit" class="ob-skip" name="later" value="1">{$LNG.sec_later}</button></p>{/if}
			</fieldset>
			{elseif $s == 'uni'}
			<fieldset class="ob-step" data-step="uni" hidden>
				<legend>{$LNG.ob_uni}</legend>
				<div class="ob-cards">
				{foreach $ob_universes as $u}
					<label class="ob-card" style="--c:{$u.color}">
						<input type="radio" name="uni" value="{$u.id}" data-color="{$u.color}" data-own="{if $u.own}1{else}0{/if}" {if $u.current}checked{/if}>
						<span class="ob-in">
							<span class="ob-orb" aria-hidden="true"></span>
							<b>{$u.name}</b>
							{if $u.best}<small class="ob-best"><i class="bi bi-people-fill" aria-hidden="true"></i> {$LNG[$u.best]}</small>{/if}
							<span class="ob-facts">
								<span><i class="bi bi-people" aria-hidden="true"></i>{$LNG.mv_players|sprintf:$u.players}</span>
								<span><i class="bi bi-speedometer2" aria-hidden="true"></i>{$LNG.si_t_game} ×{$u.speed}</span>
								<span><i class="bi bi-rocket-takeoff" aria-hidden="true"></i>{$LNG.si_t_fleet} ×{$u.fleet}</span>
								<span><i class="bi bi-gear-wide-connected" aria-hidden="true"></i>{$LNG.si_t_prod} ×{$u.prod}</span>
							</span>
						</span>
					</label>
				{/foreach}
				</div>
				<p class="ob-note">{$LNG.ob_uni_hint}</p>
			</fieldset>
			{elseif $s == 'design'}
			<fieldset class="ob-step" data-step="design" hidden>
				<legend>{if $ob_designs}{$LNG.ob_design}{else}{$LNG.ob_color}{/if}</legend>
				{if $ob_designs}<div class="ob-cards is-wide">
					<label class="ob-card">
						<input type="radio" name="design" value="classic" {if !$ob_alt_on}checked{/if}>
						<span class="ob-in"><img src="{$dpath}img/onboarding/classic.webp" alt="" width="960" height="560"><b>{$LNG.ob_classic}</b><small>{$LNG.ob_classic_hint}</small></span>
					</label>
				{foreach $ob_designs as $d}
					<label class="ob-card">
						<input type="radio" name="design" value="{$d.key}" {if $d.on}checked{/if}>
						<span class="ob-in"><img src="{$d.image}" alt="" width="960" height="560"><b>{$d.name}</b><small>{$d.hint}</small></span>
					</label>
				{/foreach}
				</div>
				{/if}
				{if $ob_colors_on}<div class="ob-tint">
				<p class="ob-sub">{$LNG.ob_color}</p>
				<div class="ob-colors">
					<label class="ob-color is-uni" style="--c:{$ob_uni_color}"><input type="radio" name="color" value="" {if $ob_own == ''}checked{/if}><span></span><small>{$LNG.op_theme_uni}</small></label>
				{foreach $ob_presets as $color => $name}
					<label class="ob-color" style="--c:{$color}"><input type="radio" name="color" value="{$color}" {if $color == $ob_own}checked{/if}><span></span><small>{$name}</small></label>
				{/foreach}
					<label class="ob-color is-own" style="--c:#ffffff"><input type="radio" name="color" value="own"><span><i class="bi bi-eyedropper" aria-hidden="true"></i><input type="color" name="color_own" value="{$ob_uni_color}" aria-label="{$LNG.op_theme_custom}"></span><small>{$LNG.op_theme_own}</small></label>
				</div>
				</div>{/if}
				<p class="ob-note">{$LNG.ob_later}</p>
			</fieldset>
			{/if}
		{/foreach}
		</div>

		<footer class="ob-foot">
			<button type="button" class="ob-btn is-back"><i class="bi bi-chevron-left" aria-hidden="true"></i>{$LNG.ob_back}</button>
			<button type="submit" class="ob-btn is-main"><span></span><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
		</footer>
	</form>
</main>
<script src="{$dpath}js/onboarding.js?v={$REV}"></script>
{/block}
