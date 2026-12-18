{block name="title" prepend}{$LNG.lm_facilities}{/block}
{block name="content"}

<script>
  function showItem(id){

    if ($('#item_big_' + id).hasClass('d-none')) {
      $('.buildItemBig').addClass('d-none');
      $('.buildItemSmall').removeClass('border-color-active').removeClass('border-color-passive');
      $('#item_big_' + id).removeClass('d-none');
      $('#item_small_' + id).addClass('border-color-active');
    }else {
      $('#item_big_' + id).addClass('d-none');
      $('#item_small_' + id).addClass('border-color-passive').removeClass('border-color-active');
    }

  }

</script>




<div class="ItemsWrapper">


<div style="background:url('{$dpath}images/facilities.webp');" class="itemShow d-flex justify-content-center align-items-center w-100 bg-black position-relative border-orange">

{foreach $build_info_list as $id => $element}
<div id="item_big_{$id}" class="buildItemBig position-absolute top-0 left-0 d-flex flex-column d-none rounded border border-1 border-dark p-0 m-0 w-100">
  <div class="d-flex w-100 itemTop">
    <div class="d-flex align-items-start justify-content-center bg-black">
        <img class="mx-2 hover-pointer" onclick="return Dialog.info({$id})" src="{$dpath}gebaeude/{$id}.gif" alt="{$LNG.tech.{$id}}" width="120" height="120">
    </div>
    <div class="d-flex flex-column w-100 bg-light-black">
  		<div class="bg-blue d-flex justify-content-start mb-2 text-white fw-bold">
        <div class="d-flex px-2">
          <span class="fs-12 {if $element.cost_overflow_total > 0}color-red hover-pointer{else}color-yellow{/if} p-0" {if $element.cost_overflow_total > 0} data-bs-toggle="tooltip" data-bs-placement="left" data-bs-html="true" title="
            <table class='table-tooltip fs-11'>
              <thead>
                <tr><th colspan='2' class='text-center'>{$LNG.bd_remaining}</th></tr>
              </thead>
              <tbody>
                {foreach $element.cost_overflow as $res_type => $res_count}
                <tr>
                  <td>{$LNG.tech.$res_type}</td>
                  <td>{$res_count|number}</td>
                </tr>
                {/foreach}
              </tbody>
            </table>"
            {/if}
            >
            {$LNG.tech.{$id}}
          </span>
          <span class="fs-12 text-white" id="val_{$id} p-0">
  				&nbsp;({$LNG.bd_lvl}&nbsp;{$element.level}{if $element.max_level != 255}/{$element.max_level}{/if})
  				</span>
          {if !empty($element.info_energy_long)}
          <span class="d-flex fs-12 p-0 hover-pointer {if {$element.info_energy_short} > 0}color-green{else}color-red{/if}" data-bs-toggle="tooltip"
          data-bs-placement="left"
          data-bs-html="true"
          title = '<span class="fs-12">{$LNG.bd_next_level}&nbsp;{$element.info_energy_long}</span>'>&nbsp;<i class="bi bi-activity"></i>&nbsp;{$element.info_energy_short}</span>
          {/if}
        </div>

  		</div>
  		<div class="d-flex mx-2 justify-content-between">
  			<div style="width:200px;" class="m-0 p-0 overflow-auto scroll">
  				<span class="d-flex flex-column">
  					{foreach $element.cost_resources as $ress_id => $ress_amount}
            <div class="d-flex align-items-center my-1">
  					  <img data-bs-toggle="tooltip"
    					data-bs-placement="left"
    					data-bs-html="true"
    					title="{$LNG.tech.$ress_id}" src='{$dpath}gebaeude/{$ress_id}.{if $ress_id >=600 && $ress_id <= 699}jpg{else}gif{/if}'>
              <span class="mx-1 fs-11 {if $element.cost_overflow[$ress_id] == 0}text-white{else}color-red{/if}">{$ress_amount|number}</span>
            </div>
  					{/foreach}
  				</span>
  			</div>
  			<div class="d-flex flex-column justify-content-start align-items-end">
  				{if $element.max_level == $element.level_to_build}
  					<span class="fs-12" style="color:#ffd600">{$LNG.bd_maxlevel} || <button>End Game</button></span>
  				{elseif ($is_busy.research && ($id == 6 || $id == 31)) || ($is_busy.shipyard && ($id == 15 || $id == 21))}
  					<span class="fs-12" style="color:#ffd600">{$LNG.bd_working}</span>
  				{else}
  					{if $is_room_ok}
  						{if $can_build_element && $element.buyable && $element.technology_satisfied}
  						<form action="game.php?page=facilities" method="post" class="build_form">
  							<input type="hidden" name="cmd" value="insert">
  							<input type="hidden" name="building" value="{$id}">
  							<button type="submit" class="button-upgrade" data-bs-toggle="tooltip"
      					data-bs-placement="top"
      					data-bs-html="true"
      					title = "{$LNG.bd_build_next_level}{$element.level_to_build + 1}">
                  {$LNG.bd_build}
                </button>
  						</form>
  						{else}
  						<span class="fs-12" style="color:#ffd600">
                <button data-bs-toggle="tooltip"
      					data-bs-placement="top"
      					data-bs-html="true" title="{$LNG.bd_build_next_level}
                {$element.level_to_build + 1}" class="button-upgrade-disabled" type="button" name="button">
                  {$LNG.bd_build}
                </button>
              </span>
  						{/if}
  					{else}
  					<span class="fs-12" style="color:#ffd600">{$LNG.bd_no_more_fields}</span>
  					{/if}
  				{/if}

  					 {if $element.level > 0}
  								{if $id == 43}<a href="#" onclick="return Dialog.info({$id})">{$LNG.bd_jump_gate_action}</a>{/if}
  								{if ($id == 44 && !$have_missiles) ||  $id != 44}<br>
                  <form action='game.php?page=facilities' method='post' class='build_form'>
                    <input type='hidden' name='cmd' value='destroy'>
                    <input type='hidden' name='building' value='{$id}'>
                    <button type='submit' class='button-downgrade' data-bs-toggle="tooltip"
          					data-bs-placement="left"
          					data-bs-html="true"
          					title = "<table class='table-tooltip fs-11'>
                        <thead>
                          <tr>
                            <th colspan='2'>{$LNG.bd_price_for_destroy} {$LNG.tech.{$id}} {$element.level}</th>
                          </tr>
                        </thead>
                        <tbody>
                          {foreach $element.destroy_resources as $res_type => $res_count}
                          <tr>
                            <td>{$LNG.tech.{$res_type}}</td>
                            <td><span style='color:{if empty($element.destroy_overflow[$res_type])}lime{else}#ffd600{/if}'>{$res_count|number}</span></td>
                          </tr>
                          {/foreach}
                          <tr>
                            <td>{$LNG.bd_destroy_time}</td>
                            <td>{$element.destroy_time|time}</td>
                          </tr>
                          <tr>
                            <td colspan='2'>
                            </td>
                          </tr>
                        </tbody>
                      </table>">{$LNG.bd_dismantle}</button>
                  </form>
                  {/if}
  							{else}
  								&nbsp;
  							{/if}
  			</div>
  		</div>
  	</div>
  </div>


  <div class="d-flex flex-column w-100 bg-light-black itemInfo overflow-auto scroll">
    <span class="fs-10 px-2 my-1 text-white w-100 fw-bold">{$LNG.fgf_time}&nbsp;:&nbsp;{pretty_time($element.element_time)}</span>
    <p class="text-white fs-11 px-2">{$LNG.shortDescription[$id]}</p>
  </div>
