<?php

/** Why a fleet cannot leave; the message is for the player */
final class FleetOrderError extends RuntimeException
{
}

/**
 * The order of a player to send ships: all rules in one place.
 * check() looks only at the target as long as no ships are chosen, send() wants everything.
 */
final class FleetOrder
{
    /** the missions a player can choose, in the order of the page: id => icon */
    public const GOALS = [15 => 'bi-compass', 1 => 'bi-lightning-charge', 6 => 'bi-eye', 3 => 'bi-box-seam', 4 => 'bi-house-door', 8 => 'bi-recycle', 7 => 'bi-flag',
        5 => 'bi-shield-check', 9 => 'bi-radioactive', 11 => 'bi-stars', 17 => 'bi-arrow-left-right', 16 => 'bi-shop'];
    /** mission => the ships of which one has to fly along */
    public const NEEDS = [6 => [210], 7 => [208], 8 => [209, 219], 9 => [214], 11 => [220]];
    /** seconds between several expeditions of one order */
    private const GAP = 10;

    private int $mission;
    private array $at;
    private array $ships;
    private array $place = [];
    private array $owner = [];
    private array $allowed = [];
    private array $flight = [];
    private int $arrival = 0;

    /** $order: mission, galaxy, system, planet, type, ships [id => amount], and as far as needed speed, stay, group, fleets, cargo [901 => …], trade */
    public function __construct(private array $order)
    {
        $config = Config::get();
        $this->mission = (int) $order['mission'];
        $this->at = [(int) $order['galaxy'], (int) $order['system'], (int) $order['planet'], (int) $order['type']];
        // these missions have only one possible kind of place
        [$this->at[2], $this->at[3]] = match ($this->mission) {
            15      => [$config->max_planets + 1, 1],
            16      => [$config->max_planets + 2, 1],
            8       => [$this->at[2], 2],
            default => [$this->at[2], $this->at[3]],
        };
        $this->ships = array_filter($order['ships'] ?? [], static fn ($n): bool => $n >= 1);
    }

    /** the order as the fleet page sends it */
    public static function fromRequest(): self
    {
        global $PLANET, $RESLIST;
        $ships = [];
        foreach ($RESLIST['fleet'] as $id)
        {
            $id === 212 || $ships[$id] = max(0, floor(HTTP::_GP('ship'.$id, 0.0)));
        }

        return new self([
            'mission' => HTTP::_GP('mission', 0),
            'galaxy'  => HTTP::_GP('galaxy', (int) $PLANET['galaxy']),
            'system'  => HTTP::_GP('system', (int) $PLANET['system']),
            'planet'  => HTTP::_GP('planet', (int) $PLANET['planet']),
            'type'    => HTTP::_GP('type', 1),
            'ships'   => $ships,
            'speed'   => HTTP::_GP('speed', 10),
            'stay'    => HTTP::_GP('staytime', 0),
            'group'   => HTTP::_GP('fleet_group', 0),
            'fleets'  => HTTP::_GP('fleets', 1),
            'cargo'   => [901 => HTTP::_GP('metal', 0.0), 902 => HTTP::_GP('crystal', 0.0), 903 => HTTP::_GP('deuterium', 0.0)],
            'trade'   => ['type' => HTTP::_GP('markettype', 0), 'res' => HTTP::_GP('resEx', 1), 'amount' => HTTP::_GP('exchange', 0.0), 'see' => HTTP::_GP('visibility', 0), 'time' => HTTP::_GP('maxFlightTime', 0)],
        ]);
    }

    /** the kind of a ship: cargo, combat, probe, colony, recycler or dark */
    public static function kind(int $id): string
    {
        $base = FleetFunctions::baseShip($id);
        $known = [208 => 'colony', 209 => 'recycler', 210 => 'probe', 219 => 'recycler', 220 => 'dark'];

        return $known[$base] ?? (($GLOBALS['COMBATCAPS'][$id]['attack'] ?? 0) * 200 < $GLOBALS['PRICELIST'][$id]['capacity'] ? 'cargo' : 'combat');
    }

    /** what stands at the target, as far as the player may know it */
    public function place(): array
    {
        return [
            'name'   => (string) ($this->place['name'] ?? ''),
            'player' => (string) ($this->owner['username'] ?? ''),
            'own'    => (int) ($this->owner['id'] ?? 0) === (int) $GLOBALS['USER']['id'],
            'debris' => (float) ($this->place['debris_metal'] ?? 0) + (float) ($this->place['debris_crystal'] ?? 0),
        ];
    }

