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

class ShowReportPage extends AbstractReportPage
{
    private function BCWrapperPreRev2321(mixed $combat_report): mixed
    {
        if (isset($combat_report['moon']['desfail']))
        {
            $combat_report['moon'] = [
                'moonName'            => $combat_report['moon']['name'],
                'moonChance'          => $combat_report['moon']['chance'],
                'moonDestroySuccess'  => !$combat_report['moon']['desfail'],
                'fleetDestroyChance'  => $combat_report['moon']['chance2'],
                'fleetDestroySuccess' => !$combat_report['moon']['fleetfail'],
            ];
        }
        elseif (isset($combat_report['moon'][0]))
        {
            $combat_report['moon'] = [
                'moonName'            => $combat_report['moon'][1],
                'moonChance'          => $combat_report['moon'][0],
                'moonDestroySuccess'  => !$combat_report['moon'][2],
                'fleetDestroyChance'  => $combat_report['moon'][3],
                'fleetDestroySuccess' => !$combat_report['moon'][4],
            ];
        }

        if (isset($combat_report['simu']))
        {
            $combat_report['additionalInfo'] = $combat_report['simu'];
        }

        if (isset($combat_report['debris'][0]))
        {
            $combat_report['debris'] = [
                901 => $combat_report['debris'][0],
                902 => $combat_report['debris'][1],
            ];
        }

        if (!empty($combat_report['steal']['metal']))
        {
            $combat_report['steal'] = [
                901 => $combat_report['steal']['metal'],
                902 => $combat_report['steal']['crystal'],
                903 => $combat_report['steal']['deuterium'],
            ];
        }

        return $combat_report;
    }

    public function battlehall(): void
    {
        global $LNG;
        $config = Config::get();

        $db = Database::get();

        $rid = HTTP::_GP('id', '');

        $sql = "SELECT
			raport, time,
			(
				SELECT
				GROUP_CONCAT(username SEPARATOR ' & ') as attacker
				FROM %%USERS%%
				WHERE id IN (SELECT uid FROM %%TOPKB_USERS%% 
                WHERE %%TOPKB_USERS%%.rid = %%RW%%.rid AND role = 1)
			) as attacker,
			(
				SELECT
				GROUP_CONCAT(username SEPARATOR ' & ') as defender
				FROM %%USERS%%
				WHERE id IN (SELECT uid FROM %%TOPKB_USERS%% 
                WHERE %%TOPKB_USERS%%.rid = %%RW%%.rid AND role = 2)
			) as defender
			FROM %%RW%%
			WHERE rid = :reportID;";

        $report_data = $db->selectSingle($sql, [
            ':reportID' => $rid,
        ]);

        if (!$report_data)
        {
            $this->printMessage($LNG['sys_raport_not_found']);
        }

        $info = [$report_data["attacker"], $report_data["defender"]];

        $combat_report = ReportStore::unpack($report_data['raport']);
        $combat_report['time'] = _date(
            $LNG['php_tdformat'],
            $combat_report['time'],
            $config->timezone
        );

        $combat_report = $this->BCWrapperPreRev2321($combat_report);

        $this->assign([
            'Raport'    => $this->tableRounds($combat_report),
            'embed'     => (int) HTTP::_GP('embed', 0) === 1,
            'Info'      => $info,
            'hall'      => true,
            'viewer'    => '',
            'replayUrl' => '',
            'pageTitle' => $LNG['lm_topkb'],
        ]);

        $this->display('shared.mission.raport.tpl');
    }

    /**
     * One table per player and round: every ship the player started with, its count now, what it lost
     * in this round and its combat values (a ship that is gone keeps the values it started with)
     */
    private function tableRounds(array $report): array
    {
        $first = $report['rounds'][0] ?? null;
        if (!is_array($first))
        {
            return $report;
        }
        foreach ($report['rounds'] as $r => $round)
        {
            $sum = ['attacker' => 0, 'defender' => 0];
            foreach (['attacker', 'defender'] as $side)
            {
                foreach (($round[$side] ?? []) as $i => $player)
                {
                    $rows = [];
                    $alive = 0;
                    foreach (($first[$side][$i]['ships'] ?? []) as $id => $start)
                    {
                        $now = $player['ships'][$id] ?? null;
                        $count = (float) ($now[0] ?? 0);
                        $before = $r > 0 ? (float) ($report['rounds'][$r - 1][$side][$i]['ships'][$id][0] ?? 0) : $count;
                        $alive += $count > 0 ? 1 : 0;
                        $sum[$side] += $count;
                        $rows[] = [
                            'id'     => $id,
                            'count'  => $count,
                            'lost'   => max(0, $before - $count),
                            'weapon' => $now[1] ?? $start[1] ?? 0,
                            'shield' => $now[2] ?? $start[2] ?? 0,
                            'armour' => $now[3] ?? $start[3] ?? 0,
                        ];
                    }
                    $report['rounds'][$r][$side][$i]['rows'] = $rows;
                    $report['rounds'][$r][$side][$i]['alive'] = $alive;
                }
            }
            // units left per side, shown on the round timeline
            $report['rounds'][$r]['sum'] = ['a' => $sum['attacker'], 'd' => $sum['defender']];
        }

        return $report;
    }

