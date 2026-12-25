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
$LNG['rl_price_dm'] = 'Taşıma Ücreti (karanlık madde)';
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
$LNG['adm_login'] = 'Giriş';
$LNG['adm_username'] = 'Kullanıcı Adı';
$LNG['adm_password'] = 'Şifre';
$LNG['adm_absenden'] = 'Enter';
$LNG['adm_password_info'] = 'Admin menüsü için şifreni gir';
$LNG['adm_bad_password'] = 'Yanlış Şifre!';
$LNG['404_page'] = 'Bu sayfaya erişim yetkiniz yok!';
$LNG['adm_cp_title'] = 'Yönetim paneli';
$LNG['adm_cp_index'] = 'Admin Ana Sayfa';
$LNG['mu_moderation_page'] = 'İzinler';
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
$LNG['bot_control'] = 'Botu yönet';
$LNG['bot_inbox'] = 'Bot postası';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'Botlara mesaj yok.';
$LNG['bot_inbox_from'] = 'gönderen';
$LNG['bot_inbox_reply_as'] = '%s olarak yanıtla …';
$LNG['bot_inbox_send'] = 'Yanıtla';
$LNG['bot_inbox_mark_read'] = 'Okundu işaretle';
$LNG['bot_msg_replied'] = 'Yanıt gönderildi.';
$LNG['bk_menu'] = 'Yedekler';
$LNG['bk_title'] = 'Yedekler';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Yerel yedekler';
$LNG['bk_tile_last'] = 'Son yedek';
$LNG['bk_tile_next'] = 'Sonraki yedek';
$LNG['bk_tile_targets'] = 'Harici hedefler';
$LNG['bk_off'] = 'kapalı';
$LNG['bk_last_result'] = 'Son çalışma:';
$LNG['bk_error'] = 'hata';
$LNG['bk_target_local'] = 'Yerel';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Zamanlama ve yerel';
$LNG['bk_interval'] = 'Her … saatte bir';
$LNG['bk_interval_hint'] = '0 = sadece elle';
$LNG['bk_keep'] = 'Yerelde sakla';
$LNG['bk_keep_hint'] = 'en yeni yedeklerin sayısı; eskiler silinir';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Yedekleri buraya kopyala';
$LNG['bk_protocol'] = 'Protokol';
$LNG['bk_unencrypted'] = 'şifresiz';
$LNG['bk_port'] = 'Port';
$LNG['bk_host'] = 'Sunucu';
$LNG['bk_user'] = 'Kullanıcı';
$LNG['bk_pass'] = 'Şifre';
$LNG['bk_stored'] = 'kayıtlı, korumak için boş bırak';
$LNG['bk_path'] = 'Hedef klasör';
$LNG['bk_hostkey'] = 'Sunucu anahtarı (MD5, isteğe bağlı)';
$LNG['bk_hostkey_hint'] = 'SFTP’yi sahte sunucuya karşı korur';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'boş = bölgeye göre AWS';
$LNG['bk_s3_region'] = 'Bölge';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Bucket içindeki klasör';
$LNG['bk_s3_key'] = 'Erişim anahtarı';
$LNG['bk_s3_secret'] = 'Gizli anahtar';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'Klasör URL’si';
$LNG['bk_run_now'] = 'Şimdi yedek al';
$LNG['bk_files'] = 'Yerel yedekler';
$LNG['bk_none'] = 'Henüz yedek yok.';
$LNG['bk_col_file'] = 'Dosya';
$LNG['bk_col_date'] = 'Oluşturuldu';
$LNG['bk_col_size'] = 'Boyut';
$LNG['bk_download'] = 'İndir';
$LNG['bk_delete'] = 'Sil';
$LNG['bk_delete_confirm'] = 'Bu yedek kalıcı olarak silinsin mi?';
$LNG['bk_msg_saved'] = 'Kaydedildi.';
$LNG['bk_msg_done'] = 'Yedek alındı ve tüm hedeflere gönderildi.';
$LNG['bk_msg_partial'] = 'Yedek alındı ama en az bir hedef başarısız oldu (aşağıya bak).';
$LNG['bk_msg_failed'] = 'Yedekleme başarısız, hata kaydına bak.';
$LNG['bk_msg_deleted'] = 'Yedek silindi.';
$LNG['sec_menu'] = 'Güvenlik ve e-posta';
$LNG['sec_title'] = 'Güvenlik ve e-posta';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'En kısa şifre uzunluğu';
$LNG['sec_tile_twofa'] = '2FA kullanan oyuncular';
$LNG['sec_tile_locked'] = 'Şu an kilitli';
$LNG['sec_tile_mail_on'] = 'E-posta açık';
$LNG['sec_tile_mail_off'] = 'E-posta kapalı';
$LNG['sec_rules'] = 'Şifreler ve giriş';
$LNG['sec_min_len'] = 'Minimum uzunluk';
$LNG['sec_mixed'] = 'Harf ve rakam zorunlu';
$LNG['sec_common'] = 'Yaygın şifreleri ve kendi adını reddet';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Hatalı denemelerden sonra kilit';
$LNG['sec_max_fail'] = 'Kilitten önceki hatalı deneme sayısı';
$LNG['sec_max_fail_hint'] = 'hesap başına; IP başına üç katı. 0 = kapalı.';
$LNG['sec_lock_minutes'] = 'Kilit süresi (dakika)';
$LNG['sec_twofa'] = 'E-posta ile iki adımlı doğrulama';
$LNG['sec_twofa_players'] = 'Oyuncular ayarlardan iki adımlı doğrulamayı açabilir';
$LNG['sec_twofa_staff'] = 'Adminler, operatörler ve moderatörler için zorunlu';
$LNG['sec_twofa_needs_mail'] = 'E-posta kapalıyken kod gönderilemez, bu yüzden iki adımlı doğrulama atlanır.';
$LNG['sec_unlock_all'] = 'Tüm kilitleri kaldır';
$LNG['sec_mail'] = 'SMTP posta kutusu';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'E-posta açık';
$LNG['sec_mail_use'] = 'Gönderim yöntemi';
$LNG['sec_smtp_host'] = 'SMTP sunucusu';
$LNG['sec_smtp_port'] = 'Port';
$LNG['sec_smtp_ssl'] = 'Şifreleme';
$LNG['sec_smtp_ssl_none'] = 'yok (önerilmez)';
$LNG['sec_smtp_user'] = 'Kullanıcı adı';
$LNG['sec_smtp_pass'] = 'Şifre';
$LNG['sec_smtp_pass_set'] = 'kayıtlı, korumak için boş bırak';
$LNG['sec_smtp_from'] = 'Gönderen adresi';
$LNG['sec_test_mail'] = 'Bana test e-postası';
$LNG['sec_msg_saved'] = 'Kaydedildi.';
$LNG['sec_msg_mailsaved'] = 'Posta kutusu kaydedildi.';
$LNG['sec_msg_testok'] = 'Test e-postası gönderildi, gelen kutuna bak.';
$LNG['sec_msg_testfail'] = 'Test e-postası başarısız. Giriş bilgilerini kontrol et (hata kaydı).';
$LNG['sec_msg_unlocked'] = 'Tüm kilitler kaldırıldı.';
$LNG['oauth_adm_menu'] = 'Giriş sağlayıcıları';
$LNG['oauth_adm_title'] = 'Diğer giriş sağlayıcıları';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'eksik';
$LNG['oauth_adm_off'] = 'kapalı';
$LNG['oauth_adm_active'] = 'aktif';
$LNG['oauth_adm_enable'] = '%s ile girişi sun';
$LNG['oauth_adm_client_id'] = 'Client ID';
$LNG['oauth_adm_secret'] = 'Client secret';
$LNG['oauth_adm_secret_set'] = 'kayıtlı, korumak için boş bırak';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Sohbet';
$LNG['chat_adm_intro'] = 'Oyun sohbeti için ayarlar, filtreler, Discord köprüsü, bildirimler ve susturmalar.';
$LNG['chat_adm_settings'] = 'Ayarlar';
$LNG['chat_adm_enabled'] = 'Sohbet açık (oyuncular yazabilir)';
$LNG['chat_adm_rooms_multi'] = 'Odalar: global (tüm evrenler), evren, ittifak ve özel mesajlar.';
$LNG['chat_adm_rooms_single'] = 'Odalar: evren, ittifak ve özel mesajlar. Global sohbet iki evrenden itibaren görünür.';
$LNG['chat_adm_max_len'] = 'Maksimum mesaj uzunluğu';
$LNG['chat_adm_rate'] = 'Spam koruması';
$LNG['chat_adm_rate_hint'] = 'zaman aralığı başına en fazla bu kadar mesaj';
$LNG['chat_adm_rate_count'] = 'mesaj';
$LNG['chat_adm_rate_window'] = 'saniye';
$LNG['chat_adm_swear'] = 'Küfürlü kelimeler';
$LNG['chat_adm_swear_hint'] = 'virgül veya satırla ayır; 4ss veya a s s gibi yazımlar da yakalanır.';
$LNG['chat_adm_swear_default'] = '(varsayılan liste)';
$LNG['chat_adm_whitelist'] = 'İzin verilen bağlantılar';
$LNG['chat_adm_whitelist_hint'] = 'diğer tüm bağlantılar [bağlantı kaldırıldı] olur.';
$LNG['chat_adm_bot_idle'] = 'Sessizlikten sonra bot sohbeti (dakika)';
$LNG['chat_adm_bot_idle_hint'] = '0 = kapalı. Bu kadar süre kimse yazmazsa birkaç bot sohbet eder. Bir oyuncu yazınca dururlar.';
$LNG['chat_adm_bot_now'] = 'Bot sohbetini şimdi başlat';
$LNG['chat_adm_discord'] = 'Discord';
$LNG['chat_adm_discord_help'] = 'discord.com/developers adresinde bir bot oluştur, “Message Content Intent” seçeneğini aç ve View Channels, Send Messages, Read Message History, Add Reactions ve Manage Messages izinleriyle davet et. Kanal ID’leri: sağ tık, Copy ID (geliştirici modu).';
$LNG['chat_adm_token'] = 'Bot token’ı';
$LNG['chat_adm_token_set'] = 'kayıtlı, korumak için boş bırak';
$LNG['chat_adm_token_none'] = 'henüz yok';
$LNG['chat_adm_token_remove'] = 'Token’ı kaldır (Discord bağlantısını kes)';
$LNG['chat_adm_ch_global'] = 'Global sohbet kanalı';
$LNG['chat_adm_ch_uni'] = '%s kanalı';
$LNG['chat_adm_ch_admin'] = 'Bildirimler için admin kanalı';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ mesajı oyundan siler, ✅ bildirimi reddeder.';
$LNG['chat_adm_sync'] = 'Şimdi eşitle';
$LNG['chat_adm_last_sync'] = 'Son eşitleme:';
$LNG['chat_adm_reports'] = 'Açık bildirimler';
$LNG['chat_adm_reports_none'] = 'Açık bildirim yok.';
$LNG['chat_adm_mutes'] = 'Susturulanlar';
$LNG['chat_adm_mutes_none'] = 'Susturulan kimse yok.';
$LNG['chat_adm_col_time'] = 'Zaman';
$LNG['chat_adm_col_room'] = 'Oda';
$LNG['chat_adm_col_author'] = 'Yazan';
$LNG['chat_adm_col_text'] = 'Mesaj';
$LNG['chat_adm_col_reporter'] = 'Bildiren';
$LNG['chat_adm_col_player'] = 'Oyuncu';
$LNG['chat_adm_col_until'] = 'Bitiş';
$LNG['chat_adm_col_by'] = 'Yapan';
$LNG['chat_adm_reason'] = 'Sebep';
$LNG['chat_adm_delete'] = 'Mesajı sil';
$LNG['chat_adm_dismiss'] = 'Bildirimi reddet';
$LNG['chat_adm_unmute'] = 'Kaldır';
$LNG['chat_adm_already_deleted'] = 'zaten silinmiş';
$LNG['chat_adm_stat_total'] = 'Mesajlar';
$LNG['chat_adm_stat_today'] = 'Son 24 saat';
$LNG['chat_adm_stat_discord'] = 'Discord’dan';
$LNG['chat_adm_stat_reports'] = 'Bildirimler';
$LNG['chat_adm_stat_mutes'] = 'Susturulmuş';
$LNG['chat_adm_msg_saved'] = 'Kaydedildi.';
$LNG['chat_adm_msg_discord'] = 'Discord ayarları kaydedildi.';
$LNG['chat_adm_msg_badtoken'] = 'Bu bir Discord bot token’ına benzemiyor.';
$LNG['chat_adm_msg_notoken'] = 'Önce bir bot token’ı kaydet.';
$LNG['chat_adm_msg_synced'] = 'Discord ile eşitlendi.';
$LNG['chat_adm_msg_syncfail'] = 'Eşitleme başarısız, hata kaydına bak.';
$LNG['chat_adm_msg_deleted'] = 'Mesaj silindi.';
$LNG['chat_adm_msg_dismissed'] = 'Bildirim reddedildi.';
$LNG['chat_adm_msg_unmuted'] = 'Susturma kaldırıldı.';
$LNG['chat_adm_msg_bottalk'] = 'Botlar konuşmaya başlıyor.';
$LNG['chat_adm_msg_nobots'] = 'Sohbet için yeterli aktif bot yok.';
$LNG['bot_title'] = 'Botlar';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Davranış';
$LNG['bot_active'] = 'Botlar aktif (cronjob ile oynar)';
$LNG['bot_factor'] = 'Çarpan (%)';
$LNG['bot_factor_hint'] = '100 = yakındaki ortalama oyuncu kadar ileride';
$LNG['bot_spread'] = 'Sapma (± %)';
$LNG['bot_spread_hint'] = 'Tek tek botlar çarpandan ne kadar sapabilir';
$LNG['bot_range'] = 'Botlar çevrelerindeki oyuncuların %s %% ile %s %% arasında olur.';
$LNG['bot_radius'] = 'Çevre (sistem)';
$LNG['bot_radius_hint'] = 'Aynı galakside ± bu kadar sistem içindeki oyuncular komşu sayılır';
$LNG['bot_pace'] = 'Tempo';
$LNG['bot_pace_hint'] = 'Hedefe ulaşana kadar çevrimiçi oturum başına yükseltme';
$LNG['bot_alliances'] = 'Botlar ittifak kurabilir ve katılabilir';
$LNG['bot_alliance_size'] = 'Bot ittifakı başına maksimum üye';
$LNG['bot_create'] = 'Bot oluştur';
$LNG['bot_count'] = 'Sayı';
$LNG['bot_galaxy'] = 'Galaksi';
$LNG['bot_galaxy_hint'] = '0 = rastgele oyuncuların yakınında';
$LNG['bot_catch_up'] = 'Hemen çevrelerinin seviyesine getir';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Bot oluştur';
$LNG['bot_run_now'] = 'Şimdi bir tür oynat';
$LNG['bot_delete_all'] = 'Tüm botları sil';
$LNG['bot_delete_confirm'] = 'Bu evrenin tüm botları, gezegenleri ve ittifaklarıyla birlikte gerçekten silinsin mi?';
$LNG['bot_list'] = 'Bu evrendeki botlar';
$LNG['bot_none'] = 'Henüz bot yok.';
$LNG['bot_col_rank'] = 'Sıra';
$LNG['bot_col_name'] = 'İsim';
$LNG['bot_col_coords'] = 'Ana gezegen';
$LNG['bot_col_ally'] = 'İttifak';
$LNG['bot_col_points'] = 'Puanlar';
$LNG['bot_col_factor'] = 'Seviye';
$LNG['bot_col_persona'] = 'Oyun tarzı';
$LNG['bot_col_ref'] = 'Kıyaslama';
$LNG['bot_col_online'] = 'Son çevrimiçi';
$LNG['bot_persona_balanced'] = 'Dengeli';
$LNG['bot_persona_miner'] = 'Madenci';
$LNG['bot_persona_fleeter'] = 'Filocu';
$LNG['bot_persona_turtle'] = 'Savunmacı';
$LNG['bot_persona_researcher'] = 'Araştırmacı';
$LNG['bot_scope_near'] = 'yakındaki oyuncular';
$LNG['bot_scope_galaxy'] = 'galaksideki oyuncular';
$LNG['bot_scope_universe'] = 'evrendeki oyuncular';
$LNG['bot_msg_saved'] = 'Ayarlar kaydedildi.';
$LNG['bot_msg_ran'] = 'Botlar bir tür oynadı.';
$LNG['bot_msg_deleted'] = 'Tüm botlar silindi.';
$LNG['bot_msg_created'] = '%s bot oluşturuldu.';
$LNG['adm_dash_status'] = 'Sistem durumu';
$LNG['adm_dash_quick'] = 'Hızlı erişim';
$LNG['adm_dash_project'] = 'Proje ve destek';
$LNG['adm_dash_credits'] = 'Katkıda bulunanlar';
$LNG['adm_dash_players'] = 'Oyuncular';
$LNG['adm_dash_online'] = 'Çevrimiçi';
$LNG['adm_dash_tickets'] = 'Açık talepler';
$LNG['adm_dash_universe'] = 'Evren';
$LNG['mu_disclaimer'] = 'İletişim';
$LNG['settings_successful'] = "Ayarlar başarıyla değiştirildi!";
$LNG['adm_login_recaptcha_false'] = "Recaptcha Yanlış !";

