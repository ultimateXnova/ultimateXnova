<?php

/**
 *  ultimateXnova
 *
 * Small values of the whole server that belong to no universe: names with a text and, for kept answers, an end.
 * Secrets are stored encrypted with a key made from the $salt of includes/config.php.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
class ServerStore
{
    private static bool $ready = false;

    private static function table(): string
    {
        $table = '`'.DB_PREFIX.'server_store`';
        if (!self::$ready)
        {
            Database::get()->query('CREATE TABLE IF NOT EXISTS '.$table.' (
                name VARCHAR(80) NOT NULL,
                value MEDIUMTEXT NOT NULL,
                until INT UNSIGNED NOT NULL DEFAULT 0,
                PRIMARY KEY (name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;');
            self::$ready = true;
        }

        return $table;
    }

    public static function get(string $name): string
    {
        $table = self::table();

        return (string) Database::get()->selectSingle('SELECT value FROM '.$table.' WHERE name = :name AND (until = 0 OR until > :now);', [':name' => $name, ':now' => TIMESTAMP], 'value');
    }

    /** @param int $seconds how long the value counts; 0 = for good */
    public static function set(string $name, string $value, int $seconds = 0): void
    {
        $table = self::table();
        Database::get()->insert('INSERT INTO '.$table.' SET name = :name, value = :value, until = :until ON DUPLICATE KEY UPDATE value = VALUES(value), until = VALUES(until);',
            [':name' => $name, ':value' => $value, ':until' => $seconds > 0 ? TIMESTAMP + $seconds : 0]);
    }

    /** Removes every value whose name starts like this */
    public static function forget(string $start): void
    {
        $table = self::table();
        Database::get()->delete('DELETE FROM '.$table.' WHERE LEFT(name, :length) = :start;', [':length' => strlen($start), ':start' => $start]);
    }

    private static function key(): string
    {
        $salt = '';
        include 'includes/config.php';

        return hash('sha256', 'server-store|'.$salt, true);
    }

    public static function setSecret(string $name, string $value, int $seconds = 0): void
    {
        $nonce = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($value, 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, $nonce, $tag);
        self::set($name, base64_encode($nonce.$tag.$cipher), $seconds);
    }

    public static function getSecret(string $name): string
    {
        $raw = (string) base64_decode(self::get($name));

        return strlen($raw) < 29 ? '' : (string) openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    }
}
