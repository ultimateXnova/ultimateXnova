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

// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "RapidFire Einstellungen";
$LNG['rf_rapidfire_rules'] = "Rapidfire Regeln";
$LNG['rf_add_new_rapidfire_rule'] = "Neue Rapidfire Regel hinzufügen";
$LNG['rf_turn_back_to_default'] = "Auf Standardeinstellungen zurücksetzen";
$LNG['rf_against'] = "Gegen";
$LNG['rf_shoots'] = "Schießt";
$LNG['rf_action'] = "Aktion";
$LNG['rf_modify'] = "Bearbeiten";
$LNG['rf_add_new_rule'] = "Neue Regel hinzufügen";
$LNG['rf_from'] = "Von";
$LNG['rf_to'] = "Nach";
$LNG['rf_shoots'] = "Schießt";
$LNG['rf_save'] = "Speichern";
$LNG['rf_err_update_1'] = "Eingaben sind leer oder falsche element_id";
$LNG['rf_err_remove_1'] = "Falsche Eingabe";
$LNG['rf_err_add_1'] = "Fehlende Formulardaten, Eingaben prüfen";
$LNG['rf_err_add_2'] = "Diese Regel existiert bereits, zum Ändern bearbeiten";
$LNG['rf_suc_add'] = "Erfolgreich hinzugefügt";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Gebäudeeinstellungen";
$LNG['gsb_settings'] = "Einstellungen";
$LNG['gsb_add_new_building'] = "Neues Gebäude hinzufügen";
$LNG['gsb_default_settings'] = "Standardeinstellungen [Gebäude]";
$LNG['gsb_cost_grow_factor'] = "Kostensteigerungsfaktor";
$LNG['gsb_base_cost_metal'] = "Grundkosten Metall";
$LNG['gsb_base_cost_crystal'] = "Grundkosten Kristall";
$LNG['gsb_base_cost_deu'] = "Grundkosten Deuterium";
$LNG['gsb_base_cost_energy'] = "Grundkosten Energie";
$LNG['gsb_base_cost_dm'] = "Grundkosten DM";
$LNG['gsb_modify'] = "Ändern";

// auth google
$LNG['google_auth_settings'] = "Google Auth Verbindungseinstellungen";
$LNG['google_auth_info'] = "Diese Funktion kann auf der Modulseite aktiviert/deaktiviert werden.\n
Registrieren Sie sich in der Google API Console und holen Sie sich Ihre Client- und Secret-IDs von Google.\n
Legen Sie Ihre Callback-URL korrekt in der Google API Console fest,\n die Seite sollte immer googleAuth sein und der Modus sollte immer callback sein.\n
Ihre Callback-URLs aus der API Console müssen mit der Callback-URL dieses Formulars übereinstimmen.\n
Verwenden Sie https, wenn Sie SSL haben.";
$LNG['google_auth_client_id'] = "Client-ID:";
$LNG['google_auth_client_secret'] = "Client-Secret:";
$LNG['google_auth_callback_url'] = "Callback-URL [ vollständiger Link ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Discord-Auth Verbindungseinstellungen";

$LNG['discord_auth_info'] = "Diese Funktion kann auf der Modulseite aktiviert/deaktiviert werden.\n
Registrieren Sie sich im Discord Developer Portal, erstellen Sie eine Anwendung und erhalten Sie Ihre Client ID + Client Secret.\n
Legen Sie Ihre Callback-URI korrekt in den Discord OAuth2-Einstellungen fest,\n die Seite muss immer discordAuth sein und der Modus immer callback.\n
z.B.: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Ihre Callback-URI im Developer Portal muss exakt mit der Callback-URL dieses Formulars übereinstimmen.\n
Die Auswahl des Scopes als email ist im Discord Developer Portal ausreichend.\n
Verwenden Sie https, wenn SSL aktiviert ist.";

$LNG['discord_auth_client_id'] = "Client-ID:";
$LNG['discord_auth_client_secret'] = "Client-Secret:";
$LNG['discord_auth_redirect_url'] = "Redirect-URL [ vollständiger Link ]";
$LNG['discord_auth_callback_url'] = "Callback-URL [ vollständiger Link ] [z.B.: http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = 'Flottenverlust';
$LNG['es_allow_fleet_delay'] = 'Verspätung';
$LNG['es_allow_fleet_speedup'] = 'Frühere Rückkehr';
$LNG['es_allow_wars'] = 'Kämpfe';
$LNG['es_allow_dm_finding'] = 'Dunkle Materie';
$LNG['es_allow_resources_finding'] = 'Rohstoffe';
$LNG['es_allow_ships_finding'] = 'Schiffe';
$LNG['es_consider_hold_time'] = 'Haltezeit zählt';
$LNG['es_consider_same_coordinate'] = 'Abgesuchte Positionen bringen weniger';
$LNG['es_min_dm_small_event'] = 'Kleiner Fund, mindestens';
$LNG['es_max_dm_small_event'] = 'Kleiner Fund, höchstens';
$LNG['es_min_dm_large_event'] = 'Großer Fund, mindestens';
$LNG['es_max_dm_large_event'] = 'Großer Fund, höchstens';
$LNG['es_min_dm_very_large_event'] = 'Sehr großer Fund, mindestens';
$LNG['es_max_dm_very_large_event'] = 'Sehr großer Fund, höchstens';
$LNG['es_factors'] = "Faktoren";
$LNG['es_factor_resources'] = 'Menge der Rohstoffe';
$LNG['es_factor_ships'] = 'Menge der Schiffe';
$LNG['es_probabilities'] = "Wahrscheinlichkeiten";
$LNG['es_chances_percent_resources'] = 'Rohstoffe';
$LNG['es_chances_percent_darkmatter'] = 'Dunkle Materie';
$LNG['es_chances_percent_ships'] = 'Schiffe';
$LNG['es_chances_percent_pirates'] = 'Piraten';
$LNG['es_darkmatter_yield'] = "Ertrag an Dunkler Materie";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = 'Minen sammeln während eines Angriffs';
$LNG['cm_time'] = 'Minen sammeln: Zeitraum';

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = 'Flotte zieht sofort mit';
$LNG['rl_price_dm'] = 'Preis';
$LNG['rl_next_time'] = 'Wartezeit bis zum nächsten Mal';
$LNG['rl_jump_gate_cd_after_relocate'] = 'Sprungtor danach gesperrt';

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Metall (Start)";
$LNG['cs_crystal_start'] = "Kristall (Start)";
$LNG['cs_deuterium_start'] = "Deuterium (Start)";
$LNG['cs_metal_mine_start'] = "Metallmine Stufe";
$LNG['cs_crystal_mine_start'] = "Kristallmine Stufe";
$LNG['cs_deuterium_synthesizer_start'] = "Deuteriummine Stufe";
$LNG['cs_solar_plant_start'] = "Solarkraftwerk Stufe";
$LNG['cs_fusion_plant_start'] = "Fusionskraftwerk Stufe";
$LNG['cs_robot_factory_start'] = "Roboterfabrik Stufe";
$LNG['cs_nanite_factory_start'] = "Nanitenfabrik Stufe";
$LNG['cs_shipyard_start'] = "Raumschiffswerft Stufe";
$LNG['cs_metal_storage_start'] = "Metallspeicher Stufe";
$LNG['cs_crystal_storage_start'] = "Kristallspeicher Stufe";
$LNG['cs_deuterium_tank_start'] = "Deuteriumspeicher Stufe";
$LNG['cs_research_lab_start'] = "Labor Stufe";
$LNG['cs_terraformer_start'] = "Terraformer Stufe";
$LNG['cs_university_start'] = "Universität Stufe";
$LNG['cs_ally_deposit_start'] = "Allianzdepot Stufe";
$LNG['cs_missile_silo_start'] = "Raketensilo Stufe";
$LNG['cs_small_cargo_start'] = "Kleines Frachtschiff (Menge)";
$LNG['cs_big_cargo_start'] = "Großes Frachtschiff (Menge)";
$LNG['cs_light_hunter_start'] = "Leichter Jäger (Menge)";
$LNG['cs_heavy_hunter_start'] = "Schwerer Jäger (Menge)";
$LNG['cs_cruiser_start'] = "Kreuzer (Menge)";
$LNG['cs_battle_ship_start'] = "Schlachtschiff (Menge)";
$LNG['cs_colony_ship_start'] = "Kolonieschiff (Menge)";
$LNG['cs_recycler_start'] = "Recycler (Menge)";
$LNG['cs_espionage_probe_start'] = "Spionagesonde (Menge)";
$LNG['cs_bomber_ship_start'] = "Bomber (Menge)";
$LNG['cs_solar_satellite_start'] = "Solarsatellit (Menge)";
$LNG['cs_destroyer_start'] = "Zerstörer (Menge)";
$LNG['cs_death_star_start'] = "Todesstern (Menge)";
$LNG['cs_ev_transporter_start'] = "EV Transporter (Menge)";
$LNG['cs_star_crasher_start'] = "Sternenzerstörer (Menge)";
$LNG['cs_dm_ship_start'] = "DM Schiff (Menge)";
$LNG['cs_orbital_station_start'] = "Orbitalstation (Menge)";
$LNG['cs_rocket_launcher_start'] = "Raketenwerfer (Menge)";
$LNG['cs_light_laser_start'] = "Kleiner Laser (Menge)";
$LNG['cs_heavy_laser_start'] = "Großer Laser (Menge)";
$LNG['cs_gauss_cannon_start'] = "Gausskanone (Menge)";
$LNG['cs_ion_cannon_start'] = "Ionenkanone (Menge)";
$LNG['cs_plasma_turret_start'] = "Busterkanone (Menge)";
$LNG['cs_small_protection_shield_start'] = "Kleines Schutzschild (Menge)";
$LNG['cs_planet_protector_start'] = "Planetenverteidiger (Menge)";
$LNG['cs_big_protection_shield_start'] = "Großes Schutzschild (Menge)";
$LNG['cs_graviton_cannon_start'] = "Gravitationskanone (Menge)";
$LNG['cs_interceptor_misil_start'] = "Abfangrakete (Menge)";
$LNG['cs_interplanetary_misil_start'] = "Interplanetare Rakete (Menge)";

//-------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Server";
$LNG['ad_infos_server_infos'] = "Serverinformationen";
$LNG['ad_infos_php_version'] = "PHP-Version";
$LNG['ad_infos_jason_active'] = "JSON Active";
$LNG['ad_infos_bc_math_active'] = "BCMath Aktiv";
$LNG['ad_infos_curl_active'] = "cURL Aktiv";
$LNG['ad_infos_safe_mode'] = "Abgesicherter Modus";
$LNG['ad_infos_memory_limit'] = "Speicherlimit";
$LNG['ad_infos_mysql_cli_version'] = "MySQL-Client-Version";
$LNG['ad_infos_mysql_server_version'] = "MySQL Server-Version";
$LNG['ad_infos_error_log'] = "Fehlerprotokoll";
$LNG['ad_infos_timezone'] = "Zeitzone (PHP/CONF/USER)";
$LNG['ad_infos_db_suhosin'] = "Suhosin";
$LNG['ad_infos_db_version'] = "DB-Version";
$LNG['ad_infos_game'] = "Spiel";
$LNG['ad_infos_game_version'] = "Spielversion";
$LNG['ad_infos_game_address'] = "Spieladresse";
$LNG['ad_infos_game_pfad'] = "Spiel PFAD";
$LNG['ad_infos_browser'] = "Browser";
$LNG['ad_infos_yes'] = "Ja";
$LNG['ad_infos_no'] = "Nein";
$LNG['ad_infos_active'] = "Aktiv";
$LNG['ad_infos_inactive'] = "Inaktiv";
$LNG['ad_infos_title'] = 'Informationen';
$LNG['ad_infos_copy'] = 'Für Bugreport kopieren';
$LNG['ad_infos_copied'] = 'Kopiert';
$LNG['ad_infos_ext'] = 'Erweiterungen';

