<?php

/**
 * Brings the resources of the other planets to the current one: a small window to choose from, then the transfer
 */
class ShowCollectMinesPage extends AbstractGamePage
{
    public static int $require_module = MODULE_COLLECT_MINES;

    private const RES = [901 => 'metal', 902 => 'crystal', 903 => 'deuterium'];

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('popup');
    }

    public function show(): void
    {
        $this->render();
    }

    public function collect(): void
    {
        global $USER, $PLANET;

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || $this->block() !== null)
        {
            $this->render();
        }

        $ids = array_map('intval', (array) ($_POST['planets'] ?? []));
        $kinds = array_intersect(self::RES, array_map('strval', (array) ($_POST['res'] ?? [])));
        $sum = array_fill_keys(self::RES, 0.0);

        $chosen = array_filter($this->others(), static fn (array $p): bool => in_array((int) $p['id'], $ids, true));
        if ($chosen === [] || $kinds === [])
        {
            $this->render();
        }

        $db = Database::get();
        // the clock is set first and only once, so two clicks at the same time collect a single time
        $db->update('UPDATE %%USERS%% SET last_collect_mine_time = :now WHERE id = :id AND last_collect_mine_time <= :before;', [
            ':now'    => TIMESTAMP,
            ':id'     => $USER['id'],
            ':before' => TIMESTAMP - $this->pause(),
        ]);
        if ($db->rowCount() === 0)
        {
            $this->render();
        }
        $USER['last_collect_mine_time'] = TIMESTAMP;

        $eco = new ResourceUpdate();
        foreach ($chosen as $planet)
        {
            [$USER, $planet] = $eco->CalcResource($USER, $planet, true);
            $take = array_fill_keys(self::RES, 0.0);
            foreach ($kinds as $kind)
            {
                $take[$kind] = max(0.0, floor((float) $planet[$kind]));
                $sum[$kind] += $take[$kind];
            }
            $db->update('UPDATE %%PLANETS%% SET metal = GREATEST(0, metal - :metal), crystal = GREATEST(0, crystal - :crystal), deuterium = GREATEST(0, deuterium - :deuterium)
                WHERE id = :id AND id_owner = :user;', [
                ':metal'     => $take['metal'],
                ':crystal'   => $take['crystal'],
                ':deuterium' => $take['deuterium'],
                ':id'        => $planet['id'],
                ':user'      => $USER['id'],
            ]);
        }
        foreach ($sum as $kind => $amount)
        {
            $PLANET[$kind] += $amount;
        }

        $this->render($sum);
    }

    /** seconds between two transfers */
    private function pause(): int
    {
        return max(0, (int) $GLOBALS['config']->collect_mine_time_minutes) * 60;
    }

    /** why it does not work right now: [text, seconds left], or null */
    private function block(): ?array
    {
        global $USER, $LNG, $config;

        if (inVacationMode($USER))
        {
            return [$LNG['cm_error_1'], 0];
        }
        if (!$config->collect_mines_under_attack && (int) Database::get()->selectSingle('SELECT COUNT(*) AS count FROM %%FLEETS%%
            WHERE fleet_owner != :user AND fleet_mess = 0 AND fleet_target_owner = :user AND fleet_mission = 1
            AND hasCanceled = 0 AND fleet_start_time < :soon;', [':user' => $USER['id'], ':soon' => TIMESTAMP + 5 * 60], 'count') > 0)
        {
            return [$LNG['cm_error_2'], 0];
        }
        $left = (int) $USER['last_collect_mine_time'] + $this->pause() - TIMESTAMP;

        return $left > 0 ? [$LNG['cm_error_3'], $left] : null;
    }

    private function others(): array
    {
        global $USER, $PLANET;

        return Database::get()->select("SELECT * FROM %%PLANETS%% WHERE id_owner = :user AND destroyed = '0' AND id != :here ORDER BY galaxy, system, planet, planet_type;", [
            ':user' => $USER['id'],
            ':here' => $PLANET['id'],
        ]);
    }

    /** @param array<string,float>|null $done what just arrived */
    private function render(?array $done = null): void
    {
        global $USER, $PLANET, $config;

        $list = [];
        if ($done === null)
        {
            $eco = new ResourceUpdate(false, false); // only counts, nothing is saved
            foreach ($this->others() as $p)
            {
                [, $p] = $eco->CalcResource($USER, $p);
                $row = ['id' => (int) $p['id'], 'name' => $p['name'], 'image' => $p['image'], 'pos' => $p['galaxy'].':'.$p['system'].':'.$p['planet'], 'moon' => (int) $p['planet_type'] === 3];
                foreach (self::RES as $kind)
                {
                    $row[$kind] = max(0, floor((float) $p[$kind]));
                }
                $row['all'] = $row['metal'] + $row['crystal'] + $row['deuterium'];
                $list[] = $row;
            }
        }
        $here = [];
        foreach (self::RES as $id => $kind)
        {
            $here[$kind] = ['id' => $id, 'have' => floor((float) $PLANET[$kind]), 'max' => floor((float) $PLANET[$kind.'_max'] * (float) $config->max_overflow)];
        }
        $block = $done === null ? $this->block() : null;

        $this->assign([
            'cm_list'  => $list,
            'cm_here'  => $here,
            'cm_name'  => $PLANET['name'],
            'cm_done'  => $done,
            'cm_block' => $block,
            'cm_any'   => array_sum(array_column($list, 'all')) > 0,
            'cm_pause' => (int) ($this->pause() / 60),
        ]);
        $this->display('page.collectMines.default.tpl');
    }
}
