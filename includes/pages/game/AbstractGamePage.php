<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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

abstract class AbstractGamePage
{
    /**
     * reference of the template object
     * @var template
     */
    protected template $tpl_obj;

    /**
     * reference of the template object
     * @var ResourceUpdate
     */
    protected ResourceUpdate $eco_obj;
    protected string $window;
    protected bool $disable_eco_system = false;

    protected function __construct()
    {
        if (!AJAX_REQUEST)
        {
            $this->setWindow('full');
            if (!$this->disable_eco_system)
            {
                $this->eco_obj = new ResourceUpdate();
                $this->eco_obj->CalcResource();
            }
            $this->initTemplate();
        }
        else
        {
            $this->setWindow('ajax');
        }

        // ultimateXnova: multi universe support - switch to the linked account in another universe
        $switch_universe = HTTP::_GP('switch_universe', 0);
        if ($switch_universe > 0)
        {
            $this->switchAccount($switch_universe);
        }
    }

    /**
     * ultimateXnova: switch the session to the account of the current player
     * (parent or child account, see users.child_of) in the given universe.
     */
    protected function switchAccount(int $universe_id): void
    {
        global $USER;

        if (empty($USER['id'])
            || $universe_id == Universe::current()
            || !Universe::exists($universe_id))
        {
            return;
        }

        $player_util = new PlayerUtil();
        $new_player_id = $player_util->getChildPlayerUniverse($USER['id'], $universe_id);

        if ($new_player_id === false)
        {
            return;
        }

        $session = Session::create();
        $session->userId = (int) $new_player_id;
        $session->adminAccess = 0;
        $session->save();

        HTTP::redirectTo('game.php?page=overview');
        exit;
    }

    /**
     * ultimateXnova: list of the other universes the current player has a linked account in
     * (universe id => universe name).
     */
    protected function getMultiUniverseAccounts(): array
    {
        global $USER;

        $mu_unis = [];

        if (empty($USER['id']))
        {
            return $mu_unis;
        }

        $player_util = new PlayerUtil();
        foreach ($player_util->getChildPlayers($USER['id'], 'all') as $c_child)
        {
            if (empty($c_child)
                || $c_child['id'] == $USER['id']
                || $c_child['universe'] == Universe::current())
            {
                continue;
            }

            $mu_unis[$c_child['universe']] = Universe::getName($c_child['universe']);
        }

        return $mu_unis;
    }

    protected function GetFleets(): array
    {
        global $USER, $PLANET;

        if (empty($USER)
            || empty($PLANET))
        {
            return [];
        }

        require_once 'includes/classes/FlyingFleetsTable.php';
        $fleet_table_obj = new FlyingFleetsTable();
        $fleet_table_obj->setUser($USER['id']);
        $fleet_table_obj->setPlanet($PLANET['id']);
        return $fleet_table_obj->renderTable();
    }

    protected function initTemplate(): void
    {
        if (isset($this->tpl_obj))
        {
            return;
        }

        $this->tpl_obj = new template();
        list($tpl_dir) = $this->tpl_obj->getTemplateDir();

        $this->tpl_obj->setTemplateDir($tpl_dir. '/game');
    }

    protected function setWindow(string $window): void
    {
        $this->window = $window;
    }

    protected function getWindow(): string
    {
        return $this->window;
    }

    protected function getQueryString(): string
    {
        $query_string = [];
        $page = HTTP::_GP('page', '');

        if (!empty($page))
        {
            $query_string['page'] = $page;
        }

        $mode = HTTP::_GP('mode', '');
        if (!empty($mode))
        {
            $query_string['mode'] = $mode;
        }

        return http_build_query($query_string);
    }

    protected function getCronjobsTodo(): void
    {
        require_once 'includes/classes/Cronjob.php';

        $this->assign([
            'cronjobs' => Cronjob::getNeedTodoExecutedJobs(),
        ]);
    }