//---------------	GENERAL	------------------------//
$LNG['adm_login'] = 'Login';
$LNG['adm_username'] = 'Username';
$LNG['adm_password'] = 'Passwort';
$LNG['adm_absenden'] = 'Absenden';
$LNG['adm_password_info'] = 'Gebe dein Passwort ein, um dich zu vertifizeren!';
$LNG['adm_bad_password'] = 'Falsches Passwort!';
$LNG['404_page'] = 'Du hast nicht die nötige Berechtigung dazu';
$LNG['adm_cp_title'] = 'Administrationszentrum';
$LNG['adm_cp_index'] = 'Startseite';
$LNG['mu_moderation_page'] = 'Rechte';
$LNG['mu_universe'] = 'Universen';
$LNG['adm_cp_logout'] = 'Verlassen';
$LNG['adm_center'] = 'Admin-Center';
$LNG['adm_back_to_game'] = 'Zurück zum Spiel';
$LNG['adm_menu_search'] = 'Menü durchsuchen …';
$LNG['adm_grp_overview'] = 'Übersicht';
$LNG['adm_grp_config'] = 'Boni & Shop';
$LNG['adm_grp_universe'] = 'Wartung';
$LNG['adm_grp_players'] = 'Spieler';
$LNG['adm_grp_moderation'] = 'Moderation';
$LNG['adm_grp_communication'] = 'Kommunikation';
$LNG['adm_grp_tools'] = 'Werkzeuge';
$LNG['adm_grp_planets'] = 'Planeten & Flotten';
$LNG['adm_grp_server'] = 'Server';
$LNG['adm_grp_signin'] = 'Anmeldung & Registrierung';
$LNG['bot_control'] = 'Bot steuern';
$LNG['bot_inbox'] = 'Bot-Post';
$LNG['bot_inbox_intro'] = 'Nachrichten, die Spieler an Bots geschrieben haben. Antworten gehen im Namen des Bots raus.';
$LNG['bot_inbox_empty'] = 'Keine Nachrichten an Bots.';
$LNG['bot_inbox_from'] = 'von';
$LNG['bot_inbox_reply_as'] = 'Antwort als %s …';
$LNG['bot_inbox_send'] = 'Antworten';
$LNG['bot_inbox_mark_read'] = 'Als gelesen markieren';
$LNG['bot_msg_replied'] = 'Antwort gesendet.';
$LNG['bk_menu'] = 'Backups';
$LNG['bk_title'] = 'Backups';
$LNG['bk_intro'] = 'Automatische Sicherung der Datenbank: lokal und zusätzlich per SFTP/FTP, auf S3-kompatiblen Speicher oder per WebDAV. Läuft auch ohne Cronjob, ausgelöst durch Seitenaufrufe.';
$LNG['bk_tile_local'] = 'Lokale Backups';
$LNG['bk_tile_last'] = 'Letztes Backup';
$LNG['bk_tile_next'] = 'Nächstes Backup';
$LNG['bk_tile_targets'] = 'Externe Ziele';
$LNG['bk_off'] = 'aus';
$LNG['bk_last_result'] = 'Letzter Lauf:';
$LNG['bk_error'] = 'Fehler';
$LNG['bk_target_local'] = 'Lokal';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Zeitplan & Lokal';
$LNG['bk_interval'] = 'Alle … Stunden';
$LNG['bk_interval_hint'] = '0 = nur von Hand';
$LNG['bk_keep'] = 'Lokal aufbewahren';
$LNG['bk_keep_hint'] = 'Anzahl der neuesten Backups; ältere werden gelöscht';
$LNG['bk_local_note'] = 'Lokale Kopien liegen in includes/backups und sind über das Web nicht abrufbar.';
$LNG['bk_use_target'] = 'Backups hierhin kopieren';
$LNG['bk_protocol'] = 'Protokoll';
$LNG['bk_unencrypted'] = 'unverschlüsselt';
$LNG['bk_port'] = 'Port';
$LNG['bk_host'] = 'Server';
$LNG['bk_user'] = 'Benutzer';
$LNG['bk_pass'] = 'Passwort';
$LNG['bk_stored'] = 'gespeichert, leer lassen um es zu behalten';
$LNG['bk_path'] = 'Zielordner';
$LNG['bk_hostkey'] = 'Host-Key (MD5, optional)';
$LNG['bk_hostkey_hint'] = 'schützt SFTP gegen untergeschobene Server';
$LNG['bk_s3_note'] = 'Funktioniert mit AWS S3 und kompatiblen Diensten wie Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 oder MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'leer = AWS anhand der Region';
$LNG['bk_s3_region'] = 'Region';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Ordner im Bucket';
$LNG['bk_s3_key'] = 'Access Key';
$LNG['bk_s3_secret'] = 'Secret Key';
$LNG['bk_dav_note'] = 'Zum Beispiel Nextcloud, ownCloud oder ein NAS. Der Zielordner muss existieren.';
$LNG['bk_dav_url'] = 'Ordner-URL';
$LNG['bk_run_now'] = 'Backup jetzt erstellen';
$LNG['bk_files'] = 'Lokale Backups';
$LNG['bk_none'] = 'Noch keine Backups vorhanden.';
$LNG['bk_col_file'] = 'Datei';
$LNG['bk_col_date'] = 'Erstellt';
$LNG['bk_col_size'] = 'Größe';
$LNG['bk_download'] = 'Herunterladen';
$LNG['bk_delete'] = 'Löschen';
$LNG['bk_delete_confirm'] = 'Dieses Backup endgültig löschen?';
$LNG['bk_msg_saved'] = 'Gespeichert.';
$LNG['bk_msg_done'] = 'Backup erstellt und an alle Ziele übertragen.';
$LNG['bk_msg_partial'] = 'Backup erstellt, aber mindestens ein Ziel ist fehlgeschlagen (siehe unten).';
$LNG['bk_msg_failed'] = 'Backup fehlgeschlagen, siehe Fehlerprotokoll.';
$LNG['bk_msg_deleted'] = 'Backup gelöscht.';
$LNG['sec_menu'] = 'Sicherheit & E-Mail';
$LNG['sec_title'] = 'Sicherheit & E-Mail';
$LNG['sec_intro'] = 'Passwortregeln, Sperre nach Fehlversuchen, Zwei-Faktor-Anmeldung und das Postfach, über das das Spiel Mails verschickt.';
$LNG['sec_tile_len'] = 'Min. Passwortlänge';
$LNG['sec_tile_twofa'] = 'Spieler mit 2FA';
$LNG['sec_tile_locked'] = 'Gerade gesperrt';
$LNG['sec_tile_mail_on'] = 'Mailversand aktiv';
$LNG['sec_tile_mail_off'] = 'Mailversand aus';
$LNG['sec_rules'] = 'Passwörter & Anmeldung';
$LNG['sec_min_len'] = 'Mindestlänge';
$LNG['sec_mixed'] = 'Buchstaben und Ziffern verlangen';
$LNG['sec_common'] = 'Häufige Passwörter und den eigenen Namen ablehnen';
$LNG['sec_rules_note'] = 'Gilt für neue Passwörter (Registrierung, Passwort ändern). Passwörter werden mit bcrypt gespeichert, bis zu 128 Zeichen sind erlaubt.';
$LNG['sec_lockout'] = 'Sperre nach Fehlversuchen';
$LNG['sec_max_fail'] = 'Fehlversuche bis zur Sperre';
$LNG['sec_max_fail_hint'] = 'pro Konto; pro IP das Dreifache. 0 = aus.';
$LNG['sec_lock_minutes'] = 'Sperrdauer (Minuten)';
$LNG['sec_twofa'] = 'Zwei-Faktor per E-Mail';
$LNG['sec_twofa_players'] = 'Spieler dürfen Zwei-Faktor in den Einstellungen einschalten';
$LNG['sec_twofa_staff'] = 'Für Admins, Operatoren und Moderatoren Pflicht';
$LNG['sec_twofa_needs_mail'] = 'Ohne aktiven Mailversand wird kein Code verschickt; die Zwei-Faktor-Abfrage bleibt dann aus.';
$LNG['sec_unlock_all'] = 'Alle Sperren aufheben';
$LNG['sec_mail'] = 'SMTP-Postfach';
$LNG['sec_mail_intro'] = 'Über dieses Postfach gehen Bestätigungslinks, Anmeldecodes, Anmelde-Links und Passwort-Mails raus.';
$LNG['sec_mail_active'] = 'Mailversand aktiv';
$LNG['sec_mail_use'] = 'Versand über';
$LNG['sec_smtp_host'] = 'SMTP-Server';
$LNG['sec_smtp_port'] = 'Port';
$LNG['sec_smtp_ssl'] = 'Verschlüsselung';
$LNG['sec_smtp_ssl_none'] = 'keine (nicht empfohlen)';
$LNG['sec_smtp_user'] = 'Benutzername';
$LNG['sec_smtp_pass'] = 'Passwort';
$LNG['sec_smtp_pass_set'] = 'gespeichert, leer lassen um es zu behalten';
$LNG['sec_smtp_from'] = 'Absenderadresse';
$LNG['sec_test_mail'] = 'Testmail an mich';
$LNG['sec_msg_saved'] = 'Gespeichert.';
$LNG['sec_msg_mailsaved'] = 'Postfach gespeichert.';
$LNG['sec_msg_testok'] = 'Testmail verschickt, schau in dein Postfach.';
$LNG['sec_msg_testfail'] = 'Testmail fehlgeschlagen. Zugangsdaten prüfen (Fehlerprotokoll).';
$LNG['sec_msg_unlocked'] = 'Alle Sperren aufgehoben.';
$LNG['oauth_adm_menu'] = 'Login-Anbieter';
$LNG['oauth_adm_title'] = 'Login-Anbieter';
$LNG['oauth_adm_intro'] = 'Anmeldung und Registrierung mit GitHub, Microsoft, Twitch und GitLab. Ein Button erscheint auf der Startseite, sobald der Anbieter aktiv ist und ID und Secret eingetragen sind. Zusätzlich gibt es den Anmelde-Link per E-Mail, sobald der Mailversand aktiv ist.';
$LNG['oauth_adm_intro2'] = 'Jeder Anbieter erscheint als Button auf der Startseite, sobald er eingeschaltet und vollständig eingerichtet ist.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2-Link (aus dem Discord Developer Portal, mit scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Vorschlag übernehmen';
$LNG['oauth_adm_missing_lib'] = 'Die Google-Bibliothek (google/apiclient) ist nicht installiert, der Button bleibt ausgeblendet.';
$LNG['oauth_adm_incomplete'] = 'unvollständig';
$LNG['oauth_adm_off'] = 'aus';
$LNG['oauth_adm_active'] = 'aktiv';
$LNG['oauth_adm_enable'] = 'Anmeldung mit %s anbieten';
$LNG['oauth_adm_client_id'] = 'Client-ID';
$LNG['oauth_adm_secret'] = 'Client-Secret';
$LNG['oauth_adm_secret_set'] = 'gespeichert, leer lassen um es zu behalten';
$LNG['oauth_adm_callback'] = 'Callback-/Redirect-URL';
$LNG['oauth_adm_callback_hint'] = 'beim Anbieter genau so eintragen';
$LNG['oauth_adm_console'] = 'App bei %s anlegen';
$LNG['chat_adm_title'] = 'Chat';
$LNG['chat_adm_intro'] = 'Einstellungen, Filter, Discord-Anbindung, Meldungen und Stummschaltungen für den Spiel-Chat.';
$LNG['chat_adm_settings'] = 'Einstellungen';
$LNG['chat_adm_enabled'] = 'Chat aktiv (Spieler können schreiben)';
$LNG['chat_adm_rooms_multi'] = 'Kanäle: Global (alle Universen), Universum, Allianz und Direktnachrichten.';
$LNG['chat_adm_rooms_single'] = 'Kanäle: Universum, Allianz und Direktnachrichten. Ein globaler Chat erscheint erst ab zwei Universen.';
$LNG['chat_adm_max_len'] = 'Maximale Länge einer Nachricht';
$LNG['chat_adm_rate'] = 'Spamschutz';
$LNG['chat_adm_rate_hint'] = 'höchstens so viele Nachrichten pro Zeitfenster';
$LNG['chat_adm_rate_count'] = 'Nachrichten';
$LNG['chat_adm_rate_window'] = 'Sekunden';
$LNG['chat_adm_swear'] = 'Schimpfwörter';
$LNG['chat_adm_swear_hint'] = 'durch Komma oder Zeilen getrennt; erkannt werden auch Schreibweisen wie 4rsch oder a r s c h.';
$LNG['chat_adm_swear_default'] = '(Standardliste)';
$LNG['chat_adm_whitelist'] = 'Erlaubte Links';
$LNG['chat_adm_whitelist_hint'] = 'alle anderen Links werden zu [Link entfernt].';
$LNG['chat_adm_bot_idle'] = 'Bot-Gespräche nach Funkstille (Minuten)';
$LNG['chat_adm_bot_idle_hint'] = '0 = aus. Ist so lange niemand im Chat, unterhalten sich ein paar Bots. Schreibt ein Spieler, hören sie auf.';
$LNG['chat_adm_bot_now'] = 'Bot-Gespräch jetzt starten';
$LNG['chat_adm_discord'] = 'Discord';
$LNG['chat_adm_discord_help'] = 'Bot unter discord.com/developers anlegen, „Message Content Intent“ einschalten und mit den Rechten Kanäle ansehen, Nachrichten senden, Verlauf lesen, Reaktionen hinzufügen und Nachrichten verwalten einladen. Kanal-IDs per Rechtsklick → ID kopieren (Entwicklermodus).';
$LNG['chat_adm_token'] = 'Bot-Token';
$LNG['chat_adm_token_set'] = 'gespeichert, leer lassen um ihn zu behalten';
$LNG['chat_adm_token_none'] = 'noch keiner hinterlegt';
$LNG['chat_adm_token_remove'] = 'Token löschen (Discord trennen)';
$LNG['chat_adm_ch_global'] = 'Kanal für den globalen Chat';
$LNG['chat_adm_ch_uni'] = 'Kanal für %s';
$LNG['chat_adm_ch_admin'] = 'Admin-Kanal für Meldungen';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ löscht die Nachricht im Spiel, ✅ weist die Meldung ab.';
$LNG['chat_adm_sync'] = 'Jetzt synchronisieren';
$LNG['chat_adm_last_sync'] = 'Letzter Abgleich:';
$LNG['chat_adm_reports'] = 'Offene Meldungen';
$LNG['chat_adm_reports_none'] = 'Keine offenen Meldungen.';
$LNG['chat_adm_mutes'] = 'Stummgeschaltet';
$LNG['chat_adm_mutes_none'] = 'Niemand ist stummgeschaltet.';
$LNG['chat_adm_col_time'] = 'Zeit';
$LNG['chat_adm_col_room'] = 'Kanal';
$LNG['chat_adm_col_author'] = 'Verfasser';
$LNG['chat_adm_col_text'] = 'Nachricht';
$LNG['chat_adm_col_reporter'] = 'Gemeldet von';
$LNG['chat_adm_col_player'] = 'Spieler';
$LNG['chat_adm_col_until'] = 'Bis';
$LNG['chat_adm_col_by'] = 'Von';
$LNG['chat_adm_reason'] = 'Grund';
$LNG['chat_adm_delete'] = 'Nachricht löschen';
$LNG['chat_adm_dismiss'] = 'Meldung abweisen';
$LNG['chat_adm_unmute'] = 'Aufheben';
$LNG['chat_adm_already_deleted'] = 'bereits gelöscht';
$LNG['chat_adm_stat_total'] = 'Nachrichten';
$LNG['chat_adm_stat_today'] = 'Letzte 24 h';
$LNG['chat_adm_stat_discord'] = 'Aus Discord';
$LNG['chat_adm_stat_reports'] = 'Meldungen';
$LNG['chat_adm_stat_mutes'] = 'Stumm';
$LNG['chat_adm_msg_saved'] = 'Gespeichert.';
$LNG['chat_adm_msg_discord'] = 'Discord-Einstellungen gespeichert.';
$LNG['chat_adm_msg_badtoken'] = 'Das sieht nicht nach einem Discord-Bot-Token aus.';
$LNG['chat_adm_msg_notoken'] = 'Erst einen Bot-Token speichern.';
$LNG['chat_adm_msg_synced'] = 'Mit Discord abgeglichen.';
$LNG['chat_adm_msg_syncfail'] = 'Abgleich fehlgeschlagen, siehe Fehlerprotokoll.';
$LNG['chat_adm_msg_deleted'] = 'Nachricht gelöscht.';
$LNG['chat_adm_msg_dismissed'] = 'Meldung abgewiesen.';
$LNG['chat_adm_msg_unmuted'] = 'Stummschaltung aufgehoben.';
$LNG['chat_adm_msg_bottalk'] = 'Die Bots fangen an zu schreiben.';
$LNG['chat_adm_msg_nobots'] = 'Zu wenig aktive Bots für ein Gespräch.';
$LNG['bot_title'] = 'Bots';
$LNG['bot_intro'] = 'Bots spielen wie echte Spieler mit: Sie richten sich nach den Spielern in ihrer Umgebung, sind mal etwas weiter, mal etwas zurück, haben einen Tagesrhythmus und gründen eigene Allianzen.';
$LNG['bot_settings'] = 'Verhalten';
$LNG['bot_active'] = 'Bots aktiv (spielen per Cronjob)';
$LNG['bot_factor'] = 'Faktor (%)';
$LNG['bot_factor_hint'] = '100 = so weit wie der Durchschnitt der Spieler in der Nähe';
$LNG['bot_spread'] = 'Spannweite (± %)';
$LNG['bot_spread_hint'] = 'Wie weit einzelne Bots vom Faktor abweichen dürfen';
$LNG['bot_range'] = 'Bots liegen damit zwischen %s %% und %s %% der Spieler in ihrer Umgebung.';
$LNG['bot_radius'] = 'Umgebung (Systeme)';
$LNG['bot_radius_hint'] = 'Spieler in ± so vielen Systemen derselben Galaxie zählen als Nachbarn';
$LNG['bot_pace'] = 'Tempo';
$LNG['bot_pace_hint'] = 'Ausbaustufen pro Online-Sitzung, bis das Ziel erreicht ist';
$LNG['bot_alliances'] = 'Bots dürfen Allianzen gründen und beitreten';
$LNG['bot_alliance_size'] = 'Maximale Mitglieder pro Bot-Allianz';
$LNG['bot_create'] = 'Bots anlegen';
$LNG['bot_count'] = 'Anzahl';
$LNG['bot_galaxy'] = 'Galaxie';
$LNG['bot_galaxy_hint'] = '0 = in der Nähe zufälliger Spieler';
$LNG['bot_catch_up'] = 'Sofort auf das Niveau der Umgebung bringen';
$LNG['bot_names_hint'] = 'Namen entstehen aus einem Generator mit vielen Stilen (Spitznamen, Vornamen, Jahreszahlen, Leetspeak …) und sind von echten Spielern nicht zu unterscheiden.';
$LNG['bot_create_btn'] = 'Bots anlegen';
$LNG['bot_run_now'] = 'Jetzt eine Runde spielen';
$LNG['bot_delete_all'] = 'Alle Bots löschen';
$LNG['bot_delete_confirm'] = 'Wirklich alle Bots dieses Universums mit Planeten und Allianzen löschen?';
$LNG['bot_list'] = 'Bots in diesem Universum';
$LNG['bot_none'] = 'Noch keine Bots angelegt.';
$LNG['bot_col_rank'] = 'Platz';
$LNG['bot_col_name'] = 'Name';
$LNG['bot_col_coords'] = 'Heimat';
$LNG['bot_col_ally'] = 'Allianz';
$LNG['bot_col_points'] = 'Punkte';
$LNG['bot_col_factor'] = 'Niveau';
$LNG['bot_col_persona'] = 'Spielstil';
$LNG['bot_col_ref'] = 'Vergleich';
$LNG['bot_col_online'] = 'Zuletzt online';
$LNG['bot_persona_balanced'] = 'Ausgewogen';
$LNG['bot_persona_miner'] = 'Minenbauer';
$LNG['bot_persona_fleeter'] = 'Flottenspieler';
$LNG['bot_persona_turtle'] = 'Bunkerer';
$LNG['bot_persona_researcher'] = 'Forscher';
$LNG['bot_scope_near'] = 'Spieler in der Nähe';
$LNG['bot_scope_galaxy'] = 'Spieler der Galaxie';
$LNG['bot_scope_universe'] = 'Spieler im Universum';
$LNG['bot_msg_saved'] = 'Einstellungen gespeichert.';
$LNG['bot_msg_ran'] = 'Die Bots haben eine Runde gespielt.';
$LNG['bot_msg_deleted'] = 'Alle Bots wurden gelöscht.';
$LNG['bot_msg_created'] = '%s Bots angelegt.';
$LNG['adm_dash_status'] = 'Systemstatus';
$LNG['adm_dash_quick'] = 'Schnellzugriff';
$LNG['adm_dash_project'] = 'Projekt & Support';
$LNG['adm_dash_credits'] = 'Mitwirkende';
$LNG['adm_dash_players'] = 'Spieler';
$LNG['adm_dash_online'] = 'Online';
$LNG['adm_dash_tickets'] = 'Offene Tickets';
$LNG['adm_dash_universe'] = 'Universum';
$LNG['settings_successful'] = "Einstellungen erfolgreich geändert!";
$LNG['adm_login_recaptcha_false'] = "Recaptcha falsch!";

//	MISCELÁNEO - MISCELLANEOUS
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'Du kannst nur Zahlen eingeben!';
$LNG['select_option'] = 'Wähle...';

// 	RANGO - RANK
$LNG['rank_0'] = 'Spieler';
$LNG['rank_1'] = 'Moderator';
$LNG['rank_2'] = 'Operator';
$LNG['rank_3'] = 'Administrator';

// 	TIEMPO - TIME
$LNG['time_days'] = 'Tage';
$LNG['time_hours'] = 'Stunden';
$LNG['time_minutes'] = 'Minuten';
$LNG['time_seconds'] = 'Sekunden';
//###########################################################//

$LNG['info_information'] = 'Informations-Vorlage zum Posten eines Bugs im <a href="%s" target="tracker">ultimateXnova Board</a><br>Ohne diese Vorlage gibt es keinen Support!';

//---------------	¿SI O NO? - YES OR NO? - JA ODER NEIN?	------------------------//
$LNG['one_is_yes_1'] = 'Ja';
$LNG['one_is_yes_0'] = 'Nein';

$LNG['one_is_no_1'] = 'Nein';
$LNG['one_is_no_0'] = 'Ja';
//###########################################################//

//---------------	BOTONES - BUTTONS - BUTTONS	------------------------//
$LNG['button_submit'] = 'Senden';
$LNG['button_add'] = 'Hinzufügen';
$LNG['button_delete'] = 'Löschen';
$LNG['button_filter'] = 'Filter';
$LNG['button_deselect'] = 'Auswahl Entfernen';
$LNG['button_reset'] = 'Restart';
$LNG['button_des_se'] = 'alles auswählen/abwählen';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'Spieler ID';
$LNG['input_id_planet'] = 'Planet ID';
$LNG['input_id_moon'] = 'Mond ID';
$LNG['input_id_p_m'] = 'Planet oder Mond ID';
$LNG['input_id_ally'] = 'Allianz ID';
//###########################################################//

//---------------	RECURSOS - RESOURCES - ROHSTOFFE	------------------------//
$LNG['resources_title'] = 'Rohstoffe';
$LNG['count_res'] = 'Anzahl Rohstoffe';
//###########################################################//

//---------------	OFICIALES - OFFICIERS - OFFIZIERE	------------------------//
$LNG['buildings_title'] = 'Gebäude';
$LNG['ships_title'] = 'Schiffe';
$LNG['defenses_title'] = 'Verteidigung';
$LNG['researchs_title'] = 'Forschung';
$LNG['officers_title'] = 'Offiziere';
//###########################################################//

//---------------	EDITOR	------------------------//
// GLOBAL - MENU - MENÜ
$LNG['ad_forgiven_id'] = 'Du musst eine ID eingeben!';
$LNG['ad_back_to_menu'] = 'Zurück zum Hauptmenü';
$LNG['ad_editor_title'] = 'Account Editor';
$LNG['ad_editor_buildings'] = 'Gebäude';
$LNG['ad_editor_ships'] = 'Schiffe';
$LNG['ad_editor_defenses'] = 'Verteidigung';
$LNG['ad_editor_researchs'] = 'Forschung';
$LNG['ad_editor_officers'] = 'Offiziere';
$LNG['ad_editor_personal'] = 'Persönliche Daten';
$LNG['ad_editor_planets'] = 'Planeten & Monde';
$LNG['ad_editor_resources'] = 'Rohstoffe';
$LNG['ad_editor_alliances'] = 'Allianz';
$LNG['ad_editor_authlevels'] = 'verwalte Rechte';

$LNG['ad_add_not_exist'] = 'ID existiert nicht!';

//	INVESTIGACIONES - RESEARCHS - FORSCHUNGEN
$LNG['ad_add_tech_success'] = 'Hinzufügen der Forschungen war erfolgreich!';
$LNG['ad_delete_tech_success'] = 'Löschen der Forschungen war erfolgreich!';
$LNG['ad_research_title'] = 'Forschungen bearbeiten';
$LNG['ad_research'] = 'Forschung';

//	OFICIALES - OFFICIERS - OFFIZIERE
$LNG['ad_offi_title'] = 'Offiziere bearbeiten';
$LNG['ad_offi'] = 'Offiziere';
$LNG['ad_add_offi_success'] = 'Hinzufügen der Offiziere war erfolgreich!';
$LNG['ad_delete_offi_success'] = 'Löschen der Offiziere war erfolgreich!';

//	RECURSOS - RESOURCES - ROHSTOFFE
$LNG['ad_add_res_sucess'] = 'Hinzufügen der Rohstoffe war erfolgreich!';
$LNG['ad_delete_res_sucess'] = 'Löschen der Rohstoffe war erfolgreich!';
$LNG['ad_main_title'] = 'Verwalten der Rohstoffe & Technologie';

//	NAVES - SHIPS - SCHIFFE
$LNG['ad_ships_title'] = 'Schiffe bearbeiten';
$LNG['ad_ships'] = 'Schiffe';
$LNG['ad_add_ships_sucess'] = 'Hinzufügen der Schiffe war erfolgreich!';
$LNG['ad_delete_ships_sucess'] = 'Löschen der Schiffe war erfolgreich!';