    /** 3D replay of a battle (premium module views3d) */
    public function replay(): void
    {
        global $LNG;

        $views = Modules::views();
        if (!isset($views['battle_replay']))
        {
            $this->redirectTo('report.php?page=report&id='.rawurlencode((string) HTTP::_GP('id', '')));
        }

        $rid = HTTP::_GP('id', '');
        $report_data = Database::get()->selectSingle('SELECT raport, attacker, defender FROM %%RW%% WHERE rid = :reportID;', [':reportID' => $rid]);
        if (empty($report_data))
        {
            $this->printMessage($LNG['sys_raport_not_found']);
        }

        $combat_report = $this->BCWrapperPreRev2321(ReportStore::unpack($report_data['raport']));
        $rounds = [];
        $ids = [];
        $side_names = ['attacker' => [], 'defender' => []];
        foreach ($combat_report['rounds'] ?? [] as $round)
        {
            $out = ['a' => [], 'd' => [], 'info' => isset($round['info']) ? array_map(static fn ($v) => $v === null ? null : (float) $v, $round['info']) : null];
            foreach (['attacker' => 'a', 'defender' => 'd'] as $key => $side)
            {
                foreach ($round[$key] ?? [] as $player)
                {
                    $name = $combat_report['players'][$player['userID']]['name'] ?? '';
                    $side_names[$key][$name] = true;
                    foreach ($player['ships'] ?? [] as $element_id => $ship)
                    {
                        $out[$side][$element_id] = ($out[$side][$element_id] ?? 0) + (int) $ship[0];
                        $ids[$element_id] = true;
                    }
                }
            }
            $out['a'] = (object) $out['a'];
            $out['d'] = (object) $out['d'];
            $rounds[] = $out;
        }
        // units that did not survive the first round still need their ids (from the first round they are listed)
        $names = [];
        foreach (array_keys($ids) as $element_id)
        {
            $names[$element_id] = $LNG['tech'][$element_id] ?? (string) $element_id;
        }

        $koords = $combat_report['koords'] ?? [0, 0, 0, 1];
        // the base of the defender: real planet type, a standard set of buildings (their levels stay private)
        $planet_type = (int) ($koords[3] ?? 1);
        // the planet's owner is the last defender of the list (helpers come first); the report also tells the universe
        $defenders = array_values(array_filter(array_map('intval', explode(',', (string) $report_data['defender']))));
        $owner = $defenders === [] ? [] : (Database::get()->selectSingle('SELECT * FROM %%USERS%% WHERE id = :id;', [':id' => end($defenders)]) ?: []);
        $planet_image = (string) Database::get()->selectSingle('SELECT image FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND `system` = :s AND planet = :p AND planet_type = :t;', [':u' => (int) ($owner['universe'] ?? Universe::current()), ':g' => (int) $koords[0], ':s' => (int) $koords[1], ':p' => (int) $koords[2], ':t' => $planet_type], 'image');
        $base_type = $planet_type == 3 ? 'mond' : preg_replace('/planet.*$/', '', $planet_image);
        $base_levels = $planet_type == 3
            ? [41 => 5, 42 => 4, 43 => 2, 14 => 6, 21 => 4, 22 => 3, 23 => 3, 24 => 2]
            : [1 => 20, 2 => 18, 3 => 14, 4 => 22, 6 => 8, 12 => 5, 14 => 10, 15 => 3, 21 => 8, 22 => 6, 23 => 6, 24 => 5, 31 => 8, 33 => 2, 34 => 2, 44 => 1];
        $base_defense = [];
        foreach ($rounds[0]['d'] ?? [] as $element_id => $amount)
        {
            if ($element_id >= 400 && $element_id < 500) $base_defense[$element_id] = (float) $amount;
        }
        $base = [
            'type'       => in_array($base_type, ['trocken', 'wuesten', 'dschjungel', 'eis', 'wasser', 'normaltemp', 'gas', 'mond'], true) ? $base_type : 'trocken',
            'site'       => PlayerUtil::landscape((int) $koords[0], (int) $koords[1], (int) $koords[2], $planet_type),
            'levels'     => $base_levels,
            'ships'      => (object) [],
            'defense'    => (object) $base_defense,
            'attack'     => ['debris' => 0, 'force' => false],
            'incoming'   => 0,
            'production' => ['metal' => 1, 'crystal' => 1, 'deuterium' => 1],
        ];
        if ($owner !== [])
        {
            // the look of the attacked player's buildings; an empty planet stands for the standard set
            $base = Modules::filter('base.view', $base, $owner, []);
        }
        // the attacking fleet has the look of the people of the player who leads it (the first of the list)
        $attacker = (int) explode(',', (string) $report_data['attacker'])[0];
        $attacker = $attacker > 0 ? (Database::get()->selectSingle('SELECT * FROM %%USERS%% WHERE id = :id;', [':id' => $attacker]) ?: []) : [];
        $att_look = $attacker === [] ? '' : (string) (Modules::filter('base.view', [], $attacker, ['id' => 0])['race'] ?? '');
        $result = (string) ($combat_report['result'] ?? 'w');
        $js = ROOT_PATH.'premium/views3d/js/battle3d.js';
        // plunder per resource: after a won attack the transporters land at the storages and load it
        $steal = [];
        foreach ([901, 902, 903] as $res)
        {
            $steal[$res] = (float) ($combat_report['steal'][$res] ?? 0);
            $names[$res] = $LNG['tech'][$res] ?? (string) $res;
        }

        $this->assign([
            'replay_data'        => ['rounds' => $rounds, 'result' => $result, 'steal' => (object) $steal, 'base' => $base, 'attLook' => $att_look, 'space' => (int) $koords[2] === PLANET_SPACE ? 1 + ((int) $koords[0] * 31 + (int) $koords[1]) % 97 : 0],
            'replay_names'       => (object) $names,
            'replay_txt'         => ['round' => $LNG['br_round'], 'approach' => $LNG['br_approach'], 'attShot' => $LNG['br_att_shot'], 'defShot' => $LNG['br_def_shot'], 'over' => $LNG['br_over'], 'plunder' => $LNG['br_plunder'] ?? 'Plunder', 'play' => $LNG['br_play'], 'pause' => $LNG['br_pause']],
            'replay_title'       => '['.(int) $koords[0].':'.(int) $koords[1].':'.(int) $koords[2].']',
            'replay_att'         => implode(', ', array_filter(array_keys($side_names['attacker']), 'strlen')),
            'replay_def'         => implode(', ', array_filter(array_keys($side_names['defender']), 'strlen')),
            'replay_rid'         => $rid,
            'replay_as'          => in_array(HTTP::_GP('as', ''), ['a', 'd'], true) ? HTTP::_GP('as', '') : '',
            'replay_embed'       => (int) HTTP::_GP('embed', 0) === 1,
            'replay_result'      => $result,
            'replay_result_text' => $result === 'a' ? $LNG['br_won_a'] : ($result === 'r' ? $LNG['br_won_d'] : $LNG['br_draw']),
            'replay_lost'        => [pretty_number((float) ($combat_report['units'][0] ?? 0)), pretty_number((float) ($combat_report['units'][1] ?? 0))],
            'replay_debris'      => pretty_number((float) array_sum($combat_report['debris'] ?? [])),
            'replay_loot'        => (float) array_sum($combat_report['steal'] ?? []),
            'replay_loot_text'   => pretty_number((float) array_sum($combat_report['steal'] ?? [])),
            'replay_rev'         => is_file($js) ? filemtime($js) : 1,
            'lang'               => $LNG->getLanguage(),
        ]);
        $this->assign(['LNG' => $LNG], false);
        $this->tplObj->display($views['battle_replay']);
        exit;
    }

