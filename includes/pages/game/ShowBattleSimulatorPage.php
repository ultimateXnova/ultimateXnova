<?php

/**
 * ultimateXnova: battle simulator. No page of its own any more: it opens on its tube screen (scripts/game/battlesim.js)
 * from every place where an attack starts, already filled with the chosen ships and the latest spy report.
 */
class ShowBattleSimulatorPage extends AbstractGamePage
{
    public static int $require_module = MODULE_SIMULATOR;

    private const TECHS = [109, 110, 111];

    public function __construct()
    {
        parent::__construct();
        if (AJAX_REQUEST || $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->setWindow('ajax');
        }
    }

    /** old links (spy reports carry the units as im[id]=amount) */
    public function show(): void
    {
        $units = [];
        foreach (is_array($_REQUEST['im'] ?? null) ? $_REQUEST['im'] : [] as $id => $amount) {
            if ((int) $id > 200 && (int) $id < 500 && (float) $amount > 0) {
                $units[(int) $id] = (float) $amount;
            }
        }
        $this->assign(['sim_units' => (object) $units]);
        $this->display('page.battleSimulator.default.tpl');
    }

    private static function place(): array
    {
        return [HTTP::_GP('galaxy', 0), HTTP::_GP('system', 0), HTTP::_GP('planet', 0), max(1, HTTP::_GP('type', 1))];
    }

    /** ships of other peoples and of the game itself are only listed when somebody in this battle has them */
    private static function units(array $have): array
    {
        global $RESLIST, $PRICELIST, $LNG;

        $npc = $RESLIST['npc'] ?? [];
        $pirates = array_filter($npc, static fn ($id): bool => ($have[$id] ?? 0) > 0) !== [];
        $out = [];
        foreach (FleetFunctions::withoutCopies(array_merge($RESLIST['fleet'], $pirates ? $npc : [], $RESLIST['defense']), $have) as $id) {
            $unit = ['n' => $LNG['tech'][$id] ?? (string) $id, 'w' => (float) ($PRICELIST[$id]['cost'][901] + $PRICELIST[$id]['cost'][902])];
            if (isset($RESLIST['copy'][$id])) {
                $unit['like'] = (int) $RESLIST['copy'][$id];
            }
            if (in_array($id, $npc)) {
                $unit['npc'] = 1;
            }
            $out[$id] = $unit;
        }

        return $out;
    }

