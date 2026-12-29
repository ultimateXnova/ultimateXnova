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
$LNG['es_consider_same_coordinate'] = "Las posiciones ya exploradas rinden menos";
$LNG['es_min_dm_small_event'] = "Mín materia oscura (evento pequeño)";
$LNG['es_max_dm_small_event'] = "Máx materia oscura (evento pequeño)";
$LNG['es_min_dm_large_event'] = "Mín materia oscura (evento grande)";
$LNG['es_max_dm_large_event'] = "Máx materia oscura (evento grande)";
$LNG['es_min_dm_very_large_event'] = "Mín materia oscura (evento muy grande)";
$LNG['es_max_dm_very_large_event'] = "Máx materia oscura (evento muy grande)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Permitir al jugador recolectar minas mientras está bajo ataque";
$LNG['cm_time'] = "Recolección de minas: pausa entre dos recolecciones";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Mover la flota directamente al reubicar";
$LNG['rl_price_dm'] = 'Precio';
$LNG['rl_next_time'] = "Espera hasta el próximo traslado";
$LNG['rl_jump_gate_cd_after_relocate'] = "Salto cuántico bloqueado después";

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
$LNG['cs_death_star_start'] = "Destructor de lunas (cantidad)";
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
$LNG['ad_infos_timezone'] = "Zona horaria (PHP / juego / cuenta)";
$LNG['ad_infos_db_version'] = "Versión de la base de datos";
$LNG['ad_infos_game'] = "Juego";
$LNG['ad_infos_game_version'] = "Versión del juego";
$LNG['ad_infos_game_address'] = "Dirección del juego";
$LNG['ad_infos_game_pfad'] = "Ruta del juego";
$LNG['ad_infos_browser'] = "Navegador";
$LNG['ad_infos_yes'] = "Sí";
$GNL['ad_infos_no'] = "No";
$LNG['ad_infos_active'] = "Activo";
$LNG['ad_infos_inactive'] = "Inactivo";

