{block name="title" prepend}{$LNG.ov_planetmenu}{/block}
{block name="content"}
<div class="ng-pw-edit">
	<div class="ng-pw-head">
		<span class="ng-pl-globe ng-pw-ball" data-g="{$planet_pos.0}" data-s="{$planet_pos.1}" data-p="{$planet_pos.2}"><img src="{$dpath}planeten/s/{$planet_image}.webp" alt="" width="72" height="72"></span>
		<div><h2>{$planet_name}</h2><span>[{":"|implode:$planet_pos}]</span></div>
	</div>
	<form class="ng-pw-form" id="ng-pw-rename" data-mode="rename">
		<label for="ng-pw-name">{$LNG.ov_rename_label}</label>
		<div class="ng-pw-line">
			<input id="ng-pw-name" name="name" type="text" maxlength="20" value="{$planet_name}" autocomplete="off" spellcheck="false" required>
			<button type="submit" class="ng-pw-btn"><i class="bi bi-check-lg" aria-hidden="true"></i> {$LNG.ov_planet_rename}</button>
		</div>
	</form>
	{if $planet_leavable}
	<details class="ng-pw-leave">
		<summary><i class="bi bi-trash3" aria-hidden="true"></i> {$LNG.ov_delete_planet}<i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
		<form class="ng-pw-form" data-mode="delete">
			<label for="ng-pw-pass">{$ov_security_confirm}</label>
			<div class="ng-pw-line">
				<input id="ng-pw-pass" name="password" type="password" placeholder="{$LNG.ov_ac_password}" autocomplete="current-password" required>
				<button type="submit" class="ng-pw-btn is-danger">{$LNG.ov_delete_planet}</button>
			</div>
		</form>
	</details>
	{/if}
	<p class="ng-pw-msg" role="status" hidden></p>
</div>
<script>
(function () {
	var box = document.querySelector('.ng-pw-edit'), msg = box.querySelector('.ng-pw-msg');
	box.querySelectorAll('form').forEach(function (form) {
		form.addEventListener('submit', function (ev) {
			ev.preventDefault(); ev.stopImmediatePropagation();
			var btn = form.querySelector('button'); btn.disabled = true;
			fetch('game.php?page=overview&mode=' + form.dataset.mode + '&ajax=1', { method: 'POST', credentials: 'same-origin', body: new URLSearchParams(new FormData(form)) })
				.then(function (r) { return r.json(); }).then(function (d) {
					var bad = Array.isArray(d);
					msg.hidden = false; msg.classList.toggle('is-bad', bad); msg.textContent = bad ? d.join(' ') : d;
					btn.disabled = false;
					// the new name stands in several places: fetch the page behind the window again
					if (!bad) setTimeout(function () { Dialog.closeModal(); if (form.dataset.mode === 'rename') { if (window.ngReload) window.ngReload(); else location.reload(); } else location.href = 'game.php?page=overview'; }, 700);
				}).catch(function () { btn.disabled = false; msg.hidden = false; msg.classList.add('is-bad'); msg.textContent = '\u2716'; });
		});
	});
	// the turning planet, where the page shows planets in 3D
	if (document.querySelector('.has-globe')) import('{$smarty.const.HTTP_BASE}premium/views3d/js/system3d.js?v={$REV|default:1}').then(function (m) { m.mountGlobe(box.querySelector('.ng-pw-ball'), '{$dpath}planeten/tex/'); }).catch(function () {});
	var name = document.getElementById('ng-pw-name');
	if (window.matchMedia('(hover: hover)').matches) { name.focus(); name.select(); }
})();
</script>
{/block}