//	DEFENSAS - DEFENSES - VERTEIDIGUNG
$LNG['ad_defenses_title'] = 'Verteidigungen bearbeiten';
$LNG['ad_defenses'] = 'Verteidigung';
$LNG['ad_add_defenses_success'] = 'Hinzufügen der Verteidigungen war erfolgreich!';
$LNG['ad_delete_defenses_success'] = 'Löschen der Verteidigungen war erfolgreich!';

//	EDIFICIOS - BUILDINGS - GEBÄUDE
$LNG['ad_buildings_title'] = 'Gebäude bearbeiten';
$LNG['ad_buildings'] = 'Gebäude';
$LNG['ad_planet_id'] = 'ID Planet oder Mond';
$LNG['ad_levels'] = 'Anzahl der Stufe';
$LNG['ad_count'] = 'Anzahl';
$LNG['ad_add_build_success'] = 'Hinzufügen der Gebäude war erfolgreich!';
$LNG['ad_delete_build_success'] = 'Löschen der Gebäude war erfolgreich!';

// DATOS PERSONALES - PERSONAL DATA
$LNG['ad_personal_title'] = 'Persönliche Daten bearbeiten';
$LNG['ad_personal_name'] = 'Name';
$LNG['ad_personal_email'] = 'E-mail';
$LNG['ad_personal_email2'] = 'E-mail wiederholen';
$LNG['ad_personal_pass'] = 'Passwort';
$LNG['ad_personal_succes'] = 'Einstellungen gespeichert';
$LNG['ad_personal_vacat'] = 'Urlaubsmodus';

//	ALIANZA - ALLIANCES - ALLIANZ
$LNG['ad_ally_title'] = 'Allianz bearbeiten';
$LNG['ad_ally_change_id'] = 'Gründer der Allianz wechseln';
$LNG['ad_ally_name'] = 'Name bearbeiten';
$LNG['ad_ally_tag'] = 'Allianz TAG bearbeiten';
$LNG['ad_ally_text1'] = 'Allianzbeschreibung';
$LNG['ad_ally_text2'] = 'Interner Text';
$LNG['ad_ally_text3'] = 'Bewerbungsvorlage';
$LNG['ad_ally_delete'] = 'Allianz Löschen';
$LNG['ad_ally_delete_u'] = 'User Löschen';
$LNG['ad_ally_user_id'] = '(UserID Eingeben)';
$LNG['ad_ally_succes'] = 'erfolgreich ausgeführt';
$LNG['ad_ally_not_exist3'] = 'Der User existiert nicht oder ist kein Mitglied der Allianz';
$LNG['ad_ally_not_exist'] = 'Die Allianz existiert nicht';
$LNG['ad_ally_not_exist2'] = 'Der User existiert nicht';

//	PLANETAS Y LUNAS - PLANETS AND MOONS - PLANETEN UND MONDE
$LNG['ad_pla_title'] = 'Planeten und/oder Monde bearbeiten';
$LNG['ad_pla_edit_name'] = 'Name bearbeiten';
$LNG['ad_pla_change_id'] = 'Besitzer wechseln (UserID eingeben)';
$LNG['ad_pla_edit_diameter'] = 'Größe bearbeiten';
$LNG['ad_pla_edit_fields'] = 'Felder bearbeiten';
$LNG['ad_pla_delete_b'] = 'Alle Gebäude löschen';
$LNG['ad_pla_delete_s'] = 'Alle Schiffe löschen';
$LNG['ad_pla_delete_d'] = 'Alle Verteidigungen löschen';
$LNG['ad_pla_delete_hd'] = 'Schiffswerft und Verteidigungsanlagen Bauschleife löschen';
$LNG['ad_pla_delete_cb'] = 'Bauschleife löschen';
$LNG['ad_pla_delete_planet'] = 'Planeten Löschen';
$LNG['ad_pla_title_a'] = 'If you have a moon also changed hands this will';  // ???
$LNG['ad_pla_title_l'] = 'Wenn ein Mond vorhanden ist, wird seine Position auch geändert';
$LNG['ad_pla_change_p'] = 'Position des Planeten wechseln';
$LNG['ad_pla_change_pp'] = 'accent mark to make the change of position';  // ???
$LNG['ad_pla_succes'] = 'Veränderungen erfolgreich durchgeführt';
$LNG['ad_pla_error_planets'] = 'Monde können nicht den Besitzer wechseln';
$LNG['ad_pla_error_user'] = 'Der Spieler existiert nicht!';
$LNG['ad_pla_error_planets2'] = 'Der Planet existiert nicht!';
$LNG['ad_pla_error_planets3'] = 'Die Koordinaten sind schon vergeben!';
$LNG['ad_pla_error_planets4'] = 'Du kannst keinem Planeten einen Mond geben, der schon einen hat!';
$LNG['ad_pla_error_planets5'] = 'Auf den Koordinaten muss ein Planet existieren';
$LNG['ad_pla_delete_planet_s'] = 'Planet erfolgreich gelöscht';
//###########################################################//

//---------------	PANEL DE SUSPENSIÓN - BAN PANEL - BANN PANEL	------------------------//
$LNG['bo_the_player'] = 'Spieler ';
$LNG['bo_the_player2'] = 'Der Spieler ';
$LNG['bo_banned'] = ' Sperren erfolgreich';
$LNG['bo_unbanned'] = ' Sperre erfolgreich aufgehoben.';  // [Sperre aufgehoben ?]
$LNG['bo_username'] = 'Spielername';
$LNG['bo_vacaations'] = 'Urlaubsmodus';
$LNG['bo_reason'] = 'Sperrungsgrund';
$LNG['bo_time'] = 'Dauer der Sperre';
$LNG['bo_vacation_mode'] = 'Urlaubsmodus';
$LNG['bo_ban_player'] = 'Sperre aufheben/verändern';
$LNG['bo_unban_player'] = 'Suspension List';
$LNG['bo_user_doesnt_exist'] = 'Der Spieler existiert nicht!';
$LNG['bo_user_select'] = 'Wähle...';
$LNG['bo_select_title'] = 'Zeige die Namen beginnend mit';
$LNG['bo_suspended_panel'] = 'Suspension Panel';
$LNG['bo_bbb_go_back'] = '[ Zurück ]';
$LNG['bo_bbb_go_act'] = '[ Neuladen ]';
$LNG['bo_permanent'] = 'Permanente Sperre';
$LNG['bo_bbb_title_1'] = 'Suspension system';
$LNG['bo_bbb_title_2'] = 'Wann soll die Sperre aufgehoben werden';
$LNG['bo_bbb_title_3'] = 'Suspension System &bull; <font color=red>Dieser Spieler ist bereits gesperrt';
$LNG['bo_bbb_title_4'] = 'Um die Dauer der Sperre zu verkürzen, füge ein Minus vor der Minutenzahl hinzu, Beispiel: -5 ';
$LNG['bo_bbb_title_5'] = 'gesperrt bis';
$LNG['bo_bbb_title_6'] = 'Datum ändern';
$LNG['bo_characters_1'] = 'verfügbare Buchstaben ';
$LNG['bo_characters_suus'] = '&nbsp; (gesperrt)';
$LNG['bo_order_username'] = '[nach Namen sortieren]';
$LNG['bo_order_id'] = '[nach ID sortieren]';
$LNG['bo_order_banned'] = '[nach Sperre sortieren]';
$LNG['bo_total_users'] = 'Spieler insgesamt: ';
$LNG['bo_total_banneds'] = 'gesperrte Spieler: ';
$LNG['bo_ban'] = 'Sperren';
$LNG['bo_unban'] = 'Entsperren';
//###########################################################//

//---------------	ENCRIPTADOR MD5 - ENCRIPTER MD5	------------------------//
$LNG['et_md5_encripter'] = 'PW Generator';
$LNG['et_pass'] = 'Eingabe';
$LNG['et_result'] = 'Ergebniss';
$LNG['et_encript'] = 'Generieren';
//###########################################################//

//---------------	CONFIGURACIÓN DE ESTADÍSTICAS - STATS CONFIG - Stats-Config	------------------------//
$LNG['cs_title'] = 'Einstellungen der Parameter der Statistik';
$LNG['cs_point_per_resources_used'] = '1 Punkt entspricht';
$LNG['cs_resources'] = 'Rohstoffe';
$LNG['cs_users_per_block'] = 'Benutzer pro Block (min. 10)';
$LNG['cs_time_between_updates'] = 'Zeitinterval der Aktualisierungen der Statistiken';
$LNG['cs_minutes'] = 'Minuten';
$LNG['cs_points_to_zero'] = 'Team aus der Statistik nehmen';
$LNG['cs_access_lvl'] = 'ab Rang';
$LNG['cs_save_changes'] = 'Speichern';
$LNG['cs_timeact_1'] = 'Letzte Update war am: ';
$LNG['cs_yes'] = 'Ja';
$LNG['cs_no'] = 'Nein';
$LNG['cs_no_view'] = 'Ausblenden';
//###########################################################//

//---------------	LISTA DE ERRORES - ERROR LIST - FEHLERLISTE	------------------------//
$LNG['er_errors'] = ' Fehler';
$LNG['er_error_list'] = 'Fehlerliste';
$LNG['er_dlte_all'] = 'Alle löschen';
$LNG['er_type'] = 'Type';
$LNG['er_data'] = 'Datum';
//###########################################################//

//---------------	LISTA DE MENSAJES - MESSAGES LIST	------------------------//
$LNG['ml_message_list'] = 'Nachrichtenliste';
$LNG['ml_type_submit'] = 'Absenden';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Absender';
$LNG['ml_receiver'] = 'Empfänger';
$LNG['ml_date'] = 'Datum';
$LNG['ml_type'] = 'Nachrichtentyp';
$LNG['ml_subject'] = 'Betreff';
$LNG['ml_date_range'] = 'Zeitraum';
$LNG['ml_deleted'] = 'Nachricht gelöscht';

$LNG['ml_page'] = 'Seite';

//###########################################################//

//---------------	MENSAJE GLOBAL - GLOBAL MESSAGE - Globale Nachrichten	------------------------//
$LNG['ma_message_sended'] = 'Ihre Nachricht wurde versendet!';
$LNG['ma_subject_needed'] = 'Betreff wird benötigt!';
$LNG['ma_send_global_message'] = 'Sende Globale Nachrichten';
$LNG['ma_subject'] = 'Betreff';
$LNG['ma_characters'] = 'Zeichen';
$LNG['ma_none'] = 'Globale Nachrichten';
$LNG['ma_message'] = 'Nachricht';
$LNG['ma_mode'] = 'Versand als';
$LNG['ma_all'] = 'Alle';
$LNG['ma_modes'] = ['INGAME Nachricht', 'EMail Nachricht', 'INGAME &amp; EMail Nachricht'];
//###########################################################//

//---------------	PÁGINA DE INICIO - OVERVIEW	------------------------//
$LNG['ow_title'] = 'Willkommen zu ultimateXnova';
$LNG['ow_donate'] = 'Spende';
$LNG['ow_welcome_text'] = 'Herzlich Willkommen zum allseits beliebten ultimateXnova. (:';
$LNG['ow_overview'] = 'Kontrollzentrum';
$LNG['ow_support'] = 'Support';
$LNG['ow_credits'] = 'Credits';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Projektleitung';
$LNG['ow_translator'] = 'Übersetzer';
$LNG['ow_special_thanks'] = 'Besonderes Dankeschön';
$LNG['ow_file_detected'] = 'Die %s wurde gefunden. Bitte dies umbennen oder löschen, damit ihr Game geschützt ist.';
$LNG['ow_config_file_writable'] = 'Die config.php ist beschreibar.';
$LNG['ow_database_errors'] = 'Es sind Fehler vorhanden!';
$LNG['ow_smtp_errors'] = 'Überprüfe deine SMTP-Einstellungen! - Momentan können keine Mails gesendet werden!';
$LNG['ow_dir_not_writable'] = './%s ist nicht beschreibar!';
$LNG['ow_none'] = 'Keine Warnungen';
$LNG['ow_news'] = 'News';
$LNG['ow_updates'] = 'Letzte Updates';
$LNG['ow_developers'] = 'Entwickler';

//###########################################################//

