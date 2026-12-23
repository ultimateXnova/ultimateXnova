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
$LNG['rf_title'] = "Configuración de RapidFire";
$LNG['rf_rapidfire_rules'] = "Reglas de Rapidfire";
$LNG['rf_add_new_rapidfire_rule'] = "Agregar nueva regla de rapidfire";
$LNG['rf_turn_back_to_default'] = "Volver a la configuración predeterminada";
$LNG['rf_against'] = "Contra";
$LNG['rf_shoots'] = "Dispara";
$LNG['rf_action'] = "Acción";
$LNG['rf_modify'] = "Modificar";
$LNG['rf_add_new_rule'] = "Agregar nueva regla";
$LNG['rf_from'] = "Desde";
$LNG['rf_to'] = "Hasta";
$LNG['rf_shoots'] = "Dispara";
$LNG['rf_save'] = "Guardar";
$LNG['rf_err_update_1'] = "Entradas vacías o element_id incorrecto";
$LNG['rf_err_remove_1'] = "Entrada incorrecta";
$LNG['rf_err_add_1'] = "Faltan datos del formulario, revisa las entradas";
$LNG['rf_err_add_2'] = "Esta regla ya existe, modifícala si deseas cambiarla";
$LNG['rf_suc_add'] = "Agregado correctamente";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Configuración de Edificios";
$LNG['gsb_settings'] = "Configuración";
$LNG['gsb_add_new_building'] = "Agregar Nuevo Edificio";
$LNG['gsb_default_settings'] = "Configuración Predeterminada [edificios]";
$LNG['gsb_cost_grow_factor'] = "factor de aumento de costo";
$LNG['gsb_base_cost_metal'] = "costo base metal";
$LNG['gsb_base_cost_crystal'] = "costo base cristal";
$LNG['gsb_base_cost_deu'] = "costo base deuterio";
$LNG['gsb_base_cost_energy'] = "costo base energía";
$LNG['gsb_base_cost_dm'] = "costo base DM";
$LNG['gsb_modify'] = "Modificar";

// google auth
$LNG['google_auth_settings'] = "Configuración de conexión de Google Auth";
$LNG['google_auth_info'] = "Esta función puede activarse/desactivarse desde la página de Módulos.\n
Regístrese en la consola de Google API y obtenga sus IDs de cliente y secreto desde Google.\n
Configure correctamente su URL de callback en la consola de Google API,\n la página siempre debe ser googleAuth y el modo siempre debe ser callback.\n
Las URLs de callback de la consola API deben coincidir con la URL de callback de este formulario.\n
Use https si tiene SSL.";
$LNG['google_auth_client_id'] = "ID de cliente:";
$LNG['google_auth_client_secret'] = "Secreto del cliente:";
$LNG['google_auth_callback_url'] = "URL de callback [ enlace completo ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Configuración de conexión de Discord Auth";

$LNG['discord_auth_info'] = "Esta función puede activarse/desactivarse desde la página de Módulos.\n
Regístrese en el Portal de Desarrolladores de Discord, cree una aplicación y obtenga su Client ID + Client Secret.\n
Configure correctamente su URI de callback en los ajustes de OAuth2 de Discord,\n la página siempre debe ser discordAuth y el modo siempre callback.\n
ej: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Su URI de callback en el Portal de Desarrolladores debe coincidir exactamente con la URL de callback de este formulario.\n
Elegir el scope como email es suficiente en el Portal de Desarrolladores de Discord.\n
Use https si tiene SSL habilitado.";

$LNG['discord_auth_client_id'] = "Client ID:";
$LNG['discord_auth_client_secret'] = "Client Secret:";
$LNG['discord_auth_redirect_url'] = "URL de redirección [ enlace completo ]";
$LNG['discord_auth_callback_url'] = "URL de callback [ enlace completo ] [ej: http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Permitir pérdida de flota en expedición";
$LNG['es_allow_fleet_delay'] = "Permitir retraso de flota en expedición";
$LNG['es_allow_fleet_speedup'] = "Permitir aceleración de flota en expedición";
$LNG['es_allow_wars'] = "Permitir combates en expedición";
$LNG['es_allow_dm_finding'] = "Permitir encontrar materia oscura en expedición";
$LNG['es_allow_resources_finding'] = "Permitir encontrar recursos en expedición";
$LNG['es_allow_ships_finding'] = "Permitir encontrar naves en expedición";
$LNG['es_consider_hold_time'] = "Considerar tiempo de permanencia en expediciones";
$LNG['es_consider_same_coordinate'] = "Considerar mismas coordenadas en expediciones";
$LNG['es_min_dm_small_event'] = "Mín materia oscura (evento pequeño)";
$LNG['es_max_dm_small_event'] = "Máx materia oscura (evento pequeño)";
$LNG['es_min_dm_large_event'] = "Mín materia oscura (evento grande)";
$LNG['es_max_dm_large_event'] = "Máx materia oscura (evento grande)";
$LNG['es_min_dm_very_large_event'] = "Mín materia oscura (evento muy grande)";
$LNG['es_max_dm_very_large_event'] = "Máx materia oscura (evento muy grande)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Permitir al jugador recolectar minas mientras está bajo ataque";
$LNG['cm_time'] = "Tiempo de recolección de minas (minutos)";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Mover la flota directamente al reubicar";
$LNG['rl_price_dm'] = "Precio de reubicación (DM)";
$LNG['rl_next_time'] = "Próxima reubicación (horas)";
$LNG['rl_jump_gate_cd_after_relocate'] = "Tiempo de reutilización del portal tras reubicar (horas)";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Metal (inicio)";
$LNG['cs_crystal_start'] = "Cristal (inicio)";
$LNG['cs_deuterium_start'] = "Deuterio (inicio)";
$LNG['cs_metal_mine_start'] = "Nivel Mina de metal";
$LNG['cs_crystal_mine_start'] = "Nivel Mina de cristal";
$LNG['cs_deuterium_synthesizer_start'] = "Nivel Mina de deuterio";
$LNG['cs_solar_plant_start'] = "Nivel Planta solar";
$LNG['cs_fusion_plant_start'] = "Nivel Planta de fusión";
$LNG['cs_robot_factory_start'] = "Nivel Fábrica de robots";
$LNG['cs_nanite_factory_start'] = "Nivel Fábrica de nanitos";
$LNG['cs_shipyard_start'] = "Nivel Astillero espacial";
$LNG['cs_metal_storage_start'] = "Nivel Almacén de metal";
$LNG['cs_crystal_storage_start'] = "Nivel Almacén de cristal";
$LNG['cs_deuterium_tank_start'] = "Nivel Almacén de deuterio";
$LNG['cs_research_lab_start'] = "Nivel Laboratorio";
$LNG['cs_terraformer_start'] = "Nivel Terraformador";
$LNG['cs_university_start'] = "Nivel Universidad";
$LNG['cs_ally_deposit_start'] = "Nivel Depósito de alianza";
$LNG['cs_missile_silo_start'] = "Nivel Silo de misiles";
$LNG['cs_small_cargo_start'] = "Nave de carga pequeña (cantidad)";
$LNG['cs_big_cargo_start'] = "Nave de carga grande (cantidad)";
$LNG['cs_light_hunter_start'] = "Caza ligero (cantidad)";
$LNG['cs_heavy_hunter_start'] = "Caza pesado (cantidad)";
$LNG['cs_cruiser_start'] = "Crucero (cantidad)";
$LNG['cs_battle_ship_start'] = "Nave de batalla (cantidad)";
$LNG['cs_colony_ship_start'] = "Nave colonizadora (cantidad)";
$LNG['cs_recycler_start'] = "Reciclador (cantidad)";
$LNG['cs_espionage_probe_start'] = "Sonda de espionaje (cantidad)";
$LNG['cs_bomber_ship_start'] = "Bombardero (cantidad)";
$LNG['cs_solar_satellite_start'] = "Satélite solar (cantidad)";
$LNG['cs_destroyer_start'] = "Destructor (cantidad)";
$LNG['cs_death_star_start'] = "Estrella de la muerte (cantidad)";
$LNG['cs_ev_transporter_start'] = "Transportador EV (cantidad)";
$LNG['cs_star_crasher_start'] = "Destructor estelar (cantidad)";
$LNG['cs_dm_ship_start'] = "Nave DM (cantidad)";
$LNG['cs_orbital_station_start'] = "Estación orbital (cantidad)";
$LNG['cs_rocket_launcher_start'] = "Lanzamisiles (cantidad)";
$LNG['cs_light_laser_start'] = "Láser pequeño (cantidad)";
$LNG['cs_heavy_laser_start'] = "Láser grande (cantidad)";
$LNG['cs_gauss_cannon_start'] = "Cañón Gauss (cantidad)";
$LNG['cs_ion_cannon_start'] = "Cañón iónico (cantidad)";
$LNG['cs_plasma_turret_start'] = "Cañón Buster (cantidad)";
$LNG['cs_small_protection_shield_start'] = "Escudo de protección pequeño (cantidad)";
$LNG['cs_planet_protector_start'] = "Protector planetario (cantidad)";
$LNG['cs_big_protection_shield_start'] = "Escudo de protección grande (cantidad)";
$LNG['cs_graviton_cannon_start'] = "Cañón gravitacional (cantidad)";
$LNG['cs_interceptor_misil_start'] = "Misil interceptor (cantidad)";
$LNG['cs_interplanetary_misil_start'] = "Misil interplanetario (cantidad)";

//--------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Servidor";
$LNG['ad_infos_server_infos'] = "Información del servidor";
$LNG['ad_infos_php_version'] = "Versión de PHP";
$LNG['ad_infos_jason_active'] = "JSON activo";
$LNG['ad_infos_bc_math_active'] = "BCMath activo";
$LNG['ad_infos_curl_active'] = "cURL activo";
$LNG['ad_infos_safe_mode'] = "Modo seguro";
$LNG['ad_infos_memory_limit'] = "Límite de memoria";
$LNG['ad_infos_mysql_cli_version'] = "Versión del cliente MySQL";
$LNG['ad_infos_mysql_server_version'] = "Versión del servidor MySQL";
$LNG['ad_infos_error_log'] = "Registro de errores";
$LNG['ad_infos_timezone'] = "Zona horaria (PHP/CONF/USER)";
$LNG['ad_infos_db_suhosin'] = "Suhosin";
$LNG['ad_infos_db_version'] = "Versión de la base de datos";
$LNG['ad_infos_game'] = "Juego";
$LNG['ad_infos_game_version'] = "Versión del juego";
$LNG['ad_infos_game_address'] = "Dirección del juego";
$LNG['ad_infos_game_pfad'] = "Juego PFAD";
$LNG['ad_infos_browser'] = "Navegador";
$LNG['ad_infos_yes'] = "Sí";
$GNL['ad_infos_no'] = "No";
$LNG['ad_infos_active'] = "Activo";
$LNG['ad_infos_inactive'] = "Inactivo";

//---------------	GENERAL	------------------------//
$LNG['adm_login'] = 'Ingresar';
$LNG['adm_username'] = 'Nombre Usuario';
$LNG['adm_password'] = 'Contraseña';
$LNG['adm_absenden'] = 'Enviar';
$LNG['adm_password_info'] = '¡Ingrese su contraseña para verificar su identidad!';
$LNG['adm_bad_password'] = '¡Contraseña Erronea!';
$LNG['404_page'] = 'No posees permisos suficientes para ingresar a esta página';
$LNG['adm_cp_title'] = 'Panel de Administración';
$LNG['adm_cp_index'] = 'Inicio';
$LNG['mu_moderation_page'] = 'Permisos';
$LNG['mu_universe'] = 'Universo';
$LNG['adm_cp_logout'] = 'Salir';
$LNG['adm_center'] = 'Centro de administración';
$LNG['adm_back_to_game'] = 'Volver al juego';
$LNG['adm_menu_search'] = 'Buscar en el menú …';
$LNG['adm_grp_overview'] = 'Resumen';
$LNG['adm_grp_config'] = 'Configuración del juego';
$LNG['adm_grp_universe'] = 'Mantenimiento';
$LNG['adm_grp_players'] = 'Jugadores y cuentas';
$LNG['adm_grp_moderation'] = 'Moderación';
$LNG['adm_grp_communication'] = 'Comunicación';
$LNG['adm_grp_tools'] = 'Herramientas';
$LNG['adm_grp_planets'] = 'Planetas y flotas';
$LNG['adm_grp_server'] = 'Servidor y equipo';
$LNG['adm_grp_signin'] = 'Inicio de sesión y registro';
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
$LNG['adm_dash_status'] = 'Estado del sistema';
$LNG['adm_dash_quick'] = 'Acceso rápido';
$LNG['adm_dash_project'] = 'Proyecto y soporte';
$LNG['adm_dash_credits'] = 'Colaboradores';
$LNG['adm_dash_players'] = 'Jugadores';
$LNG['adm_dash_online'] = 'En línea';
$LNG['adm_dash_tickets'] = 'Tickets abiertos';
$LNG['adm_dash_universe'] = 'Universo';
$LNG['settings_successful'] = "¡Configuración cambiada con éxito!";
$LNG['adm_login_recaptcha_false'] = "Recaptcha incorrecta!";
//	MISCELÁNEO - MISCELLANEOUS
$LNG['ad_number'] = 'ID';
$LNG['ad_max'] = '(máx. %d)';
$LNG['only_numbers'] = '¡Solo se pueden ingresar números (0-9)!';
$LNG['select_option'] = 'Seleccionar...';

