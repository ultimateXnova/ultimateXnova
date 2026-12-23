<?php

/**
 *  ultimateXnova
 *  Log: everything the staff changed, in one list with filters.
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowLogPage extends AbstractAdminPage
{
    private const AREAS = [1 => ['pa_l_player', 'bi-person'], 2 => ['pa_l_planet', 'bi-globe'], 6 => ['pa_l_alliance', 'bi-flag'], 3 => ['pa_l_settings', 'bi-sliders'], 4 => ['pa_l_giveaway', 'bi-gift'], 5 => ['pa_l_transport', 'bi-truck']];
    private const SETTINGS = [0 => 'log_ssettings', 1 => 'log_usettings', 2 => 'log_statsettings', 3 => 'log_chatsettings', 4 => 'log_disclamersettings', 5 => 'log_disclamersettings', 6 => 'pa_nav_rules', 7 => 'pa_nav_reset', 8 => 'mu_cronjob'];

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();
        $area = HTTP::_GP('a', 0);
        $area = isset(self::AREAS[$area]) ? $area : 0;
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $params = [];
        $from = ' FROM %%LOG%% l LEFT JOIN %%USERS%% u ON u.id = l.admin LEFT JOIN %%USERS%% t ON l.mode IN (1, 5) AND t.id = l.target
            LEFT JOIN %%PLANETS%% p ON l.mode = 2 AND p.id = l.target LEFT JOIN %%ALLIANCE%% a ON l.mode = 6 AND a.id = l.target WHERE 1 = 1';
        if ($search !== '')
        {
            $from .= " AND CONCAT_WS(' ', u.username, t.username, p.name, CONCAT(p.galaxy, ':', p.system, ':', p.planet), a.ally_name, a.ally_tag, l.data) LIKE :q";
            $params[':q'] = '%'.addcslashes($search, '%_\\').'%';
        }
        $counts = array_column($db->select('SELECT l.mode AS m, COUNT(*) AS c'.$from.' GROUP BY l.mode;', $params), 'c', 'm');
        $chips = [];
        foreach (self::AREAS as $id => [$label, $icon])
        {
            if (!empty($counts[$id]) || $id === $area)
            {
                $chips[] = ['id' => $id, 'label' => $LNG[$label], 'icon' => $icon, 'count' => (int) ($counts[$id] ?? 0)];
            }
        }
        // transports are written by the game itself and would bury the rest
        $total = $area > 0 ? (int) ($counts[$area] ?? 0) : (int) array_sum($counts) - (int) ($counts[5] ?? 0);
        $from .= $area > 0 ? ' AND l.mode = '.$area : ' AND l.mode <> 5';
        $pages = max(1, (int) ceil($total / PlayerAdmin::PER_PAGE));
        $page = min(max(1, HTTP::_GP('p', 1)), $pages);
        $rows = [];
        foreach ($db->select('SELECT l.*, u.username AS admin_name, t.username AS player_name, p.name AS planet_name, p.galaxy, p.system, p.planet, a.ally_tag, a.ally_name'
            .$from.' ORDER BY l.id DESC LIMIT '.(($page - 1) * PlayerAdmin::PER_PAGE).', '.PlayerAdmin::PER_PAGE.';', $params) as $row)
        {
            $mode = (int) $row['mode'];
            $target = '#'.$row['target'];
            $url = '';
            if ($row['player_name'] !== null)
            {
                [$target, $url] = [$row['player_name'], 'admin.php?page=players&mode=view&id='.$row['target']];
            }
            elseif ($row['planet_name'] !== null)
            {
                [$target, $url] = [$row['planet_name'].' ['.$row['galaxy'].':'.$row['system'].':'.$row['planet'].']', 'admin.php?page=planets&mode=edit&id='.$row['target']];
            }
            elseif ($row['ally_name'] !== null)
            {
                [$target, $url] = ['['.$row['ally_tag'].'] '.$row['ally_name'], 'admin.php?page=alliances&mode=view&id='.$row['target']];
            }
            elseif ($mode === 3)
            {
                $target = html_entity_decode($LNG[self::SETTINGS[(int) $row['target']] ?? 'log_usettings']);
            }
            elseif ($mode === 4)
            {
                $target = Universe::getName((int) $row['universe']);
            }
            $data = @unserialize((string) $row['data'], ['allowed_classes' => false]);
            $rows[] = [
                'time' => $this->when($row['time']), 'ago' => $this->ago($row['time']), 'admin' => self::esc($row['admin_name'] ?? '–'), 'admin_id' => (int) $row['admin'],
                'area' => $LNG[self::AREAS[$mode][0] ?? 'pa_l_settings'], 'icon' => self::AREAS[$mode][1] ?? 'bi-dot', 'target' => self::esc($target), 'url' => $url,
                'uni' => self::esc(Universe::getName((int) $row['universe'])), 'changes' => PlayerAdmin::describe(is_array($data) ? (isset($data[1]) ? $data : [[], $data]) : []),
            ];
        }
        $this->assign([
            'rows' => $rows, 'chips' => $chips, 'area' => $area, 'all' => (int) array_sum($counts) - (int) ($counts[5] ?? 0), 'q' => self::esc($search), 'many_unis' => count(Universe::getAvailableUniverses()) > 1,
            'total' => sprintf($LNG['pa_total'], pretty_number($total)), 'pager' => self::pager(['page' => 'log', 'a' => $area, 'q' => $search], $page, $pages),
        ]);
        $this->display('page.log.default.tpl');
    }
}