    /** what the player knows: the own ships and techs, and the latest spy report of the target */
    public function data(): void
    {
        global $USER, $PLANET, $RESLIST, $RESOURCE, $LNG;

        [$g, $s, $p, $t] = self::place();
        $ships = [];
        foreach ($RESLIST['fleet'] as $id) {
            if ((float) $PLANET[$RESOURCE[$id]] > 0 && FleetFunctions::GetFleetMaxSpeedByID($id, $USER) > 0) {
                $ships[] = [(int) $id, (float) $PLANET[$RESOURCE[$id]]];
            }
        }
        $level = [];
        foreach (self::TECHS as $id) {
            $level[$id] = (int) $USER[$RESOURCE[$id]];
        }

        $foe = ['name' => '', 'sub' => '', 'units' => [], 'tech' => $level, 'res' => [901 => 0, 902 => 0, 903 => 0], 'when' => '', 'known' => ['tech' => false]];
        $spy = $g > 0 ? CommandCenter::lastSpy((int) $USER['id'], $g, $s, $p, $t) : [];
        if ($spy) {
            $foe['units'] = array_filter(array_map('floatval', (array) ($spy['fleet_list'] ?? []) + (array) ($spy['def_list'] ?? [])), static fn ($n, $id): bool => $n > 0 && $id < 500, ARRAY_FILTER_USE_BOTH);
            $foe['name'] = (string) ($spy['name'] ?? '');
            $foe['sub'] = trim((string) ($spy['owner'] ?? '').' ['.$g.':'.$s.':'.$p.']');
            foreach ($foe['res'] as $id => $none) {
                $foe['res'][$id] = (float) ($spy['res'][$id] ?? 0);
            }
            $foe['when'] = _date($LNG['php_tdformat'], (int) $spy['time'], $USER['timezone']);
            if (!empty($spy['tech_list'])) {
                $foe['tech'] = array_map('intval', array_replace(array_fill_keys(self::TECHS, 0), array_intersect_key((array) $spy['tech_list'], array_flip(self::TECHS))));
                $foe['known']['tech'] = true;
            }
        } elseif ($g > 0) {
            $foe['name'] = '['.$g.':'.$s.':'.$p.']';
        }

        $have = array_column($ships, 1, 0);
        foreach ($foe['units'] as $id => $n) {
            $have[$id] = max($have[$id] ?? 0, $n);
        }
        $txt = ['title' => $LNG['lm_battlesim'], 'close' => $LNG['rep_close'], 'attack' => $LNG['cc_attack'], 'win' => $LNG['cc_won'], 'lose' => $LNG['cc_lost'], 'draw' => $LNG['cc_draw'], 'debris' => $LNG['cc_debris'], 'round' => $LNG['br_round'].' %s'];
        foreach (['you', 'foe', 'run', 'again', 'edit', 'take', 'back', 'add', 'no_spy', 'spy_at', 'guess', 'chance', 'losses', 'loot', 'moon', 'cargo', 'skip', 'need', 'all', 'clear', 'busy', 'poor'] as $key) {
            $txt[$key] = $LNG['sim_'.$key];
        }
        $foe['units'] = (object) $foe['units'];
        $this->sendJSON([
            'me'    => ['name' => $PLANET['name'].' ['.$PLANET['galaxy'].':'.$PLANET['system'].':'.$PLANET['planet'].']', 'ships' => $ships, 'tech' => $level],
            'foe'   => $foe,
            'units' => (object) self::units($have),
            'tech'  => array_intersect_key($LNG['tech'], array_flip([...self::TECHS, 901, 902, 903])),
            'txt'   => $txt,
            'cost'  => (int) Config::get()->simulator_cost,
            'dm'    => (float) $USER['darkmatter'],
            'dmn'   => $LNG['tech'][921],
        ]);
    }

    /** posted amounts of the units one side may have */
    private static function side(string $key, array $allowed): array
    {
        $out = [];
        foreach (is_array($_POST[$key] ?? null) ? $_POST[$key] : [] as $id => $amount) {
            if (in_array((int) $id, $allowed) && is_numeric($amount) && $amount >= 1) {
                $out[(int) $id] = (int) min(1e12, floor((float) $amount));
            }
        }

        return $out;
    }

    private static function levels(string $key): array
    {
        $out = [];
        foreach (self::TECHS as $id) {
            $out[$GLOBALS['RESOURCE'][$id]] = max(0, min(999, (int) ($_POST[$key][$id] ?? 0)));
        }

        return $out;
    }

    /** the battle engine of the game calculates; a handful of repeats gives the chance to win */
    public function run(): void
    {
        global $USER, $RESLIST, $PRICELIST, $LNG;

        $flying = array_map('intval', array_merge($RESLIST['fleet'], $RESLIST['npc'] ?? []));
        $att = self::side('a', $flying);
        $def = self::side('d', array_merge($flying, array_map('intval', $RESLIST['defense'])));
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$att) {
            $this->sendJSON(['ok' => false]);
        }
        $cost = (int) Config::get()->simulator_cost;
        if ($cost > 0) {
            $db = Database::get();
            $db->update('UPDATE %%USERS%% SET darkmatter = darkmatter - :c WHERE id = :u AND darkmatter >= :c2;', [':c' => $cost, ':c2' => $cost, ':u' => (int) $USER['id']]);
            if ($db->rowCount() < 1) {
                $this->sendJSON(['ok' => false, 'poor' => true, 'dm' => (float) $USER['darkmatter']]);
            }
            $USER['darkmatter'] -= $cost; // the page saves the player at its end
        }
        [$g, $s, $p, $t] = self::place();

        require_once 'includes/classes/missions/functions/calculateAttack.php';
        require_once 'includes/classes/missions/functions/calculateSteal.php';

