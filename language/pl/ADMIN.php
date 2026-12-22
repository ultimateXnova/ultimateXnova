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

// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "Ustawienia RapidFire";
$LNG['rf_rapidfire_rules'] = "Zasady Rapidfire";
$LNG['rf_add_new_rapidfire_rule'] = "Dodaj nową zasadę rapidfire";
$LNG['rf_turn_back_to_default'] = "Przywróć ustawienia domyślne";
$LNG['rf_against'] = "Przeciwko";
$LNG['rf_shoots'] = "Strzela";
$LNG['rf_action'] = "Akcja";
$LNG['rf_modify'] = "Edytuj";
$LNG['rf_add_new_rule'] = "Dodaj nową zasadę";
$LNG['rf_from'] = "Od";
$LNG['rf_to'] = "Do";
$LNG['rf_shoots'] = "Strzela";
$LNG['rf_save'] = "Zapisz";
$LNG['rf_err_update_1'] = "Pola są puste lub nieprawidłowe element_id";
$LNG['rf_err_remove_1'] = "Nieprawidłowe dane";
$LNG['rf_err_add_1'] = "Brak danych z formularza, sprawdź pola";
$LNG['rf_err_add_2'] = "Ta zasada już istnieje, edytuj jeśli chcesz zmienić";
$LNG['rf_suc_add'] = "Dodano pomyślnie";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Ustawienia Budynków";
$LNG['gsb_settings'] = "Ustawienia";
$LNG['gsb_add_new_building'] = "Dodaj Nowy Budynek";
$LNG['gsb_default_settings'] = "Ustawienia Domyślne [budynki]";
$LNG['gsb_cost_grow_factor'] = "współczynnik wzrostu kosztów";
$LNG['gsb_base_cost_metal'] = "bazowy koszt metal";
$LNG['gsb_base_cost_crystal'] = "bazowy koszt kryształ";
$LNG['gsb_base_cost_deu'] = "bazowy koszt deuter";
$LNG['gsb_base_cost_energy'] = "bazowy koszt energia";
$LNG['gsb_base_cost_dm'] = "bazowy koszt DM";
$LNG['gsb_modify'] = "Modyfikuj";

// google auth
$LNG['google_auth_settings'] = "Ustawienia połączenia Google Auth";
$LNG['google_auth_info'] = "Ta funkcja może być włączana/wyłączana na stronie Modułów.\n
Zarejestruj się w konsoli Google API i pobierz swoje identyfikatory klienta i sekret z Google.\n
Ustaw poprawnie adres URL callback w konsoli Google API,\n strona zawsze powinna być googleAuth, a tryb zawsze callback.\n
Adresy URL callback z konsoli API muszą być zgodne z adresem URL callback tego formularza.\n
Użyj https, jeśli posiadasz SSL.";
$LNG['google_auth_client_id'] = "ID klienta:";
$LNG['google_auth_client_secret'] = "Sekret klienta:";
$LNG['google_auth_callback_url'] = "URL callback [ pełny link ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Ustawienia połączenia Discord Auth";

$LNG['discord_auth_info'] = "Ta funkcja może być włączona/wyłączona na stronie Modułów.\n
Zarejestruj się w Portalu Deweloperskim Discord, utwórz aplikację i uzyskaj swój Client ID + Client Secret.\n
Poprawnie ustaw URI callback w ustawieniach OAuth2 Discord,\n strona zawsze musi być discordAuth, a tryb zawsze callback.\n
np.: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Twoje URI callback w Portalu Deweloperskim musi dokładnie odpowiadać adresowi URL callback tego formularza.\n
Wybranie zakresu email jest wystarczające w Portalu Deweloperskim Discord.\n
Użyj https, jeśli masz włączony SSL.";

$LNG['discord_auth_client_id'] = "Client ID:";
$LNG['discord_auth_client_secret'] = "Client Secret:";
$LNG['discord_auth_redirect_url'] = "URL przekierowania [ pełny link ]";
$LNG['discord_auth_callback_url'] = "URL callback [ pełny link ] [np.: http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Zezwól na utratę floty podczas ekspedycji";
$LNG['es_allow_fleet_delay'] = "Zezwól na opóźnienie floty podczas ekspedycji";
$LNG['es_allow_fleet_speedup'] = "Zezwól na przyspieszenie floty podczas ekspedycji";
$LNG['es_allow_wars'] = "Zezwól na walki podczas ekspedycji";
$LNG['es_allow_dm_finding'] = "Zezwól na znalezienie ciemnej materii podczas ekspedycji";
$LNG['es_allow_resources_finding'] = "Zezwól na znalezienie surowców podczas ekspedycji";
$LNG['es_allow_ships_finding'] = "Zezwól na znalezienie statków podczas ekspedycji";
$LNG['es_consider_hold_time'] = "Uwzględnij czas postoju w ekspedycjach";
$LNG['es_consider_same_coordinate'] = "Uwzględnij te same współrzędne w ekspedycjach";
$LNG['es_min_dm_small_event'] = "Min ciemna materia (małe wydarzenie)";
$LNG['es_max_dm_small_event'] = "Max ciemna materia (małe wydarzenie)";
$LNG['es_min_dm_large_event'] = "Min ciemna materia (duże wydarzenie)";
$LNG['es_max_dm_large_event'] = "Max ciemna materia (duże wydarzenie)";
$LNG['es_min_dm_very_large_event'] = "Min ciemna materia (bardzo duże wydarzenie)";
$LNG['es_max_dm_very_large_event'] = "Max ciemna materia (bardzo duże wydarzenie)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Pozwól graczowi zbierać z kopalni podczas ataku";
$LNG['cm_time'] = "Czas zbierania z kopalni (minuty)";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Przenieś flotę bezpośrednio podczas relokacji";
$LNG['rl_price_dm'] = "Koszt relokacji (DM)";
$LNG['rl_next_time'] = "Następna relokacja (godziny)";
$LNG['rl_jump_gate_cd_after_relocate'] = "Czas odnowienia bramy skokowej po relokacji (godziny)";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Metal (start)";
$LNG['cs_crystal_start'] = "Kryształ (start)";
$LNG['cs_deuterium_start'] = "Deuter (start)";
$LNG['cs_metal_mine_start'] = "Poziom Kopalni metalu";
$LNG['cs_crystal_mine_start'] = "Poziom Kopalni kryształu";
$LNG['cs_deuterium_synthesizer_start'] = "Poziom Kopalni deuteru";
$LNG['cs_solar_plant_start'] = "Poziom Elektrowni słonecznej";
$LNG['cs_fusion_plant_start'] = "Poziom Elektrowni fuzyjnej";
$LNG['cs_robot_factory_start'] = "Poziom Fabryki robotów";
$LNG['cs_nanite_factory_start'] = "Poziom Fabryki nanitów";
$LNG['cs_shipyard_start'] = "Poziom Stoczni kosmicznej";
$LNG['cs_metal_storage_start'] = "Poziom Magazynu metalu";
$LNG['cs_crystal_storage_start'] = "Poziom Magazynu kryształu";
$LNG['cs_deuterium_tank_start'] = "Poziom Zbiornika deuteru";
$LNG['cs_research_lab_start'] = "Poziom Laboratorium";
$LNG['cs_terraformer_start'] = "Poziom Terraformera";
$LNG['cs_university_start'] = "Poziom Uniwersytetu";
$LNG['cs_ally_deposit_start'] = "Poziom Magazynu sojuszu";
$LNG['cs_missile_silo_start'] = "Poziom Silosu rakiet";
$LNG['cs_small_cargo_start'] = "Mały statek transportowy (ilość)";
$LNG['cs_big_cargo_start'] = "Duży statek transportowy (ilość)";
$LNG['cs_light_hunter_start'] = "Lekki myśliwiec (ilość)";
$LNG['cs_heavy_hunter_start'] = "Ciężki myśliwiec (ilość)";
$LNG['cs_cruiser_start'] = "Krążownik (ilość)";
$LNG['cs_battle_ship_start'] = "Okręt bojowy (ilość)";
$LNG['cs_colony_ship_start'] = "Statek kolonizacyjny (ilość)";
$LNG['cs_recycler_start'] = "Recykler (ilość)";
$LNG['cs_espionage_probe_start'] = "Sonda szpiegowska (ilość)";
$LNG['cs_bomber_ship_start'] = "Bombowiec (ilość)";
$LNG['cs_solar_satellite_start'] = "Satelita słoneczny (ilość)";
$LNG['cs_destroyer_start'] = "Niszczyciel (ilość)";
$LNG['cs_death_star_start'] = "Gwiazda śmierci (ilość)";
$LNG['cs_ev_transporter_start'] = "Transportowiec EV (ilość)";
$LNG['cs_star_crasher_start'] = "Niszczyciel gwiazd (ilość)";
$LNG['cs_dm_ship_start'] = "Statek DM (ilość)";
$LNG['cs_orbital_station_start'] = "Stacja orbitalna (ilość)";
$LNG['cs_rocket_launcher_start'] = "Wyrzutnia rakiet (ilość)";
$LNG['cs_light_laser_start'] = "Mały laser (ilość)";
$LNG['cs_heavy_laser_start'] = "Duży laser (ilość)";
$LNG['cs_gauss_cannon_start'] = "Działo Gaussa (ilość)";
$LNG['cs_ion_cannon_start'] = "Działo jonowe (ilość)";
$LNG['cs_plasma_turret_start'] = "Działo Buster (ilość)";
$LNG['cs_small_protection_shield_start'] = "Mała osłona ochronna (ilość)";
$LNG['cs_planet_protector_start'] = "Obrońca planety (ilość)";
$LNG['cs_big_protection_shield_start'] = "Duża osłona ochronna (ilość)";
$LNG['cs_graviton_cannon_start'] = "Działo grawitacyjne (ilość)";
$LNG['cs_interceptor_misil_start'] = "Rakieta przechwytująca (ilość)";
$LNG['cs_interplanetary_misil_start'] = "Rakieta międzyplanetarna (ilość)";

//--------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Serwer";
$LNG['ad_infos_server_infos'] = "Informacje o serwerze";
$LNG['ad_infos_php_version'] = "Wersja PHP";
$LNG['ad_infos_jason_active'] = "JSON aktywny";
$LNG['ad_infos_bc_math_active'] = "BCMath aktywny";
$LNG['ad_infos_curl_active'] = "cURL aktywny";
$LNG['ad_infos_safe_mode'] = "Tryb awaryjny";
$LNG['ad_infos_memory_limit'] = "Limit pamięci";
$LNG['ad_infos_mysql_cli_version'] = "Wersja klienta MySQL";
$LNG['ad_infos_mysql_server_version'] = "Wersja serwera MySQL";
$LNG['ad_infos_error_log'] = "Dziennik błędów";
$LNG['ad_infos_timezone'] = "Strefa czasowa (PHP/CONF/USER)";
$LNG['ad_infos_db_suhosin'] = "Suhosin";
$LNG['ad_infos_db_version'] = "Wersja bazy danych";
$LNG['ad_infos_game'] = "Gra";
$LNG['ad_infos_game_version'] = "Wersja gry";
$LNG['ad_infos_game_address'] = "Adres gry";
$LNG['ad_infos_game_pfad'] = "PFAD gry";
$LNG['ad_infos_browser'] = "Przeglądarka";
$LNG['ad_infos_yes'] = "Tak";
$LNG['ad_infos_no'] = "Nie";
$LNG['ad_infos_active'] = "Aktywny";
$LNG['ad_infos_inactive'] = "Nieaktywne";

//---------------	GENERAL	------------------------//
$LNG['adm_login'] = 'Login';
$LNG['adm_username'] = 'Nazwa użytkownika';
$LNG['adm_password'] = 'Hasło';
$LNG['adm_absenden'] = 'Wyślij';
$LNG['adm_password_info'] = 'Podaj hasło!';
$LNG['adm_bad_password'] = 'Błędne hasło!';
$LNG['404_page'] = 'Nie masz wystarczających uprawnień';
$LNG['adm_cp_title'] = 'Centrum administracji';
$LNG['adm_cp_index'] = 'Strona startowa';
$LNG['mu_moderation_page'] = 'Moderacja';
$LNG['mu_universe'] = 'Universa';
$LNG['adm_cp_logout'] = 'Wyloguj';
$LNG['adm_center'] = 'Centrum administracyjne';
$LNG['adm_back_to_game'] = 'Powrót do gry';
$LNG['adm_menu_search'] = 'Szukaj w menu …';
$LNG['adm_grp_overview'] = 'Przegląd';
$LNG['adm_grp_config'] = 'Ustawienia gry';
$LNG['adm_grp_universe'] = 'Konserwacja';
$LNG['adm_grp_players'] = 'Gracze i konta';
$LNG['adm_grp_moderation'] = 'Moderacja';
$LNG['adm_grp_communication'] = 'Komunikacja';
$LNG['adm_grp_tools'] = 'Narzędzia';
$LNG['adm_grp_planets'] = 'Planety i floty';
$LNG['adm_grp_server'] = 'Serwer i zespół';
$LNG['adm_grp_signin'] = 'Logowanie i rejestracja';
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
$LNG['adm_dash_status'] = 'Stan systemu';
$LNG['adm_dash_quick'] = 'Szybki dostęp';
$LNG['adm_dash_project'] = 'Projekt i wsparcie';
$LNG['adm_dash_credits'] = 'Współtwórcy';
$LNG['adm_dash_players'] = 'Gracze';
$LNG['adm_dash_online'] = 'Online';
$LNG['adm_dash_tickets'] = 'Otwarte zgłoszenia';
$LNG['adm_dash_universe'] = 'Wszechświat';
$LNG['settings_successful'] = "Ustawienia zostały pomyślnie zmienione!";
$LNG['adm_login_recaptcha_false'] = "Recaptcha się myli!";
//	MISCELÁNEO - MISCELLANEOUS
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'Możesz podać tylko liczby!';
$LNG['select_option'] = 'Wybierz...';

