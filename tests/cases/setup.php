<?php

// A new installation: the database fits the files, and the first account can use it

$system = Database::get()->selectSingle('SELECT * FROM %%SYSTEM%%;');
Check::same('the setup creates the newest database version', DB_VERSION_REQUIRED, (int) $system['dbVersion']);

$numbers = array_map(static fn (string $file): int => (int) preg_replace('/\D/', '', basename($file)), glob('install/migrations/migration_*.sql'));
Check::same('the newest migration has the number of the database version', DB_VERSION_REQUIRED, max($numbers));

$there = array_map('current', Database::get()->nativeQuery('SHOW TABLES;'));
foreach (Database::get()->getDbTableNames()['names'] as $table)
{
    Check::yes('the table '.$table.' exists', in_array($table, $there, true));
}

$admin = Database::get()->selectSingle('SELECT * FROM %%USERS%%;');
Check::same('there is one account', 1, World::count('USERS'));
Check::same('it is an administrator', AUTH_ADM, (int) $admin['authlevel']);
Check::same('it has a home planet', (int) $admin['id'], (int) World::planet((int) $admin['id_planet'])['id_owner']);
