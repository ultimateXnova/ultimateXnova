<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

abstract class AbstractAdminPage
{
    /** 'global' for a page that works for all universes although its menu group belongs to one */
    protected string $page_scope = '';

    /**
     * reference of the template object
     * @var template
     */
    protected object $tpl_obj;

    /** @var string $window */
    protected string $window;

    /** pages every staff member may open */
    private const OPEN_PAGES = ['ShowOverviewPage', 'ShowErrorPage', 'ShowWikiPage'];

    /** pages only administrators may open, whatever their stored rights say */
    private const ADMIN_PAGES = ['ShowStaffPage'];

    /** May the signed-in staff member open this page? Its class name is the name of the right. */
    public static function mayOpen(string $class): bool
    {
        global $USER;
        if ((int) $USER['authlevel'] === AUTH_ADM || in_array($class, self::OPEN_PAGES, true))
        {
            return true;
        }

        return !in_array($class, self::ADMIN_PAGES, true) && allowedTo($class);
    }

    protected function __construct()
    {
        global $LNG;
        if (!self::mayOpen(static::class))
        {
            ShowErrorPage::printError($LNG['pa_no_right']);
        }

        if (!AJAX_REQUEST)
        {
            $this->setWindow('full');
            $this->initTemplate();
        }
        else
        {
            $this->setWindow('ajax');
        }
    }

    protected function initTemplate(): void
    {
        if (isset($this->tpl_obj))
        {
            return;
        }

        $this->tpl_obj = new template();
        list($tplDir) = $this->tpl_obj->getTemplateDir();

        $this->tpl_obj->setTemplateDir($tplDir. '/adm');
    }

    protected function setWindow(string $window): void
    {
        $this->window = $window;
    }

    protected function getWindow(): string
    {
        return $this->window;
    }

    /* ---------- forms that change something: POST with a token of this session ---------- */

    protected static function token(): string
    {
        return substr(hash_hmac('sha256', 'admin-form', session_id()), 0, 32);
    }