</div>
{/foreach}
</div>

<div class="d-flex flex-wrap justify-content-start bg-black pb-2 border-orange">
    <div class="d-flex w-100 justify-content-start m-2">
      <span class="color-yellow fs-12 fw-bolt">{$LNG.lm_buildings}&nbsp;(&nbsp;{$used_field}&nbsp;/&nbsp;{$max_field}&nbsp;)</span>
      <span class="color-yellow fs-12 fw-bolt">&nbsp;|&nbsp;{$LNG.st_points}&nbsp;[{$build_points}]</span>
      <span class="fs-12">&nbsp;|&nbsp;
      {if $planet_type == 3 && $jump_gate_level > 0}
        <a class="hover-underline" href="#" onclick="return Dialog.info(43)">{$LNG.bd_jump_gate_action}</a>
      {else}
        <a class="hover-underline" href="?page=resources">{$LNG.bd_resource_settings}</a>
      {/if}
      </span>
    </div>
    <div class="mx-2 d-flex flex-wrap">
      {foreach $build_info_list as $id => $element}
        <div class="buildItemSmall position-relative d-flex user-select-none" onclick="showItem({$id})" id="item_small_{$id}"
        data-bs-toggle="tooltip"
        data-bs-placement="top"
        data-bs-html="true"
        title="{$LNG.tech.{$id}}
        {if !$element.technology_satisfied && !empty($element.requirements)}
        <table class='table-tooltip'>
          <thead>
            <tr><th colspan='2' class='color-red'>{$LNG.tech_not_satisfied}</th></tr>
          </thead>
          <tbody>
            {foreach $element.requirements as $c_require}
            <tr>
              <td class='color-red'>
                <img class='mx-2 hover-pointer' src='{$dpath}gebaeude/{$c_require.require_id}.gif' alt='{$LNG.tech.{$c_require.require_id}}' width='30' height='30'>
              </td>
              <td class='color-red align-middle text-start'><span class='color-blue'>{$LNG.tech.{$c_require.require_id}}</span>&nbsp;({$c_require.needed_level}&nbsp;/&nbsp;<span class='color-yellow'>{$c_require.current_level}</span>)</td>
            </tr>
            {/foreach}
          </tbody>
        </table>
        {/if}" >
        <div class="levelInfo d-flex align-items-center justify-content-center position-absolute bottom-0 end-0 text-yellow bg-dark fs-11">{$element.level}</div>

        {if !$can_build_element || !$is_room_ok || !$element.buyable || !$element.technology_satisfied ||
           ($is_busy.research && ($id == 6 || $id == 31)) || ($is_busy.shipyard && ($id == 15 || $id == 21))}
           <div class="black-screen d-flex position-absolute top-0 end-0 hover-pointer"></div>
           {/if}
          <img class="hover-pointer" src="{$dpath}gebaeude/{$id}.gif" alt="{$LNG.tech.{$id}}" width="80" height="80">
          {if $can_build_element && $is_room_ok && $element.buyable && $element.technology_satisfied &&
             !($is_busy.research && ($id == 6 || $id == 31)) && !($is_busy.shipyard && ($id == 15 || $id == 21))}
             <form action="game.php?page=facilities" method="post" class="position-absolute top-0 left-0">
               <input type="hidden" name="cmd" value="insert">
               <input type="hidden" name="building" value="{$id}">
               <button  type="submit" class="button-upgrade-small position-absolute top-0 left-0 d-flex" data-bs-toggle="tooltip"
               data-bs-placement="top"
               data-bs-html="true"
               title = "{$LNG.bd_build_next_level}{$element.level_to_build + 1}">
               </button>
             </form>
          {/if}
        </div>
      {/foreach}