// 	RANGO - RANK
$LNG['rank_0'] = 'Jugador';
$LNG['rank_1'] = 'Moderador';
$LNG['rank_2'] = 'Operador';
$LNG['rank_3'] = 'Administrador';

// 	TIEMPO - TIME
$LNG['time_days'] = 'Día';
$LNG['time_hours'] = 'Hora';
$LNG['time_minutes'] = 'Minutos';
$LNG['time_seconds'] = 'Segundos';
//###########################################################//

$LNG['info_information'] = 'Para información y reporte de errores ir a <a href="%s" target="tracker">ultimateXnova Board</a><br>¡No hay soporte de otra forma!';

//---------------	¿SI O NO? - YES OR NO? - JA ODER NEIN?	------------------------//
$LNG['one_is_yes_1'] = 'Sí';
$LNG['one_is_yes_0'] = 'No';

$LNG['one_is_no_1'] = 'Sí';
$LNG['one_is_no_0'] = 'No';
//###########################################################//

//---------------	BOTONES - BUTTONS - BUTTONS	------------------------//
$LNG['button_submit'] = 'Enviar';
$LNG['button_add'] = 'Añadir';
$LNG['button_delete'] = 'Eliminar';
$LNG['button_filter'] = 'Filtro';
$LNG['button_deselect'] = 'Eliminar Selección';
$LNG['button_reset'] = 'Reiniciar';
$LNG['button_des_se'] = 'Marcar/Desmarcar Todos';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'ID Usuario';
$LNG['input_id_planet'] = 'ID Planeta';
$LNG['input_id_moon'] = 'ID Luna';
$LNG['input_id_p_m'] = 'ID Planeta o Luna';
$LNG['input_id_ally'] = 'ID Alianza';
//###########################################################//

//---------------	RECURSOS - RESOURCES - ROHSTOFFE	------------------------//
$LNG['resources_title'] = 'Recursos';
$LNG['count_res'] = 'Cantidad de Recursos';
//###########################################################//

//---------------	OFICIALES - OFFICIERS - OFFIZIERE	------------------------//
$LNG['buildings_title'] = 'Edificios';
$LNG['ships_title'] = 'Naves';
$LNG['defenses_title'] = 'Defensas';
$LNG['researchs_title'] = 'Investigaciones';
$LNG['officers_title'] = 'Oficiales';
//###########################################################//

//---------------	EDITOR	------------------------//
// GLOBAL - MENU - MENÜ
$LNG['ad_forgiven_id'] = '¡Debes ingresar una ID!';
$LNG['ad_back_to_menu'] = 'Volver al menú principal';
$LNG['ad_editor_title'] = 'Editor de cuentas';
$LNG['ad_editor_buildings'] = 'Edificios';
$LNG['ad_editor_ships'] = 'Naves';
$LNG['ad_editor_defenses'] = 'Defensas';
$LNG['ad_editor_researchs'] = 'Investigaciones';
$LNG['ad_editor_officers'] = 'Oficiales';
$LNG['ad_editor_personal'] = 'Datos personales';
$LNG['ad_editor_planets'] = 'Planetas y Lunas';
$LNG['ad_editor_resources'] = 'Recursos';
$LNG['ad_editor_alliances'] = 'Alianzas';
$LNG['ad_editor_authlevels'] = 'Gestionar permisos';

$LNG['ad_add_not_exist'] = '¡No existe la ID!';

//	INVESTIGACIONES - RESEARCHS - FORSCHUNGEN
$LNG['ad_add_tech_success'] = '¡Investigaciones agregadas con éxito!';
$LNG['ad_delete_tech_success'] = '¡Investigaciones borradas con éxito!';
$LNG['ad_research_title'] = 'Editar investigaciones';
$LNG['ad_research'] = 'Investigación';

//	OFICIALES - OFFICIERS - OFFIZIERE
$LNG['ad_offi_title'] = 'Editar oficiales';
$LNG['ad_offi'] = 'Oficiales';
$LNG['ad_add_offi_success'] = 'Oficiales agregados con éxito!';
$LNG['ad_delete_offi_success'] = 'Oficiales borrados con éxito!';

//	RECURSOS - RESOURCES - ROHSTOFFE
$LNG['ad_add_res_sucess'] = 'Recursos agregados con éxito!';
$LNG['ad_delete_res_sucess'] = 'Recursos borrados con éxito!';
$LNG['ad_main_title'] = 'Administración de recursos y tecnologías';

//	NAVES - SHIPS - SCHIFFE
$LNG['ad_ships_title'] = 'Editar naves';
$LNG['ad_ships'] = 'Naves';
$LNG['ad_add_ships_sucess'] = '¡Naves agregadas con éxito!';
$LNG['ad_delete_ships_sucess'] = '¡Naves borradas con éxito!';

//	DEFENSAS - DEFENSES - VERTEIDIGUNG
$LNG['ad_defenses_title'] = 'Editar defensas';
$LNG['ad_defenses'] = 'Defensas';
$LNG['ad_add_defenses_success'] = '¡Defensas agregadas con éxito!';
$LNG['ad_delete_defenses_success'] = '¡Defensas borradas con éxito!';

//	EDIFICIOS - BUILDINGS - GEBÄUDE
$LNG['ad_buildings_title'] = 'Editar edificios';
$LNG['ad_buildings'] = 'Edificios';
$LNG['ad_planet_id'] = 'ID del planeta o luna';
$LNG['ad_levels'] = 'Cantidad de niveles';
$LNG['ad_count'] = 'Cantidad';
$LNG['ad_add_build_success'] = '¡Edificios agregados con éxito!';
$LNG['ad_delete_build_success'] = '¡Edificios borrados con éxito!';

// DATOS PERSONALES - PERSONAL DATA
$LNG['ad_personal_title'] = 'Editar datos personales';
$LNG['ad_personal_name'] = 'Nombre';
$LNG['ad_personal_email'] = 'Correo electrónico';
$LNG['ad_personal_email2'] = 'E-mail Permanente';
$LNG['ad_personal_pass'] = 'Contraseña';
$LNG['ad_personal_succes'] = 'Opciones cambiadas con éxito';
$LNG['ad_personal_vacat'] = '¿Modo Vacaciones?';

//	ALIANZA - ALLIANCES - ALLIANZ
$LNG['ad_ally_title'] = 'Editar alianzas';
$LNG['ad_ally_change_id'] = 'Cambiar el lider de la alianza';
$LNG['ad_ally_name'] = 'Editar nombre';
$LNG['ad_ally_tag'] = 'Editar Etiqueta de Alianza';
$LNG['ad_ally_text1'] = 'Descripción de la Alianza';
$LNG['ad_ally_text2'] = 'Texto Interno';
$LNG['ad_ally_text3'] = 'Plantilla de Solicitud';
$LNG['ad_ally_delete'] = 'Eliminar Alianza';
$LNG['ad_ally_delete_u'] = 'Eliminar Usuario';
$LNG['ad_ally_user_id'] = '(Ingresar ID de Usuario)';
$LNG['ad_ally_succes'] = 'Operación realizada con éxito';
$LNG['ad_ally_not_exist3'] = 'El usuario no existe o no es un miembro de la Alianza';
$LNG['ad_ally_not_exist'] = '¡La alianza no existe!';
$LNG['ad_ally_not_exist2'] = '¡El usuario no existe!';

//	PLANETAS Y LUNAS - PLANETS AND MOONS - PLANETEN UND MONDE
$LNG['ad_pla_title'] = 'Editar Planetas y/o Lunas';
$LNG['ad_pla_edit_name'] = 'Editar nombre';
$LNG['ad_pla_change_id'] = 'Cambiarle dueño (Ingresar ID del usuario)';
$LNG['ad_pla_edit_diameter'] = 'Editar Diámetro';
$LNG['ad_pla_edit_fields'] = 'Editar campos';
$LNG['ad_pla_delete_b'] = 'Eliminar todos los Edificios';
$LNG['ad_pla_delete_s'] = 'Eliminar todas las Naves';
$LNG['ad_pla_delete_d'] = 'Eliminar todas las Defensas';
$LNG['ad_pla_delete_hd'] = 'Eliminar Cola de Construcción de Hangar y Defensas';
$LNG['ad_pla_delete_cb'] = 'Eliminar Cola de Construcción de Edificios';
$LNG['ad_pla_delete_planet'] = 'Eliminar Planeta';
$LNG['ad_pla_title_a'] = 'If you have a moon also changed hands this will';  // ???
$LNG['ad_pla_title_l'] = 'En caso de tener una luna también ésta sera cambiada de posición';
$LNG['ad_pla_change_p'] = 'Cambiar posición del planeta';
$LNG['ad_pla_change_pp'] = 'Marcar para efectuar el cambio de posición';  // ???
$LNG['ad_pla_succes'] = 'Cambios efectuados con éxito';
$LNG['ad_pla_error_planets'] = '¡Las lunas no pueden cambiarse de dueño!';
$LNG['ad_pla_error_user'] = '¡El usuario no existe!';
$LNG['ad_pla_error_planets2'] = '¡El planeta no existe!';
$LNG['ad_pla_error_planets3'] = '¡Las coordenadas solicitadas ya estan en uso!';
$LNG['ad_pla_error_planets4'] = '¡No podes mover la luna a un planeta que ya tiene una!';
$LNG['ad_pla_error_planets5'] = '¡Debe existir un Planeta en las coordenadas seleccionadas!';
$LNG['ad_pla_delete_planet_s'] = 'Planeta borrado con éxito';
//###########################################################//

//---------------	PANEL DE SUSPENSIÓN - BAN PANEL - BANN PANEL	------------------------//
$LNG['bo_the_player'] = 'El jugador ';
$LNG['bo_the_player2'] = 'Al jugador ';
$LNG['bo_banned'] = ' fue suspendido correctamente.';
$LNG['bo_unbanned'] = ' se le ha levantado la suspensión correctamente.';  // [Sperre aufgehoben ?]
$LNG['bo_username'] = 'Nombre de jugador';
$LNG['bo_vacaations'] = '¿Modo Vacaciones?';
$LNG['bo_reason'] = 'Razón de la suspensión';
$LNG['bo_time'] = 'Tiempo de suspensión';
$LNG['bo_vacation_mode'] = 'Modo Vacaciones';
$LNG['bo_ban_player'] = 'Suspender/Editar suspensión';
$LNG['bo_unban_player'] = 'Levantar suspensión';
$LNG['bo_user_doesnt_exist'] = '¡El jugador no existe!';
$LNG['bo_user_select'] = 'Seleccionar...';
$LNG['bo_select_title'] = 'Mostrar nombres que empiezen con';
$LNG['bo_suspended_panel'] = 'Panel de suspensión';
$LNG['bo_bbb_go_back'] = '[ Volver ]';
$LNG['bo_bbb_go_act'] = '[ Recargar ]';
$LNG['bo_permanent'] = 'Bloqueo Permanente';
$LNG['bo_bbb_title_1'] = 'Sistema de suspensión';
$LNG['bo_bbb_title_2'] = 'Establecer fecha en la que perdera la suspensión';
$LNG['bo_bbb_title_3'] = 'Sistema de suspensión<br><font color=red>Atención, este usuario ya esta suspendido';
$LNG['bo_bbb_title_4'] = 'Para restar dias, horas, etc agrega un signo menos ( - ) delante del número, Ejemplo: -5';
$LNG['bo_bbb_title_5'] = 'Suspendido hasta el';
$LNG['bo_bbb_title_6'] = 'Cambiar fecha';
$LNG['bo_characters_1'] = 'Caracteres disponibles: ';
$LNG['bo_characters_suus'] = '&nbsp; (Suspendido)';
$LNG['bo_order_username'] = '[Ordenar por nombre]';
$LNG['bo_order_id'] = '[Ordenar por ID]';
$LNG['bo_order_banned'] = '[Ver suspendidos]';
$LNG['bo_total_users'] = 'Usuarios totales: ';
$LNG['bo_total_banneds'] = 'Usuarios suspendidos: ';
$LNG['bo_ban'] = 'Bloqueo';
$LNG['bo_unban'] = 'Desbloqueo';
//###########################################################//

//---------------	ENCRIPTADOR MD5 - ENCRIPTER MD5	------------------------//
$LNG['et_md5_encripter'] = 'Encriptador de claves (MD5)';
$LNG['et_pass'] = 'Contraseña';
$LNG['et_result'] = 'Resultado';
$LNG['et_encript'] = 'Encriptar';
//###########################################################//

