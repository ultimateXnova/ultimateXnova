{block name="title" prepend}{$LNG.fcm_info}{/block}
{block name="content"}
	<table class="table table-gow table-sm fs-12">
		<tr>
			<th>{$LNG.fcm_info}</th>
		</tr>
		<tr>
			<td class="text-center">
				{$message}
			</td>
		</tr>
		{if !empty($redirect_buttons)}
		<tr>
			<td class="text-center">
				{foreach $redirect_buttons as $button}
					{if isset($button.url) && $button.label}
						<a href="{$button.url}">
							<button class="text-yellow">{$button.label}</button>
						</a>
					{/if}
				{/foreach}	
			</td>
		</tr>
		{/if}
	</table>
{/block}