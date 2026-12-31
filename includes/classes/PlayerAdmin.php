<?php

/**
 *  ultimateXnova
 *  Player management of the admin centre: lists, the player file and every change to a player.
 */

class PlayerAdmin
{
    /** filter => condition on the users table (u) */
    public const FILTERS = [
        'players'    => 'u.is_bot = 0',
        'online'     => 'u.is_bot = 0 AND u.onlinetime >= :online',
        'inactive'   => 'u.is_bot = 0 AND u.onlinetime < :inactive',
        'banned'     => 'u.bana = 1',
        'vacation'   => 'u.vacation_mode = 1',
        'leaving'    => 'u.delete_mode > 0',
        'unverified' => 'u.is_bot = 0 AND u.email_verified = 0',
        'staff'      => 'u.authlevel > 0',
        'bots'       => 'u.is_bot = 1',
    ];

    /** sort key => [column, default direction] */
    public const SORTS = [
        'name'    => ['u.username', 'ASC'],
        'points'  => ['s.total_points', 'DESC'],
        'planets' => ['planets', 'DESC'],
        'dm'      => ['u.darkmatter', 'DESC'],
        'online'  => ['u.onlinetime', 'DESC'],
        'joined'  => ['u.register_time', 'DESC'],
    ];

    public const PER_PAGE = 30;

    private static function times(): array
    {
        return [':online' => (string) (TIMESTAMP - 15 * 60), ':inactive' => (string) (TIMESTAMP - INACTIVE)];
    }

    /** Only the values a query really names */
    private static function used(string $sql, array $params): array
    {
        return array_filter($params, static fn (string $key): bool => preg_match('/'.$key.'\b/', $sql) === 1, ARRAY_FILTER_USE_KEY);
    }

    /** filter => number of players */
    public static function counts(int $universe): array
    {
        $parts = [];
        foreach (self::FILTERS as $key => $where)
        {
            $parts[] = 'SUM('.$where.') AS `'.$key.'`';
        }
        $sql = 'SELECT '.implode(', ', $parts).' FROM %%USERS%% u WHERE u.universe = :uni;';

        return array_map('intval', Database::get()->selectSingle($sql, self::used($sql, self::times() + [':uni' => $universe])));
    }

