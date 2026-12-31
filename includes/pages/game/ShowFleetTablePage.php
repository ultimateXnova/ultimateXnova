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

require_once 'includes/classes/AppWidgets.php';

/** Everything about fleets on one page: what is under way, and the form to send ships (rules: FleetOrder) */
class ShowFleetTablePage extends AbstractGamePage
{
    public static int $require_module = MODULE_FLEET_TABLE;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER, $PLANET, $RESLIST, $RESOURCE, $PRICELIST, $LNG;

        $config = Config::get();
        $here = [(int) $PLANET['galaxy'], (int) $PLANET['system'], (int) $PLANET['planet'], (int) $PLANET['planet_type']];

        $ships = [];
        foreach ($RESLIST['fleet'] as $id)
        {
            if ($PLANET[$RESOURCE[$id]] < 1)
            {
                continue;
            }
            $ships[$id] = FleetFunctions::GetFleetShipInfo([$id => $PLANET[$RESOURCE[$id]]], $USER)[$id]
                + ['room' => $PRICELIST[$id]['capacity'] * (1 + $USER['factor']['ShipStorage']), 'kind' => FleetOrder::kind($id)];
        }
        $can_fly = array_filter($ships, static fn (array $ship): bool => $ship['speed'] > 0);

        $slots = [FleetFunctions::GetCurrentFleets($USER['id']), FleetFunctions::GetMaxFleetSlots($USER)];
        $expeditions = $this->expeditions();

        // the target of a link (galaxy, reports, pirates …)
        $mission = HTTP::_GP('target_mission', 0);
        $mission = $mission === 2 ? 1 : $mission;
        $at = isset($_REQUEST['planet'])
            ? [HTTP::_GP('galaxy', $here[0]), HTTP::_GP('system', $here[1]), HTTP::_GP('planet', 0), HTTP::_GP('planettype', 1)]
            : [$here[0], $here[1], 0, 1];
        if ($at[3] === 2)
        {
            [$at[3], $mission] = [1, 8];
        }

        $goals = $this->goals();
        $sent = $_SESSION['fleet_sent'] ?? [];
        unset($_SESSION['fleet_sent']);

        $this->tpl_obj->loadscript('fleet.js');
        $this->assign([
            'fl_slots'       => $slots,
            'fl_expeditions' => $expeditions,
            'fl_full'        => $slots[0] >= $slots[1],
            'fl_ships'       => $ships,
            'fl_can_fly'     => $can_fly !== [],
            'fl_goals'       => array_filter($goals, static fn (array $goal): bool => $goal['lock'] === ''),
            'fl_places'      => $this->places($goals),
            'fl_planets'     => array_map(static fn (array $p): array => ['id' => (int) $p['id'], 'name' => $p['name'], 'image' => (int) $p['planet_type'] === 3 ? './styles/theme/nextgen/planeten/s/mond.webp' : '.'.AppWidgets::globe($p), 'moon' => (int) $p['planet_type'] === 3,
                'at' => [(int) $p['galaxy'], (int) $p['system'], (int) $p['planet'], (int) $p['planet_type']], 'here' => (int) $p['id'] === (int) $PLANET['id']], array_values($USER['PLANETS'])),
            'fl_sent'        => $sent,
            'fl_res'         => [['metal', 901], ['crystal', 902], ['deuterium', 903]],
            'fl_type_select' => [1 => $LNG['type_planet_1'], 3 => $LNG['type_planet_3']],
            'fl_acs'         => $this->group(HTTP::_GP('acs', 0)),
            'fl_split'       => max(1, min($expeditions[1] - $expeditions[0], $slots[1] - $slots[0])),
            'fl_bonus'       => [
                [$LNG['fl_combat'], 'bi-shield-shaded', [
                    [$LNG['fl_bonus_attack'], $USER[$RESOURCE[109]] * 10 + $USER['factor']['Attack'] * 100],
                    [$LNG['fl_bonus_defensive'], $USER[$RESOURCE[111]] * 10 + $USER['factor']['Defensive'] * 100],
                    [$LNG['fl_bonus_shield'], $USER[$RESOURCE[110]] * 10 + $USER['factor']['Shield'] * 100],
                ]],
                [$LNG['fl_engines'], 'bi-fire', [
                    [$LNG['tech'][115], $USER[$RESOURCE[115]] * 10],
                    [$LNG['tech'][117], $USER[$RESOURCE[117]] * 20],
                    [$LNG['tech'][118], $USER[$RESOURCE[118]] * 30],
                ]],
            ],
            'fl_data'        => [
                'from'     => $here,
                'at'       => $at,
                'mission'  => isset($goals[$mission]) ? $mission : 0,
                'group'    => HTTP::_GP('fleet_group', 0),
                'ships'    => (object) $can_fly,
                'speed'    => FleetFunctions::GetGameSpeedFactor(),
                'factor'   => max(0, 1 + $USER['factor']['FlyTime']),
                'shortest' => MIN_FLEET_TIME,
                'probes'   => max(1, (int) $USER['spio_anz']),
                'needs'    => (object) FleetOrder::NEEDS,
                'stay'     => (object) $this->stays(),
                'text'     => [
                    'pick' => $LNG['fg_pick'], 'own' => $LNG['fg_yours'], 'save' => $LNG['fg_save'], 'name' => $LNG['fl_shortcut_name'], 'back' => $LNG['al_back'],
                ],
            ],
        ]);