// 	RANGO - RANK - RANGI
$LNG['rank_0'] = 'Gracz';
$LNG['rank_1'] = 'Moderator';
$LNG['rank_2'] = 'Operator';
$LNG['rank_3'] = 'Administrator';

// 	TIEMPO - TIME - CZAS
$LNG['time_days'] = 'Dzień';
$LNG['time_hours'] = 'Godzina';
$LNG['time_minutes'] = 'Minuta';
$LNG['time_seconds'] = 'Sekunda';
//###########################################################//

$LNG['info_information'] = 'Informacje o błędach i nowościach <a href="%s" target="tracker">ultimateXnova Board</a><br>Jeśli usuniesz ten link, nie będziesz miał prawa do supportu!!!!';

//---------------	¿SI O NO? - YES OR NO? - JA ODER NEIN?	- TAK ALBO NIE------------------------//
$LNG['one_is_yes_1'] = 'Tak';
$LNG['one_is_yes_0'] = 'Nie';

$LNG['one_is_no_1'] = 'Nie';
$LNG['one_is_no_0'] = 'Tak';
//###########################################################//

//---------------	BOTONES - BUTTONS - BUTTONS	- PRZYCISKI------------------------//
$LNG['button_submit'] = 'Wyślij';
$LNG['button_add'] = 'Dodaj';
$LNG['button_delete'] = 'Usuń';
$LNG['button_filter'] = 'Filter';
$LNG['button_deselect'] = 'Odznacz';
$LNG['button_reset'] = 'Restart';
$LNG['button_des_se'] = 'zaznacz wszystko, odznacz wszystko';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'Gracz ID';
$LNG['input_id_planet'] = 'Planeta ID';
$LNG['input_id_moon'] = 'Księżyc ID';
$LNG['input_id_p_m'] = 'Planeta albo księżyc ID';
$LNG['input_id_ally'] = 'Sojusz ID';
//###########################################################//

//---------------	RECURSOS - RESOURCES - ROHSTOFFE - ZASOBY	------------------------//
$LNG['resources_title'] = 'Zasoby';
$LNG['count_res'] = 'Ilość zaobów';
//###########################################################//

//---------------	OFICIALES - OFFICIERS - OFFIZIERE - OFICEROWIE	------------------------//
$LNG['buildings_title'] = 'Budynki';
$LNG['ships_title'] = 'Statki';
$LNG['defenses_title'] = 'Obrona';
$LNG['researchs_title'] = 'Badania';
$LNG['officers_title'] = 'Oficerowie';
//###########################################################//

//---------------	EDITOR	------------------------//
// GLOBAL - MENU - MENÜ - MENU
$LNG['ad_forgiven_id'] = 'Musisz podać ID!';
$LNG['ad_back_to_menu'] = 'Powrót do strony głównej';
$LNG['ad_editor_title'] = 'Edytor kont';
$LNG['ad_editor_buildings'] = 'Budynki';
$LNG['ad_editor_ships'] = 'Statki';
$LNG['ad_editor_defenses'] = 'Obrona';
$LNG['ad_editor_researchs'] = 'Badania';
$LNG['ad_editor_officers'] = 'Oficerowie';
$LNG['ad_editor_personal'] = 'Dane osobowe';
$LNG['ad_editor_planets'] = 'Planety i księżyce';
$LNG['ad_editor_resources'] = 'Zasoby';
$LNG['ad_editor_alliances'] = 'Sojusze';
$LNG['ad_editor_authlevels'] = 'ustawienia praw';

$LNG['ad_add_not_exist'] = 'ID nie istnieje!';

//	INVESTIGACIONES - RESEARCHS - FORSCHUNGEN - BADANIA
$LNG['ad_add_tech_success'] = 'Badania dodano z powodzeniem!';
$LNG['ad_delete_tech_success'] = 'Badania usunięto z powodzeniem!';
$LNG['ad_research_title'] = 'Stwórz badanie';
$LNG['ad_research'] = 'Badania';

//	OFICIALES - OFFICIERS - OFFIZIERE - OFICEROWIE
$LNG['ad_offi_title'] = 'Stwórz oficera';
$LNG['ad_offi'] = 'Oficerowie';
$LNG['ad_add_offi_success'] = 'Oficer dodany!';
$LNG['ad_delete_offi_success'] = 'Oficer usunięty!';

//	RECURSOS - RESOURCES - ROHSTOFFE - ZASOBY
$LNG['ad_add_res_sucess'] = 'Zasób dodano!';
$LNG['ad_delete_res_sucess'] = 'Zasób usunięto!';
$LNG['ad_main_title'] = 'Zarządzanie zasobami i technologiami';

//	NAVES - SHIPS - SCHIFFE - STATKI
$LNG['ad_ships_title'] = 'Stwórz statek';
$LNG['ad_ships'] = 'Statek';
$LNG['ad_add_ships_sucess'] = 'Dodano nowy statek!';
$LNG['ad_delete_ships_sucess'] = 'Usunięto statek!';

//	DEFENSAS - DEFENSES - VERTEIDIGUNG - OBRONA
$LNG['ad_defenses_title'] = 'Stwórz obronę';
$LNG['ad_defenses'] = 'Obrona';
$LNG['ad_add_defenses_success'] = 'Dodano jednostkę obrony!';
$LNG['ad_delete_defenses_success'] = 'Usunięto jednostkę obrony!';

//	EDIFICIOS - BUILDINGS - GEBÄUDE - BUDYNKI
$LNG['ad_buildings_title'] = 'Dodaj budynek';
$LNG['ad_buildings'] = 'Budynki';
$LNG['ad_planet_id'] = 'ID Planety lub księżyca';
$LNG['ad_levels'] = 'Ilość poziomów';
$LNG['ad_count'] = 'Ilość';
$LNG['ad_add_build_success'] = 'Budynek dodano!';
$LNG['ad_delete_build_success'] = 'Budynek usunięto!';

// DATOS PERSONALES - PERSONAL DATA - DANE OSOBOWE
$LNG['ad_personal_title'] = 'Dane personalne';
$LNG['ad_personal_name'] = 'Nazwa';
$LNG['ad_personal_email'] = 'E-mail';
$LNG['ad_personal_email2'] = 'Powtórz e-mail';
$LNG['ad_personal_pass'] = 'Hasło';
$LNG['ad_personal_succes'] = 'Ustawienia zapisane';
$LNG['ad_personal_vacat'] = 'Urlop';

//	ALIANZA - ALLIANCES - ALLIANZ - SOJUSZ
$LNG['ad_ally_title'] = 'Zarządzaj sojuszami';
$LNG['ad_ally_change_id'] = 'Założyciel sojuszu';
$LNG['ad_ally_name'] = 'Nazwa';
$LNG['ad_ally_tag'] = 'Tag sojuszu';
$LNG['ad_ally_text1'] = 'Opis sojuszu';
$LNG['ad_ally_text2'] = 'Tekst wewnętrzny';
$LNG['ad_ally_text3'] = 'Przykład podania';
$LNG['ad_ally_delete'] = 'Usuń sojusz';
$LNG['ad_ally_delete_u'] = 'Usuń użytkownika';
$LNG['ad_ally_user_id'] = 'Podaj ID użytkownika';
$LNG['ad_ally_succes'] = 'Sojusz utworzono';
$LNG['ad_ally_not_exist3'] = 'Taki użytkownik nie istnieje lub nie ma go w sojuszu';
$LNG['ad_ally_not_exist'] = 'Taki sojusz nie istnieje';
$LNG['ad_ally_not_exist2'] = 'Taki użytkownik nie istnieje';

//	PLANETAS Y LUNAS - PLANETS AND MOONS - PLANETEN UND MONDE - PLANETY I KSIĘŻYCE
$LNG['ad_pla_title'] = 'Dodaj planetę / księżyc';
$LNG['ad_pla_edit_name'] = 'Zmień nazwę';
$LNG['ad_pla_change_id'] = 'Zmień właściciela (Podaj ID użytkownika)';
$LNG['ad_pla_edit_diameter'] = 'Edycja wielkości';
$LNG['ad_pla_edit_fields'] = 'Edycja pól';
$LNG['ad_pla_delete_b'] = 'Usuń wszystkie budynki';
$LNG['ad_pla_delete_s'] = 'Uuń wszystkie statki';
$LNG['ad_pla_delete_d'] = 'Usuń obronę';
$LNG['ad_pla_delete_hd'] = 'Usuń statki i obronę z kolejki budowy';
$LNG['ad_pla_delete_cb'] = 'Usuń kolejkę budowy';
$LNG['ad_pla_delete_planet'] = 'Usuń planetę';
$LNG['ad_pla_title_a'] = 'If you have a moon also changed hands this will';  // ???
$LNG['ad_pla_title_l'] = 'Wenn ein Mond vorhanden ist, wird seine Position auch geändert'; //??
$LNG['ad_pla_change_p'] = 'Zmiana pozycji planety';
$LNG['ad_pla_change_pp'] = 'accent mark to make the change of position';  // ???
$LNG['ad_pla_succes'] = 'Zmiany przeprowadzone z powodzeniem';
$LNG['ad_pla_error_planets'] = 'Nie można zmienić właściciela księżyca';
$LNG['ad_pla_error_user'] = 'Gracz nie istnieje!';
$LNG['ad_pla_error_planets2'] = 'Planeta nie istnieje!';
$LNG['ad_pla_error_planets3'] = 'Współrzędne już wprowadzono!';
$LNG['ad_pla_error_planets4'] = 'Nie możesz dodać księżyca do planety, która już go ma!';
$LNG['ad_pla_error_planets5'] = 'Na podanych koorynatach musi być planeta!';
$LNG['ad_pla_delete_planet_s'] = 'Planeta usunięta';
//###########################################################//

//---------------	PANEL DE SUSPENSIÓN - BAN PANEL - BANN PANEL - ZARZĄDZANIE BANAMI	------------------------//
$LNG['bo_the_player'] = 'Gracz ';
$LNG['bo_the_player2'] = 'Gracz ';
$LNG['bo_banned'] = ' zbanowano';
$LNG['bo_unbanned'] = ' odbanowano.';  // [Sperre aufgehoben ?]
$LNG['bo_username'] = 'Nazwa gracza';
$LNG['bo_vacaations'] = 'Urlop';
$LNG['bo_reason'] = 'Powód bana';
$LNG['bo_time'] = 'Długość bana';
$LNG['bo_vacation_mode'] = 'Urlop';
$LNG['bo_ban_player'] = 'Banowanie zmień/usuń';
$LNG['bo_unban_player'] = 'Lista zbanowanych';
$LNG['bo_user_doesnt_exist'] = 'Gracz nie istnieje!';
$LNG['bo_user_select'] = 'Wybór..';
$LNG['bo_select_title'] = 'Wskaż literę, od której zaczyna się nazwa użytkownika';
$LNG['bo_suspended_panel'] = 'Zarządzanie banami';
$LNG['bo_bbb_go_back'] = '[ Powrót ]';
$LNG['bo_bbb_go_act'] = '[ Przeładuj ]';
$LNG['bo_permanent'] = 'Ban na stałe';
$LNG['bo_bbb_title_1'] = 'System Banowania';
$LNG['bo_bbb_title_2'] = 'Kiedy odbanować';
$LNG['bo_bbb_title_3'] = 'Zarządzanie banami &bull; <font color=red>Ten gracz już jest zbanowany';
$LNG['bo_bbb_title_4'] = 'By skrócić czas bana, podaj np. minus w minutach, np: -5 ';
$LNG['bo_bbb_title_5'] = 'ban do';
$LNG['bo_bbb_title_6'] = 'Data zmiany';
$LNG['bo_characters_1'] = 'dostępne litery ';
$LNG['bo_characters_suus'] = '&nbsp; (zbanowany)';
$LNG['bo_order_username'] = '[sortuj po nazwach]';
$LNG['bo_order_id'] = '[sortuj po ID]';
$LNG['bo_order_banned'] = '[sortuj po banach]';
$LNG['bo_total_users'] = 'Graczy łącznie: ';
$LNG['bo_total_banneds'] = 'zbanowanych graczy: ';
$LNG['bo_ban'] = 'Zbanuj';
$LNG['bo_unban'] = 'Odbanuj';
//###########################################################//

