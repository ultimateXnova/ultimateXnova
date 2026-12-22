{block name="title" prepend}{$LNG.lm_buddylist}{/block}
{block name="content"}
<form name="buddy" id="buddy" action="game.php?page=buddyList&amp;mode=send&amp;ajax=1" method="post" class="ng-aa">
<input type="hidden" name="id" value="{$id}">
	<section class="ng-ally-card">
		<h2><i class="bi bi-person-plus" aria-hidden="true"></i>{$LNG.bu_request_message}</h2>
		<div class="ng-fl-route" style="margin-bottom:12px"><span><i class="bi bi-person" aria-hidden="true"></i>{$username}</span><span class="ng-aa-muted">{$galaxy}:{$system}:{$planet}</span></div>
		<div class="ng-aa-grid">
			<label class="is-wide"><span>{$LNG.bu_request_text} <em class="ng-aa-muted"><span id="cntChars">0</span>/5000</em></span><textarea name="text" id="text" rows="6" maxlength="5000" oninput="document.getElementById('cntChars').textContent=this.value.length"></textarea></label>
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.bu_send}</button></div>
	</section>
</form>
{/block}
