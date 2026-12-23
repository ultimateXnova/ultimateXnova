{block name="title" prepend}{$LNG.ti_create_head} - {$LNG.lm_support}{/block}
{block name="content"}
<div class="ng-aa">
	<header class="ng-aa-head">
		<a class="ng-aa-back" href="game.php?page=ticket"><i class="bi bi-arrow-left" aria-hidden="true"></i><span>{$LNG.lm_support}</span></a>
		<h1><i class="bi bi-life-preserver" aria-hidden="true"></i>{$LNG.ti_create_head}</h1>
	</header>
	<form action="game.php?page=ticket&amp;mode=send" method="post" id="form" class="ng-ally-card">
		<input type="hidden" name="id" value="0">
		<div class="ng-aa-grid">
			<label><span>{$LNG.ti_category}</span><select id="category" name="category">{html_options options=$category_list}</select></label>
			<label class="ng-ti-subject"><span>{$LNG.ti_subject}</span><input type="text" id="subject" name="subject" maxlength="255" required></label>
			<label class="is-wide"><span>{$LNG.ti_message}</span><textarea id="message" name="message" rows="8" required></textarea></label>
		</div>
		<div class="ng-aa-save"><button type="submit" class="ng-aa-btn"><i class="bi bi-send" aria-hidden="true"></i>{$LNG.ti_submit}</button></div>
	</form>
</div>
{/block}
