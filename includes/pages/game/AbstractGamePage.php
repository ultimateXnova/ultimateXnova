<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

abstract class AbstractGamePage
{
    /**
     * reference of the template object
     * @var template
     */
    protected template $tpl_obj;

    /**
     * reference of the template object
     * @var ResourceUpdate
     */
    protected ResourceUpdate $eco_obj;
    protected string $window;
    protected bool $disable_eco_system = false;

    protected function __construct()
    {
        if (!AJAX_REQUEST)
        {
            $this->setWindow('full');
            if (!$this->disable_eco_system)
            {
                Away::collect();
                $this->eco_obj = new ResourceUpdate();
                $this->eco_obj->CalcResource();
            }
            $this->initTemplate();
        }
        else
        {
            $this->setWindow('ajax');
        }
    }

    /**
     * One thing offered at a fitting moment (shared.ask.tpl); the browser remembers a "not now".
     * Notifications: something takes a while or an attack is on; an alliance: on the overview, once the start is done.
     */
    private function ask(bool $attacked): array
    {
        global $USER, $PLANET;

        if (!empty($USER['is_bot']) || Onboarding::state($USER) !== Onboarding::DONE)
        {
            return [];
        }
        require_once 'includes/classes/PushService.php';
        $asks = [];
        $long = max((int) $PLANET['b_building'], (int) $USER['b_tech']) - TIMESTAMP >= 600;
        if (($attacked || $long) && !isset($_COOKIE['ngAsk_push']) && PushService::available() && PushService::devices((int) $USER['id']) === 0)
        {
            $asks[] = ['key' => $attacked ? 'push-attack' : 'push-build'];
        }
        if (HTTP::_GP('page', 'overview') === 'overview' && !isset($_COOKIE['ngAsk_ally']) && (int) $USER['ally_id'] === 0 && isModuleAvailable(MODULE_ALLIANCE) && !FirstSteps::early($USER)
            && featureLockedLevel($USER, 'ally_join') === 0
            && (int) Database::get()->selectSingle('SELECT COUNT(*) AS c FROM %%ALLIANCE_REQUEST%% WHERE user_id = :id;', [':id' => (int) $USER['id']], 'c') === 0)
        {
            $points = (float) Database::get()->selectSingle('SELECT total_points FROM %%USER_POINTS%% WHERE id_owner = :id;', [':id' => (int) $USER['id']], 'total_points');
            $list = array_slice(AllianceFinder::suggest(AllianceFinder::all((int) $USER['universe']), (string) $USER['lang'], $points), 0, 3);
            if ($list !== [])
            {
                $asks[] = ['key' => 'ally', 'list' => array_map([AllianceFinder::class, 'view'], $list)];
            }
        }

        return $asks;
    }

    protected function GetFleets(): array
    {
        global $USER, $PLANET;

        if (empty($USER)
            || empty($PLANET))
        {
            return [];
        }

        require_once 'includes/classes/FlyingFleetsTable.php';
        $fleet_table_obj = new FlyingFleetsTable();
        $fleet_table_obj->setUser($USER['id']);
        $fleet_table_obj->setPlanet($PLANET['id']);
        return $fleet_table_obj->renderTable();
    }

