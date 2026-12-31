<?php

/**
 * ultimateXnova: command centre. Spy, combat and expedition reports live here instead of in the
 * messages. New reports carry a small data block (see payload()) so the page can show them as cards
 * with resources, losses and loot; older reports are shown with their original text.
 */

class CommandCenter
{
    /**
     * every message lives here now: spy (0), old private mails (1), alliance (2), combat (3), system and fleet returns (4),
     * transport (5), expeditions (15), game news (50) and the build queue (99). Players talk in the chat.
     */
    public const TYPES = [0, 1, 2, 3, 4, 5, 15, 50, 99];

    public const PER_PAGE = 20;

    /** reports marked as read while this page was built (the menu count is taken before) */
    public static int $marked = 0;

    /** of those, combat reports where the player was attacked */
    public static int $markedAttacks = 0;

    public const FILTERS = ['all', 'spy', 'battle', 'defense', 'expedition', 'fleet', 'build', 'system'];

    /** fleet headquarters and its returns (also from expeditions, which name no coordinates) */
    private static function fleetNames(): array
    {
        $lng = $GLOBALS['LNG'] ?? [];

        return array_values(array_unique(array_filter(['Flottenhauptquatier', 'Flottenhauptquartier', 'Filo Raporu', 'Fleet Headquarters', 'Flottenrückkehr', 'Fleet return',
            (string) ($lng['sys_mess_tower'] ?? ''), (string) ($lng['sys_mess_fleetback'] ?? '')])));
    }

    /** a fleet message names coordinates or comes from the fleet headquarters; friends, market, support do not */
    private static function fleetSql(): string
    {
        $in = implode(', ', array_map(static fn ($n) => "'".str_replace(['\\', "'"], ['\\\\', "''"], $n)."'", self::fleetNames()));

        return '(message_type = 5 OR (message_type = 4 AND (message_text LIKE \'%[%:%:%]%\' OR message_from IN ('.$in.') OR message_subject IN ('.$in.'))))';
    }

    /** hidden data block appended to a report message */
    public static function payload(array $data): string
    {
        return '<i hidden class="ng-cc" data-cc="'.htmlspecialchars(json_encode($data, JSON_UNESCAPED_UNICODE), ENT_QUOTES).'"></i>';
    }

    /** hidden data block for what a fleet brought in: resources by id, and ships by id */
    public static function loot(array $resources, array $ships = []): string
    {
        return self::payload(['loot' => array_map(intval(...), $resources), 'ships' => array_filter(array_map(intval(...), $ships))]);
    }

    /**
     * What a report brought: ['res' => [id => amount], 'ships' => [id => amount], 'loot' => won, not only carried, 'sure' => the report has its data block].
     * Older reports have no block, there the amounts are read from the text.
     */
    private static function gain(array $row, string $kind, array $data): array
    {
        $lng = $GLOBALS['LNG'] ?? [];
        $out = ['res' => [], 'ships' => $data['ships'] ?? [], 'loot' => true, 'sure' => isset($data['loot'])];
        if (isset($data['loot'])) {
            $out['res'] = $data['loot'];
        } elseif ($kind === 'battle') {
            preg_match_all('/class="ra?e?portSteal element(90[123])">([\d.]+)</', $row['message_text'], $m, PREG_SET_ORDER);
            foreach ($m as [, $id, $amount]) {
                $out['res'][(int) $id] = (int) str_replace('.', '', $amount);
            }
            $out['sure'] = $m !== [];
        } elseif ($kind === 'fleet' || $kind === 'expedition') {
            $text = html_entity_decode(strip_tags(str_replace('<', ' <', $row['message_text'])), ENT_QUOTES);
            foreach ([901, 902, 903, 921] as $id) {
                $name = preg_quote((string) ($lng['tech'][$id] ?? '-'), '/');
                if (preg_match('/(?<![\d.:])(\d[\d.]*)\s*(?:unidades|birim|de)?\s*'.$name.'/iu', $text, $m) || preg_match('/'.$name.':?\s*(\d[\d.]*)/iu', $text, $m)) {
                    $out['res'][$id] = (int) str_replace('.', '', $m[1]);
                }
            }
            if ($kind === 'expedition') {
                preg_match_all('/<br>([^<:]+): ([\d.]+)(?=<|$)/u', $row['message_text'], $m, PREG_SET_ORDER);
                $ids = array_flip(array_filter(array_intersect_key($lng['tech'] ?? [], array_flip(range(200, 299))), is_string(...)));
                foreach ($m as [, $name, $amount]) {
                    if (isset($ids[$name])) {
                        $out['ships'][$ids[$name]] = (int) str_replace('.', '', $amount);
                    }
                }
            }
            $out['loot'] = $kind === 'expedition' || (string) $row['message_subject'] === ($lng['sys_recy_report'] ?? '');
        }
        $out['res'] = array_filter($out['res'], static fn ($n): bool => $n > 0);

        return $out;
    }

