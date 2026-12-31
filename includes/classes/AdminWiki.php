<?php

/**
 *  ultimateXnova
 *
 * The wiki of the admin centre: every page with its fields and what they do. The texts are in language/<language>/ADMINWIKI.php,
 * one list per page: '' is the page itself, everything else has the key used here. scripts/admin/help.js puts a question mark
 * beside each field of the open page.
 *
 * Key of a field:  name             the name of the input
 *                  list[*           every input whose name starts like this, one question mark for the whole group
 *                  a[*][b]          the same for a column of a table
 *                  mode|name        only in the form that is sent to this mode
 *                  name=value       the input with this value
 *                  !name            an action without a field, only in the wiki
 *
 * The second value of a section is the tab of the page, or a part of the address like 'mode=create'.
 *
 * A premium package adds its pages with premium/<name>/wiki.php: a list like PAGES with finished labels, '+page' => sections for a page of the game;
 * the texts are in premium/<name>/lang/wiki/<language>.php.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class AdminWiki
{
    /** page => [area, class, icon, title, sections]; section: [title, tab, key of the field => text key of its label] */
    private const PAGES = [
        'overview' => ['adm_cp_index', 'ShowOverviewPage', 'bi-speedometer2', 'adm_cp_index', []],
        'analytics' => ['adm_cp_index', 'ShowAnalyticsPage', 'bi-graph-up-arrow', 'an_menu', []],
        'players' => ['adm_grp_players', 'ShowPlayersPage', 'bi-person-lines-fill', 'pa_player', [
            ['pa_account', '', ['saveAccount|name' => 'adm_username', 'saveAccount|email' => 'pa_mail', 'saveAccount|email_2' => 'pa_mail_2', 'saveAccount|lang' => 'pa_lang', 'level[*' => 'pa_levels']],
            ['pa_state', '', ['flag=vacation' => 'pa_vacation', 'flag=verified' => 'pa_mail_ok', 'flag=twofa' => 'pa_twofa', 'flag=multi' => 'pa_multi_known', 'flag=leaving' => 'pa_leaving', 'flag=protect' => 'pa_protect']],
            ['pa_actions', '', ['ban|hours' => 'pa_ban', 'ban|reason' => 'pa_reason', 'ban|vacation' => 'pa_ban_vacation', 'message|text' => 'pa_message', 'darkmatter|amount' => 'tech.921', 'savePassword|password' => 'pa_password_new', '!signout' => 'pa_signout', 'delete|confirm' => 'pa_delete']],
            ['ipb_nav', 'mode=ips', ['banIp|ip' => 'ipb_address', 'banIp|hours' => 'pa_duration', 'banIp|reason' => 'pa_reason']],
            ['pa_nav_create', 'mode=create', ['createPlayer|name' => 'pa_player', 'createPlayer|email' => 'pa_mail', 'createPlayer|password' => 'pa_password', 'createPlayer|coords' => 'pa_coords', 'createPlayer|rank' => 'pa_rank', 'createPlanet|owner' => 'pa_planet', 'createPlanet|fields' => 'pa_fields', 'createMoon|coords' => 'pa_moon', 'createMoon|diameter' => 'pa_diameter']],
            ['pa_nav_multi', '', ['!multi' => 'pa_nav_multi', '!pending' => 'pa_nav_pending', '!everywhere' => 'pa_nav_everywhere']],
        ]],
        'giveaway' => ['adm_grp_players', 'ShowGiveawayPage', 'bi-gift', 'pa_nav_gifts', [
            ['pa_gift_for', '', ['planet' => 'pa_planets', 'moon' => 'pa_moons', 'home' => 'pa_gift_home', 'active' => 'pa_gift_active', 'bots' => 'pa_gift_bots', 'element_*' => 'pa_amount']],
        ]],
        'planets' => ['adm_grp_players', 'ShowPlanetsPage', 'bi-globe', 'pa_planets', [
            ['', '', ['e[*' => 'pa_p_build', 'metal' => 'pa_resources', 'debris_metal' => 'pa_s_debris', 'name' => 'pa_name', 'field_max' => 'pa_fields_max', 'diameter' => 'pa_diameter', 'queue' => 'pa_nav_reset', 'move|coords' => 'pa_move', 'confirm' => 'pa_delete']],
        ]],
        'alliances' => ['adm_grp_players', 'ShowAlliancesPage', 'bi-flag', 'pa_nav_alliances', [
            ['', '', ['name' => 'pa_name', 'tag' => 'pa_tag', 'owner' => 'pa_log_owner', 'web' => 'pa_web', 'about' => 'pa_about', 'save|text' => 'pa_internal', 'request' => 'pa_request', 'closed' => 'pa_closed', 'player' => 'pa_add', '!kick' => 'pa_kick', 'confirm' => 'pa_delete']],
        ]],
        'fleets' => ['adm_grp_players', 'ShowFleetsPage', 'bi-send', 'pa_fleets', [['', '', ['!lock' => 'cronjob_lock']]]],
        'support' => ['adm_grp_communication', 'ShowSupportPage', 'bi-life-preserver', 'pa_nav_support', [['', '', ['message' => 'pa_answer', '!close' => 'ti_close']]]],
        'messagelist' => ['adm_grp_communication', 'ShowMessageListPage', 'bi-envelope-open', 'se_messages', []],
        'news' => ['adm_grp_communication', 'ShowNewsPage', 'bi-newspaper', 'mu_news', [
            ['', '', ['title[*' => 'nws_content', 'category' => 'nws_category', 'scope' => 'nws_scope', 'style' => 'nws_style', 'on_login' => 'nws_on_login']],
        ]],
        'universe' => ['adm_grp_uni', 'ShowUniversePage', 'bi-sliders', 'pa_l_settings', []],
        'reset' => ['adm_grp_uni', 'ShowResetPage', 'bi-arrow-counterclockwise', 'pa_nav_reset', []],
        'gameSettings' => ['adm_grp_uni', 'ShowGameSettingsPage', 'bi-joystick', 'pa_nav_rules', [
            ['', 'build', ['v[*][cost901]' => 'pa_resources', 'v[*][cost911]' => 'tech.911', 'v[*][cost921]' => 'tech.921', 'v[*][factor]' => 'pa_g_factor', 'v[*][max_level]' => 'pa_g_max_level']],
            ['', 'fleet', ['v[*][attack]' => 'pa_g_attack', 'v[*][defend]' => 'pa_g_defend', 'v[*][capacity]' => 'pa_g_capacity',
                'v[*][speed1]' => 'pa_g_speed1', 'v[*][speed2]' => 'pa_g_speed2', 'v[*][consumption1]' => 'pa_g_consumption1', 'v[*][consumption2]' => 'pa_g_consumption2']],
            ['', '', ['!rapidfire' => 'pa_g_rapidfire', '!require' => 'pa_g_require', '!defaults' => 'pa_g_defaults']],
        ]],
        'module' => ['adm_grp_uni', 'ShowModulePage', 'bi-puzzle', 'mu_module', []],
        'theme' => ['adm_grp_uni', 'ShowThemePage', 'bi-palette', 'theme_adm_menu', [
            ['', '', ['theme_color' => 'theme_adm_color', 'login_same' => 'theme_adm_login', 'theme_user_choice' => 'theme_adm_players', 'reset_players' => 'theme_adm_reset', 'theme_bg' => 'theme_adm_bg', 'theme_bg_file' => 'theme_adm_bg_upload']],
        ]],
        'server' => ['adm_grp_server', 'ShowServerPage', 'bi-sliders', 'pa_l_settings', []],
        'unis' => ['adm_grp_server', 'ShowUniversePage', 'bi-stars', 'adm_unis_title', [['', '', ['uni_name[*' => 'se_uni_name', '!create' => 'mu_create_universe']]], 'universe&mode=create'],
        'security' => ['adm_grp_server', 'ShowSecurityPage', 'bi-shield-lock', 'sec_menu', [
            ['sec_rules', '', ['pw_min_len' => 'sec_min_len', 'pw_mixed' => 'sec_mixed', 'pw_common' => 'sec_common', 'max_failures' => 'sec_max_fail', 'lock_minutes' => 'sec_lock_minutes', 'twofa_players' => 'sec_twofa_players', 'twofa_staff' => 'sec_twofa_staff', '!unlock' => 'sec_unlock_all']],
            ['sec_mail', '', ['mail_active' => 'sec_mail_active', 'mail_use' => 'sec_mail_use', 'smtp_host' => 'sec_smtp_host', 'smtp_port' => 'sec_smtp_port', 'smtp_ssl' => 'sec_smtp_ssl', 'smtp_user' => 'sec_smtp_user', 'smtp_pass' => 'sec_smtp_pass', 'smtp_sendmail' => 'sec_smtp_from', '!test' => 'sec_test_mail']],
        ]],
        'staff' => ['adm_grp_server', 'ShowStaffPage', 'bi-person-badge', 'pa_nav_staff', [['', '', ['level' => 'pa_rank', 'r[*' => 'pa_nav_staff', '!remove' => 'pa_staff_remove']]]],
        'infos' => ['adm_grp_universe', 'ShowInfosPage', 'bi-cpu', 'pa_nav_system', [['', '', ['!cache' => 'pa_y_cache', '!stats' => 'pa_y_stats']]]],
        'cronjob' => ['adm_grp_universe', 'ShowCronjobPage', 'bi-alarm', 'mu_cronjob', [
            ['', '', ['name' => 'cronjob_name', 'class' => 'pa_c_class', 'min' => 'pa_c_times', 'dow' => 'cronjob_dow', '!release' => 'pa_c_release']],
            ['pa_c_class', '', ['!StatisticCronjob' => '=StatisticCronjob', '!DailyCronjob' => '=DailyCronjob', '!CleanerCronjob' => '=CleanerCronjob', '!InactiveMailCronjob' => '=InactiveMailCronjob', '!ReferralCronjob' => '=ReferralCronjob', '!BackupCronjob' => '=BackupCronjob', '!DumpCronjob' => '=DumpCronjob']],
        ]],
        'backup' => ['adm_grp_universe', 'ShowBackupPage', 'bi-cloud-check', 'bk_menu', [
            ['bk_schedule', '', ['interval_hours' => 'bk_interval', 'keep_local' => 'bk_keep', '!run' => 'bk_run_now']],
            ['bk_target_sftp', '', ['sftp_active' => 'bk_use_target', 'sftp_protocol' => 'bk_protocol', 'sftp_port' => 'bk_port', 'sftp_host' => 'bk_host', 'sftp_user' => 'bk_user', 'sftp_pass' => 'bk_pass', 'sftp_path' => 'bk_path', 'sftp_hostkey' => 'bk_hostkey']],
            ['bk_target_s3', '', ['s3_active' => 'bk_use_target', 's3_endpoint' => 'bk_s3_endpoint', 's3_region' => 'bk_s3_region', 's3_bucket' => 'bk_s3_bucket', 's3_prefix' => 'bk_s3_prefix', 's3_key' => 'bk_s3_key', 's3_secret' => 'bk_s3_secret']],
            ['bk_target_dav', '', ['dav_active' => 'bk_use_target', 'dav_url' => 'bk_dav_url', 'dav_user' => 'bk_user', 'dav_pass' => 'bk_pass']],
        ]],
        'log' => ['adm_grp_universe', 'ShowLogPage', 'bi-journal-text', 'mu_logs', []],
    ];

    /** fields of the settings pages that are explained together: pattern => key */
    private const TOGETHER = ['/^planet_\d+_field_/' => 'planet_sizes', '/^expedition_min_darkmatter_/' => 'dm_finds', '/^(?!darkmatter|quick)\w+_start$/' => 'start_equipment'];

    private static function label(string $key): string
    {
        global $LNG;
        if ($key === '' || $key[0] === '=')
        {
            return substr($key, 1);
        }

        return str_starts_with($key, 'tech.') ? $LNG['tech'][(int) substr($key, 5)] : (string) ($LNG[$key] ?? $key);
    }

    /** [title, tab, [[key, name of the input, label]]] for a page with a list of settings */
    private static function settings(string $class): array
    {
        require_once 'includes/pages/adm/'.$class.'.php';
        $out = [];
        $seen = [];
        foreach ($class::fields() as [$tab, , $title, $panels])
        {
            $rows = [];
            foreach ($panels as $panel)
            {
                foreach ($panel[1] as $field)
                {
                    $key = $field[0];
                    foreach (self::TOGETHER as $pattern => $name)
                    {
                        $key = preg_match($pattern, $key) ? $name : $key;
                    }
                    // the group has its question mark at the title of its first panel
                    $rows[$key] ??= $key === $field[0] ? [$key, 's['.$key.']', $field[2]] : [$key, 's['.$field[0].'*', $key === 'start_equipment' ? $title : $panel[0]];
                }
            }
            // a group spread over several tabs is explained once
            $rows = array_diff_key($rows, $seen);
            $seen += array_intersect_key($rows, array_flip(self::TOGETHER));
            $out[] = [$title, $tab, array_values($rows)];
        }

        return $out;
    }

    private static function modules(): array
    {
        global $LNG;
        $out = [];
        foreach (Modules::catalogue(Config::get(Universe::getEmulated()), $LNG) as $group => $list)
        {
            $rows = [];
            foreach ($list as $id => $module)
            {
                foreach (isset($module['bundle']) ? $module['children'] : [$id => $module] as $key => $one)
                {
                    if ($one['installed'])
                    {
                        $rows[] = [(string) $key, 'module['.$key.']', $one['name']];
                    }
                }
            }
            $out[] = [self::label('mod_group_'.$group), '', $rows];
        }

        return $out;
    }

    /** What the installed packages bring along: [pages, texts] */
    private static function packages(): array
    {
        global $LNG;
        $pages = $texts = [];
        foreach (array_unique(array_column(Modules::packages(), 'dir')) as $dir)
        {
            if (!is_file($dir.'wiki.php'))
            {
                continue;
            }
            foreach ((array) (require $dir.'wiki.php') as $page => $def)
            {
                $pages[$page] = $page[0] === '+' ? array_merge($pages[$page] ?? [], $def) : $def;
            }
            $own = $dir.'lang/wiki/'.basename($LNG->getLanguage()).'.php';
            $said = is_file($own) ? (array) (require $own) : [];
            foreach ((array) (require $dir.'lang/wiki/en.php') as $page => $list)
            {
                $texts[$page] = ($said[$page] ?? []) + $list + ($texts[$page] ?? []);
            }
        }

        return [$pages, $texts];
    }

    /**
     * The pages this staff member may open, or one of them.
     *
     * @return array<string, array{area: string, icon: string, title: string, text: string, url: string, sections: array}>
     */
    public static function pages(string $only = ''): array
    {
        global $LNG;
        $LNG->includeData(['ADMINWIKI']);
        [$more, $texts] = self::packages();
        $out = [];
        foreach (self::PAGES + $more as $page => $def)
        {
            if ($page[0] === '+' || ($only !== '' && $page !== $only) || !AbstractAdminPage::mayOpen($def[1]))
            {
                continue;
            }
            [$area, , $icon, $title, $sections] = $def;
            $core = isset(self::PAGES[$page]);
            if ($page === 'universe' || $page === 'server')
            {
                $sections = self::settings($def[1]);
            }
            elseif ($page === 'module')
            {
                $sections = self::modules();
            }
            elseif ($page === 'reset')
            {
                require_once 'includes/pages/adm/ShowResetPage.php';
                $sections = array_map(static fn (array $group): array => [$group['label'], '', array_map(static fn (string $key, string $name): array => [$key, 'do[]='.$key, $name], array_keys($group['options']), $group['options'])], ShowResetPage::groups());
            }
            else
            {
                foreach ($sections as &$section)
                {
                    $rows = [];
                    foreach ($section[2] as $key => $label)
                    {
                        $rows[] = [(string) $key, (string) $key, $core ? self::label($label) : $label];
                    }
                    $section = [$core ? self::label($section[0]) : $section[0], $section[1], $rows];
                }
                unset($section);
            }
            foreach ($more['+'.$page] ?? [] as [$name, $tab, $rows])
            {
                $sections[] = [$name, $tab, array_map(static fn (string $key, string $label): array => [$key, $key, $label], array_keys($rows), $rows)];
            }
            $said = ($LNG['aw_'.$page] ?? []) + ($texts[$page] ?? []);
            $address = 'admin.php?page='.($def[5] ?? $page);
            foreach ($sections as &$section)
            {
                $section = ['title' => $section[0], 'entries' => array_map(static fn (array $row): array => [
                    'id'    => self::anchor($page, $row[0]),
                    'field' => $row[1][0] === '!' ? '' : $row[1],
                    'label' => trim(strip_tags(html_entity_decode($row[2], ENT_QUOTES, 'UTF-8'))),
                    'text'  => (string) ($said[$row[0]] ?? ''),
                    'url'   => $address.($section[1] === '' ? '' : (str_contains($section[1], '=') ? '&' : '&t=').$section[1]).($row[1][0] === '!' ? '' : '&f='.rawurlencode($row[1])),
                ], $section[2])];
            }
            unset($section);
            $out[$page] = ['area' => self::label($area), 'icon' => $icon, 'title' => $core ? self::label($title) : $title, 'text' => (string) ($said[''] ?? ''), 'url' => $address, 'sections' => $sections];
        }

        return $out;
    }

    public static function anchor(string $page, string $key = ''): string
    {
        return $page.($key === '' ? '' : '-'.trim(preg_replace('/[^\w]+/', '-', $key), '-'));
    }

    /** For the open page: its place in the wiki and its fields, for scripts/admin/help.js; [] without an entry */
    public static function help(string $page, string $mode): array
    {
        global $LNG;
        $page = $page === 'universe' && $mode === 'create' ? 'unis' : $page;
        $found = $page === '' ? [] : self::pages($page);
        if ($found === [])
        {
            return [];
        }
        $fields = [];
        foreach ($found[$page]['sections'] as $section)
        {
            foreach ($section['entries'] as $entry)
            {
                if ($entry['field'] !== '' && $entry['text'] !== '')
                {
                    $fields[] = [$entry['field'], $entry['label'], $entry['text'], $entry['id']];
                }
            }
        }

        return ['page' => self::anchor($page), 'fields' => $fields, 'more' => $LNG['aw_more'], 'help' => $LNG['aw_what'], 'close' => $LNG['aw_close']];
    }
}