    /** @return array{rows: array, total: int, pages: int, page: int} */
    public static function find(int $universe, string $filter, string $search, string $sort, string $dir, int $page): array
    {
        $db = Database::get();
        // a search looks at everybody, a filter chip narrows it down
        $where = 'u.universe = :uni AND '.(self::FILTERS[$filter] ?? '1 = 1');
        $params = self::times() + [':uni' => $universe];
        if (preg_match('/^\[?(\d+):(\d+)(?::(\d+))?\]?$/', $search, $at))
        {
            $where .= ' AND EXISTS (SELECT 1 FROM %%PLANETS%% c WHERE c.id_owner = u.id AND c.galaxy = :g AND c.system = :s'.(isset($at[3]) ? ' AND c.planet = :p' : '').')';
            $params += [':g' => $at[1], ':s' => $at[2], ':p' => $at[3] ?? '0'];
        }
        elseif ($search !== '')
        {
            $where .= " AND (u.id = :id OR CONCAT_WS(' ', u.username, u.email, u.email_2, u.user_lastip, u.ip_at_reg, a.ally_tag) LIKE :q)";
            $params += [':id' => ctype_digit(ltrim($search, '#')) ? ltrim($search, '#') : '0', ':q' => '%'.addcslashes($search, '%_\\').'%'];
        }
        $from = ' FROM %%USERS%% u LEFT JOIN %%ALLIANCE%% a ON a.id = u.ally_id ';
        $count_sql = 'SELECT COUNT(*) AS c'.$from.'WHERE '.$where.';';
        $total = (int) $db->selectSingle($count_sql, self::used($count_sql, $params), 'c');
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        [$column] = self::SORTS[$sort] ?? self::SORTS['points'];
        $sql = "SELECT u.id, u.username, u.email, u.authlevel, u.is_bot, u.onlinetime, u.register_time, u.user_lastip, u.bana, u.banaday,
                u.vacation_mode, u.delete_mode, u.email_verified, u.galaxy, u.system, u.planet, u.darkmatter, u.ally_id, a.ally_tag,
                s.total_points, s.total_rank, h.image,
                (SELECT COUNT(*) FROM %%PLANETS%% p WHERE p.id_owner = u.id AND p.planet_type = '1' AND p.destroyed = 0) AS planets,
                (SELECT b.theme FROM %%BANNED%% b WHERE b.who = u.username AND b.universe = u.universe ORDER BY b.id DESC LIMIT 1) AS reason"
            .$from.'LEFT JOIN %%USER_POINTS%% s ON s.id_owner = u.id LEFT JOIN %%PLANETS%% h ON h.id = u.id_planet
            WHERE '.$where.' ORDER BY '.$column.($dir === 'ASC' ? ' ASC' : ' DESC').', u.id ASC
            LIMIT '.(($page - 1) * self::PER_PAGE).', '.self::PER_PAGE.';';

        return ['rows' => $db->select($sql, self::used($sql, $params)), 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    /** one person = one account; players without an account (very old ones) stand for themselves */
    private const PERSON = 'IF(u.account_id > 0, CAST(u.account_id AS SIGNED), -CAST(u.id AS SIGNED))';

    /** filter => condition on the persons (g) */
    public const PERSON_FILTERS = [
        'players'  => '1 = 1',
        'online'   => 'g.seen >= :online',
        'inactive' => 'g.seen < :inactive',
        'several'  => 'g.unis > 1',
    ];

    public const PERSON_SORTS = [
        'name'   => ['g.name', 'ASC'],
        'unis'   => ['g.unis', 'DESC'],
        'online' => ['g.seen', 'DESC'],
        'joined' => ['g.joined', 'DESC'],
    ];

    /**
     * Everybody who plays, over all universes: one entry per person with the players in the single universes.
     * Filter: one of PERSON_FILTERS or "u" and the number of a universe.
     *
     * @return array{rows: array, counts: array<string, int>, total: int, pages: int, page: int}
     */
    public static function everywhere(array $universes, string $filter, string $search, string $sort, string $dir, int $page): array
    {
        $db = Database::get();
        $base = 'SELECT '.self::PERSON.' AS who, MIN(u.username) AS name, COUNT(DISTINCT u.universe) AS unis, MAX(u.onlinetime) AS seen, MIN(u.register_time) AS joined';
        foreach ($universes as $id)
        {
            $base .= ', MAX(u.universe = '.(int) $id.') AS u'.(int) $id;
        }
        $base .= " FROM %%USERS%% u WHERE u.is_bot = 0 AND u.password <> '' GROUP BY who";
        $filters = self::PERSON_FILTERS;
        foreach ($universes as $id)
        {
            $filters['u'.(int) $id] = 'g.u'.(int) $id.' = 1';
        }
        $parts = array_map(static fn (string $key, string $where): string => 'COALESCE(SUM('.$where.'), 0) AS `'.$key.'`', array_keys($filters), $filters);
        $sql = 'SELECT '.implode(', ', $parts).' FROM ('.$base.') g;';
        $counts = array_map('intval', $db->selectSingle($sql, self::used($sql, self::times())));

        $where = $filters[$filter] ?? '1 = 1';
        $params = self::times();
        if (preg_match('/^\[?(\d+):(\d+)(?::(\d+))?\]?$/', $search, $at))
        {
            $where .= ' AND EXISTS (SELECT 1 FROM %%USERS%% u INNER JOIN %%PLANETS%% c ON c.id_owner = u.id WHERE '.self::PERSON.' = g.who AND c.galaxy = :g AND c.system = :s'.(isset($at[3]) ? ' AND c.planet = :p' : '').')';
            $params += [':g' => $at[1], ':s' => $at[2], ':p' => $at[3] ?? '0'];
        }
        elseif ($search !== '')
        {
            $where .= " AND EXISTS (SELECT 1 FROM %%USERS%% u WHERE u.is_bot = 0 AND ".self::PERSON." = g.who AND (u.id = :id OR CONCAT_WS(' ', u.username, u.email, u.email_2, u.user_lastip) LIKE :q))";
            $params += [':id' => ctype_digit(ltrim($search, '#')) ? ltrim($search, '#') : '0', ':q' => '%'.addcslashes($search, '%_\\').'%'];
        }
        $sql = 'SELECT COUNT(*) AS c FROM ('.$base.') g WHERE '.$where.';';
        $total = (int) $db->selectSingle($sql, self::used($sql, $params), 'c');
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        [$column] = self::PERSON_SORTS[$sort] ?? self::PERSON_SORTS['online'];
        $sql = 'SELECT g.who, g.seen, g.joined FROM ('.$base.') g WHERE '.$where.' ORDER BY '.$column.($dir === 'ASC' ? ' ASC' : ' DESC').', g.who ASC
            LIMIT '.(($page - 1) * self::PER_PAGE).', '.self::PER_PAGE.';';
        $rows = [];
        foreach ($db->select($sql, self::used($sql, $params)) as $row)
        {
            $rows[(int) $row['who']] = $row + ['players' => []];
        }
        if ($rows)
        {
            $list = $db->select('SELECT '.self::PERSON.' AS who, u.id, u.universe, u.username, u.email, u.authlevel, u.is_bot, u.bana, u.vacation_mode, u.delete_mode, u.email_verified,
                    u.onlinetime, s.total_points, s.total_rank, h.image
                FROM %%USERS%% u LEFT JOIN %%USER_POINTS%% s ON s.id_owner = u.id LEFT JOIN %%PLANETS%% h ON h.id = u.id_planet
                WHERE u.is_bot = 0 AND u.password <> \'\' AND '.self::PERSON.' IN ('.implode(',', array_keys($rows)).') ORDER BY u.onlinetime DESC;');
            foreach ($list as $player)
            {
                $rows[(int) $player['who']]['players'][] = $player;
            }
        }

        return ['rows' => $rows, 'counts' => $counts, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function get(int $id, int $universe): array
    {
        return Database::get()->selectSingle('SELECT u.*, a.ally_name, a.ally_tag, h.image, h.name AS planet_name,
                EXISTS (SELECT 1 FROM %%MULTI%% m WHERE m.user_id = u.id) AS multi
            FROM %%USERS%% u LEFT JOIN %%ALLIANCE%% a ON a.id = u.ally_id LEFT JOIN %%PLANETS%% h ON h.id = u.id_planet
            WHERE u.id = :id AND u.universe = :uni;', [':id' => $id, ':uni' => $universe]) ?: [];
    }

    /** Staff may change players below their own rank; the first administrator may change everybody. */
    public static function mayTouch(array $player, bool $also_self = true): bool
    {
        global $USER;
        if (Accounts::same((int) $USER['id'], (int) $player['id']))
        {
            return $also_self;
        }

        return Accounts::isRoot((int) $USER['id']) || (int) $USER['authlevel'] > (int) $player['authlevel'];
    }

    public static function planets(int $user_id): array
    {
        return Database::get()->select('SELECT * FROM %%PLANETS%% WHERE id_owner = :id ORDER BY destroyed > 0, galaxy, `system`, planet, planet_type;', [':id' => $user_id]);
    }

    public static function points(int $user_id): array
    {
        return Database::get()->selectSingle('SELECT * FROM %%USER_POINTS%% WHERE id_owner = :id;', [':id' => $user_id]) ?: [];
    }

    public static function ban(array $player): array
    {
        return Database::get()->selectSingle('SELECT theme, time, longer, author FROM %%BANNED%% WHERE who = :w AND universe = :u ORDER BY id DESC LIMIT 1;', [
            ':w' => $player['username'], ':u' => $player['universe'],
        ]) ?: [];
    }

    /** Fleets of the player and fleets on the way to the player */
    public static function fleets(int $user_id): array
    {
        return Database::get()->select('SELECT f.*, o.username AS owner_name, t.username AS target_name FROM %%FLEETS%% f
            LEFT JOIN %%USERS%% o ON o.id = f.fleet_owner LEFT JOIN %%USERS%% t ON t.id = f.fleet_target_owner
            WHERE f.fleet_owner = :id OR f.fleet_target_owner = :id2 ORDER BY f.fleet_end_time LIMIT 100;', [':id' => $user_id, ':id2' => $user_id]);
    }

    /** Other players with the same account or the same address: id => row with "why" */
    public static function related(array $player): array
    {
        $db = Database::get();
        $out = [];
        if ((int) $player['account_id'] > 0)
        {
            foreach ($db->select('SELECT id, username, universe, onlinetime FROM %%USERS%% WHERE account_id = :a AND id <> :id;', [':a' => $player['account_id'], ':id' => $player['id']]) as $row)
            {
                $out[$row['id']] = $row + ['why' => 'account'];
            }
        }
        $ips = array_diff(array_unique([(string) $player['user_lastip'], (string) $player['ip_at_reg']]), ['', '0', '0.0.0.0', '127.0.0.1']);
        foreach ($ips as $ip)
        {
            foreach ($db->select('SELECT id, username, universe, onlinetime FROM %%USERS%% WHERE (user_lastip = :ip OR ip_at_reg = :ip2) AND id <> :id AND is_bot = 0 LIMIT 30;', [
                ':ip' => $ip, ':ip2' => $ip, ':id' => $player['id'],
            ]) as $row)
            {
                $out[$row['id']] ??= $row + ['why' => 'ip'];
            }
        }

        return $out;
    }

    /** Groups of players behind the same address */
    public static function sharedAddresses(int $universe): array
    {
        $rows = Database::get()->select("SELECT u.id, u.username, u.email, u.user_lastip, u.onlinetime, u.register_time, u.bana, u.account_id,
                EXISTS (SELECT 1 FROM %%MULTI%% m WHERE m.user_id = u.id) AS multi
            FROM %%USERS%% u INNER JOIN (
                SELECT user_lastip FROM %%USERS%% WHERE universe = :u AND is_bot = 0 AND user_lastip NOT IN ('', '0', '0.0.0.0')
                GROUP BY user_lastip HAVING COUNT(*) > 1) d ON d.user_lastip = u.user_lastip
            WHERE u.universe = :u2 AND u.is_bot = 0 ORDER BY u.user_lastip, u.onlinetime DESC;", [':u' => $universe, ':u2' => $universe]);
        $out = [];
        foreach ($rows as $row)
        {
            $out[$row['user_lastip']][] = $row;
        }
        uasort($out, static fn (array $a, array $b): int => count($b) <=> count($a));

        return $out;
    }

    /** Staff changes to the player and the player's planets, newest first */
    public static function history(int $user_id, int $limit = 60): array
    {
        return Database::get()->select('SELECT l.*, u.username AS admin_name, p.name AS planet_name, p.galaxy, p.system, p.planet FROM %%LOG%% l
            LEFT JOIN %%USERS%% u ON u.id = l.admin LEFT JOIN %%PLANETS%% p ON l.mode = 2 AND p.id = l.target
            WHERE (l.mode = 1 AND l.target = :id) OR (l.mode = 2 AND p.id_owner = :id2) ORDER BY l.id DESC LIMIT '.$limit.';', [':id' => $user_id, ':id2' => $user_id]);
    }

    /** Log entry => [[what, before, after], ...] with readable names */
    public static function describe(array $data): array
    {
        global $LNG, $USER;
        $old = is_array($data[0] ?? null) ? $data[0] : [];
        $new = is_array($data[1] ?? null) ? $data[1] : [];
        $out = [];
        foreach ($new as $key => $value)
        {
            $before = $old[$key] ?? '';
            if (!is_scalar($value) || !is_scalar($before) || (string) $before === (string) $value)
            {
                continue;
            }
            // keys and passwords never show up in the log
            if (is_string($key) && preg_match('/pass|secret|private|smtp_pw|api_?key/i', $key))
            {
                $before = $before === '' ? '' : '•••';
                $value = $value === '' ? '' : '••••';
            }
            $format = static function ($text) use ($key, $LNG, $USER): string {
                if (in_array($key, ['banaday', 'delete_mode', 'vacation_until', 'urlaubs_until'], true))
                {
                    return (int) $text <= 0 ? '–' : ((int) $text >= 2147483647 ? $LNG['pa_forever'] : _date($LNG['php_tdformat'], (int) $text, $USER['timezone']));
                }

                return is_numeric($text) && $key !== 'username' ? pretty_number((float) $text) : htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8', false);
            };
            $label = $LNG['pa_log_'.$key] ?? $LNG['tech'][$key] ?? $LNG['se_'.$key] ?? $LNG[$key] ?? $key;
            $out[] = [is_string($label) ? $label : (string) $key, $format($before), $format($value)];
        }

        return $out;
    }

    /* ---------- changes; each returns '' or the key of an error text ---------- */

    public static function log(int $mode, int $target, array $old, array $new): void
    {
        $changed = array_filter($new, static fn ($value, $key): bool => (string) ($old[$key] ?? '') !== (string) $value, ARRAY_FILTER_USE_BOTH);
        if ($changed === [])
        {
            return;
        }
        $log = new Log($mode);
        $log->target = $target;
        $log->old = array_intersect_key($old, $changed) + array_fill_keys(array_keys($changed), '');
        $log->new = $changed;
        $log->save();
    }

    public static function saveAccount(array $player, string $name, string $mail, string $mail_2, string $lang): string
    {
        global $LNG;
        $db = Database::get();
        $id = (int) $player['id'];
        if ($name !== $player['username'])
        {
            if ($name === '' || !PlayerUtil::isNameValid($name))
            {
                return 'pa_err_name';
            }
            if (Accounts::nameTaken($name, Accounts::ofUser($player), $id))
            {
                return 'pa_err_name_taken';
            }
        }
        // guests and players from other services may have no address: only a new one is checked
        foreach (['email' => $mail, 'email_2' => $mail_2] as $field => $address)
        {
            if ((int) $player['is_bot'] === 0 && $address !== (string) $player[$field] && !PlayerUtil::isMailValid($address))
            {
                return 'pa_err_mail';
            }
        }
        if (mb_strtolower($mail) !== mb_strtolower((string) $player['email']) && !Accounts::setEmail(Accounts::ofUser($player), $mail))
        {
            return 'pa_err_mail_taken';
        }
        if (!array_key_exists($lang, $LNG->getAllowedLangs(false)))
        {
            $lang = $player['lang'];
        }
        $db->update('UPDATE %%USERS%% SET email_2 = :m, lang = :l WHERE id = :id;', [':m' => $mail_2, ':l' => $lang, ':id' => $id]);
        Accounts::share($id);
        if ($name !== $player['username'])
        {
            Accounts::rename($player, $name);
        }
        self::log(1, $id, $player, ['username' => $name, 'email' => $mail, 'email_2' => $mail_2, 'lang' => $lang]);

        return '';
    }

    public static function setPassword(array $player, string $password): string
    {
        $problem = SecureLogin::passwordProblem($password, (string) $player['username'], (string) $player['email']);
        if ($problem !== '')
        {
            return $problem;
        }
        $hash = PlayerUtil::cryptPassword($password);
        $account_id = Accounts::ofUser($player);
        if ($account_id > 0)
        {
            Accounts::setPassword($account_id, $hash);
        }
        Database::get()->update('UPDATE %%USERS%% SET password = :p WHERE id = :id;', [':p' => $hash, ':id' => $player['id']]);
        self::signOut($player);
        self::log(1, (int) $player['id'], ['password' => ''], ['password' => '***']);

        return '';
    }

    public static function signOut(array $player): void
    {
        $db = Database::get();
        $ids = implode(',', Accounts::ids((int) $player['id'])); // ints only
        $db->delete('DELETE FROM %%SESSION%% WHERE userID IN ('.$ids.');');
        $db->delete('DELETE FROM %%REMEMBER_ME%% WHERE user_id IN ('.$ids.');');
    }

    /** Bans the account in every universe. @param int $hours 0 = for good */
    public static function banFor(array $player, int $hours, string $reason, bool $vacation): string
    {
        global $USER;
        if ($hours < 0)
        {
            return 'pa_err_time';
        }
        $db = Database::get();
        $until = $hours === 0 ? 2147483647 : min(2147483647, TIMESTAMP + $hours * 3600);
        foreach ($db->select('SELECT id, username, universe, vacation_mode FROM %%USERS%% WHERE id IN ('.implode(',', Accounts::ids((int) $player['id'])).');') as $row)
        {
            $db->delete('DELETE FROM %%BANNED%% WHERE who = :w AND universe = :u;', [':w' => $row['username'], ':u' => $row['universe']]);
            $db->insert('INSERT INTO %%BANNED%% SET who = :w, theme = :r, time = :t, longer = :l, author = :a, email = :m, universe = :u;', [
                ':w' => $row['username'], ':r' => mb_substr($reason, 0, 500), ':t' => TIMESTAMP, ':l' => $until,
                ':a' => $USER['username'], ':m' => $USER['email'], ':u' => $row['universe'],
            ]);
            $db->update('UPDATE %%USERS%% SET bana = 1, banaday = :l WHERE id = :id;', [':l' => $until, ':id' => $row['id']]);
            if ($vacation && (int) $row['vacation_mode'] === 0)
            {
                PlayerUtil::setVacation((int) $row['id'], true, $hours === 0 ? 0 : $until);
            }
        }
        self::signOut($player);
        self::log(1, (int) $player['id'], $player, ['banaday' => $until, 'reason' => $reason] + ($vacation ? ['vacation_mode' => 1] : []));

        return '';
    }

    public static function unban(array $player): void
    {
        PlayerUtil::liftBan((int) $player['id']);
        self::log(1, (int) $player['id'], $player, ['banaday' => 0]);
    }

    public static function addDarkmatter(array $player, int $amount): string
    {
        if ($amount === 0)
        {
            return 'pa_err_amount';
        }
        $new = max(0, (float) $player['darkmatter'] + $amount);
        Database::get()->update('UPDATE %%USERS%% SET darkmatter = GREATEST(0, darkmatter + :d) WHERE id = :id;', [':d' => $amount, ':id' => $player['id']]);
        self::log(1, (int) $player['id'], $player, ['darkmatter' => $new]);

        return '';
    }

    /** Research and upgrades; only the levels that were sent are changed */
    public static function saveLevels(array $player, array $levels): void
    {
        global $RESLIST, $RESOURCE;
        $set = $params = $old = $new = [];
        foreach ([['tech', 255], ['officers', 127]] as [$list, $max])
        {
            foreach ($RESLIST[$list] as $id)
            {
                if (!isset($levels[$id]) || !is_scalar($levels[$id]))
                {
                    continue;
                }
                $level = min($max, max(0, (int) $levels[$id]));
                if ($level !== (int) $player[$RESOURCE[$id]])
                {
                    $set[] = '`'.$RESOURCE[$id].'` = :e'.$id;
                    $params[':e'.$id] = $level;
                    $old[$id] = $player[$RESOURCE[$id]];
                    $new[$id] = $level;
                }
            }
        }
        if ($set === [])
        {
            return;
        }
        $db = Database::get();
        $db->update('UPDATE %%USERS%% SET '.implode(', ', $set).' WHERE id = :id;', $params + [':id' => $player['id']]);
        // production depends on research and upgrades
        $db->update('UPDATE %%PLANETS%% SET eco_hash = \'\' WHERE id_owner = :id;', [':id' => $player['id']]);
        self::log(1, (int) $player['id'], $old, $new);
    }

    /** Switches with a plain column behind them */
    public static function setFlag(array $player, string $flag, bool $on): string
    {
        $db = Database::get();
        $id = (int) $player['id'];
        switch ($flag)
        {
            case 'vacation':
                PlayerUtil::setVacation($id, $on);
                self::log(1, $id, $player, ['vacation_mode' => (int) $on]);
                break;
            case 'protect':
                // staff cannot be attacked by players of a lower rank
                $level = $on ? (int) $player['authlevel'] : 0;
                $db->update('UPDATE %%USERS%% SET authattack = :v WHERE id = :id;', [':v' => $level, ':id' => $id]);
                self::log(1, $id, $player, ['authattack' => $level]);
                break;
            case 'verified':
                $db->update('UPDATE %%USERS%% SET email_verified = :v WHERE id = :id;', [':v' => (int) $on, ':id' => $id]);
                Accounts::share($id);
                self::log(1, $id, $player, ['email_verified' => (int) $on]);
                break;
            case 'twofa':
                $db->update('UPDATE %%USERS%% SET twofa_mail = :v WHERE id = :id;', [':v' => (int) $on, ':id' => $id]);
                Accounts::share($id);
                self::log(1, $id, $player, ['twofa_mail' => (int) $on]);
                break;
            case 'leaving':
                $db->update('UPDATE %%USERS%% SET delete_mode = :v WHERE id = :id;', [':v' => $on ? TIMESTAMP : 0, ':id' => $id]);
                Accounts::share($id);
                self::log(1, $id, $player, ['delete_mode' => $on ? TIMESTAMP : 0]);
                break;
            case 'multi':
                $db->delete('DELETE FROM %%MULTI%% WHERE user_id = :id;', [':id' => $id]);
                if ($on)
                {
                    $db->insert('INSERT INTO %%MULTI%% SET user_id = :id;', [':id' => $id]);
                }
                self::log(1, $id, $player, ['multi' => (int) $on]);
                break;
            default:
                return 'pa_err_action';
        }

        return '';
    }

    public static function delete(array $player): string
    {
        if ((int) $player['id'] === ROOT_USER)
        {
            return 'pa_err_root';
        }
        $db = Database::get();
        self::signOut($player);
        $db->delete('DELETE FROM %%BANNED%% WHERE who = :w AND universe = :u;', [':w' => $player['username'], ':u' => $player['universe']]);
        $db->delete('DELETE FROM %%MULTI%% WHERE user_id = :id;', [':id' => $player['id']]);
        PlayerUtil::deletePlayer((int) $player['id']);
        self::log(1, (int) $player['id'], ['username' => $player['username']], ['username' => '—']);

        return '';
    }

    /* ---------- planets ---------- */

    /** @return array{rows: array, total: int, pages: int, page: int} */
    public static function findPlanets(int $universe, string $type, string $search, string $sort, string $dir, int $page): array
    {
        $db = Database::get();
        $sorts = ['coords' => 'p.galaxy %1$s, p.system %1$s, p.planet', 'name' => 'p.name', 'owner' => 'u.username', 'fields' => 'p.field_current',
            'res' => '(p.metal + p.crystal + p.deuterium)', 'active' => 'p.last_update'];
        $where = 'p.universe = :uni AND p.planet_type = :type AND p.destroyed = 0';
        $params = [':uni' => $universe, ':type' => $type === 'moon' ? '3' : '1'];
        if (preg_match('/^\[?(\d+):(\d+)(?::(\d+))?\]?$/', $search, $at))
        {
            $where .= ' AND p.galaxy = :g AND p.system = :s'.(isset($at[3]) ? ' AND p.planet = :p' : '');
            $params += [':g' => $at[1], ':s' => $at[2]] + (isset($at[3]) ? [':p' => $at[3]] : []);
        }
        elseif ($search !== '')
        {
            $where .= " AND (p.id = :id OR CONCAT_WS(' ', p.name, u.username) LIKE :q)";
            $params += [':id' => ctype_digit(ltrim($search, '#')) ? ltrim($search, '#') : '0', ':q' => '%'.addcslashes($search, '%_\\').'%'];
        }
        $from = ' FROM %%PLANETS%% p LEFT JOIN %%USERS%% u ON u.id = p.id_owner WHERE '.$where;
        $total = (int) $db->selectSingle('SELECT COUNT(*) AS c'.$from.';', $params, 'c');
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        $direction = $dir === 'DESC' ? 'DESC' : 'ASC';

        return ['rows' => $db->select('SELECT p.id, p.name, p.image, p.galaxy, p.system, p.planet, p.id_moon, p.field_current, p.field_max, p.terraformer, p.lunar_base, p.universe, p.planet_type,
                p.metal, p.crystal, p.deuterium, p.last_update, p.id_owner, u.username, u.is_bot, u.onlinetime'.$from
            .' ORDER BY '.sprintf($sorts[$sort] ?? $sorts['coords'], $direction).' '.$direction.' LIMIT '.(($page - 1) * self::PER_PAGE).', '.self::PER_PAGE.';', $params),
            'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function planet(int $id, int $universe): array
    {
        return Database::get()->selectSingle('SELECT * FROM %%PLANETS%% WHERE id = :id AND universe = :u;', [':id' => $id, ':u' => $universe]) ?: [];
    }

    /** Only fields that were sent are changed, so the production of the meantime stays */
    public static function savePlanet(array $planet, array $elements, array $values): string
    {
        global $RESLIST, $RESOURCE;
        $set = $params = $old = $new = [];
        $fields = (int) $planet['field_current'];
        $put = static function (string $column, string $value, $key) use (&$set, &$params, &$old, &$new, $planet): void {
            if ((string) floor((float) $planet[$column]) === $value || (string) $planet[$column] === $value)
            {
                return;
            }
            $set[] = '`'.$column.'` = :'.$column;
            $params[':'.$column] = $value;
            $old[$key] = $planet[$column];
            $new[$key] = $value;
        };
        // plain digits, so that very large fleets keep every digit
        $digits = static fn ($value, int $length): string => ltrim(substr((string) preg_replace('/\D/', '', is_scalar($value) ? (string) $value : ''), 0, $length), '0') ?: '0';

        $small = [$RESLIST['build'], [407, 408, 409]];
        foreach (array_merge($RESLIST['build'], $RESLIST['fleet'], $RESLIST['defense']) as $id)
        {
            if (!isset($elements[$id]))
            {
                continue;
            }
            $value = $digits($elements[$id], 18);
            if (in_array($id, $small[0]) || in_array($id, $small[1]))
            {
                $value = (string) min(255, (int) $value);
            }
            if (in_array($id, $RESLIST['allow'][$planet['planet_type']]))
            {
                $fields += (int) $value - (int) $planet[$RESOURCE[$id]];
            }
            $put($RESOURCE[$id], $value, $id);
        }
        foreach (['metal', 'crystal', 'deuterium', 'debris_metal', 'debris_crystal'] as $column)
        {
            if (isset($values[$column]))
            {
                $put($column, $digits($values[$column], 18), $column);
            }
        }
        foreach (['field_max' => 65535, 'diameter' => 4294967295] as $column => $max)
        {
            if (isset($values[$column]))
            {
                $put($column, (string) min($max, (int) $digits($values[$column], 10)), $column);
            }
        }
        if (isset($values['name']))
        {
            $name = trim((string) $values['name']);
            if ($name === '' || mb_strlen($name) > 20 || !PlayerUtil::isNameValid($name))
            {
                return 'pa_err_name';
            }
            $put('name', $name, 'name');
        }
        if ($set === [])
        {
            return '';
        }
        $set[] = 'field_current = :fields';
        Database::get()->update('UPDATE %%PLANETS%% SET '.implode(', ', $set).', eco_hash = \'\' WHERE id = :id;', $params + [':fields' => max(0, $fields), ':id' => $planet['id']]);
        self::log(2, (int) $planet['id'], $old, $new);

        return '';
    }

    public static function clearQueue(array $planet, string $queue): string
    {
        $sql = [
            'building' => "b_building = 0, b_building_id = ''",
            'shipyard' => "b_shipyard = 0, b_shipyard_plus = 0, b_shipyard_id = ''",
        ][$queue] ?? '';
        if ($sql === '')
        {
            return 'pa_err_action';
        }
        Database::get()->update('UPDATE %%PLANETS%% SET '.$sql.' WHERE id = :id;', [':id' => $planet['id']]);
        self::log(2, (int) $planet['id'], [], ['queue_'.$queue => 0]);

        return '';
    }

    public static function deletePlanet(array $planet): string
    {
        $db = Database::get();
        $id = (int) $planet['id'];
        if ((int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE id_planet = :id;', [':id' => $id], 'c') > 0)
        {
            return 'pa_err_home';
        }
        // the moon goes with its planet
        if ((int) $planet['planet_type'] === 1 && (int) $planet['id_moon'] > 0 && self::planet((int) $planet['id_moon'], (int) $planet['universe']) !== [])
        {
            PlayerUtil::deletePlanet((int) $planet['id_moon']);
        }
        PlayerUtil::deletePlanet($id);
        self::log(1, (int) $planet['id_owner'], ['planet' => $planet['name'].' ['.$planet['galaxy'].':'.$planet['system'].':'.$planet['planet'].']'], ['planet' => '—']);

        return '';
    }

    public static function movePlanet(array $planet, int $galaxy, int $system, int $position): string
    {
        $universe = (int) $planet['universe'];
        if (!PlayerUtil::checkPosition($universe, $galaxy, $system, $position))
        {
            return 'pa_err_position';
        }
        if (!PlayerUtil::isPositionFree($universe, $galaxy, $system, $position))
        {
            return 'pa_err_position_taken';
        }
        $db = Database::get();
        $busy = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_start_id IN (:a, :b) OR fleet_end_id IN (:c, :d);', [
            ':a' => $planet['id'], ':b' => $planet['id_moon'] ?: $planet['id'], ':c' => $planet['id'], ':d' => $planet['id_moon'] ?: $planet['id'],
        ], 'c');
        if ($busy > 0)
        {
            return 'pa_err_fleets';
        }
        $to = [':g' => $galaxy, ':s' => $system, ':p' => $position];
        $db->update('UPDATE %%PLANETS%% SET galaxy = :g, `system` = :s, planet = :p WHERE id IN (:id, :moon);', $to + [':id' => $planet['id'], ':moon' => $planet['id_moon'] ?: $planet['id']]);
        $db->update('UPDATE %%USERS%% SET galaxy = :g, `system` = :s, planet = :p WHERE id_planet = :id;', $to + [':id' => $planet['id']]);
        self::log(2, (int) $planet['id'], ['coords' => $planet['galaxy'].':'.$planet['system'].':'.$planet['planet']], ['coords' => $galaxy.':'.$system.':'.$position]);

        return '';
    }
}
