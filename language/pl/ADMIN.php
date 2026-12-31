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
$LNG['es_consider_same_coordinate'] = "Przeszukane pozycje dają mniej";
$LNG['es_min_dm_small_event'] = "Min ciemna materia (małe wydarzenie)";
$LNG['es_max_dm_small_event'] = "Max ciemna materia (małe wydarzenie)";
$LNG['es_min_dm_large_event'] = "Min ciemna materia (duże wydarzenie)";
$LNG['es_max_dm_large_event'] = "Max ciemna materia (duże wydarzenie)";
$LNG['es_min_dm_very_large_event'] = "Min ciemna materia (bardzo duże wydarzenie)";
$LNG['es_max_dm_very_large_event'] = "Max ciemna materia (bardzo duże wydarzenie)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Pozwól graczowi zbierać z kopalni podczas ataku";
$LNG['cm_time'] = "Zbieranie z kopalni: przerwa między zbiorami";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Przenieś flotę bezpośrednio podczas relokacji";
$LNG['rl_price_dm'] = 'Cena';
$LNG['rl_next_time'] = "Czas do następnego przeniesienia";
$LNG['rl_jump_gate_cd_after_relocate'] = "Blokada teleportera po przeniesieniu";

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
$LNG['cs_death_star_start'] = "Niszczyciel księżyców (ilość)";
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
$LNG['ad_infos_timezone'] = "Strefa czasowa (PHP / gra / konto)";
$LNG['ad_infos_db_version'] = "Wersja bazy danych";
$LNG['ad_infos_game'] = "Gra";
$LNG['ad_infos_game_version'] = "Wersja gry";
$LNG['ad_infos_game_address'] = "Adres gry";
$LNG['ad_infos_game_pfad'] = "Ścieżka gry";
$LNG['ad_infos_browser'] = "Przeglądarka";
$LNG['ad_infos_yes'] = "Tak";
$LNG['ad_infos_no'] = "Nie";
$LNG['ad_infos_active'] = "Aktywny";
$LNG['ad_infos_inactive'] = "Nieaktywny";