    // one card per fleet: the separate events (outward, holding, return) become the steps of a timeline
    protected function fleetGroups(array $events): array
    {
        global $LNG, $USER;
        $groups = [];
        foreach ($events as $e)
        {
            if (!isset($e['id']) || isset($groups[$e['id']])) { continue; }
            $hold = $e['t_stay'] > $e['t_arrive'];
            $now = TIMESTAMP;
            $clock = function (int $t) use ($USER, $now) {
                return _date(abs($t - $now) < 20 * 3600 ? 'H:i' : 'd.m. H:i', $t, $USER['timezone'] ?? null);
            };
            $from = $e['from']; $to = $e['to'];
            $steps = [['icon' => 'bi-rocket-takeoff', 'label' => $LNG['fc_step_start'], 'where' => $from, 't' => $e['t_send']]];
            $steps[] = $e['turned']
                ? ['icon' => 'bi-arrow-counterclockwise', 'label' => $LNG['fc_step_turn'], 'where' => null, 't' => $e['t_stay']]
                : ['icon' => 'bi-geo-alt', 'label' => $LNG['fc_step_arrive'], 'where' => $to, 't' => $e['t_arrive']];
            if ($hold && $e['has_return']) { $steps[] = ['icon' => 'bi-hourglass-split', 'label' => $LNG['fc_step_hold'], 'where' => $to, 't' => $e['t_stay']]; }
            if ($e['has_return']) { $steps[] = ['icon' => 'bi-house', 'label' => $LNG['fc_step_back'], 'where' => $from, 't' => $e['t_back']]; }
            $rest = [];
            foreach ($steps as $k => $st)
            {
                $steps[$k]['clock'] = $clock($st['t']);
                $rest[] = $st['t'] - $now;
            }
            $phase = $now < $e['t_arrive'] && !$e['turned'] ? 0 : (($hold && $now < $e['t_stay']) ? 2 : 1);
            $e['steps'] = $steps;
            $e['rests'] = implode(',', $rest);
            $e['phase'] = $phase;
            $e['returnable'] = $e['returnable'] && $phase != 1 && $e['state'] != 1;
            $groups[$e['id']] = $e;
        }
        return array_values($groups);
    }

    protected function initTemplate(): void
    {
        if (isset($this->tpl_obj))
        {
            return;
        }

        $this->tpl_obj = new template();
        list($tpl_dir) = $this->tpl_obj->getTemplateDir();

        $this->tpl_obj->setTemplateDir($tpl_dir. '/game');
    }

    protected function setWindow(string $window): void
    {
        $this->window = $window;
    }

    protected function getWindow(): string
    {
        return $this->window;
    }