    protected function getNavigationData(): void
    {
        global $PLANET, $LNG, $USER, $RESOURCE, $RESLIST, $config;

        $planet_select = [];

        if ($USER['bana'] == 1)
        {
            echo "You received a Ban. If you think this is a mistake, 
            write on our <a href='".DISCORD_URL."'>discord</a>";
            die();
        }

        if (!isset($USER['PLANETS']))
        {
            $USER['PLANETS'] = getPlanets($USER);
        }

        foreach ($USER['PLANETS'] as $c_planet)
        {
            $planet_select[$c_planet['id']] = $c_planet['name'] .
            (($c_planet['planet_type'] == 3) ?
            " (" . $LNG['fcm_moon'] . ")" :
            "") .
            " [" .
            $c_planet['galaxy'] . ":" .
            $c_planet['system'] . ":" .
            $c_planet['planet'] . "]";
        }

        $resource_table = [];
        $resource_speed = $config->resource_multiplier;
        foreach ($RESLIST['resstype'][1] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['current'] = $PLANET[$RESOURCE[$c_id]];
            $resource_table[$c_id]['max'] = $PLANET[$RESOURCE[$c_id].'_max'];

            if ($USER['vacation_mode'] == 1
                || $PLANET['planet_type'] != 1)
            {
                $resource_table[$c_id]['production'] = $PLANET[$RESOURCE[$c_id].'_perhour'];
            }
            else
            {
                $resource_table[$c_id]['production'] = $PLANET[$RESOURCE[$c_id].'_perhour']
                + $config->{$RESOURCE[$c_id].'_basic_income'} * $resource_speed;
            }
        }

        foreach ($RESLIST['resstype'][2] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['used'] = $PLANET[$RESOURCE[$c_id].'_used'];
            $resource_table[$c_id]['max'] = $PLANET[$RESOURCE[$c_id]];
        }

        foreach ($RESLIST['resstype'][3] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['current'] = $USER[$RESOURCE[$c_id]];
        }

        $commit = '';
        $commit_short = '';
        if (file_exists('.git/FETCH_HEAD'))
        {
            $commit = explode('	', file_get_contents('.git/FETCH_HEAD'))[0];
            $commit_short = substr($commit, 0, 7);
        }

        $avatar = 'styles/resource/images/user.png';
        if (Session::load()->data !== null)
        {
            try
            {
                $avatar = json_decode(Session::load()->data->account->json_metadata)->profile->profile_image;
            }
            catch (Exception $e)
            {
            }
        }

        $this->assign([
            'planet_select'    => $planet_select,
            'new_message'      => $USER['messages'],
            'commit'           => $commit,
            'commit_short'     => $commit_short,
            'vacation'         => $USER['vacation_mode'] ? _date($LNG['php_tdformat'], $USER['vacation_until'], $USER['timezone']) : false,
            'delete'           => $USER['delete_mode'] ? sprintf($LNG['tn_delete_mode'], _date($LNG['php_tdformat'], $USER['delete_mode'] + ($config->del_user_manually * 86400)), $USER['timezone']) : false,
            'darkmatter'       => $USER['darkmatter'],
            'current_pid'      => $PLANET['id'],
            'current_pname'    => $PLANET['name'],
            'image'            => $PLANET['image'],
            'username'         => $USER['username'],
            'avatar'           => $avatar,
            'resource_table'   => $resource_table,
            'shortly_number'   => 1,
            'closed'           => $config->game_disable,
            'has_board'        => filter_var($config->forum_url, FILTER_VALIDATE_URL),
            'has_admin_access' => !empty(Session::load()->adminAccess),
            'has_gate'         => $PLANET[$RESOURCE[43]] > 0,
            'discord_url'      => DISCORD_URL,
            //overwrite messages, to do : delete from other pages
            'messages' => ($USER['messages'] > 0) ? (($USER['messages'] == 1) ? $LNG['ov_have_new_message'] : "(" . $USER['messages'] . ")") : false,
        ]);
    }

