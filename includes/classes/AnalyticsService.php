<?php

/**
 * ultimateXnova
 * Self-hosted statistics without cookies.
 *
 * Start page: page views per day, daily unique visitors and referring sites. A visitor is
 * recognised for one day by a hash of IP address, browser and a random salt of the day; the
 * salt and the hashes are deleted the next day, so visits can never be linked over days or
 * traced back to a person. No IP address is stored.
 * Game: one row per player and day with the number of page views, for activity figures.
 *
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class AnalyticsService
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor|curl|wget|python|headless|lighthouse/i';

    /** Counts a view of a public page (start page, register, news …). */
    public static function trackVisit(string $page): void
    {
        try
        {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || !empty($_GET['ajax']) || !empty($_SERVER['HTTP_X_REQUESTED_WITH']))
            {
                return;
            }
            $agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
            if ($agent === '' || preg_match(self::BOT_PATTERN, $agent))
            {
                return;
            }

            $db = Database::get();
            $day = date('Y-m-d');
            $salt = self::salt($day);
            $hash = substr(hash('sha256', $salt.'|'.($_SERVER['REMOTE_ADDR'] ?? '').'|'.$agent, true), 0, 16);
            $mobile = preg_match('/Mobi|Android|iPhone|iPad/i', $agent) ? 1 : 0;

            // a new visitor of the day counts as unique once
            $db->insert('INSERT IGNORE INTO %%STATS_SEEN%% SET day = :day, hash = :hash;', [':day' => $day, ':hash' => $hash]);
            $unique = $db->rowCount() > 0 ? 1 : 0;

            $page = substr(preg_replace('/[^a-z0-9]/i', '', $page) ?: 'index', 0, 24);
            $db->insert('INSERT INTO %%STATS_VISITS%% SET day = :day, page = :page, views = 1, uniques = :u, mobile = :m
                ON DUPLICATE KEY UPDATE views = views + 1, uniques = uniques + :u2, mobile = mobile + :m2;',
                [':day' => $day, ':page' => $page, ':u' => $unique, ':m' => $unique ? $mobile : 0, ':u2' => $unique, ':m2' => $unique ? $mobile : 0]);

            // where visitors come from: only the host of an outside site
            $ref = (string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_HOST);
            $own = (string) parse_url('//'.($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
            if ($unique && $ref !== '' && strcasecmp($ref, $own) !== 0)
            {
                $db->insert('INSERT INTO %%STATS_REFERRERS%% SET day = :day, host = :host, views = 1 ON DUPLICATE KEY UPDATE views = views + 1;',
                    [':day' => $day, ':host' => substr(strtolower(preg_replace('/^www\./i', '', $ref)), 0, 100)]);
            }
        }
        catch (Throwable $e)
        {
            // statistics must never break a page
        }
    }

    /** Counts a page view of a logged-in player. */
    public static function trackActive(int $user_id, int $universe): void
    {
        if ($user_id <= 0)
        {
            return;
        }
        try
        {
            Database::get()->insert('INSERT INTO %%STATS_ACTIVE%% SET day = :day, universe = :uni, user_id = :id, hits = 1
                ON DUPLICATE KEY UPDATE hits = LEAST(hits + 1, 65000);', [':day' => date('Y-m-d'), ':uni' => $universe, ':id' => $user_id]);
        }
        catch (Throwable $e)
        {
        }
    }

    /** Random salt of the day; older salts and visitor hashes are removed. */
    private static function salt(string $day): string
    {
        $db = Database::get();
        $salt = $db->selectSingle('SELECT salt FROM %%STATS_SALT%% WHERE day = :day;', [':day' => $day], 'salt');
        if ($salt)
        {
            return $salt;
        }
        $db->insert('INSERT IGNORE INTO %%STATS_SALT%% SET day = :day, salt = :salt;', [':day' => $day, ':salt' => random_bytes(16)]);
        $db->delete('DELETE FROM %%STATS_SALT%% WHERE day < :day;', [':day' => $day]);
        $db->delete('DELETE FROM %%STATS_SEEN%% WHERE day < :day;', [':day' => $day]);
        // activity rows are only kept for 180 days
        $db->delete('DELETE FROM %%STATS_ACTIVE%% WHERE day < :old;', [':old' => date('Y-m-d', strtotime('-180 days'))]);

        return (string) $db->selectSingle('SELECT salt FROM %%STATS_SALT%% WHERE day = :day;', [':day' => $day], 'salt');
    }
}
