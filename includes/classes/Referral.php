<?php

/**
 * Recruiting players: whoever registers through a player's link gets the bonus in dark matter at once,
 * the recruiter gets the same amount when the new player reaches level 2. Only when the two came from
 * different addresses (registration and last login of the recruiter against the new registration).
 */
class Referral
{
    public const LEVEL = 2;

    public static function active(int $universe): bool
    {
        $config = Config::get($universe);
        return $config !== null && (int) ($config->ref_active ?? 0) === 1;
    }

    public static function bonus(int $universe): int
    {
        $config = Config::get($universe);
        return max(0, $config !== null ? (int) ($config->ref_bonus ?? 0) : 0);
    }

    /** the invitation link carries the player's name, so friends see who invited them */
    public static function link(string $username): string
    {
        return HTTP_PATH.'index.php?ref='.rawurlencode($username);
    }

    /** the player behind a ref value: a name (new links) or an id (links shared before); the own universe first */
    public static function resolve(string $ref, int $universe): int
    {
        $ref = trim($ref);
        if ($ref === '')
        {
            return 0;
        }
        $db = Database::get();
        $id = (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE username = :n ORDER BY universe = :u DESC, onlinetime DESC LIMIT 1;', [':n' => $ref, ':u' => $universe], 'id');
        if ($id === 0 && ctype_digit($ref))
        {
            $id = (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE id = :id;', [':id' => (int) $ref], 'id');
        }
        return $id;
    }

    /** a recruiter that may be credited: from any universe with the referral system, not banned, a different address */
    public static function recruiter(int $ref_id, int $universe, string $ip): ?array
    {
        if ($ref_id <= 0 || !self::active($universe))
        {
            return null;
        }
        $ref = Database::get()->selectSingle('SELECT id, universe, ip_at_reg, user_lastip, bana FROM %%USERS%% WHERE id = :id;', [':id' => $ref_id]);
        if (empty($ref) || (int) $ref['bana'] === 1 || !self::active((int) $ref['universe']))
        {
            return null;
        }
        $ip = trim($ip);
        if ($ip === '' || in_array($ip, [trim((string) $ref['ip_at_reg']), trim((string) $ref['user_lastip'])], true))
        {
            return null;
        }
        return $ref;
    }

    /** right after the new player was created: link the recruiter and pay the new player */
    public static function onRegister(int $user_id, int $ref_id, int $universe, string $ip): bool
    {
        if (self::recruiter($ref_id, $universe, $ip) === null)
        {
            return false;
        }
        $bonus = self::bonus($universe);
        Database::get()->update('UPDATE %%USERS%% SET ref_id = :r, ref_bonus = 1, darkmatter = darkmatter + :b WHERE id = :id;', [
            ':r' => $ref_id, ':b' => $bonus, ':id' => $user_id,
        ]);
        return true;
    }

    private static function level(int $user_id): int
    {
        if (!class_exists('AchievementService', false))
        {
            return 0;
        }
        $row = Database::get()->selectSingle('SELECT level FROM `'.DB_PREFIX.'ach_stats` WHERE user_id = :u;', [':u' => $user_id]);
        return (int) ($row['level'] ?? 0);
    }

    /** pays the recruiter once the new player has reached the level; true when paid now */
    public static function check(array $user): bool
    {
        if ((int) ($user['ref_bonus'] ?? 0) !== 1 || (int) ($user['ref_id'] ?? 0) <= 0 || self::level((int) $user['id']) < self::LEVEL)
        {
            return false;
        }
        $db = Database::get();
        // only one request may pay
        $db->update('UPDATE %%USERS%% SET ref_bonus = 0 WHERE id = :id AND ref_bonus = 1;', [':id' => (int) $user['id']]);
        if ($db->rowCount() < 1)
        {
            return false;
        }
        $ref_id = (int) $user['ref_id'];
        // a new player may have started in another universe than the recruiter
        $universe = (int) $db->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => $ref_id], 'universe');
        if ($universe === 0)
        {
            return false;
        }
        $bonus = self::bonus($universe);
        $db->update('UPDATE %%USERS%% SET darkmatter = darkmatter + :b WHERE id = :id AND universe = :u;', [':b' => $bonus, ':id' => $ref_id, ':u' => $universe]);

        $lang = (string) $db->selectSingle('SELECT lang FROM %%USERS%% WHERE id = :id;', [':id' => $ref_id], 'lang');
        $LNG = new Language($lang !== '' ? $lang : 'en');
        $LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);
        PlayerUtil::sendMessage($ref_id, 0, $LNG['sys_refferal_from'], 4, sprintf($LNG['ref_paid_title'], $user['username']),
            sprintf($LNG['ref_paid_text'], $user['username'], self::LEVEL, pretty_number($bonus), $LNG['tech'][921]), TIMESTAMP, null, 1, $universe);
        return true;
    }

    /** for the cron job: every new player that reached the level without a page load (level recount) */
    public static function payPending(): int
    {
        $paid = 0;
        foreach (Database::get()->select('SELECT id, username, universe, ref_id, ref_bonus FROM %%USERS%% WHERE ref_bonus = 1 AND ref_id > 0;') as $user)
        {
            if (self::active((int) $user['universe']) && self::check($user))
            {
                $paid++;
            }
        }
        return $paid;
    }

    /** the players someone recruited, for the overview card */
    public static function recruits(int $user_id): array
    {
        $ids = [];
        $rows = Database::get()->select('SELECT id, username, ref_bonus, register_time FROM %%USERS%% WHERE ref_id = :id ORDER BY register_time DESC;', [':id' => $user_id]);
        foreach ($rows as $r)
        {
            $ids[] = (int) $r['id'];
        }
        $levels = $ids && class_exists('AchievementService', false) ? AchievementService::levelsOf($ids) : [];
        $out = [];
        foreach ($rows as $r)
        {
            $out[] = ['name' => $r['username'], 'level' => $levels[(int) $r['id']] ?? 1, 'paid' => (int) $r['ref_bonus'] === 0];
        }
        return $out;
    }
}
