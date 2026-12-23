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

// Turkce'ye Ibrahim Senyer tarafindan cevirilmistir. Butun Haklari saklidir (C) 2013
// Copyright (C) 2010-2012 Slaver
// Translated into Turkish by Ibrahim Senyer . All rights reversed (C) 2013
// Copyright (C) 2010-2012 Slaver

// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "RapidFire Ayarları";
$LNG['rf_rapidfire_rules'] = "Rapidfire Kuralları";
$LNG['rf_add_new_rapidfire_rule'] = "Yeni rapidfire kuralı ekle";
$LNG['rf_turn_back_to_default'] = "Varsayılan ayarlara dön";
$LNG['rf_against'] = "Karşı";
$LNG['rf_shoots'] = "Ateş eder";
$LNG['rf_action'] = "İşlem";
$LNG['rf_modify'] = "Düzenle";
$LNG['rf_add_new_rule'] = "Yeni kural ekle";
$LNG['rf_from'] = "Bundan";
$LNG['rf_to'] = "Buna";
$LNG['rf_shoots'] = "Ateş eder";
$LNG['rf_save'] = "Kaydet";
$LNG['rf_err_update_1'] = "Girdiler boş veya hatalı element_id";
$LNG['rf_err_remove_1'] = "Hatalı giriş";
$LNG['rf_err_add_1'] = "Form verileri eksik, girdileri kontrol et";
$LNG['rf_err_add_2'] = "Bu kural zaten mevcut, değiştirmek için düzenleyin";
$LNG['rf_suc_add'] = "Başarıyla eklendi";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Bina Ayarları";
$LNG['gsb_settings'] = "Ayarlar";
$LNG['gsb_add_new_building'] = "Yeni Bina Ekle";
$LNG['gsb_default_settings'] = "Varsayılan Ayarlar [binalar]";
$LNG['gsb_cost_grow_factor'] = "maliyet artış katsayısı";
$LNG['gsb_base_cost_metal'] = "temel metal maliyeti";
$LNG['gsb_base_cost_crystal'] = "temel kristal maliyeti";
$LNG['gsb_base_cost_deu'] = "temel deuterium maliyeti";
$LNG['gsb_base_cost_energy'] = "temel enerji maliyeti";
$LNG['gsb_base_cost_dm'] = "temel DM maliyeti";
$LNG['gsb_modify'] = "Düzenle";

// google auth
$LNG['google_auth_settings'] = "Google Auth Bağlantı Ayarları";
$LNG['google_auth_info'] = "Bu özellik Modüller sayfasından aktif/pasif edilebilir.\n
Google API konsoluna kayıt olun ve Google üzerinden client ve secret ID bilgilerinizi alın.\n
Callback URL adresinizi Google API konsolunda doğru şekilde ayarlayın,\n sayfa her zaman googleAuth olmalı ve mod her zaman callback olmalıdır.\n
API konsolundaki callback URL adresleri, bu formun callback URL adresi ile eşleşmelidir.\n
SSL varsa https kullanın.";
$LNG['google_auth_client_id'] = "Client ID:";
$LNG['google_auth_client_secret'] = "Client Secret:";
$LNG['google_auth_callback_url'] = "Callback URL [ tam link ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Discord Auth Bağlantı Ayarları";

$LNG['discord_auth_info'] = "Bu özellik Modüller sayfasından aktif/pasif hale getirilebilir.\n
Discord Developer Portal üzerinden kayıt olun, bir uygulama oluşturun ve Client ID + Client Secret bilgilerinizi alın.\n
Discord OAuth2 ayarlarında Callback URI adresinizi doğru şekilde tanımlayın,\n sayfa her zaman discordAuth ve mod her zaman callback olmalıdır.\n
ör: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Developer Portal üzerindeki Callback URI, bu formdaki Callback URL ile tamamen aynı olmalıdır.\n
Discord Developer Portal üzerinde scope olarak email seçmeniz yeterlidir.\n
SSL aktif ise https kullanın.";

$LNG['discord_auth_client_id'] = "Client ID:";
$LNG['discord_auth_client_secret'] = "Client Secret:";
$LNG['discord_auth_redirect_url'] = "Yönlendirme URL'si [ tam bağlantı ]";
$LNG['discord_auth_callback_url'] = "Callback URL'si [ tam bağlantı ] [ör: http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Keşifte filo kaybına izin ver";
$LNG['es_allow_fleet_delay'] = "Keşifte filo gecikmesine izin ver";
$LNG['es_allow_fleet_speedup'] = "Keşifte filo hızlanmasına izin ver";
$LNG['es_allow_wars'] = "Keşifte savaşlara izin ver";
$LNG['es_allow_dm_finding'] = "Keşifte karanlık madde bulunmasına izin ver";
$LNG['es_allow_resources_finding'] = "Keşifte kaynak bulunmasına izin ver";
$LNG['es_allow_ships_finding'] = "Keşifte gemi bulunmasına izin ver";
$LNG['es_consider_hold_time'] = "Keşiflerde bekleme süresini dikkate al";
$LNG['es_consider_same_coordinate'] = "Keşiflerde aynı koordinatı dikkate al";
$LNG['es_min_dm_small_event'] = "Min karanlık madde (küçük olay)";
$LNG['es_max_dm_small_event'] = "Max karanlık madde (küçük olay)";
$LNG['es_min_dm_large_event'] = "Min karanlık madde (büyük olay)";
$LNG['es_max_dm_large_event'] = "Max karanlık madde (büyük olay)";
$LNG['es_min_dm_very_large_event'] = "Min karanlık madde (çok büyük olay)";
$LNG['es_max_dm_very_large_event'] = "Max karanlık madde (çok büyük olay)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Oyuncunun saldırı altındayken madenlerden toplamasına izin ver";
$LNG['cm_time'] = "Maden toplama süresi (dakika)";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Taşıma sırasında filoyu doğrudan hareket ettir";
$LNG['rl_price_dm'] = "Taşıma Ücreti (DM)";
$LNG['rl_next_time'] = "Sonraki taşıma süresi (saat)";
$LNG['rl_jump_gate_cd_after_relocate'] = "Taşıma sonrası sıçrama kapısı bekleme süresi (saat)";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Metal (başlangıç)";
$LNG['cs_crystal_start'] = "Kristal (başlangıç)";
$LNG['cs_deuterium_start'] = "Döteryum (başlangıç)";
$LNG['cs_metal_mine_start'] = "Metal Madeni Seviyesi";
$LNG['cs_crystal_mine_start'] = "Kristal Madeni Seviyesi";
$LNG['cs_deuterium_synthesizer_start'] = "Döteryum Madeni Seviyesi";
$LNG['cs_solar_plant_start'] = "Güneş Santrali Seviyesi";
$LNG['cs_fusion_plant_start'] = "Füzyon Santrali Seviyesi";
$LNG['cs_robot_factory_start'] = "Robot Fabrikası Seviyesi";
$LNG['cs_nanite_factory_start'] = "Nanite Fabrikası Seviyesi";
$LNG['cs_shipyard_start'] = "Tersane Seviyesi";
$LNG['cs_metal_storage_start'] = "Metal Deposu Seviyesi";
$LNG['cs_crystal_storage_start'] = "Kristal Deposu Seviyesi";
$LNG['cs_deuterium_tank_start'] = "Döteryum Deposu Seviyesi";
$LNG['cs_research_lab_start'] = "Laboratuvar Seviyesi";
$LNG['cs_terraformer_start'] = "Terraformer Seviyesi";
$LNG['cs_university_start'] = "Üniversite Seviyesi";
$LNG['cs_ally_deposit_start'] = "İttifak Deposu Seviyesi";
$LNG['cs_missile_silo_start'] = "Füze Silosu Seviyesi";
$LNG['cs_small_cargo_start'] = "Küçük Yük Gemisi (adet)";
$LNG['cs_big_cargo_start'] = "Büyük Yük Gemisi (adet)";
$LNG['cs_light_hunter_start'] = "Hafif Avcı (adet)";
$LNG['cs_heavy_hunter_start'] = "Ağır Avcı (adet)";
$LNG['cs_cruiser_start'] = "Kruvazör (adet)";
$LNG['cs_battle_ship_start'] = "Komuta Gemisi (adet)";
$LNG['cs_colony_ship_start'] = "Koloni Gemisi (adet)";
$LNG['cs_recycler_start'] = "Geri Dönüştürücü (adet)";
$LNG['cs_espionage_probe_start'] = "Casus Sondası (adet)";
$LNG['cs_bomber_ship_start'] = "Bombardıman Gemisi (adet)";
$LNG['cs_solar_satellite_start'] = "Güneş Uydusu (adet)";
$LNG['cs_destroyer_start'] = "Destroyer (adet)";
$LNG['cs_death_star_start'] = "Ölüm Yıldızı (adet)";
$LNG['cs_ev_transporter_start'] = "EV Taşıyıcı (adet)";
$LNG['cs_star_crasher_start'] = "Yıldız Parçalayıcı (adet)";
$LNG['cs_dm_ship_start'] = "DM Gemisi (adet)";
$LNG['cs_orbital_station_start'] = "Yörünge İstasyonu (adet)";
$LNG['cs_rocket_launcher_start'] = "Füze Rampası (adet)";
$LNG['cs_light_laser_start'] = "Küçük Lazer (adet)";
$LNG['cs_heavy_laser_start'] = "Büyük Lazer (adet)";
$LNG['cs_gauss_cannon_start'] = "Gauss Topu (adet)";
$LNG['cs_ion_cannon_start'] = "İyon Topu (adet)";
$LNG['cs_plasma_turret_start'] = "Buster Topu (adet)";
$LNG['cs_small_protection_shield_start'] = "Küçük Koruma Kalkanı (adet)";
$LNG['cs_planet_protector_start'] = "Gezegen Koruyucu (adet)";
$LNG['cs_big_protection_shield_start'] = "Büyük Koruma Kalkanı (adet)";
$LNG['cs_graviton_cannon_start'] = "Graviton Topu (adet)";
$LNG['cs_interceptor_misil_start'] = "Önleyici Füze (adet)";
$LNG['cs_interplanetary_misil_start'] = "Gezegenlerarası Füze (adet)";

//------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Sunucu";
$LNG['ad_infos_server_infos'] = "Sunucu Bilgileri";
$LNG['ad_infos_php_version'] = "PHP Sürümü";
$LNG['ad_infos_jason_active'] = "JSON Etkin";
$LNG['ad_infos_bc_math_active'] = "BCMath Aktif";
$LNG['ad_infos_curl_active'] = "cURL Aktif";
$LNG['ad_infos_safe_mode'] = "Güvenli Mod";
$LNG['ad_infos_memory_limit'] = "Bellek Sınırı";
$LNG['ad_infos_mysql_cli_version'] = "MySQL İstemci Sürümü";
$LNG['ad_infos_mysql_server_version'] = "MySQL Sunucu Sürümü";
$LNG['ad_infos_error_log'] = "Hata Günlüğü";
$LNG['ad_infos_timezone'] = "Zaman Dilimi (PHP/CONF/KULLANICI)";
$LNG['ad_infos_db_suhosin'] = "Suhosin";
$LNG['ad_infos_db_version'] = "Veritabanı sürümü";
$LNG['ad_infos_game'] = "Oyun";
$LNG['ad_infos_game_version'] = "Oyun Sürümü";
$LNG['ad_infos_game_address'] = "Oyun Adresi";
$LNG['ad_infos_game_pfad'] = "PFAD Oyunu";
$LNG['ad_infos_browser'] = "Tarayıcı";
$LNG['ad_infos_yes'] = "Evet";
$LNG['ad_infos_no'] = "Hayır";
$LNG['ad_infos_active'] = "Aktif";
$LNG['ad_infos_inactive'] = "Aktif Değil";

//---------------	Genel	------------------------//
$LNG['adm_login'] = 'Giris';
$LNG['adm_username'] = 'Kullanici Adi';
$LNG['adm_password'] = 'Sifre';
$LNG['adm_absenden'] = 'Enter';
$LNG['adm_password_info'] = 'Admin menusu icin sifreni gir';
$LNG['adm_bad_password'] = 'Yanlis Sifre!';
$LNG['404_page'] = 'Bu sayfaya erisim yetkiniz yok!';
$LNG['adm_cp_title'] = 'Administration Panel';
$LNG['adm_cp_index'] = 'Admin Ana Sayfa';
$LNG['mu_moderation_page'] = 'Izinler';
$LNG['mu_universe'] = 'Evren';
$LNG['adm_cp_logout'] = 'Oyuna Geri Don';
$LNG['adm_center'] = 'Yönetim Merkezi';
$LNG['adm_back_to_game'] = 'Oyuna dön';
$LNG['adm_menu_search'] = 'Menüde ara …';
$LNG['adm_grp_overview'] = 'Genel bakış';
$LNG['adm_grp_config'] = 'Oyun ayarları';
$LNG['adm_grp_universe'] = 'Bakım';
$LNG['adm_grp_players'] = 'Oyuncular ve hesaplar';
$LNG['adm_grp_moderation'] = 'Moderasyon';
$LNG['adm_grp_communication'] = 'İletişim';
$LNG['adm_grp_tools'] = 'Araçlar';
$LNG['adm_grp_planets'] = 'Gezegenler ve filolar';
$LNG['adm_grp_server'] = 'Sunucu ve ekip';
$LNG['adm_grp_signin'] = 'Giriş ve kayıt';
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
$LNG['sec_tile_len'] = 'Min. password length';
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
$LNG['chat_adm_whitelist_hint'] = 'all other links become [Link entfernt].';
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
$LNG['adm_dash_status'] = 'Sistem durumu';
$LNG['adm_dash_quick'] = 'Hızlı erişim';
$LNG['adm_dash_project'] = 'Proje ve destek';
$LNG['adm_dash_credits'] = 'Katkıda bulunanlar';
$LNG['adm_dash_players'] = 'Oyuncular';
$LNG['adm_dash_online'] = 'Çevrimiçi';
$LNG['adm_dash_tickets'] = 'Açık talepler';
$LNG['adm_dash_universe'] = 'Evren';
$LNG['mu_disclaimer'] = 'Iletisim';
$LNG['settings_successful'] = "Ayarlar başarıyla değiştirildi!";
$LNG['adm_login_recaptcha_false'] = "Recaptcha Yanlış !";

