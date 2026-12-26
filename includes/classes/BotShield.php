<?php

/**
 *  ultimateXnova
 *
 * Keeps programs out of sign-up and mail forms without a question to the player and without another
 * service: the browser solves a small calculation in the background. One start costs a moment, thousands
 * cost hours. Every task counts once, for one form, for some minutes; it gets harder for an address that
 * uses many of them. Two more traps: a field nobody sees, and answers that come faster than a person.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
require_once 'includes/classes/ServerStore.php';

class BotShield
{
    public const FORMS = ['start', 'login', 'lost', 'link'];
    private const BITS = 16;
    private const BITS_MAX = 21;
    private const TTL = 1200;
    /** seconds between the task and the answer */
    private const FASTEST = 1;

    public static function on(): bool
    {
        return isModuleAvailable(MODULE_SHIELD);
    }

    private static function secret(): string
    {
        $key = ServerStore::getSecret('shield.key');
        if ($key === '')
        {
            $key = bin2hex(random_bytes(32));
            ServerStore::setSecret('shield.key', $key);
        }

        return $key;
    }

    private static function who(): string
    {
        require_once 'includes/classes/SecureLogin.php';

        return substr(hash_hmac('sha256', SecureLogin::clientIp(), self::secret()), 0, 24);
    }

    /** Tasks this address has used within the hour */
    private static function used(): int
    {
        return (int) Database::get()->selectSingle("SELECT COUNT(*) AS c FROM %%LOGIN_TOKENS%% WHERE user_id = 0 AND purpose = 'shield' AND data = :w AND expires > :t;",
            [':w' => self::who(), ':t' => TIMESTAMP], 'c');
    }

    /** @return array{task: string, bits: int} find a number n so that sha256("salt:n") starts with that many zero bits */
    public static function task(string $form): array
    {
        $bits = min(self::BITS_MAX, self::BITS + intdiv(max(0, self::used() - 4), 3));
        $body = implode('.', [bin2hex(random_bytes(16)), TIMESTAMP, $bits, in_array($form, self::FORMS, true) ? $form : self::FORMS[0]]);

        return ['task' => $body.'.'.hash_hmac('sha256', $body, self::secret()), 'bits' => $bits];
    }

    /** Checks and uses up the answer of the form ("task:number") */
    public static function passed(string $form): bool
    {
        if (!self::on())
        {
            return true;
        }
        if (trim((string) ($_POST['website'] ?? '')) !== '')
        {
            return false; // the field nobody sees
        }
        if (!preg_match('/^(([a-f0-9]{32})\.(\d{10,11})\.(\d{1,2})\.([a-z]+))\.([a-f0-9]{64}):(\d{1,12})$/', (string) ($_POST['shield'] ?? ''), $m)
            || $m[5] !== $form || !hash_equals(hash_hmac('sha256', $m[1], self::secret()), $m[6]))
        {
            return false;
        }
        $age = TIMESTAMP - (int) $m[3];
        if ($age < self::FASTEST || $age > self::TTL)
        {
            return false;
        }
        $hash = hash('sha256', $m[2].':'.$m[7], true);
        for ($i = 0, $left = (int) $m[4]; $left > 0; $i++, $left -= 8)
        {
            if (ord($hash[$i]) >> max(0, 8 - $left) !== 0)
            {
                return false;
            }
        }

        // once only: the first row with this salt wins
        $db = Database::get();
        $db->insert("INSERT INTO %%LOGIN_TOKENS%% SET user_id = 0, purpose = 'shield', token_hash = :h, expires = :e, data = :w;",
            [':h' => hash('sha256', 'shield'.$m[2]), ':e' => TIMESTAMP + 3600, ':w' => self::who()]);
        $id = (int) $db->lastInsertId();
        $first = (int) $db->selectSingle("SELECT MIN(id) AS i FROM %%LOGIN_TOKENS%% WHERE token_hash = :h AND purpose = 'shield';", [':h' => hash('sha256', 'shield'.$m[2])], 'i');

        return $first === $id;
    }

    /** Hidden parts of a protected form; scripts/login/shield.js does the rest */
    public static function fields(string $form): string
    {
        return !self::on() ? '' : '<input type="hidden" name="shield" data-shield="'.$form.'">'
            .'<input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="ng-hp">';
    }
}