//---------------	CONFIGURACIÓN DE ESTADÍSTICAS - STATS CONFIG - Stats-Config	------------------------//
$LNG['cs_title'] = 'Parámetros de las estadísticas';
$LNG['cs_point_per_resources_used'] = 'Valor de 1 punto de estadística';
$LNG['cs_resources'] = 'recursos';
$LNG['cs_users_per_block'] = 'Usuarios por bloque (min. 10)';
$LNG['cs_time_between_updates'] = 'Tiempo entre actualización de estadísticas';
$LNG['cs_minutes'] = 'minutos';
$LNG['cs_points_to_zero'] = '¿La administración puede figurar en el ranking?';
$LNG['cs_access_lvl'] = '¿Hasta que rango pueden figurar en el ranking?';
$LNG['cs_save_changes'] = 'Guardar cambios';
$LNG['cs_timeact_1'] = 'La última actualización se efectuó el: ';
$LNG['cs_yes'] = 'Si';
$LNG['cs_no'] = 'No';
$LNG['cs_no_view'] = 'Ocultar Administradores';
//###########################################################//

//---------------	LISTA DE ERRORES - ERROR LIST - FEHLERLISTE	------------------------//
$LNG['er_errors'] = ' error/es';
$LNG['er_error_list'] = 'Lista de errores';
$LNG['er_dlte_all'] = 'Eliminar todos';
$LNG['er_type'] = 'Tipo';
$LNG['er_data'] = 'Fecha';
//###########################################################//

//---------------	LISTA DE MENSAJES - MESSAGES LIST	------------------------//
$LNG['ml_message_list'] = 'Lista de mensajes';
$LNG['ml_type_submit'] = 'Enviar';
$LNG['ml_id'] = '#ID';
$LNG['ml_sender'] = 'Remitente';
$LNG['ml_receiver'] = 'Destinatario';
$LNG['ml_date'] = 'Fecha';
$LNG['ml_type'] = 'Tipo';
$LNG['ml_subject'] = 'Sujeto';
$LNG['ml_date_range'] = 'Período de Tiempo';

$LNG['ml_page'] = 'Página';

//###########################################################//

//---------------	MENSAJE GLOBAL - GLOBAL MESSAGE - Globale Nachrichten	------------------------//
$LNG['ma_message_sended'] = '¡Su mensaje ha sido enviado!';
$LNG['ma_subject_needed'] = '¡Debes escribir un asunto!';
$LNG['ma_send_global_message'] = 'Mensaje global';
$LNG['ma_subject'] = 'Asunto';
$LNG['ma_characters'] = 'Caracteres disponibles';
$LNG['ma_none'] = 'Mensaje global';
$LNG['ma_message'] = 'Mensaje';
$LNG['ma_mode'] = 'Enviar como';
$LNG['ma_all'] = 'Todos';
$LNG['ma_modes'] = ['Mensaje Interno', 'Correo Electrónico', 'Mensaje interno e email'];
//###########################################################//

//---------------	PÁGINA DE INICIO - OVERVIEW	------------------------//
$LNG['ow_title'] = 'Bienvenido a ultimateXnova';
$LNG['ow_donate'] = 'Donar';
$LNG['ow_welcome_text'] = 'Bienvenido al siempre popular ultimateXnova.  (:';
$LNG['ow_overview'] = 'Panel de Control';
$LNG['ow_support'] = 'Soporte';
$LNG['ow_credits'] = 'Créditos';
$LNG['ow_forum'] = 'Foro';
$LNG['ow_proyect_leader'] = 'Líder del Proyecto';
$LNG['ow_translator'] = 'Traductores';
$LNG['ow_special_thanks'] = 'Agradecimientos especiales';
$LNG['ow_file_detected'] = 'El archivo %s ha sido detectado. Por favor, renombrar o eliminar, a modo que proteger el juego.';
$LNG['ow_config_file_writable'] = 'El archivo config.php se puede escribir, es recomendable que sea colocado en chmod 440 (sólo lectura).';
$LNG['ow_database_errors'] = 'Hay errores en tu base de datos!';
$LNG['ow_smtp_errors'] = '¡Compruebe la configuración de SMTP! - Actualmente no se envían los correos!';
$LNG['ow_dir_not_writable'] = './%s no se puede escribir!';
$LNG['ow_none'] = 'No hay alertas';
$LNG['ow_news'] = 'Noticias';
$LNG['ow_updates'] = 'Últimas Actualizaciones';
$LNG['ow_developers'] = 'Promotor';

//###########################################################//

