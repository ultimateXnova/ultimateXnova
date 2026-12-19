{include file="main.header.tpl" bodyclass="popup"}
<div id="content">{block name="content"}{/block}</div>
{if !empty($execscript)}
<script type="text/javascript">
{$execscript}
</script>
{/if}
</body>
</html>