    private static function data(string $text): array
    {
        if (!preg_match('/class="ng-cc" data-cc="([^"]*)"/', $text, $m)) {
            return [];
        }
        $data = json_decode(html_entity_decode($m[1], ENT_QUOTES), true);

        return is_array($data) ? $data : [];
    }

    /** kind of a report: spy (own report), spied (someone spied on us), battle, expedition */
    private static function kind(array $row, array $data): string
    {
        if (!empty($data['k'])) {
            return $data['k'];
        }
        if ((int) $row['message_type'] === 3) {
            return 'battle';
        }
        if ((int) $row['message_type'] === 15) {
            return 'expedition';
        }
        $type = (int) $row['message_type'];
        if ($type === 99) {
            return 'build';
        }
        if ($type === 5 || ($type === 4 && (preg_match('/\[\d+:\d+:\d+\]/', $row['message_text'])
            || in_array(strip_tags((string) $row['message_from']), self::fleetNames(), true) || in_array((string) $row['message_subject'], self::fleetNames(), true)))) {
            return 'fleet';
        }
        if ($type === 1) {
            return 'mail';
        }
        if ($type === 2) {
            return 'ally';
        }
        if ($type !== 0) {
            return 'system';
        }

        return str_contains($row['message_text'], 'spyRaport') ? 'spy' : 'spied';
    }

    private static function where(string $filter): string
    {
        return match ($filter) {
            'spy'        => ' AND message_type = 0 AND message_text LIKE \'%spyRaport%\'',
            'battle'     => ' AND message_type = 3 AND message_text NOT LIKE \'%&quot;role&quot;:&quot;def&quot;%\'',
            'defense'    => ' AND ((message_type = 0 AND message_text NOT LIKE \'%spyRaport%\') OR (message_type = 3 AND message_text LIKE \'%&quot;role&quot;:&quot;def&quot;%\'))',
            'expedition' => ' AND message_type = 15',
            'fleet'      => ' AND '.self::fleetSql(),
            'build'      => ' AND message_type = 99',
            'system'     => ' AND (message_type IN (1, 2, 50) OR (message_type = 4 AND NOT '.self::fleetSql().'))',
            default      => '',
        };
    }