//---------------	ENCRIPTADOR MD5 - ENCRIPTER MD5	- SZYFRATOR MD5------------------------//
$LNG['et_md5_encripter'] = 'MD5 Generator';
$LNG['et_pass'] = 'Podaj';
$LNG['et_result'] = 'Wynik';
$LNG['et_encript'] = 'Generuj';
//###########################################################//

//---------------	CONFIGURACIÓN DE ESTADÍSTICAS - STATS CONFIG - Stats-Config	- KONFIGURACJA STATYSTYK------------------------//
$LNG['cs_title'] = 'Ustawienia parametrów statystyk';
$LNG['cs_point_per_resources_used'] = '1 Punkt w statystykach to';
$LNG['cs_resources'] = 'Zasoby';
$LNG['cs_users_per_block'] = 'Użytkowników na stronie (min. 10)';
$LNG['cs_time_between_updates'] = 'Przedział czasu między aktualizacją statystyk';
$LNG['cs_minutes'] = 'Minuty';
$LNG['cs_points_to_zero'] = 'Administrator posiada 0 punktów...';
$LNG['cs_access_lvl'] = '... od poziomu dostępu (Authlevel)';
$LNG['cs_save_changes'] = 'Zapisz';
$LNG['cs_timeact_1'] = 'Ostatnia aktualizacja o: ';
$LNG['cs_yes'] = 'Tak';
$LNG['cs_no'] = 'Nie';
$LNG['cs_no_view'] = 'Ukryj adminów';
//###########################################################//

//---------------	LISTA DE ERRORES - ERROR LIST - FEHLERLISTE - LISTA BŁĘDÓ	------------------------//
$LNG['er_errors'] = ' Błąd';
$LNG['er_error_list'] = 'Lista błędów';
$LNG['er_dlte_all'] = 'Usuń wszystkie';
$LNG['er_type'] = 'Typ';
$LNG['er_data'] = 'Data';
//###########################################################//

//---------------	LISTA DE MENSAJES - MESSAGES IST - LISTA WIADOMOŚCI	------------------------//
$LNG['ml_message_list'] = 'Lista wiadomości';
$LNG['ml_type_submit'] = 'Wyślij';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Nadawca';
$LNG['ml_receiver'] = 'Odbiorca';
$LNG['ml_date'] = 'Data';
$LNG['ml_type'] = 'Typ wiadomości';
$LNG['ml_subject'] = 'Temat';
$LNG['ml_date_range'] = 'Zeitraum';

$LNG['ml_page'] = 'Strona';

//###########################################################//

//---------------	MENSAJE GLOBAL - GLOBAL MESSAGE - Globale Nachrichten - Globalna wiadomość	------------------------//
$LNG['ma_message_sended'] = 'Wiadomość wysłano!';
$LNG['ma_subject_needed'] = 'Musisz podać temat!';
$LNG['ma_send_global_message'] = 'Wyślij wiadomość do wszystkich użytkowników';
$LNG['ma_subject'] = 'Temat';
$LNG['ma_characters'] = 'Znaków';
$LNG['ma_none'] = 'Wiadomość ogólna';
$LNG['ma_message'] = 'Wiadomość';
$LNG['ma_mode'] = 'Wyślij w';
$LNG['ma_all'] = 'Wszystko';
$LNG['ma_modes'] = ['Wiadomość w grze', 'Wiadomość na e-mail', 'W grze &amp; emailt'];
//###########################################################//

//---------------	PÁGINA DE INICIO - OVERVIEW	 - PODGLĄD------------------------//
$LNG['ow_title'] = 'ultimateXnova - Kosmiczna gra strategiczna';
$LNG['ow_donate'] = 'Dotacja';
$LNG['ow_welcome_text'] = 'Witamy w niezwykle popularnym ultimateXnova. (:';
$LNG['ow_overview'] = 'Centrum kontroli';
$LNG['ow_support'] = 'Wsparcie';
$LNG['ow_credits'] = 'Credits';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Zarządzanie projektem';
$LNG['ow_translator'] = 'Tłumacze';
$LNG['ow_special_thanks'] = 'Specjalne podziękowania dla';
$LNG['ow_file_detected'] = 'Znaleziono %s . By gra była aktywna, musisz plik usunąć lub zmienić jego nazwę';
$LNG['ow_config_file_writable'] = 'Plik config.php jest zapisywalny.';
$LNG['ow_database_errors'] = 'Wystąpił błąd!';
$LNG['ow_smtp_errors'] = 'Ustawienia wysyłania poczty! - chwilowo maile nie są wysyłane!';
$LNG['ow_dir_not_writable'] = './%s jest nie zapisywalny!';
$LNG['ow_none'] = 'Brak ostrzeżeń';
$LNG['ow_news'] = 'Nowości';
$LNG['ow_updates'] = 'Ostatnie Update';
$LNG['ow_developers'] = 'Entwickler';

//###########################################################//

