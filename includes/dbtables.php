<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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

define('DB_VERSION_REQUIRED', 10);
define('DB_NAME', $database['databasename']);
define('DB_PREFIX', $database['tableprefix']);

// Data Tabells
$dbTableNames = [
    'ACS'                    => DB_PREFIX.'acs',
    'ALLIANCE'               => DB_PREFIX.'alliance',
    'ALLIANCE_RANK'          => DB_PREFIX.'alliance_ranks',
    'ALLIANCE_REQUEST'       => DB_PREFIX.'alliance_request',
    'BANNED'                 => DB_PREFIX.'banned',
    'BUDDY'                  => DB_PREFIX.'buddy',
    'BUDDY_REQUEST'          => DB_PREFIX.'buddy_request',
    'CHAT_BAN'               => DB_PREFIX.'chat_bans',
    'CHAT_INV'               => DB_PREFIX.'chat_invitations',
    'CHAT_MES'               => DB_PREFIX.'chat_messages',
    'CHAT_ON'                => DB_PREFIX.'chat_online',
    'CONFIG'                 => DB_PREFIX.'config',
    'CRONJOBS'               => DB_PREFIX.'cronjobs',
    'CRONJOBS_LOG'           => DB_PREFIX.'cronjobs_log',
    'DIPLO'                  => DB_PREFIX.'diplo',
    'TRADES'                 => DB_PREFIX.'trades',
    'FLEETS'                 => DB_PREFIX.'fleets',
    'FLEETS_EVENT'           => DB_PREFIX.'fleet_event',
    'LOG'                    => DB_PREFIX.'log',
    'LOG_FLEETS'             => DB_PREFIX.'log_fleets',
    'LOSTPASSWORD'           => DB_PREFIX.'lostpassword',
    'NEWS'                   => DB_PREFIX.'news',
    'NOTES'                  => DB_PREFIX.'notes',
    'MESSAGES'               => DB_PREFIX.'messages',
    'MULTI'                  => DB_PREFIX.'multi',
    'PLANETS'                => DB_PREFIX.'planets',
    'RW'                     => DB_PREFIX.'raports',
    'RECORDS'                => DB_PREFIX.'records',
    'SESSION'                => DB_PREFIX.'session',
    'SHORTCUTS'              => DB_PREFIX.'shortcuts',
    'SYSTEM'                 => DB_PREFIX.'system',
    'TICKETS'                => DB_PREFIX.'ticket',
    'TICKETS_ANSWER'         => DB_PREFIX.'ticket_answer',
    'TICKETS_CATEGORY'       => DB_PREFIX.'ticket_category',
    'TOPKB'                  => DB_PREFIX.'topkb',
    'TOPKB_USERS'            => DB_PREFIX.'users_to_topkb',
    'USERS'                  => DB_PREFIX.'users',
    'USERS_ACS'              => DB_PREFIX.'users_to_acs',
    'USERS_VALID'            => DB_PREFIX.'users_valid',
    'USER_POINTS'            => DB_PREFIX.'user_points',
    'ALLIANCE_POINTS'        => DB_PREFIX.'alliance_points',
    'VARS'                   => DB_PREFIX.'vars',
    'VARS_DEFAULT'           => DB_PREFIX.'vars_default',
    'VARS_RAPIDFIRE'         => DB_PREFIX.'vars_rapidfire',
    'VARS_RAPIDFIRE_DEFAULT' => DB_PREFIX.'vars_rapidfire_default',
    'VARS_REQUIRE'           => DB_PREFIX.'vars_requirements',
    'VARS_REQUIRE_DEFAULT'   => DB_PREFIX.'vars_requirements_default',
    'REMEMBER_ME'            => DB_PREFIX.'remember_me',
    'COLONY_SETTINGS'        => DB_PREFIX.'colony_settings',
    'GOOGLE_AUTH'            => DB_PREFIX.'google_auth',
    'DISCORD_AUTH'           => DB_PREFIX.'discord_auth',
];
// MOD-TABLES
