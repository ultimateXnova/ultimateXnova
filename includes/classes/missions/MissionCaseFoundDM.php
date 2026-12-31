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

class MissionCaseFoundDM extends MissionFunctions implements Mission
{
    public const CHANCE = 30;
    public const CHANCE_SHIP = 0.25;
    public const MIN_FOUND = 423;
    public const MAX_FOUND = 1278;
    public const MAX_CHANCE = 50;

    public function __construct(array $fleet)
    {
        $this->_fleet = $fleet;
    }

    public function TargetEvent(): void
    {
        $this->setState(FLEET_HOLD);
        $this->SaveFleet();
    }

    public function EndStayEvent(): void
    {
        $LNG = $this->getLanguage(null, $this->_fleet['fleet_owner']);
        $chance = mt_rand(0, 100);
        $FoundDark = 0;
        if ($chance <= min(self::MAX_CHANCE, (self::CHANCE + $this->_fleet['fleet_amount'] * self::CHANCE_SHIP)))
        {
            $FoundDark = mt_rand(self::MIN_FOUND, self::MAX_FOUND);
            $this->UpdateFleet('fleet_resource_darkmatter', $FoundDark);
            $Message = $LNG['sys_expe_found_dm_'.mt_rand(1, 3).'_'.mt_rand(1, 2).''];
        }
        else
        {
            $Message = $LNG['sys_expe_nothing_'.mt_rand(1, 9)];
        }
        $this->setState(FLEET_RETURN);
        $this->SaveFleet();

        PlayerUtil::sendMessage(
            $this->_fleet['fleet_owner'],
            0,
            $LNG['sys_mess_tower'],
            15,
            $LNG['sys_expe_report'],
            $Message.CommandCenter::loot([921 => $FoundDark]),
            $this->_fleet['fleet_end_stay'],
            null,
            1,
            $this->_fleet['fleet_universe']
        );
    }

    public function ReturnEvent(): void
    {
        $LNG = $this->getLanguage(null, $this->_fleet['fleet_owner']);
        if ($this->_fleet['fleet_resource_darkmatter'] > 0)
        {
            $message = sprintf(
                $LNG['sys_expe_back_home_with_dm'],
                $LNG['tech'][921],
                pretty_number($this->_fleet['fleet_resource_darkmatter']),
                $LNG['tech'][921]
            );

            $this->UpdateFleet('fleet_array', '220,0;');
        }
        else
        {
            $message = $LNG['sys_expe_back_home_without_dm'];
        }

        PlayerUtil::sendMessage(
            $this->_fleet['fleet_owner'],
            0,
            $LNG['sys_mess_tower'],
            4,
            $LNG['sys_mess_fleetback'],
            $message.CommandCenter::loot([921 => $this->_fleet['fleet_resource_darkmatter']]),
            $this->_fleet['fleet_end_time'],
            null,
            1,
            $this->_fleet['fleet_universe']
        );

        $this->RestoreFleet();
    }
}