//---------------	CONFIGURACIÓN DEL JUEGO - GAME CONFIG - KONFIGURACJA GRY	------------------------//
$LNG['se_server_parameters'] = 'Ustawienia serwera';
$LNG['se_game_name'] = 'Nazwa (Gry)';
$LNG['se_uni_name'] = 'Nazwa (Universum)';
$LNG['se_lang'] = 'Język';
$LNG['se_general_speed'] = 'Szybkość gry';
$LNG['se_normal_speed'] = 'Normalna szybkość: 1 <br> Zalecana maksymalna szybkość: 20';
$LNG['se_normal_speed_resoruces'] = 'Normalna szybkość wydobycia zasobów: 1 <br> Zalecana maksymalna szybkość: 20';
$LNG['se_normal_speed_fleet'] = 'Normalna szybkość flot: 1 <br> Zalecana maksymalna szybkość: 20';
$LNG['se_normal_speed_halt'] = 'Normalna szybkość Expo: 1 <br> Zalecana maksymalna szybkość: 20';
$LNG['se_fleet_speed'] = 'Szybkość floty';
$LNG['se_resources_producion_speed'] = 'Szybkość wydobywania zasobów';
$LNG['se_expedition_speed'] = 'Expospeed';
$LNG['se_energy_speed'] = 'Mnożnik energii';
$LNG['se_forum_link'] = 'Forum link';
$LNG['se_server_op_close'] = 'Czy gra jest zamknięta?';
$LNG['se_server_status_message'] = 'Powód zamknięcia';
$LNG['se_server_planet_parameters'] = 'Ustawienia planet';
$LNG['se_initial_fields'] = 'Ilość pól:';
$LNG['se_fields'] = 'Pola';
$LNG['se_per_hour'] = 'Na godzinę';
$LNG['se_metal_production'] = 'Podstawowa produkcja metalu';
$LNG['se_crystal_production'] = 'Podstawowa produkcja kryształu';
$LNG['se_deuterium_production'] = 'Podstawowa produkcja deuterium';
$LNG['se_several_parameters'] = 'Parametry';
$LNG['se_title_admins_protection'] = 'Po aktywowaniu nie można atakować adminów.';
$LNG['se_admin_protection'] = 'Ochrona administracji';
$LNG['se_debug_mode'] = 'Debug mode';
$LNG['se_save_parameters'] = 'Zapisz';
$LNG['se_configuration_title'] = 'Konfiguracja';
$LNG['se_server_naame'] = 'Nazwa gry';
$LNG['se_cookie_name'] = 'Nazwa ciasteczka';
$LNG['se_cookie_advert'] = 'Jeśli zmienisz nazwę ciasteczek, wszyscy użytkownicy będą musieli się ponowanie zalogować.<br>Tylko w wypadku multi-universum.<br>Nazwa ciasteczek nie może zawierać pustych znaków!';
$LNG['se_debug_message'] = 'Tryb debugowania pokaże wszystkie błędy mysql. Administrator otrzyma dodatkowe dane, takie jak ilość połączeń do bazy danych czy też czas wykonania skryptu.';
$LNG['se_def_cdr'] = 'Procent obrony zamieniony w pole zniszczeń';
$LNG['se_ships_cdr'] = 'Procent floty zamieniony w pole zniszczeń';
$LNG['se_def_cdr_message'] = 'Procent zniszczonej obrony, która zostanie zamieniona w pole zniszczeń.';
$LNG['se_ships_cdr_message'] = 'Procent zniszczonej floty, która zostanie zamieniona w pole zniszczeń.';
$LNG['se_noob_protect'] = 'Ochrona nowych graczy';
$LNG['se_noob_protect2'] = 'Ochrona do ilości punktów';
$LNG['se_noob_protect3'] = 'Mnożnik dla ochrony nowych graczy';
$LNG['se_noob_protect_e2'] = 'Do tej ilości punktów jest nowy gracz chroniony';
$LNG['se_noob_protect_e3'] = 'Kliknij tutaj, by dowiedzieć się więcej';
$LNG['se_recaptcha_whats'] = 'Co to reCAPTCHA?';
$LNG['se_recaptcha_head'] = 'reCAPTCHA - Ustawienie';
$LNG['se_recaptcha_desc'] = 'reCAPTCHA to darmowe CAPTCHA, służy do ograniczenia możliwości zakładania kont przez boty.<br />By móc używać musisz się zarejstrować na reCAPTCHA.net.';
$LNG['se_recaptcha_public'] = 'Klucz publiczny:';
$LNG['se_recaptcha_private'] = 'Klucz prywatny';
$LNG['se_recaptcha_active'] = 'reCAPTCHA aktywuj';
$LNG['se_reg_closed'] = 'Zamknij rejstrację';
$LNG['se_min_build_time'] = 'Minimalny czas budowy';
$LNG['se_min_build_time_info'] = 'Tutaj ustawisz minimalny czas budowy wszystkich obiektów i floty. Standardowo 1 sekunda.<br>Jeśli ustawisz 0 to taka funkcja będzie nie aktywna.<br><font color=orange>Ustawienie tego na 0 może wywoływać bugi!</font>';
$LNG['se_trader_head'] = 'Złomowanie floty - Ustawienia';
$LNG['se_trader_ships'] = 'Dozwolone jednostki:';
$LNG['se_trader_charge'] = 'Procent handlarza:';
$LNG['se_news_head'] = 'Ustawienia news';
$LNG['se_news_active'] = 'News aktywacja';
$LNG['se_news_limit'] = 'Maksymalnie 255 znaków!';
$LNG['se_news_info'] = 'Jeśli nieaktywne, nie będą wyświetlane w podglądzie.';
$LNG['se_news'] = 'News';
$LNG['se_verfiy_mail'] = 'Walidacja adresu e-mail';
$LNG['se_verfiy_mail_info'] = 'Jeśli zaznaczone, każdy użytkownik musi potwierdzić adres e-mail, by móc grać. <br>Dlatego SMTP musi być poprawnie ustawione!';
$LNG['se_smtp'] = 'Mail-Ustawienia';
$LNG['se_smtp_info'] = 'Tutaj możesz ustawić opcje wysyłania maili.';
$LNG['se_mail_active'] = 'Aktywacja mail';
$LNG['se_mail_use'] = 'Mail wysyłanie:';
$LNG['se_mail_sel_0'] = 'PHP mail() Function';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Ścieżka Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Mail wysyłanie:';
$LNG['se_smtp_host'] = 'SMTP Host:';
$LNG['se_smtp_host_info'] = 'Wpisz tutaj adres twojego serwera SMTP.';
$LNG['se_smtp_ssl'] = 'SMTP SSL/TLS :';
$LNG['se_smtp_ssl_1'] = 'Brak kodowania';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Tutaj możesz ustawić bezpieczne połączenie do serwera poczty';
$LNG['se_smtp_port'] = 'SMTP Port:';
$LNG['se_smtp_port_info'] = 'Wpisz tutaj port do połączenia z serwerem.<br>Standardowo: 25';
$LNG['se_smtp_user'] = 'SMTP Username:';
$LNG['se_smtp_pass'] = 'SMTP Passwort:';
$LNG['se_smtp_sendmail'] = 'Adres zwrotny:';
$LNG['se_smtp_sendmail_info'] = 'Adres zwrotny powinien być inny niż adres użyty podczas instalacji';
$LNG['se_ftp'] = 'Konfiguracja FTP';
$LNG['se_ftp_info'] = 'ultimateXnova zawiera system aktualizacji po ftp, do tego celu musisz podać dane serwera ftp.<br>Jeśli nie będziesz go używał, zostaw to pole puste.';
$LNG['se_ftp_host'] = 'FTP Host:';
$LNG['se_ftp_user'] = 'FTP User:';
$LNG['se_ftp_pass'] = 'FTP Passwort:';
$LNG['se_ftp_dir'] = 'FTP ścieżka do plików serwera';
$LNG['se_ftp_dir_info'] = 'Tutaj podajesz ścieżkę do plików serwera bez końcowego slasha, czyli <br>Przykład: /httpdocs';
$LNG['se_google'] = 'Google Analytics - Konfiguracja';
$LNG['se_google_info'] = 'Służy do analizy ruchu na twój serwer, daje wgląd w statystyki aktywności i skuteczności promocji w Google.';
$LNG['se_google_active'] = 'Aktywuj?';
$LNG['se_google_key'] = 'Klucz Analytics';
$LNG['se_google_key_info'] = 'Klucz przypisany do twojej strony. Zaczyna się zawsze z UA, np.: UA-13185300-3';
$LNG['se_ttf_file'] = 'Ścieżka do plików TFF';
$LNG['se_ttf_file_info'] = 'TTF używane do tworzenia statystyk bannera innymi czcionkami np. chińską';
$LNG['se_max_galaxy'] = 'Max Galaktyk';
$LNG['se_max_galaxy_info'] = 'Maksymalna liczba galaktyk w universum';
$LNG['se_max_system'] = 'Maksymalna ilość systemów';
$LNG['se_max_system_info'] = 'Maksymalna ilość systemów w 1 galaktyce';
$LNG['se_max_planets'] = 'Max. Planet';
$LNG['se_max_planets_info'] = 'Maksymalna ilość planet w 1 systemie';
$LNG['se_min_player_planets'] = 'Min. Planet / Gracza';
$LNG['se_max_player_planets_info'] = 'Liczba koloni bez badań';
$LNG['se_max_player_planets'] = 'Max. Planet / Gracz';
$LNG['se_min_player_planets_info'] = 'Maksymalna liczba planet z badaniami';
$LNG['se_planet_factor'] = 'Wielkość Planet.';
$LNG['se_planet_factor_info'] = 'Wielkość Planet mnożnik';
$LNG['se_max_elements_build'] = 'Max zadań do budowy';
$LNG['se_max_elements_build_info'] = 'Liczba budynków w kolejce do budowy';
$LNG['se_max_elements_tech'] = 'Max zadań do badań';
$LNG['se_max_elements_tech_info'] = 'Liczba badań w kolejce';
$LNG['se_max_elements_ships'] = 'Max zadań dla stoczni';
$LNG['se_max_elements_ships_info'] = 'Liczba jednostek w kolejce do budowy';
$LNG['se_max_fleet_per_build'] = 'Max. statków do budowy';
$LNG['se_max_fleet_per_build_info'] = 'Max jednostek w kolejce do budowy';
$LNG['se_max_overflow'] = 'Przepełnienie magazynów';
$LNG['se_max_overflow_info'] = 'Określa ile jednostek możesz wydobyć, gdy masz pełne magazyny!';
$LNG['se_moon_factor'] = 'Mnożnik na szansę na księżyc';
$LNG['se_moon_factor_info'] = 'Określa szansę na powstanie księżyca';
$LNG['se_moon_chance'] = 'Max. szansa na księżyc';
$LNG['se_moon_chance_info'] = 'Max szansa podczas jednej próby';
$LNG['se_darkmatter_cost_trader'] = 'Koszty Handlarza';
$LNG['se_darkmatter_cost_trader_info'] = 'Podatek dla Handlarza w postaci darkmetter za wymianę zasobów';
$LNG['se_factor_university'] = 'Uniwersytet';
$LNG['se_factor_university_info'] = 'Określasz o ile zostaną skrócone badania na każdy poziom';
$LNG['se_max_fleets_per_acs'] = 'Max. Flot w AKS';
$LNG['se_max_fleets_per_acs_info'] = 'Max ilość flot w jednej akcji aks';
$LNG['se_vmode_min_time'] = 'Minimalny czas urlopu';
$LNG['se_vmode_min_time_info'] = 'Poda jak długo użytkownik musi mieć urlop, nim będzie go mógł wyłączyć (w sekundach)';
$LNG['se_gate_wait_time'] = 'Ładowanie teleportera';
$LNG['se_gate_wait_time_info'] = 'Podaj po jakim czasie może zostać ponownie użyty teleporter (w sekundach)';
$LNG['se_metal_start'] = 'Start Metal';
$LNG['se_metal_start_info'] = 'Określ ilość metalu, z którą zaczyna nowa planeta.';
$LNG['se_crystal_start'] = 'Start Kryształ';
$LNG['se_crystal_start_info'] = 'Określ ilość kryształu, z którą zaczyna nowa planeta.';
$LNG['se_deuterium_start'] = 'Start Deuterium';
$LNG['se_deuterium_start_info'] = 'Określ ilość deuterium, z którą zaczyna nowa planeta.';
$LNG['se_darkmatter_start'] = 'Start Czarna Materia';
$LNG['se_darkmatter_start_info'] = 'Określ ilość Czarnej materii, z którą zaczyna nowa planeta.';
$LNG['se_debris_moon'] = 'Usuń pole zniszczań po powstaniu księżyca';
$LNG['se_debris_moon_info'] = 'Ustaw, czy po powstaniu księżyca pole zniszczeń ma zostać usunięte.';
$LNG['se_deuterium_cost_galaxy'] = 'Galaktyczny podatek';
$LNG['se_deuterium_cost_galaxy_info'] = 'Koszt deuterium za przeglądanie galaktyki';
$LNG['se_buildlist'] = 'Kolejka budowy';
$LNG['se_player_settings'] = 'Konfiguracja Gracza';
$LNG['se_days'] = 'Dni';
$LNG['se_del_oldstuff'] = 'Usuń wiadomości po ';
$LNG['se_del_oldstuff_info'] = 'Usuń wiadomości / raporty walk po x dniach.';
$LNG['se_del_user_manually'] = 'Usuń użytkownika po';
$LNG['se_del_user_manually_info'] = 'Usuń nie aktywnego użytkownika po x dniach.';
$LNG['se_del_user_automatic'] = 'Nie aktywnych usuń po';
$LNG['se_del_user_automatic_info'] = 'Automatycznie usuwa nie aktywnych użytkowników po określonym czasie (0 = nieaktywne)';
$LNG['se_del_user_sendmail'] = 'Wyślij przypomnienie po';
$LNG['se_del_user_sendmail_info'] = 'Wysyła przypomnienie na e-maila po x dniach nielogowania się użytkownika';
$LNG['se_sendmail_inactive'] = 'Aktywuj przypomnienia';
$LNG['se_ref'] = 'Link polecający';
$LNG['se_ref_active'] = 'Aktywuj linki polecające';
$LNG['se_ref_active_info'] = 'Linki polecające, dają graczom możliwość zapraszania innych graczy w zamian za jakiś bonus lub bez.';
$LNG['se_ref_bonus'] = 'Bonus za rejstrację z linku polecającego';
$LNG['se_ref_bonus_info'] = 'Ilość Czarnej materii, jaką otrzyma gracz po zaproszeniu nowego aktywnego gracza.';
$LNG['se_ref_minpoints'] = 'Min. punktów dla bonusu';
$LNG['se_ref_minpoints_info'] = 'Określa jaką liczbę punktów musi zdobyć nowy użytkownik, by osoba zapraszająca otrzymała bonus!.';
$LNG['se_ref_max_referals'] = 'Ma Graczy poleconych';
$LNG['se_ref_max_referals_info'] = 'Max liczba graczy, których może zwerbować inny gracz';
$LNG['se_server_colonisation_config'] = 'Konfiguracja Kolonizacji';
$LNG['se_planets_min'] = 'Maksymalna ilość kolonii bez badań';
$LNG['se_planets_min_info'] = 'Ilość planet, jakie może zasiedlić gracz od początku gry bez dodatkowych badań';
$LNG['se_planets_tech'] = 'Maksymalna ilość planet, które może zasiedlić gracz (0 = brak limitu)';
$LNG['se_planets_tech_info'] = 'Maksymalna ilość planet, które może zasiedlić gracz po uwzględnienieu badań';
$LNG['se_planets_officers'] = 'Maksymalna ilość dodatkowych planet, które można zasiedlić dzięki oficerom';
$LNG['se_planets_officers_info'] = 'Bonus oficerów do ilości planet (0 = bez limitu)';
$LNG['se_planets_per_tech'] = 'Faktor: Przelicznik na poziom badania astrofizyki';
$LNG['se_planets_per_tech_info'] = 'Poziom odkrytej technologi i liczba planet, które może zasiedlić gracz.';
$LNG['se_silo_factor'] = 'Wielkość silosów rakietowych';
$LNG['se_silo_factor_info'] = 'Przelicznik wielkości silosów';
$LNG['se_timzone'] = 'Strefa czasowa universum';
$LNG['se_max_dm_missions'] = 'Max. Czarna materia podczas misji szukaj Czarnej materii';
$LNG['se_alliance_create_min_points'] = 'Ilość punktów potrzebna do założenia sojuszu';
$LNG['se_disclaimerAddress'] = 'Adres';
$LNG['se_disclaimerPhone'] = 'Telefon';
$LNG['se_disclaimerMail'] = 'e-mail Adres';
$LNG['se_disclaimerNotice'] = 'Więcej';
$LNG['se_show_not_learned_ships'] = "Pokaż statki, które nie zostały jeszcze odblokowane";
$LNG['se_show_not_learned_buildings'] = "Pokaż budynki, które nie zostały jeszcze odblokowane";
$LNG['se_show_not_learned_tech'] = "Pokaż technologie, które nie zostały jeszcze odblokowane";
$LNG['se_show_tech_without_research_center'] = "Pokaż technologie przed zbudowaniem centrum badawczego";
$LNG['se_show_ships_without_shipyard'] = "Pokaż statki przed zbudowaniem stoczni";
//###########################################################//

//---------------	MODERACIÓN - MODERATION	- MODERACJA -----------------------//
//	PERMISOS - PERMISSIONS
$LNG['mod_title'] = 'Admin uprawienia';
$LNG['mod_range'] = 'Rank';
$LNG['mod_power_view'] = 'Podgląd ilości zasobów';
$LNG['mod_power_edit'] = 'Edycja zasobów';
$LNG['mod_power_config'] = 'Konfiguracja gry';
$LNG['mod_power_tools'] = 'Może używać narzędzi (Glob. wysyłanie wiadomości)';
$LNG['mod_power_loog'] = 'Logowanie akcji.';

//	NIVELES DE AUTORIDAD - AUTHLEVELS - pOZIOMY DOSTĘPU
$LNG['ad_authlevel_title'] = 'Rangi';
$LNG['ad_authlevel_name'] = 'Nazwa';
$LNG['ad_authlevel_auth'] = 'Ranga';
$LNG['ad_authlevel_succes'] = 'Ranga zmieniona';
$LNG['ad_authlevel_error'] = 'Ranga już ustawiona!';
$LNG['ad_authlevel_error_2'] = 'Musisz wybrać gracza!';
$LNG['ad_authlevel_error_3'] = 'Nie można zmienić rangi twórcy!';
$LNG['ad_authlevel_insert_id'] = 'Podaj ID (Opcjonalnie):';
$LNG['ad_authlevel_aa'] = '[Pokaz administratorów]';
$LNG['ad_authlevel_oo'] = '[Pokaż operatorów]';
$LNG['ad_authlevel_mm'] = '[Pokaż moderatorów]';
$LNG['ad_authlevel_jj'] = '[Pokaż graczy]';
$LNG['ad_authlevel_tt'] = '[Pokaż wszystkich]';
//###########################################################//

//---------------	FLOTAS EN VUELO - FLYING FLEETS	 - AKTYWNE FLOTY------------------------//

$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = "Misja";
$LNG['ff_starttime'] = "Czas startu";
$LNG['ff_ships'] = "Statki";
$LNG['ff_startuser'] = "Start Użytkownik";
$LNG['ff_startplanet'] = "Start Planeta";
$LNG['ff_arrivaltime'] = "Czas dolotu";
$LNG['ff_targetuser'] = "Cel użytkownik";
$LNG['ff_targetplanet'] = "Cel planeta";
$LNG['ff_endtime'] = "Czas powrotu";
$LNG['ff_holdtime'] = "Czas stacjonowania";
$LNG['ff_del'] = "Zadanie usunięte";
$LNG['ff_lock'] = "Zablokuj";
$LNG['ff_unlock'] = "Odblokuj";

$LNG['ff_no_fleets'] = "W tej chwili brak aktywnych flot";

//###########################################################//

//---------------	ACTUALIZACIÓN DE ESTADISTICAS - UPDATE STATS - AKTUALIZACJA STATYSTYK	------------------------//
$LNG['sb_top_memory'] = 'Zużyto pamięci: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Użycie pamięci na końcu: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Użycie pamięci na początku: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'Czas generowania statystyk: %s Sekund<br>';
$LNG['sb_stats_updated'] = 'Satystyki zaktualizowane ! <br>Szczegóły:<br>';
$LNG['sb_sql_counts'] = 'Zapytań sql: %d';
//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	- LISTA UŻYTKOWNIKÓW------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Jesteś pewien że chcesz usunąć ?';
//###########################################################//