//	Cesitli
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'Sadece rakam girebilirsiniz!';
$LNG['select_option'] = 'Seciniz ...';

// 	Derece
$LNG['rank_0'] = 'Oyuncu';
$LNG['rank_1'] = 'Moderator';
$LNG['rank_2'] = 'Yonetici';
$LNG['rank_3'] = 'Admin';

// 	Zaman
$LNG['time_days'] = 'Gun';
$LNG['time_hours'] = 'Saat';
$LNG['time_minutes'] = 'Dakika';
$LNG['time_seconds'] = 'Saniye';
//###########################################################//

$LNG['info_information'] = 'Buglari foruma  <a href="%s" target="tracker">ultimateXnova</a><br>yada destek sayfasindan bildirebilirsiniz!';

//---------------	Evet yada Hayir	------------------------//
$LNG['one_is_yes_1'] = 'Evet';
$LNG['one_is_yes_0'] = 'Hayir';

$LNG['one_is_no_1'] = 'Evet';
$LNG['one_is_no_0'] = 'Hayir';
//###########################################################//

//---------------	Butonlar	------------------------//
$LNG['button_submit'] = 'Gonder';
$LNG['button_add'] = 'Ekle';
$LNG['button_delete'] = 'Sil';
$LNG['button_filter'] = 'Filtrele';
$LNG['button_deselect'] = 'Secileni Sil';
$LNG['button_reset'] = 'Temizle';
$LNG['button_des_se'] = 'Hepsi/Hicbiri';
//###########################################################//

//---------------	ID'ler	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'Oyuncu ID';
$LNG['input_id_planet'] = 'Gezegen ID';
$LNG['input_id_moon'] = 'Ay ID';
$LNG['input_id_p_m'] = 'Gezegen yada Ay ID';
$LNG['input_id_ally'] = 'İttifak ID';
//###########################################################//

//---------------	Kaynaklar	------------------------//
$LNG['resources_title'] = 'Hammaddeler';
$LNG['count_res'] = 'Hammadde Miktari';
//###########################################################//

//---------------	Moduller   ------------------------//
$LNG['buildings_title'] = 'Binalar';
$LNG['ships_title'] = 'Gemiler';
$LNG['defenses_title'] = 'Savunma';
$LNG['researchs_title'] = 'Araştırma';
$LNG['officers_title'] = 'Subaylar';
//###########################################################//

//---------------	Sol Menu	------------------------//
$LNG['mu_general'] = '**Genel**';
$LNG['mu_connected'] = 'Online';
$LNG['mu_settings'] = 'Server Ayarlari';
$LNG['mu_improved_game_settings'] = "Gelişmiş Oyun Ayarları";
$LNG['mu_unisettings'] = 'Evren Ayarlari';
$LNG['mu_global_message'] = 'Genel Mesaj';
$LNG['mu_users_settings'] = '**Duzenleme Menusu**';
$LNG['mu_add_delete_resources'] = 'Hesaplari Duzenle';
$LNG['mu_stats_options'] = 'Istatistik Ayarlari';
$LNG['mu_manage_users'] = 'Oyunculari Duzenle';
$LNG['mu_ban_options'] = 'Ceza/Ban Sistemi';
$LNG['mu_moon_options'] = 'Ay Ayarlari';
$LNG['mu_observation'] = '**Oyun Menusu**';
$LNG['mu_flying_fleets'] = 'Filo Hareketleri';
$LNG['mu_user_list'] = 'Oyuncu Listesi';
$LNG['mu_moon_list'] = 'Ay Listesi';
$LNG['mu_mess_list'] = 'Mesaj Listesi';
$LNG['mu_planet_list'] = 'Gezegen Listesi';
$LNG['mu_error_list'] = 'Errors in Data Base';
$LNG['mu_active_planets'] = 'Aktif Gezegenler';
$LNG['mu_tools'] = '**Araclar**';
$LNG['mu_md5_encripter'] = 'MD5 Kodlama';
$LNG['mu_optimize_db'] = 'Veritabani Kontrol';
$LNG['mu_manual_points_update'] = 'Manual Puan';
$LNG['mu_mpu_confirmation'] = 'Mevcur degeleri guncelliyorsunuz, bunu yaparak su an serverdaki guncel aktiviteler hakkinda bilgi sahibi yapar (Bellek kullanimi, SQL, vb.)';
$LNG['mu_search_page'] = 'Gelismis Arama';
$LNG['mu_info_account_page'] = 'Hesap Bilgileri (Yonetici/Moderator)';
$LNG['mu_planets_options'] = 'Gezegen Ayarlari';
$LNG['mu_user_logs'] = 'Admin Log';
$LNG['mu_support'] = 'Destek Bileti';
$LNG['mu_chat'] = 'Chat Ayarlari';
$LNG['mu_module'] = 'Moduller';
$LNG['mu_mod_update'] = 'MOD versiyon kontrolu';
$LNG['mu_fb_options'] = 'Facebook Kayıt';
$LNG['mu_game_info'] = 'Bilgi';
$LNG['mu_vaild_users'] = 'Oyuncu aktiviteleri';
$LNG['mu_news'] = 'Haberler';
$LNG['mu_multiip_page'] = 'Multi IPs';
$LNG['mu_clear_cache'] = 'Bellegi Temizle';
$LNG['mu_verify'] = 'Oyun Indexini Kontrol et';
$LNG['mu_cronjob'] = 'Zamanlanmis Gorevler';
$LNG['mu_logs'] = 'Admin Log';
$LNG['mu_giveaway'] = 'Genel Hediye/Evrene Dagit';
$LNG['mu_disclamer'] = 'Iletisim Ayarlari';
$LNG['mu_dump'] = 'Veritabani Yedekle';
$LNG['mu_colony_settings'] = "Koloni Ayarları";
$LNG['mu_relocate_settings'] = "İskan Ayarları";
$LNG['mu_collect_mines_settings'] = "Maden Toplama Ayarları";
$LNG['mu_bots'] = "Botlar";
$LNG['mu_planet_fields'] = "Gezegen Alanları";
$LNG['mu_expedition_settings'] = "Keşif Ayarları";
$LNG['mu_create_universe'] = "Yeni Evren Oluştur";
$LNG['mu_google_options'] = "Google ile Kayıt";
$LNG['mu_discord_options'] = "Discord ile Kayıt";
$LNG['mu_reset_universe'] = "Evreni Sıfırla";

$LNG['vt_error'] = 'Hasfile dosyasi yok! - Guncelle!';
$LNG['vt_fail'] = 'Degisen Dosyalar';
$LNG['vt_info'] = 'Bu listedeki dosyalar guncellenmis ve orijinalinden farki olan dosyalardir.<br>Eger siz bir degisiklik yapmadiysaniz mutlaka orijinali ile degistirin.';

