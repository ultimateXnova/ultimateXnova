<nav class="adm-an-tabs">
	<a class="adm-an-chip{if $mode != 'search'} is-active{/if}" href="admin.php?page=analytics"><i class="bi bi-people" aria-hidden="true"></i> {$LNG.gsc_tab_visits}</a>
	<a class="adm-an-chip{if $mode == 'search'} is-active{/if}" href="admin.php?page=analytics&amp;mode=search"><i class="bi bi-google" aria-hidden="true"></i> {$LNG.gsc_tab_search}</a>
</nav>