//	Cesitli
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'Sadece rakam girebilirsiniz!';
$LNG['select_option'] = 'Seçiniz ...';

// 	Derece
$LNG['rank_0'] = 'Oyuncu';
$LNG['rank_1'] = 'Moderatör';
$LNG['rank_2'] = 'Yönetici';
$LNG['rank_3'] = 'Admin';

// 	Zaman
$LNG['time_days'] = 'Gün';
$LNG['time_hours'] = 'Saat';
$LNG['time_minutes'] = 'Dakika';
$LNG['time_seconds'] = 'Saniye';
//###########################################################//

$LNG['info_information'] = 'Bugları foruma  <a href="%s" target="tracker">ultimateXnova</a><br>yada destek sayfasindan bildirebilirsiniz!';

//---------------	Evet yada Hayir	------------------------//
$LNG['one_is_yes_1'] = 'Evet';
$LNG['one_is_yes_0'] = 'Hayır';

$LNG['one_is_no_1'] = 'Evet';
$LNG['one_is_no_0'] = 'Hayır';
//###########################################################//

//---------------	Butonlar	------------------------//
$LNG['button_submit'] = 'Gönder';
$LNG['button_add'] = 'Ekle';
$LNG['button_delete'] = 'Sil';
$LNG['button_filter'] = 'Filtrele';
$LNG['button_deselect'] = 'Seçileni Sil';
$LNG['button_reset'] = 'Temizle';
$LNG['button_des_se'] = 'Hepsi/Hiçbiri';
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
$LNG['count_res'] = 'Hammadde Miktarı';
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
$LNG['mu_settings'] = 'Server Ayarları';
$LNG['mu_improved_game_settings'] = "Gelişmiş Oyun Ayarları";
$LNG['mu_unisettings'] = 'Evren Ayarları';
$LNG['mu_global_message'] = 'Genel Mesaj';
$LNG['mu_users_settings'] = '**Düzenleme Menüsü**';
$LNG['mu_add_delete_resources'] = 'Hesapları Düzenle';
$LNG['mu_stats_options'] = 'İstatistik Ayarları';
$LNG['mu_manage_users'] = 'Oyuncuları Düzenle';
$LNG['mu_ban_options'] = 'Ceza/Ban Sistemi';
$LNG['mu_moon_options'] = 'Ay Ayarları';
$LNG['mu_observation'] = '**Oyun Menüsü**';
$LNG['mu_flying_fleets'] = 'Filo Hareketleri';
$LNG['mu_user_list'] = 'Oyuncu Listesi';
$LNG['mu_moon_list'] = 'Ay Listesi';
$LNG['mu_mess_list'] = 'Mesaj Listesi';
$LNG['mu_planet_list'] = 'Gezegen Listesi';
$LNG['mu_error_list'] = 'Errors in Data Base';
$LNG['mu_active_planets'] = 'Aktif Gezegenler';
$LNG['mu_tools'] = '**Araçlar**';
$LNG['mu_md5_encripter'] = 'MD5 Kodlama';
$LNG['mu_optimize_db'] = 'Veritabanı Kontrol';
$LNG['mu_manual_points_update'] = 'Manual Puan';
$LNG['mu_mpu_confirmation'] = 'Mevcur degeleri güncelliyorsunuz, bunu yaparak şu an serverdaki güncel aktiviteler hakkında bilgi sahibi yapar (Bellek kullanımı, SQL, vb.)';
$LNG['mu_search_page'] = 'Gelişmiş Arama';
$LNG['mu_info_account_page'] = 'Hesap Bilgileri (Yönetici/Moderator)';
$LNG['mu_planets_options'] = 'Gezegen Ayarları';
$LNG['mu_user_logs'] = 'Admin Log';
$LNG['mu_support'] = 'Destek Bileti';
$LNG['mu_chat'] = 'Chat Ayarları';
$LNG['mu_module'] = 'Modüller';
$LNG['mu_mod_update'] = 'MOD versiyon kontrolü';
$LNG['mu_fb_options'] = 'Facebook Kayıt';
$LNG['mu_game_info'] = 'Bilgi';
$LNG['mu_vaild_users'] = 'Oyuncu aktiviteleri';
$LNG['mu_news'] = 'Haberler';
$LNG['mu_multiip_page'] = 'Multi IPs';
$LNG['mu_clear_cache'] = 'Belleği Temizle';
$LNG['mu_verify'] = 'Oyun Indexini Kontrol et';
$LNG['mu_cronjob'] = 'Zamanlanmış Görevler';
$LNG['mu_logs'] = 'Admin kaydı';
$LNG['mu_giveaway'] = 'Genel Hediye/Evrene Dağıt';
$LNG['mu_disclamer'] = 'İletişim Ayarları';
$LNG['mu_dump'] = 'Veritabanı Yedekle';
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

$LNG['vt_error'] = 'Hasfile dosyası yok! - Güncelle!';
$LNG['vt_fail'] = 'Değişen Dosyalar';
$LNG['vt_info'] = 'Bu listedeki dosyalar güncellenmiş ve orijinalinden farkı olan dosyalardır.<br>Eğer siz bir değişiklik yapmadıysanız mutlaka orijinali ile değiştirin.';

