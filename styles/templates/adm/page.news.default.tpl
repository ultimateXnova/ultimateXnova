{block name="content"}
<div class="adm-page">
<div class="adm-page-head">
	<h2>{$LNG.nws_news}</h2>
</div>

<div class="adm-grid">
	<section class="adm-panel">
		<h3><i class="bi bi-megaphone" aria-hidden="true"></i> {if $news_edit.id}{$LNG.nws_head_edit|sprintf:$news_edit.title nofilter}{else}{$LNG.nws_head_create}{/if}</h3>
		<form method="post" action="?page=news&amp;mode={if $news_edit.id}editSend{else}createSend{/if}" class="adm-form">
			{if $news_edit.id}<input name="id" type="hidden" value="{$news_edit.id}">{/if}
			<input type="hidden" name="base" value="{$news_base}">
			<div class="adm-nws-langs" id="nwsLangs">
				{foreach $news_langs as $l}
				<fieldset class="adm-nws-lang{if $l.base} is-base{/if}" data-lang="{$l.code}">
					<legend><img src="styles/theme/nextgen/img/lang/{$l.code}.svg" alt="" width="18" height="13"> {$l.name}{if $l.base} <small>{$LNG.nws_lang_base}</small>{/if}</legend>
					<input class="form-control" type="text" name="title[{$l.code}]" maxlength="64" placeholder="{$LNG.nws_title}" aria-label="{$LNG.nws_title} ({$l.name})"{if $l.base} required{/if} value="{$l.title nofilter}">
					<textarea class="form-control" name="text[{$l.code}]" rows="5" placeholder="{$LNG.nws_content}" aria-label="{$LNG.nws_content} ({$l.name})">{$l.text nofilter}</textarea>
				</fieldset>
				{/foreach}
			</div>
			<script>
			// small WYSIWYG editor of our own: a toolbar over a contenteditable box, the HTML goes into the textarea
			(function () {
				var L = {$news_editor nofilter};
				var TOOLS = [
					['bold', 'bi-type-bold', 'bold'], ['italic', 'bi-type-italic', 'italic'], ['underline', 'bi-type-underline', 'underline'], ['strike', 'bi-type-strikethrough', 'strikeThrough'], '|',
					['h3', 'bi-type-h3', 'formatBlock', 'h3'], ['p', 'bi-paragraph', 'formatBlock', 'p'], ['quote', 'bi-quote', 'formatBlock', 'blockquote'], '|',
					['ul', 'bi-list-ul', 'insertUnorderedList'], ['ol', 'bi-list-ol', 'insertOrderedList'], '|',
					['link', 'bi-link-45deg', 'link'], ['unlink', 'bi-link', 'unlink'], ['clear', 'bi-eraser', 'clear']
				];
				function editor(area) {
					if (area.dataset.ed) return;
					area.dataset.ed = '1';
					var wrap = document.createElement('div'), bar = document.createElement('div'), box = document.createElement('div');
					wrap.className = 'adm-ed'; bar.className = 'adm-ed-bar'; bar.setAttribute('role', 'toolbar'); bar.setAttribute('aria-label', L.content);
					box.className = 'adm-ed-box ng-rich'; box.contentEditable = 'true'; box.setAttribute('role', 'textbox'); box.setAttribute('aria-multiline', 'true');
					box.setAttribute('aria-label', area.getAttribute('aria-label') || L.content); box.setAttribute('data-placeholder', L.content);
					box.innerHTML = area.value;
					var buttons = [];
					TOOLS.forEach(function (t) {
						if (t === '|') { var sep = document.createElement('span'); sep.className = 'adm-ed-sep'; bar.appendChild(sep); return; }
						var b = document.createElement('button');
						b.type = 'button'; b.title = L[t[0]]; b.setAttribute('aria-label', L[t[0]]);
						b.innerHTML = '<i class="bi ' + t[1] + '" aria-hidden="true"></i>';
						b.addEventListener('mousedown', function (e) { e.preventDefault(); });
						b.addEventListener('click', function () { run(t); });
						bar.appendChild(b); buttons.push([b, t]);
					});
					function sync() { area.value = box.innerHTML; }
					function run(t) {
						box.focus();
						if (t[2] === 'link') {
							var url = window.prompt(L.url, 'https://');
							if (url && url !== 'https://') document.execCommand('createLink', false, url.trim());
						} else if (t[2] === 'clear') {
							document.execCommand('removeFormat'); document.execCommand('formatBlock', false, 'p');
						} else if (t[2] === 'formatBlock') {
							var cur = (document.queryCommandValue('formatBlock') || '').toLowerCase();
							document.execCommand('formatBlock', false, cur === t[3] && t[3] !== 'p' ? 'p' : t[3]);
						} else document.execCommand(t[2]);
						sync(); state();
					}
					function state() {
						var block = (document.queryCommandValue('formatBlock') || '').toLowerCase();
						buttons.forEach(function (x) {
							var t = x[1], on = false;
							try { on = t[2] === 'formatBlock' ? block === t[3] && t[3] !== 'p' : (t[2] !== 'link' && t[2] !== 'unlink' && t[2] !== 'clear' && document.queryCommandState(t[2])); } catch (e) {}
							x[0].setAttribute('aria-pressed', on ? 'true' : 'false');
						});
					}
					box.addEventListener('input', sync);
					box.addEventListener('keyup', state);
					box.addEventListener('mouseup', state);
					box.addEventListener('focus', function () { try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {} });
					// pasted text comes in plain, without foreign styles
					box.addEventListener('paste', function (e) {
						var text = (e.clipboardData || window.clipboardData).getData('text/plain');
						if (text === undefined) return;
						e.preventDefault();
						document.execCommand('insertText', false, text);
					});
					area.hidden = true;
					wrap.appendChild(bar); wrap.appendChild(box);
					area.parentNode.insertBefore(wrap, area);
					if (area.form) area.form.addEventListener('submit', sync);
					return box;
				}
				window.ngNewsEditor = editor;
				document.querySelectorAll('.adm-nws-lang textarea').forEach(editor);
			})();
			</script>
			{if $news_more}
			<div class="adm-nws-addlang">
				<select class="form-control" id="nwsMore" aria-label="{$LNG.nws_lang_add}">{foreach $news_more as $code => $name}<option value="{$code}">{$name}</option>{/foreach}</select>
				<button type="button" class="btn btn-secondary" id="nwsAdd"><i class="bi bi-plus-lg" aria-hidden="true"></i> {$LNG.nws_lang_add}</button>
			</div>
			<script>
			(function () {
				var add = document.getElementById('nwsAdd'), sel = document.getElementById('nwsMore'), box = document.getElementById('nwsLangs'), L = {$news_editor nofilter};
				add.addEventListener('click', function () {
					var opt = sel.options[sel.selectedIndex];
					if (!opt) return;
					var code = opt.value, name = opt.textContent, fs = document.createElement('fieldset');
					fs.className = 'adm-nws-lang'; fs.setAttribute('data-lang', code);
					var lg = document.createElement('legend'), img = document.createElement('img');
					img.src = 'styles/theme/nextgen/img/lang/' + code + '.svg'; img.alt = ''; img.width = 18; img.height = 13;
					lg.appendChild(img); lg.appendChild(document.createTextNode(' ' + name));
					var t = document.createElement('input');
					t.className = 'form-control'; t.type = 'text'; t.name = 'title[' + code + ']'; t.maxLength = 64; t.placeholder = L.title; t.setAttribute('aria-label', L.title + ' (' + name + ')');
					var x = document.createElement('textarea');
					x.className = 'form-control'; x.name = 'text[' + code + ']'; x.rows = 5; x.setAttribute('aria-label', L.content + ' (' + name + ')');
					fs.appendChild(lg); fs.appendChild(t); fs.appendChild(x);
					box.appendChild(fs);
					if (window.ngNewsEditor) window.ngNewsEditor(x);
					opt.remove();
					if (!sel.options.length) add.parentNode.remove();
					t.focus();
				});
			})();
			</script>
			{/if}
			<label><span class="adm-label">{$LNG.nws_category}</span>
				<select class="form-control" name="category">{foreach $news_cats as $key => $label}<option value="{$key}"{if $news_edit.category == $key} selected{/if}>{$label}</option>{/foreach}</select></label>
			<label><span class="adm-label">{$LNG.nws_scope}</span>
				<select class="form-control" name="scope">{foreach $news_scopes as $key => $label}<option value="{$key}"{if $news_edit.scope == $key} selected{/if}>{$label}</option>{/foreach}</select></label>
			<span class="adm-label">{$LNG.nws_style}</span>
			<div class="adm-nws-styles">
				{foreach $news_styles as $key => $label}
				<label class="adm-nws-style is-{$key}"><input type="radio" name="style" value="{$key}"{if $news_edit.style == $key} checked{/if}><span>{$label}</span></label>
				{/foreach}
			</div>
			<label class="adm-check"><input type="checkbox" name="on_login" value="1"{if $news_edit.on_login} checked{/if}> {$LNG.nws_on_login}</label>
			<div class="adm-actions">
				<button type="submit" class="btn btn-primary">{$LNG.button_submit}</button>
				{if $news_edit.id}<a class="btn btn-secondary" href="?page=news">{$LNG.nws_create}</a>{/if}
			</div>
		</form>
	</section>

	<section class="adm-panel">
		<h3><i class="bi bi-list-ul" aria-hidden="true"></i> {$LNG.nws_news} <small>{count($news_list)}</small></h3>
		<ul class="adm-nws-list">
			{foreach $news_list as $c_news}
			<li class="is-{$c_news.style}">
				<a href="?page=news&amp;mode=edit&amp;id={$c_news.id}"><b>{$c_news.title nofilter}</b><span>{$c_news.date} · {$c_news.user}</span></a>
				<span class="adm-badge">{$c_news.category}</span>
				<span class="adm-badge">{$c_news.scope}</span>
				<span class="adm-badge is-{$c_news.style}">{$c_news.style_l}</span>
				{if $c_news.on_login}<span class="adm-badge is-ok"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login</span>{/if}
				<a class="adm-nws-del" href="?page=news&amp;mode=delete&amp;id={$c_news.id}" onclick="return confirm('{$c_news.confirm|escape:'javascript'}');" aria-label="{$LNG.nws_del}"><i class="bi bi-trash3" aria-hidden="true"></i></a>
			</li>
			{foreachelse}
			<li class="adm-nws-empty">–</li>
			{/foreach}
		</ul>
	</section>
</div>
</div>
{/block}
