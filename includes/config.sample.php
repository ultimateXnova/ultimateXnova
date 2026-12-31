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

//### Database access ###//

$database = [];
$database['host'] = '%s';
$database['port'] = '%s';
$database['user'] = '%s';
$database['userpw'] = '%s';
$database['databasename'] = '%s';
$database['tableprefix'] = '%s';
$salt = '%s'; // 22 digits from the alphabet "./0-9A-Za-z"

// address for the cron job of the server, every 5 minutes: https://your-game/cronjob.php?key=...
defined('CRON_KEY') || define('CRON_KEY', '%s');

// optional: a mail account that the admin centre can neither show nor change
// $mail = ['host' => 'smtp.example.com', 'port' => 587, 'ssl' => 'tls', 'user' => '', 'pass' => '', 'from' => 'noreply@example.com'];

//### Do not change beyond here ###//
