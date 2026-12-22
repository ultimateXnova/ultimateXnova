{block name="title" prepend}{$LNG.lm_alliance}{/block}
{block name="content"}
<form name="message" id="message" class="ng-aa ng-aa-grid" style="padding:12px">
	<label class="is-wide"><span>{$LNG.al_diplo_ally}</span>{html_options name="ally_id" values=$IdList output=$AllyList}</label>
	<label class="is-wide"><span>{$LNG.al_diplo_level_des}</span>{html_options name="level" values=range(1,6) output=$LNG.al_diplo_level selected=$diploMode}</label>
	<label class="is-wide"><span>{$LNG.al_diplo_text}</span><textarea name="text" rows="6" maxlength="5000" required></textarea></label>
	<div class="ng-aa-save is-wide"><button type="button" class="ng-aa-btn" onclick="return check();">{$LNG.al_circular_send_submit}</button></div>
</form>
<script>
function check() {
	if (document.message.text.value == '') { alert('{$LNG.mg_empty_text|escape:'javascript'}'); return false; }
	$.post('game.php?page=alliance&mode=admin&action=diplomacyCreateProcessor&ajax=1', $('#message').serialize(), function (data) {
		alert(data.message);
		if (!data.error) parent.location.reload();
	}, 'json');
	return true;
}
</script>
{/block}