    /**
     * The missions that make sense at a place. $goals: mission => why it cannot be chosen at all, '' if it can.
     * @return array{type: int, moon: bool, goals: int[], no: array<int, string>, name: string, player: string, own: bool, debris: float}
     */
    public static function fitting(array $at, array $goals): array
    {
        global $PLANET;

        [$g, $s, $p, $type] = $at;
        $kinds = array_map(intval(...), array_column(Database::get()->select('SELECT planet_type FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND `system` = :s AND planet = :p;', [
            ':u' => Universe::current(), ':g' => $g, ':s' => $s, ':p' => $p,
        ]), 'planet_type'));
        $moon = in_array(3, $kinds, true);
        $type = $type === 3 && $moon ? 3 : 1;
        $here = [$g, $s, $p] === [(int) $PLANET['galaxy'], (int) $PLANET['system'], (int) $PLANET['planet']];
        if ($here && $moon)
        {
            // from the planet only its moon can be meant, and the other way round
            $type = (int) $PLANET['planet_type'] === 3 ? 1 : 3;
        }

        $deep = (int) Config::get()->max_planets + 1;
        $fit = $no = $about = [];
        foreach ($goals as $id => $lock)
        {
            // expeditions and trading have a position of their own, and nothing else goes there
            if (($id === 15) !== ($p === $deep) || ($id === 16) !== ($p === $deep + 1))
            {
                continue;
            }
            $order = new self(['mission' => $id, 'galaxy' => $g, 'system' => $s, 'planet' => $p, 'type' => $type]);
            try
            {
                $order->check();
                $why = $lock;
            }
            catch (FleetOrderError $e)
            {
                $why = $e->getMessage();
            }
            $about = $about === [] || $about['name'] === '' ? $order->place() : $about;
            if ($why === '')
            {
                $fit[] = $id;
            }
            else
            {
                $no[$id] = $why;
            }
        }

        return ['type' => $type, 'moon' => $moon && !$here, 'goals' => $fit, 'no' => $no] + $about + ['name' => '', 'player' => '', 'own' => false, 'debris' => 0.0];
    }

    /** @throws FleetOrderError */
    public function check(): void
    {
        $this->target();
        $this->owner();
        $this->mission();
        if ($this->ships !== [])
        {
            $this->ships();
        }
    }

    /**
     * Sends the ships.
     * @return array{mission: int, at: string, arrive: int, back: int, fleets: int}
     * @throws FleetOrderError
     */
    public function send(): array
    {
        global $USER, $PLANET, $RESOURCE;

        if ($this->ships === [])
        {
            $this->no('fg_pick');
        }
        $this->check();

        ['duration' => $duration, 'fuel' => $fuel, 'stay' => $stay, 'cargo' => $cargo, 'fleets' => $fleets] = $this->flight;
        $arrive = TIMESTAMP + $duration;
        $group = $this->mission === 2 ? (int) $this->order['group'] : 0;
        if ($group > 0)
        {
            // the slowest fleet sets the time for all
            if ($arrive > $this->arrival)
            {
                FleetFunctions::setACSTime($arrive - $this->arrival, $group);
            }
            else
            {
                $arrive = $this->arrival;
            }
        }

        for ($i = 0; $i < $fleets; $i++)
        {
            foreach ($cargo as $id => $amount)
            {
                $PLANET[$RESOURCE[$id]] -= $amount;
            }
            $PLANET[$RESOURCE[903]] -= $fuel;
            $later = $i * self::GAP;
            $fleet_id = FleetFunctions::sendFleet(
                $this->ships,
                $this->mission,
                $USER['id'],
                $PLANET['id'],
                $PLANET['galaxy'],
                $PLANET['system'],
                $PLANET['planet'],
                $PLANET['planet_type'],
                (int) ($this->owner['id'] ?? 0),
                (int) ($this->place['id'] ?? 0),
                ...[...$this->at, $cargo, $arrive + $later, $arrive + $later + $stay, $arrive + $later + $stay + $duration, $group, 0]
            );
        }

        if ($this->mission === 16)
        {
            $trade = $this->order['trade'];
            Database::get()->insert('INSERT INTO %%TRADES%% SET transaction_type = :type, seller_fleet_id = :fleet, filter_visibility = :see,
                filter_flighttime = :time, ex_resource_type = :res, ex_resource_amount = :amount;', [
                ':type' => $trade['type'], ':fleet' => $fleet_id, ':see' => $trade['see'], ':time' => $trade['time'] * 3600, ':res' => $trade['res'], ':amount' => $trade['amount'],
            ]);
        }

