<?php

/**
 *  ultimateXnova
 *
 * Makes a database backup when one is due (interval from the admin centre).
 * Without a cronjob the same happens after page views.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/cronjob/CronjobTask.interface.php';
require_once 'includes/classes/BackupService.php';

class BackupCronjob implements CronjobTask
{
    public function run()
    {
        BackupService::maybeRun();
    }
}
