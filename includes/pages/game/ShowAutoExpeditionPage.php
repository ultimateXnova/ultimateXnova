<?php

/** The expedition button of the galaxy: all ships of the planet into the deep space of a system (rules: FleetOrder) */
class ShowAutoExpeditionPage extends AbstractGamePage
{
    public static int $require_module = MODULE_MISSION_EXPEDITION;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $PLANET, $RESLIST, $RESOURCE, $LNG;

        [$galaxy, $system] = [HTTP::_GP('expedition_galaxy', 0), HTTP::_GP('expedition_system', 0)];
        $back = HTTP::_GP('from', '') === 'galaxy' ? 'game.php?page=galaxy&galaxy='.$galaxy.'&system='.$system : 'game.php?page=fleetTable';
        $ships = [];
        foreach (array_diff($RESLIST['fleet'], [212, 221]) as $id)
        {
            $ships[$id] = floor($PLANET[$RESOURCE[$id]]);
        }
        try
        {
            (new FleetOrder(['mission' => 15, 'galaxy' => $galaxy, 'system' => $system, 'planet' => 0, 'type' => 1, 'ships' => $ships,
                'stay' => HTTP::_GP('staytime', 0), 'fleets' => HTTP::_GP('fleets', 1)]))->send();
        }
        catch (FleetOrderError $e)
        {
            $this->printMessage($e->getMessage(), [['label' => $LNG['sys_back'], 'url' => $back]]);
        }
        $this->printMessage($LNG['ae_success'], [['label' => $LNG['sys_back'], 'url' => $back]]);
    }
}