//###########################################################//
//---------------  Evren ve Server Parametreleri	------------------------//
$LNG['se_server_parameters'] = 'Server Ayarlari';
$LNG['se_evren_parameters'] = 'Evren Ayarlari';
$LNG['se_game_name'] = 'Oyun ismi';
$LNG['se_uni_name'] = 'Evren Ismi';
$LNG['se_lang'] = 'Dil';
$LNG['se_general_speed'] = 'Oyun Hizi';
$LNG['se_energy_speed'] = 'Enerji Faktoru';
$LNG['se_normal_speed'] = 'Normal hiz: 1';
$LNG['se_normal_speed_resoruces'] = 'Normal hiz: 1';
$LNG['se_normal_speed_fleet'] = 'Normal hiz: 1';
$LNG['se_normal_speed_halt'] = 'Normal hiz: 1';
$LNG['se_fleet_speed'] = 'Filo Ucus Hizi';
$LNG['se_resources_producion_speed'] = 'Hammadde Üretim Hizi';
$LNG['se_expedition_speed'] = 'Keşif Hizi';
$LNG['se_forum_link'] = 'Forum Linki';
$LNG['se_server_op_close'] = 'Oyun kapalı mı?';
$LNG['se_server_status_message'] = 'Server offline mesaji';
$LNG['se_server_planet_parameters'] = 'Gezegen Ayarlari';
$LNG['se_initial_fields'] = 'Başlangıç Alani:';
$LNG['se_fields'] = 'Unitelik Alan';
$LNG['se_per_hour'] = 'per hour';
$LNG['se_metal_production'] = 'Metal Ana Gelir';
$LNG['se_crystal_production'] = 'Kristal Ana Gelir';
$LNG['se_deuterium_production'] = 'Deuterium Ana Gelir';
$LNG['se_several_parameters'] = 'Diger Parametreler';
$LNG['se_title_admins_protection'] = 'Bu mod aktif edildiginde admin ve moderatorlere saldiri yapilamaz.';
$LNG['se_admin_protection'] = 'Admin Oyun Korumasi';
$LNG['se_debug_mode'] = 'Hata Ayiklama(Debug) modu';
$LNG['se_save_parameters'] = 'Kaydet';
$LNG['se_configuration_title'] = 'Server Ayarlari';
$LNG['se_server_naame'] = 'Server Ismi';
$LNG['se_cookie_name'] = 'Cerezler';
$LNG['se_cookie_advert'] = 'Eger cerezler (cookie) degistiginde tekrar login olmaniz lazim.<br>Eger birden fazla evreniniz varsa degistirmeniz onerilir.';
$LNG['se_debug_message'] = 'Hata ayiklama(Debug) modu su an yapilan istisare kayitlarini gosteriyor.';
$LNG['se_def_cdr'] = 'Savunmadan cikan harabe';
$LNG['se_ships_cdr'] = 'Filodan cikan harabe';
$LNG['se_def_cdr_message'] = 'Buradan saldirida kaybedilen savunmadan cikan harabe yuzdesini ayarlayabilirsiniz';
$LNG['se_ships_cdr_message'] = 'Buradan saldirida kaybedilen gemilerden cikan harabe yuzdesini ayarlayabilirsiniz';
$LNG['se_noob_protect'] = 'Zayif Oyuncu Korumasi';
$LNG['se_noob_protect2'] = 'Zayif oyuncu koruma puani';
$LNG['se_noob_protect3'] = 'Zayif/Guclu oyuncu puan katsayisi';
$LNG['se_noob_protect_e2'] = 'Buradan oyuncunun kac puana kadar zayif oyuncu olarak gosterildigini ayarlayabilirsiniz';
$LNG['se_noob_protect_e3'] = 'Bu ayarla sadirabildikleriniz : Sizin puan x buradaki katsayi. Ornek olarak x5, bunin anlami eger 1000 puaniniz varsa sadece 5x1000 yani puani 5000\'den az olan oyunculara saldirabilirsiniz, yada,  eger 50.000 puaniniz varsa 50.000/10 = 10.000 ve 50.000x10 =100.000 puanlari arasindaki oyuncularsa savasabilirsiniz.';
$LNG['se_recaptcha_whats'] = 'Guvenlik kodu(RECAPTCHA) nedir?';
$LNG['se_recaptcha_head'] = 'Guvenlik Kodu(RECAPTCHA)';
$LNG['se_recaptcha_desc'] = 'Guvenlik kodu(RECAPTCHA) spam yada botlari sisteminizden korumaya yarayan ucresiz bir servistir.';
$LNG['se_recaptcha_public'] = 'Public Key:';
$LNG['se_recaptcha_private'] = 'Private Key:';
$LNG['se_recaptcha_active'] = 'Guvenlik kodunu(RECAPTCHA) aktif et';
$LNG['se_reg_closed'] = 'Yeni uye kaydi kapali';
$LNG['se_min_build_time'] = 'Min. Yapi/üretim suresi';
$LNG['se_trader_head'] = 'Uzay hurdacisi ayarlari';
$LNG['se_trader_ships'] = 'Hurdaciya verilebilecek gemiler:';
$LNG['se_trader_charge'] = 'Takas Orani:';
$LNG['se_player_settings'] = 'Oyuncu Ayarlari';
$LNG['se_days'] = 'Gun';
$LNG['se_del_oldstuff'] = 'Mesajlari su kadar gun sonra silinecek';
$LNG['se_del_oldstuff_info'] = 'Mesaj ve raporlarin kac gun sonra silinecegini buradan ayarlayabilirsiniz.';
$LNG['se_del_user_manually'] = 'Hesabin silinme suresi';
$LNG['se_del_user_manually_info'] = 'Oyuncu hesabimi sil dediginde, hesabin silinmesi icin gereken gun.';
$LNG['se_del_user_automatic'] = 'Inaktiflerin silinme zamanı';
$LNG['se_del_user_automatic_info'] = 'Inaktif oyuncularin otomatik olarak kac gun sonra silinecegini buradan ayarlayabilirsiniz.';
$LNG['se_del_user_sendmail'] = 'Hatirlatma mesaji';
$LNG['se_del_user_sendmail_info'] = 'Oyuncuya inaktif oldugunu soyleyen mailin gonderilecegi gun';
$LNG['se_sendmail_inactive'] = 'Email uyarilarini aktif et';
$LNG['se_ref'] = 'Referans Linki';
$LNG['se_server_colonisation_config'] = 'Koloni Ayarlari';
$LNG['se_planets_min'] = 'Maksimum koloni sayisi (arastirmalar/subay haric)';
$LNG['se_planets_min_info'] = 'Bu secenekle oyuncunun herhangi bir arastirma olmadan sahip olabilecegi koloni sayisi';
$LNG['se_planets_tech'] = 'Maksimum koloni sayisi (arastirmalar dahil)';
$LNG['se_planets_tech_info'] = 'Bu secenekle oyuncunun arastirmalarin da katkisi ile toplam kac koloniye sahip olabilecegini bulabilirsiniz ';
$LNG['se_planets_officers'] = 'Subay koloni katkisi';
$LNG['se_planets_officers_info'] = 'Subaylardaki kademelerle oyuncuya verilebilecek maksimum koloni sayisi';
$LNG['se_planets_per_tech'] = 'Keşif Arastirmasindan Gelen koloni';
$LNG['se_planets_per_tech_info'] = 'Her kademe keşif arastirmasi secilen kadar gezegenin koloni olarak alinabilmesini saglar';
$LNG['se_ref_active'] = 'Referans linkini aktif et';
$LNG['se_ref_active_info'] = 'Referans linki/davet linki, oyuncuya daha fazla oyuncu ve arkadas davet etme firsati verir. Bu ayni zamanda oyuncuya KM bonusu verir.';
$LNG['se_ref_bonus'] = 'Referans Link bonus';
$LNG['se_ref_bonus_info'] = 'Her davet basina alinabilecek Karanlik Madde miktari.';
$LNG['se_ref_minpoints'] = 'Minimum referans puani ';
$LNG['se_ref_minpoints_info'] = 'Davet edilen oyuncu bu puana eristiginde referansi veren oyuncuya KM aktarilir';
$LNG['se_ref_max_referals'] = 'Maksimum referans sayisi';
$LNG['se_ref_max_referals_info'] = 'Alinabilecek maksimum referans bonus sayisi';
$LNG['se_silo_factor'] = 'Roket silosu';
$LNG['se_silo_factor_info'] = 'Roket silosu faktoru';
$LNG['se_min_build_time_info'] = 'Eger 1 secilirse, nanit, robot, tersane, arastirma kac olursa olsun minimum üretim zamanı 1 saniye olur. Eger 0 secilirse, o zaman hizi etkileyen binalar izin verirse aninda yani 0 saniyede üretim/inşa gerceklesir.';
$LNG['se_news_head'] = 'Duruyu Ayarlari';
$LNG['se_news_active'] = 'Duyurular aktif';
$LNG['se_news_limit'] = 'color, p align=left or right , b, i, u, del gibi HTML kodlari kuulanilabilir';
$LNG['se_news_info'] = 'Eger secili olmazsa, duyurular genel gorunum ekraninda gozukmezler.';
$LNG['se_news'] = 'Duyurular';
$LNG['se_verfiy_mail'] = 'Email aktivasyonu';
$LNG['se_verfiy_mail_info'] = 'Eger bu secenek isaretli olursa, oyuncular kayit olduklarinda maillerine gelen aktivasyon linkinden hesaplarini aktive etmeleri gerekmetedir.';
$LNG['se_smtp'] = 'SMTP Ayarlari';
$LNG['se_smtp_info'] = 'SMTP server ayarlarini girerek ultimateXnova server ile oyuncular arasinda haberlesme SMTP Mail sunucusu tarafindan saglanir.';
$LNG['se_mail_active'] = 'Emaili aktif et?';
$LNG['se_mail_use'] = 'Email versiyonu:';
$LNG['se_mail_sel_0'] = 'Function PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Dosya dizini';
$LNG['se_smtp_host'] = 'Sending Email:';
$LNG['se_smtp_host'] = 'SMTP Host:';
$LNG['se_smtp_host_info'] = 'SMTP server adresiniz.';
$LNG['se_smtp_ssl'] = 'SMTP SSL/TLS :';
$LNG['se_smtp_ssl_1'] = 'Otomatik';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Buradan nasil bir link sectiginizi gorebilirsiniz!';
$LNG['se_smtp_port'] = 'SMTP Portu:';
$LNG['se_smtp_port_info'] = 'SMTP port numarasi. Genelde SMTP port numarasi 25 tir';
$LNG['se_smtp_user'] = 'SMTP Kullanici Adi:';
$LNG['se_smtp_pass'] = 'SMTP Sifresi:';
$LNG['se_smtp_sendmail'] = 'SMTP Gonderen:';
$LNG['se_smtp_sendmail_info'] = 'Email adresinizi giriniz. Gonderen adres ile ayni olmasi sart degik';
$LNG['se_show_not_learned_ships'] = "Henüz öğrenilmemiş gemileri göster";
$LNG['se_show_not_learned_buildings'] = "Henüz öğrenilmemiş binaları göster";
$LNG['se_show_not_learned_tech'] = "Henüz öğrenilmemiş teknolojileri göster";
$LNG['se_show_tech_without_research_center'] = "Araştırma merkezi kurulmadan önce teknolojileri göster";
$LNG['se_show_ships_without_shipyard'] = "Tersane kurulmadan önce gemileri göster";
####FTP AYARLARI -Aktif Degil###
/*
$LNG['se_ftp']							= 'FTP Ayarlari';
$LNG['se_ftp_info']                     = 'System updates system via FTP! This system files actuliza what consuante fifty again, but attention if you have mod s these will be removed.';
$LNG['se_ftp_host']                     = 'FTP server (Example: ftp://o game or game http://o):';
$LNG['se_ftp_user']                     = 'FTP user: (user of the Host)';
$LNG['se_ftp_pass']                     = 'FTP Password: (Password)-Host';
$LNG['se_ftp_dir']                      = 'FTP Game path: (where is saved the game)';
$LNG['se_ftp_dir_info']                 = 'Here inseres the path to your game folder should start with a slash and ending up with a bar!<br>Example:/httpdocs/';
*/
$LNG['se_google'] = 'Google Analytics Ayarlari';
$LNG['se_google_info'] = 'Google Analytics, ziyaretçilerin sitenize nasıl ulaştıkları ve sitenizde ne tip etkinliklerde bulundukları hakkında bilmek istediğiniz herşeyi anlatır';
$LNG['se_google_active'] = 'Aktif/Aktif Degil?';
$LNG['se_google_key'] = 'Google Analytics Key';
$LNG['se_google_key_info'] = 'Analog olarak istatistikleri gormeniz icin kodunuz.  UA-00000000-0 ile baslar';
$LNG['se_ttf_file'] = 'Pfad TTF dosyasi';
$LNG['se_ttf_file_info'] = 'TTF bannerleri Cin yada latin alfebesinde goruntulemek icin gereklidir';
$LNG['se_deuterium_cost_galaxy'] = 'Deterium Maliyeti';
$LNG['se_deuterium_cost_galaxy_info'] = 'Galakside goruntulemek icin gereken deut miktaru (Varsayilan: 10)';
$LNG['se_max_galaxy'] = 'Max. Galaksi';
$LNG['se_max_galaxy_info'] = 'Evrendeki maksimum galaksi miktari';
$LNG['se_max_system'] = 'Max. Gunes Sistemi';
$LNG['se_max_system_info'] = 'Her galaksi basina dusen sistem sayisi';
$LNG['se_max_planets'] = 'Max. Gezegen';
$LNG['se_max_planets_info'] = 'Kolonilestirilebilecek max gezegen sayisi (varsayilan: 15)';
$LNG['se_min_player_planets'] = 'Max Gezegen';
$LNG['se_max_player_planets_info'] = 'keşifsiz max gezegen';
$LNG['se_max_player_planets'] = 'keşifle max gezegen';
$LNG['se_min_player_planets_info'] = 'Maximum number of colonies with the research';
$LNG['se_planet_factor'] = 'Gezegenin Buyuklugu';
$LNG['se_planet_factor_info'] = 'Gezegen alani katsayisi';
$LNG['se_max_elements_build'] = 'Maximum Bina Sayisi';
$LNG['se_max_elements_build_info'] = 'Insaa listesine eklenebilecek max. bina sayisi';
$LNG['se_max_elements_tech'] = 'Max. Araştırma  Sayisi';
$LNG['se_max_elements_tech_info'] = 'Araştırma listesine eklenebilecek max. arastirma sayisi';
$LNG['se_max_elements_ships'] = 'Max. Tersane Uretimi';
$LNG['se_max_elements_ships_info'] = 'Tersane üretim icin verilecek maksimum emir sayisi';
$LNG['se_max_fleet_per_build'] = 'Max. Filo Emri';
$LNG['se_max_fleet_per_build_info'] = 'Her emir basina maksimum uretilebilecek gemi sayisi';
$LNG['se_max_overflow'] = 'Hammadde/Kaynak Uretimi';
$LNG['se_max_overflow_info'] = 'Hammadde/Kaynak Uretimi faktoru';
$LNG['se_moon_factor'] = 'Ay sansi';
$LNG['se_moon_factor_info'] = 'Ay sansi faktoru';
$LNG['se_moon_chance'] = 'Max. Ay cikma ihtimali';
$LNG['se_moon_chance_info'] = 'Max ay cikma yuzdesi';
$LNG['se_darkmatter_cost_trader'] = 'Tuccar bedeli';
$LNG['se_darkmatter_cost_trader_info'] = 'Tuccari kullaniminda oyuncudan alinacak KM miktari';
$LNG['se_factor_university'] = 'Universite faktoru';
$LNG['se_factor_university_info'] = 'Kademe basina universitenin kisaltacagi arastirma suresinin yuzdesi';
$LNG['se_max_fleets_per_acs'] = 'Max. Filo/ittifak saldirisi';
$LNG['se_max_fleets_per_acs_info'] = 'İttifak saldirisina katilacak max. filo sayisi (Varsayilan-16)';
$LNG['se_vmode_min_time'] = 'Tatil Modu';
$LNG['se_vmode_min_time_info'] = 'Oyuncunun tatil suresinde kalabilecegi min. zaman (saniye)';
$LNG['se_gate_wait_time'] = 'Sıçrama Gecidi';
$LNG['se_gate_wait_time_info'] = 'iki sicrama arasinda beklenecek min. zaman(saniye -varsayilan: 3600)';
$LNG['se_metal_start'] = 'Metal Başlangıç';
$LNG['se_metal_start_info'] = 'Oyuncunun oyuna basladigindaki metal miktari';
$LNG['se_crystal_start'] = 'Kristal Başlangıç';
$LNG['se_crystal_start_info'] = 'Oyuncunun oyuna basladigindaki kristal miktari';
$LNG['se_deuterium_start'] = 'Deuterium Başlangıç';
$LNG['se_deuterium_start_info'] = 'Oyuncunun oyuna basladigindaki Deuterium miktari.';
$LNG['se_darkmatter_start'] = 'KM Başlangıç';
$LNG['se_darkmatter_start_info'] = 'Oyuncunun oyuna basladigindaki Karanlik Madde  miktari';
$LNG['se_debris_moon'] = 'Ay harabesini sil';
$LNG['se_debris_moon_info'] = 'Ay olustugu zaman harabe kabolsun mu';
$LNG['se_buildlist'] = 'İnşa/Üretim/Araştırma Listesi';
$LNG['se_timzone'] = 'Zaman Dilimi';
$LNG['se_max_dm_missions'] = 'Ayni anda yapilabilecek KM Araştırma Gorevi';
$LNG['se_alliance_create_min_points'] = 'İttifak kurmak icin gereken min. Puan';
$LNG['se_disclaimer_address'] = 'Adres';
$LNG['se_disclaimer_phone'] = 'Telefon';
$LNG['se_disclaimer_mail'] = 'Email';
$LNG['se_disclaimer_notice'] = 'Daha fazla bilgi';

//###########################################################//

$LNG['cc_cache_clear'] = 'Bellek temizlendi!';

//---------------	Chat Ayarlari	------------------------//

