{include file="main.header.tpl" bodyclass="full"}

<div class="">

		{include file="main.topnav.tpl"}
		<div class="uk-container">
			<div class="uk-margin uk-grid" uk-grid>

					<div class="uk-width-1-5@m uk-text-center" id="main-navigation">
						{include file="main.navigation.tpl"}
					</div>

						<div class="uk-width-expand@m center-content-box">

							<div class="loading dark-blur-bg box-border" style="display: none;">
								<div class="spinner-box">
								<div class="blue-orbit leo">
								</div>

								<div class="green-orbit leo">
								</div>

								<div class="red-orbit leo">
								</div>

								<div class="white-orbit w1 leo">
								</div><div class="white-orbit w2 leo">
								</div><div class="white-orbit w3 leo">
								</div>
								</div>
							</div>
							<content class="content-wrapper" if="content">
								{if $has_admin_access}
								<div class="dark-blur-bg box-border blur-bg-danger">
								{$LNG.admin_access_1} <a class="fw-bold hover-underline hover-pointer" id="drop-admin">{$LNG.admin_access_link}</a>{$LNG.admin_access_2}
								</div>
								{/if}
								{if $closed}
								<div class="infobox">{$LNG.ov_closed}</div>
								{elseif $delete}
								<div class="infobox">{$delete}</div>
								{elseif $vacation}
								<div class="infobox">{$LNG.tn_vacation_mode} {$vacation}</div>
								{/if}
								{if $page != "empire"}
								{include file="fleetTable.tpl"}
								{/if}
								<div class="dark-blur-bg box-border">
									{block name="content"}{/block}
								</div>
								<table class="hack"></table>
							</content>
						</div>
						{if $page != "empire"}
						<div class="uk-width-1-5@m uk-margin">
							{include file="main.planetmenu.tpl"}
						</div>
						{/if}
			</div>
		</div>

	{include file="main.footer.tpl" nocache}

</div>

{if !empty($execscript)}
<script type="text/javascript">
{$execscript}
</script>
{/if}
</body>
</html>