//---------------	MENU	------------------------//
$LNG['mu_general'] = 'General';
$LNG['mu_connected'] = 'Online';
$LNG['mu_settings'] = 'Konfiguracja Serwera';
$LNG['mu_improved_game_settings'] = "Ulepszone ustawienia gry";
$LNG['mu_unisettings'] = 'Konfiguracja Uni';
$LNG['mu_chat'] = 'Konfiguracja Czatu!';
$LNG['mu_global_message'] = 'Wiadomości Globalne';
$LNG['mu_users_settings'] = 'Ustawienia użytkownika';
$LNG['mu_add_delete_resources'] = 'Edycja kont';
$LNG['mu_stats_options'] = 'Opcje statystyk';
$LNG['mu_manage_users'] = 'Zarządzanie użytkownikami';
$LNG['mu_ban_options'] = 'Ban-Panel';
$LNG['mu_moon_options'] = 'Zarządzanie księżycami';
$LNG['mu_observation'] = 'Obserwacja';
$LNG['mu_flying_fleets'] = 'Aktywne floty';
$LNG['mu_user_list'] = 'Lista graczy';
$LNG['mu_moon_list'] = 'Lista księżyców';
$LNG['mu_mess_list'] = 'Lista wiadomości';
$LNG['mu_planet_list'] = 'Lista planet';
$LNG['mu_error_list'] = 'Błędy bazy danych';
$LNG['mu_active_planets'] = 'Aktywne Planety';
$LNG['mu_tools'] = 'Narzędzie';
$LNG['mu_md5_encripter'] = 'MD5 Generator';
$LNG['mu_optimize_db'] = 'Baza danych';
$LNG['mu_manual_points_update'] = 'Ręczna aktualizacja statystyk';
$LNG['mu_mpu_confirmation'] = 'Punkty są aktualizowane automatycznie, by zrobić to ręcznie kliknij OK';
$LNG['mu_search_page'] = 'Wyszukiwarka';
$LNG['mu_info_account_page'] = 'Informacje o kontach';
$LNG['mu_planets_options'] = 'Opcje Planet';
$LNG['mu_user_logs'] = 'Log';
$LNG['mu_support'] = 'Pomoc techniczna';
$LNG['mu_module'] = 'Moduły';
$LNG['mu_mod_update'] = 'Wersja kontrolna';
$LNG['mu_fb_options'] = 'Przyłącz do Facebooka';
$LNG['mu_game_info'] = 'Informacje';
$LNG['mu_vaild_users'] = 'Aktywni użytkownicy';
$LNG['mu_news'] = 'Nowości';
$LNG['mu_multiip_page'] = 'MultiIP';
$LNG['mu_clear_cache'] = 'Usuń cache';
$LNG['mu_verify'] = 'Sprawdź pliki gry!';
$LNG['mu_cronjob'] = 'Cronjobs';
$LNG['mu_logs'] = 'Admin-Log';
$LNG['mu_giveaway'] = 'Bonusy';
$LNG['mu_disclaimer'] = 'Ustawienia prawne';
$LNG['mu_dump'] = 'Baza danych - Kopia';
$LNG['mu_colony_settings'] = "Ustawienia Kolonii";
$LNG['mu_relocate_settings'] = "Ustawienia Relokacji";
$LNG['mu_collect_mines_settings'] = "Ustawienia Zbierania Kopalni";
$LNG['mu_bots'] = "Boty";
$LNG['mu_planet_fields'] = "Pola Planety";
$LNG['mu_expedition_settings'] = "Ustawienia Ekspedycji";
$LNG['mu_create_universe'] = "Utwórz Nowy Wszechświat";
$LNG['mu_google_options'] = "Rejestracja przez Google";
$LNG['mu_discord_options'] = "Rejestracja przez Discord";
$LNG['mu_reset_universe'] = "Zresetuj Wszechświat";

$LNG['vt_error'] = 'Błąd plików - wymagana aktualizacja!';
$LNG['vt_fail'] = 'Zmienione Pliki';
$LNG['vt_info'] = 'Ta lista zawiera listę zmodyfikowanych plików<br>Jeśli to nie ty dokonałeś zmian, powinieneś przywrócić orginalne pliki!.';
$LNG['vt_head'] = 'Poprawne pliki';
$LNG['vt_filephp'] = 'Pliki php';
$LNG['vt_filetpl'] = 'Pliki template';
$LNG['vt_filecss'] = 'Pliki stylów';
$LNG['vt_filejs'] = 'Pliki Javascript';
$LNG['vt_fileimg'] = 'Pliki obrazków';
$LNG['vt_filehtaccess'] = 'Pliki htaccess';
$LNG['vt_all'] = 'Sprawdź wszystkie pliki';
$LNG['vt_fileok'] = 'Pliki OK';
$LNG['vt_filefail'] = 'zmienione pliki ';
$LNG['vt_filenew'] = 'nowe pliki';
$LNG['vt_fileerror'] = 'Błąd';
$LNG['vt_loadfile'] = 'Szczegóły';
//###########################################################//

$LNG['cc_cache_clear'] = 'Cache Usunięto';

//---------------	REINICIO DE UNIVERSO - RESET UNIVERSE - RESET UNIVERSUM	------------------------//
$LNG['re_reset_universe'] = 'Reset Universum';
$LNG['re_reset_universe_confirmation'] = 'UWAGA : Ta operacja nie będzie mogła zostać cofnięta. Zrób kopię bazy danych nim klikniesz OK!.';
$LNG['re_player_and_planets'] = 'Gracze i planety';
$LNG['re_reset_player'] = 'Reset Graczy (Usuń wszystkich)';
$LNG['re_reset_planets'] = 'Reset Planet (Usuń kolonie)';
$LNG['re_reset_moons'] = 'Reset Księżyców';
$LNG['re_defenses_and_ships'] = 'Statki i Obrona';
$LNG['re_defenses'] = 'Reset kolejki budowy';
$LNG['re_ships'] = 'Reset Statków';
$LNG['re_reset_hangar'] = 'Reset Statki i kolejki budowy';
$LNG['re_buldings'] = 'Budynki';
$LNG['re_buildings_pl'] = 'Reset budynków';
$LNG['re_buildings_lu'] = 'Reset budynków na księżycu';
$LNG['re_reset_buldings'] = 'Reset kolejki budowy';
$LNG['re_inve_ofis'] = 'Badania i oficerowie';
$LNG['re_ofici'] = 'Reset Oficerów';
$LNG['re_investigations'] = 'Reset Badań';
$LNG['re_reset_invest'] = 'Reset kolejka badań';
$LNG['re_resources'] = 'Zasoby';
$LNG['re_resources_dark'] = 'Reset Dark Materie';
$LNG['re_resources_met_cry'] = 'Reset Zasoby';
$LNG['re_general'] = 'General';
$LNG['re_reset_notes'] = 'Reset Notatek';
$LNG['re_reset_rw'] = 'Reset raportów wojennych';
$LNG['re_reset_buddies'] = 'Reset List znajomych';
$LNG['re_reset_allys'] = 'Reset Sojuszy';
$LNG['re_reset_fleets'] = 'Reset Flot';
$LNG['re_reset_errors'] = 'Reset Błędów';
$LNG['re_reset_banned'] = 'Reset Banów';
$LNG['re_reset_messages'] = 'Reset Wiadomości';
$LNG['re_reset_statpoints'] = 'Reset Statystyk';
$LNG['re_reset_all'] = 'Reset Universum';
$LNG['re_reset_excess'] = 'Reset się udał - wszystko usunięte';
//###########################################################//

//---------------	INFORMACIÓN DE CUENTAS - DATA ACCOUNTS	 - DANE KONT------------------------//
$LNG['ac_user_id_required'] = 'Wybierz gracza!';
$LNG['ac_select_one_id'] = 'Wybierz tylko jednego gracza!';
$LNG['ac_no_character'] = 'Tylko cyfry!';
$LNG['ac_select_id_num'] = 'Wpisz ID (Opcja)';
$LNG['ac_select_username'] = 'Wybierz gracza';
$LNG['ac_username_doesnt'] = 'Gracz nie istnieje!';
$LNG['ac_title'] = 'Szczegóły konta';
$LNG['ac_title_entry'] = 'Szcczegóły ';
$LNG['ac_more'] = '(Więcej)';
$LNG['ac_no_ally'] = 'Brak sojuszu';
$LNG['ac_moon'] = 'Księżyc';
$LNG['ac_enter_user_id'] = 'Podaj id użytkownika!';
$LNG['ac_minimize_maximize'] = 'Minimum/Maksimum';
$LNG['ac_account_data'] = 'Dane Konta';
$LNG['ac_name'] = 'Nazwa';
$LNG['ac_checkip_title'] = 'IP-Check';
$LNG['ac_mail'] = 'E-Mail';
$LNG['ac_perm_mail'] = 'stały E-Mail';
$LNG['ac_auth_level'] = 'Ranga';
$LNG['ac_on_vacation'] = 'Urlop:';
$LNG['ac_banned'] = 'Zablokowany:';
$LNG['ac_alliance'] = 'Sojusz';
$LNG['ac_reg_ip'] = 'IP podczas rejstracji';
$LNG['ac_last_ip'] = 'IP podczas ostatniej aktywności';
$LNG['ac_home_planet_id'] = 'ID Planety domowej';
$LNG['ac_home_planet_coord'] = 'Koordynaty planety domowej';
$LNG['ac_user_system'] = 'User-Agent';
$LNG['ac_detailed_planet_moon_info'] = 'Planety i księżyce - szczegóły';
$LNG['ac_id_names_coords'] = 'ID, Nazwa i koordynaty';
$LNG['ac_coords'] = 'Koordynaty';
$LNG['ac_diameter'] = 'Średnica';
$LNG['ac_fields'] = 'Pola';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Badania i oficerowie';
$LNG['ac_recent_destroyed_planets'] = 'Ostatnie zniszczone księżyce';
$LNG['ac_no_moons'] = 'Gracz nie ma księżyca';
$LNG['ac_total_points'] = 'Razem: ';
$LNG['ac_points_count'] = 'Punkty';
$LNG['ac_ranking'] = 'Statystyki';
$LNG['ac_see_ranking'] = 'Pokaż statystyki';
$LNG['ac_ally_ranking'] = 'Statystyki sojuszu';
$LNG['ac_user_ranking'] = 'Statystyki gracza';
$LNG['ac_register_time'] = 'Zarejstrowany ';
$LNG['ac_register_ally_time'] = 'Data założenia';
$LNG['ac_act_time'] = 'Ostatnia aktywność';
$LNG['ac_info_ally'] = 'Informacje sojuszu ';
$LNG['ac_leader'] = 'Lider';
$LNG['ac_tag'] = 'Tag';
$LNG['ac_name_ali'] = 'Nazwa';
$LNG['ac_ext_text'] = 'Strona ogólna sojuszu';
$LNG['ac_int_text'] = 'Strona wewnętrzna sojuszu';
$LNG['ac_sol_text'] = 'Przykład podania';
$LNG['ac_image'] = 'Logo sojuszu';
$LNG['ac_ally_web'] = 'Strona sojuszu';
$LNG['ac_total_members'] = 'Liczba członków';
$LNG['ac_no_text_ext'] = 'Sojusz nie ma opisu na stronie ogólnej';
$LNG['ac_no_text_int'] = 'Sojusz nie ma opisu na stronie wewnętrznej';
$LNG['ac_no_text_sol'] = 'Sojusz nie ma ustawionego przykładowego podania';
$LNG['ac_no_img'] = 'Sojusz nie ma logo';
$LNG['ac_no_web'] = 'Sojusz nie ma strony';
$LNG['ac_view_image'] = 'Otwórz obrazek w nowym oknie';
$LNG['ac_view_image2'] = 'Otwórz obrazek';
$LNG['ac_view_text_ext'] = 'Pokaż stronę ogólną';
$LNG['ac_view_text_int'] = 'Pokaż stronę wewnętrzną';
$LNG['ac_view_text_sol'] = 'Pokaż tekst podania';
$LNG['ac_moons_no'] = '<font color=red>(Brak księżyca)</font>';
$LNG['ac_urlnow'] = 'URL: ';
$LNG['ac_time_destroyed'] = 'Data zniszczenia';
$LNG['ac_is_not_destroyed'] = '<font color=red>(Do tej pory nie zniszczony)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(Brak sojuszu)</font>';
$LNG['ac_ali_text_11'] = 'Strona ogólna';
$LNG['ac_ali_text_22'] = 'Strona wewnętrzna';
$LNG['ac_ali_text_33'] = 'Tekst podania';
$LNG['ac_ali_logo_11'] = 'Logo sojuszu';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Zablokuj';
$LNG['ac_suspended_time'] = 'Zablokowany';
$LNG['ac_suspended_longer'] = 'Do';
$LNG['ac_suspended_reason'] = 'Powód';
$LNG['ac_suspended_autor'] = 'Zablokuj dla ';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>Biliardy</th></tr><tr><th width=10%><font color=lime>T</font></th><th>Biliony</th></tr><tr><th width=10%><font color=lime>B</font></th><th>Miliardy</th></tr><tr><th width=10%><font color=lime>M</font></th><th>Miliony</th></tr><tr><th width=10%><font color=lime>K</font></th><th>Tysiące</th></tr></table>';
$LNG['ac_leyend'] = '[ Legenda ]';
$LNG['ac_no_rank_level'] = 'Brak odpowiednich uprawnień by to zobaczyć';
//###########################################################//

