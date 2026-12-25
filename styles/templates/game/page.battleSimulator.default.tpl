{block name="title" prepend}{$LNG.lm_battlesim}{/block}
{block name="content"}
<div class="sim-start"><button type="button" class="ng-btn ng-btn-primary" id="sim-start" data-sim="" data-sim-units="{$sim_units|json_encode|escape:'html'}"><i class="bi bi-controller" aria-hidden="true"></i>{$LNG.lm_battlesim}</button></div>
<script>setTimeout(function () { var b = document.getElementById('sim-start'); if (b) b.click(); }, 50);</script>
{/block}
