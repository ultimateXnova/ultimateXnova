<?php

// The reports of the command centre: what was won stands right below the title, and no text ends inside a word

[$ann, $home] = World::player('Ann', 1, 10, 4);
[$bob, $target] = World::player('Bob', 1, 20, 4);
World::noBasicIncome();
$config = Config::get(1);
$db = Database::get();
$stock = ['metal' => 9000, 'crystal' => 8000, 'deuterium' => 70000, 'metal_mine' => 0, 'crystal_mine' => 0, 'deuterium_synthesizer' => 0];
World::set('PLANETS', $home, $stock + ['big_cargo' => 200, 'light_hunter' => 100, 'recycler' => 2, 'battle_ship' => 60]);
World::set('PLANETS', $target, ['metal' => 40000, 'crystal' => 20000, 'deuterium' => 0] + $stock);

require_once 'includes/pages/game/AbstractGamePage.php';
require_once 'includes/pages/game/ShowCommandPage.php';
$line = (new ReflectionMethod(ShowCommandPage::class, 'gain'))->invoke(...);
$GLOBALS['LNG'] = getLanguage('en');
$GLOBALS['USER'] = World::user($ann);
$reports = static function (int $user) use ($line): array {
    $GLOBALS['USER'] = World::user($user);

    return array_map(static fn (array $r): array => $r + ['line' => $line(null, $r)], CommandCenter::reports($user, 'all', 1)[0]);
};
$last = static fn (int $user, string $kind): array => array_values(array_filter($reports($user), static fn (array $r): bool => $r['kind'] === $kind))[0] ?? [];
$values = static fn (array $r): array => array_column($r['line']['items'] ?? [], 'value', 'name');

// texts
Check::same('a short text stays as it is', 'Your fleet is back.', shorten_text("Your  fleet\nis back.", 30));
Check::same('a long text ends after a whole word', 'Your expedition found…', shorten_text('Your expedition found remains of an old ship', 27));
Check::same('a comma does not stand before the dots', 'The crew waited…', shorten_text('The crew waited, then it left', 19));
Check::same('one long word is cut all the same', 10, mb_strlen(shorten_text(str_repeat('x', 40), 10)));
Check::same('Chinese has no spaces', '你的远征发现…', shorten_text('你的远征发现了一艘古老的飞船', 7));

// an attack: the attacker sees the loot, the defender what was stolen
[, $time] = World::send($ann, $home, $target, 1, [203 => 10, 207 => 50]);
World::wait($time);
$won = $last($ann, 'battle');
Check::same('the attacker reads what was captured', ['won', ['Metal' => '+20.000', 'Crystal' => '+10.000']], [$won['line']['tone'] ?? '', $values($won)]);
$lost = $last($bob, 'battle');
Check::same('the defender reads what was stolen', ['stolen', ['Metal' => '-20.000', 'Crystal' => '-10.000']], [$lost['line']['tone'] ?? '', $values($lost)]);
World::wait($time);
Check::same('the fleet coming home names it as well', ['Metal' => '+20.000', 'Crystal' => '+10.000'], $values($last($ann, 'fleet')));
World::set('PLANETS', $target, ['metal' => 0, 'crystal' => 0, 'deuterium' => 0]);
[, $time] = World::send($ann, $home, $target, 1, [207 => 50]);
World::wait($time);
Check::same('an attack on an empty planet says that there was no loot', ['won', []], [$last($ann, 'battle')['line']['tone'] ?? '', $values($last($ann, 'battle'))]);
Check::same('nothing was stolen, nothing is said', null, $last($bob, 'battle')['line']);
World::wait($time);

// debris
World::set('PLANETS', $target, ['debris_metal' => 6000, 'debris_crystal' => 3000]);
[, $time] = World::send($ann, $home, $target, 8, [209 => 1]);
World::wait($time);
Check::same('recyclers name what they collected', ['won', ['Metal' => '+6.000', 'Crystal' => '+3.000']], [$last($ann, 'fleet')['line']['tone'] ?? '', $values($last($ann, 'fleet'))]);

// a transport is cargo, not loot; older messages have no data block and are read from their text
World::wait($time);
[, $time] = World::send($ann, $home, $target, 3, [203 => 1], [901 => 1500]);
World::wait($time);
Check::same('a transport shows its cargo', ['cargo', ['Metal' => '1.500']], [$last($ann, 'fleet')['line']['tone'] ?? '', $values($last($ann, 'fleet'))]);
World::wait($time);

// expeditions: only one kind of event at a time
$trip = static function (array $chances) use ($config, $ann, $home): void {
    foreach (['resources', 'darkmatter', 'ships', 'pirates'] as $kind)
    {
        $config->{'expedition_chances_percent_'.$kind} = $chances[$kind] ?? 0;
    }
    $config->expedition_consider_same_coordinate = $config->expedition_consider_holdtime = 0;
    $config->save();
    [, $time] = World::send($ann, $home, 0, 15, [203 => 40, 204 => 20], [], ['galaxy' => 1, 'system' => 10, 'planet' => 16]);
    World::wait($time);
    World::arrivals();
};
$board = static fn (): array => Database::get()->selectSingle('SELECT * FROM %%FLEETS%% ORDER BY fleet_id DESC LIMIT 1;') ?: [];
$db->update('UPDATE %%MESSAGES%% SET message_time = message_time - 1000000;');

$trip(['resources' => 100]);
$fleet = $board();
$found = array_filter(['Metal' => (int) $fleet['fleet_resource_metal'], 'Crystal' => (int) $fleet['fleet_resource_crystal'], 'Deuterium' => (int) $fleet['fleet_resource_deuterium']]);
$report = $last($ann, 'expedition');
Check::same('an expedition names the resources it has on board', array_map(static fn (int $n): string => '+'.pretty_number($n), $found), $values($report));
Check::yes('and there are some', $found !== []);

$db->update('UPDATE %%MESSAGES%% SET message_time = message_time - 1000000;');
$trip(['darkmatter' => 100]);
Check::same('dark matter as well', ['Dark Matter' => '+'.pretty_number($board()['fleet_resource_darkmatter'])], $values($last($ann, 'expedition')));

$db->update('UPDATE %%MESSAGES%% SET message_time = message_time - 1000000;');
$trip(['ships' => 100]);
$report = $last($ann, 'expedition');
$more = [];
foreach (FleetFunctions::unserialize($board()['fleet_array']) as $id => $n)
{
    $n -= [203 => 40, 204 => 20][$id] ?? 0;
    $more += $n > 0 ? [$GLOBALS['LNG']['tech'][$id] => '+'.pretty_number($n)] : [];
}
$shown = $values($report);
ksort($more);
ksort($shown);
Check::same('ships that joined the fleet are listed', $more, $shown);
$db->update('UPDATE %%MESSAGES%% SET message_text = REPLACE(message_text, \'class="ng-cc"\', \'class="old"\') WHERE message_type = 15;');
$shown = $values($last($ann, 'expedition'));
ksort($shown);
Check::same('also in an older report without its data block', $more, $shown);

$db->update('UPDATE %%MESSAGES%% SET message_time = message_time - 1000000;');
$config->expedition_allow_resources_find = 0;
$trip(['resources' => 100]);
$report = $last($ann, 'expedition');
Check::same('an expedition without a find says so', ['won', []], [$report['line']['tone'] ?? '', $values($report)]);
Check::yes('the data block is not part of the text', !str_contains($report['html'], 'data-cc'));
