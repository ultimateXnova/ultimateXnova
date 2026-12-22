<div class="adm-menu" id="adm-menu">
  <button class="adm-menu-toggle" type="button" aria-expanded="false" aria-controls="menu"><i class="bi bi-list" aria-hidden="true"></i> {$LNG.adm_center}</button>
  <label class="adm-menu-search">
    <i class="bi bi-search" aria-hidden="true"></i>
    <input id="searchInput" type="search" placeholder="{$LNG.adm_menu_search}" autocomplete="off" aria-label="{$LNG.adm_menu_search}">
  </label>
  <ul class="adm-menu-list" id="menu">
    {foreach $adm_nav as $section}
    {if $section.zone_start}
    <li class="adm-menu-zone is-{$section.scope}" role="presentation">
      {if $section.scope == "uni"}
        {if $authlevel == $smarty.const.AUTH_ADM && count($AvailableUnis) > 1}
        <label class="adm-zone-uni">
          <i class="bi bi-globe2" aria-hidden="true"></i>
          <select id="universe_select" aria-label="{$LNG.adm_dash_universe}">
            {html_options options=$AvailableUnis selected=$UNI}
          </select>
          <i class="bi bi-chevron-down adm-zone-caret" aria-hidden="true"></i>
        </label>
        {else}<i class="bi bi-globe2" aria-hidden="true"></i> {if $adm_uni_name|stripos:$LNG.adm_zone_uni !== 0}{$LNG.adm_zone_uni} {/if}<b title="{$adm_uni_name|escape}">{$adm_uni_name}</b>{/if}
      {else}<i class="bi bi-hdd-network" aria-hidden="true"></i> {$LNG.adm_zone_global}{/if}
    </li>
    {/if}
    <li class="adm-menu-item">
      <a class="{if $section.active}is-active{/if}" href="{$section.url}"><i class="bi {$section.icon}" aria-hidden="true"></i><span>{$section.label}</span>{if $section.badge > 0}<b class="adm-badge">{$section.badge}</b>{/if}{if count($section.items) > 1}<small class="adm-menu-count">{count($section.items)}</small>{/if}</a>
    </li>
    {/foreach}
  </ul>
  <a class="adm-btn adm-btn-exit adm-menu-exit" href="game.php?page=overview"><i class="bi bi-box-arrow-left" aria-hidden="true"></i><span>{$LNG.adm_back_to_game}</span></a>
  {* Search hits: every page, shown only while searching *}
  <ul class="adm-menu-hits" id="menu-hits" hidden>
    {foreach $adm_nav as $section}{foreach $section.items as $item}
    <li class="adm-menu-item"><a href="{$item.url}"{if $item.confirm} onclick="return confirm({$item.confirm|json|escape:'html'});"{/if}><i class="bi {$item.icon}" aria-hidden="true"></i><span>{$item.label}<small>{$section.label}</small></span></a></li>{foreach $item.children as $c}{if !$c@first}<li class="adm-menu-item"><a href="{$c.url}"><i class="bi {$c.icon}" aria-hidden="true"></i><span>{$c.label}<small>{$section.label}</small></span></a></li>{/if}{/foreach}
    {/foreach}{/foreach}
  </ul>
</div>
<script>
  $(function () {
    $('.adm-menu-toggle').on('click', function () {
      var open = $('#adm-menu').toggleClass('is-open').hasClass('is-open');
      $(this).attr('aria-expanded', open ? 'true' : 'false');
    });
    // Typing searches all pages of all sections, not just the section names
    $('#searchInput').on('input', function () {
      var q = $(this).val().toLowerCase().trim();
      $('#menu').prop('hidden', q !== '');
      $('#menu-hits').prop('hidden', q === '');
      if (q !== '') $('#adm-menu').addClass('is-open');
      $('#menu-hits .adm-menu-item').each(function () {
        $(this).toggleClass('is-hidden', $(this).text().toLowerCase().indexOf(q) === -1);
      });
    });
  });
</script>
