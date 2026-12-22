<?php

/**
 *  ultimateXnova: who took part in a battle, for the report messages.
 *  reportParties() collects it before the fight (the fleets still have all their units),
 *  reportPartiesRows() renders it in the language of the recipient.
 */

function reportAllyTag(int $ally_id): string
{
    static $tags = [];
    if ($ally_id <= 0)
    {
        return '';
    }
    if (!array_key_exists($ally_id, $tags))
    {
        $tags[$ally_id] = (string) Database::get()->selectSingle('SELECT ally_tag FROM %%ALLIANCE%% WHERE id = :id;', [':id' => $ally_id], 'ally_tag');
    }

    return $tags[$ally_id];
}

function reportParties(array $fleet_attack, array $fleet_defend, array $target_planet): array
{
    $side = static function (array $fleets, bool $is_defense) use ($target_planet): array {
        $out = [];
        foreach ($fleets as $fleet_id => $fleet)
        {
            $player = $fleet['player'];
            $detail = $fleet['fleetDetail'];
            $key = $player['id'].':'.$detail['fleet_start_galaxy'].':'.$detail['fleet_start_system'].':'.$detail['fleet_start_planet'];
            if (!isset($out[$key]))
            {
                $home = $is_defense && $fleet_id === 0;
                $out[$key] = [
                    'name'  => (string) $player['username'],
                    'tag'   => reportAllyTag((int) ($player['ally_id'] ?? 0)),
                    'g'     => (int) $detail['fleet_start_galaxy'],
                    's'     => (int) $detail['fleet_start_system'],
                    'p'     => (int) $detail['fleet_start_planet'],
                    'planet'=> $home ? (string) $target_planet['name'] : '',
                    'help'  => $is_defense && !$home,
                    'units' => 0,
                ];
            }
            $out[$key]['units'] += (int) array_sum($fleet['unit'] ?? []);
        }

        return array_values($out);
    };

    return ['att' => $side($fleet_attack, false), 'def' => $side($fleet_defend, true)];
}

function reportPartiesRows(array $parties, $LNG): string
{
    $line = static function (array $p) use ($LNG): string {
        $html = '<span class="reportPlayer">'.htmlspecialchars($p['name'], ENT_QUOTES).'</span>';
        if ($p['tag'] !== '')
        {
            $html .= ' <span class="reportAlly">['.htmlspecialchars($p['tag'], ENT_QUOTES).']</span>';
        }
        if ($p['planet'] !== '')
        {
            $html .= ' '.htmlspecialchars($p['planet'], ENT_QUOTES);
        }
        $html .= ' <a href="game.php?page=galaxy&amp;galaxy='.$p['g'].'&amp;system='.$p['s'].'">['.$p['g'].':'.$p['s'].':'.$p['p'].']</a>';
        if ($p['help'])
        {
            $html .= ' <span class="reportHelp">'.$LNG['sys_report_support'].'</span>';
        }

        return $html.' <span class="reportUnits">('.pretty_number($p['units']).' '.$LNG['sys_report_units'].')</span>';
    };

    return '<tr><td>'.$LNG['sys_attack_attacker_pos'].'</td><td>'.implode('<br>', array_map($line, $parties['att'])).'</td></tr>'
        .'<tr><td>'.$LNG['sys_attack_defender_pos'].'</td><td>'.implode('<br>', array_map($line, $parties['def'])).'</td></tr>';
}
