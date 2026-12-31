<?php

/**
 *  ultimateXnova
 *  Players: list with search and filters, the player file, shared addresses, open registrations and creation.
 */

require_once 'includes/classes/PlayerAdmin.php';
require_once 'includes/classes/SecureLogin.php';

class ShowPlayersPage extends AbstractAdminPage
{
    private const LIST_URL = 'admin.php?page=players';

    public function __construct()
    {
        parent::__construct();
    }

    /** @return array<int, array{0: string, 1: string, 2: string}> style, icon, text */
    private function badges(array $row): array
    {
        global $LNG;
        $badges = [];
        if ((int) $row['authlevel'] > 0)
        {
            $badges[] = ['is-info', 'bi-shield-fill', $LNG['rank_'.$row['authlevel']]];
        }
        if ((int) $row['is_bot'] === 1)
        {
            $badges[] = ['is-muted', 'bi-robot', $LNG['pa_f_bot']];
        }
        if ((int) $row['bana'] === 1)
        {
            $badges[] = ['is-alert', 'bi-slash-circle', $LNG['pa_banned']];
        }
        if ((int) $row['vacation_mode'] === 1)
        {
            $badges[] = ['is-warn', 'bi-sun', $LNG['pa_vacation']];
        }
        if ((int) $row['delete_mode'] > 0)
        {
            $badges[] = ['is-alert', 'bi-hourglass-split', $LNG['pa_leaving']];
        }
        if ((int) $row['email_verified'] === 0 && (int) $row['is_bot'] === 0)
        {
            $badges[] = ['is-warn', 'bi-envelope-exclamation', $LNG['pa_unverified']];
        }
        if (!empty($row['multi']))
        {
            $badges[] = ['is-muted', 'bi-diagram-3', $LNG['pa_multi_known']];
        }

        return $badges;
    }

    private static function online($time): string
    {
        return (int) $time >= TIMESTAMP - 900 ? 'is-on' : ((int) $time >= TIMESTAMP - INACTIVE ? 'is-away' : 'is-off');
    }

    public function show(): void
    {
        global $LNG;
        $uni = Universe::getEmulated();
        $filter = HTTP::_GP('f', 'players');
        $filter = $filter === 'all' || isset(PlayerAdmin::FILTERS[$filter]) ? $filter : 'players';
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $sort = HTTP::_GP('sort', 'points');
        $sort = isset(PlayerAdmin::SORTS[$sort]) ? $sort : 'points';
        $dir = strtoupper(HTTP::_GP('dir', PlayerAdmin::SORTS[$sort][1])) === 'ASC' ? 'ASC' : 'DESC';
        $result = PlayerAdmin::find($uni, $filter, $search, $sort, $dir, HTTP::_GP('p', 1));

        $rows = [];
        foreach ($result['rows'] as $row)
        {
            $rows[] = [
                'id'      => (int) $row['id'],
                'name'    => self::esc($row['username']),
                'email'   => self::esc($row['email']),
                'image'   => $row['image'] ?: 'normaltempplanet01',
                'badges'  => $this->badges($row),
                'state'   => self::online($row['onlinetime']),
                'points'  => pretty_number((float) $row['total_points']),
                'rank'    => (int) $row['total_rank'],
                'ally_id' => (int) $row['ally_id'],
                'ally'    => self::esc($row['ally_tag']),
                'planets' => (int) $row['planets'],
                'coords'  => $row['galaxy'].':'.$row['system'].':'.$row['planet'],
                'dm'      => pretty_number((float) $row['darkmatter']),
                'ago'     => $this->ago($row['onlinetime']),
                'online'  => $this->when($row['onlinetime']),
                'joined'  => $this->when($row['register_time']),
                'ip'      => self::esc($row['user_lastip']),
                'reason'  => (int) $row['bana'] === 1 ? self::esc($row['reason']) : '',
            ];
        }
        $tags = Modules::playerTags(array_column($rows, 'id'), $uni)['tags'];
        $counts = PlayerAdmin::counts($uni);
        $chips = [];
        foreach (['players', 'online', 'inactive', 'banned', 'vacation', 'leaving', 'unverified', 'staff', 'bots'] as $key)
        {
            $chips[] = [$LNG['pa_f_'.$key], self::LIST_URL.'&f='.$key, $counts[$key], $key === $filter, $key];
        }
        $query = ['page' => 'players', 'f' => $filter, 'q' => $search];
        $defaults = array_map(static fn (array $s): string => $s[1], PlayerAdmin::SORTS);

        $this->assign([
            'rows'    => $rows,
            'tags'    => $tags,
            'chips'   => $chips,
            'filter'  => $filter,
            'q'       => self::esc($search),
            'total'   => sprintf($LNG['pa_total'], pretty_number($result['total'])),
            'heads'   => self::heads([
                'name' => $LNG['pa_player'], 'points' => $LNG['pa_points'], 'planets' => $LNG['pa_planets'],
                'dm' => $LNG['tech'][921], 'online' => $LNG['pa_seen'], 'joined' => $LNG['pa_joined'], 'ip' => 'IP',
            ], $query, $sort, $dir, $defaults),
            'pager'   => self::pager($query + ['sort' => $sort, 'dir' => $dir], $result['page'], $result['pages']),
            'may_create' => allowedTo('players_create'),
        ]);
        $this->display('page.players.list.tpl');
    }