$LNG['ch_socket_chatid_info'] = 'Bu IP chat tanımlarını birbirinden ayırmak icin kullanılır. Aynı server soketini kullanin.';
$LNG['ch_socket_port_info'] = 'Server socket port.';
$LNG['ch_socket_ip_info'] = 'Bu soketin IP adresini mesajın iletilmesi için kullanılır.';
$LNG['ch_socket_host_info'] = 'Alan Server soketi karsi tarafa baglanti icin kullanilir (Server adi bos birakilirsa(NULL) varsayilan ad kullanilir).';
$LNG['ch_socket_chatid'] = 'Socket ID Chat';
$LNG['ch_socket_port'] = 'Socket Port';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Host Soketi';
$LNG['ch_socket_active'] = 'Soket dahil?';
$LNG['ch_socket'] = 'Server Soketi';
$LNG['ch_closed'] = 'Chat\'i kapat';
$LNG['ch_allowchan'] = 'Özel kanallara izin ver';
$LNG['ch_allowmes'] = 'Özel mesaja izin ver';
$LNG['ch_allowcelmes'] = 'Mesaj silmeye izin ver';
$LNG['ch_logmessage'] = 'Log kaydı al';
$LNG['ch_nickchange'] = 'Nick değistirmeye izin ver';
$LNG['ch_botname'] = 'Bot';
$LNG['ch_channelname'] = 'Varsayılan kanal ismi';


//----------------------------------------------------------------------------//

// Facebook App
$LNG['fb_settings'] = 'Facebook Connect Ayarlari';
$LNG['fb_active'] = 'Facebook Connect Aktive Et?';
$LNG['fb_api_key'] = 'Facebook API Key';
$LNG['fb_secrectkey'] = 'Facebook Secret Key';
$LNG['fb_info'] = 'Facebook connect, sitenize Facebook kullanıcılarını kabul etmenizi sağlayan bir arayüz standardıdır. Yapı olarak facebook-uygulamalarına benzer ama biraz daha farklıdır <br> Bunu kullanmak icin Facebook uyesi olmaniz gerekmektedir. Ayrica, bir uygulama gelistirmelisiniz. Bunu <a href="%s" target="_blank"> %s </a> adresinden yapabilirsin.<br> FB Connect icin, email sistemi kurulu olmali! (SMTP Ayarlari)';
$LNG['fb_curl_yes'] = '<span style="color:green">cURL Kurulu!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">cURL Kurulu Degil! Facebook App calismasi icin URL kurulu olmasi gerekmekte!</span>';

//---------------------MODULLER------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'İttifak';
$LNG['modul_39'] = 'Savaş Simülatörü';
$LNG['modul_2'] = 'Binalar';
$LNG['modul_3'] = 'Araştırma ';
$LNG['modul_4'] = 'Üretim - Filo';
$LNG['modul_5'] = 'Bina - Savunma';
$LNG['modul_6'] = 'Arkadaş Listesi';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'KM Bank';
$LNG['modul_9'] = 'Filo';
$LNG['modul_10'] = 'Filo Hareketleri';
$LNG['modul_40'] = 'Filo Kısayolları';
$LNG['modul_11'] = 'Galaksi';
$LNG['modul_12'] = 'Top 100 Savaş';
$LNG['modul_13'] = 'Tüccar';
$LNG['modul_14'] = 'Bilgiler';
$LNG['modul_15'] = 'İmparatorluk';
$LNG['modul_32'] = 'Harabe Toplama';
$LNG['modul_1'] = 'Saldırı';
$LNG['modul_31'] = 'KM Araştırma';
$LNG['modul_30'] = 'Keşif Uçuşu';
$LNG['modul_33'] = 'Durmak';
$LNG['modul_35'] = 'Kolonileştirmek';
$LNG['modul_24'] = 'Casusluk';
$LNG['modul_36'] = 'Konuşlanmak';
$LNG['modul_34'] = 'Nakliye';
$LNG['modul_29'] = 'Yoketmek';
$LNG['modul_42'] = 'İttifak Saldırısı';
$LNG['modul_16'] = 'Duyurular';
$LNG['modul_17'] = 'Notlar';
$LNG['modul_18'] = 'Subaylar';
$LNG['modul_19'] = 'Radar';
$LNG['modul_20'] = 'Oyuncu Profili';
$LNG['modul_21'] = 'Banlılar';
$LNG['modul_22'] = 'Rekorlar';
$LNG['modul_23'] = 'Hammadde';
$LNG['modul_38'] = 'Hurdacı';
$LNG['modul_25'] = 'İstatistikler';
$LNG['modul_37'] = 'İstatistik banneri';
$LNG['modul_26'] = 'Ara';
$LNG['modul_27'] = 'Destek/Ticket';
$LNG['modul_28'] = 'Teknoloji';
$LNG['modul_41'] = 'Facebook';
$LNG['modul_45'] = "Evren Bilgisi";
$LNG['mod_module'] = 'Modüller';
$LNG['mod_info'] = 'Oyundaki Modüller';
$LNG['mod_active'] = 'Şu an Aktif';
$LNG['mod_deactive'] = 'Şu an İnaktif';
$LNG['mod_change_active'] = 'Aktif et';
$LNG['mod_change_deactive'] = 'İnaktif Et';

//----------------------------------------------------------------------------//
//---------------	Istatistik Ayarlari	------------------------//
$LNG['cs_title'] = 'Istatistikler';
$LNG['cs_point_per_resources_used'] = '1 puan icin gereken maden miktari';
$LNG['cs_resources'] = 'hammadde';
$LNG['cs_users_per_block'] = 'Blok basina kullanici (min. 10)';
$LNG['cs_time_between_updates'] = 'Guncelleme zaman araligi';
$LNG['cs_minutes'] = 'once';
$LNG['cs_points_to_zero'] = '"0" Puan (istatistiklerde gozuksun mu)';
$LNG['cs_access_lvl'] = 'Yetki Seviyesi';
$LNG['cs_save_changes'] = 'Kaydet';
$LNG['cs_timeact_1'] = 'Son guncelleme:';
$LNG['cs_yes'] = 'Evet';
$LNG['cs_no'] = 'Hayir';
$LNG['cs_no_view'] = 'Adminleri listeleme';

//----------------------------------------------------------------------------//
// Oyun Indexi
$LNG['vt_head'] = 'Oyun dosyalari kontrolu';
$LNG['vt_filephp'] = 'PHP Dosyalari';
$LNG['vt_filetpl'] = 'Sablon Dosyalari';
$LNG['vt_filecss'] = 'CSS dosyalari';
$LNG['vt_filejs'] = 'Java Script dosyalari';
$LNG['vt_fileimg'] = 'Resim Dosyalari';
$LNG['vt_filehtaccess'] = 'HTACESS Dosyasi';
$LNG['vt_all'] = 'Butun Dosyalar';
$LNG['vt_fileok'] = 'Dosyalar Tamam';
$LNG['vt_filefail'] = 'Degismis Dosyalar';
$LNG['vt_filenew'] = 'Yeni Dosya';
$LNG['vt_fileerror'] = 'Hata';
$LNG['vt_loadfile'] = 'Dosya listesi yukleniyor';

//----------------------------------------------------------------------------//
//Zamanlanmis Gorevler
$LNG['cronName_referral'] = 'Referans Bonusu';
$LNG['cronName_statistic'] = 'Istatistikler';
$LNG['cronName_daily'] = 'Gunluk Gorevler';
$LNG['cronName_cleaner'] = 'Eski Veriyi Sil';
$LNG['cronName_inactive'] = 'Inaktifleri Sil';
$LNG['cronName_tracking'] = 'Global Server Istatistik Guncellemesi';
$LNG['cronName_databasedump'] = 'Database backup';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'İsim';
$LNG['cronjob_min'] = 'Dakika';
$LNG['cronjob_hours'] = 'Saat';
$LNG['cronjob_dom'] = 'Gun';
$LNG['cronjob_month'] = 'Ay';
$LNG['cronjob_dow'] = 'Hangi Gun';
$LNG['cronjob_class'] = 'class';
$LNG['cronjob_nextTime'] = 'Bir Sonraki';
$LNG['cronjob_inActive'] = 'Aktif';
$LNG['cronjob_lock'] = 'Kilitli';
$LNG['cronjob_edit'] = 'Duzenle';
$LNG['cronjob_delete'] = 'Sil';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Yeni Gorev Olustur';

$LNG['cronjob_desc'] = 'Burada gorev icin gerekli ayar ve zamanlamalar var. Ancak butun sartlar yerine getirilirse zamanlanmis gorev calisir.';
$LNG['cronjob_desc_name'] = 'Gorev icin herhangi bir isim seciniz.';
$LNG['cronjob_desc_class'] = 'Goreci calistiracak class dosyasi.  mesela Includes/classes/cronjobs/foo.class.php  "foo" mutlaka eklenmelli.';

$LNG['cronjob_error_name'] = 'İsim girilmedi!';
$LNG['cronjob_error_min'] = 'Dakika Girilmedi!';
$LNG['cronjob_error_hours'] = 'Saat girilmedi!';
$LNG['cronjob_error_month'] = 'Ay girilmedi!';
$LNG['cronjob_error_dow'] = 'Hangi Gunler Girilmedi!';
$LNG['cronjob_error_dom'] = 'Gun Girilmedi!';
$LNG['cronjob_error_class'] = 'class girilmedi!';
$LNG['cronjob_error_filenotfound'] = 'dosya bulunamadi: ';
$LNG['cronjob_selectall'] = 'Hepsini sec';

$LNG['cronjob_lock'] = 'Kilitli';
$LNG['cronjob_is_lock'] = 'Evet';
$LNG['cronjob_is_unlock'] = 'Hayir';

$LNG['cronjob_inactive'] = 'Evet';
$LNG['cronjob_active'] = 'Hayir';

//----------------------------------------------------------------------------//
//---------------	Sil/Olustur	------------------------//
$LNG['new_creator_title'] = 'Olustur';
$LNG['new_creator_title_u'] = 'Kullanici Olustur';
$LNG['new_creator_title_p'] = 'Gezegen Olustur';
$LNG['new_creator_title_l'] = 'Ay Olustur';
$LNG['new_creator_coor'] = 'Koordinatlar';
$LNG['new_creator_go_back'] = '[ Menuye Geri Don ]';
$LNG['new_creator_refresh'] = '[ Yenile ]';
$LNG['uni_reg'] = 'Evren';
$LNG['user_reg'] = 'İsim';
$LNG['pass_reg'] = 'Sifre';
$LNG['pass2_reg'] = 'Sifre (tekrar)';
$LNG['email_reg'] = 'Email';
$LNG['email2_reg'] = 'Email (tekrar)';
$LNG['lang_reg'] = 'Dil';

//	Oyuncu
$LNG['new_title'] = 'Yeni Oyuncu Olustur';
$LNG['new_user_success'] = 'Oyuncu basari ile kaydedildi!';
$LNG['new_add_user'] = 'Yeni oyuncu ekle';
$LNG['new_range'] = 'Sira';
$LNG['new_coord'] = 'Koordinatlar';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Sifre';
$LNG['new_name'] = 'İsim';

//	Gezegen
$LNG['po_galaxy'] = 'Galaksi';
$LNG['po_system'] = 'Sistem';
$LNG['po_planet'] = 'Gezegen';
$LNG['po_colony'] = 'Koloni';
$LNG['po_fields_max'] = 'Alan';
$LNG['po_coor_1'] = 'Koordinat';
$LNG['po_add_planet'] = 'Koloni Ekle';
$LNG['po_name_planet'] = 'Gezegen Adi';
$LNG['po_complete_all'] = 'Hata: Girilen veriler eksik yada zaten sistemde var!';
$LNG['po_complete_all2'] = 'Koordinat hatasi!';
$LNG['po_complete_succes'] = 'Oyuncu basari ile kaydedildi';

//	AY
$LNG['mo_moon_added'] = 'Ay basariyla eklendi!';
$LNG['mo_moon_unavaible'] = 'Gezegenin mevcut ayi var zaten!';
$LNG['mo_moon_random'] = 'Rastgele';
$LNG['mo_planet_doesnt_exist'] = 'Boyle bir oyuncu yok!';
$LNG['mo_moon_name'] = 'Ay ismi';
$LNG['mo_moon'] = 'Ay';
$LNG['mo_diameter'] = 'Genislik';
$LNG['mo_fields_avaibles'] = 'Alan';
$LNG['po_add_moon'] = 'Ay Ekle';
//###########################################################//
//---------------	Hesabi Duzenle	------------------------//
// Menu
$LNG['ad_forgiven_id'] = 'Mutlaka ID girmelsiniz!';
$LNG['ad_back_to_menu'] = 'Ana Menuye Don';
$LNG['ad_editor_title'] = 'Duzenleme Menusu';
$LNG['ad_editor_buildings'] = 'Binalar';
$LNG['ad_editor_ships'] = 'Gemiler';
$LNG['ad_editor_defenses'] = 'Savunma';
$LNG['ad_editor_researchs'] = 'Araştırma';
$LNG['ad_editor_officers'] = 'Subaylar';
$LNG['ad_editor_personal'] = 'Üye Duzenle';
$LNG['ad_editor_planets'] = 'Gezegen & AY';
$LNG['ad_editor_resources'] = 'Hammadde';
$LNG['ad_editor_alliances'] = 'İttifak';
$LNG['ad_editor_authlevels'] = 'Izinler';

