{block name="title" prepend}{$LNG.lm_messages}{/block}
{block name="content"}
<div class="ng-mail">
	<nav class="ng-mail-cats" aria-label="{$LNG.mg_overview}">
		<h2><i class="bi bi-envelope-paper" aria-hidden="true"></i>{$LNG.lm_messages}<span id="loading" hidden>…</span></h2>
		{foreach $CategoryList as $CategoryID => $CategoryRow}
		<a href="game.php?page=messages&amp;category={$CategoryID}" class="ng-mail-cat{if $CategoryID == $MessID} is-active{/if}{if $CategoryRow.unread > 0} has-unread{/if}{if $CategoryID == 100 || $CategoryID == 999} is-sep{/if}" style="--c:{$CategoryRow.color}">
			<i class="bi bi-{$ngMsgIco.$CategoryID|default:'envelope'}" aria-hidden="true"></i>
			<span class="ng-mail-cat-name">{$LNG.mg_type.{$CategoryID}}</span>
			<span class="ng-mail-cat-n"><b id="unread_{$CategoryID}">{$CategoryRow.unread}</b><em>/</em><span data-total-number="{$CategoryRow.total}" id="total_{$CategoryID}">{$CategoryRow.total}</span></span>
		</a>
		{/foreach}
	</nav>

	<form action="game.php?page=messages" method="post" class="ng-mail-main">
		<input type="hidden" name="mode" value="action">
		<input type="hidden" name="ajax" value="1">
		<input type="hidden" name="messcat" value="{$MessID}">
		<input type="hidden" name="side" value="{$messagePage}">
		<header class="ng-mail-bar">
			{if $MessID != 999}
			<label class="ng-mail-all" title="{$LNG.mg_read_marked}"><input type="checkbox" onchange="this.form.querySelectorAll('.ng-mail-item input[type=checkbox]').forEach(function (c) { c.checked = this.checked; }, this)"></label>
			<select name="actionTop" class="ng-mail-sel">
				<option value="readmarked">{$LNG.mg_read_marked}</option>
				<option value="readtypeall">{$LNG.mg_read_type_all}</option>
				<option value="readall">{$LNG.mg_read_all}</option>
				<option value="deletemarked">{$LNG.mg_delete_marked}</option>
				<option value="deleteunmarked">{$LNG.mg_delete_unmarked}</option>
				<option value="deletetypeall">{$LNG.mg_delete_type_all}</option>
				<option value="deleteall">{$LNG.mg_delete_all}</option>
			</select>
			<button type="submit" name="submitTop" value="1" class="ng-mail-go">{$LNG.mg_confirm}</button>
			{/if}
			{if $maxPage > 1}
			<nav class="ng-mail-pages" aria-label="{$LNG.mg_page}">
				{if $messagePage > 1}<a href="game.php?page=messages&amp;category={$MessID}&amp;side={$messagePage - 1}" aria-label="&laquo;"><i class="bi bi-chevron-left"></i></a>{/if}
				{for $site = 1 to $maxPage}{if $site == 1 || $site == $maxPage || ($site > $messagePage - 3 && $site < $messagePage + 3)}<a href="game.php?page=messages&amp;category={$MessID}&amp;side={$site}"{if $site == $messagePage} class="is-on"{/if}>{$site}</a>{elseif $site == $messagePage - 3 || $site == $messagePage + 3}<span>…</span>{/if}{/for}
				{if $messagePage < $maxPage}<a href="game.php?page=messages&amp;category={$MessID}&amp;side={$messagePage + 1}" aria-label="&raquo;"><i class="bi bi-chevron-right"></i></a>{/if}
			</nav>
			{/if}
		</header>

		<div class="ng-mail-list" id="messagestable">
			{foreach $MessageList as $Message}
			<article class="ng-mail-item message_{$Message.id}{if $MessID != 999 && $Message.unread == 1} is-unread{/if}" id="message_{$Message.id}">
				<div class="ng-mail-head" onclick="if (!event.target.closest('a, input, button')) this.parentNode.classList.toggle('is-open')">
					{if $MessID != 999}<input name="messageID[{$Message.id}]" value="1" type="checkbox" aria-label="{$Message.subject|strip_tags}">{/if}
					<i class="ng-mail-type bi bi-{$ngMsgIco[$Message.type]|default:'envelope'}" aria-hidden="true"></i>
					<span class="ng-mail-from">{$Message.from}</span>
					<span class="ng-mail-subj">{$Message.subject}</span>
					<time class="ng-mail-time">{$Message.time}</time>
					<span class="ng-mail-acts">
						{if $Message.type == 1 && $MessID != 999}<a href="#" onclick="return Dialog.PM({$Message.sender}, Message.CreateAnswer('{$Message.subject|escape:'javascript'}'));" title="{$LNG.mg_answer_to} {strip_tags($Message.from)}"><i class="bi bi-reply" aria-hidden="true"></i></a>{/if}
						{if $MessID != 999}<a href="#" onclick="Message.deleteMessage({$Message.id}, {$Message.type}); return false;" title="{$LNG.mg_delete_marked}" class="is-del"><i class="bi bi-trash3" aria-hidden="true"></i></a>{/if}
						<i class="ng-mail-chev bi bi-chevron-down" aria-hidden="true"></i>
					</span>
				</div>
				<div class="ng-mail-body message_{$MessID}">{$Message.text}</div>
			</article>
			{foreachelse}
			<div class="ng-mail-empty"><i class="bi bi-inbox" aria-hidden="true"></i></div>
			{/foreach}
		</div>
	</form>
</div>
{/block}
