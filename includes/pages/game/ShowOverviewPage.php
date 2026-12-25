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

class ShowOverviewPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    /** News closed on the overview */
    public function closeNews(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            News::close(Accounts::ofUser($USER), explode(',', (string) ($_POST['keys'] ?? '')));
        }
        $this->sendJSON(['ok' => true]);
    }

    public function changeNewsVisibility(): void
    {
        global $USER;

        $result = 0;

        ($USER['show_news_active']) ? $result = 0 : $result = 1;

        $sql = "UPDATE %%USERS%% SET `show_news_active` = " . $result . " WHERE id = :user_id;";

        Database::get()->update($sql, [
            ':user_id' => $USER['id'],
        ]);
        Accounts::share((int) $USER['id']);

        $this->sendJSON($result);
    }

    public function show(): void
    {
        global $LNG, $PLANET, $USER, $config;

        $db = Database::get();
        $moon = [];
        if ($PLANET['id_moon'] != 0)
        {
            $sql = "SELECT id, `name`, planet_type, `image` FROM %%PLANETS%% WHERE id = :id_moon;";

            $moon = $db->selectSingle($sql, [
                ':id_moon' => $PLANET['id_moon'],
            ]);
        }
        elseif ($PLANET['planet_type'] == 3)
        {
            $sql = "SELECT id, `name`, planet_type, `image` FROM %%PLANETS%% WHERE id_moon = :id_moon;";

            $moon = $db->selectSingle($sql, [
                ':id_moon' => $PLANET['id'],
            ]);
        }

        $build_info = [];
        if ($PLANET['b_building'] - TIMESTAMP > 0)
        {
            $queue = unserialize($PLANET['b_building_id']);
            $build_info['buildings'] = [
                'id'        => $queue[0][0],
                'level'     => $queue[0][1],
                'timeleft'  => $PLANET['b_building'] - TIMESTAMP,
                'total'     => max(1, (int) $queue[0][2]),
                'queued'    => count($queue),
                'time'      => $PLANET['b_building'],
                'starttime' => pretty_time($PLANET['b_building'] - TIMESTAMP),
            ];
        }
        else
        {
            $build_info['buildings'] = false;
        }

        if (!empty($PLANET['b_shipyard_id']))
        {

            $queue = unserialize($PLANET['b_shipyard_id']);

            $time = BuildFunctions::getBuildingTime($USER, $PLANET, $queue[0][0]) * $queue[0][1];

            $build_info['fleet'] = [
                'id'        => $queue[0][0],
                'level'     => $queue[0][1],
                'timeleft'  => $time - $PLANET['b_shipyard'],
                'total'     => max(1, (int) $time),
                'queued'    => count($queue),
                'time'      => $time,
                'starttime' => pretty_time($time - $PLANET['b_shipyard']),
            ];

        }
        else
        {
            $build_info['fleet'] = false;
        }

        if ($USER['b_tech'] - TIMESTAMP > 0)
        {

            $queue = unserialize($USER['b_tech_queue']);

            $build_info['tech'] = [
                'id'        => $queue[0][0],
                'level'     => $queue[0][1],
                'timeleft'  => $USER['b_tech'] - TIMESTAMP,
                'total'     => max(1, (int) $queue[0][2]),
                'queued'    => count($queue),
                'time'      => $USER['b_tech'],
                'starttime' => pretty_time($USER['b_tech'] - TIMESTAMP),
            ];

        }
        else
        {
            $build_info['tech'] = false;
        }

        $sql = "SELECT id, username FROM %%USERS%% 
        WHERE universe = :universe AND onlinetime >= :onlinetime AND authlevel > :authlevel;";

        $online_admins = $db->select($sql, [
            ':universe'   => Universe::current(),
            ':onlinetime' => TIMESTAMP - 10 * 60,
            ':authlevel'  => AUTH_USR,
        ]);

        $admins_online = [];
        foreach ($online_admins as $c_admin)
        {
            $admins_online[$c_admin['id']] = $c_admin['username'];
        }

        $sql = "SELECT userName FROM %%CHAT_ON%% WHERE 
        dateTime > DATE_SUB(NOW(), interval 2 MINUTE) AND channel = 0";

        $chat_users = $db->select($sql);

        $chat_online = [];
        foreach ($chat_users as $c_user)
        {
            $chat_online[] = $c_user['userName'];
        }

        // recruiting: own link and the players recruited with it
        $ref_links = [];
        $referral = null;
        if (Referral::active((int) $USER['universe']))
        {
            $ref_links = Referral::recruits((int) $USER['id']);
            $referral = ['link' => Referral::link((string) $USER['username']), 'bonus' => pretty_number(Referral::bonus((int) $USER['universe'])), 'level' => Referral::LEVEL];
        }

        $sql = 'SELECT total_points, total_rank
		FROM %%USER_POINTS%%
		WHERE id_owner = :user_id;';

        $stat_data = $db->selectSingle($sql, [
            ':user_id' => $USER['id'],
        ]);

        if (!$stat_data)
        {
            $rank_info = "-";
        }
        else
        {
            $rank_info = sprintf(
                $LNG['ov_userrank_info'],
                pretty_number($stat_data['total_points']),
                $LNG['ov_place'],
                $stat_data['total_rank'],
                $stat_data['total_rank'],
                $LNG['ov_of'],
                $config->users_amount
            );
        }

        $sql = "SELECT COUNT(*) as count FROM %%USERS%% 
        WHERE onlinetime >= UNIX_TIMESTAMP(NOW() - INTERVAL 15 MINUTE);";

        $users_online = $db->selectSingle($sql, [], 'count');

        $sql = "SELECT COUNT(*) as count FROM %%FLEETS%%;";
        $fleets_online = $db->selectSingle($sql, [], 'count');

        // get news

        // pinned on top of the overview, each player closes the ones read (remembered with the account)
        $news = News::notClosed(News::forScope('ingame', 5), Accounts::ofUser($USER));
        foreach ($news as &$c_news)
        {
            $c_news['date'] = _date($LNG['php_tdformat'], $c_news['date'], $USER['timezone']);
            $c_news['text'] = News::html((string) $c_news['text']);
        }
        unset($c_news);

        // Dashboard: production and storage of this planet
        global $RESOURCE, $RESLIST;
        $production = [];
        foreach ($RESLIST['resstype'][1] as $res_id)
        {
            $name = $RESOURCE[$res_id];
            $per_hour = (float) $PLANET[$name.'_perhour'];
            if ($USER['vacation_mode'] != 1 && $PLANET['planet_type'] == 1)
            {
                $per_hour += $config->{$name.'_basic_income'} * $config->resource_multiplier;
            }
            $current = (float) $PLANET[$name];
            $max = max(1.0, (float) $PLANET[$name.'_max']);
            $production[$res_id] = [
                'name'     => $name,
                'current'  => $current,
                'max'      => $max,
                'per_hour' => $per_hour,
                'per_day'  => $per_hour * 24,
                'fill'     => min(100, round($current / $max * 100, 1)),
                'full_in'  => ($per_hour > 0 && $current < $max) ? pretty_time((int) (($max - $current) / $per_hour * 3600)) : '',
            ];
        }
        $energy = [
            'net'  => (float) $PLANET['energy'] + (float) $PLANET['energy_used'],
            'used' => pretty_number(abs((float) $PLANET['energy_used'])),
            'max'  => pretty_number((float) $PLANET['energy']),
        ];
        foreach ($build_info as &$job)
        {
            if ($job)
            {
                $job['pct'] = max(0, min(100, round(100 - $job['timeleft'] / $job['total'] * 100, 1)));
            }
        }
        unset($job);

        $own_fleets = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_owner = :id;', [
            ':id' => $USER['id'],
        ], 'c');
        $hostile_fleets = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_target_owner = :id
            AND fleet_owner <> :id2 AND fleet_mission IN (1, 2, 9) AND fleet_mess = 0'.Modules::fleetFilter('fleet_id').';', [':id' => $USER['id'], ':id2' => $USER['id']], 'c');

        $dash_queues = [
            ['key' => 'buildings', 'url' => 'game.php?page=buildings', 'label' => $LNG['lm_buildings'], 'icon' => 'bi-buildings', 'job' => $build_info['buildings']],
            ['key' => 'tech', 'url' => 'game.php?page=research', 'label' => $LNG['lm_research'], 'icon' => 'bi-lightbulb', 'job' => $build_info['tech']],
            ['key' => 'fleet', 'url' => 'game.php?page=shipyard&amp;mode=fleet', 'label' => $LNG['lm_shipyard'], 'icon' => 'bi-tools', 'job' => $build_info['fleet']],
        ];

        $this->assign([
            'dash_queues'          => $dash_queues,
            'production'           => $production,
            'energy'               => $energy,
            'own_fleets'           => $own_fleets,
            'hostile_fleets'       => $hostile_fleets,
            'stat_points'          => $stat_data ? pretty_number($stat_data['total_points']) : '0',
            'stat_rank'            => $stat_data ? (int) $stat_data['total_rank'] : 0,
            'stat_players'         => (int) $config->users_amount,
            'planet_field_pct'     => min(100, round($PLANET['field_current'] / max(1, CalculateMaxPlanetFields($PLANET)) * 100)),
            'rank_info'            => $rank_info,
            'news'                 => $news,
            'users_online'         => $users_online,
            'fleets_online'        => $fleets_online,
            'planet_name'          => $PLANET['name'],
            'planet_image'         => $PLANET['image'],
            'galaxy'               => $PLANET['galaxy'],
            'system'               => $PLANET['system'],
            'planet'               => $PLANET['planet'],
            'planet_type'          => $PLANET['planet_type'],
            'username'             => $USER['username'],
            'userid'               => $USER['id'],
            'build_info'           => $build_info,
            'moon'                 => $moon,
            'admins_online'        => $admins_online,
            'planet_diameter'      => pretty_number($PLANET['diameter']),
            'planet_field_current' => $PLANET['field_current'],
            'planet_field_max'     => CalculateMaxPlanetFields($PLANET),
            'planet_temp_min'      => $PLANET['temp_min'],
            // scale from -130 to +250 C, the hottest planet slot reaches about +240
            'planet_temp_a'        => round(max(0, min(100, ($PLANET['temp_min'] + 130) / 3.8)), 1),
            'planet_temp_b'        => round(max(0, min(100, ($PLANET['temp_max'] + 130) / 3.8)), 1),
            'planet_temp_col'      => ($PLANET['temp_min'] + $PLANET['temp_max']) / 2 < -20 ? '#7fd0ff' : (($PLANET['temp_min'] + $PLANET['temp_max']) / 2 < 60 ? '#9be37a' : '#ff8a3c'),
            'planet_temp_max'      => $PLANET['temp_max'],
            'planet_id'            => $PLANET['id'],
            'ref_active'           => $config->ref_active,
            'ref_minpoints'        => $config->ref_minpoints,
            'ref_links'            => $ref_links,
            'referral'             => $referral,
            'chat_online'          => $chat_online,
            'overview_extra'       => Modules::html('game.overview'),
            'path'                 => HTTP_PATH,
            'show_news_active'     => $USER['show_news_active'],
        ]);

        $this->display('page.overview.default.tpl');
    }

    public function actions(): void
    {
        global $LNG, $PLANET, $USER;

        $this->initTemplate();

        $this->setWindow('popup');

        $this->assign([
            'planet_name'     => $PLANET['name'],
            'planet_image'    => $PLANET['image'],
            'planet_pos'      => [(int) $PLANET['galaxy'], (int) $PLANET['system'], (int) $PLANET['planet']],
            'planet_leavable' => (int) $USER['id_planet'] !== (int) $PLANET['id'],
            'ov_security_confirm' => sprintf(
                $LNG['ov_security_confirm'],
                $PLANET['name'].' ['.$PLANET['galaxy'].':'.$PLANET['system'].':'.$PLANET['planet'].']'
            ),
        ]);

        $this->display('page.overview.actions.tpl');
    }

    public function rename(): void
    {
        global $LNG, $PLANET;

        $new_name = HTTP::_GP('name', '', UTF8_SUPPORT);

        $error = [];

        if (empty($new_name))
        {
            $error[] = $LNG['ov_ac_error_1'];
        }

        if (mb_strlen($new_name) > 20)
        {
            $error[] = $LNG['ov_ac_error_2'];
        }

        if (!PlayerUtil::isNameValid($new_name))
        {
            $error[] = $LNG['ov_newname_specialchar'];
        }

        if (!empty($error))
        {
            $this->sendJSON($error);
        }

        $db = Database::get();

        $sql = "UPDATE %%PLANETS%% SET `name` = :new_name 
        WHERE id = :planet_id;";

        $db->update($sql, [
            ':new_name'  => $new_name,
            ':planet_id' => $PLANET['id'],
        ]);

        $this->sendJSON($LNG['ov_newname_done']);
    }

    public function delete(): void
    {
        global $LNG, $PLANET, $USER;

        $password = HTTP::_GP('password', '', true);

        $error = [];
        if (empty($password))
        {
            $error[] = $LNG['ov_ac_error_4'];
        }

        $db = Database::get();

        $sql = "SELECT COUNT(*) as count FROM %%FLEETS%% WHERE
        (fleet_owner = :user_id AND (fleet_start_id = :planet_id OR fleet_start_id = :moon_id)) OR
        (fleet_target_owner = :user_id AND (fleet_end_id = :planet_id OR fleet_end_id = :moon_id));";

        $fleet_count = $db->selectSingle($sql, [
            ':user_id'   => $USER['id'],
            ':planet_id' => $PLANET['id'],
            ':moon_id'   => $PLANET['id_moon'],
        ], 'count');

        if ($fleet_count > 0)
        {
            $error[] = $LNG['ov_abandon_planet_not_possible'];
        }

        if ($USER['id_planet'] == $PLANET['id'])
        {
            $error[] = $LNG['ov_principal_planet_cant_abanone'];
        }

        if (!empty($password) && !password_verify($password, $USER['password']))
        {
            $error[] = $LNG['ov_ac_error_5'];
        }

        if (!empty($error))
        {
            $this->sendJSON($error);
        }

        if ($USER['b_tech_planet'] == $PLANET['id']
            && !empty($USER['b_tech_queue']))
        {
            $tech_q = unserialize($USER['b_tech_queue']);
            $new_current_q = [];
            foreach ($tech_q as $ID => $list_id_array)
            {
                if ($list_id_array[4] == $PLANET['id'])
                {
                    $list_id_array[4] = $USER['id_planet'];
                    $new_current_q[] = $list_id_array;
                }
            }

            $USER['b_tech_planet'] = $USER['id_planet'];
            $USER['b_tech_queue'] = serialize($new_current_q);
        }

        if ($PLANET['planet_type'] == 1)
        {
            $sql = "UPDATE %%PLANETS%% SET destroyed = :time 
            WHERE id = :planet_id;";

            $db->update($sql, [
                ':time'      => TIMESTAMP + 86400,
                ':planet_id' => $PLANET['id'],
            ]);

            $sql = "DELETE FROM %%PLANETS%% 
            WHERE id = :moon_id;";

            $db->delete($sql, [
                ':moon_id' => $PLANET['id_moon'],
            ]);
        }
        else
        {
            $sql = "UPDATE %%PLANETS%% SET id_moon = 0 WHERE id_moon = :planet_id;";

            $db->update($sql, [
                ':planet_id' => $PLANET['id'],
            ]);

            $sql = "DELETE FROM %%PLANETS%% WHERE id = :planet_id;";

            $db->delete($sql, [
                ':planet_id' => $PLANET['id'],
            ]);
        }

        Session::load()->planetId = $USER['id_planet'];
        $this->sendJSON($LNG['ov_planet_abandoned']);
    }
}
