{block name="title" prepend}{$LNG.siteTitleDisclaimer}{/block}
{block name="content"}
<h1>{$LNG.siteTitleDisclaimer}</h1>
<div class="box-border dark-blur-bg box-shadow-large">
	<table id="disclaimer_table">
		<tbody>
			<tr>
				<td style="width:50%;text-align:left;">{$LNG.disclamerLabelAddress}</td>
				<td style="width:50%;text-align:left;">{$disclaimer_address}</td>
			</tr>
			<tr>
				<td style="width:50%;text-align:left;">{$LNG.disclamerLabelPhone}</td>
				<td style="width:50%;text-align:left;">{$disclaimer_phone}</td>
			</tr>
			<tr>
				<td style="width:50%;text-align:left;">{$LNG.disclamerLabelMail}</td>
				<td style="width:50%;text-align:left;"><a href="mailto:{$disclaimer_mail}">{$disclaimer_mail}</a></td>
			</tr>
			<tr>
				<td colspan="2" style="text-align:left;"><p><br></p></td>
			</tr>
			<tr>
				<td colspan="2" style="text-align:left;">{$LNG.disclamerLabelNotice}</td>
			</tr>
			<tr>
				<td colspan="2" style="text-align:left;" id="disclaimer_notice">{$disclaimer_notice}</td>
			</tr>
		</tbody>
	</table>
</div>
{/block}
