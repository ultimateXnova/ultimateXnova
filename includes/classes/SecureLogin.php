<?php

/**
 *  ultimateXnova
 *
 * Sign-in security in one place:
 *  - one-time tokens (sign-in links, 2FA codes), stored only as hashes
 *  - two-factor sign-in with a code sent by e-mail (opt-in for players,
 *    can be required for staff)
 *  - lockout after too many failed passwords, per account and per IP
 *  - password rules (length, letters and digits, common passwords)
 * Settings live in %%SECURITY_SETTINGS%% (admin centre: Sicherheit).
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class SecureLogin
{
    private const PENDING_COOKIE = 'uxn_2fa';

    /** The most common passwords; long enough to stop the usual guesses */
    private const COMMON = ['123456', '123456789', '12345678', 'password', 'passwort', 'qwerty', 'qwertz', '111111', '12345',
        '1234567', '1234567890', 'abc123', 'password1', 'passwort1', 'iloveyou', 'admin', 'admin123', 'welcome', 'letmein',
        'monkey', 'dragon', 'football', 'fussball', 'baseball', 'master', 'hallo', 'hallo123', 'test', 'test123', 'login',
        'princess', 'sunshine', 'shadow', 'superman', 'starwars', 'pokemon', 'schalke04', 'bvb09', 'killer', 'lol123',
        'asdfgh', 'asdfghjkl', 'yxcvbnm', 'zxcvbnm', '000000', '654321', '666666', '121212', 'geheim', 'ficken', 'schatz',
        'ogame', 'ogame123', 'xnova', 'ultimatexnova', 'qwerty123', '1q2w3e4r', '1qaz2wsx'];

    private static ?array $settings = null;

    public static function settings(bool $fresh = false): array
    {
        if (self::$settings === null || $fresh)
        {
            $row = Database::get()->selectSingle('SELECT * FROM %%SECURITY_SETTINGS%% WHERE id = 1;');
            if (empty($row))
            {
                Database::get()->insert('INSERT IGNORE INTO %%SECURITY_SETTINGS%% SET id = 1;');
                $row = Database::get()->selectSingle('SELECT * FROM %%SECURITY_SETTINGS%% WHERE id = 1;');
            }
            self::$settings = $row;
        }
        return self::$settings;
    }

    /* ---------- one-time tokens ---------- */

    public static function issue(int $user_id, string $purpose, int $ttl, string $data = ''): string
    {
        $token = bin2hex(random_bytes(24));
        Database::get()->insert('INSERT INTO %%LOGIN_TOKENS%% SET user_id = :u, purpose = :p, token_hash = :h, expires = :e, data = :d;', [
            ':u' => $user_id, ':p' => $purpose, ':h' => hash('sha256', $token), ':e' => TIMESTAMP + $ttl, ':d' => $data,
        ]);
        return $token;
    }

    /** At most 3 links/codes per quarter hour and account */
    public static function canIssue(int $user_id, string $purpose): bool
    {
        return (int) Database::get()->selectSingle('SELECT COUNT(*) AS c FROM %%LOGIN_TOKENS%% WHERE user_id = :u AND purpose = :p
            AND expires > :since;', [':u' => $user_id, ':p' => $purpose, ':since' => TIMESTAMP], 'c') < 3;
    }

    /** Uses up a token; returns its user id, or null */
    public static function redeem(string $token, string $purpose): ?int
    {
        if (!preg_match('/^[a-f0-9]{48}$/', $token))
        {
            return null;
        }
        $db = Database::get();
        $row = $db->selectSingle('SELECT id, user_id FROM %%LOGIN_TOKENS%% WHERE token_hash = :h AND purpose = :p AND expires > :now;', [
            ':h' => hash('sha256', $token), ':p' => $purpose, ':now' => TIMESTAMP,
        ]);
        if (empty($row))
        {
            return null;
        }
        $db->delete('DELETE FROM %%LOGIN_TOKENS%% WHERE id = :id;', [':id' => $row['id']]);
        return (int) $row['user_id'];
    }

    private static function cleanup(): void
    {
        if (mt_rand(1, 20) === 1)
        {
            Database::get()->delete('DELETE FROM %%LOGIN_TOKENS%% WHERE expires < :now;', [':now' => TIMESTAMP]);
        }
    }

    /* ---------- finishing a sign-in, with or without second factor ---------- */

    public static function needsSecondFactor(int $user_id): bool
    {
        $user = Database::get()->selectSingle('SELECT authlevel, twofa_mail, email FROM %%USERS%% WHERE id = :id;', [':id' => $user_id]);
        if (empty($user) || (string) $user['email'] === '' || (int) Config::get()->mail_active !== 1 || !isModuleAvailable(MODULE_TWOFA))
        {
            return false; // without mail there is no way to deliver the code
        }
        $settings = self::settings();
        if ((int) $user['twofa_mail'] === 1 && (int) $settings['twofa_players'] === 1)
        {
            return true;
        }
        return (int) $user['authlevel'] > AUTH_USR && (int) $settings['twofa_staff'] === 1;
    }

    /**
     * Ends any successful sign-in (password, OAuth, link). Returns where to
     * send the browser: the game, or the page asking for the e-mailed code.
     */
    public static function finish(int $user_id): string
    {
        self::cleanup();
        if (!self::needsSecondFactor($user_id))
        {
            self::createSession($user_id);
            return 'game.php';
        }
        self::sendCode($user_id);
        return 'index.php?page=twofa';
    }

    public static function createSession(int $user_id): void
    {
        $session = Session::create();
        $session->userId = $user_id;
        $session->adminAccess = 0;
        $session->save();
        RememberMe::signedIn($user_id);
        Accounts::touch(Accounts::ofUser(['id' => $user_id]));
    }

    public static function sendCode(int $user_id, bool $resend = false): bool
    {
        global $LNG;
        $db = Database::get();
        if ($resend && !self::canIssue($user_id, '2fa'))
        {
            return false;
        }
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $pending = self::issue($user_id, '2fa', 600, password_hash($code, PASSWORD_DEFAULT));
        setcookie(self::PENDING_COOKIE, $pending, [
            'expires' => TIMESTAMP + 600, 'path' => '/', 'secure' => HTTP::isHTTPS(), 'httponly' => true, 'samesite' => 'Lax',
        ]);
        $_COOKIE[self::PENDING_COOKIE] = $pending;

        $user = $db->selectSingle('SELECT username, email FROM %%USERS%% WHERE id = :id;', [':id' => $user_id]);
        require_once 'includes/classes/Mail.php';
        try
        {
            Mail::send($user['email'], $user['username'], sprintf($LNG['twofa_mail_subject'], $code, Config::get()->game_name),
                sprintf($LNG['twofa_mail_body'], htmlspecialchars($user['username']), $code, Session::getClientIp()));
        }
        catch (Throwable $e)
        {
            error_log('2FA mail: '.$e->getMessage());
            return false;
        }
        return true;
    }

    /** The pending second-factor step of this browser, or null */
    public static function pending(): ?array
    {
        $token = (string) ($_COOKIE[self::PENDING_COOKIE] ?? '');
        if (!preg_match('/^[a-f0-9]{48}$/', $token))
        {
            return null;
        }
        $row = Database::get()->selectSingle('SELECT t.id, t.user_id, t.data, t.attempts, u.email FROM %%LOGIN_TOKENS%% t
            INNER JOIN %%USERS%% u ON u.id = t.user_id
            WHERE t.token_hash = :h AND t.purpose = \'2fa\' AND t.expires > :now;', [
            ':h' => hash('sha256', $token), ':now' => TIMESTAMP,
        ]);
        return empty($row) ? null : $row;
    }

    /** @return string 'ok', 'wrong', 'expired' */
    public static function checkCode(string $code): string
    {
        $pending = self::pending();
        if ($pending === null || (int) $pending['attempts'] >= 5)
        {
            return 'expired';
        }
        $db = Database::get();
        if (!preg_match('/^\d{6}$/', $code) || !password_verify($code, $pending['data']))
        {
            $db->update('UPDATE %%LOGIN_TOKENS%% SET attempts = attempts + 1 WHERE id = :id;', [':id' => $pending['id']]);
            return (int) $pending['attempts'] + 1 >= 5 ? 'expired' : 'wrong';
        }
        $db->delete('DELETE FROM %%LOGIN_TOKENS%% WHERE user_id = :u AND purpose = \'2fa\';', [':u' => $pending['user_id']]);
        setcookie(self::PENDING_COOKIE, '', ['expires' => 1, 'path' => '/']);
        self::createSession((int) $pending['user_id']);
        return 'ok';
    }

    /* ---------- lockout after failed passwords ---------- */

    /**
     * The address the request really came from. Forwarded headers are only believed when the
     * connection itself comes from a proxy on this machine or network, and then only their last
     * entry (the one the proxy added), so a client cannot dodge the lock with a made-up header.
     */
    public static function clientIp(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        $public = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        if (!$public)
        {
            foreach (['HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'] as $h)
            {
                if (!empty($_SERVER[$h]))
                {
                    $list = array_map('trim', explode(',', (string) $_SERVER[$h]));
                    $last = end($list);
                    if (filter_var($last, FILTER_VALIDATE_IP) !== false)
                    {
                        return $last;
                    }
                }
            }
        }
        return $ip !== '' ? $ip : 'unknown';
    }

    private static function failKeys(string $identifier): array
    {
        return [hash('sha256', 'ip:'.self::clientIp()), hash('sha256', 'id:'.mb_strtolower(trim($identifier)))];
    }

    /** Seconds until the next try is allowed, 0 if allowed now */
    public static function lockedFor(string $identifier): int
    {
        $settings = self::settings();
        $max = (int) $settings['max_failures'];
        if ($max < 1)
        {
            return 0;
        }
        [$ip, $id] = self::failKeys($identifier);
        $row = Database::get()->selectSingle('SELECT SUM(token_hash = :ip) AS by_ip, SUM(data = :id) AS by_id, MAX(expires) AS until
            FROM %%LOGIN_TOKENS%% WHERE purpose = \'fail\' AND expires > :now AND (token_hash = :ip2 OR data = :id2);', [
            ':ip' => $ip, ':id' => $id, ':ip2' => $ip, ':id2' => $id, ':now' => TIMESTAMP,
        ]);
        // the same limit for one account and for one address, whichever is reached first
        if ((int) $row['by_id'] >= $max || (int) $row['by_ip'] >= $max)
        {
            return max(1, (int) $row['until'] - TIMESTAMP);
        }
        return 0;
    }

    public static function recordFailure(string $identifier): void
    {
        [$ip, $id] = self::failKeys($identifier);
        Database::get()->insert('INSERT INTO %%LOGIN_TOKENS%% SET user_id = 0, purpose = \'fail\', token_hash = :ip, data = :id, expires = :e;', [
            ':ip' => $ip, ':id' => $id, ':e' => TIMESTAMP + 60 * max(1, (int) self::settings()['lock_minutes']),
        ]);
    }

    public static function clearFailures(string $identifier): void
    {
        [, $id] = self::failKeys($identifier);
        Database::get()->delete('DELETE FROM %%LOGIN_TOKENS%% WHERE purpose = \'fail\' AND data = :id;', [':id' => $id]);
    }

    /* ---------- password rules ---------- */

    /**
     * @return string '' when the password is fine, otherwise a language key
     */
    public static function passwordProblem(string $password, string $username = '', string $email = ''): string
    {
        $settings = self::settings();
        if (mb_strlen($password) < (int) $settings['pw_min_len'])
        {
            return 'pw_rule_length';
        }
        if ((int) $settings['pw_mixed'] === 1 && (!preg_match('/\pL/u', $password) || !preg_match('/\d/', $password)))
        {
            return 'pw_rule_mixed';
        }
        $lower = mb_strtolower($password);
        if ((int) $settings['pw_common'] === 1)
        {
            if (in_array($lower, self::COMMON, true) || preg_match('/^(.)\1+$/u', $lower)
                || ($username !== '' && str_contains($lower, mb_strtolower($username)))
                || (mb_strlen(strstr($email, '@', true) ?: $email) > 2 && str_contains($lower, mb_strtolower(strstr($email, '@', true) ?: $email))))
            {
                return 'pw_rule_common';
            }
        }
        return '';
    }

    /** Text for the rule hint under password fields */
    public static function passwordHint(): string
    {
        global $LNG;
        $settings = self::settings();
        $hint = sprintf($LNG['pw_hint_length'], (int) $settings['pw_min_len']);
        if ((int) $settings['pw_mixed'] === 1)
        {
            $hint .= ' '.$LNG['pw_hint_mixed'];
        }
        return $hint;
    }
}
