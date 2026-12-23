<div class="ng-faqx">
	<div class="ng-faqx-bar">
		<label class="ng-faqx-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" placeholder="{$LNG.faq_search}" aria-label="{$LNG.faq_search}" oninput="ngFaqFilter(this.value)"></label>
		<div class="ng-faqx-chips" role="tablist">
			<button type="button" class="ng-faqx-chip is-active" data-cat="all" onclick="ngFaqCat('all')"><i class="bi bi-grid" aria-hidden="true"></i>{$LNG.faq_all|default:'Alle'}</button>
			{foreach $LNG.questions as $categoryID => $categoryRow}
			<button type="button" class="ng-faqx-chip" data-cat="{$categoryID}" onclick="ngFaqCat({$categoryID})"><i class="bi {$categoryRow.icon|default:'bi-question-circle'}" aria-hidden="true"></i>{$categoryRow.category}</button>
			{/foreach}
		</div>
	</div>
	<div class="ng-faqx-grid">
		{foreach $LNG.questions as $categoryID => $categoryRow}
		<section class="ng-faqx-cat" data-cat="{$categoryID}">
			<h3><i class="bi {$categoryRow.icon|default:'bi-question-circle'}" aria-hidden="true"></i>{$categoryRow.category}<small>{count($categoryRow) - 2}</small></h3>
			{foreach $categoryRow as $questionID => $questionRow}
			{if is_numeric($questionID)}
			<details class="ng-faq">
				<summary>{$questionRow.title}</summary>
				<div class="ng-faq-body">{$questionRow.body}</div>
			</details>
			{/if}
			{/foreach}
		</section>
		{/foreach}
		<p class="ng-faqx-empty" hidden><i class="bi bi-emoji-neutral" aria-hidden="true"></i>{$LNG.faq_none|default:'Keine passende Frage gefunden.'}</p>
	</div>
</div>
<script>
function ngFaqCat(c) {
	document.querySelectorAll('.ng-faqx-chip').forEach(function (b) { b.classList.toggle('is-active', b.dataset.cat == c); });
	document.querySelectorAll('.ng-faqx-cat').forEach(function (s) { s.dataset.off = (c !== 'all' && s.dataset.cat != c) ? 1 : ''; });
	ngFaqFilter(document.querySelector('.ng-faqx-search input').value);
}
function ngFaqFilter(q) {
	q = (q || '').trim().toLowerCase();
	var any = false;
	document.querySelectorAll('.ng-faqx-cat').forEach(function (s) {
		var shown = 0;
		s.querySelectorAll('.ng-faq').forEach(function (d) {
			var hit = !q || d.textContent.toLowerCase().indexOf(q) >= 0;
			d.hidden = !hit; if (hit) shown++;
			d.open = !!(q && hit);
		});
		s.hidden = !!s.dataset.off || !shown; if (!s.hidden) any = true;
	});
	document.querySelector('.ng-faqx-empty').hidden = any;
}
</script>
