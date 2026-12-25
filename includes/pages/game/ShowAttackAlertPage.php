<?php

/**
 *  ultimateXnova
 *
 * Status of the shield in the top bar: hostile fleets on the way (attack, spying), friendly
 * fleets arriving, and the player's own fleets in flight. Polled by scripts/game/attackAlert.js.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowAttackAlertPage extends AbstractGamePage
{
    public static int $require_module = MODULE_ATTACK_ALERT;

    private const HOSTILE = [1, 2, 6, 9, 10];

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER, $LNG;

        $db = Database::get();
        $rows = $db->select('SELECT f.fleet_mission, f.fleet_amount, f.fleet_start_time, f.fleet_end_galaxy, f.fleet_end_system,
                f.fleet_end_planet, f.fleet_end_type, p.name AS target_name, u.username
            FROM %%FLEETS%% f
            LEFT JOIN %%PLANETS%% p ON p.id = f.fleet_end_id
            LEFT JOIN %%USERS%% u ON u.id = f.fleet_owner
            WHERE f.fleet_owner <> :me AND f.fleet_target_owner = :me2 AND f.fleet_mess = 0
              AND f.fleet_universe = :uni AND f.hasCanceled = 0 AND f.fleet_start_time > :now'.Modules::fleetFilter('f.fleet_id').'
            ORDER BY f.fleet_start_time ASC LIMIT 12;', [
            ':me'  => $USER['id'],
            ':me2' => $USER['id'],
            ':uni' => Universe::current(),
            ':now' => TIMESTAMP,
        ]);

        $attack = $spy = 0;
        $incoming = [];
        foreach ($rows as $row)
        {
            $mission = (int) $row['fleet_mission'];
            $hostile = in_array($mission, self::HOSTILE, true);
            if ($mission === 6)
            {
                $spy++;
            }
            elseif ($hostile)
            {
                $attack++;
            }
            $incoming[] = [
                'mission' => $LNG['type_mission_'.$mission] ?? (string) $mission,
                'kind'    => $mission === 6 ? 'spy' : ($hostile ? 'attack' : 'friendly'),
                'in'      => (int) $row['fleet_start_time'] - TIMESTAMP,
                'coords'  => '['.$row['fleet_end_galaxy'].':'.$row['fleet_end_system'].':'.$row['fleet_end_planet'].']',
                'target'  => (string) ($row['target_name'] ?? ''),
                'moon'    => (int) $row['fleet_end_type'] === 3,
                'from'    => (string) ($row['username'] ?? ''),
                'ships'   => (int) $row['fleet_amount'],
            ];
        }

        $own = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_owner = :me AND fleet_universe = :uni;', [
            ':me'  => $USER['id'],
            ':uni' => Universe::current(),
        ], 'c');

        $this->sendJSON([
            'state'    => $attack > 0 ? 'attack' : ($spy > 0 ? 'spy' : 'calm'),
            'attack'   => $attack,
            'spy'      => $spy,
            'incoming' => $incoming,
            'own'      => $own,
            'news'     => (int) ($USER['reports_unread'] ?? 0),
        ]);
    }
}
