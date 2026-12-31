<?php

/**
 *  ultimateXnova
 *
 * Puts players, planets and fleets into the empty game of a test and lets time pass.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class World
{
    /** A new player at this position, made by the game itself. Returns the id of the player and of the planet */
    public static function player(string $name, int $galaxy, int $system, int $planet, string $password = 'Good-Password-1'): array
    {
        [$user, $home] = PlayerUtil::createPlayer(1, $name, PlayerUtil::cryptPassword($password), strtolower($name).'@example.com', 'en', $galaxy, $system, $planet);

        return [(int) $user, (int) $home];
    }

    /** Nothing is produced without a mine, so that every amount in a test is exact */
    public static function noBasicIncome(): void
    {
        $config = Config::get(1);
        $config->metal_basic_income = $config->crystal_basic_income = $config->deuterium_basic_income = 0;
        $config->save();
    }

    /** Changes a row, e.g. World::set('PLANETS', $id, ['metal' => 500]) */
    public static function set(string $table, int $id, array $values): void
    {
        $sql = $data = [];
        foreach (array_values(array_map(null, array_keys($values), $values)) as $i => [$column, $value])
        {
            $sql[] = '`'.$column.'` = :v'.$i.'v'; // no name may be the beginning of another one
            $data[':v'.$i.'v'] = $value;
        }
        Database::get()->update('UPDATE %%'.$table.'%% SET '.implode(', ', $sql).' WHERE id = :row;', $data + [':row' => $id]);
    }

    public static function planet(int $id): array
    {
        return Database::get()->selectSingle('SELECT * FROM %%PLANETS%% WHERE id = :id;', [':id' => $id]) ?: [];
    }

    public static function user(int $id): array
    {
        $user = Database::get()->selectSingle('SELECT * FROM %%USERS%% WHERE id = :id;', [':id' => $id]) ?: [];

        return $user === [] ? [] : $user + ['factor' => getFactors($user), 'PLANETS' => getPlanets($user)];
    }

    /** The player looks at the planet: production and queues are brought up to now, as on every page view */
    public static function visit(int $user_id, int $planet_id): array
    {
        $GLOBALS['USER'] = self::user($user_id);
        $GLOBALS['PLANET'] = self::planet($planet_id);
        (new ResourceUpdate())->CalcResource($GLOBALS['USER'], $GLOBALS['PLANET'], true);
        $GLOBALS['USER'] = self::user($user_id);
        $GLOBALS['PLANET'] = self::planet($planet_id);

        return $GLOBALS['PLANET'];
    }

    /** Sends ships the way the fleet page does. Returns the id of the fleet and how long one way takes */
    public static function send(int $user_id, int $from, int $to, int $mission, array $ships, array $cargo = [], array $target = []): array
    {
        $user = $GLOBALS['USER'] = self::user($user_id);
        $a = self::planet($from);
        $b = $target ?: self::planet($to);
        $distance = FleetFunctions::GetTargetDistance([$a['galaxy'], $a['system'], $a['planet']], [$b['galaxy'], $b['system'], $b['planet']]);
        $time = FleetFunctions::GetMissionDuration(10, FleetFunctions::GetFleetMaxSpeed($ships, $user), $distance, FleetFunctions::GetGameSpeedFactor(), $user);
        $cargo += [901 => 0, 902 => 0, 903 => 0];
        self::set('PLANETS', $from, ['metal' => $a['metal'] - $cargo[901], 'crystal' => $a['crystal'] - $cargo[902], 'deuterium' => $a['deuterium'] - $cargo[903]]);
        FleetFunctions::sendFleet($ships, $mission, $user_id, $from, $a['galaxy'], $a['system'], $a['planet'], $a['planet_type'],
            (int) ($b['id_owner'] ?? 0), $to, $b['galaxy'], $b['system'], $b['planet'], $b['planet_type'] ?? 1, $cargo, TIMESTAMP + $time, TIMESTAMP + $time, TIMESTAMP + 2 * $time);

        return [(int) Database::get()->selectSingle('SELECT MAX(fleet_id) AS id FROM %%FLEETS%%;', [], 'id'), $time];
    }

    public static function fleet(int $id): array
    {
        return Database::get()->selectSingle('SELECT * FROM %%FLEETS%% WHERE fleet_id = :id;', [':id' => $id]) ?: [];
    }

    /** Lets time pass: the clock of the game stands still during a test, so everything that has a time moves back */
    public static function wait(int $seconds): void
    {
        $db = Database::get();
        $s = [':s' => $seconds];
        $db->update('UPDATE %%FLEETS%% SET start_time = start_time - :s, fleet_start_time = fleet_start_time - :s, fleet_end_time = fleet_end_time - :s, fleet_end_stay = fleet_end_stay - :s;', $s);
        $db->update('UPDATE %%FLEETS_EVENT%% SET `time` = `time` - :s;', $s);
        $db->update('UPDATE %%PLANETS%% SET last_update = last_update - :s, b_building = IF(b_building > 0, b_building - :s, 0);', $s);
        $db->update('UPDATE %%USERS%% SET b_tech = IF(b_tech > 0, b_tech - :s, 0), onlinetime = onlinetime - :s;', $s);
        foreach ([['PLANETS', 'b_building_id'], ['USERS', 'b_tech_queue']] as [$table, $column])
        {
            foreach ($db->select('SELECT id, '.$column.' AS queue FROM %%'.$table.'%% WHERE '.$column." <> '';") as $row)
            {
                $queue = unserialize($row['queue'], ['allowed_classes' => false]);
                foreach ($queue as &$work)
                {
                    $work[3] -= $seconds; // [element, level, duration, end, ...]
                }
                unset($work);
                self::set($table, (int) $row['id'], [$column => serialize($queue)]);
            }
        }
        self::arrivals();
    }

    /** Fleets that have arrived do their work */
    public static function arrivals(): void
    {
        require_once 'includes/classes/FlyingFleetHandler.php';
        $token = getRandomString();
        $db = Database::get();
        $db->update('UPDATE %%FLEETS_EVENT%% SET `lock` = :token WHERE `lock` IS NULL AND `time` <= :time;', [':time' => TIMESTAMP, ':token' => $token]);
        $handler = new FlyingFleetHandler();
        $handler->setToken($token);
        $handler->run();
        $db->update('UPDATE %%FLEETS_EVENT%% SET `lock` = NULL WHERE `lock` = :token;', [':token' => $token]);
    }

    public static function count(string $table, string $where = '1', array $values = []): int
    {
        return (int) Database::get()->selectSingle('SELECT COUNT(*) AS n FROM %%'.$table.'%% WHERE '.$where.';', $values, 'n');
    }
}
