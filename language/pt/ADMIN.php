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

// Traduzido por QwataKayean. Todos os Direitos Reservados © 2010-2012
// Texto escrito conforme o Acordo Ortográfico a ser inserido em 2011 pelo Ministério da Educação de Portugal - convertido pelo Lince.

// ultimateXnova - Copyright (C) 2012  Jan Kröpke

// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "Configurações RapidFire";
$LNG['rf_rapidfire_rules'] = "Regras Rapidfire";
$LNG['rf_add_new_rapidfire_rule'] = "Adicionar nova regra rapidfire";
$LNG['rf_turn_back_to_default'] = "Voltar às configurações padrão";
$LNG['rf_against'] = "Contra";
$LNG['rf_shoots'] = "Dispara";
$LNG['rf_action'] = "Ação";
$LNG['rf_modify'] = "Modificar";
$LNG['rf_add_new_rule'] = "Adicionar nova regra";
$LNG['rf_from'] = "De";
$LNG['rf_to'] = "Para";
$LNG['rf_shoots'] = "Dispara";
$LNG['rf_save'] = "Salvar";
$LNG['rf_err_update_1'] = "Entradas vazias ou element_id incorreto";
$LNG['rf_err_remove_1'] = "Entrada incorreta";
$LNG['rf_err_add_1'] = "Dados do formulário ausentes, verifique as entradas";
$LNG['rf_err_add_2'] = "Esta regra já existe, modifique se quiser alterar";
$LNG['rf_suc_add'] = "Adicionado com sucesso";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Configurações de Edifícios";
$LNG['gsb_settings'] = "Configurações";
$LNG['gsb_add_new_building'] = "Adicionar Novo Edifício";
$LNG['gsb_default_settings'] = "Configurações Padrão [edifícios]";
$LNG['gsb_cost_grow_factor'] = "fator de crescimento do custo";
$LNG['gsb_base_cost_metal'] = "custo base metal";
$LNG['gsb_base_cost_crystal'] = "custo base cristal";
$LNG['gsb_base_cost_deu'] = "custo base deutério";
$LNG['gsb_base_cost_energy'] = "custo base energia";
$LNG['gsb_base_cost_dm'] = "custo base DM";
$LNG['gsb_modify'] = "Modificar";

// google auth
$LNG['google_auth_settings'] = "Configurações de conexão do Google Auth";
$LNG['google_auth_info'] = "Este recurso pode ser ativado/desativado na página de Módulos.\n
Cadastre-se no console da Google API e obtenha seus IDs de cliente e segredo no Google.\n
Configure corretamente sua URL de callback no console da Google API,\n a página deve ser sempre googleAuth e o modo deve ser sempre callback.\n
As URLs de callback do console da API devem corresponder à URL de callback deste formulário.\n
Use https se você tiver SSL.";
$LNG['google_auth_client_id'] = "ID do cliente:";
$LNG['google_auth_client_secret'] = "Segredo do cliente:";
$LNG['google_auth_callback_url'] = "URL de callback [ link completo ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Configurações de conexão do Discord Auth";

