<?php

// Every page of the game opens for a player and for the administrator, over HTTP and signed in like in a browser

$modules = explode(';', (string) Config::get(1)->moduls);
$modules[MODULE_SHIELD] = 0; // the invisible check needs a browser
Config::get(1)->moduls = implode(';', $modules);
Config::get(1)->save();
[$player] = World::player('Visitor', 1, 10, 4, 'Good-Password-1');
World::set('USERS', $player, ['email_verified' => 1]);
$admin = Database::get()->selectSingle('SELECT id, username FROM %%USERS%% WHERE authlevel = '.AUTH_ADM.';');
World::set('USERS', (int) $admin['id'], ['password' => PlayerUtil::cryptPassword('Good-Password-2'), 'email_verified' => 1]);

// a mail account in the configuration file: its password must not show up anywhere in the admin centre
file_put_contents('includes/config.php', "\n\$mail = ['host' => '127.0.0.1', 'port' => 9, 'user' => 'tests', 'pass' => 'Never-Show-This', 'from' => 'tests@example.com'];\n", FILE_APPEND);

$free = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($free, false);
fclose($free);
$server = proc_open([PHP_BINARY, '-S', $address, '-t', getcwd()], [['pipe', 'r'], ['file', 'server.log', 'w'], ['file', 'server.log', 'a']], $pipes, getcwd());
register_shutdown_function(static fn (): bool => proc_terminate($server));
for ($i = 0; $i < 100 && !($up = @stream_socket_client('tcp://'.$address)); $i++)
{
    usleep(50000);
}

$cookies = [];
$open = static function (string $path, array $post = []) use ($address, &$cookies): array {
    $body = @file_get_contents('http://'.$address.'/'.$path, false, stream_context_create(['http' => [
        'method' => $post === [] ? 'GET' : 'POST', 'content' => http_build_query($post), 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 30,
        'header' => ['Content-Type: application/x-www-form-urlencoded', 'Cookie: '.http_build_query($cookies, '', '; ')],
    ]]));
    $status = 0;
    foreach ($http_response_header ?? [] as $line)
    {
        $status = preg_match('/^HTTP\S* (\d+)/', $line, $m) ? (int) $m[1] : $status;
        if (preg_match('/^Set-Cookie: ([^=]+)=([^;]*)/i', $line, $m))
        {
            $cookies[$m[1]] = urldecode($m[2]);
        }
    }

    return [$status, (string) $body];
};
$log = static function (): string {
    clearstatcache();
    $text = trim((string) @file_get_contents('includes/error.log'));
    @file_put_contents('includes/error.log', '');

    return mb_substr($text, 0, 600);
};
$names = static fn (string $folder): array => array_values(array_diff(array_map(static fn (string $file): string => lcfirst(preg_replace('/^Show|Page\.php$/', '', basename($file))),
    glob('includes/pages/'.$folder.'/Show*Page.php')), ['logout', 'widget', 'error']));
$look = static function (string $who, string $file, array $pages) use ($open, $log): void {
    foreach ($pages as $page)
    {
        [$status, $body] = $open($file.'?page='.$page);
        Check::yes($who.': '.$file.'?page='.$page.' opens (status '.$status.')', in_array($status, [200, 302], true) && !str_contains($body, 'id="errRef"'));
        Check::same($who.': '.$file.'?page='.$page.' writes no error', '', $log());
        Check::yes($who.': '.$file.'?page='.$page.' does not show the mail password', !str_contains($body, 'Never-Show-This'));
    }
};

$log();
$look('a stranger', 'index.php', $names('login'));
$before = $cookies;
[$status, $body] = $open('index.php?page=&lang=es');
Check::yes('an empty page name with a language opens the start page (status '.$status.')', $status === 200 && str_contains($body, 'lang="es"') && str_contains($body, 'name="password"'));
Check::yes('the language links of the start page name a page', str_contains($body, 'lang=de') && !str_contains($body, 'page=&amp;lang'));
$cookies = $before;
[$status, $body] = $open('game.php?page=overview');
Check::yes('a stranger does not get into the game', $status !== 200 || !str_contains($body, 'game.php?page=buildings'));