//---------------	CONFIGURACIÓN DEL JUEGO - GAME CONFIG	------------------------//
$LNG['se_server_parameters'] = 'Server Einstellungen';
$LNG['se_game_name'] = 'Name des Spiels';
$LNG['se_uni_name'] = 'Name';
$LNG['se_lang'] = 'Sprache';
$LNG['se_general_speed'] = 'Spielgeschwindigkeit';
$LNG['se_normal_speed'] = 'Normaler Gamespeed: 1 <br> Maximal empfohlene Einstellungen: 20';
$LNG['se_normal_speed_resoruces'] = 'Normaler Rohstoffspeed: 1 <br> Maximal empfohlene Einstellungen: 20';
$LNG['se_normal_speed_fleet'] = 'Normaler Flottenspeed: 1 <br> Maximal empfohlene Einstellungen: 20';
$LNG['se_normal_speed_halt'] = 'Normaler Expospeed: 1 <br> Maximal empfohlene Einstellungen: 20';
$LNG['se_fleet_speed'] = 'Fluggeschwindigkeit';
$LNG['se_resources_producion_speed'] = 'Rohstoffproduktion';
$LNG['se_storage_producion_speed'] = 'Lagergröße';
$LNG['se_expedition_speed'] = 'Expeditionsdauer';
$LNG['se_energy_speed'] = 'Energie';
$LNG['se_forum_link'] = 'Link zum Forum';
$LNG['se_server_op_close'] = 'Spiel geschlossen';
$LNG['se_server_status_message'] = 'Hinweis bei geschlossenem Spiel';
$LNG['se_server_planet_parameters'] = 'Planeteneinstellungen';
$LNG['se_initial_fields'] = 'Felder des Hauptplaneten';
$LNG['se_fields'] = 'Felder';
$LNG['se_per_hour'] = 'pro Stunde';
$LNG['se_metal_production'] = 'Metall';
$LNG['se_crystal_production'] = 'Kristall';
$LNG['se_deuterium_production'] = 'Deuterium';
$LNG['se_several_parameters'] = 'Parameters several';
$LNG['se_title_admins_protection'] = 'Wenn aktiviert, wird Administratoren und Moderratoren die Möglichkeit gegeben, sie nicht angreifbar zu machen.';
$LNG['se_admin_protection'] = 'Adminschutz';
$LNG['se_debug_mode'] = 'Debug-Modus';
$LNG['se_save_parameters'] = 'Speichern';
$LNG['se_configuration_title'] = 'Konfiguration';
$LNG['se_server_naame'] = 'Gamename';
$LNG['se_cookie_name'] = 'Cookiename';
$LNG['se_cookie_advert'] = 'Wenn du den Cookienamen änderst, müssen sich alle Spieler neu einloggen.<br>Wird nur für Multi Universen gebraucht.<br>Der Cokkiename darf keine Leerzeichen enthalten!';
$LNG['se_debug_message'] = 'Der Debug Modus aktiviert dass Aufzeichen aller SQL-Befehle. Administratoren bekommen eine Statusleiste eingezeigt mit der Anzahl der SQL Abfragen und Scriptlaufzeit.';
$LNG['se_def_cdr'] = 'Verteidigung ins Trümmerfeld';
$LNG['se_ships_cdr'] = 'Flotte ins Trümmerfeld';
$LNG['se_def_cdr_message'] = 'Prozent der zerstörten Veteidigung, die in TF geht.';
$LNG['se_ships_cdr_message'] = 'Prozent der zerstörten Flotte, die in TF geht.';
$LNG['se_noob_protect'] = 'Anfängerschutz';
$LNG['se_noob_protect2'] = 'Anfängerschutz bis Punkte';
$LNG['se_noob_protect3'] = 'Punkteabstand Anfängerschutz';
$LNG['se_noob_protect_e2'] = 'Bis zu dieser Punktzahl ist der Noobschutz für den Spieler aktiv';
$LNG['se_noob_protect_e3'] = 'Klicke hier um mehr Information zu sehen';
$LNG['se_recaptcha_whats'] = 'Was ist reCAPTCHA?';
$LNG['se_recaptcha_head'] = 'reCAPTCHA - EInstellungen';
$LNG['se_recaptcha_desc'] = 'reCAPTCHA ist ein kostenlosen CAPTCHA Service, der dir dabei helfen soll Spam-Bot zu blocken.<br />Um den Service nutzten zu können ist ein Registration auf reCAPTCHA.net notwendig.';
$LNG['se_recaptcha_public'] = 'Öffentlicher Schlüssel';
$LNG['se_recaptcha_private'] = 'Geheimer Schlüssel';
$LNG['se_recaptcha_active'] = 'reCAPTCHA aktiv';
$LNG['se_reg_closed'] = 'Registrierung geschlossen';
$LNG['se_min_build_time'] = 'Kürzeste Bauzeit';
$LNG['se_min_build_time_info'] = 'Hier stellst du die Mindestbauzeit für Gebäude, Forschungen sowie Flotten und Verteidigung ein. Standardmäßig ist dies auf 1 Sekunde gesetzt.<br>Wenn hier eine 0 eingetragen wird, wird dies deaktivert<br><font color=orange>Es entstehen Bugs, wenn diese deaktivert wird!</font>';
$LNG['se_trader_head'] = 'Schrotthändler-Einstellungen';
$LNG['se_trader_ships'] = 'Schiffe beim Schrotthändler';
$LNG['se_trader_charge'] = 'Gebühr Schrotthändler';
$LNG['se_news_head'] = 'News-Einstellungen';
$LNG['se_news_active'] = 'News aktivieren';
$LNG['se_news_limit'] = 'Maximal 255 Zeichen!';
$LNG['se_news_info'] = 'Wenn dies deaktiviert ist, werden die News in der Overview ausgeblendet.';
$LNG['se_news'] = 'News';
$LNG['se_verfiy_mail'] = 'E-Mail muss bestätigt werden';
$LNG['se_verfiy_mail_info'] = 'Wenn dies aktiv ist, müssen die User sich selbst per Mail aktivieren. <br>Dazu müssen unten die SMTP Einstellungen ausgefühlt werden';
$LNG['se_smtp'] = 'Mail-Einstellungen';
$LNG['se_smtp_info'] = 'Hier können die Einstellungen zum Mail Versand eingestellt werden.';
$LNG['se_mail_active'] = 'E-Mails versenden';
$LNG['se_mail_use'] = 'Versand über';
$LNG['se_mail_sel_0'] = 'PHP mail() Function';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Pfad zu Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Server';
$LNG['se_smtp_host'] = 'Server';
$LNG['se_smtp_host_info'] = 'Trage hier die Adresse deines SMTP-Servers ein.';
$LNG['se_smtp_ssl'] = 'Verschlüsselung';
$LNG['se_smtp_ssl_1'] = 'Keine';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Hier kannst du auswählen, ob eine sichere Verbindung zwischen deinem Server und dem Webserver aufgebaut werden soll. Wird in den seltensten Fällen benötigt';
$LNG['se_smtp_port'] = 'Port';
$LNG['se_smtp_port_info'] = 'Trage hier den Port deines SMTP-Servers ein.<br>Standard: 25';
$LNG['se_smtp_user'] = 'Benutzer';
$LNG['se_smtp_pass'] = 'Passwort';
$LNG['se_smtp_sendmail'] = 'Absenderadresse';
$LNG['se_smtp_sendmail_info'] = 'Hier die Absender Adresse eintragen. Muss nicht identisch mit der anmelde Adresse sein';
$LNG['se_ftp'] = 'FTP-Einstellungen';
$LNG['se_ftp_info'] = 'ultimateXnova hat ein eigendes interens Updatesystem. Die Dateien werden intern per FTP hochgeladen. Dafür benötigt ultimateXnova die Server-Daten.<br>Solltest du das System nicht nutzten, kannst du diese Felder frei lasssen.';
$LNG['se_ftp_host'] = 'FTP Host:';
$LNG['se_ftp_user'] = 'FTP User:';
$LNG['se_ftp_pass'] = 'FTP Passwort:';
$LNG['se_ftp_dir'] = 'FTP Gamepfad:';
$LNG['se_ftp_dir_info'] = 'Hier ist der Pfad zum Game im FTP-Server gemeint. Der Pfad muss ohne Slash enden und mit einem beginnen!<br>Beispiel: /httpdocs';
$LNG['se_google'] = 'Google Analytics - Einstellungen';
$LNG['se_google_info'] = 'Google Analytics ist die Unternehmenslösung für Webanalysen, mit der Sie wertvolle Erkenntnisse über die Zugriffe auf Ihre Website und die Wirkung Ihrer Marketingstrategien gewinnen. Dank der leistungsstarken, flexiblen und nutzerfreundlichen Funktionen können Sie jetzt Ihre Zugriffsdaten auf ganz neue Weise analysieren und anzeigen. Mit Google Analytics können Sie Ihre Werbung zielgerichtet gestalten, Ihre Marketingkampagnen stärken und Websites mit hohen Conversion-Raten entwickeln.';
$LNG['se_google_active'] = 'Aktivieren?';
$LNG['se_google_key'] = 'Schlüssel';
$LNG['se_google_key_info'] = 'Der Identify-Key für ihre Webseite. Diese beginnt immer mit UA, z.B.: UA-13185300-3';
$LNG['se_messages'] = 'Nachrichten';
$LNG['se_message_delete_behavior'] = 'Gelöschte Nachrichten';
$LNG['se_message_delete_behavior_0'] = 'sofort entfernen';
$LNG['se_message_delete_behavior_1'] = 'später entfernen';
$LNG['se_message_delete_days'] = 'Gelöschte entfernen nach';
$LNG['se_ttf_file'] = 'Pfad zur TFF File';
$LNG['se_ttf_file_info'] = 'Die TTF wird benötigt, um im Statistiken Banner kyrillische, oder chinesische Zeichen darstellen zu können';
$LNG['se_max_galaxy'] = 'Galaxien';
$LNG['se_max_galaxy_info'] = 'Maximale Anzahl der Galaxien im Universum';
$LNG['se_max_system'] = 'Systeme pro Galaxie';
$LNG['se_max_system_info'] = 'Maximale Anzahl der Systeme in einer Galaxie';
$LNG['se_max_planets'] = 'Planeten pro System';
$LNG['se_max_planets_info'] = 'Maximale Anzahl der Planeten in einem System';
$LNG['se_min_player_planets'] = 'Min. Planeten / Spieler';
$LNG['se_max_player_planets_info'] = 'Anzahl der max. Kolonien ohne Forschung';
$LNG['se_max_player_planets'] = 'Max. Planeten / Spieler';
$LNG['se_min_player_planets_info'] = 'Anzahl der max. Kolonien mit Forschung';
$LNG['se_planet_factor'] = 'Größe der Kolonien';
$LNG['se_planet_factor_info'] = 'Planetgrößen Multiplikator';
$LNG['se_max_elements_build'] = 'Aufträge in der Bauschleife';
$LNG['se_max_elements_build_info'] = 'Maximale Anzahl an Aufträgen in der Bauschleife';
$LNG['se_max_elements_tech'] = 'Aufträge in der Forschung';
$LNG['se_max_elements_tech_info'] = 'Maximale Anzahl an Aufträgen in der Forschungsschleife';
$LNG['se_max_elements_ships'] = 'Aufträge in der Werft';
$LNG['se_max_elements_ships_info'] = 'Maximale Anzahl an Aufträgen in der Schiftswerft';
$LNG['se_max_fleet_per_build'] = 'Einheiten pro Auftrag';
$LNG['se_max_fleet_per_build_info'] = 'Maximale Anzahl an Einheiten pro Auftrag in der Schiftswerft';
$LNG['se_max_overflow'] = 'Überlauf bei vollem Lager';
$LNG['se_max_overflow_info'] = 'Faktor, wieviele Ressoucen noch mit vollen Lagern produziert werden können';
$LNG['se_moon_factor'] = 'Mondchance-Faktor';
$LNG['se_moon_factor_info'] = 'Der Faktor erhöht die Chance auf einen neuen Mond';
$LNG['se_moon_chance'] = 'Höchste Mondchance';
$LNG['se_moon_chance_info'] = 'Maximale Chance auf eine Mondentstehung';
$LNG['se_darkmatter_cost_trader'] = 'Händler rufen';
$LNG['se_darkmatter_cost_trader_info'] = 'Gebüren in Dunkle Materie für den Händler';
$LNG['se_factor_university'] = 'Universität: Zeitersparnis pro Stufe';
$LNG['se_factor_university_info'] = 'Gibt an, um wieviel Prozent die Forschungen pro Universitätsstufe verkürzt werden';
$LNG['se_max_fleets_per_acs'] = 'Flotten pro Verbandsangriff';
$LNG['se_max_fleets_per_acs_info'] = 'Maximale Flotten in einem Verbund (AKS)';
$LNG['se_vmode_min_time'] = 'Mindestdauer Urlaubsmodus';
$LNG['se_vmode_min_time_info'] = 'Gibt an, wie lange ein User mindestens im Urlaubsmodus ein muss. (in Sekunden)';
$LNG['se_gate_wait_time'] = 'Wartezeit Sprungtor';
$LNG['se_gate_wait_time_info'] = 'Gibt an, in welchen Intervallen sich Sprungtore nutzten lassen können (in Sekunden)';
$LNG['se_metal_start'] = 'Start Metall';
$LNG['se_metal_start_info'] = 'Gibt an, wieviel Metall auf neuen Planeten vorhanden ist.';
$LNG['se_crystal_start'] = 'Start Kristall';
$LNG['se_crystal_start_info'] = 'Gibt an, wieviel Kristall auf neuen Planeten vorhanden ist.';
$LNG['se_deuterium_start'] = 'Start Deuterium';
$LNG['se_deuterium_start_info'] = 'Gibt an, wieviel Deuterium auf neuen Planeten vorhanden ist.';
$LNG['se_darkmatter_start'] = 'Für neue Spieler';
$LNG['se_daily_bonus_dm'] = 'Tagesbonus (0 = aus)';
$LNG['se_daily_bonus_streak_dm'] = 'Mehr pro Tag in Folge';
$LNG['se_daily_bonus_streak_max'] = 'Serie zählt bis Tag';
$LNG['se_darkmatter_start_info'] = 'Gibt an, wieviel Dunkle Materie neue User erhalten.';
$LNG['se_debris_moon'] = 'Trümmerfeld nach Mondentstehung löschen';
$LNG['se_debris_moon_info'] = 'Löscht das TF, nachdem ein Mond entstanden ist.';
$LNG['se_deuterium_cost_galaxy'] = 'Deuterium pro Galaxieklick';
$LNG['se_deuterium_cost_galaxy_info'] = 'Kosten Deuterium / Klick in der Galaxy';
$LNG['se_buildlist'] = 'Bauliste Einstellungen';
$LNG['se_player_settings'] = 'Spielereinstellungen';
$LNG['se_days'] = 'Tagen';
$LNG['se_del_oldstuff'] = 'Nachrichten löschen nach';
$LNG['se_del_oldstuff_info'] = 'Löscht Nachrichten/Kampfberichte nach X Tagen.';
$LNG['se_del_user_manually'] = 'Zur Löschung angemeldete Konten';
$LNG['se_del_user_manually_info'] = 'Löscht User, die ihre Accountlöschung aktiv haben nach X Tagen.';
$LNG['se_del_user_automatic'] = 'Inaktive Konten löschen nach (0 = nie)';
$LNG['se_del_user_automatic_info'] = 'Löscht User, die die sich nach X Tagen nicht eingeloggt haben. (0 = Deaktiviert)';
$LNG['se_del_user_sendmail'] = 'Erinnerung an Inaktive nach';
$LNG['se_del_user_sendmail_info'] = 'Sendet eine Erinnerungs Mail an den User nach X Tagen nicht mehr eingeloggt haben';
$LNG['se_sendmail_inactive'] = 'Aktiviere Erinnerungsmails';
$LNG['se_ref'] = 'Freunde werben';
$LNG['se_ref_active'] = 'Werbelink aktiv';
$LNG['se_ref_active_info'] = 'Referallink gibt den Spieler die Möglichkeit, weitere Freunde zu werben. Diese bekommen dann jeweilg einen Bonus.';
$LNG['se_ref_bonus'] = 'Bonus pro Freund';
$LNG['se_ref_bonus_info'] = 'Anzahl der Dunkle Materie, die der werbende User bekommt pro User.';
$LNG['se_ref_minpoints'] = 'Punkte des Freundes für den Bonus';
$LNG['se_ref_minpoints_info'] = 'Der geworbende User muss diese Mindestpunktzahl erreichen, damit der werbende User seinen Bonus bekommt.';
$LNG['se_ref_max_referals'] = 'Maximale Referal';
$LNG['se_ref_max_referals_info'] = 'Maximale Anzahl, der der User an Spielern werben kann';
$LNG['se_server_colonisation_config'] = 'Kolonisationseinstellungen';
$LNG['se_planets_min'] = 'Kolonien ohne Forschung (0 = keine Obergrenze)';
$LNG['se_planets_min_info'] = 'Von Beginn an hat der Spieler die Möglichkeit die Angegebene Anzahl an Planeten zu besiedeln';
$LNG['se_planets_tech'] = 'Höchstens durch Forschung';
$LNG['se_planets_tech_info'] = 'Durch Forschung von Astrophysik hat der Spieler die Möglichkeit maximal die angegebene Anzahl an Planeten zusätzlich zu besiedeln.';
$LNG['se_planets_officers'] = 'Höchstens durch Offiziere';
$LNG['se_planets_officers_info'] = 'Maximaler Bonus an Planeten durch Offiziere. (0 = deaktiviert Limit)';
$LNG['se_planets_per_tech'] = 'Kolonien pro Stufe Astrophysik';
$LNG['se_planets_per_tech_info'] = 'Pro geforschter Stufe kann der Spieler die angegebene Anzahl an Planeten zusätzlich besiedeln.';
$LNG['se_silo_factor'] = 'Größe des Raketensilos';
$LNG['se_silo_factor_info'] = 'Faktor für die größe des Silos';
$LNG['se_timzone'] = 'Zeitzone';
$LNG['se_max_dm_missions'] = 'Gleichzeitige DM-Suchen';
$LNG['se_alliance_create_min_points'] = 'Mindestpunktzahl, um eine Allianz gründen zu können';
$LNG['se_disclaimerAddress'] = 'Adresse';
$LNG['se_disclaimerPhone'] = 'Telefonnummer';
$LNG['se_disclaimerMail'] = 'E-Mail-Adresse';
$LNG['se_disclaimerNotice'] = 'Weitere Informationen';
$LNG['se_disclaimerName'] = 'Name / Firma (mit Rechtsform)';
$LNG['se_disclaimerResponsible'] = 'Verantwortlich nach § 18 Abs. 2 MStV (Name und Anschrift, leer = wie oben)';
$LNG['se_disclaimerRegister'] = 'Registereintrag (Gericht und Nummer, falls vorhanden)';
$LNG['se_disclaimerVat'] = 'USt-IdNr. (falls vorhanden)';
$LNG['an_menu'] = 'Statistik';
$LNG['an_title'] = 'Statistik & Besucher';
$LNG['an_range'] = 'Zeitraum';
$LNG['an_days'] = 'Tage';
$LNG['an_visitors_today'] = 'Besucher heute';
$LNG['an_visitors_range'] = 'Besucher im Zeitraum';
$LNG['an_mobile_share'] = 'Anteil Handy';
$LNG['an_online_now'] = 'Online (15 Min.)';
$LNG['an_dau'] = 'Aktive Spieler heute';
$LNG['an_wau'] = 'Aktiv in 7 Tagen';
$LNG['an_mau'] = 'Aktiv in 30 Tagen';
$LNG['an_regs_range'] = 'Registrierungen';
$LNG['an_active_share'] = 'Aktive Spieler (30 Tage)';
$LNG['an_chart_visits'] = 'Besuche der öffentlichen Seiten';
$LNG['an_chart_players'] = 'Spieleraktivität';
$LNG['an_uniques'] = 'Besucher';
$LNG['an_views'] = 'Aufrufe';
$LNG['an_active'] = 'Aktive Spieler';
$LNG['an_regs'] = 'Registrierungen';
$LNG['an_top'] = 'Aktivste Spieler';
$LNG['an_player'] = 'Spieler';
$LNG['an_days_active'] = 'Aktive Tage';
$LNG['an_points'] = 'Punkte';
$LNG['an_last'] = 'Zuletzt online';
$LNG['an_weekdays'] = 'Aktivität nach Wochentag';
$LNG['an_pages'] = 'Seiten';
$LNG['an_page'] = 'Seite';
$LNG['an_refs'] = 'Herkunft';
$LNG['an_source'] = 'Quelle';
$LNG['an_empty'] = 'Noch keine Daten im Zeitraum.';
$LNG['an_no_refs'] = 'Noch keine Besucher über andere Seiten.';
$LNG['an_privacy'] = 'Ohne Cookies und ohne gespeicherte IP-Adressen. Bots sind nicht mitgezählt.';
$LNG['an_page_index'] = 'Startseite';
$LNG['an_page_register'] = 'Registrieren';
$LNG['an_page_news'] = 'News';
$LNG['an_page_rules'] = 'Regeln';
$LNG['an_page_battleHall'] = 'Hall of Fame';
$LNG['an_page_disclaimer'] = 'Impressum';
$LNG['an_page_privacy'] = 'Datenschutz';
$LNG['se_show_not_learned_ships'] = "Schiffe anzeigen, die noch nicht erforscht wurden";
$LNG['se_show_not_learned_buildings'] = "Gebäude anzeigen, die noch nicht erforscht wurden";
$LNG['se_show_not_learned_tech'] = "Technologien anzeigen, die noch nicht erforscht wurden";
$LNG['se_show_tech_without_research_center'] = "Technologien anzeigen, bevor das Forschungszentrum gebaut wurde";
$LNG['se_show_ships_without_shipyard'] = "Schiffe anzeigen, bevor die Werft gebaut wurde";

//###########################################################//

//---------------	MODERACIÓN - MODERATION	------------------------//
//	PERMISOS - PERMISSIONS
$LNG['mod_title'] = 'Admin powers';
$LNG['mod_range'] = 'Rank';
$LNG['mod_power_view'] = 'Spielerwerte einsehen';
$LNG['mod_power_edit'] = 'Spielerwerte ändern';
$LNG['mod_power_config'] = 'Konfiguration am Game';
$LNG['mod_power_tools'] = 'Darf Tools nutzten(Glob. Nachrichten versenden)';
$LNG['mod_power_loog'] = 'Aktionen loggen.';

//	NIVELES DE AUTORIDAD - AUTHLEVELS
$LNG['ad_authlevel_title'] = 'Ranks';
$LNG['ad_authlevel_name'] = 'Name';
$LNG['ad_authlevel_auth'] = 'Rank';
$LNG['ad_authlevel_succes'] = 'Rank wurde erfolgreich geändert';
$LNG['ad_authlevel_error'] = 'Du hast bereits den Rank!';
$LNG['ad_authlevel_error_2'] = 'Wähle nur einen Spieler aus!';
$LNG['ad_authlevel_error_3'] = 'Du kannst nicht den Rank vom Ersteller ändern!';
$LNG['ad_authlevel_insert_id'] = 'Gebe ID ein (Optional):';
$LNG['ad_authlevel_aa'] = '[Zeige Administratoren]';
$LNG['ad_authlevel_oo'] = '[Zeige Operatoren]';
$LNG['ad_authlevel_mm'] = '[Zeige Moderratoren]';
$LNG['ad_authlevel_jj'] = '[Zeige Spieler]';
$LNG['ad_authlevel_tt'] = '[Zeige Alle]';
//###########################################################//

//---------------	FLOTAS EN VUELO - FLYING FLEETS	------------------------//

$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = "Mission";
$LNG['ff_starttime'] = "Startzeit";
$LNG['ff_ships'] = "Schiffe";
$LNG['ff_startuser'] = "Startuser";
$LNG['ff_startplanet'] = "Startplanet";
$LNG['ff_arrivaltime'] = "Ankunft";
$LNG['ff_targetuser'] = "Zieluser";
$LNG['ff_targetplanet'] = "Zielplanet";
$LNG['ff_endtime'] = "Rückkehr";
$LNG['ff_holdtime'] = "Ende Haltezeit";
$LNG['ff_del'] = "Event deleted";
$LNG['ff_lock'] = "Lock";
$LNG['ff_unlock'] = "Unlock";

$LNG['ff_no_fleets'] = "Zurzeit sind keine Flotten unterwegs";

//###########################################################//

//---------------	ACTUALIZACIÓN DE ESTADISTICAS - UPDATE STATS	------------------------//
$LNG['sb_top_memory'] = 'Peak Memory: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Speicherauslastung beim Ende: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Speicherauslastung beim Start: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = '%s Sekunden';
$LNG['sb_stats_updated'] = 'Punkte neu berechnet.';
$LNG['sb_sql_counts'] = 'SQL Abfrage: %d';
//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Are you sure that you want to remove?';
//###########################################################//