//---------------	GENERAL	------------------------//
$LNG['adm_username'] = 'Nombre de usuario';
$LNG['adm_password_info'] = '¡Ingrese su contraseña para verificar su identidad!';
$LNG['404_page'] = 'No posees permisos suficientes para ingresar a esta página';
$LNG['adm_cp_title'] = 'Panel de Administración';
$LNG['adm_cp_index'] = 'Inicio';
$LNG['adm_center'] = 'Centro de administración';
$LNG['adm_back_to_game'] = 'Volver al juego';
$LNG['adm_menu_search'] = 'Buscar en el menú …';
$LNG['adm_grp_overview'] = 'Resumen';
$LNG['adm_grp_config'] = 'Bonos y tienda';
$LNG['adm_grp_universe'] = 'Mantenimiento';
$LNG['adm_grp_players'] = 'Jugadores y cuentas';
$LNG['adm_grp_communication'] = 'Comunicación';
$LNG['adm_grp_server'] = 'Servidor y equipo';
$LNG['adm_grp_signin'] = 'Inicio de sesión y registro';
$LNG['bot_control'] = 'Controlar bot';
$LNG['bot_inbox'] = 'Correo de bots';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'No hay mensajes para bots.';
$LNG['bot_inbox_from'] = 'de';
$LNG['bot_inbox_reply_as'] = 'Responder como %s …';
$LNG['bot_inbox_send'] = 'Responder';
$LNG['bot_inbox_mark_read'] = 'Marcar como leído';
$LNG['bot_msg_replied'] = 'Respuesta enviada.';
$LNG['bk_menu'] = 'Copias de seguridad';
$LNG['bk_title'] = 'Copias de seguridad';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Copias locales';
$LNG['bk_tile_last'] = 'Última copia';
$LNG['bk_tile_next'] = 'Próxima copia';
$LNG['bk_tile_targets'] = 'Destinos externos';
$LNG['bk_off'] = 'desactivado';
$LNG['bk_last_result'] = 'Última ejecución:';
$LNG['bk_error'] = 'error';
$LNG['bk_target_local'] = 'Local';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Programación y copias locales';
$LNG['bk_interval'] = 'Cada … horas';
$LNG['bk_interval_hint'] = '0 = solo manual';
$LNG['bk_keep'] = 'Número de copias locales';
$LNG['bk_keep_hint'] = 'número de copias más recientes; las antiguas se borran';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Copiar aquí las copias';
$LNG['bk_protocol'] = 'Protocolo';
$LNG['bk_unencrypted'] = 'sin cifrar';
$LNG['bk_port'] = 'Puerto';
$LNG['bk_host'] = 'Servidor';
$LNG['bk_user'] = 'Usuario';
$LNG['bk_pass'] = 'Contraseña';
$LNG['bk_stored'] = 'guardada, déjalo vacío para conservarla';
$LNG['bk_path'] = 'Carpeta de destino';
$LNG['bk_hostkey'] = 'Clave de host (MD5, opcional)';
$LNG['bk_hostkey_hint'] = 'protege SFTP contra servidores falsos';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'vacío = AWS según la región';
$LNG['bk_s3_region'] = 'Región';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Carpeta en el bucket';
$LNG['bk_s3_key'] = 'Clave de acceso';
$LNG['bk_s3_secret'] = 'Clave secreta';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'URL de la carpeta';
$LNG['bk_run_now'] = 'Crear copia ahora';
$LNG['bk_files'] = 'Copias locales';
$LNG['bk_none'] = 'Aún no hay copias de seguridad.';
$LNG['bk_col_file'] = 'Archivo';
$LNG['bk_col_date'] = 'Creada';
$LNG['bk_col_size'] = 'Tamaño';
$LNG['bk_download'] = 'Descargar';
$LNG['bk_delete'] = 'Eliminar';
$LNG['bk_delete_confirm'] = '¿Eliminar esta copia para siempre?';
$LNG['bk_msg_saved'] = 'Guardado.';
$LNG['bk_msg_done'] = 'Copia creada y enviada a todos los destinos.';
$LNG['bk_msg_partial'] = 'Copia creada, pero al menos un destino ha fallado (ver abajo).';
$LNG['bk_msg_failed'] = 'La copia ha fallado, consulta el registro de errores.';
$LNG['bk_msg_deleted'] = 'Copia eliminada.';
$LNG['sec_menu'] = 'Seguridad y correo';
$LNG['sec_title'] = 'Seguridad y correo';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'Longitud mínima de contraseña';
$LNG['sec_tile_twofa'] = 'Jugadores con doble factor';
$LNG['sec_tile_locked'] = 'Bloqueados ahora';
$LNG['sec_tile_mail_on'] = 'Correo activado';
$LNG['sec_tile_mail_off'] = 'Correo desactivado';
$LNG['sec_rules'] = 'Contraseñas y acceso';
$LNG['sec_min_len'] = 'Longitud mínima';
$LNG['sec_mixed'] = 'Exigir letras y números';
$LNG['sec_common'] = 'Rechazar contraseñas comunes y el propio nombre';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Bloqueo tras intentos fallidos';
$LNG['sec_max_fail'] = 'Intentos fallidos hasta el bloqueo';
$LNG['sec_max_fail_hint'] = 'por cuenta; el triple por IP. 0 = desactivado.';
$LNG['sec_lock_minutes'] = 'Bloqueo (minutos)';
$LNG['sec_twofa'] = 'Doble factor por correo';
$LNG['sec_twofa_players'] = 'Los jugadores pueden activar el doble factor en sus ajustes';
$LNG['sec_twofa_staff'] = 'Obligatorio para admins, operadores y moderadores';
$LNG['sec_twofa_needs_mail'] = 'Sin correo no se puede enviar ningún código, así que se omite el doble factor.';
$LNG['sec_unlock_all'] = 'Quitar todos los bloqueos';
$LNG['sec_mail'] = 'Buzón SMTP';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'Correo activado';
$LNG['sec_mail_use'] = 'Enviar con';
$LNG['sec_smtp_host'] = 'Servidor SMTP';
$LNG['sec_smtp_port'] = 'Puerto';
$LNG['sec_smtp_ssl'] = 'Cifrado';
$LNG['sec_smtp_ssl_none'] = 'ninguno (no recomendado)';
$LNG['sec_smtp_user'] = 'Nombre de usuario';
$LNG['sec_smtp_pass'] = 'Contraseña';
$LNG['sec_smtp_pass_set'] = 'guardada, déjalo vacío para conservarla';
$LNG['sec_smtp_from'] = 'Dirección del remitente';
$LNG['sec_test_mail'] = 'Enviarme correo de prueba';
$LNG['sec_msg_saved'] = 'Guardado.';
$LNG['sec_msg_mailsaved'] = 'Buzón guardado.';
$LNG['sec_msg_testok'] = 'Correo de prueba enviado, revisa tu bandeja.';
$LNG['sec_msg_testfail'] = 'El correo de prueba ha fallado. Revisa las credenciales (registro de errores).';
$LNG['sec_msg_unlocked'] = 'Todos los bloqueos quitados.';
$LNG['oauth_adm_menu'] = 'Proveedores de acceso';
$LNG['oauth_adm_title'] = 'Más proveedores de acceso';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'incompleto';
$LNG['oauth_adm_off'] = 'desactivado';
$LNG['oauth_adm_active'] = 'activo';
$LNG['oauth_adm_enable'] = 'Ofrecer acceso con %s';
$LNG['oauth_adm_client_id'] = 'Client ID';
$LNG['oauth_adm_secret'] = 'Client secret';
$LNG['oauth_adm_secret_set'] = 'guardada, déjalo vacío para conservarla';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Chat';
$LNG['chat_adm_intro'] = 'Ajustes, filtros, puente con Discord, reportes y silencios del chat del juego.';
$LNG['chat_adm_settings'] = 'Ajustes';
$LNG['chat_adm_enabled'] = 'Chat activado (los jugadores pueden escribir)';
$LNG['chat_adm_rooms_multi'] = 'Salas: global (todos los universos), universo, alianza y mensajes directos.';
$LNG['chat_adm_rooms_single'] = 'Salas: universo, alianza y mensajes directos. El chat global aparece a partir de dos universos.';
$LNG['chat_adm_max_len'] = 'Longitud máxima del mensaje';
$LNG['chat_adm_rate_count'] = 'Mensajes por intervalo';
$LNG['chat_adm_rate_window'] = 'Intervalo de tiempo';
$LNG['chat_adm_rate_gap'] = 'Pausa entre dos mensajes';
$LNG['chat_adm_rate_repeat'] = 'Mismo mensaje bloqueado durante';
$LNG['chat_adm_threads'] = 'Hilos en el chat de la alianza';
$LNG['chat_adm_swear'] = 'Palabrotas';
$LNG['chat_adm_swear_hint'] = 'separadas por comas o líneas; también se detectan grafías como 1d10t4 o i d i o t a.';
$LNG['chat_adm_swear_default'] = '(lista estándar)';
$LNG['chat_adm_whitelist'] = 'Enlaces permitidos';
$LNG['chat_adm_whitelist_hint'] = 'los demás enlaces se convierten en [enlace eliminado].';
$LNG['chat_adm_bot_idle'] = 'Charla de bots tras silencio (minutos)';
$LNG['chat_adm_bot_idle_hint'] = '0 = desactivado. Si nadie escribe en ese tiempo, unos bots charlan. Paran en cuanto escribe un jugador.';
$LNG['chat_adm_bot_now'] = 'Iniciar charla de bots';
$LNG['chat_adm_token'] = 'Token del bot';
$LNG['chat_adm_ch_global'] = 'Canal para el chat global';
$LNG['chat_adm_ch_uni'] = 'Canal para %s';
$LNG['chat_adm_ch_admin'] = 'Canal de admins para reportes';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ borra el mensaje en el juego, ✅ descarta el reporte.';
$LNG['chat_adm_sync'] = 'Sincronizar ahora';
$LNG['chat_adm_last_sync'] = 'Última sincronización';
$LNG['chat_adm_reports'] = 'Reportes abiertos';
$LNG['chat_adm_reports_none'] = 'No hay reportes abiertos.';
$LNG['chat_adm_mutes'] = 'Silenciados';
$LNG['chat_adm_mutes_none'] = 'No hay nadie silenciado.';
$LNG['chat_adm_col_time'] = 'Hora';
$LNG['chat_adm_col_room'] = 'Sala';
$LNG['chat_adm_col_author'] = 'Autor';
$LNG['chat_adm_col_text'] = 'Mensaje';
$LNG['chat_adm_col_reporter'] = 'Reportado por';
$LNG['chat_adm_col_player'] = 'Jugador';
$LNG['chat_adm_col_until'] = 'Hasta';
$LNG['chat_adm_col_by'] = 'Por';
$LNG['chat_adm_reason'] = 'Motivo';
$LNG['chat_adm_delete'] = 'Borrar mensaje';
$LNG['chat_adm_dismiss'] = 'Descartar reporte';
$LNG['chat_adm_unmute'] = 'Quitar silencio';
$LNG['chat_adm_already_deleted'] = 'ya borrado';
$LNG['chat_adm_stat_total'] = 'Mensajes';
$LNG['chat_adm_stat_today'] = 'Últimas 24 horas';
$LNG['chat_adm_stat_discord'] = 'Desde Discord';
$LNG['chat_adm_stat_reports'] = 'Reportes';
$LNG['chat_adm_stat_mutes'] = 'Silenciados';
$LNG['chat_adm_msg_saved'] = 'Guardado.';
$LNG['chat_adm_msg_deleted'] = 'Mensaje borrado.';
$LNG['chat_adm_msg_dismissed'] = 'Reporte descartado.';
$LNG['chat_adm_msg_unmuted'] = 'Silencio quitado.';
$LNG['chat_adm_msg_bottalk'] = 'Los bots empiezan a hablar.';
$LNG['chat_adm_msg_nobots'] = 'No hay suficientes bots activos para una conversación.';
$LNG['bot_title'] = 'Bots';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Comportamiento';
$LNG['bot_active'] = 'Bots activos';
$LNG['bot_factor'] = 'Nivel (%)';
$LNG['bot_factor_hint'] = '100 = tan avanzados como el jugador cercano medio';
$LNG['bot_spread'] = 'Margen (± %)';
$LNG['bot_spread_hint'] = 'Cuánto puede desviarse cada bot del factor';
$LNG['bot_range'] = 'Los bots estarán entre el %s %% y el %s %% de los jugadores que los rodean.';
$LNG['bot_radius'] = 'Vecindario (sistemas)';
$LNG['bot_radius_hint'] = 'Los jugadores a ± estos sistemas en la misma galaxia cuentan como vecinos';
$LNG['bot_pace'] = 'Ritmo';
$LNG['bot_pace_hint'] = 'Mejoras por sesión en línea hasta alcanzar el objetivo';
$LNG['bot_alliances'] = 'Los bots pueden fundar alianzas y unirse a ellas';
$LNG['bot_alliance_size'] = 'Máximo de miembros por alianza de bots';
$LNG['bot_create'] = 'Crear bots';
$LNG['bot_count'] = 'Cantidad';
$LNG['bot_galaxy'] = 'Galaxia';
$LNG['bot_galaxy_hint'] = '0 = cerca de jugadores al azar';
$LNG['bot_catch_up'] = 'Subirlos ya al nivel de su vecindario';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Crear bots';
$LNG['bot_run_now'] = 'Jugar una ronda ahora';
$LNG['bot_delete_all'] = 'Eliminar todos los bots';
$LNG['bot_delete_confirm'] = '¿Seguro que quieres eliminar todos los bots de este universo con sus planetas y alianzas?';
$LNG['bot_list'] = 'Bots en este universo';
$LNG['bot_none'] = 'Aún no hay bots.';
$LNG['bot_col_rank'] = 'Puesto';
$LNG['bot_col_name'] = 'Nombre';
$LNG['bot_col_coords'] = 'Planeta principal';
$LNG['bot_col_ally'] = 'Alianza';
$LNG['bot_col_points'] = 'Puntos';
$LNG['bot_col_factor'] = 'Nivel';
$LNG['bot_col_persona'] = 'Estilo';
$LNG['bot_col_ref'] = 'Comparado con';
$LNG['bot_col_online'] = 'Última conexión';
$LNG['bot_persona_balanced'] = 'Equilibrado';
$LNG['bot_persona_miner'] = 'Minero';
$LNG['bot_persona_fleeter'] = 'De flota';
$LNG['bot_persona_turtle'] = 'Tortuga';
$LNG['bot_persona_researcher'] = 'Investigador';
$LNG['bot_scope_near'] = 'jugadores cercanos';
$LNG['bot_scope_galaxy'] = 'jugadores de la galaxia';
$LNG['bot_scope_universe'] = 'jugadores del universo';
$LNG['bot_msg_saved'] = 'Ajustes guardados.';
$LNG['bot_msg_ran'] = 'Los bots han jugado una ronda.';
$LNG['bot_msg_deleted'] = 'Se han eliminado todos los bots.';
$LNG['bot_msg_created'] = '%s bots creados.';
$LNG['adm_dash_status'] = 'Estado del sistema';
$LNG['adm_dash_quick'] = 'Acceso rápido';
$LNG['adm_dash_project'] = 'Proyecto y soporte';
$LNG['adm_dash_credits'] = 'Colaboradores';
$LNG['adm_dash_players'] = 'Jugadores';
$LNG['adm_dash_online'] = 'En línea';
$LNG['adm_dash_tickets'] = 'Tickets abiertos';
$LNG['adm_dash_universe'] = 'Universo';
$LNG['settings_successful'] = "¡Configuración cambiada con éxito!";
//	MISCELÁNEO - MISCELLANEOUS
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


//	INVESTIGACIONES - RESEARCHS - FORSCHUNGEN

//	OFICIALES - OFFICIERS - OFFIZIERE

//	RECURSOS - RESOURCES - ROHSTOFFE

//	NAVES - SHIPS - SCHIFFE

//	DEFENSAS - DEFENSES - VERTEIDIGUNG