//---------------	CONFIGURACIÓN DEL JUEGO - GAME CONFIG	------------------------//
$LNG['se_server_parameters'] = 'Parámetros del servidor';
$LNG['se_game_name'] = 'Nombre (Juego)';
$LNG['se_uni_name'] = 'Nombre (Universo)';
$LNG['se_lang'] = 'Idioma';
$LNG['se_general_speed'] = 'Velocidad general';
$LNG['se_normal_speed'] = 'Velocidad normal del juego: 1<br>Velocidad máxima recomendada: 20';
$LNG['se_normal_speed_resoruces'] = 'Velocidad normal de producción: 1<br>Velocidad máxima recomendada: 20';
$LNG['se_normal_speed_fleet'] = 'Velocidad normal de las flotas: 1<br>Velocidad máxima recomendada: 20';
$LNG['se_normal_speed_halt'] = 'Velocidad normal de estacionamiento: 1 <br> Velocidad máxima recomendada: 20';
$LNG['se_fleet_speed'] = 'Velocidad de las flotas';
$LNG['se_resources_producion_speed'] = 'Velocidad de producción';
$LNG['se_expedition_speed'] = 'Factor-Expedición';
$LNG['se_energy_speed'] = 'Factor-Energía';
$LNG['se_forum_link'] = 'Enlace del foro';
$LNG['se_server_op_close'] = '¿Está el juego cerrado?';
$LNG['se_server_status_message'] = 'Mensaje del estado fuera de Linea';
$LNG['se_server_planet_parameters'] = 'Parámetros de los planetas nuevos';
$LNG['se_initial_fields'] = 'Campos iniciales';
$LNG['se_fields'] = 'campos';
$LNG['se_per_hour'] = 'por hora';
$LNG['se_metal_production'] = 'Producción de metal';
$LNG['se_crystal_production'] = 'Producción de cristal';
$LNG['se_deuterium_production'] = 'Producción de deuterio';
$LNG['se_several_parameters'] = 'Ajustes de Parámetros Varios';
$LNG['se_title_admins_protection'] = 'Marcá la casilla para activar la protección y evitar que los administradores y moderadores reciban ataques o cualquier otro tipo de acción de las flotas.';
$LNG['se_admin_protection'] = 'Protección';
$LNG['se_debug_mode'] = 'Modo debug';
$LNG['se_save_parameters'] = 'Guardar parámetros';
$LNG['se_configuration_title'] = 'Configuración';
$LNG['se_server_naame'] = 'Nombre de tu servidor';
$LNG['se_cookie_name'] = 'Nombre de la cookie';
$LNG['se_cookie_advert'] = 'Si cambia el nombre de la cookie todos los jugadores deben iniciar sesión de nuevo. <br> Sólo se utiliza para múltiples universos. <br> El  nombre de la Cookies no puede contener espacios en blanco!';
$LNG['se_debug_message'] = 'Si el modo de depuración está activado se registran todos los comandos SQL. Los administradores pueden observar en una barra, el número de consultas SQL y tiempo de ejecución de secuencias de comandos.';
$LNG['se_def_cdr'] = 'Defensas a escombros';
$LNG['se_ships_cdr'] = 'Naves a escombros';
$LNG['se_def_cdr_message'] = 'Establece el porcentaje de escombros que generarian las defensas después de un ataque';
$LNG['se_ships_cdr_message'] = 'Establece el porcentaje de escombros que generarian las naves después de un ataque';
$LNG['se_noob_protect'] = 'Protección novatos';
$LNG['se_noob_protect2'] = 'Protección N. puntos';
$LNG['se_noob_protect3'] = 'Protección N. puntos limite';
$LNG['se_noob_protect_e2'] = 'Límite de puntos en el que dejas de ser novato';
$LNG['se_noob_protect_e3'] = 'Click para más información';
$LNG['se_recaptcha_whats'] = '¿Qué es reCAPTCHA?';
$LNG['se_recaptcha_head'] = 'reCAPTCHA - Ajustes';
$LNG['se_recaptcha_desc'] = 'reCAPTCHA es un servicio de CAPTCHA gratuíto, que te ayudará a evitar y bloquear Spam-Bots .<br />Para poder utilizar este servicio, es necesario registrarse en reCAPTCHA.net.';
$LNG['se_recaptcha_public'] = 'Clave pública (Public Key):';
$LNG['se_recaptcha_private'] = 'Clave privada (Private Key):';
$LNG['se_recaptcha_active'] = 'Activar reCAPTCHA';
$LNG['se_reg_closed'] = 'Bloquear registro';
$LNG['se_min_build_time'] = 'Tiempo Mínimo de Construcción';
$LNG['se_min_build_time_info'] = 'Aquí se ajusta el tiempo mínimo de construcción de Edificios, Investigaciones, Naves y Defensas. El valor por defecto es 1 segundo.<br>Para desactivarlo insertar el valor 0<br><font color=orange>¡Advertencia: Desactivar esta función puede generar errores!</font>';
$LNG['se_trader_head'] = 'Ajustes de Chatarrero';
$LNG['se_trader_ships'] = 'naves autorizadas:';
$LNG['se_trader_charge'] = 'Tarifa de Mercader:';
$LNG['se_news_head'] = 'Ajustes de Noticias';
$LNG['se_news_active'] = 'Activar Noticias';
$LNG['se_news_limit'] = '¡Máximo de 255 caracteres!';
$LNG['se_news_info'] = 'Si está desactivado, las noticias no serán mostradas en la visión general.';
$LNG['se_news'] = 'Noticias';
$LNG['se_verfiy_mail'] = 'Verificación de Correo Electrónico';
$LNG['se_verfiy_mail_info'] = 'Si esta opción está activada, los usuarios tienen que activar la cuenta a través de un correo electrónico.<br> Nota: Para que funcione es necesario que configures tu servidor SMTP en las opciones a continuación';
$LNG['se_smtp'] = 'Ajustes de SMTP';
$LNG['se_smtp_info'] = 'Ingresa tu configuración de servidor de SMTP aquí. Esto permitirá a 2Monns comunicarse con los jugadores a través de SMTP.';
$LNG['se_mail_active'] = 'Activar Correo';
$LNG['se_mail_use'] = 'Modo de entrega:';
$LNG['se_mail_sel_0'] = 'Función PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Ruta a Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Mail versand:';
$LNG['se_smtp_host'] = 'Host SMTP:';
$LNG['se_smtp_host_info'] = 'Escribe tu dirección de servidor SMTP.';
$LNG['se_smtp_ssl'] = 'Ajustes de seguridad SSL/TLS en el SMTP:';
$LNG['se_smtp_ssl_1'] = 'Sin seguridad';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Aquí se selecciona si es necesaria una conexión segura entre el servidor SMTP y el servidor web. Es requerida en raras ocasiones';
$LNG['se_smtp_port'] = 'Puerto SMTP:';
$LNG['se_smtp_port_info'] = 'Escribe el puerto del servidor SMTP aquí.<br>Estandart: 25';
$LNG['se_smtp_user'] = 'Nombre de usuario SMTP:';
$LNG['se_smtp_pass'] = 'Contraseña SMTP:';
$LNG['se_smtp_sendmail'] = 'Dirección del Remitente:';
$LNG['se_smtp_sendmail_info'] = 'Dirección de Correo de Retorno. No es necesario que sea la misma dirección que el remitente';
$LNG['se_ftp'] = 'Configuración de FTP';
$LNG['se_ftp_info'] = 'El programa ultimateXnova tiene la capacidad de actualizar directamente desde el servidor 2Moon Software Support a través de FTP. Para aprovechar esta característica, es necesario configurar una cuenta FTP en tu servidor y rellenar la información requerida a continuación. Esto NO creará un problema de seguridad en tu servidor, ya que el Software ultimateXnova requiere esta información para realizar la transferencia física a tu servidor';
$LNG['se_ftp_host'] = 'Host FTP:';
$LNG['se_ftp_user'] = 'usuario FTP:';
$LNG['se_ftp_pass'] = 'Contraseña FTP:';
$LNG['se_ftp_dir'] = 'Ruta FTP:';
$LNG['se_ftp_dir_info'] = 'ingresa la ruta a tu directorio raíz del servidor FTP aquí. Es obligatorio que la ruta inicie con una barra (/)!<br>Ejemplo: /httpdocs';
$LNG['se_google'] = 'Configuración de Google Analytics';
$LNG['se_google_info'] = 'Google Analytics es una solución de analítica web para empresas que proporciona información muy valiosa sobre el tráfico del sitio web y la eficacia del plan de marketing. Ahora, gracias a unas funciones potentes, flexibles y fáciles de usar, podrá ver y analizar el tráfico desde una perspectiva totalmente distinta. Google Analytics le ayudará a diseñar anuncios más orientados, a mejorar sus iniciativas de marketing y a crear sitios web que generen más conversiones..';
$LNG['se_google_active'] = '¿Activar Google Analytics?';
$LNG['se_google_key'] = 'Llave de Google Analytics';
$LNG['se_google_key_info'] = 'Clave de Identificación de su sitio web para el seguimiento de Google Analytics. Siempre inicia con UA, Ej.: UA-13185300-3';
$LNG['se_ttf_file'] = 'Ruta al archivo de la fuente (TFF)';
$LNG['se_ttf_file_info'] = 'El archivo TFF es necesario para mostrar correctamente los caracteres cirílicos o chinos en el Banner de estadísticas';
$LNG['se_max_galaxy'] = 'Máx. Galaxias';
$LNG['se_max_galaxy_info'] = 'Cantidad Máxima de Galaxias en el Universo';
$LNG['se_max_system'] = 'Máx. Sistemas';
$LNG['se_max_system_info'] = 'Cantidad Máxima de Sistemas Solares en una Galaxia';
$LNG['se_max_planets'] = 'Max. Planetas';
$LNG['se_max_planets_info'] = 'Cantidad Máxima de Planetas en un Sistema';
$LNG['se_min_player_planets'] = 'Mín. Planetas / Jugador';
$LNG['se_max_player_planets_info'] = 'Número máximo de Colonias sin Investigación';
$LNG['se_max_player_planets'] = 'Máx. Planetas / Jugador';
$LNG['se_min_player_planets_info'] = 'Número máximo de Colonias con Investigación';
$LNG['se_planet_factor'] = 'Multiplicador de planeta.';
$LNG['se_planet_factor_info'] = 'Multiplicador de Tamaño de Planeta';
$LNG['se_max_elements_build'] = 'Máx. Contratos (Edificios)';
$LNG['se_max_elements_build_info'] = 'Cantidad Máxima de Edificios en cola de construcción';
$LNG['se_max_elements_tech'] = 'Máx. Contratos (Investigación)';
$LNG['se_max_elements_tech_info'] = 'Cantidad Máxima de investigaciones en cola de Investigación';
$LNG['se_max_elements_ships'] = 'Máx. Ordenes (Naves)';
$LNG['se_max_elements_ships_info'] = 'Cantidad Máxima de naves en cola del Hangar';
$LNG['se_max_fleet_per_build'] = 'Máx. Flotas / Misiones';
$LNG['se_max_fleet_per_build_info'] = 'Cantidad Máxima de naves por orden en el Hangar';
$LNG['se_max_overflow'] = 'Desborde de Almacenes';
$LNG['se_max_overflow_info'] = 'Factor, cantidad de recursos que pueden producirse con Almacenes llenos';
$LNG['se_moon_factor'] = 'Probabilidad de Luna';
$LNG['se_moon_factor_info'] = 'Factor que aumenta o reduce la probabilidad de la formación de una Luna';
$LNG['se_moon_chance'] = 'Máx. probabilidad de Luna';
$LNG['se_moon_chance_info'] = 'Probabilidad máxima de que se forme una Luna';
$LNG['se_darkmatter_cost_trader'] = 'Costos de Mercader';
$LNG['se_darkmatter_cost_trader_info'] = 'Cargos en materia oscura por las operaciones del Mercader';
$LNG['se_factor_university'] = 'Factor de Universidad ';
$LNG['se_factor_university_info'] = 'Indica, en cuanto porcentaje reduce la universidad, el tiempo de investigación';
$LNG['se_max_fleets_per_acs'] = 'Máx Flota / CAS';
$LNG['se_max_fleets_per_acs_info'] = 'Cantidad Máxima de Flotas en un ataque combinado (CAS)';
$LNG['se_vmode_min_time'] = 'Mín. Período Modo Vacaciones';
$LNG['se_vmode_min_time_info'] = 'Especifica la duración minima que un usuario debe estar en modo vacaciones. (En Segundos)';
$LNG['se_gate_wait_time'] = 'Recarga Salto Cuántico';
$LNG['se_gate_wait_time_info'] = 'Indica el tiempo para el reuso del Salto Cuántico (en segundos)';
$LNG['se_metal_start'] = 'Metal Inicial';
$LNG['se_metal_start_info'] = 'Especifíca la cantidad de Metal presente en un nuevo Planeta.';
$LNG['se_crystal_start'] = 'Cristal Inicial';
$LNG['se_crystal_start_info'] = 'Especifíca la cantidad de Cristal presente en un nuevo Planeta.';
$LNG['se_deuterium_start'] = 'Deuterio Inicial';
$LNG['se_deuterium_start_info'] = 'Especifíca la cantidad de Deuterio presente en un nuevo Planeta.';
$LNG['se_darkmatter_start'] = 'Materia Oscura Inicial';
$LNG['se_darkmatter_start_info'] = 'Especifíca la cantidad de Materia Oscura presente en un nuevo Usuario.';
$LNG['se_debris_moon'] = 'Eliminar Campo de Escombros';
$LNG['se_debris_moon_info'] = 'Elimina los Escombros una vez que se creo la Luna.';
$LNG['se_deuterium_cost_galaxy'] = 'Costo de Visión galaxia';
$LNG['se_deuterium_cost_galaxy_info'] = 'Costo en Deuterio / Vista de Galaxia';
$LNG['se_buildlist'] = 'Ajustes de Edificios';
$LNG['se_player_settings'] = 'Ajustes del Jugador';
$LNG['se_days'] = 'Días';
$LNG['se_del_oldstuff'] = 'Borrar Mensajes luego ';
$LNG['se_del_oldstuff_info'] = 'Elimina Mensajes y Reportes de Combate luego de X Días.';
$LNG['se_del_user_manually'] = 'Eliminar Jugadores luego de ';
$LNG['se_del_user_manually_info'] = 'Elimina Jugadores que tienen activo eliminar cuenta luego de X Días.';
$LNG['se_del_user_automatic'] = 'Eliminar Inactivos luego de ';
$LNG['se_del_user_automatic_info'] = 'Elimina los jugadores que no han ingresado luego de X días';
$LNG['se_del_user_sendmail'] = 'Enviar Recordatorio';
$LNG['se_del_user_sendmail_info'] = 'Envia recordatorios a los usuarios que no se han logeado en X días';
$LNG['se_sendmail_inactive'] = 'Activar Alertas por Correo Electrónico';
$LNG['se_ref'] = 'Enlace de Referido';
$LNG['se_ref_active'] = 'Activar Enlace de Referido';
$LNG['se_ref_active_info'] = 'El enlace de Referido le da al usuario la posibilidad de invitar amigos. Por los referidos el usuario obtendrá un bono';
$LNG['se_ref_bonus'] = 'Bono de Referido';
$LNG['se_ref_bonus_info'] = 'Cantidad de Materia oscura que recibe el usuario por jugador reclutado';
$LNG['se_ref_minpoints'] = 'Puntos Mín. para Bonus';
$LNG['se_ref_minpoints_info'] = 'El jugador reclutado debe alcanzar un mínimo de puntos para que se bonifique al Usuario';
$LNG['se_ref_max_referals'] = 'Referidos Máximos';
$LNG['se_ref_max_referals_info'] = 'Máximos jugadores que puede Reclutar un usuario';
$LNG['se_server_colonisation_config'] = 'Configuración de Colonización';
$LNG['se_planets_min'] = 'Max. Planetas Colonizables sin investigación';
$LNG['se_planets_min_info'] = 'Desde el principio, el jugador tiene la opción de colonizar la cantidad especificada de planetas';
$LNG['se_planets_tech'] = 'Max. Número de Planetas adicionales por la investigación planetaria';
$LNG['se_planets_tech_info'] = 'A través de investigaciones de astrofísica, el jugador tiene la opción de colonizar la cantidad máxima especificada, además de los planetas.';
$LNG['se_planets_officers'] = 'Max número de planetas adicionales por Oficiales';
$LNG['se_planets_officers_info'] = 'A través de los Oficiales, el jugador tiene la opción de colonizar la cantidad máxima especificada, además de los planetas.';
$LNG['se_planets_per_tech'] = 'Planetas adicionales por cada nivel de la investigación.';
$LNG['se_planets_per_tech_info'] = 'Por cana nivel de la investigación, el jugador puede colonizar el número especificado de planetas adicionales.';
$LNG['se_silo_factor'] = 'Factor del Silo de Misiles';
$LNG['se_silo_factor_info'] = 'Factor de Tamaño para el Silo';
$LNG['se_timzone'] = 'Zona Horaria de Unis';
$LNG['se_max_dm_missions'] = 'Max. de misiones actuales en paralelo de Busqueda de DM';
$LNG['se_alliance_create_min_points'] = 'Número mínimo de puntos necesarios para crear una alianza';
$LNG['se_disclaimer_address'] = 'Dirección';
$LNG['se_disclaimer_phone'] = 'Número de Teléfono';
$LNG['se_disclaimer_mail'] = 'Dirección de E-Mail';
$LNG['se_disclaimer_notice'] = 'Para obtener más información';
$LNG['se_show_not_learned_ships'] = "Mostrar naves que aún no han sido investigadas";
$LNG['se_show_not_learned_buildings'] = "Mostrar edificios que aún no han sido investigados";
$LNG['se_show_not_learned_tech'] = "Mostrar tecnologías que aún no han sido investigadas";
$LNG['se_show_tech_without_research_center'] = "Mostrar tecnologías antes de construir el centro de investigación";
$LNG['se_show_ships_without_shipyard'] = "Mostrar naves antes de construir el astillero";

//###########################################################//

//---------------	MODERACIÓN - MODERATION	------------------------//
//	PERMISOS - PERMISSIONS
$LNG['mod_title'] = 'Administrar Permisos';
$LNG['mod_range'] = 'Rango';
$LNG['mod_power_view'] = 'Permiso de observación';
$LNG['mod_power_edit'] = 'Permiso de editar';
$LNG['mod_power_config'] = 'Permiso de configurar el juego';
$LNG['mod_power_tools'] = 'Permiso de manipular herramientas';
$LNG['mod_power_loog'] = 'Sus movimientos dentro del panel seran grabados en el historial';

//	NIVELES DE AUTORIDAD - AUTHLEVELS
$LNG['ad_authlevel_title'] = 'Rangos';
$LNG['ad_authlevel_name'] = 'Nombre';
$LNG['ad_authlevel_auth'] = 'Rango';
$LNG['ad_authlevel_succes'] = 'Rango modificado con éxito';
$LNG['ad_authlevel_error'] = '¡El usuario ya tiene ese rango!';
$LNG['ad_authlevel_error_2'] = '¡Ingresa solo un usuario!';
$LNG['ad_authlevel_error_3'] = '¡No se le puede cambiar el rango al creador del juego!';
$LNG['ad_authlevel_insert_id'] = 'Ingresar ID manualmente (Opcional)';
$LNG['ad_authlevel_aa'] = '[Ver Administradores]';
$LNG['ad_authlevel_oo'] = '[Ver Operadores]';
$LNG['ad_authlevel_mm'] = '[Ver Moderadores]';
$LNG['ad_authlevel_jj'] = '[Ver Jugadores]';
$LNG['ad_authlevel_tt'] = '[Ver Todos]';
//###########################################################//

//---------------	FLOTAS EN VUELO - FLYING FLEETS	------------------------//

$LNG['ff_fleetid'] = "ID";
$LNG['ff_mission'] = 'Tipo Mision';
$LNG['ff_starttime'] = "Hora de inicio";
$LNG['ff_ships'] = "Naves";
$LNG['ff_startuser'] = "Usuario Inicial";
$LNG['ff_startplanet'] = "Planeta Inicial";
$LNG['ff_arrivaltime'] = "Llegada";
$LNG['ff_targetuser'] = "Usuario Objetivo";
$LNG['ff_targetplanet'] = "Planeta Objetivo";
$LNG['ff_endtime'] = "Hora de Regreso";
$LNG['ff_holdtime'] = "Tiempo de Estacionamiento";
$LNG['ff_del'] = "Evento Eliminado";
$LNG['ff_lock'] = 'Bloquear';
$LNG['ff_unlock'] = 'Desbloquear';

$LNG['ff_no_fleets'] = 'No hay flotas en vuelo';

//###########################################################//

//---------------	ACTUALIZACIÓN DE ESTADISTICAS - UPDATE STATS	------------------------//
$LNG['sb_top_memory'] = 'Memoria: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Memoria consumida al final: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Memoria consumida al inicio: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = '<br>';
$LNG['sb_stats_updated'] = 'Estadísticas Actualizadas con éxito:<br>';
$LNG['sb_sql_counts'] = 'Querys SQL: %d';
//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	------------------------//
$LNG['ul_sure_you_want_dlte'] = '¿Estás seguro que deseas eliminar ';
//###########################################################//