//###########################################################//
//---------------  Evren ve Server Parametreleri	------------------------//
$LNG['se_server_parameters'] = 'Server Ayarları';
$LNG['se_evren_parameters'] = 'Evren Ayarları';
$LNG['se_game_name'] = 'Oyun ismi';
$LNG['se_uni_name'] = 'Evren İsmi';
$LNG['se_lang'] = 'Dil';
$LNG['se_general_speed'] = 'Oyun Hızı';
$LNG['se_energy_speed'] = 'Enerji Faktoru';
$LNG['se_normal_speed'] = 'Normal hız: 1';
$LNG['se_normal_speed_resoruces'] = 'Normal hız: 1';
$LNG['se_normal_speed_fleet'] = 'Normal hız: 1';
$LNG['se_normal_speed_halt'] = 'Normal hız: 1';
$LNG['se_fleet_speed'] = 'Filo Uçuş Hızı';
$LNG['se_resources_producion_speed'] = 'Hammadde Üretim Hızı';
$LNG['se_expedition_speed'] = 'Keşif Hızı';
$LNG['se_forum_link'] = 'Forum Linki';
$LNG['se_server_op_close'] = 'Oyun kapalı mı?';
$LNG['se_server_status_message'] = 'Server offline mesajı';
$LNG['se_server_planet_parameters'] = 'Gezegen Ayarları';
$LNG['se_initial_fields'] = 'Başlangıç Alanı:';
$LNG['se_fields'] = 'Ünitelik Alan';
$LNG['se_per_hour'] = 'per hour';
$LNG['se_metal_production'] = 'Metal Ana Gelir';
$LNG['se_crystal_production'] = 'Kristal Ana Gelir';
$LNG['se_deuterium_production'] = 'Deuterium Ana Gelir';
$LNG['se_several_parameters'] = 'Diğer Parametreler';
$LNG['se_title_admins_protection'] = 'Bu mod aktif edildiğinde admin ve moderatorlere saldırı yapılamaz.';
$LNG['se_admin_protection'] = 'Admin Oyun Koruması';
$LNG['se_debug_mode'] = 'Hata Ayıklama(Debug) modu';
$LNG['se_save_parameters'] = 'Kaydet';
$LNG['se_configuration_title'] = 'Server Ayarları';
$LNG['se_server_naame'] = 'Server İsmi';
$LNG['se_cookie_name'] = 'Çerezler';
$LNG['se_cookie_advert'] = 'Eğer çerezler (cookie) değiştiğinde tekrar login olmanız lazım.<br>Eğer birden fazla evreniniz varsa değiştirmeniz önerilir.';
$LNG['se_debug_message'] = 'Hata ayıklama(Debug) modu şu an yapılan istişare kayıtlarını gösteriyor.';
$LNG['se_def_cdr'] = 'Savunmadan çıkan harabe';
$LNG['se_ships_cdr'] = 'Filodan çıkan harabe';
$LNG['se_def_cdr_message'] = 'Buradan saldırıda kaybedilen savunmadan çıkan harabe yüzdesini ayarlayabilirsiniz';
$LNG['se_ships_cdr_message'] = 'Buradan saldırıda kaybedilen gemilerden çıkan harabe yüzdesini ayarlayabilirsiniz';
$LNG['se_noob_protect'] = 'Zayıf Oyuncu Koruması';
$LNG['se_noob_protect2'] = 'Zayıf oyuncu koruma puanı';
$LNG['se_noob_protect3'] = 'Zayıf/Güçlü oyuncu puan katsayısı';
$LNG['se_noob_protect_e2'] = 'Buradan oyuncunun kaç puana kadar zayıf oyuncu olarak gösterildiğini ayarlayabilirsiniz';
$LNG['se_noob_protect_e3'] = 'Bu ayarla sadirabildikleriniz : Sizin puan x buradaki katsayı. Örnek olarak x5, bunin anlamı eğer 1000 puanınız varsa sadece 5x1000 yani puanı 5000\'den az olan oyunculara saldırabilirsiniz, yada,  eğer 50.000 puanınız varsa 50.000/10 = 10.000 ve 50.000x10 =100.000 puanları arasındaki oyuncularsa savaşabilirsiniz.';
$LNG['se_recaptcha_whats'] = 'Güvenlik kodu(RECAPTCHA) nedir?';
$LNG['se_recaptcha_head'] = 'Güvenlik Kodu(RECAPTCHA)';
$LNG['se_recaptcha_desc'] = 'Güvenlik kodu(RECAPTCHA) spam yada botları sisteminizden korumaya yarayan ücretsiz bir servistir.';
$LNG['se_recaptcha_public'] = 'Açık anahtar:';
$LNG['se_recaptcha_private'] = 'Gizli anahtar:';
$LNG['se_recaptcha_active'] = 'Güvenlik kodunu(RECAPTCHA) aktif et';
$LNG['se_reg_closed'] = 'Yeni üye kaydı kapalı';
$LNG['se_min_build_time'] = 'Min. Yapı/üretim süresi';
$LNG['se_trader_head'] = 'Uzay hurdacisi ayarları';
$LNG['se_trader_ships'] = 'Hurdaciya verilebilecek gemiler:';
$LNG['se_trader_charge'] = 'Takas Oranı:';
$LNG['se_player_settings'] = 'Oyuncu Ayarları';
$LNG['se_days'] = 'Gün';
$LNG['se_del_oldstuff'] = 'Mesajları su kadar gün sonra silinecek';
$LNG['se_del_oldstuff_info'] = 'Mesaj ve raporların kaç gün sonra silineceğini buradan ayarlayabilirsiniz.';
$LNG['se_del_user_manually'] = 'Hesabın silinme süresi';
$LNG['se_del_user_manually_info'] = 'Oyuncu hesabımı sil dediğinde, hesabın silinmesi için gereken gün.';
$LNG['se_del_user_automatic'] = 'Inaktiflerin silinme zamanı';
$LNG['se_del_user_automatic_info'] = 'Inaktif oyuncuların otomatik olarak kaç gün sonra silineceğini buradan ayarlayabilirsiniz.';
$LNG['se_del_user_sendmail'] = 'Hatırlatma mesajı';
$LNG['se_del_user_sendmail_info'] = 'Oyuncuya inaktif olduğunu söyleyen mailin gönderileceği gün';
$LNG['se_sendmail_inactive'] = 'Email uyarılarını aktif et';
$LNG['se_ref'] = 'Referans Linki';
$LNG['se_server_colonisation_config'] = 'Koloni Ayarları';
$LNG['se_planets_min'] = 'Maksimum koloni sayısı (araştırmalar/subay hariç)';
$LNG['se_planets_min_info'] = 'Bu seçenekle oyuncunun herhangi bir araştırma olmadan sahip olabileceği koloni sayısı';
$LNG['se_planets_tech'] = 'Maksimum koloni sayısı (araştırmalar dahil)';
$LNG['se_planets_tech_info'] = 'Bu seçenekle oyuncunun araştırmaların da katkısı ile toplam kaç koloniye sahip olabileceğini bulabilirsiniz ';
$LNG['se_planets_officers'] = 'Subay koloni katkısı';
$LNG['se_planets_officers_info'] = 'Subaylardaki kademelerle oyuncuya verilebilecek maksimum koloni sayısı';
$LNG['se_planets_per_tech'] = 'Keşif Araştırmasından Gelen koloni';
$LNG['se_planets_per_tech_info'] = 'Her kademe keşif araştırması seçilen kadar gezegenin koloni olarak alınabilmesini sağlar';
$LNG['se_ref_active'] = 'Referans linkini aktif et';
$LNG['se_ref_active_info'] = 'Referans linki/davet linki, oyuncuya daha fazla oyuncu ve arkadaş davet etme fırsatı verir. Bu aynı zamanda oyuncuya KM bonusu verir.';
$LNG['se_ref_bonus'] = 'Referans Link bonus';
$LNG['se_ref_bonus_info'] = 'Her davet başına alınabilecek Karanlık Madde miktarı.';
$LNG['se_ref_minpoints'] = 'Minimum referans puanı ';
$LNG['se_ref_minpoints_info'] = 'Davet edilen oyuncu bu puana eriştiğinde referansı veren oyuncuya KM aktarılır';
$LNG['se_ref_max_referals'] = 'Maksimum referans sayısı';
$LNG['se_ref_max_referals_info'] = 'Alınabilecek maksimum referans bonus sayısı';
$LNG['se_silo_factor'] = 'Roket silosu';
$LNG['se_silo_factor_info'] = 'Roket silosu faktoru';
$LNG['se_min_build_time_info'] = 'Eğer 1 seçilirse, nanit, robot, tersane, araştırma kaç olursa olsun minimum üretim zamanı 1 saniye olur. Eğer 0 seçilirse, o zaman hızı etkileyen binalar izin verirse aninda yani 0 saniyede üretim/inşa gerçekleşir.';
$LNG['se_news_head'] = 'Duruyu Ayarları';
$LNG['se_news_active'] = 'Duyurular aktif';
$LNG['se_news_limit'] = 'color, p align=left or right , b, i, u, del gibi HTML kodları kuulanilabilir';
$LNG['se_news_info'] = 'Eğer seçili olmazsa, duyurular genel görünüm ekranında gözükmezler.';
$LNG['se_news'] = 'Duyurular';
$LNG['se_verfiy_mail'] = 'Email aktivasyonu';
$LNG['se_verfiy_mail_info'] = 'Eğer bu seçenek işaretli olursa, oyuncular kayıt olduklarında maillerine gelen aktivasyon linkinden hesaplarını aktive etmeleri gerekmetedir.';
$LNG['se_smtp'] = 'SMTP Ayarları';
$LNG['se_smtp_info'] = 'SMTP server ayarlarını girerek ultimateXnova server ile oyuncular arasında haberleşme SMTP Mail sunucusu tarafından sağlanır.';
$LNG['se_mail_active'] = 'Emaili aktif et?';
$LNG['se_mail_use'] = 'Email versiyonu:';
$LNG['se_mail_sel_0'] = 'PHP mail() fonksiyonu';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Dosya dizini';
$LNG['se_smtp_host'] = 'SMTP sunucusu:';
$LNG['se_smtp_host'] = 'SMTP sunucusu:';
$LNG['se_smtp_host_info'] = 'SMTP server adresiniz.';
$LNG['se_smtp_ssl'] = 'SMTP SSL/TLS:';
$LNG['se_smtp_ssl_1'] = 'Otomatik';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Buradan nasıl bir link seçtiğinizi görebilirsiniz!';
$LNG['se_smtp_port'] = 'SMTP Portu:';
$LNG['se_smtp_port_info'] = 'SMTP port numarası. Genelde SMTP port numarası 25 tir';
$LNG['se_smtp_user'] = 'SMTP Kullanıcı Adı:';
$LNG['se_smtp_pass'] = 'SMTP Şifresi:';
$LNG['se_smtp_sendmail'] = 'SMTP Gönderen:';
$LNG['se_smtp_sendmail_info'] = 'Email adresinizi giriniz. Gönderen adres ile aynı olması şart değil';
$LNG['se_show_not_learned_ships'] = "Henüz öğrenilmemiş gemileri göster";
$LNG['se_show_not_learned_buildings'] = "Henüz öğrenilmemiş binaları göster";
$LNG['se_show_not_learned_tech'] = "Henüz öğrenilmemiş teknolojileri göster";
$LNG['se_show_tech_without_research_center'] = "Araştırma merkezi kurulmadan önce teknolojileri göster";
$LNG['se_show_ships_without_shipyard'] = "Tersane kurulmadan önce gemileri göster";
####FTP AYARLARI -Aktif Degil###
/*
$LNG['se_ftp']							= 'FTP Ayarları';
$LNG['se_ftp_info']                     = 'System updates system via FTP! This system files actuliza what consuante fifty again, but attention if you have mod s these will be removed.';
$LNG['se_ftp_host']                     = 'FTP server (Example: ftp://o game or game http://o):';
$LNG['se_ftp_user']                     = 'FTP user: (user of the Host)';
$LNG['se_ftp_pass']                     = 'FTP Password: (Password)-Host';
$LNG['se_ftp_dir']                      = 'FTP Game path: (where is saved the game)';
$LNG['se_ftp_dir_info']                 = 'Here inseres the path to your game folder should start with a slash and ending up with a bar!<br>Example:/httpdocs/';
*/
$LNG['se_google'] = 'Google Analytics Ayarları';
$LNG['se_google_info'] = 'Google Analytics, ziyaretçilerin sitenize nasıl ulaştıkları ve sitenizde ne tip etkinliklerde bulundukları hakkında bilmek istediğiniz herşeyi anlatır';
$LNG['se_google_active'] = 'Aktif/Aktif Değil?';
$LNG['se_google_key'] = 'Google Analytics anahtarı';
$LNG['se_google_key_info'] = 'Analog olarak istatistikleri görmeniz için kodunuz.  UA-00000000-0 ile başlar';
$LNG['se_ttf_file'] = 'Pfad TTF dosyası';
$LNG['se_ttf_file_info'] = 'TTF bannerleri Cin yada latin alfebesinde görüntülemek için gereklidir';
$LNG['se_deuterium_cost_galaxy'] = 'Deterium Maliyeti';
$LNG['se_deuterium_cost_galaxy_info'] = 'Galakside görüntülemek için gereken deut miktaru (Varsayılan: 10)';
$LNG['se_max_galaxy'] = 'Max. Galaksi';
$LNG['se_max_galaxy_info'] = 'Evrendeki maksimum galaksi miktarı';
$LNG['se_max_system'] = 'Max. Güneş Sistemi';
$LNG['se_max_system_info'] = 'Her galaksi başına düşen sistem sayısı';
$LNG['se_max_planets'] = 'Max. Gezegen';
$LNG['se_max_planets_info'] = 'Kolonileştirilebilecek max gezegen sayısı (varsayılan: 15)';
$LNG['se_min_player_planets'] = 'Max Gezegen';
$LNG['se_max_player_planets_info'] = 'keşifsiz max gezegen';
$LNG['se_max_player_planets'] = 'keşifle max gezegen';
$LNG['se_min_player_planets_info'] = 'Maximum number of colonies with the research';
$LNG['se_planet_factor'] = 'Gezegenin Büyüklüğü';
$LNG['se_planet_factor_info'] = 'Gezegen alanı katsayısı';
$LNG['se_max_elements_build'] = 'Maximum Bina Sayısı';
$LNG['se_max_elements_build_info'] = 'İnşaa listesine eklenebilecek max. bina sayısı';
$LNG['se_max_elements_tech'] = 'Max. Araştırma  Sayısı';
$LNG['se_max_elements_tech_info'] = 'Araştırma listesine eklenebilecek max. araştırma sayısı';
$LNG['se_max_elements_ships'] = 'Max. Tersane Üretimi';
$LNG['se_max_elements_ships_info'] = 'Tersane üretim için verilecek maksimum emir sayısı';
$LNG['se_max_fleet_per_build'] = 'Max. Filo Emri';
$LNG['se_max_fleet_per_build_info'] = 'Her emir başına maksimum üretilebilecek gemi sayısı';
$LNG['se_max_overflow'] = 'Hammadde/Kaynak Üretimi';
$LNG['se_max_overflow_info'] = 'Hammadde/Kaynak Üretimi faktoru';
$LNG['se_moon_factor'] = 'Ay şansı';
$LNG['se_moon_factor_info'] = 'Ay şansı faktoru';
$LNG['se_moon_chance'] = 'Max. Ay çıkma ihtimali';
$LNG['se_moon_chance_info'] = 'Max ay çıkma yüzdesi';
$LNG['se_darkmatter_cost_trader'] = 'Tüccar bedeli';
$LNG['se_darkmatter_cost_trader_info'] = 'Tüccarı kullanımında oyuncudan alınacak KM miktarı';
$LNG['se_simulator_cost'] = 'Savaş simülasyonu';
$LNG['se_simulator_cost_info'] = 'Her simülasyon için karanlık madde. 0 = ücretsiz.';
$LNG['se_factor_university'] = 'Üniversite faktoru';
$LNG['se_factor_university_info'] = 'Kademe başına üniversitenin kısaltacağı araştırma süresinin yüzdesi';
$LNG['se_max_fleets_per_acs'] = 'Max. Filo/ittifak saldırısı';
$LNG['se_max_fleets_per_acs_info'] = 'İttifak saldırısına katılacak max. filo sayısı (Varsayılan-16)';
$LNG['se_vmode_min_time'] = 'Tatil Modu';
$LNG['se_vmode_min_time_info'] = 'Oyuncunun tatil süresinde kalabileceği min. zaman (saniye)';
$LNG['se_gate_wait_time'] = 'Sıçrama Geçidi';
$LNG['se_gate_wait_time_info'] = 'iki sıçrama arasında beklenecek min. zaman(saniye -varsayılan: 3600)';
$LNG['se_metal_start'] = 'Metal Başlangıç';
$LNG['se_metal_start_info'] = 'Oyuncunun oyuna başladığındaki metal miktarı';
$LNG['se_crystal_start'] = 'Kristal Başlangıç';
$LNG['se_crystal_start_info'] = 'Oyuncunun oyuna başladığındaki kristal miktarı';
$LNG['se_deuterium_start'] = 'Deuterium Başlangıç';
$LNG['se_deuterium_start_info'] = 'Oyuncunun oyuna başladığındaki Deuterium miktarı.';
$LNG['se_darkmatter_start'] = 'KM Başlangıç';
$LNG['se_darkmatter_start_info'] = 'Oyuncunun oyuna başladığındaki Karanlık Madde  miktarı';
$LNG['se_debris_moon'] = 'Ay harabesini sil';
$LNG['se_debris_moon_info'] = 'Ay oluştuğu zaman harabe kaybolsun mu';
$LNG['se_buildlist'] = 'İnşa/Üretim/Araştırma Listesi';
$LNG['se_timzone'] = 'Zaman Dilimi';
$LNG['se_max_dm_missions'] = 'Aynı anda yapılabilecek KM Araştırma Görevi';
$LNG['se_alliance_create_min_points'] = 'İttifak kurmak için gereken min. Puan';
$LNG['se_disclaimer_address'] = 'Adres';
$LNG['se_disclaimer_phone'] = 'Telefon';
$LNG['se_disclaimer_mail'] = 'Email';
$LNG['se_disclaimer_notice'] = 'Daha fazla bilgi';

//###########################################################//

$LNG['cc_cache_clear'] = 'Önbellek temizlendi. Tüm oyuncular dosyaları yeniden yükler.';

//---------------	Chat Ayarlari	------------------------//

$LNG['ch_socket_chatid_info'] = 'Bu IP chat tanımlarını birbirinden ayırmak için kullanılır. Aynı server soketini kullanın.';
$LNG['ch_socket_port_info'] = 'Server socket port.';
$LNG['ch_socket_ip_info'] = 'Bu soketin IP adresini mesajın iletilmesi için kullanılır.';
$LNG['ch_socket_host_info'] = 'Alan Server soketi karşı tarafa bağlantı için kullanılır (Server adı boş bırakılırsa(NULL) varsayılan ad kullanılır).';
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
$LNG['fb_settings'] = 'Facebook Connect Ayarları';
$LNG['fb_active'] = 'Facebook Connect Aktive Et?';
$LNG['fb_api_key'] = 'Facebook API Key';
$LNG['fb_secrectkey'] = 'Facebook Secret Key';
$LNG['fb_info'] = 'Facebook connect, sitenize Facebook kullanıcılarını kabul etmenizi sağlayan bir arayüz standardıdır. Yapı olarak facebook-uygulamalarına benzer ama biraz daha farklıdır <br> Bunu kullanmak için Facebook üyesi olmanız gerekmektedir. Ayrıca, bir uygulama geliştirmelisiniz. Bunu <a href="%s" target="_blank"> %s </a> adresinden yapabilirsin.<br> FB Connect için, email sistemi kurulu olmalı! (SMTP Ayarları)';
$LNG['fb_curl_yes'] = '<span style="color:green">cURL Kurulu!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">cURL Kurulu Değil! Facebook App çalışması için URL kurulu olması gerekmekte!</span>';

//---------------------MODULLER------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'İttifak';
$LNG['modul_39'] = 'Savaş Simülatörü';
$LNG['modul_2'] = 'Binalar';
$LNG['modul_3'] = 'Araştırma ';
$LNG['modul_4'] = 'Üretim - Filo';
$LNG['modul_5'] = 'Bina - Savunma';
$LNG['modul_6'] = 'Arkadaş Listesi';
$LNG['modul_7'] = 'Sohbet';
$LNG['modul_8'] = 'Karanlık Madde Bankası';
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
$LNG['modul_31'] = 'Karanlık Madde Araştırması';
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
$LNG['cs_title'] = 'İstatistikler';
$LNG['cs_point_per_resources_used'] = '1 puan için gereken maden miktarı';
$LNG['cs_resources'] = 'hammadde';
$LNG['cs_users_per_block'] = 'Blok başına kullanıcı (min. 10)';
$LNG['cs_time_between_updates'] = 'Güncelleme zaman aralığı';
$LNG['cs_minutes'] = 'önce';
$LNG['cs_points_to_zero'] = '"0" Puan (istatistiklerde gözüksün mu)';
$LNG['cs_access_lvl'] = 'Yetki Seviyesi';
$LNG['cs_save_changes'] = 'Kaydet';
$LNG['cs_timeact_1'] = 'Son güncelleme:';
$LNG['cs_yes'] = 'Evet';
$LNG['cs_no'] = 'Hayır';
$LNG['cs_no_view'] = 'Adminleri listeleme';

//----------------------------------------------------------------------------//
// Oyun Indexi
$LNG['vt_head'] = 'Oyun dosyaları kontrolü';
$LNG['vt_filephp'] = 'PHP Dosyaları';
$LNG['vt_filetpl'] = 'Şablon Dosyaları';
$LNG['vt_filecss'] = 'CSS dosyaları';
$LNG['vt_filejs'] = 'Java Script dosyaları';
$LNG['vt_fileimg'] = 'Resim Dosyaları';
$LNG['vt_filehtaccess'] = 'HTACESS Dosyası';
$LNG['vt_all'] = 'Bütün Dosyalar';
$LNG['vt_fileok'] = 'Dosyalar Tamam';
$LNG['vt_filefail'] = 'Değişmiş Dosyalar';
$LNG['vt_filenew'] = 'Yeni Dosya';
$LNG['vt_fileerror'] = 'Hata';
$LNG['vt_loadfile'] = 'Dosya listesi yükleniyor';

//----------------------------------------------------------------------------//
//Zamanlanmis Gorevler
$LNG['cronName_referral'] = 'Referans Bonusu';
$LNG['cronName_statistic'] = 'İstatistikler';
$LNG['cronName_daily'] = 'Günlük Görevler';
$LNG['cronName_cleaner'] = 'Eski Veriyi Sil';
$LNG['cronName_inactive'] = 'Inaktifleri Sil';
$LNG['cronName_tracking'] = 'Global Server İstatistik Güncellemesi';
$LNG['cronName_databasedump'] = 'Database backup';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'İsim';
$LNG['cronjob_min'] = 'Dakika';
$LNG['cronjob_hours'] = 'Saat';
$LNG['cronjob_dom'] = 'Gün';
$LNG['cronjob_month'] = 'Ay';
$LNG['cronjob_dow'] = 'Hangi Gün';
$LNG['cronjob_class'] = 'sınıf';
$LNG['cronjob_nextTime'] = 'Bir Sonraki';
$LNG['cronjob_inActive'] = 'Aktif';
$LNG['cronjob_lock'] = 'Kilitli';
$LNG['cronjob_edit'] = 'Düzenle';
$LNG['cronjob_delete'] = 'Sil';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Yeni Görev Oluştur';

