<?php

/**
 *  ultimateXnova
 *
 * What happened while a player was away: shown on the overview after a longer break.
 * The time of the last visit is remembered in the session before it is overwritten, the first page after that
 * brings all planets up to date and counts the difference.
 *
 * @package ultimateXnova
 */

class Away
{
    /** Gone at least this long (seconds) */
    public const AFTER = 10800;

    /** Names listed below the numbers */
    private const NAMES = 8;

    /** With every request of a signed-in player: was this one gone for long? */
    public static function notice(Session $session, int $user_id, int $last): void
    {
        if (!empty($session->impersonatorId))
        {
            return;
        }
        if ($last > 0 && TIMESTAMP - $last >= self::AFTER && ((int) $session->awayUser !== $user_id || (int) $session->awaySince === 0))
        {
            $session->awaySince = $last;
            $session->awayUser = $user_id;
        }
        $session->seenUser = $user_id;
        $session->seenAt = TIMESTAMP;
    }

    /** Whether the session has to look up the last visit before it writes the new one */
    public static function unknown(Session $session, int $user_id): bool
    {
        return empty($session->impersonatorId) && ((int) $session->seenUser !== $user_id || TIMESTAMP - (int) $session->seenAt >= self::AFTER);
    }

    /** The first page after the break, before anything else touches the planets */
    public static function collect(): void
    {
        global $USER, $PLANET;

        $session = Session::load();
        $since = (int) $session->awaySince;
        if ($since === 0 || (int) $session->awayUser !== (int) ($USER['id'] ?? 0) || empty($PLANET))
        {
            return;
        }
        $session->awaySince = 0;
        $session->awayReport = null;
        if (!empty($USER['is_bot']) || (int) $USER['vacation_mode'] === 1 || Onboarding::state($USER) !== Onboarding::DONE)
        {
            return;
        }
        try
        {
            $report = self::difference($since);
            $report['mail'] = self::messages((int) $USER['id'], $since);
            $session->awayReport = $report + ['user' => (int) $USER['id'], 'from' => $since, 'to' => TIMESTAMP];
        }
        catch (Throwable $e)
        {
            reportError($e, 'away', true);
        }
    }

    /** Brings every planet up to date and counts what was finished */
    private static function difference(int $since): array
    {
        global $USER, $PLANET, $RESOURCE, $RESLIST;

        $built = $tech = [];
        $units = 0;
        $res = [901 => 0.0, 902 => 0.0, 903 => 0.0];
        $known = $USER;
        $counted = array_merge($RESLIST['fleet'], $RESLIST['defense'], $RESLIST['missile'] ?? []);
        $updater = new ResourceUpdate();
        $planets = Database::get()->select('SELECT * FROM %%PLANETS%% WHERE id_owner = :id AND destroyed = 0 ORDER BY id;', [':id' => (int) $USER['id']]);
        foreach ($planets as $before)
        {
            [$USER, $after] = $updater->CalcResource($USER, $before, true);
            foreach ($RESLIST['build'] as $id)
            {
                if ((int) $after[$RESOURCE[$id]] > (int) $before[$RESOURCE[$id]])
                {
                    $built[] = [$id, (int) $after[$RESOURCE[$id]], (string) $after['name'], (int) $after[$RESOURCE[$id]] - (int) $before[$RESOURCE[$id]]];
                }
            }
            foreach ($counted as $id)
            {
                $units += max(0, (int) $after[$RESOURCE[$id]] - (int) $before[$RESOURCE[$id]]);
            }
            // a planet nobody looked at for longer has produced for longer: only the share of the break counts
            $share = min(1, (TIMESTAMP - $since) / max(1, TIMESTAMP - (int) $before['last_update']));
            foreach ($res as $id => $sum)
            {
                $res[$id] = $sum + max(0, (float) $after[$RESOURCE[$id]] - (float) $before[$RESOURCE[$id]]) * $share;
            }
            if ((int) $after['id'] === (int) $PLANET['id'])
            {
                $PLANET = $after;
            }
        }
        foreach ($RESLIST['tech'] as $id)
        {
            if ((int) $USER[$RESOURCE[$id]] > (int) $known[$RESOURCE[$id]])
            {
                $tech[] = [$id, (int) $USER[$RESOURCE[$id]]];
            }
        }
        unset($USER['PLANETS']);
        $USER['PLANETS'] = getPlanets($USER);

        return ['built' => $built, 'tech' => $tech, 'units' => $units, 'res' => $res];
    }