//---------------	MENU	------------------------//
$LNG['mu_general'] = 'General';
$LNG['mu_connected'] = 'Conectados';
$LNG['mu_settings'] = 'Configuración';
$LNG['mu_improved_game_settings'] = "Configuración mejorada del juego";
$LNG['mu_unisettings'] = 'Conf. de Universo';
$LNG['mu_chat'] = 'Conf. Chat';
$LNG['mu_global_message'] = 'Mensaje Global';
$LNG['mu_users_settings'] = 'Conf. de Usuarios';
$LNG['mu_add_delete_resources'] = 'Editor de Cuentas';
$LNG['mu_stats_options'] = 'Opciones de Estadísticas';
$LNG['mu_manage_users'] = 'Administrar usuarios';
$LNG['mu_ban_options'] = 'Panel de Sanciones';
$LNG['mu_moon_options'] = 'Gestión de Lunas';
$LNG['mu_observation'] = 'Observación';
$LNG['mu_flying_fleets'] = 'Flotas en Vuelo';
$LNG['mu_user_list'] = 'Lista de Usuarios';
$LNG['mu_moon_list'] = 'Lista de Lunas';
$LNG['mu_mess_list'] = 'Lista de Mensajes';
$LNG['mu_planet_list'] = 'Lista de Planetas';
$LNG['mu_error_list'] = 'Log de Errores';
$LNG['mu_active_planets'] = 'Planetas Activos';
$LNG['mu_tools'] = 'Herramientas';
$LNG['mu_md5_encripter'] = 'Encriptador MD5';
$LNG['mu_optimize_db'] = 'Base de Datos';
$LNG['mu_manual_points_update'] = 'Actualizar Puntos Manualmente';
$LNG['mu_mpu_confirmation'] = 'El update de puntos es automático, de todas formas puedes realizarlo manualmente si lo deseas haciendo click aqui ¿Deseas continuar?';
$LNG['mu_search_page'] = 'Busqueda Avanzada';
$LNG['mu_info_account_page'] = 'Información de Cuenta';
$LNG['mu_planets_options'] = 'Opciones de Planetas';
$LNG['mu_user_logs'] = 'Log';
$LNG['mu_support'] = 'Tickets de Soporte';
$LNG['mu_module'] = 'Módulos';
$LNG['mu_mod_update'] = 'Contrlo de Ver. de Módulos';
$LNG['mu_fb_options'] = 'Facebook Connect';
$LNG['mu_game_info'] = 'Información';
$LNG['mu_vaild_users'] = 'Actividad de Usuarios';
$LNG['mu_news'] = 'Noticias';
$LNG['mu_multiip_page'] = 'Multi IP';
$LNG['mu_clear_cache'] = 'Limpiar Cache';
$LNG['mu_verify'] = 'Verificar el contenido del juego';
$LNG['mu_cronjob'] = 'Trabajos Cron';
$LNG['mu_logs'] = 'Registro de Acciones';
$LNG['mu_giveaway'] = 'Regalos';
$LNG['mu_disclamer'] = 'Impreso-Ajustes Legales';
$LNG['mu_dump'] = 'Backup-Base de Datos';
$LNG['mu_colony_settings'] = "Configuración de Colonias";
$LNG['mu_relocate_settings'] = "Configuración de Reubicación";
$LNG['mu_collect_mines_settings'] = "Configuración de Recolección de Minas";
$LNG['mu_bots'] = "Bots";
$LNG['mu_planet_fields'] = "Campos del Planeta";
$LNG['mu_expedition_settings'] = "Configuración de Expediciones";
$LNG['mu_create_universe'] = "Crear Nuevo Universo";
$LNG['mu_google_options'] = "Registro con Google";
$LNG['mu_discord_options'] = "Registro con Discord";
$LNG['mu_reset_universe'] = "Reiniciar Universo";

$LNG['vt_error'] = 'Hashfile no está disponible! - Realizar una actualización';
$LNG['vt_fail'] = 'Los archivos modificados';
$LNG['vt_info'] = 'Esta lista contiene los archivos que han sido modificados y no coincidir con el original.<br> Si usted no ha cambiado el juego en sí se debe reemplazar los archivos con los originales';
$LNG['vt_head'] = 'Revisar los Archivos del Juego';
$LNG['vt_filephp'] = 'Archivos-PHP';
$LNG['vt_filetpl'] = 'Archivos-Template';
$LNG['vt_filecss'] = 'Archivos-Style';
$LNG['vt_filejs'] = 'Archivos-Javascript';
$LNG['vt_fileimg'] = 'Archivos-Imagen';
$LNG['vt_filehtaccess'] = 'Archivos-htaccess';
$LNG['vt_all'] = 'Comprobar todos los Archivos';
$LNG['vt_fileok'] = 'Archivos OK';
$LNG['vt_filefail'] = 'Archivos Modificados ';
$LNG['vt_filenew'] = 'Archivos Nuevos';
$LNG['vt_fileerror'] = 'Error';
$LNG['vt_loadfile'] = 'Cargar Lista de Archivos';

//###########################################################//

$LNG['cc_cache_clear'] = 'Cache limpiado correctamente';

//---------------	REINICIO DE UNIVERSO - RESET UNIVERSE	------------------------//
$LNG['re_reset_universe'] = 'Reiniciar Universo';
$LNG['re_reset_universe_confirmation'] = 'Al pulsar OK, Reiniciaras el universo a sus valores por defecto. ESTA OPERACIÓN NO ES REVERSIBLE! es tu responsabilidad de hacer una copia de seguridad de la base de datos.<br> Si *reinicias* las cuentas de usuario no se eliminarán.';
$LNG['re_player_and_planets'] = 'Jugadores y Planetas';
$LNG['re_reset_player'] = 'Reiniciar Jugadores (eliminar todos)';
$LNG['re_reset_planets'] = 'Reiniciar Planetas (eliminar colonias)';
$LNG['re_reset_moons'] = 'Reiniciar Lunas';
$LNG['re_defenses_and_ships'] = 'Hangar y Defensas';
$LNG['re_defenses'] = 'Reiniciar defensas';
$LNG['re_ships'] = 'Reiniciar naves';
$LNG['re_reset_hangar'] = 'Reiniciar colas en hangares y defensas';
$LNG['re_buldings'] = 'Edificios';
$LNG['re_buildings_pl'] = 'Reiniciar edificios en planetas';
$LNG['re_buildings_lu'] = 'Reiniciar edificios en lunas';
$LNG['re_reset_buldings'] = 'Reiniciar cola de edificios';
$LNG['re_inve_ofis'] = 'Investigaciones y oficiales';
$LNG['re_ofici'] = 'Reiniciar oficiales';
$LNG['re_investigations'] = 'Reiniciar investigaciones';
$LNG['re_reset_invest'] = 'Reiniciar cola de investigaciones';
$LNG['re_resources'] = 'Recursos';
$LNG['re_resources_dark'] = 'Reiniciar materia oscura';
$LNG['re_resources_met_cry'] = 'Reiniciar metal, cristal y deuterio';
$LNG['re_general'] = 'General';
$LNG['re_reset_notes'] = 'Reiniciar notas';
$LNG['re_reset_rw'] = 'Reiniciar reportes de batallas';
$LNG['re_reset_buddies'] = 'Reiniciar lista de amigos';
$LNG['re_reset_allys'] = 'Reiniciar alianzas';
$LNG['re_reset_fleets'] = 'Reiniciar flotas';
$LNG['re_reset_errors'] = 'Reiniciar lista de errores';
$LNG['re_reset_banned'] = 'Reiniciar baneados';
$LNG['re_reset_messages'] = 'Reiniciar mensajes';
$LNG['re_reset_statpoints'] = 'Reiniciar estadisticas';
$LNG['re_reset_all'] = 'Reiniciar TODO el universo';
$LNG['re_reset_excess'] = 'Universo reiniciado de nuevo.';
//###########################################################//

//---------------	INFORMACIÓN DE CUENTAS - DATA ACCOUNTS	------------------------//
$LNG['ac_user_id_required'] = '¡Debes seleccionar algun usuario!';
$LNG['ac_select_one_id'] = '¡Por favor, elegí solo un usuario!';
$LNG['ac_no_character'] = '¡No se aceptan letras, solo numeros!';
$LNG['ac_select_id_num'] = 'Escribir el ID manualmente (Opcional)';
$LNG['ac_select_username'] = 'Seleccionar usuario';
$LNG['ac_username_doesnt'] = '¡No existe ese usuario!';
$LNG['ac_title'] = 'Información detallada de cuentas';
$LNG['ac_title_entry'] = 'Información detallada de ';
$LNG['ac_more'] = '(Más)';
$LNG['ac_no_ally'] = 'No tiene alianza';
$LNG['ac_moon'] = 'Luna';
$LNG['ac_enter_user_id'] = 'Seleccionar usuario';
$LNG['ac_minimize_maximize'] = 'Minimizar/Maximizar';
$LNG['ac_account_data'] = 'Datos de la cuenta';
$LNG['ac_name'] = 'Nombre';
$LNG['ac_checkip_title'] = 'Comprobación de IP';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Email Permanente';
$LNG['ac_auth_level'] = 'Rango';
$LNG['ac_on_vacation'] = '¿En vacaciones?';
$LNG['ac_banned'] = '¿Suspendido?';
$LNG['ac_alliance'] = 'Alianza';
$LNG['ac_reg_ip'] = 'IP del Registro';
$LNG['ac_last_ip'] = 'Ultimo IP';
$LNG['ac_home_planet_id'] = 'ID Planeta Principal';
$LNG['ac_home_planet_coord'] = 'Coordenadas del P. Principal';
$LNG['ac_user_system'] = 'Sistema del Usuario';
$LNG['ac_detailed_planet_moon_info'] = 'Informacion detallada de planetas y lunas';
$LNG['ac_id_names_coords'] = 'ID, Nombres y Coordenadas';
$LNG['ac_coords'] = 'Coordenada';
$LNG['ac_diameter'] = 'Diámetro';
$LNG['ac_fields'] = 'Campos';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Investigaciones y Oficiales';
$LNG['ac_recent_destroyed_planets'] = 'Planetas destruidos recientemente';
$LNG['ac_no_moons'] = 'El jugador no tiene lunas';
$LNG['ac_total_points'] = 'Total: ';
$LNG['ac_points_count'] = 'Puntaje | Conteo';
$LNG['ac_ranking'] = 'Ranking';
$LNG['ac_see_ranking'] = 'Ver estadisticas';
$LNG['ac_ally_ranking'] = 'Estadisticas de la alianza';
$LNG['ac_user_ranking'] = 'Estadisticas del usuario';
$LNG['ac_register_time'] = 'Fecha de registro';
$LNG['ac_register_ally_time'] = 'Fecha de creado';
$LNG['ac_act_time'] = 'Fecha de la ultima actividad';
$LNG['ac_info_ally'] = 'Información de la alianza ';
$LNG['ac_leader'] = 'Lider';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'Nombre completo';
$LNG['ac_ext_text'] = 'Texto externo';
$LNG['ac_int_text'] = 'Texto interno';
$LNG['ac_sol_text'] = 'Texto de solicitud';
$LNG['ac_image'] = 'Logo de la Alianza';
$LNG['ac_ally_web'] = 'Web de la Alianza';
$LNG['ac_total_members'] = 'Cantidad de miembros';
$LNG['ac_no_text_ext'] = 'La alianza no tiene texto externo';
$LNG['ac_no_text_int'] = 'La alianza no tiene texto interno';
$LNG['ac_no_text_sol'] = 'La alianza no tiene texto de solicitud';
$LNG['ac_no_img'] = 'La alianza no tiene logo';
$LNG['ac_no_web'] = 'La alianza no tiene página web';
$LNG['ac_view_image'] = 'Ver imagen en otra ventana';
$LNG['ac_view_image2'] = 'Ver imagen';
$LNG['ac_view_text_ext'] = 'Ver texto externo';
$LNG['ac_view_text_int'] = 'Ver texto interno';
$LNG['ac_view_text_sol'] = 'Ver texto de solicitud';
$LNG['ac_moons_no'] = '<font color=red>(No tiene lunas)</font>';
$LNG['ac_urlnow'] = 'URL: ';
$LNG['ac_time_destroyed'] = 'Fecha de destrucción total';
$LNG['ac_is_not_destroyed'] = '<font color=red>(No hay planetas destruidos recientemente)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(No tiene alianza)</font>';
$LNG['ac_ali_text_11'] = 'Texto externo';
$LNG['ac_ali_text_22'] = 'Texto interno';
$LNG['ac_ali_text_33'] = 'Texto de solicitud';
$LNG['ac_ali_logo_11'] = 'Logo de la alianza';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Visor de suspensión';
$LNG['ac_suspended_time'] = 'Suspendido el';
$LNG['ac_suspended_longer'] = 'Hasta el';
$LNG['ac_suspended_reason'] = 'Razón';
$LNG['ac_suspended_autor'] = 'Suspendido por';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>Supera el trillón</th></tr><tr><th width=10%><font color=lime>T</font></th><th>Igual que el trillón</th></tr><tr><th width=10%><font color=lime>B</font></th><th>Mayor o igual que el billón</th></tr><tr><th width=10%><font color=lime>M</font></th><th>Mayor o igual que el millón</th></tr><tr><th width=10%><font color=lime>K</font></th><th>Mayor o igual que los mil</th></tr></table>';
$LNG['ac_leyend'] = '[ Leyenda ]';
$LNG['ac_no_rank_level'] = 'No tienes los permisos suficientes para ver la información de éste usuario.';
//###########################################################//