$LNG['cronjob_desc'] = 'Burada görev için gerekli ayar ve zamanlamalar var. Ancak bütün şartlar yerine getirilirse zamanlanmış görev çalışır.';
$LNG['cronjob_desc_name'] = 'Görev için herhangi bir isim seçiniz.';
$LNG['cronjob_desc_class'] = 'Göreci çalıştıracak class dosyası.  mesela Includes/classes/cronjobs/foo.class.php  "foo" mutlaka eklenmelli.';

$LNG['cronjob_error_name'] = 'İsim girilmedi!';
$LNG['cronjob_error_min'] = 'Dakika Girilmedi!';
$LNG['cronjob_error_hours'] = 'Saat girilmedi!';
$LNG['cronjob_error_month'] = 'Ay girilmedi!';
$LNG['cronjob_error_dow'] = 'Hangi Günler Girilmedi!';
$LNG['cronjob_error_dom'] = 'Gün Girilmedi!';
$LNG['cronjob_error_class'] = 'class girilmedi!';
$LNG['cronjob_error_filenotfound'] = 'dosya bulunamadı: ';
$LNG['cronjob_selectall'] = 'Hepsini seç';

$LNG['cronjob_lock'] = 'Kilitli';
$LNG['cronjob_is_lock'] = 'Evet';
$LNG['cronjob_is_unlock'] = 'Hayır';

$LNG['cronjob_inactive'] = 'Evet';
$LNG['cronjob_active'] = 'Hayır';

//----------------------------------------------------------------------------//
//---------------	Sil/Olustur	------------------------//
$LNG['new_creator_title'] = 'Oluştur';
$LNG['new_creator_title_u'] = 'Kullanıcı Oluştur';
$LNG['new_creator_title_p'] = 'Gezegen Oluştur';
$LNG['new_creator_title_l'] = 'Ay Oluştur';
$LNG['new_creator_coor'] = 'Koordinatlar';
$LNG['new_creator_go_back'] = '[ Menüye Geri Don ]';
$LNG['new_creator_refresh'] = '[ Yenile ]';
$LNG['uni_reg'] = 'Evren';
$LNG['user_reg'] = 'İsim';
$LNG['pass_reg'] = 'Şifre';
$LNG['pass2_reg'] = 'Şifre (tekrar)';
$LNG['email_reg'] = 'Email';
$LNG['email2_reg'] = 'Email (tekrar)';
$LNG['lang_reg'] = 'Dil';

//	Oyuncu
$LNG['new_title'] = 'Yeni Oyuncu Oluştur';
$LNG['new_user_success'] = 'Oyuncu başarı ile kaydedildi!';
$LNG['new_add_user'] = 'Yeni oyuncu ekle';
$LNG['new_range'] = 'Sıra';
$LNG['new_coord'] = 'Koordinatlar';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Şifre';
$LNG['new_name'] = 'İsim';

//	Gezegen
$LNG['po_galaxy'] = 'Galaksi';
$LNG['po_system'] = 'Sistem';
$LNG['po_planet'] = 'Gezegen';
$LNG['po_colony'] = 'Koloni';
$LNG['po_fields_max'] = 'Alan';
$LNG['po_coor_1'] = 'Koordinat';
$LNG['po_add_planet'] = 'Koloni Ekle';
$LNG['po_name_planet'] = 'Gezegen Adı';
$LNG['po_complete_all'] = 'Hata: Girilen veriler eksik yada zaten sistemde var!';
$LNG['po_complete_all2'] = 'Koordinat hatası!';
$LNG['po_complete_succes'] = 'Oyuncu başarı ile kaydedildi';

//	AY
$LNG['mo_moon_added'] = 'Ay başarıyla eklendi!';
$LNG['mo_moon_unavaible'] = 'Gezegenin mevcut ayi var zaten!';
$LNG['mo_moon_random'] = 'Rastgele';
$LNG['mo_planet_doesnt_exist'] = 'Böyle bir oyuncu yok!';
$LNG['mo_moon_name'] = 'Ay ismi';
$LNG['mo_moon'] = 'Ay';
$LNG['mo_diameter'] = 'Genişlik';
$LNG['mo_fields_avaibles'] = 'Alan';
$LNG['po_add_moon'] = 'Ay Ekle';
//###########################################################//
//---------------	Hesabi Duzenle	------------------------//
// Menu
$LNG['ad_forgiven_id'] = 'Mutlaka ID girmelsiniz!';
$LNG['ad_back_to_menu'] = 'Ana Menüye Don';
$LNG['ad_editor_title'] = 'Düzenleme Menüsü';
$LNG['ad_editor_buildings'] = 'Binalar';
$LNG['ad_editor_ships'] = 'Gemiler';
$LNG['ad_editor_defenses'] = 'Savunma';
$LNG['ad_editor_researchs'] = 'Araştırma';
$LNG['ad_editor_officers'] = 'Subaylar';
$LNG['ad_editor_personal'] = 'Üye Düzenle';
$LNG['ad_editor_planets'] = 'Gezegen & AY';
$LNG['ad_editor_resources'] = 'Hammadde';
$LNG['ad_editor_alliances'] = 'İttifak';
$LNG['ad_editor_authlevels'] = 'İzinler';

$LNG['ad_add_not_exist'] = 'Böyle bir ID yok!';

//	Araştırma
$LNG['ad_add_tech_success'] = 'Araştırma başarıyla eklendi!';
$LNG['ad_delete_tech_success'] = 'Araştırma başarıyla silindi!';
$LNG['ad_research_title'] = 'Araştırma';
$LNG['ad_research'] = 'Araştırma Tekniği';

//	Subaylar
$LNG['ad_offi_title'] = 'Subaylar';
$LNG['ad_offi'] = 'Subay';
$LNG['ad_add_offi_success'] = 'Subaylar başarıyla eklendi!';
$LNG['ad_delete_offi_success'] = 'Subaylar başarıyla silindi!';

//	Hammadde & KM
$LNG['ad_add_res_sucess'] = 'Kaynaklar başarıyla eklendi!';
$LNG['ad_delete_res_sucess'] = 'Kaynaklar başarıyla silindi!';
$LNG['ad_main_title'] = 'Kaynaklar ve Teknolojiler';

//	Gemiler
$LNG['ad_ships_title'] = 'Gemiler';
$LNG['ad_ships'] = 'Gemi Adı';
$LNG['ad_add_ships_sucess'] = 'Gemi sayısı başarıyla güncellendi!';
$LNG['ad_delete_ships_sucess'] = 'Gemi sayısı başarıyla güncellendi!';

//	Savunma
$LNG['ad_defenses_title'] = 'Savunma';
$LNG['ad_defenses'] = 'Savunma Ünitesi';
$LNG['ad_add_defenses_success'] = 'Savunma üniteleri başarıyla güncellendi!';
$LNG['ad_delete_defenses_success'] = 'Savunma üniteleri başarıyla güncellendi!';

//	Binalar
$LNG['ad_buildings_title'] = 'Binalar';
$LNG['ad_buildings'] = 'Bina';
$LNG['ad_planet_id'] = 'Gezegen yada AY ID';
$LNG['ad_levels'] = 'Kademe';
$LNG['ad_count'] = 'Kademe/Miktar';
$LNG['ad_add_build_success'] = 'Binalar başarıyla güncellendi!!';
$LNG['ad_delete_build_success'] = 'Binalar başarıyla güncellendi!';

// Kisisel Bilgiler
$LNG['ad_personal_title'] = 'Üye Düzenle';
$LNG['ad_personal_name'] = 'İsim';
$LNG['ad_personal_email'] = 'Email';
$LNG['ad_personal_email2'] = 'Email (tekrar)';
$LNG['ad_personal_pass'] = 'Şifre';
$LNG['ad_personal_succes'] = 'Ayarlar Kaydedildi';
$LNG['ad_personal_vacat'] = 'Tatil Modu';

//	İttifak
$LNG['ad_ally_title'] = 'İttifak Düzenle';
$LNG['ad_ally_change_id'] = 'İttifak ID değiştir';
$LNG['ad_ally_name'] = 'İttifak Adı';
$LNG['ad_ally_tag'] = 'İttifak Tag';
$LNG['ad_ally_text1'] = 'Herkese Açık Metin';
$LNG['ad_ally_text2'] = 'İttifak içi Metin';
$LNG['ad_ally_text3'] = 'Başvuru Metni';
$LNG['ad_ally_delete'] = 'İttifağı Sil';
$LNG['ad_ally_delete_u'] = 'Üye Sil';
$LNG['ad_ally_user_id'] = '(ID Giriniz)';
$LNG['ad_ally_succes'] = 'Başarıyla Tamamlandı';
$LNG['ad_ally_not_exist3'] = 'Bu kullanıcı bu ittifakta değil';
$LNG['ad_ally_not_exist'] = 'Böyle bir ittifak yok!';
$LNG['ad_ally_not_exist2'] = 'Böyle bir üye yok!';

//	Gezegen & AY
$LNG['ad_pla_title'] = 'Gezegen ve Aylar';
$LNG['ad_pla_edit_name'] = 'İsim';
$LNG['ad_pla_change_id'] = 'Gezegen ID değiştir';
$LNG['ad_pla_edit_diameter'] = 'Genişlik Değiştir';
$LNG['ad_pla_edit_fields'] = 'Alanı Değiştir';
$LNG['ad_pla_delete_b'] = 'Bütün binaları sil';
$LNG['ad_pla_delete_s'] = 'Bütün gemileri sil';
$LNG['ad_pla_delete_d'] = 'Bütün savunmayı sil';
$LNG['ad_pla_delete_hd'] = 'Tersane üretim listesini sil';
$LNG['ad_pla_delete_cb'] = 'İnşaa üretim listesini sil';
$LNG['ad_pla_delete_planet'] = 'Gezegeni sil';
$LNG['ad_pla_title_a'] = 'Gezegende ay varsa, ismi değiştirelebilsin mi';
$LNG['ad_pla_title_l'] = 'Eğer gezegende ay varsa, mevcut gezegenle beraber ay da taşınır';
$LNG['ad_pla_change_p'] = 'Koordinatlar';
$LNG['ad_pla_change_pp'] = 'Koordinatları değiştirmek için tıklayınız';
$LNG['ad_pla_succes'] = 'Değişiklikler başarıyla tamamlandı';
$LNG['ad_pla_error_planets'] = 'Ayların koordinatları tek başına değişmez';
$LNG['ad_pla_error_user'] = 'Böyle bir oyuncu yok!';
$LNG['ad_pla_error_planets2'] = 'Böyle bir gezegen yok';
$LNG['ad_pla_error_planets3'] = 'Koordinatlarda mevcut gezegen var!';
$LNG['ad_pla_error_planets4'] = 'Eğer gezegende ay varsa modifiye edemezsiniz!';
$LNG['ad_pla_error_planets5'] = 'Aynı koordinatlarda başka gezegen var';
$LNG['ad_pla_delete_planet_s'] = 'Gezegen başarı ile silindi';

//###########################################################//
//---------------	Ceza/Ban Paneli	------------------------//
$LNG['bo_the_player'] = 'Oyuncu ';
$LNG['bo_the_player2'] = 'Oyuncu';
$LNG['bo_banned'] = ' Başarıyla Banlandı';
$LNG['bo_unbanned'] = ' Ban/Ceza Başarıyla kaldırıldı';  //[Sperre aufgehoben?]
$LNG['bo_username'] = 'Oyuncu İsmi';
$LNG['bo_vacaations'] = 'Tatil Modu';
$LNG['bo_reason'] = 'Ban/Ceza Nedeni';
$LNG['bo_time'] = 'Ispat';
$LNG['bo_vacation_mode'] = 'Tatil Modu';
$LNG['bo_ban_player'] = 'Ceza Ver/Kaldır';
$LNG['bo_unban_player'] = 'Cezalı Listesi';
$LNG['bo_user_doesnt_exist'] = 'Böyle bir oyuncu yok!';
$LNG['bo_user_select'] = 'Seç ...';
$LNG['bo_select_title'] = 'İsim Seçiniz.... ';
$LNG['bo_suspended_panel'] = 'Cezalılar';
$LNG['bo_bbb_go_back'] = '[Geri]';
$LNG['bo_bbb_go_act'] = '[Yenile]';
$LNG['bo_permanent'] = 'Hesabı Kapat';
$LNG['bo_bbb_title_1'] = 'Ceza Sistemi';
$LNG['bo_bbb_title_2'] = 'Bitiş Tarihi';
$LNG['bo_bbb_title_3'] = 'Ceza Sistemi • Bu oyuncu kilitli';
$LNG['bo_bbb_title_4'] = '';
$LNG['bo_bbb_title_5'] = 'Kilitli';
$LNG['bo_bbb_title_6'] = 'Son güncelleme tarihi';
$LNG['bo_characters_1'] = 'Kalan Karakter';
$LNG['bo_characters_suus'] = 'Kapalı';
$LNG['bo_order_username'] = '[Isme göre sırala]';
$LNG['bo_order_id'] = '[ID ye göre sırala]';
$LNG['bo_order_banned'] = '[Cezalıları sırala]';
$LNG['bo_total_users'] = 'Toplam Oyuncu : ';
$LNG['bo_total_banneds'] = 'Cezalı Oyuncu : ';
$LNG['bo_ban'] = 'Banla';
$LNG['bo_unban'] = 'Bani Kaldır';
//###########################################################//
//----------------------------------------------------------------------------//
// Genel Hediye/Dagit
$LNG['ga_success'] = 'Başarıyla hesaplara eklendi!';
$LNG['ga_selectplanettype'] = 'Gezegen Seçiniz!';
$LNG['ga_definetarget'] = 'Gönderilecekler';
$LNG['ga_planettypes'] = 'Gezegen Türü';
$LNG['ga_homecoordinates'] = 'Sadece Ana gezegenlere';
$LNG['ga_no_inactives'] = 'Sadece aktif oyuncular<br>(i)(I) Inaktif oyunculara gönderme';

//----------------------------------------------------------------------------//
// Online
//----------------------------------------------------------------------------//

//----------------------------------------------------------------------------//
//Destek Bileti
//----------------------------------------------------------------------------//

