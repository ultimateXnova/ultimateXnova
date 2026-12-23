<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

define('MODE', 'CRON');
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/common.php';

// server cron (every 5 minutes): cronjob.php?key=<CRON_KEY from includes/config.php> keeps the bots, the statistics and the backup going;
// all other jobs keep running on the page views of the players
$cron_key = (string) ($_GET['key'] ?? '');
if ($cron_key !== '')
{
    if (!defined('CRON_KEY') || strlen(CRON_KEY) < 16 || !hash_equals(CRON_KEY, $cron_key))
    {
        http_response_code(403);
        exit;
    }
    require 'includes/classes/Cronjob.php';
    $ran = [];
    $server_jobs = array_column(Database::get()->select("SELECT cronjobID FROM %%CRONJOBS%% WHERE class IN ('BotCronjob', 'StatisticCronjob', 'BackupCronjob');"), 'cronjobID');
    foreach (array_intersect(Cronjob::getNeedTodoExecutedJobs(), $server_jobs) as $cronjob_id)
    {
        try
        {
            Cronjob::execute($cronjob_id);
            $ran[] = $cronjob_id;
        }
        catch (\Exception $e)
        {
            exceptionHandler($e);
        }
    }
    // push notifications for what happened since the last look
    require_once 'includes/classes/PushService.php';
    PushService::maybeScan();
    header('Content-Type: text/plain');
    echo 'ok ', implode(',', $ran), "\n";
    // background work of the premium packages (level recalculation, newsletter, …), as on page views
    Modules::fire('tick');
    exit;
}

$session = Session::load();

// Output transparent gif
//HTTP::sendHeader('Cache-Control', 'no-cache');
//HTTP::sendHeader('Content-Type', 'image/gif');
//HTTP::sendHeader('Expires', '0');

echo("\x47\x49\x46\x38\x39\x61\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\x00\x00\x00\x21\xF9\x04\x01\x00\x00\x00\x00\x2C\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02\x44\x01\x00\x3B");

if (!$session->isValidSession())
{
    exit;
}

$cronjobID = HTTP::_GP('cronjobID', 0);

if (empty($cronjobID))
{
    exit;
}

require 'includes/classes/Cronjob.php';

$cronjobsTodo = Cronjob::getNeedTodoExecutedJobs();

if (!in_array($cronjobID, $cronjobsTodo))
{
    exit;
}

try
{
    Cronjob::execute($cronjobID);
}
catch (\Exception $e)
{
    exceptionHandler($e);
}