    /** Everybody over all universes: who plays where. Only administrators may look into every universe. */
    public function everywhere(): void
    {
        global $LNG, $USER;
        if ((int) $USER['authlevel'] !== AUTH_ADM)
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL, false);
        }
        $universes = [];
        foreach (Universe::getAvailableUniverses() as $id)
        {
            $universes[(int) $id] = self::esc(Universe::getName((int) $id));
        }
        $filter = HTTP::_GP('f', 'players');
        $filter = isset(PlayerAdmin::PERSON_FILTERS[$filter]) || preg_match('/^u(\d+)$/', $filter, $m) && isset($universes[(int) $m[1]]) ? $filter : 'players';
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $sort = HTTP::_GP('sort', 'online');
        $sort = isset(PlayerAdmin::PERSON_SORTS[$sort]) ? $sort : 'online';
        $dir = strtoupper(HTTP::_GP('dir', PlayerAdmin::PERSON_SORTS[$sort][1])) === 'ASC' ? 'ASC' : 'DESC';
        $result = PlayerAdmin::everywhere(array_keys($universes), $filter, $search, $sort, $dir, HTTP::_GP('p', 1));

        $rows = [];
        foreach ($result['rows'] as $person)
        {
            $in = array_fill_keys(array_keys($universes), []);
            $badges = [];
            foreach ($person['players'] as $player)
            {
                $in[(int) $player['universe']][] = [
                    'id' => (int) $player['id'], 'uni' => (int) $player['universe'], 'name' => self::esc($player['username']), 'state' => self::online($player['onlinetime']),
                    'ago' => $this->ago($player['onlinetime']), 'online' => $this->when($player['onlinetime']), 'points' => pretty_number((float) $player['total_points']), 'rank' => (int) $player['total_rank'],
                ];
                foreach ($this->badges($player) as $badge)
                {
                    $badges[$badge[2]] = $badge;
                }
            }
            $first = $person['players'][0];
            $rows[] = [
                'name' => self::esc($first['username']), 'email' => self::esc($first['email']), 'image' => $first['image'] ?: 'normaltempplanet01',
                'id' => (int) $first['id'], 'uni' => (int) $first['universe'], 'state' => self::online($person['seen']), 'badges' => $badges,
                'in' => array_intersect_key($in, $universes), 'ago' => $this->ago($person['seen']), 'online' => $this->when($person['seen']), 'joined' => $this->when($person['joined']),
            ];
        }
        $url = self::LIST_URL.'&mode=everywhere';
        $chips = [];
        foreach (['players' => $LNG['pa_f_players'], 'several' => $LNG['pa_f_several']] + array_combine(array_map(static fn (int $id): string => 'u'.$id, array_keys($universes)), $universes)
            + ['online' => $LNG['pa_f_online'], 'inactive' => $LNG['pa_f_inactive']] as $key => $label)
        {
            $chips[] = [$label, $url.'&f='.$key, $result['counts'][$key], $key === $filter, $key];
        }
        $query = ['page' => 'players', 'mode' => 'everywhere', 'f' => $filter, 'q' => $search];
        $defaults = array_map(static fn (array $s): string => $s[1], PlayerAdmin::PERSON_SORTS);
        $columns = ['name' => $LNG['pa_player']];
        foreach ($universes as $id => $name)
        {
            $columns['uni'.$id] = $name;
        }
        $this->assign([
            'rows'  => $rows,
            'chips' => $chips,
            'filter' => $filter,
            'q'     => self::esc($search),
            'total' => sprintf($LNG['pa_total'], pretty_number($result['total'])),
            'heads' => self::heads($columns + ['online' => $LNG['pa_seen'], 'joined' => $LNG['pa_joined']], $query, $sort, $dir, $defaults),
            'pager' => self::pager($query + ['sort' => $sort, 'dir' => $dir], $result['page'], $result['pages']),
        ]);
        $this->page_scope = 'global';
        $this->display('page.players.everywhere.tpl');
    }

    /** The player of this request, or the list with a note */
    private function player(): array
    {
        global $LNG;
        $player = PlayerAdmin::get(HTTP::_GP('id', 0), Universe::getEmulated());
        if ($player === [])
        {
            $this->done($LNG['pa_err_player'], self::LIST_URL, false);
        }

        return $player;
    }

    public function view(): void
    {
        global $LNG, $RESLIST, $RESOURCE;
        $player = $this->player();
        $id = (int) $player['id'];
        $touch = PlayerAdmin::mayTouch($player);
        $points = PlayerAdmin::points($id);

        $planets = [];
        foreach (PlayerAdmin::planets($id) as $planet)
        {
            $planets[] = [
                'id' => (int) $planet['id'], 'name' => self::esc($planet['name']), 'image' => $planet['image'], 'moon' => (int) $planet['planet_type'] === 3,
                'coords' => $planet['galaxy'].':'.$planet['system'].':'.$planet['planet'],
                'home' => (int) $planet['id'] === (int) $player['id_planet'], 'gone' => (int) $planet['destroyed'] > 0,
                'fields' => $planet['field_current'].' / '.CalculateMaxPlanetFields($planet),
                'metal' => pretty_number((float) $planet['metal']), 'crystal' => pretty_number((float) $planet['crystal']), 'deuterium' => pretty_number((float) $planet['deuterium']),
                'busy' => (int) $planet['b_building'] > TIMESTAMP || (int) $planet['b_shipyard'] > 0 && $planet['b_shipyard_id'] !== '',
            ];
        }

        $levels = [];
        foreach (['tech' => $LNG['pa_research'], 'officers' => $LNG['pa_officers']] as $list => $label)
        {
            $items = [];
            foreach ($RESLIST[$list] as $element)
            {
                $items[] = ['id' => $element, 'name' => $LNG['tech'][$element], 'level' => (int) $player[$RESOURCE[$element]]];
            }
            $levels[] = ['label' => $label, 'items' => $items];
        }

        $top = max(1, (float) ($points['build_points'] ?? 0), (float) ($points['tech_points'] ?? 0), (float) ($points['fleet_points'] ?? 0), (float) ($points['defs_points'] ?? 0));
        $bars = [];
        foreach (['build' => 'pa_p_build', 'tech' => 'pa_p_tech', 'fleet' => 'pa_p_fleet', 'defs' => 'pa_p_defs'] as $key => $label)
        {
            $value = (float) ($points[$key.'_points'] ?? 0);
            $bars[] = [$LNG[$label], pretty_number($value), (int) ($points[$key.'_rank'] ?? 0), round($value / $top * 100, 1)];
        }

        $fleets = [];
        foreach (PlayerAdmin::fleets($id) as $fleet)
        {
            $fleets[] = [
                'mission' => $LNG['type_mission_'.$fleet['fleet_mission']] ?? $fleet['fleet_mission'],
                'own' => (int) $fleet['fleet_owner'] === $id, 'back' => (int) $fleet['fleet_mess'] === 1,
                'from' => $fleet['fleet_start_galaxy'].':'.$fleet['fleet_start_system'].':'.$fleet['fleet_start_planet'],
                'to' => $fleet['fleet_end_galaxy'].':'.$fleet['fleet_end_system'].':'.$fleet['fleet_end_planet'],
                'owner_id' => (int) $fleet['fleet_owner'], 'owner' => self::esc($fleet['owner_name']),
                'target_id' => (int) $fleet['fleet_target_owner'], 'target' => self::esc($fleet['target_name']),
                'ships' => pretty_number((float) $fleet['fleet_amount']),
                'arrival' => $this->when((int) $fleet['fleet_mess'] === 1 ? $fleet['fleet_end_time'] : $fleet['fleet_start_time']),
            ];
        }

        $related = [];
        foreach (PlayerAdmin::related($player) as $row)
        {
            $related[] = [
                'id' => (int) $row['id'], 'name' => self::esc($row['username']), 'uni' => (int) $row['universe'], 'why' => $row['why'],
                'here' => (int) $row['universe'] === (int) $player['universe'], 'state' => self::online($row['onlinetime']), 'ago' => $this->ago($row['onlinetime']),
            ];
        }

        $links = [];
        // sign-in services of the premium package: [service, name there, last used]
        foreach (Modules::fire('player.logins', (int) $player['account_id']) as $list)
        {
            foreach ((array) $list as [$service, $name, $used])
            {
                $links[] = [self::esc($service), self::esc($name), $this->ago($used)];
            }
        }

        $ban = (int) $player['bana'] === 1 ? PlayerAdmin::ban($player) : [];
        $flags = [
            ['vacation', $LNG['pa_vacation'], (int) $player['vacation_mode'] === 1, (int) $player['vacation_mode'] === 1 && (int) $player['vacation_until'] > 0 ? $this->when($player['vacation_until']) : ''],
            ['verified', $LNG['pa_mail_ok'], (int) $player['email_verified'] === 1, ''],
            ['twofa', $LNG['pa_twofa'], (int) $player['twofa_mail'] === 1, ''],
            ['multi', $LNG['pa_multi_known'], (int) $player['multi'] === 1, ''],
            ['leaving', $LNG['pa_leaving'], (int) $player['delete_mode'] > 0, (int) $player['delete_mode'] > 0 ? $this->when($player['delete_mode']) : ''],
        ];
        if ((int) $player['authlevel'] > 0)
        {
            $flags[] = ['protect', $LNG['pa_protect'], (int) $player['authattack'] > 0, ''];
        }

        $this->assign([
            'player' => [
                'id' => $id, 'name' => self::esc($player['username']), 'email' => self::esc($player['email']), 'email_2' => self::esc($player['email_2']),
                'lang' => $player['lang'], 'image' => $player['image'] ?: 'normaltempplanet01', 'badges' => $this->badges($player), 'state' => self::online($player['onlinetime']),
                'coords' => $player['galaxy'].':'.$player['system'].':'.$player['planet'], 'ally_id' => (int) $player['ally_id'],
                'ally' => self::esc($player['ally_tag']), 'ally_name' => self::esc($player['ally_name']), 'account' => (int) $player['account_id'],
                'dm' => pretty_number((float) $player['darkmatter']), 'ip' => self::esc($player['user_lastip']), 'ip_reg' => self::esc($player['ip_at_reg']),
                'seen' => $this->when($player['onlinetime']), 'ago' => $this->ago($player['onlinetime']), 'joined' => $this->when($player['register_time']),
                'points' => pretty_number((float) ($points['total_points'] ?? 0)), 'rank' => (int) ($points['total_rank'] ?? 0),
                'wins' => pretty_number((float) $player['wons']), 'losses' => pretty_number((float) $player['loos']), 'draws' => pretty_number((float) $player['draws']),
                'banned' => (int) $player['bana'] === 1,
                'tag' => Modules::playerTags([$id], (int) $player['universe'])['tags'][$id] ?? '',
            ],
            'ban' => $ban === [] ? [] : ['reason' => self::esc($ban['theme']), 'by' => self::esc($ban['author']), 'since' => $this->when($ban['time']),
                'until' => (int) $ban['longer'] >= 2147483647 ? $LNG['pa_forever'] : $this->when($ban['longer'])],
            'planets' => $planets, 'levels' => $levels, 'bars' => $bars, 'fleets' => $fleets, 'related' => $related, 'links' => $links, 'flags' => $flags,
            'history' => $this->historyRows(PlayerAdmin::history($id)),
            'langs' => $LNG->getAllowedLangs(false),
            'tab' => HTTP::_GP('t', 'overview'),
            'may_edit' => $touch && allowedTo('players_edit'),
            'may_ban' => PlayerAdmin::mayTouch($player, false) && allowedTo('players_ban') && !Accounts::isRoot($id),
            'may_delete' => PlayerAdmin::mayTouch($player, false) && allowedTo('players_delete') && !Accounts::isRoot($id),
            'may_planets' => self::mayOpen('ShowPlanetsPage'), 'may_allies' => self::mayOpen('ShowAlliancesPage'),
            'pw_hint' => SecureLogin::passwordHint(),
            'durations' => self::durations(),
        ]);
        $this->display('page.players.view.tpl');
    }

    /** hours => label */
    private static function durations(): array
    {
        global $LNG;
        $out = [];
        foreach ([1, 6, 12] as $hours)
        {
            $out[$hours] = self::span('hour', (int) $hours);
        }
        foreach ([1, 3, 7, 14, 30, 90, 365] as $days)
        {
            $out[$days * 24] = self::span('day', (int) $days);
        }

        return $out + [0 => $LNG['pa_forever']];
    }

    private function historyRows(array $rows): array
    {
        $out = [];
        foreach ($rows as $row)
        {
            $data = @unserialize((string) $row['data'], ['allowed_classes' => false]);
            $out[] = [
                'time' => $this->when($row['time']), 'admin' => self::esc($row['admin_name'] ?? '–'),
                'planet' => (int) $row['mode'] === 2 && $row['galaxy'] !== null ? '['.$row['galaxy'].':'.$row['system'].':'.$row['planet'].'] '.self::esc($row['planet_name']) : '',
                'changes' => PlayerAdmin::describe(is_array($data) ? $data : []),
            ];
        }

        return $out;
    }

    /* ---------- actions ---------- */

    private function target(string $right, bool $also_self = true): array
    {
        global $LNG;
        self::requirePost();
        $player = $this->player();
        if (!allowedTo($right) || !PlayerAdmin::mayTouch($player, $also_self))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL.'&mode=view&id='.$player['id'], false);
        }

        return $player;
    }

    private function back(array $player, string $error, string $tab, string $ok = 'pa_saved'): void
    {
        global $LNG;
        $this->done($error === '' ? $LNG[$ok] : ($LNG[$error] ?? $error), self::LIST_URL.'&mode=view&id='.$player['id'].'&t='.$tab, $error === '');
    }

    public function saveAccount(): void
    {
        $player = $this->target('players_edit');
        $this->back($player, PlayerAdmin::saveAccount($player, self::post('name'), self::post('email'), self::post('email_2'), self::post('lang')), 'overview');
    }

    public function saveFlag(): void
    {
        $player = $this->target('players_edit');
        $this->back($player, PlayerAdmin::setFlag($player, self::post('flag'), self::post('on') === '1'), 'overview');
    }

    public function savePassword(): void
    {
        global $LNG;
        $player = $this->target('players_edit');
        $LNG->includeData(['PUBLIC']);
        $this->back($player, PlayerAdmin::setPassword($player, self::post('password')), 'actions');
    }

    public function signOut(): void
    {
        $player = $this->target('players_edit');
        PlayerAdmin::signOut($player);
        $this->back($player, '', 'actions', 'pa_signed_out');
    }

    public function saveLevels(): void
    {
        $player = $this->target('players_edit');
        PlayerAdmin::saveLevels($player, is_array($_POST['level'] ?? null) ? $_POST['level'] : []);
        $this->back($player, '', 'levels');
    }

    public function darkmatter(): void
    {
        $player = $this->target('players_edit');
        $amount = (int) preg_replace('/[^\d]/', '', self::post('amount'));
        $this->back($player, PlayerAdmin::addDarkmatter($player, self::post('way') === 'take' ? -$amount : $amount), 'actions');
    }

    public function ban(): void
    {
        $player = $this->target('players_ban', false);
        $error = Accounts::isRoot((int) $player['id']) ? 'pa_err_root'
            : PlayerAdmin::banFor($player, (int) self::post('hours', '-1'), HTTP::_GP('reason', '', true), self::post('vacation') === '1');
        $this->back($player, $error, 'actions');
    }

    public function unban(): void
    {
        $player = $this->target('players_ban', false);
        PlayerAdmin::unban($player);
        $this->back($player, '', 'actions');
    }

    public function message(): void
    {
        global $USER;
        $player = $this->target('players_edit');
        $subject = HTTP::_GP('subject', '', true);
        $text = HTTP::_GP('text', '', true);
        if ($text === '')
        {
            $this->back($player, 'pa_err_text', 'actions');
        }
        PlayerUtil::sendMessage((int) $player['id'], (int) $USER['id'], self::esc($USER['username']), 1, mb_substr($subject, 0, 200), nl2br($text), TIMESTAMP, null, 1, (int) $player['universe']);
        $this->back($player, '', 'actions', 'pa_sent');
    }

    public function delete(): void
    {
        global $LNG;
        $player = $this->target('players_delete', false);
        if (self::post('confirm') !== $player['username'])
        {
            $this->back($player, 'pa_err_confirm', 'actions');
        }
        $error = PlayerAdmin::delete($player);
        if ($error !== '')
        {
            $this->back($player, $error, 'actions');
        }
        $this->done(sprintf($LNG['pa_deleted'], self::esc($player['username'])), self::LIST_URL);
    }

    /* ---------- shared addresses, open registrations, creation ---------- */

    public function multi(): void
    {
        $groups = [];
        foreach (PlayerAdmin::sharedAddresses(Universe::getEmulated()) as $ip => $rows)
        {
            $players = [];
            foreach ($rows as $row)
            {
                $players[] = ['id' => (int) $row['id'], 'name' => self::esc($row['username']), 'email' => self::esc($row['email']), 'state' => self::online($row['onlinetime']),
                    'ago' => $this->ago($row['onlinetime']), 'joined' => $this->when($row['register_time']), 'banned' => (int) $row['bana'] === 1, 'multi' => (int) $row['multi'] === 1];
            }
            $groups[] = ['ip' => self::esc($ip), 'players' => $players, 'open' => count(array_filter($players, static fn (array $p): bool => !$p['multi']))];
        }
        $this->assign(['groups' => $groups, 'may_edit' => allowedTo('players_edit')]);
        $this->display('page.players.multi.tpl');
    }

    public function markMulti(): void
    {
        $player = $this->target('players_edit');
        PlayerAdmin::setFlag($player, 'multi', self::post('on') === '1');
        $this->redirectTo(self::LIST_URL.'&mode=multi');
    }

    public function pending(): void
    {
        $rows = [];
        foreach (Database::get()->select('SELECT validation_id, username, email, date, ip, language FROM %%USERS_VALID%% WHERE universe = :u ORDER BY date DESC;', [':u' => Universe::getEmulated()]) as $row)
        {
            $rows[] = ['id' => (int) $row['validation_id'], 'name' => self::esc($row['username']), 'email' => self::esc($row['email']), 'ip' => self::esc($row['ip']),
                'lang' => self::esc($row['language']), 'date' => $this->when($row['date']), 'ago' => $this->ago($row['date'])];
        }
        $this->assign(['rows' => $rows, 'may_edit' => allowedTo('players_edit')]);
        $this->display('page.players.pending.tpl');
    }

    /** Blocked addresses of the whole server */
    public function ips(): void
    {
        global $LNG;
        $rows = [];
        foreach (IpBan::all() as $network => $ban)
        {
            $rows[] = ['network' => str_contains((string) $network, ':') ? $network : preg_replace('!/32$!', '', (string) $network), 'reason' => self::esc($ban['reason']), 'by' => self::esc($ban['by']), 'since' => $this->when($ban['since']),
                'until' => $ban['until'] === 0 ? $LNG['pa_forever'] : $this->when($ban['until'])];
        }
        $this->assign(['rows' => $rows, 'ip' => self::esc(is_string($_GET['ip'] ?? null) ? $_GET['ip'] : ''), 'durations' => self::durations(), 'may_ban' => allowedTo('players_ban')]);
        $this->display('page.players.ips.tpl');
    }

    public function banIp(): void
    {
        global $LNG, $USER;
        self::requirePost();
        $error = !allowedTo('players_ban') ? 'pa_no_right' : IpBan::add(self::post('ip'), (int) self::post('hours', '-1'), self::post('reason'), $USER['username']);
        $this->loggedIp($error, '', IpBan::network(self::post('ip')));
    }

    public function unbanIp(): void
    {
        self::requirePost();
        $network = IpBan::network(self::post('network'));
        $error = allowedTo('players_ban') ? '' : 'pa_no_right';
        if ($error === '')
        {
            IpBan::remove($network);
        }
        $this->loggedIp($error, $network, '');
    }

    private function loggedIp(string $error, string $old, string $new): void
    {
        global $LNG;
        if ($error === '')
        {
            PlayerAdmin::log(3, 0, ['ip_ban' => $old], ['ip_ban' => $new]);
        }
        $this->done($error === '' ? $LNG['pa_saved'] : $LNG[$error], self::LIST_URL.'&mode=ips', $error === '');
    }

    public function dropPending(): void
    {
        global $LNG;
        self::requirePost();
        if (!allowedTo('players_edit'))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL.'&mode=pending', false);
        }
        Database::get()->delete('DELETE FROM %%USERS_VALID%% WHERE validation_id = :id AND universe = :u;', [':id' => HTTP::_GP('id', 0), ':u' => Universe::getEmulated()]);
        $this->done($LNG['pa_saved'], self::LIST_URL.'&mode=pending');
    }

    public function create(): void
    {
        global $LNG, $USER;
        if (!allowedTo('players_create'))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL, false);
        }
        $config = Config::get(Universe::getEmulated());
        $ranks = [];
        // nobody hands out a rank as high as their own, except the first administrator
        foreach ([AUTH_USR, AUTH_MOD, AUTH_OPS, AUTH_ADM] as $rank)
        {
            if ($rank === AUTH_USR || $this->mayGrant($rank))
            {
                $ranks[$rank] = $LNG['rank_'.$rank];
            }
        }
        $this->assign([
            'ranks' => $ranks, 'langs' => $LNG->getAllowedLangs(false), 'lang_now' => $config->lang,
            'max_g' => (int) $config->max_galaxy, 'max_s' => (int) $config->max_system, 'max_p' => (int) $config->max_planets,
            'for' => HTTP::_GP('for', 0) ?: '', 'at' => preg_match('/^\d+:\d+:\d+$/', HTTP::_GP('at', '')) ? HTTP::_GP('at', '') : '',
            'pw_hint' => SecureLogin::passwordHint(),
        ]);
        $this->display('page.players.create.tpl');
    }

    private function mayGrant(int $rank): bool
    {
        global $USER;

        return (int) $USER['authlevel'] === AUTH_ADM && (Accounts::isRoot((int) $USER['id']) || $rank < AUTH_ADM);
    }

    private function creating(): string
    {
        global $LNG;
        self::requirePost();
        if (!allowedTo('players_create'))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL, false);
        }

        return self::LIST_URL.'&mode=create';
    }

    /** "1:2:3" => [1, 2, 3], or [0, 0, 0] */
    private static function coords(string $text): array
    {
        return preg_match('/^\[?(\d{1,3}):(\d{1,4}):(\d{1,3})\]?$/', $text, $m) ? [(int) $m[1], (int) $m[2], (int) $m[3]] : [0, 0, 0];
    }

    public function createPlayer(): void
    {
        global $LNG;
        $back = $this->creating();
        $LNG->includeData(['PUBLIC']);
        $db = Database::get();
        $uni = Universe::getEmulated();
        $name = self::post('name');
        $mail = mb_strtolower(self::post('email'));
        $password = self::post('password');
        [$galaxy, $system, $position] = $at = self::coords(self::post('coords'));
        $taken = static fn (string $sql, string $value): bool => (int) $db->selectSingle($sql, [':u' => $uni, ':v' => $value, ':u2' => $uni, ':v2' => $value], 'c') > 0;

        $error = SecureLogin::passwordProblem($password, $name, $mail);
        if ($name === '' || !PlayerUtil::isNameValid($name))
        {
            $error = 'pa_err_name';
        }
        elseif (!PlayerUtil::isMailValid($mail))
        {
            $error = 'pa_err_mail';
        }
        elseif (Accounts::nameTaken($name))
        {
            $error = 'pa_err_name_taken';
        }
        elseif ($taken('SELECT (SELECT COUNT(*) FROM %%USERS%% WHERE universe = :u AND email = :v) + (SELECT COUNT(*) FROM %%USERS_VALID%% WHERE universe = :u2 AND email = :v2) AS c;', $mail)
            || (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%ACCOUNTS%% WHERE email = :m;', [':m' => $mail], 'c') > 0)
        {
            $error = 'pa_err_mail_taken';
        }
        elseif (self::post('coords') !== '' && !PlayerUtil::checkPosition($uni, ...$at))
        {
            $error = 'pa_err_position';
        }
        elseif (self::post('coords') !== '' && !PlayerUtil::isPositionFree($uni, ...$at))
        {
            $error = 'pa_err_position_taken';
        }
        if ($error !== '')
        {
            $this->done($LNG[$error] ?? $error, $back, false);
        }

        $lang = array_key_exists(self::post('lang'), $LNG->getAllowedLangs(false)) ? self::post('lang') : Config::get($uni)->lang;
        $rank = (int) self::post('rank', '0');
        $rank = $rank > 0 && $rank <= AUTH_ADM && $this->mayGrant($rank) ? $rank : AUTH_USR;
        [$id] = PlayerUtil::createPlayer($uni, $name, PlayerUtil::cryptPassword($password), $mail, $lang, $galaxy, $system, $position, null, $rank);
        $db->update('UPDATE %%USERS%% SET email_verified = 1 WHERE id = :id;', [':id' => $id]);
        if ($rank === AUTH_USR)
        {
            Onboarding::begin((int) $id);
        }
        PlayerAdmin::log(1, (int) $id, [], ['username' => $name, 'authlevel' => $rank]);
        $this->done($LNG['pa_created'], self::LIST_URL.'&mode=view&id='.$id);
    }

    public function createPlanet(): void
    {
        global $LNG;
        $back = $this->creating();
        $uni = Universe::getEmulated();
        $at = self::coords(self::post('coords'));
        $owner = $this->findPlayer(self::post('owner'));
        $error = $owner === [] ? 'pa_err_player' : (!PlayerUtil::checkPosition($uni, ...$at) ? 'pa_err_position' : (!PlayerUtil::isPositionFree($uni, ...$at) ? 'pa_err_position_taken' : ''));
        if ($error === '' && (self::post('name') !== '' && !PlayerUtil::isNameValid(self::post('name'))))
        {
            $error = 'pa_err_name';
        }
        if ($error !== '')
        {
            $this->done($LNG[$error], $back, false);
        }
        $id = PlayerUtil::createPlanet($at[0], $at[1], $at[2], $uni, (int) $owner['id'], mb_substr(self::post('name'), 0, 20) ?: null, false, (int) $owner['authlevel']);
        $fields = min(65535, max(0, (int) self::post('fields', '0')));
        if ($fields > 0)
        {
            Database::get()->update('UPDATE %%PLANETS%% SET field_max = :f WHERE id = :id;', [':f' => $fields, ':id' => $id]);
        }
        PlayerAdmin::log(2, (int) $id, [], ['coords' => implode(':', $at)]);
        $this->done($LNG['pa_created'], 'admin.php?page=planets&mode=edit&id='.$id);
    }

    public function createMoon(): void
    {
        global $LNG;
        $back = $this->creating();
        $uni = Universe::getEmulated();
        $at = self::coords(self::post('coords'));
        $planet = Database::get()->selectSingle("SELECT id, id_owner, id_moon FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND `system` = :s AND planet = :p AND planet_type = '1' AND destroyed = 0;", [
            ':u' => $uni, ':g' => $at[0], ':s' => $at[1], ':p' => $at[2],
        ]);
        $name = mb_substr(self::post('name'), 0, 20);
        $error = empty($planet) ? 'pa_err_planet' : ((int) $planet['id_moon'] > 0 ? 'pa_err_moon' : ($name !== '' && !PlayerUtil::isNameValid($name) ? 'pa_err_name' : ''));
        if ($error !== '')
        {
            $this->done($LNG[$error], $back, false);
        }
        $diameter = min(20000, max(0, (int) self::post('diameter', '0')));
        $id = PlayerUtil::createMoon($uni, $at[0], $at[1], $at[2], (int) $planet['id_owner'], 20, $diameter ?: null, $name ?: null);
        if (!$id)
        {
            $this->done($LNG['pa_err_moon'], $back, false);
        }
        PlayerAdmin::log(2, (int) $id, [], ['coords' => implode(':', $at)]);
        $this->done($LNG['pa_created'], 'admin.php?page=planets&mode=edit&id='.$id);
    }

    /** By name or ID */
    private function findPlayer(string $text): array
    {
        if ($text === '')
        {
            return [];
        }

        return Database::get()->selectSingle('SELECT id, authlevel FROM %%USERS%% WHERE universe = :u AND (username = :n OR id = :id) ORDER BY username = :n2 DESC LIMIT 1;', [
            ':u' => Universe::getEmulated(), ':n' => $text, ':id' => ctype_digit($text) ? $text : '0', ':n2' => $text,
        ]) ?: [];
    }
}
