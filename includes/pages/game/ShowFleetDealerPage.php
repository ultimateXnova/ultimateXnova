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

class ShowFleetDealerPage extends AbstractGamePage
{
    public static int $require_module = MODULE_FLEET_TRADER;

    public function __construct()
    {
        parent::__construct();
    }

    /** ids the admin allows, and the same ships of other peoples */
    private static function allowed(): array
    {
        $ids = array_filter(explode(',', (string) Config::get()->trade_allowed_ships));

        return array_merge($ids, array_keys(array_filter($GLOBALS['RESLIST']['copy'], static fn ($base): bool => in_array((string) $base, $ids, true))));
    }

    public function send(): void
    {
        global $USER, $PLANET, $LNG, $PRICELIST, $RESOURCE;

        $ship_id = HTTP::_GP('shipID', 0);
        $count = max(0, round(HTTP::_GP('count', 0.0)));
        $allowed_ship_ids = self::allowed();

        if (!empty($ship_id)
            && !empty($count)
            && in_array($ship_id, $allowed_ship_ids)
            && $PLANET[$RESOURCE[$ship_id]] >= $count)
        {
            $trade_charge = 1 - (Config::get()->trade_charge / 100);
            $PLANET[$RESOURCE[901]] += $count * $PRICELIST[$ship_id]['cost'][901] * $trade_charge;
            $PLANET[$RESOURCE[902]] += $count * $PRICELIST[$ship_id]['cost'][902] * $trade_charge;
            $PLANET[$RESOURCE[903]] += $count * $PRICELIST[$ship_id]['cost'][903] * $trade_charge;
            $USER[$RESOURCE[921]] += $count * $PRICELIST[$ship_id]['cost'][921] * $trade_charge;

            $PLANET[$RESOURCE[$ship_id]] -= $count;

            $sql = 'UPDATE %%PLANETS%% SET ' .
            $RESOURCE[$ship_id] .
            ' = ' .
            $RESOURCE[$ship_id].' - :count WHERE id = :planet_id;';

            Database::get()->update($sql, [
                ':count'     => $count,
                ':planet_id' => $PLANET['id'],
            ]);

            $this->printMessage($LNG['tr_exchange_done'], [[
                'label' => $LNG['sys_forward'],
                'url'   => 'game.php?page=fleetDealer',
            ]]);
        }
        else
        {
            $this->printMessage($LNG['tr_exchange_error'], [[
                'label' => $LNG['sys_back'],
                'url'   => 'game.php?page=fleetDealer',
            ]]);
        }

    }

    public function show(): void
    {
        global $PLANET, $LNG, $PRICELIST, $RESOURCE, $RESLIST;

        $cost = [];

        $allowed_ship_ids = self::allowed();

        foreach ($allowed_ship_ids as $c_ship_id)
        {
            if (in_array($c_ship_id, $RESLIST['fleet'])
                || in_array($c_ship_id, $RESLIST['defense']))
            {
                $cost[$c_ship_id] = [$PLANET[$RESOURCE[$c_ship_id]], $LNG['tech'][$c_ship_id], $PRICELIST[$c_ship_id]['cost']];
            }
        }

        if (empty($cost))
        {
            $this->printMessage($LNG['ft_empty'], [[
                'label' => $LNG['sys_back'],
                'url'   => 'game.php?page=fleetDealer',
            ]]);
        }

        // one card per tradeable ship: what the player owns and what one ship pays out after the fee
        $keep = 1 - Config::get()->trade_charge / 100;
        $ships = [];
        foreach ($cost as $c_ship_id => $info)
        {
            $pay = [];
            foreach ([901, 902, 903, 921] as $res_id)
            {
                $value = (float) ($info[2][$res_id] ?? 0) * $keep;
                if ($value > 0) { $pay[$res_id] = $value; }
            }
            if ((int) $info[0] < 1) { continue; } // only ships the player actually has
            $ships[] = [
                'id'   => (int) $c_ship_id,
                'name' => $info[1],
                'have' => (int) $info[0],
                'img'  => template::elementImage($c_ship_id),
                'pay'  => $pay,
            ];
        }

        $this->assign([
            'ft_ships'   => $ships,
            'ft_res'     => [901 => ['metal', $LNG['tech'][901]], 902 => ['crystal', $LNG['tech'][902]], 903 => ['deuterium', $LNG['tech'][903]], 921 => ['darkmatter', $LNG['tech'][921]]],
            'ship_ids'   => $allowed_ship_ids,
            'cost_infos' => $cost,
            'charge'     => Config::get()->trade_charge,
        ]);

        $this->display('page.fleetDealer.default.tpl');
    }
}
