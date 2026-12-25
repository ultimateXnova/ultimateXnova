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

class ShowRecordsPage extends AbstractGamePage
{
    public static int $require_module = MODULE_RECORDS;

    public function __construct()
    {
        parent::__construct();
    }

    /** Records per category: [category id => [element id => [rows]]] */
    public static function collect(): array
    {
        global $RESLIST;

        $db = Database::get();

        $sql = "SELECT element_id, level, user_id, username
		FROM %%USERS%%
		INNER JOIN %%RECORDS%% ON user_id = id
		WHERE universe = :universe;";

        $records = $db->select($sql, [
            ':universe' => Universe::current(),
        ]);

        $defense_list = array_fill_keys($RESLIST['defense'], []);
        $fleet_list = array_fill_keys($RESLIST['fleet'], []);
        $research_list = array_fill_keys($RESLIST['tech'], []);
        $build_list = array_fill_keys($RESLIST['build'], []);
        $officer_list = array_fill_keys($RESLIST['officers'], []);

        foreach ($records as $c_record)
        {
            if (in_array($c_record['element_id'], $RESLIST['defense']))
            {
                $defense_list[$c_record['element_id']][] = $c_record;
            }
            elseif (in_array($c_record['element_id'], $RESLIST['fleet']))
            {
                $fleet_list[$c_record['element_id']][] = $c_record;
            }
            elseif (in_array($c_record['element_id'], $RESLIST['tech']))
            {
                $research_list[$c_record['element_id']][] = $c_record;
            }
            elseif (in_array($c_record['element_id'], $RESLIST['build']))
            {
                $build_list[$c_record['element_id']][] = $c_record;
            }
            elseif (in_array($c_record['element_id'], $RESLIST['officers']))
            {
                $officer_list[$c_record['element_id']][] = $c_record;
            }
            elseif (in_array($c_record['element_id'], $RESLIST['missile']))
            {
                $defense_list[$c_record['element_id']][] = $c_record;
            }
        }

        // buildings of a package that is off or belongs to others: only when somebody has one
        $build_list = array_filter($build_list, static fn (array $r, int $id): bool => $r !== [] || BuildFunctions::isElementAllowed($GLOBALS['USER'], $id), ARRAY_FILTER_USE_BOTH);
        $fleet_list = array_filter($fleet_list, static fn (array $r, int $id): bool => $r !== [] || !isset($RESLIST['copy'][$id]), ARRAY_FILTER_USE_BOTH);

        return [
            0   => $build_list,
            100 => $research_list,
            200 => $fleet_list,
            400 => $defense_list,
            600 => $officer_list,
        ];
    }

    public function show(): void
    {
        // records are a view of the statistics page now
        $this->redirectTo('game.php?page=statistics&who=3');
    }
}
