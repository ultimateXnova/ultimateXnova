<?php

/**
 *  ultimateXnova
 *  Planets and moons: list with search, and one page per planet with everything on it.
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowPlanetsPage extends AbstractAdminPage
{
    private const LIST_URL = 'admin.php?page=planets';

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $type = HTTP::_GP('t', '') === 'moon' ? 'moon' : 'planet';
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $defaults = ['name' => 'ASC', 'coords' => 'ASC', 'owner' => 'ASC', 'fields' => 'DESC', 'res' => 'DESC', 'active' => 'DESC'];
        $sort = HTTP::_GP('sort', 'coords');
        $sort = isset($defaults[$sort]) ? $sort : 'coords';
        $dir = strtoupper(HTTP::_GP('dir', $defaults[$sort])) === 'DESC' ? 'DESC' : 'ASC';
        $result = PlayerAdmin::findPlanets(Universe::getEmulated(), $type, $search, $sort, $dir, HTTP::_GP('p', 1));

        $rows = [];
        foreach ($result['rows'] as $row)
        {
            $rows[] = [
                'id' => (int) $row['id'], 'name' => self::esc($row['name']), 'image' => $row['image'], 'coords' => $row['galaxy'].':'.$row['system'].':'.$row['planet'],
                'moon' => $type === 'planet' ? (int) $row['id_moon'] : 0, 'owner_id' => (int) $row['id_owner'], 'owner' => self::esc($row['username'] ?? '–'), 'bot' => (int) $row['is_bot'] === 1,
                'fields' => $row['field_current'].' / '.CalculateMaxPlanetFields($row),
                'metal' => pretty_number((float) $row['metal']), 'crystal' => pretty_number((float) $row['crystal']), 'deuterium' => pretty_number((float) $row['deuterium']),
                'ago' => $this->ago($row['last_update']), 'updated' => $this->when($row['last_update']),
            ];
        }
        $query = ['page' => 'planets', 't' => $type, 'q' => $search];
        $this->assign([
            'rows' => $rows, 'type' => $type, 'q' => self::esc($search), 'total' => sprintf($LNG['pa_total'], pretty_number($result['total'])),
            'heads' => self::heads(['name' => $LNG['pa_name'], 'coords' => $LNG['pa_coords'], 'owner' => $LNG['pa_owner'], 'fields' => $LNG['pa_fields'], 'res' => $LNG['pa_resources'], 'active' => $LNG['pa_seen']],
                $query, $sort, $dir, $defaults),
            'pager' => self::pager($query + ['sort' => $sort, 'dir' => $dir], $result['page'], $result['pages']),
        ]);
        $this->display('page.planets.list.tpl');
    }

    /** @return array{0: array, 1: array} planet and owner */
    private function target(bool $write): array
    {
        global $LNG;
        if ($write)
        {
            self::requirePost();
        }
        $planet = PlayerAdmin::planet(HTTP::_GP('id', 0), Universe::getEmulated());
        if ($planet === [])
        {
            $this->done($LNG['pa_err_planet'], self::LIST_URL, false);
        }
        $owner = PlayerAdmin::get((int) $planet['id_owner'], (int) $planet['universe']);
        if ($write && !$this->mayEdit($owner))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL.'&mode=edit&id='.$planet['id'], false);
        }

        return [$planet, $owner];
    }

    private function mayEdit(array $owner): bool
    {
        return allowedTo('planets_edit') && ($owner === [] || PlayerAdmin::mayTouch($owner));
    }

    public function edit(): void
    {
        global $LNG, $RESLIST, $RESOURCE;
        [$planet, $owner] = $this->target(false);
        $moon = (int) $planet['planet_type'] === 3;
        $groups = [];
        foreach (['build' => 'pa_p_build', 'fleet' => 'pa_p_fleet', 'defense' => 'pa_p_defs'] as $list => $label)
        {
            $items = [];
            foreach ($RESLIST[$list] as $id)
            {
                if (isset($RESLIST['copy'][$id]) && $planet[$RESOURCE[$id]] < 1)
                {
                    continue;
                }
                $level = $planet[$RESOURCE[$id]];
                if ($list === 'build' && !in_array($id, $RESLIST['allow'][$planet['planet_type']]) && (int) $level === 0)
                {
                    continue;
                }
                $items[] = ['id' => $id, 'name' => $LNG['tech'][$id], 'level' => number_format((float) $level, 0, '', '')];
            }
            $groups[] = ['key' => $list, 'label' => $LNG[$label], 'items' => $items];
        }
        $resources = [];
        foreach (['metal' => 901, 'crystal' => 902, 'deuterium' => 903] as $column => $id)
        {
            $resources[] = ['id' => $id, 'column' => $column, 'name' => $LNG['tech'][$id], 'value' => number_format((float) $planet[$column], 0, '', ''), 'hour' => pretty_number((float) $planet[$column.'_perhour'])];
        }
        $queues = [];
        foreach (['building' => 'b_building_id', 'shipyard' => 'b_shipyard_id'] as $queue => $column)
        {
            $items = @unserialize((string) $planet[$column], ['allowed_classes' => false]);
            $list = [];
            foreach (is_array($items) ? $items : [] as $item)
            {
                $list[] = ($LNG['tech'][(int) $item[0]] ?? $item[0]).' · '.pretty_number((float) $item[1]);
            }
            $queues[] = ['key' => $queue, 'label' => $LNG['pa_log_queue_'.$queue], 'items' => $list];
        }
        $other = $moon
            ? Database::get()->selectSingle('SELECT id, name FROM %%PLANETS%% WHERE id_moon = :id;', [':id' => $planet['id']])
            : ((int) $planet['id_moon'] > 0 ? Database::get()->selectSingle('SELECT id, name FROM %%PLANETS%% WHERE id = :id;', [':id' => $planet['id_moon']]) : []);
        $may_edit = $this->mayEdit($owner);

        $this->assign([
            'planet' => [
                'id' => (int) $planet['id'], 'name' => self::esc($planet['name']), 'image' => $planet['image'], 'moon' => $moon,
                'coords' => $planet['galaxy'].':'.$planet['system'].':'.$planet['planet'], 'field_max' => (int) $planet['field_max'], 'diameter' => (int) $planet['diameter'],
                'fields' => $planet['field_current'].' / '.CalculateMaxPlanetFields($planet), 'temp' => $planet['temp_min'].' … '.$planet['temp_max'].' °C',
                'debris_metal' => number_format((float) $planet['debris_metal'], 0, '', ''), 'debris_crystal' => number_format((float) $planet['debris_crystal'], 0, '', ''),
                'ago' => $this->ago($planet['last_update']), 'updated' => $this->when($planet['last_update']), 'energy' => pretty_number((float) $planet['energy'] + (float) $planet['energy_used']),
                'home' => (int) ($owner['id_planet'] ?? 0) === (int) $planet['id'],
            ],
            'owner' => $owner === [] ? [] : ['id' => (int) $owner['id'], 'name' => self::esc($owner['username'])],
            'other' => empty($other) ? [] : ['id' => (int) $other['id'], 'name' => self::esc($other['name'])],
            'groups' => $groups, 'resources' => $resources, 'queues' => $queues, 'may_edit' => $may_edit,
            'may_players' => self::mayOpen('ShowPlayersPage'), 'may_create' => allowedTo('players_create'),
            'tab' => HTTP::_GP('t', 'build'),
        ]);
        $this->display('page.planets.edit.tpl');
    }

    private function back(array $planet, string $error, string $tab): void
    {
        global $LNG;
        $this->done($error === '' ? $LNG['pa_saved'] : $LNG[$error], self::LIST_URL.'&mode=edit&id='.$planet['id'].'&t='.$tab, $error === '');
    }

    public function save(): void
    {
        [$planet] = $this->target(true);
        $elements = is_array($_POST['e'] ?? null) ? $_POST['e'] : [];
        $values = array_filter(array_intersect_key($_POST, array_flip(['metal', 'crystal', 'deuterium', 'debris_metal', 'debris_crystal', 'field_max', 'diameter', 'name'])), 'is_string');
        $this->back($planet, PlayerAdmin::savePlanet($planet, $elements, $values), preg_replace('/\W/', '', self::post('tab', 'build')));
    }

    public function clearQueue(): void
    {
        [$planet] = $this->target(true);
        $this->back($planet, PlayerAdmin::clearQueue($planet, self::post('queue')), 'more');
    }

    public function move(): void
    {
        [$planet] = $this->target(true);
        $ok = preg_match('/^(\d{1,3}):(\d{1,4}):(\d{1,3})$/', self::post('coords'), $m) === 1 && (int) $planet['planet_type'] === 1;
        $this->back($planet, $ok ? PlayerAdmin::movePlanet($planet, (int) $m[1], (int) $m[2], (int) $m[3]) : 'pa_err_position', 'more');
    }

    public function delete(): void
    {
        global $LNG;
        [$planet, $owner] = $this->target(true);
        if (self::post('confirm') !== $planet['name'])
        {
            $this->back($planet, 'pa_err_confirm', 'more');
        }
        $error = PlayerAdmin::deletePlanet($planet);
        if ($error !== '')
        {
            $this->back($planet, $error, 'more');
        }
        $this->done(sprintf($LNG['pa_deleted'], self::esc($planet['name'])), $owner === [] ? self::LIST_URL : 'admin.php?page=players&mode=view&t=planets&id='.$owner['id']);
    }
}