    /** one message as the page needs it */
    private static function item(array $row): array
    {
        $data = self::data($row['message_text']);
        $kind = self::kind($row, $data);
        if (!isset($data['g']) && preg_match('/\[(\d+):(\d+):(\d+)\]/', strip_tags($row['message_text']), $m)) {
            // older reports: take the target from the text (for a spy alert the last coordinate is ours, the first the spy's)
            $data += ['g' => (int) $m[1], 's' => (int) $m[2], 'p' => (int) $m[3]];
        }
        if ($kind === 'battle' && !isset($data['role'])
            && preg_match_all('/class="(raport(?:Win|Lose|Draw))"/', $row['message_text'], $cls) && count($cls[1]) >= 3) {
            // older combat reports: the title has the reader's colour, the losses line attacker then defender
            [$mine, $att, $def] = $cls[1];
            $data['role'] = $mine === $def && $mine !== $att ? 'def' : 'att';
            $data['won'] = $mine === 'raportDraw' ? 'w' : ((($mine === 'raportWin') === ($data['role'] === 'att')) ? 'a' : 'r');
            $data['old'] = true;
            // store it on the report, so the attack and defence views sort it right from now on
            Database::get()->update('UPDATE %%MESSAGES%% SET message_text = CONCAT(message_text, :p) WHERE message_id = :id;', [
                ':p'  => self::payload(['k' => 'battle', 'role' => $data['role'], 'won' => $data['won'], 'old' => true]),
                ':id' => (int) $row['message_id'],
            ]);
        }
        if ($kind === 'battle' && empty($data['rid'])
            && preg_match('/(?:page=raport&(?:amp;)?raport|page=report&(?:amp;)?id)=([a-f0-9]{32})/', $row['message_text'], $rm)) {
            // older combat reports link the report differently: report and replay buttons all the same
            $data['rid'] = $rm[1];
        }
        if ((empty($data['k']) || !empty($data['old'])) && $kind !== 'spy' && $kind !== 'expedition') {
            $data['text'] = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $row['message_text'])), ENT_QUOTES)));
        }

        $data['gain'] = self::gain($row, $kind, $data);

        return [
            'id'     => (int) $row['message_id'],
            'time'   => (int) $row['message_time'],
            'date'   => _date($GLOBALS['LNG']['php_tdformat'], (int) $row['message_time'], $GLOBALS['USER']['timezone']),
            'unread' => (int) $row['message_unread'] === 1,
            'kind'   => $kind,
            'title'  => $row['message_subject'],
            'from'   => trim(strip_tags((string) $row['message_from'])),
            'sender' => (int) $row['message_sender'],
            'd'      => $data,
            'html'   => preg_replace('/<i hidden class="ng-cc"[^>]*><\/i>/', '', $row['message_text']),
        ];
    }

    /** the newest messages for the bell in the top bar; they stay unread */
    public static function latest(int $uid, int $count = 15): array
    {
        return array_map(self::item(...), Database::get()->select('SELECT message_id, message_time, message_type, message_unread, message_subject, message_from, message_sender, message_text
            FROM %%MESSAGES%% WHERE message_owner = :u AND message_deleted IS NULL AND message_type IN ('.implode(',', self::TYPES).')
            ORDER BY message_time DESC, message_id DESC LIMIT '.$count.';', [':u' => $uid]));
    }

    /** marks all messages as read */
    public static function read(int $uid): void
    {
        Database::get()->update('UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_owner = :u AND message_unread = 1;', [':u' => $uid]);
    }

    /** reports of a player for one filter and page: [list, pages, counts per filter] */
    public static function reports(int $uid, string $filter, int $page): array
    {
        $db = Database::get();
        $filter = in_array($filter, self::FILTERS, true) ? $filter : 'all';
        $base = 'FROM %%MESSAGES%% WHERE message_owner = :u AND message_deleted IS NULL AND message_type IN ('.implode(',', self::TYPES).')';

        $counts = [];
        foreach (self::FILTERS as $f) {
            $row = $db->selectSingle('SELECT COUNT(*) AS n, COALESCE(SUM(message_unread), 0) AS unread '.$base.self::where($f).';', [':u' => $uid]);
            $counts[$f] = ['total' => (int) $row['n'], 'unread' => (int) $row['unread']];
        }
        $pages = max(1, (int) ceil($counts[$filter]['total'] / self::PER_PAGE));
        $page = max(1, min($page, $pages));

        $rows = $db->select('SELECT message_id, message_time, message_type, message_unread, message_subject, message_from, message_sender, message_text '.$base.self::where($filter).'
            ORDER BY message_time DESC, message_id DESC LIMIT '.(($page - 1) * self::PER_PAGE).', '.self::PER_PAGE.';', [':u' => $uid]);

        $list = [];
        $ids = [];
        foreach ($rows as $row) {
            $list[] = $item = self::item($row);
            if ((int) $row['message_unread'] === 1) {
                $ids[] = (int) $row['message_id'];
                if ($item['kind'] === 'battle' && ($item['d']['role'] ?? '') === 'def') {
                    self::$markedAttacks++;
                }
            }
        }
        if ($ids) {
            $db->update('UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_owner = :u AND message_id IN ('.implode(',', $ids).');', [':u' => $uid]);
        }

        self::$marked += count($ids);

        return [$list, $pages, $page, $counts, $filter];
    }

    /** hostile fleets on their way to the player */
    public static function incoming(int $uid): array
    {
        $rows = Database::get()->select('SELECT f.fleet_id, f.fleet_mission, f.fleet_amount, f.fleet_start_time, f.fleet_end_galaxy, f.fleet_end_system, f.fleet_end_planet,
            f.fleet_start_galaxy, f.fleet_start_system, f.fleet_start_planet, u.username
            FROM %%FLEETS%% f LEFT JOIN %%USERS%% u ON u.id = f.fleet_owner
            WHERE f.fleet_target_owner = :u AND f.fleet_owner != :u AND f.fleet_mess = 0 AND f.fleet_mission IN (1, 2, 6, 9, 10)'.Modules::fleetFilter('f.fleet_id').'
            ORDER BY f.fleet_start_time ASC LIMIT 10;', [':u' => $uid]);
        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'mission' => (int) $r['fleet_mission'],
                'left'    => max(0, (int) $r['fleet_start_time'] - TIMESTAMP),
                'ships'   => (int) $r['fleet_amount'],
                'from'    => $r['username'] ?? '?',
                'start'   => '['.$r['fleet_start_galaxy'].':'.$r['fleet_start_system'].':'.$r['fleet_start_planet'].']',
                'target'  => '['.$r['fleet_end_galaxy'].':'.$r['fleet_end_system'].':'.$r['fleet_end_planet'].']',
            ];
        }

        return $out;
    }

    /** deletes reports of the player: given ids, or all of one filter */
    public static function delete(int $uid, array $ids, string $filter = ''): void
    {
        $db = Database::get();
        // same rule as the messages: hide (and keep) or delete for good
        $soft = (int) Config::get()->message_delete_behavior === 1;
        $run = $soft ? $db->update(...) : $db->delete(...);
        $base = ($soft ? 'UPDATE %%MESSAGES%% SET message_deleted = :t' : 'DELETE FROM %%MESSAGES%%').' WHERE message_owner = :u AND message_type IN ('.implode(',', self::TYPES).')';
        $params = $soft ? [':t' => TIMESTAMP, ':u' => $uid] : [':u' => $uid];
        if ($ids) {
            $ids = array_filter(array_map('intval', $ids));
            if ($ids) {
                $run($base.' AND message_id IN ('.implode(',', $ids).');', $params);
            }

            return;
        }
        if (in_array($filter, self::FILTERS, true)) {
            $run($base.self::where($filter).';', $params);
        }
    }

    /** the head of the command centre with its areas; pages of modules that live there show it too */
    public static function head(): array
    {
        global $USER, $PLANET, $LNG;

        $fights = (int) $USER['wons'] + (int) $USER['loos'] + (int) $USER['draws'];
        $unread = (int) ($USER['reports_unread'] ?? 0);
        $areas = array_merge([], ...array_values(array_filter(Modules::fire('command.areas'), 'is_array')));

        return [
            'cc_incoming' => self::incoming((int) $USER['id']),
            'cc_planet'   => $PLANET['name'],
            'cc_unread'   => $unread,
            'cc_rate'     => $fights ? (int) round((int) $USER['wons'] * 100 / $fights) : 0,
            'cc_balance'  => ['wins' => (int) $USER['wons'], 'losses' => (int) $USER['loos'], 'draws' => (int) $USER['draws']],
            'cc_probes'   => (int) $PLANET[$GLOBALS['RESOURCE'][210]],
            'cc_sections' => array_merge([['page' => 'command', 'icon' => 'bi-inboxes', 'label' => $LNG['cc_reports'], 'badge' => $unread ?: '']], $areas),
        ];
    }

    /** the places spied on lately, the newest first: [[name, [galaxy, system, planet, type]]] */
    public static function spied(int $uid, int $count = 8): array
    {
        $out = [];
        foreach (Database::get()->select('SELECT message_text FROM %%MESSAGES%% WHERE message_owner = :id AND message_type = 0 AND message_universe = :u ORDER BY message_id DESC LIMIT 60;', [':id' => $uid, ':u' => Universe::current()]) as $row) {
            $d = self::data((string) $row['message_text']);
            if (($d['k'] ?? '') === 'spy' && isset($d['g'], $d['s'], $d['p']) && count($out) < $count) {
                $out[$d['g'].':'.$d['s'].':'.$d['p'].':'.($d['t'] ?? 1)] ??= [(string) ($d['name'] ?? ''), [(int) $d['g'], (int) $d['s'], (int) $d['p'], (int) ($d['t'] ?? 1)]];
            }
        }

        return array_values($out);
    }

    /** the favourites of a player, saved with the star in the galaxy or on the fleet page: [id, name, at => [galaxy, system, planet, type]]; type 2 is a debris field */
    public static function favourites(int $uid): array
    {
        if (!isModuleAvailable(MODULE_SHORTCUTS)) {
            return [];
        }

        return array_map(static fn (array $r): array => ['id' => (int) $r['shortcut_id'], 'name' => $r['name'], 'at' => [(int) $r['galaxy'], (int) $r['system'], (int) $r['planet'], (int) $r['type']]],
            Database::get()->select('SELECT * FROM %%SHORTCUTS%% WHERE owner_id = :me ORDER BY name, shortcut_id;', [':me' => $uid]));
    }

    /** the data of the latest own spy report about a place, with its time; [] when there is none */
    public static function lastSpy(int $uid, int $g, int $s, int $p, int $t): array
    {
        $row = Database::get()->selectSingle(
            'SELECT message_time, message_text FROM %%MESSAGES%% WHERE message_owner = :id AND message_type = 0 AND message_universe = :u AND message_text LIKE :like ORDER BY message_id DESC LIMIT 1;',
            [':id' => $uid, ':u' => Universe::current(), ':like' => '%'.htmlspecialchars('{"k":"spy","g":'.$g.',"s":'.$s.',"p":'.$p.',"t":'.$t.',', ENT_QUOTES).'%']
        );
        $data = $row ? self::data((string) $row['message_text']) : [];

        return $data ? $data + ['time' => (int) $row['message_time']] : [];
    }
}
