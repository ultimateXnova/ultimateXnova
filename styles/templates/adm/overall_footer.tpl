<footer class="adm-footer">
	<span><i class="bi bi-clock" aria-hidden="true"></i> <span class="adm-footer-time">{$adm_servertime}</span></span>
	<span>ultimateXnova {$adm_version}</span>
	<a href="game.php?page=overview"><i class="bi bi-controller" aria-hidden="true"></i> {$LNG.adm_back_to_game}</a>
	<a href="https://github.com/ultimateXnova/ultimateXnova/issues" target="_blank" rel="noopener">GitHub Issues</a>
	<a href="https://github.com/Pfahli" target="_blank" rel="noopener">Designed by Pfahli</a>
	{if !empty($adm_commit)}
	<a href="https://github.com/ultimateXnova/ultimateXnova/commit/{$adm_commit}" target="_blank" rel="noopener" class="adm-footer-commit" title="{$adm_commit}"><i class="bi bi-git" aria-hidden="true"></i> {$adm_commit_short}</a>
	{/if}
</footer>

{if isset($smarty.get.reload)}
{if $smarty.get.reload == 't'}
<script type="text/javascript">
parent.topFrame.document.location.reload();
</script>
{elseif $smarty.get.reload == 'l'}
<script type="text/javascript">
parent.rightFrame.document.location.reload();
</script>
{elseif $smarty.get.reload == 'r'}
<script type="text/javascript">
top.document.location.reload();
</script>
{/if}
{/if}
