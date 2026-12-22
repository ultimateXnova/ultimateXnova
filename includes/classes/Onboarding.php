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
            $name = $uni['current'] ? (string) $user['username'] : Multiverse::freeName((string) $user['username'], $uni['id']);
            $list[] = $uni + [
                'fleet' => round((float) $config->fleet_speed / 2500, 1),
                'prod'  => round((float) $config->resource_multiplier, 1),
                'color' => ThemeColor::resolve($uni['id']),
                'own'   => self::colorAllowed($uni['id']),
                'as'    => $name === (string) $user['username'] ? '' : $name,
            ];
        }

        return count($list) > 1 ? $list : [];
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
        $name = Multiverse::freeName((string) $user['username'], $universe);
        [$galaxy, $system, $position] = PlayerUtil::homePosition($universe);
        $planet_id = PlayerUtil::createPlanet($galaxy, $system, $position, $universe, $id, null, true, (int) $user['authlevel']);

        $db->update('UPDATE %%USERS%% SET universe = :u, username = :n, galaxy = :g, `system` = :s, planet = :p, id_planet = :pid,
            timezone = :tz, darkmatter = GREATEST(0, darkmatter + :dm) WHERE id = :id;', [
            ':u' => $universe, ':n' => $name, ':g' => $galaxy, ':s' => $system, ':p' => $position, ':pid' => $planet_id,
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
        foreach (Modules::fire('tour.steps', $user, $steps) as $own)
        {
            $steps = is_array($own) ? $own : $steps;
        }

        return [
            'steps' => array_values($steps),
            't'     => ['next' => $LNG['ob_next'], 'back' => $LNG['ob_back'], 'skip' => $LNG['tour_skip'], 'done' => $LNG['tour_done'], 'of' => $LNG['ob_step']],
        ];
    }
}
