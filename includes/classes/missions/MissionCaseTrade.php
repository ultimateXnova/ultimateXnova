<?php

/**
*  ultimateXnova / Steemnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package Steemnova
 * @author Adam Jordanek <dotevo@gmail.com>
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 */

class MissionCaseTrade extends MissionFunctions implements Mission
{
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
        $this->setState(FLEET_RETURN);
        $this->SaveFleet();
    }

    public function ReturnEvent(): void
    {
        $LNG = $this->getLanguage(null, $this->_fleet['fleet_owner']);
        $sql = 'SELECT name FROM %%PLANETS%% WHERE id = :planet_id;';
        $planet_name = Database::get()->selectSingle($sql, [
            ':planet_id' => $this->_fleet['fleet_start_id'],
        ], 'name');

        $message = sprintf(
            $LNG['sys_trade_mess_back'],
            $planet_name,
            GetStartAddressLink($this->_fleet, '')
        );

        PlayerUtil::sendMessage(
            $this->_fleet['fleet_owner'],
            0,
            $LNG['sys_mess_tower'],
            4,
            $LNG['sys_mess_fleetback'],
            $message,
            $this->_fleet['fleet_end_time'],
            null,
            1,
            $this->_fleet['fleet_universe']
        );

        $this->RestoreFleet();
    }
}
