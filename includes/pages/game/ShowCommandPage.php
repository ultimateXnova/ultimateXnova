<?php

/**
 * ultimateXnova: command centre. Spy, combat and expedition reports as cards, the situation
 * (hostile fleets on their way) and a quick launch for espionage and attacks.
 */

class ShowCommandPage extends AbstractGamePage
{
    public static int $require_module = 0;

    /** url of the 3D base scene when the satellite photos may use it (module on, 3D not switched off) */
    private ?string $aerial3d = null;

    public function __construct()
    {
        parent::__construct();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->setWindow('ajax');
        }
    }

    /** buildings (id < 100) and defences (400+) with their levels/counts, read from the spy report itself */
    private static function spied(string $html): array
    {
        $out = ['build' => [], 'def' => [], 'ships' => []];
        if (preg_match_all('/Dialog\.info\((\d+)\).*?<\/a>\s*<span[^>]*>([\d.,]+)<\/span>/s', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $x) {
                $id = (int) $x[1];
                $n = (int) str_replace(['.', ','], '', $x[2]);
                if ($n <= 0) {
                    continue;
                }
                if ($id < 100) {
                    $out['build'][$id] = $n;
                } elseif ($id >= 400 && $id < 600) {
                    $out['def'][$id] = $n;
                } elseif ($id >= 200 && $id < 300) {
                    $out['ships'][$id] = $n;
                }
            }
        }

        return $out;
    }

    /** the planet's picture name, the same one the galaxy view shows */
    private static function planetImage(array $d): string
    {
        static $cache = [];
        $key = $d['g'].':'.$d['s'].':'.$d['p'].':'.($d['t'] ?? 1);
        if (!isset($cache[$key])) {
            $cache[$key] = (string) (Database::get()->selectSingle(
                'SELECT image FROM %%PLANETS%% WHERE universe = :u AND galaxy = :g AND system = :s AND planet = :p AND planet_type = :t;',
                [':u' => Universe::current(), ':g' => (int) $d['g'], ':s' => (int) $d['s'], ':p' => (int) $d['p'], ':t' => (int) ($d['t'] ?? 1)],
                'image'
            ) ?? '');
        }

        return preg_match('/^[a-z0-9_]+$/', $cache[$key]) ? $cache[$key] : '';
    }

    /** the planet's owner: packages give the base their look */
    private static function planetOwner(array $d): array
    {
        static $cache = [];
        $key = $d['g'].':'.$d['s'].':'.$d['p'];

        return $cache[$key] ??= Database::get()->selectSingle(
            'SELECT u.* FROM %%PLANETS%% p JOIN %%USERS%% u ON u.id = p.id_owner WHERE p.universe = :u AND p.galaxy = :g AND p.system = :s AND p.planet = :p AND p.planet_type = 1;',
            [':u' => Universe::current(), ':g' => (int) $d['g'], ':s' => (int) $d['s'], ':p' => (int) $d['p']]
        ) ?: [];
    }

    /** surface for the aerial view: from the planet picture's name, else by its orbit (moons are grey rock) */
    private static function terrain(int $pos, int $type, string $image = ''): string
    {
        if ($type === 3) {
            return 'moon';
        }
        foreach (['wuesten' => 'desert', 'trocken' => 'dry', 'dschjungel' => 'jungle', 'normaltemp' => 'normal', 'wasser' => 'water', 'eis' => 'ice', 'gas' => 'gas'] as $k => $v) {
            if (str_starts_with($image, $k)) {
                return $v;
            }
        }

        return match (true) {
            $pos <= 2  => 'desert',
            $pos <= 4  => 'dry',
            $pos <= 7  => 'jungle',
            $pos <= 9  => 'normal',
            $pos <= 12 => 'water',
            default    => 'ice',
        };
    }

    private static function coords(array $d): string
    {
        return isset($d['g']) ? '['.$d['g'].':'.$d['s'].':'.$d['p'].']' : '';
    }

    /**
     * What a report brought, for the line right below its title: resources and ships won, stolen or only carried.
     * null when the report has nothing to say about it.
     */
    private static function gain(array $r): ?array
    {
        global $LNG;

        $d = $r['d'];
        $gain = $d['gain'];
        $line = ['tone' => 'won', 'label' => $LNG['cc_loot'], 'sign' => '+', 'items' => []];
        if ($r['kind'] === 'battle') {
            $own = ($d['role'] ?? 'att') === 'att';
            if (($d['won'] ?? '') !== 'a') {
                return null;
            }
            if (!$own) {
                $line = ['tone' => 'stolen', 'label' => $LNG['cc_stolen'], 'sign' => '-', 'items' => []];
            }
        } elseif ($r['kind'] === 'fleet') {
            if (!$gain['loot']) {
                $line = ['tone' => 'cargo', 'label' => '', 'sign' => '', 'items' => []];
            }
        } elseif ($r['kind'] !== 'expedition') {
            return null;
        }
        foreach ([901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 921 => 'darkmatter'] as $id => $icon) {
            if (!empty($gain['res'][$id])) {
                $line['items'][] = ['img' => 'img/res/'.$icon.'.webp', 'name' => $LNG['tech'][$id], 'value' => $line['sign'].pretty_number($gain['res'][$id]), 'ship' => false];
            }
        }
        foreach ($gain['ships'] as $id => $amount) {
            $line['items'][] = ['img' => template::elementImage((int) $id), 'name' => $LNG['tech'][(int) $id] ?? '', 'value' => $line['sign'].pretty_number($amount), 'ship' => true];
        }
        if ($line['items'] === [] && ($line['tone'] !== 'won' || !$gain['sure'] || $r['kind'] === 'fleet')) {
            return null;
        }

        return $line;
    }

    /** one report as a card: tone, icon, title, figures and the actions that fit */
    private function card(array $r): array
    {
        global $LNG, $PRICELIST;

        $d = $r['d'];
        $at = self::coords($d);
        $card = ['id' => $r['id'], 'kind' => $r['kind'], 'date' => $r['date'], 'unread' => $r['unread'], 'coords' => $at,
            'tone' => 'info', 'icon' => 'bi-file-earmark-text', 'title' => $r['title'], 'sub' => '', 'res' => [], 'chips' => [], 'actions' => [], 'html' => $r['html'],
            'g' => $d['g'] ?? 0, 's' => $d['s'] ?? 0, 'p' => $d['p'] ?? 0, 'gain' => self::gain($r)];
        $ico = [901 => 'metal', 902 => 'crystal', 903 => 'deuterium'];
        $target = isset($d['g']) ? 'galaxy='.$d['g'].'&amp;system='.$d['s'].'&amp;planet='.$d['p'].'&amp;planettype='.($d['t'] ?? 1) : '';

        if ($r['kind'] === 'spy') {
            $card['tone'] = 'spy';
            $card['icon'] = 'bi-binoculars';
            $card['kind_icon'] = 'bi-box-arrow-up-right';
            // the full spy report opens inside the card
            $card['actions'][] = ['act' => 'details', 'main' => true, 'icon' => 'bi-file-earmark-text', 'label' => $LNG['cc_spy_report']];
            // places that are no planets bring a picture of their own
            $card['photo'] = isset($d['p']) && (int) $d['p'] === PLANET_SPACE ? Modules::filter('spy.photo', '', $d) : '';
            if (isset($d['g']) && (int) $d['p'] !== PLANET_SPACE) {
                // aerial view, drawn in the browser from the coordinates (scripts/game/aerial.js)
                // it shows this planet (its picture gives the colours) and the base the probes really saw
                $seen = self::spied($r['html']);
                $image = self::planetImage($d);
                $card['aerial'] = [
                    'seed'   => crc32($d['g'].':'.$d['s'].':'.$d['p'].':'.($d['t'] ?? 1)) & 0x7fffffff,
                    'kind'   => self::terrain((int) $d['p'], (int) ($d['t'] ?? 1), $image),
                    'img'    => $image !== '' ? $image : '',
                    'build'  => implode(',', array_map(static fn ($id, $lv) => $id.':'.$lv, array_keys($seen['build']), $seen['build'])),
                    'shield' => (isset($seen['def'][408]) ? 2 : (isset($seen['def'][407]) ? 1 : 0)),
                    'def'    => ($d['def'] ?? null) === null ? -1 : (int) $d['def'],
                    'fleet'  => ($d['fleet'] ?? null) === null ? -1 : (int) $d['fleet'],
                    'label'  => $at,
                    'time'   => $r['date'],
                ];
                // the same scene as the 3D base view, filmed from above (premium module views3d)
                if (isset($this->aerial3d)) {
                    $type = (int) ($d['t'] ?? 1) === 3 ? 'mond' : (preg_match('/^(trocken|wuesten|dschjungel|eis|wasser|normaltemp|gas)/', $image, $tm) ? $tm[1] : 'normaltemp');
                    $base = [
                        'type'       => $type,
                        'site'       => PlayerUtil::landscape((int) $d['g'], (int) $d['s'], (int) $d['p'], (int) ($d['t'] ?? 1)),
                        'levels'     => $seen['build'],
                        'ships'      => (object) $seen['ships'],
                        'defense'    => (object) $seen['def'],
                        'attack'     => ['debris' => 0, 'force' => false],
                        'incoming'   => 0,
                        'production' => ['metal' => 1, 'crystal' => 1, 'deuterium' => 1],
                    ];
                    $owner = self::planetOwner($d);
                    // only what the probes saw: levels of buildings that are missing in the report stay 0
                    $base = $owner === [] ? $base : Modules::filter('base.view', $base, $owner, ['id' => 0]);
                    $base['levels'] = (object) $base['levels'];
                    $card['aerial']['base'] = json_encode($base);
                }
            }
            $card['title'] = sprintf($LNG['cc_spy_on'], ($d['name'] ?? '').($at ? ' '.$at : ''));
            $card['sub'] = $d['owner'] ?? '';
            if ($card['sub'] !== '') {
                $card['sub'] .= !empty($d['tag']) ? ' ['.$d['tag'].']' : '';
                $card['sub'] .= !empty($d['level']) ? ' · '.$LNG['cc_level'].' '.(int) $d['level'] : '';
                $card['sub'] .= !empty($d['rank']) ? ' · '.$LNG['cc_rank'].' '.(int) $d['rank'] : '';
            }
            if (isset($d['res'])) {
                $total = 0;
                foreach ($d['res'] as $id => $amount) {
                    $card['res'][] = ['icon' => $ico[$id] ?? 'metal', 'name' => $LNG['tech'][$id], 'value' => pretty_number($amount)];
                    $total += $amount;
                }
                $loot = (int) ($d['p'] ?? 0) === PLANET_SPACE ? $total : $total / 2;
                $cap = max(1, (int) ($PRICELIST[203]['capacity'] ?? 25000));
                $card['chips'][] = ['icon' => 'bi-box-seam', 'label' => $LNG['cc_possible'], 'value' => pretty_number($loot).' · '.sprintf($LNG['cc_cargo'], pretty_number(ceil($loot / $cap)))];
                $card['chips'][] = ['icon' => 'bi-rocket', 'label' => $LNG['cc_fleet'], 'value' => $d['fleet'] === null ? $LNG['cc_unknown'] : pretty_number($d['fleet']), 'tone' => !empty($d['fleet']) ? 'warn' : 'ok'];
                $card['chips'][] = ['icon' => 'bi-shield', 'label' => $LNG['cc_def'], 'value' => $d['def'] === null ? $LNG['cc_unknown'] : pretty_number($d['def']), 'tone' => !empty($d['def']) ? 'warn' : 'ok'];
                $card['chips'][] = ['icon' => 'bi-eye', 'label' => '', 'value' => sprintf($LNG['cc_counter'], (int) ($d['chance'] ?? 0))];
            }
        } elseif ($r['kind'] === 'spied') {
            // someone else spied on us: red, an arrow pointing in, the spy's name in the title
            $card['tone'] = 'spied';
            $card['icon'] = 'bi-eye-fill';
            $card['kind_icon'] = 'bi-box-arrow-in-down-left';
            $card['title'] = isset($d['by']) ? sprintf($LNG['cc_spied_you'], $d['by'].(!empty($d['by_tag']) ? ' ['.$d['by_tag'].']' : '')) : $LNG['cc_spied'];
            $card['sub'] = trim(($d['name'] ?? '').' '.$at);
            if (isset($d['probes'])) {
                $card['chips'][] = ['icon' => 'bi-broadcast', 'label' => $LNG['cc_probes'], 'value' => pretty_number($d['probes'])];
                $card['chips'][] = ['icon' => 'bi-crosshair', 'label' => $LNG['cc_kill_chance'], 'value' => (int) ($d['chance'] ?? 0).' %'];
            }
            if (isset($d['fg'])) {
                // answer the spy: the actions aim at the planet the probes came from
                $target = 'galaxy='.$d['fg'].'&amp;system='.$d['fs'].'&amp;planet='.$d['fp'].'&amp;planettype=1';
                $card['g'] = $d['fg'];
                $card['s'] = $d['fs'];
                $card['p'] = $d['fp'];
                $card['coords'] = '['.$d['fg'].':'.$d['fs'].':'.$d['fp'].']';
            }
        } elseif ($r['kind'] === 'battle') {
            $own = ($d['role'] ?? 'att') === 'att';
            $won = $d['won'] ?? '';
            $mine = $won === 'w' ? 'draw' : (($won === 'a') === $own ? 'win' : 'lose');
            $card['tone'] = $won === '' ? 'info' : $mine;
            $card['icon'] = $own ? 'bi-bullseye' : 'bi-shield-shaded';
            $card['title'] = sprintf($LNG[$own ? 'cc_attack_on' : 'cc_defense_at'], $at);
            $card['badge'] = $won === '' ? '' : $LNG[$mine === 'win' ? 'cc_won' : ($mine === 'lose' ? 'cc_lost' : 'cc_draw')];
            if (isset($d['who'])) {
                // name [TAG] [g:s:p] (units) per side
                $side = static fn (array $list): string => implode(', ', array_map(static fn (array $p): string => $p['name'].($p['tag'] !== '' ? ' ['.$p['tag'].']' : '').' ['.$p['g'].':'.$p['s'].':'.$p['p'].'] ('.pretty_number($p['units']).' '.$LNG['cc_units'].')', $list));
                $card['sub'] = $side($d['who']['att']).' ⟶ '.$side($d['who']['def']);
            } elseif (isset($d['att'])) {
                $card['sub'] = implode(', ', $d['att']).' ⟶ '.implode(', ', $d['def']);
            }
            if (!$own && isset($d['fg'])) {
                // a defence: strike back at the planet the attackers came from
                $target = 'galaxy='.$d['fg'].'&amp;system='.$d['fs'].'&amp;planet='.$d['fp'].'&amp;planettype=1';
                $card['g'] = $d['fg'];
                $card['s'] = $d['fs'];
                $card['p'] = $d['fp'];
            }
            if (isset($d['lost'])) {
                $card['chips'][] = ['icon' => 'bi-person', 'label' => $LNG['cc_you'], 'value' => '-'.pretty_number($own ? $d['lost']['a'] : $d['lost']['d']), 'tone' => 'warn'];
                $card['chips'][] = ['icon' => 'bi-person-x', 'label' => $LNG['cc_enemy'], 'value' => '-'.pretty_number($own ? $d['lost']['d'] : $d['lost']['a']), 'tone' => 'ok'];
            }
            $debris = array_sum($d['debris'] ?? []);
            if ($debris > 0) {
                $card['chips'][] = ['icon' => 'bi-recycle', 'label' => $LNG['cc_debris'], 'value' => pretty_number($debris)];
            }
            if (!empty($d['rid'])) {
                // the battle report says it all: no raw message block under the card, and it is written from our side
                $card['html'] = '';
                $as = ($d['role'] ?? 'att') === 'def' ? 'd' : 'a';
                $card['actions'][] = ['act' => 'link', 'main' => true, 'icon' => 'bi-file-earmark-bar-graph', 'label' => $LNG['cc_report'], 'href' => 'report.php?page=report&amp;id='.$d['rid'].'&amp;as='.$as, 'blank' => true];
                if (isset(Modules::views()['battle_replay'])) {
                    $card['actions'][] = ['act' => 'link', 'icon' => 'bi-play-circle', 'label' => $LNG['br_open_short'], 'href' => 'report.php?page=report&amp;mode=replay&amp;id='.$d['rid'].'&amp;as='.$as, 'blank' => true];
                }
            }
            if ($debris > 0) {
                $card['actions'][] = ['act' => 'recycle', 'main' => true, 'icon' => 'bi-recycle', 'label' => $LNG['cc_recycle'], 'at' => [$d['g'], $d['s'], $d['p']]];
            }
        } elseif ($r['kind'] === 'expedition') {
            $card['tone'] = 'exp';
            $card['icon'] = 'bi-stars';
            $card['title'] = $LNG['cc_expedition'].($at ? ' '.$at : '');
            // the story in full; what was found stands above it, the notes of the crew open below
            $parts = array_values(array_filter(array_map(static fn (string $p): string => trim(html_entity_decode(strip_tags($p), ENT_QUOTES)), explode('<br>', $r['html'])), static fn (string $p): bool => $p !== ''));
            $card['note'] = $parts[0] ?? '';
            if (count($parts) < 2) {
                $card['html'] = '';
            }
        } elseif ($r['kind'] === 'build') {
            // the build queue could not start something: what, where, what is there and what it costs
            $card['tone'] = 'build';
            $card['icon'] = 'bi-cone-striped';
            $target = '';
            if (isset($d['e'])) {
                $name = $LNG['tech'][(int) $d['e']] ?? '';
                $card['title'] = sprintf($LNG[!empty($d['max']) ? 'cc_build_max' : 'cc_build_fail'], $name);
                $card['sub'] = trim(($d['name'] ?? '').' '.$at);
                $card['html'] = '';
                if (empty($d['max'])) {
                    foreach ([901, 902, 903] as $id) {
                        $cost = (float) ($d['cost'][$id] ?? 0);
                        if ($cost <= 0) {
                            continue;
                        }
                        $card['res'][] = ['icon' => $ico[$id], 'name' => $LNG['tech'][$id], 'value' => pretty_number($cost)];
                        $miss = $cost - (float) ($d['have'][$id] ?? 0);
                        if ($miss > 0) {
                            $card['chips'][] = ['icon' => 'bi-dash-circle', 'label' => sprintf($LNG['cc_missing'], $LNG['tech'][$id]), 'value' => pretty_number($miss), 'tone' => 'warn'];
                        }
                    }
                }
                if (!empty($d['pid'])) {
                    $card['actions'][] = ['act' => 'link', 'icon' => !empty($d['research']) ? 'bi-lightbulb' : 'bi-buildings', 'label' => $LNG[!empty($d['research']) ? 'cc_to_research' : 'cc_to_build'],
                        'href' => 'game.php?page='.(!empty($d['research']) ? 'research' : 'buildings').'&amp;cp='.(int) $d['pid']];
                }
            }
        } elseif ($r['kind'] === 'fleet') {
            $card['tone'] = 'fleet';
            $card['icon'] = 'bi-rocket-takeoff';
        } elseif ($r['kind'] === 'mail' || $r['kind'] === 'ally') {
            // older private mails and alliance mails: who wrote, the text, and an answer goes to the chat
            $card['tone'] = 'mail';
            $card['icon'] = $r['kind'] === 'ally' ? 'bi-people' : 'bi-chat-left-text';
            if ($r['from'] !== '') {
                $card['sub'] = $r['from'];
            }
            if ($r['kind'] === 'mail' && $r['sender'] > 0 && $r['sender'] !== (int) $GLOBALS['USER']['id']) {
                $card['actions'][] = ['act' => 'reply', 'icon' => 'bi-reply', 'label' => $LNG['cc_reply'], 'uid' => $r['sender'], 'name' => preg_replace('/\s*\[\d+:\d+:\d+\]$/', '', $r['from'])];
            }
        } elseif ($r['kind'] === 'system') {
            $card['tone'] = 'sys';
            $card['icon'] = 'bi-info-circle';
        }
        if (in_array($r['kind'], ['fleet', 'mail', 'ally', 'system', 'build'], true) && !empty($d['text'])) {
            // short notes are read on the card itself, long ones open below it
            $text = $d['text'];
            $card['note'] = shorten_text($text, 320);
            if (mb_strlen($text) <= 320) {
                $card['html'] = '';
            }
            $target = $r['kind'] === 'fleet' ? $target : '';
        }

        // actions against a foreign planet (not for a defence whose attackers' planet is unknown)
        if ($target !== '' && in_array($r['kind'], ['spy', 'spied', 'battle'], true) && !($r['kind'] === 'battle' && ($d['role'] ?? 'att') === 'def' && !isset($d['fg']))) {
            array_unshift($card['actions'],
                ['act' => 'spy', 'main' => $r['kind'] === 'spied', 'icon' => 'bi-binoculars', 'label' => $LNG['cc_spy']],
                ['act' => 'link', 'main' => $r['kind'] === 'spy', 'icon' => 'bi-bullseye', 'label' => $LNG['cc_attack'], 'href' => 'game.php?page=fleetTable&amp;'.$target.'&amp;target_mission=1']
            );
            if (isModuleAvailable(MODULE_SIMULATOR)) {
                array_splice($card['actions'], 2, 0, [['act' => 'sim', 'icon' => 'bi-controller', 'label' => $LNG['sim_run'], 'at' => $card['g'].':'.$card['s'].':'.$card['p'].':'.($r['kind'] === 'spy' ? (int) ($d['t'] ?? 1) : 1)]]);
            }
        }
        if ($card['sub'] === '' && !empty($d['text']) && empty($card['note'])) {
            $card['sub'] = shorten_text($d['text'], 180);
        }
        $card['label'] = $LNG['cc_k_'.($r['kind'] === 'battle' && ($d['role'] ?? 'att') === 'def' ? 'defense' : $r['kind'])] ?? '';
        $card['clock'] = _date('H:i', $r['time'], $GLOBALS['USER']['timezone']);
        if ($target !== '') {
            $card['actions'][] = ['act' => 'link', 'icon' => 'bi-globe2', 'label' => $LNG['cc_galaxy'], 'href' => 'game.php?page=galaxy&amp;galaxy='.$card['g'].'&amp;system='.$card['s']];
        }
        // what fits the report best stays in sight, the rest opens with the three dots
        $main = array_values(array_filter($card['actions'], static fn (array $a): bool => !empty($a['main'])));
        $rest = array_values(array_filter($card['actions'], static fn (array $a): bool => empty($a['main'])));
        if ($main === []) {
            $main = array_splice($rest, 0, 1);
        }
        if (count($rest) === 1) {
            // three dots for a single button would save nothing
            $main = [...$main, ...$rest];
            $rest = [];
        }
        $card['actions'] = [...$main, ...array_map(static fn (array $a): array => ['more' => true] + $a, $rest)];
        $card['more'] = $rest !== [];

        return $card;
    }

    public function show(): void
    {
        global $USER, $PLANET, $LNG;

        $base3d = ROOT_PATH.'premium/views3d/js/base3d.js';
        if (isset(Modules::views()['base_view']) && !ThemeColor::no3d() && !$this->plainView() && is_file($base3d)) {
            $this->aerial3d = './premium/views3d/js/base3d.js?v='.filemtime($base3d);
        }

        [$list, $pages, $page, $counts, $filter] = CommandCenter::reports((int) $USER['id'], HTTP::_GP('f', 'all'), HTTP::_GP('side', 1));

        $tabs = [];
        foreach (['all' => 'bi-grid', 'spy' => 'bi-binoculars', 'battle' => 'bi-bullseye', 'defense' => 'bi-shield-shaded', 'expedition' => 'bi-stars', 'fleet' => 'bi-rocket-takeoff', 'build' => 'bi-cone-striped', 'system' => 'bi-info-circle'] as $key => $icon) {
            $tabs[] = ['key' => $key, 'icon' => $icon, 'label' => $LNG['cc_f_'.$key], 'total' => $counts[$key]['total'], 'unread' => $counts[$key]['unread'], 'on' => $key === $filter];
        }
        $incoming = CommandCenter::incoming((int) $USER['id']);
        foreach ($incoming as &$fleet) {
            $fleet['label'] = $LNG['cc_m'][$fleet['mission']] ?? '';
            $fleet['ships'] = sprintf($LNG['cc_ships'], pretty_number($fleet['ships']));
        }
        unset($fleet);

        // the feed grouped by day: today, yesterday, then the date
        $tz = $USER['timezone'];
        $today = _date('Y-m-d', TIMESTAMP, $tz);
        $yesterday = _date('Y-m-d', TIMESTAMP - 86400, $tz);
        $groups = [];
        foreach ($list as $r) {
            $day = _date('Y-m-d', $r['time'], $tz);
            if (!isset($groups[$day])) {
                $groups[$day] = ['label' => $day === $today ? $LNG['cc_today'] : ($day === $yesterday ? $LNG['cc_yesterday'] : _date($LNG['php_dateformat'] ?? 'd.m.Y', $r['time'], $tz)), 'cards' => []];
            }
            $groups[$day]['cards'][] = $this->card($r);
        }
        $fights = (int) $USER['wons'] + (int) $USER['loos'] + (int) $USER['draws'];
        $unread = 0;
        foreach ($tabs as $t) {
            if ($t['key'] === 'all') {
                $unread = $t['unread'];
            }
        }

        $this->assign(['cc_aerial3d' => $this->aerial3d ?? ''] + CommandCenter::head());
        $this->assign([
            'cc_groups'   => array_values($groups),
            'cc_favs'     => isModuleAvailable(MODULE_SHORTCUTS) ? CommandCenter::favourites((int) $USER['id']) : null,
            'cc_cards'    => $list,
            'cc_fights'   => $fights,
            'cc_rate'     => $fights ? (int) round((int) $USER['wons'] * 100 / $fights) : 0,
            'cc_bar'      => $fights ? ['w' => round((int) $USER['wons'] * 100 / $fights, 1), 'd' => round((int) $USER['draws'] * 100 / $fights, 1), 'l' => round((int) $USER['loos'] * 100 / $fights, 1)] : ['w' => 0, 'd' => 0, 'l' => 0],
            'cc_unread'   => $unread,
            'cc_tabs'     => $tabs,
            'cc_filter'   => $filter,
            'cc_page'     => $page,
            'cc_pages'    => $pages,
            'cc_pagelist' => range(1, $pages),
            'cc_incoming' => $incoming,
            'cc_planet'   => $PLANET['name'],
            'cc_balance'  => ['wins' => (int) $USER['wons'], 'losses' => (int) $USER['loos'], 'draws' => (int) $USER['draws']],
            'cc_home'     => ['g' => (int) $PLANET['galaxy'], 's' => (int) $PLANET['system'], 'p' => (int) $PLANET['planet']],
            'cc_probes'   => (int) $PLANET[$GLOBALS['RESOURCE'][210]],
        ]);
        $this->display('page.command.default.tpl');
    }

    /** the newest messages for the bell in the top bar (scripts/game/notify.js) */
    public function notify(): void
    {
        global $USER, $LNG;

        $tz = $USER['timezone'];
        $day = static fn (int $time): string => _date('Y-m-d', $time, $tz);
        $list = [];
        foreach (CommandCenter::latest((int) $USER['id']) as $r) {
            $c = $this->card($r);
            $when = $day($r['time']);
            $list[] = [
                'id'     => $c['id'],
                'unread' => $c['unread'],
                'tone'   => $c['tone'],
                'icon'   => $c['icon'],
                'label'  => $c['label'],
                'badge'  => $c['badge'] ?? '',
                'title'  => html_entity_decode(strip_tags((string) $c['title']), ENT_QUOTES),
                'gain'   => $c['gain'] === null ? '' : ($c['gain']['items'] === [] ? $LNG['cc_no_loot']
                    : trim($c['gain']['label'].' '.implode(' · ', array_map(static fn (array $x): string => $x['value']."\u{a0}".$x['name'], $c['gain']['items'])))),
                'gained' => $c['gain'] === null || $c['gain']['items'] === [] ? 'none' : $c['gain']['tone'],
                'text'   => shorten_text(html_entity_decode(strip_tags((string) ($c['sub'] ?: ($c['note'] ?? ''))), ENT_QUOTES), $c['gain'] === null ? 110 : 80),
                'when'   => $when === $day(TIMESTAMP) ? $c['clock'] : ($when === $day(TIMESTAMP - 86400) ? $LNG['cc_yesterday'].' '.$c['clock'] : _date('d.m. H:i', $r['time'], $tz)),
            ];
        }
        $this->sendJSON(['unread' => (int) ($USER['reports_unread'] ?? 0), 'list' => $list]);
    }

    public function read(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJSON(['ok' => false]);
        }
        CommandCenter::read((int) $GLOBALS['USER']['id']);
        $this->sendJSON(['ok' => true]);
    }

    public function delete(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJSON(['ok' => false]);
        }
        $ids = array_filter(array_map('intval', explode(',', (string) HTTP::_GP('ids', ''))));
        CommandCenter::delete((int) $USER['id'], $ids, $ids ? '' : (string) HTTP::_GP('f', ''));
        $this->sendJSON(['ok' => true]);
    }
}
