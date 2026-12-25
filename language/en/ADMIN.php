<?php

/**
*  ultimateXnova
*  based on ultimateXnova by Jan-Otto Kröpke 2009-2016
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

// Translated into English by QwataKayean . All rights reversed (C) 2012
// ultimateXnova - Copyright (C) 2010-2012 Slaver


// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "RapidFire Settings";
$LNG['rf_rapidfire_rules'] = "Rapidfire Rules";
$LNG['rf_add_new_rapidfire_rule'] = "Add new rapidfire rule";
$LNG['rf_turn_back_to_default'] = "Turn back to default settings";
$LNG['rf_against'] = "Against";
$LNG['rf_shoots'] = "Shoots";
$LNG['rf_action'] = "Action";
$LNG['rf_modify'] = "Modify";
$LNG['rf_add_new_rule'] = "Add new rule";
$LNG['rf_from'] = "From";
$LNG['rf_to'] = "To";
$LNG['rf_shoots'] = "Shoots";
$LNG['rf_save'] = "Save";
$LNG['rf_err_update_1'] = "inputs are empty or wrong element_id";
$LNG['rf_err_remove_1'] = "wrong input";
$LNG['rf_err_add_1'] = "missing data from form, check inputs";
$LNG['rf_err_add_2'] = "This rule already present, modify if you want to change";
$LNG['rf_suc_add'] = "added by success";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Buildings Settings";
$LNG['gsb_settings'] = "Settings";
$LNG['gsb_add_new_building'] = "Add New Building";
$LNG['gsb_default_settings'] = "Default Settings [buildings]";
$LNG['gsb_cost_grow_factor'] = "cost grow factor";
$LNG['gsb_base_cost_metal'] = "base cost metal";
$LNG['gsb_base_cost_crystal'] = "base cost crystal";
$LNG['gsb_base_cost_deu'] = "base cost deuterium";
$LNG['gsb_base_cost_energy'] = "base cost energy";
$LNG['gsb_base_cost_dm'] = "base cost DM";
$LNG['gsb_modify'] = "Modify";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Allow fleet loss on expedition";
$LNG['es_allow_fleet_delay'] = "Allow fleet delay on expedition";
$LNG['es_allow_fleet_speedup'] = "Allow fleet speed up on expedition";
$LNG['es_allow_wars'] = "Allow wars on expedition";
$LNG['es_allow_dm_finding'] = "Allow darkmatter to be found on expedition";
$LNG['es_allow_resources_finding'] = "Allow resources to be found on expedition";
$LNG['es_allow_ships_finding'] = "Allow ships to be found on expedition";
$LNG['es_consider_hold_time'] = "Consider hold time for expeditions";
$LNG['es_consider_same_coordinate'] = "Consider same coordinate for expeditions";
$LNG['es_min_dm_small_event'] = "min darkmatter (small event)";
$LNG['es_max_dm_small_event'] = "max darkmatter (small event)";
$LNG['es_min_dm_large_event'] = "min darkmatter (large event)";
$LNG['es_max_dm_large_event'] = "max darkmatter (large event)";
$LNG['es_min_dm_very_large_event'] = "min darkmatter (very large event)";
$LNG['es_max_dm_very_large_event'] = "max darkmatter (very large event)";
$LNG['es_factors'] = "Factors";
$LNG['es_factor_resources'] = "Factor of how much resources the player gets (1 = Standard, 2 = Twice, 0.5 = Half)";
$LNG['es_factor_ships'] = "Factor of how much ships the player gets (1 = Standard, 2 = Twice, 0.5 = Half)";
$LNG['es_probabilities'] = "Probabilities";
$LNG['es_chances_percent_resources'] = "Chances of finding resources (Percentage)";
$LNG['es_chances_percent_darkmatter'] = "Chances of finding dark matter (Percentage)";
$LNG['es_chances_percent_ships'] = "Chances of finding ships (Percentage)";
$LNG['es_chances_percent_pirates'] = "Chances of finding pirates (Percentage)";
$LNG['es_darkmatter_yield'] = "Dark matter yield";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl
$LNG['cm_collect_mines_under_attack'] = "Let user collect mines while under attack";
$LNG['cm_time'] = "Collect Mine Time (minutes)";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Move fleet directly on relocate";
$LNG['rl_price_dm'] = 'Relocation price (Dark Matter)';
$LNG['rl_next_time'] = "Relocate Next time (Hours)";
$LNG['rl_jump_gate_cd_after_relocate'] = "Jump Gate Cooldown after relocate (Hours)";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "metal (start)";
$LNG['cs_crystal_start'] = "crystal (start)";
$LNG['cs_deuterium_start'] = "deuterium (start)";
$LNG['cs_metal_mine_start'] = "Metal Mine Level";
$LNG['cs_crystal_mine_start'] = "Crystal Mine Level";
$LNG['cs_deuterium_synthesizer_start'] = "Deuterium Mine Level";
$LNG['cs_solar_plant_start'] = "Solar Plant Level";
$LNG['cs_fusion_plant_start'] = "Fusion Plant Level";
$LNG['cs_robot_factory_start'] = "Robot Factory Level";
$LNG['cs_nanite_factory_start'] = "Nanit Factory Level";
$LNG['cs_shipyard_start'] = "Shipyard Level";
$LNG['cs_metal_storage_start'] = "Metal Storage Level";
$LNG['cs_crystal_storage_start'] = "Crystal Storage Level";
$LNG['cs_deuterium_tank_start'] = "Deuterium Storage Level";
$LNG['cs_research_lab_start'] = "Laboratory Level";
$LNG['cs_terraformer_start'] = "Terraformer Level";
$LNG['cs_university_start'] = "University Level";
$LNG['cs_ally_deposit_start'] = "Ally Deposit Level";
$LNG['cs_missile_silo_start'] = "Missile Silo Level";
$LNG['cs_small_cargo_start'] = "Small Ship Cargo (amount)";
$LNG['cs_big_cargo_start'] = "Big Ship Cargo (amount)";
$LNG['cs_light_hunter_start'] = "Light Hunter (amount)";
$LNG['cs_heavy_hunter_start'] = "Heavy Hunter (amount)";
$LNG['cs_cruiser_start'] = "Cruiser (amount)";
$LNG['cs_battle_ship_start'] = "Battle Ship (amount)";
$LNG['cs_colony_ship_start'] = "Colony Ship (amount)";
$LNG['cs_recycler_start'] = "Recycler (amount)";
$LNG['cs_espionage_probe_start'] = "Espionage probe (amount)";
$LNG['cs_bomber_ship_start'] = "Bomber Ship (amount)";
$LNG['cs_solar_satellite_start'] = "Solar Satellite (amount)";
$LNG['cs_destroyer_start'] = "Destroyer (amount)";
$LNG['cs_death_star_start'] = "Death Star (amount)";
$LNG['cs_ev_transporter_start'] = "Ev transporter (amount)";
$LNG['cs_star_crasher_start'] = "Star Crasher (amount)";
$LNG['cs_dm_ship_start'] = "DM Ship (amount)";
$LNG['cs_orbital_station_start'] = "Orbital Station (amount)";
$LNG['cs_rocket_launcher_start'] = "Misil Launcher (amount)";
$LNG['cs_light_laser_start'] = "Small Laser (amount)";
$LNG['cs_heavy_laser_start'] = "Big Laser (amount)";
$LNG['cs_gauss_cannon_start'] = "Gauss Cannon (amount)";
$LNG['cs_ion_cannon_start'] = "Ion Cannon (amount)";
$LNG['cs_plasma_turret_start'] = "Buster Cannon (amount)";
$LNG['cs_small_protection_shield_start'] = "Small Protection Shield (amount)";
$LNG['cs_planet_protector_start'] = "Planet Protector (amount)";
$LNG['cs_big_protection_shield_start'] = "Big Protection Shield (amount)";
$LNG['cs_graviton_cannon_start'] = "Gravitation Cannon (amount)";
$LNG['cs_interceptor_misil_start'] = "Intercepting Missile (amount)";
$LNG['cs_interplanetary_misil_start'] = "Interplanetary Missile (amount)";

//---------------	ShowInfosPage.class.php - page.information.default.tpl ------------------------//
$LNG['ad_infos_server'] = "Server";
$LNG['ad_infos_server_infos'] = "Server Information";
$LNG['ad_infos_php_version'] = "PHP Version";
$LNG['ad_infos_jason_active'] = "JSON Active";
$LNG['ad_infos_bc_math_active'] = "BCMath Active";
$LNG['ad_infos_curl_active'] = "cURL Active";
$LNG['ad_infos_safe_mode'] = "Safe Mode";
$LNG['ad_infos_memory_limit'] = "Memory Limit";
$LNG['ad_infos_mysql_cli_version'] = "MySQL Client Version";
$LNG['ad_infos_mysql_server_version'] = "MySQL Server Version";
$LNG['ad_infos_error_log'] = "Error Log";
$LNG['ad_infos_timezone'] = "Timezone (PHP/CONF/USER)";
$LNG['ad_infos_db_suhosin'] = "Suhosin";
$LNG['ad_infos_db_version'] = "DB version";
$LNG['ad_infos_game'] = "Game";
$LNG['ad_infos_game_version'] = "Game Version";
$LNG['ad_infos_game_address'] = "Game Address";
$LNG['ad_infos_game_pfad'] = "Game PFAD";
$LNG['ad_infos_browser'] = "Browser";
$LNG['ad_infos_yes'] = "Yes";
$LNG['ad_infos_no'] = "No";
$LNG['ad_infos_active'] = "Active";
$LNG['ad_infos_inactive'] = "Inactive";
$LNG['ad_infos_title'] = 'Information';
$LNG['ad_infos_copy'] = 'Copy for bug report';
$LNG['ad_infos_copied'] = 'Copied';
$LNG['ad_infos_ext'] = 'Extensions';

//---------------	Geral	------------------------//
$LNG['adm_login'] = 'Login';
$LNG['adm_username'] = 'Username';
$LNG['adm_password'] = 'Password';
$LNG['adm_absenden'] = 'Enter';
$LNG['adm_password_info'] = 'Write your password in order to enter';
$LNG['adm_bad_password'] = 'Wrong Password!';
$LNG['404_page'] = 'You do not have permissions to access this page';
$LNG['adm_cp_title'] = 'Administration Panel';
$LNG['adm_cp_index'] = 'Start';
$LNG['mu_moderation_page'] = 'Permissions';
$LNG['mu_universe'] = 'Universe';
$LNG['adm_cp_logout'] = 'Back to Game';
$LNG['adm_center'] = 'Admin Center';
$LNG['adm_back_to_game'] = 'Back to game';
$LNG['adm_menu_search'] = 'Search menu …';
$LNG['adm_grp_overview'] = 'Overview';
$LNG['adm_grp_config'] = 'Bonuses & shop';
$LNG['adm_grp_universe'] = 'Maintenance';
$LNG['adm_grp_players'] = 'Players';
$LNG['adm_grp_moderation'] = 'Moderation';
$LNG['adm_grp_communication'] = 'Communication';
$LNG['adm_grp_tools'] = 'Tools';
$LNG['adm_grp_planets'] = 'Planets & fleets';
$LNG['adm_grp_server'] = 'Server';
$LNG['adm_grp_signin'] = 'Sign-in & registration';
$LNG['bot_control'] = 'Control bot';
$LNG['bot_inbox'] = 'Bot mail';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'No messages to bots.';
$LNG['bot_inbox_from'] = 'from';
$LNG['bot_inbox_reply_as'] = 'Reply as %s …';
$LNG['bot_inbox_send'] = 'Reply';
$LNG['bot_inbox_mark_read'] = 'Mark as read';
$LNG['bot_msg_replied'] = 'Reply sent.';
$LNG['bk_menu'] = 'Backups';
$LNG['bk_title'] = 'Backups';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Local backups';
$LNG['bk_tile_last'] = 'Last backup';
$LNG['bk_tile_next'] = 'Next backup';
$LNG['bk_tile_targets'] = 'External targets';
$LNG['bk_off'] = 'off';
$LNG['bk_last_result'] = 'Last run:';
$LNG['bk_error'] = 'error';
$LNG['bk_target_local'] = 'Local';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Schedule & local';
$LNG['bk_interval'] = 'Every … hours';
$LNG['bk_interval_hint'] = '0 = by hand only';
$LNG['bk_keep'] = 'Keep locally';
$LNG['bk_keep_hint'] = 'number of newest backups; older ones are deleted';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Copy backups here';
$LNG['bk_protocol'] = 'Protocol';
$LNG['bk_unencrypted'] = 'unencrypted';
$LNG['bk_port'] = 'Port';
$LNG['bk_host'] = 'Server';
$LNG['bk_user'] = 'User';
$LNG['bk_pass'] = 'Password';
$LNG['bk_stored'] = 'stored, leave empty to keep it';
$LNG['bk_path'] = 'Target folder';
$LNG['bk_hostkey'] = 'Host key (MD5, optional)';
$LNG['bk_hostkey_hint'] = 'protects SFTP against a fake server';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'empty = AWS by region';
$LNG['bk_s3_region'] = 'Region';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Folder in the bucket';
$LNG['bk_s3_key'] = 'Access key';
$LNG['bk_s3_secret'] = 'Secret key';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'Folder URL';
$LNG['bk_run_now'] = 'Create backup now';
$LNG['bk_files'] = 'Local backups';
$LNG['bk_none'] = 'No backups yet.';
$LNG['bk_col_file'] = 'File';
$LNG['bk_col_date'] = 'Created';
$LNG['bk_col_size'] = 'Size';
$LNG['bk_download'] = 'Download';
$LNG['bk_delete'] = 'Delete';
$LNG['bk_delete_confirm'] = 'Delete this backup for good?';
$LNG['bk_msg_saved'] = 'Saved.';
$LNG['bk_msg_done'] = 'Backup created and sent to all targets.';
$LNG['bk_msg_partial'] = 'Backup created, but at least one target failed (see below).';
$LNG['bk_msg_failed'] = 'Backup failed, see the error log.';
$LNG['bk_msg_deleted'] = 'Backup deleted.';
$LNG['sec_menu'] = 'Security & e-mail';
$LNG['sec_title'] = 'Security & e-mail';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'Minimum password length';
$LNG['sec_tile_twofa'] = 'Players with 2FA';
$LNG['sec_tile_locked'] = 'Locked right now';
$LNG['sec_tile_mail_on'] = 'Mail enabled';
$LNG['sec_tile_mail_off'] = 'Mail disabled';
$LNG['sec_rules'] = 'Passwords & sign-in';
$LNG['sec_min_len'] = 'Minimum length';
$LNG['sec_mixed'] = 'Require letters and digits';
$LNG['sec_common'] = 'Reject common passwords and the own name';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Lockout after failed attempts';
$LNG['sec_max_fail'] = 'Failed attempts before lockout';
$LNG['sec_max_fail_hint'] = 'per account; three times as many per IP. 0 = off.';
$LNG['sec_lock_minutes'] = 'Lockout (minutes)';
$LNG['sec_twofa'] = 'Two-factor by e-mail';
$LNG['sec_twofa_players'] = 'Players may turn on two-factor in their settings';
$LNG['sec_twofa_staff'] = 'Required for admins, operators and moderators';
$LNG['sec_twofa_needs_mail'] = 'Without mail no code can be sent, so the two-factor step is skipped.';
$LNG['sec_unlock_all'] = 'Lift all lockouts';
$LNG['sec_mail'] = 'SMTP mailbox';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'Mail enabled';
$LNG['sec_mail_use'] = 'Send with';
$LNG['sec_smtp_host'] = 'SMTP server';
$LNG['sec_smtp_port'] = 'Port';
$LNG['sec_smtp_ssl'] = 'Encryption';
$LNG['sec_smtp_ssl_none'] = 'none (not recommended)';
$LNG['sec_smtp_user'] = 'User name';
$LNG['sec_smtp_pass'] = 'Password';
$LNG['sec_smtp_pass_set'] = 'stored, leave empty to keep it';
$LNG['sec_smtp_from'] = 'Sender address';
$LNG['sec_test_mail'] = 'Test mail to me';
$LNG['sec_msg_saved'] = 'Saved.';
$LNG['sec_msg_mailsaved'] = 'Mailbox saved.';
$LNG['sec_msg_testok'] = 'Test mail sent, check your inbox.';
$LNG['sec_msg_testfail'] = 'Test mail failed. Check the credentials (error log).';
$LNG['sec_msg_unlocked'] = 'All lockouts lifted.';
$LNG['oauth_adm_menu'] = 'More providers';
$LNG['oauth_adm_title'] = 'More sign-in providers';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'incomplete';
$LNG['oauth_adm_off'] = 'off';
$LNG['oauth_adm_active'] = 'active';
$LNG['oauth_adm_enable'] = 'Offer sign-in with %s';
$LNG['oauth_adm_client_id'] = 'Client id';
$LNG['oauth_adm_secret'] = 'Client secret';
$LNG['oauth_adm_secret_set'] = 'stored, leave empty to keep it';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Chat';
$LNG['chat_adm_intro'] = 'Settings, filters, Discord bridge, reports and mutes for the game chat.';
$LNG['chat_adm_settings'] = 'Settings';
$LNG['chat_adm_enabled'] = 'Chat enabled (players can write)';
$LNG['chat_adm_rooms_multi'] = 'Rooms: global (all universes), universe, alliance and direct messages.';
$LNG['chat_adm_rooms_single'] = 'Rooms: universe, alliance and direct messages. A global chat appears from two universes on.';
$LNG['chat_adm_max_len'] = 'Maximum message length';
$LNG['chat_adm_rate'] = 'Spam protection';
$LNG['chat_adm_rate_hint'] = 'at most this many messages per time window';
$LNG['chat_adm_rate_count'] = 'messages';
$LNG['chat_adm_rate_window'] = 'seconds';
$LNG['chat_adm_swear'] = 'Swear words';
$LNG['chat_adm_swear_hint'] = 'separated by commas or lines; spellings like 4ss or a s s are caught too.';
$LNG['chat_adm_swear_default'] = '(default list)';
$LNG['chat_adm_whitelist'] = 'Allowed links';
$LNG['chat_adm_whitelist_hint'] = 'all other links become [link removed].';
$LNG['chat_adm_bot_idle'] = 'Bot talk after silence (minutes)';
$LNG['chat_adm_bot_idle_hint'] = '0 = off. When nobody wrote for this long, a few bots chat. They stop as soon as a player writes.';
$LNG['chat_adm_bot_now'] = 'Start bot talk now';
$LNG['chat_adm_discord'] = 'Discord';
$LNG['chat_adm_discord_help'] = 'Create a bot at discord.com/developers, enable "Message Content Intent" and invite it with View Channels, Send Messages, Read Message History, Add Reactions and Manage Messages. Channel ids: right click, Copy ID (developer mode).';
$LNG['chat_adm_token'] = 'Bot token';
$LNG['chat_adm_token_set'] = 'stored, leave empty to keep it';
$LNG['chat_adm_token_none'] = 'none yet';
$LNG['chat_adm_token_remove'] = 'Remove token (disconnect Discord)';
$LNG['chat_adm_ch_global'] = 'Channel for the global chat';
$LNG['chat_adm_ch_uni'] = 'Channel for %s';
$LNG['chat_adm_ch_admin'] = 'Admin channel for reports';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ deletes the message in the game, ✅ dismisses the report.';
$LNG['chat_adm_sync'] = 'Sync now';
$LNG['chat_adm_last_sync'] = 'Last sync:';
$LNG['chat_adm_reports'] = 'Open reports';
$LNG['chat_adm_reports_none'] = 'No open reports.';
$LNG['chat_adm_mutes'] = 'Muted';
$LNG['chat_adm_mutes_none'] = 'Nobody is muted.';
$LNG['chat_adm_col_time'] = 'Time';
$LNG['chat_adm_col_room'] = 'Room';
$LNG['chat_adm_col_author'] = 'Author';
$LNG['chat_adm_col_text'] = 'Message';
$LNG['chat_adm_col_reporter'] = 'Reported by';
$LNG['chat_adm_col_player'] = 'Player';
$LNG['chat_adm_col_until'] = 'Until';
$LNG['chat_adm_col_by'] = 'By';
$LNG['chat_adm_reason'] = 'Reason';
$LNG['chat_adm_delete'] = 'Delete message';
$LNG['chat_adm_dismiss'] = 'Dismiss report';
$LNG['chat_adm_unmute'] = 'Lift';
$LNG['chat_adm_already_deleted'] = 'already deleted';
$LNG['chat_adm_stat_total'] = 'Messages';
$LNG['chat_adm_stat_today'] = 'Last 24 h';
$LNG['chat_adm_stat_discord'] = 'From Discord';
$LNG['chat_adm_stat_reports'] = 'Reports';
$LNG['chat_adm_stat_mutes'] = 'Muted';
$LNG['chat_adm_msg_saved'] = 'Saved.';
$LNG['chat_adm_msg_discord'] = 'Discord settings saved.';
$LNG['chat_adm_msg_badtoken'] = 'That does not look like a Discord bot token.';
$LNG['chat_adm_msg_notoken'] = 'Save a bot token first.';
$LNG['chat_adm_msg_synced'] = 'Synced with Discord.';
$LNG['chat_adm_msg_syncfail'] = 'Sync failed, see the error log.';
$LNG['chat_adm_msg_deleted'] = 'Message deleted.';
$LNG['chat_adm_msg_dismissed'] = 'Report dismissed.';
$LNG['chat_adm_msg_unmuted'] = 'Mute lifted.';
$LNG['chat_adm_msg_bottalk'] = 'The bots start talking.';
$LNG['chat_adm_msg_nobots'] = 'Not enough active bots for a conversation.';
$LNG['bot_title'] = 'Bots';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Behaviour';
$LNG['bot_active'] = 'Bots active (play via cronjob)';
$LNG['bot_factor'] = 'Factor (%)';
$LNG['bot_factor_hint'] = '100 = as far as the average nearby player';
$LNG['bot_spread'] = 'Spread (± %)';
$LNG['bot_spread_hint'] = 'How far single bots may differ from the factor';
$LNG['bot_range'] = 'Bots will sit between %s %% and %s %% of the players around them.';
$LNG['bot_radius'] = 'Neighbourhood (systems)';
$LNG['bot_radius_hint'] = 'Players within ± this many systems of the same galaxy count as neighbours';
$LNG['bot_pace'] = 'Pace';
$LNG['bot_pace_hint'] = 'Upgrades per online session until the target is reached';
$LNG['bot_alliances'] = 'Bots may found and join alliances';
$LNG['bot_alliance_size'] = 'Maximum members per bot alliance';
$LNG['bot_create'] = 'Create bots';
$LNG['bot_count'] = 'Number';
$LNG['bot_galaxy'] = 'Galaxy';
$LNG['bot_galaxy_hint'] = '0 = near random players';
$LNG['bot_catch_up'] = 'Bring them to the level of their neighbourhood right away';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Create bots';
$LNG['bot_run_now'] = 'Play one round now';
$LNG['bot_delete_all'] = 'Delete all bots';
$LNG['bot_delete_confirm'] = 'Really delete all bots of this universe with their planets and alliances?';
$LNG['bot_list'] = 'Bots in this universe';
$LNG['bot_none'] = 'No bots yet.';
$LNG['bot_col_rank'] = 'Rank';
$LNG['bot_col_name'] = 'Name';
$LNG['bot_col_coords'] = 'Home';
$LNG['bot_col_ally'] = 'Alliance';
$LNG['bot_col_points'] = 'Points';
$LNG['bot_col_factor'] = 'Level';
$LNG['bot_col_persona'] = 'Style';
$LNG['bot_col_ref'] = 'Compared to';
$LNG['bot_col_online'] = 'Last online';
$LNG['bot_persona_balanced'] = 'Balanced';
$LNG['bot_persona_miner'] = 'Miner';
$LNG['bot_persona_fleeter'] = 'Fleeter';
$LNG['bot_persona_turtle'] = 'Turtle';
$LNG['bot_persona_researcher'] = 'Researcher';
$LNG['bot_scope_near'] = 'nearby players';
$LNG['bot_scope_galaxy'] = 'players in the galaxy';
$LNG['bot_scope_universe'] = 'players in the universe';
$LNG['bot_msg_saved'] = 'Settings saved.';
$LNG['bot_msg_ran'] = 'The bots played one round.';
$LNG['bot_msg_deleted'] = 'All bots were deleted.';
$LNG['bot_msg_created'] = '%s bots created.';
$LNG['adm_dash_status'] = 'System status';
$LNG['adm_dash_quick'] = 'Quick access';
$LNG['adm_dash_project'] = 'Project & support';
$LNG['adm_dash_credits'] = 'Contributors';
$LNG['adm_dash_players'] = 'Players';
$LNG['adm_dash_online'] = 'Online';
$LNG['adm_dash_tickets'] = 'Open tickets';
$LNG['adm_dash_universe'] = 'Universe';
$LNG['settings_successful'] = "Settings changed successfully !";
$LNG['adm_login_recaptcha_false'] = "Recaptcha Wrong!";

//	Miscelâneo
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'You can only enter numbers!';
$LNG['select_option'] = 'Choose the option ...';

// 	Rank
$LNG['rank_0'] = 'Player';
$LNG['rank_1'] = 'Moderator';
$LNG['rank_2'] = 'Operator';
$LNG['rank_3'] = 'Admin';

// 	Tempo
$LNG['time_days'] = 'Days';
$LNG['time_hours'] = 'Hour';
$LNG['time_minutes'] = 'Minutes';
$LNG['time_seconds'] = 'Seconds';
//###########################################################//

$LNG['info_information'] = 'Send or report bugs in the forum for <a href="%s" target="tracker">ultimateXnova</a><br>Otherwise there will be support!';

//---------------	Sim ou não	------------------------//
$LNG['one_is_yes_1'] = 'Yes';
$LNG['one_is_yes_0'] = 'no';

$LNG['one_is_no_1'] = 'Yes';
$LNG['one_is_no_0'] = 'no';
//###########################################################//

//---------------	Botões	------------------------//
$LNG['button_submit'] = 'Send';
$LNG['button_add'] = 'Profile';
$LNG['button_delete'] = 'Delete';
$LNG['button_filter'] = 'Filter';
$LNG['button_deselect'] = 'Delete selected';
$LNG['button_reset'] = 'Reset';
$LNG['button_des_se'] = 'Select all or deselect';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'Player ID';
$LNG['input_id_planet'] = 'Planet ID';
$LNG['input_id_moon'] = 'Moon ID';
$LNG['input_id_p_m'] = 'ID of the planet or Moon';
$LNG['input_id_ally'] = 'ID of the Alliance';
//###########################################################//

//---------------	Recursos	------------------------//
$LNG['resources_title'] = 'Resources';
$LNG['count_res'] = 'Number of resources';
//###########################################################//

//---------------	Modulos   ------------------------//
$LNG['buildings_title'] = 'Buildings';
$LNG['ships_title'] = 'Ships';
$LNG['defenses_title'] = 'Defences';
$LNG['researchs_title'] = 'Research';
$LNG['officers_title'] = 'Officers';
//###########################################################//

//---------------	Editor	------------------------//
// Menu
$LNG['ad_forgiven_id'] = 'You must enter an ID!';
$LNG['ad_back_to_menu'] = 'Return to home menu';
$LNG['ad_editor_title'] = 'Account Editor';
$LNG['ad_editor_buildings'] = 'Buildings';
$LNG['ad_editor_ships'] = 'Ships';
$LNG['ad_editor_defenses'] = 'Defences';
$LNG['ad_editor_researchs'] = 'Search';
$LNG['ad_editor_officers'] = 'Officers';
$LNG['ad_editor_personal'] = 'Personal Data';
$LNG['ad_editor_planets'] = 'Planet & Moon';
$LNG['ad_editor_resources'] = 'Resources';
$LNG['ad_editor_alliances'] = 'Alliance';
$LNG['ad_editor_authlevels'] = 'Permissions';

$LNG['ad_add_not_exist'] = 'ID does not exist!';

//	Pesquisas
$LNG['ad_add_tech_success'] = 'The Research has been inserted successfully!';
$LNG['ad_delete_tech_success'] = 'The Research has been removed successfully!';
$LNG['ad_research_title'] = 'Research';
$LNG['ad_research'] = 'Research';

//	Officiais
$LNG['ad_offi_title'] = 'Offcers';
$LNG['ad_offi'] = 'Officers';
$LNG['ad_add_offi_success'] = 'The Officers were entered successfully!';
$LNG['ad_delete_offi_success'] = 'The Officers were removed successfully!';

//	Recursos
$LNG['ad_add_res_sucess'] = 'Resources have been inserted successfully!';
$LNG['ad_delete_res_sucess'] = 'The Researches were removed successfully!';
$LNG['ad_main_title'] = 'Resources and Technologies';

//	Naves
$LNG['ad_ships_title'] = 'Ships';
$LNG['ad_ships'] = 'Ships';
$LNG['ad_add_ships_sucess'] = 'The ships have been uploaded successfully!';
$LNG['ad_delete_ships_sucess'] = 'The ships were removed successfully!';

//	Defesas
$LNG['ad_defenses_title'] = 'Defences';
$LNG['ad_defenses'] = 'Defences';
$LNG['ad_add_defenses_success'] = 'The defenses were uploaded successfully!';
$LNG['ad_delete_defenses_success'] = 'The defenses were removed successfully!';

//	Edificios
$LNG['ad_buildings_title'] = 'Buildings';
$LNG['ad_buildings'] = 'Buildings';
$LNG['ad_planet_id'] = 'ID of the planet or Moon';
$LNG['ad_levels'] = 'Level';
$LNG['ad_count'] = 'Number';
$LNG['ad_add_build_success'] = 'The buildings were entered successfully!';
$LNG['ad_delete_build_success'] = 'The buildings were removed successfully!';

// Dados Pessoais
$LNG['ad_personal_title'] = 'Edit Personal Data';
$LNG['ad_personal_name'] = 'Username';
$LNG['ad_personal_email'] = 'Email';
$LNG['ad_personal_email2'] = 'Email (re-enter)';
$LNG['ad_personal_pass'] = 'Password';
$LNG['ad_personal_succes'] = 'Settings stored';
$LNG['ad_personal_vacat'] = 'VMode';

//	Aliança
$LNG['ad_ally_title'] = 'Alliance';
$LNG['ad_ally_change_id'] = 'Modify ID';
$LNG['ad_ally_name'] = 'Name of the Alliance';
$LNG['ad_ally_tag'] = 'TAG of the Alliance';
$LNG['ad_ally_text1'] = 'Description of the Alliance';
$LNG['ad_ally_text2'] = 'Inner text';
$LNG['ad_ally_text3'] = 'Type of application';
$LNG['ad_ally_delete'] = 'Delete Alliance';
$LNG['ad_ally_delete_u'] = 'Delete Member';
$LNG['ad_ally_user_id'] = '(Insert User ID)';
$LNG['ad_ally_succes'] = 'Success';
$LNG['ad_ally_not_exist3'] = 'The user does not exist in the alliance';
$LNG['ad_ally_not_exist'] = 'The Alliance doesnt exist!';
$LNG['ad_ally_not_exist2'] = 'The Member doesnt exist!';

//	Luas e Planetas
$LNG['ad_pla_title'] = 'Moons and Planets';
$LNG['ad_pla_edit_name'] = 'Name';
$LNG['ad_pla_change_id'] = 'Change Planet ID';
$LNG['ad_pla_edit_diameter'] = 'Edit diameter';
$LNG['ad_pla_edit_fields'] = 'Edit fields';
$LNG['ad_pla_delete_b'] = 'Remove all buildings';
$LNG['ad_pla_delete_s'] = 'Remove all ships';
$LNG['ad_pla_delete_d'] = 'Remove all defenses';
$LNG['ad_pla_delete_hd'] = 'Remove Hangar waiting list';
$LNG['ad_pla_delete_cb'] = 'Remove list of construction';
$LNG['ad_pla_delete_planet'] = 'Delete planet';
$LNG['ad_pla_title_a'] = 'If the planet has a moon, will be allowed to change ID';  // ???
$LNG['ad_pla_title_l'] = 'If the Moon is, your coordinates will also be changed';
$LNG['ad_pla_change_p'] = 'Coordinates of Planets';
$LNG['ad_pla_change_pp'] = 'Accent to make change of coordinates';  // ???
$LNG['ad_pla_succes'] = 'Changes made successfully';
$LNG['ad_pla_error_planets'] = 'The moons cannot change of coordinates';
$LNG['ad_pla_error_user'] = 'The player does not exist!';
$LNG['ad_pla_error_planets2'] = 'The planet does not exist';
$LNG['ad_pla_error_planets3'] = 'The coordinates are in use!';
$LNG['ad_pla_error_planets4'] = 'Cannot modify the planet if ja has Moon!';
$LNG['ad_pla_error_planets5'] = 'There is a planet in the same coordinates';
$LNG['ad_pla_delete_planet_s'] = 'Planet successfully removed';

//###########################################################//

//---------------	Painel de Suspensão	------------------------//
$LNG['bo_the_player'] = 'Player';
$LNG['bo_the_player2'] = 'Player';
$LNG['bo_banned'] = 'Banned successfully';
$LNG['bo_unbanned'] = 'Successfully Unbanned';  //[Sperre aufgehoben?]
$LNG['bo_username'] = 'Username';
$LNG['bo_vacaations'] = 'vacation mode';
$LNG['bo_reason'] = 'BAN Reason';
$LNG['bo_time'] = 'Duration of reproof';
$LNG['bo_vacation_mode'] = 'Vacation mode';
$LNG['bo_ban_player'] = 'Unban/ban';
$LNG['bo_unban_player'] = 'list of suspension';
$LNG['bo_user_doesnt_exist'] = 'This player does not exist!';
$LNG['bo_user_select'] = 'Select ...';
$LNG['bo_select_title'] = 'Show names get ados in';
$LNG['bo_suspended_panel'] = 'Suspension';
$LNG['bo_bbb_go_back'] = '[Back]';
$LNG['bo_bbb_go_act'] = '[Reload]';
$LNG['bo_permanent'] = 'Ban permanent';
$LNG['bo_bbb_title_1'] = 'Suspension System';
$LNG['bo_bbb_title_2'] = 'When it should be unlocked';
$LNG['bo_bbb_title_3'] = 'Suspension system • <font color="red">This player is locked</font>';
$LNG['bo_bbb_title_4'] = 'In order to reduce the time duration, it is necessary to add a "-" before the number desired introduced, that is in the number of minutes that you want to reduce, such as: -5';
$LNG['bo_bbb_title_5'] = 'Locked';
$LNG['bo_bbb_title_6'] = 'Date modified';
$LNG['bo_characters_1'] = 'Available Chars';
$LNG['bo_characters_suus'] = 'Closed';
$LNG['bo_order_username'] = '[Sort by name]';
$LNG['bo_order_id'] = '[Sort by ID]';
$LNG['bo_order_banned'] = '[Sort by suspended]';
$LNG['bo_total_users'] = 'Total players:';
$LNG['bo_total_banneds'] = 'Suspended Players:';
$LNG['bo_ban'] = 'Block';
$LNG['bo_unban'] = 'Unlock';
//###########################################################//

//---------------	Encriptador de MD5	------------------------//
$LNG['et_md5_encripter'] = 'MD5 Encryptor';
$LNG['et_pass'] = 'Password entry you want';
$LNG['et_result'] = 'Result of Encription';
$LNG['et_encript'] = 'Generate code';
//###########################################################//

//---------------	Configuração de Estatisticas	------------------------//
$LNG['cs_title'] = 'Statistics';
$LNG['cs_point_per_resources_used'] = 'Value of statistical point 1';
$LNG['cs_resources'] = 'resources';
$LNG['cs_users_per_block'] = 'Users per block (min. 10)';
$LNG['cs_time_between_updates'] = 'Time between updates';
$LNG['cs_minutes'] = 'ago';
$LNG['cs_points_to_zero'] = 'Points to "0" (will not appear in points statistics)';
$LNG['cs_access_lvl'] = 'Access level';
$LNG['cs_save_changes'] = 'Save';
$LNG['cs_timeact_1'] = 'The last update was on:';
$LNG['cs_yes'] = 'Yes';
$LNG['cs_no'] = 'No';
$LNG['cs_no_view'] = 'Do not display admins';

//###########################################################//

//---------------	Lista de Erros	------------------------//
$LNG['er_errors'] = 'Error';
$LNG['er_error_list'] = 'Error list';
$LNG['er_dlte_all'] = 'Delete all';
$LNG['er_type'] = 'Type';
$LNG['er_data'] = 'Date';
//###########################################################//

//---------------	Lista de Mensagens	------------------------//
$LNG['ml_message_list'] = 'Message list';
$LNG['ml_type_submit'] = 'Submit';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Sender';
$LNG['ml_receiver'] = 'Receiver';
$LNG['ml_date'] = 'Date';
$LNG['ml_type'] = 'Message type';
$LNG['ml_subject'] = 'Subject';
$LNG['ml_date_range'] = 'Period';
$LNG['ml_deleted'] = 'Message deleted';

$LNG['ml_page'] = 'Page';
//###########################################################//

//---------------	Mensagem Global	------------------------//
$LNG['ma_message_sended'] = 'Your message has been sent!';
$LNG['ma_subject_needed'] = 'You must add the subject!';
$LNG['ma_send_global_message'] = 'Send global message';
$LNG['ma_subject'] = 'Subject';
$LNG['ma_characters'] = 'Characters';
$LNG['ma_none'] = 'Global News';
$LNG['ma_message'] = 'Message';
$LNG['ma_mode'] = 'As transport';
$LNG['ma_all'] = 'All';
$LNG['ma_modes'] = ['Game', 'Mail', 'Game & Mail'];
//###########################################################//

//---------------	Pagina Inicial	------------------------//
$LNG['ow_title'] = 'Welcome to ultimateXnova!';
$LNG['ow_donate'] = 'Donate';
$LNG['ow_welcome_text'] = 'Welcome to popular ultimateXnova! (:';
$LNG['ow_overview'] = 'Control';
$LNG['ow_support'] = 'Support';
$LNG['ow_credits'] = 'Credits';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Project Leader';
$LNG['ow_translator'] = 'Translators';
$LNG['ow_special_thanks'] = 'Special Thanks';
$LNG['ow_file_detected'] = 'The file %s was encountered. for reasons of security, delete or rename';
$LNG['ow_config_file_writable'] = 'The file config.php can be written, edited or deleted! It is recommended by 440 mode (read only).';
$LNG['ow_database_errors'] = 'You have errors in your database. <a href="ErrorPage.php">Show Errors</a>';
$LNG['ow_smtp_errors'] = 'verifies the configuration of SMTP! -At the moment no mail can be sent!';
$LNG['ow_dir_not_writable'] = '/%s dir cant be written!';
$LNG['ow_none'] = 'No warnings';
$LNG['ow_news'] = 'Latest news';
$LNG['ow_updates'] = 'Recent updates';
$LNG['ow_developers'] = 'Developers';

//###########################################################//

//---------------  Configurações do Universo e do Servidor	------------------------//
$LNG['se_server_parameters'] = 'Settings of the universe';
$LNG['se_game_name'] = 'Set name';
$LNG['se_uni_name'] = 'Name of the Universe';
$LNG['se_lang'] = 'Language';
$LNG['se_general_speed'] = 'Game speed';
$LNG['se_energy_speed'] = 'Energy Factor';
$LNG['se_normal_speed'] = 'Normal speed: 1';
$LNG['se_normal_speed_resoruces'] = 'Normal speed: 1';
$LNG['se_normal_speed_fleet'] = 'Normal speed: 1';
$LNG['se_normal_speed_halt'] = 'Normal speed: 1';
$LNG['se_fleet_speed'] = 'Fleet Speed';
$LNG['se_resources_producion_speed'] = 'Speed of production of resources';
$LNG['se_storage_producion_speed'] = 'Resource storage multiplicator';
$LNG['se_expedition_speed'] = 'Expedition speed';
$LNG['se_forum_link'] = 'Forum Link';
$LNG['se_server_op_close'] = 'Is the game closed ?';
$LNG['se_server_status_message'] = 'Closed server message';
$LNG['se_server_planet_parameters'] = 'Settings of the planets';
$LNG['se_initial_fields'] = 'Initial Fields:';
$LNG['se_fields'] = 'Field';
$LNG['se_per_hour'] = 'per hour';
$LNG['se_metal_production'] = 'Production of Metal Basic';
$LNG['se_crystal_production'] = 'Production of Crystal Basic';
$LNG['se_deuterium_production'] = 'Production of Deuterium Basic';
$LNG['se_several_parameters'] = 'Other Parameters';
$LNG['se_title_admins_protection'] = 'When this function is enabled, administrators or moderators can not be attacked';
$LNG['se_admin_protection'] = 'Admin Game Protection';
$LNG['se_debug_mode'] = 'Debug mode';
$LNG['se_save_parameters'] = 'Save';
$LNG['se_configuration_title'] = 'Configuration of server';
$LNG['se_server_naame'] = 'Set name';
$LNG['se_cookie_name'] = 'Cookie Name';
$LNG['se_cookie_advert'] = 'When you change the name of the Cookie should go back to login.<br>It is recommended to change the name if you have several universes.';
$LNG['se_debug_message'] = 'Debug mode displays a record of consultations at the moment';
$LNG['se_def_cdr'] = 'Defense for the Debris';
$LNG['se_ships_cdr'] = 'Fleet for the Debris';
$LNG['se_def_cdr_message'] = 'Sets the percentage of the generated debris defenses after an attack';
$LNG['se_ships_cdr_message'] = 'Sets the percentage of the generated debris fleets after an attack';
$LNG['se_noob_protect'] = 'Protection of newbies';
$LNG['se_noob_protect2'] = 'Protection n. points';
$LNG['se_noob_protect3'] = 'Newbie Point Multiply';
$LNG['se_noob_protect_e2'] = 'Limit of points to leave them to be newbie';
$LNG['se_noob_protect_e3'] = 'You can only attack users where their points is between your points * (amount), for example *18 , it means, if you have 1000 points, you can attack users with less than 18000 points, or, if you have 50000 points, you can be attacked from users where you enter in their range points, like if a enemy or a neutral user have 20000 points, * 18 will be 360000, so you are in their range and you can be attacked by him';
$LNG['se_recaptcha_whats'] = 'What is RECAPTCHA?';
$LNG['se_recaptcha_head'] = 'RECAPTCHA';
$LNG['se_recaptcha_desc'] = 'RECAPTCHA CAPTCHA is a free service that will help block spam and bots.';
$LNG['se_recaptcha_public'] = 'Public Key:';
$LNG['se_recaptcha_private'] = 'Private Key:';
$LNG['se_recaptcha_active'] = 'Enabling RECAPTCHA';
$LNG['se_reg_closed'] = 'Closed Registration';
$LNG['se_min_build_time'] = 'Min. Construction';
$LNG['se_trader_head'] = 'The settings of Merchant Fleet';
$LNG['se_trader_ships'] = 'Authorized ships:';
$LNG['se_trader_charge'] = 'Merchant Rate:';
$LNG['se_player_settings'] = 'Player Settings';
$LNG['se_days'] = 'Days';
$LNG['se_del_oldstuff'] = 'Delete message after';
$LNG['se_del_oldstuff_info'] = 'Deletes messages and battle reports after X days.';
$LNG['se_del_user_manually'] = 'Removal of use rivers after';
$LNG['se_del_user_manually_info'] = 'Deletes accounts marked for deletion after X days.';
$LNG['se_del_user_automatic'] = 'Delete the inactive';
$LNG['se_del_user_automatic_info'] = 'Deletes accounts after X days without signing in. (0 = off)';
$LNG['se_del_user_sendmail'] = 'Send reminder';
$LNG['se_del_user_sendmail_info'] = 'Sends a reminder by email after X days without signing in.';
$LNG['se_sendmail_inactive'] = 'Enable email alerts';
$LNG['se_ref'] = 'Referral Link';
$LNG['se_server_colonisation_config'] = 'Colonization Configuration';
$LNG['se_planets_min'] = 'Max planets without research';
$LNG['se_planets_min_info'] = 'How many planets everyone can settle from the start.';
$LNG['se_planets_tech'] = 'Amount max of Colonies with Astrophysics';
$LNG['se_planets_tech_info'] = 'The most planets that Astrophysics can add.';
$LNG['se_planets_officers'] = 'Maximum number of additional planet by officers';
$LNG['se_planets_officers_info'] = 'Highest planet bonus from officers. (0 = no limit)';
$LNG['se_planets_per_tech'] = 'Additional planets per level of Astrophysics';
$LNG['se_planets_per_tech_info'] = 'How many planets each level unlocks.';
$LNG['se_ref_active'] = 'Activate Referallink';
$LNG['se_ref_active_info'] = 'Players can invite friends with their link and get a bonus for it.';
$LNG['se_ref_bonus'] = 'Referral Link bonus';
$LNG['se_ref_bonus_info'] = 'How much dark matter each invited player brings.';
$LNG['se_ref_minpoints'] = 'Points of the friend for the bonus';
$LNG['se_ref_minpoints_info'] = 'How many points the invited player needs before the bonus is paid.';
$LNG['se_ref_max_referals'] = 'Maximum reference';
$LNG['se_ref_max_referals_info'] = 'The maximum number of recruiting players for the user.';
$LNG['se_silo_factor'] = 'Missile Silo';
$LNG['se_silo_factor_info'] = 'Factor for the size of the silo.';
$LNG['se_min_build_time_info'] = 'Shortest build time for buildings, research, ships and defense in seconds. (0 = off)';
$LNG['se_news_head'] = 'Settings of news';
$LNG['se_news_active'] = 'Activate News';
$LNG['se_news_limit'] = 'It is allowed HTML codes like "color" , "p align=left or right" , "b" "i" "u" "del"';
$LNG['se_news_info'] = 'If disabled, the news no longer be visible in the overview.';
$LNG['se_news'] = 'News';
$LNG['se_verfiy_mail'] = 'The system of checking email';
$LNG['se_verfiy_mail_info'] = 'New players have to confirm their account by email. Sending mail must be set up for this.';
$LNG['se_smtp'] = 'Settings of SMTP';
$LNG['se_smtp_info'] = 'Enter the SMTP server to allow communication between the ultimateXnova server and their players by SMTP mail server.';
$LNG['se_mail_active'] = 'Enables it to Email?';
$LNG['se_mail_use'] = 'Version of email:';
$LNG['se_mail_sel_0'] = 'Function PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Path to Sendmail/Qmail';
$LNG['se_smtp_host'] = 'Sending Email:';
$LNG['se_smtp_host'] = 'SMTP Host:';
$LNG['se_smtp_host_info'] = 'Address of your SMTP server.';
$LNG['se_smtp_ssl'] = 'SMTP SSL/TLS :';
$LNG['se_smtp_ssl_1'] = 'Automatic';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Encryption of the connection to the mail server.';
$LNG['se_smtp_port'] = 'SMTP Port:';
$LNG['se_smtp_port_info'] = 'Port of your SMTP server.<br>Default: 25';
$LNG['se_smtp_user'] = 'SMTP Username:';
$LNG['se_smtp_pass'] = 'SMTP Password:';
$LNG['se_smtp_sendmail'] = 'SMTP Sender:';
$LNG['se_smtp_sendmail_info'] = 'Sender address. It may differ from the sign-in address.';
$LNG['se_ftp'] = 'Configuration of FTP';
$LNG['se_ftp_info'] = 'System updates system via FTP! This system files actuliza what consuante fifty again, but attention if you have mod s these will be removed.';
$LNG['se_ftp_host'] = 'FTP server (Example: ftp://o game or game http://o):';
$LNG['se_ftp_user'] = 'FTP user: (user of the Host)';
$LNG['se_ftp_pass'] = 'FTP Password: (Password)-Host';
$LNG['se_ftp_dir'] = 'FTP Game path: (where is saved the game)';
$LNG['se_ftp_dir_info'] = 'Here inseres the path to your game folder should start with a slash and ending up with a bar!<br>Example:/httpdocs/';
$LNG['se_google'] = 'Google Analytics settings';
$LNG['se_google_info'] = 'Google Analytics is the solution for web sites that allows you to acquire valuable knowledge about the traffic of your site and the impact of their marketing strategies. Thanks to the powerful, flexible and user-friendly features you can now access your prog data in new ways to analyze and show. With Google you can design your Analitico targeted advertising, marketing campaigns and website development with high conversion rates.';
$LNG['se_google_active'] = 'Enable/disable?';
$LNG['se_google_key'] = 'Google Analytics Key';
$LNG['se_google_key_info'] = 'ID of your website. It starts with UA, for example UA-00000000-0.';
$LNG['se_messages'] = 'Messages';
$LNG['se_message_delete_behavior'] = 'Message delete behavior';
$LNG['se_message_delete_behavior_0'] = 'Delete messages directly';
$LNG['se_message_delete_behavior_1'] = 'Delete messages after some time';
$LNG['se_message_delete_days'] = 'Purge delete messages after x days.';
$LNG['se_ttf_file'] = 'Pfad TTF file';
$LNG['se_ttf_file_info'] = 'The TTF is needed to display the banner Chinese or Lycus';
$LNG['se_deuterium_cost_galaxy'] = 'Cost of Deuterium';
$LNG['se_deuterium_cost_galaxy_info'] = 'Deuterium per click in the galaxy.';
$LNG['se_max_galaxy'] = 'Max. Galaxy';
$LNG['se_max_galaxy_info'] = 'Highest number of galaxies in the universe.';
$LNG['se_max_system'] = 'Max. Solar Systems';
$LNG['se_max_system_info'] = 'Highest number of systems in a galaxy.';
$LNG['se_max_planets'] = 'Max. Planets';
$LNG['se_max_planets_info'] = 'Highest number of planets in a system.';
$LNG['se_min_player_planets'] = 'Maximum planets';
$LNG['se_max_player_planets_info'] = 'Maximum planets Without Exploration';
$LNG['se_max_player_planets'] = 'Maximum Planets with Exploration';
$LNG['se_min_player_planets_info'] = 'Maximum number of colonies with the research';
$LNG['se_planet_factor'] = 'Size of the planet';
$LNG['se_planet_factor_info'] = 'Factor for the planet size.';
$LNG['se_max_elements_build'] = 'Max. Construction Buildings';
$LNG['se_max_elements_build_info'] = 'Highest number of orders in the construction queue.';
$LNG['se_max_elements_tech'] = 'Max. Construction - Research';
$LNG['se_max_elements_tech_info'] = 'Highest number of orders in the research queue.';
$LNG['se_max_elements_ships'] = 'Max. Construction - Hangar';
$LNG['se_max_elements_ships_info'] = 'Highest number of orders in the shipyard.';
$LNG['se_max_fleet_per_build'] = 'Max. Fleets Orders';
$LNG['se_max_fleet_per_build_info'] = 'Highest number of units per order in the shipyard.';
$LNG['se_max_overflow'] = 'Overflow when storage is full';
$LNG['se_max_overflow_info'] = 'Factor for how far the mines keep producing when storage is full.';
$LNG['se_moon_factor'] = 'Chance of Moon';
$LNG['se_moon_factor_info'] = 'A higher factor raises the chance of a new moon.';
$LNG['se_moon_chance'] = 'Max. Chance of Moon';
$LNG['se_moon_chance_info'] = 'Highest chance of a moon.';
$LNG['se_darkmatter_cost_trader'] = 'Cost of Merchant';
$LNG['se_darkmatter_cost_trader_info'] = 'Fee of the merchant in dark matter.';
$LNG['se_simulator_cost'] = 'Battle simulation';
$LNG['se_simulator_cost_info'] = 'Dark matter for each simulation. 0 = free.';
$LNG['se_factor_university'] = 'Factor of University';
$LNG['se_factor_university_info'] = 'By how many percent each university level shortens research.';
$LNG['se_max_fleets_per_acs'] = 'Max. Fleet/ACS (attack on cooperation)';
$LNG['se_max_fleets_per_acs_info'] = 'Highest number of fleets in a joint attack (ACS).';
$LNG['se_vmode_min_time'] = 'Vacation Mode';
$LNG['se_vmode_min_time_info'] = 'The shortest time in vacation mode (in seconds).';
$LNG['se_gate_wait_time'] = 'Portal';
$LNG['se_gate_wait_time_info'] = 'Waiting time between two jumps (in seconds).';
$LNG['se_metal_start'] = 'Start - Metal';
$LNG['se_metal_start_info'] = 'Metal initial resources for new player.';
$LNG['se_crystal_start'] = 'Start - Crystal';
$LNG['se_crystal_start_info'] = 'Crystal initial resources for new player.';
$LNG['se_deuterium_start'] = 'Start - Deuterium';
$LNG['se_deuterium_start_info'] = 'Deuterium initial resources for new player.';
$LNG['se_darkmatter_start'] = 'Start - Dark Matter';
$LNG['se_daily_bonus_dm'] = 'Login bonus: dark matter per day (0 = off)';
$LNG['se_daily_bonus_streak_dm'] = 'Login bonus: extra per day in a row';
$LNG['se_daily_bonus_streak_max'] = 'Login bonus: streak counts up to day';
$LNG['se_darkmatter_start_info'] = 'How much dark matter new players get.';
$LNG['se_debris_moon'] = 'Delete the Debris on the Moon';
$LNG['se_debris_moon_info'] = 'Removes the debris field when a moon forms from it.';
$LNG['se_buildlist'] = 'Queqe List';
$LNG['se_timzone'] = 'Time zone of the universe';
$LNG['se_max_dm_missions'] = 'Maximum parallel missions of DM';
$LNG['se_alliance_create_min_points'] = 'Minimum number of points, to form an Alliance';
$LNG['se_disclaimerAddress'] = 'Address';
$LNG['se_disclaimerPhone'] = 'Phone number';
$LNG['se_disclaimerMail'] = 'Email address';
$LNG['se_disclaimerNotice'] = 'More information';
$LNG['se_disclaimerName'] = 'Name / company (with legal form)';
$LNG['se_disclaimerResponsible'] = 'Responsible under § 18 (2) MStV (name and address, empty = as above)';
$LNG['se_disclaimerRegister'] = 'Register entry (court and number, if any)';
$LNG['se_disclaimerVat'] = 'VAT ID (if any)';
$LNG['an_menu'] = 'Statistics & visitors';
$LNG['an_title'] = 'Statistics & visitors';
$LNG['an_range'] = 'Period';
$LNG['an_days'] = 'days';
$LNG['an_visitors_today'] = 'Visitors today';
$LNG['an_visitors_range'] = 'Visitors in period';
$LNG['an_mobile_share'] = 'Mobile share';
$LNG['an_online_now'] = 'Online (15 min)';
$LNG['an_dau'] = 'Active players today';
$LNG['an_wau'] = 'Active in 7 days';
$LNG['an_mau'] = 'Active in 30 days';
$LNG['an_regs_range'] = 'Registrations';
$LNG['an_active_share'] = 'Active players (30 days)';
$LNG['an_chart_visits'] = 'Visits of the public pages';
$LNG['an_chart_players'] = 'Player activity';
$LNG['an_uniques'] = 'Visitors';
$LNG['an_views'] = 'Views';
$LNG['an_active'] = 'Active players';
$LNG['an_regs'] = 'Registrations';
$LNG['an_top'] = 'Most active players';
$LNG['an_player'] = 'Player';
$LNG['an_days_active'] = 'Active days';
$LNG['an_points'] = 'Points';
$LNG['an_last'] = 'Last online';
$LNG['an_weekdays'] = 'Activity by weekday';
$LNG['an_pages'] = 'Pages';
$LNG['an_page'] = 'Page';
$LNG['an_refs'] = 'Sources';
$LNG['an_source'] = 'Source';
$LNG['an_empty'] = 'No data in this period yet.';
$LNG['an_no_refs'] = 'No visitors from other sites yet.';
$LNG['an_privacy'] = 'No cookies and no stored IP addresses. Bots are not counted.';
$LNG['an_page_index'] = 'Start page';
$LNG['an_page_register'] = 'Register';
$LNG['an_page_news'] = 'News';
$LNG['an_page_rules'] = 'Rules';
$LNG['an_page_battleHall'] = 'Hall of fame';
$LNG['an_page_disclaimer'] = 'Imprint';
$LNG['an_page_privacy'] = 'Privacy';
$LNG['se_show_not_learned_ships'] = "Show ships which are not learned yet";
$LNG['se_show_not_learned_buildings'] = "Show buildings which are not learned yet";
$LNG['se_show_not_learned_tech'] = "Show tech which are not learned yet";
$LNG['se_show_tech_without_research_center'] = "Show tech before research center built";
$LNG['se_show_ships_without_shipyard'] = "Show ships before shipyard built";

//###########################################################//

//---------------	Moderação	------------------------//
//	Permissões
$LNG['mod_title'] = 'Administrator permissions';
$LNG['mod_range'] = 'Authority';
$LNG['mod_power_view'] = 'Power of observation';
$LNG['mod_power_edit'] = 'Edit Power';
$LNG['mod_power_config'] = 'Config. of power';
$LNG['mod_power_tools'] = 'Power to manipulate tools';
$LNG['mod_power_loog'] = 'Log of actions';

//	Niveis de Autoridade
$LNG['ad_authlevel_title'] = 'Authorities';
$LNG['ad_authlevel_name'] = 'Name';
$LNG['ad_authlevel_auth'] = 'Authority';
$LNG['ad_authlevel_succes'] = 'Status changed successfully';
$LNG['ad_authlevel_error'] = 'You have that authority!';
$LNG['ad_authlevel_error_2'] = 'Enter a single user!';
$LNG['ad_authlevel_error_3'] = 'There you can change the location to the creator of the game!';
$LNG['ad_authlevel_insert_id'] = 'Enter ID manually (optional)';
$LNG['ad_authlevel_aa'] = '[See Administrators]';
$LNG['ad_authlevel_oo'] = '[See Operators]';
$LNG['ad_authlevel_mm'] = '[See Moderators]';
$LNG['ad_authlevel_jj'] = '[See Players]';
$LNG['ad_authlevel_tt'] = '[See All]';

//###########################################################//

//---------------	Frotas em voo	------------------------//

$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = "Mission";
$LNG['ff_starttime'] = "Start";
$LNG['ff_ships'] = "Ships";
$LNG['ff_startuser'] = "Sender";
$LNG['ff_startplanet'] = "Planet sender";
$LNG['ff_arrivaltime'] = "Start time";
$LNG['ff_targetuser'] = "Recipient";
$LNG['ff_targetplanet'] = "Planet recipient";
$LNG['ff_endtime'] = "End time";
$LNG['ff_holdtime'] = "Time stopped";
$LNG['ff_del'] = "Remove";
$LNG['ff_lock'] = "Block";
$LNG['ff_unlock'] = "Unlock";
$LNG['ff_no_fleets'] = "Is not present any fleet";

//###########################################################//

//---------------	Verificação de base de dados	------------------------//
$LNG['sb_top_memory'] = 'Peak memory: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Memory consumed by the end: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Memory consumed at the beginning: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'Stats updated in: %s seconds<br>';
$LNG['sb_stats_updated'] = 'Updated stats. <br>Resuming:<br>';
$LNG['sb_sql_counts'] = 'SQL Querys: %d';

//###########################################################//

//---------------	Lista de jogadores	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Are you sure that you want to remove?';
//###########################################################//

//---------------	Admin Menu	------------------------//
$LNG['mu_general'] = 'General';
$LNG['mu_connected'] = 'Online';
$LNG['mu_settings'] = 'Server Configuration';
$LNG['mu_improved_game_settings'] = "Improved Game Settings";
$LNG['mu_unisettings'] = 'Universe Configuration';
$LNG['mu_global_message'] = 'Global Message';
$LNG['mu_users_settings'] = 'Edit menu';
$LNG['mu_add_delete_resources'] = 'Edit Accounts';
$LNG['mu_stats_options'] = 'Statistics Configuration';
$LNG['mu_manage_users'] = 'Manage users';
$LNG['mu_ban_options'] = 'Ban System';
$LNG['mu_moon_options'] = 'Moon Options';
$LNG['mu_observation'] = 'Game';
$LNG['mu_flying_fleets'] = 'Flying Fleets';
$LNG['mu_user_list'] = 'Player List';
$LNG['mu_moon_list'] = 'Moon List';
$LNG['mu_mess_list'] = 'Message List';
$LNG['mu_planet_list'] = 'Planet List';
$LNG['mu_error_list'] = 'Errors in Data Base';
$LNG['mu_active_planets'] = 'Active Planets';
$LNG['mu_tools'] = 'Tools';
$LNG['mu_md5_encripter'] = 'MD5 Encryptor';
$LNG['mu_optimize_db'] = 'Verify database';
$LNG['mu_manual_points_update'] = 'Manual points';
$LNG['mu_mpu_confirmation'] = 'The Updater is automatico points, this allows you to see what is that your server is currently doing (As memory consumed, SQL, etc.)';
$LNG['mu_search_page'] = 'Advanced search';
$LNG['mu_info_account_page'] = 'Information Account';
$LNG['mu_planets_options'] = 'Planets Options';
$LNG['mu_user_logs'] = 'Admin Log';
$LNG['mu_support'] = 'Support Tickets';
$LNG['mu_chat'] = 'Chat Configuration';
$LNG['mu_module'] = 'Modules';
$LNG['mu_mod_update'] = 'Checking version of MOD';
$LNG['mu_fb_options'] = 'Registration by Facebook';
$LNG['mu_game_info'] = 'Information';
$LNG['mu_vaild_users'] = 'User activity';
$LNG['mu_news'] = 'News';
$LNG['mu_multiip_page'] = 'Multiple IPs';
$LNG['mu_clear_cache'] = 'Clear Cache';
$LNG['mu_verify'] = 'Check Game content';
$LNG['mu_cronjob'] = 'Cronjobs';
$LNG['mu_logs'] = 'Admin Log';
$LNG['mu_giveaway'] = 'Giveaways';
$LNG['mu_disclaimer'] = 'Contact settings';
$LNG['mu_dump'] = 'Database Backup';
$LNG['mu_colony_settings'] = "Colony Settings";
$LNG['mu_relocate_settings'] = "Relocate Settings";
$LNG['mu_collect_mines_settings'] = "Collect Mines Settings";
$LNG['mu_bots'] = "Bots";
$LNG['mu_planet_fields'] = "Planet Fields";
$LNG['mu_expedition_settings'] = "Expedition Settings";
$LNG['mu_create_universe'] = 'Create New Universe';
$LNG['adm_unis_title'] = 'Universes';
$LNG['adm_unis_saved'] = 'Names saved.';
$LNG['adm_unis_name'] = 'Name';
$LNG['adm_unis_players'] = 'Players';
$LNG['adm_unis_active'] = 'Active (7 days)';
$LNG['adm_unis_state'] = 'State';
$LNG['adm_unis_open'] = 'Open';
$LNG['adm_unis_closed'] = 'Closed';
$LNG['adm_unis_main'] = 'Main';
$LNG['adm_unis_settings'] = 'Settings';
$LNG['adm_unis_save'] = 'Save names';
$LNG['adm_unis_create_q'] = 'Really create a new universe?';
$LNG['mu_google_options'] = "Registration by Google";
$LNG['mu_discord_options'] = "Registration by Discord";
$LNG['mu_reset_universe'] = "Reset Universe";

$LNG['vt_error'] = 'Hashfile is not available! - Run Update!';
$LNG['vt_fail'] = 'Changed Files';
$LNG['vt_info'] = 'This list contains the files that were modified and does not correspond to the original.<br>If not did you change even the game, you must replace the files with the originals.';

$LNG['vt_head'] = 'Verify the game files';
$LNG['vt_filephp'] = 'PHP File';
$LNG['vt_filetpl'] = 'Template File';
$LNG['vt_filecss'] = 'CSS File';
$LNG['vt_filejs'] = 'Java Script File';
$LNG['vt_fileimg'] = 'Image file';
$LNG['vt_filehtaccess'] = 'HTACESS File';
$LNG['vt_all'] = 'All files';
$LNG['vt_fileok'] = 'File Ok';
$LNG['vt_filefail'] = 'File Changed';
$LNG['vt_filenew'] = 'New File';
$LNG['vt_fileerror'] = 'Error';
$LNG['vt_loadfile'] = 'Loading file list';

//###########################################################//

$LNG['cc_cache_clear'] = 'Cache cleared. All players load the files anew.';

//---------------	Reinicio de Universo	------------------------//
$LNG['re_reset_universe'] = 'Restart the universe';
$LNG['re_player_and_planets'] = 'Players and Planets';
$LNG['re_reset_player'] = 'Delete all Players';
$LNG['re_reset_planets'] = 'Delete all Planets';
$LNG['re_reset_universe_confirmation'] = 'When you click OK, the database will be all clean (Except tables). To make this option, there is no return, except with a backup of the database!';
$LNG['re_defenses_and_ships'] = 'Defense and Hangar';
$LNG['re_defenses'] = 'Restart Defenses';
$LNG['re_ships'] = 'Restart Fleets';
$LNG['re_reset_hangar'] = 'Restart hangar and defenses in queue';
$LNG['re_buldings'] = 'Buildings';
$LNG['re_buildings_pl'] = 'Restart Buildings';
$LNG['re_buildings_lu'] = 'Restart Lunar buildings';
$LNG['re_reset_buldings'] = 'Restart buildings in queue';
$LNG['re_inve_ofis'] = 'Research and officers';
$LNG['re_ofici'] = 'Oficiers';
$LNG['re_investigations'] = 'Restart Researches';
$LNG['re_reset_invest'] = 'Restart the Researches in Queue';
$LNG['re_resources'] = 'Resources';
$LNG['re_resources_dark'] = 'Restart the Dark Matter';
$LNG['re_resources_met_cry'] = 'Restart all resources (Metal/Crystal/Deuterium)';
$LNG['re_general'] = 'General';
$LNG['re_reset_moons'] = 'Delete all Moons';
$LNG['re_reset_notes'] = 'Delete all Notes';
$LNG['re_reset_rw'] = 'Delete all battle Reports';
$LNG['re_reset_buddies'] = 'Restart friends list';
$LNG['re_reset_allys'] = 'Delete all Alliances';
$LNG['re_reset_fleets'] = 'Delete all fleets in flight';
$LNG['re_reset_errors'] = 'Restart the list of errors';
$LNG['re_reset_banned'] = 'Restart the Bans';
$LNG['re_reset_messages'] = 'Delete all messages';
$LNG['re_reset_statpoints'] = 'Restart statistics';
$LNG['re_reset_all'] = 'RESTART THE ENTIRE UNIVERSE';
$LNG['re_reset_excess'] = 'Options reinitialized successfully!';
//###########################################################//

//---------------	Informação das Contas	------------------------//
$LNG['ac_user_id_required'] = 'You must choose a player!';
$LNG['ac_select_one_id'] = 'Choose only one player!';
$LNG['ac_no_character'] = 'Letters are not accepted, only numbers!';
$LNG['ac_select_id_num'] = 'Write manually ID (optional)';
$LNG['ac_select_username'] = 'Choose a player';
$LNG['ac_username_doesnt'] = 'The player does not exist!';
$LNG['ac_title'] = 'Account details';
$LNG['ac_title_entry'] = 'Details';
$LNG['ac_more'] = '(More)';
$LNG['ac_no_ally'] = 'Without Alliance';
$LNG['ac_moon'] = 'Moon';
$LNG['ac_enter_user_id'] = 'Select the player';
$LNG['ac_minimize_maximize'] = 'Minimize/Maximize';
$LNG['ac_account_data'] = 'Account details';
$LNG['ac_name'] = 'Name';
$LNG['ac_checkip_title'] = 'Look IP Address';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Permanent Email';
$LNG['ac_auth_level'] = 'Rank';
$LNG['ac_on_vacation'] = 'Vacation?';
$LNG['ac_banned'] = 'Banned?';
$LNG['ac_alliance'] = 'Alliance';
$LNG['ac_reg_ip'] = 'IP registration';
$LNG['ac_last_ip'] = 'Last IP';
$LNG['ac_home_planet_id'] = 'Main Planet ID';
$LNG['ac_home_planet_coord'] = 'Coordinates of the Main Planet';
$LNG['ac_user_system'] = 'Player System';
$LNG['ac_detailed_planet_moon_info'] = 'Details of planets and moons';
$LNG['ac_id_names_coords'] = 'ID, name and Coordinates';
$LNG['ac_coords'] = 'Coordinates';
$LNG['ac_diameter'] = 'Diameter';
$LNG['ac_fields'] = 'Fields';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Research';
$LNG['ac_recent_destroyed_planets'] = 'Planets destroyed recently';
$LNG['ac_no_moons'] = 'The player doesnt have moons';
$LNG['ac_total_points'] = 'Total:';
$LNG['ac_points_count'] = 'Result | Account';
$LNG['ac_ranking'] = 'Ranking';
$LNG['ac_see_ranking'] = 'See Statistics';
$LNG['ac_ally_ranking'] = 'Alliance statistics';
$LNG['ac_user_ranking'] = 'Player statistics';
$LNG['ac_register_time'] = 'Registered';
$LNG['ac_register_ally_time'] = 'Date of creation';
$LNG['ac_act_time'] = 'Date of last activity';
$LNG['ac_info_ally'] = 'Info of Alliance';
$LNG['ac_leader'] = 'Leader';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'Full Name';
$LNG['ac_ext_text'] = 'External Text';
$LNG['ac_int_text'] = 'Inner Text';
$LNG['ac_sol_text'] = 'Text of the application';
$LNG['ac_image'] = 'Alliance Image';
$LNG['ac_ally_web'] = 'Pact';
$LNG['ac_total_members'] = 'Number of members';
$LNG['ac_no_text_ext'] = 'The Alliance does not have any external text';
$LNG['ac_no_text_int'] = 'The Alliance does not have any inner text';
$LNG['ac_no_text_sol'] = 'The Alliance does not have any example for application';
$LNG['ac_no_img'] = 'The Alliance does not have a logo';
$LNG['ac_no_web'] = 'The Alliance does not have a web site';
$LNG['ac_view_image'] = 'See the image in a new window';
$LNG['ac_view_image2'] = 'See picture';
$LNG['ac_view_text_ext'] = 'Show external text';
$LNG['ac_view_text_int'] = 'Show inner text';
$LNG['ac_view_text_sol'] = 'Show text to the application';
$LNG['ac_moons_no'] = '<font color=red>(No Moon)</font>';
$LNG['ac_urlnow'] = 'URL:';
$LNG['ac_time_destroyed'] = 'Date of total destruction';
$LNG['ac_is_not_destroyed'] = '<font color=red>(Does not exist any planet destroyed recently)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(No Alliance)</font>';
$LNG['ac_ali_text_11'] = 'External text';
$LNG['ac_ali_text_22'] = 'Inner text';
$LNG['ac_ali_text_33'] = 'Text of the application';
$LNG['ac_ali_logo_11'] = 'Logo of the Alliance';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'See Suspension';
$LNG['ac_suspended_time'] = 'Suspended';
$LNG['ac_suspended_longer'] = 'Until';
$LNG['ac_suspended_reason'] = 'Reason';
$LNG['ac_suspended_autor'] = 'Suspended by';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>More than Trillion</th></tr><tr><th width=10%><font color=lime>T</font></th><th>More or same of Trillion</th></tr><tr><th width=10%><font color=lime>B</font></th><th>More or same of Billion</th></tr><tr><th width=10%><font color=lime>M</font></th><th>More or same of Million </th></tr><tr><th width=10%><font color=lime>K</font></th><th>More or same of Thousand</th></tr></table>';
$LNG['ac_leyend'] = '[ Legend ]';
$LNG['ac_no_rank_level'] = 'Dont have enough Permissions to see the informations of this user';
//###########################################################//

//---------------	Pesquisa Avançada	------------------------//
$LNG['se_no_data'] = "No data";
$LNG['se_intro'] = 'Word or code words (option)';
$LNG['se_users'] = 'Users';
$LNG['se_planets'] = 'Planets';
$LNG['se_moons'] = 'Moons';
$LNG['se_allys'] = 'Alliance';
$LNG['se_suspended'] = 'Suspended';
$LNG['se_vacations'] = 'Holiday';
$LNG['se_authlevels'] = 'Administrators';
$LNG['se_inactives'] = 'Inactive';
$LNG['se_planets_act'] = 'Active planets';
$LNG['se_type_typee'] = 'Type';
$LNG['se_type_all'] = 'Normal search';
$LNG['se_type_exact'] = 'Exact search';
$LNG['se_type_last'] = 'Starts with any letter or Word';
$LNG['se_type_first'] = 'Just with any word or letter';
$LNG['se_search'] = 'Search';
$LNG['se_name'] = 'Name';
$LNG['se_id_owner'] = 'ID owner';
$LNG['se_galaxy'] = 'Galaxy';
$LNG['se_system'] = 'System';
$LNG['se_planet'] = 'Planet';
$LNG['se_tag'] = 'TAG';
$LNG['se_email'] = 'E-mail';
$LNG['se_auth'] = 'Position';
$LNG['se_activity'] = 'Last activity';
$LNG['se_ban'] = 'Suspended?';
$LNG['se_vacat'] = 'Holidays?';
$LNG['se_ban_reason'] = 'Reason';
$LNG['se_ban_time'] = 'suspended';
$LNG['se_ban_limit'] = 'Up';
$LNG['se_ban_author'] = 'Suspended by';
$LNG['se_search_title'] = 'Advanced search';
$LNG['se_order_list_now'] = 'Sort Search';
$LNG['se_input_name'] = 'Name';
$LNG['se_input_g'] = 'Galaxy';
$LNG['se_input_s'] = 'System';
$LNG['se_input_p'] = 'Planet';
$LNG['se_input_inacti'] = 'Inactivity';
$LNG['se_input_submit'] = 'Sort';
$LNG['se_input_authlevel'] = 'Authority';
$LNG['se_input_email'] = 'E-mail';
$LNG['se_input_time'] = 'Time';
$LNG['se_input_longer'] = 'Time';
$LNG['se_input_authlevel'] = 'Authority';
$LNG['se_input_prop'] = 'Owner';
$LNG['se_input_asc'] = 'Ascendant';
$LNG['se_input_desc'] = 'Descendant';
$LNG['se_input_activity'] = 'Activity';
$LNG['se_input_register'] = 'Registration';
$LNG['se_input_members'] = 'No. Members';
$LNG['se_input_members2'] = 'Members';
$LNG['se_input_have_moon'] = 'Has the Moon?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'So at the moment';
$LNG['se_input_inact'] = 'inactive/s';
$LNG['se_input_susss'] = 'Suspended';
$LNG['se_input_admm'] = 'admin/en';
$LNG['se_input_allyy'] = 'Alliance/s';
$LNG['se_input_planett'] = 'planet/s';
$LNG['se_input_moonn'] = 'Moon/s';
$LNG['se_input_userss'] = 'user/s';
$LNG['se_input_vacatii'] = ' players in vacation mode';
$LNG['se_input_connect'] = 'user/s online';
$LNG['se_input_act_pla'] = 'Planet/s Active/s';
$LNG['se_filter_title'] = 'Filter';
$LNG['se_search_all'] = 'All fields';
$LNG['se_search_placeholder'] = 'Name, e-mail, ID or IP …';
$LNG['se_search_in'] = 'For';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limit';
$LNG['se_pagees'] = 'Pages';
$LNG['se_time_of_page'] = 'Page created in';
$LNG['se_expand'] = 'Expand';
$LNG['se_contrac'] = 'Retract';
$LNG['se__next'] = 'Following';
$LNG['se__before'] = 'Previous';
$LNG['se_search_info'] = 'Search';
$LNG['se_asc_desc'] = 'ASC / DESC';
$LNG['se_search_order'] = 'Sort';
$LNG['se_search_edit'] = 'Edit';
$LNG['se_delete_succes_p'] = 'Delete with success';
$LNG['se_confirm_planet'] = 'The planet chosen will be completely erased, even being the main planet or colonia, you want to continue?. Name of the planet:';

// Pesquisa na tabela de Utilizadores
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Name';
$LNG['se_search_users_2'] = 'E-mail';
$LNG['se_search_users_3'] = 'Last activity';
$LNG['se_search_users_4'] = 'Registration date';
$LNG['se_search_users_5'] = 'Ultimate IP';
$LNG['se_search_users_6'] = 'Authority';
$LNG['se_search_users_7'] = 'Suspended?';
$LNG['se_search_users_8'] = 'Holidays?';

// Pesquisa na tabela de Planetas
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Name';
$LNG['se_search_planets_2'] = "Owner";
$LNG['se_search_planets_3'] = "Last activity";
$LNG['se_search_planets_4'] = "Galaxy";
$LNG['se_search_planets_5'] = "System";
$LNG['se_search_planets_6'] = "Planet";
$LNG['se_search_planets_7'] = "Has The Moon?";

// Pesquisa na tabela de Jogadores banidos
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Name';
$LNG['se_search_banned_2'] = "Date of suspension";
$LNG['se_search_banned_3'] = "Date of the reactivation";
$LNG['se_search_banned_4'] = "Reason";
$LNG['se_search_banned_5'] = "Author";

// Pesquisa na tabela de Alianças
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Name';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Administrator";
$LNG['se_search_alliance_4'] = "Date of creation";
$LNG['se_search_alliance_5'] = "Number of members";
//###########################################################//

//---------------	Criador	------------------------//
$LNG['new_creator_title'] = 'Creator';
$LNG['new_creator_title_u'] = 'Create/Delete users';
$LNG['new_creator_title_p'] = 'Create/Delete Planets';
$LNG['new_creator_title_l'] = 'Create/Delete Moons';
$LNG['new_creator_coor'] = 'Coordinates';
$LNG['new_creator_go_back'] = '[ Return to the menu ]';
$LNG['new_creator_refresh'] = '[ Refresh ]';
$LNG['uni_reg'] = 'Universe';
$LNG['user_reg'] = 'Name';
$LNG['pass_reg'] = 'Password';
$LNG['pass2_reg'] = 'Password (2nd time)';
$LNG['email_reg'] = 'Email';
$LNG['email2_reg'] = 'Email (2nd time)';
$LNG['lang_reg'] = 'Language';

//	Usários
$LNG['new_title'] = 'Create new player';
$LNG['new_user_success'] = 'Player created with success!';
$LNG['new_add_user'] = 'Add new players';
$LNG['new_range'] = 'Rank';
$LNG['new_coord'] = 'Coordinates';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Password';
$LNG['new_name'] = 'Name';

//	Planetas
$LNG['po_galaxy'] = 'Galaxy';
$LNG['po_system'] = 'System';
$LNG['po_planet'] = 'Planets';
$LNG['po_colony'] = 'Colony';
$LNG['po_fields_max'] = 'Fields';
$LNG['po_coor_1'] = 'Coordinates';
$LNG['po_add_planet'] = 'Add colony';
$LNG['po_name_planet'] = 'Planet name';
$LNG['po_complete_all'] = 'Invalid data or existing!';
$LNG['po_complete_all2'] = 'Error in the coordinates!';
$LNG['po_complete_succes'] = 'Planet successfully created';

//	Luas
$LNG['mo_moon_added'] = 'Moon added successfully!';
$LNG['mo_moon_unavaible'] = 'The planet already has a moon!';
$LNG['mo_moon_random'] = 'Random';
$LNG['mo_planet_doesnt_exist'] = 'The player does not exist!';
$LNG['mo_moon_name'] = 'Moons name';
$LNG['mo_moon'] = 'Moon';
$LNG['mo_diameter'] = 'Diameter';
$LNG['mo_fields_avaibles'] = 'Fields';
$LNG['po_add_moon'] = 'Add moon';
//###########################################################//

// Suporte

$LNG['sp_admin_answer'] = 'Response of %s to %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Support Ticket #%d';
$LNG['sp_answer_message'] = 'Do you have a response to your ticket number: #%d!';
$LNG['sp_admin_closed'] = '%s closed the Ticket to %s';
$LNG['sp_admin_open'] = '%s reopened the Ticket to %s';

// ShowQuickEditorPage

$LNG['qe_name'] = 'Name';
$LNG['qe_send'] = 'Send';
$LNG['qe_reset'] = 'Restart';
$LNG['qe_build'] = 'Buildings';
$LNG['qe_tech'] = 'Research';
$LNG['qe_officers'] = 'Officers';
$LNG['qe_fleet'] = 'Fleet';
$LNG['qe_defensive'] = 'Defenses';
$LNG['qe_resources'] = 'Resources';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Username';
$LNG['qe_planetname'] = 'Planet';
$LNG['qe_level'] = 'Level';
$LNG['qe_count'] = 'Available';
$LNG['qe_input'] = 'Edit';
$LNG['qe_edit_planet_sucess'] = 'Planet %s [%d:%d:%d] edited with success!';
$LNG['qe_edit_player_sucess'] = 'Player %s (ID: %d) edited with success!';
$LNG['qe_info'] = 'Info';
$LNG['qe_owner'] = 'Owner';
$LNG['qe_fields'] = 'Fields';
$LNG['qe_password'] = 'Password';
$LNG['qe_coords'] = 'Coordinates';
$LNG['qe_hpcoords'] = 'HP-Coordinates';
$LNG['qe_temp'] = 'Temperature';
$LNG['qe_change'] = 'Change';
$LNG['qe_authattack'] = 'Protection of Administrator';
$LNG['qe_submit'] = 'Send';
$LNG['qe_resetr'] = 'Reset';
$LNG['qe_allowmulti'] = 'Allow Multi IP';
$LNG['qe_debris'] = "Debris";
$LNG['qe_err_planet_not_found'] = "Planet not found, wrong planet id.";
$LNG['qe_err_user_not_found'] = "Planet (ID: %s) does not belong to any user, consider removing it from database.";

//----------------------------------------------------------------------------//
// Facebook App
$LNG['fb_settings'] = 'Facebook Connect Settings';
$LNG['fb_active'] = 'Facebook Connect activate?';
$LNG['fb_api_key'] = 'Facebook API Key';
$LNG['fb_secrectkey'] = 'Facebook Secret Key';
$LNG['fb_info'] = 'With Facebook Connect users who are logged on to Facebook, log in with my click, or register. <br>  to use this feature, you must be registered with Faceebok itself. In addition, you must create an Application. This you can do to <a href="%s" target="_blank"> %s </ a>. As Connect URL, you must enter the URL to the game. Then you are carrying here the Keys and your game should be ready Facebook. <br> <font Color="red"> for FB Connect, the mail delivery will be available! (SMTP settings)</font>';
$LNG['fb_curl_yes'] = '<span style="color:green">cURL Installed!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">cURL Not Installed! Facebook Requires cURL extension to work!</span>';

// Google Auth admin panel
$LNG['google_auth_settings'] = "Google Auth Connection Settings";
$LNG['google_auth_info'] = "This feature can be activated/disactivated from Modules page.\n
Signup Google API console, get your client + secret IDs from google.\n
Set your callback URL correctly on Google API console,\n page should always be googleAuth and mode should always be callback.\n
Your callback URLs from API console should match with this forms callback url\n
use https if you got SSL.";
$LNG['google_auth_client_id'] = "Client ID:";
$LNG['google_auth_client_secret'] = "Client Secret:";
$LNG['google_auth_callback_url'] = "Callback URL [ full link ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Discord Auth Connection Settings";

$LNG['discord_auth_info'] = "This feature can be activated/disactivated from Modules page.\n
Signup Discord Developer Portal, create an application and get your Client ID + Client Secret.\n
Set your calback URI correctly in Discord OAuth2 settings,\n page should always be discordAuth and mode should always be callback.\n
ex: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Your callback URI in Developer Portal must match exactly with this form's callback URL.\n
chosing scope as email is enough on Discord Dev. Portal\n
Use https if you have SSL enabled.";

$LNG['discord_auth_client_id'] = "Client ID:";
$LNG['discord_auth_client_secret'] = "Client Secret:";
$LNG['discord_auth_redirect_url'] = "Redirect URL [ full link ]";
$LNG['discord_auth_callback_url'] = "Callback URL [ full link ] [ex: http://localhost/index.php?page=discordAuth&mode=callback]";

//----------------------------------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'Alliance';
$LNG['modul_1'] = 'Mission - Attack';
$LNG['modul_2'] = 'Construction - Buildings';
$LNG['modul_3'] = 'Building - Research';
$LNG['modul_4'] = 'Construction - Fleets';
$LNG['modul_5'] = 'Building - Defense';
$LNG['modul_6'] = 'Buddylist';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'Dark Matter Bank';
$LNG['modul_9'] = 'Fleet';
$LNG['modul_10'] = 'Fleet - Handler';
$LNG['modul_11'] = 'Galaxy';
$LNG['modul_12'] = 'Hall of Fame';
$LNG['modul_13'] = 'Trader';
$LNG['modul_14'] = 'Info';
$LNG['modul_15'] = 'Empire';
$LNG['modul_16'] = 'News';
$LNG['modul_17'] = 'Notes';
$LNG['modul_18'] = 'Officers';
$LNG['modul_19'] = 'Phalanx';
$LNG['modul_20'] = 'Player Card';
$LNG['modul_21'] = 'Ban List';
$LNG['modul_22'] = 'Records';
$LNG['modul_23'] = 'Resources';
$LNG['modul_24'] = 'Mission - Spy';
$LNG['modul_25'] = 'Statistics';
$LNG['modul_26'] = 'Search';
$LNG['modul_27'] = 'Support Tickets';
$LNG['modul_28'] = 'Tech Tree';
$LNG['modul_29'] = 'Mission - Destroy';
$LNG['modul_30'] = 'Mission - Expedition';
$LNG['modul_31'] = 'Mission - Dark Matter Exploration';
$LNG['modul_32'] = 'Mission - Recycle';
$LNG['modul_33'] = 'Mission - Hold';
$LNG['modul_34'] = 'Mission - Transport';
$LNG['modul_35'] = 'Mission - Colonize';
$LNG['modul_36'] = 'Mission - Deploy';
$LNG['modul_37'] = 'Statistics Banner';
$LNG['modul_38'] = 'Fleet - Trader';
$LNG['modul_39'] = 'Battle Simulator';
$LNG['modul_40'] = 'Fleets Missile';
$LNG['modul_41'] = 'Fleet Shortcuts';
$LNG['modul_42'] = 'Mission - Alliance attack';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Mission - TRADE';
$LNG['modul_45'] = 'Forum';
$LNG['modul_46'] = 'Mission - TRANSFER';
$LNG['modul_47'] = 'Server Info';
$LNG['modul_48'] = 'Attack Alert';
$LNG['modul_49'] = 'Relocate';
$LNG['modul_50'] = 'Auto Expedition';
$LNG['modul_51'] = 'Collect Mines';
$LNG['modul_52'] = 'Flight Simulator';
$LNG['modul_53'] = 'Changelog';
$LNG['modul_54'] = 'Login - News';
$LNG['modul_55'] = 'Login - ScreenShots';
$LNG['modul_56'] = 'Login - Ban List';
$LNG['modul_57'] = 'Login - Battle Hall';
$LNG['modul_58'] = 'Login - Disclaimer';
$LNG['modul_59'] = 'Auth - Google';
$LNG['modul_60'] = 'Auth - Discord';
$LNG['modul_61'] = 'Questions Page';
$LNG['modul_62'] = 'Planet Selector';
$LNG['modul_63'] = "Find Debris";
$LNG['modul_64'] = "Market Place";

$LNG['mod_module'] = 'Modules';
$LNG['mod_info'] = 'Modules in the Game';
$LNG['mod_active'] = 'Active';
$LNG['mod_deactive'] = 'Inactive';
$LNG['mod_change_active'] = 'Activated';
$LNG['mod_change_deactive'] = 'Deactivated';

// Noticias

$LNG['nws_news'] = 'News';
$LNG['nws_head_create'] = 'Create News';
$LNG['nws_head_edit'] = 'Working %s on news';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Title';
$LNG['nws_date'] = 'Date';
$LNG['nws_from'] = 'Of';
$LNG['nws_del'] = 'Delete';
$LNG['nws_confirm'] = 'Are you sure that you want to remove %s the message?';
$LNG['nws_create'] = 'Creating News';
$LNG['nws_total'] = 'Total %d News Available';
$LNG['nws_content'] = 'Contents';

// Controlo de MOD's

$LNG['mvc_title'] = 'Title';
$LNG['mvc_author'] = 'Author';
$LNG['mvc_version'] = 'Version';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'An update is available!';
$LNG['mvc_update_no'] = 'Latest version is installed!';
$LNG['mvc_update_version'] = 'Latest Version';
$LNG['mvc_update_date'] = 'Released';
$LNG['mvc_announcement'] = 'Announcement';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Description';

// Página de Universo
$LNG['uvs_id'] = 'ID of the universe';
$LNG['uvs_name'] = 'Name';
$LNG['uvs_speeds'] = 'Speed factors (G/F/R/E)'; // (Game/Fleet/Resource/Expedition)
$LNG['uvs_speeds_full'] = 'Speed factors (Game/Fleet/Resource/Expedition)';
$LNG['uvs_players'] = 'Players';
$LNG['uvs_inactive'] = 'Inactive';
$LNG['uvs_open'] = 'State';
$LNG['uvs_export'] = 'Export';
$LNG['uvs_delete'] = 'Delete';
$LNG['uvs_actions'] = 'Actions';
$LNG['uvs_on'] = 'Open';
$LNG['uvs_off'] = 'Closed';
$LNG['uvs_new'] = 'Add universe';
$LNG['uvs_planets'] = 'Planets';
$LNG['uvs_upload'] = 'Upload';
$LNG['uvs_error'] = 'Failed to import the file';
$LNG['uvs_reload'] = 'Reloading';
$LNG['uvs_back'] = 'Back';

// Página de actualização
$LNG['up_weiter'] = 'Following';
$LNG['up_kein_update'] = 'There is no new update';
$LNG['up_ok_update'] = 'Updated';
$LNG['up_error_update'] = 'Error - It is not possible to upload the file';
$LNG['up_delete_file'] = 'Successfully removed';
$LNG['up_error_delete_file'] = 'Error - It was not possible to delete the file';
$LNG['up_update_ok_rev'] = 'Updated until revision:';
$LNG['up_download_patch_files'] = 'Download the Patch';
$LNG['up_aktuelle_updates'] = 'Current Updates';
$LNG['up_momentane_version'] = 'Current version';
$LNG['up_alte_updates'] = 'Old updates';
$LNG['up_revision'] = 'Revision';
$LNG['up_add'] = 'Added on:';
$LNG['up_edit'] = 'Edited in:';
$LNG['up_del'] = 'Deleted in:';
$LNG['up_submit'] = 'Send';
$LNG['up_version'] = 'Version';
$LNG['up_chmod_error'] = "No write permission (s) for folder:\n\n";
$LNG['up_need_curl'] = 'Error: CURL is not present.<br>The maintaining of ultimateXnova requires cURL to run download files.';
$LNG['up_no_xml_ext'] = 'Error: XML Parser is not present.<br>The maintaining of ultimateXnova requires XML Parser to process the files present.';
$LNG['up_offline'] = 'Update of server unavailable';

// Página de chat
$LNG['ch_socket_chatid_info'] = 'This IP can be used to distinguish the definition of chat, use the same server socket.';
$LNG['ch_socket_port_info'] = 'Server socket port.';
$LNG['ch_socket_ip_info'] = 'The IP address of the server socket used to connect to the server to send messages to update.';
$LNG['ch_socket_host_info'] = 'Hostname server socket used to connect to the client side (the server name is used, if it is set to NULL).';
$LNG['ch_socket_chatid'] = 'Socket ID Chat';
$LNG['ch_socket_port'] = 'Socket Port';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Socket Host';
$LNG['ch_socket_active'] = 'Socket included?';
$LNG['ch_socket'] = 'This Server Socket';
$LNG['ch_closed'] = 'Disable chat';
$LNG['ch_allowchan'] = 'Allow the private channels';
$LNG['ch_allowmes'] = 'Allow private messages';
$LNG['ch_allowcelmes'] = 'Allow delete your messages';
$LNG['ch_logmessage'] = 'Include log messages';
$LNG['ch_nickchange'] = 'Allow change nickname';
$LNG['ch_botname'] = 'Bot';
$LNG['ch_channelname'] = 'Name of the default channel';

// Página de Actividade
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Name of the user';
$LNG['ap_datum'] = 'Date';
$LNG['ap_email'] = 'Email';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Activate';
$LNG['ap_status'] = 'State';
$LNG['ap_del'] = 'Delete';
$LNG['ap_sicher'] = 'Are you sure of';
$LNG['ap_entfernen'] = 'want to remove';
$LNG['ap_insgesamt'] = 'General';
$LNG['ap_nicht_aktivierte'] = 'Has not been activated by the user';
$LNG['ap_nicht_aktivierte_user'] = 'User not activated';

// Página de Multi IP
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Player';
$LNG['mip_known'] = 'Approved?';

// LOG de Administrador
$LNG['log_log'] = 'Log';
$LNG['log_menu'] = 'Log Menu';
$LNG['log_admin'] = 'Administrator';
$LNG['log_time'] = 'Forecast';
$LNG['log_target_user'] = 'Change Players';
$LNG['log_target_planet'] = 'Change The Planet';
$LNG['log_target_universe'] = 'Change The Universe';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'See';
$LNG['log_info'] = 'Info';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Before';
$LNG['log_new'] = 'After';
$LNG['log_player'] = 'Edited player';
$LNG['log_planet'] = 'Planet edited';
$LNG['log_settings'] = 'Options Edited';
$LNG['log_cat'] = 'Choose a category:';
$LNG['log_no_data'] = 'There is no data available in the log!';
$LNG['log_ssettings'] = 'Configuration of the game';
$LNG['log_usettings'] = 'Configuration of the universe';
$LNG['log_statsettings'] = 'Options of Statistics';
$LNG['log_chatsettings'] = 'Options Chat';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Universe';
$LNG['log_present'] = 'Distributed';
$LNG['log_disclamersettings'] = 'Contacts';

//Cronjobs
$LNG['cronName_referral'] = 'Referral Bonus';
$LNG['cronName_statistic'] = 'Statistics';
$LNG['cronName_daily'] = 'Daily tasks';
$LNG['cronName_cleaner'] = 'Delete old data';
$LNG['cronName_inactive'] = 'Delete inactive';
$LNG['cronName_tracking'] = 'Send global server statistics';
$LNG['cronName_databasedump'] = 'Database backup';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Name';
$LNG['cronjob_min'] = 'Minute';
$LNG['cronjob_hours'] = 'Hour';
$LNG['cronjob_dom'] = 'Day';
$LNG['cronjob_month'] = 'Month';
$LNG['cronjob_dow'] = 'Day of Week';
$LNG['cronjob_class'] = 'class';
$LNG['cronjob_nextTime'] = 'Next Time';
$LNG['cronjob_inActive'] = 'Active';
$LNG['cronjob_lock'] = 'locked';
$LNG['cronjob_edit'] = 'Edit';
$LNG['cronjob_delete'] = 'Delete';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Create new cron job';

$LNG['cronjob_desc'] = 'Here follows the input of the invocation times for the Cronjobs. The conditions are and-connected, which means that the cron job will run only if all conditions are met. The simultaneous selection of individual values in "Wochentag" and "Tag" can taking may cause that the cronjob runs irregularly here the "Alle" option should be used when at least one condition selected.<br>"Alle" will take precedence and overrides the settings of the selection list.';
$LNG['cronjob_desc_name'] = 'Freely selectable name to identify the Cronjobs.';
$LNG['cronjob_desc_class'] = 'Input of the class to be invoked. Includes/classes/cronjobs/foo.class.php called "foo" must be entered.';

$LNG['cronjob_error_name'] = 'There was no name enter!';
$LNG['cronjob_error_min'] = 'It defined no minutes!';
$LNG['cronjob_error_hours'] = 'It defined no hours!';
$LNG['cronjob_error_month'] = 'It defined no months!';
$LNG['cronjob_error_dow'] = 'No day of the week defined!';
$LNG['cronjob_error_dom'] = 'It defined no days!';
$LNG['cronjob_error_class'] = 'It specified no class!';
$LNG['cronjob_error_filenotfound'] = 'The specified file was not found: ';
$LNG['cronjob_selectall'] = 'All';

$LNG['cronjob_lock'] = 'Locked';
$LNG['cronjob_is_lock'] = 'Yes';
$LNG['cronjob_is_unlock'] = 'No';

$LNG['cronjob_inactive'] = 'Yes';
$LNG['cronjob_active'] = 'No';

// Giveaway
$LNG['ga_success'] = 'Success!';
$LNG['ga_selectplanettype'] = 'Selects a planet!';
$LNG['ga_definetarget'] = 'Define Target';
$LNG['ga_planettypes'] = 'Type of Planet';
$LNG['ga_homecoordinates'] = 'Only Main Planet';
$LNG['ga_no_inactives'] = 'Only active players<br>Will not be offered to inactive players';

// Old SupportTicket Keys

$LNG['supp_header'] = 'Support system';
$LNG['supp_header_g'] = 'Closed Tickets';
$LNG['ticket_id'] = 'Support ID';
$LNG['subject'] = 'Subject';
$LNG['status'] = 'Status';
$LNG['ticket_posted'] = 'Ticket of';
$LNG['ticket_new'] = 'New Ticket';
$LNG['input_text'] = 'Description:';
$LNG['answer_new'] = 'Leave reply:';
$LNG['text'] = 'Details';
$LNG['message_a'] = 'Status of the message:';
$LNG['sendit_a'] = 'Sending of message was inserted.';
$LNG['message_t'] = 'Status of Ticket:';
$LNG['supp_send'] = 'Send';
$LNG['sendit_t'] = 'The Ticket has been sent.';
$LNG['close_t'] = 'The Ticket was closed.';
$LNG['sendit_error'] = 'Error:';
$LNG['sendit_error_msg'] = 'Forgot to insert something!';
$LNG['supp_admin_system'] = 'Administration panel support';
$LNG['close_ticket'] = 'Ticket Closed';
$LNG['open_ticket'] = 'Open Ticket';
$LNG['player'] = 'Player';
$LNG['supp_ticket_close'] = 'Ticket closed';
$LNG['supp_close'] = 'Closed';
$LNG['supp_open'] = 'Open';
$LNG['supp_admin_answer'] = 'Administrator response';
$LNG['supp_player_write'] = '%s written on %s';
$LNG['supp_player_answer'] = 'Player response';

// SQL-Dumper
$LNG['du_header'] = 'Database Backup';
$LNG['du_submit'] = 'Submit';
$LNG['du_select_all_tables'] = 'All Tables';
$LNG['du_choose_tables'] = 'Select tables';
$LNG['du_success'] = 'Backup created successfully! File: %s';
$LNG['du_not_tables_selected'] = 'You have no tables selected to backup!';

$LNG['theme_orange'] = 'Orange';
$LNG['theme_amber'] = 'Amber';
$LNG['theme_red'] = 'Red';
$LNG['theme_pink'] = 'Pink';
$LNG['theme_violet'] = 'Violet';
$LNG['theme_blue'] = 'Blue';
$LNG['theme_cyan'] = 'Cyan';
$LNG['theme_teal'] = 'Teal';
$LNG['theme_green'] = 'Green';
$LNG['theme_lime'] = 'Lime';
$LNG['theme_adm_menu'] = 'Design & colours';
$LNG['theme_adm_title'] = 'Design & colours';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Key colour';
$LNG['theme_adm_custom'] = 'Custom colour (picker)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Players';
$LNG['theme_adm_user_choice'] = 'Players may pick their own colour in the settings';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Reset the own colours of all players';
$LNG['theme_adm_login'] = 'Login & start page';
$LNG['theme_adm_login_same'] = 'Same colour as the universe';
$LNG['bot_lang_title'] = 'Languages & character';
$LNG['bot_lang_intro'] = 'How many bots write in which language. The values are weights (they need not add up to 100). Every bot keeps its language; new bots are spread by these shares. More languages: add a folder includes/data/bots/<language> with its own texts.';
$LNG['bot_lang_now'] = '%d bots';
$LNG['bot_lang_redistribute'] = 'Hand out the languages to all bots again by these shares';
$LNG['bot_voice_intro'] = 'Every bot also has a fixed writing style (character): casual, with emojis, proper, terse, loud, with typos or mixed German/English. It applies to chat, private messages and replies to applications.';
$LNG['bot_col_voice'] = 'Character';
$LNG['bot_lang_de'] = 'German';
$LNG['bot_lang_en'] = 'English';
$LNG['bot_voice_casual'] = 'casual';
$LNG['bot_voice_emoji'] = 'emojis';
$LNG['bot_voice_proper'] = 'proper';
$LNG['bot_voice_terse'] = 'terse';
$LNG['bot_voice_loud'] = 'loud';
$LNG['bot_voice_typos'] = 'typos';
$LNG['bot_voice_denglish'] = 'Denglish';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menu and the game; admins can still open them.';
$LNG['mod_search'] = 'Search modules …';
$LNG['mod_only_off'] = 'switched off only';
$LNG['mod_group_economy'] = 'Economy & building';
$LNG['mod_group_military'] = 'Fleet & military';
$LNG['mod_group_community'] = 'Community & communication';
$LNG['mod_group_bots'] = 'Bots';
$LNG['mod_group_login'] = 'Start page & sign-in';
$LNG['mod_group_system'] = 'Server';
$LNG['mod_group_premium'] = 'Premium extensions';
$LNG['mod_premium_hint'] = 'Delivered as a premium package in the folder premium/';
$LNG['mod_not_installed'] = 'premium package not installed';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Bots';
$LNG['modul_66'] = 'Bot talks in the chat';
$LNG['modul_67'] = 'Discord bridge';
$LNG['modul_68'] = 'Automatic backups';
$LNG['modul_69'] = 'Sign-in with GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Two-factor sign-in';
$LNG['modul_71'] = 'Own colour for players';
$LNG['modul_72'] = 'Bot messages (fights, applications)';
$LNG['theme_adm_bg'] = 'Background image';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'Matching the colour';
$LNG['theme_adm_bg_custom'] = 'Own image';
$LNG['theme_adm_bg_upload'] = 'Upload your own image';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG or WebP, at least 640×360, at most %d MB. Ideally 1920×1080 or larger.';
$LNG['theme_adm_upload_failed'] = 'The image could not be used: only JPG, PNG or WebP, at least 640×360 pixels and at most %d MB.';
$LNG['theme_bg_mars'] = 'Mars';
$LNG['theme_bg_light_green'] = 'Green canyon';
$LNG['theme_bg_intense_blue'] = 'Blue night';
$LNG['theme_bg_dark_blue'] = 'Nebula';
$LNG['theme_bg_mountains'] = 'Mountains';
$LNG['theme_bg_orbit'] = 'Orbit';
$LNG['theme_bg_supernova'] = 'Supernova';
$LNG['theme_bg_spaceport'] = 'Spaceport';
$LNG['adm_zone_uni'] = 'Universe';
$LNG['adm_zone_global'] = 'Server · all universes';
$LNG['adm_scope_uni'] = 'Applies to: %s';
$LNG['adm_scope_uni_switch'] = '';
$LNG['adm_scope_global'] = 'Applies to: all universes';
$LNG['adm_tag_global'] = 'applies to all universes';
$LNG['modul_73'] = 'Multiverse (one account, several universes)';
$LNG['mod_core'] = 'Standard';
$LNG['mod_core_hint'] = 'Standard module: part of the game, always on';
$LNG['mod_all_unis'] = 'apply to all universes';
$LNG['adm_grp_expansion'] = 'Colonies & expeditions';
$LNG['adm_grp_look'] = 'Modules & design';
$LNG['bot_talk'] = 'Talkativeness in the chat';
$LNG['bot_talk_levels'] = 'Silent|Rarely|Now and then|Normal|Chatty|Chatterboxes';
$LNG['mod_bundle_build'] = 'Construction';
$LNG['mod_bundle_trade'] = 'Trade & officers';
$LNG['mod_bundle_missions'] = 'Missions';
$LNG['mod_bundle_fleetview'] = 'Fleet overview & alert';
$LNG['mod_bundle_sims'] = 'Simulators';
$LNG['mod_bundle_rankings'] = 'Rankings';
$LNG['mod_bundle_help'] = 'Help & info';
$LNG['mod_bundle_bots'] = 'Bots';
$LNG['mod_bundle_loginpages'] = 'Login pages';
$LNG['mod_bundle_signin'] = 'Sign-in & security';
$LNG['theme_adm_bg_3d'] = '3D space';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Computer-controlled player';
$LNG['se_bot_count'] = '(%d of them bots)';
$LNG['bot_col_stance'] = 'Stance';
$LNG['bot_stance_aggressive'] = 'Aggressive';
$LNG['bot_stance_neutral'] = 'Neutral';
$LNG['bot_stance_passive'] = 'Passive';
$LNG['nws_scope'] = 'Visibility';
$LNG['nws_scope_both'] = 'Public and in game';
$LNG['nws_scope_public'] = 'Public';
$LNG['nws_scope_ingame'] = 'In game';
$LNG['nws_style'] = 'Design';
$LNG['nws_style_default'] = 'Default';
$LNG['nws_style_info'] = 'Info';
$LNG['nws_style_warn'] = 'Warning';
$LNG['nws_style_alert'] = 'Alert';
$LNG['nws_on_login'] = 'Show on the front of the login page';
$LNG['news_cat_general'] = 'General';
$LNG['news_cat_update'] = 'Update';
$LNG['news_cat_event'] = 'Event';
$LNG['news_cat_maintenance'] = 'Maintenance';
$LNG['news_cat_community'] = 'Community';
$LNG['nws_category'] = 'Category';
$LNG['nws_lang_add'] = 'Add language';
$LNG['nws_lang_base'] = 'Main language';
$LNG['nws_ed_bold'] = 'Bold';
$LNG['nws_ed_italic'] = 'Italic';
$LNG['nws_ed_underline'] = 'Underline';
$LNG['nws_ed_strike'] = 'Strikethrough';
$LNG['nws_ed_heading'] = 'Heading';
$LNG['nws_ed_paragraph'] = 'Paragraph';
$LNG['nws_ed_ul'] = 'Bullet list';
$LNG['nws_ed_ol'] = 'Numbered list';
$LNG['nws_ed_quote'] = 'Quote';
$LNG['nws_ed_link'] = 'Insert link';
$LNG['nws_ed_unlink'] = 'Remove link';
$LNG['nws_ed_clear'] = 'Clear formatting';
$LNG['nws_ed_url'] = 'Link address';

// player, planet and alliance management
$LNG['pa_no_right'] = 'You do not have permission for this.';
$LNG['pa_expired'] = 'This form has expired. Please reload the page.';
$LNG['pa_saved'] = 'Saved.';
$LNG['pa_sent'] = 'Message sent.';
$LNG['pa_created'] = 'Created.';
$LNG['pa_deleted'] = '%s has been deleted.';
$LNG['pa_signed_out'] = 'Signed out everywhere.';
$LNG['pa_sure'] = 'Really delete?';
$LNG['pa_ago_now'] = 'just now';
$LNG['pa_ago_min'] = '%d min';
$LNG['pa_ago_hour'] = '%d h';
$LNG['pa_ago_day'] = '%d days';
$LNG['pa_forever'] = 'Permanent';
$LNG['pa_nav_multi'] = 'Same IP';
$LNG['pa_nav_pending'] = 'Open registrations';
$LNG['pa_nav_create'] = 'Create';
$LNG['pa_nav_alliances'] = 'Alliances';
$LNG['pa_search'] = 'Name, e-mail, IP, ID or coordinates';
$LNG['pa_total'] = '%s results';
$LNG['pa_nobody'] = 'No players found.';
$LNG['pa_none'] = 'No entries.';
$LNG['pa_f_players'] = 'Players';
$LNG['pa_f_online'] = 'Online';
$LNG['pa_f_inactive'] = 'Inactive';
$LNG['pa_f_banned'] = 'Banned';
$LNG['pa_f_vacation'] = 'Vacation';
$LNG['pa_f_leaving'] = 'Being deleted';
$LNG['pa_f_unverified'] = 'Unconfirmed';
$LNG['pa_f_staff'] = 'Staff';
$LNG['pa_f_bots'] = 'Bots';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_player'] = 'Player';
$LNG['pa_points'] = 'Points';
$LNG['pa_planets'] = 'Planets';
$LNG['pa_seen'] = 'Last active';
$LNG['pa_joined'] = 'Registered';
$LNG['pa_banned'] = 'Banned';
$LNG['pa_vacation'] = 'Vacation mode';
$LNG['pa_leaving'] = 'Deletion requested';
$LNG['pa_unverified'] = 'E-mail unconfirmed';
$LNG['pa_multi_known'] = 'Known multi-account';
$LNG['pa_mail_ok'] = 'E-mail confirmed';
$LNG['pa_twofa'] = 'Two-factor by e-mail';
$LNG['pa_protect'] = 'Attack protection';
$LNG['pa_until'] = 'until';
$LNG['pa_account'] = 'Account';
$LNG['pa_mail'] = 'E-mail';
$LNG['pa_mail_2'] = 'Permanent e-mail';
$LNG['pa_lang'] = 'Language';
$LNG['pa_save'] = 'Save';
$LNG['pa_state'] = 'Status';
$LNG['pa_signin'] = 'Sign-in';
$LNG['pa_ip_last'] = 'Last IP';
$LNG['pa_ip_reg'] = 'IP at registration';
$LNG['pa_wins'] = 'Victories';
$LNG['pa_losses'] = 'Defeats';
$LNG['pa_draws'] = 'Draws';
$LNG['pa_related'] = 'Related players';
$LNG['pa_same_ip'] = 'Same IP';
$LNG['pa_same_account'] = 'Same account';
$LNG['pa_p_build'] = 'Buildings';
$LNG['pa_p_tech'] = 'Research';
$LNG['pa_p_fleet'] = 'Fleet';
$LNG['pa_p_defs'] = 'Defence';
$LNG['pa_levels'] = 'Research & officers';
$LNG['pa_research'] = 'Research';
$LNG['pa_officers'] = 'Officers';
$LNG['pa_fleets'] = 'Fleets';
$LNG['pa_no_fleets'] = 'No fleets in flight.';
$LNG['pa_history'] = 'Changes';
$LNG['pa_actions'] = 'Actions';
$LNG['pa_mission'] = 'Mission';
$LNG['pa_from'] = 'From';
$LNG['pa_to'] = 'To';
$LNG['pa_ships'] = 'Ships';
$LNG['pa_arrival'] = 'Arrival';
$LNG['pa_ban'] = 'Ban';
$LNG['pa_unban'] = 'Lift ban';
$LNG['pa_duration'] = 'Duration';
$LNG['pa_reason'] = 'Reason';
$LNG['pa_ban_vacation'] = 'Put into vacation mode';
$LNG['pa_message'] = 'Message';
$LNG['pa_subject'] = 'Subject';
$LNG['pa_text'] = 'Text';
$LNG['pa_send'] = 'Send';
$LNG['pa_amount'] = 'Amount';
$LNG['pa_give'] = 'Add';
$LNG['pa_take'] = 'Deduct';
$LNG['pa_password'] = 'Password';
$LNG['pa_password_new'] = 'New password';
$LNG['pa_signout'] = 'Sign out everywhere';
$LNG['pa_delete'] = 'Delete';
$LNG['pa_delete_confirm'] = 'Type “%s” to delete';
$LNG['pa_coords'] = 'Coordinates';
$LNG['pa_auto'] = 'Automatic';
$LNG['pa_rank'] = 'Rank';
$LNG['pa_create'] = 'Create';
$LNG['pa_planet'] = 'Planet';
$LNG['pa_moon'] = 'Moon';
$LNG['pa_owner'] = 'Owner';
$LNG['pa_name_or_id'] = 'Name or ID';
$LNG['pa_name'] = 'Name';
$LNG['pa_fields'] = 'Fields';
$LNG['pa_diameter'] = 'Diameter';
$LNG['pa_err_name'] = 'The name is not valid.';
$LNG['pa_err_name_taken'] = 'This name is already taken.';
$LNG['pa_err_mail'] = 'The e-mail address is not valid.';
$LNG['pa_err_mail_taken'] = 'This e-mail address is already in use.';
$LNG['pa_err_player'] = 'Player not found.';
$LNG['pa_err_planet'] = 'Planet not found.';
$LNG['pa_err_moon'] = 'There already is a moon.';
$LNG['pa_err_position'] = 'These coordinates do not exist.';
$LNG['pa_err_position_taken'] = 'This position is occupied.';
$LNG['pa_err_time'] = 'The duration is not valid.';
$LNG['pa_err_amount'] = 'Please enter an amount.';
$LNG['pa_err_text'] = 'Please enter a text.';
$LNG['pa_err_action'] = 'Unknown action.';
$LNG['pa_err_root'] = 'The main administrator is protected.';
$LNG['pa_err_confirm'] = 'The name does not match.';
$LNG['pa_err_fleets'] = 'Fleets are still on the way to or from this planet.';
$LNG['pa_err_home'] = 'The home planet cannot be deleted.';
$LNG['pa_log_username'] = 'Name';
$LNG['pa_log_email'] = 'E-mail';
$LNG['pa_log_email_2'] = 'Permanent e-mail';
$LNG['pa_log_lang'] = 'Language';
$LNG['pa_log_banaday'] = 'Banned until';
$LNG['pa_log_reason'] = 'Reason';
$LNG['pa_log_vacation_mode'] = 'Vacation mode';
$LNG['pa_log_darkmatter'] = 'Dark matter';
$LNG['pa_log_password'] = 'Password';
$LNG['pa_log_authattack'] = 'Attack protection';
$LNG['pa_log_email_verified'] = 'E-mail confirmed';
$LNG['pa_log_twofa_mail'] = 'Two-factor';
$LNG['pa_log_delete_mode'] = 'Deletion requested';
$LNG['pa_log_multi'] = 'Multi-account';
$LNG['pa_log_authlevel'] = 'Rank';
$LNG['pa_log_coords'] = 'Coordinates';
$LNG['pa_log_metal'] = 'Metal';
$LNG['pa_log_crystal'] = 'Crystal';
$LNG['pa_log_deuterium'] = 'Deuterium';
$LNG['pa_log_debris_metal'] = 'Debris: metal';
$LNG['pa_log_debris_crystal'] = 'Debris: crystal';
$LNG['pa_log_field_max'] = 'Fields';
$LNG['pa_log_diameter'] = 'Diameter';
$LNG['pa_log_name'] = 'Name';
$LNG['pa_log_queue_building'] = 'Building queue';
$LNG['pa_log_queue_shipyard'] = 'Shipyard queue';
$LNG['pa_log_owner'] = 'Leader';
$LNG['pa_log_member'] = 'Member';
$LNG['pa_resources'] = 'Resources';
$LNG['pa_search_planet'] = 'Name, owner, ID or coordinates';
$LNG['pa_search_alliance'] = 'Name, tag or leader';
$LNG['pa_moons'] = 'Moons';
$LNG['pa_add_moon'] = 'Create moon';
$LNG['pa_home'] = 'Home planet';
$LNG['pa_temp'] = 'Temperature';
$LNG['pa_debris'] = 'Debris field';
$LNG['pa_fields_max'] = 'Fields without extensions';
$LNG['pa_empty_queue'] = 'Empty queue';
$LNG['pa_sure_queue'] = 'Empty the queue? Resources are not refunded.';
$LNG['pa_move'] = 'Move';
$LNG['pa_alliance'] = 'Alliance';
$LNG['pa_members'] = 'Members';
$LNG['pa_founded'] = 'Founded';
$LNG['pa_no_leader'] = 'No leader';
$LNG['pa_tag'] = 'Tag';
$LNG['pa_web'] = 'Website';
$LNG['pa_about'] = 'Description';
$LNG['pa_internal'] = 'Internal text';
$LNG['pa_request'] = 'Application template';
$LNG['pa_closed'] = 'Applications closed';
$LNG['pa_kick'] = 'Remove';
$LNG['pa_sure_kick'] = 'Remove this member?';
$LNG['pa_add'] = 'Add';
$LNG['pa_err_alliance'] = 'Alliance not found.';
$LNG['pa_err_has_alliance'] = 'The player already is in an alliance.';
$LNG['pa_log_planet'] = 'Planet';
$LNG['pa_log_ally_name'] = 'Name';
$LNG['pa_log_ally_tag'] = 'Tag';
$LNG['pa_log_ally_web'] = 'Website';
$LNG['pa_log_ally_description'] = 'Description';
$LNG['pa_log_ally_text'] = 'Internal text';
$LNG['pa_log_ally_request'] = 'Application template';
$LNG['pa_log_ally_request_notallow'] = 'Applications closed';
$LNG['pa_fl_out'] = 'Outbound';
$LNG['pa_fl_back'] = 'Returning';
$LNG['pa_fl_hold'] = 'Holding';
$LNG['pa_fl_broken'] = 'No event';
$LNG['pa_search_fleet'] = 'Player, planet, coordinates or #ID';
$LNG['pa_all'] = 'All';
$LNG['pa_way'] = 'Route';
$LNG['pa_locked'] = 'On hold';
$LNG['pa_lock'] = 'Hold';
$LNG['pa_unlock'] = 'Release';
$LNG['pa_err_fleet'] = 'Fleet not found.';
$LNG['pa_log_fleet_lock'] = 'Fleet on hold';
$LNG['pa_nav_staff'] = 'Staff & rights';
$LNG['pa_staff_add'] = 'Add staff member';
$LNG['pa_staff_remove'] = 'Remove from staff';
$LNG['pa_sure_staff'] = 'Remove this member from the staff?';
$LNG['pa_staff_member'] = 'By';
$LNG['pa_rights'] = 'Rights';
$LNG['pa_all_rights'] = 'All rights';
$LNG['pa_err_fixed'] = 'The rank of this account is protected.';
$LNG['pa_open_player'] = 'Player file';
$LNG['pa_r_players'] = 'View players';
$LNG['pa_r_players_edit'] = 'Edit players';
$LNG['pa_r_players_ban'] = 'Ban players';
$LNG['pa_r_players_create'] = 'Create players, planets and moons';
$LNG['pa_r_players_delete'] = 'Delete players';
$LNG['pa_r_planets_edit'] = 'Edit planets';
$LNG['pa_r_alliances_edit'] = 'Edit alliances';
$LNG['pa_l_player'] = 'Players';
$LNG['pa_l_planet'] = 'Planets';
$LNG['pa_l_alliance'] = 'Alliances';
$LNG['pa_l_settings'] = 'Settings';
$LNG['pa_l_giveaway'] = 'Giveaways';
$LNG['pa_l_transport'] = 'Transports';
$LNG['pa_search_log'] = 'Staff, player, planet or field';
$LNG['pa_target'] = 'Target';
$LNG['pa_changes'] = 'Changes';
$LNG['pa_log_rank'] = 'Rank';
$LNG['pa_log_rights'] = 'Rights';

// admin centre: merged settings and tools
$LNG['adm_grp_uni'] = 'Universe';
$LNG['pa_nav_gifts'] = 'Giveaways';
$LNG['pa_nav_support'] = 'Support';
$LNG['pa_nav_reset'] = 'Reset';
$LNG['pa_nav_rules'] = 'Game rules';
$LNG['pa_nav_system'] = 'System';
$LNG['pa_err_values'] = 'Please check:';
$LNG['pa_no_change'] = 'No changes.';
$LNG['pa_saved_n'] = '%d values saved.';
$LNG['pa_all_unis'] = 'all universes';
$LNG['pa_u_sec'] = 'sec';
$LNG['pa_u_min'] = 'min';
$LNG['pa_u_hour'] = '/ h';
$LNG['pa_u_hours'] = 'h';
$LNG['pa_u_days'] = 'days';
$LNG['pa_u_dm'] = 'Dark Matter';
$LNG['pa_t_general'] = 'General';
$LNG['pa_t_economy'] = 'Speed & economy';
$LNG['pa_t_combat'] = 'Combat & protection';
$LNG['pa_t_planets'] = 'Planets';
$LNG['pa_t_start'] = 'New colonies';
$LNG['pa_t_expedition'] = 'Expeditions';
$LNG['pa_t_bonus'] = 'Bonuses';
$LNG['pa_t_mail'] = 'E-mail';
$LNG['pa_t_imprint'] = 'Legal notice';
$LNG['pa_s_position'] = 'Position';
$LNG['pa_s_notes'] = 'Notes per player';
$LNG['pa_s_access'] = 'Access';
$LNG['pa_s_display'] = 'Display';
$LNG['pa_s_speed'] = 'Speed';
$LNG['pa_s_income'] = 'Income';
$LNG['pa_s_build'] = 'Building';
$LNG['pa_s_trade'] = 'Trader';
$LNG['pa_s_debris'] = 'Debris & moons';
$LNG['pa_s_protection'] = 'Protection';
$LNG['pa_s_galaxy'] = 'Galaxy';
$LNG['pa_s_colonies'] = 'Colonies';
$LNG['pa_s_relocate'] = 'Relocation';
$LNG['pa_s_fields'] = 'Planet size';
$LNG['pa_s_sizes'] = 'Fields per position';
$LNG['pa_s_events'] = 'Events';
$LNG['pa_s_login_bonus'] = 'Dark matter';
$LNG['pa_s_game'] = 'Game';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Clean-up';
$LNG['pa_s_stats'] = 'Statistics';
$LNG['pa_s_captcha_login'] = 'On sign-in';
$LNG['pa_s_captcha_register'] = 'On registration';
$LNG['pa_s_set'] = 'Saved – leave empty to keep it';
$LNG['pa_search_setting'] = 'Find a setting';
$LNG['pa_g_factor'] = 'Cost factor';
$LNG['pa_g_max_level'] = 'Max level';
$LNG['pa_g_attack'] = 'Attack';
$LNG['pa_g_defend'] = 'Shield';
$LNG['pa_g_capacity'] = 'Cargo';
$LNG['pa_g_speed1'] = 'Speed';
$LNG['pa_g_speed2'] = 'Speed 2';
$LNG['pa_g_consumption1'] = 'Fuel';
$LNG['pa_g_consumption2'] = 'Fuel 2';
$LNG['pa_g_rapidfire'] = 'Rapid fire';
$LNG['pa_g_require'] = 'Requirements';
$LNG['pa_g_defaults'] = 'Default values';
$LNG['pa_g_restored'] = 'Default values restored';
$LNG['pa_g_sure'] = 'Reset all values of this section to the defaults?';
$LNG['pa_g_element'] = 'Unit';
$LNG['pa_g_needs'] = 'Needs';
$LNG['pa_g_level'] = 'Level';
$LNG['pa_g_shots'] = 'Shots';
$LNG['pa_gift_for'] = 'Recipients';
$LNG['pa_gift_home'] = 'Home planets only';
$LNG['pa_gift_active'] = 'Active players only';
$LNG['pa_gift_bots'] = 'Bots too';
$LNG['pa_gift_send'] = 'Give away';
$LNG['pa_gift_sure'] = 'Give this to all selected players?';
$LNG['pa_gift_done'] = '%s players received the gift.';
$LNG['pa_reset_sure'] = 'The selection will be deleted for good. Continue?';
$LNG['pa_reset_confirm'] = 'Type “%s” to confirm';
$LNG['pa_reset_done'] = 'Reset.';
$LNG['pa_err_reset_fleets'] = 'Colonies and moons can only be reset together with the fleets.';
$LNG['pa_f_errors'] = 'Error reports';
$LNG['pa_search_ticket'] = 'Subject, player or #number';
$LNG['pa_last_answer'] = 'Last answer';
$LNG['pa_answer'] = 'Answer';
$LNG['pa_search_message'] = 'Player, subject or text';
$LNG['pa_c_class'] = 'Task';
$LNG['pa_c_times'] = 'Times';
$LNG['pa_c_next'] = 'Next run';
$LNG['pa_c_last'] = 'Last run';
$LNG['pa_c_late'] = 'overdue';
$LNG['pa_c_running'] = 'running';
$LNG['pa_c_release'] = 'Release';
$LNG['pa_c_on'] = 'Switch on';
$LNG['pa_c_off'] = 'Switch off';
$LNG['pa_y_care'] = 'Care';
$LNG['pa_y_cache'] = 'Clear cache';
$LNG['pa_y_stats'] = 'Recalculate points';

// admin centre: sliders and previews
$LNG['pa_s_find_small'] = 'Small find';
$LNG['pa_s_find_large'] = 'Large find';
$LNG['pa_s_find_vlarge'] = 'Very large find';
$LNG['pa_v_presets'] = 'Presets';
$LNG['pa_v_undo'] = 'Back to the saved value';
$LNG['pa_v_mine'] = 'Metal mine level';
$LNG['pa_v_build'] = 'Build time';
$LNG['pa_v_prod'] = 'Production';
$LNG['pa_v_full'] = 'Storage full after';
$LNG['pa_v_fly'] = 'Flight to the next system';
$LNG['pa_v_far'] = 'Flight to the next galaxy';
$LNG['pa_v_robo'] = 'with robotics factory %s';
$LNG['pa_v_store'] = 'Metal storage %s';
$LNG['pa_v_cargo'] = 'Small cargo ship';
$LNG['pa_v_per_h'] = '/ h';
$LNG['pa_v_per_d'] = 'a day';
$LNG['pa_v_loss'] = 'Destroyed units worth';
$LNG['pa_v_points'] = 'Player with points';
$LNG['pa_v_debris'] = 'Debris from fleets';
$LNG['pa_v_debris_def'] = 'Debris from defence';
$LNG['pa_v_moon'] = 'Moon chance';
$LNG['pa_v_noob'] = 'Beginner protection';
$LNG['pa_v_at_most'] = '%s at most';
$LNG['pa_v_safe'] = 'Protected';
$LNG['pa_v_open'] = 'Can be attacked';
$LNG['pa_v_safe_from'] = 'from players above %s points';
$LNG['pa_v_open_all'] = 'by every player';
$LNG['pa_v_planets'] = 'Planets in the universe';
$LNG['pa_v_size'] = 'Size of colonies';
$LNG['pa_v_fields'] = 'fields';
$LNG['pa_v_colonies'] = 'Colonies per astrophysics level';
$LNG['pa_v_astro'] = 'Astrophysics %s';
$LNG['pa_v_over'] = 'More than 100 % in total: the later events happen less often or never.';
$LNG['pa_v_x_loss'] = 'Fleet loss';
$LNG['pa_v_x_time'] = 'Other flight time';
$LNG['pa_v_x_none'] = 'Nothing';
$LNG['pa_v_daily'] = 'Daily bonus over 30 days in a row';
$LNG['pa_v_day'] = 'Day %s';
$LNG['pa_v_week'] = 'In 7 days';
$LNG['pa_v_month'] = 'In 30 days';
$LNG['pa_v_friend'] = 'Per friend';
$LNG['pa_v_friend_at'] = 'from %s points';
$LNG['pa_v_off'] = 'off';
$LNG['pa_v_d'] = 'd';
$LNG['pa_v_h'] = 'h';
$LNG['pa_v_m'] = 'min';
$LNG['pa_v_s'] = 's';
$LNG['pa_v_p_classic'] = 'Classic';
$LNG['pa_v_p_brisk'] = 'Brisk';
$LNG['pa_v_p_fast'] = 'Fast';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Peaceful';
$LNG['pa_v_p_war'] = 'War';
$LNG['adm_project_home'] = 'Project page';
$LNG['gsc_tab_visits'] = 'Visitors & players';
$LNG['gsc_tab_search'] = 'Google search';
$LNG['gsc_clicks'] = 'Clicks';
$LNG['gsc_shown'] = 'Impressions';
$LNG['gsc_ctr'] = 'Click rate';
$LNG['gsc_place'] = 'Position';
$LNG['gsc_versus'] = 'Compared with the period before';
$LNG['gsc_queries'] = 'Search terms';
$LNG['gsc_query'] = 'Search term';
$LNG['gsc_countries'] = 'Countries';
$LNG['gsc_country'] = 'Country';
$LNG['gsc_devices'] = 'Devices';
$LNG['gsc_device'] = 'Device';
$LNG['gsc_device_desktop'] = 'Computer';
$LNG['gsc_device_mobile'] = 'Phone';
$LNG['gsc_device_tablet'] = 'Tablet';
$LNG['gsc_map_errors'] = 'Errors / warnings';
$LNG['gsc_map_read'] = 'Last read';
$LNG['gsc_setup'] = 'Connect to the Google Search Console';
$LNG['gsc_missing'] = 'The server is missing curl or openssl.';
$LNG['gsc_step1'] = 'Switch on the Search Console API:';
$LNG['gsc_step2'] = 'Create a service account, then a new JSON key under “Keys”:';
$LNG['gsc_step3'] = 'Upload the key file here:';
$LNG['gsc_step4'] = 'Add the e-mail address of the service account as a user (“Restricted” is enough):';
$LNG['gsc_file'] = 'Key file (JSON)';
$LNG['gsc_connect'] = 'Connect';
$LNG['gsc_connected'] = 'Connected.';
$LNG['gsc_disconnect'] = 'Disconnect';
$LNG['gsc_disconnected'] = 'Disconnected.';
$LNG['gsc_not_connected'] = 'The Google Search Console is not connected yet.';
$LNG['gsc_none'] = 'Add this service account as a user in the Search Console:';
$LNG['gsc_open'] = 'Open Search Console';
$LNG['gsc_asof'] = 'As of %s';
$LNG['gsc_site'] = 'Website';
$LNG['gsc_refresh'] = 'Reload';
$LNG['gsc_err_file'] = 'This is not the key file of a service account.';
$LNG['gsc_err_key'] = 'Google does not accept the key.';
$LNG['gsc_err_access'] = 'The service account may not read this website.';
$LNG['gsc_err_api'] = 'The Search Console API is not switched on yet.';
$LNG['gsc_err_limit'] = 'Too many requests, please try again in 15 minutes.';
$LNG['gsc_err_net'] = 'Google cannot be reached right now.';
$LNG['app_title'] = 'Android app';
$LNG['app_package'] = 'Package name';
$LNG['app_prints'] = 'SHA-256 fingerprints';
$LNG['app_prints_info'] = 'One per line: the key from the Play Console (app signing) and your own upload key.';
