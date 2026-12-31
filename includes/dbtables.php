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

defined('DB_VERSION_REQUIRED') || define('DB_VERSION_REQUIRED', 26);
defined('DB_NAME') || define('DB_NAME', $database['databasename']);
defined('DB_PREFIX') || define('DB_PREFIX', $database['tableprefix']);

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
    'NEWS_LANG'              => DB_PREFIX.'news_lang',
    'NEWS_CLOSED'            => DB_PREFIX.'news_closed',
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
    'ACCOUNTS'               => DB_PREFIX.'accounts',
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
    'BOTS'                   => DB_PREFIX.'bots',
    'BOT_SETTINGS'           => DB_PREFIX.'bot_settings',
    'STATS_VISITS'           => DB_PREFIX.'stats_visits',
    'STATS_SEEN'             => DB_PREFIX.'stats_seen',
    'STATS_SALT'             => DB_PREFIX.'stats_salt',
    'STATS_REFERRERS'        => DB_PREFIX.'stats_referrers',
    'STATS_ACTIVE'           => DB_PREFIX.'stats_active',
    'CHAT_MSG'               => DB_PREFIX.'chat_msg',
    'CHAT_MUTE'              => DB_PREFIX.'chat_mute',
    'CHAT_GROUP'             => DB_PREFIX.'chat_group',
    'CHAT_GROUP_MEMBER'      => DB_PREFIX.'chat_group_member',
    'CHAT_REPORT'            => DB_PREFIX.'chat_report',
    'CHAT_REACTION'          => DB_PREFIX.'chat_reaction',
    'CHAT_READ'              => DB_PREFIX.'chat_read',
    'CHAT_SETTINGS'          => DB_PREFIX.'chat_settings',
    'CHAT_BOT_QUEUE'         => DB_PREFIX.'chat_bot_queue',
    'OAUTH_PROVIDERS'        => DB_PREFIX.'oauth_providers',
    'LOGIN_TOKENS'           => DB_PREFIX.'login_tokens',
    'SECURITY_SETTINGS'      => DB_PREFIX.'security_settings',
    'BACKUP_SETTINGS'        => DB_PREFIX.'backup_settings',
];
// MOD-TABLES
