<?php

/**
 *  ultimateXnova
 *  based on 2Moons by Jan-Otto Kröpke 2009-2016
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

/**
 *
 */
class ShowExpeditionPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $config;

        $this->assign([
            'expedition_allow_fleet_loss'          => $config->expedition_allow_fleet_loss,
            'expedition_allow_fleet_delay'         => $config->expedition_allow_fleet_delay,
            'expedition_allow_fleet_speedup'       => $config->expedition_allow_fleet_speedup,
            'expedition_allow_expedition_war'      => $config->expedition_allow_expedition_war,
            'expedition_allow_darkmatter_find'     => $config->expedition_allow_darkmatter_find,
            'expedition_allow_resources_find'      => $config->expedition_allow_resources_find,
            'expedition_allow_ships_find'          => $config->expedition_allow_ships_find,
            'expedition_consider_holdtime'         => $config->expedition_consider_holdtime,
            'expedition_consider_same_coordinate'  => $config->expedition_consider_same_coordinate,
            'expedition_factor_resources'          => $config->expedition_factor_resources,
            'expedition_factor_ships'              => $config->expedition_factor_ships,
            'expedition_chances_percent_resources' => $config->expedition_chances_percent_resources,
            'expedition_chances_percent_darkmatter' => $config->expedition_chances_percent_darkmatter,
            'expedition_chances_percent_ships'     => $config->expedition_chances_percent_ships,
            'expedition_chances_percent_pirates'   => $config->expedition_chances_percent_pirates,
            'expedition_min_darkmatter_small_min'  => $config->expedition_min_darkmatter_small_min,
            'expedition_min_darkmatter_small_max'  => $config->expedition_min_darkmatter_small_max,
            'expedition_min_darkmatter_large_min'  => $config->expedition_min_darkmatter_large_min,
            'expedition_min_darkmatter_large_max'  => $config->expedition_min_darkmatter_large_max,
            'expedition_min_darkmatter_vlarge_min' => $config->expedition_min_darkmatter_vlarge_min,
            'expedition_min_darkmatter_vlarge_max' => $config->expedition_min_darkmatter_vlarge_max,
        ]);

        $this->display('page.expedition_settings.default.tpl');
    }

    public function send(): void
    {
        global $LNG, $config;

        $config_before = [
            'expedition_allow_fleet_loss'          => $config->expedition_allow_fleet_loss,
            'expedition_allow_fleet_delay'         => $config->expedition_allow_fleet_delay,
            'expedition_allow_fleet_speedup'       => $config->expedition_allow_fleet_speedup,
            'expedition_allow_expedition_war'      => $config->expedition_allow_expedition_war,
            'expedition_allow_darkmatter_find'     => $config->expedition_allow_darkmatter_find,
            'expedition_allow_resources_find'      => $config->expedition_allow_resources_find,
            'expedition_allow_ships_find'          => $config->expedition_allow_ships_find,
            'expedition_consider_holdtime'         => $config->expedition_consider_holdtime,
            'expedition_consider_same_coordinate'  => $config->expedition_consider_same_coordinate,
            'expedition_factor_resources'          => $config->expedition_factor_resources,
            'expedition_factor_ships'              => $config->expedition_factor_ships,
            'expedition_chances_percent_resources' => $config->expedition_chances_percent_resources,
            'expedition_chances_percent_darkmatter' => $config->expedition_chances_percent_darkmatter,
            'expedition_chances_percent_ships'     => $config->expedition_chances_percent_ships,
            'expedition_chances_percent_pirates'   => $config->expedition_chances_percent_pirates,
            'expedition_min_darkmatter_small_min'  => $config->expedition_min_darkmatter_small_min,
            'expedition_min_darkmatter_small_max'  => $config->expedition_min_darkmatter_small_max,
            'expedition_min_darkmatter_large_min'  => $config->expedition_min_darkmatter_large_min,
            'expedition_min_darkmatter_large_max'  => $config->expedition_min_darkmatter_large_max,
            'expedition_min_darkmatter_vlarge_min' => $config->expedition_min_darkmatter_vlarge_min,
            'expedition_min_darkmatter_vlarge_max' => $config->expedition_min_darkmatter_vlarge_max,
        ];

        $expedition_allow_fleet_loss = (HTTP::_GP('expedition_allow_fleet_loss', 'off') == 'on') ? 1 : 0;
        $expedition_allow_fleet_delay = (HTTP::_GP('expedition_allow_fleet_delay', 'off') == 'on') ? 1 : 0;
        $expedition_allow_fleet_speedup = (HTTP::_GP('expedition_allow_fleet_speedup', 'off') == 'on') ? 1 : 0;
        $expedition_allow_expedition_war = (HTTP::_GP('expedition_allow_expedition_war', 'off') == 'on') ? 1 : 0;
        $expedition_allow_darkmatter_find = (HTTP::_GP('expedition_allow_darkmatter_find', 'off') == 'on') ? 1 : 0;
        $expedition_allow_resources_find = (HTTP::_GP('expedition_allow_resources_find', 'off') == 'on') ? 1 : 0;
        $expedition_allow_ships_find = (HTTP::_GP('expedition_allow_ships_find', 'off') == 'on') ? 1 : 0;
        $expedition_consider_holdtime = (HTTP::_GP('expedition_consider_holdtime', 'off') == 'on') ? 1 : 0;
        $expedition_consider_same_coordinate = (HTTP::_GP('expedition_consider_same_coordinate', 'off') == 'on') ? 1 : 0;

        $expedition_factor_resources = HTTP::_GP('expedition_factor_resources', 1.0);
        $expedition_factor_ships = HTTP::_GP('expedition_factor_ships', 1.0);
        $chances_percent_resources = HTTP::_GP('expedition_chances_percent_resources', 32.5);
        $chances_percent_darkmatter = HTTP::_GP('expedition_chances_percent_darkmatter', 9.0);
        $chances_percent_ships = HTTP::_GP('expedition_chances_percent_ships', 22.0);
        $chances_percent_pirates = HTTP::_GP('expedition_chances_percent_pirates', 8.4);

        $expedition_min_darkmatter_small_min = HTTP::_GP('expedition_min_darkmatter_small_min', 100);
        $expedition_min_darkmatter_small_max = HTTP::_GP('expedition_min_darkmatter_small_max', 300);
        $expedition_min_darkmatter_large_min = HTTP::_GP('expedition_min_darkmatter_large_min', 301);
        $expedition_min_darkmatter_large_max = HTTP::_GP('expedition_min_darkmatter_large_max', 600);
        $expedition_min_darkmatter_vlarge_min = HTTP::_GP('expedition_min_darkmatter_vlarge_min', 601);
        $expedition_min_darkmatter_vlarge_max = HTTP::_GP('expedition_min_darkmatter_vlarge_max', 3000);

        $config_after = [
            'expedition_allow_fleet_loss'          => $expedition_allow_fleet_loss,
            'expedition_allow_fleet_delay'         => $expedition_allow_fleet_delay,
            'expedition_allow_fleet_speedup'       => $expedition_allow_fleet_speedup,
            'expedition_allow_expedition_war'      => $expedition_allow_expedition_war,
            'expedition_allow_darkmatter_find'     => $expedition_allow_darkmatter_find,
            'expedition_allow_resources_find'      => $expedition_allow_resources_find,
            'expedition_allow_ships_find'          => $expedition_allow_ships_find,
            'expedition_consider_holdtime'         => $expedition_consider_holdtime,
            'expedition_consider_same_coordinate'  => $expedition_consider_same_coordinate,
            'expedition_factor_resources'          => $expedition_factor_resources,
            'expedition_factor_ships'              => $expedition_factor_ships,
            'expedition_chances_percent_resources' => $chances_percent_resources,
            'expedition_chances_percent_darkmatter' => $chances_percent_darkmatter,
            'expedition_chances_percent_ships'     => $chances_percent_ships,
            'expedition_chances_percent_pirates'   => $chances_percent_pirates,
            'expedition_min_darkmatter_small_min'  => $expedition_min_darkmatter_small_min,
            'expedition_min_darkmatter_small_max'  => $expedition_min_darkmatter_small_max,
            'expedition_min_darkmatter_large_min'  => $expedition_min_darkmatter_large_min,
            'expedition_min_darkmatter_large_max'  => $expedition_min_darkmatter_large_max,
            'expedition_min_darkmatter_vlarge_min' => $expedition_min_darkmatter_vlarge_min,
            'expedition_min_darkmatter_vlarge_max' => $expedition_min_darkmatter_vlarge_max,
        ];

        foreach ($config_after as $key => $value)
        {
            $config->$key = $value;
        }
        $config->save();

        $log = new Log(3);
        $log->target = 1;
        $log->old = $config_before;
        $log->new = $config_after;
        $log->save();

        $redirect_button = [];
        $redirect_button[] = [
            'url'   => 'admin.php?page=expedition&mode=show',
            'label' => $LNG['uvs_back'],
        ];

        $this->printMessage($LNG['settings_successful'], $redirect_button);

    }

    public function default(): void
    {

        global $config, $LNG;

        $expedition_allow_fleet_loss = 1;
        $expedition_allow_fleet_delay = 1;
        $expedition_allow_fleet_speedup = 1;
        $expedition_allow_expedition_war = 1;
        $expedition_allow_darkmatter_find = 1;
        $expedition_allow_resources_find = 1;
        $expedition_allow_ships_find = 1;
        $expedition_consider_holdtime = 1;
        $expedition_consider_same_coordinate = 1;

        $expedition_factor_resources = 1;
        $expedition_factor_ships = 1;
        $chances_percent_resources = 32.5;
        $chances_percent_darkmatter = 9;
        $chances_percent_ships = 22;
        $chances_percent_pirates = 8.4;

        $expedition_min_darkmatter_small_min = 100;
        $expedition_min_darkmatter_small_max = 300;
        $expedition_min_darkmatter_large_min = 301;
        $expedition_min_darkmatter_large_max = 600;
        $expedition_min_darkmatter_vlarge_min = 601;
        $expedition_min_darkmatter_vlarge_max = 3000;

        $config_after = [
            'expedition_allow_fleet_loss'          => $expedition_allow_fleet_loss,
            'expedition_allow_fleet_delay'         => $expedition_allow_fleet_delay,
            'expedition_allow_fleet_speedup'       => $expedition_allow_fleet_speedup,
            'expedition_allow_expedition_war'      => $expedition_allow_expedition_war,
            'expedition_allow_darkmatter_find'     => $expedition_allow_darkmatter_find,
            'expedition_allow_resources_find'      => $expedition_allow_resources_find,
            'expedition_allow_ships_find'          => $expedition_allow_ships_find,
            'expedition_consider_holdtime'         => $expedition_consider_holdtime,
            'expedition_consider_same_coordinate'  => $expedition_consider_same_coordinate,
            'expedition_factor_resources'          => $expedition_factor_resources,
            'expedition_factor_ships'              => $expedition_factor_ships,
            'expedition_chances_percent_resources' => $chances_percent_resources,
            'expedition_chances_percent_darkmatter' => $chances_percent_darkmatter,
            'expedition_chances_percent_ships'     => $chances_percent_ships,
            'expedition_chances_percent_pirates'   => $chances_percent_pirates,
            'expedition_min_darkmatter_small_min'  => $expedition_min_darkmatter_small_min,
            'expedition_min_darkmatter_small_max'  => $expedition_min_darkmatter_small_max,
            'expedition_min_darkmatter_large_min'  => $expedition_min_darkmatter_large_min,
            'expedition_min_darkmatter_large_max'  => $expedition_min_darkmatter_large_max,
            'expedition_min_darkmatter_vlarge_min' => $expedition_min_darkmatter_vlarge_min,
            'expedition_min_darkmatter_vlarge_max' => $expedition_min_darkmatter_vlarge_max,
        ];

        foreach ($config_after as $key => $value)
        {
            $config->$key = $value;
        }
        $config->save();

        $redirect_button = [];
        $redirect_button[] = [
            'url'   => 'admin.php?page=expedition&mode=show',
            'label' => $LNG['uvs_back'],
        ];

        $this->printMessage($LNG['settings_successful'], $redirect_button);

    }

}
