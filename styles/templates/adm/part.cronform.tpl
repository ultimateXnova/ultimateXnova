<form class="adm-form pa-cron" method="post" action="admin.php?page=cronjob&amp;mode=save"><input type="hidden" name="token" value="{$adm_token}"><input type="hidden" name="id" value="{$job.id|default:0}">
	<label>{$LNG.cronjob_name}<input class="form-control" name="name" value="{$job.name|default:''}" maxlength="32" required></label>
	<label>{$LNG.pa_c_class}<select class="form-control form-select" name="class">{foreach $classes as $c}<option{if $c == $job.class|default:''} selected{/if}>{$c}</option>{/foreach}</select></label>
	{foreach $times as $t}<label>{$t.label}<input class="form-control" name="{$t.key}" value="{$t.value}" pattern="\*|\*/[1-9][0-9]?|[0-9]+(,[0-9]+)*" required></label>{/foreach}
	<button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> {$LNG.pa_save}</button>
</form>
