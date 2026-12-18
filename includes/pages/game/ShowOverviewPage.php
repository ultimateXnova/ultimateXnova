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

class ShowOverviewPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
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

        $ref_links = [];
        if ($config->ref_active)
        {
            // Fehler: Wenn Spieler gelöscht werden, werden sie nicht mehr in der Tabelle angezeigt.
            $sql = "SELECT u.id, u.username, s.total_points FROM %%USERS%% as u
            LEFT JOIN %%USER_POINTS%% as s ON s.id_owner = u.id WHERE ref_id = :user_id;";

            $ref_links_db = $db->select($sql, [
                ':user_id' => $USER['id'],
            ]);

            foreach ($ref_links_db as $c_ref)
            {
                $ref_links[$c_ref['id']] = [
                    'username' => $c_ref['username'],
                    'points'   => min($c_ref['total_points'], $config->ref_minpoints),
                ];
            }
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

        $sql = "SELECT * FROM %%NEWS%%;";
        $news = $db->select($sql);

        if (!empty($news))
        {
            foreach ($news as &$c_news)
            {
                $c_news['date'] = _date(
                    $LNG['php_tdformat'],
                    $c_news['date'],
                    $USER['timezone']
                );
            }

            unset($c_news);
        }

        $this->assign([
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
            'planet_temp_max'      => $PLANET['temp_max'],
            'planet_id'            => $PLANET['id'],
            'ref_active'           => $config->ref_active,
            'ref_minpoints'        => $config->ref_minpoints,
            'ref_links'            => $ref_links,
            'chat_online'          => $chat_online,
            'path'                 => HTTP_PATH,
            'show_news_active'     => $USER['show_news_active'],
        ]);

        $this->display('page.overview.default.tpl');
    }

    public function actions(): void
    {
        global $LNG, $PLANET;

        $this->initTemplate();

        $this->setWindow('popup');

        $this->assign([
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

        if (strlen($new_name) > 20)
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

        if (!password_verify($password, $USER['password']))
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