$LNG['ad_add_not_exist'] = 'Boyle bir ID yok!';

//	Araştırma
$LNG['ad_add_tech_success'] = 'Araştırma basariyla eklendi!';
$LNG['ad_delete_tech_success'] = 'Araştırma basariyla silindi!';
$LNG['ad_research_title'] = 'Araştırma';
$LNG['ad_research'] = 'Araştırma Teknigi';

//	Subaylar
$LNG['ad_offi_title'] = 'Subaylar';
$LNG['ad_offi'] = 'Subay';
$LNG['ad_add_offi_success'] = 'Subaylar basariyla eklendi!';
$LNG['ad_delete_offi_success'] = 'Subaylar basariyla silindi!';

//	Hammadde & KM
$LNG['ad_add_res_sucess'] = 'Kaynaklar basariyla eklendi!';
$LNG['ad_delete_res_sucess'] = 'Kaynaklar basariyla silindi!';
$LNG['ad_main_title'] = 'Kaynaklar ve Teknolojiler';

//	Gemiler
$LNG['ad_ships_title'] = 'Gemiler';
$LNG['ad_ships'] = 'Gemi Adi';
$LNG['ad_add_ships_sucess'] = 'Gemi sayisi basariyla guncellendi!';
$LNG['ad_delete_ships_sucess'] = 'Gemi sayisi basariyla guncellendi!';

//	Savunma
$LNG['ad_defenses_title'] = 'Savunma';
$LNG['ad_defenses'] = 'Savunma Unitesi';
$LNG['ad_add_defenses_success'] = 'Savunma uniteleri basariyla guncellendi!';
$LNG['ad_delete_defenses_success'] = 'Savunma uniteleri basariyla guncellendi!';

//	Binalar
$LNG['ad_buildings_title'] = 'Binalar';
$LNG['ad_buildings'] = 'Bina';
$LNG['ad_planet_id'] = 'Gezegen yada AY ID';
$LNG['ad_levels'] = 'Kademe';
$LNG['ad_count'] = 'Kademe/Miktar';
$LNG['ad_add_build_success'] = 'Binalar basariyla guncellendi!!';
$LNG['ad_delete_build_success'] = 'Binalar basariyla guncellendi!';

// Kisisel Bilgiler
$LNG['ad_personal_title'] = 'Üye Duzenle';
$LNG['ad_personal_name'] = 'İsim';
$LNG['ad_personal_email'] = 'Email';
$LNG['ad_personal_email2'] = 'Email (tekrar)';
$LNG['ad_personal_pass'] = 'Sifre';
$LNG['ad_personal_succes'] = 'Ayarlar Kaydedildi';
$LNG['ad_personal_vacat'] = 'Tatil Modu';

//	İttifak
$LNG['ad_ally_title'] = 'İttifak Duzenle';
$LNG['ad_ally_change_id'] = 'İttifak ID değiştir';
$LNG['ad_ally_name'] = 'İttifak Adi';
$LNG['ad_ally_tag'] = 'İttifak Tag';
$LNG['ad_ally_text1'] = 'Herkese Acik Metin';
$LNG['ad_ally_text2'] = 'İttifak ici Metin';
$LNG['ad_ally_text3'] = 'Başvuru Metni';
$LNG['ad_ally_delete'] = 'Ittifagi Sil';
$LNG['ad_ally_delete_u'] = 'Üye Sil';
$LNG['ad_ally_user_id'] = '(ID Giriniz)';
$LNG['ad_ally_succes'] = 'Basariyla Tamamlandi';
$LNG['ad_ally_not_exist3'] = 'Bu kullanici bu ittifakta degil';
$LNG['ad_ally_not_exist'] = 'Boyle bir ittifak yok!';
$LNG['ad_ally_not_exist2'] = 'Boyle bir uye yok!';

//	Gezegen & AY
$LNG['ad_pla_title'] = 'Gezegen ve Aylar';
$LNG['ad_pla_edit_name'] = 'İsim';
$LNG['ad_pla_change_id'] = 'Gezegen ID değiştir';
$LNG['ad_pla_edit_diameter'] = 'Genislik Değiştir';
$LNG['ad_pla_edit_fields'] = 'Alani Değiştir';
$LNG['ad_pla_delete_b'] = 'Butun binalari sil';
$LNG['ad_pla_delete_s'] = 'Butun gemileri sil';
$LNG['ad_pla_delete_d'] = 'Butun savunmayi sil';
$LNG['ad_pla_delete_hd'] = 'Tersane üretim listesini sil';
$LNG['ad_pla_delete_cb'] = 'Insaa üretim listesini sil';
$LNG['ad_pla_delete_planet'] = 'Gezegeni sil';
$LNG['ad_pla_title_a'] = 'Gezegende ay varsa, ismi degistirelebilsin mi';
$LNG['ad_pla_title_l'] = 'Eger gezegende ay varsa, mevcut gezegenle beraber ay da tasinir';
$LNG['ad_pla_change_p'] = 'Koordinatlar';
$LNG['ad_pla_change_pp'] = 'Koordinatlari degistirmek icin tiklayiniz';
$LNG['ad_pla_succes'] = 'Degisiklikler basariyla tamamlandi';
$LNG['ad_pla_error_planets'] = 'Aylarin koordinatlari tek basina degismez';
$LNG['ad_pla_error_user'] = 'Boyle bir oyuncu yok!';
$LNG['ad_pla_error_planets2'] = 'Boyle bir gezegen yok';
$LNG['ad_pla_error_planets3'] = 'Koordinatlarda mevcut gezegen var!';
$LNG['ad_pla_error_planets4'] = 'Eger gezegende ay varsa modifiye edemezsiniz!';
$LNG['ad_pla_error_planets5'] = 'Ayni koordinatlarda baska gezegen var';
$LNG['ad_pla_delete_planet_s'] = 'Gezegen basari ile silindi';

//###########################################################//
//---------------	Ceza/Ban Paneli	------------------------//
$LNG['bo_the_player'] = 'Oyuncu ';
$LNG['bo_the_player2'] = 'Oyuncu';
$LNG['bo_banned'] = ' Basariyla Banlandi';
$LNG['bo_unbanned'] = ' Ban/Ceza Basariyla kaldirildi';  //[Sperre aufgehoben?]
$LNG['bo_username'] = 'Oyuncu Ismi';
$LNG['bo_vacaations'] = 'Tatil Modu';
$LNG['bo_reason'] = 'Ban/Ceza Nedeni';
$LNG['bo_time'] = 'Ispat';
$LNG['bo_vacation_mode'] = 'Tatil Modu';
$LNG['bo_ban_player'] = 'Ceza Ver/Kaldir';
$LNG['bo_unban_player'] = 'Cezali Listesi';
$LNG['bo_user_doesnt_exist'] = 'Boyle bir oyuncu yok!';
$LNG['bo_user_select'] = 'Sec ...';
$LNG['bo_select_title'] = 'İsim Seciniz.... ';
$LNG['bo_suspended_panel'] = 'Cezalilar';
$LNG['bo_bbb_go_back'] = '[Geri]';
$LNG['bo_bbb_go_act'] = '[Yenile]';
$LNG['bo_permanent'] = 'Hesabi Kapat';
$LNG['bo_bbb_title_1'] = 'Ceza Sistemi';
$LNG['bo_bbb_title_2'] = 'Bitis Tarihi';
$LNG['bo_bbb_title_3'] = 'Ceza Sistemi • Bu oyuncu kilitli';
$LNG['bo_bbb_title_4'] = '';
$LNG['bo_bbb_title_5'] = 'Kilitli';
$LNG['bo_bbb_title_6'] = 'Son guncelleme tarihi';
$LNG['bo_characters_1'] = 'Kalan Karakter';
$LNG['bo_characters_suus'] = 'Kapali';
$LNG['bo_order_username'] = '[Isme gore sirala]';
$LNG['bo_order_id'] = '[ID ye gore sirala]';
$LNG['bo_order_banned'] = '[Cezalilari sirala]';
$LNG['bo_total_users'] = 'Toplam Oyuncu : ';
$LNG['bo_total_banneds'] = 'Cezali Oyuncu : ';
$LNG['bo_ban'] = 'Banla';
$LNG['bo_unban'] = 'Bani Kaldir';
//###########################################################//
//----------------------------------------------------------------------------//
// Genel Hediye/Dagit
$LNG['ga_success'] = 'Basariyla hesaplara eklendi!';
$LNG['ga_selectplanettype'] = 'Gezegen Seciniz!';
$LNG['ga_definetarget'] = 'Gonderilecekler';
$LNG['ga_planettypes'] = 'Gezegen Turu';
$LNG['ga_homecoordinates'] = 'Sadece Ana gezegenlere';
$LNG['ga_no_inactives'] = 'Sadece aktif oyuncular<br>(i)(I) Inaktif oyunculara gonderme';

//----------------------------------------------------------------------------//
// Online
//----------------------------------------------------------------------------//

//----------------------------------------------------------------------------//
//Destek Bileti
//----------------------------------------------------------------------------//

//----------------------------------------------------------------------------//
//Oyuncu Aktiviteleri
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Oyuncu Ismi';
$LNG['ap_datum'] = 'Tarih';
$LNG['ap_email'] = 'Email';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Aktif Et';
$LNG['ap_status'] = 'Durum';
$LNG['ap_del'] = 'Sil';
$LNG['ap_sicher'] = 'Eminmisiniz?';
$LNG['ap_entfernen'] = 'Silinecek!';
$LNG['ap_insgesamt'] = 'Genel';
$LNG['ap_nicht_aktivierte'] = 'Oyuncu tarafindan onaylanmadi';
$LNG['ap_nicht_aktivierte_user'] = 'Oyuncu aktif edilmedi';
//----------------------------------------------------------------------------//
//	Filo Hareketleri
$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = "Gorev";
$LNG['ff_starttime'] = "Başlangıç Zamani";
$LNG['ff_ships'] = "Gemiler";
$LNG['ff_startuser'] = "Gonderen";
$LNG['ff_startplanet'] = "Başlangıç Koordinati";
$LNG['ff_arrivaltime'] = "Varis Zamani";
$LNG['ff_targetuser'] = "Hedef";
$LNG['ff_targetplanet'] = "Hedef Gezegen";
$LNG['ff_endtime'] = "Geri Donus Zamani";
$LNG['ff_holdtime'] = "Durma Zamani";
$LNG['ff_del'] = "Sil";
$LNG['ff_lock'] = "Blockla";
$LNG['ff_unlock'] = "Blogu Kaldir";
$LNG['ff_no_fleets'] = "Mevcut filo hareketi yok";

//###########################################################//
// Duyurular
$LNG['nws_news'] = 'Duyurular';
$LNG['nws_head_create'] = 'Yeni Duyuru Olustur';
$LNG['nws_head_edit'] = 'Su an %s adli duyurudasiniz';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Baslik';
$LNG['nws_date'] = 'Tarih';
$LNG['nws_from'] = 'Gonderen';
$LNG['nws_del'] = 'Sil';
$LNG['nws_confirm'] = '%s baslikli mesaji silmek istediginize eminmisiniz?';
$LNG['nws_create'] = 'Yeni Duyuru Olustur';
$LNG['nws_total'] = 'Toplam %d duyuru mevcut';
$LNG['nws_content'] = 'Icerik';
//###########################################################//