        $this->display('page.fleetTable.default.tpl');
    }

    /** what is at these coordinates, and which missions make sense there */
    public function look(): void
    {
        global $LNG;
        $at = [HTTP::_GP('galaxy', 0), HTTP::_GP('system', 0), HTTP::_GP('planet', 0), HTTP::_GP('type', 1)];
        $found = FleetOrder::fitting($at, array_column($this->goals(), 'lock', 'id'));
        ['goals' => $fit, 'no' => $no] = $found;
        unset($found['no']);
        $want = HTTP::_GP('want', 0);
        $found['why'] = match (true) {
            in_array($want, $fit, true)                  => '',
            isset($no[$want])                            => $no[$want],
            $found['player'] !== '' && !$found['own']    => $no[1] ?? '',
            $fit !== []                                  => '',
            default                                      => $no[$found['own'] ? 4 : 7] ?? (reset($no) ?: $LNG['fl_invalid_target']),
        };
        $this->sendJSON($found);
    }

    /** looks at the whole order while the player is still choosing */
    public function check(): void
    {
        global $PLANET;
        // what was produced since the last page view; nothing is saved here
        $made = max(0, $PLANET['deuterium_perhour']) * (TIMESTAMP - $PLANET['last_update']) / 3600;
        $PLANET['deuterium'] = max($PLANET['deuterium'], min($PLANET['deuterium'] + $made, $PLANET['deuterium_max']));
        $order = FleetOrder::fromRequest();
        $why = '';
        try
        {
            $order->check();
        }
        catch (FleetOrderError $e)
        {
            $why = $e->getMessage();
        }
        $this->sendJSON(['why' => $why] + $order->place());
    }

    public function send(): void
    {
        // calls from a script do not bring the planet up to date by themselves; sendJSON() saves it with what the ships took along
        if (!isset($this->eco_obj))
        {
            $this->eco_obj = new ResourceUpdate();
            $this->eco_obj->CalcResource();
        }
        try
        {
            $_SESSION['fleet_sent'] = FleetOrder::fromRequest()->send();
        }
        catch (FleetOrderError $e)
        {
            $this->sendJSON(['why' => $e->getMessage()]);
        }
        $this->sendJSON(['why' => '']);
    }

    public function recall(): void
    {
        global $USER;
        if (!inVacationMode($USER))
        {
            FleetFunctions::SendFleetBack($USER, HTTP::_GP('fleetID', 0));
        }
        $this->redirectTo('game.php?page=fleetTable');
    }

    /** the group of an own attack under way: made on the first visit; name and invitations */
    public function acs(): void
    {
        global $USER, $LNG;

        $db = Database::get();
        $fleet_id = HTTP::_GP('fleetID', 0);
        $back = 'game.php?page=fleetTable&acs='.$fleet_id;
        $fleet = $db->selectSingle('SELECT fleet_id, fleet_start_time, fleet_end_id, fleet_group FROM %%FLEETS%%
            WHERE fleet_id = :id AND fleet_owner = :me AND fleet_mission IN (1, 2) AND fleet_mess = 0 AND fleet_start_time > :now;', [':id' => $fleet_id, ':me' => $USER['id'], ':now' => TIMESTAMP]);
        if (!$fleet || !isModuleAvailable(MODULE_MISSION_ACS))
        {
            $this->redirectTo('game.php?page=fleetTable');
        }

        $group = (int) $fleet['fleet_group'];
        if ($group === 0)
        {
            $db->insert('INSERT INTO %%ACS%% SET name = :name, arrive_time = :time, target = :target;', [
                ':name' => 'AG'.random_int(100000, 999999999), ':time' => $fleet['fleet_start_time'], ':target' => $fleet['fleet_end_id'],
            ]);
            $group = (int) $db->lastInsertId();
            $db->insert('INSERT INTO %%USERS_ACS%% SET acs_id = :acs, user_id = :me;', [':acs' => $group, ':me' => $USER['id']]);
            $db->update('UPDATE %%FLEETS%% SET fleet_group = :acs WHERE fleet_id = :id;', [':acs' => $group, ':id' => $fleet_id]);
        }
        elseif ($this->group($fleet_id) === [])
        {
            $this->redirectTo('game.php?page=fleetTable');
        }

        $name = trim(HTTP::_GP('acsName', '', UTF8_SUPPORT));
        if ($name !== '')
        {
            if (!PlayerUtil::isNameValid($name))
            {
                $this->printMessage($LNG['fl_acs_newname_alphanum'], [['label' => $LNG['sys_back'], 'url' => $back]]);
            }
            $db->update('UPDATE %%ACS%% SET name = :name WHERE id = :id;', [':name' => $name, ':id' => $group]);
        }

        $guest = trim(HTTP::_GP('username', '', UTF8_SUPPORT));
        if ($guest !== '')
        {
            $user = (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE universe = :u AND username = :name;', [':u' => Universe::current(), ':name' => $guest], 'id');
            $there = $user > 0 && $db->selectSingle('SELECT user_id FROM %%USERS_ACS%% WHERE acs_id = :acs AND user_id = :id;', [':acs' => $group, ':id' => $user]);
            if ($user === 0 || $there)
            {
                $this->printMessage($LNG['fl_player'].htmlspecialchars($guest).$LNG[$there ? 'fl_already_invited' : 'fl_dont_exist'], [['label' => $LNG['sys_back'], 'url' => $back]]);
            }
            $db->insert('INSERT INTO %%USERS_ACS%% SET acs_id = :acs, user_id = :id;', [':acs' => $group, ':id' => $user]);
            $theirs = getLanguage(null, $user);
            PlayerUtil::sendMessage($user, $USER['id'], $USER['username'], 1, $theirs['fl_acs_invitation_title'], $theirs['fl_player'].$USER['username'].$theirs['fl_acs_invitation_message'], TIMESTAMP);
        }
        $this->redirectTo($back);
    }

    public function addShortCut(): void
    {
        global $USER, $LNG;

        $config = Config::get();
        $name = trim(HTTP::_GP('name', '', true));
        [$g, $s, $p, $type] = [HTTP::_GP('galaxy', 0), HTTP::_GP('system', 0), HTTP::_GP('planet', 0), HTTP::_GP('type', 0)];
        $db = Database::get();
        $mine = static fn (string $more, array $params = []): int => (int) $db->selectSingle('SELECT COUNT(*) AS n FROM %%SHORTCUTS%% WHERE owner_id = :me'.$more.';', [':me' => $USER['id']] + $params, 'n');
        $place = [':g' => $g, ':s' => $s, ':p' => $p, ':t' => $type];

        $why = match (true) {
            !isModuleAvailable(MODULE_SHORTCUTS)    => $LNG['sys_module_inactive'],
            $name === ''                            => $LNG['fl_shortcut_name_err_1'],
            mb_strlen($name) > 32                   => $LNG['fl_shortcut_name_err_2'],
            $g < 1 || $g > $config->max_galaxy      => sprintf($LNG['fl_shortcut_galaxy_err'], $config->max_galaxy),
            $s < 1 || $s > $config->max_system      => sprintf($LNG['fl_shortcut_system_err'], $config->max_system),
            $p < 1 || $p > $config->max_planets     => sprintf($LNG['fl_shortcut_planet_err'], $config->max_planets),
            !in_array($type, [1, 2, 3], true)       => $LNG['fl_shortcut_type_err'],
            $mine('') >= $config->user_max_shortcuts => sprintf($LNG['fl_shortcut_exceed_max'], $config->user_max_shortcuts),
            $mine(' AND galaxy = :g AND `system` = :s AND planet = :p AND type = :t', $place) > 0 => $LNG['fl_shortcut_exist_err'],
            default                                 => '',
        };
        if ($why !== '')
        {
            $this->sendJSON(['why' => $why]);
        }
        $db->insert('INSERT INTO %%SHORTCUTS%% SET owner_id = :me, name = :name, galaxy = :g, `system` = :s, planet = :p, type = :t;', [':me' => $USER['id'], ':name' => $name] + $place);
        $this->sendJSON(['why' => '', 'id' => (int) $db->lastInsertId(), 'name' => $name, 'msg' => $LNG['fl_shortcut_saved']]);
    }

    public function deleteShortCut(): void
    {
        global $USER, $LNG;
        Database::get()->delete('DELETE FROM %%SHORTCUTS%% WHERE shortcut_id = :id AND owner_id = :me;', [':id' => HTTP::_GP('id', 0), ':me' => $USER['id']]);
        $this->sendJSON(['why' => '', 'msg' => $LNG['fl_shortcut_del_suc']]);
    }

    /** expeditions under way, and how many there can be */
    private function expeditions(): array
    {
        global $USER;

        return [FleetFunctions::GetCurrentFleets($USER['id'], 15, true), FleetFunctions::getExpeditionLimit($USER)];
    }

    /** the missions: id => icon, name and, if it cannot be chosen now wherever it goes, why */
    private function goals(): array
    {
        global $USER, $PLANET, $RESOURCE, $LNG;

        $modules = [15 => MODULE_MISSION_EXPEDITION, 1 => MODULE_MISSION_ATTACK, 6 => MODULE_MISSION_SPY, 3 => MODULE_MISSION_TRANSPORT, 4 => MODULE_MISSION_STATION, 8 => MODULE_MISSION_RECYCLE,
            7 => MODULE_MISSION_COLONY, 5 => MODULE_MISSION_HOLD, 9 => MODULE_MISSION_DESTROY, 11 => MODULE_MISSION_DARKMATTER, 17 => MODULE_MISSION_TRANSFER, 16 => MODULE_MISSION_TRADE];
        $expeditions = $this->expeditions();
        $out = [];
        foreach (FleetOrder::GOALS as $id => $icon)
        {
            if (!isModuleAvailable($modules[$id]))
            {
                continue;
            }
            $need = FleetOrder::NEEDS[$id] ?? [];
            $out[$id] = ['id' => $id, 'icon' => $icon, 'name' => $LNG['type_mission_'.$id], 'hint' => $LNG['fg_h_'.$id], 'lock' => match (true) {
                $id === 15 && (int) $USER[$RESOURCE[124]] === 0 => sprintf($LNG['fl_need_research'], $LNG['tech'][124]),
                $id === 15 && $expeditions[0] >= $expeditions[1] => $LNG['fl_no_expedition_slot'],
                $need !== [] && array_filter($need, static fn (int $ship): bool => $PLANET[$RESOURCE[$ship]] >= 1) === [] => sprintf($LNG['fg_need'], $LNG['tech'][$need[0]]),
                default => '',
            }];
        }

        return $out;
    }

    /** hours a fleet may stay, for each mission that asks for it: mission => [value => hours] */
    private function stays(): array
    {
        global $USER, $PLANET;
        $max = (int) Config::get()->max_planets;
        $ask = static fn (int $planet): array => FleetFunctions::GetFleetMissions($USER, ['galaxy' => 1, 'system' => 1, 'planet' => $planet, 'planettype' => 1, 'IsAKS' => 0, 'Ship' => [202 => 1]],
            ['id_owner' => 0, 'debris_metal' => 0, 'debris_crystal' => 0])['StayBlock'];

        return [15 => $ask($max + 1), 16 => $ask($max + 2), 5 => [1 => 1, 2 => 2, 4 => 4, 8 => 8, 12 => 12, 16 => 16, 32 => 32]];
    }

    /** places worth offering: [text, icon, [galaxy, system, planet, type], the mission it is meant for or 0, id of a saved place, id of a group] */
    private function places(array $goals): array
    {
        global $USER, $PLANET, $LNG;

        $db = Database::get();
        $out = [];
        $add = static function (string $text, string $icon, array $at, int $want = 0, int $saved = 0, int $group = 0) use (&$out): void {
            $out[] = ['text' => $text, 'icon' => $icon, 'at' => array_map(intval(...), $at), 'want' => $want, 'saved' => $saved, 'group' => $group];
        };

        $can = static fn (int $id): bool => ($goals[$id]['lock'] ?? 'off') === '';
        $deep = (int) Config::get()->max_planets + 1;
        foreach ([15 => $deep, 16 => $deep + 1] as $id => $position)
        {
            isset($goals[$id]) && $add($goals[$id]['name'], $goals[$id]['icon'], [$PLANET['galaxy'], $PLANET['system'], $position, 1], $id);
        }

        $systems = [];
        foreach ($USER['PLANETS'] as $planet)
        {
            $systems[$planet['galaxy'].':'.$planet['system']] = [(int) $planet['galaxy'], (int) $planet['system']];
        }

        $groups = $db->select('SELECT acs.id, acs.name, p.galaxy, p.system, p.planet, p.planet_type FROM %%USERS_ACS%% JOIN %%ACS%% acs ON acs_id = acs.id JOIN %%PLANETS%% p ON p.id = acs.target
            WHERE user_id = :me AND acs.arrive_time > :now AND :max > (SELECT COUNT(*) FROM %%FLEETS%% WHERE fleet_group = acs_id);', [':me' => $USER['id'], ':now' => TIMESTAMP, ':max' => Config::get()->max_fleets_per_acs]);
        foreach (isModuleAvailable(MODULE_MISSION_ACS) ? $groups : [] as $row)
        {
            $add($row['name'], 'bi-people', [$row['galaxy'], $row['system'], $row['planet'], $row['planet_type']], 1, 0, (int) $row['id']);
        }
        foreach (CommandCenter::spied((int) $USER['id'], 4) as [$name, $at])
        {
            $add($name, $at[3] === 3 ? 'bi-moon' : 'bi-eye', $at);
        }

        // debris in the systems the player lives in
        $where = implode(' OR ', array_map(static fn (array $s): string => '(galaxy = '.$s[0].' AND `system` = '.$s[1].')', $systems));
        foreach (!$can(8) ? [] : $db->select('SELECT galaxy, `system`, planet, debris_metal + debris_crystal AS sum FROM %%PLANETS%%
            WHERE universe = :u AND planet_type = 1 AND debris_metal + debris_crystal > 0 AND ('.$where.') ORDER BY sum DESC LIMIT 3;', [':u' => Universe::current()]) as $row)
        {
            $add(shortly_number($row['sum']), 'bi-recycle', [$row['galaxy'], $row['system'], $row['planet'], 1], 8);
        }

        // free places for a colony in this system
        $taken = !$can(7) ? [] : array_column($db->select('SELECT planet FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND `system` = :s;', [':u' => Universe::current(), ':g' => $PLANET['galaxy'], ':s' => $PLANET['system']]), 'planet');
        $free = !$can(7) ? [] : array_filter(array_diff(range(1, $deep - 1), $taken), static fn (int $position): bool => PlayerUtil::allowPlanetPosition($position, $USER));
        foreach (array_slice($free, 0, 1) as $position)
        {
            $add($LNG['fg_free'], 'bi-geo-alt', [$PLANET['galaxy'], $PLANET['system'], $position, 1], 7);
        }

        foreach (CommandCenter::favourites((int) $USER['id']) as ['id' => $id, 'name' => $name, 'at' => [$g, $s, $p, $type]])
        {
            $add($name, 'bi-star-fill', [$g, $s, $p, $type === 3 ? 3 : 1], $type === 2 ? 8 : 0, $id);
        }

        return $out;
    }

    /** the group of an own fleet for its panel: id of the fleet, name, players */
    private function group(int $fleet_id): array
    {
        global $USER;
        if ($fleet_id < 1)
        {
            return [];
        }
        $db = Database::get();
        $group = $db->selectSingle('SELECT acs.id, acs.name FROM %%FLEETS%% f JOIN %%ACS%% acs ON acs.id = f.fleet_group
            WHERE f.fleet_id = :id AND f.fleet_owner = :me;', [':id' => $fleet_id, ':me' => $USER['id']]);

        return $group ? ['fleet' => $fleet_id, 'name' => $group['name'], 'players' => array_column(
            $db->select('SELECT username FROM %%USERS_ACS%% JOIN %%USERS%% u ON u.id = user_id WHERE acs_id = :acs;', [':acs' => $group['id']]), 'username')] : [];
    }
}