//---------------	ADMIN MENU	------------------------//
$LNG['mu_general'] = 'General';
$LNG['mu_connected'] = 'Online';
$LNG['mu_settings'] = 'Server Konfiguration';
$LNG['mu_improved_game_settings'] = "Verbesserte Spieleinstellungen";
$LNG['mu_unisettings'] = 'Uni Konfiguration';
$LNG['mu_chat'] = 'Chat Konfiguration';
$LNG['mu_global_message'] = 'Globale Nachrichten';
$LNG['mu_users_settings'] = 'Menü Bearbeiten';
$LNG['mu_add_delete_resources'] = 'Account Editor';
$LNG['mu_stats_options'] = 'Statistik Options';
$LNG['mu_manage_users'] = 'User Verwalten';
$LNG['mu_ban_options'] = 'Ban-Panel';
$LNG['mu_moon_options'] = 'Mond Verwaltung';
$LNG['mu_observation'] = 'Überwachung';
$LNG['mu_flying_fleets'] = 'Fliegende Flotten';
$LNG['mu_user_list'] = 'Spielerliste';
$LNG['mu_moon_list'] = 'Mondliste';
$LNG['mu_mess_list'] = 'Nachrichtenliste';
$LNG['mu_planet_list'] = 'Planetenliste';
$LNG['mu_error_list'] = 'DB Fehler';
$LNG['mu_active_planets'] = 'Aktive Planeten';
$LNG['mu_tools'] = 'Tools';
$LNG['mu_md5_encripter'] = 'MD5 Generator';
$LNG['mu_optimize_db'] = 'Datenbank';
$LNG['mu_manual_points_update'] = 'Manual Update Points';
$LNG['mu_mpu_confirmation'] = 'Die Punkte werden automatisch aktualisiert. Um sie manuell zu aktualisieren, klicke OK';
$LNG['mu_search_page'] = 'Erweiterte Suche';
$LNG['mu_info_account_page'] = 'Account-Informationen';
$LNG['mu_planets_options'] = 'Options Planets';
$LNG['mu_user_logs'] = 'Log';
$LNG['mu_support'] = 'Support-Tickets';
$LNG['mu_module'] = 'Module';
$LNG['mu_mod_update'] = 'Mod Versions Control';
$LNG['mu_fb_options'] = 'Facebook Connect';
$LNG['mu_game_info'] = 'Informationen';
$LNG['mu_vaild_users'] = 'Aktive User';
$LNG['mu_news'] = 'News';
$LNG['mu_multiip_page'] = 'MultiIP';
$LNG['mu_clear_cache'] = 'Lösche Cache';
$LNG['mu_verify'] = 'Verify Game Content';
$LNG['mu_cronjob'] = 'Cronjobs';
$LNG['mu_logs'] = 'Protokoll';
$LNG['mu_giveaway'] = 'Giveaways';
$LNG['mu_disclaimer'] = 'Impressum-Einstellungen';
$LNG['mu_dump'] = 'Datenbank-Backup';
$LNG['mu_colony_settings'] = "Kolonie Einstellungen";
$LNG['mu_relocate_settings'] = "Umsiedlungs Einstellungen";
$LNG['mu_collect_mines_settings'] = "Minen Sammel Einstellungen";
$LNG['mu_bots'] = "Bots";
$LNG['mu_planet_fields'] = "Planetenfelder";
$LNG['mu_expedition_settings'] = "Expeditions Einstellungen";
$LNG['mu_create_universe'] = "Neues Universum erstellen";
$LNG['adm_unis_title'] = 'Universen';
$LNG['adm_unis_saved'] = 'Namen gespeichert.';
$LNG['adm_unis_name'] = 'Name';
$LNG['adm_unis_players'] = 'Spieler';
$LNG['adm_unis_active'] = 'Aktiv (7 Tage)';
$LNG['adm_unis_state'] = 'Status';
$LNG['adm_unis_open'] = 'Offen';
$LNG['adm_unis_closed'] = 'Geschlossen';
$LNG['adm_unis_main'] = 'Haupt';
$LNG['adm_unis_settings'] = 'Einstellungen';
$LNG['adm_unis_save'] = 'Namen speichern';
$LNG['adm_unis_create_q'] = 'Neues Universum wirklich anlegen?';
$LNG['mu_google_options'] = "Registrierung über Google";
$LNG['mu_discord_options'] = "Registrierung über Discord";
$LNG['mu_reset_universe'] = "Universum Zurücksetzen";

$LNG['vt_error'] = 'HashFile ist nicht verfügbar! - Update durchführen!';
$LNG['vt_fail'] = 'Geänderte Dateien';
$LNG['vt_info'] = 'Diese Liste enthält die Dateien, die modifziert wurden und nicht dem orginal entsprechen.<br>Wenn Sie selbst nichts am Spiel geändert haben, sollte Sie die Dateien mit dem Orginalen ersetzten.';
$LNG['vt_head'] = 'Überprüfe Spieldateien';
$LNG['vt_filephp'] = 'PHP-Dateien';
$LNG['vt_filetpl'] = 'Template-Dateien';
$LNG['vt_filecss'] = 'Style-Dateien';
$LNG['vt_filejs'] = 'Javascript-Dateien';
$LNG['vt_fileimg'] = 'Bild-Dateien';
$LNG['vt_filehtaccess'] = 'htaccess-Dateien';
$LNG['vt_all'] = 'Überprüfe Alle Dateien';
$LNG['vt_fileok'] = 'Dateien OK';
$LNG['vt_filefail'] = 'geänderte Dateien ';
$LNG['vt_filenew'] = 'neue Dateien';
$LNG['vt_fileerror'] = 'Fehler';
$LNG['vt_loadfile'] = 'Lade Dateiliste';

//###########################################################//

$LNG['cc_cache_clear'] = 'Cache geleert.';

//---------------	REINICIO DE UNIVERSO - RESET UNIVERSE	------------------------//
$LNG['re_reset_universe'] = 'Reset Universum';
$LNG['re_reset_universe_confirmation'] = 'ACHTUNG: Dieser Vorgang kann nicht rückgänig gemacht werden. Vergewissen Sie sich, dass sie ein Backup der aktuellen Datenbank haben, bevor Sie OK klicken.';
$LNG['re_player_and_planets'] = 'Spieler und Planeten';
$LNG['re_reset_player'] = 'Alle Spieler löschen';
$LNG['re_reset_planets'] = 'Kolonien löschen';
$LNG['re_reset_moons'] = 'Monde löschen';
$LNG['re_defenses_and_ships'] = 'Schiffe und Verteidigung';
$LNG['re_defenses'] = 'Reset Verteidigungen';
$LNG['re_ships'] = 'Reset Schiffe';
$LNG['re_reset_hangar'] = 'Reset Schiffs- und Verteidigungsbauschleife';
$LNG['re_buldings'] = 'Gebäude';
$LNG['re_buildings_pl'] = 'Reset Gebäude';
$LNG['re_buildings_lu'] = 'Reset Mondgebäude';
$LNG['re_reset_buldings'] = 'Reset Gebäudebauschleife';
$LNG['re_inve_ofis'] = 'Forschung und Offiziere';
$LNG['re_ofici'] = 'Reset Offiziere';
$LNG['re_investigations'] = 'Reset Forschung';
$LNG['re_reset_invest'] = 'Reset Forschungsbauschleife';
$LNG['re_resources'] = 'Rohstoffe';
$LNG['re_resources_dark'] = 'Reset Dunkle Materie';
$LNG['re_resources_met_cry'] = 'Reset Rohstoffe';
$LNG['re_general'] = 'Allgemein';
$LNG['re_reset_notes'] = 'Reset Notizen';
$LNG['re_reset_rw'] = 'Reset Kampfberichte';
$LNG['re_reset_buddies'] = 'Reset Freundesliste';
$LNG['re_reset_allys'] = 'Allianzen löschen';
$LNG['re_reset_fleets'] = 'Reset Flotten';
$LNG['re_reset_errors'] = 'Reset Fehlerberichte';
$LNG['re_reset_banned'] = 'Reset Sperren';
$LNG['re_reset_messages'] = 'Reset Nachrichten';
$LNG['re_reset_statpoints'] = 'Reset Statistiken';
$LNG['re_reset_all'] = 'Reset Universum';
$LNG['re_reset_excess'] = 'Options restarted successfully';
//###########################################################//

//---------------	INFORMACIÓN DE CUENTAS - DATA ACCOUNTS	------------------------//
$LNG['ac_user_id_required'] = 'Bitte w&auml;hle einen Spieler!';
$LNG['ac_select_one_id'] = 'Bitte w&auml;hle nur einen Spieler!';
$LNG['ac_no_character'] = 'Nur Ziffern akzeptiert!';
$LNG['ac_select_id_num'] = 'Manuelle Eingabe der ID (Optional)';
$LNG['ac_select_username'] = 'W&auml;hle Spieler';
$LNG['ac_username_doesnt'] = 'Spieler existiert nicht!';
$LNG['ac_title'] = 'Account-Details';
$LNG['ac_title_entry'] = 'Detailierte ';
$LNG['ac_more'] = '(Mehr)';
$LNG['ac_no_ally'] = 'Keine Allianz';
$LNG['ac_moon'] = 'Mond';
$LNG['ac_enter_user_id'] = 'Bitte w&auml;hle einen Spieler!';
$LNG['ac_minimize_maximize'] = 'Minimieren/Maximieren';
$LNG['ac_account_data'] = 'Account-Daten';
$LNG['ac_name'] = 'Name';
$LNG['ac_checkip_title'] = 'IP-Check';
$LNG['ac_mail'] = 'E-Mail';
$LNG['ac_perm_mail'] = 'permanente E-Mail';
$LNG['ac_auth_level'] = 'Rang';
$LNG['ac_on_vacation'] = 'Urlaubsmodus:';
$LNG['ac_banned'] = 'Gesperrt:';
$LNG['ac_alliance'] = 'Allianz';
$LNG['ac_reg_ip'] = 'IP bei Registrierung';
$LNG['ac_last_ip'] = 'IP bei letzter Aktivit&auml;t';
$LNG['ac_home_planet_id'] = 'ID des Hauptplaneten';
$LNG['ac_home_planet_coord'] = 'Koordinaten des Hauptplaneten';
$LNG['ac_user_system'] = 'User-Agent';
$LNG['ac_detailed_planet_moon_info'] = 'Planeten- und Monddetails';
$LNG['ac_id_names_coords'] = 'ID, Name und Koordinaten';
$LNG['ac_coords'] = 'Koordinaten';
$LNG['ac_diameter'] = 'Durchmesser';
$LNG['ac_fields'] = 'Felder';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Forschung und Offiziere';
$LNG['ac_recent_destroyed_planets'] = 'Kürzliche zerstörte Monde';
$LNG['ac_no_moons'] = 'Der Spieler hat keinen Mond';
$LNG['ac_total_points'] = 'Gesamt: ';
$LNG['ac_points_count'] = 'Score | Count';
$LNG['ac_ranking'] = 'Statistik';
$LNG['ac_see_ranking'] = 'Zeige Statistik';
$LNG['ac_ally_ranking'] = 'Statistik der Allianz';
$LNG['ac_user_ranking'] = 'Statistik des Spielers';
$LNG['ac_register_time'] = 'Registiert seit';
$LNG['ac_register_ally_time'] = 'Gr&uml;ndungsdatum';
$LNG['ac_act_time'] = 'Letzten Aktivit&auml;t';
$LNG['ac_info_ally'] = 'Allianzinformation ';
$LNG['ac_leader'] = 'Führer';
$LNG['ac_tag'] = 'Tag';
$LNG['ac_name_ali'] = 'Name';
$LNG['ac_ext_text'] = 'Externe Allianzseite';
$LNG['ac_int_text'] = 'Internet Allianzseite';
$LNG['ac_sol_text'] = 'Bewerbungstext';
$LNG['ac_image'] = 'Allianzlogo';
$LNG['ac_ally_web'] = 'Website der Allianz';
$LNG['ac_total_members'] = 'Mitgliederanzahl';
$LNG['ac_no_text_ext'] = 'Die Allianz hat keine externe Seite erstellt';
$LNG['ac_no_text_int'] = 'Die Allianz hat keine interne Seite erstellt';
$LNG['ac_no_text_sol'] = 'Die Allainz hat keinen Bewerbungstext festgelegt';
$LNG['ac_no_img'] = 'Die Allianz hat kein Logo';
$LNG['ac_no_web'] = 'Die Allianz hat keine Website';
$LNG['ac_view_image'] = 'Bild in neuem Fenster öffnen';
$LNG['ac_view_image2'] = 'Bild öffnen';
$LNG['ac_view_text_ext'] = 'Zeige externe Seite';
$LNG['ac_view_text_int'] = 'Zeige interne Seite';
$LNG['ac_view_text_sol'] = 'Zeige BEwerbungstext';
$LNG['ac_moons_no'] = '<font color=red>(Kein Mond)</font>';
$LNG['ac_urlnow'] = 'URL: ';
$LNG['ac_time_destroyed'] = 'Datum der Zerstörung';
$LNG['ac_is_not_destroyed'] = '<font color=red>(Bisher wurden keine Monde zerstört)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(Keine Allianz)</font>';
$LNG['ac_ali_text_11'] = 'Externe Seite';
$LNG['ac_ali_text_22'] = 'Interne Seite';
$LNG['ac_ali_text_33'] = 'Bewerbungstext';
$LNG['ac_ali_logo_11'] = 'Allianzlogo';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Sperre';
$LNG['ac_suspended_time'] = 'Gesperrt';
$LNG['ac_suspended_longer'] = 'Bis';
$LNG['ac_suspended_reason'] = 'Grund';
$LNG['ac_suspended_autor'] = 'Gesperrt für';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>Billiarde</th></tr><tr><th width=10%><font color=lime>T</font></th><th>Billion</th></tr><tr><th width=10%><font color=lime>B</font></th><th>Milliarde</th></tr><tr><th width=10%><font color=lime>M</font></th><th>Million</th></tr><tr><th width=10%><font color=lime>K</font></th><th>Tausend</th></tr></table>';
$LNG['ac_leyend'] = '[ Legende ]';
$LNG['ac_no_rank_level'] = 'Sie haben nicht die erforderliche Berechtigung um die Spielerinformationen sehen zu dürfen!';
//###########################################################//

//---------------	BUSCADOR AVANZADO - ADVANCED SEARCH	------------------------//
$LNG['se_no_data'] = "Keine Ergebnisse/Daten vorhanden";
$LNG['se_intro'] = 'Wort oder Stichwort';
$LNG['se_users'] = 'Spieler';
$LNG['se_planets'] = 'Planeten';
$LNG['se_moons'] = 'Monde';
$LNG['se_allys'] = 'Allianzen';
$LNG['se_suspended'] = 'Sperren';
$LNG['se_vacations'] = 'Urlaub';
$LNG['se_authlevels'] = 'Administratoren';
$LNG['se_inactives'] = 'Inaktiv';
$LNG['se_planets_act'] = 'Aktive Planeten';
$LNG['se_type_typee'] = 'Typ';
$LNG['se_type_all'] = 'Normale Suche';
$LNG['se_type_exact'] = 'Genaue Suche';
$LNG['se_type_last'] = 'Suche am Ende';
$LNG['se_type_first'] = 'Suche am Anfang';
$LNG['se_search'] = 'Suche';
$LNG['se_name'] = 'Name';
$LNG['se_id_owner'] = 'User ID';
$LNG['se_galaxy'] = 'Galaxie';
$LNG['se_system'] = 'System';
$LNG['se_planet'] = 'Planet';
$LNG['se_tag'] = 'Tag';
$LNG['se_email'] = 'E-Mail';
$LNG['se_auth'] = 'Rang';
$LNG['se_activity'] = 'Letzte Aktivit&auml;t';
$LNG['se_ban'] = 'Sperren';
$LNG['se_vacat'] = 'Urlaub';
$LNG['se_ban_reason'] = 'Grund';
$LNG['se_ban_time'] = 'Gesperrt';
$LNG['se_ban_limit'] = 'Bis';
$LNG['se_ban_author'] = 'Gesperrt füer';
$LNG['se_search_title'] = 'Erweiterte Suche';
$LNG['se_order_list_now'] = 'Suchen';
$LNG['se_input_name'] = 'Name';
$LNG['se_input_g'] = 'Galaxie';
$LNG['se_input_s'] = 'System';
$LNG['se_input_p'] = 'Planet';
$LNG['se_input_inacti'] = 'Inaktivit&auml;t';
$LNG['se_input_submit'] = 'Suche';
$LNG['se_input_authlevel'] = 'Berechtigungslevel';
$LNG['se_input_email'] = 'E-Mail';
$LNG['se_input_time'] = 'Zeit';
$LNG['se_input_longer'] = 'Dauer';
$LNG['se_input_authlevel'] = 'Authlevel';
$LNG['se_input_prop'] = 'Besitzer';
$LNG['se_input_asc'] = 'Aufsteigend';
$LNG['se_input_desc'] = 'Absteigend';
$LNG['se_input_activity'] = 'Aktivierung';
$LNG['se_input_register'] = 'Registrierung';
$LNG['se_input_members'] = 'Mitgliederanzahl';
$LNG['se_input_members2'] = 'Mitglieder';
$LNG['se_input_have_moon'] = 'Mond?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Es gibt ';
$LNG['se_input_inact'] = ' Inaktive';
$LNG['se_input_susss'] = ' suspended';
$LNG['se_input_admm'] = ' Administratoren';
$LNG['se_input_allyy'] = ' Allianzen';
$LNG['se_input_planett'] = ' Planeten';
$LNG['se_input_moonn'] = ' Monde';
$LNG['se_input_userss'] = ' Spieler';
$LNG['se_input_vacatii'] = ' Spieler im Urlaubsmodus';
$LNG['se_input_connect'] = ' Spieler online';
$LNG['se_input_act_pla'] = ' aktive(r) Planet(en)';
$LNG['se_filter_title'] = 'Filter';
$LNG['se_search_all'] = 'Alle Felder';
$LNG['se_search_placeholder'] = 'Name, E-Mail, ID oder IP …';
$LNG['se_search_in'] = 'Nach';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limit';
$LNG['se_pagees'] = 'Seiten';
$LNG['se_time_of_page'] = 'Seite erstellt: ';
$LNG['se_expand'] = 'Ausklappen';
$LNG['se_contrac'] = 'Einklappen';
$LNG['se__next'] = 'Weiter';
$LNG['se__before'] = 'Zurück';
$LNG['se_search_info'] = 'Suche';
$LNG['se_asc_desc'] = 'Auf- / Absteigend';
$LNG['se_search_order'] = 'Sortierung';
$LNG['se_search_edit'] = 'Bearbeiten';
$LNG['se_delete_succes_p'] = 'Erfolgreich gelöscht';
$LNG['se_confirm_planet'] = 'Der gew&auml;hlte Planet wird komplett zurückgesetzt. Möchtest du fortfahren? Planetenname: ';

// BÚSQUEDA EN TABLA DE USUARIOS
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Name';
$LNG['se_search_users_2'] = 'E-Mail';
$LNG['se_search_users_3'] = 'Letzte Aktivit&auml;t';
$LNG['se_search_users_4'] = 'Registrierungsdatum';
$LNG['se_search_users_5'] = 'Letzte IP';
$LNG['se_search_users_6'] = 'Rang';
$LNG['se_search_users_7'] = 'Gesperrt';
$LNG['se_search_users_8'] = 'Urlaubsmodus';

// BÚSQUEDA EN TABLA DE PLANETAS
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Name';
$LNG['se_search_planets_2'] = "Besitzer";
$LNG['se_search_planets_3'] = "Letzte Aktivit&auml;t";
$LNG['se_search_planets_4'] = "Galaxie";
$LNG['se_search_planets_5'] = "System";
$LNG['se_search_planets_6'] = "Planet";
$LNG['se_search_planets_7'] = "Mond";

// BÚSQUEDA EN TABLA DE SUSPENDIDOS
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Name';
$LNG['se_search_banned_2'] = "Geperrt von";
$LNG['se_search_banned_3'] = "Gespert bis";
$LNG['se_search_banned_4'] = "Grund";
$LNG['se_search_banned_5'] = "Autor";

