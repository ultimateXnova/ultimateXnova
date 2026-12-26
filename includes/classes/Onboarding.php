<?php

/**
 *  ultimateXnova
 *
 * First visit of a new player: pick the universe, the view and the colour, then a short tour.
 * The state is kept per player (users.onboarding): 1 = choose, 2 = tour, 0 = done.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Onboarding
{
    public const DONE = 0;
    public const CHOOSE = 1;
    public const TOUR = 2;

    /** A new player; accounts that already play somewhere know the game */
    public static function begin(int $user_id): void
    {
        $account_id = Accounts::ofUser(['id' => $user_id]);
        if ($account_id === 0 || count(Accounts::players($account_id)) > 1)
        {
            return;
        }
        self::set($user_id, self::CHOOSE);
    }

    public static function state(array $user): int
    {
        return (int) ($user['onboarding'] ?? self::DONE);
    }

    public static function set(int $user_id, int $state): void
    {
        Database::get()->update('UPDATE %%USERS%% SET onboarding = :s WHERE id = :id;', [':s' => $state, ':id' => $user_id]);
    }

    /** true for the one request that may finish the choice (double clicks, second tab) */
    public static function claim(int $user_id): bool
    {
        $db = Database::get();
        $db->update('UPDATE %%USERS%% SET onboarding = :t WHERE id = :id AND onboarding = :c;', [
            ':t' => self::TOUR, ':id' => $user_id, ':c' => self::CHOOSE,
        ]);

        return (int) $db->rowCount() === 1;
    }

    /** The universes a new player can start in; empty when there is nothing to choose */
    public static function universes(array $user): array
    {
        if (!Multiverse::enabled() || !self::movable($user))
        {
            return [];
        }
        $list = [];
        foreach (Multiverse::overview($user) as $uni)
        {
            if (!$uni['current'] && ($uni['member'] || $uni['closed'] || $uni['reg_closed']))
            {
                continue;
            }
            $config = Config::get($uni['id']);
            $list[] = $uni + [
                'fleet' => round((float) $config->fleet_speed / 2500, 1),
                'prod'  => round((float) $config->resource_multiplier, 1),
                'color' => ThemeColor::resolve($uni['id']),
                'own'   => self::colorAllowed($uni['id']),
            ];
        }

        if (count($list) < 2)
        {
            return [];
        }
        // first the universe of the recruiter, otherwise the one where most people play
        $friend = (int) $user['ref_id'] > 0 ? (int) Database::get()->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => (int) $user['ref_id']], 'universe') : 0;
        $ids = array_column($list, 'id');
        $best = in_array($friend, $ids, true) ? $friend : Multiverse::busiest($ids);
        foreach ($list as &$uni)
        {
            $uni['best'] = $uni['id'] === $best ? ($best === $friend ? 'ob_friend' : 'ob_busiest') : '';
        }
        unset($uni);
        usort($list, static fn (array $a, array $b): int => ($a['id'] !== $best) <=> ($b['id'] !== $best));

        return $list;
    }

    /** Views besides the normal one, from premium packages: [key, name, hint, image, on] */
    public static function designs(array $user): array
    {
        return array_values(array_filter(Modules::fire('onboarding.designs', $user), 'is_array'));
    }

    public static function colorAllowed(int $universe): bool
    {
        return (int) Config::get($universe)->theme_user_choice === 1 && isModuleAvailable(MODULE_THEME_CHOICE, $universe);
    }

    /** Only an untouched player moves: one empty planet, nothing under way */
    private static function movable(array $user): bool
    {
        $db = Database::get();
        $p = [':id' => (int) $user['id']];
        $planets = $db->select('SELECT field_current, b_building, b_shipyard, b_shipyard_id FROM %%PLANETS%% WHERE id_owner = :id;', $p);
        $fleets = (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%FLEETS%% WHERE fleet_owner = :id OR fleet_target_owner = :id2;', $p + [':id2' => (int) $user['id']], 'c');

        return count($planets) === 1 && (int) $planets[0]['field_current'] === 0 && (int) $planets[0]['b_building'] === 0
            && (int) $planets[0]['b_shipyard'] === 0 && (string) $planets[0]['b_shipyard_id'] === ''
            && (int) $user['b_tech'] === 0 && (int) $user['ally_id'] === 0 && $fleets === 0;
    }

    /**
     * Moves an untouched player to another universe. The player row stays the same, so the session,
     * linked sign-in services and the referral bonus stay as they are.
     */
    public static function move(array $user, int $universe): bool
    {
        $from = (int) $user['universe'];
        $id = (int) $user['id'];
        if ($universe === $from || !in_array($universe, array_column(self::universes($user), 'id'), true))
        {
            return false;
        }

        $db = Database::get();
        $old = Config::get($from);
        $new = Config::get($universe);
        [$galaxy, $system, $position] = PlayerUtil::homePosition($universe);
        $planet_id = PlayerUtil::createPlanet($galaxy, $system, $position, $universe, $id, null, true, (int) $user['authlevel']);

        $db->update('UPDATE %%USERS%% SET universe = :u, galaxy = :g, `system` = :s, planet = :p, id_planet = :pid,
            timezone = :tz, darkmatter = GREATEST(0, darkmatter + :dm) WHERE id = :id;', [
            ':u' => $universe, ':g' => $galaxy, ':s' => $system, ':p' => $position, ':pid' => $planet_id,
            ':tz' => $new->timezone, ':dm' => (int) $new->darkmatter_start - (int) $old->darkmatter_start, ':id' => $id,
        ]);
        $db->delete('DELETE FROM %%PLANETS%% WHERE id_owner = :id AND id <> :pid;', [':id' => $id, ':pid' => $planet_id]);

        $rank = (int) $db->selectSingle('SELECT MAX(total_rank) AS r FROM %%USER_POINTS%% WHERE universe = :u;', [':u' => $universe], 'r') + 1;
        $db->update('UPDATE %%USER_POINTS%% SET universe = :u, tech_rank = :r, build_rank = :r2, defs_rank = :r3, fleet_rank = :r4, total_rank = :r5
            WHERE id_owner = :id;', [':u' => $universe, ':r' => $rank, ':r2' => $rank, ':r3' => $rank, ':r4' => $rank, ':r5' => $rank, ':id' => $id]);
        $db->update('UPDATE %%MESSAGES%% SET message_universe = :u WHERE message_owner = :id;', [':u' => $universe, ':id' => $id]);
        $db->update('UPDATE %%REMEMBER_ME%% SET universe = :u WHERE user_id = :id;', [':u' => $universe, ':id' => $id]);

        $old->users_amount = max(0, (int) $old->users_amount - 1);
        $old->save();
        $new->users_amount = (int) $new->users_amount + 1;
        $new->save();

        $session = Session::load();
        $session->planetId = 0;
        $session->save();

        return true;
    }

    /** The steps of the tour: sel = what is shown (first visible match), m_sel and m_text for phones */
    public static function tour(array $user): array
    {
        global $LNG;

        $step = static fn (string $key, string $icon, string $sel, array $more = []): array => $more + [
            'title' => $LNG['tour_'.$key.'_t'] ?? '', 'text' => $LNG['tour_'.$key], 'icon' => $icon, 'sel' => $sel,
        ];
        $steps = [
            'hello' => $step('hello', 'bi-rocket-takeoff', '', ['title' => sprintf($LNG['ob_title'], $user['username'])]),
            'res'   => $step('res', 'bi-gem', '.menu-container .uk-grid > div:nth-child(2)'),
            'menu'  => $step('menu', 'bi-list', '#main-menu-container', ['m_sel' => '.ng-mnav', 'm_text' => $LNG['tour_menu_m']]),
            'pl'    => $step('pl', 'bi-globe2', '.ng-planets'),
            'fl'    => $step('fl', 'bi-send', '.ng-fleets'),
            'acc'   => $step('acc', 'bi-person-gear', '.ng-user', ['m_sel' => '.ng-mnav-more']),
            'first' => $step('first', 'bi-building-up', '#main-menu-container a[href*="page=buildings"]', [
                'm_sel' => '.ng-mnav-item:has(.bi-globe2), .ng-mnav-more', 'go' => 'game.php?page=buildings', 'go_text' => $LNG['tour_go'],
            ]),
        ];
        if (FirstSteps::early($user))
        {
            // new players: only what the first minutes need, the rest is explained where it opens. The last card starts the first building.
            unset($steps['pl'], $steps['fl'], $steps['acc']);
            $steps['first'] = ['sel' => '.ng-first', 'm_sel' => '.ng-first', 'press' => '.ng-first form button', 'go' => '', 'go_text' => $LNG['bd_build']] + $steps['first'];
        }
        $steps = Modules::filter('tour.steps', $steps, $user);

        return [
            'steps' => array_values($steps),
            't'     => ['next' => $LNG['ob_next'], 'back' => $LNG['ob_back'], 'skip' => $LNG['tour_skip'], 'done' => $LNG['tour_done'], 'of' => $LNG['ob_step']],
        ];
    }

    /* ---------- areas that open later: each one is shown once, when it opens ---------- */

    /** seconds between two areas with 'late' that come up on their own */
    private const REST = 900;

    /** in areas_seen: the player wants no explanations at all */
    private const MUTE = '*';

    /**
     * key => [on, page, title, icon, text, steps on that page, menu entry]; a page of '' = shown wherever the player is.
     * late = something the player only looks at later: explained when the page is opened first, or when 'on' says it matters now
     */
    private static function areas(array $user): array
    {
        global $LNG, $PLANET, $RESOURCE, $RESLIST;

        $level = static fn (int $id): bool => (int) ($PLANET[$RESOURCE[$id]] ?? 0) > 0;
        $open = static fn (string $feature): bool => featureLockedLevel($user, $feature) === 0;
        $area = static fn (string $key, string $icon, string $page, string $sel, callable $on): array => [
            'on' => $on, 'page' => $page, 'icon' => $icon, 'title' => $LNG['area_'.$key.'_t'], 'text' => $LNG['area_'.$key],
            'steps' => $page === '' ? [] : [['title' => $LNG['area_'.$key.'_t'], 'text' => $LNG['area_'.$key.'_p'], 'icon' => $icon, 'sel' => $sel]],
            'sel' => $page === '' ? $sel : '',
        ];

        // pages that are there from the start: explained on the first visit
        $late = static fn (string $key, string $icon, string $page, string $title, string $sel, bool $there, ?callable $on = null): array => !$there ? [] : [$key => [
            'late' => true, 'on' => $on ?? false, 'page' => $page, 'icon' => $icon, 'title' => $title, 'text' => $LNG['area_'.$key],
            'steps' => [['title' => $title, 'text' => $LNG['area_'.$key.'_p'], 'icon' => $icon, 'sel' => $sel]],
        ]];

        return [
            'research' => $area('research', 'bi-cpu', 'research', '.item_small', static fn () => isModuleAvailable(MODULE_RESEARCH) && $level(31)),
            'shipyard' => $area('shipyard', 'bi-rocket', 'shipyard&mode=fleet', '.item_small', static fn () => isModuleAvailable(MODULE_SHIPYARD_FLEET) && $level(21)),
            'defense'  => $area('defense', 'bi-shield', 'shipyard&mode=defense', '.item_small', static fn () => isModuleAvailable(MODULE_SHIPYARD_DEFENSIVE) && $level(21)),
            'fleet'    => $area('fleet', 'bi-send', 'fleetTable', '.ng-fl-pick', static function () use ($PLANET, $RESOURCE, $RESLIST): bool {
                foreach ($RESLIST['fleet'] ?? [] as $id)
                {
                    if ((int) ($PLANET[$RESOURCE[$id]] ?? 0) > 0)
                    {
                        return isModuleAvailable(MODULE_FLEET_TABLE);
                    }
                }

                return false;
            }),
            'colony'   => $area('colony', 'bi-hurricane', 'galaxy', '.ng-gx-nav', static fn () => isModuleAvailable(MODULE_MISSION_COLONY) && (int) ($user[$RESOURCE[124]] ?? 0) > 0),
            'moon'     => $area('moon', 'bi-moon-stars', '', '.ng-planets', static fn () => in_array(3, array_map('intval', array_column($user['PLANETS'] ?? [], 'planet_type')), true)),
            'messages' => $area('messages', 'bi-envelope', '', '.ng-chat-toggle', static fn () => isModuleAvailable(MODULE_CHAT) && $open('messages')),
            'chat'     => $area('chat', 'bi-chat-dots', '', '.ng-chat-toggle', static fn () => isModuleAvailable(MODULE_CHAT) && $open('chat')),
            'alliance' => $area('alliance', 'bi-flag', 'alliance', '', static fn () => isModuleAvailable(MODULE_ALLIANCE) && (int) $user['ally_id'] === 0 && $open('ally_join')),
        ]
        + $late('command', 'bi-broadcast-pin', 'command', $LNG['cc_title'], '.ng-cc-tabs', true, static fn (): bool => (int) ($user['reports_unread'] ?? 0) > 0)
        + self::simulator($late, $user)
        + $late('officers', 'bi-award', 'officers', $LNG['lm_officers'], '.ng-offer-grid', Wiki::upgrades() !== [])
        + $late('trader', 'bi-arrow-repeat', 'trader', $LNG['lm_trader'], '.ng-trade-grid', isModuleAvailable(MODULE_TRADER))
        + $late('dealer', 'bi-recycle', 'fleetDealer', $LNG['lm_fleettrader'], '.ng-ft-ships, .ng-ft-none', isModuleAvailable(MODULE_FLEET_TRADER))
        + $late('market', 'bi-shop', 'marketPlace', $LNG['lm_market_place'], '.ng-mp-tabs', isModuleAvailable(MODULE_MARKET_PLACE));
    }

    /** The simulator is explained when it is of use: ships are there and a target is about to be attacked */
    private static function simulator(callable $late, array $user): array
    {
        global $LNG, $PLANET, $RESOURCE, $RESLIST;

        $second = strtolower((string) HTTP::_GP('page', '')) === 'fleetstep2';
        $area = $late('simulator', 'bi-controller', $second ? 'fleetStep2' : 'fleetTable', $LNG['lm_battlesim'], '[data-sim]', isModuleAvailable(MODULE_SIMULATOR));
        if ($area !== [])
        {
            $area['simulator']['when'] = static function () use ($second, $user, $PLANET, $RESOURCE, $RESLIST): bool {
                if ($second)
                {
                    $owner = (int) Database::get()->selectSingle('SELECT id_owner FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND `system` = :s AND planet = :p AND planet_type = :t;', [
                        ':u' => (int) $user['universe'], ':g' => HTTP::_GP('galaxy', 0), ':s' => HTTP::_GP('system', 0), ':p' => HTTP::_GP('planet', 0), ':t' => HTTP::_GP('type', 1) === 3 ? 3 : 1,
                    ], 'id_owner');

                    return $owner > 0 && $owner !== (int) $user['id'];
                }

                return in_array(HTTP::_GP('target_mission', 0), [1, 2, 9], true)
                    && array_filter($RESLIST['fleet'] ?? [], static fn (int $id): bool => (int) ($PLANET[$RESOURCE[$id]] ?? 0) > 0) !== [];
            };
        }

        return $area;
    }

    /** The explanations of the pages, for the wiki */
    public static function explained(array $user): array
    {
        return array_filter(Modules::filter('tour.areas', self::areas($user), $user), static fn (array $a): bool => !empty($a['late']));
    }

    /** The next area that opened since the last visit, for tour.js; null = nothing new */
    public static function area(array $user): ?array
    {
        global $LNG;

        if (empty($user['id']) || !array_key_exists('areas_seen', $user) || self::state($user) !== self::DONE || (int) ($user['is_bot'] ?? 0) === 1)
        {
            return null;
        }
        $first = $user['areas_seen'] === null;
        $seen = $first ? [] : explode(',', (string) $user['areas_seen']);
        if (in_array(self::MUTE, $seen, true))
        {
            return null;
        }
        $new = [];
        $at = strtolower((string) HTTP::_GP('page', 'overview'));
        $rest = FirstSteps::early($user) || (int) Session::load()->areaTime > TIMESTAMP - self::REST; // nothing in between while the first buildings are made
        $all = Modules::filter('tour.areas', self::areas($user), $user);
        foreach ($all as $key => $area)
        {
            if (in_array((string) $key, $seen, true) || (isset($area['when']) && !$area['when']()))
            {
                continue;
            }
            if (!empty($area['late']))
            {
                if (strtolower((string) $area['page']) === $at)
                {
                    $new = [$key => $area] + $new; // the page is open: this one first
                    continue;
                }
                if ($rest)
                {
                    continue;
                }
            }
            if (($area['on'] === true || (is_callable($area['on']) && $area['on']())))
            {
                $new[$key] = $area;
            }
        }
        if ($first)
        {
            // what is open already needs no introduction, except what a package wants to show in any case
            $known = array_keys(array_filter($new, static fn (array $a): bool => empty($a['always']) && empty($a['late'])));
            Database::get()->update('UPDATE %%USERS%% SET areas_seen = :s WHERE id = :id AND areas_seen IS NULL;', [':s' => implode(',', $known), ':id' => (int) $user['id']]);
            $new = array_diff_key($new, array_flip($known));
        }
        if ($new === [])
        {
            return null;
        }
        $key = (string) array_key_first($new);
        $area = $new[$key];
        // packages that come after the one with the guide get the same one
        $guide = $area['guide'] ?? (array_values(array_filter(array_column($all, 'guide')))[0] ?? null);
        $page = (string) $area['page'];
        $menu = (string) ($area['menu'] ?? $page); // areas of the command centre have no menu entry of their own

        return [
            'key'   => $key,
            'page'  => $page,
            'intro' => ['title' => $area['title'], 'text' => $area['text'], 'icon' => $area['icon'], 'sel' => $area['sel'] ?? '', 'img' => $area['img'] ?? '', 'guide' => $guide],
            'steps' => array_map(static fn (array $s): array => $s + ['guide' => $guide], $area['steps']),
            'nav'   => $page === '' ? '' : '#main-menu-container a[href="game.php?page='.$menu.'"]',
            'm_nav' => $page === '' ? '' : '.ng-mnav a[href="game.php?page='.$menu.'"], .ng-mnav-more',
            't'     => ['next' => $LNG['ob_next'], 'back' => $LNG['ob_back'], 'skip' => $LNG['area_skip'], 'off' => $LNG['area_off'], 'done' => $LNG[empty($area['story']) ? 'tour_done' : 'ob_next'], 'of' => $LNG['ob_step'], 'go' => $LNG['area_go']],
        ];
    }

    /** The introduction was skipped: no explanations of the pages either, until the player starts it again in the settings */
    public static function mute(array $user): void
    {
        $seen = array_filter(explode(',', (string) ($user['areas_seen'] ?? '')));
        if (!in_array(self::MUTE, $seen, true))
        {
            array_unshift($seen, self::MUTE);
            Database::get()->update('UPDATE %%USERS%% SET areas_seen = :s WHERE id = :id;', [':s' => implode(',', $seen), ':id' => (int) $user['id']]);
        }
    }

    public static function areaSeen(array $user, string $key): void
    {
        $seen = array_filter(explode(',', (string) ($user['areas_seen'] ?? '')));
        if (preg_match('/^[a-z_]{2,16}$/', $key) && !in_array($key, $seen, true) && strlen(implode(',', $seen)) < 238)
        {
            $session = Session::load();
            $session->areaTime = TIMESTAMP;
            $session->save();
            $seen[] = $key;
            Database::get()->update('UPDATE %%USERS%% SET areas_seen = :s WHERE id = :id;', [':s' => implode(',', $seen), ':id' => (int) $user['id']]);
        }
    }

    /** From the settings: the explanations of the pages come once more, too */
    public static function again(array $user): void
    {
        self::set((int) $user['id'], self::TOUR);
        $late = [...array_keys(self::explained($user)), self::MUTE];
        Database::get()->update('UPDATE %%USERS%% SET areas_seen = :s WHERE id = :id AND areas_seen IS NOT NULL;', [
            ':s' => implode(',', array_diff(array_filter(explode(',', (string) ($user['areas_seen'] ?? ''))), $late)), ':id' => (int) $user['id'],
        ]);
    }
}
