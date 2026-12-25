<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once('includes/classes/GalaxyRows.php');

class ShowGalaxyPage extends AbstractGamePage
{
    public static int $require_module = MODULE_RESEARCH;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER, $PLANET, $RESOURCE, $LNG, $RESLIST;

        if (inVacationMode($USER))
        {
            $this->printMessage($LNG['gl_err_in_vacation']);
        }

        $config = Config::get();

        $action = HTTP::_GP('action', '');
        $galaxy_left = HTTP::_GP('galaxyLeft', '');
        $galaxy_right = HTTP::_GP('galaxyRight', '');
        $system_left = HTTP::_GP('systemLeft', '');
        $system_right = HTTP::_GP('systemRight', '');
        $galaxy = min(max(HTTP::_GP('galaxy', (int) $PLANET['galaxy']), 1), $config->max_galaxy);
        $system = min(max(HTTP::_GP('system', (int) $PLANET['system']), 1), $config->max_system);
        $planet = min(max(HTTP::_GP('planet', (int) $PLANET['planet']), 1), $config->max_planets);
        $type = HTTP::_GP('type', 1);
        $current = HTTP::_GP('current', 0);

        if (!empty($galaxy_left))
        {
            $galaxy = max($galaxy - 1, 1);
        }
        elseif (!empty($galaxy_right))
        {
            $galaxy = min($galaxy + 1, $config->max_galaxy);
        }

        if (!empty($system_left))
        {
            $system = max($system - 1, 1);
        }
        elseif (!empty($system_right))
        {
            $system = min($system + 1, $config->max_system);
        }