//	EDIFICIOS - BUILDINGS - GEBÄUDE
$LNG['ad_planet_id'] = 'ID del planeta o luna';

// DATOS PERSONALES - PERSONAL DATA

//	ALIANZA - ALLIANCES - ALLIANZ
$LNG['ad_ally_change_id'] = 'Cambiar el lider de la alianza';
$LNG['ad_ally_user_id'] = '(Ingresar ID de Usuario)';

//	PLANETAS Y LUNAS - PLANETS AND MOONS - PLANETEN UND MONDE
$LNG['ad_pla_change_id'] = 'Cambiarle dueño (Ingresar ID del usuario)';
$LNG['ad_pla_delete_planet'] = 'Eliminar Planeta';
$LNG['ad_pla_change_p'] = 'Cambiar posición del planeta';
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
$LNG['cs_point_per_resources_used'] = '1 punto equivale a';
$LNG['cs_resources'] = 'recursos';
$LNG['cs_users_per_block'] = 'Usuarios por bloque (min. 10)';
$LNG['cs_time_between_updates'] = 'Tiempo entre actualización de estadísticas';
$LNG['cs_minutes'] = 'minutos';
$LNG['cs_points_to_zero'] = 'Excluir al equipo de las estadísticas';
$LNG['cs_access_lvl'] = 'Desde el rango';
$LNG['cs_save_changes'] = 'Guardar cambios';
$LNG['cs_timeact_1'] = 'La última actualización se efectuó el: ';
$LNG['cs_yes'] = 'Sí';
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
$LNG['ml_id'] = '#ID';
$LNG['ml_type'] = 'Tipo';


//###########################################################//

//---------------	MENSAJE GLOBAL - GLOBAL MESSAGE - Globale Nachrichten	------------------------//
$LNG['ma_all'] = 'Todos';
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
$LNG['ow_developers'] = 'Desarrolladores';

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
$LNG['se_expedition_speed'] = 'Velocidad de expedición';
$LNG['se_energy_speed'] = 'Factor-Energía';
$LNG['se_forum_link'] = 'Enlace del foro';
$LNG['se_server_op_close'] = '¿Está el juego cerrado?';
$LNG['se_server_status_message'] = 'Mensaje del estado fuera de Linea';
$LNG['se_server_planet_parameters'] = 'Parámetros de los planetas nuevos';
$LNG['se_initial_fields'] = 'Campos del planeta principal';
$LNG['se_fields'] = 'campos';
$LNG['se_per_hour'] = 'por hora';
$LNG['se_metal_production'] = 'Producción de metal';
$LNG['se_crystal_production'] = 'Producción de cristal';
$LNG['se_deuterium_production'] = 'Producción de deuterio';
$LNG['se_several_parameters'] = 'Ajustes de Parámetros Varios';
$LNG['se_title_admins_protection'] = 'Marcá la casilla para activar la protección y evitar que los administradores y moderadores reciban ataques o cualquier otro tipo de acción de las flotas.';
$LNG['se_admin_protection'] = 'Protección de administradores';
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
$LNG['se_noob_protect'] = 'Protección de principiantes';
$LNG['se_noob_protect2'] = 'Límite de puntos de la protección';
$LNG['se_noob_protect3'] = 'Factor de puntos de la protección';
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
$LNG['se_trader_ships'] = 'Naves que compra el Mercader de Flotas';
$LNG['se_trader_charge'] = 'Comisión del Mercader de Flotas';
$LNG['se_news_head'] = 'Ajustes de Noticias';
$LNG['se_news_active'] = 'Activar Noticias';
$LNG['se_news_limit'] = '¡Máximo de 255 caracteres!';
$LNG['se_news_info'] = 'Si está desactivado, las noticias no serán mostradas en la visión general.';
$LNG['se_news'] = 'Noticias';
$LNG['se_verfiy_mail'] = 'Verificación de Correo Electrónico';
$LNG['se_verfiy_mail_info'] = 'Si esta opción está activada, los usuarios tienen que activar la cuenta a través de un correo electrónico.<br> Nota: Para que funcione es necesario que configures tu servidor SMTP en las opciones a continuación';
$LNG['se_smtp'] = 'Ajustes de SMTP';
$LNG['se_smtp_info'] = 'Ingresa tu configuración de servidor de SMTP aquí. Esto permitirá a 2Monns comunicarse con los jugadores a través de SMTP.';
$LNG['se_mail_active'] = 'Enviar correos';
$LNG['se_mail_use'] = 'Enviar con';
$LNG['se_mail_sel_0'] = 'Función PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Ruta a Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Mail versand:';
$LNG['se_smtp_host'] = 'Host SMTP:';
$LNG['se_smtp_host_info'] = 'Escribe tu dirección de servidor SMTP.';
$LNG['se_smtp_ssl'] = 'Ajustes de seguridad SSL/TLS en el SMTP:';
$LNG['se_smtp_ssl_1'] = 'Automático';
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
$LNG['se_max_galaxy'] = 'Galaxias';
$LNG['se_max_galaxy_info'] = 'Cantidad Máxima de Galaxias en el Universo';
$LNG['se_max_system'] = 'Sistemas por galaxia';
$LNG['se_max_system_info'] = 'Cantidad Máxima de Sistemas Solares en una Galaxia';
$LNG['se_max_planets'] = 'Planetas por sistema';
$LNG['se_max_planets_info'] = 'Cantidad Máxima de Planetas en un Sistema';
$LNG['se_min_player_planets'] = 'Mín. Planetas / Jugador';
$LNG['se_max_player_planets_info'] = 'Número máximo de Colonias sin Investigación';
$LNG['se_max_player_planets'] = 'Máx. Planetas / Jugador';
$LNG['se_min_player_planets_info'] = 'Número máximo de Colonias con Investigación';
$LNG['se_planet_factor'] = 'Tamaño de las colonias';
$LNG['se_planet_factor_info'] = 'Multiplicador de Tamaño de Planeta';
$LNG['se_max_elements_build'] = 'Encargos en la cola de construcción';
$LNG['se_max_elements_build_info'] = 'Cantidad Máxima de Edificios en cola de construcción';
$LNG['se_max_elements_tech'] = 'Encargos en investigación';
$LNG['se_max_elements_tech_info'] = 'Cantidad Máxima de investigaciones en cola de Investigación';
$LNG['se_max_elements_ships'] = 'Encargos en el hangar';
$LNG['se_max_elements_ships_info'] = 'Cantidad Máxima de naves en cola del Hangar';
$LNG['se_max_fleet_per_build'] = 'Unidades por encargo';
$LNG['se_max_fleet_per_build_info'] = 'Cantidad Máxima de naves por orden en el Hangar';
$LNG['se_max_overflow'] = 'Desborde de Almacenes';
$LNG['se_max_overflow_info'] = 'Factor, cantidad de recursos que pueden producirse con Almacenes llenos';
$LNG['se_moon_factor'] = 'Factor de probabilidad de luna';
$LNG['se_moon_factor_info'] = 'Factor que aumenta o reduce la probabilidad de la formación de una Luna';
$LNG['se_moon_chance'] = 'Máx. probabilidad de Luna';
$LNG['se_moon_chance_info'] = 'Probabilidad máxima de que se forme una Luna';
$LNG['se_darkmatter_cost_trader'] = 'Costos de Mercader';
$LNG['se_darkmatter_cost_trader_info'] = 'Cargos en materia oscura por las operaciones del Mercader';
$LNG['se_simulator_cost'] = 'Simulación de batalla';
$LNG['se_simulator_cost_info'] = 'Materia oscura por simulación. 0 = gratis.';
$LNG['se_factor_university'] = 'Universidad: tiempo ahorrado por nivel';
$LNG['se_factor_university_info'] = 'Indica, en cuanto porcentaje reduce la universidad, el tiempo de investigación';
$LNG['se_max_fleets_per_acs'] = 'Flotas por ataque grupal';
$LNG['se_max_fleets_per_acs_info'] = 'Número máximo de flotas en un ataque grupal.';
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
$LNG['se_debris_moon'] = 'Eliminar campo de escombros tras formarse una luna';
$LNG['se_debris_moon_info'] = 'Elimina los Escombros una vez que se creo la Luna.';
$LNG['se_deuterium_cost_galaxy'] = 'Deuterio por clic en la galaxia';
$LNG['se_deuterium_cost_galaxy_info'] = 'Costo en Deuterio / Vista de Galaxia';
$LNG['se_buildlist'] = 'Ajustes de Edificios';
$LNG['se_player_settings'] = 'Ajustes del Jugador';
$LNG['se_days'] = 'Días';
$LNG['se_del_oldstuff'] = 'Borrar Mensajes luego ';
$LNG['se_del_oldstuff_info'] = 'Elimina Mensajes y Reportes de Combate luego de X Días.';
$LNG['se_del_user_manually'] = 'Eliminar las cuentas marcadas tras';
$LNG['se_del_user_manually_info'] = 'Días desde la última visita hasta que se eliminan nombre, mensajes y datos de acceso. Los planetas permanecen en el juego sin nombre.';
$LNG['se_del_user_automatic'] = 'Eliminar Inactivos luego de ';
$LNG['se_del_user_automatic_info'] = 'Elimina los jugadores que no han ingresado luego de X días';
$LNG['se_del_user_sendmail'] = 'Recordar a los inactivos tras';
$LNG['se_del_user_sendmail_info'] = 'Envia recordatorios a los usuarios que no se han logeado en X días';
$LNG['se_sendmail_inactive'] = 'Activar Alertas por Correo Electrónico';
$LNG['se_ref'] = 'Invitar amigos';
$LNG['se_ref_active'] = 'Activar Enlace de Referido';
$LNG['se_ref_active_info'] = 'El enlace de Referido le da al usuario la posibilidad de invitar amigos. Por los referidos el usuario obtendrá un bono';
$LNG['se_ref_bonus'] = 'Bono por amigo';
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
$LNG['se_planets_per_tech_info'] = 'Cuántos planetas desbloquea cada nivel.';
$LNG['se_silo_factor'] = 'Factor del Silo de Misiles';
$LNG['se_silo_factor_info'] = 'Factor de Tamaño para el Silo';
$LNG['se_timzone'] = 'Zona horaria';
$LNG['se_max_dm_missions'] = 'Búsquedas de materia oscura simultáneas';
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
$LNG['ad_authlevel_insert_id'] = 'Ingresar ID manualmente (Opcional)';
//###########################################################//

