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

require_once 'includes/pages/adm/AbstractSettingsPage.php';

class ShowUniversePage extends AbstractSettingsPage
{
    protected string $address = 'universe';
    private array $colony = [];

    public function __construct()
    {
        parent::__construct();
    }

    /** what a new colony starts with is kept in its own table */
    private static function isColony(string $name): bool
    {
        return str_ends_with($name, '_start') && $name !== 'darkmatter_start';
    }

    protected function read(string $name): string
    {
        if (!self::isColony($name))
        {
            return parent::read($name);
        }
        $this->colony = $this->colony ?: (Database::get()->selectSingle('SELECT * FROM %%COLONY_SETTINGS%%;') ?: []);

        return (string) ($this->colony[$name] ?? '0');
    }

    protected function write(array $changed): void
    {
        $colony = array_filter($changed, [self::class, 'isColony'], ARRAY_FILTER_USE_KEY);
        if ($colony !== [])
        {
            $set = implode(', ', array_map(static fn (string $c): string => '`'.$c.'` = :'.$c, array_keys($colony)));
            Database::get()->update('UPDATE %%COLONY_SETTINGS%% SET '.$set.';', array_combine(array_map(static fn (string $c): string => ':'.$c, array_keys($colony)), array_values($colony)));
        }
        parent::write(array_diff_key($changed, $colony));
    }

    /** numbers behind the previews: real costs and formulas of the game */
    protected function known(): array
    {
        global $LNG, $PRICELIST, $PRODGRID;
        $build_temp = 40;
        $build_energy = 0;
        $build_level_factor = 10;
        $mine = $store = [];
        for ($build_level = 0; $build_level <= 40; $build_level++)
        {
            $mine[] = round((float) eval(ResourceUpdate::getProd($PRODGRID[1]['production'][901])));
            $store[] = $build_level <= 10 ? round((float) eval(ResourceUpdate::getProd($PRODGRID[22]['storage'][901]))) : 0;
        }
        $speed = static fn (string $name, int $n): array => ['name' => $LNG[$name].' ×'.$n, 'set' => ['game_speed' => $n, 'fleet_speed' => min($n, 20), 'resource_multiplier' => $n, 'storage_multiplier' => $n]];
        $fight = static fn (string $name, int $debris, int $defense, int $moon, int $noob): array => ['name' => $LNG[$name], 'set' => ['debris_percentage_fleet' => $debris, 'debris_percentage_defense' => $defense, 'moon_chance' => $moon,
            'noob_protection' => $noob > 0 ? 1 : 0] + ($noob > 0 ? ['noob_protection_max_points' => $noob, 'noob_protection_multiplier' => 5] : [])];
        $texts = [];
        foreach (['presets', 'undo', 'mine', 'build', 'prod', 'full', 'fly', 'far', 'robo', 'store', 'cargo', 'per_h', 'per_d', 'loss', 'points', 'debris', 'debris_def', 'moon', 'noob', 'at_most', 'safe', 'open', 'safe_from',
            'open_all', 'planets', 'size', 'fields', 'colonies', 'astro', 'over', 'x_loss', 'x_time', 'x_none', 'daily', 'day', 'week', 'month', 'friend', 'friend_at', 'off', 'd', 'h', 'm', 's'] as $key)
        {
            $texts[$key] = $LNG['pa_v_'.$key];
        }

        return [
            'tabs'    => ['economy', 'combat', 'planets', 'expedition', 'bonus'],
            'l'       => $texts + ['dm' => $LNG['pa_u_dm'], 'x_resources' => $LNG['es_chances_percent_resources'], 'x_ships' => $LNG['es_chances_percent_ships'], 'x_darkmatter' => $LNG['es_chances_percent_darkmatter'], 'x_pirates' => $LNG['es_chances_percent_pirates']],
            'mine'    => ['cost' => $PRICELIST[1]['cost'][901] + $PRICELIST[1]['cost'][902], 'factor' => (float) $PRICELIST[1]['factor'], 'prod' => $mine],
            'store'   => $store,
            'cargo'   => (int) $PRICELIST[202]['speed'],
            'presets' => [
                'economy' => [$speed('pa_v_p_classic', 1), $speed('pa_v_p_brisk', 3), $speed('pa_v_p_fast', 10), $speed('pa_v_p_turbo', 50)],
                'combat'  => [$fight('pa_v_p_calm', 20, 0, 15, 50000), $fight('pa_v_p_classic', 30, 0, 20, 5000), $fight('pa_v_p_war', 70, 30, 30, 0)],
            ],
        ];
    }