//----------------------------------------------------------------------------//
//Oyuncu Aktiviteleri
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Oyuncu İsmi';
$LNG['ap_datum'] = 'Tarih';
$LNG['ap_email'] = 'Email';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Aktif Et';
$LNG['ap_status'] = 'Durum';
$LNG['ap_del'] = 'Sil';
$LNG['ap_sicher'] = 'Emin misiniz?';
$LNG['ap_entfernen'] = 'Silinecek!';
$LNG['ap_insgesamt'] = 'Genel';
$LNG['ap_nicht_aktivierte'] = 'Oyuncu tarafından onaylanmadı';
$LNG['ap_nicht_aktivierte_user'] = 'Oyuncu aktif edilmedi';
//----------------------------------------------------------------------------//
//	Filo Hareketleri
$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = "Görev";
$LNG['ff_starttime'] = "Başlangıç Zamanı";
$LNG['ff_ships'] = "Gemiler";
$LNG['ff_startuser'] = "Gönderen";
$LNG['ff_startplanet'] = "Başlangıç Koordinatı";
$LNG['ff_arrivaltime'] = "Varış Zamanı";
$LNG['ff_targetuser'] = "Hedef";
$LNG['ff_targetplanet'] = "Hedef Gezegen";
$LNG['ff_endtime'] = "Geri Dönüş Zamanı";
$LNG['ff_holdtime'] = "Durma Zamanı";
$LNG['ff_del'] = "Sil";
$LNG['ff_lock'] = "Blockla";
$LNG['ff_unlock'] = "Blogu Kaldır";
$LNG['ff_no_fleets'] = "Mevcut filo hareketi yok";

//###########################################################//
// Duyurular
$LNG['nws_news'] = 'Duyurular';
$LNG['nws_head_create'] = 'Yeni Duyuru Oluştur';
$LNG['nws_head_edit'] = 'Şu an %s adlı duyurudasınız';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Başlık';
$LNG['nws_date'] = 'Tarih';
$LNG['nws_from'] = 'Gönderen';
$LNG['nws_del'] = 'Sil';
$LNG['nws_confirm'] = '%s başlıklı mesajı silmek istediğinize emin misiniz?';
$LNG['nws_create'] = 'Yeni Duyuru Oluştur';
$LNG['nws_total'] = 'Toplam %d duyuru mevcut';
$LNG['nws_content'] = 'İçerik';
//###########################################################//

//---------------	Gelismis Arama	------------------------//
$LNG['se_no_data'] = "Veri bulunamadı";
$LNG['se_intro'] = 'Aramak istediğiniz kelime(opsiyonel)';
$LNG['se_users'] = 'Üyeler';
$LNG['se_planets'] = 'Gezegen';
$LNG['se_moons'] = 'Ay';
$LNG['se_allys'] = 'İttifak';
$LNG['se_suspended'] = 'Cezalı';
$LNG['se_vacations'] = 'Tatil';
$LNG['se_authlevels'] = 'Yönetici';
$LNG['se_inactives'] = 'Inaktif';
$LNG['se_planets_act'] = 'Actif Gezegen';
$LNG['se_type_typee'] = 'Tür';
$LNG['se_type_all'] = 'Normal Arama';
$LNG['se_type_exact'] = 'Tam metin Arama';
$LNG['se_type_last'] = 'ile başlayan';
$LNG['se_type_first'] = 'metin içinde bulunan';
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
$LNG['se_ban'] = 'Cezalı?';
$LNG['se_vacat'] = 'Tatil Modu?';
$LNG['se_ban_reason'] = 'Ceza Nedeni';
$LNG['se_ban_time'] = 'suspended';
$LNG['se_ban_limit'] = 'Up';
$LNG['se_ban_author'] = 'Cezayı Veren';
$LNG['se_search_title'] = 'Gelişmiş Arama';
$LNG['se_order_list_now'] = 'Sırala';
$LNG['se_input_name'] = 'İsim';
$LNG['se_input_g'] = 'Galaksi';
$LNG['se_input_s'] = 'Sistem';
$LNG['se_input_p'] = 'Gezegen';
$LNG['se_input_inacti'] = 'Inaktiflik';
$LNG['se_input_submit'] = 'Sırala';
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
$LNG['se_input_members2'] = 'Üyeler';
$LNG['se_input_have_moon'] = 'Ay varmı?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Şu anda ';
$LNG['se_input_inact'] = 'inaktif/ler';
$LNG['se_input_susss'] = 'Cezalı';
$LNG['se_input_admm'] = 'admin/en';
$LNG['se_input_allyy'] = 'İttifak/lar';
$LNG['se_input_planett'] = 'Gezegen/ler';
$LNG['se_input_moonn'] = 'Ay/lar';
$LNG['se_input_userss'] = 'Kullanıcı/lar';
$LNG['se_input_vacatii'] = 'oyuncu/lar tatilde';
$LNG['se_input_connect'] = 'oyuncu/lar online';
$LNG['se_input_act_pla'] = 'gezegen/ler Actif';
$LNG['se_filter_title'] = 'Filtrele';
$LNG['se_search_in'] = 'Ara';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limit';
$LNG['se_pagees'] = 'Sayfa';
$LNG['se_time_of_page'] = 'Page created in';
$LNG['se_expand'] = 'Genişlet';
$LNG['se_contrac'] = 'Geri Al';
$LNG['se__next'] = 'Sonraki';
$LNG['se__before'] = 'Önceki';
$LNG['se_search_info'] = 'Ara';
$LNG['se_asc_desc'] = 'ART / AZA';
$LNG['se_search_order'] = 'Sırala';
$LNG['se_search_edit'] = 'Düzenle';
$LNG['se_delete_succes_p'] = 'Başarıyla silindi';
$LNG['se_confirm_planet'] = 'Seçilen gezegen (ana gezegen olsun olmasın) tamamen silinecek. Emin misiniz?. Gezegen Adı:';
//----------------------------------------------------------------------------//
//----------------------------------------------------------------------------//
//---------------	MD5 Kodlama	------------------------//
$LNG['et_md5_encripter'] = 'MD5 Kodlama';
$LNG['et_pass'] = 'Şifre (eğer girmek isterseniz)';
$LNG['et_result'] = 'Kodlama sonucu';
$LNG['et_encript'] = 'Kod oluştur';
//----------------------------------------------------------------------------//
//---------------	   Mesajlar  	------------------------//
$LNG['ml_message_list'] = 'Mesaj listesi';
$LNG['ml_type_submit'] = 'Tamam';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Kimden';
$LNG['ml_receiver'] = 'Kime';
$LNG['ml_date'] = 'Tarih';
$LNG['ml_type'] = 'Mesaj Türü';
$LNG['ml_subject'] = 'Konu';
$LNG['ml_date_range'] = 'Periyot';
$LNG['ml_page'] = 'Sayfa';
//###########################################################//

// SQL-Dumper
$LNG['du_header'] = 'Veritabanı Yedekle';
$LNG['du_submit'] = 'Tamam';
$LNG['du_select_all_tables'] = 'Bütün Tablolar';
$LNG['du_choose_tables'] = 'Tablo Seç';
$LNG['du_success'] = 'Başarıyla yedeklendi! Dosya Adı: %s';
$LNG['du_not_tables_selected'] = 'Lütfen yedeklemek istediğiniz tabloyu seçiniz!';
//----------------------------------------------------------------------------//
//---------------	Genel Mesaj	------------------------//
$LNG['ma_message_sended'] = 'Your message has been sent!';
$LNG['ma_subject_needed'] = 'You must add the subject!';
$LNG['ma_send_global_message'] = 'Genel Mesaj Gönder';
$LNG['ma_subject'] = 'Konu';
$LNG['ma_characters'] = 'karakter';
$LNG['ma_none'] = 'Genel Duyuru';
$LNG['ma_message'] = 'Mesaj';
$LNG['ma_mode'] = 'İletişim Metodu';
$LNG['ma_all'] = 'Hepsi';
$LNG['ma_modes'] = $array = [
    "Game"      => "Game",
    "Mail"      => "Mail",
    "Game&Mail" => "Game&Mail"];
//###########################################################//
//---------------	Moderator Ayarlari	------------------------//
//	Izinler
$LNG['mod_title'] = 'Admin Yetkileri';
$LNG['mod_range'] = 'Yetki Düzeyi';
$LNG['mod_power_view'] = 'Gözlem Yetkisi';
$LNG['mod_power_edit'] = 'Yetkiyi Düzenle';
$LNG['mod_power_config'] = 'Ayar Yetkileri';
$LNG['mod_power_tools'] = 'Araçlarla ilgili yetkiler';
$LNG['mod_power_loog'] = 'Log Yetkileri';

//	Yetki Seviyeleri
$LNG['ad_authlevel_title'] = 'Yetkiler';
$LNG['ad_authlevel_name'] = 'İsim';
$LNG['ad_authlevel_auth'] = 'Yetki';
$LNG['ad_authlevel_succes'] = 'Yetki seviyesi başarıyla değiştirildi';
$LNG['ad_authlevel_error'] = 'Bu yetki sizde var zaten!';
$LNG['ad_authlevel_error_2'] = 'Sadece tek üye seçiniz!';
$LNG['ad_authlevel_error_3'] = 'Oyunun sahibini buradan değiştirebilirsiniz!';
$LNG['ad_authlevel_insert_id'] = 'Enter ID manually (optional)';
$LNG['ad_authlevel_aa'] = '[Adminleri listele]';
$LNG['ad_authlevel_oo'] = '[Operatorleri listele]';
$LNG['ad_authlevel_mm'] = '[Moderatorleri listele]';
$LNG['ad_authlevel_jj'] = '[Oyuncuları listele]';
$LNG['ad_authlevel_tt'] = '[Hepsini Listele]';

//###########################################################//

//---------------	Hata Listesi	------------------------//
$LNG['er_errors'] = 'Hatalar';
$LNG['er_error_list'] = 'Hata Listesi';
$LNG['er_dlte_all'] = 'Hepsini Sil';
$LNG['er_type'] = 'Tür';
$LNG['er_data'] = 'Tarih';
//###########################################################//

//---------------	Oyuncu Listesi	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Silmek istediğinize emin misiniz?';
//###########################################################//

//---------------	Evreni Yeniden Baslat	------------------------//
$LNG['re_reset_universe'] = 'Ayarları Sıfırla';
$LNG['re_player_and_planets'] = 'Oyuncu ve Gezegenler';
$LNG['re_reset_player'] = 'Bütün oyuncuları sil';
$LNG['re_reset_planets'] = 'Bütün Gezegenleri sil';
$LNG['re_reset_universe_confirmation'] = 'OK dedikten sonra veritabanindan tablolar hariç bütün veriler silinecek. Bunu yaptıktan sonra geri alma şansınız yok. Sadece eğer elinizde veritabaninin yedeği varsa onu tekrar yükleyebilirsiniz!';
$LNG['re_defenses_and_ships'] = 'Savunma ve Tersane';
$LNG['re_defenses'] = 'Savunmaları sil';
$LNG['re_ships'] = 'Filoları sil';
$LNG['re_reset_hangar'] = 'Üretim emri verilen(listedeki) gemi ve savunmaları sil';
$LNG['re_buldings'] = 'Binalar';
$LNG['re_buildings_pl'] = 'Binaları Sil';
$LNG['re_buildings_lu'] = 'Ay binalarını sil';
$LNG['re_reset_buldings'] = 'İnşaa emri verilen binaları sil';
$LNG['re_inve_ofis'] = 'Araştırma ve Subaylar';
$LNG['re_ofici'] = 'Subayları Sil';
$LNG['re_investigations'] = 'Araştırmaları Sil';
$LNG['re_reset_invest'] = 'Araştırma listesini sil';
$LNG['re_resources'] = 'Kaynaklar';
$LNG['re_resources_dark'] = 'Karanlık Madde Sil';
$LNG['re_resources_met_cry'] = 'Hammaddeler sil (Metal/Kristal/Deuterium)';
$LNG['re_general'] = 'Genel';
$LNG['re_reset_moons'] = 'Bütün Ayları Sil';
$LNG['re_reset_notes'] = 'Bütün Notları Sil';
$LNG['re_reset_rw'] = 'Bütün Savaş Raporlarını Sil';
$LNG['re_reset_buddies'] = 'Arkadaş Listelerini Sil';
$LNG['re_reset_allys'] = 'İttifak Listelerini Sil';
$LNG['re_reset_fleets'] = 'Havadaki bütün filoları sil';
$LNG['re_reset_errors'] = 'Bütün Hata Mesajlarını Sil';
$LNG['re_reset_banned'] = 'Ban/Cezaları Sil';
$LNG['re_reset_messages'] = 'Bütün Mesajları Sil';
$LNG['re_reset_statpoints'] = 'İstatistikleri Sil';
$LNG['re_reset_all'] = 'BÜTÜN EVRENİ SIFIRLA(Hepsi)';
$LNG['re_reset_excess'] = 'İşlem başarıyla tamamlandı!';
//###########################################################//

// Multi IP
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Oyuncu';
$LNG['mip_known'] = 'Onay?';

// Admin Log
$LNG['log_log'] = 'Kayıt';
$LNG['log_menu'] = 'Kayıt Menüsü';
$LNG['log_admin'] = 'Administrator';
$LNG['log_time'] = 'Tarih';
$LNG['log_target_user'] = 'Değişiklik Olan';
$LNG['log_target_planet'] = 'Değişiklik Olan';
$LNG['log_target_universe'] = 'Değişiklik Olan';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Bak';
$LNG['log_info'] = 'Bilgi';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Önce';
$LNG['log_new'] = 'Sonra';
$LNG['log_player'] = 'Değişiklik yapılan oyuncu';
$LNG['log_planet'] = 'Değişiklik yapılan gezegen';
$LNG['log_settings'] = 'Değişiklik yapılan ayar';
$LNG['log_cat'] = 'Kategori seçiniz:';
$LNG['log_no_data'] = 'Herhangi bir kayıt yok!';
$LNG['log_ssettings'] = 'Oyun Ayarları';
$LNG['log_usettings'] = 'Evren Ayarları';
$LNG['log_statsettings'] = 'İstatistik Ayarları';
$LNG['log_chatsettings'] = 'Chat Ayarları';
$LNG['log_uni_short'] = 'Evren';
$LNG['log_universe'] = 'Evren';
$LNG['log_present'] = 'Genel Dağıtım';
$LNG['log_disclamersettings'] = 'İletişim';

