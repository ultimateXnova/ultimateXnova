{block name="title" prepend}{$LNG.lm_changelog}{/block}
{block name="content"}
	<table class="table table-gow table-sm fs-12">
		<tr>
			<th>{$LNG.lm_changelog}</th>
		</tr>
		{foreach $changelog_list as $item}
			<tr>
				<td>{$item}</td>
			</tr>
		{/foreach}
	</table>
{/block}