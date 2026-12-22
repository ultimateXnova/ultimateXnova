{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<form name="message" id="message" class="ng-aa">
	<section class="ng-ally-card">
		<h2><i class="bi bi-envelope-paper" aria-hidden="true"></i>{$LNG.al_circular_send_ciruclar}</h2>
		<div class="ng-aa-grid">
			<label class="is-half"><span>{$LNG.al_receiver}</span>{html_options name=rankID options=$RangeList}</label>
			<label class="is-half"><span>{$LNG.mg_subject}</span><input type="text" name="subject" id="subject" maxlength="40" value="{$LNG.mg_no_subject}"></label>
			<label class="is-wide"><span>{$LNG.al_message} <em class="ng-aa-muted"><span id="cntChars">0</span>/5000</em></span><textarea name="text" rows="7" maxlength="5000" required oninput="document.getElementById('cntChars').textContent=this.value.length"></textarea></label>
		</div>
		<div class="ng-aa-save">
			<button type="reset" class="ng-aa-btn is-ghost"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>{$LNG.al_circular_reset}</button>
			<button type="button" class="ng-aa-btn" onclick="return check();"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.al_circular_send_submit}</button>
		</div>
	</section>
</form>
<script>
function check() {
	if (document.message.text.value == '') { NotifyBox('{$LNG.mg_empty_text|escape:'javascript'}'); return false; }
	$.post('game.php?page=alliance&mode=circular&action=send&ajax=1', $('#message').serialize(), function (data) {
		if (typeof data === 'string') data = $.parseJSON(data);
		var p = window.parent && window.parent !== window ? window.parent : window;
		(p.NotifyBox || alert)(data.message);
		if (!data.error && p.Dialog && p.Dialog.closeModal) p.Dialog.closeModal();
	});
	return true;
}
</script>
{/block}