//---------------	BUSCADOR AVANZADO - ADVANCED SEARCH	-ZAAWANSOWANE WYSZUKIWANIE-----------------------//
$LNG['se_no_data'] = "Brak danych";
$LNG['se_intro'] = 'słowo';
$LNG['se_users'] = 'Gracz';
$LNG['se_planets'] = 'Planeta';
$LNG['se_moons'] = 'Księżyc';
$LNG['se_allys'] = 'Sojusz';
$LNG['se_suspended'] = 'Zablokuj';
$LNG['se_vacations'] = 'Urlop';
$LNG['se_authlevels'] = 'Administrator';
$LNG['se_inactives'] = 'Nie aktywny';
$LNG['se_planets_act'] = 'Aktywne planety';
$LNG['se_type_typee'] = 'Typ';
$LNG['se_type_all'] = 'Normalne wyszukiwanie';
$LNG['se_type_exact'] = 'Dokładnie szukanie';
$LNG['se_type_last'] = 'Szukaj od końca';
$LNG['se_type_first'] = 'Szukaj od początku';
$LNG['se_search'] = 'Szukaj';
$LNG['se_name'] = 'Nazwa';
$LNG['se_id_owner'] = 'ID Użytkownika';
$LNG['se_galaxy'] = 'Galaktyka';
$LNG['se_system'] = 'System';
$LNG['se_planet'] = 'Planeta';
$LNG['se_tag'] = 'Tag';
$LNG['se_email'] = 'E-Mail';
$LNG['se_auth'] = 'Ranga';
$LNG['se_activity'] = 'Ostatnia aktyność';
$LNG['se_ban'] = 'Zablokuj';
$LNG['se_vacat'] = 'Urlop';
$LNG['se_ban_reason'] = 'Powód';
$LNG['se_ban_time'] = 'Zablokowany';
$LNG['se_ban_limit'] = 'Do';
$LNG['se_ban_author'] = 'Zablokowany przez';
$LNG['se_search_title'] = 'Szukaj';
$LNG['se_order_list_now'] = 'Szukaj';
$LNG['se_input_name'] = 'Nazwa';
$LNG['se_input_g'] = 'Galaktyka';
$LNG['se_input_s'] = 'System';
$LNG['se_input_p'] = 'Planeta';
$LNG['se_input_inacti'] = 'Nie aktywny';
$LNG['se_input_submit'] = 'Szukaj';
$LNG['se_input_authlevel'] = 'Poziom uprawnień';
$LNG['se_input_email'] = 'E-Mail';
$LNG['se_input_time'] = 'Czas';
$LNG['se_input_longer'] = 'Aktywność';
$LNG['se_input_authlevel'] = 'Poziom uprawnień';
$LNG['se_input_prop'] = 'Właściciel';
$LNG['se_input_asc'] = 'Rosnąco';
$LNG['se_input_desc'] = 'Malejąco';
$LNG['se_input_activity'] = 'Aktywacja';
$LNG['se_input_register'] = 'Rejstracja';
$LNG['se_input_members'] = 'Liczba członków';
$LNG['se_input_members2'] = 'Członek';
$LNG['se_input_have_moon'] = 'Księżyc?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Są ';
$LNG['se_input_inact'] = ' Nie aktywny';
$LNG['se_input_susss'] = ' zablokowany';
$LNG['se_input_admm'] = ' Administratorzy';
$LNG['se_input_allyy'] = ' Sojusze';
$LNG['se_input_planett'] = ' Planety';
$LNG['se_input_moonn'] = ' Księżyce';
$LNG['se_input_userss'] = ' Gracze';
$LNG['se_input_vacatii'] = ' Gracze na urlopie';
$LNG['se_input_connect'] = ' Gracze online';
$LNG['se_input_act_pla'] = ' aktywna(e) planeta(y)';
$LNG['se_filter_title'] = 'Filter';
$LNG['se_search_in'] = 'Po';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limit';
$LNG['se_pagees'] = 'Strony';
$LNG['se_time_of_page'] = 'Strona wygenerowana: ';
$LNG['se_expand'] = 'Rozwijać się';
$LNG['se_contrac'] = 'Złożyć';
$LNG['se__next'] = 'Dalej';
$LNG['se__before'] = 'Powrót';
$LNG['se_search_info'] = 'Szukaj';
$LNG['se_asc_desc'] = 'Rosnąco / Malejąco';
$LNG['se_search_order'] = 'Sortowanie';
$LNG['se_search_edit'] = 'Edytuj';
$LNG['se_delete_succes_p'] = 'Skasowana';
$LNG['se_confirm_planet'] = 'Planeta zostanie całkowicie zresetowana, czy napewno chcesz to zrobić ? Nazwa planety: ';

// BÚSQUEDA EN TABLA DE USUARIOS
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Nazwa';
$LNG['se_search_users_2'] = 'E-Mail';
$LNG['se_search_users_3'] = 'Ostatnia Aktywność';
$LNG['se_search_users_4'] = 'Data rejstracji';
$LNG['se_search_users_5'] = 'Ostatnio używane IP';
$LNG['se_search_users_6'] = 'Ranga';
$LNG['se_search_users_7'] = 'Zablokowany';
$LNG['se_search_users_8'] = 'Urlop';

// BÚSQUEDA EN TABLA DE PLANETAS
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Nazwa';
$LNG['se_search_planets_2'] = "Właściciel";
$LNG['se_search_planets_3'] = "Ostatnia aktywność";
$LNG['se_search_planets_4'] = "Galaktyka";
$LNG['se_search_planets_5'] = "System";
$LNG['se_search_planets_6'] = "Planeta";
$LNG['se_search_planets_7'] = "Księżyc";

// BÚSQUEDA EN TABLA DE SUSPENDIDOS
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Nazwa';
$LNG['se_search_banned_2'] = "Zblokowany od";
$LNG['se_search_banned_3'] = "Zablokowany do";
$LNG['se_search_banned_4'] = "Powód";
$LNG['se_search_banned_5'] = "Autor";

// BÚSQUEDA EN TABLA DE LA ALIANZA
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Nazwa';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Lider";
$LNG['se_search_alliance_4'] = "Data założenia";
$LNG['se_search_alliance_5'] = "Liczba członków";
//###########################################################//

//---------------	CREADOR - MAKER	------------------------//
$LNG['new_creator_title'] = 'Stwórz';
$LNG['new_creator_title_u'] = 'Stwórz użytkownika';
$LNG['new_creator_title_p'] = 'Stwórz planetę';
$LNG['new_creator_title_l'] = 'Stwórz księżyc';
$LNG['new_creator_coor'] = 'Koordyaty';
$LNG['new_creator_go_back'] = '[ Wróć do menu ]';
$LNG['new_creator_refresh'] = '[ Od nowa ]';
$LNG['uni_reg'] = 'Universum';
$LNG['user_reg'] = 'Nazwa Gracza';
$LNG['pass_reg'] = 'Hasło';
$LNG['pass2_reg'] = 'Powtórz hasło';
$LNG['email_reg'] = 'E-Mail';
$LNG['email2_reg'] = 'Powtórz E-Mail';
$LNG['lang_reg'] = 'Język';
//	CREADOR DE USUARIOS - USERS MAKER
$LNG['new_title'] = 'Nowy gracz';
$LNG['new_user_success'] = 'Dodano nowego gracza!';
$LNG['new_add_user'] = 'Dodaj nowego gracza';
$LNG['new_range'] = 'Ranga';
$LNG['new_coord'] = 'Koordynaty';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Hasło';
$LNG['new_name'] = 'Nazwa';

//	CREADOR DE PLANETAS - PLANETS MAKER
$LNG['po_galaxy'] = 'Galaktyka';
$LNG['po_system'] = 'System';
$LNG['po_planet'] = 'Planeta';
$LNG['po_colony'] = 'Kolonia';
$LNG['po_fields_max'] = 'Pola';
$LNG['po_coor_1'] = 'Koordynaty';
$LNG['po_add_planet'] = 'Dodaj kolonię';
$LNG['po_name_planet'] = 'Nazwa planety';
$LNG['po_complete_all'] = 'Niepoprawne dane lub już używane';
$LNG['po_complete_all2'] = 'Błąd w kordynatach!';
$LNG['po_complete_succes'] = 'Planeta dodana!';

//	CREADOR DE LUNAS - MOON MAKER
$LNG['mo_moon_added'] = 'Księżyc dodany.';
$LNG['mo_moon_unavaible'] = 'Ta planeta ma już księżyc!';
$LNG['mo_moon_random'] = 'Losowo';
$LNG['mo_planet_doesnt_exist'] = 'Taki gracz nie istnieje!';
$LNG['mo_moon_name'] = 'Nazwa księżyca';
$LNG['mo_moon'] = 'Księżyc';
$LNG['mo_diameter'] = 'Średnica';
$LNG['mo_fields_avaibles'] = 'Dostępne pola';
$LNG['po_add_moon'] = 'Dodaj księżyc';
//###########################################################//

// Support

$LNG['sp_admin_answer'] = '%s (Admin) odpowiedział o %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Wiadomość pomocy technicznej #%d';
$LNG['sp_answer_message'] = 'Na twoją wiadomość #%d jest odpowiedź!';
$LNG['sp_admin_closed'] = '%s (Admin) wiadomość o %s zamknął!';
$LNG['sp_admin_open'] = '%s (Admin) wiadomość o %s otworzył!';

// QuickEditor

$LNG['qe_send'] = 'Wysłano';
$LNG['qe_reset'] = 'Reset';
$LNG['qe_build'] = 'Budynki';
$LNG['qe_tech'] = 'Badania';
$LNG['qe_officers'] = 'Oficerowie';
$LNG['qe_fleet'] = 'Flota';
$LNG['qe_defensive'] = 'Verteigung';
$LNG['qe_resources'] = 'Zasoby';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Nazwa gracza';
$LNG['qe_planetname'] = 'Nazwa planety';
$LNG['qe_level'] = 'Level';
$LNG['qe_count'] = 'Dostępny';
$LNG['qe_input'] = 'Dodaj';
$LNG['qe_edit_planet_sucess'] = 'Planeta %s [%d:%d:%d] edytowana!';
$LNG['qe_edit_player_sucess'] = 'Użytkownik %s (ID: %d) edytowany!';
$LNG['qe_info'] = 'Informacje';
$LNG['qe_owner'] = 'Właściciel';
$LNG['qe_fields'] = 'Pola';
$LNG['qe_password'] = 'Hasło';
$LNG['qe_coords'] = 'Koordynaty';
$LNG['qe_hpcoords'] = 'HP- Koordynaty'; //?
$LNG['qe_temp'] = 'Temperatura';
$LNG['qe_change'] = 'Zmień';
$LNG['qe_authattack'] = 'Osłona admina';
$LNG['qe_submit'] = 'Wyślij';
$LNG['qe_resetr'] = 'Zresetuj';
$LNG['qe_allowmulti'] = 'Multi dozwolone';
$LNG['qe_debris'] = "Szczątki";
$LNG['qe_err_planet_not_found'] = "Nie znaleziono planety, nieprawidłowe ID planety.";
$LNG['qe_err_user_not_found'] = "Planeta (ID: %s) nie należy do żadnego użytkownika, rozważ usunięcie jej z bazy danych.";


//----------------------------------------------------------------------------//
//FacebookSettingPage.php
$LNG['fb_settings'] = 'Ustawienia Facebook Connect';
$LNG['fb_active'] = 'Aktywacja Facebook Connect?';
$LNG['fb_api_key'] = 'Facebook App ID';
$LNG['fb_secrectkey'] = 'Facebook Geheim Key';
$LNG['fb_info'] = 'Mit Facebook Connect können User, die bei Facebook angemeldet sind, mit meinem Klick sich einloggen bzw. sich registrieren.<br><br>Um diese Funktion zu nutzen, musst du selbst bei Faceebok registriert sein. Zudem musst du eine Application erstellen. Dies kannst du auf <a href="%s" target="_blank">%s</a> erledigen. Als Connect URL musst du den URL zum Game eingeben. Dann trägst du hier die Keys ein und dein Game sollte Facebook bereit sein.<br><br><font color="red">Für FB Connect muss der Mail Versand verfügbar sein! (SMTP Settings)</font>';
$LNG['fb_curl_yes'] = '<span style="color:green">Na serwerze jest culr dostępny!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">Brak Curla! Facebook do funkcjonowania wymaga biblioteki Curl!</span>';

