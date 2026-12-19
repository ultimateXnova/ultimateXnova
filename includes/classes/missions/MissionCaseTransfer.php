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

class MissionCaseTransfer extends MissionFunctions implements Mission
{
    public function __construct(array $fleet)
    {
        $this->_fleet = $fleet;
    }

    public function TargetEvent(): void
    {
        $sql = 'SELECT name FROM %%PLANETS%% WHERE `id` = :planet_id;';

        $start_planet_name = Database::get()->selectSingle($sql, [
            ':planet_id' => $this->_fleet['fleet_start_id'],
        ], 'name');

        $target_planet_name = Database::get()->selectSingle($sql, [
            ':planet_id' => $this->_fleet['fleet_end_id'],
        ], 'name');

        $LNG = $this->getLanguage(null, $this->_fleet['fleet_owner']);

        $message = sprintf(
            $LNG['sys_transfer_mess_owner'],
            $target_planet_name,
            GetTargetAddressLink($this->_fleet, ''),
            pretty_number($this->_fleet['fleet_resource_metal']),
            $LNG['tech'][901],
            pretty_number($this->_fleet['fleet_resource_crystal']),
            $LNG['tech'][902],
            pretty_number($this->_fleet['fleet_resource_deuterium']),
            $LNG['tech'][903]
        );

        $fleet = FleetFunctions::unserialize($this->_fleet['fleet_array']);

        foreach ($fleet as $element_id => $amount)
        {
            $message .= '<br>'.$LNG['tech'][$element_id].': '.pretty_number($amount);
        }

        PlayerUtil::sendMessage(
            $this->_fleet['fleet_owner'],
            0,
            $LNG['sys_mess_tower'],
            5,
            $LNG['sys_mess_transport'],
            $message,
            $this->_fleet['fleet_start_time'],
            null,
            1,
            $this->_fleet['fleet_universe']
        );

        $LNG = $this->getLanguage(null, $this->_fleet['fleet_target_owner']);
        $message = sprintf(
            $LNG['sys_transfer_mess_user'],
            $start_planet_name,
            GetStartAddressLink($this->_fleet, ''),
            $target_planet_name,
            GetTargetAddressLink($this->_fleet, ''),
            pretty_number($this->_fleet['fleet_resource_metal']),
            $LNG['tech'][901],
            pretty_number($this->_fleet['fleet_resource_crystal']),
            $LNG['tech'][902],
            pretty_number($this->_fleet['fleet_resource_deuterium']),
            $LNG['tech'][903]
        );

        foreach ($fleet as $element_id => $amount)
        {
            $message .= '<br>'.$LNG['tech'][$element_id].': '.pretty_number($amount);
        }

        PlayerUtil::sendMessage(
            $this->_fleet['fleet_target_owner'],
            0,
            $LNG['sys_mess_tower'],
            5,
            $LNG['sys_mess_transport'],
            $message,
            $this->_fleet['fleet_start_time'],
            null,
            1,
            $this->_fleet['fleet_universe']
        );

        $this->StoreGoodsToPlanet();
        $this->RestoreFleet(false);
    }

    public function EndStayEvent(): void
    {
    }

    public function ReturnEvent(): void
    {
        $this->RestoreFleet();
    }
}