//---------------	GENERAL	------------------------//
$LNG['adm_username'] = 'Nazwa użytkownika';
$LNG['adm_password_info'] = 'Podaj hasło!';
$LNG['404_page'] = 'Nie masz wystarczających uprawnień';
$LNG['adm_cp_title'] = 'Centrum administracji';
$LNG['adm_cp_index'] = 'Strona startowa';
$LNG['adm_center'] = 'Centrum administracyjne';
$LNG['adm_back_to_game'] = 'Powrót do gry';
$LNG['adm_menu_search'] = 'Szukaj w menu …';
$LNG['adm_grp_overview'] = 'Przegląd';
$LNG['adm_grp_config'] = 'Bonusy i sklep';
$LNG['adm_grp_universe'] = 'Konserwacja';
$LNG['adm_grp_players'] = 'Gracze i konta';
$LNG['adm_grp_communication'] = 'Komunikacja';
$LNG['adm_grp_server'] = 'Serwer i zespół';
$LNG['adm_grp_signin'] = 'Logowanie i rejestracja';
$LNG['bot_control'] = 'Steruj botem';
$LNG['bot_inbox'] = 'Poczta botów';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'Brak wiadomości do botów.';
$LNG['bot_inbox_from'] = 'od';
$LNG['bot_inbox_reply_as'] = 'Odpowiedz jako %s …';
$LNG['bot_inbox_send'] = 'Odpowiedz';
$LNG['bot_inbox_mark_read'] = 'Oznacz jako przeczytane';
$LNG['bot_msg_replied'] = 'Odpowiedź wysłana.';
$LNG['bk_menu'] = 'Kopie zapasowe';
$LNG['bk_title'] = 'Kopie zapasowe';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Lokalne kopie';
$LNG['bk_tile_last'] = 'Ostatnia kopia';
$LNG['bk_tile_next'] = 'Następna kopia';
$LNG['bk_tile_targets'] = 'Zewnętrzne cele';
$LNG['bk_off'] = 'wyłączone';
$LNG['bk_last_result'] = 'Ostatnie uruchomienie:';
$LNG['bk_error'] = 'błąd';
$LNG['bk_target_local'] = 'Lokalnie';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Harmonogram i lokalne kopie';
$LNG['bk_interval'] = 'Co ile godzin';
$LNG['bk_interval_hint'] = '0 = tylko ręcznie';
$LNG['bk_keep'] = 'Liczba lokalnych kopii';
$LNG['bk_keep_hint'] = 'liczba najnowszych kopii; starsze są usuwane';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Kopiuj tu kopie';
$LNG['bk_protocol'] = 'Protokół';
$LNG['bk_unencrypted'] = 'bez szyfrowania';
$LNG['bk_port'] = 'Port';
$LNG['bk_host'] = 'Serwer';
$LNG['bk_user'] = 'Użytkownik';
$LNG['bk_pass'] = 'Hasło';
$LNG['bk_stored'] = 'zapisane, zostaw puste, aby zachować';
$LNG['bk_path'] = 'Folder docelowy';
$LNG['bk_hostkey'] = 'Klucz hosta (MD5, opcjonalnie)';
$LNG['bk_hostkey_hint'] = 'chroni SFTP przed fałszywym serwerem';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'puste = AWS według regionu';
$LNG['bk_s3_region'] = 'Region';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Folder w buckecie';
$LNG['bk_s3_key'] = 'Klucz dostępu';
$LNG['bk_s3_secret'] = 'Tajny klucz';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'Adres URL folderu';
$LNG['bk_run_now'] = 'Utwórz kopię teraz';
$LNG['bk_files'] = 'Lokalne kopie';
$LNG['bk_none'] = 'Brak kopii zapasowych.';
$LNG['bk_col_file'] = 'Plik';
$LNG['bk_col_date'] = 'Utworzono';
$LNG['bk_col_size'] = 'Rozmiar';
$LNG['bk_download'] = 'Pobierz';
$LNG['bk_delete'] = 'Usuń';
$LNG['bk_delete_confirm'] = 'Usunąć tę kopię na zawsze?';
$LNG['bk_msg_saved'] = 'Zapisano.';
$LNG['bk_msg_done'] = 'Kopia utworzona i wysłana do wszystkich celów.';
$LNG['bk_msg_partial'] = 'Kopia utworzona, ale co najmniej jeden cel zawiódł (patrz niżej).';
$LNG['bk_msg_failed'] = 'Tworzenie kopii nieudane, sprawdź dziennik błędów.';
$LNG['bk_msg_deleted'] = 'Kopia usunięta.';
$LNG['sec_menu'] = 'Bezpieczeństwo i e-mail';
$LNG['sec_title'] = 'Bezpieczeństwo i e-mail';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'Minimalna długość hasła';
$LNG['sec_tile_twofa'] = 'Gracze z weryfikacją dwuetapową';
$LNG['sec_tile_locked'] = 'Teraz zablokowani';
$LNG['sec_tile_mail_on'] = 'Poczta włączona';
$LNG['sec_tile_mail_off'] = 'Poczta wyłączona';
$LNG['sec_rules'] = 'Hasła i logowanie';
$LNG['sec_min_len'] = 'Minimalna długość';
$LNG['sec_mixed'] = 'Wymagaj liter i cyfr';
$LNG['sec_common'] = 'Odrzucaj popularne hasła i własną nazwę';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Blokada po nieudanych próbach';
$LNG['sec_max_fail'] = 'Nieudane próby do blokady';
$LNG['sec_max_fail_hint'] = 'na konto; na IP trzy razy tyle. 0 = wył.';
$LNG['sec_lock_minutes'] = 'Czas blokady (minuty)';
$LNG['sec_twofa'] = 'Weryfikacja dwuetapowa e-mailem';
$LNG['sec_twofa_players'] = 'Gracze mogą włączyć 2FA w opcjach';
$LNG['sec_twofa_staff'] = 'Wymagana dla adminów, operatorów i moderatorów';
$LNG['sec_twofa_needs_mail'] = 'Bez poczty nie można wysłać kodu, więc drugi etap jest pomijany.';
$LNG['sec_unlock_all'] = 'Zdejmij wszystkie blokady';
$LNG['sec_mail'] = 'Skrzynka SMTP';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'Poczta włączona';
$LNG['sec_mail_use'] = 'Wysyłaj przez';
$LNG['sec_smtp_host'] = 'Serwer SMTP';
$LNG['sec_smtp_port'] = 'Port';
$LNG['sec_smtp_ssl'] = 'Szyfrowanie';
$LNG['sec_smtp_ssl_none'] = 'brak (niezalecane)';
$LNG['sec_smtp_user'] = 'Nazwa użytkownika';
$LNG['sec_smtp_pass'] = 'Hasło';
$LNG['sec_smtp_pass_set'] = 'zapisane, zostaw puste, aby zachować';
$LNG['sec_smtp_from'] = 'Adres nadawcy';
$LNG['sec_test_mail'] = 'Wyślij mi test';
$LNG['sec_msg_saved'] = 'Zapisano.';
$LNG['sec_msg_mailsaved'] = 'Skrzynka zapisana.';
$LNG['sec_msg_testok'] = 'Testowy e-mail wysłany, sprawdź skrzynkę.';
$LNG['sec_msg_testfail'] = 'Test nieudany. Sprawdź dane logowania (dziennik błędów).';
$LNG['sec_msg_unlocked'] = 'Zdjęto wszystkie blokady.';
$LNG['oauth_adm_menu'] = 'Dostawcy logowania';
$LNG['oauth_adm_title'] = 'Więcej sposobów logowania';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'niekompletne';
$LNG['oauth_adm_off'] = 'wyłączone';
$LNG['oauth_adm_active'] = 'aktywne';
$LNG['oauth_adm_enable'] = 'Logowanie przez %s';
$LNG['oauth_adm_client_id'] = 'Client ID';
$LNG['oauth_adm_secret'] = 'Client Secret';
$LNG['oauth_adm_secret_set'] = 'zapisane, zostaw puste, aby zachować';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Czat';
$LNG['chat_adm_intro'] = 'Ustawienia, filtry, most Discord, zgłoszenia i wyciszenia czatu w grze.';
$LNG['chat_adm_settings'] = 'Ustawienia';
$LNG['chat_adm_enabled'] = 'Czat włączony (gracze mogą pisać)';
$LNG['chat_adm_rooms_multi'] = 'Kanały: globalny (wszystkie wszechświaty), wszechświat, sojusz i wiadomości prywatne.';
$LNG['chat_adm_rooms_single'] = 'Kanały: wszechświat, sojusz i wiadomości prywatne. Czat globalny pojawia się od dwóch wszechświatów.';
$LNG['chat_adm_max_len'] = 'Maksymalna długość wiadomości';
$LNG['chat_adm_rate_count'] = 'Wiadomości na przedział czasu';
$LNG['chat_adm_rate_window'] = 'Przedział czasu';
$LNG['chat_adm_rate_gap'] = 'Przerwa między dwiema wiadomościami';
$LNG['chat_adm_rate_repeat'] = 'Ta sama wiadomość zablokowana przez';
$LNG['chat_adm_threads'] = 'Wątki na czacie sojuszu';
$LNG['chat_adm_swear'] = 'Wulgaryzmy';
$LNG['chat_adm_swear_hint'] = 'oddzielone przecinkami lub liniami; wykrywane są też zapisy typu 4ss albo a s s.';
$LNG['chat_adm_swear_default'] = '(lista domyślna)';
$LNG['chat_adm_whitelist'] = 'Dozwolone linki';
$LNG['chat_adm_whitelist_hint'] = 'wszystkie inne linki zmieniają się w [link usunięty].';
$LNG['chat_adm_bot_idle'] = 'Rozmowy botów po ciszy (minuty)';
$LNG['chat_adm_bot_idle_hint'] = '0 = wył. Gdy tak długo nikt nie pisze, kilka botów zaczyna rozmawiać. Przestają, gdy napisze gracz.';
$LNG['chat_adm_bot_now'] = 'Zacznij rozmowę botów';
$LNG['chat_adm_token'] = 'Token bota';
$LNG['chat_adm_ch_global'] = 'Kanał czatu globalnego';
$LNG['chat_adm_ch_uni'] = 'Kanał dla: %s';
$LNG['chat_adm_ch_admin'] = 'Kanał adminów na zgłoszenia';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ usuwa wiadomość w grze, ✅ odrzuca zgłoszenie.';
$LNG['chat_adm_sync'] = 'Synchronizuj teraz';
$LNG['chat_adm_last_sync'] = 'Ostatnia synchronizacja';
$LNG['chat_adm_reports'] = 'Otwarte zgłoszenia';
$LNG['chat_adm_reports_none'] = 'Brak otwartych zgłoszeń.';
$LNG['chat_adm_mutes'] = 'Wyciszeni';
$LNG['chat_adm_mutes_none'] = 'Nikt nie jest wyciszony.';
$LNG['chat_adm_col_time'] = 'Czas';
$LNG['chat_adm_col_room'] = 'Kanał';
$LNG['chat_adm_col_author'] = 'Autor';
$LNG['chat_adm_col_text'] = 'Wiadomość';
$LNG['chat_adm_col_reporter'] = 'Zgłosił';
$LNG['chat_adm_col_player'] = 'Gracz';
$LNG['chat_adm_col_until'] = 'Do';
$LNG['chat_adm_col_by'] = 'Przez';
$LNG['chat_adm_reason'] = 'Powód';
$LNG['chat_adm_delete'] = 'Usuń wiadomość';
$LNG['chat_adm_dismiss'] = 'Odrzuć zgłoszenie';
$LNG['chat_adm_unmute'] = 'Zdejmij wyciszenie';
$LNG['chat_adm_already_deleted'] = 'już usunięta';
$LNG['chat_adm_stat_total'] = 'Wiadomości';
$LNG['chat_adm_stat_today'] = 'Ostatnie 24 godziny';
$LNG['chat_adm_stat_discord'] = 'Z Discorda';
$LNG['chat_adm_stat_reports'] = 'Zgłoszenia';
$LNG['chat_adm_stat_mutes'] = 'Wyciszeni';
$LNG['chat_adm_msg_saved'] = 'Zapisano.';
$LNG['chat_adm_msg_deleted'] = 'Wiadomość usunięta.';
$LNG['chat_adm_msg_dismissed'] = 'Zgłoszenie odrzucone.';
$LNG['chat_adm_msg_unmuted'] = 'Wyciszenie zdjęte.';
$LNG['chat_adm_msg_bottalk'] = 'Boty zaczynają pisać.';
$LNG['chat_adm_msg_nobots'] = 'Za mało aktywnych botów na rozmowę.';
$LNG['bot_title'] = 'Boty';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Zachowanie';
$LNG['bot_active'] = 'Boty aktywne';
$LNG['bot_factor'] = 'Poziom (%)';
$LNG['bot_factor_hint'] = '100 = tak daleko jak przeciętny gracz w pobliżu';
$LNG['bot_spread'] = 'Rozrzut (± %)';
$LNG['bot_spread_hint'] = 'Jak bardzo boty mogą odbiegać od współczynnika';
$LNG['bot_range'] = 'Boty będą między %s %% a %s %% graczy wokół nich.';
$LNG['bot_radius'] = 'Sąsiedztwo (systemy)';
$LNG['bot_radius_hint'] = 'Gracze w zasięgu ± tylu systemów tej samej galaktyki to sąsiedzi';
$LNG['bot_pace'] = 'Tempo';
$LNG['bot_pace_hint'] = 'Rozbudowy na sesję online aż do osiągnięcia celu';
$LNG['bot_alliances'] = 'Boty mogą zakładać sojusze i do nich dołączać';
$LNG['bot_alliance_size'] = 'Maksymalna liczba członków sojuszu botów';
$LNG['bot_create'] = 'Utwórz boty';
$LNG['bot_count'] = 'Liczba';
$LNG['bot_galaxy'] = 'Galaktyka';
$LNG['bot_galaxy_hint'] = '0 = obok losowych graczy';
$LNG['bot_catch_up'] = 'Od razu wyrównaj je do poziomu sąsiedztwa';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Utwórz boty';
$LNG['bot_run_now'] = 'Rozegraj rundę teraz';
$LNG['bot_delete_all'] = 'Usuń wszystkie boty';
$LNG['bot_delete_confirm'] = 'Na pewno usunąć wszystkie boty tego wszechświata wraz z planetami i sojuszami?';
$LNG['bot_list'] = 'Boty w tym wszechświecie';
$LNG['bot_none'] = 'Nie ma jeszcze botów.';
$LNG['bot_col_rank'] = 'Miejsce';
$LNG['bot_col_name'] = 'Nazwa';
$LNG['bot_col_coords'] = 'Baza';
$LNG['bot_col_ally'] = 'Sojusz';
$LNG['bot_col_points'] = 'Punkty';
$LNG['bot_col_factor'] = 'Poziom';
$LNG['bot_col_persona'] = 'Styl gry';
$LNG['bot_col_ref'] = 'Porównanie';
$LNG['bot_col_online'] = 'Ostatnio online';
$LNG['bot_persona_balanced'] = 'Zrównoważony';
$LNG['bot_persona_miner'] = 'Górnik';
$LNG['bot_persona_fleeter'] = 'Flotowiec';
$LNG['bot_persona_turtle'] = 'Żółw';
$LNG['bot_persona_researcher'] = 'Badacz';
$LNG['bot_scope_near'] = 'gracze w pobliżu';
$LNG['bot_scope_galaxy'] = 'gracze w galaktyce';
$LNG['bot_scope_universe'] = 'gracze we wszechświecie';
$LNG['bot_msg_saved'] = 'Ustawienia zapisane.';
$LNG['bot_msg_ran'] = 'Boty rozegrały rundę.';
$LNG['bot_msg_deleted'] = 'Usunięto wszystkie boty.';
$LNG['bot_msg_created'] = 'Utworzone boty: %s.';
$LNG['adm_dash_status'] = 'Stan systemu';
$LNG['adm_dash_quick'] = 'Szybki dostęp';
$LNG['adm_dash_project'] = 'Projekt i wsparcie';
$LNG['adm_dash_credits'] = 'Współtwórcy';
$LNG['adm_dash_players'] = 'Gracze';
$LNG['adm_dash_online'] = 'Online';
$LNG['adm_dash_tickets'] = 'Otwarte zgłoszenia';
$LNG['adm_dash_universe'] = 'Wszechświat';
$LNG['settings_successful'] = "Ustawienia zostały pomyślnie zmienione!";
//	MISCELÁNEO - MISCELLANEOUS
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


//	INVESTIGACIONES - RESEARCHS - FORSCHUNGEN - BADANIA

//	OFICIALES - OFFICIERS - OFFIZIERE - OFICEROWIE

//	RECURSOS - RESOURCES - ROHSTOFFE - ZASOBY

//	NAVES - SHIPS - SCHIFFE - STATKI

//	DEFENSAS - DEFENSES - VERTEIDIGUNG - OBRONA

