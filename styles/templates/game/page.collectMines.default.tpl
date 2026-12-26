{block name="title" prepend}{$LNG.cm_collect_mines_submit}{/block}
{block name="content"}
<div class="ng-cm" id="ng-cm">
	<h2 class="ng-cm-title"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>{$LNG.cm_collect_mines_submit}</h2>
	{if $cm_done}
	<p class="ng-cm-lead"><i class="bi bi-check-circle" aria-hidden="true"></i>{$LNG.cm_done|sprintf:($cm_name|escape:'html')}</p>
	<div class="ng-cm-sum">
		{foreach $cm_here as $kind => $r}<span><img src="{$dpath}img/res/{$kind}.webp" alt="{$LNG.tech[$r.id]}"><b>+{$cm_done[$kind]|number}</b></span>{/foreach}
	</div>
	<div class="ng-cm-foot"><button type="button" class="ng-cm-go" onclick="Dialog.closeModal()">{$LNG.mn_close}</button></div>
	<script>if (window.ngReload) ngReload();</script>
	{elseif !$cm_list}
	<p class="ng-cm-lead">{$LNG.cm_no_others}</p>
	{else}
	<form action="game.php?page=collectMines&amp;mode=collect" method="post">
		<ul class="ng-cm-list">
			{foreach $cm_list as $p}
			<li><label>
				<input type="checkbox" name="planets[]" value="{$p.id}"{if $p.all > 0} checked{else} disabled{/if} data-metal="{$p.metal}" data-crystal="{$p.crystal}" data-deuterium="{$p.deuterium}">
				<img src="{$dpath}planeten/s/{$p.image}.webp" alt="" width="36" height="36">
				<span class="ng-cm-name"><b>{$p.name|escape:'html'}{if $p.moon} <i class="bi bi-moon" aria-hidden="true"></i>{/if}</b><small>[{$p.pos}]</small></span>
				{foreach $cm_here as $kind => $r}<span class="ng-cm-v is-{$kind}"><img src="{$dpath}img/res/{$kind}.webp" alt="{$LNG.tech[$r.id]}">{$p[$kind]|shortly_number}</span>{/foreach}
			</label></li>
			{/foreach}
		</ul>
		<h3 class="ng-cm-sub">{$LNG.cm_arrives|sprintf:($cm_name|escape:'html')}</h3>
		<div class="ng-cm-sum">
			{foreach $cm_here as $kind => $r}
			<label><input type="checkbox" name="res[]" value="{$kind}" checked data-have="{$r.have}" data-max="{$r.max}"><img src="{$dpath}img/res/{$kind}.webp" alt="{$LNG.tech[$r.id]}"><b data-sum="{$kind}">0</b></label>
			{/foreach}
		</div>
		<p class="ng-cm-full" hidden><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>{$LNG.cm_full}</p>
		<div class="ng-cm-foot">
			{if $cm_block}<span class="ng-cm-block"><i class="bi bi-hourglass-split" aria-hidden="true"></i>{$cm_block[0]}{if $cm_block[1]} <b data-left="{$cm_block[1]}"></b>{/if}</span>
			{elseif !$cm_any}<span class="ng-cm-block">{$LNG.cm_empty}</span>
			{elseif $cm_pause}<small>{$LNG.cm_pause|sprintf:$cm_pause}</small>{/if}
			<button type="submit" class="ng-cm-go"{if $cm_block || !$cm_any} disabled{/if} data-ready="{if $cm_block || !$cm_any}0{else}1{/if}"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>{$LNG.cm_collect_mines_submit}</button>
		</div>
	</form>
	<script>
	(function () {
		var box = document.getElementById('ng-cm'), go = box.querySelector('.ng-cm-go');
		function count() {
			var over = false, all = 0;
			box.querySelectorAll('[name="res[]"]').forEach(function (r) {
				var sum = 0;
				box.querySelectorAll('[name="planets[]"]:checked').forEach(function (p) { sum += +p.dataset[r.value]; });
				if (!r.checked) sum = 0;
				all += sum;
				var full = sum > 0 && +r.dataset.have + sum > +r.dataset.max; over = over || full;
				var out = box.querySelector('[data-sum="' + r.value + '"]'); out.textContent = '+' + sum.toLocaleString('en-US'); out.classList.toggle('is-full', full);
			});
			box.querySelector('.ng-cm-full').hidden = !over;
			go.disabled = go.dataset.ready !== '1' || all <= 0;
		}
		box.addEventListener('change', count); count();
		var left = box.querySelector('[data-left]');
		if (left) {
			var end = Date.now() + left.dataset.left * 1000;
			(function tick() {
				if (!left.isConnected) return;
				var s = Math.max(0, Math.ceil((end - Date.now()) / 1000));
				left.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
				if (s > 0) setTimeout(tick, 1000); else { left.parentNode.remove(); go.dataset.ready = '1'; count(); }
			})();
		}
	})();
	</script>
	{/if}
</div>
{/block}
