<?php

/**
 *  ultimateXnova
 *  Cronjobs: what runs when, and what ran last
 */

require_once 'includes/classes/PlayerAdmin.php';
require_once 'includes/classes/Cronjob.php';

class ShowCronjobPage extends AbstractAdminPage
{
    protected string $page_scope = 'global';
    private const URL = 'admin.php?page=cronjob';
    /** column => [text, smallest, largest value] */
    private const TIMES = ['min' => ['cronjob_min', 0, 59], 'hours' => ['cronjob_hours', 0, 23], 'dom' => ['cronjob_dom', 1, 31], 'month' => ['cronjob_month', 1, 12], 'dow' => ['cronjob_dow', 0, 6]];

    public function __construct()
    {
        parent::__construct();
    }

    /** @return string[] */
    private static function classes(): array
    {
        $list = array_column(Database::get()->select('SELECT DISTINCT class FROM %%CRONJOBS%%;'), 'class');
        foreach (glob('includes/classes/cronjob/*.class.php') ?: [] as $file)
        {
            $list[] = basename($file, '.class.php');
        }
        $list = array_unique($list);
        sort($list);

        return $list;
    }

    public function show(): void
    {
        global $LNG;
        $jobs = [];
        foreach (Database::get()->select('SELECT c.*, (SELECT MAX(l.executionTime) FROM %%CRONJOBS_LOG%% l WHERE l.cronjobId = c.cronjobID) AS last FROM %%CRONJOBS%% c ORDER BY c.isActive DESC, c.nextTime;') as $row)
        {
            $last = $row['last'] ? (int) strtotime($row['last']) : 0;
            $times = [];
            foreach (self::TIMES as $column => [$label])
            {
                $times[] = ['key' => $column, 'label' => $LNG[$label], 'value' => self::esc($row[$column])];
            }
            $jobs[] = ['id' => (int) $row['cronjobID'], 'name' => self::esc($row['name']), 'class' => self::esc($row['class']), 'on' => (int) $row['isActive'] === 1, 'locked' => !empty($row['lock']), 'times' => $times,
                'next' => $this->when($row['nextTime']), 'late' => (int) $row['isActive'] === 1 && (int) $row['nextTime'] < TIMESTAMP - 3600, 'last' => $this->when($last), 'ago' => $this->ago($last)];
        }
        $empty = [];
        foreach (self::TIMES as $column => [$label])
        {
            $empty[] = ['key' => $column, 'label' => $LNG[$label], 'value' => $column === 'min' ? '0' : '*'];
        }
        $this->assign(['jobs' => $jobs, 'classes' => self::classes(), 'empty' => $empty]);
        $this->display('page.cronjob.overview.tpl');
    }

    private static function valid(string $value, int $min, int $max): bool
    {
        if ($value === '*' || preg_match('~^\*/([1-9]\d?)$~', $value))
        {
            return true;
        }
        if (!preg_match('/^\d{1,2}(,\d{1,2})*$/', $value))
        {
            return false;
        }
        $all = array_map('intval', explode(',', $value));

        return min($all) >= $min && max($all) <= $max;
    }

    public function save(): void
    {
        global $LNG;
        self::requirePost();
        $db = Database::get();
        $id = (int) self::post('id');
        $values = ['name' => mb_substr(strip_tags(self::post('name')), 0, 32), 'class' => self::post('class')];
        $wrong = [];
        if ($values['name'] === '')
        {
            $wrong[] = $LNG['cronjob_name'];
        }
        if (!in_array($values['class'], self::classes(), true))
        {
            $wrong[] = $LNG['cronjob_class'];
        }
        foreach (self::TIMES as $column => [$label, $min, $max])
        {
            $values[$column] = str_replace(' ', '', self::post($column));
            if (!self::valid($values[$column], $min, $max))
            {
                $wrong[] = $LNG[$label];
            }
        }
        if ($wrong !== [])
        {
            $this->done($LNG['pa_err_values'].' '.implode(', ', $wrong), self::URL, false);
        }
        $old = $id > 0 ? $db->selectSingle('SELECT name, class, min, hours, dom, month, dow FROM %%CRONJOBS%% WHERE cronjobID = :id;', [':id' => $id]) : [];
        $set = implode(', ', array_map(static fn (string $c): string => '`'.$c.'` = :'.$c, array_keys($values)));
        $params = array_combine(array_map(static fn (string $c): string => ':'.$c, array_keys($values)), $values);
        if ($id > 0 && $old)
        {
            $db->update('UPDATE %%CRONJOBS%% SET '.$set.' WHERE cronjobID = :id;', $params + [':id' => $id]);
        }
        else
        {
            $db->insert('INSERT INTO %%CRONJOBS%% SET '.$set.', isActive = 0;', $params);
            $id = (int) $db->lastInsertId();
        }
        Cronjob::reCalculateCronjobs($id);
        PlayerAdmin::log(3, 8, $old ?: [], $values);
        $this->done($LNG['pa_saved'], self::URL);
    }

    /** Switch on or off, release a stuck job, delete */
    public function change(): void
    {
        global $LNG;
        self::requirePost();
        $db = Database::get();
        $id = (int) self::post('id');
        $job = $db->selectSingle('SELECT name, isActive FROM %%CRONJOBS%% WHERE cronjobID = :id;', [':id' => $id]);
        if (!$job)
        {
            $this->redirectTo(self::URL);
        }
        switch (self::post('do'))
        {
            case 'switch':
                $on = (int) $job['isActive'] === 1 ? 0 : 1;
                $db->update('UPDATE %%CRONJOBS%% SET isActive = :on WHERE cronjobID = :id;', [':on' => $on, ':id' => $id]);
                if ($on === 1)
                {
                    Cronjob::reCalculateCronjobs($id);
                }
                PlayerAdmin::log(3, 8, [$job['name'] => $on ? '–' : '✓'], [$job['name'] => $on ? '✓' : '–']);
                break;
            case 'release':
                $db->update('UPDATE %%CRONJOBS%% SET `lock` = NULL WHERE cronjobID = :id;', [':id' => $id]);
                break;
            case 'delete':
                $db->delete('DELETE FROM %%CRONJOBS%% WHERE cronjobID = :id;', [':id' => $id]);
                $db->delete('DELETE FROM %%CRONJOBS_LOG%% WHERE cronjobId = :id;', [':id' => $id]);
                PlayerAdmin::log(3, 8, [$LNG['cronjob_name'] => $job['name']], [$LNG['cronjob_name'] => '—']);
                break;
        }
        $this->done($LNG['pa_saved'], self::URL);
    }
}