//	EDIFICIOS - BUILDINGS - GEBÄUDE - BUDYNKI
$LNG['ad_planet_id'] = 'ID Planety lub księżyca';

// DATOS PERSONALES - PERSONAL DATA - DANE OSOBOWE

//	ALIANZA - ALLIANCES - ALLIANZ - SOJUSZ
$LNG['ad_ally_change_id'] = 'Założyciel sojuszu';
$LNG['ad_ally_user_id'] = 'Podaj ID użytkownika';

//	PLANETAS Y LUNAS - PLANETS AND MOONS - PLANETEN UND MONDE - PLANETY I KSIĘŻYCE
$LNG['ad_pla_change_id'] = 'Zmień właściciela (Podaj ID użytkownika)';
$LNG['ad_pla_delete_planet'] = 'Usuń planetę';
$LNG['ad_pla_change_p'] = 'Zmiana pozycji planety';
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
$LNG['cs_resources'] = 'surowców';
$LNG['cs_users_per_block'] = 'Użytkowników na stronie (min. 10)';
$LNG['cs_time_between_updates'] = 'Przedział czasu między aktualizacją statystyk';
$LNG['cs_minutes'] = 'Minuty';
$LNG['cs_points_to_zero'] = 'Wyklucz ekipę ze statystyk';
$LNG['cs_access_lvl'] = 'Od rangi';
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
$LNG['ml_id'] = '#ID';
$LNG['ml_type'] = 'Typ wiadomości';


//###########################################################//

//---------------	MENSAJE GLOBAL - GLOBAL MESSAGE - Globale Nachrichten - Globalna wiadomość	------------------------//
$LNG['ma_all'] = 'Wszystko';
//###########################################################//

//---------------	PÁGINA DE INICIO - OVERVIEW	 - PODGLĄD------------------------//
$LNG['ow_title'] = 'ultimateXnova - Kosmiczna gra strategiczna';
$LNG['ow_donate'] = 'Dotacja';
$LNG['ow_welcome_text'] = 'Witamy w niezwykle popularnym ultimateXnova. (:';
$LNG['ow_overview'] = 'Centrum kontroli';
$LNG['ow_support'] = 'Wsparcie';
$LNG['ow_credits'] = 'Kontakt';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Zarządzanie projektem';
$LNG['ow_translator'] = 'Tłumacze';
$LNG['ow_special_thanks'] = 'Specjalne podziękowania';
$LNG['ow_file_detected'] = 'Znaleziono %s . By gra była aktywna, musisz plik usunąć lub zmienić jego nazwę';
$LNG['ow_config_file_writable'] = 'Plik config.php jest zapisywalny.';
$LNG['ow_database_errors'] = 'Wystąpił błąd!';
$LNG['ow_smtp_errors'] = 'Ustawienia wysyłania poczty! - chwilowo maile nie są wysyłane!';
$LNG['ow_dir_not_writable'] = './%s nie jest zapisywalny!';
$LNG['ow_none'] = 'Brak ostrzeżeń';
$LNG['ow_news'] = 'Nowości';
$LNG['ow_updates'] = 'Ostatnie aktualizacje';
$LNG['ow_developers'] = 'Twórcy';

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
$LNG['se_expedition_speed'] = 'Szybkość ekspedycji';
$LNG['se_energy_speed'] = 'Mnożnik energii';
$LNG['se_forum_link'] = 'Forum link';
$LNG['se_server_op_close'] = 'Czy gra jest zamknięta?';
$LNG['se_server_status_message'] = 'Powód zamknięcia';
$LNG['se_server_planet_parameters'] = 'Ustawienia planet';
$LNG['se_initial_fields'] = 'Pola planety głównej';
$LNG['se_fields'] = 'Pola';
$LNG['se_per_hour'] = 'Na godzinę';
$LNG['se_metal_production'] = 'Podstawowa produkcja metalu';
$LNG['se_crystal_production'] = 'Podstawowa produkcja kryształu';
$LNG['se_deuterium_production'] = 'Podstawowa produkcja deuterium';
$LNG['se_several_parameters'] = 'Parametry';
$LNG['se_title_admins_protection'] = 'Po aktywowaniu nie można atakować adminów.';
$LNG['se_admin_protection'] = 'Ochrona administracji';
$LNG['se_debug_mode'] = 'Tryb debugowania';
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
$LNG['se_noob_protect'] = 'Ochrona początkujących';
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
$LNG['se_trader_ships'] = 'Statki do złomowania';
$LNG['se_trader_charge'] = 'Opłata za złomowanie floty';
$LNG['se_news_head'] = 'Ustawienia news';
$LNG['se_news_active'] = 'News aktywacja';
$LNG['se_news_limit'] = 'Maksymalnie 255 znaków!';
$LNG['se_news_info'] = 'Jeśli nieaktywne, nie będą wyświetlane w podglądzie.';
$LNG['se_news'] = 'News';
$LNG['se_verfiy_mail'] = 'Walidacja adresu e-mail';
$LNG['se_verfiy_mail_info'] = 'Jeśli zaznaczone, każdy użytkownik musi potwierdzić adres e-mail, by móc grać. <br>Dlatego SMTP musi być poprawnie ustawione!';
$LNG['se_smtp'] = 'Mail-Ustawienia';
$LNG['se_smtp_info'] = 'Tutaj możesz ustawić opcje wysyłania maili.';
$LNG['se_mail_active'] = 'Wysyłanie e-maili';
$LNG['se_mail_use'] = 'Wysyłaj przez';
$LNG['se_mail_sel_0'] = 'Funkcja PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Ścieżka Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Host SMTP:';
$LNG['se_smtp_host'] = 'Host SMTP:';
$LNG['se_smtp_host_info'] = 'Wpisz tutaj adres twojego serwera SMTP.';
$LNG['se_smtp_ssl'] = 'SMTP SSL/TLS:';
$LNG['se_smtp_ssl_1'] = 'Automatyczne';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Tutaj możesz ustawić bezpieczne połączenie do serwera poczty';
$LNG['se_smtp_port'] = 'Port SMTP:';
$LNG['se_smtp_port_info'] = 'Wpisz tutaj port do połączenia z serwerem.<br>Standardowo: 25';
$LNG['se_smtp_user'] = 'Użytkownik SMTP:';
$LNG['se_smtp_pass'] = 'Hasło SMTP';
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
$LNG['se_max_galaxy'] = 'Galaktyki';
$LNG['se_max_galaxy_info'] = 'Maksymalna liczba galaktyk w universum';
$LNG['se_max_system'] = 'Systemy w galaktyce';
$LNG['se_max_system_info'] = 'Maksymalna ilość systemów w 1 galaktyce';
$LNG['se_max_planets'] = 'Planety w systemie';
$LNG['se_max_planets_info'] = 'Maksymalna ilość planet w 1 systemie';
$LNG['se_min_player_planets'] = 'Min. Planet / Gracza';
$LNG['se_max_player_planets_info'] = 'Liczba koloni bez badań';
$LNG['se_max_player_planets'] = 'Max. Planet / Gracz';
$LNG['se_min_player_planets_info'] = 'Maksymalna liczba planet z badaniami';
$LNG['se_planet_factor'] = 'Rozmiar kolonii';
$LNG['se_planet_factor_info'] = 'Wielkość Planet mnożnik';
$LNG['se_max_elements_build'] = 'Zadania w kolejce budowy';
$LNG['se_max_elements_build_info'] = 'Liczba budynków w kolejce do budowy';
$LNG['se_max_elements_tech'] = 'Zadania w badaniach';
$LNG['se_max_elements_tech_info'] = 'Liczba badań w kolejce';
$LNG['se_max_elements_ships'] = 'Zadania w stoczni';
$LNG['se_max_elements_ships_info'] = 'Liczba jednostek w kolejce do budowy';
$LNG['se_max_fleet_per_build'] = 'Jednostki na zadanie';
$LNG['se_max_fleet_per_build_info'] = 'Max jednostek w kolejce do budowy';
$LNG['se_max_overflow'] = 'Przepełnienie magazynów';
$LNG['se_max_overflow_info'] = 'Określa ile jednostek możesz wydobyć, gdy masz pełne magazyny!';
$LNG['se_moon_factor'] = 'Mnożnik na szansę na księżyc';
$LNG['se_moon_factor_info'] = 'Określa szansę na powstanie księżyca';
$LNG['se_moon_chance'] = 'Max. szansa na księżyc';
$LNG['se_moon_chance_info'] = 'Max szansa podczas jednej próby';
$LNG['se_darkmatter_cost_trader'] = 'Koszty Handlarza';
$LNG['se_darkmatter_cost_trader_info'] = 'Podatek dla Handlarza w ciemnej materii za wymianę zasobów';
$LNG['se_simulator_cost'] = 'Symulacja walki';
$LNG['se_simulator_cost_info'] = 'Ciemna materia za każdą symulację. 0 = za darmo.';
$LNG['se_factor_university'] = 'Uniwersytet: oszczędność czasu na poziom';
$LNG['se_factor_university_info'] = 'Określasz o ile zostaną skrócone badania na każdy poziom';
$LNG['se_max_fleets_per_acs'] = 'Floty na atak łączony';
$LNG['se_max_fleets_per_acs_info'] = 'Największa liczba flot w jednym ataku łączonym.';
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
$LNG['se_darkmatter_start'] = 'Dla nowych graczy';
$LNG['se_darkmatter_start_info'] = 'Określ ilość Ciemnej materii, z którą zaczyna nowa planeta.';
$LNG['se_debris_moon'] = 'Usuń pole zniszczań po powstaniu księżyca';
$LNG['se_debris_moon_info'] = 'Ustaw, czy po powstaniu księżyca pole zniszczeń ma zostać usunięte.';
$LNG['se_deuterium_cost_galaxy'] = 'Deuterium za kliknięcie w galaktyce';
$LNG['se_deuterium_cost_galaxy_info'] = 'Koszt deuterium za przeglądanie galaktyki';
$LNG['se_buildlist'] = 'Kolejka budowy';
$LNG['se_player_settings'] = 'Konfiguracja Gracza';
$LNG['se_days'] = 'Dni';
$LNG['se_del_oldstuff'] = 'Usuń wiadomości po ';
$LNG['se_del_oldstuff_info'] = 'Usuń wiadomości / raporty walk po x dniach.';
$LNG['se_del_user_manually'] = 'Usuń zgłoszone konta po';
$LNG['se_del_user_manually_info'] = 'Liczba dni od ostatniej wizyty do usunięcia nazwy, wiadomości i danych logowania. Planety pozostają w grze bez nazwy.';
$LNG['se_del_user_automatic'] = 'Nie aktywnych usuń po';
$LNG['se_del_user_automatic_info'] = 'Automatycznie usuwa nie aktywnych użytkowników po określonym czasie (0 = nieaktywne)';
$LNG['se_del_user_sendmail'] = 'Wyślij przypomnienie po';
$LNG['se_del_user_sendmail_info'] = 'Wysyła przypomnienie na e-maila po x dniach nielogowania się użytkownika';
$LNG['se_sendmail_inactive'] = 'Aktywuj przypomnienia';
$LNG['se_ref'] = 'Link polecający';
$LNG['se_ref_active'] = 'Aktywuj linki polecające';
$LNG['se_ref_active_info'] = 'Linki polecające, dają graczom możliwość zapraszania innych graczy w zamian za jakiś bonus lub bez.';
$LNG['se_ref_bonus'] = 'Bonus za znajomego';
$LNG['se_ref_bonus_info'] = 'Ilość Ciemnej materii, jaką otrzyma gracz po zaproszeniu nowego aktywnego gracza.';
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
$LNG['se_max_dm_missions'] = 'Jednoczesne poszukiwania ciemnej materii';
$LNG['se_alliance_create_min_points'] = 'Ilość punktów potrzebna do założenia sojuszu';
$LNG['se_disclaimerAddress'] = 'Adres';
$LNG['se_disclaimerPhone'] = 'Telefon';
$LNG['se_disclaimerMail'] = 'Adres e-mail';
$LNG['se_disclaimerNotice'] = 'Więcej informacji';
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
$LNG['ad_authlevel_insert_id'] = 'Podaj ID (Opcjonalnie):';
//###########################################################//