        $me = self::levels('at') + $USER;
        $me['factor'] = getFactors($me, 'attack');
        // of the target only what everybody can see counts (its people), never its officers or boosters
        $foe = self::levels('dt') + ['id' => 0, 'universe' => Universe::current()];
        $foe['factor'] = getFactors($foe, 'attack');
        $owner = $g > 0 ? (Database::get()->selectSingle('SELECT u.* FROM %%PLANETS%% p INNER JOIN %%USERS%% u ON u.id = p.id_owner WHERE p.universe = :u AND p.galaxy = :g AND p.`system` = :s AND p.planet = :p AND p.planet_type = :t LIMIT 1;', [':u' => Universe::current(), ':g' => $g, ':s' => $s, ':p' => $p, ':t' => $t]) ?: []) : [];
        foreach ($owner ? Modules::fire('public.factors', $owner) : [] as $add) {
            foreach (is_array($add) ? $add : [] as $key => $value) {
                if (isset($foe['factor'][$key])) {
                    $foe['factor'][$key] += $value;
                }
            }
        }
        $foe['id'] = -1;
        $flight = ['fleet_resource_metal' => 0, 'fleet_resource_crystal' => 0, 'fleet_resource_deuterium' => 0];
        $config = Config::get();

        $first = null;
        $wins = $runs = 0;
        $until = microtime(true) + 0.4;
        do {
            $attackers = [1 => ['fleetDetail' => $flight, 'player' => $me, 'unit' => $att]];
            $defenders = [0 => ['fleetDetail' => $flight, 'player' => $foe, 'unit' => $def]];
            $r = calculateAttack($attackers, $defenders, $config->debris_percentage_fleet, $config->debris_percentage_defense);
            $first ??= [$r, $attackers];
            $runs++;
            $wins += $r['won'] === 'a' ? 1 : 0;
        } while ($runs < 20 && microtime(true) < $until);

        [$r, $left] = $first;
        $rounds = [];
        foreach ($r['rw'] as $round) {
            $rounds[] = ['a' => (object) (reset($round['attackers'])['unit'] ?? []), 'd' => (object) (reset($round['defenders'])['unit'] ?? [])];
        }

        $store = ['metal' => 0.0, 'crystal' => 0.0, 'deuterium' => 0.0];
        foreach ([901 => 'metal', 902 => 'crystal', 903 => 'deuterium'] as $id => $name) {
            $store[$name] = max(0.0, min(1e18, (float) ($_POST['r'][$id] ?? 0)));
        }
        $loot = $cargo = 0;
        if ($r['won'] === 'a') {
            $store += ['planet' => $p, 'planet_type' => $t];
            $loot = array_sum(calculateSteal($left, $store, true));
            // the same fleet with room for everything shows what is left behind
            $left[1]['unit'][203] = ($left[1]['unit'][203] ?? 0) + 1e15;
            $miss = array_sum(calculateSteal($left, $store, true)) - $loot;
            $cargo = $miss > 1 ? ceil($miss / max(1, $PRICELIST[203]['capacity'] * (1 + $me['factor']['ShipStorage']))) : 0;
        }
        $debris = array_sum($r['debris']['attacker']) + array_sum($r['debris']['defender']);
        $this->sendJSON([
            'ok'       => true,
            'dm'       => (float) $USER['darkmatter'],
            'won'      => $r['won'],
            'chance'   => (int) round($wins * 100 / $runs),
            'rounds'   => $rounds,
            'ground'   => $p !== PLANET_SPACE,
            'lost'     => [(float) $r['unitLost']['attacker'], (float) $r['unitLost']['defender']],
            'loot'     => floor($loot),
            'cargo'    => $cargo > 0 ? [$cargo, $LNG['tech'][203]] : null,
            'debris'   => $debris,
            'recycler' => $debris > 0 ? [ceil($debris / max(1, $PRICELIST[209]['capacity'])), $LNG['tech'][209]] : null,
            'moon'     => (int) min(round($debris / 100000 * $config->moon_factor), $config->moon_chance),
        ]);
    }
}