//---------------	Gelismis Arama	------------------------//
$LNG['se_no_data'] = "Veri bulunamadi";
$LNG['se_intro'] = 'Aramak istediginiz kelime(opsiyonel)';
$LNG['se_users'] = 'Uyeler';
$LNG['se_planets'] = 'Gezegen';
$LNG['se_moons'] = 'Ay';
$LNG['se_allys'] = 'İttifak';
$LNG['se_suspended'] = 'Cezali';
$LNG['se_vacations'] = 'Tatil';
$LNG['se_authlevels'] = 'Yonetici';
$LNG['se_inactives'] = 'Inaktif';
$LNG['se_planets_act'] = 'Actif Gezegen';
$LNG['se_type_typee'] = 'Tur';
$LNG['se_type_all'] = 'Normal Arama';
$LNG['se_type_exact'] = 'Tam metin Arama';
$LNG['se_type_last'] = 'ile baslayan';
$LNG['se_type_first'] = 'metin icinde bulunan';
$LNG['se_search'] = 'Ara';
$LNG['se_name'] = 'İsim';
$LNG['se_id_owner'] = 'ID';
$LNG['se_galaxy'] = 'Galaksi';
$LNG['se_system'] = 'Sistem';
$LNG['se_planet'] = 'Gezegen';
$LNG['se_tag'] = 'TAG';
$LNG['se_email'] = 'E-mail';
$LNG['se_auth'] = 'Position';
$LNG['se_activity'] = 'Son aktivite';
$LNG['se_ban'] = 'Cezali?';
$LNG['se_vacat'] = 'Tatil Modu?';
$LNG['se_ban_reason'] = 'Ceza Nedeni';
$LNG['se_ban_time'] = 'suspended';
$LNG['se_ban_limit'] = 'Up';
$LNG['se_ban_author'] = 'Cezayi Veren';
$LNG['se_search_title'] = 'Gelismis Arama';
$LNG['se_order_list_now'] = 'Sirala';
$LNG['se_input_name'] = 'İsim';
$LNG['se_input_g'] = 'Galaksi';
$LNG['se_input_s'] = 'Sistem';
$LNG['se_input_p'] = 'Gezegen';
$LNG['se_input_inacti'] = 'Inaktiflik';
$LNG['se_input_submit'] = 'Sirala';
$LNG['se_input_authlevel'] = 'Yetki';
$LNG['se_input_email'] = 'E-mail';
$LNG['se_input_time'] = 'Zaman';
$LNG['se_input_longer'] = 'Zaman';
$LNG['se_input_authlevel'] = 'Yetki';
$LNG['se_input_prop'] = 'Owner';
$LNG['se_input_asc'] = 'Artan';
$LNG['se_input_desc'] = 'Azalan';
$LNG['se_input_activity'] = 'Activity';
$LNG['se_input_register'] = 'Kayıt';
$LNG['se_input_members'] = 'No. Members';
$LNG['se_input_members2'] = 'Uyeler';
$LNG['se_input_have_moon'] = 'Ay varmi?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Su anda ';
$LNG['se_input_inact'] = 'inaktif/ler';
$LNG['se_input_susss'] = 'Cezali';
$LNG['se_input_admm'] = 'admin/en';
$LNG['se_input_allyy'] = 'İttifak/lar';
$LNG['se_input_planett'] = 'Gezegen/ler';
$LNG['se_input_moonn'] = 'Ay/lar';
$LNG['se_input_userss'] = 'Kullanici/lar';
$LNG['se_input_vacatii'] = 'oyuncu/lar tatilde';
$LNG['se_input_connect'] = 'oyuncu/lar online';
$LNG['se_input_act_pla'] = 'gezegen/ler Actif';
$LNG['se_filter_title'] = 'Filtrele';
$LNG['se_search_in'] = 'Ara';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limit';
$LNG['se_pagees'] = 'Sayfa';
$LNG['se_time_of_page'] = 'Page created in';
$LNG['se_expand'] = 'Genislet';
$LNG['se_contrac'] = 'Geri Al';
$LNG['se__next'] = 'Sonraki';
$LNG['se__before'] = 'Onceki';
$LNG['se_search_info'] = 'Ara';
$LNG['se_asc_desc'] = 'ART / AZA';
$LNG['se_search_order'] = 'Sirala';
$LNG['se_search_edit'] = 'Duzenle';
$LNG['se_delete_succes_p'] = 'Basariyla silindi';
$LNG['se_confirm_planet'] = 'Secilen gezegen (ana gezegen olsun olmasin) tamamen silinecek. Eminmisiniz?. Gezegen Adi:';
//----------------------------------------------------------------------------//
//----------------------------------------------------------------------------//
//---------------	MD5 Kodlama	------------------------//
$LNG['et_md5_encripter'] = 'MD5 Kodlama';
$LNG['et_pass'] = 'Sifre (eger girmek isterseniz)';
$LNG['et_result'] = 'Kodlama sonucu';
$LNG['et_encript'] = 'Kod olustur';
//----------------------------------------------------------------------------//
//---------------	   Mesajlar  	------------------------//
$LNG['ml_message_list'] = 'Mesaj listesi';
$LNG['ml_type_submit'] = 'Tamam';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Kimden';
$LNG['ml_receiver'] = 'Kime';
$LNG['ml_date'] = 'Tarih';
$LNG['ml_type'] = 'Mesaj Turu';
$LNG['ml_subject'] = 'Konu';
$LNG['ml_date_range'] = 'Periyot';
$LNG['ml_page'] = 'Sayfa';
//###########################################################//

// SQL-Dumper
$LNG['du_header'] = 'Veritabani Yedekle';
$LNG['du_submit'] = 'Tamam';
$LNG['du_select_all_tables'] = 'Butun Tablolar';
$LNG['du_choose_tables'] = 'Tablo Sec';
$LNG['du_success'] = 'Basariyla yedeklendi! Dosya Adi: %s';
$LNG['du_not_tables_selected'] = 'Lutfen yedeklemek istediginiz tabloyu seciniz!';
//----------------------------------------------------------------------------//
//---------------	Genel Mesaj	------------------------//
$LNG['ma_message_sended'] = 'Your message has been sent!';
$LNG['ma_subject_needed'] = 'You must add the subject!';
$LNG['ma_send_global_message'] = 'Genel Mesaj Gonder';
$LNG['ma_subject'] = 'Konu';
$LNG['ma_characters'] = 'karakter';
$LNG['ma_none'] = 'Genel Duyuru';
$LNG['ma_message'] = 'Mesaj';
$LNG['ma_mode'] = 'Iletisim Metodu';
$LNG['ma_all'] = 'Hepsi';
$LNG['ma_modes'] = $array = [
    "Game"      => "Game",
    "Mail"      => "Mail",
    "Game&Mail" => "Game&Mail"];
//###########################################################//
//---------------	Moderator Ayarlari	------------------------//
//	Izinler
$LNG['mod_title'] = 'Admin Yetkileri';
$LNG['mod_range'] = 'Yetki Duzeyi';
$LNG['mod_power_view'] = 'Gozlem Yetkisi';
$LNG['mod_power_edit'] = 'Yetkiyi Duzenle';
$LNG['mod_power_config'] = 'Ayar Yetkileri';
$LNG['mod_power_tools'] = 'Araclarla ilgili yetkiler';
$LNG['mod_power_loog'] = 'Log Yetkileri';

//	Yetki Seviyeleri
$LNG['ad_authlevel_title'] = 'Yetkiler';
$LNG['ad_authlevel_name'] = 'İsim';
$LNG['ad_authlevel_auth'] = 'Yetki';
$LNG['ad_authlevel_succes'] = 'Yetki seviyesi basariyla degistirildi';
$LNG['ad_authlevel_error'] = 'Bu yetki sizde var zaten!';
$LNG['ad_authlevel_error_2'] = 'Sadece tek uye seciniz!';
$LNG['ad_authlevel_error_3'] = 'Oyunun sahibini buradan degistirebilirsiniz!';
$LNG['ad_authlevel_insert_id'] = 'Enter ID manually (optional)';
$LNG['ad_authlevel_aa'] = '[Adminleri listele]';
$LNG['ad_authlevel_oo'] = '[Operatorleri listele]';
$LNG['ad_authlevel_mm'] = '[Moderatorleri listele]';
$LNG['ad_authlevel_jj'] = '[Oyunculari listele]';
$LNG['ad_authlevel_tt'] = '[Hepsini Listele]';

//###########################################################//

//---------------	Hata Listesi	------------------------//
$LNG['er_errors'] = 'Hatalar';
$LNG['er_error_list'] = 'Hata Listesi';
$LNG['er_dlte_all'] = 'Hepsini Sil';
$LNG['er_type'] = 'Tur';
$LNG['er_data'] = 'Tarih';
//###########################################################//

//---------------	Oyuncu Listesi	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Silmek istediginize eminmisiniz?';
//###########################################################//

//---------------	Evreni Yeniden Baslat	------------------------//
$LNG['re_reset_universe'] = 'Ayarlari Sifirla';
$LNG['re_player_and_planets'] = 'Oyuncu ve Gezegenler';
$LNG['re_reset_player'] = 'Butun oyunculari sil';
$LNG['re_reset_planets'] = 'Butun Gezegenleri sil';
$LNG['re_reset_universe_confirmation'] = 'OK dedikten sonra veritabanindan tablolar haric butun veriler silinecek. Bunu yaptiktan sonra geri alma sansiniz yok. Sadece eger elinizde veritabaninin yedegi varsa onu tekrar yukleyebilirsiniz!';
$LNG['re_defenses_and_ships'] = 'Savunma ve Tersane';
$LNG['re_defenses'] = 'Savunmalari sil';
$LNG['re_ships'] = 'Filolari sil';
$LNG['re_reset_hangar'] = 'Üretim emri verilen(listedeki) gemi ve savunmalari sil';
$LNG['re_buldings'] = 'Binalar';
$LNG['re_buildings_pl'] = 'Binalari Sil';
$LNG['re_buildings_lu'] = 'Ay binalarini sil';
$LNG['re_reset_buldings'] = 'Insaa emri verilen binalari sil';
$LNG['re_inve_ofis'] = 'Araştırma ve Subaylar';
$LNG['re_ofici'] = 'Subaylari Sil';
$LNG['re_investigations'] = 'Arastirmalari Sil';
$LNG['re_reset_invest'] = 'Araştırma listesini sil';
$LNG['re_resources'] = 'Kaynaklar';
$LNG['re_resources_dark'] = 'Karanlik Madde Sil';
$LNG['re_resources_met_cry'] = 'Hammaddeler sil (Metal/Kristal/Deuterium)';
$LNG['re_general'] = 'Genel';
$LNG['re_reset_moons'] = 'Butun Aylari Sil';
$LNG['re_reset_notes'] = 'Butun Notlari Sil';
$LNG['re_reset_rw'] = 'Butun Savas Raporlarini Sil';
$LNG['re_reset_buddies'] = 'Arkadas Listelerini Sil';
$LNG['re_reset_allys'] = 'İttifak Listelerini Sil';
$LNG['re_reset_fleets'] = 'Havadaki butun filolari sil';
$LNG['re_reset_errors'] = 'Butun Hata Mesajlarini Sil';
$LNG['re_reset_banned'] = 'Ban/Cezalari Sil';
$LNG['re_reset_messages'] = 'Butun Mesajlari Sil';
$LNG['re_reset_statpoints'] = 'Istatistikleri Sil';
$LNG['re_reset_all'] = 'BUTUN EVRENI SIFIRLA(Hepsi)';
$LNG['re_reset_excess'] = 'Islem basariyla tamamlandi!';
//###########################################################//

// Multi IP
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Oyuncu';
$LNG['mip_known'] = 'Onay?';

// Admin Log
$LNG['log_log'] = 'Kayıt';
$LNG['log_menu'] = 'Kayıt Menusu';
$LNG['log_admin'] = 'Administrator';
$LNG['log_time'] = 'Tarih';
$LNG['log_target_user'] = 'Degisiklik Olan';
$LNG['log_target_planet'] = 'Degisiklik Olan';
$LNG['log_target_universe'] = 'Degisiklik Olan';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Bak';
$LNG['log_info'] = 'Bilgi';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Once';
$LNG['log_new'] = 'Sonra';
$LNG['log_player'] = 'Degisiklik yapilan oyuncu';
$LNG['log_planet'] = 'Degisiklik yapilan gezegen';
$LNG['log_settings'] = 'Degisiklik yapilan ayar';
$LNG['log_cat'] = 'Kategori seciniz:';
$LNG['log_no_data'] = 'Herhangi bir kayit yok!';
$LNG['log_ssettings'] = 'Oyun Ayarlari';
$LNG['log_usettings'] = 'Evren Ayarlari';
$LNG['log_statsettings'] = 'Istatistik Ayarlari';
$LNG['log_chatsettings'] = 'Chat Ayarlari';
$LNG['log_uni_short'] = 'Evren';
$LNG['log_universe'] = 'Evren';
$LNG['log_present'] = 'Genel Dagitim';
$LNG['log_disclamersettings'] = 'Iletisim';

//###########################################################//
//---------------	Ana Sayfa	------------------------//
$LNG['ow_title'] = 'ultimateXnova - En yeni gelistirilmis uzay strateji Oyunu!';
$LNG['ow_donate'] = 'Kodu Gelistirenlere Bagis';
$LNG['ow_welcome_text'] = 'En populer online MMORPG oyununa hosgeldiniz!';
$LNG['ow_overview'] = 'Kontrol';
$LNG['ow_support'] = 'Destek';
$LNG['ow_credits'] = 'Katkida Bulunanlar';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Proje Lideri';
$LNG['ow_translator'] = 'Ceviri';
$LNG['ow_special_thanks'] = 'Özel Tesekkur';
$LNG['ow_file_detected'] = ' %s adli dosya saptandi. Guvenlik nedeniyle dosyayi silin yada adini degistirin';
$LNG['ow_config_file_writable'] = 'config.php su an yazilabilir, duzenlenebilir yada silinebilir!Lutfen 440 moduna getiriniz (salt okunur).';
$LNG['ow_database_errors'] = 'Veritabaninda hatalar mevcut. <a href="ErrorPage.php">Hatalari Goster</a>';
$LNG['ow_smtp_errors'] = 'SMTP ayarlari kontrol ediliyor! -Su an mail gonderemezsiniz!';
$LNG['ow_dir_not_writable'] = '/%s klasorune yazilamaz!';
$LNG['ow_none'] = 'Mevcut Uyari Yok';
$LNG['ow_news'] = 'Son Haberler';
$LNG['ow_updates'] = 'Son Guncellemeler';
$LNG['ow_developers'] = 'Kod Gelistiricileri';

//###########################################################//

//---------------	Veritabani Dogrulama	------------------------//
$LNG['sb_top_memory'] = 'Maksimum kullanılan hafıza: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Script sonu kullanılan hafıza: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Script başlangıcı kullanılan hafıza: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'İstatistikler %s saniyede güncellendi<br>';
$LNG['sb_stats_updated'] = 'istatistikler güncellendi.<br><br>';
$LNG['sb_sql_counts'] = 'SQL sorgu sayısı: %d';