        if ($galaxy != $PLANET['galaxy'] || $system != $PLANET['system'])
        {
            if ($PLANET['deuterium'] < $config->deuterium_cost_galaxy)
            {
                $this->printMessage($LNG['gl_no_deuterium_to_view_galaxy'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=galaxy',
                ]]);
            }
            else
            {
                $PLANET['deuterium'] -= $config->deuterium_cost_galaxy;
            }
        }

        $target_defensive = $RESLIST['defense'];
        $target_defensive[] = 502;
        $missile_selector[0] = $LNG['gl_all_defenses'];

        foreach ($target_defensive as $c_element)
        {
            $missile_selector[$c_element] = $LNG['tech'][$c_element];
        }

        $sql = "SELECT total_points
		FROM %%USER_POINTS%%
		WHERE id_owner = :userId;";

        $USER += Database::get()->selectSingle($sql, [
            ':userId' => $USER['id'],
        ]);

        $galaxy_rows = new GalaxyRows();
        $galaxy_rows->setGalaxy($galaxy);
        $galaxy_rows->setSystem($system);
        $result = $galaxy_rows->getGalaxyData();
        if (gettype($result) == "NULL")
        {
            $result = [];
        }

        // moving the current planet to a free slot, offered on the card of an empty position
        $relocate = null;
        if (isModuleAvailable(MODULE_RELOCATE))
        {
            $block = '';
            if ($PLANET['planet_type'] == 3) { $block = $LNG['rl_error_type_2']; }
            elseif (inVacationMode($USER)) { $block = $LNG['cannot_use_in_vac']; }
            elseif ($PLANET['b_building'] != 0) { $block = $LNG['rl_error_type_5']; }
            elseif ($USER['b_tech'] != 0 && $USER['b_tech_planet'] == $PLANET['id']) { $block = $LNG['rl_error_type_6']; }
            elseif (!empty(unserialize($PLANET['b_shipyard_id'] ?? ''))) { $block = $LNG['rl_error_type_9']; }
            elseif (TIMESTAMP - (int) $PLANET['last_relocate'] < $config->relocate_next_time * 3600) { $block = sprintf($LNG['rl_error_type_8'], $config->relocate_next_time); }
            elseif ($USER['darkmatter'] < $config->relocate_price) { $block = $LNG['rl_error_type_11']; }
            $relocate = [
                'name'  => $PLANET['name'],
                'price' => pretty_number($config->relocate_price),
                'dm'    => pretty_number($USER['darkmatter']),
                'ok'    => $USER['darkmatter'] >= $config->relocate_price,
                'block' => $block,
            ];
        }

        // auto expedition into the deep space of this system, offered on the planet card
        $expedition = null;
        if (isModuleAvailable(MODULE_AUTOEXPEDITION))
        {
            global $RESLIST, $RESOURCE;
            $active = FleetFunctions::GetCurrentFleets($USER['id'], 15, true);
            $max = FleetFunctions::getExpeditionLimit($USER);
            $room = FleetFunctions::GetMaxFleetSlots($USER) - FleetFunctions::GetCurrentFleets($USER['id']);
            $ships = 0;
            foreach ($RESLIST['fleet'] as $element_id)
            {
                if ($element_id != 212 && $element_id != 221) { $ships += (int) $PLANET[$RESOURCE[$element_id]]; }
            }
            $block = '';
            if (inVacationMode($USER)) { $block = $LNG['ae_error_2']; }
            elseif ($active >= $max || $room <= 0) { $block = $LNG['ae_error_1']; }
            elseif ($ships == 0) { $block = $LNG['ae_error_4']; }
            $stay = [];
            for ($i = 1; $i <= max(1, (int) $USER[$RESOURCE[124]]); $i++)
            {
                $stay[] = ['v' => $i, 'h' => round($i / $config->expedition_speed, 2)];
            }
            $expedition = [
                'slots'   => $active . ' / ' . $max,
                'fleets'  => min($room, max(0, $max - $active)),
                'ships'   => pretty_number($ships),
                'stay'    => $stay,
                'block'   => $block,
                'captcha' => (bool) $config->google_recaptcha_active,
            ];
        }

        $this->tpl_obj->loadscript('galaxy.js');
        $this->assign([
            'ngRelocate'            => $relocate,
            'ngExpedition'          => $expedition,
            'galaxy_rows'           => $result,
            'galaxy_extra'          => Modules::html('galaxy.view', $galaxy, $system),
            'planet_count'          => sprintf($LNG['gl_populed_planets'], count($result)),
            'action'                => $action,
            'galaxy'                => $galaxy,
            'system'                => $system,
            'planet'                => $planet,
            'type'                  => $type,
            'current'               => $current,
            'max_fleet_count'       => FleetFunctions::GetCurrentFleets($USER['id']),
            'fleet_max'             => FleetFunctions::GetMaxFleetSlots($USER),
            'current_mip'           => $PLANET[$RESOURCE[503]],
            'recyclers'             => $PLANET[$RESOURCE[209]],
            'colony_ships'          => $PLANET[$RESOURCE[208]],
            'spy_probes'            => $PLANET[$RESOURCE[210]],
            'missile_count'         => sprintf($LNG['gl_missil_to_launch'], $PLANET[$RESOURCE[503]]),
            'spy_ships'             => [210 => $USER['spio_anz']],
            'settings_fleetactions' => $USER['settings_fleetactions'],
            'current_galaxy'        => $PLANET['galaxy'],
            'current_system'        => $PLANET['system'],
            'current_planet'        => $PLANET['planet'],
            'planet_type'           => $PLANET['planet_type'],
            'max_planets'           => $config->max_planets,
            'missile_selector'      => $missile_selector,
            'short_status'          => [
                'vacation'     => $LNG['gl_short_vacation'],
                'banned'       => $LNG['gl_short_ban'],
                'inactive'     => $LNG['gl_short_inactive'],
                'longinactive' => $LNG['gl_short_long_inactive'],
                'noob'         => $LNG['gl_short_newbie'],
                'strong'       => $LNG['gl_short_strong'],
                'enemy'        => $LNG['gl_short_enemy'],
                'friend'       => $LNG['gl_short_friend'],
                'member'       => $LNG['gl_short_member'],
                'admin'        => $LNG['gl_short_admin'],
            ],
            'user_auth_level'     => $USER['authlevel'],
            'allowed_col_pos_arr' => $this->getAllowedColonyPositionArray(),
        ]);

        $this->display('page.galaxy.default.tpl');
    }

    public function getAllowedColonyPositionArray(): array
    {
        global $USER;
        $config = Config::get();
        $arr = [];
        for ($i = 1; $i <= $config->max_planets; $i++)
        {
            $arr[$i] = PlayerUtil::allowPlanetPosition($i, $USER);
        }
        return $arr;
    }
}
