{block name="title" prepend}{$LNG.lm_overview}{/block}
{block name="content"}
<div class="ng-aa">
	<form method="post" action="game.php?page=relocate&amp;mode=send" class="ng-ally-card">
		<h2><i class="bi bi-arrows-move" aria-hidden="true"></i>{ucwords($LNG.rl_relocate)}</h2>
		<p class="ng-aa-muted" style="margin:0 0 12px">{$info nofilter}</p>
		<div class="ng-fl-target">
			<label><span>{$LNG.fl_destiny}</span>
				<span class="ng-fl-coords">
					<input type="text" name="galaxy" value="{$galaxy}" maxlength="2" inputmode="numeric" aria-label="{$LNG.gl_galaxy}" required>
					<i>:</i>
					<input type="text" name="system" value="{$system}" maxlength="3" inputmode="numeric" aria-label="{$LNG.gl_solar_system}" required>
					<i>:</i>
					<input type="text" name="planet" value="{$planet}" maxlength="2" inputmode="numeric" aria-label="{$LNG.gl_pos}" required>
				</span>
			</label>
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-arrows-move" aria-hidden="true"></i>{ucwords($LNG.rl_relocate)}</button></div>
	</form>
</div>
{/block}