//---------------	FLOTAS EN VUELO - FLYING FLEETS	 - AKTYWNE FLOTY------------------------//



//###########################################################//

//---------------	ACTUALIZACIÓN DE ESTADISTICAS - UPDATE STATS - AKTUALIZACJA STATYSTYK	------------------------//
$LNG['sb_top_memory'] = 'Zużyto pamięci: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Użycie pamięci na końcu: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Użycie pamięci na początku: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'Czas w sekundach: %s';
$LNG['sb_stats_updated'] = 'Punkty przeliczone.';
$LNG['sb_sql_counts'] = 'Zapytań sql: %d';
//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	- LISTA UŻYTKOWNIKÓW------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Jesteś pewien że chcesz usunąć ?';
//###########################################################//

//---------------	MENU	------------------------//
$LNG['mu_chat'] = 'Konfiguracja czatu';
$LNG['mu_flying_fleets'] = 'Aktywne floty';
$LNG['mu_user_list'] = 'Lista graczy';
$LNG['mu_planet_list'] = 'Lista planet';
$LNG['mu_manual_points_update'] = 'Ręczna aktualizacja statystyk';
$LNG['mu_module'] = 'Moduły';
$LNG['mu_mod_update'] = 'Wersja kontrolna';
$LNG['mu_game_info'] = 'Informacje';
$LNG['mu_news'] = 'Aktualności';
$LNG['mu_cronjob'] = 'Cronjobs';
$LNG['mu_logs'] = 'Admin-Log';
$LNG['mu_bots'] = "Boty";
$LNG['mu_create_universe'] = "Utwórz Nowy Wszechświat";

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

$LNG['cc_cache_clear'] = 'Pamięć podręczna wyczyszczona. Wszyscy gracze pobiorą pliki od nowa.';

//---------------	REINICIO DE UNIVERSO - RESET UNIVERSE - RESET UNIVERSUM	------------------------//
$LNG['re_reset_universe'] = 'Reset Universum';
$LNG['re_reset_universe_confirmation'] = 'UWAGA : Ta operacja nie będzie mogła zostać cofnięta. Zrób kopię bazy danych nim klikniesz OK!.';
$LNG['re_player_and_planets'] = 'Gracze i planety';
$LNG['re_reset_player'] = 'Reset Graczy (Usuń wszystkich)';
$LNG['re_reset_planets'] = 'Usuń kolonie';
$LNG['re_reset_moons'] = 'Usuń księżyce';
$LNG['re_defenses_and_ships'] = 'Statki i Obrona';
$LNG['re_defenses'] = 'Reset obrony';
$LNG['re_ships'] = 'Reset Statków';
$LNG['re_reset_hangar'] = 'Reset kolejki statków i obrony';
$LNG['re_buldings'] = 'Budynki';
$LNG['re_buildings_pl'] = 'Reset budynków';
$LNG['re_buildings_lu'] = 'Reset budynków na księżycu';
$LNG['re_reset_buldings'] = 'Reset kolejki budowy';
$LNG['re_inve_ofis'] = 'Badania i oficerowie';
$LNG['re_ofici'] = 'Reset Oficerów';
$LNG['re_investigations'] = 'Reset Badań';
$LNG['re_reset_invest'] = 'Reset kolejki badań';
$LNG['re_resources'] = 'Zasoby';
$LNG['re_resources_dark'] = 'Reset ciemnej materii';
$LNG['re_resources_met_cry'] = 'Reset zasobów';
$LNG['re_general'] = 'Ogólne';
$LNG['re_reset_notes'] = 'Reset Notatek';
$LNG['re_reset_rw'] = 'Reset raportów wojennych';
$LNG['re_reset_buddies'] = 'Reset List znajomych';
$LNG['re_reset_allys'] = 'Usuń sojusze';
$LNG['re_reset_fleets'] = 'Usuń floty w locie';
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
$LNG['po_add_moon'] = 'Dodaj księżyc';
//###########################################################//

// Support

$LNG['sp_admin_answer'] = '%s (Admin) odpowiedział o %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Odpowiedź na zgłoszenie #%d';
$LNG['sp_answer_message'] = 'Na twoją wiadomość #%d jest odpowiedź!';
$LNG['sp_admin_closed'] = '%s (Admin) wiadomość o %s zamknął!';
$LNG['sp_admin_open'] = '%s (Admin) wiadomość o %s otworzył!';

// QuickEditor

$LNG['qe_id'] = 'ID';
$LNG['qe_input'] = 'Dodaj';
$LNG['qe_info'] = 'Informacje';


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
$LNG['modul_7'] = 'Czat';
$LNG['modul_8'] = 'Bank ciemnej materii';
$LNG['modul_9'] = 'Flota';
$LNG['modul_10'] = 'Flota - zdarzenia';
$LNG['modul_41'] = 'Skróty floty';
$LNG['modul_11'] = 'Galaktyka';
$LNG['modul_12'] = 'Hala Sław';
$LNG['modul_13'] = 'Handlarz';
$LNG['modul_14'] = 'Informacje';
$LNG['modul_15'] = 'Imperium';
$LNG['modul_32'] = 'Misja - Recykling';
$LNG['modul_42'] = 'Misja - Atak łączony';
$LNG['modul_1'] = 'Misja - Atakuj';
$LNG['modul_31'] = 'Misja - Poszukiwanie ciemnej materii';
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
$LNG['modul_27'] = 'Zgłoszenia do pomocy technicznej';
$LNG['modul_28'] = 'Technologia';
$LNG['modul_45'] = "Forum";
$LNG['mod_module'] = 'Moduły';
$LNG['mod_info'] = 'Moduły w grze <br><font color="red">Admini mogą dalej używać nie aktywne opcje!</font>';
$LNG['mod_active'] = 'AKTYWNY';
$LNG['mod_deactive'] = 'NIE AKTYWNY';
$LNG['mod_change_active'] = 'Aktywuj';
$LNG['mod_change_deactive'] = 'Deaktywuj';

//News

$LNG['nws_news'] = 'Aktualności';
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
$LNG['log_usettings'] = 'Ustawienia wszechświata';
$LNG['log_statsettings'] = 'Ustawienia statystyk';
$LNG['log_chatsettings'] = 'Ustawienia czatu';
$LNG['log_disclamersettings'] = 'Nota prawna';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Wszechświat';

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
$LNG['cronjob_min'] = 'Minuta';
$LNG['cronjob_hours'] = 'Godzina';
$LNG['cronjob_dom'] = 'Dzień';
$LNG['cronjob_month'] = 'Miesiąc';
$LNG['cronjob_dow'] = 'Dzień tygodnia';
$LNG['cronjob_class'] = 'Zadanie';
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
$LNG['ga_selectplanettype'] = 'Wybierz co najmniej jeden typ planety!';
$LNG['ga_definetarget'] = 'Różna cele';
$LNG['ga_planettypes'] = 'Typ planety';
$LNG['ga_homecoordinates'] = 'Tylko koordynaty planety domowej';
$LNG['ga_no_inactives'] = 'Wyklucz nie aktywnych';