$LNG['discord_auth_info'] = "Este recurso pode ser ativado/desativado na página de Módulos.\n
Cadastre-se no Portal do Desenvolvedor do Discord, crie uma aplicação e obtenha seu Client ID + Client Secret.\n
Defina corretamente sua URI de callback nas configurações OAuth2 do Discord,\n a página deve ser sempre discordAuth e o modo sempre callback.\n
ex: [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Sua URI de callback no Portal do Desenvolvedor deve corresponder exatamente à URL de callback deste formulário.\n
Escolher o escopo como email é suficiente no Portal do Desenvolvedor do Discord.\n
Use https se você tiver SSL habilitado.";

$LNG['discord_auth_client_id'] = "Client ID:";
$LNG['discord_auth_client_secret'] = "Client Secret:";
$LNG['discord_auth_redirect_url'] = "URL de redirecionamento [ link completo ]";
$LNG['discord_auth_callback_url'] = "URL de callback [ link completo ] [ex: http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Permitir perda de frota na expedição";
$LNG['es_allow_fleet_delay'] = "Permitir atraso da frota na expedição";
$LNG['es_allow_fleet_speedup'] = "Permitir aceleração da frota na expedição";
$LNG['es_allow_wars'] = "Permitir combates na expedição";
$LNG['es_allow_dm_finding'] = "Permitir encontrar matéria negra na expedição";
$LNG['es_allow_resources_finding'] = "Permitir encontrar recursos na expedição";
$LNG['es_allow_ships_finding'] = "Permitir encontrar naves na expedição";
$LNG['es_consider_hold_time'] = "Considerar tempo de permanência nas expedições";
$LNG['es_consider_same_coordinate'] = "Posições já exploradas rendem menos";
$LNG['es_min_dm_small_event'] = "Mín matéria escura (evento pequeno)";
$LNG['es_max_dm_small_event'] = "Máx matéria escura (evento pequeno)";
$LNG['es_min_dm_large_event'] = "Mín matéria escura (evento grande)";
$LNG['es_max_dm_large_event'] = "Máx matéria escura (evento grande)";
$LNG['es_min_dm_very_large_event'] = "Mín matéria escura (evento muito grande)";
$LNG['es_max_dm_very_large_event'] = "Máx matéria escura (evento muito grande)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Permitir ao jogador coletar das minas enquanto está sob ataque";
$LNG['cm_time'] = "Coleta das minas: pausa entre duas coletas";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Mover a frota diretamente ao realocar";
$LNG['rl_price_dm'] = 'Preço';
$LNG['rl_next_time'] = "Espera até à próxima relocação";
$LNG['rl_jump_gate_cd_after_relocate'] = "Portal de salto bloqueado depois";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Metal (início)";
$LNG['cs_crystal_start'] = "Cristal (início)";
$LNG['cs_deuterium_start'] = "Deutério (início)";
$LNG['cs_metal_mine_start'] = "Nível Mina de metal";
$LNG['cs_crystal_mine_start'] = "Nível Mina de cristal";
$LNG['cs_deuterium_synthesizer_start'] = "Nível Mina de deutério";
$LNG['cs_solar_plant_start'] = "Nível Usina solar";
$LNG['cs_fusion_plant_start'] = "Nível Usina de fusão";
$LNG['cs_robot_factory_start'] = "Nível Fábrica de robôs";
$LNG['cs_nanite_factory_start'] = "Nível Fábrica de nanites";
$LNG['cs_shipyard_start'] = "Nível Estaleiro espacial";
$LNG['cs_metal_storage_start'] = "Nível Armazém de metal";
$LNG['cs_crystal_storage_start'] = "Nível Armazém de cristal";
$LNG['cs_deuterium_tank_start'] = "Nível Armazém de deutério";
$LNG['cs_research_lab_start'] = "Nível Laboratório";
$LNG['cs_terraformer_start'] = "Nível Terraformador";
$LNG['cs_university_start'] = "Nível Universidade";
$LNG['cs_ally_deposit_start'] = "Nível Depósito da aliança";
$LNG['cs_missile_silo_start'] = "Nível Silo de mísseis";
$LNG['cs_small_cargo_start'] = "Nave de carga pequena (quantidade)";
$LNG['cs_big_cargo_start'] = "Nave de carga grande (quantidade)";
$LNG['cs_light_hunter_start'] = "Caça leve (quantidade)";
$LNG['cs_heavy_hunter_start'] = "Caça pesado (quantidade)";
$LNG['cs_cruiser_start'] = "Cruzador (quantidade)";
$LNG['cs_battle_ship_start'] = "Nave de batalha (quantidade)";
$LNG['cs_colony_ship_start'] = "Nave colonizadora (quantidade)";
$LNG['cs_recycler_start'] = "Reciclador (quantidade)";
$LNG['cs_espionage_probe_start'] = "Sonda espiã (quantidade)";
$LNG['cs_bomber_ship_start'] = "Bombardeiro (quantidade)";
$LNG['cs_solar_satellite_start'] = "Satélite solar (quantidade)";
$LNG['cs_destroyer_start'] = "Destruidor (quantidade)";
$LNG['cs_death_star_start'] = "Destruidor de luas (quantidade)";
$LNG['cs_ev_transporter_start'] = "Transportador EV (quantidade)";
$LNG['cs_star_crasher_start'] = "Destruidor estelar (quantidade)";
$LNG['cs_dm_ship_start'] = "Nave DM (quantidade)";
$LNG['cs_orbital_station_start'] = "Estação orbital (quantidade)";
$LNG['cs_rocket_launcher_start'] = "Lançador de mísseis (quantidade)";
$LNG['cs_light_laser_start'] = "Laser pequeno (quantidade)";
$LNG['cs_heavy_laser_start'] = "Laser grande (quantidade)";
$LNG['cs_gauss_cannon_start'] = "Canhão Gauss (quantidade)";
$LNG['cs_ion_cannon_start'] = "Canhão iônico (quantidade)";
$LNG['cs_plasma_turret_start'] = "Canhão Buster (quantidade)";
$LNG['cs_small_protection_shield_start'] = "Pequeno escudo de proteção (quantidade)";
$LNG['cs_planet_protector_start'] = "Protetor planetário (quantidade)";
$LNG['cs_big_protection_shield_start'] = "Grande escudo de proteção (quantidade)";
$LNG['cs_graviton_cannon_start'] = "Canhão gravitacional (quantidade)";
$LNG['cs_interceptor_misil_start'] = "Míssil interceptador (quantidade)";
$LNG['cs_interplanetary_misil_start'] = "Míssil interplanetário (quantidade)";

//-------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Servidor";
$LNG['ad_infos_server_infos'] = "Informações do servidor";
$LNG['ad_infos_php_version'] = "Versão do PHP";
$LNG['ad_infos_jason_active'] = "JSON ativo";
$LNG['ad_infos_bc_math_active'] = "BCMath ativo";
$LNG['ad_infos_curl_active'] = "cURL ativo";
$LNG['ad_infos_safe_mode'] = "Modo de segurança";
$LNG['ad_infos_memory_limit'] = "Limite de memória";
$LNG['ad_infos_mysql_cli_version'] = "Versão do cliente MySQL";
$LNG['ad_infos_mysql_server_version'] = "Versão do MySQL Server";
$LNG['ad_infos_error_log'] = "Log de erros";
$LNG['ad_infos_timezone'] = "Fuso horário (PHP / jogo / conta)";
$LNG['ad_infos_db_version'] = "Versão do banco de dados";
$LNG['ad_infos_game'] = "Jogo";
$LNG['ad_infos_game_version'] = "Versão do jogo";
$LNG['ad_infos_game_address'] = "Endereço do jogo";
$LNG['ad_infos_game_pfad'] = "Caminho do jogo";
$LNG['ad_infos_browser'] = "Navegador";
$LNG['ad_infos_yes'] = "Sim";
$LNG['ad_infos_no'] = "Não";
$LNG['ad_infos_active'] = "Ativo";
$LNG['ad_infos_inactive'] = "Inativo";

//---------------	Geral	------------------------//
$LNG['adm_username'] = 'Nome de utilizador';
$LNG['adm_password_info'] = 'Escreve a tua senha para poderes entrar';
$LNG['404_page'] = 'Não tens permissões para aceder a esta página';
$LNG['adm_cp_title'] = 'Painel de Administração';
$LNG['adm_cp_index'] = 'Inicio';
$LNG['adm_center'] = 'Centro de administração';
$LNG['adm_back_to_game'] = 'Voltar ao jogo';
$LNG['adm_menu_search'] = 'Pesquisar no menu …';
$LNG['adm_grp_overview'] = 'Visão geral';
$LNG['adm_grp_config'] = 'Bónus e loja';
$LNG['adm_grp_universe'] = 'Manutenção';
$LNG['adm_grp_players'] = 'Jogadores e contas';
$LNG['adm_grp_communication'] = 'Comunicação';
$LNG['adm_grp_server'] = 'Servidor e equipa';
$LNG['adm_grp_signin'] = 'Login e registo';
$LNG['bot_control'] = 'Controlar bot';
$LNG['bot_inbox'] = 'Correio dos bots';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'Não há mensagens para bots.';
$LNG['bot_inbox_from'] = 'de';
$LNG['bot_inbox_reply_as'] = 'Responder como %s …';
$LNG['bot_inbox_send'] = 'Responder';
$LNG['bot_inbox_mark_read'] = 'Marcar como lida';
$LNG['bot_msg_replied'] = 'Resposta enviada.';
$LNG['bk_menu'] = 'Cópias de segurança';
$LNG['bk_title'] = 'Cópias de segurança';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Cópias locais';
$LNG['bk_tile_last'] = 'Última cópia';
$LNG['bk_tile_next'] = 'Próxima cópia';
$LNG['bk_tile_targets'] = 'Destinos externos';
$LNG['bk_off'] = 'desligado';
$LNG['bk_last_result'] = 'Última execução:';
$LNG['bk_error'] = 'erro';
$LNG['bk_target_local'] = 'Local';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Agendamento e cópias locais';
$LNG['bk_interval'] = 'A cada … horas';
$LNG['bk_interval_hint'] = '0 = só manualmente';
$LNG['bk_keep'] = 'Número de cópias locais';
$LNG['bk_keep_hint'] = 'número de cópias mais recentes; as antigas são eliminadas';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Copiar as cópias para aqui';
$LNG['bk_protocol'] = 'Protocolo';
$LNG['bk_unencrypted'] = 'sem cifra';
$LNG['bk_port'] = 'Porta';
$LNG['bk_host'] = 'Servidor';
$LNG['bk_user'] = 'Utilizador';
$LNG['bk_pass'] = 'Palavra-passe';
$LNG['bk_stored'] = 'guardada, deixa vazio para a manter';
$LNG['bk_path'] = 'Pasta de destino';
$LNG['bk_hostkey'] = 'Chave do host (MD5, opcional)';
$LNG['bk_hostkey_hint'] = 'protege o SFTP contra servidores falsos';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'vazio = AWS pela região';
$LNG['bk_s3_region'] = 'Região';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Pasta no bucket';
$LNG['bk_s3_key'] = 'Chave de acesso';
$LNG['bk_s3_secret'] = 'Chave secreta';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'URL da pasta';
$LNG['bk_run_now'] = 'Criar cópia agora';
$LNG['bk_files'] = 'Cópias locais';
$LNG['bk_none'] = 'Ainda não há cópias de segurança.';
$LNG['bk_col_file'] = 'Ficheiro';
$LNG['bk_col_date'] = 'Criada';
$LNG['bk_col_size'] = 'Tamanho';
$LNG['bk_download'] = 'Transferir';
$LNG['bk_delete'] = 'Eliminar';
$LNG['bk_delete_confirm'] = 'Eliminar esta cópia para sempre?';
$LNG['bk_msg_saved'] = 'Guardado.';
$LNG['bk_msg_done'] = 'Cópia criada e enviada para todos os destinos.';
$LNG['bk_msg_partial'] = 'Cópia criada, mas pelo menos um destino falhou (ver abaixo).';
$LNG['bk_msg_failed'] = 'A cópia falhou, consulta o registo de erros.';
$LNG['bk_msg_deleted'] = 'Cópia eliminada.';
$LNG['sec_menu'] = 'Segurança e e-mail';
$LNG['sec_title'] = 'Segurança e e-mail';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'Tamanho mínimo da palavra-passe';
$LNG['sec_tile_twofa'] = 'Jogadores com dois fatores';
$LNG['sec_tile_locked'] = 'Bloqueados agora';
$LNG['sec_tile_mail_on'] = 'E-mail ativo';
$LNG['sec_tile_mail_off'] = 'E-mail desativado';
$LNG['sec_rules'] = 'Palavras-passe e início de sessão';
$LNG['sec_min_len'] = 'Comprimento mínimo';
$LNG['sec_mixed'] = 'Exigir letras e números';
$LNG['sec_common'] = 'Recusar palavras-passe comuns e o próprio nome';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Bloqueio após tentativas falhadas';
$LNG['sec_max_fail'] = 'Tentativas falhadas até ao bloqueio';
$LNG['sec_max_fail_hint'] = 'por conta; o triplo por IP. 0 = desligado.';
$LNG['sec_lock_minutes'] = 'Bloqueio (minutos)';
$LNG['sec_twofa'] = 'Dois fatores por e-mail';
$LNG['sec_twofa_players'] = 'Os jogadores podem ativar os dois fatores nas opções';
$LNG['sec_twofa_staff'] = 'Obrigatório para admins, operadores e moderadores';
$LNG['sec_twofa_needs_mail'] = 'Sem e-mail não é possível enviar códigos, por isso o segundo fator é ignorado.';
$LNG['sec_unlock_all'] = 'Levantar todos os bloqueios';
$LNG['sec_mail'] = 'Caixa SMTP';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'E-mail ativo';
$LNG['sec_mail_use'] = 'Enviar com';
$LNG['sec_smtp_host'] = 'Servidor SMTP';
$LNG['sec_smtp_port'] = 'Porta';
$LNG['sec_smtp_ssl'] = 'Cifragem';
$LNG['sec_smtp_ssl_none'] = 'nenhuma (não recomendado)';
$LNG['sec_smtp_user'] = 'Nome de utilizador';
$LNG['sec_smtp_pass'] = 'Palavra-passe';
$LNG['sec_smtp_pass_set'] = 'guardada, deixa vazio para a manter';
$LNG['sec_smtp_from'] = 'Endereço do remetente';
$LNG['sec_test_mail'] = 'Enviar-me e-mail de teste';
$LNG['sec_msg_saved'] = 'Guardado.';
$LNG['sec_msg_mailsaved'] = 'Caixa guardada.';
$LNG['sec_msg_testok'] = 'E-mail de teste enviado, vê a tua caixa de entrada.';
$LNG['sec_msg_testfail'] = 'O e-mail de teste falhou. Verifica as credenciais (registo de erros).';
$LNG['sec_msg_unlocked'] = 'Todos os bloqueios levantados.';
$LNG['oauth_adm_menu'] = 'Fornecedores de acesso';
$LNG['oauth_adm_title'] = 'Mais fornecedores de acesso';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'incompleto';
$LNG['oauth_adm_off'] = 'desligado';
$LNG['oauth_adm_active'] = 'ativo';
$LNG['oauth_adm_enable'] = 'Permitir entrar com %s';
$LNG['oauth_adm_client_id'] = 'Client ID';
$LNG['oauth_adm_secret'] = 'Client secret';
$LNG['oauth_adm_secret_set'] = 'guardada, deixa vazio para a manter';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Chat';
$LNG['chat_adm_intro'] = 'Opções, filtros, ponte Discord, denúncias e silenciamentos do chat do jogo.';
$LNG['chat_adm_settings'] = 'Opções';
$LNG['chat_adm_enabled'] = 'Chat ativo (os jogadores podem escrever)';
$LNG['chat_adm_rooms_multi'] = 'Salas: global (todos os universos), universo, aliança e mensagens diretas.';
$LNG['chat_adm_rooms_single'] = 'Salas: universo, aliança e mensagens diretas. O chat global aparece a partir de dois universos.';
$LNG['chat_adm_max_len'] = 'Tamanho máximo da mensagem';
$LNG['chat_adm_rate_count'] = 'Mensagens por intervalo';
$LNG['chat_adm_rate_window'] = 'Intervalo de tempo';
$LNG['chat_adm_rate_gap'] = 'Pausa entre duas mensagens';
$LNG['chat_adm_rate_repeat'] = 'A mesma mensagem bloqueada durante';
$LNG['chat_adm_threads'] = 'Tópicos no chat da aliança';
$LNG['chat_adm_swear'] = 'Palavrões';
$LNG['chat_adm_swear_hint'] = 'separados por vírgulas ou linhas; grafias como 1d10t4 ou i d i o t a também são apanhadas.';
$LNG['chat_adm_swear_default'] = '(lista padrão)';
$LNG['chat_adm_whitelist'] = 'Links permitidos';
$LNG['chat_adm_whitelist_hint'] = 'todos os outros links passam a [link removido].';
$LNG['chat_adm_bot_idle'] = 'Conversa de bots após silêncio (minutos)';
$LNG['chat_adm_bot_idle_hint'] = '0 = desligado. Se ninguém escrever durante este tempo, alguns bots conversam. Param assim que um jogador escreve.';
$LNG['chat_adm_bot_now'] = 'Iniciar conversa dos bots';
$LNG['chat_adm_token'] = 'Token do bot';
$LNG['chat_adm_ch_global'] = 'Canal para o chat global';
$LNG['chat_adm_ch_uni'] = 'Canal para %s';
$LNG['chat_adm_ch_admin'] = 'Canal de admins para denúncias';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ apaga a mensagem no jogo, ✅ ignora a denúncia.';
$LNG['chat_adm_sync'] = 'Sincronizar agora';
$LNG['chat_adm_last_sync'] = 'Última sincronização';
$LNG['chat_adm_reports'] = 'Denúncias abertas';
$LNG['chat_adm_reports_none'] = 'Não há denúncias abertas.';
$LNG['chat_adm_mutes'] = 'Silenciados';
$LNG['chat_adm_mutes_none'] = 'Ninguém está silenciado.';
$LNG['chat_adm_col_time'] = 'Hora';
$LNG['chat_adm_col_room'] = 'Sala';
$LNG['chat_adm_col_author'] = 'Autor';
$LNG['chat_adm_col_text'] = 'Mensagem';
$LNG['chat_adm_col_reporter'] = 'Denunciado por';
$LNG['chat_adm_col_player'] = 'Jogador';
$LNG['chat_adm_col_until'] = 'Até';
$LNG['chat_adm_col_by'] = 'Por';
$LNG['chat_adm_reason'] = 'Motivo';
$LNG['chat_adm_delete'] = 'Apagar mensagem';
$LNG['chat_adm_dismiss'] = 'Ignorar denúncia';
$LNG['chat_adm_unmute'] = 'Levantar silenciamento';
$LNG['chat_adm_already_deleted'] = 'já apagada';
$LNG['chat_adm_stat_total'] = 'Mensagens';
$LNG['chat_adm_stat_today'] = 'Últimas 24 horas';
$LNG['chat_adm_stat_discord'] = 'Do Discord';
$LNG['chat_adm_stat_reports'] = 'Denúncias';
$LNG['chat_adm_stat_mutes'] = 'Silenciados';
$LNG['chat_adm_msg_saved'] = 'Guardado.';
$LNG['chat_adm_msg_deleted'] = 'Mensagem apagada.';
$LNG['chat_adm_msg_dismissed'] = 'Denúncia ignorada.';
$LNG['chat_adm_msg_unmuted'] = 'Silenciamento levantado.';
$LNG['chat_adm_msg_bottalk'] = 'Os bots começam a falar.';
$LNG['chat_adm_msg_nobots'] = 'Não há bots ativos suficientes para uma conversa.';
$LNG['bot_title'] = 'Bots';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Comportamento';
$LNG['bot_active'] = 'Bots ativos';
$LNG['bot_factor'] = 'Nível (%)';
$LNG['bot_factor_hint'] = '100 = tão avançados como o jogador médio por perto';
$LNG['bot_spread'] = 'Variação (± %)';
$LNG['bot_spread_hint'] = 'Quanto cada bot pode desviar-se do fator';
$LNG['bot_range'] = 'Os bots ficarão entre %s %% e %s %% dos jogadores à sua volta.';
$LNG['bot_radius'] = 'Vizinhança (sistemas)';
$LNG['bot_radius_hint'] = 'Jogadores a ± este número de sistemas na mesma galáxia contam como vizinhos';
$LNG['bot_pace'] = 'Ritmo';
$LNG['bot_pace_hint'] = 'Melhorias por sessão online até atingir o objetivo';
$LNG['bot_alliances'] = 'Os bots podem fundar alianças e juntar-se a elas';
$LNG['bot_alliance_size'] = 'Máximo de membros por aliança de bots';
$LNG['bot_create'] = 'Criar bots';
$LNG['bot_count'] = 'Número';
$LNG['bot_galaxy'] = 'Galáxia';
$LNG['bot_galaxy_hint'] = '0 = perto de jogadores ao acaso';
$LNG['bot_catch_up'] = 'Levá-los já ao nível da vizinhança';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Criar bots';
$LNG['bot_run_now'] = 'Jogar uma ronda agora';
$LNG['bot_delete_all'] = 'Eliminar todos os bots';
$LNG['bot_delete_confirm'] = 'Eliminar mesmo todos os bots deste universo, com os planetas e alianças?';
$LNG['bot_list'] = 'Bots neste universo';
$LNG['bot_none'] = 'Ainda não há bots.';
$LNG['bot_col_rank'] = 'Posição';
$LNG['bot_col_name'] = 'Nome';
$LNG['bot_col_coords'] = 'Planeta principal';
$LNG['bot_col_ally'] = 'Aliança';
$LNG['bot_col_points'] = 'Pontos';
$LNG['bot_col_factor'] = 'Nível';
$LNG['bot_col_persona'] = 'Estilo';
$LNG['bot_col_ref'] = 'Comparado com';
$LNG['bot_col_online'] = 'Último acesso';
$LNG['bot_persona_balanced'] = 'Equilibrado';
$LNG['bot_persona_miner'] = 'Mineiro';
$LNG['bot_persona_fleeter'] = 'De frota';
$LNG['bot_persona_turtle'] = 'Tartaruga';
$LNG['bot_persona_researcher'] = 'Investigador';
$LNG['bot_scope_near'] = 'jogadores próximos';
$LNG['bot_scope_galaxy'] = 'jogadores da galáxia';
$LNG['bot_scope_universe'] = 'jogadores do universo';
$LNG['bot_msg_saved'] = 'Opções guardadas.';
$LNG['bot_msg_ran'] = 'Os bots jogaram uma ronda.';
$LNG['bot_msg_deleted'] = 'Todos os bots foram eliminados.';
$LNG['bot_msg_created'] = '%s bots criados.';
$LNG['adm_dash_status'] = 'Estado do sistema';
$LNG['adm_dash_quick'] = 'Acesso rápido';
$LNG['adm_dash_project'] = 'Projeto e suporte';
$LNG['adm_dash_credits'] = 'Colaboradores';
$LNG['adm_dash_players'] = 'Jogadores';
$LNG['adm_dash_online'] = 'Online';
$LNG['adm_dash_tickets'] = 'Tickets abertos';
$LNG['adm_dash_universe'] = 'Universo';
$LNG['settings_successful'] = "Configurações alteradas com sucesso!";
//	Miscelâneo
$LNG['ad_max'] = '(max. %d)';
$LNG['only_numbers'] = 'Só podes inserir numeros!';
$LNG['select_option'] = 'Escolhe a opção...';

// 	Rank
$LNG['rank_0'] = 'Jogador';
$LNG['rank_1'] = 'Moderador';
$LNG['rank_2'] = 'Operador';
$LNG['rank_3'] = 'Administrador';

// 	Tempo
$LNG['time_days'] = 'Dias';
$LNG['time_hours'] = 'Horas';
$LNG['time_minutes'] = 'Minutos';
$LNG['time_seconds'] = 'Segundos';
//###########################################################//

$LNG['info_information'] = 'Enviar ou reportar bugs no forum <a href="%s" target="tracker">ultimateXnova</a><br>De outro modo não haverá suporte!';
$LNG['uni_reg'] = 'Universo';
$LNG['user_reg'] = 'Nome';
$LNG['pass_reg'] = 'Senha';
$LNG['pass2_reg'] = 'Senha (2a vez)';
$LNG['email_reg'] = 'Email';
$LNG['email2_reg'] = 'Email (2a vez)';
$LNG['lang_reg'] = 'Língua';
$LNG['uvs_reload'] = 'Recarregar';
$LNG['uvs_back'] = 'Voltar';
$LNG['log_disclamersettings'] = 'Aviso legal';

//---------------	Sim ou não	------------------------//
$LNG['one_is_yes_1'] = 'Sim';
$LNG['one_is_yes_0'] = 'Não';

$LNG['one_is_no_1'] = 'Sim';
$LNG['one_is_no_0'] = 'Não';
//###########################################################//

//---------------	Botões	------------------------//
$LNG['button_submit'] = 'Enviar';
$LNG['button_add'] = 'Perfil';
$LNG['button_delete'] = 'Apagar';
$LNG['button_filter'] = 'Filtrar';
$LNG['button_deselect'] = 'Remover selecionados';
$LNG['button_reset'] = 'Resetar';
$LNG['button_des_se'] = 'Selecionar tudo ou desmarcar';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'ID do Jogador';
$LNG['input_id_planet'] = 'ID do Planeta';
$LNG['input_id_moon'] = 'ID da Lua';
$LNG['input_id_p_m'] = 'ID do Planeta ou Lua';
$LNG['input_id_ally'] = 'ID da Aliança';
//###########################################################//

//---------------	Recursos	------------------------//
$LNG['resources_title'] = 'Recursos';
$LNG['count_res'] = 'Número de recursos';
//###########################################################//

//---------------	Modulos   ------------------------//
$LNG['buildings_title'] = 'Edificios';
$LNG['ships_title'] = 'Naves';
$LNG['defenses_title'] = 'Defesas';
$LNG['researchs_title'] = 'Pesquisas';
$LNG['officers_title'] = 'Oficiais';
//###########################################################//

//---------------	Editor	------------------------//
// Menu
$LNG['ad_forgiven_id'] = 'Tens que inserir um ID!';


//	Pesquisas

//	Oficiais

//	Recursos

//	Naves

//	Defesas

//	Edificios
$LNG['ad_planet_id'] = 'ID de Planeta ou Lua';

// Dados Pessoais

//	Aliança
$LNG['ad_ally_change_id'] = 'Modificar ID da Aliança';
$LNG['ad_ally_user_id'] = '(Inserir ID de Usário)';

//	Luas e Planetas
$LNG['ad_pla_change_id'] = 'Mudar ID do Planeta';
$LNG['ad_pla_delete_planet'] = 'Eliminar planeta';
$LNG['ad_pla_change_p'] = 'Coordenadas de Planetas';
//###########################################################//

//---------------	Painel de Suspensão	------------------------//
$LNG['bo_the_player'] = 'Jogador ';
$LNG['bo_the_player2'] = 'O jogador';
$LNG['bo_banned'] = 'Banido com sucesso';
$LNG['bo_unbanned'] = 'Desbanido com sucesso';  // [Sperre aufgehoben ?]
$LNG['bo_username'] = 'Username';
$LNG['bo_vacaations'] = 'Modo de férias';
$LNG['bo_reason'] = 'Motivo de BAN';
$LNG['bo_time'] = 'Duração de repreensão';
$LNG['bo_vacation_mode'] = 'Modo de férias';
$LNG['bo_ban_player'] = 'Desbanir / banir';
$LNG['bo_unban_player'] = 'Lista de Suspensão';
$LNG['bo_user_doesnt_exist'] = 'Este jogador não existe!';
$LNG['bo_user_select'] = 'Selecionar...';
$LNG['bo_select_title'] = 'Mostrar nomes começados em';
$LNG['bo_suspended_panel'] = 'Painel de Suspensão';
$LNG['bo_bbb_go_back'] = '[ Voltar ]';
$LNG['bo_bbb_go_act'] = '[ Recarregar ]';
$LNG['bo_permanent'] = 'Ban Permanente';
$LNG['bo_bbb_title_1'] = 'Sistema de Suspensão';
$LNG['bo_bbb_title_2'] = 'Quando deve ser desbloqueado';
$LNG['bo_bbb_title_3'] = 'Sistema de Suspensão &bull; <font color=red>Este jogador encontra-se bloqueado';
$LNG['bo_bbb_title_4'] = 'A fim de reduzir o tempo de duração, é necessário adicionar um sinal de subração antes do numero introduzido desejado, que consta o numero de minutos que desejas reduzir, tal como: -5 ';
$LNG['bo_bbb_title_5'] = 'Trancado';
$LNG['bo_bbb_title_6'] = 'Data de modificação';
$LNG['bo_characters_1'] = 'Letras disponiveis ';
$LNG['bo_characters_suus'] = '&nbsp; (fechado)';
$LNG['bo_order_username'] = '[Ordenar por nome]';
$LNG['bo_order_id'] = '[Ordenar por ID]';
$LNG['bo_order_banned'] = '[Ordenar por suspendido]';
$LNG['bo_total_users'] = 'Total de jogadores: ';
$LNG['bo_total_banneds'] = 'Jogadores suspensos: ';
$LNG['bo_ban'] = 'Bloqueados';
$LNG['bo_unban'] = 'Desbloquear';
//###########################################################//

//---------------	Encriptador de MD5	------------------------//
$LNG['et_md5_encripter'] = 'Encriptador de MD5';
$LNG['et_pass'] = 'Entrada de Password desejada';
$LNG['et_result'] = 'Resultado de encriptação';
$LNG['et_encript'] = 'Gerar código';
//###########################################################//

//---------------	Configuração de Estatisticas	------------------------//
$LNG['cs_title'] = 'Estatisticas';
$LNG['cs_point_per_resources_used'] = '1 ponto equivale a';
$LNG['cs_resources'] = 'recursos';
$LNG['cs_users_per_block'] = 'Usuários por bloco (min. 10)';
$LNG['cs_time_between_updates'] = 'Tempo entre as atualizações';
$LNG['cs_minutes'] = 'Minutos';
$LNG['cs_points_to_zero'] = 'Excluir a equipa das estatísticas';
$LNG['cs_access_lvl'] = 'A partir do cargo';
$LNG['cs_save_changes'] = 'Guardar';
$LNG['cs_timeact_1'] = 'A última atualização foi em: ';
$LNG['cs_yes'] = 'Sim';
$LNG['cs_no'] = 'Não';
$LNG['cs_no_view'] = 'Não exibir admins';

//###########################################################//

//---------------	Lista de Erros	------------------------//
$LNG['er_errors'] = ' Erro';
$LNG['er_error_list'] = 'Lista de erros';
$LNG['er_dlte_all'] = 'Apagar tudo';
$LNG['er_type'] = 'Tipo';
$LNG['er_data'] = 'Data';
//###########################################################//

//---------------	Lista de Mensagens	------------------------//
$LNG['ml_type'] = 'Tipo';
$LNG['ml_id'] = '#ID';
//###########################################################//

//---------------	Mensagem Global	------------------------//
$LNG['ma_all'] = 'Todos';
//###########################################################//

//---------------	Pagina Inicial	------------------------//
$LNG['ow_title'] = 'Bem vindo ao ultimateXnova!';
$LNG['ow_donate'] = 'Doar';
$LNG['ow_welcome_text'] = 'Bem vindo ao popular ultimateXnova! (:';
$LNG['ow_overview'] = 'Centro de controlo';
$LNG['ow_support'] = 'Suporte';
$LNG['ow_credits'] = 'Creditos';
$LNG['ow_forum'] = 'Fórum';
$LNG['ow_proyect_leader'] = 'Líder do projeto';
$LNG['ow_translator'] = 'Tradutores';
$LNG['ow_special_thanks'] = 'Agradecimentos especiais';
$LNG['ow_file_detected'] = 'Foi encontrado o arquivo %s. Por motivos de segurança, apagar ou renomear.';
$LNG['ow_config_file_writable'] = 'O ficheiro config.php pode ser escrito, editado ou apagado! É recomendado por em modo 440 (leitura somente).';
$LNG['ow_database_errors'] = 'Tens erros na tua base de dados. <a href="ErrorPage.php">Mostrar Erros</a>';
$LNG['ow_smtp_errors'] = 'Verifica as configurações de SMTP! - Neste momento nenhum email pode ser enviado!';
$LNG['ow_dir_not_writable'] = 'Não é possível escrever em ./%s!';
$LNG['ow_none'] = 'Sem Avisos';
$LNG['ow_news'] = 'Ultimas Noticias';
$LNG['ow_updates'] = 'Últimas atualizações';
$LNG['ow_developers'] = 'Desenvolvedores';

//###########################################################//

//---------------  Configurações do Universo e do Servidor	------------------------//
$LNG['se_server_parameters'] = 'Configurações do Universo';
$LNG['se_game_name'] = 'Nome do Jogo';
$LNG['se_uni_name'] = 'Nome do Universo';
$LNG['se_lang'] = 'Idioma';
$LNG['se_general_speed'] = 'Velocidade do jogo';
$LNG['se_normal_speed'] = 'Velocidade normal: 1';
$LNG['se_normal_speed_resoruces'] = 'Velocidade normal: 1';
$LNG['se_normal_speed_fleet'] = 'Velocidade normal: 1';
$LNG['se_normal_speed_halt'] = 'Velocidade normal: 1';
$LNG['se_energy_speed'] = 'Fator de Energia';
$LNG['se_fleet_speed'] = 'Velocidade de Frota';
$LNG['se_resources_producion_speed'] = 'Velocidade de produção de recursos';
$LNG['se_expedition_speed'] = 'Velocidade de expedição';
$LNG['se_forum_link'] = 'Link de Forum';
$LNG['se_server_op_close'] = 'O jogo está fechado?';
$LNG['se_server_status_message'] = 'Mensagem de servidor fechado';
$LNG['se_server_planet_parameters'] = 'Configurações de planetas';
$LNG['se_initial_fields'] = 'Campos do planeta principal';
$LNG['se_fields'] = 'Campos';
$LNG['se_per_hour'] = 'por hora';
$LNG['se_metal_production'] = 'Produção básica de Metal';
$LNG['se_crystal_production'] = 'Produção básica de Cristal';
$LNG['se_deuterium_production'] = 'Produção básica de Deutério';
$LNG['se_several_parameters'] = 'Vários parãmetros';
$LNG['se_title_admins_protection'] = 'Quando esta função é ativada, os Administradores ou Moderadores não são atacados';
$LNG['se_admin_protection'] = 'Proteção de Administração';
$LNG['se_debug_mode'] = 'Modo de depuração';
$LNG['se_save_parameters'] = 'Guardar';
$LNG['se_configuration_title'] = 'Configuração do Servidor';
$LNG['se_server_naame'] = 'Nome do jogo';
$LNG['se_cookie_name'] = 'Nome de Cookie';
$LNG['se_cookie_advert'] = 'Quando alterar o nome do Cookie deve voltar a fazer login. <br>E recomendado alterar o nome se tiveres varios universos.';
$LNG['se_debug_message'] = 'Modo Debug exibe um registo das consultas realizadas no momento';
$LNG['se_def_cdr'] = 'Defesa para destroços';
$LNG['se_ships_cdr'] = 'Frota para destroços';
$LNG['se_def_cdr_message'] = 'Define a porcentagem de destroços gerados das defesas depois de um ataque';
$LNG['se_ships_cdr_message'] = 'Define a porcentagem de destroços gerados das frotas depois de um ataque';
$LNG['se_noob_protect'] = 'Proteção de iniciantes';
$LNG['se_noob_protect2'] = 'Limite de pontos da proteção';
$LNG['se_noob_protect3'] = 'Fator de pontos da proteção';
$LNG['se_noob_protect_e2'] = 'Limite de pontos para deixares de ser novato';
$LNG['se_noob_protect_e3'] = '';
$LNG['se_recaptcha_whats'] = 'O que é RECAPTCHA?';
$LNG['se_recaptcha_head'] = 'RECAPTCHA';
$LNG['se_recaptcha_desc'] = 'RECAPTCHA CAPTCHA é um serviço gratuito que irá ajudar a bloquear spam e bots.';
$LNG['se_recaptcha_public'] = 'Chave Pública:';
$LNG['se_recaptcha_private'] = 'Chave Privada:';
$LNG['se_recaptcha_active'] = 'Ativar RECAPTCHA';
$LNG['se_reg_closed'] = 'Registo Fechado';
$LNG['se_min_build_time'] = 'Tempo mínimo de construção';
$LNG['se_trader_head'] = 'Configurações do Mercador de Frota';
$LNG['se_trader_ships'] = 'Naves aceites pelo Mercador de Frotas';
$LNG['se_trader_charge'] = 'Taxa do Mercador de Frotas';
$LNG['se_player_settings'] = 'Opções de Jogador';
$LNG['se_days'] = 'Dias';
$LNG['se_del_oldstuff'] = 'Apagar Mensagem depois de ';
$LNG['se_del_oldstuff_info'] = 'Apagar mensagens/relatórios de batalha depois X dias.';
$LNG['se_del_user_manually'] = 'Apagar as contas marcadas após';
$LNG['se_del_user_manually_info'] = 'Dias após a última visita até o nome, as mensagens e os dados de acesso serem apagados. Os planetas permanecem no jogo sem nome.';
$LNG['se_del_user_automatic'] = 'Excluir os inativos';
$LNG['se_del_user_automatic_info'] = 'Exclui os usuários que não logou na conta por inatividade, após X dias.';
$LNG['se_del_user_sendmail'] = 'Lembrete aos inativos após';
$LNG['se_del_user_sendmail_info'] = 'Envia um lembrete para os usuários depois X de dias sem fazer o Login.';
$LNG['se_sendmail_inactive'] = 'Ativar alertas de e-mai';
$LNG['se_server_colonisation_config'] = 'Configuração de Colonias';
$LNG['se_planets_min'] = 'Máximo de planetas sem qualquer pesquisa';
$LNG['se_planets_min_info'] = 'Quantos planetas o jogador poderá possuir sem pesquisas';
$LNG['se_planets_tech'] = 'Numero máximo de colonias com pesquisa';
$LNG['se_planets_tech_info'] = 'Numero de colonias no máximo que o jogador pode possuir com Exploração Espacial';
$LNG['se_planets_officers'] = 'Numero máximo de colonias com oficiais';
$LNG['se_planets_officers_info'] = 'Por nivel de algum oficial, numero máximo de colonias com estes';
$LNG['se_planets_per_tech'] = 'Numero de colónias por Exploração Espacial';
$LNG['se_planets_per_tech_info'] = 'Numero de colónias desbloqueaveis com exploração espacial';
$LNG['se_ref'] = 'Convidar amigos';
$LNG['se_ref_active'] = 'Link de convite ativo';
$LNG['se_ref_active_info'] = 'Referral Link , ou o link de Convite dá aos jogadores a oportunidade de referir, ou atrair e convidar mais amigos. Isto vai dar bônus para os jogadores.';
$LNG['se_ref_bonus'] = 'Bónus por amigo';
$LNG['se_ref_bonus_info'] = 'Número de matéria negra que o usuário recebe o recrutamento por usuário.';
$LNG['se_ref_minpoints'] = 'Pontos do amigo para o bónus';
$LNG['se_ref_minpoints_info'] = 'O usuário chegou a esses limite para que o usuário recebe o seu bonus promocional.';
$LNG['se_ref_max_referals'] = 'Máximo de Referência';
$LNG['se_ref_max_referals_info'] = 'O número máximo de recrutar jogadores por usuário.';
$LNG['se_silo_factor'] = 'Tamanho do silo de mísseis';
$LNG['se_silo_factor_info'] = 'Fator do tamanho do silo.';
$LNG['se_min_build_time_info'] = 'Aqui poderás por um tempo minimo para construção. Esta pré defenido para 1 segundo.<br>Se alterares para 0, será desativado<br>';
$LNG['se_news_head'] = 'Configurações das Notícias';
$LNG['se_news_active'] = 'Ativar Notícias';
$LNG['se_news_limit'] = 'Máx 255 carateres!';
$LNG['se_news_info'] = 'Se desativares, as notícias já não seram visiveis na vista geral.';
$LNG['se_news'] = 'Notícias';
$LNG['se_verfiy_mail'] = 'Sistema de verificação de E-Mail';
$LNG['se_verfiy_mail_info'] = 'Se esta opção estiver ativa os jogadores teram de ativar as suas contas.';
$LNG['se_smtp'] = 'Configurações de SMTP';
$LNG['se_smtp_info'] = 'Introduza os dados do Servidor de SMTP para permitir a comunicação entre o servidor do ultimateXnova e os seus jogadores pelo Servidor de Email SMTP.';
$LNG['se_mail_active'] = 'Enviar e-mails';
$LNG['se_mail_use'] = 'Enviar com';
$LNG['se_mail_sel_0'] = 'Função PHP mail()';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'SMTP Auth';
$LNG['se_smail_path'] = 'Caminho para o Sendmail / Qmail';
$LNG['se_smtp_host'] = 'Servidor SMTP:';
$LNG['se_smtp_host'] = 'Servidor SMTP:';
$LNG['se_smtp_host_info'] = 'Insira aqui o endereço do seu servidor SMTP.';
$LNG['se_smtp_ssl'] = 'Cifragem';
$LNG['se_smtp_ssl_1'] = 'Automática';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Aqui poderás escolher que tipo de ligação queres que seja feita!';
$LNG['se_smtp_port'] = 'SMTP Porta:';
$LNG['se_smtp_port_info'] = 'Inserir aqui a porta do seu servidor SMTP.Normalmente a porta é 25';
$LNG['se_smtp_user'] = 'Utilizador SMTP:';
$LNG['se_smtp_pass'] = 'Palavra-passe SMTP:';
$LNG['se_smtp_sendmail'] = 'SMTP Remetente:';
$LNG['se_smtp_sendmail_info'] = 'Ponha aqui o endereço de email de retorno. Não necessita de ser o mesmo de envio.';
$LNG['se_ftp'] = 'Configurações de FTP';
$LNG['se_ftp_info'] = 'Sistema de updates automaticos via FTP! Este sistema actuliza os ficheiros consuante o que ouver de novo, mas atenção se tiveres modificações essas iram ser removidas.';
$LNG['se_ftp_host'] = 'FTP Servidor (Exemplo: ftp://o jogo ou http://o jogo):';
$LNG['se_ftp_user'] = 'FTP Utilizador: (Utilizador do Host)';
$LNG['se_ftp_pass'] = 'FTP Password: (Password) do Host';
$LNG['se_ftp_dir'] = 'FTP Game path: (Onde está guardado o jogo)';
$LNG['se_ftp_dir_info'] = 'Aqui inseres o caminho para a tua pasta de jogo deverá começar com uma barra e acabar com uma barra!<br>Exemplo: /httpdocs/';
$LNG['se_google'] = 'Google Analítico - Configurações';
$LNG['se_google_info'] = 'Google Analitico é a solução para web sites que lhe permite adquirir conhecimentos valiosos sobre o tráfego do seu site e do impacto das suas estratégias de marketing. Graças ao poderoso, flexível e características user-friendly prog agora podes acessar aos teus dados em novas formas de analisar e mostrar. Com o Google Analitico podes projetar a tua publicidade segmentada, fortes campanhas de marketing e desenvolvimento de sites com altas taxas de conversão.';
$LNG['se_google_active'] = 'Ativar/desativar?';
$LNG['se_google_key'] = 'Chave do Google Analítico';
$LNG['se_google_key_info'] = 'Identificar a chave analítica para teu site. Isso sempre começa com UA-00000000-0';
$LNG['se_ttf_file'] = 'Pfad do ficheiro TTF';
$LNG['se_ttf_file_info'] = 'O TTF é necessária para exibir o banner estatísticas cirílico ou chinês';
$LNG['se_deuterium_cost_galaxy'] = 'Deutério por clique na galáxia';
$LNG['se_deuterium_cost_galaxy_info'] = 'Custo de Deutério por Sistema Solar (Defeito : 10)';
$LNG['se_max_galaxy'] = 'Galáxias';
$LNG['se_max_galaxy_info'] = 'Máximo de Galáxias no Universo';
$LNG['se_max_system'] = 'Sistemas por galáxia';
$LNG['se_max_system_info'] = 'Máximo de Sistemas Solares por cada Galáxia';
$LNG['se_max_planets'] = 'Planetas por sistema';
$LNG['se_max_planets_info'] = 'Número máximo de planetas num sistema.';
$LNG['se_min_player_planets'] = 'Máximo de Planetas';
$LNG['se_max_player_planets_info'] = 'Máximo de planetas Sem evoluir a Exploração Espacial';
$LNG['se_max_player_planets'] = 'Máximo de Planetas com Exploração';
$LNG['se_min_player_planets_info'] = 'Numero máximo de colonias com a pesquisa';
$LNG['se_planet_factor'] = 'Tamanho das colónias';
$LNG['se_planet_factor_info'] = 'Multiplicador do tamanho do Planeta';
$LNG['se_max_elements_build'] = 'Ordens na fila de construção';
$LNG['se_max_elements_build_info'] = 'Numero máximo de edificios na fila de construcção';
$LNG['se_max_elements_tech'] = 'Ordens em pesquisa';
$LNG['se_max_elements_tech_info'] = 'Numero máximo de pesquisas na fila de construcção';
$LNG['se_max_elements_ships'] = 'Ordens no hangar';
$LNG['se_max_elements_ships_info'] = 'Numero máximo de frotas na fila que possa ser construido no Hangar';
$LNG['se_max_fleet_per_build'] = 'Unidades por ordem';
$LNG['se_max_fleet_per_build_info'] = 'Numero máximo de unidades por ordem no Hangar';
$LNG['se_max_overflow'] = 'Excedente com armazém cheio';
$LNG['se_max_overflow_info'] = 'Fator, quantos recursos podem ser produzidos com rolamentos completa';
$LNG['se_moon_factor'] = 'Fator da chance de lua';
$LNG['se_moon_factor_info'] = 'Fator de Chance de criação de Lua';
$LNG['se_moon_chance'] = 'Máx. Chance de Lua';
$LNG['se_moon_chance_info'] = 'Máxima chance de origem lunar';
$LNG['se_darkmatter_cost_trader'] = 'Custo do Mercador';
$LNG['se_darkmatter_cost_trader_info'] = 'Pagamento de Matéria Negra para ir ao Mercador';
$LNG['se_simulator_cost'] = 'Simulação de batalha';
$LNG['se_simulator_cost_info'] = 'Matéria negra por simulação. 0 = grátis.';
$LNG['se_factor_university'] = 'Universidade: tempo poupado por nível';
$LNG['se_factor_university_info'] = 'Percentagem de redução de tempo de pesquisas da Universidade';
$LNG['se_max_fleets_per_acs'] = 'Frotas por ataque de aliança';
$LNG['se_max_fleets_per_acs_info'] = 'Número máximo de frotas num ataque de aliança.';
$LNG['se_vmode_min_time'] = 'Duração mínima do modo de férias';
$LNG['se_vmode_min_time_info'] = 'Tempo que o jogador está em férias no Minimo em segundos';
$LNG['se_gate_wait_time'] = 'Espera do portal de salto';
$LNG['se_gate_wait_time_info'] = 'Tempo entre intervalos do Portal Quantico em segundos (Defeito - 3600)';
$LNG['se_metal_start'] = 'Inicio - Metal';
$LNG['se_metal_start_info'] = 'Recursos iniciais de Metal para novo jogador.';
$LNG['se_crystal_start'] = 'Inicio - Cristal';
$LNG['se_crystal_start_info'] = 'Recursos iniciais de Cristal para novo jogador.';
$LNG['se_deuterium_start'] = 'Inicio - Deutério';
$LNG['se_deuterium_start_info'] = 'Recursos iniciais de Deutério para novo jogador.';
$LNG['se_darkmatter_start'] = 'Para novos jogadores';
$LNG['se_darkmatter_start_info'] = 'Recursos iniciais de Matéria Negra para novo jogador.';
$LNG['se_debris_moon'] = 'Apagar o campo de destroços após a formação de uma lua';
$LNG['se_debris_moon_info'] = 'Limpa os destroços depois de Formação de Lua';
$LNG['se_buildlist'] = 'Lista de Construcção';
$LNG['se_timzone'] = 'Fuso horário do Universo';
$LNG['se_max_dm_missions'] = 'Buscas de matéria negra em simultâneo';
$LNG['se_alliance_create_min_points'] = 'Número mínimo de pontos, para formar uma aliança';
$LNG['se_disclaimerAddress'] = 'Endereço';
$LNG['se_disclaimerPhone'] = 'Número de telefone';
$LNG['se_disclaimerMail'] = 'Endereço de e-mail';
$LNG['se_disclaimerNotice'] = 'Mais informações';
$LNG['se_show_not_learned_ships'] = "Mostrar naves que ainda não foram pesquisadas";
$LNG['se_show_not_learned_buildings'] = "Mostrar edifícios que ainda não foram pesquisados";
$LNG['se_show_not_learned_tech'] = "Mostrar tecnologias que ainda não foram pesquisadas";
$LNG['se_show_tech_without_research_center'] = "Mostrar tecnologias antes de construir o centro de pesquisa";
$LNG['se_show_ships_without_shipyard'] = "Mostrar naves antes de construir o estaleiro";

//###########################################################//

//---------------	Moderação	------------------------//
//	Permissões
$LNG['mod_title'] = 'Permissões de Administrador';
$LNG['mod_range'] = 'Autoridade';
$LNG['mod_power_view'] = 'Poder de observação';
$LNG['mod_power_edit'] = 'Editar Poder';
$LNG['mod_power_config'] = 'Defenições de poder';
$LNG['mod_power_tools'] = 'Poder de manipular ferramentas';
$LNG['mod_power_loog'] = 'Log de Ações';

//	Niveis de Autoridade
$LNG['ad_authlevel_insert_id'] = 'Inserir ID manualmente (opcional)';
//###########################################################//

//---------------	Frotas em voo	------------------------//


//###########################################################//

//---------------	Verificação de base de dados	------------------------//
$LNG['sb_top_memory'] = 'Pico de memória: %p KB / máx. %m KB <br>';
$LNG['sb_final_memory'] = 'Memória consumida no final: %e KB / máx. %m KB<br>';
$LNG['sb_start_memory'] = 'Memória consumida no início: %i KB / máx. %m KB<br>';
$LNG['sb_stats_update'] = 'Duração: %s segundos';
$LNG['sb_stats_updated'] = 'Pontos recalculados.';
$LNG['sb_sql_counts'] = 'SQL Querys: %d';

//###########################################################//

//---------------	Lista de jogadores	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Tens a certeza que pretendes remover?';
//###########################################################//

//---------------	Menu Esquerdo	------------------------//
$LNG['mu_flying_fleets'] = 'Frotas em Voo';
$LNG['mu_user_list'] = 'Lista de Jogadores';
$LNG['mu_planet_list'] = 'Lista de Planetas';
$LNG['mu_manual_points_update'] = 'Atualização de pontos manual';
$LNG['mu_chat'] = 'Configurações de Chat';
$LNG['mu_module'] = 'Módulos';
$LNG['mu_mod_update'] = 'Controlo de Versão do MOD';
$LNG['mu_game_info'] = 'Informação';
$LNG['mu_news'] = 'Notícias';
$LNG['mu_logs'] = 'Atividade de Administrador';
$LNG['mu_cronjob'] = 'Cronjobs';
$LNG['mu_bots'] = "Bots";
$LNG['mu_create_universe'] = "Criar Novo Universo";

$LNG['vt_error'] = 'Hashfile não está disponível! - Executar Atualização!';
$LNG['vt_fail'] = 'Arquivos Alterados';
$LNG['vt_info'] = 'Esta lista contém os arquivos que foram modificados e não corresponde ao original.<br>Se não mudaste mesmo o jogo, deves substituir os arquivos com os originais.';

$LNG['vt_head'] = 'Verificar os ficheiros do jogo';
$LNG['vt_filephp'] = 'Ficheiro PHP';
$LNG['vt_filetpl'] = 'Ficheiro Template';
$LNG['vt_filecss'] = 'Ficheiro CSS';
$LNG['vt_filejs'] = 'Ficheiro Java Script';
$LNG['vt_fileimg'] = 'Ficheiro de Imagens';
$LNG['vt_filehtaccess'] = 'Ficheiro HTACESS';
$LNG['vt_all'] = 'Todos os Ficheiros';
$LNG['vt_fileok'] = 'Ficheiro Ok';
$LNG['vt_filefail'] = 'Ficheiro Alterado';
$LNG['vt_filenew'] = 'Novo Ficheiro';
$LNG['vt_fileerror'] = 'Erro';
$LNG['vt_loadfile'] = 'Carregar lista de ficheiros';

//###########################################################//

$LNG['cc_cache_clear'] = 'Cache limpo. Todos os jogadores recarregam os ficheiros.';

//---------------	Reinicio de Universo	------------------------//
$LNG['re_reset_universe'] = 'Reiniciar o Universo';
$LNG['re_player_and_planets'] = 'Jogadores e Planetas';
$LNG['re_reset_player'] = 'Apagar todos os jogadores';
$LNG['re_reset_planets'] = 'Apagar todas as colónias';
$LNG['re_reset_universe_confirmation'] = 'Ao clicar em OK, a base de dados será toda limpa (Excepto tabelas). Ao fazer esta opção, não existe retorno, a não ser com um backup da base de dados!';
$LNG['re_defenses_and_ships'] = 'Naves e defesas';
$LNG['re_defenses'] = 'Reiniciar Defesas';
$LNG['re_ships'] = 'Reiniciar naves';
$LNG['re_reset_hangar'] = 'Reiniciar fila de naves e defesas';
$LNG['re_buldings'] = 'Edificios';
$LNG['re_buildings_pl'] = 'Reiniciar edifícios dos planetas';
$LNG['re_buildings_lu'] = 'Reiniciar edificios lunares';
$LNG['re_reset_buldings'] = 'Reiniciar fila de edifícios';
$LNG['re_inve_ofis'] = 'Pesquisa e Oficiais';
$LNG['re_ofici'] = 'Reiniciar oficiais';
$LNG['re_investigations'] = 'Reiniciar as Pesquisas';
$LNG['re_reset_invest'] = 'Reiniciar fila de pesquisas';
$LNG['re_resources'] = 'Recursos';
$LNG['re_resources_dark'] = 'Reiniciar matéria negra';
$LNG['re_resources_met_cry'] = 'Reiniciar todos os recursos (Metal/Cristal/Deutério)';
$LNG['re_general'] = 'Geral';
$LNG['re_reset_moons'] = 'Apagar todas as luas';
$LNG['re_reset_notes'] = 'Apagar TODAS Notas';
$LNG['re_reset_rw'] = 'Apagar TODOS Relatorios de Batalha';
$LNG['re_reset_buddies'] = 'Reiniciar a Lista de Amigos';
$LNG['re_reset_allys'] = 'Apagar TODAS as Alianças';
$LNG['re_reset_fleets'] = 'Apagar todas as frotas em voo';
$LNG['re_reset_errors'] = 'Reiniciar a Lista de Erros';
$LNG['re_reset_banned'] = 'Reiniciar os Bans';
$LNG['re_reset_messages'] = 'Apagar TODAS as Mensagens';
$LNG['re_reset_statpoints'] = 'Reiniciar as Estatisticas';
$LNG['re_reset_all'] = 'REINICIAR TODO O UNIVERSO';
$LNG['re_reset_excess'] = 'Opções reiniciadas com sucesso!';
//###########################################################//

//---------------	Informação das Contas	------------------------//
$LNG['ac_user_id_required'] = 'Tem de escolher um jogador!';
$LNG['ac_select_one_id'] = 'Escolha apenas um jogador!';
$LNG['ac_no_character'] = 'Letras não são aceites, apenas numeros!';
$LNG['ac_select_id_num'] = 'Escreve o ID manualmente (Opcional)';
$LNG['ac_select_username'] = 'Escolhe o Jogador';
$LNG['ac_username_doesnt'] = 'O jogador não existe!';
$LNG['ac_title'] = 'Detalhes de Conta';
$LNG['ac_title_entry'] = 'Detalhes ';
$LNG['ac_more'] = '(Mais)';
$LNG['ac_no_ally'] = 'Sem Aliança';
$LNG['ac_moon'] = 'Lua';
$LNG['ac_enter_user_id'] = 'Selecione o Jogador';
$LNG['ac_minimize_maximize'] = 'Minimizar/Maximizar';
$LNG['ac_account_data'] = 'Detalhes de Conta';
$LNG['ac_name'] = 'Nome';
$LNG['ac_checkip_title'] = 'Verificar IP';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Email Permanente';
$LNG['ac_auth_level'] = 'Rank';
$LNG['ac_on_vacation'] = 'De ferias?';
$LNG['ac_banned'] = 'Suspenso?';
$LNG['ac_alliance'] = 'Aliança';
$LNG['ac_reg_ip'] = 'Registo de IP';
$LNG['ac_last_ip'] = 'Ultimo IP';
$LNG['ac_home_planet_id'] = 'ID do Planeta Principal';
$LNG['ac_home_planet_coord'] = 'Coordenadas do Planeta Principal';
$LNG['ac_user_system'] = 'Sistema do Jogador';
$LNG['ac_detailed_planet_moon_info'] = 'Detalhes de planetas e luas';
$LNG['ac_id_names_coords'] = 'ID, Nome e Coordenadas';
$LNG['ac_coords'] = 'Coordenadas';
$LNG['ac_diameter'] = 'Diametro';
$LNG['ac_fields'] = 'Campos';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Pesquisa';
$LNG['ac_recent_destroyed_planets'] = 'Planetas destruidos recentemente';
$LNG['ac_no_moons'] = 'O jogador não tem luas';
$LNG['ac_total_points'] = 'Total: ';
$LNG['ac_points_count'] = 'Resultado | Conta';
$LNG['ac_ranking'] = 'Ranking';
$LNG['ac_see_ranking'] = 'Ver Estatisticas';
$LNG['ac_ally_ranking'] = 'Estatisticas da Aliança';
$LNG['ac_user_ranking'] = 'Estatisticas do Jogador';
$LNG['ac_register_time'] = 'Registado';
$LNG['ac_register_ally_time'] = 'Data de Crição';
$LNG['ac_act_time'] = 'Data da ultima atividade';
$LNG['ac_info_ally'] = 'Info da Aliança ';
$LNG['ac_leader'] = 'Lider';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'Nome Completo';
$LNG['ac_ext_text'] = 'Texto Externo';
$LNG['ac_int_text'] = 'Texto Interno';
$LNG['ac_sol_text'] = 'Texto da Aplicação';
$LNG['ac_image'] = 'Log da Aliança';
$LNG['ac_ally_web'] = 'Pacto';
$LNG['ac_total_members'] = 'Numero de Membros';
$LNG['ac_no_text_ext'] = 'A aliança não tem qualquer texto externo';
$LNG['ac_no_text_int'] = 'A aliança não tem qualquer texto interno';
$LNG['ac_no_text_sol'] = 'A aliança não tem qualquer exemplo para aplicação';
$LNG['ac_no_img'] = 'A aliança não tem um logotipo';
$LNG['ac_no_web'] = 'A aliança não tem um web site';
$LNG['ac_view_image'] = 'Ver imagem numa nova janela';
$LNG['ac_view_image2'] = 'Ver imagem';
$LNG['ac_view_text_ext'] = 'Mostrar texto externo';
$LNG['ac_view_text_int'] = 'Mostrar texto interno';
$LNG['ac_view_text_sol'] = 'Mostrar texto para aplicação';
$LNG['ac_moons_no'] = '<font color=red>(Nenhuma Lua)</font>';
$LNG['ac_urlnow'] = 'URL: ';
$LNG['ac_time_destroyed'] = 'Data de destruição total';
$LNG['ac_is_not_destroyed'] = '<font color=red>(Não existe qualquer planeta destruido recentemente)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(Nenhuma Aliança)</font>';
$LNG['ac_ali_text_11'] = 'Texto externo';
$LNG['ac_ali_text_22'] = 'Texto interno';
$LNG['ac_ali_text_33'] = 'Texto de aplicação';
$LNG['ac_ali_logo_11'] = 'Log da aliança';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Ver suspensão';
$LNG['ac_suspended_time'] = 'Suspendido';
$LNG['ac_suspended_longer'] = 'Até';
$LNG['ac_suspended_reason'] = 'Razão';
$LNG['ac_suspended_autor'] = 'Suspenso por';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>Mais que o trilião</th></tr><tr><th width=10%><font color=lime>T</font></th><th>Mais ou o mesmo que o trilião</th></tr><tr><th width=10%><font color=lime>B</font></th><th>Mais ou o mesmo que o bilião</th></tr><tr><th width=10%><font color=lime>M</font></th><th>Mais ou o mesmo que o milhão</th></tr><tr><th width=10%><font color=lime>K</font></th><th>Mais ou o mesmo que o milhar</th></tr></table>';
$LNG['ac_leyend'] = '[ Legenda ]';
$LNG['ac_no_rank_level'] = 'Não tem permisões suficientes para ver informações acerca deste jogador!';
//###########################################################//

//---------------	Pesquisa Avançada	------------------------//
$LNG['se_no_data'] = "Sem dados";
$LNG['se_intro'] = 'Palavra ou código de letras (opção)';
$LNG['se_users'] = 'Usuários';
$LNG['se_planets'] = 'Planetas';
$LNG['se_moons'] = 'Luas';
$LNG['se_allys'] = 'Aliança';
$LNG['se_suspended'] = 'Suspendido';
$LNG['se_vacations'] = 'Férias';
$LNG['se_authlevels'] = 'Administradores';
$LNG['se_inactives'] = 'Inativo';
$LNG['se_planets_act'] = 'Planetas ativos';
$LNG['se_type_typee'] = 'Tipo';
$LNG['se_type_all'] = 'Procura normal';
$LNG['se_type_exact'] = 'Procura exata';
$LNG['se_type_last'] = 'Começa com qualquer palavra ou letra';
$LNG['se_type_first'] = 'Acaba com qualquer palavra ou letra';
$LNG['se_search'] = 'Procurar';
$LNG['se_name'] = 'Nome';
$LNG['se_id_owner'] = 'Proprietário do ID';
$LNG['se_galaxy'] = 'Galáxia';
$LNG['se_system'] = 'Sistema';
$LNG['se_planet'] = 'Planeta';
$LNG['se_tag'] = 'TAG';
$LNG['se_email'] = 'E-mail';
$LNG['se_auth'] = 'Posição';
$LNG['se_activity'] = 'Ultima atividade';
$LNG['se_ban'] = 'Suspendido?';
$LNG['se_vacat'] = 'Férias?';
$LNG['se_ban_reason'] = 'Razão';
$LNG['se_ban_time'] = 'suspendido';
$LNG['se_ban_limit'] = 'Regresso';
$LNG['se_ban_author'] = 'Suspenso por';
$LNG['se_search_title'] = 'Pesquisa Avançada';
$LNG['se_order_list_now'] = 'Ordenar Procura';
$LNG['se_input_name'] = 'Nome';
$LNG['se_input_g'] = 'Galáxia';
$LNG['se_input_s'] = 'Sistema';
$LNG['se_input_p'] = 'Planeta';
$LNG['se_input_inacti'] = 'Inatividade';
$LNG['se_input_submit'] = 'Ordenar';
$LNG['se_input_authlevel'] = 'Autoridade';
$LNG['se_input_email'] = 'E-mail';
$LNG['se_input_time'] = 'Tempo';
$LNG['se_input_longer'] = 'Tempo';
$LNG['se_input_authlevel'] = 'Autoridade';
$LNG['se_input_prop'] = 'Dono';
$LNG['se_input_asc'] = 'Ascendente';
$LNG['se_input_desc'] = 'Descendente';
$LNG['se_input_activity'] = 'Atividade';
$LNG['se_input_register'] = 'Registo';
$LNG['se_input_members'] = 'No. Membros';
$LNG['se_input_members2'] = 'Membros';
$LNG['se_input_have_moon'] = 'Tem a lua?';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Então neste momento';
$LNG['se_input_inact'] = 'inativo/s';
$LNG['se_input_susss'] = 'Suspendido/s';
$LNG['se_input_admm'] = 'admin/en';
$LNG['se_input_allyy'] = 'aliança/s';
$LNG['se_input_planett'] = 'planeta/s';
$LNG['se_input_moonn'] = 'lua/s';
$LNG['se_input_userss'] = 'usuário/s';
$LNG['se_input_vacatii'] = 'usuário/s de férias';
$LNG['se_input_connect'] = ' usuários/s online';
$LNG['se_input_act_pla'] = ' Planeta/s ativo/s';
$LNG['se_filter_title'] = 'Filtrar';
$LNG['se_search_in'] = 'Para';
$LNG['online_users'] = 'Online';
$LNG['se_limit'] = 'Limite';
$LNG['se_pagees'] = 'Paginas';
$LNG['se_time_of_page'] = 'Pagina criada em ';
$LNG['se_expand'] = 'Expandir';
$LNG['se_contrac'] = 'Retrair';
$LNG['se__next'] = 'Seguinte';
$LNG['se__before'] = 'Anterior';
$LNG['se_search_info'] = 'Procurar';
$LNG['se_asc_desc'] = 'ASC / DESC';
$LNG['se_search_order'] = 'Ordenar';
$LNG['se_search_edit'] = 'Editar';
$LNG['se_delete_succes_p'] = 'Apagado com êxito';
$LNG['se_confirm_planet'] = 'O planeta escolhido será completamente apagado, mesmo sendo planeta principal ou colonia, queres continuar?. Nome do planeta:';

// Pesquisa na tabela de Utilizadores
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Nome';
$LNG['se_search_users_2'] = 'E-mail';
$LNG['se_search_users_3'] = 'Ultima atividade';
$LNG['se_search_users_4'] = 'Data de registo';
$LNG['se_search_users_5'] = 'Ultimo IP';
$LNG['se_search_users_6'] = 'Autoridade';
$LNG['se_search_users_7'] = 'Suspendido?';
$LNG['se_search_users_8'] = 'Férias?';

// Pesquisa na tabela de Planetas
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Nome';
$LNG['se_search_planets_2'] = "Dono";
$LNG['se_search_planets_3'] = "Ultima atividade";
$LNG['se_search_planets_4'] = "Galáxia";
$LNG['se_search_planets_5'] = "Sistema";
$LNG['se_search_planets_6'] = "Planeta";
$LNG['se_search_planets_7'] = "Tem Lua?";

// Pesquisa na tabela de Jogadores banidos
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Nome';
$LNG['se_search_banned_2'] = "Data de suspensão";
$LNG['se_search_banned_3'] = "Data de reativação";
$LNG['se_search_banned_4'] = "Razão";
$LNG['se_search_banned_5'] = "Autor";

// Pesquisa na tabela de Alianças
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Nome';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Administrador";
$LNG['se_search_alliance_4'] = "Data de criação";
$LNG['se_search_alliance_5'] = "Numero de membros";
//###########################################################//

//---------------	Criador	------------------------//
$LNG['new_creator_title'] = 'Criador';
$LNG['new_creator_title_u'] = 'Criar/Apagar Usários';
$LNG['new_creator_title_p'] = 'Criar/Apagar Planetas';
$LNG['new_creator_title_l'] = 'Criar/Apagar Luas';
$LNG['new_creator_coor'] = 'Cordenadas';
$LNG['new_creator_go_back'] = '[ Voltar ao menu ]';
$LNG['new_creator_refresh'] = '[ Atualizar ]';

//	Usários
$LNG['new_title'] = 'Criar novo jogador';
$LNG['new_user_success'] = 'Jogador criado com sucesso!';
$LNG['new_add_user'] = 'Adicionar novos jogadores';
$LNG['new_range'] = 'Rank';
$LNG['new_coord'] = 'Coordenadas';
$LNG['new_email'] = 'E-Mail';
$LNG['new_pass'] = 'Palavra-passe';
$LNG['new_name'] = 'Nome';

//	Planetas
$LNG['po_galaxy'] = 'Galáxia';
$LNG['po_system'] = 'Sistema';
$LNG['po_planet'] = 'Planetas';
$LNG['po_colony'] = 'Colónia';
$LNG['po_fields_max'] = 'Campos';
$LNG['po_coor_1'] = 'Coordenadas';
$LNG['po_add_planet'] = 'Adicionar Colónia';
$LNG['po_name_planet'] = 'Nome do Planeta';
$LNG['po_complete_all'] = 'Dados inválidos ou existentes!';
$LNG['po_complete_all2'] = 'Erro nas coordenadas!';
$LNG['po_complete_succes'] = 'Planeta criado com sucesso';

//	Luas
$LNG['po_add_moon'] = 'Adicionar lua';
//###########################################################//

// Suporte

$LNG['sp_admin_answer'] = 'Resposta de %s a %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Resposta ao teu ticket #%d';
$LNG['sp_answer_message'] = 'Tens uma resposta ao teu ticket numero: #%d!';
$LNG['sp_admin_closed'] = 'O %s fechou o Ticket a %s';
$LNG['sp_admin_open'] = 'O %s reabriu o Ticket a %s';

// Editor Rápido

$LNG['qe_id'] = 'ID';
$LNG['qe_input'] = 'Editar';
$LNG['qe_info'] = 'Informação';


//----------------------------------------------------------------------------//
// Facebook App
$LNG['fb_settings'] = 'Configurações da conexão pelo Facebook';
$LNG['fb_active'] = 'Facebook Connect ativo?';
$LNG['fb_api_key'] = 'Chave do Facebook API';
$LNG['fb_secrectkey'] = 'Chave do Facebook Secret';
$LNG['fb_info'] = 'Com o Facebook Connect os usuários podem que estão conectados ao Facebook, com o meu log in, clique ou registre-se. <br><br>Para usar este sistema, deves ser registrado com Faceebok. Além disso, você deve criar um aplicativo. Registar <a href="%s" target="_blank">%s</a> Como conectar URL tens de ativar o sistema e por as duas chaves.<br><br><font color="red">Para o envio de E-Mails deves ter o sistema de envio ativo! (SMTP Settings)</font>';
$LNG['fb_curl_yes'] = '<span style="color:green">O cURL esta instalado no Servidor!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">Extenção cURL não esta instalado!, o FaceBook requer que você instale para que ele funcione!</span>';

//----------------------------------------------------------------------------//
//GameModule.php

$LNG['modul_0'] = 'Aliança';
$LNG['modul_2'] = 'Construção - Edifícios';
$LNG['modul_3'] = 'Construção - Pesquisas';
$LNG['modul_4'] = 'Construção - Frotas';
$LNG['modul_5'] = 'Construção - Defesas';
$LNG['modul_6'] = 'Lista de Amigos';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'Banco de matéria negra';
$LNG['modul_9'] = 'Frota';
$LNG['modul_10'] = 'Frota - Eventos';
$LNG['modul_11'] = 'Galáxia';
$LNG['modul_12'] = 'Hall da Fama';
$LNG['modul_13'] = 'Mercador';
$LNG['modul_14'] = 'Info';
$LNG['modul_15'] = 'Imperio';
$LNG['modul_42'] = 'Missão - Ataque de Aliança';
$LNG['modul_32'] = 'Missão - Reciclar';
$LNG['modul_1'] = 'Missão - Atacar';
$LNG['modul_31'] = 'Missão - Exploração de matéria negra';
$LNG['modul_30'] = 'Missão - Exploração';
$LNG['modul_33'] = 'Missão - Manter posições';
$LNG['modul_35'] = 'Missão - Colonização';
$LNG['modul_24'] = 'Missão - Espiar';
$LNG['modul_36'] = 'Missão - Estacionar';
$LNG['modul_34'] = 'Missão - Transporte';
$LNG['modul_29'] = 'Missão - Destruir';
$LNG['modul_16'] = 'Mensagens';
$LNG['modul_17'] = 'Notas';
$LNG['modul_18'] = 'Oficiais';
$LNG['modul_19'] = 'Phalanx';
$LNG['modul_20'] = 'Página de jogador';
$LNG['modul_21'] = 'Banidos';
$LNG['modul_22'] = 'Recordes';
$LNG['modul_23'] = 'Recursos';
$LNG['modul_25'] = 'Estatísticas';
$LNG['modul_37'] = 'Banner';
$LNG['modul_26'] = 'Procura';
$LNG['modul_27'] = 'Sistema de Suporte';
$LNG['modul_28'] = 'Tecnologias';
$LNG['modul_38'] = 'Mercador de Frotas';
$LNG['modul_39'] = 'Simulador de batalha';
$LNG['modul_40'] = 'Ataque de mísseis';
$LNG['modul_41'] = 'Atalhos de frota';
$LNG['modul_45'] = "Fórum";
$LNG['mod_module'] = 'Módulos';
$LNG['mod_info'] = 'Modulos no Jogo';
$LNG['mod_active'] = 'Ativo';
$LNG['mod_deactive'] = 'Inativo';
$LNG['mod_change_active'] = 'Ativado';
$LNG['mod_change_deactive'] = 'Desativado';

// Noticias

$LNG['nws_news'] = 'Notícias';
$LNG['nws_head_create'] = 'Criar nova notícia';
$LNG['nws_head_edit'] = 'Editar a notícia %s';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Título';
$LNG['nws_date'] = 'Data';
$LNG['nws_from'] = 'de';
$LNG['nws_del'] = 'Apagar';
$LNG['nws_confirm'] = 'Tem certeza que deseja remover a %s mensagem?';
$LNG['nws_create'] = 'Criar notícia';
$LNG['nws_total'] = 'Total %d noticias Disponiveis';
$LNG['nws_content'] = 'Conteúdo';

// Controlo de MOD's

$LNG['mvc_title'] = 'Titulo';
$LNG['mvc_author'] = 'Autor';
$LNG['mvc_version'] = 'Versão';
$LNG['mvc_link'] = 'Link';
$LNG['mvc_update_yes'] = 'Uma atualização esta disponivel!';
$LNG['mvc_update_no'] = 'Ultima versão instalada!';
$LNG['mvc_update_version'] = 'Versão Atual';
$LNG['mvc_update_date'] = 'Lançado';
$LNG['mvc_announcement'] = 'Anuncio';
$LNG['mvc_download'] = 'Download';
$LNG['mvc_desc'] = 'Descrição';

// Página de Universo
$LNG['uvs_id'] = 'ID do Universo';
$LNG['uvs_name'] = 'Nome';
$LNG['uvs_speeds'] = 'Factores de Velocidade (J/F/R/E)'; // (Game/Fleet/Resource/Expedition)
$LNG['uvs_speeds_full'] = 'Factores de Velocidade (Jogo/Fleet/Recursos/Expedição)';
$LNG['uvs_players'] = 'Jogadores';
$LNG['uvs_inactive'] = 'Inactivo';
$LNG['uvs_open'] = 'Estado';
$LNG['uvs_export'] = 'Exportar';
$LNG['uvs_delete'] = 'Excluir';
$LNG['uvs_actions'] = 'Ações';
$LNG['uvs_on'] = 'Aberto';
$LNG['uvs_off'] = 'Fechado';
$LNG['uvs_new'] = 'Adicionar universo';
$LNG['uvs_planets'] = 'Planetas';
$LNG['uvs_upload'] = 'Upload';
$LNG['uvs_error'] = 'Falha ao importar o arquivo';

// Página de actualização
$LNG['up_weiter'] = 'Seguinte';
$LNG['up_kein_update'] = 'Não existe nova actualização';
$LNG['up_ok_update'] = 'Actualizado';
$LNG['up_error_update'] = 'Erro - Não é possível fazer o upload do ficheiro';
$LNG['up_delete_file'] = 'Removido com sucesso';
$LNG['up_error_delete_file'] = 'Erro - Não foi possivel excluir o ficheiro';
$LNG['up_update_ok_rev'] = 'Atualizado até à revisão: ';
$LNG['up_download_patch_files'] = 'Download do Patch';
$LNG['up_aktuelle_updates'] = 'Atualizações Atuais';
$LNG['up_momentane_version'] = 'Versão atual';
$LNG['up_alte_updates'] = 'Atualizações antigas';
$LNG['up_revision'] = 'Revisão ';
$LNG['up_add'] = 'Adicionado em:';
$LNG['up_edit'] = 'Editado em:';
$LNG['up_del'] = 'Apagado em:';
$LNG['up_submit'] = 'Enviar';
$LNG['up_version'] = 'Versão';
$LNG['up_chmod_error'] = "Não existe permissão para os ficheiros:\n\n";
$LNG['up_need_curl'] = 'Erro: O CURL não está presente.<br />A atualização do ultimateXnova requer cURL para executar download dos ficheiros.';
$LNG['up_no_xml_ext'] = 'Erro: XML Parser não está presente.<br />A atualização do ultimateXnova requer XML Parser para processar os ficheiros presentes.';
$LNG['up_offline'] = 'Atualização do servidor indisponivel';

// Página de chat
$LNG['ch_socket_chatid_info'] = 'Esse IP pode ser usado para distinguir as definições de chat, use o mesmo socket do servidor.';
$LNG['ch_socket_port_info'] = 'Porta socket do servidor.';
$LNG['ch_socket_ip_info'] = 'O endereço IP do servidor socket usado para se conectar ao servidor para enviar mensagens de atualização.';
$LNG['ch_socket_host_info'] = 'Hostname socket servidor usado para se conectar ao lado do cliente (o nome do servidor é usado, se é definido NULL).';
$LNG['ch_socket_chatid'] = 'Socket ID Chat';
$LNG['ch_socket_port'] = 'Porta Socket';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Socket Host';
$LNG['ch_socket_active'] = 'Socket incluído?';
$LNG['ch_socket'] = 'Socket do Servidor Presente';
$LNG['ch_closed'] = 'Desativar o chat';
$LNG['ch_allowchan'] = 'Permitir os canais privados';
$LNG['ch_allowmes'] = 'Permitir mensagens privadas';
$LNG['ch_allowcelmes'] = 'Permitir apagar as suas mensagens';
$LNG['ch_logmessage'] = 'Incluir as mensagens de log';
$LNG['ch_nickchange'] = 'Permitir alterar apelido';
$LNG['ch_botname'] = 'Bot';
$LNG['ch_channelname'] = 'Nome do canal padrão';

// Página de Actividade
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Nome do Usuário';
$LNG['ap_datum'] = 'Data';
$LNG['ap_email'] = 'Email';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Ativar';
$LNG['ap_status'] = 'Estado';
$LNG['ap_del'] = 'Excluir';
$LNG['ap_sicher'] = 'Tens a certeza de';
$LNG['ap_entfernen'] = 'deseja remover';
$LNG['ap_insgesamt'] = 'Geral';
$LNG['ap_nicht_aktivierte'] = 'Não foi ativado pelo usuário';
$LNG['ap_nicht_aktivierte_user'] = 'Usuário não ativado';

// Página de Multi IP
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Jogador';
$LNG['mip_known'] = 'Aprovado?';

// LOG de Administrador
$LNG['log_log'] = 'Log';
$LNG['log_menu'] = 'Menu de Log';
$LNG['log_admin'] = 'Administrador';
$LNG['log_time'] = 'Data';
$LNG['log_target_user'] = 'Alterar Jogadores';
$LNG['log_target_planet'] = 'Alterar Planeta';
$LNG['log_target_universe'] = 'Alterar Universo';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Ver';
$LNG['log_info'] = 'Informação';
$LNG['log_element'] = 'Elemento';
$LNG['log_old'] = 'Antes';
$LNG['log_new'] = 'Depois';
$LNG['log_player'] = 'Jogador editado';
$LNG['log_planet'] = 'Planeta editado';
$LNG['log_settings'] = 'Opções editadas';
$LNG['log_cat'] = 'Escolha uma categoria de registro:';
$LNG['log_no_data'] = 'Não há dados disponíveis no log!';
$LNG['log_ssettings'] = 'Configuração do servidor';
$LNG['log_usettings'] = 'Configuração de Universo';
$LNG['log_statsettings'] = 'Opções de estatísticas';
$LNG['log_chatsettings'] = 'Opções de Chat';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Universo';
$LNG['log_present'] = 'Distribuidos';

// Giveaway
$LNG['ga_success'] = 'Sucesso!';
$LNG['ga_selectplanettype'] = 'Seleciona pelo menos um tipo de planeta!';
$LNG['ga_definetarget'] = 'Definir Alvo';
$LNG['ga_planettypes'] = 'Tipo de Planeta';
$LNG['ga_homecoordinates'] = 'Apenas Planeta Principal';
$LNG['ga_no_inactives'] = 'Apenas jogadores ATIVOS<br>Não será oferecido aos jogadores inativos';

// Old SupportTicket Keys

$LNG['supp_header'] = 'Sistema de Suporte';
$LNG['supp_header_g'] = 'Tickets fechado';
$LNG['ticket_id'] = '#ID de Suporte';
$LNG['subject'] = 'Assunto';
$LNG['status'] = 'Estado';
$LNG['ticket_posted'] = 'Ticket de';
$LNG['ticket_new'] = 'Novo Ticket';
$LNG['input_text'] = 'Descrição:';
$LNG['answer_new'] = 'Deixar resposta:';
$LNG['text'] = 'Detalhes';
$LNG['message_a'] = 'Estado da mensagem:';
$LNG['sendit_a'] = 'O envio da mensagem foi inserido.';
$LNG['message_t'] = 'Estado dos Ticket:';
$LNG['supp_send'] = 'Enviar';
$LNG['sendit_t'] = 'O Ticket foi enviado.';
$LNG['close_t'] = 'O Ticket foi fechado.';
$LNG['sendit_error'] = 'Erro:';
$LNG['sendit_error_msg'] = 'Esqueceste de inserir algo!';
$LNG['supp_admin_system'] = 'Painel de Administração de Suporte';
$LNG['close_ticket'] = 'Ticket Fechado';
$LNG['open_ticket'] = 'Ticket Aberto';
$LNG['player'] = 'Jogador';
$LNG['supp_ticket_close'] = 'Ticket fechado';
$LNG['supp_close'] = 'Fechado';
$LNG['supp_open'] = 'Aberto';
$LNG['supp_admin_answer'] = 'Resposta do Administrador';
$LNG['supp_player_write'] = '%s escrito em %s';
$LNG['supp_player_answer'] = 'Resposta de Jogador';

//Cronjobs
$LNG['cronName_referral'] = 'Referral Bonus';
$LNG['cronName_statistic'] = 'Estatísticas';
$LNG['cronName_daily'] = 'Tarefas diárias';
$LNG['cronName_cleaner'] = 'Excluir dados antigos';
$LNG['cronName_inactive'] = 'Excluir inativo';
$LNG['cronName_tracking'] = 'Estatísticas Globais';
$LNG['cronName_databasedump'] = 'Backup de Base de Dados';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Nome';
$LNG['cronjob_min'] = 'Minuto';
$LNG['cronjob_hours'] = 'Hora';
$LNG['cronjob_dom'] = 'Dia';
$LNG['cronjob_month'] = 'Mês';
$LNG['cronjob_dow'] = 'Dia da semana';
$LNG['cronjob_class'] = 'Tarefa';
$LNG['cronjob_nextTime'] = 'Da próxima vez';
$LNG['cronjob_inActive'] = 'Ativo';
$LNG['cronjob_lock'] = 'Bloqueado';
$LNG['cronjob_edit'] = 'Editar';
$LNG['cronjob_delete'] = 'Excluir';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Criar cronjob';

$LNG['cronjob_desc'] = 'Aqui segue a entrada dos tempos para as Cronjobs. As condições são conectados e, o que significa que o cronjob será executado somente se todas as condições existirem.';
$LNG['cronjob_desc_name'] = 'Nome livremente selecionável para identificar as tarefas agendadas (Cronjobs).';
$LNG['cronjob_desc_class'] = 'Entrada da classe a ser invocado. "Includes/classes/cronjobs/foo.class.php" "foo" deve ser inserido.';

$LNG['cronjob_error_name'] = 'Sem nome escolhido!';
$LNG['cronjob_error_min'] = 'Sem minutos escolhido!';
$LNG['cronjob_error_hours'] = 'Sem horas escolhido!';
$LNG['cronjob_error_month'] = 'Sem meses escolhido!';
$LNG['cronjob_error_dow'] = 'Sem dia de semana escolhido!';
$LNG['cronjob_error_dom'] = 'Sem dias escolhido!';
$LNG['cronjob_error_class'] = 'Dem classe escolhido!';
$LNG['cronjob_error_filenotfound'] = 'O arquivo especificado não foi encontrado: ';
$LNG['cronjob_selectall'] = 'Todos';

$LNG['cronjob_lock'] = 'Fechado';
$LNG['cronjob_is_lock'] = 'Sim';
$LNG['cronjob_is_unlock'] = 'Não';

$LNG['cronjob_inactive'] = 'Yes';
$LNG['cronjob_active'] = 'No';

// SQL-Dumper
$LNG['du_header'] = 'Backup de Base de Dados';
$LNG['du_submit'] = 'Submeter';
$LNG['du_select_all_tables'] = 'Todas as tabelas';
$LNG['du_choose_tables'] = 'Selecionar tabelas';
$LNG['du_success'] = 'Backup criado com sucesso! Ficheiros: %s';
$LNG['du_not_tables_selected'] = 'Não selecionaste tabelas para fazer backup!';

$LNG['theme_orange'] = 'Laranja';
$LNG['theme_amber'] = 'Âmbar';
$LNG['theme_red'] = 'Vermelho';
$LNG['theme_pink'] = 'Rosa';
$LNG['theme_violet'] = 'Violeta';
$LNG['theme_blue'] = 'Azul';
$LNG['theme_cyan'] = 'Ciano';
$LNG['theme_teal'] = 'Turquesa';
$LNG['theme_green'] = 'Verde';
$LNG['theme_lime'] = 'Lima';
$LNG['theme_adm_menu'] = 'Design e cores';
$LNG['theme_adm_title'] = 'Design e cores';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Cor principal';
$LNG['theme_adm_custom'] = 'Cor personalizada (seletor)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Jogadores';
$LNG['theme_adm_user_choice'] = 'Os jogadores podem escolher a sua cor nas opções';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Repor as cores próprias de todos os jogadores';
$LNG['bot_lang_title'] = 'Idiomas dos bots';
$LNG['bot_lang_intro'] = 'Quantos bots escrevem em cada idioma. Os valores são pesos (não têm de somar 100). Cada bot mantém o seu idioma; os novos são distribuídos por estas proporções. Mais idiomas: adiciona uma pasta includes/data/bots/<language> com textos próprios.';
$LNG['bot_lang_now'] = '%d bots';
$LNG['bot_lang_redistribute'] = 'Voltar a distribuir os idiomas de todos os bots por estas proporções';
$LNG['bot_voice_intro'] = 'Cada bot tem também um estilo de escrita fixo (carácter): descontraído, com emojis, correto, lacónico, barulhento, com gralhas ou a misturar alemão e inglês. Aplica-se ao chat, mensagens privadas e respostas a candidaturas.';
$LNG['bot_col_voice'] = 'Estilo de escrita';
$LNG['bot_lang_de'] = 'Alemão';
$LNG['bot_lang_en'] = 'Inglês';
$LNG['bot_lang_es'] = 'Espanhol';
$LNG['bot_voice_casual'] = 'descontraído';
$LNG['bot_voice_emoji'] = 'emojis';
$LNG['bot_voice_proper'] = 'correto';
$LNG['bot_voice_terse'] = 'lacónico';
$LNG['bot_voice_loud'] = 'barulhento';
$LNG['bot_voice_typos'] = 'gralhas';
$LNG['bot_voice_denglish'] = 'denglish';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menu and the game; admins can still open them.';
$LNG['mod_search'] = 'Procurar módulos …';
$LNG['mod_only_off'] = 'só desativados';
$LNG['mod_group_economy'] = 'Economia e construção';
$LNG['mod_group_military'] = 'Frota e militar';
$LNG['mod_group_community'] = 'Comunidade e comunicação';
$LNG['mod_group_bots'] = 'Bots';
$LNG['mod_group_login'] = 'Página inicial e acesso';
$LNG['mod_group_system'] = 'Servidor';
$LNG['mod_group_premium'] = 'Extensões premium';
$LNG['mod_premium_hint'] = 'Fornecido como pacote premium na pasta premium/';
$LNG['mod_not_installed'] = 'pacote premium não instalado';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Bots';
$LNG['modul_66'] = 'Conversas de bots no chat';
$LNG['modul_67'] = 'Ponte Discord';
$LNG['modul_68'] = 'Cópias automáticas';
$LNG['modul_69'] = 'Acesso com GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Acesso em dois passos';
$LNG['modul_71'] = 'Cor própria para jogadores';
$LNG['modul_72'] = 'Mensagens de bots (combates, candidaturas)';
$LNG['theme_adm_bg'] = 'Imagem de fundo';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'A condizer com a cor';
$LNG['theme_adm_bg_custom'] = 'Imagem própria';
$LNG['theme_adm_bg_upload'] = 'Carrega a tua imagem';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG ou WebP, pelo menos 640×360, no máximo %d MB. Ideal: 1920×1080 ou maior.';
$LNG['theme_adm_upload_failed'] = 'Não foi possível usar a imagem: só JPG, PNG ou WebP, pelo menos 640×360 píxeis e no máximo %d MB.';
$LNG['theme_bg_mars'] = 'Marte';
$LNG['theme_bg_light_green'] = 'Desfiladeiro verde';
$LNG['theme_bg_intense_blue'] = 'Noite azul';
$LNG['theme_bg_dark_blue'] = 'Nebulosa';
$LNG['theme_bg_mountains'] = 'Montanhas';
$LNG['theme_bg_orbit'] = 'Órbita';
$LNG['theme_bg_supernova'] = 'Supernova';
$LNG['theme_bg_spaceport'] = 'Porto espacial';
$LNG['adm_zone_uni'] = 'Universo';
$LNG['adm_zone_global'] = 'Servidor · todos os universos';
$LNG['adm_scope_uni'] = 'Aplica-se a: %s';
$LNG['adm_scope_global'] = 'Aplica-se a: todos os universos';
$LNG['adm_tag_global'] = 'aplica-se a todos os universos';
$LNG['modul_73'] = 'Multiverso (uma conta, vários universos)';
$LNG['mod_core'] = 'Padrão';
$LNG['mod_core_hint'] = 'Módulo padrão: parte do jogo, sempre ativo';
$LNG['mod_all_unis'] = 'aplicar a todos os universos';
$LNG['bot_talk'] = 'Loquacidade no chat';
$LNG['bot_talk_levels'] = 'Calados|Raramente|De vez em quando|Normal|Faladores|Tagarelas';
$LNG['mod_bundle_build'] = 'Construção';
$LNG['mod_bundle_trade'] = 'Comércio e oficiais';
$LNG['mod_bundle_missions'] = 'Missões';
$LNG['mod_bundle_fleetview'] = 'Vista da frota e alerta';
$LNG['mod_bundle_sims'] = 'Simuladores';
$LNG['mod_bundle_rankings'] = 'Classificações';
$LNG['mod_bundle_help'] = 'Ajuda e info';
$LNG['mod_bundle_bots'] = 'Bots';
$LNG['mod_bundle_loginpages'] = 'Páginas de acesso';
$LNG['mod_bundle_signin'] = 'Acesso e segurança';

// ---- translations added 2026-12 ----
$LNG['es_factors'] = 'Fatores';
$LNG['es_factor_resources'] = 'Fator de quantos recursos o jogador recebe (1 = padrão, 2 = o dobro, 0.5 = metade)';
$LNG['es_factor_ships'] = 'Fator de quantas naves o jogador recebe (1 = padrão, 2 = o dobro, 0.5 = metade)';
$LNG['es_probabilities'] = 'Probabilidades';
$LNG['es_chances_percent_resources'] = 'Recursos';
$LNG['es_chances_percent_darkmatter'] = 'Matéria negra';
$LNG['es_chances_percent_ships'] = 'Naves';
$LNG['es_chances_percent_pirates'] = 'Piratas';
$LNG['es_darkmatter_yield'] = 'Rendimento de Matéria Negra';
$LNG['ad_infos_title'] = 'Informações';
$LNG['ad_infos_copy'] = 'Copiar para relatório de erro';
$LNG['ad_infos_copied'] = 'Copiado';
$LNG['ad_infos_ext'] = 'Extensões';
$LNG['ml_deleted'] = 'Mensagem excluída';
$LNG['se_storage_producion_speed'] = 'Multiplicador de armazenamento de recursos';
$LNG['se_messages'] = 'Mensagens';
$LNG['se_message_delete_behavior'] = 'Comportamento ao excluir mensagens';
$LNG['se_message_delete_behavior_0'] = 'Excluir mensagens imediatamente';
$LNG['se_message_delete_behavior_1'] = 'Excluir mensagens após algum tempo';
$LNG['se_message_delete_days'] = 'Remover as mensagens apagadas após';
$LNG['se_daily_bonus_dm'] = 'Bónus diário (0 = desligado)';
$LNG['se_daily_bonus_streak_dm'] = 'Bónus diário: extra por dia seguido';
$LNG['se_daily_bonus_streak_max'] = 'Bónus diário: a sequência conta até ao dia';
$LNG['se_disclaimerName'] = 'Nome / empresa (com forma jurídica)';
$LNG['se_disclaimerResponsible'] = 'Responsável nos termos do § 18 (2) MStV (nome e endereço, vazio = como acima)';
$LNG['se_disclaimerRegister'] = 'Registro comercial (tribunal e número, se houver)';
$LNG['se_disclaimerVat'] = 'Número de IVA (se houver)';
$LNG['an_menu'] = 'Estatísticas e visitantes';
$LNG['an_title'] = 'Estatísticas e visitantes';
$LNG['an_range'] = 'Período';
$LNG['an_days'] = 'dias';
$LNG['an_visitors_today'] = 'Visitantes hoje';
$LNG['an_visitors_range'] = 'Visitantes no período';
$LNG['an_mobile_share'] = 'Participação móvel';
$LNG['an_online_now'] = 'Online (15 min)';
$LNG['an_dau'] = 'Jogadores ativos hoje';
$LNG['an_wau'] = 'Ativos em 7 dias';
$LNG['an_mau'] = 'Ativos em 30 dias';
$LNG['an_regs_range'] = 'Registros';
$LNG['an_active_share'] = 'Jogadores ativos (30 dias)';
$LNG['an_chart_visits'] = 'Visitas às páginas públicas';
$LNG['an_chart_players'] = 'Atividade dos jogadores';
$LNG['an_uniques'] = 'Visitantes';
$LNG['an_views'] = 'Visualizações';
$LNG['an_active'] = 'Jogadores ativos';
$LNG['an_regs'] = 'Registros';
$LNG['an_top'] = 'Jogadores mais ativos';
$LNG['an_player'] = 'Jogador';
$LNG['an_days_active'] = 'Dias ativos';
$LNG['an_points'] = 'Pontos';
$LNG['an_last'] = 'Último acesso';
$LNG['an_weekdays'] = 'Atividade por dia da semana';
$LNG['an_pages'] = 'Páginas';
$LNG['an_page'] = 'Página';
$LNG['an_refs'] = 'Origens';
$LNG['an_source'] = 'Origem';
$LNG['an_empty'] = 'Ainda não há dados neste período.';
$LNG['an_no_refs'] = 'Ainda não há visitantes de outros sites.';
$LNG['an_privacy'] = 'Sem cookies e sem endereços IP armazenados. Bots não são contados.';
$LNG['an_page_index'] = 'Página inicial';
$LNG['an_page_register'] = 'Registro';
$LNG['an_page_news'] = 'Notícias';
$LNG['an_page_rules'] = 'Regras';
$LNG['an_page_battleHall'] = 'Hall da Fama';
$LNG['an_page_disclaimer'] = 'Aviso legal';
$LNG['an_page_privacy'] = 'Privacidade';
$LNG['adm_unis_title'] = 'Universos';
$LNG['adm_unis_saved'] = 'Nomes salvos.';
$LNG['adm_unis_name'] = 'Nome';
$LNG['adm_unis_players'] = 'Jogadores';
$LNG['adm_unis_active'] = 'Ativos (7 dias)';
$LNG['adm_unis_state'] = 'Estado';
$LNG['adm_unis_open'] = 'Aberto';
$LNG['adm_unis_closed'] = 'Fechado';
$LNG['adm_unis_main'] = 'Universo principal';
$LNG['adm_unis_settings'] = 'Configurações';
$LNG['adm_unis_save'] = 'Salvar nomes';
$LNG['adm_unis_create_q'] = 'Criar mesmo um novo universo?';
$LNG['se_search_all'] = 'Todos os campos';
$LNG['se_search_placeholder'] = 'Nome, e-mail, ID ou IP …';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Missão - COMÉRCIO';
$LNG['modul_46'] = 'Missão - TRANSFERÊNCIA';
$LNG['modul_47'] = 'Informações do servidor';
$LNG['modul_48'] = 'Alerta de ataque';
$LNG['modul_49'] = 'Realocar';
$LNG['modul_50'] = 'Expedição automática';
$LNG['modul_51'] = 'Coletar minas';
$LNG['modul_52'] = 'Simulador de voo';
$LNG['modul_53'] = 'Alterações';
$LNG['modul_54'] = 'Login - Notícias';
$LNG['modul_55'] = 'Login - Capturas de tela';
$LNG['modul_56'] = 'Login - Lista de banidos';
$LNG['modul_57'] = 'Login - Hall da Fama';
$LNG['modul_58'] = 'Login - Aviso legal';
$LNG['modul_59'] = 'Autenticação - Google';
$LNG['modul_60'] = 'Autenticação - Discord';
$LNG['modul_61'] = 'Página de perguntas';
$LNG['modul_62'] = 'Seletor de planeta';
$LNG['modul_63'] = 'Encontrar destroços';
$LNG['modul_64'] = 'Mercado';
$LNG['theme_adm_login'] = 'Login e página inicial';
$LNG['theme_adm_login_same'] = 'Mesma cor do universo';
$LNG['theme_adm_bg_3d'] = 'Espaço 3D';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Jogador controlado pelo computador';
$LNG['se_bot_count'] = '(%d deles bots)';
$LNG['bot_col_stance'] = 'Postura';
$LNG['bot_stance_aggressive'] = 'Agressivo';
$LNG['bot_stance_neutral'] = 'Neutro';
$LNG['bot_stance_passive'] = 'Passivo';
$LNG['nws_scope'] = 'Visibilidade';
$LNG['nws_scope_both'] = 'Público e no jogo';
$LNG['nws_scope_public'] = 'Público';
$LNG['nws_scope_ingame'] = 'No jogo';
$LNG['nws_style'] = 'Design';
$LNG['nws_style_default'] = 'Padrão';
$LNG['nws_style_info'] = 'Info';
$LNG['nws_style_warn'] = 'Aviso';
$LNG['nws_style_alert'] = 'Alerta';
$LNG['nws_on_login'] = 'Mostrar na página de login';
$LNG['news_cat_general'] = 'Geral';
$LNG['news_cat_update'] = 'Atualização';
$LNG['news_cat_event'] = 'Evento';
$LNG['news_cat_maintenance'] = 'Manutenção';
$LNG['news_cat_community'] = 'Comunidade';
$LNG['nws_category'] = 'Categoria';
$LNG['nws_lang_add'] = 'Adicionar idioma';
$LNG['nws_lang_base'] = 'Idioma principal';
$LNG['nws_ed_bold'] = 'Negrito';
$LNG['nws_ed_italic'] = 'Itálico';
$LNG['nws_ed_underline'] = 'Sublinhado';
$LNG['nws_ed_strike'] = 'Tachado';
$LNG['nws_ed_heading'] = 'Título';
$LNG['nws_ed_paragraph'] = 'Parágrafo';
$LNG['nws_ed_ul'] = 'Lista com marcadores';
$LNG['nws_ed_ol'] = 'Lista numerada';
$LNG['nws_ed_quote'] = 'Citação';
$LNG['nws_ed_link'] = 'Inserir link';
$LNG['nws_ed_unlink'] = 'Remover link';
$LNG['nws_ed_clear'] = 'Limpar formatação';
$LNG['nws_ed_url'] = 'Endereço do link';

$LNG['pa_password'] = 'Palavra-passe';
$LNG['pa_log_password'] = 'Palavra-passe';
$LNG['pa_delete'] = 'Eliminar';
$LNG['pa_saved'] = 'Guardado.';
$LNG['pa_twofa'] = 'Dois fatores por e-mail';
$LNG['pa_l_settings'] = 'Opções';
$LNG['pa_message'] = 'Mensagem';
$LNG['pa_player'] = 'Jogador';
$LNG['pa_reason'] = 'Motivo';
$LNG['pa_log_reason'] = 'Motivo';
$LNG['pa_f_bots'] = 'Bots';
$LNG['pa_s_galaxy'] = 'Galáxia';
$LNG['pa_name'] = 'Nome';
$LNG['pa_log_username'] = 'Nome';
$LNG['pa_log_name'] = 'Nome';
$LNG['pa_log_ally_name'] = 'Nome';
$LNG['pa_alliance'] = 'Aliança';
$LNG['pa_points'] = 'Pontos';
$LNG['pa_f_online'] = 'Online';
$LNG['pa_f_players'] = 'Jogadores';
$LNG['pa_l_player'] = 'Jogadores';
$LNG['adm_grp_uni'] = 'Universo';
$LNG['pa_no_right'] = 'Não tens permissão para isto.';
$LNG['pa_expired'] = 'O formulário expirou. Recarrega a página.';
$LNG['pa_sent'] = 'Mensagem enviada.';
$LNG['pa_created'] = 'Criado.';
$LNG['pa_deleted'] = '%s foi eliminado.';
$LNG['pa_signed_out'] = 'Sessão terminada em todo o lado.';
$LNG['pa_sure'] = 'Eliminar mesmo?';
$LNG['pa_ago_now'] = 'agora mesmo';
$LNG['pa_ago_min'] = '%d minutos';
$LNG['pa_ago_hour'] = '%d horas';
$LNG['pa_ago_day'] = '%d dias';
$LNG['pa_sender'] = 'Remetente';
$LNG['pa_recipient'] = 'Destinatário';
$LNG['pa_ago_min1'] = '1 minuto';
$LNG['pa_ago_hour1'] = '1 hora';
$LNG['pa_ago_day1'] = '1 dia';
$LNG['pa_forever'] = 'Permanente';
$LNG['pa_nav_everywhere'] = 'Todos os universos';
$LNG['pa_f_several'] = 'Em vários universos';
$LNG['pa_nav_multi'] = 'Mesmo IP';
$LNG['pa_same_ip'] = 'Mesmo IP';
$LNG['pa_nav_pending'] = 'Registos pendentes';
$LNG['pa_nav_create'] = 'Criar';
$LNG['pa_create'] = 'Criar';
$LNG['pa_nav_alliances'] = 'Alianças';
$LNG['pa_l_alliance'] = 'Alianças';
$LNG['pa_search'] = 'Nome, e-mail, IP, ID ou coordenadas';
$LNG['pa_total'] = '%s resultados';
$LNG['pa_nobody'] = 'Nenhum jogador encontrado.';
$LNG['pa_none'] = 'Sem entradas.';
$LNG['pa_f_inactive'] = 'Inativos';
$LNG['pa_f_banned'] = 'Banidos';
$LNG['pa_banned'] = 'Banido';
$LNG['pa_f_vacation'] = 'Férias';
$LNG['pa_f_leaving'] = 'A ser eliminado';
$LNG['pa_f_unverified'] = 'Não confirmados';
$LNG['pa_f_staff'] = 'Equipa';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_planets'] = 'Planetas';
$LNG['pa_l_planet'] = 'Planetas';
$LNG['pa_t_planets'] = 'Planetas';
$LNG['pa_seen'] = 'Última atividade';
$LNG['pa_joined'] = 'Registado';
$LNG['pa_vacation'] = 'Modo de férias';
$LNG['pa_log_vacation_mode'] = 'Modo de férias';
$LNG['pa_leaving'] = 'Eliminação pedida';
$LNG['pa_log_delete_mode'] = 'Eliminação pedida';
$LNG['pa_unverified'] = 'E-mail não confirmado';
$LNG['pa_multi_known'] = 'Multiconta conhecida';
$LNG['pa_mail_ok'] = 'E-mail confirmado';
$LNG['pa_log_email_verified'] = 'E-mail confirmado';
$LNG['pa_protect'] = 'Proteção contra ataques';
$LNG['pa_log_authattack'] = 'Proteção contra ataques';
$LNG['pa_until'] = 'até';
$LNG['pa_account'] = 'Conta';
$LNG['pa_mail'] = 'E-mail';
$LNG['pa_log_email'] = 'E-mail';
$LNG['pa_t_mail'] = 'E-mail';
$LNG['pa_mail_2'] = 'E-mail permanente';
$LNG['pa_log_email_2'] = 'E-mail permanente';
$LNG['pa_lang'] = 'Idioma';
$LNG['pa_log_lang'] = 'Idioma';
$LNG['pa_save'] = 'Guardar';
$LNG['pa_state'] = 'Estado';
$LNG['pa_signin'] = 'Início de sessão';
$LNG['pa_ip_last'] = 'Último IP';
$LNG['pa_ip_reg'] = 'IP no registo';
$LNG['pa_wins'] = 'Vitórias';
$LNG['pa_losses'] = 'Derrotas';
$LNG['pa_draws'] = 'Empates';
$LNG['pa_related'] = 'Jogadores relacionados';
$LNG['pa_same_account'] = 'Mesma conta';
$LNG['pa_p_build'] = 'Edifícios';
$LNG['pa_p_tech'] = 'Pesquisas';
$LNG['pa_research'] = 'Pesquisas';
$LNG['pa_p_fleet'] = 'Frota';
$LNG['pa_p_defs'] = 'Defesa';
$LNG['pa_levels'] = 'Pesquisas e oficiais';
$LNG['pa_officers'] = 'Oficiais';
$LNG['pa_fleets'] = 'Frotas';
$LNG['pa_no_fleets'] = 'Não há frotas em voo.';
$LNG['pa_history'] = 'Alterações';
$LNG['pa_changes'] = 'Alterações';
$LNG['pa_actions'] = 'Ações';
$LNG['pa_mission'] = 'Missão';
$LNG['pa_from'] = 'De';
$LNG['pa_to'] = 'Para';
$LNG['pa_ships'] = 'Naves';
$LNG['pa_arrival'] = 'Chegada';
$LNG['pa_ban'] = 'Banir';
$LNG['pa_unban'] = 'Levantar banimento';
$LNG['ipb_nav'] = 'Bloqueios de IP';
$LNG['ipb_add'] = 'Bloquear um endereço IP';
$LNG['ipb_address'] = 'Endereço IP';
$LNG['ipb_player'] = 'Banir jogador';
$LNG['ipb_err_address'] = 'Este endereço IP não é válido.';
$LNG['ipb_err_wide'] = 'Este intervalo é demasiado grande. O limite é /16 e, para endereços longos, /32.';
$LNG['ipb_err_self'] = 'Este é o teu próprio endereço.';
$LNG['pa_log_ip_ban'] = 'Bloqueio de IP';
$LNG['pa_duration'] = 'Duração';
$LNG['pa_ban_vacation'] = 'Colocar em modo de férias';
$LNG['pa_subject'] = 'Assunto';
$LNG['pa_text'] = 'Texto';
$LNG['pa_send'] = 'Enviar';
$LNG['pa_amount'] = 'Quantidade';
$LNG['pa_give'] = 'Adicionar';
$LNG['pa_take'] = 'Deduzir';
$LNG['pa_password_new'] = 'Nova palavra-passe';
$LNG['pa_signout'] = 'Terminar sessão em todo o lado';
$LNG['pa_delete_confirm'] = 'Escreve “%s” para eliminar';
$LNG['pa_coords'] = 'Coordenadas';
$LNG['pa_log_coords'] = 'Coordenadas';
$LNG['pa_auto'] = 'Automático';
$LNG['pa_rank'] = 'Cargo';
$LNG['pa_log_authlevel'] = 'Cargo';
$LNG['pa_log_rank'] = 'Cargo';
$LNG['pa_planet'] = 'Planeta';
$LNG['pa_log_planet'] = 'Planeta';
$LNG['pa_moon'] = 'Lua';
$LNG['pa_owner'] = 'Dono';
$LNG['pa_name_or_id'] = 'Nome ou ID';
$LNG['pa_fields'] = 'Campos';
$LNG['pa_log_field_max'] = 'Campos';
$LNG['pa_diameter'] = 'Diâmetro';
$LNG['pa_log_diameter'] = 'Diâmetro';
$LNG['pa_err_name'] = 'O nome não é válido.';
$LNG['pa_err_name_taken'] = 'Esse nome já está ocupado.';
$LNG['pa_err_mail'] = 'O endereço de e-mail não é válido.';
$LNG['pa_err_mail_taken'] = 'Esse endereço de e-mail já está em uso.';
$LNG['pa_err_player'] = 'Jogador não encontrado.';
$LNG['pa_err_planet'] = 'Planeta não encontrado.';
$LNG['pa_err_moon'] = 'Já existe uma lua.';
$LNG['pa_err_position'] = 'Essas coordenadas não existem.';
$LNG['pa_err_position_taken'] = 'Essa posição está ocupada.';
$LNG['pa_err_time'] = 'A duração não é válida.';
$LNG['pa_err_amount'] = 'Indica uma quantidade.';
$LNG['pa_err_text'] = 'Escreve um texto.';
$LNG['pa_err_action'] = 'Ação desconhecida.';
$LNG['pa_err_root'] = 'O administrador principal está protegido.';
$LNG['pa_err_confirm'] = 'O nome não coincide.';
$LNG['pa_err_fleets'] = 'Ainda há frotas a caminho de ou para este planeta.';
$LNG['pa_err_home'] = 'O planeta principal não pode ser eliminado.';
$LNG['pa_log_banaday'] = 'Banido até';
$LNG['pa_log_darkmatter'] = 'Matéria Negra';
$LNG['pa_s_login_bonus'] = 'Matéria Negra';
$LNG['pa_log_twofa_mail'] = 'Dois fatores';
$LNG['pa_log_multi'] = 'Multiconta';
$LNG['pa_log_metal'] = 'Metal';
$LNG['pa_log_crystal'] = 'Cristal';
$LNG['pa_log_deuterium'] = 'Deutério';
$LNG['pa_log_debris_metal'] = 'Destroços: metal';
$LNG['pa_log_debris_crystal'] = 'Destroços: cristal';
$LNG['pa_log_queue_building'] = 'Fila de construção';
$LNG['pa_log_queue_shipyard'] = 'Fila do hangar';
$LNG['pa_log_owner'] = 'Líder';
$LNG['pa_log_member'] = 'Membro';
$LNG['pa_resources'] = 'Recursos';
$LNG['pa_search_planet'] = 'Nome, dono, ID ou coordenadas';
$LNG['pa_search_alliance'] = 'Nome, sigla ou líder';
$LNG['pa_moons'] = 'Luas';
$LNG['pa_add_moon'] = 'Criar lua';
$LNG['pa_home'] = 'Planeta principal';
$LNG['pa_temp'] = 'Temperatura';
$LNG['pa_debris'] = 'Campo de destroços';
$LNG['pa_fields_max'] = 'Campos sem expansões';
$LNG['pa_empty_queue'] = 'Esvaziar fila';
$LNG['pa_sure_queue'] = 'Esvaziar a fila? Os recursos não são devolvidos.';
$LNG['pa_move'] = 'Mover';
$LNG['pa_members'] = 'Membros';
$LNG['pa_founded'] = 'Fundada';
$LNG['pa_no_leader'] = 'Sem líder';
$LNG['pa_tag'] = 'Sigla';
$LNG['pa_log_ally_tag'] = 'Sigla';
$LNG['pa_web'] = 'Site';
$LNG['pa_log_ally_web'] = 'Site';
$LNG['pa_about'] = 'Descrição';
$LNG['pa_log_ally_description'] = 'Descrição';
$LNG['pa_internal'] = 'Texto interno';
$LNG['pa_log_ally_text'] = 'Texto interno';
$LNG['pa_request'] = 'Modelo de candidatura';
$LNG['pa_log_ally_request'] = 'Modelo de candidatura';
$LNG['pa_closed'] = 'Candidaturas fechadas';
$LNG['pa_log_ally_request_notallow'] = 'Candidaturas fechadas';
$LNG['pa_kick'] = 'Remover';
$LNG['pa_sure_kick'] = 'Remover este membro?';
$LNG['pa_add'] = 'Adicionar';
$LNG['pa_err_alliance'] = 'Aliança não encontrada.';
$LNG['pa_err_has_alliance'] = 'O jogador já está numa aliança.';
$LNG['pa_fl_out'] = 'Ida';
$LNG['pa_fl_back'] = 'Regresso';
$LNG['pa_fl_hold'] = 'Em posição';
$LNG['pa_fl_broken'] = 'Falta o evento';
$LNG['pa_search_fleet'] = 'Jogador, planeta, coordenadas ou #ID';
$LNG['pa_all'] = 'Todos';
$LNG['pa_way'] = 'Rota';
$LNG['pa_locked'] = 'Parada';
$LNG['pa_lock'] = 'Parar';
$LNG['pa_unlock'] = 'Retomar voo';
$LNG['pa_err_fleet'] = 'Frota não encontrada.';
$LNG['pa_log_fleet_lock'] = 'Frota parada';
$LNG['pa_nav_staff'] = 'Equipa e permissões';
$LNG['pa_staff_add'] = 'Adicionar membro à equipa';
$LNG['pa_staff_remove'] = 'Remover da equipa';
$LNG['pa_sure_staff'] = 'Remover este membro da equipa?';
$LNG['pa_staff_member'] = 'Por';
$LNG['pa_rights'] = 'Permissões';
$LNG['pa_log_rights'] = 'Permissões';
$LNG['pa_all_rights'] = 'Todas as permissões';
$LNG['pa_err_fixed'] = 'O cargo desta conta está protegido.';
$LNG['pa_open_player'] = 'Ficha do jogador';
$LNG['pa_r_players'] = 'Ver jogadores';
$LNG['pa_r_players_edit'] = 'Editar jogadores';
$LNG['pa_r_players_ban'] = 'Banir jogadores';
$LNG['pa_r_players_create'] = 'Criar jogadores, planetas e luas';
$LNG['pa_r_players_delete'] = 'Eliminar jogadores';
$LNG['pa_r_planets_edit'] = 'Editar planetas';
$LNG['pa_r_alliances_edit'] = 'Editar alianças';
$LNG['pa_l_giveaway'] = 'Ofertas';
$LNG['pa_nav_gifts'] = 'Ofertas';
$LNG['pa_l_transport'] = 'Transportes';
$LNG['pa_search_log'] = 'Equipa, jogador, planeta ou campo';
$LNG['pa_target'] = 'Alvo';
$LNG['pa_nav_support'] = 'Suporte';
$LNG['pa_nav_reset'] = 'Repor';
$LNG['pa_nav_rules'] = 'Regras do jogo';
$LNG['pa_nav_system'] = 'Sistema';
$LNG['pa_err_values'] = 'Verifica:';
$LNG['pa_no_change'] = 'Sem alterações.';
$LNG['pa_saved_n'] = '%d valores guardados.';
$LNG['pa_all_unis'] = 'todos os universos';
$LNG['pa_u_sec'] = 's';
$LNG['pa_u_min'] = 'min';
$LNG['pa_v_m'] = 'min';
$LNG['pa_u_hour'] = '/ h';
$LNG['pa_v_per_h'] = '/ h';
$LNG['pa_u_hours'] = 'h';
$LNG['pa_v_h'] = 'h';
$LNG['pa_u_days'] = 'dias';
$LNG['pa_u_dm'] = 'matéria negra';
$LNG['pa_t_general'] = 'Geral';
$LNG['pa_t_economy'] = 'Velocidade e economia';
$LNG['pa_t_combat'] = 'Combate e proteção';
$LNG['pa_t_start'] = 'Novas colónias';
$LNG['pa_t_expedition'] = 'Expedições';
$LNG['pa_t_bonus'] = 'Bónus';
$LNG['pa_t_imprint'] = 'Aviso legal';
$LNG['pa_s_position'] = 'Posição';
$LNG['pa_s_notes'] = 'Notas por jogador';
$LNG['pa_s_access'] = 'Acesso';
$LNG['pa_s_display'] = 'Apresentação';
$LNG['pa_s_speed'] = 'Velocidade';
$LNG['pa_s_income'] = 'Rendimento';
$LNG['pa_s_build'] = 'Construção';
$LNG['pa_s_trade'] = 'Mercador';
$LNG['pa_s_debris'] = 'Destroços e luas';
$LNG['pa_s_protection'] = 'Proteção';
$LNG['pa_s_colonies'] = 'Colónias';
$LNG['pa_s_relocate'] = 'Relocação';
$LNG['pa_s_fields'] = 'Tamanho dos planetas';
$LNG['pa_s_sizes'] = 'Campos por posição';
$LNG['pa_s_events'] = 'Eventos';
$LNG['pa_s_game'] = 'Jogo';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Limpeza';
$LNG['pa_s_stats'] = 'Estatísticas';
$LNG['pa_s_captcha_login'] = 'Ao iniciar sessão';
$LNG['pa_s_captcha_register'] = 'No registo';
$LNG['pa_s_set'] = 'Guardado – deixa vazio para manter';
$LNG['pa_search_setting'] = 'Procurar uma opção';
$LNG['pa_g_factor'] = 'Fator de custo';
$LNG['pa_g_max_level'] = 'Nível máximo';
$LNG['pa_g_attack'] = 'Ataque';
$LNG['pa_g_defend'] = 'Escudo';
$LNG['pa_g_capacity'] = 'Carga';
$LNG['pa_g_speed1'] = 'Velocidade';
$LNG['pa_g_speed2'] = 'Velocidade (motor melhorado)';
$LNG['pa_g_consumption1'] = 'Consumo';
$LNG['pa_g_consumption2'] = 'Consumo (motor melhorado)';
$LNG['pa_g_rapidfire'] = 'Fogo rápido';
$LNG['pa_g_require'] = 'Requisitos';
$LNG['pa_g_defaults'] = 'Valores padrão';
$LNG['pa_g_restored'] = 'Valores padrão repostos';
$LNG['pa_g_sure'] = 'Repor todos os valores desta secção para o padrão?';
$LNG['pa_g_element'] = 'Unidade';
$LNG['pa_g_needs'] = 'Requer';
$LNG['pa_g_level'] = 'Nível';
$LNG['pa_g_shots'] = 'Disparos';
$LNG['pa_gift_for'] = 'Destinatários';
$LNG['pa_gift_home'] = 'Só planetas principais';
$LNG['pa_gift_active'] = 'Só jogadores ativos';
$LNG['pa_gift_bots'] = 'Bots também';
$LNG['pa_gift_send'] = 'Oferecer';
$LNG['pa_gift_sure'] = 'Oferecer isto a todos os jogadores selecionados?';
$LNG['pa_gift_done'] = '%s jogadores receberam a oferta.';
$LNG['pa_reset_sure'] = 'A seleção será eliminada para sempre. Continuar?';
$LNG['pa_reset_confirm'] = 'Escreve “%s” para confirmar';
$LNG['pa_reset_done'] = 'Reposto.';
$LNG['pa_err_reset_fleets'] = 'Colónias e luas só podem ser repostas juntamente com as frotas.';
$LNG['pa_f_errors'] = 'Relatórios de erros';
$LNG['pa_search_ticket'] = 'Assunto, jogador ou #número';
$LNG['pa_last_answer'] = 'Última resposta';
$LNG['pa_answer'] = 'Resposta';
$LNG['pa_search_message'] = 'Jogador, assunto ou texto';
$LNG['pa_c_class'] = 'Tarefa';
$LNG['pa_c_times'] = 'Horários';
$LNG['pa_c_next'] = 'Próxima execução';
$LNG['pa_c_last'] = 'Última execução';
$LNG['pa_c_late'] = 'em atraso';
$LNG['pa_c_running'] = 'a correr';
$LNG['pa_c_release'] = 'Desbloquear';
$LNG['pa_c_on'] = 'Ligar';
$LNG['pa_c_off'] = 'Desligar';
$LNG['pa_y_care'] = 'Manutenção';
$LNG['pa_y_cache'] = 'Limpar cache';
$LNG['pa_y_stats'] = 'Recalcular pontos';
$LNG['pa_s_find_small'] = 'Achado pequeno';
$LNG['pa_s_find_large'] = 'Achado grande';
$LNG['pa_s_find_vlarge'] = 'Achado enorme';
$LNG['pa_v_presets'] = 'Predefinições';
$LNG['pa_v_undo'] = 'Voltar ao valor guardado';
$LNG['pa_v_mine'] = 'Nível da mina de metal';
$LNG['pa_v_build'] = 'Tempo de construção';
$LNG['pa_v_prod'] = 'Produção';
$LNG['pa_v_full'] = 'Armazém cheio em';
$LNG['pa_v_fly'] = 'Voo para o sistema vizinho';
$LNG['pa_v_far'] = 'Voo para a galáxia vizinha';
$LNG['pa_v_robo'] = 'com fábrica de robots %s';
$LNG['pa_v_store'] = 'Armazém de metal %s';
$LNG['pa_v_cargo'] = 'Cargueiro Pequeno';
$LNG['pa_v_per_d'] = 'por dia';
$LNG['pa_v_loss'] = 'Unidades destruídas no valor de';
$LNG['pa_v_points'] = 'Pontos do jogador';
$LNG['pa_v_debris'] = 'Destroços de frotas';
$LNG['pa_v_debris_def'] = 'Destroços de defesas';
$LNG['pa_v_moon'] = 'Chance de lua';
$LNG['pa_v_noob'] = 'Proteção de iniciantes';
$LNG['pa_v_at_most'] = '%s no máximo';
$LNG['pa_v_safe'] = 'Protegido';
$LNG['pa_v_open'] = 'Pode ser atacado';
$LNG['pa_v_safe_from'] = 'de jogadores acima de %s pontos';
$LNG['pa_v_open_all'] = 'por qualquer jogador';
$LNG['pa_v_planets'] = 'Planetas no universo';
$LNG['pa_v_size'] = 'Tamanho das colónias';
$LNG['pa_v_fields'] = 'campos';
$LNG['pa_v_colonies'] = 'Colónias por nível de astrofísica';
$LNG['pa_v_astro'] = 'Astrofísica %s';
$LNG['pa_v_over'] = 'Mais de 100 % no total: os últimos eventos ocorrem menos ou nunca.';
$LNG['pa_v_x_loss'] = 'Perda de frota';
$LNG['pa_v_x_time'] = 'Outro tempo de voo';
$LNG['pa_v_x_none'] = 'Nada';
$LNG['pa_v_daily'] = 'Bónus diário de 30 dias seguidos';
$LNG['pa_v_day'] = 'Dia %s';
$LNG['pa_v_week'] = 'Em 7 dias';
$LNG['pa_v_month'] = 'Em 30 dias';
$LNG['pa_v_friend'] = 'Por amigo';
$LNG['pa_v_friend_at'] = 'a partir de %s pontos';
$LNG['pa_v_off'] = 'desligado';
$LNG['pa_v_d'] = 'd';
$LNG['pa_v_s'] = 's';
$LNG['pa_v_p_classic'] = 'Clássico';
$LNG['pa_v_p_brisk'] = 'Ágil';
$LNG['pa_v_p_fast'] = 'Rápido';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Pacífico';
$LNG['pa_v_p_war'] = 'Guerra';
$LNG['adm_project_home'] = 'Página do projeto';
$LNG['gsc_tab_visits'] = 'Visitantes e jogadores';
$LNG['gsc_tab_search'] = 'Pesquisa Google';
$LNG['gsc_clicks'] = 'Cliques';
$LNG['gsc_shown'] = 'Impressões';
$LNG['gsc_ctr'] = 'Taxa de cliques';
$LNG['gsc_place'] = 'Posição';
$LNG['gsc_versus'] = 'Em comparação com o período anterior';
$LNG['gsc_queries'] = 'Termos de pesquisa';
$LNG['gsc_query'] = 'Termo de pesquisa';
$LNG['gsc_countries'] = 'Países';
$LNG['gsc_country'] = 'País';
$LNG['gsc_devices'] = 'Dispositivos';
$LNG['gsc_device'] = 'Dispositivo';
$LNG['gsc_device_desktop'] = 'Computador';
$LNG['gsc_device_mobile'] = 'Telemóvel';
$LNG['gsc_device_tablet'] = 'Tablet';
$LNG['gsc_map_errors'] = 'Erros / avisos';
$LNG['gsc_map_read'] = 'Última leitura';
$LNG['gsc_setup'] = 'Ligar à Google Search Console';
$LNG['gsc_missing'] = 'Falta o curl ou o openssl no servidor.';
$LNG['gsc_step1'] = 'Ativa a Search Console API:';
$LNG['gsc_step2'] = 'Cria uma conta de serviço e, em «Chaves», uma nova chave JSON:';
$LNG['gsc_step3'] = 'Carrega aqui o ficheiro da chave:';
$LNG['gsc_step4'] = 'Adiciona o e-mail da conta de serviço como utilizador («Restrito» é suficiente):';
$LNG['gsc_file'] = 'Ficheiro da chave (JSON)';
$LNG['gsc_connect'] = 'Ligar';
$LNG['gsc_connected'] = 'Ligado.';
$LNG['gsc_disconnect'] = 'Desligar';
$LNG['gsc_disconnected'] = 'Desligado.';
$LNG['gsc_not_connected'] = 'A Google Search Console ainda não está ligada.';
$LNG['gsc_none'] = 'Adiciona esta conta de serviço como utilizador na Search Console:';
$LNG['gsc_open'] = 'Abrir a Search Console';
$LNG['gsc_asof'] = 'Dados até %s';
$LNG['gsc_site'] = 'Site';
$LNG['gsc_refresh'] = 'Recarregar';
$LNG['gsc_err_file'] = 'Este não é o ficheiro da chave de uma conta de serviço.';
$LNG['gsc_err_key'] = 'A Google não aceita a chave.';
$LNG['gsc_err_access'] = 'A conta de serviço não pode ler este site.';
$LNG['gsc_err_api'] = 'A Search Console API ainda não está ativada.';
$LNG['gsc_err_limit'] = 'Demasiados pedidos, tenta de novo daqui a 15 minutos.';
$LNG['gsc_err_net'] = 'De momento não é possível contactar a Google.';
$LNG['app_title'] = 'Aplicação Android';
$LNG['app_package'] = 'Nome do pacote';
$LNG['app_prints'] = 'Impressões digitais SHA-256';
$LNG['app_prints_info'] = 'Uma por linha: a chave da Play Console (assinatura da app) e a tua própria chave de carregamento.';
$LNG['ios_title'] = 'Aplicação para iPhone';
$LNG['ios_bundle'] = 'Identificador da aplicação (Bundle ID)';
$LNG['ios_team'] = 'ID da equipe';
$LNG['ios_key_id'] = 'ID da chave';
$LNG['ios_key'] = 'Chave para as mensagens push';
$LNG['ios_key_info'] = 'Conteúdo do arquivo .p8 da conta de desenvolvedor da Apple. Ao criar a chave, marque “Apple Push Notifications service (APNs)” e “Sign in with Apple”.';

$LNG['modul_75'] = 'Jogar agora mesmo (acesso de convidado)';
$LNG['modul_74'] = 'Proteção invisível contra bots';
$LNG['modul_76'] = 'Os novos visitantes veem sempre o idioma predefinido';
$LNG['sec_mail_fixed'] = 'A conta de e-mail está definida em includes/config.php e aqui não pode ser lida nem alterada.';
$LNG['pa_s_quick'] = 'Início rápido';
$LNG['se_first_steps'] = 'Objetivos com recompensa para novos jogadores';
$LNG['se_quick_start'] = 'Os primeiros níveis são construídos mais rápido';
$LNG['aw_menu'] = 'Wiki';