//###########################################################//
//---------------	Ana Sayfa	------------------------//
$LNG['ow_title'] = 'ultimateXnova - En yeni geliştirilmiş uzay strateji Oyunu!';
$LNG['ow_donate'] = 'Kodu Geliştirenlere Bağış';
$LNG['ow_welcome_text'] = 'En populer online MMORPG oyununa hoşgeldiniz!';
$LNG['ow_overview'] = 'Kontrol';
$LNG['ow_support'] = 'Destek';
$LNG['ow_credits'] = 'Katkıda Bulunanlar';
$LNG['ow_forum'] = 'Forum';
$LNG['ow_proyect_leader'] = 'Proje Lideri';
$LNG['ow_translator'] = 'Çeviri';
$LNG['ow_special_thanks'] = 'Özel Teşekkür';
$LNG['ow_file_detected'] = ' %s adlı dosya saptandı. Güvenlik nedeniyle dosyayı silin yada adını değiştirin';
$LNG['ow_config_file_writable'] = 'config.php şu an yazılabilir, düzenlenebilir yada silinebilir!Lütfen 440 moduna getiriniz (salt okunur).';
$LNG['ow_database_errors'] = 'Veritabaninda hatalar mevcut. <a href="ErrorPage.php">Hataları Göster</a>';
$LNG['ow_smtp_errors'] = 'SMTP ayarları kontrol ediliyor! -Şu an mail gönderemezsiniz!';
$LNG['ow_dir_not_writable'] = '/%s klasörüne yazılamaz!';
$LNG['ow_none'] = 'Mevcut Uyarı Yok';
$LNG['ow_news'] = 'Son Haberler';
$LNG['ow_updates'] = 'Son Güncellemeler';
$LNG['ow_developers'] = 'Kod Geliştiricileri';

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
$LNG['ac_user_id_required'] = 'Bir oyuncu seçmelisiniz!';
$LNG['ac_select_one_id'] = 'Sadece bir oyuncu seçiniz!';
$LNG['ac_no_character'] = 'Sadece rakam girebilirsiniz!';
$LNG['ac_select_id_num'] = 'Manuel olarak ID gir (opsiyonel)';
$LNG['ac_select_username'] = 'Oyuncu Seç';
$LNG['ac_username_doesnt'] = 'Böyle bir oyuncu yok!';
$LNG['ac_title'] = 'Hesap Bilgileri';
$LNG['ac_title_entry'] = 'Detaylar';
$LNG['ac_more'] = '(daha fazlası)';
$LNG['ac_no_ally'] = 'İttifak Yok';
$LNG['ac_moon'] = 'Ay';
$LNG['ac_enter_user_id'] = 'Oyuncu seçiniz';
$LNG['ac_minimize_maximize'] = 'Minimize/Maximize';
$LNG['ac_account_data'] = 'Hesap Bilgileri';
$LNG['ac_name'] = 'İsim';
$LNG['ac_checkip_title'] = 'IP adresini kontrol et';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Kalıcı Email';
$LNG['ac_auth_level'] = 'Seviye';
$LNG['ac_on_vacation'] = 'Tatil?';
$LNG['ac_banned'] = 'ceza?';
$LNG['ac_alliance'] = 'ittifak';
$LNG['ac_reg_ip'] = 'IP kaydı';
$LNG['ac_last_ip'] = 'Son bağlandığı IP';
$LNG['ac_home_planet_id'] = 'Ana Gezegen ID';
$LNG['ac_home_planet_coord'] = 'Ana gezegen koordinatları';
$LNG['ac_user_system'] = 'Oyuncu Sistemi';
$LNG['ac_detailed_planet_moon_info'] = 'Gezegen ve Ay detayları';
$LNG['ac_id_names_coords'] = 'ID, İsim ve Koordinatlar';
$LNG['ac_coords'] = 'Koordinatlar';
$LNG['ac_diameter'] = 'Genişlik';
$LNG['ac_fields'] = 'Alan';
$LNG['ac_temperature'] = 'Sıcaklık';
$LNG['ac_officers_research'] = 'Araştırma';
$LNG['ac_recent_destroyed_planets'] = 'Son zamalarda yokedilmiş gezegen';
$LNG['ac_no_moons'] = 'Bu oyuncunun AY yok';
$LNG['ac_total_points'] = 'Toplam : ';
$LNG['ac_points_count'] = 'Puan | Hesap';
$LNG['ac_ranking'] = 'Sıralama';
$LNG['ac_see_ranking'] = 'İstatistiklere Bakınız';
$LNG['ac_ally_ranking'] = 'İttifak istatistikkleri';
$LNG['ac_user_ranking'] = 'Oyuncu İstatistikleri';
$LNG['ac_register_time'] = 'Kayıt Tarihi';
$LNG['ac_register_ally_time'] = 'İttifak oluşturma tarihi';
$LNG['ac_act_time'] = 'Son aktivite';
$LNG['ac_info_ally'] = 'İttifak Bilgileri';
$LNG['ac_leader'] = 'Kurucu';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'İsim';
$LNG['ac_ext_text'] = 'Herkeze Açık Metin';
$LNG['ac_int_text'] = 'İttifak İçi Metin';
$LNG['ac_sol_text'] = 'Başvuru Metni';
$LNG['ac_image'] = 'İttifak Logosu';
$LNG['ac_ally_web'] = 'Anlaşma';
$LNG['ac_total_members'] = 'Üye Sayısı';
$LNG['ac_no_text_ext'] = 'İttifak, herkeze açık metin girmemiş';
$LNG['ac_no_text_int'] = 'ittifak, ittifak içi metin girmemiş';
$LNG['ac_no_text_sol'] = 'İttifak, başvuru metni girmemiş';
$LNG['ac_no_img'] = 'İttifağın logosu yok';
$LNG['ac_no_web'] = 'İttifağın web sayfasi yok';
$LNG['ac_view_image'] = 'Logoyu yeni pencerede gör';
$LNG['ac_view_image2'] = 'logoyu gör';
$LNG['ac_view_text_ext'] = 'Herkeze açık metni göster';
$LNG['ac_view_text_int'] = 'İttifak içi metni göster';
$LNG['ac_view_text_sol'] = 'Başvuru metnini göster';
$LNG['ac_moons_no'] = '(AY YOK)';
$LNG['ac_urlnow'] = 'URL:';
$LNG['ac_time_destroyed'] = 'Yokedilen toplam';
$LNG['ac_is_not_destroyed'] = '(Son zamanlarda yokedilmeis gezegen yok)';
$LNG['ac_no_alliance'] = '(İTTİFAK YOK)';
$LNG['ac_ali_text_11'] = 'Herkese açık metin';
$LNG['ac_ali_text_22'] = 'ittifak içi metin';
$LNG['ac_ali_text_33'] = 'Başvuru metni';
$LNG['ac_ali_logo_11'] = 'İttifak Logoso';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Cezaları Gör';
$LNG['ac_suspended_time'] = 'Cezalı';
$LNG['ac_suspended_longer'] = 'Bitiş';
$LNG['ac_suspended_reason'] = 'Nedeni';
$LNG['ac_suspended_autor'] = 'Cezayı Veren';
$LNG['ac_note_k'] = '<table><tr><th width=10%>T+</th><th>Trilyondan fazla</th></tr><tr><th width=10%>T</th><th>1 Trilyon Civarı</th></tr><tr><th width=10%>B</th><th>Aşağı Yukarı 1 Milyar</th></tr><tr><th width=10%>M</th><th>Aşağı Yukarı 1 Milyon </th></tr><tr><th width=10%>K</th><th>Aşağı Yukarı 1000</th></tr></table>';
$LNG['ac_leyend'] = '[ Bilgiler ]';
$LNG['ac_no_rank_level'] = 'Bilgiyi görmek için yeterli yetkiniz yok';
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
$LNG['se_search_banned_3'] = "Bitiş";
$LNG['se_search_banned_4'] = "Sebep";
$LNG['se_search_banned_5'] = "Cezayı Veren";

// İttifak Tablosu
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'İsim';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Administrator";
$LNG['se_search_alliance_4'] = "Oluşturma Tarihi";
$LNG['se_search_alliance_5'] = "Üye Sayısı";
//###########################################################//

// Hizli Duzenle

$LNG['qe_send'] = 'Gönder';
$LNG['qe_reset'] = 'Yeniden Başlat';
$LNG['qe_build'] = 'Binalar';
$LNG['qe_tech'] = 'Araştırma';
$LNG['qe_officers'] = 'Subaylar';
$LNG['qe_fleet'] = 'Filo';
$LNG['qe_defensive'] = 'Savunma';
$LNG['qe_resources'] = 'Kaynaklar';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Kullanıcı adı';
$LNG['qe_planetname'] = 'Gezegen';
$LNG['qe_level'] = 'Kademe';
$LNG['qe_count'] = 'Uygun';
$LNG['qe_input'] = 'Düzenle';
$LNG['qe_edit_planet_sucess'] = 'Gezegen %s [%d:%d:%d] başarıyla düzenlendi!';
$LNG['qe_edit_player_sucess'] = 'Oyuncu %s (ID: %d) başarıyla düzenlendi!';
$LNG['qe_info'] = 'Bilgi';
$LNG['qe_owner'] = 'Oyuncu';
$LNG['qe_fields'] = 'Alan';
$LNG['qe_password'] = 'Şifre';
$LNG['qe_coords'] = 'Koordinatlar';
$LNG['qe_hpcoords'] = 'Ana Gezegen';
$LNG['qe_temp'] = 'Sıcaklık';
$LNG['qe_change'] = 'Değiştir';
$LNG['qe_authattack'] = 'Admin koruması';
$LNG['qe_submit'] = 'Gönder';
$LNG['qe_resetr'] = 'Sıfırla';
$LNG['qe_allowmulti'] = 'Multi IP ye izin ver';
$LNG['qe_name'] = 'Birim';
$LNG['qe_debris'] = "Enkaz";
$LNG['qe_err_planet_not_found'] = "Gezegen bulunamadı, hatalı gezegen ID.";
$LNG['qe_err_user_not_found'] = "Gezegen (ID: %s) hiçbir kullanıcıya ait değil, veritabanından kaldırmayı değerlendirin.";

// MOD Kontrolu

$LNG['mvc_title'] = 'Başlık';
$LNG['mvc_author'] = 'Yapan';
$LNG['mvc_version'] = 'Versiyon';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'Yeni güncelleme var!';
$LNG['mvc_update_no'] = 'Mod güncellendi!';
$LNG['mvc_update_version'] = 'Güncel';
$LNG['mvc_update_date'] = 'Güncelleme tarihi';
$LNG['mvc_announcement'] = 'Duyurular';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Açıklama';

// Ana Evren
$LNG['uvs_id'] = 'Evren ismi';
$LNG['uvs_name'] = 'İsim';
$LNG['uvs_speeds'] = 'Hız Faktorleri (G/F/R/E)'; // (Oyun/Filo/Hammadde/Keşif)
$LNG['uvs_speeds_full'] = 'Hız Faktorleri (Game/Fleet/Resource/Expedition)';// (Oyun/Filo/Hammadde/Keşif)
$LNG['uvs_players'] = 'Oyuncular';
$LNG['uvs_inactive'] = 'Inaktif';
$LNG['uvs_open'] = 'Durum';
$LNG['uvs_export'] = 'Export';
$LNG['uvs_delete'] = 'Sil';
$LNG['uvs_actions'] = 'Aksiyon';
$LNG['uvs_on'] = 'Açık';
$LNG['uvs_off'] = 'kapalı';
$LNG['uvs_new'] = 'Evren ekle';
$LNG['uvs_planets'] = 'Gezegenler';
$LNG['uvs_upload'] = 'Upload';
$LNG['uvs_error'] = 'Hata: Dosya yüklenemedi';
$LNG['uvs_reload'] = 'Yeniden yükleniyor.. ';
$LNG['uvs_back'] = 'Geri';

// Guncelleme
$LNG['up_weiter'] = 'Sonraki';
$LNG['up_kein_update'] = 'Yeni güncelleme yok';
$LNG['up_ok_update'] = 'Güncellendi';
$LNG['up_error_update'] = 'Hata - Dosya yüklemek mümkün değil';
$LNG['up_delete_file'] = 'Başarıyla silindi';
$LNG['up_error_delete_file'] = 'Hata - Dosya silmek mümkün değil';
$LNG['up_update_ok_rev'] = 'Bir sonraki sürüme kadar güncellendi :';
$LNG['up_download_patch_files'] = 'Yamayi indir';
$LNG['up_aktuelle_updates'] = 'Güncel updateler';
$LNG['up_momentane_version'] = 'Güncel versiyon';
$LNG['up_alte_updates'] = 'Eski updateler';
$LNG['up_revision'] = 'Revizyon';
$LNG['up_add'] = 'Eklendi:';
$LNG['up_edit'] = 'Düzenlendi:';
$LNG['up_del'] = 'Silindi:';
$LNG['up_submit'] = 'Gönder';
$LNG['up_version'] = 'Versiyon';
$LNG['up_chmod_error'] = "Dosyayı değiştirme yetkisi yok : \n\n";
$LNG['up_need_curl'] = 'Hata: CURL girilmemiş.<br> ultimateXnova güncellemeleri için cURL girmelisiniz';
$LNG['up_no_xml_ext'] = 'Hata: XML Parser girilmemiş.<br>ultimateXnova server otomatik bakım için XML Parser girmelisiniz.';
$LNG['up_offline'] = 'Sunucuyla bağlantı kurulamadı';

$LNG['theme_orange'] = 'Turuncu';
$LNG['theme_amber'] = 'Kehribar';
$LNG['theme_red'] = 'Kırmızı';
$LNG['theme_pink'] = 'Pembe';
$LNG['theme_violet'] = 'Mor';
$LNG['theme_blue'] = 'Mavi';
$LNG['theme_cyan'] = 'Camgöbeği';
$LNG['theme_teal'] = 'Türküaz';
$LNG['theme_green'] = 'Yeşil';
$LNG['theme_lime'] = 'Limon yeşili';
$LNG['theme_adm_menu'] = 'Tasarım ve renkler';
$LNG['theme_adm_title'] = 'Tasarım ve renkler';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Ana renk';
$LNG['theme_adm_custom'] = 'Özel renk (seçici)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Oyuncular';
$LNG['theme_adm_user_choice'] = 'Oyuncular ayarlardan kendi rengini seçebilir';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Tüm oyuncuların özel renklerini sıfırla';
$LNG['bot_lang_title'] = 'Diller ve karakter';
$LNG['bot_lang_intro'] = 'Hangi dilde kaç bot yazsın. Değerler ağırlıktır (toplamı 100 olmak zorunda değil). Her bot dilini korur; yeni botlar bu paylara göre dağıtılır. Daha fazla dil: kendi metinleriyle includes/data/bots/<language> klasörü ekle.';
$LNG['bot_lang_now'] = '%d bot';
$LNG['bot_lang_redistribute'] = 'Dilleri bu paylara göre tüm botlara yeniden dağıt';
$LNG['bot_voice_intro'] = 'Her botun sabit bir yazı tarzı (karakteri) da var: rahat, emojili, düzgün, kısa, gürültülü, yazım hatalı veya Almanca/İngilizce karışık. Sohbet, özel mesajlar ve başvuru yanıtları için geçerlidir.';
$LNG['bot_col_voice'] = 'Karakter';
$LNG['bot_lang_de'] = 'Almanca';
$LNG['bot_lang_en'] = 'İngilizce';
$LNG['bot_voice_casual'] = 'rahat';
$LNG['bot_voice_emoji'] = 'emojili';
$LNG['bot_voice_proper'] = 'düzgün';
$LNG['bot_voice_terse'] = 'kısa';
$LNG['bot_voice_loud'] = 'gürültülü';
$LNG['bot_voice_typos'] = 'yazım hatalı';
$LNG['bot_voice_denglish'] = 'Almanca-İngilizce';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menü and the game; admins can still open them.';
$LNG['mod_search'] = 'Modül ara …';
$LNG['mod_only_off'] = 'sadece kapalı olanlar';
$LNG['mod_group_economy'] = 'Ekonomi ve inşaat';
$LNG['mod_group_military'] = 'Filo ve askeri';
$LNG['mod_group_community'] = 'Topluluk ve iletişim';
$LNG['mod_group_bots'] = 'Botlar';
$LNG['mod_group_login'] = 'Ana sayfa ve giriş';
$LNG['mod_group_system'] = 'Sunucu';
$LNG['mod_group_premium'] = 'Premium eklentiler';
$LNG['mod_premium_hint'] = 'premium/ klasöründe premium paket olarak sunulur';
$LNG['mod_not_installed'] = 'premium paket kurulu değil';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Botlar';
$LNG['modul_66'] = 'Sohbette bot konuşmaları';
$LNG['modul_67'] = 'Discord köprüsü';
$LNG['modul_68'] = 'Otomatik yedekler';
$LNG['modul_69'] = 'GitHub, Microsoft, Twitch, GitLab ile giriş';
$LNG['modul_70'] = 'İki adımlı giriş';
$LNG['modul_71'] = 'Oyuncular için özel renk';
$LNG['modul_72'] = 'Bot mesajları (savaşlar, başvurular)';
$LNG['theme_adm_bg'] = 'Arka plan resmi';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'Renge uygun';
$LNG['theme_adm_bg_custom'] = 'Kendi resmin';
$LNG['theme_adm_bg_upload'] = 'Kendi resmini yükle';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG veya WebP, en az 640×360, en fazla %d MB. İdeali 1920×1080 veya daha büyük.';
$LNG['theme_adm_upload_failed'] = 'Resim kullanılamadı: sadece JPG, PNG veya WebP, en az 640×360 piksel ve en fazla %d MB.';
$LNG['theme_bg_mars'] = 'Mars';
$LNG['theme_bg_light_green'] = 'Yeşil kanyon';
$LNG['theme_bg_intense_blue'] = 'Mavi gece';
$LNG['theme_bg_dark_blue'] = 'Nebula';
$LNG['theme_bg_mountains'] = 'Dağlar';
$LNG['theme_bg_orbit'] = 'Yörünge';
$LNG['theme_bg_supernova'] = 'Süpernova';
$LNG['theme_bg_spaceport'] = 'Uzay limanı';
$LNG['adm_zone_uni'] = 'Evren';
$LNG['adm_zone_global'] = 'Sunucu · tüm evrenler';
$LNG['adm_scope_uni'] = 'Geçerli: %s';
$LNG['adm_scope_uni_switch'] = '';
$LNG['adm_scope_global'] = 'Geçerli: tüm evrenler';
$LNG['adm_tag_global'] = 'tüm evrenlerde geçerli';
$LNG['modul_73'] = 'Multiverse (tek hesap, birden çok evren)';
$LNG['mod_core'] = 'Standart';
$LNG['mod_core_hint'] = 'Standart modül: oyunun parçası, hep açık';
$LNG['mod_all_unis'] = 'tüm evrenlere uygula';
$LNG['adm_grp_expansion'] = 'Colonies & expeditions';
$LNG['adm_grp_look'] = 'Modules & design';
$LNG['bot_talk'] = 'Sohbette konuşkanlık';
$LNG['bot_talk_levels'] = 'Sessiz|Nadiren|Ara sıra|Normal|Konuşkan|Gevezeler';
$LNG['mod_bundle_build'] = 'İnşaat';
$LNG['mod_bundle_trade'] = 'Ticaret ve subaylar';
$LNG['mod_bundle_missions'] = 'Görevler';
$LNG['mod_bundle_fleetview'] = 'Filo görünümü ve alarm';
$LNG['mod_bundle_sims'] = 'Simülatörler';
$LNG['mod_bundle_rankings'] = 'Sıralamalar';
$LNG['mod_bundle_help'] = 'Yardım ve bilgi';
$LNG['mod_bundle_bots'] = 'Botlar';
$LNG['mod_bundle_loginpages'] = 'Giriş sayfaları';
$LNG['mod_bundle_signin'] = 'Giriş ve güvenlik';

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

