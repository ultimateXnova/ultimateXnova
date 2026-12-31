<?php

// Signing in, passwords, names, sessions of the apps, and what happens when a player leaves

require_once 'includes/classes/LoginService.php';
[$ann, $home] = World::player('Ann', 1, 10, 4, 'Good-Password-1');
[$bob] = World::player('Bob', 1, 20, 4, 'Other-Password-2');
World::set('USERS', $ann, ['email_verified' => 1]);
$login = static function (string $name, string $password, int $universe = 1): array {
    $service = new LoginService();
    $result = $service->Login($name, $password, null, null, null, $universe);

    return [$result === Login::success, (int) ($service->login_id ?? 0)];
};

// nobody has a browser here that could pass the invisible check
Check::yes('a program without a browser cannot sign in', !$login('Ann', 'Good-Password-1')[0]);
$modules = explode(';', (string) Config::get(1)->moduls);
$modules[MODULE_SHIELD] = 0;
Config::get(1)->moduls = implode(';', $modules);

Check::same('signing in with the name', [true, $ann], $login('Ann', 'Good-Password-1'));
Check::same('signing in with the address', [true, $ann], $login('ann@example.com', 'Good-Password-1'));
Check::same('without a universe the player is found too', [true, $ann], $login('Ann', 'Good-Password-1', 0));
Check::yes('a wrong password does not work', !$login('Ann', 'good-password-1')[0]);
Check::yes('the password of somebody else does not work', !$login('Ann', 'Other-Password-2')[0]);
Check::yes('an empty password does not work', !$login('Ann', '')[0]);
Check::yes('an unknown name does not work', !$login('Nobody', 'Good-Password-1')[0]);
Check::yes('SQL in the name does not work', !$login("Ann' OR '1'='1", 'Good-Password-1')[0]);

$hash = World::user($ann)['password'];
Check::yes('the password is stored as a hash', !str_contains($hash, 'Good-Password') && password_verify('Good-Password-1', $hash));
Check::yes('the same password gives a different hash', PlayerUtil::cryptPassword('x') !== PlayerUtil::cryptPassword('x'));

Check::yes('a normal name is allowed', PlayerUtil::isNameValid('Captain Zoe-7'));
Check::yes('HTML in a name is not', !PlayerUtil::isNameValid('<b>Zoe</b>'));
Check::yes('an address without a domain is not', !PlayerUtil::isMailValid('zoe@'));

Check::yes('the place of Ann is taken', !PlayerUtil::isPositionFree(1, 1, 10, 4));
Check::yes('planet 16 does not exist', !PlayerUtil::checkPosition(1, 1, 10, 16));
$again = '';
try
{
    World::player('Cid', 1, 10, 4);
}
catch (Throwable $e)
{
    $again = $e->getMessage();
}
Check::yes('nobody can start on a planet that is taken', $again !== '' && World::count('USERS', "username = 'Cid'") === 0);

// the keys of the home screen widgets, if this version has them
if (is_file('includes/classes/AppWidgets.php'))
{
    require_once 'includes/classes/AppWidgets.php';
    $key = AppWidgets::issue($ann, '');
    Check::same('the key belongs to Ann', $ann, (int) (AppWidgets::player($key)['id'] ?? 0));
    Check::same('the device keeps its key', $key, AppWidgets::issue($ann, $key));
    $table = json_encode(Database::get()->select('SELECT * FROM `'.DB_PREFIX.'app_widgets`;'));
    Check::yes('the database does not know the key itself', !str_contains($table, $key));
    Check::same('a wrong key opens nothing', null, AppWidgets::player(str_repeat('a', 48)));
    Check::same('SQL as a key opens nothing', null, AppWidgets::player("' OR 1=1 --"));
    $before = World::planet($home);
    $data = AppWidgets::data(World::user($ann));
    Check::same('the widget shows the planet of Ann', $before['name'], $data['planet']['name']);
    Check::same('looking at the widget changes nothing', $before, World::planet($home));
    $other = AppWidgets::issue($bob, $key);
    Check::same('a new player on the device gets an own key', $bob, (int) AppWidgets::player($other)['id']);
    Check::same('and the old key is over', null, AppWidgets::player($key));
    World::set('USERS', $bob, ['bana' => 1]);
    Check::same('a banned player sees nothing', null, AppWidgets::player($other));
}

// leaving
Check::yes('a player can be deleted', PlayerUtil::deletePlayer($ann));
Check::same('the account is gone', [], World::user($ann));
Check::yes('and cannot sign in', !$login('Ann', 'Good-Password-1')[0]);
Check::same('others stay', $bob, (int) World::user($bob)['id']);