// Old SupportTicket Keys
$LNG['supp_header'] = 'Pomoc techniczna';
$LNG['supp_header_g'] = 'Zamknięte wiadomości';

$LNG['ticket_id'] = 'ID zgłoszenia';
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

$LNG['theme_orange'] = 'Pomarańczowy';
$LNG['theme_amber'] = 'Bursztynowy';
$LNG['theme_red'] = 'Czerwony';
$LNG['theme_pink'] = 'Różowy';
$LNG['theme_violet'] = 'Fioletowy';
$LNG['theme_blue'] = 'Niebieski';
$LNG['theme_cyan'] = 'Cyjan';
$LNG['theme_teal'] = 'Morski';
$LNG['theme_green'] = 'Zielony';
$LNG['theme_lime'] = 'Limonkowy';
$LNG['theme_adm_menu'] = 'Wygląd i kolory';
$LNG['theme_adm_title'] = 'Wygląd i kolory';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Kolor główny';
$LNG['theme_adm_custom'] = 'Własny kolor (próbnik)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Gracze';
$LNG['theme_adm_user_choice'] = 'Gracze mogą wybrać własny kolor w opcjach';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Zresetuj kolory wszystkich graczy';
$LNG['bot_lang_title'] = 'Języki botów';
$LNG['bot_lang_intro'] = 'Ile botów pisze w danym języku. Wartości to wagi (nie muszą sumować się do 100). Każdy bot zachowuje swój język, nowe są rozdzielane według tych udziałów. Więcej języków: dodaj folder includes/data/bots/<language> z własnymi tekstami.';
$LNG['bot_lang_now'] = 'Boty: %d';
$LNG['bot_lang_redistribute'] = 'Rozdziel języki wszystkim botom od nowa według tych udziałów';
$LNG['bot_voice_intro'] = 'Każdy bot ma też stały styl pisania (charakter): luźny, z emoji, poprawny, zwięzły, głośny, z literówkami lub mieszający niemiecki z angielskim. Dotyczy czatu, wiadomości prywatnych i odpowiedzi na podania.';
$LNG['bot_col_voice'] = 'Styl pisania';
$LNG['bot_lang_de'] = 'Niemiecki';
$LNG['bot_lang_en'] = 'Angielski';
$LNG['bot_lang_es'] = 'Hiszpański';
$LNG['bot_voice_casual'] = 'luźny';
$LNG['bot_voice_emoji'] = 'emoji';
$LNG['bot_voice_proper'] = 'poprawny';
$LNG['bot_voice_terse'] = 'zwięzły';
$LNG['bot_voice_loud'] = 'głośny';
$LNG['bot_voice_typos'] = 'literówki';
$LNG['bot_voice_denglish'] = 'Denglisch';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menu and the game; admins can still open them.';
$LNG['mod_search'] = 'Szukaj modułów …';
$LNG['mod_only_off'] = 'tylko wyłączone';
$LNG['mod_group_economy'] = 'Gospodarka i budowa';
$LNG['mod_group_military'] = 'Flota i wojsko';
$LNG['mod_group_community'] = 'Społeczność i komunikacja';
$LNG['mod_group_bots'] = 'Boty';
$LNG['mod_group_login'] = 'Strona startowa i logowanie';
$LNG['mod_group_system'] = 'Serwer';
$LNG['mod_group_premium'] = 'Rozszerzenia premium';
$LNG['mod_premium_hint'] = 'Dostarczane jako pakiet premium w folderze premium/';
$LNG['mod_not_installed'] = 'pakiet premium niezainstalowany';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Boty';
$LNG['modul_66'] = 'Rozmowy botów na czacie';
$LNG['modul_67'] = 'Most Discord';
$LNG['modul_68'] = 'Automatyczne kopie';
$LNG['modul_69'] = 'Logowanie przez GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Logowanie dwuetapowe';
$LNG['modul_71'] = 'Własny kolor graczy';
$LNG['modul_72'] = 'Wiadomości od botów (walki, podania)';
$LNG['theme_adm_bg'] = 'Obraz tła';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'Pasujący do koloru';
$LNG['theme_adm_bg_custom'] = 'Własny obraz';
$LNG['theme_adm_bg_upload'] = 'Prześlij własny obraz';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG lub WebP, co najmniej 640×360, maks. %d MB. Najlepiej 1920×1080 lub więcej.';
$LNG['theme_adm_upload_failed'] = 'Nie można użyć obrazu: tylko JPG, PNG lub WebP, co najmniej 640×360 pikseli i maks. %d MB.';
$LNG['theme_bg_mars'] = 'Mars';
$LNG['theme_bg_light_green'] = 'Zielony kanion';
$LNG['theme_bg_intense_blue'] = 'Błękitna noc';
$LNG['theme_bg_dark_blue'] = 'Mgławica';
$LNG['theme_bg_mountains'] = 'Góry';
$LNG['theme_bg_orbit'] = 'Orbita';
$LNG['theme_bg_supernova'] = 'Supernowa';
$LNG['theme_bg_spaceport'] = 'Port kosmiczny';
$LNG['adm_zone_uni'] = 'Wszechświat';
$LNG['adm_zone_global'] = 'Serwer · wszystkie wszechświaty';
$LNG['adm_scope_uni'] = 'Dotyczy: %s';
$LNG['adm_scope_global'] = 'Dotyczy: wszystkich wszechświatów';
$LNG['adm_tag_global'] = 'dotyczy wszystkich wszechświatów';
$LNG['modul_73'] = 'Multiwersum (jedno konto, wiele wszechświatów)';
$LNG['mod_core'] = 'Standard';
$LNG['mod_core_hint'] = 'Moduł standardowy: część gry, zawsze włączony';
$LNG['mod_all_unis'] = 'zastosuj we wszystkich wszechświatach';
$LNG['bot_talk'] = 'Gadatliwość na czacie';
$LNG['bot_talk_levels'] = 'Cisza|Rzadko|Czasami|Normalnie|Rozmowni|Gaduły';
$LNG['mod_bundle_build'] = 'Budowa';
$LNG['mod_bundle_trade'] = 'Handel i oficerowie';
$LNG['mod_bundle_missions'] = 'Misje';
$LNG['mod_bundle_fleetview'] = 'Przegląd flot i alarm';
$LNG['mod_bundle_sims'] = 'Symulatory';
$LNG['mod_bundle_rankings'] = 'Rankingi';
$LNG['mod_bundle_help'] = 'Pomoc i informacje';
$LNG['mod_bundle_bots'] = 'Boty';
$LNG['mod_bundle_loginpages'] = 'Strony logowania';
$LNG['mod_bundle_signin'] = 'Logowanie i bezpieczeństwo';

// ---- translations added 2026-12 ----
$LNG['es_factors'] = 'Współczynniki';
$LNG['es_factor_resources'] = 'Współczynnik ilości surowców, które otrzymuje gracz (1 = standard, 2 = podwójnie, 0.5 = połowa)';
$LNG['es_factor_ships'] = 'Współczynnik ilości statków, które otrzymuje gracz (1 = standard, 2 = podwójnie, 0.5 = połowa)';
$LNG['es_probabilities'] = 'Prawdopodobieństwa';
$LNG['es_chances_percent_resources'] = 'Surowce';
$LNG['es_chances_percent_darkmatter'] = 'Ciemna materia';
$LNG['es_chances_percent_ships'] = 'Statki';
$LNG['es_chances_percent_pirates'] = 'Piraci';
$LNG['es_darkmatter_yield'] = 'Ilość znalezionej Ciemnej Materii';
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
$LNG['se_message_delete_days'] = 'Usuń skasowane wiadomości po';
$LNG['se_daily_bonus_dm'] = 'Bonus za logowanie: Ciemna Materia dziennie (0 = wył.)';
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
$LNG['adm_unis_state'] = 'Stan';
$LNG['adm_unis_open'] = 'Otwarty';
$LNG['adm_unis_closed'] = 'Zamknięty';
$LNG['adm_unis_main'] = 'Główny wszechświat';
$LNG['adm_unis_settings'] = 'Ustawienia';
$LNG['adm_unis_save'] = 'Zapisz nazwy';
$LNG['adm_unis_create_q'] = 'Na pewno utworzyć nowy wszechświat?';
$LNG['se_search_all'] = 'Wszystkie pola';
$LNG['se_search_placeholder'] = 'Nazwa, e-mail, ID lub IP …';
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