//---------------	FLOTAS EN VUELO - FLYING FLEETS	------------------------//



//###########################################################//

//---------------	ACTUALIZACIÓN DE ESTADISTICAS - UPDATE STATS	------------------------//
$LNG['sb_top_memory'] = 'Memoria: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Memoria consumida al final: %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Memoria consumida al inicio: %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'Duración: %s segundos';
$LNG['sb_stats_updated'] = 'Puntos recalculados.';
$LNG['sb_sql_counts'] = 'Querys SQL: %d';
//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	------------------------//
$LNG['ul_sure_you_want_dlte'] = '¿Estás seguro que deseas eliminar ';
//###########################################################//

//---------------	MENU	------------------------//
$LNG['mu_chat'] = 'Configuración del chat';
$LNG['mu_flying_fleets'] = 'Flotas en Vuelo';
$LNG['mu_user_list'] = 'Lista de Usuarios';
$LNG['mu_planet_list'] = 'Lista de Planetas';
$LNG['mu_manual_points_update'] = 'Actualizar Puntos Manualmente';
$LNG['mu_module'] = 'Módulos';
$LNG['mu_mod_update'] = 'Contrlo de Ver. de Módulos';
$LNG['mu_game_info'] = 'Información';
$LNG['mu_news'] = 'Noticias';
$LNG['mu_cronjob'] = 'Trabajos Cron';
$LNG['mu_logs'] = 'Registro de Acciones';
$LNG['mu_disclamer'] = 'Impreso-Ajustes Legales';
$LNG['mu_bots'] = "Bots";
$LNG['mu_create_universe'] = "Crear Nuevo Universo";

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

$LNG['cc_cache_clear'] = 'Caché vaciada. Todos los jugadores vuelven a cargar los archivos.';

//---------------	REINICIO DE UNIVERSO - RESET UNIVERSE	------------------------//
$LNG['re_reset_universe'] = 'Reiniciar Universo';
$LNG['re_reset_universe_confirmation'] = 'Al pulsar OK, Reiniciaras el universo a sus valores por defecto. ESTA OPERACIÓN NO ES REVERSIBLE! es tu responsabilidad de hacer una copia de seguridad de la base de datos.<br> Si *reinicias* las cuentas de usuario no se eliminarán.';
$LNG['re_player_and_planets'] = 'Jugadores y Planetas';
$LNG['re_reset_player'] = 'Reiniciar Jugadores (eliminar todos)';
$LNG['re_reset_planets'] = 'Eliminar colonias';
$LNG['re_reset_moons'] = 'Eliminar lunas';
$LNG['re_defenses_and_ships'] = 'Naves y defensas';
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
$LNG['re_reset_allys'] = 'Eliminar alianzas';
$LNG['re_reset_fleets'] = 'Eliminar flotas en vuelo';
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
$LNG['po_add_moon'] = 'Añadir luna';
//###########################################################//

// Support

$LNG['sp_admin_answer'] = '%s (Admin) ha escrito en %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Respuesta a tu ticket #%d';
$LNG['sp_answer_message'] = 'En su Ticket #%d ha recibido una respuesta.';
$LNG['sp_admin_closed'] = '%s (Admin) tiene el ticket %s cerrado.';
$LNG['sp_admin_open'] = '%s (Admin) tiene el ticket %s abierto.';

// QuickEditor

$LNG['qe_id'] = 'ID';
$LNG['qe_input'] = 'Entrada';
$LNG['qe_info'] = 'Información';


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
$LNG['modul_3'] = 'Construcción - Investigaciones';
$LNG['modul_4'] = 'Construcción - Flotas';
$LNG['modul_5'] = 'Construcción - Defensa';
$LNG['modul_6'] = 'Lista de amigos';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'Banco de materia oscura';
$LNG['modul_9'] = 'Flota';
$LNG['modul_10'] = 'Flota - Eventos';
$LNG['modul_41'] = 'Atajos de Flota';
$LNG['modul_11'] = 'Galaxia';
$LNG['modul_12'] = 'Salón de la Fama';
$LNG['modul_13'] = 'Mercader';
$LNG['modul_14'] = 'Info';
$LNG['modul_15'] = 'Imperio';
$LNG['modul_32'] = 'Misión - Reciclar';
$LNG['modul_42'] = 'Misión - Ataque grupal';
$LNG['modul_1'] = 'Misión - Atacar';
$LNG['modul_31'] = 'Misión - Búsqueda de materia oscura';
$LNG['modul_30'] = 'Misión - Expedición';
$LNG['modul_33'] = 'Misión - Mantener posición';
$LNG['modul_35'] = 'Misión - Colonizar';
$LNG['modul_24'] = 'Misión - Espiar';
$LNG['modul_36'] = 'Misión - Desplegar';
$LNG['modul_34'] = 'Misión - Transportar';
$LNG['modul_29'] = 'Misión - Destruir';
$LNG['modul_16'] = 'Mensajes';
$LNG['modul_17'] = 'Notas';
$LNG['modul_18'] = 'Oficiales';
$LNG['modul_19'] = 'Phalanx';
$LNG['modul_20'] = 'Tarjeta de jugador';
$LNG['modul_21'] = 'Sancionados';
$LNG['modul_40'] = 'Ataque con misiles';
$LNG['modul_22'] = 'Récords';
$LNG['modul_23'] = 'Recursos';
$LNG['modul_38'] = 'Chatarrero';
$LNG['modul_25'] = 'Estadísticas';
$LNG['modul_37'] = 'Estadísticas Banner';
$LNG['modul_26'] = 'Buscar';
$LNG['modul_27'] = 'Tickets de Soporte';
$LNG['modul_28'] = 'Tecnología';
$LNG['modul_45'] = "Foro";
$LNG['mod_module'] = 'Módulos';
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
$LNG['nws_del'] = 'Eliminar';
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
$LNG['up_chmod_error'] = "No se poseen permisos de escritura en este directorio:\n\n";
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
$LNG['log_time'] = 'Fecha';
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
$LNG['log_ssettings'] = 'Configuración del servidor';
$LNG['log_usettings'] = 'Configuración del universo';
$LNG['log_statsettings'] = 'Opciones de Estadísticas';
$LNG['log_chatsettings'] = 'Opciones del chat';
$LNG['log_disclamersettings'] = 'Aviso legal';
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
$LNG['cronjob_dow'] = 'Día de la semana';
$LNG['cronjob_class'] = 'Tarea';
$LNG['cronjob_nextTime'] = 'Siguiente Ejecución';
$LNG['cronjob_inActive'] = 'Activo';
$LNG['cronjob_edit'] = 'Editar';
$LNG['cronjob_delete'] = 'Eliminar';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Crear nuevo trabajo cron';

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
$LNG['ga_selectplanettype'] = '¡Selecciona al menos un tipo de planeta!';
$LNG['ga_definetarget'] = 'Definición de objetivos';
$LNG['ga_planettypes'] = 'Tipo de Planetas';
$LNG['ga_homecoordinates'] = 'Sólo las coordenadas Principales';
$LNG['ga_no_inactives'] = 'Excluir jugadores inactivos';

// Old SupportTicket Keys
$LNG['supp_header'] = 'Sistema-Soporte';
$LNG['supp_header_g'] = 'Tickets Cerrados';
$LNG['ticket_id'] = 'ID de soporte';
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

