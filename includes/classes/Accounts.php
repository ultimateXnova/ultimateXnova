<?php

/**
 *  ultimateXnova
 *
 * One account for every universe: name, password, e-mail, rank, rights, bans and settings are the
 * same everywhere. A row in users is only the game state of the account in one universe (planets,
 * research, points, alliance); it points to the account with users.account_id. What belongs to the
 * account is kept equal in all its rows: write to one of them, then call share().
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Accounts
{
    /** columns of users that belong to the account, not to the game in one universe */
    private const SHARED = ['authlevel', 'rights', 'password', 'email', 'email_2', 'email_verified', 'email_verify_key', 'setmail', 'twofa_mail',
        'user_secret_question_id', 'user_secret_question_answer', 'uctime', 'delete_mode', 'lang', 'timezone', 'theme_color', 'bg_img', 'banner_style',
        'planet_sort', 'planet_sort_order', 'spio_anz', 'settings_fleetactions', 'settings_esp', 'settings_wri', 'settings_bud', 'settings_mis',
        'settings_blockPM', 'hof', 'spy_message_mode', 'show_fleets_active', 'show_news_active'];

    /** Copies everything that belongs to the account from this row to its rows in the other universes */
    public static function share(int $user_id, int $only = 0): void
    {
        $set = implode(', ', array_map(static fn (string $c): string => 't.`'.$c.'` = s.`'.$c.'`', self::SHARED));
        Database::get()->update('UPDATE %%USERS%% t INNER JOIN %%USERS%% s ON s.account_id = t.account_id AND s.id <> t.id SET '.$set.'
            WHERE s.id = :id AND s.account_id > 0'.($only > 0 ? ' AND t.id = '.$only : '').';', [':id' => $user_id]);
    }

    /** Ids of the account's rows in all universes, lowest first; the id itself for bots and rows without an account */
    public static function ids(int $user_id): array
    {
        static $known = [];
        if (!isset($known[$user_id]))
        {
            $rows = Database::get()->select('SELECT o.id FROM %%USERS%% u INNER JOIN %%USERS%% o ON o.id = u.id OR (u.account_id > 0 AND o.account_id = u.account_id)
                WHERE u.id = :id ORDER BY o.id;', [':id' => $user_id]);
            $known[$user_id] = $rows === [] ? [$user_id] : array_map('intval', array_column($rows, 'id'));
        }

        return $known[$user_id];
    }

    public static function same(int $user_id, int $other_id): bool
    {
        return $user_id === $other_id || in_array($other_id, self::ids($user_id), true);
    }

    /** The first administrator, whatever universe the account is playing in */
    public static function isRoot(int $user_id): bool
    {
        return self::same($user_id, ROOT_USER);
    }

    public static function get(int $account_id): array
    {
        return Database::get()->selectSingle('SELECT * FROM %%ACCOUNTS%% WHERE id = :id;', [':id' => $account_id]) ?: [];
    }

    /** Account by e-mail or name */
    public static function byLogin(string $login): array
    {
        $login = trim($login);
        if ($login === '')
        {
            return [];
        }

        return Database::get()->selectSingle('SELECT * FROM %%ACCOUNTS%% WHERE email = :mail OR username = :name
            ORDER BY email = :mail2 DESC, last_login DESC LIMIT 1;', [
            ':mail'  => mb_strtolower($login),
            ':mail2' => mb_strtolower($login),
            ':name'  => $login,
        ]) ?: [];
    }

    /**
     * Links a player row to its account (by e-mail), creating the account when it is new. A player without
     * an address (guest, Steam) gets an account of its own. Bots and emptied players get none. Returns the account id or 0.
     */
    public static function link(int $user_id): int
    {
        $db = Database::get();
        $user = $db->selectSingle('SELECT id, email, username, password, lang, theme_color, bg_img, is_bot, register_time, account_id
            FROM %%USERS%% WHERE id = :id;', [':id' => $user_id]);
        $mail = mb_strtolower(trim((string) ($user['email'] ?? '')));
        if (empty($user) || (int) $user['is_bot'] !== 0 || ($mail === '' && (string) $user['password'] === '') || str_ends_with($mail, '@bots.invalid'))
        {
            return 0;
        }

        if ($mail === '' && (int) $user['account_id'] > 0)
        {
            return (int) $user['account_id']; // nothing to find it by, so it has to be known already
        }

        $account_id = $mail === '' ? 0 : (int) $db->selectSingle('SELECT id FROM %%ACCOUNTS%% WHERE email = :m;', [':m' => $mail], 'id');
        if ($account_id === 0)
        {
            $db->insert('INSERT INTO %%ACCOUNTS%% SET email = :m, username = :n, password = :p, lang = :l,
                theme_color = :c, bg_img = :b, created = :t, last_login = :t2;', [
                ':m' => $mail === '' ? null : $mail, ':n' => (string) $user['username'], ':p' => (string) $user['password'],
                ':l' => (string) $user['lang'], ':c' => (string) ($user['theme_color'] ?? ''), ':b' => (string) ($user['bg_img'] ?? ''),
                ':t' => TIMESTAMP, ':t2' => TIMESTAMP,
            ]);
            $account_id = (int) $db->lastInsertId();
            Modules::fire('account.created', $account_id, $mail);
        }
        $db->update('UPDATE %%USERS%% SET account_id = :a WHERE id = :id;', [':a' => $account_id, ':id' => $user_id]);
        $first = (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE account_id = :a AND id <> :id ORDER BY id LIMIT 1;', [':a' => $account_id, ':id' => $user_id], 'id');
        if ($first > 0)
        {
            self::share($first, $user_id);
        }
        else
        {
            // the account had no player left (or is new): name and password are those of this sign-up
            $db->update('UPDATE %%ACCOUNTS%% SET username = :n, password = :p, lang = :l WHERE id = :a;', [
                ':n' => (string) $user['username'], ':p' => (string) $user['password'], ':l' => (string) $user['lang'], ':a' => $account_id,
            ]);
        }

        return $account_id;
    }

    /** Another player of a known account, in a further universe */
    public static function attach(int $user_id, int $account_id): void
    {
        $db = Database::get();
        $db->update('UPDATE %%USERS%% SET account_id = :a WHERE id = :id;', [':a' => $account_id, ':id' => $user_id]);
        $first = (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE account_id = :a AND id <> :id ORDER BY id LIMIT 1;', [':a' => $account_id, ':id' => $user_id], 'id');
        if ($first > 0)
        {
            self::share($first, $user_id);
        }
    }

    /** The player did not choose the password; a guest has no other way in either, only this device */
    public static function markAuto(int $account_id, bool $guest): void
    {
        Database::get()->update('UPDATE %%ACCOUNTS%% SET auto_password = 1, guest = :g WHERE id = :id;', [':g' => (int) $guest, ':id' => $account_id]);
    }

    /** Has the player never set a password? Then none is asked for when the address or the password is set */
    public static function autoPassword(array $user): bool
    {
        return (int) (self::get(self::ofUser($user))['auto_password'] ?? 0) === 1;
    }

    /** Playing without any sign-in: gone with the cookies of this browser */
    public static function isGuest(array $user): bool
    {
        return (string) ($user['email'] ?? '') === '' && (int) ($user['is_bot'] ?? 0) === 0
            && (int) (self::get((int) ($user['account_id'] ?? 0))['guest'] ?? 0) === 1;
    }

    /** What is wrong with this address or password for the account? [field => language key], empty when both fit */
    public static function secureProblems(array $user, string $mail, string $password): array
    {
        require_once 'includes/classes/SecureLogin.php';
        $out = [];
        $mail = mb_strtolower(trim($mail));
        if (!PlayerUtil::isMailValid($mail) || mb_strlen($mail) > 64)
        {
            $out['email'] = 'op_not_vaild_mail';
        }
        elseif ((int) Database::get()->selectSingle('SELECT (SELECT COUNT(*) FROM %%ACCOUNTS%% WHERE email = :m AND id <> :a)
            + (SELECT COUNT(*) FROM %%USERS%% WHERE (email = :m2 OR email_2 = :m3) AND account_id <> :a2) AS c;', [
            ':m' => $mail, ':m2' => $mail, ':m3' => $mail, ':a' => self::ofUser($user), ':a2' => self::ofUser($user)], 'c') > 0)
        {
            $out['email'] = 'sec_mail_taken';
        }
        $problem = mb_strlen($password) > 128 ? 'pw_rule_length' : SecureLogin::passwordProblem($password, (string) $user['username'], $mail);
        if ($problem !== '')
        {
            $out['password'] = $problem;
        }

        return $out;
    }

    /** Address and password for a game that had none; check secureProblems() before */
    public static function secure(array $user, string $mail, string $password): void
    {
        $account_id = self::ofUser($user);
        // an address the service confirmed at the start stays confirmed
        $same = mb_strtolower(trim($mail)) === mb_strtolower((string) $user['email']);
        if (!$same)
        {
            self::setEmail($account_id, $mail);
            Database::get()->update('UPDATE %%USERS%% SET email_2 = email, email_verified = 0 WHERE account_id = :a;', [':a' => $account_id]);
        }
        self::setPassword($account_id, PlayerUtil::cryptPassword($password));
        Modules::fire('account.secured', $account_id, mb_strtolower(trim($mail)), $_POST);
        if (!$same)
        {
            self::sendConfirm((int) $user['id']);
        }
    }

    /** A service is linked now: the player comes back in with it, and it vouches for a real person */
    public static function serviceLinked(int $account_id): void
    {
        $db = Database::get();
        if ((int) (self::get($account_id)['guest'] ?? 0) === 1)
        {
            $db->update('UPDATE %%ACCOUNTS%% SET guest = 0 WHERE id = :a;', [':a' => $account_id]);
            $db->update('UPDATE %%USERS%% SET email_verified = 1 WHERE account_id = :a;', [':a' => $account_id]);
        }
    }

    /** Mail with the link that confirms the address, when the universe asks for it */
    public static function sendConfirm(int $user_id): void
    {
        global $LNG;
        $config = Config::get();
        if ((int) $config->mail_active !== 1 || (int) $config->user_valid !== 1)
        {
            return;
        }
        $db = Database::get();
        $user = $db->selectSingle('SELECT username, email FROM %%USERS%% WHERE id = :id;', [':id' => $user_id]);
        $key = bin2hex(random_bytes(16));
        $db->update('UPDATE %%USERS%% SET email_verify_key = :k WHERE id = :id;', [':k' => $key, ':id' => $user_id]);
        self::share($user_id);
        $link = HTTP_PATH.'game.php?page=secure&mode=confirm&k='.$key;
        require_once 'includes/classes/Mail.php';
        try
        {
            Mail::send($user['email'], $user['username'], sprintf($LNG['sec_mail_subject'], $config->game_name),
                sprintf($LNG['sec_mail_body'], htmlspecialchars($user['username']), $link));
        }
        catch (Throwable $e)
        {
            error_log('Confirmation mail: '.$e->getMessage());
        }
    }

    /** Account of a player row (links it first if needed) */
    public static function ofUser(array $user): int
    {
        $id = (int) ($user['account_id'] ?? 0);

        return $id > 0 ? $id : self::link((int) $user['id']);
    }

    /** universe => player row of the account */
    public static function players(int $account_id): array
    {
        $out = [];
        foreach (Database::get()->select('SELECT id, username, universe, bana, onlinetime FROM %%USERS%%
            WHERE account_id = :a ORDER BY universe;', [':a' => $account_id]) as $row)
        {
            $out[(int) $row['universe']] = $row;
        }

        return $out;
    }

    /**
     * A name belongs to one account on the whole server, whatever the universe. True if another
     * account, a bot or an unconfirmed sign-up has it; the own players of the account do not count.
     */
    public static function nameTaken(string $name, int $account_id = 0, int $user_id = 0): bool
    {
        return (int) Database::get()->selectSingle('SELECT (SELECT COUNT(*) FROM %%USERS%% WHERE username = :n AND id <> :id AND (account_id = 0 OR account_id <> :a))
            + (SELECT COUNT(*) FROM %%USERS_VALID%% WHERE username = :n2) AS c;', [
            ':n' => $name, ':id' => $user_id, ':a' => $account_id, ':n2' => $name,
        ], 'c') > 0;
    }

    /** New name for the player and all other players of the account; check nameTaken() before */
    public static function rename(array $user, string $name): void
    {
        $db = Database::get();
        $account_id = self::ofUser($user);
        $players = $account_id > 0 ? self::players($account_id) : [$user];
        foreach ($players as $player)
        {
            $db->update('UPDATE %%USERS%% SET username = :n WHERE id = :id;', [':n' => $name, ':id' => (int) $player['id']]);
            // bans are stored with the player's name
            $db->update('UPDATE %%BANNED%% SET who = :n WHERE who = :o AND universe = :u;', [':n' => $name, ':o' => $player['username'], ':u' => (int) $player['universe']]);
        }
        $db->update('UPDATE %%ACCOUNTS%% SET username = :n WHERE id = :a;', [':n' => $name, ':a' => $account_id]);
    }

    /** One password for the account and all its players */
    public static function setPassword(int $account_id, string $hash): void
    {
        $db = Database::get();
        $db->update('UPDATE %%ACCOUNTS%% SET password = :p, auto_password = 0, guest = 0 WHERE id = :id;', [':p' => $hash, ':id' => $account_id]);
        $db->update('UPDATE %%USERS%% SET password = :p WHERE account_id = :id;', [':p' => $hash, ':id' => $account_id]);
    }

    /** New e-mail for the account and all its players */
    public static function setEmail(int $account_id, string $mail): bool
    {
        $db = Database::get();
        $mail = mb_strtolower(trim($mail));
        $taken = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%ACCOUNTS%% WHERE email = :m AND id <> :id;', [':m' => $mail, ':id' => $account_id], 'c');
        if ($taken > 0)
        {
            return false;
        }
        $db->update('UPDATE %%ACCOUNTS%% SET email = :m WHERE id = :id;', [':m' => $mail, ':id' => $account_id]);
        $db->update('UPDATE %%USERS%% SET email = :m WHERE account_id = :id;', [':m' => $mail, ':id' => $account_id]);

        return true;
    }

    public static function touch(int $account_id): void
    {
        Database::get()->update('UPDATE %%ACCOUNTS%% SET last_login = :t WHERE id = :id;', [':t' => TIMESTAMP, ':id' => $account_id]);
    }
}
