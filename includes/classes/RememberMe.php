<?php

/**
 * "Stay signed in": every device gets a key of its own in a cookie. When the session has ended, the next
 * request opens a new one with it, without a detour over the sign-in page. Each use starts the 30 days anew.
 */
class RememberMe
{
    public const COOKIE = 'remember_me';
    /** Set by the sign-in form (also right before a social sign-in): "1" = the player ticked the box */
    public const WANTED = 'uxn_stay';
    public const DAYS = 30;
    private const DEVICES = 10;

    /** Opens a session from the key of this device, if there is no valid one */
    public static function resume(): void
    {
        $key = self::key();
        if ($key === null)
        {
            return;
        }
        $session = Session::load();
        if (!empty($session->userId) && $session->isValidSession())
        {
            return;
        }

        $user_id = self::verify($key);
        if ($user_id === 0)
        {
            self::cookie('', 1);
            return;
        }

        $db = Database::get();
        $db->delete('DELETE FROM %%SESSION%% WHERE sessionID = :id;', [':id' => session_id()]);
        session_regenerate_id(true);
        $session->userId = $user_id;
        $session->planetId = 0;
        $session->adminAccess = 0;
        $session->impersonatorId = 0;
        $session->emulatedUniverse = null;
        $session->save();

        $until = TIMESTAMP + self::DAYS * 86400;
        $db->update('UPDATE %%REMEMBER_ME%% SET expiration_date = :t WHERE selector = :s;', [':t' => $until, ':s' => $key[1]]);
        self::cookie(implode(':', $key), $until);
    }

    /** The answer of the sign-in form, kept until the sign-in is complete (second factor, social sign-in) */
    public static function want(bool $yes): void
    {
        self::send(self::WANTED, $yes ? '1' : '0', TIMESTAMP + 900);
        $_COOKIE[self::WANTED] = $yes ? '1' : '0';
    }

    /** After a complete sign-in: a new key for this device if the player wants one; keys of other devices stay */
    public static function signedIn(int $user_id): void
    {
        $wanted = $_COOKIE[self::WANTED] ?? '';
        if ($wanted === '')
        {
            return;
        }
        self::send(self::WANTED, '', 1);
        unset($_COOKIE[self::WANTED]);
        self::forget();
        if ($wanted !== '1')
        {
            return;
        }

        $db = Database::get();
        $db->delete('DELETE FROM %%REMEMBER_ME%% WHERE expiration_date < :now;', [':now' => TIMESTAMP]);
        $old = $db->select('SELECT id FROM %%REMEMBER_ME%% WHERE user_id = :u ORDER BY expiration_date DESC;', [':u' => $user_id]);
        foreach (array_slice($old, self::DEVICES - 1) as $row)
        {
            $db->delete('DELETE FROM %%REMEMBER_ME%% WHERE id = :id;', [':id' => $row['id']]);
        }

        $universe = (int) $db->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => $user_id], 'universe');
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));
        $until = TIMESTAMP + self::DAYS * 86400;
        $db->insert('INSERT INTO %%REMEMBER_ME%% (`selector`, `hashed_validator`, `expiration_date`, `user_id`, `universe`)
            VALUES (:s, :v, :t, :u, :uni);', [
            ':s' => $selector, ':v' => password_hash($validator, PASSWORD_DEFAULT), ':t' => $until, ':u' => $user_id, ':uni' => $universe,
        ]);
        self::cookie($universe.':'.$selector.':'.$validator, $until);
    }

    /** Signing out: the key of this device is void */
    public static function forget(): void
    {
        $key = self::key();
        if ($key !== null && self::verify($key) > 0)
        {
            Database::get()->delete('DELETE FROM %%REMEMBER_ME%% WHERE selector = :s;', [':s' => $key[1]]);
        }
        if (isset($_COOKIE[self::COOKIE]))
        {
            self::cookie('', 1);
        }
    }

    /** New password: every device has to sign in again */
    public static function forgetAll(int $user_id): void
    {
        require_once 'includes/classes/AppWidgets.php';
        $account_id = Accounts::ofUser(['id' => $user_id]);
        $players = $account_id > 0 ? Database::get()->select('SELECT id FROM %%USERS%% WHERE account_id = :a;', [':a' => $account_id]) : [];
        AppWidgets::forget($user_id, ...array_map('intval', array_column($players, 'id')));
        Database::get()->delete('DELETE FROM %%REMEMBER_ME%% WHERE user_id = :id OR user_id IN
            (SELECT id FROM %%USERS%% WHERE account_id = :a AND account_id > 0);', [
            ':id' => $user_id, ':a' => Accounts::ofUser(['id' => $user_id]),
        ]);
    }

    /** @return array{0: string, 1: string, 2: string}|null universe, selector, validator */
    private static function key(): ?array
    {
        $value = $_COOKIE[self::COOKIE] ?? '';
        return is_string($value) && preg_match('/^(\d+):([a-f0-9]{32}):([a-f0-9]{64})$/', $value, $m) ? [$m[1], $m[2], $m[3]] : null;
    }

    /** Id of the player the key belongs to, in the universe the account played last; 0 = not valid */
    private static function verify(array $key): int
    {
        $db = Database::get();
        $row = $db->selectSingle('SELECT r.hashed_validator, u.id, u.account_id FROM %%REMEMBER_ME%% r INNER JOIN %%USERS%% u ON u.id = r.user_id
            WHERE r.selector = :s AND r.expiration_date > :now;', [':s' => $key[1], ':now' => TIMESTAMP]);
        if (empty($row) || !password_verify($key[2], $row['hashed_validator']))
        {
            return 0;
        }
        $last = (int) $row['account_id'] === 0 ? 0 : (int) $db->selectSingle('SELECT id FROM %%USERS%% WHERE account_id = :a AND bana = 0
            ORDER BY onlinetime DESC LIMIT 1;', [':a' => $row['account_id']], 'id');

        return $last ?: (int) $row['id'];
    }

    private static function cookie(string $value, int $expires): void
    {
        self::send(self::COOKIE, $value, $expires);
        if ($value === '')
        {
            unset($_COOKIE[self::COOKIE]);
        }
        else
        {
            $_COOKIE[self::COOKIE] = $value;
        }
    }

    private static function send(string $name, string $value, int $expires): void
    {
        setcookie($name, $value, ['expires' => $expires, 'path' => HTTP_BASE, 'secure' => HTTP::isHTTPS(), 'httponly' => $name === self::COOKIE, 'samesite' => 'Lax']);
    }
}