$LNG['pa_password'] = 'Şifre';
$LNG['pa_log_password'] = 'Şifre';
$LNG['pa_delete'] = 'Sil';
$LNG['pa_saved'] = 'Kaydedildi.';
$LNG['pa_twofa'] = 'E-posta ile iki adımlı doğrulama';
$LNG['pa_l_settings'] = 'Ayarlar';
$LNG['pa_message'] = 'Mesaj';
$LNG['pa_player'] = 'Oyuncu';
$LNG['pa_reason'] = 'Sebep';
$LNG['pa_log_reason'] = 'Sebep';
$LNG['pa_f_bots'] = 'Botlar';
$LNG['pa_s_galaxy'] = 'Galaksi';
$LNG['pa_name'] = 'İsim';
$LNG['pa_log_username'] = 'İsim';
$LNG['pa_log_name'] = 'İsim';
$LNG['pa_log_ally_name'] = 'İsim';
$LNG['pa_alliance'] = 'İttifak';
$LNG['pa_points'] = 'Puanlar';
$LNG['pa_f_players'] = 'Oyuncular';
$LNG['pa_l_player'] = 'Oyuncular';
$LNG['adm_grp_uni'] = 'Evren';
$LNG['pa_no_right'] = 'Bunun için yetkin yok.';
$LNG['pa_expired'] = 'Formun süresi doldu. Lütfen sayfayı yenile.';
$LNG['pa_sent'] = 'Mesaj gönderildi.';
$LNG['pa_created'] = 'Oluşturuldu.';
$LNG['pa_deleted'] = '%s silindi.';
$LNG['pa_signed_out'] = 'Her yerden çıkış yapıldı.';
$LNG['pa_sure'] = 'Gerçekten silinsin mi?';
$LNG['pa_ago_now'] = 'az önce';
$LNG['pa_ago_min'] = '%d dk';
$LNG['pa_ago_hour'] = '%d sa';
$LNG['pa_ago_day'] = '%d gün';
$LNG['pa_forever'] = 'Kalıcı';
$LNG['pa_nav_multi'] = 'Aynı IP';
$LNG['pa_same_ip'] = 'Aynı IP';
$LNG['pa_nav_pending'] = 'Açık kayıtlar';
$LNG['pa_nav_create'] = 'Oluştur';
$LNG['pa_create'] = 'Oluştur';
$LNG['pa_nav_alliances'] = 'İttifaklar';
$LNG['pa_l_alliance'] = 'İttifaklar';
$LNG['pa_search'] = 'İsim, e-posta, IP, ID veya koordinat';
$LNG['pa_total'] = '%s sonuç';
$LNG['pa_nobody'] = 'Oyuncu bulunamadı.';
$LNG['pa_none'] = 'Kayıt yok.';
$LNG['pa_f_online'] = 'Çevrimiçi';
$LNG['pa_f_inactive'] = 'Pasif';
$LNG['pa_f_banned'] = 'Yasaklı';
$LNG['pa_banned'] = 'Yasaklı';
$LNG['pa_f_vacation'] = 'Tatil';
$LNG['pa_f_leaving'] = 'Siliniyor';
$LNG['pa_f_unverified'] = 'Onaylanmamış';
$LNG['pa_f_staff'] = 'Ekip';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_planets'] = 'Gezegenler';
$LNG['pa_l_planet'] = 'Gezegenler';
$LNG['pa_t_planets'] = 'Gezegenler';
$LNG['pa_seen'] = 'Son aktiflik';
$LNG['pa_joined'] = 'Kayıt tarihi';
$LNG['pa_vacation'] = 'Tatil modu';
$LNG['pa_log_vacation_mode'] = 'Tatil modu';
$LNG['pa_leaving'] = 'Silme istendi';
$LNG['pa_log_delete_mode'] = 'Silme istendi';
$LNG['pa_unverified'] = 'E-posta onaylanmadı';
$LNG['pa_multi_known'] = 'Bilinen çoklu hesap';
$LNG['pa_mail_ok'] = 'E-posta onaylandı';
$LNG['pa_log_email_verified'] = 'E-posta onaylandı';
$LNG['pa_protect'] = 'Saldırı koruması';
$LNG['pa_log_authattack'] = 'Saldırı koruması';
$LNG['pa_until'] = 'bitiş';
$LNG['pa_account'] = 'Hesap';
$LNG['pa_mail'] = 'E-posta';
$LNG['pa_log_email'] = 'E-posta';
$LNG['pa_t_mail'] = 'E-posta';
$LNG['pa_mail_2'] = 'Kalıcı e-posta';
$LNG['pa_log_email_2'] = 'Kalıcı e-posta';
$LNG['pa_lang'] = 'Dil';
$LNG['pa_log_lang'] = 'Dil';
$LNG['pa_save'] = 'Kaydet';
$LNG['pa_state'] = 'Durum';
$LNG['pa_signin'] = 'Giriş';
$LNG['pa_ip_last'] = 'Son IP';
$LNG['pa_ip_reg'] = 'Kayıttaki IP';
$LNG['pa_wins'] = 'Zaferler';
$LNG['pa_losses'] = 'Yenilgiler';
$LNG['pa_draws'] = 'Beraberlikler';
$LNG['pa_related'] = 'Bağlantılı oyuncular';
$LNG['pa_same_account'] = 'Aynı hesap';
$LNG['pa_p_build'] = 'Binalar';
$LNG['pa_p_tech'] = 'Araştırma';
$LNG['pa_research'] = 'Araştırma';
$LNG['pa_p_fleet'] = 'Filo';
$LNG['pa_p_defs'] = 'Savunma';
$LNG['pa_levels'] = 'Araştırma ve subaylar';
$LNG['pa_officers'] = 'Subaylar';
$LNG['pa_fleets'] = 'Filolar';
$LNG['pa_no_fleets'] = 'Yolda filo yok.';
$LNG['pa_history'] = 'Değişiklikler';
$LNG['pa_changes'] = 'Değişiklikler';
$LNG['pa_actions'] = 'İşlemler';
$LNG['pa_mission'] = 'Görev';
$LNG['pa_from'] = 'Nereden';
$LNG['pa_to'] = 'Nereye';
$LNG['pa_ships'] = 'Gemiler';
$LNG['pa_arrival'] = 'Varış';
$LNG['pa_ban'] = 'Yasakla';
$LNG['pa_unban'] = 'Yasağı kaldır';
$LNG['pa_duration'] = 'Süre';
$LNG['pa_ban_vacation'] = 'Tatil moduna al';
$LNG['pa_subject'] = 'Konu';
$LNG['pa_text'] = 'Metin';
$LNG['pa_send'] = 'Gönder';
$LNG['pa_amount'] = 'Miktar';
$LNG['pa_give'] = 'Ekle';
$LNG['pa_take'] = 'Düş';
$LNG['pa_password_new'] = 'Yeni şifre';
$LNG['pa_signout'] = 'Her yerden çıkış yap';
$LNG['pa_delete_confirm'] = 'Silmek için “%s” yaz';
$LNG['pa_coords'] = 'Koordinatlar';
$LNG['pa_log_coords'] = 'Koordinatlar';
$LNG['pa_auto'] = 'Otomatik';
$LNG['pa_rank'] = 'Rütbe';
$LNG['pa_log_authlevel'] = 'Rütbe';
$LNG['pa_log_rank'] = 'Rütbe';
$LNG['pa_planet'] = 'Gezegen';
$LNG['pa_log_planet'] = 'Gezegen';
$LNG['pa_moon'] = 'Ay';
$LNG['pa_owner'] = 'Sahibi';
$LNG['pa_name_or_id'] = 'İsim veya ID';
$LNG['pa_fields'] = 'Alanlar';
$LNG['pa_log_field_max'] = 'Alanlar';
$LNG['pa_diameter'] = 'Genişlik';
$LNG['pa_log_diameter'] = 'Genişlik';
$LNG['pa_err_name'] = 'İsim geçersiz.';
$LNG['pa_err_name_taken'] = 'Bu isim zaten alınmış.';
$LNG['pa_err_mail'] = 'E-posta adresi geçersiz.';
$LNG['pa_err_mail_taken'] = 'Bu e-posta adresi zaten kullanılıyor.';
$LNG['pa_err_player'] = 'Oyuncu bulunamadı.';
$LNG['pa_err_planet'] = 'Gezegen bulunamadı.';
$LNG['pa_err_moon'] = 'Zaten bir ay var.';
$LNG['pa_err_position'] = 'Bu koordinatlar yok.';
$LNG['pa_err_position_taken'] = 'Bu konum dolu.';
$LNG['pa_err_time'] = 'Süre geçersiz.';
$LNG['pa_err_amount'] = 'Lütfen bir miktar gir.';
$LNG['pa_err_text'] = 'Lütfen bir metin gir.';
$LNG['pa_err_action'] = 'Bilinmeyen işlem.';
$LNG['pa_err_root'] = 'Ana yönetici korumalıdır.';
$LNG['pa_err_confirm'] = 'İsim eşleşmiyor.';
$LNG['pa_err_fleets'] = 'Bu gezegene giden veya ondan gelen filolar hâlâ yolda.';
$LNG['pa_err_home'] = 'Ana gezegen silinemez.';
$LNG['pa_log_banaday'] = 'Yasak bitişi';
$LNG['pa_log_darkmatter'] = 'Karanlık Madde';
$LNG['pa_s_login_bonus'] = 'Karanlık Madde';
$LNG['pa_log_twofa_mail'] = 'İki adımlı';
$LNG['pa_log_multi'] = 'Çoklu hesap';
$LNG['pa_log_metal'] = 'Metal';
$LNG['pa_log_crystal'] = 'Kristal';
$LNG['pa_log_deuterium'] = 'Deuterium';
$LNG['pa_log_debris_metal'] = 'Enkaz: metal';
$LNG['pa_log_debris_crystal'] = 'Enkaz: kristal';
$LNG['pa_log_queue_building'] = 'İnşaat kuyruğu';
$LNG['pa_log_queue_shipyard'] = 'Tersane kuyruğu';
$LNG['pa_log_owner'] = 'Lider';
$LNG['pa_log_member'] = 'Üye';
$LNG['pa_resources'] = 'Hammaddeler';
$LNG['pa_search_planet'] = 'İsim, sahip, ID veya koordinat';
$LNG['pa_search_alliance'] = 'İsim, etiket veya lider';
$LNG['pa_moons'] = 'Aylar';
$LNG['pa_add_moon'] = 'Ay oluştur';
$LNG['pa_home'] = 'Ana gezegen';
$LNG['pa_temp'] = 'Sıcaklık';
$LNG['pa_debris'] = 'Enkaz alanı';
$LNG['pa_fields_max'] = 'Genişletmesiz alanlar';
$LNG['pa_empty_queue'] = 'Kuyruğu boşalt';
$LNG['pa_sure_queue'] = 'Kuyruk boşaltılsın mı? Hammaddeler iade edilmez.';
$LNG['pa_move'] = 'Taşı';
$LNG['pa_members'] = 'Üyeler';
$LNG['pa_founded'] = 'Kuruluş';
$LNG['pa_no_leader'] = 'Lider yok';
$LNG['pa_tag'] = 'Etiket';
$LNG['pa_log_ally_tag'] = 'Etiket';
$LNG['pa_web'] = 'Web sitesi';
$LNG['pa_log_ally_web'] = 'Web sitesi';
$LNG['pa_about'] = 'Açıklama';
$LNG['pa_log_ally_description'] = 'Açıklama';
$LNG['pa_internal'] = 'Dahili metin';
$LNG['pa_log_ally_text'] = 'Dahili metin';
$LNG['pa_request'] = 'Başvuru şablonu';
$LNG['pa_log_ally_request'] = 'Başvuru şablonu';
$LNG['pa_closed'] = 'Başvurular kapalı';
$LNG['pa_log_ally_request_notallow'] = 'Başvurular kapalı';
$LNG['pa_kick'] = 'Çıkar';
$LNG['pa_sure_kick'] = 'Bu üye çıkarılsın mı?';
$LNG['pa_add'] = 'Ekle';
$LNG['pa_err_alliance'] = 'İttifak bulunamadı.';
$LNG['pa_err_has_alliance'] = 'Oyuncu zaten bir ittifakta.';
$LNG['pa_fl_out'] = 'Gidiş';
$LNG['pa_fl_back'] = 'Dönüş';
$LNG['pa_fl_hold'] = 'Duruyor';
$LNG['pa_fl_broken'] = 'Olay yok';
$LNG['pa_search_fleet'] = 'Oyuncu, gezegen, koordinat veya #ID';
$LNG['pa_all'] = 'Tümü';
$LNG['pa_way'] = 'Rota';
$LNG['pa_locked'] = 'Durduruldu';
$LNG['pa_lock'] = 'Durdur';
$LNG['pa_unlock'] = 'Devam ettir';
$LNG['pa_err_fleet'] = 'Filo bulunamadı.';
$LNG['pa_log_fleet_lock'] = 'Filo durduruldu';
$LNG['pa_nav_staff'] = 'Ekip ve yetkiler';
$LNG['pa_staff_add'] = 'Ekip üyesi ekle';
$LNG['pa_staff_remove'] = 'Ekipten çıkar';
$LNG['pa_sure_staff'] = 'Bu üye ekipten çıkarılsın mı?';
$LNG['pa_staff_member'] = 'Yapan';
$LNG['pa_rights'] = 'Yetkiler';
$LNG['pa_log_rights'] = 'Yetkiler';
$LNG['pa_all_rights'] = 'Tüm yetkiler';
$LNG['pa_err_fixed'] = 'Bu hesabın rütbesi korumalı.';
$LNG['pa_open_player'] = 'Oyuncu dosyası';
$LNG['pa_r_players'] = 'Oyuncuları görüntüle';
$LNG['pa_r_players_edit'] = 'Oyuncuları düzenle';
$LNG['pa_r_players_ban'] = 'Oyuncuları yasakla';
$LNG['pa_r_players_create'] = 'Oyuncu, gezegen ve ay oluştur';
$LNG['pa_r_players_delete'] = 'Oyuncuları sil';
$LNG['pa_r_planets_edit'] = 'Gezegenleri düzenle';
$LNG['pa_r_alliances_edit'] = 'İttifakları düzenle';
$LNG['pa_l_giveaway'] = 'Hediyeler';
$LNG['pa_nav_gifts'] = 'Hediyeler';
$LNG['pa_l_transport'] = 'Nakliyeler';
$LNG['pa_search_log'] = 'Ekip, oyuncu, gezegen veya alan';
$LNG['pa_target'] = 'Hedef';
$LNG['pa_nav_support'] = 'Destek';
$LNG['pa_nav_reset'] = 'Sıfırla';
$LNG['pa_nav_rules'] = 'Oyun kuralları';
$LNG['pa_nav_system'] = 'Sistem';
$LNG['pa_err_values'] = 'Lütfen kontrol et:';
$LNG['pa_no_change'] = 'Değişiklik yok.';
$LNG['pa_saved_n'] = '%d değer kaydedildi.';
$LNG['pa_all_unis'] = 'tüm evrenler';
$LNG['pa_u_sec'] = 'sn';
$LNG['pa_u_min'] = 'dk';
$LNG['pa_v_m'] = 'dk';
$LNG['pa_u_hour'] = '/ sa';
$LNG['pa_v_per_h'] = '/ sa';
$LNG['pa_u_hours'] = 'sa';
$LNG['pa_v_h'] = 'sa';
$LNG['pa_u_days'] = 'gün';
$LNG['pa_u_dm'] = 'karanlık madde';
$LNG['pa_t_general'] = 'Genel';
$LNG['pa_t_economy'] = 'Hız ve ekonomi';
$LNG['pa_t_combat'] = 'Savaş ve koruma';
$LNG['pa_t_start'] = 'Yeni koloniler';
$LNG['pa_t_expedition'] = 'Keşif uçuşları';
$LNG['pa_t_bonus'] = 'Bonuslar';
$LNG['pa_t_imprint'] = 'Künye';
$LNG['pa_s_position'] = 'Konum';
$LNG['pa_s_notes'] = 'Oyuncu başına not';
$LNG['pa_s_access'] = 'Erişim';
$LNG['pa_s_display'] = 'Görünüm';
$LNG['pa_s_speed'] = 'Hız';
$LNG['pa_s_income'] = 'Gelir';
$LNG['pa_s_build'] = 'İnşaat';
$LNG['pa_s_trade'] = 'Tüccar';
$LNG['pa_s_debris'] = 'Enkaz ve aylar';
$LNG['pa_s_protection'] = 'Koruma';
$LNG['pa_s_colonies'] = 'Koloniler';
$LNG['pa_s_relocate'] = 'İskan';
$LNG['pa_s_fields'] = 'Gezegen boyutu';
$LNG['pa_s_sizes'] = 'Konuma göre alan';
$LNG['pa_s_events'] = 'Olaylar';
$LNG['pa_s_game'] = 'Oyun';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Temizlik';
$LNG['pa_s_stats'] = 'İstatistikler';
$LNG['pa_s_captcha_login'] = 'Girişte';
$LNG['pa_s_captcha_register'] = 'Kayıtta';
$LNG['pa_s_set'] = 'Kayıtlı – korumak için boş bırak';
$LNG['pa_search_setting'] = 'Ayar ara';
$LNG['pa_g_factor'] = 'Maliyet çarpanı';
$LNG['pa_g_max_level'] = 'Maks. seviye';
$LNG['pa_g_attack'] = 'Saldırı';
$LNG['pa_g_defend'] = 'Kalkan';
$LNG['pa_g_capacity'] = 'Kargo';
$LNG['pa_g_speed1'] = 'Hız';
$LNG['pa_g_speed2'] = 'Hız 2';
$LNG['pa_g_consumption1'] = 'Yakıt';
$LNG['pa_g_consumption2'] = 'Yakıt 2';
$LNG['pa_g_rapidfire'] = 'Seri atış';
$LNG['pa_g_require'] = 'Gereksinimler';
$LNG['pa_g_defaults'] = 'Varsayılan değerler';
$LNG['pa_g_restored'] = 'Varsayılan değerler geri yüklendi';
$LNG['pa_g_sure'] = 'Bu bölümün tüm değerleri varsayılana sıfırlansın mı?';
$LNG['pa_g_element'] = 'Birim';
$LNG['pa_g_needs'] = 'Gerekli';
$LNG['pa_g_level'] = 'Seviye';
$LNG['pa_g_shots'] = 'Atış';
$LNG['pa_gift_for'] = 'Alıcılar';
$LNG['pa_gift_home'] = 'Sadece ana gezegenler';
$LNG['pa_gift_active'] = 'Sadece aktif oyuncular';
$LNG['pa_gift_bots'] = 'Botlar da';
$LNG['pa_gift_send'] = 'Hediye et';
$LNG['pa_gift_sure'] = 'Seçilen tüm oyunculara hediye edilsin mi?';
$LNG['pa_gift_done'] = '%s oyuncu hediyeyi aldı.';
$LNG['pa_reset_sure'] = 'Seçilenler kalıcı olarak silinecek. Devam edilsin mi?';
$LNG['pa_reset_confirm'] = 'Onaylamak için “%s” yaz';
$LNG['pa_reset_done'] = 'Sıfırlandı.';
$LNG['pa_err_reset_fleets'] = 'Koloniler ve aylar sadece filolarla birlikte sıfırlanabilir.';
$LNG['pa_f_errors'] = 'Hata raporları';
$LNG['pa_search_ticket'] = 'Konu, oyuncu veya #numara';
$LNG['pa_last_answer'] = 'Son yanıt';
$LNG['pa_answer'] = 'Yanıt';
$LNG['pa_search_message'] = 'Oyuncu, konu veya metin';
$LNG['pa_c_class'] = 'Görev';
$LNG['pa_c_times'] = 'Zamanlar';
$LNG['pa_c_next'] = 'Sonraki çalışma';
$LNG['pa_c_last'] = 'Son çalışma';
$LNG['pa_c_late'] = 'gecikmiş';
$LNG['pa_c_running'] = 'çalışıyor';
$LNG['pa_c_release'] = 'Kilidi aç';
$LNG['pa_c_on'] = 'Aç';
$LNG['pa_c_off'] = 'Kapat';
$LNG['pa_y_care'] = 'Bakım';
$LNG['pa_y_cache'] = 'Önbelleği temizle';
$LNG['pa_y_stats'] = 'Puanları yeniden hesapla';
$LNG['pa_s_find_small'] = 'Küçük buluntu';
$LNG['pa_s_find_large'] = 'Büyük buluntu';
$LNG['pa_s_find_vlarge'] = 'Çok büyük buluntu';
$LNG['pa_v_presets'] = 'Hazır ayarlar';
$LNG['pa_v_undo'] = 'Kayıtlı değere dön';
$LNG['pa_v_mine'] = 'Metal madeni seviyesi';
$LNG['pa_v_build'] = 'İnşa süresi';
$LNG['pa_v_prod'] = 'Üretim';
$LNG['pa_v_full'] = 'Depo dolma süresi';
$LNG['pa_v_fly'] = 'Komşu sisteme uçuş';
$LNG['pa_v_far'] = 'Komşu galaksiye uçuş';
$LNG['pa_v_robo'] = 'robot fabrikası %s ile';
$LNG['pa_v_store'] = 'Metal deposu %s';
$LNG['pa_v_cargo'] = 'Küçük nakliye';
$LNG['pa_v_per_d'] = 'günde';
$LNG['pa_v_loss'] = 'Yok edilen birimlerin değeri';
$LNG['pa_v_points'] = 'Puanlı oyuncu';
$LNG['pa_v_debris'] = 'Filolardan enkaz';
$LNG['pa_v_debris_def'] = 'Savunmadan enkaz';
$LNG['pa_v_moon'] = 'Ay olasılığı';
$LNG['pa_v_noob'] = 'Acemi koruması';
$LNG['pa_v_at_most'] = 'en fazla %s';
$LNG['pa_v_safe'] = 'Korumalı';
$LNG['pa_v_open'] = 'Saldırılabilir';
$LNG['pa_v_safe_from'] = '%s puanın üstündeki oyunculardan';
$LNG['pa_v_open_all'] = 'tüm oyuncular tarafından';
$LNG['pa_v_planets'] = 'Evrendeki gezegenler';
$LNG['pa_v_size'] = 'Koloni boyutu';
$LNG['pa_v_fields'] = 'alan';
$LNG['pa_v_colonies'] = 'Astrofizik seviyesi başına koloni';
$LNG['pa_v_astro'] = 'Astrofizik %s';
$LNG['pa_v_over'] = 'Toplam 100 %’ü aşıyor: sondaki olaylar daha seyrek gerçekleşir veya hiç olmaz.';
$LNG['pa_v_x_loss'] = 'Filo kaybı';
$LNG['pa_v_x_time'] = 'Farklı uçuş süresi';
$LNG['pa_v_x_none'] = 'Hiçbir şey';
$LNG['pa_v_daily'] = '30 gün üst üste günlük bonus';
$LNG['pa_v_day'] = '%s. gün';
$LNG['pa_v_week'] = '7 günde';
$LNG['pa_v_month'] = '30 günde';
$LNG['pa_v_friend'] = 'Arkadaş başına';
$LNG['pa_v_friend_at'] = '%s puandan itibaren';
$LNG['pa_v_off'] = 'kapalı';
$LNG['pa_v_d'] = 'g';
$LNG['pa_v_s'] = 'sn';
$LNG['pa_v_p_classic'] = 'Klasik';
$LNG['pa_v_p_brisk'] = 'Tempolu';
$LNG['pa_v_p_fast'] = 'Hızlı';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Barışçıl';
$LNG['pa_v_p_war'] = 'Savaş';
$LNG['adm_project_home'] = 'Proje sayfası';
$LNG['gsc_tab_visits'] = 'Ziyaretçiler ve oyuncular';
$LNG['gsc_tab_search'] = 'Google Arama';
$LNG['gsc_clicks'] = 'Tıklama';
$LNG['gsc_shown'] = 'Gösterim';
$LNG['gsc_ctr'] = 'Tıklama oranı';
$LNG['gsc_place'] = 'Konum';
$LNG['gsc_versus'] = 'Önceki döneme göre';
$LNG['gsc_queries'] = 'Arama terimleri';
$LNG['gsc_query'] = 'Arama terimi';
$LNG['gsc_countries'] = 'Ülkeler';
$LNG['gsc_country'] = 'Ülke';
$LNG['gsc_devices'] = 'Cihazlar';
$LNG['gsc_device'] = 'Cihaz';
$LNG['gsc_device_desktop'] = 'Bilgisayar';
$LNG['gsc_device_mobile'] = 'Telefon';
$LNG['gsc_device_tablet'] = 'Tablet';
$LNG['gsc_map_errors'] = 'Hatalar / uyarılar';
$LNG['gsc_map_read'] = 'Son okuma';
$LNG['gsc_setup'] = 'Google Search Console’a bağlan';
$LNG['gsc_missing'] = 'Sunucuda curl veya openssl eksik.';
$LNG['gsc_step1'] = 'Search Console API’yi etkinleştir:';
$LNG['gsc_step2'] = 'Bir hizmet hesabı oluştur, ardından “Anahtarlar” altında yeni bir JSON anahtarı oluştur:';
$LNG['gsc_step3'] = 'Anahtar dosyasını buraya yükle:';
$LNG['gsc_step4'] = 'Hizmet hesabının e-posta adresini kullanıcı olarak ekle (“Kısıtlı” yeterli):';
$LNG['gsc_file'] = 'Anahtar dosyası (JSON)';
$LNG['gsc_connect'] = 'Bağlan';
$LNG['gsc_connected'] = 'Bağlandı.';
$LNG['gsc_disconnect'] = 'Bağlantıyı kes';
$LNG['gsc_disconnected'] = 'Bağlantı kesildi.';
$LNG['gsc_not_connected'] = 'Google Search Console henüz bağlı değil.';
$LNG['gsc_none'] = 'Bu hizmet hesabını Search Console’da kullanıcı olarak ekle:';
$LNG['gsc_open'] = 'Search Console’u aç';
$LNG['gsc_asof'] = 'Veri tarihi: %s';
$LNG['gsc_site'] = 'Web sitesi';
$LNG['gsc_refresh'] = 'Yeniden yükle';
$LNG['gsc_err_file'] = 'Bu, bir hizmet hesabının anahtar dosyası değil.';
$LNG['gsc_err_key'] = 'Google anahtarı kabul etmiyor.';
$LNG['gsc_err_access'] = 'Hizmet hesabı bu web sitesini okuyamıyor.';
$LNG['gsc_err_api'] = 'Search Console API henüz etkin değil.';
$LNG['gsc_err_limit'] = 'Çok fazla istek, lütfen 15 dakika sonra tekrar dene.';
$LNG['gsc_err_net'] = 'Google’a şu anda ulaşılamıyor.';
$LNG['app_title'] = 'Android uygulaması';
$LNG['app_package'] = 'Paket adı';
$LNG['app_prints'] = 'SHA-256 parmak izleri';
$LNG['app_prints_info'] = 'Her satıra bir tane: Play Console’daki anahtar (uygulama imzası) ve kendi yükleme anahtarın.';