// BÚSQUEDA EN TABLA DE LA ALIANZA
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Name';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Führer";
$LNG['se_search_alliance_4'] = "Gründungsdatum";
$LNG['se_search_alliance_5'] = "Mitgliederzahl";
//###########################################################//

//---------------	CREADOR - MAKER	------------------------//
$LNG['new_creator_title'] = 'Erstellen';
$LNG['new_creator_title_u'] = 'Erstelle User';
$LNG['new_creator_title_p'] = 'Erstelle Planeten';
$LNG['new_creator_title_l'] = 'Erstelle Monde';
$LNG['new_creator_coor'] = 'Koordinaten';
$LNG['new_creator_go_back'] = '[ Zurück zum Menü ]';
$LNG['new_creator_refresh'] = '[ Neu Laden ]';
$LNG['uni_reg'] = 'Universum';
$LNG['user_reg'] = 'Spielername';
$LNG['pass_reg'] = 'Passwort';
$LNG['pass2_reg'] = 'Passwort wiederholen';
$LNG['email_reg'] = 'E-Mail Adresse';
$LNG['email2_reg'] = 'E-Mail Adresse wiederholen';
$LNG['lang_reg'] = 'Sprache';

//	CREADOR DE USUARIOS - USERS MAKER
$LNG['new_title'] = 'Erstelle neuen Spieler';
$LNG['new_user_success'] = 'Spieler erfolgreich erstellt!';
$LNG['new_add_user'] = 'Neuen Spieler hinzufügen';
$LNG['new_range'] = 'Rang';
$LNG['new_coord'] = 'Koordinaten';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Passwort';
$LNG['new_name'] = 'Name';

//	CREADOR DE PLANETAS - PLANETS MAKER
$LNG['po_galaxy'] = 'Galaxie';
$LNG['po_system'] = 'System';
$LNG['po_planet'] = 'Planet';
$LNG['po_colony'] = 'Kolonie';
$LNG['po_fields_max'] = 'Felder';
$LNG['po_coor_1'] = 'Koordinaten';
$LNG['po_add_planet'] = 'Kolonie hinzufügen';
$LNG['po_name_planet'] = 'Planetenname';
$LNG['po_complete_all'] = 'Ungültige Daten oder schon in Benutzung';
$LNG['po_complete_all2'] = 'Fehler in den Koordinaten!';
$LNG['po_complete_succes'] = 'Planet erfolgreich erstellt!';

//	CREADOR DE LUNAS - MOON MAKER
$LNG['mo_moon_added'] = 'Mond erfolgreich hinzugefügt.';
$LNG['mo_moon_unavaible'] = 'Der Planet hat schon einen Mond!';
$LNG['mo_moon_random'] = 'Zufall';
$LNG['mo_planet_doesnt_exist'] = 'Der Spieler existiert nicht!';
$LNG['mo_moon_name'] = 'Mondname';
$LNG['mo_moon'] = 'Mond';
$LNG['mo_diameter'] = 'Diameter';
$LNG['mo_fields_avaibles'] = 'Verfügbare Felder';
$LNG['po_add_moon'] = 'Mond Hinzufügen';
//###########################################################//

// Support

$LNG['sp_admin_answer'] = '%s (Admin) schreib am %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Support Ticket #%d';
$LNG['sp_answer_message'] = 'Es wurde auf Ihr Ticket #%d eine Antwort geschrieben!';
$LNG['sp_admin_closed'] = '%s (Admin) hat das Ticket am %s geschlossen!';
$LNG['sp_admin_open'] = '%s (Admin) hat das Ticket am %s geöffnet!';

// QuickEditor

$LNG['qe_send'] = 'Absenden';
$LNG['qe_reset'] = 'Zurücksetzten';
$LNG['qe_build'] = 'Gebäude';
$LNG['qe_tech'] = 'Forschung';
$LNG['qe_officers'] = 'Offiziere';
$LNG['qe_fleet'] = 'Flotte';
$LNG['qe_defensive'] = 'Verteigung';
$LNG['qe_resources'] = 'Rohstoffe';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Spielername';
$LNG['qe_planetname'] = 'Planetenname';
$LNG['qe_level'] = 'Stufe';
$LNG['qe_count'] = 'Vorhanden';
$LNG['qe_input'] = 'Eingabe';
$LNG['qe_edit_planet_sucess'] = 'Planet %s [%d:%d:%d] erfolgreich bearbeitet!';
$LNG['qe_edit_player_sucess'] = 'User %s (ID: %d) erfolgreich bearbeitet!';
$LNG['qe_info'] = 'Informationen';
$LNG['qe_owner'] = 'Besitzter';
$LNG['qe_fields'] = 'Felder';
$LNG['qe_password'] = 'Passwort';
$LNG['qe_coords'] = 'Koordinaten';
$LNG['qe_hpcoords'] = 'HP-Koordinaten';
$LNG['qe_temp'] = 'Temperatur';
$LNG['qe_change'] = 'Ändern';
$LNG['qe_authattack'] = 'Admin Angriffschutz';
$LNG['qe_submit'] = 'Absenden';
$LNG['qe_resetr'] = 'Zurücksetzten';
$LNG['qe_allowmulti'] = 'Erlaube Multi';
$LNG['qe_name'] = 'Name';
$LNG['qe_debris'] = "Trümmer";
$LNG['qe_err_planet_not_found'] = "Planet nicht gefunden, falsche Planeten-ID.";
$LNG['qe_err_user_not_found'] = "Der Planet (ID: %s) gehört keinem Benutzer, erwäge ihn aus der Datenbank zu entfernen.";


//----------------------------------------------------------------------------//
//FacebookSettingPage.php
$LNG['fb_settings'] = 'Facebook Connect Einstellungen';
$LNG['fb_active'] = 'Facebook Connect aktivieren?';
$LNG['fb_api_key'] = 'Facebook App ID';
$LNG['fb_secrectkey'] = 'Facebook Geheim Key';
$LNG['fb_info'] = 'Mit Facebook Connect können User, die bei Facebook angemeldet sind, mit meinem Klick sich einloggen bzw. sich registrieren.<br><br>Um diese Funktion zu nutzen, musst du selbst bei Faceebok registriert sein. Zudem musst du eine Application erstellen. Dies kannst du auf <a href="%s" target="_blank">%s</a> erledigen. Als Connect URL musst du den URL zum Game eingeben. Dann trägst du hier die Keys ein und dein Game sollte Facebook bereit sein.<br><br><span style="color:red">Für FB Connect muss der Mail Versand verfügbar sein! (SMTP Settings)</span>';
$LNG['fb_curl_yes'] = '<span style="color:green">Auf dem Server ist cURL installiert!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">Auf dem Server ist cURL nicht installiert! Facebook benötigt cURL Extension, damit es funktioniert!</span>';

//----------------------------------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'Allianz';
$LNG['modul_39'] = 'BattleSimulator';
$LNG['modul_2'] = 'Bauen - Gebäude';
$LNG['modul_3'] = 'Bauen - Forschung';
$LNG['modul_4'] = 'Bauen - Flotten';
$LNG['modul_5'] = 'Bauen - Verteidigung';
$LNG['modul_6'] = 'Buddylist';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'DM-Bank';
$LNG['modul_9'] = 'Flotte';
$LNG['modul_10'] = 'Flotte - Handler';
$LNG['modul_41'] = 'Flotten Shourtcuts';
$LNG['modul_11'] = 'Galaxie';
$LNG['modul_12'] = 'Hall of Fame';
$LNG['modul_13'] = 'Händler';
$LNG['modul_14'] = 'Infos';
$LNG['modul_15'] = 'Imperium';
$LNG['modul_32'] = 'Mission - Abbauen';
$LNG['modul_42'] = 'Mission - AKS';
$LNG['modul_1'] = 'Mission - Angreifen';
$LNG['modul_31'] = 'Mission - DM-Mission';
$LNG['modul_30'] = 'Mission - Expedition';
$LNG['modul_33'] = 'Mission - Halten';
$LNG['modul_35'] = 'Mission - Kolonisieren';
$LNG['modul_24'] = 'Mission - Spionieren';
$LNG['modul_36'] = 'Mission - Stationieren';
$LNG['modul_34'] = 'Mission - Transport';
$LNG['modul_29'] = 'Mission - Zerstören';
$LNG['modul_16'] = 'Nachrichten';
$LNG['modul_17'] = 'Notizen';
$LNG['modul_18'] = 'Offiziere';
$LNG['modul_19'] = 'Phalanx';
$LNG['modul_20'] = 'Playercard';
$LNG['modul_21'] = 'Pranger';
$LNG['modul_40'] = 'Raketenangriff';
$LNG['modul_22'] = 'Rekorde';
$LNG['modul_23'] = 'Rohstoffe';
$LNG['modul_38'] = 'Schrotthändler';
$LNG['modul_25'] = 'Statistiken';
$LNG['modul_37'] = 'Statistiken Banner';
$LNG['modul_26'] = 'Suche';
$LNG['modul_27'] = 'Support Tickets';
$LNG['modul_28'] = 'Techtree';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Mission - Handel';
$LNG['modul_45'] = 'Forum';
$LNG['modul_46'] = 'Mission - Transfer';
$LNG['modul_47'] = 'Server-Info';
$LNG['modul_48'] = 'Angriffswarnung';
$LNG['modul_49'] = 'Umsiedeln';
$LNG['modul_50'] = 'Auto-Expedition';
$LNG['modul_51'] = 'Minen einsammeln';
$LNG['modul_52'] = 'Flugsimulator';
$LNG['modul_53'] = 'Changelog';
$LNG['modul_54'] = 'Login - News';
$LNG['modul_55'] = 'Login - Screenshots';
$LNG['modul_56'] = 'Login - Pranger';
$LNG['modul_57'] = 'Login - Hall of Fame';
$LNG['modul_58'] = 'Login - Impressum';
$LNG['modul_59'] = 'Anmeldung - Google';
$LNG['modul_60'] = 'Anmeldung - Discord';
$LNG['modul_61'] = 'Fragen-Seite';
$LNG['modul_62'] = 'Planetenauswahl';
$LNG['modul_63'] = 'Trümmerfelder finden';
$LNG['modul_64'] = 'Marktplatz';
$LNG['mod_module'] = 'Module';
$LNG['mod_info'] = 'Module im Game<br><font color="red">Admins können weiterhin die Bereiche betreten!</font>';
$LNG['mod_active'] = 'AKTIV';
$LNG['mod_deactive'] = 'NICHT AKTIV';
$LNG['mod_change_active'] = 'Aktivieren';
$LNG['mod_change_deactive'] = 'Deaktivieren';

//News

$LNG['nws_news'] = 'News';
$LNG['nws_head_create'] = 'News erstellen';
$LNG['nws_head_edit'] = 'News %s bearbeiten';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Titel';
$LNG['nws_date'] = 'Datum';
$LNG['nws_from'] = 'Von';
$LNG['nws_del'] = 'Del';
$LNG['nws_confirm'] = 'Bist du sicher, dass du die Nachricht %s entfernen willst?';
$LNG['nws_create'] = 'News erstellen';
$LNG['nws_total'] = 'Insgesamt %d News vorhanden';
$LNG['nws_content'] = 'Inhalt';

//Mod Versions Control

$LNG['mvc_title'] = 'Titel';
$LNG['mvc_author'] = 'Author';
$LNG['mvc_version'] = 'Version';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'Ein Update ist verfügbar!';
$LNG['mvc_update_no'] = 'Aktuellste Version ist installiert!';
$LNG['mvc_update_version'] = 'Aktuellste Version';
$LNG['mvc_update_date'] = 'Released';
$LNG['mvc_announcement'] = 'Ankündigung';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Beschreibung';

//Universe Page
$LNG['uvs_id'] = 'Universum ID';
$LNG['uvs_name'] = 'Name';
$LNG['uvs_speeds'] = 'Spiel Faktoren (G/F/R/E/E)'; // (Game/Fleet/Resource/Expedition/Energy)
$LNG['uvs_speeds_full'] = 'Spiel Faktoren (Game/Fleet/Resource/Expedition/Energy)';
$LNG['uvs_players'] = 'Spieler';
$LNG['uvs_inactive'] = 'Inaktive Spieler';
$LNG['uvs_open'] = 'Status';
$LNG['uvs_export'] = 'Exportieren';
$LNG['uvs_delete'] = 'Löschen';
$LNG['uvs_actions'] = 'Aktionen';
$LNG['uvs_on'] = 'offen';
$LNG['uvs_off'] = 'geschlossen';
$LNG['uvs_new'] = 'Universum hinzufügen';
$LNG['uvs_planets'] = 'Planeten';
$LNG['uvs_upload'] = 'Hochladen';
$LNG['uvs_error'] = 'Ungültige oder Fehlerhafte Importfile!';
$LNG['uvs_reload'] = 'Neuladen';
$LNG['uvs_back'] = 'Zurück';

//Update Page
$LNG['up_weiter'] = 'Weiter';
$LNG['up_kein_update'] = 'Kein Update vorhanden!';
$LNG['up_ok_update'] = 'OK! - Updated';
$LNG['up_error_update'] = 'ERROR! - Konnte Datei nicht hochladen';
$LNG['up_delete_file'] = 'Erfolgreich gelöscht';
$LNG['up_error_delete_file'] = 'ERROR! - Konnte Datei nicht löschen';
$LNG['up_update_ok_rev'] = 'UPDATE: OK! At Revision: ';
$LNG['up_download_patch_files'] = 'Download Patch Dateien';
$LNG['up_aktuelle_updates'] = 'Aktuelle Updates';
$LNG['up_momentane_version'] = 'Momentane Version';
$LNG['up_alte_updates'] = 'Alte Updates';
$LNG['up_revision'] = 'Revision ';
$LNG['up_add'] = 'Add:';
$LNG['up_edit'] = 'Edit:';
$LNG['up_del'] = 'Del:';
$LNG['up_submit'] = 'Absenden';
$LNG['up_version'] = 'Version';
$LNG['up_chmod_error'] = "Keine Schreibrechte für Ordner:\n\n";
$LNG['up_need_curl'] = 'Fehler: cURL nicht vorhanden.<br />Das UpdateSystem von ultimateXnova benötigt cURL, um die aktuellen Dateien herunter zu laden.';
$LNG['up_no_xml_ext'] = 'Fehler: XML Parser nicht vorhanden.<br />Das UpdateSystem von ultimateXnova benötigt XML Parser, um die aktuellen Dateien verarbeiten zu können.';
$LNG['up_offline'] = 'Update Server zur Zeit nicht verfügbar.';

//Chat Page
$LNG['ch_socket_chatid_info'] = 'This ID can be used to distinguish between different chat installations using the same socket server';
$LNG['ch_socket_port_info'] = 'Defines the port of the socket server';
$LNG['ch_socket_ip_info'] = 'Defines the IP of the socket server used to connect from server side to broadcast update messages';
$LNG['ch_socket_host_info'] = 'Defines the hostname of the socket server used to connect from client side (the server hostname is used if set to null)';
$LNG['ch_socket_chatid'] = 'Socket ChatID';
$LNG['ch_socket_port'] = 'Socket Port';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Socket Hostname';
$LNG['ch_socket_active'] = 'Socket aktiv?';
$LNG['ch_socket'] = 'Einstellungen Socket Server';
$LNG['ch_closed'] = 'Chat geschlossen?';
$LNG['ch_allowchan'] = 'Erlaube Private Channels';
$LNG['ch_allowmes'] = 'Erlaube Private Nachrichten';
$LNG['ch_allowcelmes'] = 'Eigende Nachrichten löschen';
$LNG['ch_logmessage'] = 'Aktiviere Logmessages';
$LNG['ch_nickchange'] = 'Erlaube Nickwechsel';
$LNG['ch_botname'] = 'Botname';
$LNG['ch_channelname'] = 'Standard Channelname';

//Active Page
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Benutzername';
$LNG['ap_datum'] = 'Datum';
$LNG['ap_email'] = 'E-Mail';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Aktivieren';
$LNG['ap_status'] = 'Status';
$LNG['ap_del'] = 'Löschen';
$LNG['ap_sicher'] = 'Bist du dir sicher das du ';
$LNG['ap_entfernen'] = ' entfernen möchtest?';
$LNG['ap_insgesamt'] = 'Insgesamt ';
$LNG['ap_nicht_aktivierte'] = ' nicht aktivierte User vorhanden.';
$LNG['ap_nicht_aktivierte_user'] = 'Nicht aktivierte User';

//MultiIPPage
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'User';
$LNG['mip_known'] = 'Genehmigt?';

//Admin Log
$LNG['log_log'] = 'Log';
$LNG['log_menu'] = 'Logs anzeigen';
$LNG['log_admin'] = 'Administrator';
$LNG['log_time'] = 'Zeitpunkt';
$LNG['log_target_user'] = 'Ge&auml;nderter Spieler';
$LNG['log_target_planet'] = 'Ge&auml;nderter Planet';
$LNG['log_target_universe'] = 'Ge&auml;ndertes Universum';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Ansehen';
$LNG['log_info'] = 'Information';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Vorher';
$LNG['log_new'] = 'Nachher';
$LNG['log_player'] = 'Bearbeitete Spieler';
$LNG['log_planet'] = 'Bearbeitete Planeten';
$LNG['log_settings'] = 'Bearbeitete Einstellungen';
$LNG['log_present'] = 'Verteilte Geschenke';
$LNG['log_cat'] = 'Bitte w&auml;hle eine Log-Kategorie:';
$LNG['log_no_data'] = 'Keine Log-Daten vorhanden!';
$LNG['log_ssettings'] = 'Server Konfiguration';
$LNG['log_usettings'] = 'Uni Konfiguration';
$LNG['log_statsettings'] = 'Statistik-Optionen';
$LNG['log_chatsettings'] = 'Chat-Optionen';
$LNG['log_disclamersettings'] = 'Impressum';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Universum';

//Cronjobs
$LNG['cronName_referral'] = 'Referral-Bonus';
$LNG['cronName_statistic'] = 'Statistiken';
$LNG['cronName_daily'] = 'Tägliche Aufgaben';
$LNG['cronName_cleaner'] = 'Alte Daten löschen';
$LNG['cronName_inactive'] = 'Inaktive löschen';
$LNG['cronName_tracking'] = 'Statistik an globalen Server senden.';
$LNG['cronName_databasedump'] = 'Datenbank-Backup';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Name';
$LNG['cronjob_min'] = 'Minute';
$LNG['cronjob_hours'] = 'Stunde';
$LNG['cronjob_dom'] = 'Tag';
$LNG['cronjob_month'] = 'Monat';
$LNG['cronjob_dow'] = 'Wochentag';
$LNG['cronjob_class'] = 'class';
$LNG['cronjob_nextTime'] = 'Nächste Ausführung';
$LNG['cronjob_inActive'] = 'Aktiv';
$LNG['cronjob_edit'] = 'Bearbeiten';
$LNG['cronjob_delete'] = 'Löschen';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Neuen Cronjob erstellen';

