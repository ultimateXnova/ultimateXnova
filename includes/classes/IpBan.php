<?php

/**
 *  ultimateXnova
 *
 * Blocked addresses for the whole server: single ones or networks, with an end.
 * Who is blocked cannot register or play from there. Staff always gets in, so nobody locks out the administration.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
require_once 'includes/classes/ServerStore.php';

class IpBan
{
    private const STORE = 'ip_bans';

    /** The widest network that can be blocked at once */
    private const WIDEST = [4 => 16, 16 => 32];

    private static ?array $list = null;

    /** @return array<string, array{until: int, since: int, reason: string, by: string}> network => ban, without those that are over */
    public static function all(): array
    {
        if (self::$list === null)
        {
            $list = json_decode(ServerStore::get(self::STORE), true);
            self::$list = array_filter(is_array($list) ? $list : [], static fn (array $ban): bool => $ban['until'] === 0 || $ban['until'] > TIMESTAMP);
        }

        return self::$list;
    }

    /** The ban that counts for this visitor, or null. The real address counts, whatever a proxy header claims. */
    public static function current(): ?array
    {
        if (self::all() === [])
        {
            return null;
        }

        return self::of((string) ($_SERVER['REMOTE_ADDR'] ?? '')) ?? self::of((string) Session::getClientIp());
    }

    public static function of(string $address): ?array
    {
        foreach (self::all() as $network => $ban)
        {
            if (self::contains((string) $network, $address))
            {
                return $ban + ['network' => $network];
            }
        }

        return null;
    }

    /** @param int $hours 0 = for good; returns '' or the key of an error text */
    public static function add(string $address, int $hours, string $reason, string $by): string
    {
        $network = self::network($address);
        if ($network === '')
        {
            return 'ipb_err_address';
        }
        [$start, $bits] = explode('/', $network);
        if ((int) $bits < self::WIDEST[strlen((string) inet_pton($start))])
        {
            return 'ipb_err_wide';
        }
        if ($hours < 0)
        {
            return 'pa_err_time';
        }
        if (self::contains($network, (string) ($_SERVER['REMOTE_ADDR'] ?? '')) || self::contains($network, (string) Session::getClientIp()))
        {
            return 'ipb_err_self';
        }
        self::save([$network => ['until' => $hours === 0 ? 0 : TIMESTAMP + $hours * 3600, 'since' => TIMESTAMP, 'reason' => mb_substr($reason, 0, 200), 'by' => $by]] + self::all());

        return '';
    }

    public static function remove(string $network): void
    {
        self::save(array_diff_key(self::all(), [$network => 1]));
    }

    /** "1.2.3.4" => "1.2.3.4/32"; a home has a whole /64 of the long addresses, so that is what gets blocked. '' = not an address */
    public static function network(string $address): string
    {
        $parts = explode('/', trim($address));
        $raw = filter_var($parts[0], FILTER_VALIDATE_IP) ? inet_pton($parts[0]) : false;
        if ($raw === false || count($parts) > 2 || (isset($parts[1]) && !ctype_digit($parts[1])))
        {
            return '';
        }
        $size = strlen($raw) * 8;
        $bits = (int) ($parts[1] ?? ($size === 32 ? 32 : 64));

        return $bits > $size ? '' : inet_ntop($raw & self::mask($bits, strlen($raw))).'/'.$bits;
    }

    private static function contains(string $network, string $address): bool
    {
        [$start, $bits] = explode('/', $network);
        $start = (string) inet_pton($start);
        $raw = filter_var($address, FILTER_VALIDATE_IP) ? (string) inet_pton($address) : '';

        return strlen($raw) === strlen($start) && ($raw & self::mask((int) $bits, strlen($raw))) === $start;
    }

    private static function mask(int $bits, int $bytes): string
    {
        $mask = str_repeat("\xff", intdiv($bits, 8)).($bits % 8 > 0 ? chr(0xff << (8 - $bits % 8) & 0xff) : '');

        return str_pad($mask, $bytes, "\0");
    }

    private static function save(array $list): void
    {
        self::$list = $list;
        ServerStore::set(self::STORE, (string) json_encode($list, JSON_UNESCAPED_UNICODE));
    }
}