    protected function AssignPageData(): void
    {
        global $USER, $config, $PLANET, $LNG;

        if ($this->getWindow() === 'full')
        {
            $this->getNavigationData();
            $this->getCronjobsTodo();
        }

        $date_time_server = new DateTime("now");
        if (isset($USER['timezone']))
        {
            try
            {
                $date_time_user = new DateTime("now", new DateTimeZone($USER['timezone']));
            }
            catch (Exception $e)
            {
                $date_time_user = $date_time_server;
            }
        }
        else
        {
            $date_time_user = $date_time_server;
        }

        // TODO: this is not good...
        $all_planets = $all_moons = [];
        if (!empty($USER['PLANETS']))
        {
            foreach ($USER['PLANETS'] as $c_planet)
            {
                if (!empty($c_planet['b_building'])
                    && $c_planet['b_building'] > TIMESTAMP)
                {
                    $queue = unserialize($c_planet['b_building_id']);
                    $build_planet = $LNG['tech'][$queue[0][0]] .
                    " (" .
                    $queue[0][1] .
                    ")<br><span style=\"color:#7F7F7F;\">(" .
                    pretty_time($queue[0][3] - TIMESTAMP) .
                    ")</span>";
                }
                else
                {
                    $build_planet = $LNG['ov_free'];
                }

                if ($c_planet['planet_type'] == 3)
                {

                    $all_moons[] = [
                        'id'            => $c_planet['id'],
                        'name'          => (strlen($c_planet['name']) >= 12) ? substr($c_planet['name'], 0, 12) . ".." : $c_planet['name'],
                        'image'         => $c_planet['image'],
                        'build'         => $build_planet,
                        'galaxy'        => $c_planet['galaxy'],
                        'system'        => $c_planet['system'],
                        'planet'        => $c_planet['planet'],
                        'selected'      => ($c_planet['id'] == $PLANET['id']) ? true : false,
                        'field_current' => $c_planet['field_current'],
                        'field_max'     => $c_planet['field_max'],
                        'diameter'      => pretty_number($c_planet['diameter']) . " km",
                        'temp_min'      => $c_planet['temp_min'] . " °C",
                        'temp_max'      => $c_planet['temp_max'] . " °C",
                    ];

                }
                else
                {

                    $all_planets[] = [
                        'id'   => $c_planet['id'],
                        'name' => (strlen($c_planet['name']) >= 12) ?
                                   substr($c_planet['name'], 0, 12) . ".." :
                                   $c_planet['name'],
                        'image'         => $c_planet['image'],
                        'build'         => $build_planet,
                        'galaxy'        => $c_planet['galaxy'],
                        'system'        => $c_planet['system'],
                        'planet'        => $c_planet['planet'],
                        'selected'      => ($c_planet['id'] == $PLANET['id']) ? true : false,
                        'field_current' => $c_planet['field_current'],
                        'field_max'     => $c_planet['field_max'],
                        'diameter'      => pretty_number($c_planet['diameter']) . " km",
                        'temp_min'      => $c_planet['temp_min'] . " °C",
                        'temp_max'      => $c_planet['temp_max'] . " °C",
                        'id_moon'       => $c_planet['id_moon'],
                    ];

                }

            }
        }

        // NOTE: add moon array inside planet array

        foreach ($all_planets as &$c_planet)
        {
            if ($c_planet['id_moon'] == 0)
            {
                continue;
            }

            foreach ($all_moons as $c_moon)
            {
                if ($c_moon['id'] == $c_planet['id_moon'])
                {
                    $c_planet['moonInfo'][] = $c_moon;
                }
            }
        }
        unset($c_planet);

        // ultimateXnova: multi universe support (accounts linked via users.child_of)
        $mu_unis = $this->getMultiUniverseAccounts();

        $this->assign([
            'vmode'                 => $USER['vacation_mode'],
            'authlevel'             => $USER['authlevel'],
            'userID'                => $USER['id'],
            'bodyclass'             => $this->getWindow(),
            'bg_img'                => !empty($USER['bg_img']) ? $USER['bg_img'] : 'mars',
            'game_name'             => $config->game_name,
            'uni_name'              => $config->uni_name,
            'game_speed'            => pretty_number($config->game_speed / 2500),
            'fleet_speed'           => pretty_number($config->fleet_speed / 2500),
            'production_speed'      => pretty_number($config->resource_multiplier),
            'storage_multiplier'    => pretty_number($config->storage_multiplier),
            'ga_active'             => $config->ga_active,
            'ga_key'                => $config->ga_key,
            'debug'                 => $config->debug,
            'VERSION'               => $config->version,
            'date'                  => explode("|", date('Y\|n\|j\|G\|i\|s\|Z', TIMESTAMP)),
            'is_player_card_active' => isModuleAvailable(MODULE_PLAYERCARD),
            'REV'                   => substr($config->version, -4),
            'Offset'                => $date_time_user->getOffset() - $date_time_server->getOffset(),
            'queryString'           => $this->getQueryString(),
            'page'                  => HTTP::_GP('page', ''),
            'mode'                  => HTTP::_GP('mode', ''),
            'servertime'            => _date("M D d H:i:s", TIMESTAMP, $USER['timezone']),
            'all_planets'           => $all_planets,
            'fleets'                => $this->GetFleets(),
            'show_fleets_active'    => $USER['show_fleets_active'],
            'attack_listen_time'    => ATTACK_LISTEN_TIME,
            'has_multi_universe_accounts' => count($mu_unis) > 0,
            'mu_unis'               => $mu_unis,
        ]);
    }

    protected function printMessage(
        string $msg,
        array $redirect_buttons = [],
        array $redirect = [],
        bool $full = true
    ): void {
        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $redirect_buttons,
        ]);

        if (!empty($redirect))
        {
            $this->tpl_obj->gotoside($redirect[0], $redirect[1]);
        }

        if (!$full)
        {
            $this->setWindow('popup');
        }

        $this->display('error.default.tpl');
    }

    protected function save(): void
    {
        if (isset($this->eco_obj))
        {
            $this->eco_obj->SavePlanetToDB();
        }
    }

    protected function assign(array $array, bool $not_cache = true): void
    {
        $this->tpl_obj->assign_vars($array, $not_cache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        $this->save();

        if ($this->getWindow() !== 'ajax')
        {
            $this->AssignPageData();
        }

        $this->assign([
            'lang'       => $LNG->getLanguage(),
            'dpath'      => './styles/theme/nextgen/',
            'scripts'    => $this->tpl_obj->jsscript,
            'execscript' => implode("\n", $this->tpl_obj->script),
            'basepath'   => PROTOCOL.HTTP_HOST.HTTP_BASE,
        ]);

        $this->assign([
            'LNG' => $LNG,
        ], false);

        $this->tpl_obj->display('extends:layout.'.$this->getWindow().'.tpl|'.$file);
        exit;
    }

    protected function sendJSON($data): void
    {
        $this->save();
        echo json_encode($data);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        $this->save();
        HTTP::redirectTo($url);
        exit;
    }
}
