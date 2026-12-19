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

/**
 *
 */
class ShowMultiPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;

        $db = Database::get();

        $sql = "SELECT id, username, email, register_time, onlinetime, user_lastip, IFNULL(multi_id, 0) as isKnown
		FROM %%USERS%% LEFT JOIN %%MULTI%% ON user_id = id
		WHERE `universe` = :universe AND user_lastip IN (SELECT user_lastip FROM %%USERS%% WHERE `universe` = :universe GROUP BY user_lastip HAVING COUNT(*)>1) ORDER BY user_lastip, id ASC;";

        $query = $db->select($sql, [
            ':universe' => Universe::getEmulated(),
        ]);

        $ip_array = [];
        foreach ($query as $c_data)
        {
            if (!isset($ip_array[$c_data['user_lastip']]))
            {
                $ip_array[$c_data['user_lastip']] = [];
            }

            $c_data['register_time'] = _date($LNG['php_tdformat'], $c_data['register_time']);
            $c_data['onlinetime'] = _date($LNG['php_tdformat'], $c_data['onlinetime']);

            $ip_array[$c_data['user_lastip']][$c_data['id']] = $c_data;
        }

        $this->assign([
            'multiGroups' => $ip_array,
        ]);

        $this->display('page.multi.default.tpl');

    }

    public function known(): void
    {
        $db = Database::get();

        $sql = "INSERT INTO %%MULTI%% SET user_id = :user_id;";

        $db->insert($sql, [
            ':user_id' => HTTP::_GP('id', 0),
        ]);

        $this->show();
    }

    public function unknown(): void
    {
        $db = Database::get();

        $sql = "DELETE FROM %%MULTI%% WHERE user_id = :user_id;";

        $db->delete($sql, [
            ':user_id' => HTTP::_GP('id', 0),
        ]);

        $this->show();

    }

}
