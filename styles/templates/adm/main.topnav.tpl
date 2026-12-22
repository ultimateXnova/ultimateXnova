<header class="adm-header">
	<a class="adm-logo" href="admin.php?page=overview" title="{$LNG.adm_center}">
		<img src="./styles/resource/images/ultimatexnova.svg" alt="ultimateXnova">
	</a>

	<div class="adm-title">
		<span class="adm-kicker"><i class="bi bi-shield-lock" aria-hidden="true"></i> {$adm_rank} <span class="adm-kicker-sep">·</span> {$adm_username}</span>
		<h1 class="adm-heading">{$LNG.adm_center}</h1>
	</div>

	<nav class="adm-quick" aria-label="{$LNG.adm_dash_quick}">
	</nav>
</header>

<script>
	$(document).on('change', '#universe_select', function() {
		const val = $('#universe_select').val();
		if (val === undefined || val === null) return;
		const url = new URL(window.location.href);
		url.searchParams.set('uni', val);
		window.location.href = url.pathname + '?' + url.searchParams.toString();
	});
</script>