//###########################################################//

//---------------	Hesap Bilgileri	------------------------//
$LNG['ac_user_id_required'] = 'Bir oyuncu secmelisiniz!';
$LNG['ac_select_one_id'] = 'Sadece bir oyuncu seciniz!';
$LNG['ac_no_character'] = 'Sadece rakam girebilirsiniz!';
$LNG['ac_select_id_num'] = 'Manuel olarak ID gir (opsiyonel)';
$LNG['ac_select_username'] = 'Oyuncu Sec';
$LNG['ac_username_doesnt'] = 'Boyle bir oyuncu yok!';
$LNG['ac_title'] = 'Hesap Bilgileri';
$LNG['ac_title_entry'] = 'Detaylar';
$LNG['ac_more'] = '(daha fazlasi)';
$LNG['ac_no_ally'] = 'İttifak Yok';
$LNG['ac_moon'] = 'Ay';
$LNG['ac_enter_user_id'] = 'Oyuncu seciniz';
$LNG['ac_minimize_maximize'] = 'Minimize/Maximize';
$LNG['ac_account_data'] = 'Hesap Bilgileri';
$LNG['ac_name'] = 'İsim';
$LNG['ac_checkip_title'] = 'IP adresini kontrol et';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Kalici Email';
$LNG['ac_auth_level'] = 'Seviye';
$LNG['ac_on_vacation'] = 'Tatil?';
$LNG['ac_banned'] = 'ceza?';
$LNG['ac_alliance'] = 'ittifak';
$LNG['ac_reg_ip'] = 'IP kaydi';
$LNG['ac_last_ip'] = 'Son baglandigi IP';
$LNG['ac_home_planet_id'] = 'Ana Gezegen ID';
$LNG['ac_home_planet_coord'] = 'Ana gezegen koordinatlari';
$LNG['ac_user_system'] = 'Oyuncu Sistemi';
$LNG['ac_detailed_planet_moon_info'] = 'Gezegen ve Ay detaylari';
$LNG['ac_id_names_coords'] = 'ID, İsim ve Koordinatlar';
$LNG['ac_coords'] = 'Koordinatlar';
$LNG['ac_diameter'] = 'Genislik';
$LNG['ac_fields'] = 'Alan';
$LNG['ac_temperature'] = 'Sicaklik';
$LNG['ac_officers_research'] = 'Araştırma';
$LNG['ac_recent_destroyed_planets'] = 'Son zamalarda yokedilmis gezegen';
$LNG['ac_no_moons'] = 'Bu oyuncunun AY yok';
$LNG['ac_total_points'] = 'Toplam : ';
$LNG['ac_points_count'] = 'Puan | Hesap';
$LNG['ac_ranking'] = 'Siralama';
$LNG['ac_see_ranking'] = 'Istatistiklere Bakiniz';
$LNG['ac_ally_ranking'] = 'İttifak istatistikkleri';
$LNG['ac_user_ranking'] = 'Oyuncu Istatistikleri';
$LNG['ac_register_time'] = 'Kayıt Tarihi';
$LNG['ac_register_ally_time'] = 'İttifak olusturma tarihi';
$LNG['ac_act_time'] = 'Son aktivite';
$LNG['ac_info_ally'] = 'İttifak Bilgileri';
$LNG['ac_leader'] = 'Kurucu';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'İsim';
$LNG['ac_ext_text'] = 'Herkeze Acik Metin';
$LNG['ac_int_text'] = 'İttifak Ici Metin';
$LNG['ac_sol_text'] = 'Başvuru Metni';
$LNG['ac_image'] = 'İttifak Logosu';
$LNG['ac_ally_web'] = 'Anlasma';
$LNG['ac_total_members'] = 'Üye Sayisi';
$LNG['ac_no_text_ext'] = 'İttifak, herkeze acik metin girmemis';
$LNG['ac_no_text_int'] = 'ittifak, ittifak ici metin girmemis';
$LNG['ac_no_text_sol'] = 'İttifak, basvuru metni girmemis';
$LNG['ac_no_img'] = 'Ittifagin logosu yok';
$LNG['ac_no_web'] = 'Ittifagin web sayfasi yok';
$LNG['ac_view_image'] = 'Logoyu yeni pencerede gor';
$LNG['ac_view_image2'] = 'logoyu gor';
$LNG['ac_view_text_ext'] = 'Herkeze acik metni goster';
$LNG['ac_view_text_int'] = 'İttifak ici metni goster';
$LNG['ac_view_text_sol'] = 'Başvuru metnini goster';
$LNG['ac_moons_no'] = '(AY YOK)';
$LNG['ac_urlnow'] = 'URL:';
$LNG['ac_time_destroyed'] = 'Yokedilen toplam';
$LNG['ac_is_not_destroyed'] = '(Son zamanlarda yokedilmeis gezegen yok)';
$LNG['ac_no_alliance'] = '(ITTIFAK YOK)';
$LNG['ac_ali_text_11'] = 'Herkese acik metin';
$LNG['ac_ali_text_22'] = 'ittifak ici metin';
$LNG['ac_ali_text_33'] = 'Başvuru metni';
$LNG['ac_ali_logo_11'] = 'İttifak Logoso';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Cezalari Gor';
$LNG['ac_suspended_time'] = 'Cezali';
$LNG['ac_suspended_longer'] = 'Bitis';
$LNG['ac_suspended_reason'] = 'Nedeni';
$LNG['ac_suspended_autor'] = 'Cezayi Veren';
$LNG['ac_note_k'] = '<table><tr><th width=10%>T+</th><th>Trilyondan fazla</th></tr><tr><th width=10%>T</th><th>1 Trilyon Civari</th></tr><tr><th width=10%>B</th><th>Asagi Yukari 1 Milyar</th></tr><tr><th width=10%>M</th><th>Asagi Yukari 1 Milyon </th></tr><tr><th width=10%>K</th><th>Asagi Yukari 1000</th></tr></table>';
$LNG['ac_leyend'] = '[ Bilgiler ]';
$LNG['ac_no_rank_level'] = 'Bilgiyi gormek icin yeterli yetkiniz yok';
//###########################################################//
//-----------------------------------------------------------------------------//
// Kullanici Tablosu
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'İsim';
$LNG['se_search_users_2'] = 'E-mail';
$LNG['se_search_users_3'] = 'Son Aktivite';
$LNG['se_search_users_4'] = 'Kayıt Tarihi';
$LNG['se_search_users_5'] = 'Ultimate IP';
$LNG['se_search_users_6'] = 'Yetki';
$LNG['se_search_users_7'] = 'Ceza?';
$LNG['se_search_users_8'] = 'Tatil?';

// Gezegen tablosu
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'İsim';
$LNG['se_search_planets_2'] = "Gezegen";
$LNG['se_search_planets_3'] = "Son aktivite";
$LNG['se_search_planets_4'] = "Galaksi";
$LNG['se_search_planets_5'] = "Sistem";
$LNG['se_search_planets_6'] = "Gezegen";
$LNG['se_search_planets_7'] = "Ay?";

// Ban/Ceza Tablosu
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'İsim';
$LNG['se_search_banned_2'] = "Başlangıç";
$LNG['se_search_banned_3'] = "Bitis";
$LNG['se_search_banned_4'] = "Sebep";
$LNG['se_search_banned_5'] = "Cezayi Veren";

// İttifak Tablosu
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'İsim';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Administrator";
$LNG['se_search_alliance_4'] = "Olusturma Tarihi";
$LNG['se_search_alliance_5'] = "Üye Sayisi";
//###########################################################//

// Hizli Duzenle

$LNG['qe_send'] = 'Gonder';
$LNG['qe_reset'] = 'Yeniden Baslat';
$LNG['qe_build'] = 'Binalar';
$LNG['qe_tech'] = 'Araştırma';
$LNG['qe_officers'] = 'Subaylar';
$LNG['qe_fleet'] = 'Filo';
$LNG['qe_defensive'] = 'Savunma';
$LNG['qe_resources'] = 'Kaynaklar';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Kullanici adi';
$LNG['qe_planetname'] = 'Gezegen';
$LNG['qe_level'] = 'Kademe';
$LNG['qe_count'] = 'Uygun';
$LNG['qe_input'] = 'Duzenle';
$LNG['qe_edit_planet_sucess'] = 'Gezegen %s [%d:%d:%d] basariyla duzenlendi!';
$LNG['qe_edit_player_sucess'] = 'Oyuncu %s (ID: %d) basariyla duzenlendi!';
$LNG['qe_info'] = 'Bilgi';
$LNG['qe_owner'] = 'Oyuncu';
$LNG['qe_fields'] = 'Alan';
$LNG['qe_password'] = 'Sifre';
$LNG['qe_coords'] = 'Koordinatlar';
$LNG['qe_hpcoords'] = 'Ana Gezegen';
$LNG['qe_temp'] = 'Sicaklik';
$LNG['qe_change'] = 'Değiştir';
$LNG['qe_authattack'] = 'Admin korumasi';
$LNG['qe_submit'] = 'Gonder';
$LNG['qe_resetr'] = 'Sifirla';
$LNG['qe_allowmulti'] = 'Multi IP ye izin ver';
$LNG['qe_name'] = 'Birim';
$LNG['qe_debris'] = "Enkaz";
$LNG['qe_err_planet_not_found'] = "Gezegen bulunamadı, hatalı gezegen ID.";
$LNG['qe_err_user_not_found'] = "Gezegen (ID: %s) hiçbir kullanıcıya ait değil, veritabanından kaldırmayı değerlendirin.";

// MOD Kontrolu

$LNG['mvc_title'] = 'Baslik';
$LNG['mvc_author'] = 'Yapan';
$LNG['mvc_version'] = 'Versiyon';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'Yeni guncelleme var!';
$LNG['mvc_update_no'] = 'Mod guncellendi!';
$LNG['mvc_update_version'] = 'Guncel';
$LNG['mvc_update_date'] = 'Guncelleme tarihi';
$LNG['mvc_announcement'] = 'Duyurular';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Aciklama';

// Ana Evren
$LNG['uvs_id'] = 'Evren ismi';
$LNG['uvs_name'] = 'İsim';
$LNG['uvs_speeds'] = 'Hiz Faktorleri (G/F/R/E)'; // (Oyun/Filo/Hammadde/Keşif)
$LNG['uvs_speeds_full'] = 'Hiz Faktorleri (Game/Fleet/Resource/Expedition)';// (Oyun/Filo/Hammadde/Keşif)
$LNG['uvs_players'] = 'Oyuncular';
$LNG['uvs_inactive'] = 'Inaktif';
$LNG['uvs_open'] = 'Durum';
$LNG['uvs_export'] = 'Export';
$LNG['uvs_delete'] = 'Sil';
$LNG['uvs_actions'] = 'Aksiyon';
$LNG['uvs_on'] = 'Acik';
$LNG['uvs_off'] = 'kapali';
$LNG['uvs_new'] = 'Evren ekle';
$LNG['uvs_planets'] = 'Gezeegnler';
$LNG['uvs_upload'] = 'Upload';
$LNG['uvs_error'] = 'Hata: Dosya yuklenemedi';
$LNG['uvs_reload'] = 'Yeniden yukleniyor.. ';
$LNG['uvs_back'] = 'Geri';

// Guncelleme
$LNG['up_weiter'] = 'Sonraki';
$LNG['up_kein_update'] = 'Yeni guncelleme yok';
$LNG['up_ok_update'] = 'Guncellendi';
$LNG['up_error_update'] = 'Hata - Dosya yuklemek mumkun degil';
$LNG['up_delete_file'] = 'Basariyla silindi';
$LNG['up_error_delete_file'] = 'Hata - Dosya silmek mumkun degil';
$LNG['up_update_ok_rev'] = 'Bir sonraki surume kadar guncellendi :';
$LNG['up_download_patch_files'] = 'Yamayi indir';
$LNG['up_aktuelle_updates'] = 'Guncel updateler';
$LNG['up_momentane_version'] = 'Guncel versiyon';
$LNG['up_alte_updates'] = 'Eski updateler';
$LNG['up_revision'] = 'Revizyon';
$LNG['up_add'] = 'Eklendi:';
$LNG['up_edit'] = 'Duzenlendi:';
$LNG['up_del'] = 'Silindi:';
$LNG['up_submit'] = 'Gonder';
$LNG['up_version'] = 'Versiyon';
$LNG['up_chmod_error'] = "Dosyayi degistirme yetkisi yok : \n\n";
$LNG['up_need_curl'] = 'Hata: CURL girilmemis.<br> ultimateXnova guncellemeleri icin cURL girmelisiniz';
$LNG['up_no_xml_ext'] = 'Hata: XML Parser girilmemis.<br>ultimateXnova server otomatik bakim icin XML Parser girmelisiniz.';
$LNG['up_offline'] = 'Sunucuyla baglanti kurulamadi';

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

