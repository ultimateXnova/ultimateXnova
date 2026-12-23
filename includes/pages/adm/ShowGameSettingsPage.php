<?php

/**
 *  ultimateXnova
 *  Game rules: costs and values of everything that can be built, rapid fire and requirements
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowGameSettingsPage extends AbstractAdminPage
{
    protected string $page_scope = 'global';
    private const LOG_TARGET = 6;
    /** tab => [list name in $RESLIST, class numbers in the table, columns] */
    private const LISTS = [
        'build'    => ['build', '0', ['cost901', 'cost902', 'cost903', 'cost911', 'cost921', 'factor', 'max_level']],
        'tech'     => ['tech', '100', ['cost901', 'cost902', 'cost903', 'cost911', 'cost921', 'factor', 'max_level']],
        'fleet'    => ['fleet', '200', ['cost901', 'cost902', 'cost903', 'cost921', 'attack', 'defend', 'capacity', 'speed1', 'speed2', 'consumption1', 'consumption2']],
        'defs'     => ['defense', '400, 401, 500', ['cost901', 'cost902', 'cost903', 'cost921', 'attack', 'defend']],
        'officers' => ['officers', '600, 700', ['cost921', 'factor', 'max_level']],
    ];
    /** tab => [table, table with the defaults, column of the other element, column of the number] */
    private const RULES = [
        'rapidfire' => ['%%VARS_RAPIDFIRE%%', '%%VARS_RAPIDFIRE_DEFAULT%%', 'rapidfire_id', 'shoots'],
        'require'   => ['%%VARS_REQUIRE%%', '%%VARS_REQUIRE_DEFAULT%%', 'require_id', 'require_level'],
    ];

    public function __construct()
    {
        parent::__construct();
    }

    private static function label(string $column): string
    {
        global $LNG;

        return str_starts_with($column, 'cost') ? $LNG['tech'][(int) substr($column, 4)] : $LNG['pa_g_'.$column];
    }

    /** @return int[] */
    private static function ids(string ...$lists): array
    {
        global $RESLIST, $LNG;
        $ids = [];
        foreach ($lists as $list)
        {
            $ids = array_merge($ids, $RESLIST[$list] ?? []);
        }

        return array_values(array_filter(array_unique($ids), static fn ($id): bool => isset($LNG['tech'][$id])));
    }

    /** @return array{0: int[], 1: int[]} the elements that may have a rule, and those a rule may name */
    private static function sides(string $tab): array
    {
        return $tab === 'rapidfire'
            ? [self::ids('fleet', 'defense'), self::ids('fleet', 'defense')]
            : [self::ids('build', 'tech', 'fleet', 'defense', 'missile', 'officers'), self::ids('build', 'tech')];
    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();
        $vars = array_column($db->select('SELECT * FROM %%VARS%%;'), null, 'element_id');
        $names = ['build' => ['pa_p_build', 'bi-building'], 'tech' => ['pa_p_tech', 'bi-mortarboard'], 'fleet' => ['pa_p_fleet', 'bi-rocket-takeoff'], 'defs' => ['pa_p_defs', 'bi-shield'],
            'officers' => ['pa_officers', 'bi-person-badge'], 'rapidfire' => ['pa_g_rapidfire', 'bi-lightning'], 'require' => ['pa_g_require', 'bi-diagram-2']];
        $lists = $rules = $tabs = [];
        foreach (self::LISTS as $tab => [$list, , $columns])
        {
            $rows = [];
            foreach (self::ids($list, ...(['defs' => ['missile'], 'officers' => ['dmfunc']][$tab] ?? [])) as $id)
            {
                if (isset($vars[$id]))
                {
                    $values = [];
                    foreach ($columns as $column)
                    {
                        $values[$column] = $vars[$id][$column] === null ? null : (string) (float) $vars[$id][$column];
                    }
                    $rows[] = ['id' => $id, 'name' => $LNG['tech'][$id], 'values' => $values];
                }
            }
            $lists[] = ['key' => $tab, 'heads' => array_map([self::class, 'label'], $columns), 'rows' => $rows];
        }
        foreach (self::RULES as $tab => [$table, , $other, $number])
        {
            $groups = [];
            foreach ($db->select('SELECT element_id AS e, '.$other.' AS o, '.$number.' AS n FROM '.$table.' ORDER BY element_id, '.$other.';') as $row)
            {
                $groups[(int) $row['e']][] = ['id' => (int) $row['o'], 'name' => $LNG['tech'][(int) $row['o']] ?? '#'.$row['o'], 'value' => (int) $row['n']];
            }
            $rows = [];
            foreach ($groups as $id => $list)
            {
                $rows[] = ['id' => $id, 'name' => $LNG['tech'][$id] ?? '#'.$id, 'list' => $list];
            }
            [$left, $right] = self::sides($tab);
            $option = static fn (int $id): array => [$id, $LNG['tech'][$id]];
            $rules[] = ['key' => $tab, 'rows' => $rows, 'left' => array_map($option, $left), 'right' => array_map($option, $right)];
        }
        foreach ($names as $key => [$label, $icon])
        {
            $tabs[] = ['key' => $key, 'label' => $LNG[$label], 'icon' => $icon];
        }
        $this->assign(['tabs' => $tabs, 'lists' => $lists, 'rules' => $rules, 'tab' => preg_replace('/\W/', '', HTTP::_GP('t', ''))]);
        $this->display('page.rules.default.tpl');
    }

    private function finish(string $tab, array $old, array $new): void
    {
        global $LNG;
        if ($new !== [])
        {
            PlayerAdmin::log(3, self::LOG_TARGET, $old, $new);
            ClearCache();
        }
        $this->done($new === [] ? $LNG['pa_no_change'] : sprintf($LNG['pa_saved_n'], count($new)), 'admin.php?page=gameSettings&t='.$tab);
    }

    public function save(): void
    {
        global $LNG;
        self::requirePost();
        $tab = self::post('tab');
        if (!isset(self::LISTS[$tab]))
        {
            $this->redirectTo('admin.php?page=gameSettings');
        }
        $db = Database::get();
        [$list, , $columns] = self::LISTS[$tab];
        $ids = self::ids($list, ...(['defs' => ['missile'], 'officers' => ['dmfunc']][$tab] ?? []));
        $old = $new = [];
        foreach (is_array($_POST['v'] ?? null) ? $_POST['v'] : [] as $id => $values)
        {
            if (!is_array($values) || !in_array((int) $id, $ids, true))
            {
                continue;
            }
            $row = $db->selectSingle('SELECT * FROM %%VARS%% WHERE element_id = :id;', [':id' => (int) $id]);
            $set = $params = [];
            foreach ($values as $column => $value)
            {
                $value = is_string($value) ? str_replace(',', '.', trim($value)) : '';
                if (!in_array($column, $columns, true) || $row === null || ($row[$column] ?? null) === null || !is_numeric($value) || $value < 0)
                {
                    continue;
                }
                $value = $column === 'factor' ? round((float) $value, 3) : min(str_starts_with($column, 'cost') ? 1.0E+15 : 4294967295, round((float) $value));
                if ((float) $row[$column] === (float) $value)
                {
                    continue;
                }
                $set[] = '`'.$column.'` = :'.$column;
                $params[':'.$column] = $value;
                $name = $LNG['tech'][(int) $id].': '.self::label($column);
                $old[$name] = $row[$column];
                $new[$name] = $value;
            }
            if ($set !== [])
            {
                $db->update('UPDATE %%VARS%% SET '.implode(', ', $set).' WHERE element_id = :id;', $params + [':id' => (int) $id]);
            }
        }
        $this->finish($tab, $old, $new);
    }

    /** Rapid fire or requirements: 0 removes a rule */
    public function saveRules(): void
    {
        global $LNG;
        self::requirePost();
        $tab = self::post('tab');
        if (!isset(self::RULES[$tab]))
        {
            $this->redirectTo('admin.php?page=gameSettings');
        }
        $db = Database::get();
        [$table, , $other, $number] = self::RULES[$tab];
        [$left, $right] = self::sides($tab);
        $wanted = is_array($_POST['r'] ?? null) ? $_POST['r'] : [];
        if ((int) self::post('add_value') > 0)
        {
            $wanted[(int) self::post('add_left')][(int) self::post('add_right')] = self::post('add_value');
        }
        $known = [];
        foreach ($db->select('SELECT element_id AS e, '.$other.' AS o, '.$number.' AS n FROM '.$table.';') as $row)
        {
            $known[(int) $row['e']][(int) $row['o']] = (int) $row['n'];
        }
        $old = $new = [];
        foreach ($wanted as $id => $list)
        {
            foreach (is_array($list) ? $list : [] as $to => $value)
            {
                $before = $known[(int) $id][(int) $to] ?? null;
                $value = max(0, min(100000, (int) (is_string($value) ? $value : 0)));
                if ($before === $value || ($before === null && ($value === 0 || !in_array((int) $id, $left, true) || !in_array((int) $to, $right, true) || (int) $id === (int) $to)))
                {
                    continue;
                }
                $params = [':e' => (int) $id, ':o' => (int) $to];
                if ($value === 0)
                {
                    $db->delete('DELETE FROM '.$table.' WHERE element_id = :e AND '.$other.' = :o;', $params);
                }
                elseif ($before === null)
                {
                    $db->insert('INSERT INTO '.$table.' SET element_id = :e, '.$other.' = :o, '.$number.' = :n;', $params + [':n' => $value]);
                }
                else
                {
                    $db->update('UPDATE '.$table.' SET '.$number.' = :n WHERE element_id = :e AND '.$other.' = :o;', $params + [':n' => $value]);
                }
                $name = ($LNG['tech'][(int) $id] ?? '#'.(int) $id).' → '.($LNG['tech'][(int) $to] ?? '#'.(int) $to);
                $old[$name] = (string) (int) $before;
                $new[$name] = (string) $value;
            }
        }
        $this->finish($tab, $old, $new);
    }

    public function restore(): void
    {
        global $LNG;
        self::requirePost();
        $tab = self::post('tab');
        $db = Database::get();
        if (isset(self::LISTS[$tab]))
        {
            $class = ' WHERE class IN ('.self::LISTS[$tab][1].')';
            $db->nativeQuery('DELETE FROM %%VARS%%'.$class.';');
            $db->nativeQuery('INSERT INTO %%VARS%% SELECT * FROM %%VARS_DEFAULT%%'.$class.';');
        }
        elseif (isset(self::RULES[$tab]))
        {
            [$table, $default] = self::RULES[$tab];
            $db->nativeQuery('DELETE FROM '.$table.';');
            $db->nativeQuery('INSERT INTO '.$table.' SELECT * FROM '.$default.';');
        }
        else
        {
            $this->redirectTo('admin.php?page=gameSettings');
        }
        PlayerAdmin::log(3, self::LOG_TARGET, [], [$LNG['pa_g_restored'] => $tab]);
        ClearCache();
        $this->done($LNG['pa_g_restored'].'.', 'admin.php?page=gameSettings&t='.$tab);
    }
}