    /** What arrived meanwhile: attacks on the player, letters, other reports */
    private static function messages(int $user_id, int $since): array
    {
        $row = Database::get()->selectSingle('SELECT COALESCE(SUM(message_type = 3 AND message_text LIKE :def), 0) AS attacks, COALESCE(SUM(message_type IN (1, 2)), 0) AS letters,
            COUNT(*) AS total FROM %%MESSAGES%% WHERE message_owner = :id AND message_time > :since;',
            [':def' => '%&quot;role&quot;:&quot;def&quot;%', ':id' => $user_id, ':since' => $since]) ?: [];
        $attacks = (int) ($row['attacks'] ?? 0);
        $letters = (int) ($row['letters'] ?? 0);

        return ['attacks' => $attacks, 'letters' => $letters, 'reports' => max(0, (int) ($row['total'] ?? 0) - $attacks - $letters)];
    }

    /** For the overview, or null when there is nothing to tell */
    public static function report(array $user): ?array
    {
        global $LNG;

        $r = Session::load()->awayReport;
        if (!is_array($r) || $r['user'] !== (int) $user['id'] || TIMESTAMP - $r['to'] > self::AFTER)
        {
            return null;
        }
        $tiles = [];
        $add = static function (int $n, string $icon, string $text, string $link, bool $alert = false) use (&$tiles): void {
            if ($n > 0)
            {
                $tiles[] = ['n' => pretty_number($n), 'icon' => $icon, 'text' => $text, 'link' => $link, 'alert' => $alert];
            }
        };
        $add($r['mail']['attacks'], 'bi-shield-exclamation', $LNG['aw_attacks'], 'game.php?page=command', true);
        $add((int) array_sum(array_column($r['built'], 3)), 'bi-building', $LNG['aw_built'], 'game.php?page=buildings');
        $add(count($r['tech']), 'bi-lightbulb', $LNG['aw_tech'], 'game.php?page=research');
        $add($r['units'], 'bi-tools', $LNG['aw_units'], 'game.php?page=shipyard&mode=fleet');
        $add($r['mail']['letters'], 'bi-envelope', $LNG['aw_letters'], 'game.php?page=messages');
        $add($r['mail']['reports'], 'bi-broadcast-pin', $LNG['aw_reports'], 'game.php?page=command');
        if ($tiles === [])
        {
            return null;
        }
        $names = [];
        foreach ($r['tech'] as [$id, $level])
        {
            $names[] = ['image' => template::elementImage((int) $id), 'name' => $LNG['tech'][$id].' '.$level, 'where' => ''];
        }
        foreach ($r['built'] as [$id, $level, $where])
        {
            $names[] = ['image' => template::elementImage((int) $id), 'name' => $LNG['tech'][$id].' '.$level, 'where' => $where];
        }
        $res = [];
        foreach ($r['res'] as $id => $amount)
        {
            if ($amount >= 1)
            {
                $res[] = ['image' => ['901' => 'metal', '902' => 'crystal', '903' => 'deuterium'][(string) $id], 'name' => $LNG['tech'][$id], 'n' => pretty_number(floor($amount))];
            }
        }

        return ['time' => self::span($r['to'] - $r['from']), 'tiles' => $tiles, 'names' => array_slice($names, 0, self::NAMES), 'more' => max(0, count($names) - self::NAMES), 'res' => $res];
    }

    /** 2 days 5 hours, 9 hours 12 minutes: the two largest parts */
    private static function span(int $seconds): string
    {
        global $LNG;

        $parts = [];
        foreach (['short_day' => 86400, 'short_hour' => 3600, 'short_minute' => 60] as $unit => $size)
        {
            $n = intdiv($seconds, $size);
            $seconds %= $size;
            if ($n > 0)
            {
                $parts[] = $n.' '.$LNG[$unit];
            }
        }

        return implode(' ', array_slice($parts, 0, 2));
    }

    public static function close(): void
    {
        Session::load()->awayReport = null;
    }
}
