<?php

/**
 *  ultimateXnova
 *
 * The wiki of the game: collects what is explained elsewhere (questions, the cards of the tour, descriptions of all
 * buildings, research, ships and defences) and what the premium packages add ('wiki.sections').
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Wiki
{
    /** Questions of the FAQ without the ones about modules that are off, with the numbers of this universe */
    public static function questions(array $user): array
    {
        global $LNG;

        $LNG->includeData(['FAQ']);
        $config = Config::get((int) $user['universe']);
        $on = isModuleAvailable(...);
        $show = [
            1 => [4 => defined('MODULE_VIEWS_3D') && $on(MODULE_VIEWS_3D)],
            2 => [4 => $on(MODULE_COLLECT_MINES), 5 => $on(MODULE_IMPERIUM)],
            3 => [1 => $on(MODULE_FLEET_TABLE), 3 => $on(MODULE_SHIPYARD_DEFENSIVE), 4 => (float) $config->moon_factor > 0 && (int) $config->moon_chance > 0, 5 => $on(MODULE_MISSION_ACS), 6 => $on(MODULE_MISSION_RECYCLE)],
            4 => [1 => $on(MODULE_ALLIANCE), 2 => $on(MODULE_CHAT), 4 => $on(MODULE_BOTS)],
            5 => [3 => $on(MODULE_TWOFA), 6 => $on(MODULE_SUPPORT), 7 => $on(MODULE_GUEST), 8 => (int) $config->first_steps && (int) $config->quick_start],
        ];
        $matter = '';
        foreach (self::darkMatter($user) as $label => $names)
        {
            $matter .= $names === [] ? '' : '<p><b>'.$LNG[$label].':</b> '.htmlspecialchars(implode(', ', array_unique($names)), ENT_QUOTES).'</p>';
        }
        $values = ['{debris}' => pretty_number(round(100000 / max(0.001, (float) $config->moon_factor))), '{moon}' => (string) (int) $config->moon_chance, '{dm}' => $matter];
        $out = [];
        foreach ($LNG['questions'] as $id => $row)
        {
            foreach ($row as $key => $question)
            {
                if (is_numeric($key))
                {
                    if (!($show[$id][$key] ?? true))
                    {
                        unset($row[$key]);
                        continue;
                    }
                    $row[$key]['body'] = strtr((string) $question['body'], $values);
                }
            }
            if (array_filter(array_keys($row), is_numeric(...)) !== [])
            {
                $out[$id] = $row;
            }
        }

        return $out;
    }

    /** where dark matter comes from and what it is for; packages add their part with 'wiki.darkmatter' */
    private static function darkMatter(array $user): array
    {
        global $LNG;

        $config = Config::get((int) $user['universe']);
        $pick = static fn (array $list): array => array_keys(array_filter($list));

        return Modules::filter('wiki.darkmatter', [
            'wf_dm_get' => $pick([
                $LNG['db_title']        => (int) $config->daily_bonus_dm > 0,
                $LNG['type_mission_15'] => isModuleAvailable(MODULE_MISSION_EXPEDITION) && $config->expedition_allow_darkmatter_find && (float) $config->expedition_chances_percent_darkmatter > 0,
                $LNG['ref_card_title']  => (int) $config->ref_active === 1 && (int) $config->ref_bonus > 0,
            ]),
            'wf_dm_use' => $pick([
                $LNG['lm_officers'] => self::upgrades() !== [],
                $LNG['lm_trader']   => isModuleAvailable(MODULE_TRADER) && (int) $config->darkmatter_cost_trader > 0,
                $LNG['lm_battlesim'] => isModuleAvailable(MODULE_SIMULATOR) && (int) $config->simulator_cost > 0,
                $LNG['wf_move']     => isModuleAvailable(MODULE_RELOCATE) && (int) $config->relocate_price > 0,
            ]),
        ], $user);
    }

    /** the elements the page for upgrades offers */
    public static function upgrades(): array
    {
        global $RESLIST;

        return array_merge(
            isModuleAvailable(MODULE_OFFICERS) ? $RESLIST['officers'] ?? [] : [],
            isModuleAvailable(MODULE_DMEXTRAS) && !(defined('MODULE_ITEMS') && isModuleAvailable(MODULE_ITEMS)) ? $RESLIST['dmfunc'] ?? [] : []
        );
    }

    /** the settings of the universe that belong to a topic: [[label, value]], everything that is off is left out */
    private static function facts(array $user): array
    {
        global $LNG;

        $c = Config::get((int) $user['universe']);
        $on = isModuleAvailable(...);
        $x = static fn ($v): string => '×'.rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
        $n = static fn ($v): string => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
        $dm = ' '.$LNG['tech'][921];
        $list = static fn (array $rows): array => array_values(array_map(static fn (array $r): array => [$r[0], $r[1]], array_filter($rows, static fn (array $r): bool => $r[2] ?? true)));
        $planets = (int) $c->min_player_planets === 0 ? '∞' : (string) ((int) $c->min_player_planets + (int) $c->planets_tech);

        return [
            'faq1' => $list([
                [$LNG['si_size'], sprintf($LNG['si_size_val'], (int) $c->max_galaxy, (int) $c->max_system)],
                [$LNG['si_t_game'], $x($c->game_speed / 2500)],
            ]),
            'faq2' => $list([
                [$LNG['si_t_prod'], $x($c->resource_multiplier)],
                [$LNG['si_t_storage'], $x($c->storage_multiplier)],
                [$LNG['db_title'], $n($c->daily_bonus_dm).$dm, (int) $c->daily_bonus_dm > 0],
                [$LNG['wf_collect'], (int) $c->collect_mine_time_minutes.' min', $on(MODULE_COLLECT_MINES) && (int) $c->collect_mine_time_minutes > 0],
            ]),
            'faq3' => $list([
                [$LNG['si_t_fleet'], $x($c->fleet_speed / 2500)],
                [$LNG['si_debris'], sprintf($LNG['si_debris_val'], (int) $c->debris_percentage_fleet, (int) $c->debris_percentage_defense)],
                [$LNG['si_moon'], sprintf($LNG['si_moon_val'], (int) $c->moon_chance), (float) $c->moon_factor > 0 && (int) $c->moon_chance > 0],
                [$LNG['si_noob'], (int) $c->noob_protection === 1 ? sprintf($LNG['si_noob_val'], pretty_number((int) $c->noob_protection_max_points), (int) $c->noob_protection_multiplier) : $LNG['si_off']],
                [$LNG['wf_acs'], $n($c->max_fleets_per_acs), $on(MODULE_MISSION_ACS)],
            ]),
            'faq5' => $list([[$LNG['wf_vacation'], $n($c->vmode_min_time / 3600).' h', (float) $c->vmode_min_time > 0]]),
            'colony' => $list([
                [$LNG['wf_planets'], $planets],
                [$LNG['wf_per'], $n($c->planets_per_tech), $planets !== '∞'],
                [$LNG['wf_move'], $n($c->relocate_price).$dm, $on(MODULE_RELOCATE)],
            ]),
            'exp' => $list([
                [sprintf($LNG['wf_chance'], $LNG['lm_resources']), $n($c->expedition_chances_percent_resources).' %', $c->expedition_allow_resources_find && (float) $c->expedition_chances_percent_resources > 0],
                [sprintf($LNG['wf_chance'], $LNG['lv_ships']), $n($c->expedition_chances_percent_ships).' %', $c->expedition_allow_ships_find && (float) $c->expedition_chances_percent_ships > 0],
                [sprintf($LNG['wf_chance'], $LNG['tech'][921]), $n($c->expedition_chances_percent_darkmatter).' %', $c->expedition_allow_darkmatter_find && (float) $c->expedition_chances_percent_darkmatter > 0],
                [sprintf($LNG['wf_chance'], $LNG['wf_hostile']), $n($c->expedition_chances_percent_pirates).' %', $c->expedition_allow_expedition_war && (float) $c->expedition_chances_percent_pirates > 0],
            ]),
            'trader' => $list([[$LNG['wf_fee'], $n($c->darkmatter_cost_trader).$dm]]),
            'dealer' => $list([[$LNG['wf_fee'], $n($c->trade_charge).' %']]),
            'simulator' => $list([[$LNG['wf_fee'], $n($c->simulator_cost).$dm, (int) $c->simulator_cost > 0]]),
        ];
    }

    /**
     * [[label, icon, topics]], a topic: key, icon, title and, as far as it has them, text, img, blocks [[title, html]],
     * facts [[label, value]], items [[id, name, text, img, link]] and the page it is about
     */
    public static function sections(array $user): array
    {
        global $LNG, $RESLIST, $PRICELIST;

        $h = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES);
        $facts = self::facts($user);
        $config = Config::get((int) $user['universe']);
        $extra = [
            'officers' => self::upgrades(),
            'dealer'   => array_filter(array_map('intval', explode(',', (string) $config->trade_allowed_ships))),
        ];

        $basics = [];
        foreach (self::questions($user) as $id => $row)
        {
            $blocks = [];
            foreach ($row as $key => $question)
            {
                if (is_numeric($key))
                {
                    $blocks[] = [$h(html_entity_decode((string) $question['title'], ENT_QUOTES)), (string) $question['body']];
                }
            }
            $basics[] = ['key' => 'faq'.$id, 'icon' => $row['icon'] ?? 'bi-question-circle', 'title' => $row['category'], 'blocks' => $blocks, 'facts' => $facts['faq'.$id] ?? []];
        }

        if (defined('MODULE_VIEWS_3D') && isModuleAvailable(MODULE_VIEWS_3D))
        {
            $basics[] = ['key' => 'gfx', 'icon' => 'bi-badge-3d', 'title' => $LNG['op_gfx'], 'text' => $LNG['op_gfx_hint'], 'page' => 'settings',
                'blocks' => array_map(static fn (string $m): array => [$h($LNG['op_gfx_'.$m]), '<p>'.$h($LNG['op_gfx_'.$m.'_say']).'</p>'], ['auto', 'perf', 'quality', 'eco'])];
        }

        $world = [];
        foreach (['colony' => [7, 208, 124, 'bi-hurricane', MODULE_MISSION_COLONY], 'spy' => [6, 210, 106, 'bi-binoculars', MODULE_MISSION_SPY], 'exp' => [15, 0, 124, 'bi-stars', MODULE_MISSION_EXPEDITION]] as $key => [$mission, $ship, $tech, $icon, $module])
        {
            if (isModuleAvailable($module))
            {
                $world[] = ['key' => $key, 'icon' => $icon, 'title' => $LNG['type_mission_'.$mission], 'text' => sprintf($LNG['wiki_'.$key], $LNG['tech'][$tech]), 'page' => 'galaxy', 'facts' => $facts[$key] ?? [],
                    'items' => array_map(self::item(...), array_values(array_filter([$ship, $tech])))];
            }
        }
        foreach (Onboarding::explained($user) as $key => $area)
        {
            if ($key === 'simulator')
            {
                $area['page'] = 'battleSimulator';
                foreach ((int) $config->simulator_cost > 0 ? [1, 2, 3] : [1, 2] as $i)
                {
                    $area['steps'][] = ['title' => $LNG['wiki_sim_'.$i.'_t'], 'text' => $LNG['wiki_sim_'.$i]];
                }
            }
            $world[] = ['key' => (string) $key, 'icon' => $area['icon'], 'title' => $area['title'], 'text' => $area['text'], 'img' => $area['img'] ?? '', 'page' => $area['page'],
                'blocks' => array_map(static fn (array $s): array => [$s['title'] === $area['title'] ? '' : $h($s['title']), '<p>'.$h($s['text']).'</p>'], $area['steps']),
                'facts' => $area['facts'] ?? $facts[$key] ?? [],
                'items' => array_map(static fn ($i): array => is_array($i) ? $i : self::item($i), array_values(array_filter($area['items'] ?? $extra[$key] ?? [], static fn ($i): bool => is_array($i) || isset($LNG['tech'][$i]))))];
        }

        // what belongs to a premium package stands in the topic of that package
        $things = [['key' => 'resources', 'icon' => 'bi-gem', 'title' => $LNG['lm_resources'], 'items' => array_map(self::item(...), [901, 902, 903, 911, 921])]];
        $off = array_keys(array_filter([
            34  => !isModuleAvailable(MODULE_ALLIANCE), 42 => !isModuleAvailable(MODULE_PHALANX), 208 => !isModuleAvailable(MODULE_MISSION_COLONY),
            210 => !isModuleAvailable(MODULE_MISSION_SPY), 503 => !isModuleAvailable(MODULE_MISSILEATTACK),
        ]));
        foreach (['build' => ['bi-buildings', 'lm_buildings', MODULE_BUILDING], 'tech' => ['bi-cpu', 'lm_research', MODULE_RESEARCH], 'fleet' => ['bi-rocket', 'lv_ships', MODULE_SHIPYARD_FLEET], 'defense' => ['bi-shield', 'lm_defenses', MODULE_SHIPYARD_DEFENSIVE]] as $list => [$icon, $label, $module])
        {
            if (!isModuleAvailable($module))
            {
                continue;
            }
            $ids = array_merge($RESLIST[$list] ?? [], $list === 'defense' ? $RESLIST['missile'] ?? [] : []);
            $ids = array_filter(array_unique($ids), static fn (int $id): bool => !in_array($id, $off, true) && empty($PRICELIST[$id]['premium']) && isset($LNG['tech'][$id]));
            $things[] = ['key' => $list, 'icon' => $icon, 'title' => $LNG[$label], 'items' => array_map(self::item(...), array_values($ids))];
        }

        return array_values(array_filter(Modules::filter('wiki.sections', [
            'basics' => ['label' => $LNG['wiki_basics'], 'topics' => $basics],
            'world'  => ['label' => $LNG['wiki_world'], 'topics' => $world],
            'things' => ['label' => $LNG['wiki_things'], 'topics' => $things],
        ], $user), static fn (array $s): bool => $s['topics'] !== []));
    }

    /** a building, research, ship or defence with its picture and one line about it */
    public static function item(int $id): array
    {
        global $LNG;

        $img = template::elementImage($id);
        $text = trim(strip_tags((string) ($LNG['shortDescription'][$id] ?? '')));
        $img = preg_match('~^(\.|/|https?:)~', $img) ? $img : './styles/theme/nextgen/'.$img;

        return ['id' => $id, 'name' => $LNG['tech'][$id] ?? '', 'text' => $text, 'img' => $img];
    }
}