//---------------	BUSCADOR AVANZADO - ADVANCED SEARCH	------------------------//
$LNG['se_no_data'] = "No hay datos";
$LNG['se_intro'] = 'Palabra o letra clave';
$LNG['se_users'] = 'Usuarios';
$LNG['se_planets'] = 'Planetas';
$LNG['se_moons'] = 'Lunas';
$LNG['se_allys'] = 'Alianzas';
$LNG['se_suspended'] = 'Suspendidos';
$LNG['se_vacations'] = 'Vacaciones';
$LNG['se_authlevels'] = 'Administradores';
$LNG['se_inactives'] = 'Inactivos';
$LNG['se_planets_act'] = 'Planetas activos';
$LNG['se_type_typee'] = 'Tipo';
$LNG['se_type_all'] = 'Busqueda normal';
$LNG['se_type_exact'] = 'Busqueda exacta';
$LNG['se_type_last'] = 'Que empieze con X palabra/letra';
$LNG['se_type_first'] = 'Que termine con X palabra/letra';
$LNG['se_search'] = 'Buscar';
$LNG['se_name'] = 'Nombre';
$LNG['se_id_owner'] = 'ID del propietario';
$LNG['se_galaxy'] = 'Galaxia';
$LNG['se_system'] = 'Sistema';
$LNG['se_planet'] = 'Planeta';
$LNG['se_tag'] = 'TAG';
$LNG['se_email'] = 'Correo electrónico';
$LNG['se_auth'] = 'Rango';
$LNG['se_activity'] = 'Ultima actividad';
$LNG['se_ban'] = 'Suspendido';
$LNG['se_vacat'] = 'Vacaciones';
$LNG['se_ban_reason'] = 'Razón';
$LNG['se_ban_time'] = 'Suspendido el';
$LNG['se_ban_limit'] = 'Hasta el';
$LNG['se_ban_author'] = 'Suspendido por';
$LNG['se_search_title'] = 'Buscador avanzado';
$LNG['se_order_list_now'] = 'Ordenar búsqueda';
$LNG['se_input_name'] = 'Nombre';
$LNG['se_input_g'] = 'Galaxia';
$LNG['se_input_s'] = 'Sistema';
$LNG['se_input_p'] = 'Planeta';
$LNG['se_input_inacti'] = 'Inactividad';
$LNG['se_input_submit'] = 'Ordenar';
$LNG['se_input_authlevel'] = 'Autoridad';
$LNG['se_input_email'] = 'E-Mail';
$LNG['se_input_time'] = 'Tiempo';
$LNG['se_input_longer'] = 'Duración';
$LNG['se_input_authlevel'] = 'Autoridad';
$LNG['se_input_prop'] = 'Propietario';
$LNG['se_input_asc'] = 'Ascendiente';
$LNG['se_input_desc'] = 'Descendiente';
$LNG['se_input_activity'] = 'Actividad';
$LNG['se_input_register'] = 'Registro';
$LNG['se_input_members'] = 'Nº Miembros';
$LNG['se_input_members2'] = 'Miembros';
$LNG['se_input_have_moon'] = '¿Tiene luna?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Hay ';
$LNG['se_input_inact'] = ' inactivo/s';
$LNG['se_input_susss'] = ' suspendido/s';
$LNG['se_input_admm'] = ' administrador/es';
$LNG['se_input_allyy'] = ' alianza/s';
$LNG['se_input_planett'] = ' planeta/s';
$LNG['se_input_moonn'] = ' luna/s';
$LNG['se_input_userss'] = ' usuario/s';
$LNG['se_input_vacatii'] = ' usuario/s en vacaciones';
$LNG['se_input_connect'] = ' usuario/s conectados';
$LNG['se_input_act_pla'] = ' planeta/s activos';
$LNG['se_filter_title'] = 'Filtro';
$LNG['se_search_in'] = 'Por';
$LNG['online_users'] = 'Conectados';
$LNG['se_limit'] = 'Límite';
$LNG['se_pagees'] = 'Páginas';
$LNG['se_time_of_page'] = 'Página creada en ';
$LNG['se_expand'] = 'Expander';
$LNG['se_contrac'] = 'Contraer';
$LNG['se__next'] = 'Siguiente';
$LNG['se__before'] = 'Anterior';
$LNG['se_search_info'] = 'Buscar';
$LNG['se_asc_desc'] = 'ASC / DESC';
$LNG['se_search_order'] = 'Orden';
$LNG['se_search_edit'] = 'Editar';
$LNG['se_delete_succes_p'] = 'Borrado con éxito';
$LNG['se_confirm_planet'] = 'El planeta seleccionado sera borrado completamente, ya sea planeta principal o una colonia, ¿deseas continuar?. Nombre del planeta: ';

// BÚSQUEDA EN TABLA DE USUARIOS
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Nombre';
$LNG['se_search_users_2'] = 'Correo electrónico';
$LNG['se_search_users_3'] = 'Última actividad';
$LNG['se_search_users_4'] = 'Fecha de registro';
$LNG['se_search_users_5'] = 'Última IP';
$LNG['se_search_users_6'] = 'Autoridad';
$LNG['se_search_users_7'] = '¿Suspendido?';
$LNG['se_search_users_8'] = '¿Vacaciones?';

// BÚSQUEDA EN TABLA DE PLANETAS
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Nombre';
$LNG['se_search_planets_2'] = "Propietario";
$LNG['se_search_planets_3'] = "Última actividad";
$LNG['se_search_planets_4'] = "Galaxia";
$LNG['se_search_planets_5'] = "Sistema";
$LNG['se_search_planets_6'] = "Planeta";
$LNG['se_search_planets_7'] = "Luna";

// BÚSQUEDA EN TABLA DE SUSPENDIDOS
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Nombre';
$LNG['se_search_banned_2'] = "Fecha de suspensión";
$LNG['se_search_banned_3'] = "Fecha de reactivación";
$LNG['se_search_banned_4'] = "Razón";
$LNG['se_search_banned_5'] = "Autor";

// BÚSQUEDA EN TABLA DE LA ALIANZA
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Nombre';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Lider";
$LNG['se_search_alliance_4'] = "Fecha de creación";
$LNG['se_search_alliance_5'] = "Cantidad de miembros";
//###########################################################//

//---------------	CREADOR - MAKER	------------------------//
$LNG['new_creator_title'] = 'Creador';
$LNG['new_creator_title_u'] = 'Crear/Borrar de usuarios';
$LNG['new_creator_title_p'] = 'Crear/Borrar planetas';
$LNG['new_creator_title_l'] = 'Crear/Borrar lunas';
$LNG['new_creator_coor'] = 'Coordenadas';
$LNG['new_creator_go_back'] = '[ Volver al menú ]';
$LNG['new_creator_refresh'] = '[ Recargar ]';
$LNG['uni_reg'] = 'Universo';
$LNG['user_reg'] = 'Usuario';
$LNG['pass_reg'] = 'Contraseña';
$LNG['pass2_reg'] = 'Repetir Contraseña';
$LNG['email_reg'] = 'Dirección de E-Mail';
$LNG['email2_reg'] = 'Repetir Dirección de E-Mail';
$LNG['lang_reg'] = 'Idioma';

//	CREADOR DE USUARIOS - USERS MAKER
$LNG['new_title'] = 'Crear nuevo usuario';
$LNG['new_user_success'] = 'Usuario creado con éxito';
$LNG['new_add_user'] = 'Crear usuario';
$LNG['new_range'] = 'Rango';
$LNG['new_coord'] = 'Coordenadas';
$LNG['new_email'] = 'Correo electrónico';
$LNG['new_pass'] = 'Contraseña';
$LNG['new_name'] = 'Nombre';

//	CREADOR DE PLANETAS - PLANETS MAKER
$LNG['po_galaxy'] = 'Galaxia';
$LNG['po_system'] = 'Sistema solar';
$LNG['po_planet'] = 'Planeta';
$LNG['po_colony'] = 'Colonia';
$LNG['po_fields_max'] = 'Campos';
$LNG['po_coor_1'] = 'Coordenadas';
$LNG['po_add_planet'] = 'Añadir planeta';
$LNG['po_name_planet'] = 'Nombre del planeta';
$LNG['po_complete_all'] = '¡Datos invalidos o coordenadas ya ocupadas!';
$LNG['po_complete_all2'] = '¡Coordenadas erroneas!';
$LNG['po_complete_succes'] = '¡Planeta creado con éxito! | <a href="AccountEditorPage.php">Editar Planeta</a>';

//	CREADOR DE LUNAS - MOON MAKER
$LNG['mo_moon_added'] = 'Luna agregada con éxito.';
$LNG['mo_moon_unavaible'] = '¡El planeta ya tiene luna!';
$LNG['mo_moon_random'] = 'Aleatorio';
$LNG['mo_planet_doesnt_exist'] = '¡El planeta no existe!';
$LNG['mo_moon_name'] = 'Nombre de la luna';
$LNG['mo_moon'] = 'Luna';
$LNG['mo_diameter'] = 'Diámetro';
$LNG['mo_fields_avaibles'] = 'Campos disponibles';
$LNG['po_add_moon'] = 'Añadir luna';
//###########################################################//

// Support

$LNG['sp_admin_answer'] = '%s (Admin) ha escrito en %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Ticket soporte #%d';
$LNG['sp_answer_message'] = 'En su Ticket #%d ha recibido una respuesta.';
$LNG['sp_admin_closed'] = '%s (Admin) tiene el ticket %s cerrado.';
$LNG['sp_admin_open'] = '%s (Admin) tiene el ticket %s abierto.';

// QuickEditor

$LNG['qe_send'] = 'Enviar';
$LNG['qe_reset'] = 'Resetear';
$LNG['qe_build'] = 'Edificios';
$LNG['qe_tech'] = 'Tecnología';
$LNG['qe_officers'] = 'Oficiales';
$LNG['qe_fleet'] = 'Flota';
$LNG['qe_defensive'] = 'Defensa';
$LNG['qe_resources'] = 'Recursos';
$LNG['qe_id'] = 'ID';
$LNG['qe_username'] = 'Nombre Usuario';
$LNG['qe_planetname'] = 'Nombre Planeta';
$LNG['qe_level'] = 'Nivel';
$LNG['qe_count'] = 'Disponible';
$LNG['qe_input'] = 'Entrada';
$LNG['qe_edit_planet_sucess'] = 'Planeta %s [%d:%d:%d] editado correctamente.';
$LNG['qe_edit_player_sucess'] = 'Usuario %s (ID: %d) editado correctamente.';
$LNG['qe_info'] = 'Información';
$LNG['qe_owner'] = 'Propietario';
$LNG['qe_fields'] = 'Campos';
$LNG['qe_password'] = 'Contraseña';
$LNG['qe_coords'] = 'Coordenadas';
$LNG['qe_hpcoords'] = 'HP-Coordenadas';
$LNG['qe_temp'] = 'Temperatura';
$LNG['qe_change'] = 'Cambiar';
$LNG['qe_authattack'] = 'Protección de Ataques Administrador';
$LNG['qe_submit'] = 'Aceptar';
$LNG['qe_resetr'] = 'Reestablecer';
$LNG['qe_allowmulti'] = 'Permitir Multicuentas';
$LNG['qe_debris'] = "Escombros";
$LNG['qe_err_planet_not_found'] = "Planeta no encontrado, ID de planeta incorrecto.";
$LNG['qe_err_user_not_found'] = "El planeta (ID: %s) no pertenece a ningún usuario, considera eliminarlo de la base de datos.";


//----------------------------------------------------------------------------//
//FacebookSettingPage.php
$LNG['fb_settings'] = 'Opciones de Facebook';
$LNG['fb_active'] = 'Activar la conección con Facebook';
$LNG['fb_api_key'] = 'Facebook API Key';
$LNG['fb_secrectkey'] = 'Facebook Secret Key';
$LNG['fb_info'] = 'Con Facebook Connect los usuarios que están conectados a Facebook, pueden iniciar sesión con un click, o registrarse. <br>  Para utilizar esta característica, debes estar registrado en Faceebok. Además, debes crear una aplicación. Esto se puede hacer en <a href="%s" target="_blank"> %s </ a>. Como URL de conexión, debes introducir la dirección URL del juego. A continuación, de introducir aquí las claves y el juego debería estar listo Facebook. <br> <font Color="red"> de FB Connect, la entrega de correo estará disponible (SMTP settings).</font>';
$LNG['fb_curl_yes'] = '<span style="color:green">cURL Instalado.</span>';
$LNG['fb_curl_no'] = '<span style="color:red">cURL No Instalado. ¡Facebook necesita las extensiones cURL para funcionar!</span>';

