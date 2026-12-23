<?php

/**
 * ultimateXnova
 * Admin statistics: visitors of the start page, player activity and the most active players.
 * The figures come from AnalyticsService (no cookies, no stored IP addresses).
 *
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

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
}
