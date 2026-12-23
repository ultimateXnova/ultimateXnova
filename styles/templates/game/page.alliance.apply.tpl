{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<form action="game.php?page=alliance&amp;mode=apply&amp;id={$allyid}" method="post" class="ng-apply">
	<header class="ng-apply-head">
		<div class="ng-apply-logo">{if $allyImage}<img src="{$allyImage}" alt="">{else}<span>{$allyTag|truncate:3:""}</span>{/if}</div>
		<div>
			<small>{$LNG.al_request}</small>
			<h2>{$allyName} <em>[{$allyTag}]</em></h2>
			<span class="ng-apply-meta"><i class="bi bi-people" aria-hidden="true"></i>{$allyMembers}</span>
		</div>
	</header>
	<label class="ng-apply-field" for="message">
		<span>{$LNG.al_message}</span>
		<textarea name="text" id="message" rows="9" maxlength="2000" required oninput="this.form.querySelector('.ng-apply-count').textContent = this.value.length + ' / 2000'">{$applytext}</textarea>
		<small class="ng-apply-count">0 / 2000</small>
	</label>
	<div class="ng-apply-actions">
		<a href="game.php?page=alliance" class="ng-apply-back"><i class="bi bi-arrow-left" aria-hidden="true"></i>{$LNG.al_back}</a>
		<button type="submit" class="ng-apply-send"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.al_applyform_send}</button>
	</div>
	<script>(function () { var t = document.getElementById('message'); t.dispatchEvent(new Event('input')); t.focus(); t.setSelectionRange(t.value.length, t.value.length); })();</script>
</form>
{/block}