$LNG['theme_orange'] = 'Naranja';
$LNG['theme_amber'] = 'Ámbar';
$LNG['theme_red'] = 'Rojo';
$LNG['theme_pink'] = 'Rosa';
$LNG['theme_violet'] = 'Violeta';
$LNG['theme_blue'] = 'Azul';
$LNG['theme_cyan'] = 'Cian';
$LNG['theme_teal'] = 'Turquesa';
$LNG['theme_green'] = 'Verde';
$LNG['theme_lime'] = 'Lima';
$LNG['theme_adm_menu'] = 'Diseño y colores';
$LNG['theme_adm_title'] = 'Diseño y colores';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Color principal';
$LNG['theme_adm_custom'] = 'Color propio (selector)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Jugadores';
$LNG['theme_adm_user_choice'] = 'Los jugadores pueden elegir su color en los ajustes';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Restablecer los colores propios de todos';
$LNG['bot_lang_title'] = 'Idiomas de los bots';
$LNG['bot_lang_intro'] = 'Cuántos bots escriben en cada idioma. Los valores son pesos (no tienen que sumar 100). Cada bot conserva su idioma; los nuevos se reparten según estas proporciones. Más idiomas: añade una carpeta includes/data/bots/<language> con sus propios textos.';
$LNG['bot_lang_now'] = '%d bots';
$LNG['bot_lang_redistribute'] = 'Repartir de nuevo los idiomas de todos los bots según estas proporciones';
$LNG['bot_voice_intro'] = 'Cada bot tiene además un estilo de escritura fijo (carácter): informal, con emojis, correcto, escueto, ruidoso, con erratas o mezclando alemán e inglés. Se aplica al chat, mensajes privados y respuestas a solicitudes.';
$LNG['bot_col_voice'] = 'Forma de escribir';
$LNG['bot_lang_de'] = 'Alemán';
$LNG['bot_lang_en'] = 'Inglés';
$LNG['bot_lang_es'] = 'Español';
$LNG['bot_voice_casual'] = 'informal';
$LNG['bot_voice_emoji'] = 'emojis';
$LNG['bot_voice_proper'] = 'correcto';
$LNG['bot_voice_terse'] = 'escueto';
$LNG['bot_voice_loud'] = 'ruidoso';
$LNG['bot_voice_typos'] = 'erratas';
$LNG['bot_voice_denglish'] = 'denglish';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menu and the game; admins can still open them.';
$LNG['mod_search'] = 'Buscar módulos …';
$LNG['mod_only_off'] = 'solo desactivados';
$LNG['mod_group_economy'] = 'Economía y construcción';
$LNG['mod_group_military'] = 'Flota y ejército';
$LNG['mod_group_community'] = 'Comunidad y comunicación';
$LNG['mod_group_bots'] = 'Bots';
$LNG['mod_group_login'] = 'Inicio y acceso';
$LNG['mod_group_system'] = 'Servidor';
$LNG['mod_group_premium'] = 'Extensiones premium';
$LNG['mod_premium_hint'] = 'Se entrega como paquete premium en la carpeta premium/';
$LNG['mod_not_installed'] = 'paquete premium no instalado';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Bots';
$LNG['modul_66'] = 'Charlas de bots en el chat';
$LNG['modul_67'] = 'Puente con Discord';
$LNG['modul_68'] = 'Copias automáticas';
$LNG['modul_69'] = 'Acceso con GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Acceso en dos pasos';
$LNG['modul_71'] = 'Color propio para jugadores';
$LNG['modul_72'] = 'Mensajes de bots (combates, solicitudes)';
$LNG['theme_adm_bg'] = 'Imagen de fondo';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'A juego con el color';
$LNG['theme_adm_bg_custom'] = 'Imagen propia';
$LNG['theme_adm_bg_upload'] = 'Sube tu propia imagen';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG o WebP, mínimo 640×360, máximo %d MB. Ideal: 1920×1080 o más.';
$LNG['theme_adm_upload_failed'] = 'No se ha podido usar la imagen: solo JPG, PNG o WebP, mínimo 640×360 píxeles y máximo %d MB.';
$LNG['theme_bg_mars'] = 'Marte';
$LNG['theme_bg_light_green'] = 'Cañón verde';
$LNG['theme_bg_intense_blue'] = 'Noche azul';
$LNG['theme_bg_dark_blue'] = 'Nebulosa';
$LNG['theme_bg_mountains'] = 'Montañas';
$LNG['theme_bg_orbit'] = 'Órbita';
$LNG['theme_bg_supernova'] = 'Supernova';
$LNG['theme_bg_spaceport'] = 'Puerto espacial';
$LNG['adm_zone_uni'] = 'Universo';
$LNG['adm_zone_global'] = 'Servidor · todos los universos';
$LNG['adm_scope_uni'] = 'Se aplica a: %s';
$LNG['adm_scope_global'] = 'Se aplica a: todos los universos';
$LNG['adm_tag_global'] = 'se aplica a todos los universos';
$LNG['modul_73'] = 'Multiverso (una cuenta, varios universos)';
$LNG['mod_core'] = 'Estándar';
$LNG['mod_core_hint'] = 'Módulo estándar: parte del juego, siempre activo';
$LNG['mod_all_unis'] = 'aplicar a todos los universos';
$LNG['bot_talk'] = 'Locuacidad en el chat';
$LNG['bot_talk_levels'] = 'Mudos|Rara vez|De vez en cuando|Normal|Habladores|Cotorras';
$LNG['mod_bundle_build'] = 'Construcción';
$LNG['mod_bundle_trade'] = 'Comercio y oficiales';
$LNG['mod_bundle_missions'] = 'Misiones';
$LNG['mod_bundle_fleetview'] = 'Vista de flota y alerta';
$LNG['mod_bundle_sims'] = 'Simuladores';
$LNG['mod_bundle_rankings'] = 'Clasificaciones';
$LNG['mod_bundle_help'] = 'Ayuda e info';
$LNG['mod_bundle_bots'] = 'Bots';
$LNG['mod_bundle_loginpages'] = 'Páginas de acceso';
$LNG['mod_bundle_signin'] = 'Acceso y seguridad';

// ---- translations added 2026-12 ----
$LNG['es_factors'] = 'Factores';
$LNG['es_factor_resources'] = 'Factor de cuántos recursos recibe el jugador (1 = Estándar, 2 = El doble, 0.5 = La mitad)';
$LNG['es_factor_ships'] = 'Factor de cuántas naves recibe el jugador (1 = Estándar, 2 = El doble, 0.5 = La mitad)';
$LNG['es_probabilities'] = 'Probabilidades';
$LNG['es_chances_percent_resources'] = 'Recursos';
$LNG['es_chances_percent_darkmatter'] = 'Materia oscura';
$LNG['es_chances_percent_ships'] = 'Naves';
$LNG['es_chances_percent_pirates'] = 'Piratas';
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
$LNG['se_message_delete_days'] = 'Quitar los mensajes borrados tras';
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
$LNG['adm_unis_title'] = 'Universos';
$LNG['adm_unis_saved'] = 'Nombres guardados.';
$LNG['adm_unis_name'] = 'Nombre';
$LNG['adm_unis_players'] = 'Jugadores';
$LNG['adm_unis_active'] = 'Activos (7 días)';
$LNG['adm_unis_state'] = 'Estado';
$LNG['adm_unis_open'] = 'Abierto';
$LNG['adm_unis_closed'] = 'Cerrado';
$LNG['adm_unis_main'] = 'Universo principal';
$LNG['adm_unis_settings'] = 'Configuración';
$LNG['adm_unis_save'] = 'Guardar nombres';
$LNG['adm_unis_create_q'] = '¿Seguro que quieres crear un universo nuevo?';
$LNG['se_search_all'] = 'Todos los campos';
$LNG['se_search_placeholder'] = 'Nombre, correo, ID o IP …';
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
$LNG['modul_59'] = 'Acceso - Google';
$LNG['modul_60'] = 'Acceso - Discord';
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