foreach ([['a player', 'Visitor', 'Good-Password-1'], ['the administrator', $admin['username'], 'Good-Password-2']] as [$who, $name, $password])
{
    $cookies = [];
    $answer = json_decode($open('index.php?page=login&mode=validate', ['email' => $name, 'password' => $password, 'universe' => 1])[1], true);
    Check::yes($who.' can sign in', ($answer['status'] ?? '') !== 'fail' && $answer !== null);
    [$status, $body] = $open('game.php?page=overview');
    Check::yes($who.' sees the overview (status '.$status.')', $status === 200 && str_contains($body, 'game.php?page=buildings'));
    $look($who, 'game.php', $names('game'));
}
[$status, $body] = $open('admin.php');
Check::yes('the administrator sees the admin centre (status '.$status.')', $status === 200 && str_contains($body, 'admin.php?page='));
$look('the administrator', 'admin.php', $names('adm'));
[, $body] = $open('admin.php?page=security');
Check::yes('the admin centre does not offer the mail account for editing', !str_contains($body, 'name="smtp_host"') && str_contains($body, 'name="mail_active"'));
$open('admin.php?page=security&mode=saveMail', ['mail_active' => 'on', 'mail_use' => 2, 'smtp_host' => 'elsewhere.example.com', 'smtp_pass' => 'x']);
Config::reload();
Check::same('the mail server cannot be changed there', '127.0.0.1', Config::get(1)->smtp_host);
$open('admin.php?page=security&mode=testMail');
Check::yes('a failed mail does not write the password into the log', !str_contains((string) file_get_contents('includes/error.log'), 'Never-Show'));
file_put_contents('includes/error.log', '');

require_once 'includes/classes/SQLDumper.php';
(new SQLDumper())->dumpTablesToFile([DB_PREFIX.'config'], 'dump.sql');
Check::yes('a backup does not contain the mail password', filesize('dump.sql') > 0 && !str_contains((string) file_get_contents('dump.sql'), 'Never-Show-This'));

$cookies = [];
$open('index.php?page=login&mode=validate', ['email' => 'Visitor', 'password' => 'Good-Password-1', 'universe' => 1]);
[$status, $body] = $open('admin.php?page=players');
Check::yes('a player does not get into the admin centre', !str_contains($body, 'admin.php?page='));

// the expedition button of the fleet page: one click, one fleet; more only when the player asks for them
$visitor = Database::get()->selectSingle("SELECT id, id_planet FROM %%USERS%% WHERE username = 'Visitor';");
World::set('USERS', (int) $visitor['id'], [$GLOBALS['RESOURCE'][124] => 9, $GLOBALS['RESOURCE'][108] => 9]);
World::set('PLANETS', (int) $visitor['id_planet'], [$GLOBALS['RESOURCE'][202] => 90, 'deuterium' => 900000]);
$under_way = static fn (): int => World::count('FLEETS', 'fleet_owner = :u AND fleet_mission = 15', [':u' => (int) $visitor['id']]);
$send = ['expedition_galaxy' => 1, 'expedition_system' => 1, 'staytime' => 1];
$open('game.php?page=AutoExpedition', $send);
Check::same('one click sends one expedition', 1, $under_way());
World::set('PLANETS', (int) $visitor['id_planet'], [$GLOBALS['RESOURCE'][202] => 90]);
$open('game.php?page=AutoExpedition', $send + ['fleets' => 2]);
Check::same('two are sent when two are wanted', 3, $under_way());
World::set('PLANETS', (int) $visitor['id_planet'], [$GLOBALS['RESOURCE'][202] => 90]);
$open('game.php?page=AutoExpedition', $send + ['fleets' => 9]);
Check::same('never more than there are slots', 3, $under_way());