$LNG['cronjob_desc'] = 'Hier folgt die Eingabe der Aufrufezeiten des Cronjobs. Die Bedingungen sind UND-verknüpft, das heißt dass der Cronjob nur ausgeführt wird wenn alle Bedingungen erfüllt sind. Die gleichzeitige Auswahl von einzelnen Werten in \'Wochentag\' und \'Tag\' kann unter Umständen dazu führen dass der Cronjob unregelmäßig ausgeführt wird, hier sollte bei mindestens einer Bedingung die Option \'Alle\' gewählt werden.<br>\'Alle\' wird vorrangig behandelt und überschreibt die Einstellungen der Auswahllisten.';
$LNG['cronjob_desc_name'] = 'Frei wählbarer Namen zum Identifizieren des Cronjobs.';
$LNG['cronjob_desc_class'] = 'Eingabe der aufzurufenden Klasse. Soll includes/classes/cronjobs/foo.class.php aufgerufen werden, muss \'foo\' eingetragen werden.';

$LNG['cronjob_error_name'] = 'Es wurde kein Name eingeben!';
$LNG['cronjob_error_min'] = 'Es wurden keine Minuten definiert!';
$LNG['cronjob_error_hours'] = 'Es wurden keine Stunden definiert!';
$LNG['cronjob_error_month'] = 'Es wurden keine Monate definiert!';
$LNG['cronjob_error_dow'] = 'Es wurden keine Wochentage definiert!';
$LNG['cronjob_error_dom'] = 'Es wurden keine Tage definiert!';
$LNG['cronjob_error_class'] = 'Es wurde keine Class angegeben!';
$LNG['cronjob_error_filenotfound'] = 'Die angegebene Datei wurde nicht gefunden: ';
$LNG['cronjob_selectall'] = 'Alle';

$LNG['cronjob_lock'] = 'Locked';
$LNG['cronjob_is_lock'] = 'Ja';
$LNG['cronjob_is_unlock'] = 'Nein';

$LNG['cronjob_inactive'] = 'Ja';
$LNG['cronjob_active'] = 'Nein';

// Giveaway
$LNG['ga_success'] = 'Erfolgreich!';
$LNG['ga_selectplanettype'] = 'Bitte mindestens einen Planetentyp wählen!';
$LNG['ga_definetarget'] = 'Ziele definieren';
$LNG['ga_planettypes'] = 'Planetentypen';
$LNG['ga_homecoordinates'] = 'Nur Heimatkoordinaten';
$LNG['ga_no_inactives'] = 'Inaktive Spieler ausschließen';

// Old SupportTicket Keys
$LNG['supp_header'] = 'Support-System';
$LNG['supp_header_g'] = 'Geschlossende Tickets';
$LNG['ticket_id'] = '#Ticket-ID';
$LNG['subject'] = 'Betreff';
$LNG['status'] = 'Status';
$LNG['ticket_posted'] = 'Ticket vom';
$LNG['ticket_new'] = 'Neues Ticket erstellen';
$LNG['input_text'] = 'Beschreibung:';
$LNG['answer_new'] = 'Eine Antwort schreiben:';
$LNG['text'] = 'Details';
$LNG['message_a'] = 'Status der Nachricht:';
$LNG['sendit_a'] = 'Nachricht wurde eingefügt.';
$LNG['message_t'] = 'Status des Tickets:';
$LNG['supp_send'] = 'Absenden';
$LNG['sendit_t'] = 'Ticket wurde eingetragen.';
$LNG['close_t'] = 'Ticket wurde geschlossen.';
$LNG['sendit_error'] = 'Fehler:';
$LNG['sendit_error_msg'] = 'Du hast vergessen etwas einzutragen!';
$LNG['supp_admin_system'] = 'Support-Adminpanel';
$LNG['close_ticket'] = 'Ticket schließen';
$LNG['open_ticket'] = 'Ticket öffnen';
$LNG['player'] = 'Spielernamen';
$LNG['supp_ticket_close'] = 'Ticket geschlossen';
$LNG['supp_close'] = 'Geschlossen';
$LNG['supp_open'] = 'Offen';
$LNG['supp_admin_answer'] = 'Admin-Antwort';
$LNG['supp_player_write'] = '%s schreib am %s';
$LNG['supp_player_answer'] = 'Spieler-Antwort';

// SQL-Dumper

$LNG['du_header'] = 'Datenbank-Backup erstellen';
$LNG['du_submit'] = 'Absenden';
$LNG['du_select_all_tables'] = 'Alle Tabellen';
$LNG['du_choose_tables'] = 'Tabellen auswählen';
$LNG['du_success'] = 'Backup erfolgreich erstellt! Datei: %s';
$LNG['du_not_tables_selected'] = 'Du hast keine Tabellen zum sichern ausgewählt!';

$LNG['theme_orange'] = 'Orange';
$LNG['theme_amber'] = 'Bernstein';
$LNG['theme_red'] = 'Rot';
$LNG['theme_pink'] = 'Pink';
$LNG['theme_violet'] = 'Violett';
$LNG['theme_blue'] = 'Blau';
$LNG['theme_cyan'] = 'Cyan';
$LNG['theme_teal'] = 'Türkis';
$LNG['theme_green'] = 'Grün';
$LNG['theme_lime'] = 'Limette';
$LNG['theme_adm_menu'] = 'Design & Farben';
$LNG['theme_adm_title'] = 'Design & Farben';
$LNG['theme_adm_intro'] = 'Key-Farbe der Oberfläche für dieses Universum. Sie gilt für Spiel, Startseite und Admin-Center.';
$LNG['theme_adm_color'] = 'Key-Farbe';
$LNG['theme_adm_custom'] = 'Eigene Farbe (Farbwähler)';
$LNG['theme_adm_preview'] = 'Die Vorschau wirkt sofort auf dieser Seite, gespeichert wird erst mit dem Button.';
$LNG['theme_adm_players'] = 'Spieler';
$LNG['theme_adm_user_choice'] = 'Spieler dürfen in den Einstellungen eine eigene Farbe wählen';
$LNG['theme_adm_user_hint'] = '%d Spieler nutzen gerade eine eigene Farbe. Ist die Option aus, sehen alle die Farbe des Universums.';
$LNG['theme_adm_reset'] = 'Eigene Farben aller Spieler zurücksetzen';
$LNG['theme_adm_login'] = 'Login & Startseite';
$LNG['theme_adm_login_same'] = 'Gleiche Farbe wie das Universum';
$LNG['bot_lang_title'] = 'Sprachen & Charakter';
$LNG['bot_lang_intro'] = 'Wie viele Bots in welcher Sprache schreiben. Die Werte sind Gewichte (sie müssen nicht 100 ergeben). Jeder Bot behält seine Sprache, neue Bots werden nach diesen Anteilen verteilt. Weitere Sprachen: Ordner includes/data/bots/<sprache> mit eigenen Texten anlegen.';
$LNG['bot_lang_now'] = '%d Bots';
$LNG['bot_lang_redistribute'] = 'Sprachen aller Bots jetzt neu nach diesen Anteilen verteilen';
$LNG['bot_voice_intro'] = 'Jeder Bot hat außerdem einen festen Schreibstil (Charakter): locker, mit Emojis, korrekt, knapp, laut, mit Tippfehlern oder denglisch. Er gilt für Chat, Privatnachrichten und Antworten auf Bewerbungen.';
$LNG['bot_col_voice'] = 'Charakter';
$LNG['bot_lang_de'] = 'Deutsch';
$LNG['bot_lang_en'] = 'Englisch';
$LNG['bot_voice_casual'] = 'locker';
$LNG['bot_voice_emoji'] = 'Emojis';
$LNG['bot_voice_proper'] = 'korrekt';
$LNG['bot_voice_terse'] = 'knapp';
$LNG['bot_voice_loud'] = 'laut';
$LNG['bot_voice_typos'] = 'Tippfehler';
$LNG['bot_voice_denglish'] = 'denglisch';
$LNG['mod_intro'] = 'Funktionen für dieses Universum ein- und ausschalten. Ausgeschaltete Bereiche verschwinden aus Menü und Spiel; Admins können sie weiterhin öffnen.';
$LNG['mod_search'] = 'Modul suchen …';
$LNG['mod_only_off'] = 'nur ausgeschaltete';
$LNG['mod_group_economy'] = 'Wirtschaft & Ausbau';
$LNG['mod_group_military'] = 'Flotte & Militär';
$LNG['mod_group_community'] = 'Community & Kommunikation';
$LNG['mod_group_bots'] = 'Bots';
$LNG['mod_group_login'] = 'Startseite & Anmeldung';
$LNG['mod_group_system'] = 'Server';
$LNG['mod_group_premium'] = 'Premium-Erweiterungen';
$LNG['mod_premium_hint'] = 'Wird als Premium-Paket im Ordner premium/ ausgeliefert';
$LNG['mod_not_installed'] = 'Premium-Paket nicht installiert';
$LNG['mod_admin_note'] = 'Premium-Module liegen im Ordner premium/<name>/, der nicht im öffentlichen Repository landet. Ohne das Paket bleiben sie aus.';
$LNG['modul_65'] = 'Bots';
$LNG['modul_66'] = 'Bot-Gespräche im Chat';
$LNG['modul_67'] = 'Discord-Bridge';
$LNG['modul_68'] = 'Automatische Backups';
$LNG['modul_69'] = 'Login über GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Zwei-Faktor-Anmeldung';
$LNG['modul_71'] = 'Eigene Farbe für Spieler';
$LNG['modul_72'] = 'Bot-Nachrichten (Kämpfe, Bewerbungen)';
$LNG['theme_adm_bg'] = 'Hintergrundbild';
$LNG['theme_adm_bg_intro'] = '„Passend zur Farbe“ wählt automatisch das Bild, das zur Key-Farbe passt (Orange → Mars, Blau → Blaue Nacht, Grün → Canyon …). Spieler können in ihren Einstellungen ein eigenes Bild wählen.';
$LNG['theme_adm_bg_auto'] = 'Passend zur Farbe';
$LNG['theme_adm_bg_custom'] = 'Eigenes Bild';
$LNG['theme_adm_bg_upload'] = 'Eigenes Bild hochladen';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG oder WebP, mindestens 640×360, höchstens %d MB. Am besten 1920×1080 oder größer.';
$LNG['theme_adm_upload_failed'] = 'Das Bild konnte nicht übernommen werden: nur JPG, PNG oder WebP, mindestens 640×360 Pixel und höchstens %d MB.';
$LNG['theme_bg_mars'] = 'Mars';
$LNG['theme_bg_light_green'] = 'Grüner Canyon';
$LNG['theme_bg_intense_blue'] = 'Blaue Nacht';
$LNG['theme_bg_dark_blue'] = 'Nebel';
$LNG['theme_bg_mountains'] = 'Gebirge';
$LNG['theme_bg_orbit'] = 'Orbit';
$LNG['theme_bg_supernova'] = 'Supernova';
$LNG['theme_bg_spaceport'] = 'Raumhafen';
$LNG['adm_zone_uni'] = 'Universum';
$LNG['adm_zone_global'] = 'Server · alle Universen';
$LNG['adm_scope_uni'] = 'Gilt für: %s';
$LNG['adm_scope_uni_switch'] = '';
$LNG['adm_scope_global'] = 'Gilt für: alle Universen';
$LNG['adm_tag_global'] = 'gilt für alle Universen';
$LNG['modul_73'] = 'Multiverse (ein Konto, mehrere Universen)';
$LNG['mod_core'] = 'Standard';
$LNG['mod_core_hint'] = 'Standard-Modul: gehört zum Spiel und ist immer an';
$LNG['mod_all_unis'] = 'auf alle Universen übertragen';
$LNG['adm_grp_expansion'] = 'Kolonien & Expeditionen';
$LNG['adm_grp_look'] = 'Module & Design';
$LNG['bot_talk'] = 'Gesprächigkeit im Chat';
$LNG['bot_talk_levels'] = 'Stumm|Selten|Ab und zu|Normal|Gesprächig|Plaudertaschen';
$LNG['mod_bundle_build'] = 'Bauen';
$LNG['mod_bundle_trade'] = 'Handel & Offiziere';
$LNG['mod_bundle_missions'] = 'Missionen';
$LNG['mod_bundle_fleetview'] = 'Flottenübersicht & Warnung';
$LNG['mod_bundle_sims'] = 'Simulatoren';
$LNG['mod_bundle_rankings'] = 'Ranglisten';
$LNG['mod_bundle_help'] = 'Hilfe & Infos';
$LNG['mod_bundle_bots'] = 'Bots';
$LNG['mod_bundle_loginpages'] = 'Login-Seiten';
$LNG['mod_bundle_signin'] = 'Anmeldung & Sicherheit';
$LNG['theme_adm_bg_3d'] = '3D-Weltraum';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Computergesteuerter Mitspieler';
$LNG['se_bot_count'] = '(davon %d Bots)';
$LNG['bot_col_stance'] = 'Haltung';
$LNG['bot_stance_aggressive'] = 'Aggressiv';
$LNG['bot_stance_neutral'] = 'Neutral';
$LNG['bot_stance_passive'] = 'Passiv';
$LNG['nws_scope'] = 'Sichtbarkeit';
$LNG['nws_scope_both'] = 'Öffentlich und ingame';
$LNG['nws_scope_public'] = 'Öffentlich';
$LNG['nws_scope_ingame'] = 'Ingame';
$LNG['nws_style'] = 'Design';
$LNG['nws_style_default'] = 'Standard';
$LNG['nws_style_info'] = 'Info';
$LNG['nws_style_warn'] = 'Warnung';
$LNG['nws_style_alert'] = 'Achtung';
$LNG['nws_on_login'] = 'Vorne auf der Login-Seite anzeigen';
$LNG['news_cat_general'] = 'Allgemein';
$LNG['news_cat_update'] = 'Update';
$LNG['news_cat_event'] = 'Event';
$LNG['news_cat_maintenance'] = 'Wartung';
$LNG['news_cat_community'] = 'Community';
$LNG['nws_category'] = 'Kategorie';
$LNG['nws_lang_add'] = 'Sprache hinzufügen';
$LNG['nws_lang_base'] = 'Hauptsprache';
$LNG['nws_ed_bold'] = 'Fett';
$LNG['nws_ed_italic'] = 'Kursiv';
$LNG['nws_ed_underline'] = 'Unterstrichen';
$LNG['nws_ed_strike'] = 'Durchgestrichen';
$LNG['nws_ed_heading'] = 'Überschrift';
$LNG['nws_ed_paragraph'] = 'Absatz';
$LNG['nws_ed_ul'] = 'Aufzählung';
$LNG['nws_ed_ol'] = 'Nummerierte Liste';
$LNG['nws_ed_quote'] = 'Zitat';
$LNG['nws_ed_link'] = 'Link einfügen';
$LNG['nws_ed_unlink'] = 'Link entfernen';
$LNG['nws_ed_clear'] = 'Formatierung entfernen';
$LNG['nws_ed_url'] = 'Adresse des Links';