//----------------------------------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'Alianza';
$LNG['modul_39'] = 'Simulador de Batalla';
$LNG['modul_2'] = 'Construcción - Edificios';
$LNG['modul_3'] = 'Edificios - Investigaciones';
$LNG['modul_4'] = 'Construcción - Flotas';
$LNG['modul_5'] = 'Edificios - Defensa';
$LNG['modul_6'] = 'Lista de amigos';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'DM-Bank';
$LNG['modul_9'] = 'Flota';
$LNG['modul_10'] = 'Flota - Mercader';
$LNG['modul_41'] = 'Atajos de Flota';
$LNG['modul_11'] = 'Galaxia';
$LNG['modul_12'] = 'Salon de la Fama';
$LNG['modul_13'] = 'Mercader';
$LNG['modul_14'] = 'Info';
$LNG['modul_15'] = 'Imperio';
$LNG['modul_32'] = 'Mision - Reciclar';
$LNG['modul_42'] = 'Mission - AKS';
$LNG['modul_1'] = 'Mision - Atacar';
$LNG['modul_31'] = 'Mision - DM-Mision';
$LNG['modul_30'] = 'Mision - Expedición';
$LNG['modul_33'] = 'Mision - Mantener Posición';
$LNG['modul_35'] = 'Mision - Colonizar';
$LNG['modul_24'] = 'Mision - Espiar';
$LNG['modul_36'] = 'Mision - Despleguar';
$LNG['modul_34'] = 'Mision - Transportar';
$LNG['modul_29'] = 'Mision - Destruir';
$LNG['modul_16'] = 'Noticias';
$LNG['modul_17'] = 'Notas';
$LNG['modul_18'] = 'Oficiales';
$LNG['modul_19'] = 'Phalanx';
$LNG['modul_20'] = 'Player Card';
$LNG['modul_21'] = 'Baneo';
$LNG['modul_40'] = 'Misiles';
$LNG['modul_22'] = 'Records';
$LNG['modul_23'] = 'Recursos';
$LNG['modul_38'] = 'Chatarrero';
$LNG['modul_25'] = 'Estadísticas';
$LNG['modul_37'] = 'Estadísticas Banner';
$LNG['modul_26'] = 'Buscar';
$LNG['modul_27'] = 'Tickets de Soporte';
$LNG['modul_28'] = 'Tecnología';
$LNG['modul_45'] = "Información del Universo";
$LNG['mod_module'] = 'Modulos';
$LNG['mod_info'] = 'Módulos en el Juego<br><font color="red">¡Los administradores pueden entrar en las zonas!</font>';
$LNG['mod_active'] = 'Activado';
$LNG['mod_deactive'] = 'Desactivado';
$LNG['mod_change_active'] = 'Activar';
$LNG['mod_change_deactive'] = 'Desactivar';

//News

$LNG['nws_news'] = 'Noticias';
$LNG['nws_head_create'] = 'Crear Noticia';
$LNG['nws_head_edit'] = 'Editar noticia %s';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Título';
$LNG['nws_date'] = 'Fecha';
$LNG['nws_from'] = 'De';
$LNG['nws_del'] = 'Del';
$LNG['nws_confirm'] = 'Estás seguro de que el mensaje %s sea eliminado?';
$LNG['nws_create'] = 'Crear Noticias';
$LNG['nws_total'] = 'Total %d noticias disponibles';
$LNG['nws_content'] = 'Contenido';

//Mod Versions Control

$LNG['mvc_title'] = 'Título';
$LNG['mvc_author'] = 'Autor';
$LNG['mvc_version'] = 'Versión';
$LNG['mvc_link'] = 'Enlace';
$LNG['mvc_update_yes'] = '¡Una actualización está disponible!';
$LNG['mvc_update_no'] = '¡La última versión ya está instalada!';
$LNG['mvc_update_version'] = 'última Versión';
$LNG['mvc_update_date'] = 'Lanzada';
$LNG['mvc_announcement'] = 'Anuncio';
$LNG['mvc_download'] = 'Descarga';
$LNG['mvc_desc'] = 'Descripción';

//Universe Page
$LNG['uvs_id'] = 'ID';
$LNG['uvs_name'] = 'Nombre';
$LNG['uvs_speeds'] = 'Velocidades';
$LNG['uvs_speeds_full'] = 'Factores que intervienen (Juego/Flota/recursos/Expedición)';
$LNG['uvs_players'] = 'Jugadores';
$LNG['uvs_inactive'] = 'Jugadores Inactivos';
$LNG['uvs_open'] = 'Abierto';
$LNG['uvs_export'] = 'Exportar';
$LNG['uvs_delete'] = 'Eliminar';
$LNG['uvs_actions'] = 'Acciones';
$LNG['uvs_on'] = 'On';
$LNG['uvs_off'] = 'Off';
$LNG['uvs_new'] = 'Crear Universo';
$LNG['uvs_planets'] = 'Planetas';
$LNG['uvs_upload'] = 'Subir';
$LNG['uvs_error'] = 'ERROR: Fichero de Importación Inválido.';
$LNG['uvs_reload'] = 'Recargar';
$LNG['uvs_back'] = 'Atrás';

//Update Page
$LNG['up_weiter'] = 'Actualización';
$LNG['up_kein_update'] = 'No exiten actualizaciones!';
$LNG['up_ok_update'] = 'OK! - Actualizado';
$LNG['up_error_update'] = 'ERROR! - No se pudieron subir los archivos';
$LNG['up_delete_file'] = 'Eliminados correctamente';
$LNG['up_error_delete_file'] = 'ERROR! - No se puede eliminar archivo';
$LNG['up_update_ok_rev'] = 'ACTUALIZACION: OK! Revisión: ';
$LNG['up_download_patch_files'] = 'Descargar fichero Patch';
$LNG['up_aktuelle_updates'] = 'Actualizaciones actuales';
$LNG['up_momentane_version'] = 'Versión momentanea';
$LNG['up_alte_updates'] = 'Actualizaciones antiguas';
$LNG['up_revision'] = 'Revisión ';
$LNG['up_add'] = 'Añadir:';
$LNG['up_edit'] = 'Editar:';
$LNG['up_del'] = 'Eliminar';
$LNG['up_submit'] = 'Enviar';
$LNG['up_version'] = 'Versión';
$LNG['up_chmod_error'] = "No se poseen permisos de escritura en este directorio:\n\n%s";
$LNG['up_need_curl'] = 'Error: cURL no está disponible.<br />El Sistema de Actualizaciones de ultimateXnova requiere cURL para poder descargar los archivos actualizados.';
$LNG['up_no_xml_ext'] = 'Error:. Analizador XML no existe.<br />La actualización del sistema de ultimateXnova, requiere analizador XML para procesar los archivos actuales.';
$LNG['up_offline'] = 'El Servidor de actualización no está disponible en este momento.';

//Chat Page
$LNG['ch_socket_chatid_info'] = 'Esta ID puede ser usada para distinguir diferentes instalaciones de chat utilizando el mismo socket del servidor';
$LNG['ch_socket_port_info'] = 'Define el puerto del servidor socket';
$LNG['ch_socket_ip_info'] = 'Define el  IP del servidor socket usado para conectar desde el lado del servidor hacia los mensajes de actualización';
$LNG['ch_socket_host_info'] = 'Define el nombre del host del servidor socket usado para conectar desde el lado del cliente(Si es seteado vacio se usa el nombre del servidor)';
$LNG['ch_socket_chatid'] = 'Socket ChatID';
$LNG['ch_socket_port'] = 'Puerto Socket';
$LNG['ch_socket_ip'] = 'IP Socket';
$LNG['ch_socket_host'] = 'Nombre del Host Socket';
$LNG['ch_socket_active'] = '¿Socket activo?';
$LNG['ch_socket'] = 'Configuración del servidor Socket';
$LNG['ch_closed'] = '¿Chat cerrado?';
$LNG['ch_allowchan'] = 'Permitir canales Privados';
$LNG['ch_allowmes'] = 'Permitir Mensajes Privados';
$LNG['ch_allowcelmes'] = 'Permitir Borrar Mensajes Propios';
$LNG['ch_logmessage'] = 'Activar Registro de Mensajes';
$LNG['ch_nickchange'] = 'Permitir cambio de Nick';
$LNG['ch_botname'] = 'Nombre del Bot';
$LNG['ch_channelname'] = 'Nombre del Canal Estandart';

//Active Page
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Nombre de usuario';
$LNG['ap_datum'] = 'Fecha';
$LNG['ap_email'] = 'E-Mail';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Activar';
$LNG['ap_status'] = 'Estatus';
$LNG['ap_del'] = 'Del';
$LNG['ap_sicher'] = 'Tú eres fiable que ';
$LNG['ap_entfernen'] = ' para eliminar lo que quieres?';
$LNG['ap_insgesamt'] = 'Completo ';
$LNG['ap_nicht_aktivierte'] = ' usuario no tiene disponible la activación.';
$LNG['ap_nicht_aktivierte_user'] = 'El usuario no activo';

//MultiIPPage
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Usuario';
$LNG['mip_known'] = 'Aprobado?';

//Admin Log
$LNG['log_log'] = 'Log';
$LNG['log_menu'] = 'Visualización de registros';
$LNG['log_admin'] = 'Administrador';
$LNG['log_time'] = 'Tiempo';
$LNG['log_target_user'] = 'Cambiar Jugadores';
$LNG['log_target_planet'] = 'Cambiar Planetas';
$LNG['log_target_universe'] = 'Cambiar Universos';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Ver';
$LNG['log_info'] = 'Informaciónn';
$LNG['log_element'] = 'Elemento';
$LNG['log_old'] = 'Antes';
$LNG['log_new'] = 'Despues';
$LNG['log_player'] = 'Jugador Editado';
$LNG['log_planet'] = 'Planeta Editado';
$LNG['log_settings'] = 'Opciones Editadas';
$LNG['log_present'] = 'Regalos Distribuidos';
$LNG['log_cat'] = 'Elegir una Categoría a Registrar:';
$LNG['log_no_data'] = 'No existen datos en el registro!';
$LNG['log_ssettings'] = 'Configuración del Juego';
$LNG['log_usettings'] = 'Configuración del universo';
$LNG['log_statsettings'] = 'Opciones de Estadísticas';
$LNG['log_chatsettings'] = 'Opciones del Chato';
$LNG['log_disclamersettings'] = 'Impreso';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Universo';

//Cronjobs
$LNG['cronName_referral'] = 'Referencia-Bonus';
$LNG['cronName_statistic'] = 'Estadisticas';
$LNG['cronName_daily'] = 'Tareas Diarias';
$LNG['cronName_cleaner'] = 'Eliminar Archivos Antiguos';
$LNG['cronName_inactive'] = 'Eliminar Inactivos';
$LNG['cronName_tracking'] = 'Enviar Estadísticas globales del servidor.';
$LNG['cronName_databasedump'] = 'Copia de Seguridad-Base de Datos';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Nombre';
$LNG['cronjob_min'] = 'Minuto';
$LNG['cronjob_hours'] = 'Hora';
$LNG['cronjob_dom'] = 'Día';
$LNG['cronjob_month'] = 'Mes';
$LNG['cronjob_dow'] = 'Día ejecución';
$LNG['cronjob_class'] = 'Clase';
$LNG['cronjob_nextTime'] = 'Siguiente Ejecución';
$LNG['cronjob_inActive'] = 'Activo';
$LNG['cronjob_edit'] = 'Editar';
$LNG['cronjob_delete'] = 'Eliminar';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Crear nuevo Trabajo Cron';

$LNG['cronjob_desc'] = 'Aquí está el formulario de entrada de los distintos trabajos cron. Las condiciones son del tipo AND, lo que significa que la tarea programada se ejecuta sólo si se cumplen todas las condiciones seleccionadas. La selección simultánea de los valores individuales en\'día de ejecucion\' y \'dia\' puede conducir a una situación en la que se está ejecutando el trabajo cron de forma irregular, aquí al menos hay que seleccionar una condición, \'Todos\'.<br>\'Todos\' tiene prioridad y anula la configuración de las listas de selección.';
$LNG['cronjob_desc_name'] = 'Nombre de libre elección para identificar los trabajos cron.';
$LNG['cronjob_desc_class'] = 'Entrando en la clase va a seleccionar. Tipos includes/classes/cronjobs/foo.class.php debe ser llamado, \'foo\' ser registrado.';

$LNG['cronjob_error_name'] = 'No se ha introducido Nombre!';
$LNG['cronjob_error_min'] = 'No se han introducido minutos!';
$LNG['cronjob_error_hours'] = 'No se han introducido horas!';
$LNG['cronjob_error_month'] = 'No se han introducido Meses!';
$LNG['cronjob_error_dow'] = 'No se han introducido días de la semana!';
$LNG['cronjob_error_dom'] = 'No se han definido días!';
$LNG['cronjob_error_class'] = 'No se ha definido Clase!';
$LNG['cronjob_error_filenotfound'] = 'El archivo especificado no se ha encontrado: ';
$LNG['cronjob_selectall'] = 'Todo';

