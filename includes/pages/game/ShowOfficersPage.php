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

class ShowOfficersPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function UpdateExtra(int $element): void
    {
        global $PLANET, $USER, $RESOURCE, $PRICELIST;

        $cost_resources = BuildFunctions::getElementPrice($USER, $PLANET, $element);

        if (!BuildFunctions::isElementBuyable($USER, $PLANET, $element, $cost_resources))
        {
            return;
        }

        $USER[$RESOURCE[$element]] = max($USER[$RESOURCE[$element]], TIMESTAMP) + $PRICELIST[$element]['time'];

        if (isset($cost_resources[901]))
        {
            $PLANET[$RESOURCE[901]] -= $cost_resources[901];
        }
        if (isset($cost_resources[902]))
        {
            $PLANET[$RESOURCE[902]] -= $cost_resources[902];
        }
        if (isset($cost_resources[903]))
        {
            $PLANET[$RESOURCE[903]] -= $cost_resources[903];
        }
        if (isset($cost_resources[921]))
        {
            $USER[$RESOURCE[921]] -= $cost_resources[921];
        }

        $sql = 'UPDATE %%USERS%% SET
				'.$RESOURCE[$element].' = :new_time
				WHERE
				id = :user_id;';

        Database::get()->update($sql, [
            ':new_time' => $USER[$RESOURCE[$element]],
            ':user_id'  => $USER['id'],
        ]);
    }

    public function UpdateOfficers(int $element): void
    {
        global $USER, $PLANET, $RESOURCE, $PRICELIST;

        $cost_resources = BuildFunctions::getElementPrice($USER, $PLANET, $element);

        if (!BuildFunctions::isTechnologieAccessible($USER, $PLANET, $element)
            || !BuildFunctions::isElementBuyable($USER, $PLANET, $element, $cost_resources)
            || $PRICELIST[$element]['max'] <= $USER[$RESOURCE[$element]])
        {
            return;
        }

        $USER[$RESOURCE[$element]] += 1;

        if (isset($cost_resources[901]))
        {
            $PLANET[$RESOURCE[901]] -= $cost_resources[901];
        }
        if (isset($cost_resources[902]))
        {
            $PLANET[$RESOURCE[902]] -= $cost_resources[902];
        }
        if (isset($cost_resources[903]))
        {
            $PLANET[$RESOURCE[903]] -= $cost_resources[903];
        }
        if (isset($cost_resources[921]))
        {
            $USER[$RESOURCE[921]] -= $cost_resources[921];
        }

        $sql = 'UPDATE %%USERS%% SET
		'.$RESOURCE[$element].' = :new_time
		WHERE
		id = :user_id;';

        Database::get()->update($sql, [
            ':new_time' => $USER[$RESOURCE[$element]],
            ':user_id'  => $USER['id'],
        ]);
    }

    public function show(): void
    {
        global $USER, $PLANET, $RESOURCE, $RESLIST, $LNG, $PRICELIST;

        $update_id = HTTP::_GP('id', 0);

        if (!empty($update_id)
            && $_SERVER['REQUEST_METHOD'] === 'POST'
            && $USER['vacation_mode'] == 0)
        {
            if (isModuleAvailable(MODULE_OFFICERS)
                && in_array($update_id, $RESLIST['officers']))
            {
                $this->UpdateOfficers($update_id);
            }
            elseif (isModuleAvailable(MODULE_DMEXTRAS)
                && in_array($update_id, $RESLIST['dmfunc']))
            {
                $this->UpdateExtra($update_id);
            }
        }

        $dm_list = [];
        $officer_list = [];

        // with the premium items the 24h boosters are sold on the items page
        if (isModuleAvailable(MODULE_DMEXTRAS) && !(defined('MODULE_ITEMS') && isModuleAvailable(MODULE_ITEMS)))
        {
            foreach ($RESLIST['dmfunc'] as $c_element)
            {
                if ($USER[$RESOURCE[$c_element]] > TIMESTAMP)
                {
                    $this->tpl_obj->execscript("GetOfficerTime(".$c_element.", ".($USER[$RESOURCE[$c_element]] - TIMESTAMP).");");
                }

                $cost_resources = BuildFunctions::getElementPrice($USER, $PLANET, $c_element);
                $buyable = BuildFunctions::isElementBuyable($USER, $PLANET, $c_element, $cost_resources);
                $cost_overflow = BuildFunctions::getRestPrice($USER, $PLANET, $c_element, $cost_resources);
                $element_bonus = BuildFunctions::getAvalibleBonus($c_element);

                $dm_list[$c_element] = [
                    'time_left'      => max($USER[$RESOURCE[$c_element]] - TIMESTAMP, 0),
                    'cost_resources' => $cost_resources,
                    'buyable'        => $buyable,
                    'time'           => $PRICELIST[$c_element]['time'],
                    'cost_overflow'  => $cost_overflow,
                    'element_bonus'  => $element_bonus,
                ];
            }
        }

        if (isModuleAvailable(MODULE_OFFICERS))
        {
            foreach ($RESLIST['officers'] as $c_element)
            {
                if (!BuildFunctions::isTechnologieAccessible($USER, $PLANET, $c_element))
                {
                    continue;
                }

                $cost_resources = BuildFunctions::getElementPrice($USER, $PLANET, $c_element);
                $buyable = BuildFunctions::isElementBuyable($USER, $PLANET, $c_element, $cost_resources);
                $cost_overflow = BuildFunctions::getRestPrice($USER, $PLANET, $c_element, $cost_resources);
                $element_bonus = BuildFunctions::getAvalibleBonus($c_element);

                $officer_list[$c_element] = [
                    'level'          => $USER[$RESOURCE[$c_element]],
                    'max_level'      => $PRICELIST[$c_element]['max'],
                    'cost_resources' => $cost_resources,
                    'buyable'        => $buyable,
                    'cost_overflow'  => $cost_overflow,
                    'element_bonus'  => $element_bonus,
                ];
            }
        }

        $this->assign([
            'officer_list'    => $officer_list,
            'darkmatter_list' => $dm_list,
            'of_dm_trade'     => sprintf($LNG['of_dm_trade'], $LNG['tech'][921]),
        ]);

        $this->display('page.officers.default.tpl');
    }
}
