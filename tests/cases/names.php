<?php

// Names: insults and racist terms are refused in every disguise, harmless names are not; and who is blocked stays out

require_once 'includes/classes/LoginService.php';
require_once 'includes/classes/Log.php';
require_once 'includes/classes/PlayerAdmin.php';

$bad = ['Arschloch', '4rschl0ch', 'A r s c h l o c h', 'Arschlch', 'xXHurensohnXx', 'Hu.ren.sohn', 'F1cken', 'Fuck', 'Fuk', 'fuсk', 'N1gger', 'Niqqer', 'N3g3r', 'H1tl3r', 'Hittler',
    'Adolf_Hitler_88', 'Hïtler', 'S1eg H3il', 'N4z1', 'NaziKiller', '1488', 'W1xxer', 'Schwuchtl3', 'Mißgeburt', 'Sche1sse', 'B1tch', 'Assh0le', 'Fagot', 'Put4', 'HijoDePuta', 'Cabrón', 'Gilipoyas',
    'Coño', 'Connard', 'Stronzo', 'Kurw4', 'Caralho', 'Хyй', 'Гитлер', 'Orospu', 'Piç', 'شرموطة', '傻逼'];
$good = ['Schwarzenegger', 'Ignazio', 'Nazim', 'Flick', 'Vicky', 'Officer', 'Fuchs', 'Fukushima', 'Rafik', 'Marsch', 'Hiller', 'Nigeria', 'Montenegro', 'LoboNegro', 'Hurricane', 'Peacock', 'Arshavin',
    'Moby Dick', 'Jude', 'Monique', 'Computador', 'Cuentas', 'Amina', 'Cocktail', 'Tigger', 'Leonard', 'Penny', 'Pizza', 'Fagott', 'FAQ', 'Mongolei', 'Pakistan', 'Сергей', 'Дебаты', '阿明', 'محمد', 'Hans88'];
Check::same('refused names', [], array_values(array_filter($bad, [NameGuard::class, 'allows'])));
Check::same('allowed names', [], array_values(array_filter($good, static fn (string $name): bool => !NameGuard::allows($name))));

$modules = explode(';', (string) Config::get(1)->moduls);
$modules[MODULE_SHIELD] = 0;
Config::get(1)->moduls = implode(';', $modules);
$GLOBALS['LNG']->includeData(['PUBLIC']);
$register = static fn (string $name): int => (new LoginService())->register($name, 'Good-Password-1', strtolower($name).'@example.com', 'en', 1, null, null, 0, 1, false);
Check::same('nobody registers with an insult', Register::user_name_not_allowed, $register('Hurens0hn'));

// the administration may rename a player who has no address
[$guest] = World::player('Guest', 1, 10, 4);
World::set('USERS', $guest, ['email' => '', 'email_2' => '']);
$GLOBALS['USER'] = World::user($guest);
Session::create()->userId = $guest; // the log wants to know who did it
Check::same('a player without an address can be renamed', '', PlayerAdmin::saveAccount(World::user($guest), 'Renamed', '', '', 'en'));
Check::same('and has the new name', 'Renamed', World::user($guest)['username']);
Check::same('a wrong address is still refused', 'pa_err_mail', PlayerAdmin::saveAccount(World::user($guest), 'Renamed', 'nonsense', '', 'en'));

// blocked addresses
Check::same('one address', '203.0.113.7/32', IpBan::network('203.0.113.7'));
Check::same('a network starts at its first address', '203.0.112.0/20', IpBan::network('203.0.113.7/20'));
Check::same('a long address stands for the home', '2001:db8:1:2::/64', IpBan::network('2001:db8:1:2:3:4:5:6'));
Check::same('no address', '', IpBan::network('203.0.113.700'));
Check::same('half the world cannot be blocked', 'ipb_err_wide', IpBan::add('203.0.113.7/8', 1, '', 'Test'));
Check::same('an address is blocked', '', IpBan::add('203.0.113.7', 1, 'Spam', 'Test'));
Check::same('a home is blocked', '', IpBan::add('2001:db8:1:2::1', 0, '', 'Test'));
Check::yes('the address counts', IpBan::of('203.0.113.7') !== null);
Check::yes('its neighbour does not', IpBan::of('203.0.113.8') === null);
Check::yes('every address of the home counts', IpBan::of('2001:db8:1:2:ffff::9') !== null);
$_SERVER['REMOTE_ADDR'] = '203.0.113.7';
$_SERVER['HTTP_X_FORWARDED_FOR'] = '198.51.100.1';
Check::same('nobody registers from there, whatever the browser claims', Register::address_blocked, $register('Somebody'));
Check::same('nobody blocks the own address', 'ipb_err_self', IpBan::add('203.0.113.0/24', 1, '', 'Test'));
IpBan::remove('203.0.113.7/32');
Check::yes('the block can be lifted', IpBan::current() === null);
unset($_SERVER['HTTP_X_FORWARDED_FOR']);