$LNG['cronjob_lock'] = 'Bloqueado';
$LNG['cronjob_is_lock'] = 'Sí';
$LNG['cronjob_is_unlock'] = 'No';

$LNG['cronjob_inactive'] = 'Sí';
$LNG['cronjob_active'] = 'No';

// Giveaway
$LNG['ga_success'] = 'Con éxito!';
$LNG['ga_selectplanettype'] = 'Por favor, seleccione al menos un tipo de planeta!';
$LNG['ga_definetarget'] = 'Definición de objetivos';
$LNG['ga_planettypes'] = 'Tipo de Planetas';
$LNG['ga_homecoordinates'] = 'Sólo las coordenadas Principales';
$LNG['ga_no_inactives'] = 'Excluir jugadores inactivos';

// Old SupportTicket Keys
$LNG['supp_header'] = 'Sistema-Soporte';
$LNG['supp_header_g'] = 'Tickets Cerrados';
$LNG['ticket_id'] = '#Ticket-ID';
$LNG['subject'] = 'Tema';
$LNG['status'] = 'Estatus';
$LNG['ticket_posted'] = 'Ticket de';
$LNG['ticket_new'] = 'Nuevo Ticket';
$LNG['input_text'] = 'Descripción:';
$LNG['answer_new'] = 'Deja un Comentario:';
$LNG['text'] = 'Detalles';
$LNG['message_a'] = 'Estatus del Mensaje:';
$LNG['sendit_a'] = 'Tu entrada se ha registrado.';
$LNG['message_t'] = 'Estatus del Ticket:';
$LNG['supp_send'] = 'Enviar';
$LNG['sendit_t'] = 'Ticket introducido.';
$LNG['close_t'] = 'Ticket cerrado.';
$LNG['sendit_error'] = 'Error:';
$LNG['sendit_error_msg'] = 'Se te olvidó escribir algo!';
$LNG['supp_admin_system'] = 'Panel de Administración-Soporte';
$LNG['close_ticket'] = 'Cerrar Ticket';
$LNG['open_ticket'] = 'Abrir Ticket';
$LNG['player'] = 'Nombre del Usuario';
$LNG['supp_ticket_close'] = 'Ticket cerrado';
$LNG['supp_close'] = 'Cerrado';
$LNG['supp_open'] = 'Abierto';
$LNG['supp_admin_answer'] = 'Respuesta-Admin';
$LNG['supp_player_write'] = '%s sigue leyendo %s';
$LNG['supp_player_answer'] = 'Respuesta-Usuario';

// SQL-Dumper

$LNG['du_header'] = 'Copia de seguridad Base de Datos';
$LNG['du_submit'] = 'Enviar';
$LNG['du_select_all_tables'] = 'Todas las Tablas';
$LNG['du_choose_tables'] = 'Elegir Tablas';
$LNG['du_success'] = 'Copia de seguridad creada con éxito! Archivo: %s';
$LNG['du_not_tables_selected'] = 'No Ha seleccionado tablas para hacer las copias de Seguridad!';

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
$LNG['es_factors'] = 'Factores';
$LNG['es_factor_resources'] = 'Factor de cuántos recursos recibe el jugador (1 = Estándar, 2 = El doble, 0.5 = La mitad)';
$LNG['es_factor_ships'] = 'Factor de cuántas naves recibe el jugador (1 = Estándar, 2 = El doble, 0.5 = La mitad)';
$LNG['es_probabilities'] = 'Probabilidades';
$LNG['es_chances_percent_resources'] = 'Probabilidad de encontrar recursos (porcentaje)';
$LNG['es_chances_percent_darkmatter'] = 'Probabilidad de encontrar materia oscura (porcentaje)';
$LNG['es_chances_percent_ships'] = 'Probabilidad de encontrar naves (porcentaje)';
$LNG['es_chances_percent_pirates'] = 'Probabilidad de encontrar piratas (porcentaje)';
$LNG['es_darkmatter_yield'] = 'Rendimiento de materia oscura';
$LNG['ad_infos_no'] = 'No';
$LNG['ad_infos_title'] = 'Información';
$LNG['ad_infos_copy'] = 'Copiar para informe de error';
$LNG['ad_infos_copied'] = 'Copiado';
$LNG['ad_infos_ext'] = 'Extensiones';
$LNG['ml_deleted'] = 'Mensaje borrado';
$LNG['se_storage_producion_speed'] = 'Multiplicador de almacenamiento de recursos';
$LNG['se_messages'] = 'Mensajes';
$LNG['se_message_delete_behavior'] = 'Comportamiento al borrar mensajes';
$LNG['se_message_delete_behavior_0'] = 'Borrar mensajes directamente';
$LNG['se_message_delete_behavior_1'] = 'Borrar mensajes tras un tiempo';
$LNG['se_message_delete_days'] = 'Eliminar definitivamente los mensajes borrados tras x días.';
$LNG['se_daily_bonus_dm'] = 'Bono de conexión: materia oscura por día (0 = desactivado)';
$LNG['se_daily_bonus_streak_dm'] = 'Bono de conexión: extra por cada día seguido';
$LNG['se_daily_bonus_streak_max'] = 'Bono de conexión: la racha cuenta hasta el día';
$LNG['se_disclaimerAddress'] = 'Dirección';
$LNG['se_disclaimerPhone'] = 'Número de teléfono';
$LNG['se_disclaimerMail'] = 'Dirección de correo';
$LNG['se_disclaimerNotice'] = 'Más información';
$LNG['se_disclaimerName'] = 'Nombre / empresa (con forma jurídica)';
$LNG['se_disclaimerResponsible'] = 'Responsable según § 18 (2) MStV (nombre y dirección, vacío = como arriba)';
$LNG['se_disclaimerRegister'] = 'Inscripción registral (tribunal y número, si existe)';
$LNG['se_disclaimerVat'] = 'NIF-IVA (si existe)';
$LNG['an_menu'] = 'Estadísticas y visitantes';
$LNG['an_title'] = 'Estadísticas y visitantes';
$LNG['an_range'] = 'Periodo';
$LNG['an_days'] = 'días';
$LNG['an_visitors_today'] = 'Visitantes hoy';
$LNG['an_visitors_range'] = 'Visitantes en el periodo';
$LNG['an_mobile_share'] = 'Cuota móvil';
$LNG['an_online_now'] = 'En línea (15 min)';
$LNG['an_dau'] = 'Jugadores activos hoy';
$LNG['an_wau'] = 'Activos en 7 días';
$LNG['an_mau'] = 'Activos en 30 días';
$LNG['an_regs_range'] = 'Registros';
$LNG['an_active_share'] = 'Jugadores activos (30 días)';
$LNG['an_chart_visits'] = 'Visitas a las páginas públicas';
$LNG['an_chart_players'] = 'Actividad de los jugadores';
$LNG['an_uniques'] = 'Visitantes';
$LNG['an_views'] = 'Vistas';
$LNG['an_active'] = 'Jugadores activos';
$LNG['an_regs'] = 'Registros';
$LNG['an_top'] = 'Jugadores más activos';
$LNG['an_player'] = 'Jugador';
$LNG['an_days_active'] = 'Días activos';
$LNG['an_points'] = 'Puntos';
$LNG['an_last'] = 'Última conexión';
$LNG['an_weekdays'] = 'Actividad por día de la semana';
$LNG['an_pages'] = 'Páginas';
$LNG['an_page'] = 'Página';
$LNG['an_refs'] = 'Fuentes';
$LNG['an_source'] = 'Fuente';
$LNG['an_empty'] = 'Aún no hay datos en este periodo.';
$LNG['an_no_refs'] = 'Aún no hay visitantes de otros sitios.';
$LNG['an_privacy'] = 'Sin cookies ni direcciones IP almacenadas. Los bots no se cuentan.';
$LNG['an_page_index'] = 'Página de inicio';
$LNG['an_page_register'] = 'Registro';
$LNG['an_page_news'] = 'Noticias';
$LNG['an_page_rules'] = 'Reglamento';
$LNG['an_page_battleHall'] = 'Salón de la Fama';
$LNG['an_page_disclaimer'] = 'Aviso legal';
$LNG['an_page_privacy'] = 'Privacidad';
$LNG['mu_disclaimer'] = 'Ajustes de contacto';
$LNG['adm_unis_title'] = 'Universos';
$LNG['adm_unis_saved'] = 'Nombres guardados.';
$LNG['adm_unis_name'] = 'Nombre';
$LNG['adm_unis_players'] = 'Jugadores';
$LNG['adm_unis_active'] = 'Activos (7 días)';
$LNG['adm_unis_state'] = 'Estado';
$LNG['adm_unis_open'] = 'Abierto';
$LNG['adm_unis_closed'] = 'Cerrado';
$LNG['adm_unis_main'] = 'Principal';
$LNG['adm_unis_settings'] = 'Configuración';
$LNG['adm_unis_save'] = 'Guardar nombres';
$LNG['adm_unis_create_q'] = '¿Seguro que quieres crear un universo nuevo?';
$LNG['se_search_all'] = 'Todos los campos';
$LNG['se_search_placeholder'] = 'Nombre, correo, ID o IP …';
$LNG['qe_name'] = 'Nombre';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Misión - COMERCIAR';
$LNG['modul_46'] = 'Misión - TRANSFERIR';
$LNG['modul_47'] = 'Info del servidor';
$LNG['modul_48'] = 'Alerta de ataque';
$LNG['modul_49'] = 'Reubicar';
$LNG['modul_50'] = 'Expedición automática';
$LNG['modul_51'] = 'Recolectar minas';
$LNG['modul_52'] = 'Simulador de vuelo';
$LNG['modul_53'] = 'Registro de cambios';
$LNG['modul_54'] = 'Login - Noticias';
$LNG['modul_55'] = 'Login - Capturas';
$LNG['modul_56'] = 'Login - Lista de sancionados';
$LNG['modul_57'] = 'Login - Salón de la Fama';
$LNG['modul_58'] = 'Login - Aviso legal';
$LNG['modul_59'] = 'Auth - Google';
$LNG['modul_60'] = 'Auth - Discord';
$LNG['modul_61'] = 'Página de preguntas';
$LNG['modul_62'] = 'Selector de planetas';
$LNG['modul_63'] = 'Buscar escombros';
$LNG['modul_64'] = 'Mercado';
$LNG['theme_adm_login'] = 'Login y página de inicio';
$LNG['theme_adm_login_same'] = 'Mismo color que el universo';
$LNG['theme_adm_bg_3d'] = 'Espacio 3D';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Jugador controlado por el ordenador';
$LNG['se_bot_count'] = '(%d de ellos bots)';
$LNG['bot_col_stance'] = 'Actitud';
$LNG['bot_stance_aggressive'] = 'Agresivo';
$LNG['bot_stance_neutral'] = 'Neutral';
$LNG['bot_stance_passive'] = 'Pasivo';
$LNG['nws_scope'] = 'Visibilidad';
$LNG['nws_scope_both'] = 'Pública y en el juego';
$LNG['nws_scope_public'] = 'Pública';
$LNG['nws_scope_ingame'] = 'En el juego';
$LNG['nws_style'] = 'Diseño';
$LNG['nws_style_default'] = 'Predeterminado';
$LNG['nws_style_info'] = 'Info';
$LNG['nws_style_warn'] = 'Advertencia';
$LNG['nws_style_alert'] = 'Alerta';
$LNG['nws_on_login'] = 'Mostrar en portada de la página de login';
$LNG['news_cat_general'] = 'General';
$LNG['news_cat_update'] = 'Actualización';
$LNG['news_cat_event'] = 'Evento';
$LNG['news_cat_maintenance'] = 'Mantenimiento';
$LNG['news_cat_community'] = 'Comunidad';
$LNG['nws_category'] = 'Categoría';
$LNG['nws_lang_add'] = 'Añadir idioma';
$LNG['nws_lang_base'] = 'Idioma principal';
$LNG['nws_ed_bold'] = 'Negrita';
$LNG['nws_ed_italic'] = 'Cursiva';
$LNG['nws_ed_underline'] = 'Subrayado';
$LNG['nws_ed_strike'] = 'Tachado';
$LNG['nws_ed_heading'] = 'Título';
$LNG['nws_ed_paragraph'] = 'Párrafo';
$LNG['nws_ed_ul'] = 'Lista con viñetas';
$LNG['nws_ed_ol'] = 'Lista numerada';
$LNG['nws_ed_quote'] = 'Cita';
$LNG['nws_ed_link'] = 'Insertar enlace';
$LNG['nws_ed_unlink'] = 'Quitar enlace';
$LNG['nws_ed_clear'] = 'Borrar formato';
$LNG['nws_ed_url'] = 'Dirección del enlace';