//----------------------------------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'Sojusz';
$LNG['modul_39'] = 'Symulator';
$LNG['modul_2'] = 'Budowa - budynki';
$LNG['modul_3'] = 'Budowa - badania';
$LNG['modul_4'] = 'Budowa - floty';
$LNG['modul_5'] = 'Budowa - obrona';
$LNG['modul_6'] = 'Lista znajomych';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'DM-Bank';
$LNG['modul_9'] = 'Flota';
$LNG['modul_10'] = 'Handlarz Floty';
$LNG['modul_41'] = 'Skróty floty';
$LNG['modul_11'] = 'Galaktyka';
$LNG['modul_12'] = 'Hala Sław';
$LNG['modul_13'] = 'Handlarz';
$LNG['modul_14'] = 'Info';
$LNG['modul_15'] = 'Imperium';
$LNG['modul_32'] = 'Misja - Wydobywaj';
$LNG['modul_42'] = 'Misja - AKS';
$LNG['modul_1'] = 'Misja - Atakuj';
$LNG['modul_31'] = 'Misja - DM-Misja';
$LNG['modul_30'] = 'Misja - Ekspedycje';
$LNG['modul_33'] = 'Misja - Zostań';
$LNG['modul_35'] = 'Misja - Kolonizuj';
$LNG['modul_24'] = 'Misja - Szpieguj';
$LNG['modul_36'] = 'Misja - Stacjonuj';
$LNG['modul_34'] = 'Misja - Transport';
$LNG['modul_29'] = 'Misja - Niszcz';
$LNG['modul_16'] = 'Wiadomości';
$LNG['modul_17'] = 'Notatki';
$LNG['modul_18'] = 'Oficerowie';
$LNG['modul_19'] = 'Falanga';
$LNG['modul_20'] = 'Karta Gracza';
$LNG['modul_21'] = 'Pręgierz';
$LNG['modul_40'] = 'Atak Rakietowy';
$LNG['modul_22'] = 'Rekordy';
$LNG['modul_23'] = 'Zasoby';
$LNG['modul_38'] = 'Sprzedawca złomu';
$LNG['modul_25'] = 'Statystyki';
$LNG['modul_37'] = 'Baner';
$LNG['modul_26'] = 'Wyszukiwarka';
$LNG['modul_27'] = 'Badania techniczne';
$LNG['modul_28'] = 'Technologia';
$LNG['modul_45'] = "Informacje o wszechświecie";
$LNG['mod_module'] = 'Moduły';
$LNG['mod_info'] = 'Moduły w grze <br><font color="red">Admini mogą dalej używać nie aktywne opcje!</font>';
$LNG['mod_active'] = 'AKTYWNY';
$LNG['mod_deactive'] = 'NIE AKTYWNY';
$LNG['mod_change_active'] = 'Aktywuj';
$LNG['mod_change_deactive'] = 'Deaktywuj';

//News

$LNG['nws_news'] = 'News';
$LNG['nws_head_create'] = 'Dodaj News';
$LNG['nws_head_edit'] = 'Edytuj News %s';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Tytuł';
$LNG['nws_date'] = 'Data';
$LNG['nws_from'] = 'Od';
$LNG['nws_del'] = 'Usuń';
$LNG['nws_confirm'] = 'Jesteś pewien że chcesz to opublikować %s ?';
$LNG['nws_create'] = 'Napisz news';
$LNG['nws_total'] = 'Łącznie %d';
$LNG['nws_content'] = 'Zawartość';

//Mod Versions Control

$LNG['mvc_title'] = 'Tytuł';
$LNG['mvc_author'] = 'Autor';
$LNG['mvc_version'] = 'Wersja';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'Update aktualny!';
$LNG['mvc_update_no'] = 'Aktualna wersja zainstalowana!';
$LNG['mvc_update_version'] = 'Aktualizuj wersję';
$LNG['mvc_update_date'] = 'Wydany';
$LNG['mvc_announcement'] = 'Ogłoszenia';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Opis';

//Universe Page
$LNG['uvs_id'] = 'Universum ID';
$LNG['uvs_name'] = 'Nazwa';
$LNG['uvs_speeds'] = 'Ustawienia prędkości (G/F/R/E)'; // (Game/Fleet/Resource/Expedition)
$LNG['uvs_speeds_full'] = 'Ustawienia prędkości (Game/Fleet/Resource/Expedition)';
$LNG['uvs_players'] = 'Gracz';
$LNG['uvs_inactive'] = 'Nie aktywny gracz';
$LNG['uvs_open'] = 'Status';
$LNG['uvs_export'] = 'Export';
$LNG['uvs_delete'] = 'Usuń';
$LNG['uvs_actions'] = 'Akcje';
$LNG['uvs_on'] = 'otwórz';
$LNG['uvs_off'] = 'zamknij';
$LNG['uvs_new'] = 'Nowe uniwersum';
$LNG['uvs_planets'] = 'Planety';
$LNG['uvs_upload'] = 'Załaduj';
$LNG['uvs_error'] = 'Niepoprawny lub błędny plik!';
$LNG['uvs_reload'] = 'Załaduj ponownie';
$LNG['uvs_back'] = 'Powrót';

//Update Page
$LNG['up_weiter'] = 'Dalej';
$LNG['up_kein_update'] = 'Brak dostępnych aktualizacji!';
$LNG['up_ok_update'] = 'OK! - Zaktualizowano';
$LNG['up_error_update'] = 'ERROR! - Nie mogę załądować danych';
$LNG['up_delete_file'] = 'Usunięto';
$LNG['up_error_delete_file'] = 'ERROR! - nie można plików usunąć';
$LNG['up_update_ok_rev'] = 'UPDATE: OK! Do wersji: ';
$LNG['up_download_patch_files'] = 'Ściągnij patch';
$LNG['up_aktuelle_updates'] = 'Aktualne aktualizacje';
$LNG['up_momentane_version'] = 'Aktualna wersja';
$LNG['up_alte_updates'] = 'Stare aktualizacje';
$LNG['up_revision'] = 'Wersja ';
$LNG['up_add'] = 'Dodaj:';
$LNG['up_edit'] = 'Edytuj:';
$LNG['up_del'] = 'Usuń:';
$LNG['up_submit'] = 'Wyślij';
$LNG['up_version'] = 'Wersja';
$LNG['up_chmod_error'] = "Brak dostępu do zappisu w folderach :\n\n";
$LNG['up_need_curl'] = 'Błąd: cURL nie dostępny.<br />UpdateSystem gry ultimateXnova używa cURL, do pobrania aktualnych plików.';
$LNG['up_no_xml_ext'] = 'Błąd: XML Parser nie dostępny.<br />UpdateSystem gry ultimateXnova używa XML Parser, do przetwarzania plików.';
$LNG['up_offline'] = 'Update nie dostępny.';

//Chat Page -- PL ??
$LNG['ch_socket_chatid_info'] = 'ID can be used to distinguish between different chat installations using the same socket server';
$LNG['ch_socket_port_info'] = 'Defines the port of the socket server';
$LNG['ch_socket_ip_info'] = 'Defines the IP of the socket server used to connect from server side to broadcast update messages';
$LNG['ch_socket_host_info'] = 'Defines the hostname of the socket server used to connect from client side (the server hostname is used if set to null)';
$LNG['ch_socket_chatid'] = 'Socket ChatID';
$LNG['ch_socket_port'] = 'Socket Port';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Socket Hostname';
$LNG['ch_socket_active'] = 'Socket dziala?';
$LNG['ch_socket'] = 'Ustawienia Socket Servera';
$LNG['ch_closed'] = 'Chat zamkniety?';
$LNG['ch_allowchan'] = 'Możliwe tworzenie prywatnych kanałów';
$LNG['ch_allowmes'] = 'Możliwe wysyłanie prywatanych wiadomości';
$LNG['ch_allowcelmes'] = 'Usun wlasne wiadomosci';
$LNG['ch_logmessage'] = 'Aktywacja logowania wiadomości';
$LNG['ch_nickchange'] = 'Możliwość zmiany nicka';
$LNG['ch_botname'] = 'Nazwa bota';
$LNG['ch_channelname'] = 'Standardowa nazwa kanału';

//Active Page
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Nazwa Użytkownika';
$LNG['ap_datum'] = 'Data';
$LNG['ap_email'] = 'E-Mail';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Aktywuj';
$LNG['ap_status'] = 'Status';
$LNG['ap_del'] = 'Usuń';
$LNG['ap_sicher'] = 'Jesteś pewien żę ';
$LNG['ap_entfernen'] = ' chcesz usunąć?';
$LNG['ap_insgesamt'] = 'Łącznie ';
$LNG['ap_nicht_aktivierte'] = ' nie aktywni użytkownicy.';
$LNG['ap_nicht_aktivierte_user'] = 'Nie aktywowani użytkownicy';

//MultiIPPage
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'User';
$LNG['mip_known'] = 'Zatwierdzony?';

//Admin Log
$LNG['log_log'] = 'Log';
$LNG['log_menu'] = 'Zobacz Logi';
$LNG['log_admin'] = 'Administrator';
$LNG['log_time'] = 'Data';
$LNG['log_target_user'] = 'zmiany u gracza';
$LNG['log_target_planet'] = 'zmiany na planecie';
$LNG['log_target_universe'] = 'zmiany na uniwersum';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Zobacz';
$LNG['log_info'] = 'Informacje';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Wcześniej';
$LNG['log_new'] = 'Później';
$LNG['log_player'] = 'Edytowani gracze';
$LNG['log_planet'] = 'Edytowane planety';
$LNG['log_settings'] = 'Edytowane ustawienia';
$LNG['log_present'] = 'Rozdane upominki';
$LNG['log_cat'] = 'Wybierz kategorię logów:';
$LNG['log_no_data'] = 'Brak danych!';
$LNG['log_ssettings'] = 'Ustawienia serwera';
$LNG['log_usettings'] = 'Ustawienia uniwersum';
$LNG['log_statsettings'] = 'Ustawienia statystyk';
$LNG['log_chatsettings'] = 'Ustawienia Chat';
$LNG['log_disclamersettings'] = 'Kontakt';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Universum';

//Cronjobs
$LNG['cronName_referral'] = 'Bonus dla poleconych';
$LNG['cronName_statistic'] = 'Statystyka';
$LNG['cronName_daily'] = 'Zadania dzienne';
$LNG['cronName_cleaner'] = 'Usuń przestarzałe dane';
$LNG['cronName_inactive'] = 'Usuń nie aktywnych';
$LNG['cronName_tracking'] = 'Wyślij statystyki na główny serwer.';
$LNG['cronName_databasedump'] = 'Backup bazy danych';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Nazwa';
$LNG['cronjob_min'] = 'Minuty';
$LNG['cronjob_hours'] = 'Godziny';
$LNG['cronjob_dom'] = 'Dni';
$LNG['cronjob_month'] = 'Miesiące';
$LNG['cronjob_dow'] = 'Tygodnie';
$LNG['cronjob_class'] = 'Klasa';
$LNG['cronjob_nextTime'] = 'Następne wykonanie';
$LNG['cronjob_inActive'] = 'Aktywne';
$LNG['cronjob_edit'] = 'Edytuj';
$LNG['cronjob_delete'] = 'Usuń';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Ustaw nowe zadanie';

$LNG['cronjob_desc'] = 'Tutaj możesz podejrzeć zadanie wykonywane przez Crona, jak również je ustawiać i modyfikować. Uwaga! Możesz tu zmienić wszystko - Ostrożnie!';
$LNG['cronjob_desc_name'] = 'Nazwa dla zadania.';
$LNG['cronjob_desc_class'] = 'Eingabe der aufzurufenden Klasse. Soll includes/classes/cronjobs/foo.class.php aufgerufen werden, muss \'foo\' eingetragen werden.';  // TODO

$LNG['cronjob_error_name'] = 'Nie podałeś nazwy!';
$LNG['cronjob_error_min'] = 'Nie zdefiniowałeś minut!';
$LNG['cronjob_error_hours'] = 'Nie zdefiniowałeś godzin!';
$LNG['cronjob_error_month'] = 'Nie podałeś miesięcy!';
$LNG['cronjob_error_dow'] = 'Nie podałeś tygodni!';
$LNG['cronjob_error_dom'] = 'Nie podałeś dni!';
$LNG['cronjob_error_class'] = 'Nie ustawiłeś klasy!';
$LNG['cronjob_error_filenotfound'] = 'Nie znaleziono pliku: ';
$LNG['cronjob_selectall'] = 'Wszystkie';