// ---- translations added 2026-12 ----
$LNG['es_factors'] = 'Çarpanlar';
$LNG['es_factor_resources'] = 'Oyuncunun alacağı hammadde çarpanı (1 = Standart, 2 = İki katı, 0.5 = Yarısı)';
$LNG['es_factor_ships'] = 'Oyuncunun alacağı gemi çarpanı (1 = Standart, 2 = İki katı, 0.5 = Yarısı)';
$LNG['es_probabilities'] = 'Olasılıklar';
$LNG['es_chances_percent_resources'] = 'Hammadde bulma şansı (Yüzde)';
$LNG['es_chances_percent_darkmatter'] = 'Karanlık madde bulma şansı (Yüzde)';
$LNG['es_chances_percent_ships'] = 'Gemi bulma şansı (Yüzde)';
$LNG['es_chances_percent_pirates'] = 'Korsanlarla karşılaşma şansı (Yüzde)';
$LNG['es_darkmatter_yield'] = 'Karanlık madde verimi';
$LNG['ad_infos_title'] = 'Bilgi';
$LNG['ad_infos_copy'] = 'Hata raporu için kopyala';
$LNG['ad_infos_copied'] = 'Kopyalandı';
$LNG['ad_infos_ext'] = 'Eklentiler';
$LNG['ml_deleted'] = 'Mesaj silindi';
$LNG['ma_modes'][0] = 'Oyun';
$LNG['ma_modes'][1] = 'E-posta';
$LNG['ma_modes'][2] = 'Oyun ve E-posta';
$LNG['se_storage_producion_speed'] = 'Hammadde deposu çarpanı';
$LNG['se_ftp'] = 'FTP yapılandırması';
$LNG['se_ftp_info'] = 'Sistem FTP üzerinden güncellenir! Bu işlem sistem dosyalarını yeniden günceller; ancak dikkat, mod kullanıyorsan bunlar kaldırılır.';
$LNG['se_ftp_host'] = 'FTP sunucusu (Örnek: ftp://oyun veya http://oyun):';
$LNG['se_ftp_user'] = 'FTP kullanıcısı: (sunucunun kullanıcısı)';
$LNG['se_ftp_pass'] = 'FTP şifresi: (sunucu şifresi)';
$LNG['se_ftp_dir'] = 'FTP oyun yolu: (oyunun kayıtlı olduğu yer)';
$LNG['se_ftp_dir_info'] = 'Buraya oyun klasörünün yolunu gir; eğik çizgiyle başlamalı ve eğik çizgiyle bitmelidir!<br>Örnek:/httpdocs/';
$LNG['se_messages'] = 'Mesajlar';
$LNG['se_message_delete_behavior'] = 'Mesaj silme davranışı';
$LNG['se_message_delete_behavior_0'] = 'Mesajları doğrudan sil';
$LNG['se_message_delete_behavior_1'] = 'Mesajları bir süre sonra sil';
$LNG['se_message_delete_days'] = 'Silinen mesajları x gün sonra temizle.';
$LNG['se_daily_bonus_dm'] = 'Giriş bonusu: günlük karanlık madde (0 = kapalı)';
$LNG['se_daily_bonus_streak_dm'] = 'Giriş bonusu: art arda her gün için ek';
$LNG['se_daily_bonus_streak_max'] = 'Giriş bonusu: serinin sayıldığı son gün';
$LNG['se_disclaimerAddress'] = 'Adres';
$LNG['se_disclaimerPhone'] = 'Telefon numarası';
$LNG['se_disclaimerMail'] = 'E-posta adresi';
$LNG['se_disclaimerNotice'] = 'Ek bilgiler';
$LNG['se_disclaimerName'] = 'Ad / şirket (hukuki biçimiyle)';
$LNG['se_disclaimerResponsible'] = '§ 18 (2) MStV uyarınca sorumlu (ad ve adres, boş = yukarıdakiyle aynı)';
$LNG['se_disclaimerRegister'] = 'Sicil kaydı (mahkeme ve numara, varsa)';
$LNG['se_disclaimerVat'] = 'KDV numarası (varsa)';
$LNG['an_menu'] = 'İstatistikler ve ziyaretçiler';
$LNG['an_title'] = 'İstatistikler ve ziyaretçiler';
$LNG['an_range'] = 'Dönem';
$LNG['an_days'] = 'gün';
$LNG['an_visitors_today'] = 'Bugünkü ziyaretçiler';
$LNG['an_visitors_range'] = 'Dönemdeki ziyaretçiler';
$LNG['an_mobile_share'] = 'Mobil payı';
$LNG['an_online_now'] = 'Çevrimiçi (15 dk)';
$LNG['an_dau'] = 'Bugün aktif oyuncular';
$LNG['an_wau'] = '7 günde aktif';
$LNG['an_mau'] = '30 günde aktif';
$LNG['an_regs_range'] = 'Kayıtlar';
$LNG['an_active_share'] = 'Aktif oyuncular (30 gün)';
$LNG['an_chart_visits'] = 'Herkese açık sayfaların ziyaretleri';
$LNG['an_chart_players'] = 'Oyuncu etkinliği';
$LNG['an_uniques'] = 'Ziyaretçiler';
$LNG['an_views'] = 'Görüntülemeler';
$LNG['an_active'] = 'Aktif oyuncular';
$LNG['an_regs'] = 'Kayıtlar';
$LNG['an_top'] = 'En aktif oyuncular';
$LNG['an_player'] = 'Oyuncu';
$LNG['an_days_active'] = 'Aktif günler';
$LNG['an_points'] = 'Puan';
$LNG['an_last'] = 'Son çevrimiçi';
$LNG['an_weekdays'] = 'Haftanın günlerine göre etkinlik';
$LNG['an_pages'] = 'Sayfalar';
$LNG['an_page'] = 'Sayfa';
$LNG['an_refs'] = 'Kaynaklar';
$LNG['an_source'] = 'Kaynak';
$LNG['an_empty'] = 'Bu dönemde henüz veri yok.';
$LNG['an_no_refs'] = 'Henüz başka sitelerden ziyaretçi yok.';
$LNG['an_privacy'] = 'Çerez yok, IP adresi saklanmaz. Botlar sayılmaz.';
$LNG['an_page_index'] = 'Başlangıç sayfası';
$LNG['an_page_register'] = 'Kayıt';
$LNG['an_page_news'] = 'Haberler';
$LNG['an_page_rules'] = 'Kurallar';
$LNG['an_page_battleHall'] = 'Şöhret salonu';
$LNG['an_page_disclaimer'] = 'Künye';
$LNG['an_page_privacy'] = 'Gizlilik';
$LNG['adm_unis_title'] = 'Evrenler';
$LNG['adm_unis_saved'] = 'İsimler kaydedildi.';
$LNG['adm_unis_name'] = 'İsim';
$LNG['adm_unis_players'] = 'Oyuncular';
$LNG['adm_unis_active'] = 'Aktif (7 gün)';
$LNG['adm_unis_state'] = 'Durum';
$LNG['adm_unis_open'] = 'Açık';
$LNG['adm_unis_closed'] = 'Kapalı';
$LNG['adm_unis_main'] = 'Ana';
$LNG['adm_unis_settings'] = 'Ayarlar';
$LNG['adm_unis_save'] = 'İsimleri kaydet';
$LNG['adm_unis_create_q'] = 'Gerçekten yeni bir evren oluşturulsun mu?';
$LNG['se_search_all'] = 'Tüm alanlar';
$LNG['se_search_placeholder'] = 'İsim, e-posta, ID veya IP …';
$LNG['sp_admin_answer'] = '%s tarafından %s için yanıt<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Destek Talebi #%d';
$LNG['sp_answer_message'] = '#%d numaralı destek talebine bir yanıt var!';
$LNG['sp_admin_closed'] = '%s, %s destek talebini kapattı';
$LNG['sp_admin_open'] = '%s, %s destek talebini yeniden açtı';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Görev - TİCARET';
$LNG['modul_46'] = 'Görev - TRANSFER';
$LNG['modul_47'] = 'Sunucu Bilgisi';
$LNG['modul_48'] = 'Saldırı Uyarısı';
$LNG['modul_49'] = 'İskan';
$LNG['modul_50'] = 'Otomatik Keşif';
$LNG['modul_51'] = 'Madenleri Topla';
$LNG['modul_52'] = 'Uçuş Simülatörü';
$LNG['modul_53'] = 'Yenilikler';
$LNG['modul_54'] = 'Giriş - Haberler';
$LNG['modul_55'] = 'Giriş - Ekran Görüntüleri';
$LNG['modul_56'] = 'Giriş - Ban Listesi';
$LNG['modul_57'] = 'Giriş - Savaş Salonu';
$LNG['modul_58'] = 'Giriş - Künye';
$LNG['modul_59'] = 'Kimlik Doğrulama - Google';
$LNG['modul_60'] = 'Kimlik Doğrulama - Discord';
$LNG['modul_61'] = 'Sorular Sayfası';
$LNG['modul_62'] = 'Gezegen Seçici';
$LNG['modul_63'] = 'Enkaz Bul';
$LNG['modul_64'] = 'Pazar';
$LNG['supp_header'] = 'Destek sistemi';
$LNG['supp_header_g'] = 'Kapalı Talepler';
$LNG['ticket_id'] = 'Destek ID';
$LNG['subject'] = 'Konu';
$LNG['status'] = 'Durum';
$LNG['ticket_posted'] = 'Talep tarihi';
$LNG['ticket_new'] = 'Yeni Talep';
$LNG['input_text'] = 'Açıklama:';
$LNG['answer_new'] = 'Yanıt yaz:';
$LNG['text'] = 'Ayrıntılar';
$LNG['message_a'] = 'Mesaj durumu:';
$LNG['sendit_a'] = 'Mesaj gönderildi.';
$LNG['message_t'] = 'Talep durumu:';
$LNG['supp_send'] = 'Gönder';
$LNG['sendit_t'] = 'Talep gönderildi.';
$LNG['close_t'] = 'Talep kapatıldı.';
$LNG['sendit_error'] = 'Hata:';
$LNG['sendit_error_msg'] = 'Bir şey girmeyi unuttun!';
$LNG['supp_admin_system'] = 'Yönetim paneli desteği';
$LNG['close_ticket'] = 'Talep Kapatıldı';
$LNG['open_ticket'] = 'Açık Talep';
$LNG['player'] = 'Oyuncu';
$LNG['supp_ticket_close'] = 'Talep kapatıldı';
$LNG['supp_close'] = 'Kapalı';
$LNG['supp_open'] = 'Açık';
$LNG['supp_admin_answer'] = 'Yönetici yanıtı';
$LNG['supp_player_write'] = '%s, %s tarihinde yazdı';
$LNG['supp_player_answer'] = 'Oyuncu yanıtı';
$LNG['theme_adm_login'] = 'Giriş ve başlangıç sayfası';
$LNG['theme_adm_login_same'] = 'Evrenle aynı renk';
$LNG['theme_adm_bg_3d'] = '3D uzay';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Bilgisayar kontrolündeki oyuncu';
$LNG['se_bot_count'] = '(%d tanesi bot)';
$LNG['bot_col_stance'] = 'Tutum';
$LNG['bot_stance_aggressive'] = 'Saldırgan';
$LNG['bot_stance_neutral'] = 'Tarafsız';
$LNG['bot_stance_passive'] = 'Pasif';
$LNG['nws_scope'] = 'Görünürlük';
$LNG['nws_scope_both'] = 'Herkese açık ve oyunda';
$LNG['nws_scope_public'] = 'Herkese açık';
$LNG['nws_scope_ingame'] = 'Oyunda';
$LNG['nws_style'] = 'Tasarım';
$LNG['nws_style_default'] = 'Varsayılan';
$LNG['nws_style_info'] = 'Bilgi';
$LNG['nws_style_warn'] = 'Uyarı';
$LNG['nws_style_alert'] = 'Alarm';
$LNG['nws_on_login'] = 'Giriş sayfasının önünde göster';
$LNG['news_cat_general'] = 'Genel';
$LNG['news_cat_update'] = 'Güncelleme';
$LNG['news_cat_event'] = 'Etkinlik';
$LNG['news_cat_maintenance'] = 'Bakım';
$LNG['news_cat_community'] = 'Topluluk';
$LNG['nws_category'] = 'Kategori';
$LNG['nws_lang_add'] = 'Dil ekle';
$LNG['nws_lang_base'] = 'Ana dil';
$LNG['nws_ed_bold'] = 'Kalın';
$LNG['nws_ed_italic'] = 'İtalik';
$LNG['nws_ed_underline'] = 'Altı çizili';
$LNG['nws_ed_strike'] = 'Üstü çizili';
$LNG['nws_ed_heading'] = 'Başlık';
$LNG['nws_ed_paragraph'] = 'Paragraf';
$LNG['nws_ed_ul'] = 'Madde işaretli liste';
$LNG['nws_ed_ol'] = 'Numaralı liste';
$LNG['nws_ed_quote'] = 'Alıntı';
$LNG['nws_ed_link'] = 'Bağlantı ekle';
$LNG['nws_ed_unlink'] = 'Bağlantıyı kaldır';
$LNG['nws_ed_clear'] = 'Biçimlendirmeyi temizle';
$LNG['nws_ed_url'] = 'Bağlantı adresi';