</div>
</div>

</div>


{if !empty($queue)}
 <div id="buildlist" class="ItemsWrapper d-flex flex-wrap justify-content-start w-100 mx-auto my-2 py-2 bg-black border-orange">
		{foreach $queue as $List}
		{$id = $List.element}
		<div class="d-flex align-items-center {if $List@first}w-100{/if}">
        <div class="queueItemFirst position-relative d-flex flex-column" data-bs-toggle="tooltip"
        data-bs-placement="top"
        data-bs-html="true"
        title="{$LNG.tech.{$id}}&nbsp;,&nbsp;<span data-time='{$List.endtime}' >{$List.display}</span>">
          <img class="m-0 hover-pointer" onclick="return Dialog.info({$id})" src="{$dpath}gebaeude/{$id}.gif" alt="{$LNG.tech.{$id}}" width="80" height="80">
          <span class="position-absolute d-flex align-items-center justify-content-center top-0 start-0 levelInfo fs-11 bg-dark text-yellow py-1">{$List.level}</span>

          <form class="d-flex mx-auto align-items-center justify-content-center" action="game.php?page=facilities" method="post" >
            {if !$List@first}
            <input type="hidden" name="listid" value="{$List@iteration}">
            <input type="hidden" name="cmd" value="remove">
            {else}
            <input type="hidden" name="cmd" value="cancel">
            {/if}
            <button class="btn btn-dark d-flex position-absolute bottom-0 rounded end-0 p-0 bi bi-x-square color-red" type="submit" name="button"
              data-bs-toggle="tooltip"
              data-bs-placement="right"
              data-bs-html="true"
              title="{$LNG.bd_cancel}">
            </button>
          </form>
        </div>
        {if $List@first}
    		<div class="d-flex flex-column align-items-start justify-content-start w-100 mx-2">
          <div style="border-radius:10px;height:12px;" id="progressbar" class="d-flex align-items-center my-2" data-time="{$List.resttime}"></div>
          <span class="fs-12 text-yellow">{$LNG['tech'][{$id}]}&nbsp;:&nbsp;{$List.level}</span>
          <span class="text-center my-2 text-yellow fs-12" id="time" data-time="{$List.time}"></span>
          <span class="fs-12 text-yellow">{$List.display}</span>
        </div>
				{/if}
      </div>


	 {/foreach}
</div>
{/if}

{/block}