$LNG['pa_password'] = 'Contraseña';
$LNG['pa_log_password'] = 'Contraseña';
$LNG['pa_delete'] = 'Eliminar';
$LNG['pa_saved'] = 'Guardado.';
$LNG['pa_twofa'] = 'Doble factor por correo';
$LNG['pa_l_settings'] = 'Ajustes';
$LNG['pa_message'] = 'Mensaje';
$LNG['pa_player'] = 'Jugador';
$LNG['pa_reason'] = 'Motivo';
$LNG['pa_log_reason'] = 'Motivo';
$LNG['pa_f_bots'] = 'Bots';
$LNG['pa_s_galaxy'] = 'Galaxia';
$LNG['pa_name'] = 'Nombre';
$LNG['pa_log_username'] = 'Nombre';
$LNG['pa_log_name'] = 'Nombre';
$LNG['pa_log_ally_name'] = 'Nombre';
$LNG['pa_alliance'] = 'Alianza';
$LNG['pa_points'] = 'Puntos';
$LNG['pa_t_general'] = 'General';
$LNG['pa_f_players'] = 'Jugadores';
$LNG['pa_l_player'] = 'Jugadores';
$LNG['adm_grp_uni'] = 'Universo';
$LNG['pa_no_right'] = 'No tienes permiso para esto.';
$LNG['pa_expired'] = 'El formulario ha caducado. Recarga la página.';
$LNG['pa_sent'] = 'Mensaje enviado.';
$LNG['pa_created'] = 'Creado.';
$LNG['pa_deleted'] = '%s se ha eliminado.';
$LNG['pa_signed_out'] = 'Sesión cerrada en todas partes.';
$LNG['pa_sure'] = '¿Seguro que quieres eliminar?';
$LNG['pa_ago_now'] = 'ahora mismo';
$LNG['pa_ago_min'] = '%d minutos';
$LNG['pa_ago_hour'] = '%d horas';
$LNG['pa_ago_day'] = '%d días';
$LNG['pa_sender'] = 'Remitente';
$LNG['pa_recipient'] = 'Destinatario';
$LNG['pa_ago_min1'] = '1 minuto';
$LNG['pa_ago_hour1'] = '1 hora';
$LNG['pa_ago_day1'] = '1 día';
$LNG['pa_forever'] = 'Permanente';
$LNG['pa_nav_everywhere'] = 'Todos los universos';
$LNG['pa_f_several'] = 'En varios universos';
$LNG['pa_nav_multi'] = 'Misma IP';
$LNG['pa_same_ip'] = 'Misma IP';
$LNG['pa_nav_pending'] = 'Registros pendientes';
$LNG['pa_nav_create'] = 'Crear';
$LNG['pa_create'] = 'Crear';
$LNG['pa_nav_alliances'] = 'Alianzas';
$LNG['pa_l_alliance'] = 'Alianzas';
$LNG['pa_search'] = 'Nombre, correo, IP, ID o coordenadas';
$LNG['pa_total'] = '%s resultados';
$LNG['pa_nobody'] = 'No se han encontrado jugadores.';
$LNG['pa_none'] = 'No hay entradas.';
$LNG['pa_f_online'] = 'En línea';
$LNG['pa_f_inactive'] = 'Inactivos';
$LNG['pa_f_banned'] = 'Sancionados';
$LNG['pa_banned'] = 'Sancionado';
$LNG['pa_f_vacation'] = 'Vacaciones';
$LNG['pa_f_leaving'] = 'En eliminación';
$LNG['pa_f_unverified'] = 'Sin confirmar';
$LNG['pa_f_staff'] = 'Equipo';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_planets'] = 'Planetas';
$LNG['pa_l_planet'] = 'Planetas';
$LNG['pa_t_planets'] = 'Planetas';
$LNG['pa_seen'] = 'Última actividad';
$LNG['pa_joined'] = 'Registrado';
$LNG['pa_vacation'] = 'Modo vacaciones';
$LNG['pa_log_vacation_mode'] = 'Modo vacaciones';
$LNG['pa_leaving'] = 'Eliminación solicitada';
$LNG['pa_log_delete_mode'] = 'Eliminación solicitada';
$LNG['pa_unverified'] = 'Correo sin confirmar';
$LNG['pa_multi_known'] = 'Multicuenta conocida';
$LNG['pa_mail_ok'] = 'Correo confirmado';
$LNG['pa_log_email_verified'] = 'Correo confirmado';
$LNG['pa_protect'] = 'Protección contra ataques';
$LNG['pa_log_authattack'] = 'Protección contra ataques';
$LNG['pa_until'] = 'hasta';
$LNG['pa_account'] = 'Cuenta';
$LNG['pa_mail'] = 'Correo';
$LNG['pa_log_email'] = 'Correo';
$LNG['pa_t_mail'] = 'Correo';
$LNG['pa_mail_2'] = 'Correo permanente';
$LNG['pa_log_email_2'] = 'Correo permanente';
$LNG['pa_lang'] = 'Idioma';
$LNG['pa_log_lang'] = 'Idioma';
$LNG['pa_save'] = 'Guardar';
$LNG['pa_state'] = 'Estado';
$LNG['pa_signin'] = 'Acceso';
$LNG['pa_ip_last'] = 'Última IP';
$LNG['pa_ip_reg'] = 'IP al registrarse';
$LNG['pa_wins'] = 'Victorias';
$LNG['pa_losses'] = 'Derrotas';
$LNG['pa_draws'] = 'Empates';
$LNG['pa_related'] = 'Jugadores relacionados';
$LNG['pa_same_account'] = 'Misma cuenta';
$LNG['pa_p_build'] = 'Edificios';
$LNG['pa_p_tech'] = 'Investigación';
$LNG['pa_research'] = 'Investigación';
$LNG['pa_p_fleet'] = 'Flota';
$LNG['pa_p_defs'] = 'Defensa';
$LNG['pa_levels'] = 'Investigación y oficiales';
$LNG['pa_officers'] = 'Oficiales';
$LNG['pa_fleets'] = 'Flotas';
$LNG['pa_no_fleets'] = 'No hay flotas en vuelo.';
$LNG['pa_history'] = 'Cambios';
$LNG['pa_changes'] = 'Cambios';
$LNG['pa_actions'] = 'Acciones';
$LNG['pa_mission'] = 'Misión';
$LNG['pa_from'] = 'Desde';
$LNG['pa_to'] = 'Hasta';
$LNG['pa_ships'] = 'Naves';
$LNG['pa_arrival'] = 'Llegada';
$LNG['pa_ban'] = 'Sancionar';
$LNG['pa_unban'] = 'Quitar sanción';
$LNG['ipb_nav'] = 'Bloqueos de IP';
$LNG['ipb_add'] = 'Bloquear una dirección IP';
$LNG['ipb_address'] = 'Dirección IP';
$LNG['ipb_player'] = 'Sancionar jugador';
$LNG['ipb_err_address'] = 'Esta dirección IP no es válida.';
$LNG['ipb_err_wide'] = 'Este rango es demasiado grande. El límite es /16 y, para direcciones largas, /32.';
$LNG['ipb_err_self'] = 'Esta es tu propia dirección.';
$LNG['pa_log_ip_ban'] = 'Bloqueo de IP';
$LNG['pa_duration'] = 'Duración';
$LNG['pa_ban_vacation'] = 'Poner en modo vacaciones';
$LNG['pa_subject'] = 'Asunto';
$LNG['pa_text'] = 'Texto';
$LNG['pa_send'] = 'Enviar';
$LNG['pa_amount'] = 'Cantidad';
$LNG['pa_give'] = 'Añadir';
$LNG['pa_take'] = 'Restar';
$LNG['pa_password_new'] = 'Nueva contraseña';
$LNG['pa_signout'] = 'Cerrar sesión en todas partes';
$LNG['pa_delete_confirm'] = 'Escribe «%s» para eliminar';
$LNG['pa_coords'] = 'Coordenadas';
$LNG['pa_log_coords'] = 'Coordenadas';
$LNG['pa_auto'] = 'Automático';
$LNG['pa_rank'] = 'Rango';
$LNG['pa_log_authlevel'] = 'Rango';
$LNG['pa_log_rank'] = 'Rango';
$LNG['pa_planet'] = 'Planeta';
$LNG['pa_log_planet'] = 'Planeta';
$LNG['pa_moon'] = 'Luna';
$LNG['pa_owner'] = 'Propietario';
$LNG['pa_name_or_id'] = 'Nombre o ID';
$LNG['pa_fields'] = 'Campos';
$LNG['pa_log_field_max'] = 'Campos';
$LNG['pa_diameter'] = 'Diámetro';
$LNG['pa_log_diameter'] = 'Diámetro';
$LNG['pa_err_name'] = 'El nombre no es válido.';
$LNG['pa_err_name_taken'] = 'Ese nombre ya está en uso.';
$LNG['pa_err_mail'] = 'La dirección de correo no es válida.';
$LNG['pa_err_mail_taken'] = 'Esa dirección de correo ya está en uso.';
$LNG['pa_err_player'] = 'Jugador no encontrado.';
$LNG['pa_err_planet'] = 'Planeta no encontrado.';
$LNG['pa_err_moon'] = 'Ya hay una luna.';
$LNG['pa_err_position'] = 'Esas coordenadas no existen.';
$LNG['pa_err_position_taken'] = 'Esa posición está ocupada.';
$LNG['pa_err_time'] = 'La duración no es válida.';
$LNG['pa_err_amount'] = 'Indica una cantidad.';
$LNG['pa_err_text'] = 'Escribe un texto.';
$LNG['pa_err_action'] = 'Acción desconocida.';
$LNG['pa_err_root'] = 'El administrador principal está protegido.';
$LNG['pa_err_confirm'] = 'El nombre no coincide.';
$LNG['pa_err_fleets'] = 'Aún hay flotas en camino hacia o desde este planeta.';
$LNG['pa_err_home'] = 'El planeta principal no se puede eliminar.';
$LNG['pa_log_banaday'] = 'Sancionado hasta';
$LNG['pa_log_darkmatter'] = 'Materia Oscura';
$LNG['pa_s_login_bonus'] = 'Materia Oscura';
$LNG['pa_log_twofa_mail'] = 'Doble factor';
$LNG['pa_log_multi'] = 'Multicuenta';
$LNG['pa_log_metal'] = 'Metal';
$LNG['pa_log_crystal'] = 'Cristal';
$LNG['pa_log_deuterium'] = 'Deuterio';
$LNG['pa_log_debris_metal'] = 'Escombros: metal';
$LNG['pa_log_debris_crystal'] = 'Escombros: cristal';
$LNG['pa_log_queue_building'] = 'Cola de construcción';
$LNG['pa_log_queue_shipyard'] = 'Cola del hangar';
$LNG['pa_log_owner'] = 'Líder';
$LNG['pa_log_member'] = 'Miembro';
$LNG['pa_resources'] = 'Recursos';
$LNG['pa_search_planet'] = 'Nombre, propietario, ID o coordenadas';
$LNG['pa_search_alliance'] = 'Nombre, etiqueta o líder';
$LNG['pa_moons'] = 'Lunas';
$LNG['pa_add_moon'] = 'Crear luna';
$LNG['pa_home'] = 'Planeta principal';
$LNG['pa_temp'] = 'Temperatura';
$LNG['pa_debris'] = 'Campo de escombros';
$LNG['pa_fields_max'] = 'Campos sin ampliaciones';
$LNG['pa_empty_queue'] = 'Vaciar cola';
$LNG['pa_sure_queue'] = '¿Vaciar la cola? Los recursos no se devuelven.';
$LNG['pa_move'] = 'Mover';
$LNG['pa_members'] = 'Miembros';
$LNG['pa_founded'] = 'Fundada';
$LNG['pa_no_leader'] = 'Sin líder';
$LNG['pa_tag'] = 'Etiqueta';
$LNG['pa_log_ally_tag'] = 'Etiqueta';
$LNG['pa_web'] = 'Sitio web';
$LNG['pa_log_ally_web'] = 'Sitio web';
$LNG['pa_about'] = 'Descripción';
$LNG['pa_log_ally_description'] = 'Descripción';
$LNG['pa_internal'] = 'Texto interno';
$LNG['pa_log_ally_text'] = 'Texto interno';
$LNG['pa_request'] = 'Plantilla de solicitud';
$LNG['pa_log_ally_request'] = 'Plantilla de solicitud';
$LNG['pa_closed'] = 'Solicitudes cerradas';
$LNG['pa_log_ally_request_notallow'] = 'Solicitudes cerradas';
$LNG['pa_kick'] = 'Quitar';
$LNG['pa_sure_kick'] = '¿Quitar a este miembro?';
$LNG['pa_add'] = 'Añadir';
$LNG['pa_err_alliance'] = 'Alianza no encontrada.';
$LNG['pa_err_has_alliance'] = 'El jugador ya está en una alianza.';
$LNG['pa_fl_out'] = 'Ida';
$LNG['pa_fl_back'] = 'Regreso';
$LNG['pa_fl_hold'] = 'En posición';
$LNG['pa_fl_broken'] = 'Falta el evento';
$LNG['pa_search_fleet'] = 'Jugador, planeta, coordenadas o #ID';
$LNG['pa_all'] = 'Todos';
$LNG['pa_way'] = 'Ruta';
$LNG['pa_locked'] = 'Detenida';
$LNG['pa_lock'] = 'Detener';
$LNG['pa_unlock'] = 'Reanudar vuelo';
$LNG['pa_err_fleet'] = 'Flota no encontrada.';
$LNG['pa_log_fleet_lock'] = 'Flota detenida';
$LNG['pa_nav_staff'] = 'Equipo y permisos';
$LNG['pa_staff_add'] = 'Añadir miembro del equipo';
$LNG['pa_staff_remove'] = 'Quitar del equipo';
$LNG['pa_sure_staff'] = '¿Quitar a este miembro del equipo?';
$LNG['pa_staff_member'] = 'Por';
$LNG['pa_rights'] = 'Permisos';
$LNG['pa_log_rights'] = 'Permisos';
$LNG['pa_all_rights'] = 'Todos los permisos';
$LNG['pa_err_fixed'] = 'El rango de esta cuenta está protegido.';
$LNG['pa_open_player'] = 'Ficha del jugador';
$LNG['pa_r_players'] = 'Ver jugadores';
$LNG['pa_r_players_edit'] = 'Editar jugadores';
$LNG['pa_r_players_ban'] = 'Sancionar jugadores';
$LNG['pa_r_players_create'] = 'Crear jugadores, planetas y lunas';
$LNG['pa_r_players_delete'] = 'Eliminar jugadores';
$LNG['pa_r_planets_edit'] = 'Editar planetas';
$LNG['pa_r_alliances_edit'] = 'Editar alianzas';
$LNG['pa_l_giveaway'] = 'Regalos';
$LNG['pa_nav_gifts'] = 'Regalos';
$LNG['pa_l_transport'] = 'Transportes';
$LNG['pa_search_log'] = 'Equipo, jugador, planeta o campo';
$LNG['pa_target'] = 'Objetivo';
$LNG['pa_nav_support'] = 'Soporte';
$LNG['pa_nav_reset'] = 'Restablecer';
$LNG['pa_nav_rules'] = 'Reglas del juego';
$LNG['pa_nav_system'] = 'Sistema';
$LNG['pa_err_values'] = 'Revisa:';
$LNG['pa_no_change'] = 'Sin cambios.';
$LNG['pa_saved_n'] = '%d valores guardados.';
$LNG['pa_all_unis'] = 'todos los universos';
$LNG['pa_u_sec'] = 's';
$LNG['pa_u_min'] = 'min';
$LNG['pa_v_m'] = 'min';
$LNG['pa_u_hour'] = '/ h';
$LNG['pa_v_per_h'] = '/ h';
$LNG['pa_u_hours'] = 'h';
$LNG['pa_v_h'] = 'h';
$LNG['pa_u_days'] = 'días';
$LNG['pa_u_dm'] = 'materia oscura';
$LNG['pa_t_economy'] = 'Velocidad y economía';
$LNG['pa_t_combat'] = 'Combate y protección';
$LNG['pa_t_start'] = 'Nuevas colonias';
$LNG['pa_t_expedition'] = 'Expediciones';
$LNG['pa_t_bonus'] = 'Bonificaciones';
$LNG['pa_t_imprint'] = 'Aviso legal';
$LNG['pa_s_position'] = 'Posición';
$LNG['pa_s_notes'] = 'Notas por jugador';
$LNG['pa_s_access'] = 'Acceso';
$LNG['pa_s_display'] = 'Visualización';
$LNG['pa_s_speed'] = 'Velocidad';
$LNG['pa_s_income'] = 'Ingresos';
$LNG['pa_s_build'] = 'Construcción';
$LNG['pa_s_trade'] = 'Mercader';
$LNG['pa_s_debris'] = 'Escombros y lunas';
$LNG['pa_s_protection'] = 'Protección';
$LNG['pa_s_colonies'] = 'Colonias';
$LNG['pa_s_relocate'] = 'Traslado';
$LNG['pa_s_fields'] = 'Tamaño de planetas';
$LNG['pa_s_sizes'] = 'Campos por posición';
$LNG['pa_s_events'] = 'Eventos';
$LNG['pa_s_game'] = 'Juego';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Limpieza';
$LNG['pa_s_stats'] = 'Estadísticas';
$LNG['pa_s_captcha_login'] = 'Al iniciar sesión';
$LNG['pa_s_captcha_register'] = 'Al registrarse';
$LNG['pa_s_set'] = 'Guardado: déjalo vacío para conservarlo';
$LNG['pa_search_setting'] = 'Buscar un ajuste';
$LNG['pa_g_factor'] = 'Factor de coste';
$LNG['pa_g_max_level'] = 'Nivel máximo';
$LNG['pa_g_attack'] = 'Ataque';
$LNG['pa_g_defend'] = 'Escudo';
$LNG['pa_g_capacity'] = 'Carga';
$LNG['pa_g_speed1'] = 'Velocidad';
$LNG['pa_g_speed2'] = 'Velocidad (motor mejorado)';
$LNG['pa_g_consumption1'] = 'Consumo';
$LNG['pa_g_consumption2'] = 'Consumo (motor mejorado)';
$LNG['pa_g_rapidfire'] = 'Fuego rápido';
$LNG['pa_g_require'] = 'Requisitos';
$LNG['pa_g_defaults'] = 'Valores por defecto';
$LNG['pa_g_restored'] = 'Valores por defecto restaurados';
$LNG['pa_g_sure'] = '¿Restablecer todos los valores de esta sección a los predeterminados?';
$LNG['pa_g_element'] = 'Unidad';
$LNG['pa_g_needs'] = 'Requiere';
$LNG['pa_g_level'] = 'Nivel';
$LNG['pa_g_shots'] = 'Disparos';
$LNG['pa_gift_for'] = 'Destinatarios';
$LNG['pa_gift_home'] = 'Solo planetas principales';
$LNG['pa_gift_active'] = 'Solo jugadores activos';
$LNG['pa_gift_bots'] = 'Bots también';
$LNG['pa_gift_send'] = 'Regalar';
$LNG['pa_gift_sure'] = '¿Regalar esto a todos los jugadores seleccionados?';
$LNG['pa_gift_done'] = '%s jugadores han recibido el regalo.';
$LNG['pa_reset_sure'] = 'La selección se eliminará para siempre. ¿Continuar?';
$LNG['pa_reset_confirm'] = 'Escribe «%s» para confirmar';
$LNG['pa_reset_done'] = 'Restablecido.';
$LNG['pa_err_reset_fleets'] = 'Las colonias y lunas solo se pueden restablecer junto con las flotas.';
$LNG['pa_f_errors'] = 'Informes de errores';
$LNG['pa_search_ticket'] = 'Asunto, jugador o #número';
$LNG['pa_last_answer'] = 'Última respuesta';
$LNG['pa_answer'] = 'Respuesta';
$LNG['pa_search_message'] = 'Jugador, asunto o texto';
$LNG['pa_c_class'] = 'Tarea';
$LNG['pa_c_times'] = 'Horarios';
$LNG['pa_c_next'] = 'Próxima ejecución';
$LNG['pa_c_last'] = 'Última ejecución';
$LNG['pa_c_late'] = 'atrasada';
$LNG['pa_c_running'] = 'en curso';
$LNG['pa_c_release'] = 'Desbloquear';
$LNG['pa_c_on'] = 'Activar';
$LNG['pa_c_off'] = 'Desactivar';
$LNG['pa_y_care'] = 'Mantenimiento';
$LNG['pa_y_cache'] = 'Vaciar caché';
$LNG['pa_y_stats'] = 'Recalcular puntos';
$LNG['pa_s_find_small'] = 'Hallazgo pequeño';
$LNG['pa_s_find_large'] = 'Hallazgo grande';
$LNG['pa_s_find_vlarge'] = 'Hallazgo enorme';
$LNG['pa_v_presets'] = 'Preajustes';
$LNG['pa_v_undo'] = 'Volver al valor guardado';
$LNG['pa_v_mine'] = 'Nivel de la mina de metal';
$LNG['pa_v_build'] = 'Tiempo de construcción';
$LNG['pa_v_prod'] = 'Producción';
$LNG['pa_v_full'] = 'Almacén lleno en';
$LNG['pa_v_fly'] = 'Vuelo al sistema vecino';
$LNG['pa_v_far'] = 'Vuelo a la galaxia vecina';
$LNG['pa_v_robo'] = 'con fábrica de robots %s';
$LNG['pa_v_store'] = 'Almacén de metal %s';
$LNG['pa_v_cargo'] = 'Nave pequeña de carga';
$LNG['pa_v_per_d'] = 'al día';
$LNG['pa_v_loss'] = 'Unidades destruidas por valor de';
$LNG['pa_v_points'] = 'Puntos del jugador';
$LNG['pa_v_debris'] = 'Escombros de flotas';
$LNG['pa_v_debris_def'] = 'Escombros de defensas';
$LNG['pa_v_moon'] = 'Probabilidad de luna';
$LNG['pa_v_noob'] = 'Protección de principiantes';
$LNG['pa_v_at_most'] = '%s como máximo';
$LNG['pa_v_safe'] = 'Protegido';
$LNG['pa_v_open'] = 'Se puede atacar';
$LNG['pa_v_safe_from'] = 'de jugadores con más de %s puntos';
$LNG['pa_v_open_all'] = 'por cualquier jugador';
$LNG['pa_v_planets'] = 'Planetas en el universo';
$LNG['pa_v_size'] = 'Tamaño de las colonias';
$LNG['pa_v_fields'] = 'campos';
$LNG['pa_v_colonies'] = 'Colonias por nivel de astrofísica';
$LNG['pa_v_astro'] = 'Astrofísica %s';
$LNG['pa_v_over'] = 'Más del 100 % en total: los últimos eventos salen menos o nunca.';
$LNG['pa_v_x_loss'] = 'Pérdida de flota';
$LNG['pa_v_x_time'] = 'Otro tiempo de vuelo';
$LNG['pa_v_x_none'] = 'Nada';
$LNG['pa_v_daily'] = 'Bonus diario de 30 días seguidos';
$LNG['pa_v_day'] = 'Día %s';
$LNG['pa_v_week'] = 'En 7 días';
$LNG['pa_v_month'] = 'En 30 días';
$LNG['pa_v_friend'] = 'Por amigo';
$LNG['pa_v_friend_at'] = 'desde %s puntos';
$LNG['pa_v_off'] = 'desactivado';
$LNG['pa_v_d'] = 'd';
$LNG['pa_v_s'] = 's';
$LNG['pa_v_p_classic'] = 'Clásico';
$LNG['pa_v_p_brisk'] = 'Ágil';
$LNG['pa_v_p_fast'] = 'Rápido';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Pacífico';
$LNG['pa_v_p_war'] = 'Guerra';
$LNG['adm_project_home'] = 'Página del proyecto';
$LNG['gsc_tab_visits'] = 'Visitantes y jugadores';
$LNG['gsc_tab_search'] = 'Búsqueda de Google';
$LNG['gsc_clicks'] = 'Clics';
$LNG['gsc_shown'] = 'Impresiones';
$LNG['gsc_ctr'] = 'Porcentaje de clics';
$LNG['gsc_place'] = 'Posición';
$LNG['gsc_versus'] = 'En comparación con el periodo anterior';
$LNG['gsc_queries'] = 'Términos de búsqueda';
$LNG['gsc_query'] = 'Término de búsqueda';
$LNG['gsc_countries'] = 'Países';
$LNG['gsc_country'] = 'País';
$LNG['gsc_devices'] = 'Dispositivos';
$LNG['gsc_device'] = 'Dispositivo';
$LNG['gsc_device_desktop'] = 'Ordenador';
$LNG['gsc_device_mobile'] = 'Móvil';
$LNG['gsc_device_tablet'] = 'Tableta';
$LNG['gsc_map_errors'] = 'Errores / avisos';
$LNG['gsc_map_read'] = 'Última lectura';
$LNG['gsc_setup'] = 'Conectar con Google Search Console';
$LNG['gsc_missing'] = 'Al servidor le falta curl u openssl.';
$LNG['gsc_step1'] = 'Activa la API de Search Console:';
$LNG['gsc_step2'] = 'Crea una cuenta de servicio y, en «Claves», una nueva clave JSON:';
$LNG['gsc_step3'] = 'Sube aquí el archivo de la clave:';
$LNG['gsc_step4'] = 'Añade el correo de la cuenta de servicio como usuario (basta con «Restringido»):';
$LNG['gsc_file'] = 'Archivo de clave (JSON)';
$LNG['gsc_connect'] = 'Conectar';
$LNG['gsc_connected'] = 'Conectado.';
$LNG['gsc_disconnect'] = 'Desconectar';
$LNG['gsc_disconnected'] = 'Desconectado.';
$LNG['gsc_not_connected'] = 'Google Search Console aún no está conectada.';
$LNG['gsc_none'] = 'Añade esta cuenta de servicio como usuario en Search Console:';
$LNG['gsc_open'] = 'Abrir Search Console';
$LNG['gsc_asof'] = 'Datos hasta el %s';
$LNG['gsc_site'] = 'Sitio web';
$LNG['gsc_refresh'] = 'Volver a cargar';
$LNG['gsc_err_file'] = 'No es el archivo de clave de una cuenta de servicio.';
$LNG['gsc_err_key'] = 'Google no acepta la clave.';
$LNG['gsc_err_access'] = 'La cuenta de servicio no puede leer este sitio web.';
$LNG['gsc_err_api'] = 'La API de Search Console aún no está activada.';
$LNG['gsc_err_limit'] = 'Demasiadas solicitudes, inténtalo de nuevo en 15 minutos.';
$LNG['gsc_err_net'] = 'No se puede contactar con Google en este momento.';
$LNG['app_title'] = 'Aplicación para Android';
$LNG['app_package'] = 'Nombre del paquete';
$LNG['app_prints'] = 'Huellas SHA-256';
$LNG['app_prints_info'] = 'Una por línea: la clave de Play Console (firma de la aplicación) y tu propia clave de subida.';
$LNG['ios_title'] = 'Aplicación para iPhone';
$LNG['ios_bundle'] = 'Identificador de la aplicación (Bundle ID)';
$LNG['ios_team'] = 'ID del equipo';
$LNG['ios_key_id'] = 'ID de la clave';
$LNG['ios_key'] = 'Clave para los mensajes push';
$LNG['ios_key_info'] = 'Contenido del archivo .p8 de la cuenta de desarrollador de Apple. Al crear la clave, marca «Apple Push Notifications service (APNs)» y «Sign in with Apple».';

$LNG['modul_75'] = 'Jugar ahora mismo (acceso de invitado)';
$LNG['modul_74'] = 'Protección invisible contra bots';
$LNG['modul_76'] = 'Los nuevos visitantes ven siempre el idioma predeterminado';
$LNG['sec_mail_fixed'] = 'La cuenta de correo está definida en includes/config.php y aquí no se puede ver ni cambiar.';
$LNG['pa_s_quick'] = 'Inicio rápido';
$LNG['se_first_steps'] = 'Objetivos con recompensa para jugadores nuevos';
$LNG['se_quick_start'] = 'Los primeros niveles se construyen más rápido';
$LNG['aw_menu'] = 'Wiki';
