<?php

/**
 *  ultimateXnova
 *  Fleets under way: search, filter by mission, stop and release single fleets.
 */

require_once 'includes/classes/PlayerAdmin.php';
require_once 'includes/classes/FleetFunctions.php';

class ShowFleetsPage extends AbstractAdminPage
{
    private const STATES = [FLEET_OUTWARD => ['pa_fl_out', 'bi-arrow-right'], FLEET_RETURN => ['pa_fl_back', 'bi-arrow-left'], FLEET_HOLD => ['pa_fl_hold', 'bi-pause']];

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();
        $universe = Universe::getEmulated();
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $mission = HTTP::_GP('m', 0);
        $sorts = ['arrival' => ['e.time', 'ASC'], 'ships' => ['f.fleet_amount', 'DESC'], 'owner' => ['us.username', 'ASC'], 'mission' => ['f.fleet_mission', 'ASC']];
        $sort = HTTP::_GP('sort', 'arrival');
        $sort = isset($sorts[$sort]) ? $sort : 'arrival';
        $dir = strtoupper(HTTP::_GP('dir', $sorts[$sort][1])) === 'DESC' ? 'DESC' : 'ASC';

        $from = ' FROM %%FLEETS%% f LEFT JOIN %%FLEETS_EVENT%% e ON e.fleetID = f.fleet_id LEFT JOIN %%USERS%% us ON us.id = f.fleet_owner
            LEFT JOIN %%USERS%% ut ON ut.id = f.fleet_target_owner LEFT JOIN %%PLANETS%% ps ON ps.id = f.fleet_start_id LEFT JOIN %%PLANETS%% pt ON pt.id = f.fleet_end_id
            LEFT JOIN %%ACS%% a ON a.id = f.fleet_group WHERE f.fleet_universe = :u';
        $params = [':u' => $universe];
        if ($search !== '')
        {
            $from .= " AND CONCAT_WS(' ', us.username, ut.username, ps.name, pt.name, CONCAT(f.fleet_start_galaxy, ':', f.fleet_start_system, ':', f.fleet_start_planet),
                CONCAT(f.fleet_end_galaxy, ':', f.fleet_end_system, ':', f.fleet_end_planet), CONCAT('#', f.fleet_id)) LIKE :q";
            $params[':q'] = '%'.addcslashes($search, '%_\\').'%';
        }
        $chips = [];
        $all = 0;
        foreach ($db->select('SELECT f.fleet_mission AS m, COUNT(*) AS c'.$from.' GROUP BY f.fleet_mission ORDER BY f.fleet_mission;', $params) as $row)
        {
            $chips[] = ['id' => (int) $row['m'], 'label' => $LNG['type_mission_'.$row['m']] ?? '#'.$row['m'], 'count' => (int) $row['c']];
            $all += (int) $row['c'];
        }
        $total = $all;
        if ($mission > 0)
        {
            $from .= ' AND f.fleet_mission = :m';
            $params[':m'] = $mission;
            $total = array_column($chips, 'count', 'id')[$mission] ?? 0;
        }
        $pages = max(1, (int) ceil($total / PlayerAdmin::PER_PAGE));
        $page = min(max(1, HTTP::_GP('p', 1)), $pages);
        $place = static fn (array $f, string $side, ?string $name): array => [
            'name' => self::esc($name ?? ''), 'coords' => $f['fleet_'.$side.'_galaxy'].':'.$f['fleet_'.$side.'_system'].':'.$f['fleet_'.$side.'_planet'],
            'type' => (int) $f['fleet_'.$side.'_type'], 'id' => $name === null ? 0 : (int) $f['fleet_'.$side.'_id'],
        ];
        $rows = [];
        foreach ($db->select('SELECT f.*, e.time AS event_time, e.`lock` AS event_lock, us.username AS owner_name, ut.username AS target_name, ps.name AS start_name, pt.name AS end_name, a.name AS acs_name'
            .$from.' ORDER BY '.$sorts[$sort][0].' '.$dir.', f.fleet_id LIMIT '.(($page - 1) * PlayerAdmin::PER_PAGE).', '.PlayerAdmin::PER_PAGE.';', $params) as $f)
        {
            $ships = [];
            foreach (FleetFunctions::unserialize((string) $f['fleet_array']) as $id => $count)
            {
                $ships[] = ['id' => (int) $id, 'name' => $LNG['tech'][$id] ?? $id, 'count' => pretty_number((float) $count)];
            }
            $cargo = [];
            foreach ([901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 921 => 'darkmatter'] as $id => $column)
            {
                if ((float) $f['fleet_resource_'.$column] > 0)
                {
                    $cargo[] = ['id' => $id, 'name' => $LNG['tech'][$id], 'count' => pretty_number((float) $f['fleet_resource_'.$column])];
                }
            }
            $state = self::STATES[(int) $f['fleet_mess']] ?? self::STATES[FLEET_OUTWARD];
            $rows[] = [
                'id' => (int) $f['fleet_id'], 'mission' => $LNG['type_mission_'.$f['fleet_mission']] ?? '#'.$f['fleet_mission'], 'hostile' => in_array((int) $f['fleet_mission'], [1, 2, 6, 9, 10], true),
                'acs' => self::esc($f['acs_name'] ?? ''), 'state' => $LNG[$state[0]], 'icon' => $state[1], 'amount' => pretty_number((float) $f['fleet_amount']), 'ships' => $ships, 'cargo' => $cargo,
                'owner_id' => (int) $f['fleet_owner'], 'owner' => self::esc($f['owner_name'] ?? '–'), 'target_id' => (int) $f['fleet_target_owner'], 'target' => self::esc($f['target_name'] ?? ''),
                'from' => $place($f, 'start', $f['start_name']), 'to' => $place($f, 'end', $f['end_name']),
                'time' => $this->when($f['event_time']), 'left' => (int) $f['event_time'] > TIMESTAMP ? pretty_time((int) $f['event_time'] - TIMESTAMP) : '',
                'locked' => !empty($f['event_lock']) || (int) $f['fleet_busy'] === 1, 'broken' => $f['event_time'] === null,
            ];
        }
        $query = ['page' => 'fleets', 'm' => $mission, 'q' => $search];
        $this->assign([
            'rows' => $rows, 'chips' => $chips, 'all' => $all, 'mission' => $mission, 'q' => self::esc($search), 'total' => sprintf($LNG['pa_total'], pretty_number($total)),
            'heads' => self::heads(['mission' => $LNG['pa_mission'], 'owner' => $LNG['pa_owner'], 'way' => $LNG['pa_way'], 'ships' => $LNG['pa_ships'], 'arrival' => $LNG['pa_arrival'], 'act' => ''],
                $query, $sort, $dir, array_map(static fn (array $s): string => $s[1], $sorts)),
            'pager' => self::pager($query + ['sort' => $sort, 'dir' => $dir], $page, $pages),
        ]);
        $this->display('page.fleets.default.tpl');
    }

    /** Holds a fleet where it is, or lets it go on */
    public function lock(): void
    {
        global $LNG;
        self::requirePost();
        $id = (int) self::post('id', '0');
        $lock = self::post('lock') === '1' ? 1 : 0;
        $db = Database::get();
        $fleet = $db->selectSingle('SELECT fleet_id, fleet_owner FROM %%FLEETS%% WHERE fleet_id = :id AND fleet_universe = :u;', [':id' => $id, ':u' => Universe::getEmulated()]) ?: [];
        if ($fleet !== [])
        {
            $db->update('UPDATE %%FLEETS%% SET fleet_busy = :l WHERE fleet_id = :id;', [':l' => $lock, ':id' => $id]);
            $db->update('UPDATE %%FLEETS_EVENT%% SET `lock` = :l WHERE fleetID = :id;', [':l' => $lock === 1 ? 'ADM_LOCK' : null, ':id' => $id]);
            PlayerAdmin::log(1, (int) $fleet['fleet_owner'], ['fleet_lock' => $lock === 1 ? '' : '#'.$id], ['fleet_lock' => $lock === 1 ? '#'.$id : '—']);
        }
        $this->done($fleet !== [] ? $LNG['pa_saved'] : $LNG['pa_err_fleet'], 'admin.php?page=fleets', $fleet !== []);
    }
}
