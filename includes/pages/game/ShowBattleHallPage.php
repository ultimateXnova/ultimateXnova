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

class ShowBattleHallPage extends AbstractGamePage
{
    public static int $require_module = MODULE_BATTLEHALL;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        // the hall of fame is a view of the statistics page now
        $this->redirectTo('game.php?page=statistics&who=4');
    }

    /** The 100 biggest battles of this universe */
    public static function collect(): array
    {
        global $USER, $LNG;

        $db = Database::get();

        $sql = "SELECT *, (
			SELECT DISTINCT
			IF(%%TOPKB_USERS%%.username = '', GROUP_CONCAT(%%USERS%%.username SEPARATOR ' & '), GROUP_CONCAT(%%TOPKB_USERS%%.username SEPARATOR ' & '))
			FROM %%TOPKB_USERS%%
			LEFT JOIN %%USERS%% ON uid = %%USERS%%.id
			WHERE %%TOPKB_USERS%%.rid = %%TOPKB%%.rid AND role = 1
		) as attacker,
		(
			SELECT DISTINCT
			IF(%%TOPKB_USERS%%.username = '', GROUP_CONCAT(%%USERS%%.username SEPARATOR ' & '), GROUP_CONCAT(%%TOPKB_USERS%%.username SEPARATOR ' & '))
			FROM %%TOPKB_USERS%% INNER JOIN %%USERS%% ON uid = id
			WHERE %%TOPKB_USERS%%.rid = %%TOPKB%%.`rid` AND `role` = 2
		) as defender
		FROM %%TOPKB%% WHERE universe = :universe ORDER BY %%TOPKB%%.units DESC LIMIT 100;";

        $top = $db->select($sql, [
            ':universe' => Universe::current(),
        ]);

        $top_kb_list = [];
        foreach ($top as $data)
        {
            $top_kb_list[] = [
                'result'   => $data['result'],
                'date'     => _date($LNG['php_tdformat'], $data['time'], $USER['timezone']),
                'time'     => TIMESTAMP - $data['time'],
                'units'    => $data['units'],
                'rid'      => $data['rid'],
                'attacker' => $data['attacker'],
                'defender' => $data['defender'],
            ];
        }

        return $top_kb_list;
    }
}