        return ['mission' => $this->mission, 'at' => $this->at[0].':'.$this->at[1].':'.$this->at[2], 'arrive' => $arrive, 'back' => $arrive + $stay + $duration, 'fleets' => $fleets];
    }

    /** the place: does it exist, and does it fit the mission */
    private function target(): void
    {
        global $USER, $PLANET, $LNG, $RESOURCE;

        if (inVacationMode($USER))
        {
            $this->no('fl_vacation_mode_active');
        }
        $config = Config::get();
        [$g, $s, $p, $type] = $this->at;
        if ($g < 1 || $g > $config->max_galaxy || $s < 1 || $s > $config->max_system || $p < 1
            || ($p > $config->max_planets + 2 && $p !== PLANET_SPACE) || !in_array($type, [1, 2, 3], true))
        {
            $this->no('fl_invalid_target');
        }
        if ([$g, $s, $p, $type] === [(int) $PLANET['galaxy'], (int) $PLANET['system'], (int) $PLANET['planet'], (int) $PLANET['planet_type']])
        {
            $this->no('fl_error_same_planet');
        }

        if ($this->mission === 15 || $this->mission === 11)
        {
            if ($this->mission === 15 && (int) $USER[$RESOURCE[124]] === 0)
            {
                throw new FleetOrderError(sprintf($LNG['fl_need_research'], $LNG['tech'][124]));
            }
            if (FleetFunctions::GetCurrentFleets($USER['id'], $this->mission, true) >= $this->limit())
            {
                $this->no('fl_no_expedition_slot');
            }
        }
        if ($this->mission === 15 || $this->mission === 16)
        {
            return;
        }

        $this->place = Database::get()->selectSingle('SELECT id, name, id_owner, debris_metal, debris_crystal, destroyed FROM %%PLANETS%%
            WHERE universe = :u AND galaxy = :g AND `system` = :s AND planet = :p AND planet_type = :t;', [
            ':u' => Universe::current(), ':g' => $g, ':s' => $s, ':p' => $p, ':t' => $type === 3 ? 3 : 1,
        ]) ?: [];

        if ($this->mission === 7)
        {
            match (true) {
                $type !== 1            => $this->no('fl_only_planets_colonizable'),
                $this->place !== []    => $this->no('fl_target_exists'),
                $p > $config->max_planets => $this->no('fl_invalid_target'),
                !PlayerUtil::allowPlanetPosition($p, $USER) => $this->no('fa_not_enough_tech_colony'),
                default                => null,
            };

            return;
        }
        if ($this->place === [])
        {
            $this->no($type === 3 ? 'fl_error_no_moon' : 'fl_no_target');
        }
        if ((int) $this->place['destroyed'] !== 0)
        {
            $this->no('fl_error_not_avalible');
        }
        if ($type === 2 && $this->place['debris_metal'] + $this->place['debris_crystal'] <= 0)
        {
            $this->no('fl_error_empty_derbis');
        }
        if (($this->mission === 9 || $this->mission === 11) && $type !== 3)
        {
            $this->no('fl_error_no_moon');
        }
    }

    private function limit(): int
    {
        return $this->mission === 11 ? FleetFunctions::getDMMissionLimit($GLOBALS['USER']) : FleetFunctions::getExpeditionLimit($GLOBALS['USER']);
    }

    /** the player at the target: protection, holidays, friendship */
    private function owner(): void
    {
        global $USER, $LNG;

        $id = (int) ($this->place['id_owner'] ?? 0);
        $own = $id === (int) $USER['id'];
        $db = Database::get();
        if ($id > 0)
        {
            $this->owner = $own ? $USER : ($db->selectSingle('SELECT user.*, stat.total_points FROM %%USERS%% AS user
                LEFT JOIN %%USER_POINTS%% AS stat ON stat.id_owner = user.id WHERE user.id = :id;', [':id' => $id]) ?: []);
        }
        // the planet of a deleted player: nobody to meet, but its debris can be collected
        if ($this->place !== [] && $this->owner === [] && $this->mission !== 8)
        {
            $this->no('fl_empty_target');
        }
        if ($own && in_array($this->mission, [1, 2, 5, 6, 9, 17], true))
        {
            $this->no('fg_own');
        }
        if (!$own && in_array($this->mission, [4, 11], true))
        {
            $this->no('fl_deploy_only_your_planets');
        }
        if ($this->mission !== 8 && $id > 0 && !$own)
        {
            if (inVacationMode($this->owner))
            {
                $this->no('fl_in_vacation_player');
            }
            if (ENABLE_MULTIALERT && (int) $USER['authlevel'] !== AUTH_ADM && $USER['user_lastip'] === $this->owner['user_lastip']
                && (int) $db->selectSingle('SELECT (SELECT COUNT(*) FROM %%MULTI%% WHERE user_id = :a) + (SELECT COUNT(*) FROM %%MULTI%% WHERE user_id = :b) AS n;', [':a' => $USER['id'], ':b' => $id], 'n') !== 2)
            {
                $this->no('fl_multi_alarm');
            }
        }
        $blocked = fleetBlocked($USER, $id, $this->mission);
        if ($blocked !== '')
        {
            throw new FleetOrderError($blocked);
        }

        if (in_array($this->mission, [1, 2, 9], true) && FleetFunctions::CheckBash((int) $this->place['id']))
        {
            $this->no('fl_bash_protection');
        }
        if (in_array($this->mission, [1, 2, 5, 6, 9], true))
        {
            if ((int) Config::get()->adm_attack === 1 && $this->owner['authattack'] > $USER['authlevel'])
            {
                $this->no('fl_admin_attack');
            }
            $me = $USER + ($db->selectSingle('SELECT total_points FROM %%USER_POINTS%% WHERE id_owner = :id;', [':id' => $USER['id']]) ?: ['total_points' => 0]);
            $guard = CheckNoobProtec($me, $this->owner, $this->owner);
            // the level protection only stops attacks: holding and spying stay possible
            $level = !in_array($this->mission, [5, 6], true);
            foreach (['Noob' => ['fl_player_is_noob', 'fl_level_noob', 'NoobPlayer'], 'Strong' => ['fl_player_is_strong', 'fl_level_strong', 'StrongPlayer']] as $kind => [$points, $levels, $any])
            {
                if ($guard['Points'.$kind])
                {
                    $this->no($points);
                }
                if ($level && $guard[$any])
                {
                    throw new FleetOrderError(sprintf($LNG[$levels], $guard['TargetLevel'], $guard['OwnLevel']));
                }
            }
        }

        if ($this->mission === 5 && ((int) $USER['ally_id'] === 0 || (int) $this->owner['ally_id'] !== (int) $USER['ally_id'])
            && (int) $db->selectSingle('SELECT COUNT(*) AS n FROM %%BUDDY%% WHERE id NOT IN (SELECT id FROM %%BUDDY_REQUEST%%)
                AND ((owner = :a AND sender = :b) OR (owner = :c AND sender = :d));', [':a' => $id, ':b' => $USER['id'], ':c' => $USER['id'], ':d' => $id], 'n') === 0)
        {
            $this->no('fl_no_same_alliance');
        }
        if ($this->mission === 17)
        {
            $theirs = $this->owner + ['factor' => getFactors($this->owner)];
            foreach ([109 => 'Attack', 110 => 'Defensive', 111 => 'Shield'] as $tech => $factor)
            {
                $strength = static fn (array $who): float => $who[$GLOBALS['RESOURCE'][$tech]] * 10 + $who['factor'][$factor] * 100;
                if ($strength($USER) < $strength($theirs))
                {
                    $this->no('fl_stronger_techs');
                }
            }
        }
    }

    /** the mission itself: switched on, right ships, right group */
    private function mission(): void
    {
        global $USER, $LNG;

        $group = (int) ($this->order['group'] ?? 0);
        if ($this->mission === 1 && $group > 0)
        {
            $this->arrival = (int) Database::get()->selectSingle('SELECT acs.arrive_time FROM %%USERS_ACS%% JOIN %%ACS%% acs ON acs.id = acs_id
                WHERE acs_id = :acs AND user_id = :me AND acs.target = :target AND :max > (SELECT COUNT(*) FROM %%FLEETS%% WHERE fleet_group = :acs2);', [
                ':acs' => $group, ':me' => $USER['id'], ':target' => $this->place['id'], ':max' => Config::get()->max_fleets_per_acs, ':acs2' => $group,
            ], 'arrive_time');
            // a group that has left or is full: an attack of its own
            $this->mission = $this->arrival > TIMESTAMP ? 2 : 1;
        }

        $need = self::NEEDS[$this->mission] ?? [];
        $names = implode(' / ', array_map(static fn (int $id): string => $LNG['tech'][$id], $need));
        if ($this->ships !== [] && $need !== [])
        {
            if (array_intersect($need, array_keys($this->ships)) === [])
            {
                throw new FleetOrderError(sprintf($LNG['fg_need'], $names));
            }
            if (in_array($this->mission, [6, 11], true) && count($this->ships) > 1)
            {
                throw new FleetOrderError(sprintf($LNG['fg_only'], $names));
            }
        }
        $this->allowed = FleetFunctions::GetFleetMissions($USER, [
            'galaxy' => $this->at[0], 'system' => $this->at[1], 'planet' => $this->at[2], 'planettype' => $this->at[3],
            'IsAKS'  => $this->mission === 2 ? $group : 0, 'Ship' => $this->ships ?: [$need[0] ?? 202 => 1],
        ], $this->place + ['id_owner' => 0, 'debris_metal' => 0, 'debris_crystal' => 0]);
        if (!in_array($this->mission, $this->allowed['MissionSelector']))
        {
            $this->no('fl_invalid_mission');
        }
    }

    /** the ships and what they carry */
    private function ships(): void
    {
        global $USER, $PLANET, $RESOURCE;

        $free = FleetFunctions::GetMaxFleetSlots($USER) - FleetFunctions::GetCurrentFleets($USER['id']);
        if ($free <= 0)
        {
            $this->no('fl_no_slots');
        }
        foreach ($this->ships as $id => $amount)
        {
            if ($amount > $PLANET[$RESOURCE[$id]])
            {
                $this->no('fl_not_all_ship_avalible');
            }
        }
        // several expeditions share the ships
        $fleets = 1;
        if ($this->mission === 15)
        {
            $fleets = (int) max(1, min($this->order['fleets'] ?? 1, $free, $this->limit() - FleetFunctions::GetCurrentFleets($USER['id'], 15, true)));
            $this->ships = array_filter(array_map(static fn ($n): float => floor($n / $fleets), $this->ships));
        }
        $speed = $this->ships === [] ? 0 : FleetFunctions::GetFleetMaxSpeed($this->ships, $USER);
        if ($speed <= 0)
        {
            $this->no('fg_pick');
        }

        $percent = (int) ($this->order['speed'] ?? 10);
        $factor = FleetFunctions::GetGameSpeedFactor();
        $distance = FleetFunctions::GetTargetDistance([$PLANET['galaxy'], $PLANET['system'], $PLANET['planet']], $this->at);
        $duration = FleetFunctions::GetMissionDuration(FleetFunctions::CheckUserSpeed($percent) ? $percent : 10, $speed, $distance, $factor, $USER);
        $fuel = FleetFunctions::GetFleetConsumption($this->ships, $duration, $distance, $USER, $factor);
        if ($fuel * $fleets > $PLANET[$RESOURCE[903]])
        {
            $this->no('fl_not_enough_deuterium');
        }

        $stay = 0;
        if (in_array($this->mission, [5, 11, 15, 16], true))
        {
            $hours = $this->allowed['StayBlock'];
            $choice = (int) ($this->order['stay'] ?? 0) ?: (int) array_key_first($hours);
            isset($hours[$choice]) || $this->no('fl_hold_time_not_exists');
            $stay = (int) round($hours[$choice] * 3600);
        }

        $cargo = [901 => 0, 902 => 0, 903 => 0];
        if ($fleets === 1)
        {
            foreach ($cargo as $id => $none)
            {
                $cargo[$id] = max(0, min(floor((float) ($this->order['cargo'][$id] ?? 0)), floor($PLANET[$RESOURCE[$id]] - ($id === 903 ? $fuel : 0))));
            }
        }
        $sum = array_sum($cargo);
        $offer = $this->mission === 16 ? (int) $this->order['trade']['type'] : 0;
        if ($sum < 1 && ($this->mission === 3 || ($this->mission === 16 && $offer === 0)))
        {
            $this->no('fl_no_noresource');
        }
        if ($this->mission === 16)
        {
            $offer === 1 && $sum > 0 && $this->no('fl_fleetmarket_no_resources');
            ($this->order['trade']['amount'] < 1 || $this->order['trade']['amount'] > 1e50) && $this->no('fl_no_noresource_exchange');
        }
        // probes have next to no hold: their fuel does not have to fit in
        if ($sum > 0 || $this->mission !== 6)
        {
            $sum > FleetFunctions::GetFleetRoom($this->ships) - $fuel && $this->no('fl_not_enough_space');
        }

        $this->flight = ['duration' => $duration, 'fuel' => $fuel, 'stay' => $stay, 'cargo' => $cargo, 'fleets' => $fleets];
    }

    private function no(string $text): never
    {
        throw new FleetOrderError($GLOBALS['LNG'][$text]);
    }
}
