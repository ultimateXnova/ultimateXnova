<?php

/**
 *  ultimateXnova
 *
 * What the home screen widgets of the iPhone and Android app show: construction, research, shipyard, fleets, attacks, resources.
 * The widgets have no session. Each device gets a key of its own that only reads this (page=widget hands it out,
 * widget.php answers to it) and that ends with signing out, a new password or the end of the account.
 *
 * @package ultimateXnova
 */

require_once 'includes/classes/ServerStore.php';

class AppWidgets
{
    private const DEVICES = 10;
    private const COOKIE = 'app_widgets'; // Android: which key belongs to this browser, as a hash
    private const UNUSED = 90 * 86400; // a key nobody asked with for this long ends
    private const ROWS = 8;
    private const HOSTILE = [1, 2, 9, 10];

    private static function table(): string
    {
        static $ready = false;
        $name = '`'.DB_PREFIX.'app_widgets`';
        if (!$ready)
        {
            Database::get()->query('CREATE TABLE IF NOT EXISTS '.$name.' (
                key_hash CHAR(64) NOT NULL,
                user_id INT UNSIGNED NOT NULL,
                used INT UNSIGNED NOT NULL DEFAULT 0,
                PRIMARY KEY (key_hash), KEY user_id (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;');
            $ready = true;
        }

        return $name;
    }

    /** The key for this player on this device; the one the device has stays if it is still good */
    public static function issue(int $user_id, string $old): string
    {
        $db = Database::get();
        if ((int) ($db->selectSingle('SELECT user_id FROM '.self::table().' WHERE key_hash = :h;', [':h' => hash('sha256', $old)], 'user_id') ?? 0) === $user_id)
        {
            return $old;
        }
        self::end($old);
        $db->delete('DELETE FROM '.self::table().' WHERE used < :t;', [':t' => TIMESTAMP - self::UNUSED]);
        foreach (array_slice($db->select('SELECT key_hash FROM '.self::table().' WHERE user_id = :u ORDER BY used DESC;', [':u' => $user_id]), self::DEVICES - 1) as $row)
        {
            $db->delete('DELETE FROM '.self::table().' WHERE key_hash = :h;', [':h' => $row['key_hash']]);
        }
        $key = bin2hex(random_bytes(24));
        $db->insert('INSERT INTO '.self::table().' SET key_hash = :h, user_id = :u, used = :t;', [':h' => hash('sha256', $key), ':u' => $user_id, ':t' => TIMESTAMP]);

        return $key;
    }

    /** Android: the player has allowed the app to read along, see keep.js. The browser only keeps the hash. */
    public static function link(int $user_id): string
    {
        self::endHere();
        $key = self::issue($user_id, '');
        self::cookie(hash('sha256', $key), TIMESTAMP + 400 * 86400);

        return $key;
    }

    /** Android: signing out in this browser */
    public static function endHere(): void
    {
        $hash = $_COOKIE[self::COOKIE] ?? '';
        if (is_string($hash) && preg_match('/^[a-f0-9]{64}$/', $hash))
        {
            Database::get()->delete('DELETE FROM '.self::table().' WHERE key_hash = :h;', [':h' => $hash]);
            self::cookie('', 1);
        }
    }

    private static function cookie(string $value, int $until): void
    {
        setcookie(self::COOKIE, $value, ['expires' => $until, 'path' => HTTP_BASE, 'secure' => HTTPS, 'httponly' => true, 'samesite' => 'Lax']);
    }

    /** Signing out on this device */
    public static function end(string $key): void
    {
        Database::get()->delete('DELETE FROM '.self::table().' WHERE key_hash = :h;', [':h' => hash('sha256', $key)]);
    }

    /** All devices of these players */
    public static function forget(int ...$user_ids): void
    {
        Database::get()->delete('DELETE FROM '.self::table().' WHERE user_id IN ('.implode(',', $user_ids ?: [0]).');');
    }

    /** The player a key belongs to, or null */
    public static function player(string $key): ?array
    {
        if (!preg_match('/^[a-f0-9]{48}$/', $key))
        {
            return null;
        }
        $db = Database::get();
        $hash = hash('sha256', $key);
        $row = $db->selectSingle('SELECT u.*, w.used AS widget_used FROM '.self::table().' w INNER JOIN %%USERS%% u ON u.id = w.user_id WHERE w.key_hash = :h;', [':h' => $hash]);
        if (empty($row) || (int) $row['bana'] === 1)
        {
            return null;
        }
        if ((int) $row['widget_used'] < TIMESTAMP - 3600)
        {
            $db->update('UPDATE '.self::table().' SET used = :t WHERE key_hash = :h;', [':t' => TIMESTAMP, ':h' => $hash]);
        }

        return $row;
    }

    /** Everything the widgets show. Nothing is written: a glance at the home screen is no visit. */
    public static function data(array $user): array
    {
        $planets = Database::get()->select('SELECT * FROM %%PLANETS%% WHERE id_owner = :u AND destroyed = 0;', [':u' => (int) $user['id']]);
        $planets = array_column($planets, null, 'id');
        $user['factor'] = getFactors($user);
        $home = $planets[(int) $user['id_planet']] ?? null;
        $fleets = self::fleets((int) $user['id']);

        return [
            'player'    => (string) $user['username'],
            'color'     => ThemeColor::resolve((int) $user['universe'], $user),
            'planet'    => $home === null ? null : ['name' => (string) $home['name'], 'place' => self::place($home['galaxy'], $home['system'], $home['planet']),
                'image' => self::globe($home)],
            'resources' => $home === null ? [] : self::resources($user, $home),
            'work'      => array_slice(self::work($user, $planets), 0, self::ROWS),
            'fleets'    => array_slice($fleets, 0, self::ROWS),
            'moving'    => count($fleets),
            'attacks'   => array_values(array_filter($fleets, static fn (array $f): bool => $f['attack'])),
        ];
    }

    private static function place($galaxy, $system, $planet): string
    {
        return $galaxy.':'.$system.':'.$planet;
    }

    /** The planet as a globe, with the texture and the ring it has in the game (planetLook in system3d.js) */
    public static function globe(array $planet): string
    {
        preg_match('/^([a-z]+)planet(\d+)$/', (string) $planet['image'], $m);
        $kind = in_array($m[1] ?? '', ['dschjungel', 'eis', 'gas', 'normaltemp', 'trocken', 'wasser', 'wuesten'], true) ? $m[1] : 'normaltemp';
        $looks = in_array($kind, ['dschjungel', 'normaltemp'], true) ? [1, 3, 4, 5] : [1, 2, 3, 4, 5];
        $ring = ($planet['galaxy'] * 31 + $planet['system'] * 17 + $planet['planet'] * 7) % 4 === 1;

        return self::path('styles/theme/nextgen/planeten/globe/'.$kind.$looks[(int) ($m[2] ?? 1) % count($looks)].($ring ? 'r' : '').'.webp');
    }

    private static function path(string $file): string
    {
        return is_file(ROOT_PATH.strtok($file, '?')) ? '/'.$file : '';
    }

    private static function picture(array $user, int $element): string
    {
        template::$imageUser = $user;
        $image = template::elementImage($element);
        template::$imageUser = null;

        return self::path(str_starts_with($image, '../../../') ? substr($image, 9) : 'styles/theme/nextgen/'.$image);
    }

    /** Stock of the main planet now and what comes in, so the widget can count on (see PlanetRessUpdate::ExecCalc) */
    private static function resources(array $user, array $planet): array
    {
        global $LNG;
        $config = Config::get((int) $user['universe']);
        $rest = (int) $user['vacation_mode'] === 1;
        $out = [];
        foreach (['metal' => 901, 'crystal' => 902, 'deuterium' => 903] as $key => $id)
        {
            $hour = $rest ? 0.0 : $config->{$key.'_basic_income'} * $config->resource_multiplier + (float) $planet[$key.'_perhour'];
            $full = $planet[$key.'_max'] * $config->max_overflow;
            $have = (float) $planet[$key];
            if ($hour < 0 || $have <= $full)
            {
                $have = min($have + $hour * (TIMESTAMP - (int) $planet['last_update']) / 3600, max($full, $have));
            }
            $out[] = ['key' => $key, 'name' => (string) $LNG['tech'][$id], 'have' => (int) max(0, $have), 'hour' => (int) $hour, 'full' => (int) $full];
        }

        return $out;
    }

    /** What is being built, researched or produced right now, the next to finish first */
    private static function work(array $user, array $planets): array
    {
        global $LNG;
        $out = [];
        $list = static fn ($text): array => is_array($q = @unserialize((string) $text, ['allowed_classes' => false])) ? $q : [];
        $add = static function (string $kind, int $element, string $text, int $start, int $end, ?array $planet) use (&$out, $user, $LNG): void
        {
            $out[] = ['kind' => $kind, 'name' => (string) ($LNG['tech'][$element] ?? ''), 'text' => $text, 'start' => $start, 'end' => $end,
                'place' => $planet === null ? '' : (string) $planet['name'], 'image' => self::picture($user, $element)];
        };
        foreach ($planets as $planet)
        {
            foreach ($list($planet['b_building_id']) as $item)
            {
                if ((int) $item[3] > TIMESTAMP)
                {
                    $add(($item[4] ?? '') === 'destroy' ? 'remove' : 'build', (int) $item[0], (string) (int) $item[1], (int) ($item[3] - $item[2]), (int) $item[3], $planet);
                    break;
                }
            }
            $queue = (int) $user['vacation_mode'] === 1 ? [] : $list($planet['b_shipyard_id']);
            $end = $start = (int) $planet['last_update'] - (int) $planet['b_shipyard'];
            foreach ($queue as $item)
            {
                $end += (int) $item[1] * BuildFunctions::getBuildingTime($user, $planet, (int) $item[0]);
            }
            if ($end > TIMESTAMP)
            {
                $add('shipyard', (int) $queue[0][0], pretty_number($queue[0][1]).' ×', $start, (int) $end, $planet);
            }
        }
        foreach ($list($user['b_tech_queue']) as $item)
        {
            if ((int) $item[3] > TIMESTAMP)
            {
                $add('research', (int) $item[0], (string) (int) $item[1], (int) ($item[3] - $item[2]), (int) $item[3], $planets[(int) ($item[4] ?? 0)] ?? null);
                break;
            }
        }
        usort($out, static fn (array $a, array $b): int => $a['end'] <=> $b['end']);

        return $out;
    }

    /** Fleets under way as the player sees them in the game, the next to arrive first */
    private static function fleets(int $user_id): array
    {
        global $LNG;
        $rows = Database::get()->select('SELECT f.* FROM %%FLEETS%% f WHERE (f.fleet_owner = :u OR (f.fleet_target_owner = :u2 AND f.fleet_mission <> 8 AND f.fleet_mess <> 1))'
            .Modules::fleetFilter('f.fleet_id').';', [':u' => $user_id, ':u2' => $user_id]);
        $out = [];
        foreach ($rows as $f)
        {
            $own = (int) $f['fleet_owner'] === $user_id;
            $mission = (int) $f['fleet_mission'];
            $start = (int) $f['start_time'];
            $end = (int) $f['fleet_start_time'];
            $back = false;
            if ((int) $f['fleet_mess'] === 2)
            {
                [$start, $end] = [$end, (int) $f['fleet_end_stay']];
            }
            elseif ((int) $f['fleet_mess'] === 1 || ($own && $end <= TIMESTAMP))
            {
                // a fleet called back on its way turned around before the arrival
                $stay = (int) $f['fleet_end_stay'];
                [$start, $end, $back] = [$stay > 0 && $stay < $end && (int) $f['fleet_mess'] === 1 ? $stay : max($end, $stay), (int) $f['fleet_end_time'], true];
            }
            if ($end <= TIMESTAMP)
            {
                continue;
            }
            $out[] = [
                'mission' => (string) ($LNG['type_mission_'.$mission] ?? ''),
                'kind'    => $own ? 'own' : (in_array($mission, self::HOSTILE, true) || $mission === 6 ? 'hostile' : 'friendly'),
                'attack'  => !$own && in_array($mission, self::HOSTILE, true),
                'back'    => $back,
                'from'    => self::place($f['fleet_start_galaxy'], $f['fleet_start_system'], $f['fleet_start_planet']),
                'to'      => self::place($f['fleet_end_galaxy'], $f['fleet_end_system'], $f['fleet_end_planet']),
                'start'   => $start,
                'end'     => $end,
            ];
        }
        usort($out, static fn (array $a, array $b): int => $a['end'] <=> $b['end']);

        return $out;
    }
}