$LNG['cronjob_lock'] = 'Zablokowane';
$LNG['cronjob_is_lock'] = 'Tak';
$LNG['cronjob_is_unlock'] = 'Nie';

$LNG['cronjob_inactive'] = 'Tak';
$LNG['cronjob_active'] = 'Nie';

// Giveaway
$LNG['ga_success'] = 'Udane!';
$LNG['ga_selectplanettype'] = 'Wybierz conajmniej jedną planetę!';
$LNG['ga_definetarget'] = 'Różna cele';
$LNG['ga_planettypes'] = 'Typ planety';
$LNG['ga_homecoordinates'] = 'Tylko koordynaty planety domowej';
$LNG['ga_no_inactives'] = 'Wyklucz nie aktywnych';

// Old SupportTicket Keys
$LNG['supp_header'] = 'Pomoc techniczna';
$LNG['supp_header_g'] = 'Zamknięte wiadomości';

$LNG['ticket_id'] = '#Ticket-ID';
$LNG['subject'] = 'Temat';
$LNG['status'] = 'Status';
$LNG['ticket_posted'] = 'Wiadomość od';
$LNG['ticket_new'] = 'Utwórz nową wiadomość';
$LNG['input_text'] = 'Opis:';
$LNG['answer_new'] = 'Odpowiedz:';
$LNG['text'] = 'Szczegóły';
$LNG['message_a'] = 'Status wiadomości:';
$LNG['sendit_a'] = 'Wiadomość dodano.';
$LNG['message_t'] = 'Status wiadomości:';
$LNG['supp_send'] = 'Wyślij';
$LNG['sendit_t'] = 'Wiadomość wysłana.';
$LNG['close_t'] = 'Wiadomość zamknięta.';
$LNG['sendit_error'] = 'Błąd:';
$LNG['sendit_error_msg'] = 'Zapomniałeś czegoś dodać!';
$LNG['supp_admin_system'] = 'Pomoc techniczna - Adminpanel';
$LNG['close_ticket'] = 'Zamknij wiadomość';
$LNG['open_ticket'] = 'Otwórz wiadomość';
$LNG['player'] = 'Nazwa gracza';
$LNG['supp_ticket_close'] = 'Wiadomość zamknięta';
$LNG['supp_close'] = 'Zamknięte';
$LNG['supp_open'] = 'Otwórz';
$LNG['supp_admin_answer'] = 'Admin- Odpowiedź';
$LNG['supp_player_write'] = '%s napisał o %s';
$LNG['supp_player_answer'] = 'Odpowiedź gracza';

// SQL-Dumper

$LNG['du_header'] = 'Baza danych - ustawienia kopii';
$LNG['du_submit'] = 'Wyślij';
$LNG['du_select_all_tables'] = 'Wszystkie Tabele';
$LNG['du_choose_tables'] = 'Wybierz tabele';
$LNG['du_success'] = 'Utworzono kopię pomyślnie! Dane: %s';
$LNG['du_not_tables_selected'] = 'Nie wybrałeś tabel!';
// Translated into Polish by Sirgomo . All rights reversed (C) 2012
// Edited by TheRavikin. All rights resteemed (C) 2018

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
$LNG['es_factors'] = 'Współczynniki';
$LNG['es_factor_resources'] = 'Współczynnik ilości surowców, które otrzymuje gracz (1 = standard, 2 = podwójnie, 0.5 = połowa)';
$LNG['es_factor_ships'] = 'Współczynnik ilości statków, które otrzymuje gracz (1 = standard, 2 = podwójnie, 0.5 = połowa)';
$LNG['es_probabilities'] = 'Prawdopodobieństwa';
$LNG['es_chances_percent_resources'] = 'Szansa na znalezienie surowców (procent)';
$LNG['es_chances_percent_darkmatter'] = 'Szansa na znalezienie Czarnej Materii (procent)';
$LNG['es_chances_percent_ships'] = 'Szansa na znalezienie statków (procent)';
$LNG['es_chances_percent_pirates'] = 'Szansa na spotkanie piratów (procent)';
$LNG['es_darkmatter_yield'] = 'Ilość znalezionej Czarnej Materii';
$LNG['ad_infos_title'] = 'Informacje';
$LNG['ad_infos_copy'] = 'Kopiuj do zgłoszenia błędu';
$LNG['ad_infos_copied'] = 'Skopiowano';
$LNG['ad_infos_ext'] = 'Rozszerzenia';
$LNG['ml_deleted'] = 'Wiadomość usunięta';
$LNG['se_storage_producion_speed'] = 'Mnożnik pojemności magazynów';
$LNG['se_messages'] = 'Wiadomości';
$LNG['se_message_delete_behavior'] = 'Sposób usuwania wiadomości';
$LNG['se_message_delete_behavior_0'] = 'Usuwaj wiadomości od razu';
$LNG['se_message_delete_behavior_1'] = 'Usuwaj wiadomości po pewnym czasie';
$LNG['se_message_delete_days'] = 'Trwale usuń skasowane wiadomości po x dniach.';
$LNG['se_daily_bonus_dm'] = 'Bonus za logowanie: Czarna Materia dziennie (0 = wył.)';
$LNG['se_daily_bonus_streak_dm'] = 'Bonus za logowanie: dodatkowo za każdy kolejny dzień';
$LNG['se_daily_bonus_streak_max'] = 'Bonus za logowanie: seria liczona do dnia';
$LNG['se_disclaimerName'] = 'Imię i nazwisko / firma (z formą prawną)';
$LNG['se_disclaimerResponsible'] = 'Odpowiedzialny zgodnie z § 18 ust. 2 MStV (imię, nazwisko i adres, puste = jak wyżej)';
$LNG['se_disclaimerRegister'] = 'Wpis do rejestru (sąd i numer, jeśli dotyczy)';
$LNG['se_disclaimerVat'] = 'Numer VAT UE (jeśli dotyczy)';
$LNG['an_menu'] = 'Statystyki i odwiedzający';
$LNG['an_title'] = 'Statystyki i odwiedzający';
$LNG['an_range'] = 'Okres';
$LNG['an_days'] = 'dni';
$LNG['an_visitors_today'] = 'Odwiedzający dzisiaj';
$LNG['an_visitors_range'] = 'Odwiedzający w okresie';
$LNG['an_mobile_share'] = 'Udział urządzeń mobilnych';
$LNG['an_online_now'] = 'Online (15 min)';
$LNG['an_dau'] = 'Aktywni gracze dzisiaj';
$LNG['an_wau'] = 'Aktywni w 7 dni';
$LNG['an_mau'] = 'Aktywni w 30 dni';
$LNG['an_regs_range'] = 'Rejestracje';
$LNG['an_active_share'] = 'Aktywni gracze (30 dni)';
$LNG['an_chart_visits'] = 'Odwiedziny stron publicznych';
$LNG['an_chart_players'] = 'Aktywność graczy';
$LNG['an_uniques'] = 'Odwiedzający';
$LNG['an_views'] = 'Wyświetlenia';
$LNG['an_active'] = 'Aktywni gracze';
$LNG['an_regs'] = 'Rejestracje';
$LNG['an_top'] = 'Najaktywniejsi gracze';
$LNG['an_player'] = 'Gracz';
$LNG['an_days_active'] = 'Aktywne dni';
$LNG['an_points'] = 'Punkty';
$LNG['an_last'] = 'Ostatnio online';
$LNG['an_weekdays'] = 'Aktywność wg dni tygodnia';
$LNG['an_pages'] = 'Strony';
$LNG['an_page'] = 'Strona';
$LNG['an_refs'] = 'Źródła';
$LNG['an_source'] = 'Źródło';
$LNG['an_empty'] = 'Brak danych w tym okresie.';
$LNG['an_no_refs'] = 'Brak odwiedzających z innych stron.';
$LNG['an_privacy'] = 'Bez plików cookie i bez zapisywania adresów IP. Boty nie są liczone.';
$LNG['an_page_index'] = 'Strona główna';
$LNG['an_page_register'] = 'Rejestracja';
$LNG['an_page_news'] = 'Aktualności';
$LNG['an_page_rules'] = 'Regulamin';
$LNG['an_page_battleHall'] = 'Hala sław';
$LNG['an_page_disclaimer'] = 'Nota prawna';
$LNG['an_page_privacy'] = 'Prywatność';
$LNG['adm_unis_title'] = 'Wszechświaty';
$LNG['adm_unis_saved'] = 'Nazwy zapisane.';
$LNG['adm_unis_name'] = 'Nazwa';
$LNG['adm_unis_players'] = 'Gracze';
$LNG['adm_unis_active'] = 'Aktywni (7 dni)';
$LNG['adm_unis_state'] = 'Status';
$LNG['adm_unis_open'] = 'Otwarty';
$LNG['adm_unis_closed'] = 'Zamknięty';
$LNG['adm_unis_main'] = 'Główny';
$LNG['adm_unis_settings'] = 'Ustawienia';
$LNG['adm_unis_save'] = 'Zapisz nazwy';
$LNG['adm_unis_create_q'] = 'Na pewno utworzyć nowy wszechświat?';
$LNG['se_search_all'] = 'Wszystkie pola';
$LNG['se_search_placeholder'] = 'Nazwa, e-mail, ID lub IP …';
$LNG['qe_name'] = 'Nazwa';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Misja - HANDEL';
$LNG['modul_46'] = 'Misja - TRANSFER';
$LNG['modul_47'] = 'Informacje o serwerze';
$LNG['modul_48'] = 'Alarm ataku';
$LNG['modul_49'] = 'Przeniesienie';
$LNG['modul_50'] = 'Automatyczna ekspedycja';
$LNG['modul_51'] = 'Zbieranie kopalni';
$LNG['modul_52'] = 'Symulator lotu';
$LNG['modul_53'] = 'Lista zmian';
$LNG['modul_54'] = 'Logowanie - Aktualności';
$LNG['modul_55'] = 'Logowanie - Zrzuty ekranu';
$LNG['modul_56'] = 'Logowanie - Lista banów';
$LNG['modul_57'] = 'Logowanie - Hala sław';
$LNG['modul_58'] = 'Logowanie - Nota prawna';
$LNG['modul_59'] = 'Logowanie - Google';
$LNG['modul_60'] = 'Logowanie - Discord';
$LNG['modul_61'] = 'Strona pytań';
$LNG['modul_62'] = 'Wybór planety';
$LNG['modul_63'] = 'Znajdź szczątki';
$LNG['modul_64'] = 'Targowisko';
$LNG['theme_adm_login'] = 'Logowanie i strona startowa';
$LNG['theme_adm_login_same'] = 'Ten sam kolor co wszechświat';
$LNG['theme_adm_bg_3d'] = 'Przestrzeń 3D';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Gracz sterowany przez komputer';
$LNG['se_bot_count'] = '(w tym %d botów)';
$LNG['bot_col_stance'] = 'Postawa';
$LNG['bot_stance_aggressive'] = 'Agresywny';
$LNG['bot_stance_neutral'] = 'Neutralny';
$LNG['bot_stance_passive'] = 'Pasywny';
$LNG['nws_scope'] = 'Widoczność';
$LNG['nws_scope_both'] = 'Publicznie i w grze';
$LNG['nws_scope_public'] = 'Publicznie';
$LNG['nws_scope_ingame'] = 'W grze';
$LNG['nws_style'] = 'Wygląd';
$LNG['nws_style_default'] = 'Domyślny';
$LNG['nws_style_info'] = 'Info';
$LNG['nws_style_warn'] = 'Ostrzeżenie';
$LNG['nws_style_alert'] = 'Alarm';
$LNG['nws_on_login'] = 'Pokaż na stronie logowania';
$LNG['news_cat_general'] = 'Ogólne';
$LNG['news_cat_update'] = 'Aktualizacja';
$LNG['news_cat_event'] = 'Wydarzenie';
$LNG['news_cat_maintenance'] = 'Konserwacja';
$LNG['news_cat_community'] = 'Społeczność';
$LNG['nws_category'] = 'Kategoria';
$LNG['nws_lang_add'] = 'Dodaj język';
$LNG['nws_lang_base'] = 'Język główny';
$LNG['nws_ed_bold'] = 'Pogrubienie';
$LNG['nws_ed_italic'] = 'Kursywa';
$LNG['nws_ed_underline'] = 'Podkreślenie';
$LNG['nws_ed_strike'] = 'Przekreślenie';
$LNG['nws_ed_heading'] = 'Nagłówek';
$LNG['nws_ed_paragraph'] = 'Akapit';
$LNG['nws_ed_ul'] = 'Lista punktowana';
$LNG['nws_ed_ol'] = 'Lista numerowana';
$LNG['nws_ed_quote'] = 'Cytat';
$LNG['nws_ed_link'] = 'Wstaw link';
$LNG['nws_ed_unlink'] = 'Usuń link';
$LNG['nws_ed_clear'] = 'Wyczyść formatowanie';
$LNG['nws_ed_url'] = 'Adres linku';