    /** the facts of this universe for the footer panel: [icon, label, value] */
    private function universeInfo($config): array
    {
        global $LNG;
        $x = static fn ($v) => '×'.pretty_number($v);
        $rows = [
            'speed' => [
                ['bi-speedometer2', $LNG['si_t_game'], $x($config->game_speed / 2500)],
                ['bi-rocket-takeoff', $LNG['si_t_fleet'], $x($config->fleet_speed / 2500)],
                ['bi-gear-wide-connected', $LNG['si_t_prod'], $x($config->resource_multiplier)],
                ['bi-box-seam', $LNG['si_t_storage'], $x($config->storage_multiplier)],
            ],
            'rules' => [
                ['bi-grid-3x3-gap', $LNG['si_size'], sprintf($LNG['si_size_val'], (int) $config->max_galaxy, (int) $config->max_system)],
                ['bi-recycle', $LNG['si_debris'], sprintf($LNG['si_debris_val'], (int) $config->debris_percentage_fleet, (int) $config->debris_percentage_defense)],
                ['bi-moon-stars', $LNG['si_moon'], sprintf($LNG['si_moon_val'], (int) $config->moon_chance)],
                ['bi-shield-check', $LNG['si_noob'], (int) $config->noob_protection === 1
                    ? sprintf($LNG['si_noob_val'], pretty_number((int) $config->noob_protection_max_points), (int) $config->noob_protection_multiplier)
                    : $LNG['si_off']],
            ],
        ];
        return $rows;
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

    protected function getCronjobsTodo(): void
    {
        require_once 'includes/classes/Cronjob.php';

        $this->assign([
            'cronjobs' => Cronjob::getNeedTodoExecutedJobs(),
        ]);
    }

    /** For the top bar: today's streak, today's and tomorrow's amount (or null when the bonus is off) */
    private function dailyBonusInfo(): ?array
    {
        global $USER;

        $config = Config::get();
        $base = (int) ($config->daily_bonus_dm ?? 0);
        if ($base < 1 || empty($USER['id']) || !isset($USER['daily_bonus_day'])) {
            return null;
        }
        $max = max(1, (int) $config->daily_bonus_streak_max);
        $step = (int) $config->daily_bonus_streak_dm;
        $streak = max(1, (int) $USER['daily_bonus_streak']);

        // the whole streak ladder: days already collected, today, and the ones still ahead
        $days = [];
        for ($d = 1; $d <= $max; $d++) {
            $days[] = ['day' => $d, 'amount' => pretty_number($base + ($d - 1) * $step), 'state' => $d < $streak ? 'done' : ($d === $streak ? 'today' : 'open')];
        }

        return ['streak' => $streak, 'max' => $max, 'today' => pretty_number($base + ($streak - 1) * $step),
            'next' => pretty_number($base + (min($max, $streak + 1) - 1) * $step), 'days' => $days];
    }

    // dark matter for the first visit of a day; consecutive days raise it up to the streak cap
    private function grantDailyBonus(): void
    {
        global $USER, $config;

        $base = (int) ($config->daily_bonus_dm ?? 0);
        if ($base < 1 || !empty($USER['is_bot']) || !isset($USER['daily_bonus_day'])) {
            return;
        }
        $today = (int) date('Ymd', TIMESTAMP);
        if ((int) $USER['daily_bonus_day'] === $today) {
            return;
        }
        $yesterday = (int) date('Ymd', TIMESTAMP - 86400);
        $max = max(1, (int) $config->daily_bonus_streak_max);
        $streak = (int) $USER['daily_bonus_day'] === $yesterday ? min($max, (int) $USER['daily_bonus_streak'] + 1) : 1;
        $amount = $base + ($streak - 1) * (int) $config->daily_bonus_streak_dm;

        // the day check in the WHERE makes a second tab on the same day grant nothing
        $db = Database::get();
        $db->update('UPDATE %%USERS%% SET darkmatter = darkmatter + :dm, daily_bonus_day = :day, daily_bonus_streak = :streak
            WHERE id = :id AND daily_bonus_day <> :day;', [':dm' => $amount, ':day' => $today, ':streak' => $streak, ':id' => $USER['id']]);
        if ((int) $db->rowCount() < 1) {
            return;
        }
        $USER['darkmatter'] += $amount;
        $USER['daily_bonus_day'] = $today;
        $USER['daily_bonus_streak'] = $streak;
        $this->assign(['ngDailyBonus' => [
            'amount' => pretty_number($amount),
            'streak' => $streak,
            'max'    => $max,
            'next'   => pretty_number($base + (min($max, $streak + 1) - 1) * (int) $config->daily_bonus_streak_dm),
        ]]);
    }

    protected function getNavigationData(): void
    {
        global $PLANET, $LNG, $USER, $RESOURCE, $RESLIST, $config;

        $planet_select = [];

        if ($USER['bana'] == 1)
        {
            echo "You received a Ban. If you think this is a mistake, 
            write on our <a href='".DISCORD_URL."'>discord</a>";
            die();
        }

        if (!isset($USER['PLANETS']))
        {
            $USER['PLANETS'] = getPlanets($USER);
        }

        $this->grantDailyBonus();
        // premium packages check goals once per full page (achievements, objectives ...)
        Modules::fire('game.load');
        // a recruited player who reached the level: the recruiter gets the bonus
        if ((int) ($USER['ref_bonus'] ?? 0) === 1)
        {
            Referral::check($USER);
        }

        foreach ($USER['PLANETS'] as $c_planet)
        {
            $planet_select[$c_planet['id']] = $c_planet['name'] .
            (($c_planet['planet_type'] == 3) ?
            " (" . $LNG['fcm_moon'] . ")" :
            "") .
            " [" .
            $c_planet['galaxy'] . ":" .
            $c_planet['system'] . ":" .
            $c_planet['planet'] . "]";
        }

        $resource_table = [];
        $resource_speed = $config->resource_multiplier;
        foreach ($RESLIST['resstype'][1] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['current'] = $PLANET[$RESOURCE[$c_id]];
            $resource_table[$c_id]['max'] = $PLANET[$RESOURCE[$c_id].'_max'];

            if ($USER['vacation_mode'] == 1
                || $PLANET['planet_type'] != 1)
            {
                $resource_table[$c_id]['production'] = $PLANET[$RESOURCE[$c_id].'_perhour'];
            }
            else
            {
                $resource_table[$c_id]['production'] = $PLANET[$RESOURCE[$c_id].'_perhour']
                + $config->{$RESOURCE[$c_id].'_basic_income'} * $resource_speed;
            }
        }

        foreach ($RESLIST['resstype'][2] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['used'] = $PLANET[$RESOURCE[$c_id].'_used'];
            $resource_table[$c_id]['max'] = $PLANET[$RESOURCE[$c_id]];
        }

        foreach ($RESLIST['resstype'][3] as $c_id)
        {
            $resource_table[$c_id]['name'] = $RESOURCE[$c_id];
            $resource_table[$c_id]['current'] = $USER[$RESOURCE[$c_id]];
        }

        $commit = '';
        $commit_short = '';
        if (file_exists('.git/FETCH_HEAD'))
        {
            $commit = explode('	', file_get_contents('.git/FETCH_HEAD'))[0];
            $commit_short = substr($commit, 0, 7);
        }

        $avatar = 'styles/resource/images/user.png';
        if (Session::load()->data !== null)
        {
            try
            {
                $avatar = json_decode(Session::load()->data->account->json_metadata)->profile->profile_image;
            }
            catch (Exception $e)
            {
            }
        }

        // red alert: hostile attacks on their way to one of the player's planets
        $ng_alarm = (int) Database::get()->selectSingle('SELECT COUNT(*) AS n FROM %%FLEETS%% WHERE fleet_target_owner = :u AND fleet_owner != :u
            AND fleet_mess = 0 AND fleet_mission IN (1, 2, 9, 10) AND fleet_start_time > :now'.Modules::fleetFilter('fleet_id').';', [':u' => $USER['id'], ':now' => TIMESTAMP], 'n');

        $this->assign([
            'planet_select'    => $planet_select,
            'new_message'      => $USER['messages'],
            'new_reports'      => max(0, (int) ($USER['reports_unread'] ?? 0) - CommandCenter::$marked),
            'new_attacks'      => max(0, (int) ($USER['attacks_unread'] ?? 0) - CommandCenter::$markedAttacks),
            'ng_alarm'         => $ng_alarm,
            'commit'           => $commit,
            'commit_short'     => $commit_short,
            'vacation'         => $USER['vacation_mode'] ? _date($LNG['php_tdformat'], $USER['vacation_until'], $USER['timezone']) : false,
            'delete'           => $USER['delete_mode'] ? sprintf($LNG['tn_delete_mode'], _date($LNG['php_tdformat'], AccountRemoval::due(), $USER['timezone'])) : false,
            'ng_guest'         => Accounts::isGuest($USER) && !FirstSteps::early($USER),
            'ng_ask'           => $this->ask($ng_alarm > 0 || (int) ($USER['attacks_unread'] ?? 0) > 0),
            'ng_first'         => FirstSteps::card($USER, $PLANET, HTTP::_GP('page', 'overview')),
            'darkmatter'       => $USER['darkmatter'],
            'current_pid'      => $PLANET['id'],
            'current_pname'    => $PLANET['name'],
            'image'            => $PLANET['image'],
            'username'         => $USER['username'],
            'avatar'           => $avatar,
            'resource_table'   => $resource_table,
            'shortly_number'   => 1,
            'closed'           => $config->game_disable,
            'has_board'        => filter_var($config->forum_url, FILTER_VALIDATE_URL),
            'has_admin_access' => !empty(Session::load()->adminAccess),
            'has_gate'         => $PLANET[$RESOURCE[43]] > 0,
            'discord_url'      => DISCORD_URL,
            //overwrite messages, to do : delete from other pages
            'messages' => ($USER['messages'] > 0) ? (($USER['messages'] == 1) ? $LNG['ov_have_new_message'] : "(" . $USER['messages'] . ")") : false,
        ]);
    }

    protected function AssignPageData(): void
    {
        global $USER, $config, $PLANET, $LNG;

        if ($this->getWindow() === 'full')
        {
            $this->getNavigationData();
            $this->getCronjobsTodo();
        }

        $date_time_server = new DateTime("now");
        if (isset($USER['timezone']))
        {
            try
            {
                $date_time_user = new DateTime("now", new DateTimeZone($USER['timezone']));
            }
            catch (Exception $e)
            {
                $date_time_user = $date_time_server;
            }
        }
        else
        {
            $date_time_user = $date_time_server;
        }

        // TODO: this is not good...
        $all_planets = $all_moons = [];
        if (!empty($USER['PLANETS']))
        {
            foreach ($USER['PLANETS'] as $c_planet)
            {
                if (!empty($c_planet['b_building'])
                    && $c_planet['b_building'] > TIMESTAMP)
                {
                    $queue = unserialize($c_planet['b_building_id']);
                    $build_planet = $LNG['tech'][$queue[0][0]] .
                    " (" .
                    $queue[0][1] .
                    ")<br><span style=\"color:#7F7F7F;\">(" .
                    pretty_time($queue[0][3] - TIMESTAMP) .
                    ")</span>";
                }
                else
                {
                    $build_planet = $LNG['ov_free'];
                }

                if ($c_planet['planet_type'] == 3)
                {

                    $all_moons[] = [
                        'id'            => $c_planet['id'],
                        'name'          => (strlen($c_planet['name']) >= 12) ? substr($c_planet['name'], 0, 12) . ".." : $c_planet['name'],
                        'image'         => $c_planet['image'],
                        'build'         => $build_planet,
                        'galaxy'        => $c_planet['galaxy'],
                        'system'        => $c_planet['system'],
                        'planet'        => $c_planet['planet'],
                        'selected'      => ($c_planet['id'] == $PLANET['id']) ? true : false,
                        'field_current' => $c_planet['field_current'],
                        'field_max'     => $c_planet['field_max'],
                        'diameter'      => pretty_number($c_planet['diameter']) . " km",
                        'temp_min'      => $c_planet['temp_min'] . " °C",
                        'temp_max'      => $c_planet['temp_max'] . " °C",
                    ];

                }
                else
                {

                    $all_planets[] = [
                        'id'   => $c_planet['id'],
                        'name' => (strlen($c_planet['name']) >= 12) ?
                                   substr($c_planet['name'], 0, 12) . ".." :
                                   $c_planet['name'],
                        'image'         => $c_planet['image'],
                        'build'         => $build_planet,
                        'galaxy'        => $c_planet['galaxy'],
                        'system'        => $c_planet['system'],
                        'planet'        => $c_planet['planet'],
                        'selected'      => ($c_planet['id'] == $PLANET['id']) ? true : false,
                        'field_current' => $c_planet['field_current'],
                        'field_max'     => $c_planet['field_max'],
                        'diameter'      => pretty_number($c_planet['diameter']) . " km",
                        'temp_min'      => $c_planet['temp_min'] . " °C",
                        'temp_max'      => $c_planet['temp_max'] . " °C",
                        'id_moon'       => $c_planet['id_moon'],
                    ];

                }

            }
        }

        // NOTE: add moon array inside planet array

        foreach ($all_planets as &$c_planet)
        {
            if ($c_planet['id_moon'] == 0)
            {
                continue;
            }

            foreach ($all_moons as $c_moon)
            {
                if ($c_moon['id'] == $c_planet['id_moon'])
                {
                    $c_planet['moonInfo'][] = $c_moon;
                }
            }
        }
        unset($c_planet);

        $fleet_events = $this->GetFleets();

        $this->assign([
            'vmode'                 => $USER['vacation_mode'],
            'authlevel'             => $USER['authlevel'],
            'userID'                => $USER['id'],
            'bodyclass'             => $this->getWindow(),
            'bg_img'                => (string) ($USER['bg_img'] ?? ''),
            // no own background picture: the open space with the main planet from the login fly-out, live in 3D
            'space3d'               => !$this->plainView() && ThemeColor::uses3d(0, $USER),
            'space_home'            => ThemeColor::uses3d(0, $USER) ? json_encode(PlanetLook::home((int) $USER['id'])) : '',
            'game_name'             => $config->game_name,
            'uni_name'              => $config->uni_name,
            'uni_info'              => $this->universeInfo($config),
            'ga_active'             => $config->ga_active,
            'ga_key'                => $config->ga_key,
            'debug'                 => $config->debug,
            'VERSION'               => $config->version,
            'date'                  => explode("|", date('Y\|n\|j\|G\|i\|s\|Z', TIMESTAMP)),
            'is_player_card_active' => isModuleAvailable(MODULE_PLAYERCARD),
            'REV'                   => ASSET_REV,
            'Offset'                => $date_time_user->getOffset() - $date_time_server->getOffset(),
            'queryString'           => $this->getQueryString(),
            'page'                  => HTTP::_GP('page', ''),
            'mode'                  => HTTP::_GP('mode', ''),
            'servertime'            => _date("M D d H:i:s", TIMESTAMP, $USER['timezone']),
            'all_planets'           => $all_planets,
            'fleets'                => $fleet_events,
            'fleet_groups'          => $this->fleetGroups($fleet_events),
            'attack_listen_time'    => ATTACK_LISTEN_TIME,
        ]);
    }

    protected function printMessage(
        string $msg,
        array $redirect_buttons = [],
        array $redirect = [],
        bool $full = true
    ): void {
        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $redirect_buttons,
        ]);

        if (!empty($redirect))
        {
            $this->tpl_obj->gotoside($redirect[0], $redirect[1]);
        }

        if (!$full)
        {
            $this->setWindow('popup');
        }

        $this->display('error.default.tpl');
    }

    protected function save(): void
    {
        if (isset($this->eco_obj))
        {
            $this->eco_obj->SavePlanetToDB();
        }
    }

    protected function assign(array $array, bool $not_cache = true): void
    {
        $this->initTemplate(); // error pages of ajax calls come before the page set it up
        $this->tpl_obj->assign_vars($array, $not_cache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        $this->save();

        if ($this->getWindow() !== 'ajax')
        {
            $this->AssignPageData();
        }

        $session = Session::load();
        $chat_l10n = [];
        foreach (['room_global', 'room_uni', 'room_ally', 'room_dm', 'placeholder', 'send', 'report', 'report_reason', 'block_user', 'block_sure', 'blocked_done', 'blocked', 'unblock',
            'reported', 'delete', 'deleted', 'purge', 'purge_sure', 'mute', 'mute_minutes', 'mute_reason', 'muted_done', 'unmute', 'dm_new',
            'dm_search', 'dm_none', 'back', 'empty', 'block_unverified', 'block_guest', 'guest_go', 'block_muted', 'block_disabled', 'block_level', 'verify_send',
            'verify_sent', 'err_rate', 'err_repeat', 'err_empty', 'err_recipient', 'err_mail', 'censored', 'title', 'you', 'channels', 'dms', 'react_up', 'react_heart', 'react_wow', 'react_down', 'react_laugh', 'react', 'quote', 'thread_start', 'threads', 'replies', 'group_new', 'group_name', 'members', 'group_add', 'group_leave', 'group_out', 'group_open', 'group_invite', 'accept', 'decline', 'rename', 'err_group', 'smaller', 'newest', 'fullscreen', 'translate', 'tr_load', 'tr_same', 'tr_again', 'tr_fail', 'tr_size', 'tr_get'] as $key)
        {
            $chat_l10n[$key] = $LNG['chat_'.$key] ?? $key;
        }
        $this->assign([
            'bot_control' => !empty($session->impersonatorId),
            'chat_l10n'   => json_encode($chat_l10n),
        ]);

        $daily = $this->dailyBonusInfo();
        $topbar = Modules::html('game.topbar', $daily);

        $this->assign([
            'lang'       => $LNG->getLanguage(),
            'dpath'      => './styles/theme/nextgen/',
            'theme_style' => ThemeColor::style(0, $GLOBALS['USER'] ?? null),
            // the 3D scenes stay away when the player switched them off; the 2D views take their place
            'premium_views' => ThemeColor::no3d() || $this->plainView() ? array_diff_key(Modules::views(), ['base_view' => 1, 'hangar' => 1, 'lab' => 1, 'galaxy_system' => 1]) : Modules::views(),
            'no3d'        => ThemeColor::no3d() || $this->plainView(),
            // premium modules add styles and scripts to <head> (stealth mode)
            'head_extra'  => Modules::html('game.head', $GLOBALS['USER'] ?? []),
            // extra menu entries from premium modules: [page, icon, label, badge]
            'nav_extra'   => array_merge([], ...array_values(array_filter(Modules::fire('game.nav'), 'is_array'))),
            'topbar_extra' => $topbar,
            'daily_own'   => !str_contains($topbar, 'ng-daily-streak'), // the level panel shows the bonus when there is one
            'quick_extra' => Modules::html('game.quick'),
            'ngDaily'     => $daily,
            'ng_tour'     => $this->getWindow() === 'full' && Onboarding::state($GLOBALS['USER'] ?? []) === Onboarding::TOUR ? Onboarding::tour($GLOBALS['USER']) : null,
            'ng_area'     => $this->getWindow() === 'full' ? Onboarding::area($GLOBALS['USER'] ?? []) : null,
            // menu entries that need a building on this planet first
            'nav_locks'   => [
                'shipyard' => !empty($GLOBALS['PLANET']) && (int) ($GLOBALS['PLANET'][$GLOBALS['RESOURCE'][21]] ?? 0) === 0,
                'research' => !empty($GLOBALS['PLANET']) && (int) ($GLOBALS['PLANET'][$GLOBALS['RESOURCE'][31]] ?? 0) === 0,
                'fleet'    => $this->noFleet(),
            ],
            'mv_bar'      => !empty($GLOBALS['USER']) && Multiverse::enabled() ? Multiverse::overview($GLOBALS['USER']) : [],
            'scripts'    => $this->tpl_obj->jsscript,
            'execscript' => implode("\n", $this->tpl_obj->script),
            'basepath'   => PROTOCOL.HTTP_HOST.HTTP_BASE,
            'nice_base'  => Route::baseTag('game.php'),
        ]);

        $this->assign([
            'LNG' => $LNG,
        ], false);

        $this->tpl_obj->display('extends:layout.'.$this->getWindow().'.tpl|'.$file);
        exit;
    }

    protected function sendJSON($data): void
    {
        $this->save();
        echo json_encode($data);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        $this->save();
        HTTP::redirectTo($url);
        exit;
    }

    /** True when the planet has no ships and no own fleet is under way */
    private function noFleet(): bool
    {
        global $PLANET, $USER;
        $resource = $GLOBALS['RESOURCE'];
        $reslist = $GLOBALS['RESLIST'] ?? $GLOBALS['reslist'] ?? [];

        if (empty($PLANET) || empty($USER))
        {
            return false;
        }
        foreach (($reslist['fleet'] ?? []) as $id)
        {
            if (!empty($PLANET[$resource[$id]]))
            {
                return false;
            }
        }

        return (int) Database::get()->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_owner = :uid;', [':uid' => $USER['id']], 'c') === 0;
    }

    /** a module asks for a plain view without the 3D scenes (stealth mode) */
    protected function plainView(): bool
    {
        static $plain = null;

        return $plain ??= in_array(true, Modules::fire('game.plain', $GLOBALS['USER'] ?? []), true);
    }
}
