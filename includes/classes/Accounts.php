<?php

/**
 *  ultimateXnova
 *
 * Central accounts: one row per person for the whole server (e-mail, name, password, language,
 * look, newsletter). Every universe has its own player row (users) that points to it with
 * users.account_id. The password lives here and is mirrored into the player rows, so older code
 * that still reads users.password keeps working.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Accounts
{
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
     * Links a player row to its account (by e-mail), creating the account when it is new.
     * Bots get none. Returns the account id or 0.
     */
    public static function link(int $user_id): int
    {
        $db = Database::get();
        $user = $db->selectSingle('SELECT id, email, username, password, lang, theme_color, bg_img, is_bot, register_time
            FROM %%USERS%% WHERE id = :id;', [':id' => $user_id]);
        $mail = mb_strtolower(trim((string) ($user['email'] ?? '')));
        if (empty($user) || (int) $user['is_bot'] === 1 || $mail === '' || str_ends_with($mail, '@bots.invalid'))
        {
            return 0;
        }

        $account_id = (int) $db->selectSingle('SELECT id FROM %%ACCOUNTS%% WHERE email = :m;', [':m' => $mail], 'id');
        if ($account_id === 0)
        {
            $db->insert('INSERT INTO %%ACCOUNTS%% SET email = :m, username = :n, password = :p, lang = :l,
                theme_color = :c, bg_img = :b, created = :t, last_login = :t2;', [
                ':m' => $mail, ':n' => (string) $user['username'], ':p' => (string) $user['password'],
                ':l' => (string) $user['lang'], ':c' => (string) ($user['theme_color'] ?? ''), ':b' => (string) ($user['bg_img'] ?? ''),
                ':t' => TIMESTAMP, ':t2' => TIMESTAMP,
            ]);
            $account_id = (int) $db->lastInsertId();
            Modules::fire('account.created', $account_id, $mail);
        }
        else
        {
            // a new player of a known account uses the account's password
            $password = (string) $db->selectSingle('SELECT password FROM %%ACCOUNTS%% WHERE id = :id;', [':id' => $account_id], 'password');
            if ($password !== '')
            {
                $db->update('UPDATE %%USERS%% SET password = :p WHERE id = :id;', [':p' => $password, ':id' => $user_id]);
            }
        }
        $db->update('UPDATE %%USERS%% SET account_id = :a WHERE id = :id;', [':a' => $account_id, ':id' => $user_id]);

        return $account_id;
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
        $db->update('UPDATE %%ACCOUNTS%% SET password = :p WHERE id = :id;', [':p' => $hash, ':id' => $account_id]);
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