// the fleet page: looking at a target, sending and calling back; load and fuel are paid once
World::set('USERS', (int) $visitor['id'], [$GLOBALS['RESOURCE'][108] => 15]);
World::set('PLANETS', (int) $visitor['id_planet'], [$GLOBALS['RESOURCE'][202] => 9, 'metal' => 5000]);
$there = Database::get()->selectSingle('SELECT galaxy, `system`, planet FROM %%PLANETS%% WHERE id_owner <> :u AND planet_type = 1 LIMIT 1;', [':u' => (int) $visitor['id']]);
$order = ['mission' => 3, 'type' => 1, 'ship202' => 4, 'metal' => 3000] + $there;
[, $body] = $open('game.php?page=fleetTable&mode=look&ajax=1', $there + ['type' => 1]);
Check::yes('the page offers a transport there, but no stationing', in_array(3, json_decode($body, true)['goals'] ?? [], true) && !in_array(4, json_decode($body, true)['goals'] ?? [4], true));
[, $body] = $open('game.php?page=fleetTable&mode=check&ajax=1', $order);
Check::same('a transport to another player is allowed', '', json_decode($body, true)['why'] ?? $body);
[, $body] = $open('game.php?page=fleetTable&mode=send&ajax=1', $order);
Check::same('and leaves', '', json_decode($body, true)['why'] ?? $body);
$fleet = Database::get()->selectSingle('SELECT * FROM %%FLEETS%% WHERE fleet_owner = :u AND fleet_mission = 3;', [':u' => (int) $visitor['id']]);
Check::same('with 4 ships and 3000 metal', [4, 3000], [(int) ($fleet['fleet_amount'] ?? 0), (int) ($fleet['fleet_resource_metal'] ?? 0)]);
$left = World::planet((int) $visitor['id_planet']);
Check::same('5 ships stay', 5, (int) $left[$GLOBALS['RESOURCE'][202]]);
Check::near('2000 metal stay', 2000, (float) $left['metal'], 200);
Database::get()->update('UPDATE %%FLEETS%% SET start_time = start_time - 600 WHERE fleet_id = :id;', [':id' => (int) $fleet['fleet_id']]); // ten minutes under way
$open('game.php?page=fleetTable&mode=recall', ['fleetID' => (int) $fleet['fleet_id']]);
Check::same('it can be called back', 1, (int) World::fleet((int) $fleet['fleet_id'])['fleet_mess']);
[$status] = $open('game.php?page=fleetDispatch&action=sendfleetback');
Check::same('the old address of the fleet page leads on to the new one', 302, $status);
[, $body] = $open('game.php?page=fleetTable');
Check::yes('the flight then leads home, no arrival is announced', (bool) preg_match('/ng-fc is-own ph-1"(?:(?!ng-fc is-).)*bi-arrow-counterclockwise(?:(?!ng-fc is-).)*bi-house"/s', $body));
Check::same('without an error', '', $log());

// the star in the galaxy: the planet stands in the quick launch and on the fleet page until it is taken off
$at = implode(':', $there);
$seen = static function () use ($open, $there, $at): array {
    [, $galaxy] = $open('game.php?page=galaxy&galaxy='.$there['galaxy'].'&system='.$there['system']);
    [, $command] = $open('game.php?page=command');
    [, $fleets] = $open('game.php?page=fleetTable');

    return [preg_match('/ng-fav is-on"[^>]*data-fav="'.$at.'"/', $galaxy), (int) str_contains($command, 'data-at="'.$at.':1"'), (int) str_contains($fleets, 'data-saved=')];
};
World::set('PLANETS', (int) $visitor['id_planet'], ['deuterium' => 900000]);
Check::same('no planet is a favourite at first', [0, 0, 0], $seen());
[, $body] = $open('game.php?page=fleetTable&mode=addShortCut&ajax=1', ['name' => 'Rich <b>neighbour', 'type' => 1] + $there);
$saved = (int) (json_decode($body, true)['id'] ?? 0);
Check::same('the star shows it on all three pages', [1, 1, 1], $seen());
[, $body] = $open('game.php?page=command');
Check::yes('its name is shown as text', str_contains($body, 'neighbour') && !str_contains($body, 'Rich <b>'));
$open('game.php?page=fleetTable&mode=deleteShortCut&ajax=1', ['id' => $saved]);
Check::same('and it can be taken off', [0, 0, 0], $seen());
Check::same('no error with the favourites', '', $log());