    public function show(): void
    {
        global $LNG;
        $config = Config::get();

        $db = Database::get();

        $rid = HTTP::_GP('id', '');

        $sql = "SELECT raport,attacker,defender FROM %%RW%% WHERE rid = :reportID;";
        $report_data = $db->selectSingle($sql, [
            ':reportID' => $rid,
        ]);

        if (empty($report_data))
        {
            $this->printMessage($LNG['sys_raport_not_found']);
        }

        // empty is BC for pre r2484
        $isAttacker = true;
        $isDefender = true;

        if (empty($report_data))
        {
            $this->printMessage($LNG['sys_raport_not_found']);
        }

        $combat_report = ReportStore::unpack($report_data['raport']);
        if ($isAttacker
            && !$isDefender
            && $combat_report['result'] == 'r'
            && count($combat_report['rounds']) <= 2)
        {
            $this->printMessage($LNG['sys_raport_lost_contact']);
        }

        $combat_report['time'] = _date(
            $LNG['php_tdformat'],
            $combat_report['time'],
            $config->timezone
        );
        $combat_report = $this->BCWrapperPreRev2321($combat_report);

        $embed = (int) HTTP::_GP('embed', 0) === 1;
        // whose side the report is read from (set by the command centre): only changes the result line
        $as = in_array(HTTP::_GP('as', ''), ['a', 'd'], true) ? HTTP::_GP('as', '') : '';
        $this->assign([
            'Raport'    => $this->tableRounds($combat_report),
            'embed'     => $embed,
            'hall'      => false,
            'viewer'    => $as,
            'Info'      => ['', ''],
            'pageTitle' => $LNG['sys_mess_attack_report'],
            'replayUrl' => isset(Modules::views()['battle_replay']) ? 'report.php?page=report&mode=replay&id='.rawurlencode($rid).($embed ? '&embed=1' : '').($as ? '&as='.$as : '') : '',
        ]);

        $this->display('shared.mission.raport.tpl');
    }
}