$LNG['pa_password'] = 'Hasło';
$LNG['pa_log_password'] = 'Hasło';
$LNG['pa_delete'] = 'Usuń';
$LNG['pa_saved'] = 'Zapisano.';
$LNG['pa_twofa'] = 'Weryfikacja dwuetapowa e-mailem';
$LNG['pa_l_settings'] = 'Ustawienia';
$LNG['pa_message'] = 'Wiadomość';
$LNG['pa_player'] = 'Gracz';
$LNG['pa_reason'] = 'Powód';
$LNG['pa_log_reason'] = 'Powód';
$LNG['pa_f_bots'] = 'Boty';
$LNG['pa_s_galaxy'] = 'Galaktyka';
$LNG['pa_name'] = 'Nazwa';
$LNG['pa_log_username'] = 'Nazwa';
$LNG['pa_log_name'] = 'Nazwa';
$LNG['pa_log_ally_name'] = 'Nazwa';
$LNG['pa_alliance'] = 'Sojusz';
$LNG['pa_points'] = 'Punkty';
$LNG['pa_f_online'] = 'Online';
$LNG['pa_t_general'] = 'Ogólne';
$LNG['adm_grp_uni'] = 'Wszechświat';
$LNG['pa_state'] = 'Status';
$LNG['pa_f_players'] = 'Gracze';
$LNG['pa_l_player'] = 'Gracze';
$LNG['pa_no_right'] = 'Nie masz do tego uprawnień.';
$LNG['pa_expired'] = 'Formularz wygasł. Odśwież stronę.';
$LNG['pa_sent'] = 'Wiadomość wysłana.';
$LNG['pa_created'] = 'Utworzono.';
$LNG['pa_deleted'] = 'Usunięto: %s.';
$LNG['pa_signed_out'] = 'Wylogowano wszędzie.';
$LNG['pa_sure'] = 'Na pewno usunąć?';
$LNG['pa_ago_now'] = 'przed chwilą';
$LNG['pa_ago_min'] = 'Minut: %d';
$LNG['pa_ago_hour'] = 'Godzin: %d';
$LNG['pa_ago_day'] = 'Dni: %d';
$LNG['pa_sender'] = 'Nadawca';
$LNG['pa_recipient'] = 'Odbiorca';
$LNG['pa_ago_min1'] = '1 minuta';
$LNG['pa_ago_hour1'] = '1 godzina';
$LNG['pa_ago_day1'] = '1 dzień';
$LNG['pa_forever'] = 'Na stałe';
$LNG['pa_nav_everywhere'] = 'Wszystkie wszechświaty';
$LNG['pa_f_several'] = 'W kilku wszechświatach';
$LNG['pa_nav_multi'] = 'To samo IP';
$LNG['pa_same_ip'] = 'To samo IP';
$LNG['pa_nav_pending'] = 'Oczekujące rejestracje';
$LNG['pa_nav_create'] = 'Utwórz';
$LNG['pa_create'] = 'Utwórz';
$LNG['pa_nav_alliances'] = 'Sojusze';
$LNG['pa_l_alliance'] = 'Sojusze';
$LNG['pa_search'] = 'Nazwa, e-mail, IP, ID lub współrzędne';
$LNG['pa_total'] = 'Wyniki: %s';
$LNG['pa_nobody'] = 'Nie znaleziono graczy.';
$LNG['pa_none'] = 'Brak wpisów.';
$LNG['pa_f_inactive'] = 'Nieaktywni';
$LNG['pa_f_banned'] = 'Zbanowani';
$LNG['pa_banned'] = 'Zbanowany';
$LNG['pa_f_vacation'] = 'Urlop';
$LNG['pa_f_leaving'] = 'W trakcie usuwania';
$LNG['pa_f_unverified'] = 'Niepotwierdzeni';
$LNG['pa_f_staff'] = 'Ekipa';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_planets'] = 'Planety';
$LNG['pa_l_planet'] = 'Planety';
$LNG['pa_t_planets'] = 'Planety';
$LNG['pa_seen'] = 'Ostatnia aktywność';
$LNG['pa_joined'] = 'Rejestracja';
$LNG['pa_vacation'] = 'Tryb urlopowy';
$LNG['pa_log_vacation_mode'] = 'Tryb urlopowy';
$LNG['pa_leaving'] = 'Żądanie usunięcia';
$LNG['pa_log_delete_mode'] = 'Żądanie usunięcia';
$LNG['pa_unverified'] = 'E-mail niepotwierdzony';
$LNG['pa_multi_known'] = 'Znane multikonto';
$LNG['pa_mail_ok'] = 'E-mail potwierdzony';
$LNG['pa_log_email_verified'] = 'E-mail potwierdzony';
$LNG['pa_protect'] = 'Ochrona przed atakami';
$LNG['pa_log_authattack'] = 'Ochrona przed atakami';
$LNG['pa_until'] = 'do';
$LNG['pa_account'] = 'Konto';
$LNG['pa_mail'] = 'E-mail';
$LNG['pa_log_email'] = 'E-mail';
$LNG['pa_t_mail'] = 'E-mail';
$LNG['pa_mail_2'] = 'Stały e-mail';
$LNG['pa_log_email_2'] = 'Stały e-mail';
$LNG['pa_lang'] = 'Język';
$LNG['pa_log_lang'] = 'Język';
$LNG['pa_save'] = 'Zapisz';
$LNG['pa_signin'] = 'Logowanie';
$LNG['pa_ip_last'] = 'Ostatnie IP';
$LNG['pa_ip_reg'] = 'IP przy rejestracji';
$LNG['pa_wins'] = 'Zwycięstwa';
$LNG['pa_losses'] = 'Porażki';
$LNG['pa_draws'] = 'Remisy';
$LNG['pa_related'] = 'Powiązani gracze';
$LNG['pa_same_account'] = 'To samo konto';
$LNG['pa_p_build'] = 'Budynki';
$LNG['pa_p_tech'] = 'Badania';
$LNG['pa_research'] = 'Badania';
$LNG['pa_p_fleet'] = 'Flota';
$LNG['pa_p_defs'] = 'Obrona';
$LNG['pa_levels'] = 'Badania i oficerowie';
$LNG['pa_officers'] = 'Oficerowie';
$LNG['pa_fleets'] = 'Floty';
$LNG['pa_no_fleets'] = 'Brak flot w locie.';
$LNG['pa_history'] = 'Zmiany';
$LNG['pa_changes'] = 'Zmiany';
$LNG['pa_actions'] = 'Akcje';
$LNG['pa_mission'] = 'Misja';
$LNG['pa_from'] = 'Z';
$LNG['pa_to'] = 'Do';
$LNG['pa_ships'] = 'Statki';
$LNG['pa_arrival'] = 'Przybycie';
$LNG['pa_ban'] = 'Zbanuj';
$LNG['pa_unban'] = 'Zdejmij bana';
$LNG['ipb_nav'] = 'Blokady IP';
$LNG['ipb_add'] = 'Zablokuj adres IP';
$LNG['ipb_address'] = 'Adres IP';
$LNG['ipb_player'] = 'Zbanuj gracza';
$LNG['ipb_err_address'] = 'To nie jest prawidłowy adres IP.';
$LNG['ipb_err_wide'] = 'Ten zakres jest za duży. Limit to /16, a dla długich adresów /32.';
$LNG['ipb_err_self'] = 'To jest twój własny adres.';
$LNG['pa_log_ip_ban'] = 'Blokada IP';
$LNG['pa_duration'] = 'Czas trwania';
$LNG['pa_ban_vacation'] = 'Włącz tryb urlopowy';
$LNG['pa_subject'] = 'Temat';
$LNG['pa_text'] = 'Treść';
$LNG['pa_send'] = 'Wyślij';
$LNG['pa_amount'] = 'Ilość';
$LNG['pa_give'] = 'Dodaj';
$LNG['pa_take'] = 'Odejmij';
$LNG['pa_password_new'] = 'Nowe hasło';
$LNG['pa_signout'] = 'Wyloguj wszędzie';
$LNG['pa_delete_confirm'] = 'Wpisz „%s”, aby usunąć';
$LNG['pa_coords'] = 'Współrzędne';
$LNG['pa_log_coords'] = 'Współrzędne';
$LNG['pa_auto'] = 'Automatycznie';
$LNG['pa_rank'] = 'Ranga';
$LNG['pa_log_authlevel'] = 'Ranga';
$LNG['pa_log_rank'] = 'Ranga';
$LNG['pa_planet'] = 'Planeta';
$LNG['pa_log_planet'] = 'Planeta';
$LNG['pa_moon'] = 'Księżyc';
$LNG['pa_owner'] = 'Właściciel';
$LNG['pa_name_or_id'] = 'Nazwa lub ID';
$LNG['pa_fields'] = 'Pola';
$LNG['pa_log_field_max'] = 'Pola';
$LNG['pa_diameter'] = 'Średnica';
$LNG['pa_log_diameter'] = 'Średnica';
$LNG['pa_err_name'] = 'Nazwa jest nieprawidłowa.';
$LNG['pa_err_name_taken'] = 'Ta nazwa jest już zajęta.';
$LNG['pa_err_mail'] = 'Adres e-mail jest nieprawidłowy.';
$LNG['pa_err_mail_taken'] = 'Ten adres e-mail jest już używany.';
$LNG['pa_err_player'] = 'Nie znaleziono gracza.';
$LNG['pa_err_planet'] = 'Nie znaleziono planety.';
$LNG['pa_err_moon'] = 'Jest tam już księżyc.';
$LNG['pa_err_position'] = 'Te współrzędne nie istnieją.';
$LNG['pa_err_position_taken'] = 'Ta pozycja jest zajęta.';
$LNG['pa_err_time'] = 'Czas trwania jest nieprawidłowy.';
$LNG['pa_err_amount'] = 'Podaj ilość.';
$LNG['pa_err_text'] = 'Wpisz tekst.';
$LNG['pa_err_action'] = 'Nieznana akcja.';
$LNG['pa_err_root'] = 'Główny administrator jest chroniony.';
$LNG['pa_err_confirm'] = 'Nazwa się nie zgadza.';
$LNG['pa_err_fleets'] = 'Do lub z tej planety wciąż lecą floty.';
$LNG['pa_err_home'] = 'Planety głównej nie można usunąć.';
$LNG['pa_log_banaday'] = 'Ban do';
$LNG['pa_log_darkmatter'] = 'Ciemna materia';
$LNG['pa_s_login_bonus'] = 'Ciemna materia';
$LNG['pa_log_twofa_mail'] = 'Weryfikacja dwuetapowa';
$LNG['pa_log_multi'] = 'Multikonto';
$LNG['pa_log_metal'] = 'Metal';
$LNG['pa_log_crystal'] = 'Kryształ';
$LNG['pa_log_deuterium'] = 'Deuterium';
$LNG['pa_log_debris_metal'] = 'Szczątki: metal';
$LNG['pa_log_debris_crystal'] = 'Szczątki: kryształ';
$LNG['pa_log_queue_building'] = 'Kolejka budowy';
$LNG['pa_log_queue_shipyard'] = 'Kolejka stoczni';
$LNG['pa_log_owner'] = 'Przywódca';
$LNG['pa_log_member'] = 'Członek';
$LNG['pa_resources'] = 'Zasoby';
$LNG['pa_search_planet'] = 'Nazwa, właściciel, ID lub współrzędne';
$LNG['pa_search_alliance'] = 'Nazwa, tag lub przywódca';
$LNG['pa_moons'] = 'Księżyce';
$LNG['pa_add_moon'] = 'Stwórz księżyc';
$LNG['pa_home'] = 'Planeta główna';
$LNG['pa_temp'] = 'Temperatura';
$LNG['pa_debris'] = 'Pole zniszczeń';
$LNG['pa_fields_max'] = 'Pola bez rozbudowy';
$LNG['pa_empty_queue'] = 'Wyczyść kolejkę';
$LNG['pa_sure_queue'] = 'Wyczyścić kolejkę? Zasoby nie zostaną zwrócone.';
$LNG['pa_move'] = 'Przenieś';
$LNG['pa_members'] = 'Członkowie';
$LNG['pa_founded'] = 'Założony';
$LNG['pa_no_leader'] = 'Bez przywódcy';
$LNG['pa_tag'] = 'Tag';
$LNG['pa_log_ally_tag'] = 'Tag';
$LNG['pa_web'] = 'Strona WWW';
$LNG['pa_log_ally_web'] = 'Strona WWW';
$LNG['pa_about'] = 'Opis';
$LNG['pa_log_ally_description'] = 'Opis';
$LNG['pa_internal'] = 'Tekst wewnętrzny';
$LNG['pa_log_ally_text'] = 'Tekst wewnętrzny';
$LNG['pa_request'] = 'Wzór podania';
$LNG['pa_log_ally_request'] = 'Wzór podania';
$LNG['pa_closed'] = 'Podania zamknięte';
$LNG['pa_log_ally_request_notallow'] = 'Podania zamknięte';
$LNG['pa_kick'] = 'Usuń';
$LNG['pa_sure_kick'] = 'Usunąć tego członka?';
$LNG['pa_add'] = 'Dodaj';
$LNG['pa_err_alliance'] = 'Nie znaleziono sojuszu.';
$LNG['pa_err_has_alliance'] = 'Gracz jest już w sojuszu.';
$LNG['pa_fl_out'] = 'Lot do celu';
$LNG['pa_fl_back'] = 'Powrót';
$LNG['pa_fl_hold'] = 'Stacjonuje';
$LNG['pa_fl_broken'] = 'Brak zdarzenia';
$LNG['pa_search_fleet'] = 'Gracz, planeta, współrzędne lub #ID';
$LNG['pa_all'] = 'Wszystkie';
$LNG['pa_way'] = 'Trasa';
$LNG['pa_locked'] = 'Wstrzymana';
$LNG['pa_lock'] = 'Wstrzymaj';
$LNG['pa_unlock'] = 'Puść dalej';
$LNG['pa_err_fleet'] = 'Nie znaleziono floty.';
$LNG['pa_log_fleet_lock'] = 'Flota wstrzymana';
$LNG['pa_nav_staff'] = 'Ekipa i uprawnienia';
$LNG['pa_staff_add'] = 'Dodaj do ekipy';
$LNG['pa_staff_remove'] = 'Usuń z ekipy';
$LNG['pa_sure_staff'] = 'Usunąć tę osobę z ekipy?';
$LNG['pa_staff_member'] = 'Przez';
$LNG['pa_rights'] = 'Uprawnienia';
$LNG['pa_log_rights'] = 'Uprawnienia';
$LNG['pa_all_rights'] = 'Wszystkie uprawnienia';
$LNG['pa_err_fixed'] = 'Ranga tego konta jest chroniona.';
$LNG['pa_open_player'] = 'Kartoteka gracza';
$LNG['pa_r_players'] = 'Podgląd graczy';
$LNG['pa_r_players_edit'] = 'Edycja graczy';
$LNG['pa_r_players_ban'] = 'Banowanie graczy';
$LNG['pa_r_players_create'] = 'Tworzenie graczy, planet i księżyców';
$LNG['pa_r_players_delete'] = 'Usuwanie graczy';
$LNG['pa_r_planets_edit'] = 'Edycja planet';
$LNG['pa_r_alliances_edit'] = 'Edycja sojuszy';
$LNG['pa_l_giveaway'] = 'Prezenty';
$LNG['pa_nav_gifts'] = 'Prezenty';
$LNG['pa_l_transport'] = 'Transporty';
$LNG['pa_search_log'] = 'Ekipa, gracz, planeta lub pole';
$LNG['pa_target'] = 'Cel';
$LNG['pa_nav_support'] = 'Pomoc techniczna';
$LNG['pa_nav_reset'] = 'Reset';
$LNG['pa_nav_rules'] = 'Zasady gry';
$LNG['pa_nav_system'] = 'System';
$LNG['pa_err_values'] = 'Sprawdź:';
$LNG['pa_no_change'] = 'Brak zmian.';
$LNG['pa_saved_n'] = 'Zapisane wartości: %d.';
$LNG['pa_all_unis'] = 'wszystkie wszechświaty';
$LNG['pa_u_sec'] = 'sek.';
$LNG['pa_u_min'] = 'min';
$LNG['pa_v_m'] = 'min';
$LNG['pa_u_hour'] = '/ godz.';
$LNG['pa_v_per_h'] = '/ godz.';
$LNG['pa_u_hours'] = 'godz.';
$LNG['pa_v_h'] = 'godz.';
$LNG['pa_u_days'] = 'dni';
$LNG['pa_u_dm'] = 'ciemna materia';
$LNG['pa_t_economy'] = 'Tempo i gospodarka';
$LNG['pa_t_combat'] = 'Walka i ochrona';
$LNG['pa_t_start'] = 'Nowe kolonie';
$LNG['pa_t_expedition'] = 'Ekspedycje';
$LNG['pa_t_bonus'] = 'Bonusy';
$LNG['pa_t_imprint'] = 'Nota prawna';
$LNG['pa_s_position'] = 'Pozycja';
$LNG['pa_s_notes'] = 'Notatki na gracza';
$LNG['pa_s_access'] = 'Dostęp';
$LNG['pa_s_display'] = 'Wyświetlanie';
$LNG['pa_s_speed'] = 'Prędkość';
$LNG['pa_s_income'] = 'Dochód';
$LNG['pa_s_build'] = 'Budowa';
$LNG['pa_s_trade'] = 'Handlarz';
$LNG['pa_s_debris'] = 'Szczątki i księżyce';
$LNG['pa_s_protection'] = 'Ochrona';
$LNG['pa_s_colonies'] = 'Kolonie';
$LNG['pa_s_relocate'] = 'Przenoszenie';
$LNG['pa_s_fields'] = 'Rozmiar planet';
$LNG['pa_s_sizes'] = 'Pola według pozycji';
$LNG['pa_s_events'] = 'Wydarzenia';
$LNG['pa_s_game'] = 'Gra';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Porządki';
$LNG['pa_s_stats'] = 'Statystyki';
$LNG['pa_s_captcha_login'] = 'Przy logowaniu';
$LNG['pa_s_captcha_register'] = 'Przy rejestracji';
$LNG['pa_s_set'] = 'Zapisane – zostaw puste, aby zachować';
$LNG['pa_search_setting'] = 'Znajdź ustawienie';
$LNG['pa_g_factor'] = 'Mnożnik kosztu';
$LNG['pa_g_max_level'] = 'Maksymalny poziom';
$LNG['pa_g_attack'] = 'Atak';
$LNG['pa_g_defend'] = 'Osłona';
$LNG['pa_g_capacity'] = 'Ładowność';
$LNG['pa_g_speed1'] = 'Prędkość';
$LNG['pa_g_speed2'] = 'Prędkość (lepszy napęd)';
$LNG['pa_g_consumption1'] = 'Zużycie';
$LNG['pa_g_consumption2'] = 'Zużycie (lepszy napęd)';
$LNG['pa_g_rapidfire'] = 'Szybki ogień';
$LNG['pa_g_require'] = 'Wymagania';
$LNG['pa_g_defaults'] = 'Wartości domyślne';
$LNG['pa_g_restored'] = 'Przywrócono wartości domyślne';
$LNG['pa_g_sure'] = 'Przywrócić domyślne wartości całej sekcji?';
$LNG['pa_g_element'] = 'Jednostka';
$LNG['pa_g_needs'] = 'Wymaga';
$LNG['pa_g_level'] = 'Poziom';
$LNG['pa_g_shots'] = 'Strzały';
$LNG['pa_gift_for'] = 'Odbiorcy';
$LNG['pa_gift_home'] = 'Tylko planety główne';
$LNG['pa_gift_active'] = 'Tylko aktywni gracze';
$LNG['pa_gift_bots'] = 'Także boty';
$LNG['pa_gift_send'] = 'Rozdaj';
$LNG['pa_gift_sure'] = 'Rozdać to wszystkim wybranym graczom?';
$LNG['pa_gift_done'] = 'Obdarowani gracze: %s.';
$LNG['pa_reset_sure'] = 'Wybrane dane zostaną trwale usunięte. Kontynuować?';
$LNG['pa_reset_confirm'] = 'Wpisz „%s”, aby potwierdzić';
$LNG['pa_reset_done'] = 'Zresetowano.';
$LNG['pa_err_reset_fleets'] = 'Kolonie i księżyce można zresetować tylko razem z flotami.';
$LNG['pa_f_errors'] = 'Raporty błędów';
$LNG['pa_search_ticket'] = 'Temat, gracz lub #numer';
$LNG['pa_last_answer'] = 'Ostatnia odpowiedź';
$LNG['pa_answer'] = 'Odpowiedź';
$LNG['pa_search_message'] = 'Gracz, temat lub treść';
$LNG['pa_c_class'] = 'Zadanie';
$LNG['pa_c_times'] = 'Czasy';
$LNG['pa_c_next'] = 'Następne uruchomienie';
$LNG['pa_c_last'] = 'Ostatnie uruchomienie';
$LNG['pa_c_late'] = 'zaległe';
$LNG['pa_c_running'] = 'działa';
$LNG['pa_c_release'] = 'Zdejmij blokadę';
$LNG['pa_c_on'] = 'Włącz';
$LNG['pa_c_off'] = 'Wyłącz';
$LNG['pa_y_care'] = 'Konserwacja';
$LNG['pa_y_cache'] = 'Wyczyść cache';
$LNG['pa_y_stats'] = 'Przelicz punkty';
$LNG['pa_s_find_small'] = 'Małe znalezisko';
$LNG['pa_s_find_large'] = 'Duże znalezisko';
$LNG['pa_s_find_vlarge'] = 'Ogromne znalezisko';
$LNG['pa_v_presets'] = 'Szablony';
$LNG['pa_v_undo'] = 'Przywróć zapisaną wartość';
$LNG['pa_v_mine'] = 'Poziom kopalni metalu';
$LNG['pa_v_build'] = 'Czas budowy';
$LNG['pa_v_prod'] = 'Produkcja';
$LNG['pa_v_full'] = 'Magazyn pełny po';
$LNG['pa_v_fly'] = 'Lot do sąsiedniego systemu';
$LNG['pa_v_far'] = 'Lot do sąsiedniej galaktyki';
$LNG['pa_v_robo'] = 'z Fabryką Robotów %s';
$LNG['pa_v_store'] = 'Magazyn Metalu %s';
$LNG['pa_v_cargo'] = 'Mały transporter';
$LNG['pa_v_per_d'] = 'dziennie';
$LNG['pa_v_loss'] = 'Zniszczone jednostki warte';
$LNG['pa_v_points'] = 'Punkty gracza';
$LNG['pa_v_debris'] = 'Szczątki z flot';
$LNG['pa_v_debris_def'] = 'Szczątki z obrony';
$LNG['pa_v_moon'] = 'Szansa na księżyc';
$LNG['pa_v_noob'] = 'Ochrona początkujących';
$LNG['pa_v_at_most'] = 'maks. %s';
$LNG['pa_v_safe'] = 'Chroniony';
$LNG['pa_v_open'] = 'Można atakować';
$LNG['pa_v_safe_from'] = 'przed graczami powyżej %s punktów';
$LNG['pa_v_open_all'] = 'przez każdego gracza';
$LNG['pa_v_planets'] = 'Planety we wszechświecie';
$LNG['pa_v_size'] = 'Rozmiar kolonii';
$LNG['pa_v_fields'] = 'pola';
$LNG['pa_v_colonies'] = 'Kolonie na poziom Astrofizyki';
$LNG['pa_v_astro'] = 'Astrofizyka %s';
$LNG['pa_v_over'] = 'Razem ponad 100 %: dalsze zdarzenia występują rzadziej lub wcale.';
$LNG['pa_v_x_loss'] = 'Strata floty';
$LNG['pa_v_x_time'] = 'Inny czas lotu';
$LNG['pa_v_x_none'] = 'Nic';
$LNG['pa_v_daily'] = 'Dzienny bonus przez 30 dni z rzędu';
$LNG['pa_v_day'] = 'Dzień %s';
$LNG['pa_v_week'] = 'Za 7 dni';
$LNG['pa_v_month'] = 'Za 30 dni';
$LNG['pa_v_friend'] = 'Za znajomego';
$LNG['pa_v_friend_at'] = 'od %s punktów';
$LNG['pa_v_off'] = 'wył.';
$LNG['pa_v_d'] = 'd';
$LNG['pa_v_s'] = 's';
$LNG['pa_v_p_classic'] = 'Klasyczne';
$LNG['pa_v_p_brisk'] = 'Żwawe';
$LNG['pa_v_p_fast'] = 'Szybkie';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Pokojowe';
$LNG['pa_v_p_war'] = 'Wojenne';
$LNG['adm_project_home'] = 'Strona projektu';
$LNG['gsc_tab_visits'] = 'Odwiedzający i gracze';
$LNG['gsc_tab_search'] = 'Wyszukiwarka Google';
$LNG['gsc_clicks'] = 'Kliknięcia';
$LNG['gsc_shown'] = 'Wyświetlenia';
$LNG['gsc_ctr'] = 'Współczynnik kliknięć';
$LNG['gsc_place'] = 'Pozycja';
$LNG['gsc_versus'] = 'W porównaniu z poprzednim okresem';
$LNG['gsc_queries'] = 'Wyszukiwane hasła';
$LNG['gsc_query'] = 'Wyszukiwane hasło';
$LNG['gsc_countries'] = 'Kraje';
$LNG['gsc_country'] = 'Kraj';
$LNG['gsc_devices'] = 'Urządzenia';
$LNG['gsc_device'] = 'Urządzenie';
$LNG['gsc_device_desktop'] = 'Komputer';
$LNG['gsc_device_mobile'] = 'Telefon';
$LNG['gsc_device_tablet'] = 'Tablet';
$LNG['gsc_map_errors'] = 'Błędy / ostrzeżenia';
$LNG['gsc_map_read'] = 'Ostatni odczyt';
$LNG['gsc_setup'] = 'Połącz z Google Search Console';
$LNG['gsc_missing'] = 'Na serwerze brakuje curl lub openssl.';
$LNG['gsc_step1'] = 'Włącz Search Console API:';
$LNG['gsc_step2'] = 'Utwórz konto usługi, a w nim w zakładce „Klucze” nowy klucz JSON:';
$LNG['gsc_step3'] = 'Prześlij tutaj plik klucza:';
$LNG['gsc_step4'] = 'Dodaj adres e-mail konta usługi jako użytkownika (wystarczy „Ograniczony”):';
$LNG['gsc_file'] = 'Plik klucza (JSON)';
$LNG['gsc_connect'] = 'Połącz';
$LNG['gsc_connected'] = 'Połączono.';
$LNG['gsc_disconnect'] = 'Rozłącz';
$LNG['gsc_disconnected'] = 'Rozłączono.';
$LNG['gsc_not_connected'] = 'Google Search Console nie jest jeszcze połączona.';
$LNG['gsc_none'] = 'Dodaj to konto usługi jako użytkownika w Search Console:';
$LNG['gsc_open'] = 'Otwórz Search Console';
$LNG['gsc_asof'] = 'Stan na %s';
$LNG['gsc_site'] = 'Witryna';
$LNG['gsc_refresh'] = 'Wczytaj ponownie';
$LNG['gsc_err_file'] = 'To nie jest plik klucza konta usługi.';
$LNG['gsc_err_key'] = 'Google nie przyjmuje klucza.';
$LNG['gsc_err_access'] = 'Konto usługi nie może czytać tej witryny.';
$LNG['gsc_err_api'] = 'Search Console API nie jest jeszcze włączone.';
$LNG['gsc_err_limit'] = 'Zbyt wiele zapytań, spróbuj ponownie za 15 minut.';
$LNG['gsc_err_net'] = 'Google jest teraz nieosiągalne.';
$LNG['app_title'] = 'Aplikacja na Androida';
$LNG['app_package'] = 'Nazwa pakietu';
$LNG['app_prints'] = 'Odciski SHA-256';
$LNG['app_prints_info'] = 'Po jednym w wierszu: klucz z Play Console (podpisywanie aplikacji) i własny klucz przesyłania.';
$LNG['ios_title'] = 'Aplikacja na iPhone’a';
$LNG['ios_bundle'] = 'Identyfikator aplikacji (Bundle ID)';
$LNG['ios_team'] = 'Identyfikator zespołu';
$LNG['ios_key_id'] = 'Identyfikator klucza';
$LNG['ios_key'] = 'Klucz do powiadomień push';
$LNG['ios_key_info'] = 'Zawartość pliku .p8 z konta dewelopera Apple. Przy tworzeniu klucza zaznacz „Apple Push Notifications service (APNs)” i „Sign in with Apple”.';

$LNG['modul_75'] = 'Zagraj od razu (dostęp dla gości)';
$LNG['modul_74'] = 'Niewidoczna ochrona przed botami';
$LNG['modul_76'] = 'Nowi odwiedzający widzą zawsze język domyślny';
$LNG['sec_mail_fixed'] = 'Konto pocztowe jest ustawione w includes/config.php i nie można go tutaj odczytać ani zmienić.';
$LNG['pa_s_quick'] = 'Szybki start';
$LNG['se_first_steps'] = 'Cele z nagrodami dla nowych graczy';
$LNG['se_quick_start'] = 'Pierwsze poziomy budują się szybciej';
$LNG['aw_menu'] = 'Wiki';