// the state of a player stands there as a word, only the longer absence is named
$away = static fn (int $days): int => Database::get()->update('UPDATE %%USERS%% SET onlinetime = :t WHERE id = (SELECT id_owner FROM %%PLANETS%% WHERE galaxy = :g AND `system` = :s AND planet = :p AND planet_type = 1 LIMIT 1);', [':t' => TIMESTAMP - $days * 86400, ':g' => $there['galaxy'], ':s' => $there['system'], ':p' => $there['planet']]);
$states = static function () use ($open, $there): array {
    [, $body] = $open('game.php?page=galaxy&galaxy='.$there['galaxy'].'&system='.$there['system']);
    preg_match('/id="gx-row-'.$there['planet'].'".*?(?=<tr id="gx-row|<tr class="is-special)/s', $body, $row);
    preg_match_all('/ng-pst is-(\w*inactive)">([^<]+)</', $row[0] ?? '', $found);

    return array_combine($found[1], $found[2]);
};
$away(10);
Check::same('ten days away', ['inactive'], array_keys($states()));
$away(40);
Check::same('forty days away', ['longinactive'], array_keys($states()));
Check::yes('as a word, not as a letter', mb_strlen(current($states()) ?: '') > 5);
// the attack button stands there in the galaxy, but not for somebody on vacation
$button = static function () use ($open, $there): int {
    [, $body] = $open('game.php?page=galaxy&galaxy='.$there['galaxy'].'&system='.$there['system']);

    return (int) str_contains($body, 'ng-act is-attack" href="?page=fleetTable&amp;galaxy='.$there['galaxy'].'&amp;system='.$there['system'].'&amp;planet='.$there['planet'].'&amp;');
};
$vacation = static fn (int $on): int => Database::get()->update('UPDATE %%USERS%% SET vacation_mode = :on WHERE id = (SELECT id_owner FROM %%PLANETS%% WHERE galaxy = :g AND `system` = :s AND planet = :p AND planet_type = 1 LIMIT 1);', [':on' => $on, ':g' => $there['galaxy'], ':s' => $there['system'], ':p' => $there['planet']]);
$vacation(0);
Check::same('a planet without protection can be attacked from the galaxy', 1, $button());
$vacation(1);
Check::same('a player on vacation cannot', 0, $button());
$vacation(0);
Check::same('no error with the states', '', $log());

// an attack becomes a group: name, invited players, and nobody else can open it
Config::get(1)->noob_protection = 0;
Config::get(1)->save();
Database::get()->update('UPDATE %%USERS%% SET vacation_mode = 0, onlinetime = :t;', [':t' => TIMESTAMP - 40 * 86400]); // whoever is away for long has no protection
[, $body] = $open('game.php?page=fleetTable&mode=send&ajax=1', ['mission' => 1, 'type' => 1, 'ship202' => 2] + $there);
Check::same('an attack leaves', '', json_decode($body, true)['why'] ?? $body);
$fleet = (int) Database::get()->selectSingle('SELECT MAX(fleet_id) AS id FROM %%FLEETS%% WHERE fleet_owner = :u AND fleet_mission = 1;', [':u' => (int) $visitor['id']], 'id');
$guest = Database::get()->selectSingle('SELECT id, username FROM %%USERS%% WHERE id <> :u LIMIT 1;', [':u' => (int) $visitor['id']]);
$open('game.php?page=fleetTable&mode=acs', ['fleetID' => $fleet, 'acsName' => 'Night Watch', 'username' => $guest['username']]);
$group = (int) World::fleet($fleet)['fleet_group'];
Check::same('the group has its name', 'Night Watch', Database::get()->selectSingle('SELECT name FROM %%ACS%% WHERE id = :id;', [':id' => $group], 'name'));
Check::same('and two players', 2, World::count('USERS_ACS', 'acs_id = :id', [':id' => $group]));
[, $body] = $open('game.php?page=fleetTable&acs='.$fleet);
Check::yes('its panel shows them', str_contains($body, 'Night Watch') && str_contains($body, htmlspecialchars($guest['username'])));
Database::get()->update('UPDATE %%FLEETS%% SET fleet_owner = :g WHERE fleet_id = :id;', [':g' => (int) $guest['id'], ':id' => $fleet]);
$open('game.php?page=fleetTable&mode=acs', ['fleetID' => $fleet, 'acsName' => 'Stolen']);
Check::same('the fleet of another player stays closed', 'Night Watch', Database::get()->selectSingle('SELECT name FROM %%ACS%% WHERE id = :id;', [':id' => $group], 'name'));
Check::same('all without an error', '', $log());

// a blocked address keeps players out, but never the administration
$_SERVER['REMOTE_ADDR'] = '192.0.2.1'; // somebody else blocks it
IpBan::add('127.0.0.1', 1, '', 'Test');
IpBan::add('::1', 1, '', 'Test');
[, $body] = $open('game.php?page=overview');
Check::yes('a player at a blocked address does not get into the game', !str_contains($body, 'game.php?page=buildings'));
$cookies = [];
$open('index.php?page=login&mode=validate', ['email' => $admin['username'], 'password' => 'Good-Password-2', 'universe' => 1]);
[, $body] = $open('admin.php?page=players&mode=ips');
Check::yes('the administrator does, and sees the block', str_contains($body, '127.0.0.1') && str_contains($body, 'mode=unbanIp'));
