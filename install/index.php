<?php

/**
 *  ultimateXnova
 *
 * Setup: installation and database updates. Open only while includes/ENABLE_INSTALL_TOOL exists.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

define('MODE', 'INSTALL');
define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)).'/');
set_include_path(ROOT_PATH);
chdir(ROOT_PATH);

require 'includes/common.php';
require 'includes/pages/install/AbstractInstallPage.php';

$LNG = new Language();
$LNG->getUserAgentLanguage();
if (isset($_REQUEST['lang']))
{
    // the choice counts for the game as well, not only for this folder
    setcookie('lang', $LNG->getLanguage(), ['expires' => time() + 31536000, 'path' => rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '\\/').'/', 'samesite' => 'Lax']);
}
$LNG->includeData(['L18N', 'INGAME', 'INSTALL', 'CUSTOM']);

// includes/FIRST_INSTALL opens the setup once, if it can be deleted
if (is_file('includes/FIRST_INSTALL') && is_writable('includes/FIRST_INSTALL') && unlink('includes/FIRST_INSTALL'))
{
    @touch(AbstractInstallPage::KEY_FILE);
}

// a forgotten key file closes itself after one hour, unless it says KEEP_FILE
if (is_file(AbstractInstallPage::KEY_FILE) && time() - filemtime(AbstractInstallPage::KEY_FILE) > 3600
    && !str_starts_with(trim((string) file_get_contents(AbstractInstallPage::KEY_FILE)), 'KEEP_FILE'))
{
    @unlink(AbstractInstallPage::KEY_FILE);
}

$page = HTTP::_GP('page', 'default');
if (!is_file(AbstractInstallPage::KEY_FILE))
{
    $page = 'locked';
}
$class = ['locked' => 'ShowLockedPage', 'install' => 'ShowInstallPage', 'upgrade' => 'ShowUpgradePage'][$page] ?? 'ShowDefaultPage';

require 'includes/pages/install/'.$class.'.php';
(new $class())->show();
