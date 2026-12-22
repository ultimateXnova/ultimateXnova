{block name="title" prepend}{$LNG.lm_fleettrader}{/block}
{block name="content"}
<div class="ng-ft">
	<div class="ng-ft-head">
		<div>
			<h2><i class="bi bi-recycle" aria-hidden="true"></i> {$LNG.ft_title}</h2>
			<span class="ng-ft-mode"><i class="bi bi-arrow-up-right" aria-hidden="true"></i> {$LNG.ft_mode}</span>
		</div>
		<span class="ng-ft-fee">{$LNG.ft_charge}: <b>{$charge}%</b></span>
	</div>

	{if empty($ft_ships)}
	<div class="ng-ft-none">
		<i class="bi bi-rocket" aria-hidden="true"></i>
		<strong>{$LNG.ft_none}</strong>
		<span>{$LNG.ft_none_hint}</span>
	</div>
	{else}
	<div class="ng-ft-body">
		<div class="ng-ft-ships">
			{foreach $ft_ships as $s}
			<button type="button" class="ng-ft-ship" data-id="{$s.id}" onclick="ngFtPick({$s.id})">
				<img src="{$dpath}{$s.img}" alt="" loading="lazy">
				<span class="ng-ft-ship-name">{$s.name}</span>
				<span class="ng-ft-ship-have">{$LNG.ft_have}: <b>{$s.have|number}</b></span>
			</button>
			{/foreach}
		</div>

		<form class="ng-ft-deal" action="game.php?page=fleetDealer" method="post" onsubmit="return ngFtSubmit(this, event)">
			<input type="hidden" name="mode" value="send">
			<input type="hidden" name="shipID" id="ng-ft-id">

			<div class="ng-ft-step">
				<div class="ng-ft-step-k"><i class="bi bi-box-arrow-up" aria-hidden="true"></i> {$LNG.ft_give}</div>
				<div class="ng-ft-give">
					<img id="ng-ft-img" src="" alt="">
					<div class="ng-ft-give-main">
						<strong id="ng-ft-name"></strong>
						<span class="ng-ft-give-have">{$LNG.ft_have}: <b id="ng-ft-have">0</b></span>
						<div class="ng-ft-count">
							<input type="number" name="count" id="ng-ft-count" min="0" value="0" oninput="ngFtCalc()">
							<button type="button" onclick="ngFtMax()">{$LNG.ft_max}</button>
						</div>
						<input type="range" id="ng-ft-range" min="0" value="0" oninput="document.getElementById('ng-ft-count').value=this.value;ngFtCalc()">
					</div>
				</div>
			</div>

			<div class="ng-ft-arrow"><i class="bi bi-arrow-down" aria-hidden="true"></i></div>

			<div class="ng-ft-step is-get">
				<div class="ng-ft-step-k"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i> {$LNG.ft_get}</div>
				<ul class="ng-ft-get">
					{foreach $ft_res as $rid => $r}
					<li data-res="{$rid}"><img src="{$dpath}img/res/{$r[0]}.webp" alt=""><span>{$r[1]}</span><b>+0</b></li>
					{/foreach}
				</ul>
			</div>

			<button type="submit" class="ng-ft-go" id="ng-ft-go" disabled><i class="bi bi-recycle" aria-hidden="true"></i> <span></span></button>
		</form>
	</div>
	{/if}
</div>
{block name="script" append}
<script>
var ngFt = { ships: {$ft_ships|json}, btn: "{$LNG.ft_btn|escape:'javascript'}", ask: "{$LNG.ft_ask|escape:'javascript'}", keep: "{$LNG.ft_keep|escape:'javascript'}" }, ngFtCur = null;
function ngFtFmt(n) { return Math.floor(n).toLocaleString('de-DE'); }
function ngFtPick(id) {
	ngFtCur = ngFt.ships.find(function (s) { return s.id === id; }); if (!ngFtCur) return;
	document.querySelectorAll('.ng-ft-ship').forEach(function (b) { b.classList.toggle('is-active', +b.dataset.id === id); });
	document.getElementById('ng-ft-id').value = id;
	document.getElementById('ng-ft-img').src = '{$dpath}' + ngFtCur.img;
	document.getElementById('ng-ft-name').textContent = ngFtCur.name;
	document.getElementById('ng-ft-have').textContent = ngFtFmt(ngFtCur.have);
	var r = document.getElementById('ng-ft-range'); r.max = ngFtCur.have; r.disabled = !ngFtCur.have;
	document.getElementById('ng-ft-count').max = ngFtCur.have;
	document.getElementById('ng-ft-count').value = ngFtCur.have ? 1 : 0;
	ngFtCalc();
}
function ngFtMax() { if (ngFtCur) { document.getElementById('ng-ft-count').value = ngFtCur.have; ngFtCalc(); } }
function ngFtCalc() {
	if (!ngFtCur) return;
	var c = document.getElementById('ng-ft-count'), n = Math.max(0, Math.min(ngFtCur.have, parseInt(c.value, 10) || 0));
	if (String(n) !== c.value && c.value !== '') c.value = n;
	document.getElementById('ng-ft-range').value = n;
	document.querySelectorAll('.ng-ft-get li').forEach(function (li) {
		var v = ngFtCur.pay[li.dataset.res] || 0;
		li.hidden = !v; li.querySelector('b').textContent = '+' + ngFtFmt(v * n);
	});
	var go = document.getElementById('ng-ft-go'); go.disabled = n < 1;
	go.querySelector('span').textContent = ngFt.btn.replace('%n', ngFtFmt(n)).replace('%s', ngFtCur.name);
}
function ngFtSubmit(form, ev) {
	if (form.dataset.ok) return true;
	ev.preventDefault();
	var n = parseInt(document.getElementById('ng-ft-count').value, 10) || 0;
	var list = Array.prototype.map.call(document.querySelectorAll('.ng-ft-get li:not([hidden])'), function (li) { return '<li>' + li.innerHTML + '</li>'; }).join('');
	Dialog.ask({ icon: 'bi-recycle', title: ngFt.ask.replace('%n', ngFtFmt(n)).replace('%s', ngFtCur.name), html: '<ul class="ng-ask-refund">' + list + '</ul>', ok: ngFt.btn.replace('%n', ngFtFmt(n)).replace('%s', ngFtCur.name), cancel: ngFt.keep })
		.then(function (yes) { if (yes) { form.dataset.ok = 1; form.submit(); } });
	return false;
}
(function () { var first = ngFt.ships.find(function (s) { return s.have > 0; }) || ngFt.ships[0]; if (first) ngFtPick(first.id); })();
</script>
{/block}
{/block}