// player, planet and alliance management
$LNG['pa_no_right'] = 'Dafür fehlt dir das Recht.';
$LNG['pa_expired'] = 'Das Formular ist abgelaufen. Bitte lade die Seite neu.';
$LNG['pa_saved'] = 'Gespeichert.';
$LNG['pa_sent'] = 'Nachricht gesendet.';
$LNG['pa_created'] = 'Angelegt.';
$LNG['pa_deleted'] = '%s wurde gelöscht.';
$LNG['pa_signed_out'] = 'Überall abgemeldet.';
$LNG['pa_sure'] = 'Wirklich löschen?';
$LNG['pa_ago_now'] = 'gerade eben';
$LNG['pa_ago_min'] = '%d Min.';
$LNG['pa_ago_hour'] = '%d Std.';
$LNG['pa_ago_day'] = '%d Tage';
$LNG['pa_forever'] = 'Dauerhaft';
$LNG['pa_nav_multi'] = 'Gleiche IP';
$LNG['pa_nav_pending'] = 'Offene Registrierungen';
$LNG['pa_nav_create'] = 'Anlegen';
$LNG['pa_nav_alliances'] = 'Allianzen';
$LNG['pa_search'] = 'Name, E-Mail, IP, ID oder Koordinaten';
$LNG['pa_total'] = '%s Treffer';
$LNG['pa_nobody'] = 'Keine Spieler gefunden.';
$LNG['pa_none'] = 'Keine Einträge.';
$LNG['pa_f_players'] = 'Spieler';
$LNG['pa_f_online'] = 'Online';
$LNG['pa_f_inactive'] = 'Inaktiv';
$LNG['pa_f_banned'] = 'Gesperrt';
$LNG['pa_f_vacation'] = 'Urlaub';
$LNG['pa_f_leaving'] = 'In Löschung';
$LNG['pa_f_unverified'] = 'Unbestätigt';
$LNG['pa_f_staff'] = 'Team';
$LNG['pa_f_bots'] = 'Bots';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_player'] = 'Spieler';
$LNG['pa_points'] = 'Punkte';
$LNG['pa_planets'] = 'Planeten';
$LNG['pa_seen'] = 'Zuletzt aktiv';
$LNG['pa_joined'] = 'Registriert';
$LNG['pa_banned'] = 'Gesperrt';
$LNG['pa_vacation'] = 'Urlaubsmodus';
$LNG['pa_leaving'] = 'Löschung beantragt';
$LNG['pa_unverified'] = 'E-Mail unbestätigt';
$LNG['pa_multi_known'] = 'Mehrfachkonto bekannt';
$LNG['pa_mail_ok'] = 'E-Mail bestätigt';
$LNG['pa_twofa'] = 'Zwei-Faktor per E-Mail';
$LNG['pa_protect'] = 'Angriffsschutz';
$LNG['pa_until'] = 'bis';
$LNG['pa_account'] = 'Konto';
$LNG['pa_mail'] = 'E-Mail';
$LNG['pa_mail_2'] = 'Permanente E-Mail';
$LNG['pa_lang'] = 'Sprache';
$LNG['pa_save'] = 'Speichern';
$LNG['pa_state'] = 'Status';
$LNG['pa_signin'] = 'Anmeldung';
$LNG['pa_ip_last'] = 'Letzte IP';
$LNG['pa_ip_reg'] = 'IP bei Registrierung';
$LNG['pa_wins'] = 'Siege';
$LNG['pa_losses'] = 'Niederlagen';
$LNG['pa_draws'] = 'Unentschieden';
$LNG['pa_related'] = 'Verbundene Spieler';
$LNG['pa_same_ip'] = 'Gleiche IP';
$LNG['pa_same_account'] = 'Gleiches Konto';
$LNG['pa_p_build'] = 'Gebäude';
$LNG['pa_p_tech'] = 'Forschung';
$LNG['pa_p_fleet'] = 'Flotte';
$LNG['pa_p_defs'] = 'Verteidigung';
$LNG['pa_levels'] = 'Forschung & Offiziere';
$LNG['pa_research'] = 'Forschung';
$LNG['pa_officers'] = 'Offiziere';
$LNG['pa_fleets'] = 'Flotten';
$LNG['pa_no_fleets'] = 'Keine Flotten unterwegs.';
$LNG['pa_history'] = 'Änderungen';
$LNG['pa_actions'] = 'Aktionen';
$LNG['pa_mission'] = 'Auftrag';
$LNG['pa_from'] = 'Von';
$LNG['pa_to'] = 'Nach';
$LNG['pa_ships'] = 'Schiffe';
$LNG['pa_arrival'] = 'Ankunft';
$LNG['pa_ban'] = 'Sperren';
$LNG['pa_unban'] = 'Sperre aufheben';
$LNG['pa_duration'] = 'Dauer';
$LNG['pa_reason'] = 'Grund';
$LNG['pa_ban_vacation'] = 'In den Urlaubsmodus versetzen';
$LNG['pa_message'] = 'Nachricht';
$LNG['pa_subject'] = 'Betreff';
$LNG['pa_text'] = 'Text';
$LNG['pa_send'] = 'Senden';
$LNG['pa_amount'] = 'Menge';
$LNG['pa_give'] = 'Gutschreiben';
$LNG['pa_take'] = 'Abziehen';
$LNG['pa_password'] = 'Passwort';
$LNG['pa_password_new'] = 'Neues Passwort';
$LNG['pa_signout'] = 'Überall abmelden';
$LNG['pa_delete'] = 'Löschen';
$LNG['pa_delete_confirm'] = 'Zum Löschen „%s“ eingeben';
$LNG['pa_coords'] = 'Koordinaten';
$LNG['pa_auto'] = 'Automatisch';
$LNG['pa_rank'] = 'Rang';
$LNG['pa_create'] = 'Anlegen';
$LNG['pa_planet'] = 'Planet';
$LNG['pa_moon'] = 'Mond';
$LNG['pa_owner'] = 'Besitzer';
$LNG['pa_name_or_id'] = 'Name oder ID';
$LNG['pa_name'] = 'Name';
$LNG['pa_fields'] = 'Felder';
$LNG['pa_diameter'] = 'Durchmesser';
$LNG['pa_err_name'] = 'Der Name ist ungültig.';
$LNG['pa_err_name_taken'] = 'Der Name ist schon vergeben.';
$LNG['pa_err_mail'] = 'Die E-Mail-Adresse ist ungültig.';
$LNG['pa_err_mail_taken'] = 'Die E-Mail-Adresse wird schon verwendet.';
$LNG['pa_err_player'] = 'Spieler nicht gefunden.';
$LNG['pa_err_planet'] = 'Planet nicht gefunden.';
$LNG['pa_err_moon'] = 'Dort gibt es schon einen Mond.';
$LNG['pa_err_position'] = 'Diese Koordinaten gibt es nicht.';
$LNG['pa_err_position_taken'] = 'Die Position ist besetzt.';
$LNG['pa_err_time'] = 'Die Dauer ist ungültig.';
$LNG['pa_err_amount'] = 'Bitte eine Menge angeben.';
$LNG['pa_err_text'] = 'Bitte einen Text eingeben.';
$LNG['pa_err_action'] = 'Unbekannte Aktion.';
$LNG['pa_err_root'] = 'Der Hauptadministrator ist geschützt.';
$LNG['pa_err_confirm'] = 'Der Name stimmt nicht überein.';
$LNG['pa_err_fleets'] = 'Zu diesem Planeten sind noch Flotten unterwegs.';
$LNG['pa_err_home'] = 'Der Hauptplanet kann nicht gelöscht werden.';
$LNG['pa_log_username'] = 'Name';
$LNG['pa_log_email'] = 'E-Mail';
$LNG['pa_log_email_2'] = 'Permanente E-Mail';
$LNG['pa_log_lang'] = 'Sprache';
$LNG['pa_log_banaday'] = 'Gesperrt bis';
$LNG['pa_log_reason'] = 'Grund';
$LNG['pa_log_vacation_mode'] = 'Urlaubsmodus';
$LNG['pa_log_darkmatter'] = 'Dunkle Materie';
$LNG['pa_log_password'] = 'Passwort';
$LNG['pa_log_authattack'] = 'Angriffsschutz';
$LNG['pa_log_email_verified'] = 'E-Mail bestätigt';
$LNG['pa_log_twofa_mail'] = 'Zwei-Faktor';
$LNG['pa_log_delete_mode'] = 'Löschung beantragt';
$LNG['pa_log_multi'] = 'Mehrfachkonto';
$LNG['pa_log_authlevel'] = 'Rang';
$LNG['pa_log_coords'] = 'Koordinaten';
$LNG['pa_log_metal'] = 'Metall';
$LNG['pa_log_crystal'] = 'Kristall';
$LNG['pa_log_deuterium'] = 'Deuterium';
$LNG['pa_log_debris_metal'] = 'Trümmer: Metall';
$LNG['pa_log_debris_crystal'] = 'Trümmer: Kristall';
$LNG['pa_log_field_max'] = 'Felder';
$LNG['pa_log_diameter'] = 'Durchmesser';
$LNG['pa_log_name'] = 'Name';
$LNG['pa_log_queue_building'] = 'Bauschleife';
$LNG['pa_log_queue_shipyard'] = 'Werftschleife';
$LNG['pa_log_owner'] = 'Leitung';
$LNG['pa_log_member'] = 'Mitglied';
$LNG['pa_resources'] = 'Rohstoffe';
$LNG['pa_search_planet'] = 'Name, Besitzer, ID oder Koordinaten';
$LNG['pa_search_alliance'] = 'Name, Kürzel oder Leitung';
$LNG['pa_moons'] = 'Monde';
$LNG['pa_add_moon'] = 'Mond anlegen';
$LNG['pa_home'] = 'Hauptplanet';
$LNG['pa_temp'] = 'Temperatur';
$LNG['pa_debris'] = 'Trümmerfeld';
$LNG['pa_fields_max'] = 'Felder ohne Ausbau';
$LNG['pa_empty_queue'] = 'Schleife leeren';
$LNG['pa_sure_queue'] = 'Schleife leeren? Die Rohstoffe werden nicht erstattet.';
$LNG['pa_move'] = 'Verschieben';
$LNG['pa_alliance'] = 'Allianz';
$LNG['pa_members'] = 'Mitglieder';
$LNG['pa_founded'] = 'Gegründet';
$LNG['pa_no_leader'] = 'Ohne Leitung';
$LNG['pa_tag'] = 'Kürzel';
$LNG['pa_web'] = 'Webseite';
$LNG['pa_about'] = 'Beschreibung';
$LNG['pa_internal'] = 'Interner Text';
$LNG['pa_request'] = 'Bewerbungsvorlage';
$LNG['pa_closed'] = 'Bewerbungen geschlossen';
$LNG['pa_kick'] = 'Entfernen';
$LNG['pa_sure_kick'] = 'Mitglied entfernen?';
$LNG['pa_add'] = 'Hinzufügen';
$LNG['pa_err_alliance'] = 'Allianz nicht gefunden.';
$LNG['pa_err_has_alliance'] = 'Der Spieler ist schon in einer Allianz.';
$LNG['pa_log_planet'] = 'Planet';
$LNG['pa_log_ally_name'] = 'Name';
$LNG['pa_log_ally_tag'] = 'Kürzel';
$LNG['pa_log_ally_web'] = 'Webseite';
$LNG['pa_log_ally_description'] = 'Beschreibung';
$LNG['pa_log_ally_text'] = 'Interner Text';
$LNG['pa_log_ally_request'] = 'Bewerbungsvorlage';
$LNG['pa_log_ally_request_notallow'] = 'Bewerbungen geschlossen';
$LNG['pa_fl_out'] = 'Hinflug';
$LNG['pa_fl_back'] = 'Rückflug';
$LNG['pa_fl_hold'] = 'Hält';
$LNG['pa_fl_broken'] = 'Ohne Ereignis';
$LNG['pa_search_fleet'] = 'Spieler, Planet, Koordinaten oder #ID';
$LNG['pa_all'] = 'Alle';
$LNG['pa_way'] = 'Strecke';
$LNG['pa_locked'] = 'Angehalten';
$LNG['pa_lock'] = 'Anhalten';
$LNG['pa_unlock'] = 'Weiterfliegen lassen';
$LNG['pa_err_fleet'] = 'Flotte nicht gefunden.';
$LNG['pa_log_fleet_lock'] = 'Flotte angehalten';
$LNG['pa_nav_staff'] = 'Team & Rechte';
$LNG['pa_staff_add'] = 'Teammitglied hinzufügen';
$LNG['pa_staff_remove'] = 'Aus dem Team entfernen';
$LNG['pa_sure_staff'] = 'Dieses Mitglied aus dem Team entfernen?';
$LNG['pa_staff_member'] = 'Von';
$LNG['pa_rights'] = 'Rechte';
$LNG['pa_all_rights'] = 'Alle Rechte';
$LNG['pa_err_fixed'] = 'Der Rang dieses Kontos ist geschützt.';
$LNG['pa_open_player'] = 'Spielerakte';
$LNG['pa_r_players'] = 'Spieler ansehen';
$LNG['pa_r_players_edit'] = 'Spieler bearbeiten';
$LNG['pa_r_players_ban'] = 'Spieler sperren';
$LNG['pa_r_players_create'] = 'Spieler, Planeten und Monde anlegen';
$LNG['pa_r_players_delete'] = 'Spieler löschen';
$LNG['pa_r_planets_edit'] = 'Planeten bearbeiten';
$LNG['pa_r_alliances_edit'] = 'Allianzen bearbeiten';
$LNG['pa_l_player'] = 'Spieler';
$LNG['pa_l_planet'] = 'Planeten';
$LNG['pa_l_alliance'] = 'Allianzen';
$LNG['pa_l_settings'] = 'Einstellungen';
$LNG['pa_l_giveaway'] = 'Geschenke';
$LNG['pa_l_transport'] = 'Transporte';
$LNG['pa_search_log'] = 'Team, Spieler, Planet oder Feld';
$LNG['pa_target'] = 'Ziel';
$LNG['pa_changes'] = 'Änderungen';
$LNG['pa_log_rank'] = 'Rang';
$LNG['pa_log_rights'] = 'Rechte';

// admin centre: merged settings and tools
$LNG['adm_grp_uni'] = 'Universum';
$LNG['pa_nav_gifts'] = 'Geschenke';
$LNG['pa_nav_support'] = 'Support';
$LNG['pa_nav_reset'] = 'Zurücksetzen';
$LNG['pa_nav_rules'] = 'Spielregeln';
$LNG['pa_nav_system'] = 'System';
$LNG['pa_err_values'] = 'Bitte prüfe:';
$LNG['pa_no_change'] = 'Keine Änderung.';
$LNG['pa_saved_n'] = '%d Werte gespeichert.';
$LNG['pa_all_unis'] = 'alle Universen';
$LNG['pa_u_sec'] = 'Sek.';
$LNG['pa_u_min'] = 'Min.';
$LNG['pa_u_hour'] = '/ Std.';
$LNG['pa_u_hours'] = 'Std.';
$LNG['pa_u_days'] = 'Tage';
$LNG['pa_u_dm'] = 'DM';
$LNG['pa_t_general'] = 'Allgemein';
$LNG['pa_t_economy'] = 'Tempo & Wirtschaft';
$LNG['pa_t_combat'] = 'Kampf & Schutz';
$LNG['pa_t_planets'] = 'Planeten';
$LNG['pa_t_start'] = 'Neue Kolonien';
$LNG['pa_t_expedition'] = 'Expeditionen';
$LNG['pa_t_bonus'] = 'Boni';
$LNG['pa_t_mail'] = 'E-Mail';
$LNG['pa_t_imprint'] = 'Impressum';
$LNG['pa_s_position'] = 'Position';
$LNG['pa_s_notes'] = 'Notizen pro Spieler';
$LNG['pa_s_access'] = 'Zugang';
$LNG['pa_s_display'] = 'Anzeige';
$LNG['pa_s_speed'] = 'Geschwindigkeit';
$LNG['pa_s_income'] = 'Einkommen';
$LNG['pa_s_build'] = 'Bauen';
$LNG['pa_s_trade'] = 'Händler';
$LNG['pa_s_debris'] = 'Trümmer & Monde';
$LNG['pa_s_protection'] = 'Schutz';
$LNG['pa_s_galaxy'] = 'Galaxie';
$LNG['pa_s_colonies'] = 'Kolonien';
$LNG['pa_s_relocate'] = 'Umsiedeln';
$LNG['pa_s_fields'] = 'Planetengröße';
$LNG['pa_s_sizes'] = 'Felder je Position';
$LNG['pa_s_events'] = 'Ereignisse';
$LNG['pa_s_login_bonus'] = 'Dunkle Materie';
$LNG['pa_s_game'] = 'Spiel';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Aufräumen';
$LNG['pa_s_stats'] = 'Statistik';
$LNG['pa_s_captcha_login'] = 'Bei der Anmeldung';
$LNG['pa_s_captcha_register'] = 'Bei der Registrierung';
$LNG['pa_s_set'] = 'Gespeichert – leer lassen, um es zu behalten';
$LNG['pa_search_setting'] = 'Einstellung suchen';
$LNG['pa_g_factor'] = 'Kostenfaktor';
$LNG['pa_g_max_level'] = 'Höchststufe';
$LNG['pa_g_attack'] = 'Angriff';
$LNG['pa_g_defend'] = 'Schild';
$LNG['pa_g_capacity'] = 'Laderaum';
$LNG['pa_g_speed1'] = 'Tempo';
$LNG['pa_g_speed2'] = 'Tempo 2';
$LNG['pa_g_consumption1'] = 'Verbrauch';
$LNG['pa_g_consumption2'] = 'Verbrauch 2';
$LNG['pa_g_rapidfire'] = 'Schnellfeuer';
$LNG['pa_g_require'] = 'Voraussetzungen';
$LNG['pa_g_defaults'] = 'Standardwerte';
$LNG['pa_g_restored'] = 'Standardwerte wiederhergestellt';
$LNG['pa_g_sure'] = 'Alle Werte dieses Bereichs auf den Standard zurücksetzen?';
$LNG['pa_g_element'] = 'Einheit';
$LNG['pa_g_needs'] = 'Benötigt';
$LNG['pa_g_level'] = 'Stufe';
$LNG['pa_g_shots'] = 'Schüsse';
$LNG['pa_gift_for'] = 'Empfänger';
$LNG['pa_gift_home'] = 'Nur Hauptplaneten';
$LNG['pa_gift_active'] = 'Nur aktive Spieler';
$LNG['pa_gift_bots'] = 'Auch Bots';
$LNG['pa_gift_send'] = 'Verschenken';
$LNG['pa_gift_sure'] = 'An alle ausgewählten Spieler verschenken?';
$LNG['pa_gift_done'] = '%s Spieler beschenkt.';
$LNG['pa_reset_sure'] = 'Die Auswahl wird endgültig gelöscht. Fortfahren?';
$LNG['pa_reset_confirm'] = 'Zum Bestätigen „%s“ eingeben';
$LNG['pa_reset_done'] = 'Zurückgesetzt.';
$LNG['pa_err_reset_fleets'] = 'Kolonien und Monde lassen sich nur zusammen mit den Flotten zurücksetzen.';
$LNG['pa_f_errors'] = 'Fehlerberichte';
$LNG['pa_search_ticket'] = 'Betreff, Spieler oder #Nummer';
$LNG['pa_last_answer'] = 'Letzte Antwort';
$LNG['pa_answer'] = 'Antwort';
$LNG['pa_search_message'] = 'Spieler, Betreff oder Text';
$LNG['pa_c_class'] = 'Aufgabe';
$LNG['pa_c_times'] = 'Zeiten';
$LNG['pa_c_next'] = 'Nächster Lauf';
$LNG['pa_c_last'] = 'Letzter Lauf';
$LNG['pa_c_late'] = 'überfällig';
$LNG['pa_c_running'] = 'läuft';
$LNG['pa_c_release'] = 'Sperre lösen';
$LNG['pa_c_on'] = 'Einschalten';
$LNG['pa_c_off'] = 'Ausschalten';
$LNG['pa_y_care'] = 'Pflege';
$LNG['pa_y_cache'] = 'Cache leeren';
$LNG['pa_y_stats'] = 'Punkte neu berechnen';

// admin centre: sliders and previews
$LNG['pa_s_find_small'] = 'Kleiner Fund';
$LNG['pa_s_find_large'] = 'Großer Fund';
$LNG['pa_s_find_vlarge'] = 'Sehr großer Fund';
$LNG['pa_v_presets'] = 'Vorlagen';
$LNG['pa_v_undo'] = 'Gespeicherten Wert zurückholen';
$LNG['pa_v_mine'] = 'Metallmine Stufe';
$LNG['pa_v_build'] = 'Bauzeit';
$LNG['pa_v_prod'] = 'Förderung';
$LNG['pa_v_full'] = 'Lager voll nach';
$LNG['pa_v_fly'] = 'Flug ins Nachbarsystem';
$LNG['pa_v_far'] = 'Flug in die Nachbargalaxie';
$LNG['pa_v_robo'] = 'mit Roboterfabrik %s';
$LNG['pa_v_store'] = 'Metallspeicher %s';
$LNG['pa_v_cargo'] = 'Kleiner Transporter';
$LNG['pa_v_per_h'] = '/ Std.';
$LNG['pa_v_per_d'] = 'am Tag';
$LNG['pa_v_loss'] = 'Zerstörte Einheiten im Wert von';
$LNG['pa_v_points'] = 'Spieler mit Punkten';
$LNG['pa_v_debris'] = 'Trümmer aus Flotten';
$LNG['pa_v_debris_def'] = 'Trümmer aus Verteidigung';
$LNG['pa_v_moon'] = 'Mondchance';
$LNG['pa_v_noob'] = 'Anfängerschutz';
$LNG['pa_v_at_most'] = 'höchstens %s';
$LNG['pa_v_safe'] = 'Geschützt';
$LNG['pa_v_open'] = 'Angreifbar';
$LNG['pa_v_safe_from'] = 'vor Spielern über %s Punkten';
$LNG['pa_v_open_all'] = 'durch alle Spieler';
$LNG['pa_v_planets'] = 'Planeten im Universum';
$LNG['pa_v_size'] = 'Größe der Kolonien';
$LNG['pa_v_fields'] = 'Felder';
$LNG['pa_v_colonies'] = 'Kolonien je Stufe Astrophysik';
$LNG['pa_v_astro'] = 'Astrophysik %s';
$LNG['pa_v_over'] = 'Zusammen über 100 %: Die hinteren Ereignisse kommen seltener oder gar nicht vor.';
$LNG['pa_v_x_loss'] = 'Flottenverlust';
$LNG['pa_v_x_time'] = 'Andere Flugzeit';
$LNG['pa_v_x_none'] = 'Nichts';
$LNG['pa_v_daily'] = 'Tagesbonus über 30 Tage in Folge';
$LNG['pa_v_day'] = 'Tag %s';
$LNG['pa_v_week'] = 'In 7 Tagen';
$LNG['pa_v_month'] = 'In 30 Tagen';
$LNG['pa_v_friend'] = 'Pro Freund';
$LNG['pa_v_friend_at'] = 'ab %s Punkten';
$LNG['pa_v_off'] = 'aus';
$LNG['pa_v_d'] = 'Tg.';
$LNG['pa_v_h'] = 'Std.';
$LNG['pa_v_m'] = 'Min.';
$LNG['pa_v_s'] = 'Sek.';
$LNG['pa_v_p_classic'] = 'Klassisch';
$LNG['pa_v_p_brisk'] = 'Zügig';
$LNG['pa_v_p_fast'] = 'Schnell';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Friedlich';
$LNG['pa_v_p_war'] = 'Krieg';
