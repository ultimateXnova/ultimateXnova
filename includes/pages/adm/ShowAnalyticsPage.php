<?php

/**
 * ultimateXnova
 * Admin statistics: visitors of the start page, player activity and the most active players.
 * The figures come from AnalyticsService (no cookies, no stored IP addresses).
 *
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/PlayerAdmin.php';
require_once 'includes/classes/SearchConsole.php';

class ShowAnalyticsPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        if (!allowedTo('ShowAnalyticsPage'))
        {
            ShowErrorPage::printError($GLOBALS['LNG']['sys_noalloyaccess'] ?? 'No access');
        }

        $db = Database::get();
        $uni = Universe::getEmulated();
        $days = (int) HTTP::_GP('days', 30);
        if (!in_array($days, [7, 30, 90], true))
        {
            $days = 30;
        }
        $from = date('Y-m-d', strtotime('-'.($days - 1).' days'));
        $today = date('Y-m-d');

        // one entry per day of the range, so days without data show as zero
        $series = [];
        for ($i = $days - 1; $i >= 0; $i--)
        {
            $d = date('Y-m-d', strtotime('-'.$i.' days'));
            $series[$d] = ['day' => $d, 'label' => date('d.m.', strtotime($d)), 'views' => 0, 'uniques' => 0, 'active' => 0, 'regs' => 0];
        }

        foreach ($db->select('SELECT day, SUM(views) AS views, SUM(uniques) AS uniques FROM %%STATS_VISITS%% WHERE day >= :from GROUP BY day;', [':from' => $from]) as $row)
        {
            $series[$row['day']]['views'] = (int) $row['views'];
            $series[$row['day']]['uniques'] = (int) $row['uniques'];
        }
        foreach ($db->select('SELECT a.day, COUNT(*) AS n FROM %%STATS_ACTIVE%% a INNER JOIN %%USERS%% u ON u.id = a.user_id AND u.is_bot = 0 WHERE a.day >= :from AND a.universe = :uni GROUP BY a.day;', [':from' => $from, ':uni' => $uni]) as $row)
        {
            $series[$row['day']]['active'] = (int) $row['n'];
        }
        foreach ($db->select('SELECT FROM_UNIXTIME(register_time, "%Y-%m-%d") AS day, COUNT(*) AS n FROM %%USERS%%
            WHERE universe = :uni AND is_bot = 0 AND register_time >= :t GROUP BY day;', [':uni' => $uni, ':t' => strtotime($from)]) as $row)
        {
            if (isset($series[$row['day']]))
            {
                $series[$row['day']]['regs'] = (int) $row['n'];
            }
        }

        // bar heights in percent of the largest value of each chart
        $max_visits = max(1, ...array_column($series, 'views'));
        $max_players = max(1, ...array_column($series, 'active'), ...array_column($series, 'regs'));
        foreach ($series as &$s)
        {
            $s['h_views'] = round($s['views'] / $max_visits * 100, 1);
            $s['h_uniques'] = round($s['uniques'] / $max_visits * 100, 1);
            $s['h_active'] = round($s['active'] / $max_players * 100, 1);
            $s['h_regs'] = round($s['regs'] / $max_players * 100, 1);
        }
        unset($s);

        $count = function (string $sql, array $params) use ($db): int
        {
            return (int) $db->selectSingle($sql, $params, 'n');
        };
        $active_since = function (int $back) use ($count, $uni): int
        {
            return $count('SELECT COUNT(DISTINCT a.user_id) AS n FROM %%STATS_ACTIVE%% a INNER JOIN %%USERS%% u ON u.id = a.user_id AND u.is_bot = 0 WHERE a.universe = :uni AND a.day >= :d;',
                [':uni' => $uni, ':d' => date('Y-m-d', strtotime('-'.($back - 1).' days'))]);
        };

        $visits_range = array_sum(array_column($series, 'uniques'));
        $mobile_range = (int) $db->selectSingle('SELECT SUM(mobile) AS n FROM %%STATS_VISITS%% WHERE day >= :from;', [':from' => $from], 'n');
        $players = $count('SELECT COUNT(*) AS n FROM %%USERS%% WHERE universe = :uni AND is_bot = 0;', [':uni' => $uni]);
        $mau = $active_since(30);

        $tiles = [
            ['icon' => 'bi-eye', 'value' => $series[$today]['uniques'], 'label' => 'an_visitors_today'],
            ['icon' => 'bi-people', 'value' => $visits_range, 'label' => 'an_visitors_range'],
            ['icon' => 'bi-phone', 'value' => ($visits_range > 0 ? round($mobile_range / $visits_range * 100) : 0).' %', 'label' => 'an_mobile_share'],
            ['icon' => 'bi-broadcast', 'value' => $count('SELECT COUNT(*) AS n FROM %%USERS%% WHERE universe = :uni AND is_bot = 0 AND onlinetime > :t;', [':uni' => $uni, ':t' => TIMESTAMP - 15 * 60]), 'label' => 'an_online_now'],
            ['icon' => 'bi-person-check', 'value' => $active_since(1), 'label' => 'an_dau'],
            ['icon' => 'bi-calendar-week', 'value' => $active_since(7), 'label' => 'an_wau'],
            ['icon' => 'bi-calendar-month', 'value' => $mau.' <small>('.($players > 0 ? round($mau / $players * 100) : 0).' %)</small>', 'label' => 'an_mau'],
            ['icon' => 'bi-person-plus', 'value' => array_sum(array_column($series, 'regs')), 'label' => 'an_regs_range'],
        ];

        $top = $db->select('SELECT a.user_id, COUNT(*) AS days, SUM(a.hits) AS hits, u.username, u.onlinetime, u.register_time, p.total_points, p.total_rank, al.ally_tag
            FROM %%STATS_ACTIVE%% a
            INNER JOIN %%USERS%% u ON u.id = a.user_id
            LEFT JOIN %%USER_POINTS%% p ON p.id_owner = a.user_id
            LEFT JOIN %%ALLIANCE%% al ON al.id = u.ally_id
            WHERE a.universe = :uni AND a.day >= :from AND u.is_bot = 0
            GROUP BY a.user_id ORDER BY days DESC, hits DESC LIMIT 15;', [':uni' => $uni, ':from' => $from]);
        foreach ($top as &$t)
        {
            $t['last'] = $t['onlinetime'] > 0 ? _date('d.m.Y H:i', $t['onlinetime']) : '–';
            $t['share'] = round($t['days'] / $days * 100);
        }
        unset($t);

        $pages = $db->select('SELECT page, SUM(views) AS views, SUM(uniques) AS uniques FROM %%STATS_VISITS%% WHERE day >= :from GROUP BY page ORDER BY views DESC;', [':from' => $from]);
        $refs = $db->select('SELECT host, SUM(views) AS views FROM %%STATS_REFERRERS%% WHERE day >= :from GROUP BY host ORDER BY views DESC LIMIT 10;', [':from' => $from]);

        // weekday pattern of player activity (1 = Monday)
        $weekdays = array_fill(1, 7, 0);
        foreach ($db->select('SELECT WEEKDAY(day) + 1 AS wd, COUNT(*) AS n FROM %%STATS_ACTIVE%% WHERE universe = :uni AND day >= :from GROUP BY wd;', [':uni' => $uni, ':from' => $from]) as $row)
        {
            $weekdays[(int) $row['wd']] = (int) $row['n'];
        }
        $max_wd = max(1, ...$weekdays);
        $wd_names = $GLOBALS['LNG']['week_day'] ?? [];
        $week = [];
        foreach ($weekdays as $wd => $n)
        {
            $week[] = ['label' => $wd_names[$wd % 7] ?? $wd, 'n' => $n, 'h' => round($n / $max_wd * 100, 1)];
        }

        $this->assign([
            'an_days'   => $days,
            'an_ranges' => [7, 30, 90],
            'an_tiles'  => $tiles,
            'an_series' => array_values($series),
            'an_max_visits'  => $max_visits,
            'an_max_players' => $max_players,
            'an_top'    => $top,
            'an_pages'  => $pages,
            'an_refs'   => $refs,
            'an_week'   => $week,
        ]);

        $this->display('page.analytics.default.tpl');
    }

    /* ---------- figures of the Google Search Console ---------- */

    /** Connecting and disconnecting is up to administrators */
    private function mayConnect(): bool
    {
        global $USER;

        return (int) $USER['authlevel'] === AUTH_ADM;
    }

    public function search(): void
    {
        global $LNG;
        $days = (int) HTTP::_GP('days', 28);
        $days = in_array($days, [7, 28, 90], true) ? $days : 28;
        $email = SearchConsole::email();
        $view = ['email' => $email, 'may' => $this->mayConnect(), 'ready' => SearchConsole::available(), 'sites' => [], 'site' => '', 'error' => '', 'detail' => ''];
        if ($email !== '')
        {
            try
            {
                $view['sites'] = SearchConsole::sites();
                $view['site'] = SearchConsole::site($view['sites']);
                if ($view['site'] !== '')
                {
                    $view += $this->searchFigures(SearchConsole::report($view['site'], $days));
                }
            }
            catch (SearchConsoleError $e)
            {
                $view['error'] = $LNG['gsc_err_'.$e->kind];
                $view['detail'] = self::esc(mb_substr($e->getMessage(), 0, 400));
            }
        }
        $this->assign(['an_days' => $days, 'an_ranges' => [7, 28, 90], 'gsc' => $view]);
        $this->display('page.analytics.search.tpl');
    }

    private function searchFigures(array $report): array
    {
        global $LNG;
        $number = static fn (float $n, int $digits = 0): string => number_format($n, $digits, ',', '.');
        $now = $report['now'];
        $was = $report['before'];
        // a lower position is the better one
        $change = static function (float $new, float $old, string $text, bool $lower = false): array
        {
            $better = $lower ? $new < $old : $new > $old;

            return $old <= 0 || abs($new - $old) < 0.05 ? ['', ''] : [($new > $old ? '+' : '−').$text, $better ? 'is-up' : 'is-down'];
        };
        $percent = static fn (float $new, float $old): string => $number($old > 0 ? abs($new - $old) / $old * 100 : 0).' %';
        $tiles = [
            ['bi-cursor', $number($now['clicks']), $LNG['gsc_clicks'], $change($now['clicks'], $was['clicks'], $percent($now['clicks'], $was['clicks']))],
            ['bi-eye', $number($now['shown']), $LNG['gsc_shown'], $change($now['shown'], $was['shown'], $percent($now['shown'], $was['shown']))],
            ['bi-percent', $number($now['ctr'], 1).' %', $LNG['gsc_ctr'], $change($now['ctr'], $was['ctr'], $number(abs($now['ctr'] - $was['ctr']), 1))],
            ['bi-list-ol', $now['shown'] > 0 ? $number($now['place'], 1) : '–', $LNG['gsc_place'], $now['shown'] > 0 ? $change($now['place'], $was['place'], $number(abs($now['place'] - $was['place']), 1), true) : ['', '']],
        ];
        $top_clicks = max(1, ...array_column($report['days'], 'clicks'));
        $top_shown = max(1, ...array_column($report['days'], 'shown'));
        $series = [];
        foreach ($report['days'] as $day => $row)
        {
            $series[] = ['label' => date('d.m.', strtotime($day)), 'clicks' => $row['clicks'], 'shown' => $row['shown'], 'h_clicks' => round($row['clicks'] / $top_clicks * 100, 1), 'h_shown' => round($row['shown'] / $top_shown * 100, 1)];
        }
        $lists = [];
        foreach (['queries' => ['bi-search', 'gsc_queries', 'gsc_query'], 'pages' => ['bi-file-earmark-text', 'an_pages', 'an_page'], 'countries' => ['bi-globe2', 'gsc_countries', 'gsc_country'], 'devices' => ['bi-phone', 'gsc_devices', 'gsc_device']] as $key => [$icon, $title, $head])
        {
            foreach ($report[$key] as &$row)
            {
                $row['name'] = $key === 'devices' ? ($LNG['gsc_device_'.strtolower($row['key'])] ?? $row['key']) : ($key === 'pages' ? (preg_replace('#^https?://[^/]+#', '', $row['key']) ?: '/') : $row['key']);
                $row['ctr'] = $number($row['ctr'], 1);
                $row['place'] = $number($row['place'], 1);
            }
            unset($row);
            $lists[] = ['key' => $key, 'icon' => $icon, 'title' => $LNG[$title], 'head' => $LNG[$head], 'rows' => $report[$key]];
        }
        foreach ($report['sitemaps'] as &$map)
        {
            $map['read'] = $this->when($map['read']);
        }
        unset($map);

        return ['tiles' => $tiles, 'kinds' => ['clicks', 'shown'], 'series' => $series, 'top_clicks' => $number($top_clicks), 'top_shown' => $number($top_shown), 'lists' => $lists, 'sitemaps' => $report['sitemaps'],
            'last' => $report['last'] !== '' ? date('d.m.Y', strtotime($report['last'])) : '–'];
    }

    /** POST: connect (key file), disconnect, site (choice of the property) and refresh */
    public function change(): void
    {
        global $LNG;
        self::requirePost();
        $url = 'admin.php?page=analytics&mode=search';
        $what = self::post('what');
        if ($what === 'refresh')
        {
            SearchConsole::refresh();
            $this->redirectTo($url);
        }
        if (!$this->mayConnect())
        {
            $this->done($LNG['pa_no_right'], $url, false);
        }
        if ($what === 'connect')
        {
            $file = $_FILES['key'] ?? null;
            $ok = is_array($file) && ($file['error'] ?? 1) === UPLOAD_ERR_OK && $file['size'] < 20000 && is_uploaded_file($file['tmp_name']) && SearchConsole::connect((string) file_get_contents($file['tmp_name']));
            if ($ok)
            {
                PlayerAdmin::log(3, 0, [], ['Search Console' => SearchConsole::email()]);
            }
            $this->done($LNG[$ok ? 'gsc_connected' : 'gsc_err_file'], $url, $ok);
        }
        if ($what === 'disconnect')
        {
            PlayerAdmin::log(3, 0, ['Search Console' => SearchConsole::email()], []);
            SearchConsole::disconnect();
            $this->done($LNG['gsc_disconnected'], $url);
        }
        if ($what === 'site')
        {
            SearchConsole::choose(mb_substr(self::post('site'), 0, 500));
        }
        $this->redirectTo($url);
    }
}
