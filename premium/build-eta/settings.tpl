{block name="content"}
<div class="adm-page">
  <div class="adm-page-head"><h2>{'Bauprognose'|say}</h2></div>
  <section class="adm-panel">
    <h3><i class="bi bi-hourglass-split" aria-hidden="true"></i> {'Wartezeiten'|say}</h3>
    <form action="admin.php?page=buildeta&amp;mode=save" method="post" class="adm-form">
      <input type="hidden" name="token" value="{$adm_token}">
      <div class="adm-inline">
        <label>{'Anzeigen ab (Minuten)'|say}
          <input class="form-control" type="number" name="show_from" value="{$build_eta.show_from}" min="0" max="{$max_minutes}" step="1" required>
        </label>
        <label>{'Zu lange ab (Minuten)'|say}
          <input class="form-control" type="number" name="long_from" value="{$build_eta.long_from}" min="1" max="{$max_minutes}" step="1" required>
        </label>
      </div>
      <p class="adm-note"><i class="bi bi-info-circle" aria-hidden="true"></i> {'Die Werte gelten serverweit. 0 zeigt jede berechenbare Wartezeit an.'|say}</p>
      <div class="adm-form-actions"><button class="btn btn-primary" type="submit">{$LNG.se_save_parameters}</button></div>
    </form>
  </section>
</div>
{/block}