    protected function saved(array $changed): void
    {
        if (($changed['adm_attack'] ?? '1') === '0')
        {
            Database::get()->update("UPDATE %%USERS%% SET authattack = '0' WHERE universe = :u;", [':u' => Universe::getEmulated()]);
        }
    }

    protected function tabs(): array
    {
        global $LNG, $RESLIST, $RESOURCE;
        $f = static fn (string $name, string $type, string $label, array $opt = []): array => [$name, $type, $LNG[$label] ?? $label, $opt + ['info' => $LNG[$label.'_info'] ?? '']];
        $sec = $LNG['pa_u_sec'];
        $hour = $LNG['pa_u_hour'];

        $start = [];
        $columns = array_keys(Database::get()->selectSingle('SELECT * FROM %%COLONY_SETTINGS%%;') ?: []);
        foreach (['pa_resources' => [901, 902, 903], 'pa_p_build' => $RESLIST['build'], 'pa_p_fleet' => $RESLIST['fleet'], 'pa_p_defs' => $RESLIST['defense']] as $title => $ids)
        {
            $fields = [];
            foreach ($ids as $id)
            {
                if (in_array($RESOURCE[$id].'_start', $columns, true))
                {
                    $fields[] = [$RESOURCE[$id].'_start', 'int', $LNG['tech'][$id], ['id' => $id] + ($title === 'pa_p_build' ? ['max' => 255] : [])];
                }
            }
            $start[] = [$LNG[$title].(count(Universe::getAvailableUniverses()) > 1 ? ' · '.$LNG['pa_all_unis'] : ''), $fields, 'elements'];
        }

        $sizes = [];
        foreach ([[95, 108], [97, 110], [98, 137], [123, 203], [148, 210], [148, 226], [141, 273], [169, 246], [161, 238], [154, 224], [148, 204], [136, 171], [109, 121], [81, 93], [65, 74]] as $i => [$min, $max])
        {
            $sizes[] = ['planet_'.($i + 1).'_field_min', 'int', $LNG['pa_s_position'].' '.($i + 1).' min', ['max' => 65535, 'default' => $min, 'title' => $LNG['pa_s_position'].' '.($i + 1), 'top' => 400]];
            $sizes[] = ['planet_'.($i + 1).'_field_max', 'int', $LNG['pa_s_position'].' '.($i + 1).' max', ['max' => 65535, 'default' => $max]];
        }

        $finds = [];
        foreach (['small' => [100, 300], 'large' => [301, 600], 'vlarge' => [601, 3000]] as $key => [$min, $max])
        {
            $name = $LNG['pa_s_find_'.$key];
            $finds[] = ['expedition_min_darkmatter_'.$key.'_min', 'int', $name.' min', ['default' => $min, 'title' => $name, 'top' => 6000]];
            $finds[] = ['expedition_min_darkmatter_'.$key.'_max', 'int', $name.' max', ['default' => $max]];
        }

        return [
            ['general', 'bi-stars', $LNG['pa_t_general'], [
                [$LNG['log_universe'], [
                    $f('uni_name', 'text', 'se_uni_name', ['len' => 30]), $f('lang', 'select', 'se_lang', ['options' => $LNG->getAllowedLangs(false)]), $f('forum_url', 'text', 'se_forum_link', ['len' => 128]),
                    $f('alliance_create_min_points', 'int', 'se_alliance_create_min_points', ['slide' => '0,100,500,1000,2500,5000,10000,25000,50000,100000']), $f('user_max_notes', 'int', 'pa_s_notes', ['max' => 65535, 'slide' => [0, 200, 5]]), $f('debug', 'bool', 'se_debug_mode'),
                ]],
                [$LNG['pa_s_access'], [
                    $f('reg_closed', 'bool', 'se_reg_closed'), $f('user_valid', 'bool', 'se_verfiy_mail'), $f('game_disable', 'bool', 'se_server_op_close'), $f('close_reason', 'area', 'se_server_status_message'),
                ]],
                [$LNG['pa_s_display'], [
                    $f('show_unlearned_buildings', 'bool', 'se_show_not_learned_buildings'), $f('show_unlearned_ships', 'bool', 'se_show_not_learned_ships'),
                    $f('show_tech_no_research', 'bool', 'se_show_tech_without_research_center'), $f('show_ships_no_shipyard', 'bool', 'se_show_ships_without_shipyard'),
                ]],
            ]],
            ['economy', 'bi-speedometer', $LNG['pa_t_economy'], [
                [$LNG['pa_s_speed'], [
                    $f('game_speed', 'float', 'se_general_speed', ['unit' => '×', 'scale' => 2500, 'min' => 0.1, 'slide' => '0.5,1,1.5,2,3,4,5,7.5,10,15,20,30,50,75,100,250,500,1000']), $f('fleet_speed', 'int', 'se_fleet_speed', ['unit' => '×', 'scale' => 2500, 'min' => 1, 'slide' => '1,2,3,4,5,7,10,15,20,30,50,75,100,250,500,1000']),
                    $f('resource_multiplier', 'int', 'se_resources_producion_speed', ['unit' => '×', 'min' => 1, 'slide' => '1,2,3,4,5,7,10,15,20,30,50,75,100,250,500,1000']), $f('storage_multiplier', 'int', 'se_storage_producion_speed', ['unit' => '×', 'min' => 1, 'slide' => '1,2,3,4,5,7,10,15,20,30,50,75,100,250,500,1000']),
                    $f('energySpeed', 'int', 'se_energy_speed', ['unit' => '×', 'min' => 1, 'slide' => '1,2,3,4,5,7,10,15,20,30,50,75,100,250,500,1000']), $f('expedition_speed', 'int', 'se_expedition_speed', ['unit' => '×', 'min' => 1, 'slide' => '1,2,3,4,5,7,10,15,20,30,50,75,100,250,500,1000']),
                    $f('max_overflow', 'float', 'se_max_overflow', ['unit' => '×', 'min' => 1, 'slide' => [1, 5, 0.1]]),
                ]],
                [$LNG['pa_s_income'], [
                    $f('metal_basic_income', 'int', 'se_metal_production', ['unit' => $hour, 'slide' => '0,5,10,20,30,50,75,100,150,200,300,500,1000']), $f('crystal_basic_income', 'int', 'se_crystal_production', ['unit' => $hour, 'slide' => '0,5,10,20,30,50,75,100,150,200,300,500,1000']), $f('deuterium_basic_income', 'int', 'se_deuterium_production', ['unit' => $hour, 'slide' => '0,5,10,20,30,50,75,100,150,200,300,500,1000']),
                    $f('collect_mine_time_minutes', 'int', 'cm_time', ['unit' => $LNG['pa_u_min'], 'slide' => [0, 240, 5]]), $f('collect_mines_under_attack', 'bool', 'cm_collect_mines_under_attack'),
                ]],
                [$LNG['pa_s_build'], [
                    $f('max_elements_build', 'int', 'se_max_elements_build', ['min' => 1, 'max' => 255, 'slide' => [1, 30, 1]]), $f('max_elements_tech', 'int', 'se_max_elements_tech', ['min' => 1, 'max' => 255, 'slide' => [1, 30, 1]]), $f('max_elements_ships', 'int', 'se_max_elements_ships', ['min' => 1, 'max' => 255, 'slide' => [1, 30, 1]]),
                    $f('max_fleet_per_build', 'int', 'se_max_fleet_per_build', ['min' => 1, 'slide' => '1,10,100,1000,10000,100000,1000000,10000000']), $f('min_build_time', 'int', 'se_min_build_time', ['unit' => $sec, 'max' => 127, 'slide' => [0, 60, 1]]), $f('factor_university', 'int', 'se_factor_university', ['unit' => '%', 'max' => 100]),
                ]],
                [$LNG['pa_s_trade'], [
                    $f('darkmatter_cost_trader', 'int', 'se_darkmatter_cost_trader', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,50,100,250,500,1000,2500,5000,10000,25000,50000,100000']), $f('trade_charge', 'float', 'se_trader_charge', ['max' => 100, 'unit' => '%']), $f('trade_allowed_ships', 'ships', 'se_trader_ships'),
                    $f('simulator_cost', 'int', 'se_simulator_cost', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,10,25,50,100,250,500,1000,2500']),
                ]],
            ]],
            ['combat', 'bi-shield', $LNG['pa_t_combat'], [
                [$LNG['pa_s_debris'], [
                    $f('debris_percentage_fleet', 'int', 'se_ships_cdr', ['unit' => '%', 'max' => 100]), $f('debris_percentage_defense', 'int', 'se_def_cdr', ['unit' => '%', 'max' => 100]),
                    $f('moon_chance', 'int', 'se_moon_chance', ['unit' => '%', 'max' => 100]), $f('moon_factor', 'float', 'se_moon_factor', ['unit' => '×', 'slide' => [0, 10, 0.1]]), $f('debris_moon', 'bool', 'se_debris_moon'),
                ]],
                [$LNG['pa_s_protection'], [
                    $f('noob_protection', 'bool', 'se_noob_protect'), $f('noob_protection_max_points', 'int', 'se_noob_protect2', ['slide' => '0,500,1000,2500,5000,10000,25000,50000,100000,250000,500000,1000000']), $f('noob_protection_multiplier', 'int', 'se_noob_protect3', ['unit' => '×', 'slide' => [0, 20, 1]]),
                    $f('adm_attack', 'bool', 'se_admin_protection'), $f('vmode_min_time', 'float', 'se_vmode_min_time', ['unit' => $LNG['pa_u_days'], 'scale' => 86400, 'slide' => [0, 30, 0.5]]),
                ]],
                [$LNG['pa_p_fleet'], [
                    $f('max_fleets_per_acs', 'int', 'se_max_fleets_per_acs', ['min' => 1, 'max' => 255, 'slide' => [1, 50, 1]]), $f('gate_wait_time', 'float', 'se_gate_wait_time', ['unit' => $LNG['pa_u_min'], 'scale' => 60, 'slide' => [0, 240, 5]]), $f('silo_factor', 'int', 'se_silo_factor', ['unit' => '×', 'min' => 1, 'max' => 255, 'slide' => [1, 10, 1]]),
                ]],
            ]],
            ['planets', 'bi-globe', $LNG['pa_t_planets'], [
                [$LNG['pa_s_galaxy'], [
                    $f('max_galaxy', 'int', 'se_max_galaxy', ['min' => 1, 'max' => 255, 'slide' => [1, 20, 1]]), $f('max_system', 'int', 'se_max_system', ['min' => 1, 'max' => 65535, 'slide' => [10, 999, 1]]), $f('max_planets', 'int', 'se_max_planets', ['min' => 1, 'max' => 255, 'slide' => [1, 30, 1]]),
                    $f('deuterium_cost_galaxy', 'int', 'se_deuterium_cost_galaxy', ['slide' => '0,5,10,25,50,100,250,500,1000']),
                ]],
                [$LNG['pa_s_colonies'], [
                    $f('min_player_planets', 'int', 'se_planets_min', ['max' => 255, 'slide' => [0, 20, 1]]), $f('planets_tech', 'int', 'se_planets_tech', ['max' => 127, 'slide' => [0, 50, 1]]), $f('planets_per_tech', 'float', 'se_planets_per_tech', ['slide' => [0, 3, 0.1]]), $f('planets_officers', 'int', 'se_planets_officers', ['max' => 127, 'slide' => [0, 20, 1]]),
                ]],
                [$LNG['pa_s_relocate'], [
                    $f('relocate_price', 'int', 'rl_price_dm', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,1000,5000,10000,25000,50000,100000,250000']), $f('relocate_next_time', 'int', 'rl_next_time', ['unit' => $LNG['pa_u_hours'], 'max' => 65535, 'slide' => [0, 336, 1]]),
                    $f('relocate_jump_gate_active', 'int', 'rl_jump_gate_cd_after_relocate', ['unit' => $LNG['pa_u_hours'], 'max' => 65535, 'slide' => [0, 336, 1]]), $f('relocate_move_fleet_directly', 'bool', 'rl_move_fleet_directly'),
                ]],
                [$LNG['pa_s_fields'], [$f('initial_fields', 'int', 'se_initial_fields', ['min' => 1, 'max' => 65535, 'slide' => [50, 500, 1]]), $f('planet_factor', 'float', 'se_planet_factor', ['unit' => '×', 'min' => 0.1, 'slide' => [0.1, 5, 0.1]])]],
                [$LNG['pa_s_sizes'], $sizes, 'range'],
            ]],
            ['start', 'bi-flag', $LNG['pa_t_start'], $start],
            ['expedition', 'bi-compass', $LNG['pa_t_expedition'], [
                [$LNG['pa_s_events'], [
                    $f('expedition_allow_resources_find', 'bool', 'es_allow_resources_finding', ['default' => 1]), $f('expedition_allow_ships_find', 'bool', 'es_allow_ships_finding', ['default' => 1]), $f('expedition_allow_darkmatter_find', 'bool', 'es_allow_dm_finding', ['default' => 1]),
                    $f('expedition_allow_expedition_war', 'bool', 'es_allow_wars', ['default' => 1]), $f('expedition_allow_fleet_loss', 'bool', 'es_allow_fleet_loss', ['default' => 1]), $f('expedition_allow_fleet_delay', 'bool', 'es_allow_fleet_delay', ['default' => 1]),
                    $f('expedition_allow_fleet_speedup', 'bool', 'es_allow_fleet_speedup', ['default' => 1]), $f('expedition_consider_holdtime', 'bool', 'es_consider_hold_time', ['default' => 1]), $f('expedition_consider_same_coordinate', 'bool', 'es_consider_same_coordinate', ['default' => 1]),
                ]],
                [$LNG['es_probabilities'], [
                    $f('expedition_chances_percent_resources', 'float', 'es_chances_percent_resources', ['unit' => '%', 'max' => 100, 'default' => 32.5]), $f('expedition_chances_percent_ships', 'float', 'es_chances_percent_ships', ['unit' => '%', 'max' => 100, 'default' => 22]),
                    $f('expedition_chances_percent_darkmatter', 'float', 'es_chances_percent_darkmatter', ['unit' => '%', 'max' => 100, 'default' => 9]), $f('expedition_chances_percent_pirates', 'float', 'es_chances_percent_pirates', ['unit' => '%', 'max' => 100, 'default' => 8.4]),
                    $f('expedition_factor_resources', 'float', 'es_factor_resources', ['unit' => '×', 'max' => 999, 'default' => 1, 'slide' => [0, 10, 0.1]]), $f('max_dm_missions', 'int', 'se_max_dm_missions', ['min' => 1, 'max' => 255, 'slide' => [1, 20, 1]]),
                    $f('expedition_factor_ships', 'float', 'es_factor_ships', ['unit' => '×', 'max' => 999, 'default' => 1, 'slide' => [0, 10, 0.1]]),
                ]],
                [$LNG['es_darkmatter_yield'], $finds, 'range'],
            ]],
            ['bonus', 'bi-gift', $LNG['pa_t_bonus'], [
                [$LNG['pa_s_quick'], [
                    $f('first_steps', 'bool', 'se_first_steps'), $f('quick_start', 'bool', 'se_quick_start'),
                ]],
                [$LNG['pa_s_login_bonus'], [
                    $f('darkmatter_start', 'int', 'se_darkmatter_start', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,50,100,250,500,1000,2500,5000,10000,25000,50000,100000']), $f('daily_bonus_dm', 'int', 'se_daily_bonus_dm', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,50,100,250,500,1000,2500,5000,10000,25000,50000,100000']),
                    $f('daily_bonus_streak_dm', 'int', 'se_daily_bonus_streak_dm', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,50,100,250,500,1000,2500,5000,10000,25000,50000,100000']), $f('daily_bonus_streak_max', 'int', 'se_daily_bonus_streak_max', ['min' => 1, 'max' => 30, 'slide' => [1, 30, 1]]),
                ]],
                [$LNG['se_ref'], [
                    $f('ref_active', 'bool', 'se_ref_active'), $f('ref_bonus', 'int', 'se_ref_bonus', ['unit' => $LNG['pa_u_dm'], 'slide' => '0,50,100,250,500,1000,2500,5000,10000,25000,50000,100000']), $f('ref_minpoints', 'int', 'se_ref_minpoints', ['slide' => '0,100,500,1000,2500,5000,10000,25000,50000,100000']),
                ]],
            ]],
        ];
    }

    // create universe, display
    /** All universes with name, players and state; create and rename them here */
    public function create(): void
    {
        $db = Database::get();
        $rows = $db->select('SELECT c.uni, c.uni_name, c.game_disable,
            (SELECT COUNT(*) FROM %%USERS%% u WHERE u.universe = c.uni AND u.is_bot = 0) AS players,
            (SELECT COUNT(*) FROM %%USERS%% u WHERE u.universe = c.uni AND u.is_bot = 0 AND u.onlinetime > :active) AS active
            FROM %%CONFIG%% c ORDER BY c.uni;', [':active' => TIMESTAMP - 7 * 86400]);

        $this->assign([
            'universes' => $rows,
            'saved'     => HTTP::_GP('saved', 0),
            'root_uni'  => ROOT_UNI,
        ]);

        $this->display('page.universe.create.tpl');
    }

    public function rename(): void
    {
        $names = $_POST['uni_name'] ?? [];
        if (is_array($names))
        {
            $db = Database::get();
            foreach ($names as $uni => $name)
            {
                $name = trim(strip_tags((string) $name));
                if ($name === '' || mb_strlen($name) > 60)
                {
                    continue;
                }
                $db->update('UPDATE %%CONFIG%% SET uni_name = :name WHERE uni = :uni;', [':name' => $name, ':uni' => (int) $uni]);
            }
            ClearCache();
        }

        HTTP::redirectTo('admin.php?page=universe&mode=create&saved=1');
    }

    public function sendCreate(): void
    {
        // The free-text columns have no default when the database was migrated from
        // ultimateXnova (they stay TEXT there), so set them explicitly.
        $sql = "INSERT INTO %%CONFIG%% SET `users_amount` = 0, `close_reason` = '', `announcement_text` = '',
        `disclaimer_address` = '', `disclaimer_phone` = '', `disclaimer_mail` = '', `disclaimer_notice` = '';";
        $db = Database::get();
        $db->insert($sql, []);
        $universe = (int) $db->lastInsertId();

        // server-wide settings come along, the new universe gets a name of its own
        $source = Config::get(ROOT_UNI);
        $set = ['`uni_name` = :uni_name'];
        $params = [':uni_name' => 'Universum '.$universe, ':uni' => $universe];
        foreach (Config::getGlobalConfigKeys() as $key)
        {
            if (isset($source->$key))
            {
                $set[] = '`'.$key.'` = :'.$key;
                $params[':'.$key] = $source->$key;
            }
        }
        foreach (['theme_color', 'theme_user_choice', 'moduls', 'lang', 'timezone'] as $key)
        {
            if (isset($source->$key) && !in_array($key, Config::getGlobalConfigKeys(), true))
            {
                $set[] = '`'.$key.'` = :'.$key;
                $params[':'.$key] = $source->$key;
            }
        }
        $db->update('UPDATE %%CONFIG%% SET '.implode(', ', $set).' WHERE uni = :uni;', $params);
        ClearCache();

        $this->printMessage(sprintf('Universum %d wurde angelegt.', $universe), [[
            'url'   => 'admin.php?page=universe&uni='.$universe,
            'label' => 'Universum '.$universe.' einrichten',
        ]]);
    }

}