    protected static function requirePost(): void
    {
        global $LNG;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(self::token(), (string) ($_POST['token'] ?? '')))
        {
            ShowErrorPage::printError($LNG['pa_expired']);
        }
    }

    /** Leaves a note for the next page and goes there */
    protected function done(string $text, string $url, bool $ok = true): void
    {
        $_SESSION['adm_flash'] = [$text, $ok];
        $this->redirectTo($url);
    }

    /** Text from players for a template; never escapes twice, because the game stores some texts escaped */
    protected static function esc($text): string
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8', false);
    }

    /** Plain text sent by a form, without the escaping of HTTP::_GP */
    protected static function post(string $name, string $default = ''): string
    {
        $value = $_POST[$name] ?? $default;

        return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim(str_replace("\0", '', $value)) : $default;
    }

    protected function when($time): string
    {
        global $LNG, $USER;

        return (int) $time > 0 ? _date($LNG['php_tdformat'], (int) $time, $USER['timezone']) : '–';
    }

    /** "5 minutes", "3 hours", "12 days" since then */
    protected function ago($time): string
    {
        global $LNG;
        $seconds = TIMESTAMP - (int) $time;
        if ((int) $time <= 0)
        {
            return '–';
        }
        if ($seconds < 3600)
        {
            return $seconds < 60 ? $LNG['pa_ago_now'] : self::span('min', intdiv($seconds, 60));
        }

        return $seconds < 86400 ? self::span('hour', intdiv($seconds, 3600)) : self::span('day', intdiv($seconds, 86400));
    }

    /** "1 hour", "5 hours": unit is min, hour or day */
    protected static function span(string $unit, int $number): string
    {
        global $LNG;

        return $number === 1 ? $LNG['pa_ago_'.$unit.'1'] : sprintf($LNG['pa_ago_'.$unit], $number);
    }

    /** Page links for the list templates: [label, address, state] */
    protected static function pager(array $query, int $page, int $pages): array
    {
        $links = [];
        if ($pages < 2)
        {
            return $links;
        }
        $url = static fn (int $to): string => 'admin.php?'.http_build_query($query + ['p' => $to]);
        $links[] = ['‹', $page > 1 ? $url($page - 1) : '', $page > 1 ? '' : 'is-off'];
        $last = 0;
        for ($i = 1; $i <= $pages; $i++)
        {
            if ($i !== 1 && $i !== $pages && abs($i - $page) > 2)
            {
                continue;
            }
            if ($i > $last + 1)
            {
                $links[] = ['…', '', 'is-gap'];
            }
            $links[] = [(string) $i, $i === $page ? '' : $url($i), $i === $page ? 'is-current' : ''];
            $last = $i;
        }
        $links[] = ['›', $page < $pages ? $url($page + 1) : '', $page < $pages ? '' : 'is-off'];

        return $links;
    }

    /** Sortable column heads: key => [label, address, state] */
    protected static function heads(array $columns, array $query, string $sort, string $dir, array $defaults): array
    {
        $heads = [];
        foreach ($columns as $key => $label)
        {
            if (!isset($defaults[$key]))
            {
                $heads[] = [$label, '', ''];
                continue;
            }
            $next = $key === $sort ? ($dir === 'ASC' ? 'DESC' : 'ASC') : $defaults[$key];
            $heads[] = [$label, 'admin.php?'.http_build_query(['sort' => $key, 'dir' => $next] + $query), $key === $sort ? strtolower($dir) : ''];
        }

        return $heads;
    }

    protected function getQueryString(): string
    {
        $query_string = [];
        $page = HTTP::_GP('page', '');

        if (!empty($page))
        {
            $query_string['page'] = $page;
        }

        $mode = HTTP::_GP('mode', '');
        if (!empty($mode))
        {
            $query_string['mode'] = $mode;
        }

        return http_build_query($query_string);
    }

    protected function AssignPageData(): void
    {
        global $USER;

        $universe_select = [];
        foreach (Universe::getAvailableUniverses() as $uni_id)
        {
            $config = Config::get($uni_id);
            $universe_select[$uni_id] = sprintf('%s (ID: %d)', $config->uni_name, $uni_id);
        }

        $sql = "SELECT COUNT(*) as count FROM %%TICKETS%% 
        WHERE universe = :universe AND status = 0;";

        $number_tickets = Database::get()->selectSingle($sql, [
            ':universe' => Universe::getEmulated(),
        ], 'count');

        global $LNG;

        $commit = '';
        if (is_readable('.git/FETCH_HEAD'))
        {
            $commit = (string) explode("\t", (string) file_get_contents('.git/FETCH_HEAD'))[0];
        }

        $this->assign([
            'adm_username'     => $USER['username'],
            'adm_rank'         => $LNG['rank_'.$USER['authlevel']] ?? '',
            'adm_version'      => Config::get()->version,
            'adm_servertime'   => _date('M D d H:i:s', TIMESTAMP, $USER['timezone']),
            'adm_commit'       => $commit,
            'adm_commit_short' => substr($commit, 0, 7),
        ]);

        $this->assign([
            'title'         => ($LNG['adm_center'] ?? 'Admin').' · '.Config::get()->game_name,
            'authlevel'     => $USER['authlevel'],
            'AvailableUnis' => $universe_select,
            'UNI'           => Universe::getEmulated(),
            'id'            => $USER['id'],
            'page'          => HTTP::_GP('page', ''),
            'mode'          => HTTP::_GP('mode', ''),
        ]);

        list($nav, $active_section) = $this->buildAdminNav((int) $USER['authlevel'], (int) $number_tickets);
        $this->assign([
            'adm_nav'      => $nav,
            'adm_section'  => $active_section,
            'adm_uni_name' => Universe::getName(Universe::getEmulated()),
        ]);
    }

    /**
     * Admin-Center menu: a few sections, each with its pages. The left menu
     * shows the sections, the current section's pages appear as tabs above
     * the content. Every page keeps its own allowedTo() permission check.
     *
     * @return array{0: array, 1: ?array}
     */
    protected function buildAdminNav(int $authlevel, int $tickets): array
    {
        global $LNG;
        $sections = $this->adminSections($authlevel == AUTH_ADM, $tickets);
        $l = static fn (string $key): string => $LNG[$key] ?? $key;

        $cur_page = HTTP::_GP('page', 'overview');
        $cur_page = $cur_page === '' || $cur_page === 'login' ? 'overview' : $cur_page;
        $cur_mode = HTTP::_GP('mode', '');

        // an entry with a mode is active for this mode, one without for all other modes of its page
        $claimed = [];
        foreach ($sections as $section)
        {
            foreach ($section[2] as $item)
            {
                foreach (array_merge([$item], $item[6] ?? []) as $entry)
                {
                    $claimed[$entry[2]['page'].'/'.($entry[2]['mode'] ?? '')] = true;
                }
            }
        }
        $current = isset($claimed[$cur_page.'/'.$cur_mode]) ? $cur_page.'/'.$cur_mode : $cur_page.'/';
        $link = static fn (array $entry): array => [
            'label'   => $entry[0],
            'icon'    => $entry[1],
            'url'     => 'admin.php?'.http_build_query($entry[2], '', '&amp;'),
            'active'  => $entry[2]['page'].'/'.($entry[2]['mode'] ?? '') === $current,
            'badge'   => (int) ($entry[4] ?? 0),
            'confirm' => $entry[5] ?? '',
        ];
        $may = static fn (array $entry): bool => is_bool($entry[3]) ? $entry[3] : allowedTo($entry[3]);

        $nav = [];
        $active_section = null;
        foreach ($sections as $section)
        {
            $items = [];
            foreach ($section[2] as $item)
            {
                $children = array_map($link, array_values(array_filter($item[6] ?? [], $may)));
                if (!$may($item))
                {
                    // only a page below this entry is open: it takes the place of the entry
                    foreach ($children as $child)
                    {
                        $items[] = $child + ['children' => []];
                    }
                    continue;
                }
                $entry = $link($item);
                $entry['children'] = $children === [] ? [] : array_merge([['label' => $item[7] ?? $item[0]] + $entry], $children);
                $entry['active'] = $entry['active'] || in_array(true, array_column($children, 'active'), true);
                $items[] = $entry;
            }
            if ($items === [])
            {
                continue;
            }
            $entry = [
                'scope'  => $section[3] ?? '',
                'label'  => $l($section[0]),
                'icon'   => $section[1],
                'url'    => $items[0]['url'],
                'items'  => $items,
                'active' => in_array(true, array_column($items, 'active'), true),
                'badge'  => array_sum(array_column($items, 'badge')),
            ];
            // first section of a new zone (universe / server) gets the zone heading
            $last = end($nav);
            $entry['zone_start'] = $entry['scope'] !== '' && ($last === false || $last['scope'] !== $entry['scope']);
            $nav[] = $entry;
            $active_section = $entry['active'] ? $entry : $active_section;
        }

        return [$nav, $active_section];
    }

    /** All menu groups with their pages, before the rights are looked at */
    protected function adminSections(bool $is_admin, int $tickets): array
    {
        global $LNG;

        $l = function (string $key) use ($LNG): string
        {
            return $LNG[$key] ?? $key;
        };

        // [label, icon, query params, right (string) or bool, badge, question before opening,
        //  pages below it, name of the first of these pages]
        $sections = [
            ['adm_cp_index', 'bi-speedometer2', [
                [$l('adm_cp_index'), 'bi-speedometer2', ['page' => 'overview'], true],
                [$l('an_menu'), 'bi-graph-up-arrow', ['page' => 'analytics'], 'ShowAnalyticsPage'],
                [$l('aw_menu'), 'bi-book', ['page' => 'wiki'], true],
            ], ''],
            ['adm_grp_players', 'bi-people', [
                [$l('pa_player'), 'bi-person-lines-fill', ['page' => 'players'], 'ShowPlayersPage', 0, '', [
                    ...($is_admin ? [[$l('pa_nav_everywhere'), 'bi-globe2', ['page' => 'players', 'mode' => 'everywhere'], 'ShowPlayersPage']] : []),
                    [$l('pa_nav_multi'), 'bi-diagram-3', ['page' => 'players', 'mode' => 'multi'], 'ShowPlayersPage'],
                    [$l('ipb_nav'), 'bi-shield-x', ['page' => 'players', 'mode' => 'ips'], 'ShowPlayersPage'],
                    [$l('pa_nav_pending'), 'bi-person-exclamation', ['page' => 'players', 'mode' => 'pending'], 'ShowPlayersPage'],
                    [$l('pa_nav_create'), 'bi-person-plus', ['page' => 'players', 'mode' => 'create'], 'players_create'],
                    [$l('pa_nav_gifts'), 'bi-gift', ['page' => 'giveaway'], 'ShowGiveawayPage'],
                ], $l('pa_all')],
                [$l('pa_planets'), 'bi-globe', ['page' => 'planets'], 'ShowPlanetsPage'],
                [$l('pa_nav_alliances'), 'bi-flag', ['page' => 'alliances'], 'ShowAlliancesPage'],
                [$l('pa_fleets'), 'bi-send', ['page' => 'fleets'], 'ShowFleetsPage'],
            ], 'uni'],
            ['adm_grp_communication', 'bi-megaphone', [
                [$l('pa_nav_support'), 'bi-life-preserver', ['page' => 'support'], 'ShowSupportPage', $tickets],
                [$l('se_messages'), 'bi-envelope-open', ['page' => 'messagelist'], 'ShowMessageListPage'],
                [$l('mu_news'), 'bi-newspaper', ['page' => 'news'], 'ShowNewsPage'],
            ], 'uni'],
            ['adm_grp_uni', 'bi-stars', [
                [$l('pa_l_settings'), 'bi-sliders', ['page' => 'universe'], 'ShowUniversePage', 0, '', [
                    [$l('pa_nav_reset'), 'bi-arrow-counterclockwise', ['page' => 'reset'], 'ShowResetPage'],
                ]],
                [$l('pa_nav_rules'), 'bi-joystick', ['page' => 'gameSettings'], 'ShowGameSettingsPage'],
                [$l('mu_module'), 'bi-puzzle', ['page' => 'module'], 'ShowModulePage'],
                [$l('theme_adm_menu'), 'bi-palette', ['page' => 'theme'], 'ShowThemePage'],
            ], 'uni'],
            // filled by the premium packages
            ['adm_grp_config', 'bi-trophy', [], 'uni'],
            ['adm_grp_server', 'bi-hdd-network', [
                [$l('pa_l_settings'), 'bi-sliders', ['page' => 'server'], 'ShowServerPage'],
                [$l('adm_unis_title'), 'bi-stars', ['page' => 'universe', 'mode' => 'create'], 'ShowUniversePage'],
                [$l('sec_menu'), 'bi-shield-lock', ['page' => 'security'], 'ShowSecurityPage'],
                [$l('pa_nav_staff'), 'bi-person-badge', ['page' => 'staff'], $is_admin],
            ], 'global'],
            ['adm_grp_universe', 'bi-tools', [
                [$l('pa_nav_system'), 'bi-cpu', ['page' => 'infos'], 'ShowInfosPage'],
                [$l('mu_cronjob'), 'bi-alarm', ['page' => 'cronjob'], 'ShowCronjobPage'],
                [$l('bk_menu'), 'bi-cloud-check', ['page' => 'backup'], 'ShowBackupPage'],
                [$l('mu_logs'), 'bi-journal-text', ['page' => 'log'], 'ShowLogPage'],
            ], 'global'],
        ];

        // pages added by premium packages, into the section they name
        $place = ['mu_bots' => 'adm_grp_players', 'adm_grp_signin' => 'adm_grp_server'];
        foreach (Modules::fire('admin.nav') as $extra)
        {
            foreach ((array) $extra as $key => $items)
            {
                $key = $place[$key] ?? $key;
                foreach ($sections as &$section)
                {
                    if ($section[0] === $key)
                    {
                        $section[2] = array_merge($section[2], (array) $items);
                    }
                }
                unset($section);
            }
        }

        return $sections;
    }

    protected function printMessage(
        string $msg,
        $btns = null,
        $redirect = null,
        bool $full = true
    ): void {

        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $btns,
        ]);

        if (isset($redirect))
        {
            $this->tpl_obj->gotoside($redirect[0], $redirect[1]);
        }

        if (!$full)
        {
            $this->setWindow('popup');
        }

        $this->display('error.default.tpl');
    }

    protected function assign(array $array, bool $no_cache = true): void
    {
        $this->tpl_obj->assign_vars($array, $no_cache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        if ($this->getWindow() !== 'ajax')
        {
            $this->AssignPageData();
        }

        $this->assign([
            'lang'       => $LNG->getLanguage(),
            'REV'        => ASSET_REV,
            'scripts'    => $this->tpl_obj->jsscript,
            'execscript' => implode("\n", $this->tpl_obj->script),
            'basepath'   => PROTOCOL.HTTP_HOST.HTTP_BASE,
            'bodyclass'  => $this->getWindow(),
            'theme_style' => ThemeColor::style(Universe::getEmulated()),
            'premium_views' => Modules::views(),
            'adm_page_scope' => $this->page_scope,
            'adm_token' => self::token(),
            'adm_flash' => $_SESSION['adm_flash'] ?? null,
        ]);
        unset($_SESSION['adm_flash']);
        $help = $this->getWindow() === 'ajax' ? [] : AdminWiki::help(HTTP::_GP('page', 'overview'), HTTP::_GP('mode', ''));
        $this->assign(['adm_help' => $help, 'adm_help_data' => json_encode($help, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR)]);

        $this->assign([
            'LNG' => $LNG,
        ], false);

        $this->tpl_obj->display('extends:layout.'.$this->getWindow().'.tpl|'.$file);
        exit;
    }

    protected function sendJSON($data): void
    {
        echo json_encode($data);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        HTTP::redirectTo($url);
        exit;
    }
}
