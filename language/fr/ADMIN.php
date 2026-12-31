<?php

// Traduction Française by BigTwoProduction (KickXAss4Ever & Apocalypto2202) - All rights reserved (C) 2016
// Web : http://www.big-two.tk
// Version 1.0 - Initial release
// Version 1.1 - Decode accent HTML to UTF-8 format & small spellchecking

// ShowGameSettingsPage, rapidfire settings
$LNG['rf_title'] = "Paramètres RapidFire";
$LNG['rf_rapidfire_rules'] = "Règles Rapidfire";
$LNG['rf_add_new_rapidfire_rule'] = "Ajouter une nouvelle règle rapidfire";
$LNG['rf_turn_back_to_default'] = "Revenir aux paramètres par défaut";
$LNG['rf_against'] = "Contre";
$LNG['rf_shoots'] = "Tire";
$LNG['rf_action'] = "Action";
$LNG['rf_modify'] = "Modifier";
$LNG['rf_add_new_rule'] = "Ajouter une nouvelle règle";
$LNG['rf_from'] = "De";
$LNG['rf_to'] = "À";
$LNG['rf_shoots'] = "Tire";
$LNG['rf_save'] = "Enregistrer";
$LNG['rf_err_update_1'] = "Entrées vides ou element_id incorrect";
$LNG['rf_err_remove_1'] = "Entrée incorrecte";
$LNG['rf_err_add_1'] = "Données du formulaire manquantes, vérifier les entrées";
$LNG['rf_err_add_2'] = "Cette règle existe déjà, modifiez-la si vous voulez la changer";
$LNG['rf_suc_add'] = "Ajouté avec succès";

// ShowGameSettingsPage, buildings settings
$LNG['gsb_title'] = "Paramètres des Bâtiments";
$LNG['gsb_settings'] = "Paramètres";
$LNG['gsb_add_new_building'] = "Ajouter un Nouveau Bâtiment";
$LNG['gsb_default_settings'] = "Paramètres par Défaut [bâtiments]";
$LNG['gsb_cost_grow_factor'] = "facteur d’augmentation du coût";
$LNG['gsb_base_cost_metal'] = "coût de base métal";
$LNG['gsb_base_cost_crystal'] = "coût de base cristal";
$LNG['gsb_base_cost_deu'] = "coût de base deutérium";
$LNG['gsb_base_cost_energy'] = "coût de base énergie";
$LNG['gsb_base_cost_dm'] = "coût de base DM";
$LNG['gsb_modify'] = "Modifier";

// google auth
$LNG['google_auth_settings'] = "Paramètres de connexion Google Auth";
$LNG['google_auth_info'] = "Cette fonctionnalité peut être activée/désactivée depuis la page des Modules.\n
Inscrivez-vous sur la console Google API et récupérez vos identifiants client et secret auprès de Google.\n
Définissez correctement votre URL de callback dans la console Google API,\n la page doit toujours être googleAuth et le mode doit toujours être callback.\n
Les URLs de callback de la console API doivent correspondre à l’URL de callback de ce formulaire.\n
Utilisez https si vous disposez d’un SSL.";
$LNG['google_auth_client_id'] = "ID client:";
$LNG['google_auth_client_secret'] = "Secret client:";
$LNG['google_auth_callback_url'] = "URL de callback [ lien complet ]";

// DISCORD Auth admin panel
$LNG['discord_auth_settings'] = "Paramètres de connexion Discord Auth";

$LNG['discord_auth_info'] = "Cette fonctionnalité peut être activée/désactivée depuis la page des Modules.\n
Inscrivez-vous sur le Portail Développeur Discord, créez une application et obtenez votre Client ID + Client Secret.\n
Définissez correctement votre URI de callback dans les paramètres OAuth2 de Discord,\n la page doit toujours être discordAuth et le mode toujours callback.\n
ex : [ http://localhost/index.php?page=discordAuth&mode=callback ] \n
Votre URI de callback dans le Portail Développeur doit correspondre exactement à l’URL de callback de ce formulaire.\n
Choisir le scope email est suffisant sur le Portail Développeur Discord.\n
Utilisez https si SSL est activé.";

$LNG['discord_auth_client_id'] = "Client ID :";
$LNG['discord_auth_client_secret'] = "Client Secret :";
$LNG['discord_auth_redirect_url'] = "URL de redirection [ lien complet ]";
$LNG['discord_auth_callback_url'] = "URL de callback [ lien complet ] [ex : http://localhost/index.php?page=discordAuth&mode=callback]";

// ShowExpeditionSettingsPage , page.expedition_settings.default.tpl
$LNG['es_allow_fleet_loss'] = "Autoriser la perte de flotte en expédition";
$LNG['es_allow_fleet_delay'] = "Autoriser le retard de flotte en expédition";
$LNG['es_allow_fleet_speedup'] = "Autoriser l'accélération de flotte en expédition";
$LNG['es_allow_wars'] = "Autoriser les combats en expédition";
$LNG['es_allow_dm_finding'] = "Autoriser la découverte de matière noire en expédition";
$LNG['es_allow_resources_finding'] = "Autoriser la découverte de ressources en expédition";
$LNG['es_allow_ships_finding'] = "Autoriser la découverte de vaisseaux en expédition";
$LNG['es_consider_hold_time'] = "Prendre en compte le temps d'attente des expéditions";
$LNG['es_consider_same_coordinate'] = "Les positions déjà explorées rapportent moins";
$LNG['es_min_dm_small_event'] = "Min matière noire (petit événement)";
$LNG['es_max_dm_small_event'] = "Max matière noire (petit événement)";
$LNG['es_min_dm_large_event'] = "Min matière noire (grand événement)";
$LNG['es_max_dm_large_event'] = "Max matière noire (grand événement)";
$LNG['es_min_dm_very_large_event'] = "Min matière noire (très grand événement)";
$LNG['es_max_dm_very_large_event'] = "Max matière noire (très grand événement)";

// ShowCollectMinesPage.class.php - page.collect_mines.default.tpl 
$LNG['cm_collect_mines_under_attack'] = "Permettre au joueur de collecter les mines pendant une attaque";
$LNG['cm_time'] = "Collecte des mines : pause entre deux collectes";

//---------------	ShowRelocatePage.class.php - page.relocate.default.tpl ------------------------//
$LNG['rl_move_fleet_directly'] = "Déplacer la flotte directement lors du déplacement";
$LNG['rl_price_dm'] = 'Prix';
$LNG['rl_next_time'] = "Attente avant le prochain déménagement";
$LNG['rl_jump_gate_cd_after_relocate'] = "Porte de saut bloquée ensuite";

//---------------	ShowColonySettingsPage.class.php - page.colony.default.tpl ------------------------//
$LNG['cs_metal_start'] = "Métal (début)";
$LNG['cs_crystal_start'] = "Cristal (début)";
$LNG['cs_deuterium_start'] = "Deutérium (début)";
$LNG['cs_metal_mine_start'] = "Niveau Mine de métal";
$LNG['cs_crystal_mine_start'] = "Niveau Mine de cristal";
$LNG['cs_deuterium_synthesizer_start'] = "Niveau Mine de deutérium";
$LNG['cs_solar_plant_start'] = "Niveau Centrale solaire";
$LNG['cs_fusion_plant_start'] = "Niveau Centrale de fusion";
$LNG['cs_robot_factory_start'] = "Niveau Usine de robots";
$LNG['cs_nanite_factory_start'] = "Niveau Usine de nanites";
$LNG['cs_shipyard_start'] = "Niveau Chantier spatial";
$LNG['cs_metal_storage_start'] = "Niveau Stockage de métal";
$LNG['cs_crystal_storage_start'] = "Niveau Stockage de cristal";
$LNG['cs_deuterium_tank_start'] = "Niveau Stockage de deutérium";
$LNG['cs_research_lab_start'] = "Niveau Laboratoire";
$LNG['cs_terraformer_start'] = "Niveau Terraformeur";
$LNG['cs_university_start'] = "Niveau Université";
$LNG['cs_ally_deposit_start'] = "Niveau Dépôt d'alliance";
$LNG['cs_missile_silo_start'] = "Niveau Silo de missiles";
$LNG['cs_small_cargo_start'] = "Petit cargo (quantité)";
$LNG['cs_big_cargo_start'] = "Grand cargo (quantité)";
$LNG['cs_light_hunter_start'] = "Chasseur léger (quantité)";
$LNG['cs_heavy_hunter_start'] = "Chasseur lourd (quantité)";
$LNG['cs_cruiser_start'] = "Croiseur (quantité)";
$LNG['cs_battle_ship_start'] = "Vaisseau de bataille (quantité)";
$LNG['cs_colony_ship_start'] = "Vaisseau colonisateur (quantité)";
$LNG['cs_recycler_start'] = "Recycleur (quantité)";
$LNG['cs_espionage_probe_start'] = "Sonde d'espionnage (quantité)";
$LNG['cs_bomber_ship_start'] = "Bombardier (quantité)";
$LNG['cs_solar_satellite_start'] = "Satellite solaire (quantité)";
$LNG['cs_destroyer_start'] = "Destructeur (quantité)";
$LNG['cs_death_star_start'] = "Destructeur de lunes (quantité)";
$LNG['cs_ev_transporter_start'] = "Transporteur EV (quantité)";
$LNG['cs_star_crasher_start'] = "Écraseur d'étoiles (quantité)";
$LNG['cs_dm_ship_start'] = "Vaisseau DM (quantité)";
$LNG['cs_orbital_station_start'] = "Station orbitale (quantité)";
$LNG['cs_rocket_launcher_start'] = "Lance-missiles (quantité)";
$LNG['cs_light_laser_start'] = "Petit laser (quantité)";
$LNG['cs_heavy_laser_start'] = "Grand laser (quantité)";
$LNG['cs_gauss_cannon_start'] = "Canon Gauss (quantité)";
$LNG['cs_ion_cannon_start'] = "Canon ionique (quantité)";
$LNG['cs_plasma_turret_start'] = "Canon Buster (quantité)";
$LNG['cs_small_protection_shield_start'] = "Petit bouclier de protection (quantité)";
$LNG['cs_planet_protector_start'] = "Protecteur planétaire (quantité)";
$LNG['cs_big_protection_shield_start'] = "Grand bouclier de protection (quantité)";
$LNG['cs_graviton_cannon_start'] = "Canon graviton (quantité)";
$LNG['cs_interceptor_misil_start'] = "Missile intercepteur (quantité)";
$LNG['cs_interplanetary_misil_start'] = "Missile interplanétaire (quantité)";

//--------------- ShowInfosPage.class.php - page.information.default.tpl -------------------- ----//
$LNG['ad_infos_server'] = "Serveur" ;
$LNG['ad_infos_server_infos'] = "Informations sur le serveur" ;
$LNG['ad_infos_php_version'] = "Version PHP" ;
$LNG['ad_infos_jason_active'] = "JSON actif" ;
$LNG['ad_infos_bc_math_active'] = "BCMath actif" ;
$LNG['ad_infos_curl_active'] = "cURL actif" ;
$LNG['ad_infos_safe_mode'] = "Mode sans échec" ;
$LNG['ad_infos_memory_limit'] = "Limite de mémoire" ;
$LNG['ad_infos_mysql_cli_version'] = "Version du client MySQL" ;
$LNG['ad_infos_mysql_server_version'] = "Version du serveur MySQL" ;
$LNG['ad_infos_error_log'] = "Journal des erreurs" ;
$LNG['ad_infos_timezone'] = "Fuseau horaire (PHP / jeu / compte)" ;
$LNG['ad_infos_db_version'] = "Version de la base de données" ;
$LNG['ad_infos_game'] = "Jeu" ;
$LNG['ad_infos_game_version'] = "Version du jeu" ;
$LNG['ad_infos_game_address'] = "Adresse du jeu" ;
$LNG['ad_infos_game_pfad'] = "Chemin du jeu" ;
$LNG['ad_infos_browser'] = "Navigateur" ;
$LNG['ad_infos_yes'] = "Oui" ;
$LNG['ad_infos_no'] = "Non" ;
$LNG['ad_infos_active'] = "Actif" ;
$LNG['ad_infos_inactive'] = "Inactif" ;

//---------------	GENERAL	------------------------//
$LNG['adm_username'] = 'Nom d\'utilisateur';
$LNG['adm_password_info'] = 'S\'il vous plaît entrer votre mot de passe pour la vérification du compte !';
$LNG['404_page'] = 'Vous n\'avez pas d\'autorisations suffisantes pour accéder à cette page';
$LNG['adm_cp_title'] = 'Administration';
$LNG['adm_cp_index'] = 'Accueil';
$LNG['adm_center'] = 'Centre d\'administration';
$LNG['adm_back_to_game'] = 'Retour au jeu';
$LNG['adm_menu_search'] = 'Rechercher dans le menu …';
$LNG['adm_grp_overview'] = 'Aperçu';
$LNG['adm_grp_config'] = 'Bonus et boutique';
$LNG['adm_grp_universe'] = 'Maintenance';
$LNG['adm_grp_players'] = 'Joueurs et comptes';
$LNG['adm_grp_communication'] = 'Communication';
$LNG['adm_grp_server'] = 'Serveur et équipe';
$LNG['adm_grp_signin'] = 'Connexion et inscription';
$LNG['bot_control'] = 'Piloter le bot';
$LNG['bot_inbox'] = 'Courrier des bots';
$LNG['bot_inbox_intro'] = 'Messages players sent to bots. Replies go out in the bot\'s name.';
$LNG['bot_inbox_empty'] = 'Aucun message aux bots.';
$LNG['bot_inbox_from'] = 'de';
$LNG['bot_inbox_reply_as'] = 'Répondre en tant que %s …';
$LNG['bot_inbox_send'] = 'Répondre';
$LNG['bot_inbox_mark_read'] = 'Marquer comme lu';
$LNG['bot_msg_replied'] = 'Réponse envoyée.';
$LNG['bk_menu'] = 'Sauvegardes';
$LNG['bk_title'] = 'Sauvegardes';
$LNG['bk_intro'] = 'Automatic database backups: kept locally and also copied by SFTP/FTP, to S3-compatible storage or by WebDAV. Works without a cronjob, triggered by page views.';
$LNG['bk_tile_local'] = 'Sauvegardes locales';
$LNG['bk_tile_last'] = 'Dernière sauvegarde';
$LNG['bk_tile_next'] = 'Prochaine sauvegarde';
$LNG['bk_tile_targets'] = 'Cibles externes';
$LNG['bk_off'] = 'désactivé';
$LNG['bk_last_result'] = 'Dernière exécution :';
$LNG['bk_error'] = 'erreur';
$LNG['bk_target_local'] = 'Local';
$LNG['bk_target_sftp'] = 'SFTP/FTP';
$LNG['bk_target_s3'] = 'S3';
$LNG['bk_target_dav'] = 'WebDAV';
$LNG['bk_schedule'] = 'Planning et sauvegardes locales';
$LNG['bk_interval'] = 'Toutes les … heures';
$LNG['bk_interval_hint'] = '0 = manuel uniquement';
$LNG['bk_keep'] = 'Nombre de sauvegardes locales';
$LNG['bk_keep_hint'] = 'nombre de sauvegardes récentes ; les plus anciennes sont supprimées';
$LNG['bk_local_note'] = 'Local copies are stored in includes/backups and cannot be fetched over the web.';
$LNG['bk_use_target'] = 'Copier les sauvegardes ici';
$LNG['bk_protocol'] = 'Protocole';
$LNG['bk_unencrypted'] = 'non chiffré';
$LNG['bk_port'] = 'Port';
$LNG['bk_host'] = 'Serveur';
$LNG['bk_user'] = 'Utilisateur';
$LNG['bk_pass'] = 'Mot de passe';
$LNG['bk_stored'] = 'enregistré, laisse vide pour le garder';
$LNG['bk_path'] = 'Dossier cible';
$LNG['bk_hostkey'] = 'Clé d’hôte (MD5, facultatif)';
$LNG['bk_hostkey_hint'] = 'protège SFTP contre un faux serveur';
$LNG['bk_s3_note'] = 'Works with AWS S3 and compatible services like Backblaze B2, Wasabi, Hetzner Object Storage, Cloudflare R2 or MinIO.';
$LNG['bk_s3_endpoint'] = 'Endpoint';
$LNG['bk_s3_endpoint_hint'] = 'vide = AWS selon la région';
$LNG['bk_s3_region'] = 'Région';
$LNG['bk_s3_bucket'] = 'Bucket';
$LNG['bk_s3_prefix'] = 'Dossier dans le bucket';
$LNG['bk_s3_key'] = 'Clé d’accès';
$LNG['bk_s3_secret'] = 'Clé secrète';
$LNG['bk_dav_note'] = 'For example Nextcloud, ownCloud or a NAS. The target folder must exist.';
$LNG['bk_dav_url'] = 'URL du dossier';
$LNG['bk_run_now'] = 'Créer une sauvegarde';
$LNG['bk_files'] = 'Sauvegardes locales';
$LNG['bk_none'] = 'Aucune sauvegarde.';
$LNG['bk_col_file'] = 'Fichier';
$LNG['bk_col_date'] = 'Créé';
$LNG['bk_col_size'] = 'Taille';
$LNG['bk_download'] = 'Télécharger';
$LNG['bk_delete'] = 'Supprimer';
$LNG['bk_delete_confirm'] = 'Supprimer définitivement cette sauvegarde ?';
$LNG['bk_msg_saved'] = 'Enregistré.';
$LNG['bk_msg_done'] = 'Sauvegarde créée et envoyée à toutes les cibles.';
$LNG['bk_msg_partial'] = 'Sauvegarde créée, mais au moins une cible a échoué (voir ci-dessous).';
$LNG['bk_msg_failed'] = 'La sauvegarde a échoué, voir le journal d’erreurs.';
$LNG['bk_msg_deleted'] = 'Sauvegarde supprimée.';
$LNG['sec_menu'] = 'Sécurité et e-mail';
$LNG['sec_title'] = 'Sécurité et e-mail';
$LNG['sec_intro'] = 'Password rules, lockout after failed sign-ins, two-factor sign-in and the mailbox the game sends from.';
$LNG['sec_tile_len'] = 'Longueur minimale du mot de passe';
$LNG['sec_tile_twofa'] = 'Joueurs avec double authentification';
$LNG['sec_tile_locked'] = 'Bloqués en ce moment';
$LNG['sec_tile_mail_on'] = 'E-mail activé';
$LNG['sec_tile_mail_off'] = 'E-mail désactivé';
$LNG['sec_rules'] = 'Mots de passe et connexion';
$LNG['sec_min_len'] = 'Longueur minimale';
$LNG['sec_mixed'] = 'Exiger lettres et chiffres';
$LNG['sec_common'] = 'Refuser les mots de passe courants et son propre nom';
$LNG['sec_rules_note'] = 'Applies to new passwords (registration, password change). Passwords are stored with bcrypt; up to 128 characters are allowed.';
$LNG['sec_lockout'] = 'Blocage après des échecs';
$LNG['sec_max_fail'] = 'Échecs avant blocage';
$LNG['sec_max_fail_hint'] = 'par compte ; trois fois plus par IP. 0 = désactivé.';
$LNG['sec_lock_minutes'] = 'Blocage (minutes)';
$LNG['sec_twofa'] = 'Double authentification par e-mail';
$LNG['sec_twofa_players'] = 'Les joueurs peuvent activer la double authentification dans leurs options';
$LNG['sec_twofa_staff'] = 'Obligatoire pour admins, opérateurs et modérateurs';
$LNG['sec_twofa_needs_mail'] = 'Sans e-mail, aucun code ne peut être envoyé : l’étape de double authentification est ignorée.';
$LNG['sec_unlock_all'] = 'Lever tous les blocages';
$LNG['sec_mail'] = 'Boîte mail SMTP';
$LNG['sec_mail_intro'] = 'Confirmation links, sign-in codes, sign-in links and password mails are sent from this mailbox.';
$LNG['sec_mail_active'] = 'E-mail activé';
$LNG['sec_mail_use'] = 'Envoyer via';
$LNG['sec_smtp_host'] = 'Serveur SMTP';
$LNG['sec_smtp_port'] = 'Port';
$LNG['sec_smtp_ssl'] = 'Chiffrement';
$LNG['sec_smtp_ssl_none'] = 'aucun (déconseillé)';
$LNG['sec_smtp_user'] = 'Nom d’utilisateur';
$LNG['sec_smtp_pass'] = 'Mot de passe';
$LNG['sec_smtp_pass_set'] = 'enregistré, laisse vide pour le garder';
$LNG['sec_smtp_from'] = 'Adresse d’expéditeur';
$LNG['sec_test_mail'] = 'M’envoyer un test';
$LNG['sec_msg_saved'] = 'Enregistré.';
$LNG['sec_msg_mailsaved'] = 'Boîte mail enregistrée.';
$LNG['sec_msg_testok'] = 'E-mail de test envoyé, vérifie ta boîte.';
$LNG['sec_msg_testfail'] = 'L’e-mail de test a échoué. Vérifie les identifiants (journal d’erreurs).';
$LNG['sec_msg_unlocked'] = 'Tous les blocages sont levés.';
$LNG['oauth_adm_menu'] = 'Fournisseurs de connexion';
$LNG['oauth_adm_title'] = 'Autres fournisseurs de connexion';
$LNG['oauth_adm_intro'] = 'Sign-in and registration with GitHub, Microsoft, Twitch and GitLab. A button appears on the start page once the provider is enabled and id and secret are set. There is also the sign-in link by e-mail once mail is enabled.';
$LNG['oauth_adm_intro2'] = 'Each provider appears as a button on the start page once it is switched on and fully set up.';
$LNG['oauth_adm_discord_redirect'] = 'OAuth2 link (from the Discord Developer Portal, with scope identify email)';
$LNG['oauth_adm_use_suggest'] = 'Use suggestion';
$LNG['oauth_adm_missing_lib'] = 'The Google library (google/apiclient) is not installed, so the button stays hidden.';
$LNG['oauth_adm_incomplete'] = 'incomplet';
$LNG['oauth_adm_off'] = 'désactivé';
$LNG['oauth_adm_active'] = 'actif';
$LNG['oauth_adm_enable'] = 'Proposer la connexion avec %s';
$LNG['oauth_adm_client_id'] = 'Client ID';
$LNG['oauth_adm_secret'] = 'Secret client';
$LNG['oauth_adm_secret_set'] = 'enregistré, laisse vide pour le garder';
$LNG['oauth_adm_callback'] = 'Callback / redirect URL';
$LNG['oauth_adm_callback_hint'] = 'enter exactly like this at the provider';
$LNG['oauth_adm_console'] = 'Create an app at %s';
$LNG['chat_adm_title'] = 'Chat';
$LNG['chat_adm_intro'] = 'Options, filtres, passerelle Discord, signalements et mises en sourdine du chat du jeu.';
$LNG['chat_adm_settings'] = 'Options';
$LNG['chat_adm_enabled'] = 'Chat activé (les joueurs peuvent écrire)';
$LNG['chat_adm_rooms_multi'] = 'Salons : global (tous les univers), univers, alliance et messages privés.';
$LNG['chat_adm_rooms_single'] = 'Salons : univers, alliance et messages privés. Un chat global apparaît à partir de deux univers.';
$LNG['chat_adm_max_len'] = 'Longueur maximale d’un message';
$LNG['chat_adm_rate_count'] = 'Messages par intervalle';
$LNG['chat_adm_rate_window'] = 'Intervalle de temps';
$LNG['chat_adm_rate_gap'] = 'Pause entre deux messages';
$LNG['chat_adm_rate_repeat'] = 'Même message bloqué pendant';
$LNG['chat_adm_threads'] = 'Fils de discussion dans le chat de l’alliance';
$LNG['chat_adm_swear'] = 'Gros mots';
$LNG['chat_adm_swear_hint'] = 'séparés par des virgules ou des lignes ; les graphies comme m3rde ou m e r d e sont aussi détectées.';
$LNG['chat_adm_swear_default'] = '(liste par défaut)';
$LNG['chat_adm_whitelist'] = 'Liens autorisés';
$LNG['chat_adm_whitelist_hint'] = 'tous les autres liens deviennent [lien supprimé].';
$LNG['chat_adm_bot_idle'] = 'Discussions des bots après un silence (minutes)';
$LNG['chat_adm_bot_idle_hint'] = '0 = désactivé. Si personne n’écrit pendant ce temps, quelques bots discutent. Ils s’arrêtent dès qu’un joueur écrit.';
$LNG['chat_adm_bot_now'] = 'Lancer les bots maintenant';
$LNG['chat_adm_token'] = 'Token du bot';
$LNG['chat_adm_ch_global'] = 'Salon du chat global';
$LNG['chat_adm_ch_uni'] = 'Salon pour %s';
$LNG['chat_adm_ch_admin'] = 'Salon admin pour les signalements';
$LNG['chat_adm_ch_admin_hint'] = '🗑️ supprime le message dans le jeu, ✅ rejette le signalement.';
$LNG['chat_adm_sync'] = 'Synchroniser';
$LNG['chat_adm_last_sync'] = 'Dernière synchronisation';
$LNG['chat_adm_reports'] = 'Signalements ouverts';
$LNG['chat_adm_reports_none'] = 'Aucun signalement ouvert.';
$LNG['chat_adm_mutes'] = 'En sourdine';
$LNG['chat_adm_mutes_none'] = 'Personne n’est en sourdine.';
$LNG['chat_adm_col_time'] = 'Heure';
$LNG['chat_adm_col_room'] = 'Salon';
$LNG['chat_adm_col_author'] = 'Auteur';
$LNG['chat_adm_col_text'] = 'Message';
$LNG['chat_adm_col_reporter'] = 'Signalé par';
$LNG['chat_adm_col_player'] = 'Joueur';
$LNG['chat_adm_col_until'] = 'Jusqu’au';
$LNG['chat_adm_col_by'] = 'Par';
$LNG['chat_adm_reason'] = 'Motif';
$LNG['chat_adm_delete'] = 'Supprimer le message';
$LNG['chat_adm_dismiss'] = 'Rejeter le signalement';
$LNG['chat_adm_unmute'] = 'Lever la sourdine';
$LNG['chat_adm_already_deleted'] = 'déjà supprimé';
$LNG['chat_adm_stat_total'] = 'Messages';
$LNG['chat_adm_stat_today'] = 'Dernières 24 heures';
$LNG['chat_adm_stat_discord'] = 'Depuis Discord';
$LNG['chat_adm_stat_reports'] = 'Signalements';
$LNG['chat_adm_stat_mutes'] = 'En sourdine';
$LNG['chat_adm_msg_saved'] = 'Enregistré.';
$LNG['chat_adm_msg_deleted'] = 'Message supprimé.';
$LNG['chat_adm_msg_dismissed'] = 'Signalement rejeté.';
$LNG['chat_adm_msg_unmuted'] = 'Sourdine levée.';
$LNG['chat_adm_msg_bottalk'] = 'Les bots commencent à discuter.';
$LNG['chat_adm_msg_nobots'] = 'Pas assez de bots actifs pour une conversation.';
$LNG['bot_title'] = 'Bots';
$LNG['bot_intro'] = 'Bots play like real players: they follow the players around them, some a little ahead, some behind, keep a daily rhythm and found their own alliances.';
$LNG['bot_settings'] = 'Comportement';
$LNG['bot_active'] = 'Bots actifs';
$LNG['bot_factor'] = 'Niveau (%)';
$LNG['bot_factor_hint'] = '100 = au niveau moyen des joueurs proches';
$LNG['bot_spread'] = 'Écart (± %)';
$LNG['bot_spread_hint'] = 'De combien chaque bot peut s’écarter du facteur';
$LNG['bot_range'] = 'Les bots seront entre %s %% et %s %% des joueurs autour d’eux.';
$LNG['bot_radius'] = 'Voisinage (systèmes)';
$LNG['bot_radius_hint'] = 'Les joueurs à ± ce nombre de systèmes dans la même galaxie comptent comme voisins';
$LNG['bot_pace'] = 'Rythme';
$LNG['bot_pace_hint'] = 'Améliorations par session en ligne jusqu’à l’objectif';
$LNG['bot_alliances'] = 'Les bots peuvent fonder et rejoindre des alliances';
$LNG['bot_alliance_size'] = 'Nombre maximal de membres par alliance de bots';
$LNG['bot_create'] = 'Créer des bots';
$LNG['bot_count'] = 'Nombre';
$LNG['bot_galaxy'] = 'Galaxie';
$LNG['bot_galaxy_hint'] = '0 = près de joueurs au hasard';
$LNG['bot_catch_up'] = 'Les mettre tout de suite au niveau de leur voisinage';
$LNG['bot_names_hint'] = 'Names come from a generator with many styles (nicknames, first names, years, leetspeak …) and look like real players.';
$LNG['bot_create_btn'] = 'Créer des bots';
$LNG['bot_run_now'] = 'Jouer un tour';
$LNG['bot_delete_all'] = 'Supprimer tous les bots';
$LNG['bot_delete_confirm'] = 'Vraiment supprimer tous les bots de cet univers avec leurs planètes et alliances ?';
$LNG['bot_list'] = 'Bots dans cet univers';
$LNG['bot_none'] = 'Aucun bot.';
$LNG['bot_col_rank'] = 'Rang';
$LNG['bot_col_name'] = 'Nom';
$LNG['bot_col_coords'] = 'Base';
$LNG['bot_col_ally'] = 'Alliance';
$LNG['bot_col_points'] = 'Points';
$LNG['bot_col_factor'] = 'Niveau';
$LNG['bot_col_persona'] = 'Style';
$LNG['bot_col_ref'] = 'Comparé à';
$LNG['bot_col_online'] = 'Dernière connexion';
$LNG['bot_persona_balanced'] = 'Équilibré';
$LNG['bot_persona_miner'] = 'Mineur';
$LNG['bot_persona_fleeter'] = 'Flottard';
$LNG['bot_persona_turtle'] = 'Tortue';
$LNG['bot_persona_researcher'] = 'Chercheur';
$LNG['bot_scope_near'] = 'joueurs proches';
$LNG['bot_scope_galaxy'] = 'joueurs de la galaxie';
$LNG['bot_scope_universe'] = 'joueurs de l’univers';
$LNG['bot_msg_saved'] = 'Options enregistrées.';
$LNG['bot_msg_ran'] = 'Les bots ont joué un tour.';
$LNG['bot_msg_deleted'] = 'Tous les bots ont été supprimés.';
$LNG['bot_msg_created'] = '%s bots créés.';
$LNG['adm_dash_status'] = 'État du système';
$LNG['adm_dash_quick'] = 'Accès rapide';
$LNG['adm_dash_project'] = 'Projet et support';
$LNG['adm_dash_credits'] = 'Contributeurs';
$LNG['adm_dash_players'] = 'Joueurs';
$LNG['adm_dash_online'] = 'En ligne';
$LNG['adm_dash_tickets'] = 'Tickets ouverts';
$LNG['adm_dash_universe'] = 'Univers';
$LNG['settings_successful'] = "Les paramètres ont été modifiés avec succès !" ;
//	MISCELaNEO - MISCELLANEOUS
$LNG['ad_max'] = '(max. % d)';
$LNG['only_numbers'] = 'Vous pouvez seulement entrer des nombres !';
$LNG['select_option'] = 'Sélectionnez ...';

// 	RANGO - RANK
$LNG['rank_0'] = 'Joueur';
$LNG['rank_1'] = 'Modérateur';
$LNG['rank_2'] = 'Opérateur';
$LNG['rank_3'] = 'Administrateur';

// 	TIEMPO - TIME
$LNG['time_days'] = 'Jours';
$LNG['time_hours'] = 'Heures';
$LNG['time_minutes'] = 'Minutes';
$LNG['time_seconds'] = 'Secondes';
//###########################################################//

$LNG['info_information'] = 'Soumettre les bugs à : <a href="%s" target="tracker">ultimateXnova Board</a><br>Ou bien Il n\'y a aucun support !';

//---------------	�SI O NO? - YES OR NO? - JA ODER NEIN?	------------------------//
$LNG['one_is_yes_1'] = 'Oui';
$LNG['one_is_yes_0'] = 'Non';

$LNG['one_is_no_1'] = 'Non';
$LNG['one_is_no_0'] = 'Oui';
//###########################################################//

//---------------	BOTONES - BUTTONS - BUTTONS	------------------------//
$LNG['button_submit'] = 'Envoyer';
$LNG['button_add'] = 'Ajouter';
$LNG['button_delete'] = 'Supprimer';
$LNG['button_filter'] = 'Filtrer';
$LNG['button_deselect'] = 'Déselectionnez';
$LNG['button_reset'] = 'Redémarrer';
$LNG['button_des_se'] = 'Sélectionner / Désélectionner tout';
//###########################################################//

//---------------	ID's	------------------------//
$LNG['input_id'] = 'ID';
$LNG['input_id_user'] = 'ID Joueur';
$LNG['input_id_planet'] = 'ID Planete';
$LNG['input_id_moon'] = 'ID Lune';
$LNG['input_id_p_m'] = 'ID Planete ou Lune';
$LNG['input_id_ally'] = 'ID Alliance';
//###########################################################//

//---------------	RECURSOS - RESOURCES - ROHSTOFFE	------------------------//
$LNG['resources_title'] = 'Ressources';
$LNG['count_res'] = 'Quantité de Ressources';
//###########################################################//

//---------------	OFICIALES - OFFICIERS - OFFIZIERE	------------------------//
$LNG['buildings_title'] = 'Bâtiments';
$LNG['ships_title'] = 'Vaisseaux';
$LNG['defenses_title'] = 'Défenses';
$LNG['researchs_title'] = 'Recherches';
$LNG['officers_title'] = 'Officiers';
//###########################################################//

//---------------	EDITOR	------------------------//
// MENU
$LNG['ad_forgiven_id'] = 'Vous devez entrer un ID !';


// RESEARCH

// OFFICERS

// RESOURCES

// SHIPS

// DEFENSE

// BUILDINGS
$LNG['ad_planet_id'] = 'ID Planète ou Lune';

// PERSONAL DATA

// ALLIANCES
$LNG['ad_ally_change_id'] = 'Changer le Leader de l\'alliance';
$LNG['ad_ally_user_id'] = '(Entrer ID joueur)';

// PLANETS AND MOONS
$LNG['ad_pla_change_id'] = 'Changer le titualire (Entrer ID Utilisateur)';
$LNG['ad_pla_delete_planet'] = 'Supprimer Planète';
$LNG['ad_pla_change_p'] = 'Changer la position de cette planète';

//###########################################################//

//---------------	BAN PANEL -------------------------------//
$LNG['bo_the_player'] = 'Joueur ';
$LNG['bo_the_player2'] = 'Le Joueur ';
$LNG['bo_banned'] = ' a été bannis avec succès.';
$LNG['bo_unbanned'] = ' Il a levé le bannissement correctement.';
$LNG['bo_username'] = 'Nom du Joueur';
$LNG['bo_vacaations'] = 'Vacances ?';
$LNG['bo_reason'] = 'Raison du bannissement';
$LNG['bo_time'] = 'Temps de bannissement';
$LNG['bo_vacation_mode'] = 'Mode Vacances';
$LNG['bo_ban_player'] = 'Bannir/Editer Bannisement';
$LNG['bo_unban_player'] = 'Liste des joueurs bannuis';
$LNG['bo_user_doesnt_exist'] = 'Le joueur n\'existe pas !';
$LNG['bo_user_select'] = 'Sélectionnez ...';
$LNG['bo_select_title'] = 'Afficher les noms commençant par';
$LNG['bo_suspended_panel'] = 'Outils de bannissement';
$LNG['bo_bbb_go_back'] = '[ Retour ]';
$LNG['bo_bbb_go_act'] = '[ Actualiser ]';
$LNG['bo_permanent'] = 'Ban permanent';
$LNG['bo_bbb_title_1'] = 'Système bannissement';
$LNG['bo_bbb_title_2'] = 'Quand le bannissement sera levé';
$LNG['bo_bbb_title_3'] = 'Système bannissement<br><font color=red>Note: Cet utilisateur est déjà banni !';
$LNG['bo_bbb_title_4'] = 'Pour soustraire des jours, des heures etc. Ajouter un signe ( - ) devant le nombre, Exemple : -5 ';
$LNG['bo_bbb_title_5'] = 'Banni jusqu\'à';
$LNG['bo_bbb_title_6'] = 'Changer date';
$LNG['bo_characters_1'] = 'Caractères disponibles : ';
$LNG['bo_characters_suus'] = '  (Banni)';
$LNG['bo_order_username'] = '[Ranger par Nom de Joueur]';
$LNG['bo_order_id'] = '[Ranger par ID Joueur]';
$LNG['bo_order_banned'] = '[Ranger par Joueurs bannis]';
$LNG['bo_total_users'] = 'Total Joueurs : ';
$LNG['bo_total_banneds'] = 'Total Joueurs bannis : ';
$LNG['bo_ban'] = 'Bannir';
$LNG['bo_unban'] = 'Dèbannir';
//###########################################################//

//---------------	ENCRYPTOR MD5  --------------------------//
$LNG['et_md5_encripter'] = 'Générateur MD5';
$LNG['et_pass'] = 'Mot de passe';
$LNG['et_result'] = 'Résultat';
$LNG['et_encript'] = 'Encrypter';
//###########################################################//

//---------------	STATS CONFIG 	------------------------//
$LNG['cs_title'] = 'Réglage des paramètres des statistiques';
$LNG['cs_point_per_resources_used'] = '1 point équivaut à';
$LNG['cs_resources'] = 'ressources';
$LNG['cs_users_per_block'] = 'Joueurs traités par bloc statistique (minimum sur 10)';
$LNG['cs_time_between_updates'] = 'Temps entre deux mises à jour de statistiques :';
$LNG['cs_minutes'] = 'Minutes';
$LNG['cs_points_to_zero'] = 'Retirer l’équipe des statistiques';
$LNG['cs_access_lvl'] = 'À partir du rang';
$LNG['cs_save_changes'] = 'Enregistrer les modifications';
$LNG['cs_timeact_1'] = 'La Dernière mise à jour a eu lieu à : ';
$LNG['cs_yes'] = 'Oui';
$LNG['cs_no'] = 'Non';
$LNG['cs_no_view'] = 'Cacher les Admins';

/*
$LNG['cs_fleets_on_block']				= 'Mise à jour des flottes par bloc ?';
$LNG['cs_banner_time_between_updates']	= 'Intervalle de temps entre les mises à jour de la bannière statistiques';
$LNG['cs_banner_title']					= 'Configurations des paramètres de la bannière statistiques';
*/
//###########################################################//

//---------------	ERROR LIST  ----------------------------//
$LNG['er_errors'] = 'Erreurs';
$LNG['er_error_list'] = 'Liste des erreurs';
$LNG['er_dlte_all'] = 'Supprimer Tout';
$LNG['er_type'] = 'Type';
$LNG['er_data'] = 'Date';
//###########################################################//

//---------------	MESSAGES LIST	------------------------//
$LNG['ml_id'] = '#ID';
$LNG['ml_type'] = 'Type';

/*
$LNG['ml_dlte_selection']				= 'Supprimer la sélection';
$LNG['ml_dlte_since']					= 'Supprimer depuis';
$LNG['ml_dlte_since_button']				= 'Supprimer jusqu\'à';
$LNG['ml_from']						= 'Depuis';
$LNG['ml_to']						= 'A';
$LNG['ml_content']					= 'Contenu';
$LNG['ml_see_all_messages']				= 'Voir tous les messages';
*/
//###########################################################//

//---------------	GLOBAL MESSAGE -------------------------//
$LNG['ma_all'] = 'Tous';
//###########################################################//

//---------------	OVERVIEW	------------------------//
$LNG['ow_title'] = 'Bienvenue sur ultimateXnova';
$LNG['ow_donate'] = 'Donation';
$LNG['ow_welcome_text'] = 'Bienvenue sur le server ultimateXnova';
$LNG['ow_overview'] = 'Panneau de configuration';
$LNG['ow_support'] = 'Support';
$LNG['ow_credits'] = 'Crédits';
$LNG['ow_forum'] = 'Forums';
$LNG['ow_proyect_leader'] = 'Chef de projet';
$LNG['ow_translator'] = 'Traducteurs';
$LNG['ow_special_thanks'] = 'Remerciements spéciaux';
$LNG['ow_file_detected'] = 'Le %s n\'a été trouvée. S\'il vous plaît renommer ou supprimer-le, puis votre jeu sera protégé.';
$LNG['ow_config_file_writable'] = 'Le fichier config.php est en mode écriture, nous vous recommandons de définir les permissions du fichier en CHMOD 444 (lecture seule).';
$LNG['ow_database_errors'] = 'Il y a des erreurs présentes !';
$LNG['ow_smtp_errors'] = 'Vérifiez vos paramètres SMTP ! - Actuellement aucun mails ne sont envoyés !';
$LNG['ow_dir_not_writable'] = './%s n’est pas accessible en écriture !';
$LNG['ow_none'] = 'Aucun avertissement';
$LNG['ow_news'] = 'Actualités';
$LNG['ow_updates'] = 'Dernières mises à jour';
$LNG['ow_developers'] = 'Développeurs';
//###########################################################//

//---------------	GAME CONFIG	    ------------------------//
$LNG['se_server_parameters'] = 'Paramètres serveur';
$LNG['se_game_name'] = 'Nom (Jeu)';
$LNG['se_uni_name'] = 'Nom (Univers)';
$LNG['se_lang'] = 'Langue';
$LNG['se_general_speed'] = 'Vitesse globale du jeu';
$LNG['se_energy_speed'] = 'Facteur d’énergie';
$LNG['se_normal_speed'] = 'Vitesse normale du Jeu : 1 <br> Vitesse de Jeu maximum recommandée : 20';
$LNG['se_normal_speed_resoruces'] = 'Vitesse normale de Production : 1 <br> Vitesse de Production maximum recommandée : 20';
$LNG['se_normal_speed_fleet'] = 'Vitesse normale des Flotte : 1 <br> Vitesse des Flottes maximum recommandée : 20';
$LNG['se_normal_speed_halt'] = 'Vitesse normale Expo : 1 <br> Paramètre recommandé maximum: 20';
$LNG['se_fleet_speed'] = 'Vitesse des Flottes';
$LNG['se_resources_producion_speed'] = 'Vitesse de Production des Ressources';
$LNG['se_expedition_speed'] = 'Vitesse d’expédition';
$LNG['se_forum_link'] = 'Lien vers votre Forum';
$LNG['se_server_op_close'] = 'Le jeu est-il fermé ?';
$LNG['se_server_status_message'] = 'Message quand le jeu est fermé';
$LNG['se_server_planet_parameters'] = 'Paramètre Planète Mère';
$LNG['se_initial_fields'] = 'Cases Planète Mère';
$LNG['se_fields'] = 'Cases';
$LNG['se_per_hour'] = 'Par heure';
$LNG['se_metal_production'] = 'Production de base en Métal';
$LNG['se_crystal_production'] = 'Production de base en Cristal';
$LNG['se_deuterium_production'] = 'Production de base en Deutérium';
$LNG['se_several_parameters'] = 'Paramètres divers du Serveur';
$LNG['se_title_admins_protection'] = 'Cochez la case si vous voulez que les administrateurs soient protégé contre toutes les formes d\'attaques';
$LNG['se_admin_protection'] = 'Protection Admin';
$LNG['se_debug_mode'] = 'Debug Mode';
$LNG['se_save_parameters'] = 'Enregistrer';
$LNG['se_configuration_title'] = 'Configuration';
$LNG['se_server_naame'] = 'Nom du Jeu';
$LNG['se_cookie_name'] = 'Nom du Cookie';
$LNG['se_cookie_advert'] = 'Si vous changez le nom du Cookie, tous les joueurs doivent se relogguer.<br>Les Cookies sont seulement utilisés dans une configuration multi-univers.<br>Le Nom du Cookie ne doit pas contenir d\'espaces !';
$LNG['se_debug_message'] = 'Le Mode Debug active l\'enregistrement de toutes les commandes SQL. Les administrateurs obtiennent une barre d\'état avec le nombre de requêtes SQL et les scripts d\'exécution.';
$LNG['se_def_cdr'] = 'Pourcentage des Défenses transformé en débris après une attaque';
$LNG['se_ships_cdr'] = 'Pourcentage des Flottes transformé en débris après une attaque';
$LNG['se_def_cdr_message'] = 'Pourcentage des Défenses transformé en débris après une attaque';
$LNG['se_ships_cdr_message'] = 'Pourcentage des Flottes transformé en débris après une attaque';
$LNG['se_noob_protect'] = 'Protection des débutants';
$LNG['se_noob_protect2'] = 'Limite de points de la protection';
$LNG['se_noob_protect3'] = 'Facteur de points de la protection';
$LNG['se_noob_protect_e2'] = 'La protection Newbie est active pour ce joueur jusqu\'à ce Score';
$LNG['se_noob_protect_e3'] = 'Cliquer ici pour voir plus d\'informations';
$LNG['se_recaptcha_whats'] = 'Qu\'est ce que reCAPTCHA ?';
$LNG['se_recaptcha_head'] = 'reCAPTCHA - Paramètres';
$LNG['se_recaptcha_desc'] = 'reCAPTCHA est un service gratuit CAPTCHA qui vous aide à bloquer les spam-bots.<br /> Pour utiliser ce service, une inscription à Google ou reCAPTCHA.net est nécessaire.';
$LNG['se_recaptcha_public'] = 'Clé Publique :';
$LNG['se_recaptcha_private'] = 'Clé Privée :';
$LNG['se_recaptcha_active'] = 'Activer reCAPTCHA';
$LNG['se_reg_closed'] = 'Clôre inscription';
$LNG['se_min_build_time'] = 'Temps de construction minimum';
$LNG['se_trader_head'] = 'Réglages Flotte Marchand';
$LNG['se_trader_ships'] = 'Vaisseaux repris par le ferrailleur';
$LNG['se_trader_charge'] = 'Frais du ferrailleur';
$LNG['se_player_settings'] = 'Réglages joueurs';
$LNG['se_days'] = 'Jours';
$LNG['se_del_oldstuff'] = 'Supprimer message après ';
$LNG['se_del_oldstuff_info'] = 'Supprimer les messages / rapports de bataille après X jours.';
$LNG['se_del_user_manually'] = 'Supprimer les comptes marqués après';
$LNG['se_del_user_manually_info'] = 'Jours après la dernière visite avant la suppression du nom, des messages et des données de connexion. Les planètes restent dans le jeu sans nom.';
$LNG['se_del_user_automatic'] = 'Supprimer les inactifs';
$LNG['se_del_user_automatic_info'] = 'Supprime les utilisateurs qui se s\'ont pas connecté après X jours.';
$LNG['se_del_user_sendmail'] = 'Rappel aux inactifs après';
$LNG['se_del_user_sendmail_info'] = 'Envoyer un rappel aux utilisateurs, après un nombre X de jours non connecté';
$LNG['se_sendmail_inactive'] = 'Activer les alertes emails';
$LNG['se_ref'] = 'Lien de parrainage';
$LNG['se_server_colonisation_config'] = 'Configuration de la colonisation';
$LNG['se_planets_min'] = 'Max Planéte sans recherche';
$LNG['se_planets_min_info'] = 'Dés le départ, le joueur a la possibilité d\'occuper le nombre spécifié de planétes';
$LNG['se_planets_tech'] = 'Montant maximum de colonies avec Astrophysique';
$LNG['se_planets_tech_info'] = 'Combien de planétes l\'utilisateur peut avoir avec Astrophysique';
$LNG['se_planets_officers'] = 'Nombre maximum de planéte supplémentaire par des officiers';
$LNG['se_planets_officers_info'] = 'Par niveau d\'officier, l\'utilisateur devrait avoir un nouveau nombre de planéte a coloniser';
$LNG['se_planets_per_tech'] = 'Planétes supplémentaires par niveau d\'astrophysique';
$LNG['se_planets_per_tech_info'] = 'Quantité de colonies déverrouiller par niveau';
$LNG['se_ref_active'] = 'Activer les lien de parrainage';
$LNG['se_ref_active_info'] = 'Lien de parrainage donne aux joueurs la possibilité de renvoyer plus d\'amis. Cela vous donnera des bonus de joueurs';
$LNG['se_ref_bonus'] = 'Bonus par ami';
$LNG['se_ref_bonus_info'] = 'Nombre de matière noire, l\'utilisateur obtient le recrutement par utilisateur.';
$LNG['se_ref_minpoints'] = 'Des points de bonus pour les Min';
$LNG['se_ref_minpoints_info'] = 'L\'utilisateur a renvoyé d\'atteindre ces seuils afin que l\'utilisateur obtient son bonus promotionnel.';
$LNG['se_ref_max_referals'] = 'Saisi maximale';
$LNG['se_ref_max_referals_info'] = 'Nombre maximum de joueurs recruté par utilisateur';
$LNG['se_silo_factor'] = 'Taille silo de missiles';
$LNG['se_silo_factor_info'] = 'Facteur de la taille du silo';
$LNG['se_min_build_time_info'] = 'Ici vous ajustez le minimum de temps de construction pour les Bâtiments, Recherches, ainsi que les Flottes et Défenses. Cette valeur par défaut est de 1 seconde.<br>Si 0 est tapé, la fonction est désactivée<br><font color=orange>Attention - Dans certains cas, des bugs peuvent survenir si la valeur 0 est est entrée ! </font>';
$LNG['se_news_head'] = 'Paramètres Actualités';
$LNG['se_news_active'] = 'Ativer actualités';
$LNG['se_news_limit'] = 'Max 255 Caractères!';
$LNG['se_news_info'] = 'Si cette fonction est désactivée, les actualités seront supprimés de la Vue générale.';
$LNG['se_news'] = 'Actualités';
$LNG['se_verfiy_mail'] = 'Vérification de l\'adresse Mail';
$LNG['se_verfiy_mail_info'] = 'Si ce paramètre est actif, les joueurs devront cliquer sur un lien d\'activation qui leur ait envoyé par email.<br>Note: Cela nécessite que les paramètres SMTP pour le serveur SMTP soient remplis ci-dessous.';
$LNG['se_smtp'] = 'Paramètres SMTP';
$LNG['se_smtp_info'] = 'Entrez votre serveur SMTP ici. Cela permet au logiciel ultimateXnova de communiquer avec vos joueurs à travers votre serveur SMTP.';
$LNG['se_mail_active'] = 'Envoyer des e-mails';
$LNG['se_mail_use'] = 'Envoyer via';
$LNG['se_mail_sel_0'] = 'PHP mail() Fonction';
$LNG['se_mail_sel_1'] = 'Sendmail / Qmail';
$LNG['se_mail_sel_2'] = 'Authentification SMTP';
$LNG['se_smail_path'] = 'Chemin pour envoyer un mail / Qmail';
$LNG['se_smtp_host'] = 'Hôte SMTP :';
$LNG['se_smtp_host_info'] = 'Tappez l\'adresse de votre serveur SMTP ici.';
$LNG['se_smtp_ssl'] = 'Chiffrement';
$LNG['se_smtp_ssl_1'] = 'Automatique';
$LNG['se_smtp_ssl_2'] = 'SSL';
$LNG['se_smtp_ssl_3'] = 'TLS';
$LNG['se_smtp_ssl_info'] = 'Ici vous pouvez choisir si une connexion sécurisée entre votre serveur SMTP et le serveur web doit être construite. Cela est nécessaire dans de rares cas';
$LNG['se_smtp_port'] = 'PORT SMTP :';
$LNG['se_smtp_port_info'] = 'Tapez le port de votre serveur SMTP ici ... <br> Le Port SMTP Standard est : 25';
$LNG['se_smtp_user'] = 'Username SMTP : ';
$LNG['se_smtp_pass'] = 'Mot de passe SMTP : ';
$LNG['se_smtp_sendmail'] = 'Expéditeur SMTP :';
$LNG['se_smtp_sendmail_info'] = 'C\'est là que votre courrier revient. L\'adresse courriel de retour entré ici, n\'a pas besoin d\'être la même que l\'adresse électronique d\'envoi';
$LNG['se_ftp'] = 'Paramètres FTP';
$LNG['se_ftp_info'] = 'Votre logiciel ultimateXnova est livré avec la capacité de se mettre à jour directement depuis le serveur ultimateXnova via FTP. Pour profiter de cette fonctionnalité, vous aurez besoin de configurer un compte FTP sur votre serveur, puis entrez les informations requises ci-dessous. Cela ne créera pas un problème de sécurité pour vous comme le logiciel ultimateXnova a besoin de cette information pour faire le transfert de fichiers physique depuis votre serveur.';
$LNG['se_ftp_host'] = 'Hôte FTP :';
$LNG['se_ftp_user'] = 'Utilisateur FTP :';
$LNG['se_ftp_pass'] = 'Mot de passe FTP :';
$LNG['se_ftp_dir'] = 'Répertoire FTP Jeu :';
$LNG['se_ftp_dir_info'] = 'Entrez le chemin vers le répertoire racine de votre jeu ici. Le chemin doit commencer par une barre oblique ! <br> Exemple: /public_html ou / public_html/jeu';
$LNG['se_google'] = 'Paramètres Google Analytics';
$LNG['se_google_info'] = 'Google Analytics est une solution qui vous permet d\'acquérir de précieuses connaissances dans le trafic sur votre serveur web, et l\'impact de vos stratégies de marketing. Grâce à ses fonctions puissantes, flexibles, et conviviales, vous pouvez désormais accéder à vos données, analyser et afficher des informations sur votre site web de façon novatrice. Avec Google Analytics, vous pouvez maintenant créer votre publicité ciblée directement sur vos campagnes de marketing, et développer des sites Web avec des taux de conversion élevés.';
$LNG['se_google_active'] = 'Activer Google Analytics ?';
$LNG['se_google_key'] = 'Clé Google Analytics';
$LNG['se_google_key_info'] = 'Une fois inscrit, Google vous fournira une clé pour identifier votre site web, pour son logiciel Google Analytics. Par exemple, Cela commence toujours avec UC : UC -13185300-3 ';
$LNG['se_ttf_file'] = 'Chemin vers le fichier FFT';
$LNG['se_ttf_file_info'] = 'Le FTT est nécessaire afin d\'afficher les caractères cyrilliques bannière des statistiques ou des caractères chinois';
$LNG['se_deuterium_cost_galaxy'] = 'Deutérium par clic dans la galaxie';
$LNG['se_deuterium_cost_galaxy_info'] = 'Coûts par clic du deutérium  dans la galaxie';
$LNG['se_max_galaxy'] = 'Galaxies';
$LNG['se_max_galaxy_info'] = 'Nombre maximum de galaxies dans l\'univers';
$LNG['se_max_system'] = 'Systèmes par galaxie';
$LNG['se_max_system_info'] = 'Nombre maximum de Système solaire dans l\'univers';
$LNG['se_max_planets'] = 'Planètes par système';
$LNG['se_max_planets_info'] = 'Nombre maximum de planètes dans un système.';
$LNG['se_min_player_planets'] = 'Planètes Minimum / Joueurs';
$LNG['se_max_player_planets_info'] = 'Nombre maximum de colonies sans recherche';
$LNG['se_max_player_planets'] = 'Planètes Maximum / Joueurs';
$LNG['se_min_player_planets_info'] = 'Number of maximum colonies with research';
$LNG['se_planet_factor'] = 'Taille des colonies';
$LNG['se_planet_factor_info'] = 'Taille Planète multiplicateur';
$LNG['se_max_elements_build'] = 'Ordres dans la file de construction';
$LNG['se_max_elements_build_info'] = 'Nombre maximum d\'emplois dans la file d\'attente de construction ';
$LNG['se_max_elements_tech'] = 'Ordres en recherche';
$LNG['se_max_elements_tech_info'] = 'Nombre maximum d\'emplois dans la boucle de recherche';
$LNG['se_max_elements_ships'] = 'Ordres au chantier spatial';
$LNG['se_max_elements_ships_info'] = 'Nombre maximum d\'emplois dans le chantier naval';
$LNG['se_max_fleet_per_build'] = 'Unités par ordre';
$LNG['se_max_fleet_per_build_info'] = 'Nombre maximum d\'unités par ordre dans le chantier naval';
$LNG['se_max_overflow'] = 'Excédent quand le hangar est plein';
$LNG['se_max_overflow_info'] = 'Combien de ressources peuvent être produites dans le facteur de roulements complète';
$LNG['se_moon_factor'] = 'Facteur chance de lune';
$LNG['se_moon_factor_info'] = 'Le facteur augmente les chances d\'une nouvelle lune';
$LNG['se_moon_chance'] = 'Max Lune chances';
$LNG['se_moon_chance_info'] = 'Chance maximale de formation d’une lune.';
$LNG['se_darkmatter_cost_trader'] = 'Coût du marchand';
$LNG['se_darkmatter_cost_trader_info'] = 'Frais en la matière noire pour le commerçant';
$LNG['se_simulator_cost'] = 'Simulation de combat';
$LNG['se_simulator_cost_info'] = 'Matière noire par simulation. 0 = gratuit.';
$LNG['se_factor_university'] = 'Université : temps gagné par niveau';
$LNG['se_factor_university_info'] = 'Spécifie être réduit par le pourcentage de la recherche universitaire par niveau';
$LNG['se_max_fleets_per_acs'] = 'Flottes par attaque groupée';
$LNG['se_max_fleets_per_acs_info'] = 'Nombre maximal de flottes dans une attaque groupée.';
$LNG['se_vmode_min_time'] = 'Durée minimale du mode vacances';
$LNG['se_vmode_min_time_info'] = 'Spécifie combien de temps un utilisateur doit être au moins en mode vacances. (en secondes)';
$LNG['se_gate_wait_time'] = 'Attente de la porte de saut';
$LNG['se_gate_wait_time_info'] = 'Indique combien de fois les portes de saut peut être utiliser (en secondes)';
$LNG['se_metal_start'] = 'Démarrer en métal';
$LNG['se_metal_start_info'] = 'Indique combien de métal est présent sur la nouvelle planète.';
$LNG['se_crystal_start'] = 'Démarrer en Cristal';
$LNG['se_crystal_start_info'] = 'Indique combien de cristal est présent sur la nouvelle planète.';
$LNG['se_deuterium_start'] = 'Démarrer en deuterium';
$LNG['se_deuterium_start_info'] = 'Indique combien de deuterium est présent sur la nouvelle planète.';
$LNG['se_darkmatter_start'] = 'Pour les nouveaux joueurs';
$LNG['se_darkmatter_start_info'] = 'Indique combien de matière noire gagner le nouveaux utilisateurs.';
$LNG['se_debris_moon'] = 'Supprimer le champ de débris après la formation d’une lune';
$LNG['se_debris_moon_info'] = 'Efface le TF, après qu\'une lune était originaire.';
$LNG['se_buildlist'] = 'Liste des paramètres de construction';
$LNG['se_timzone'] = 'Fuseau Horaire';
$LNG['se_max_dm_missions'] = 'Recherches de matière noire simultanées';
$LNG['se_alliance_create_min_points'] = 'Nombre minimum de points pour rejoindre une alliance.';
$LNG['se_disclaimerAddress'] = 'Adresse';
$LNG['se_disclaimerPhone'] = 'Numéro de téléphone';
$LNG['se_disclaimerMail'] = 'Adresse E-mail';
$LNG['se_disclaimerNotice'] = 'Plus d\'informations';
$LNG['se_show_not_learned_ships'] = "Afficher les vaisseaux qui ne sont pas encore recherchés";
$LNG['se_show_not_learned_buildings'] = "Afficher les bâtiments qui ne sont pas pas encore recherchés";
$LNG['se_show_not_learned_tech'] = "Afficher les technologies qui ne sont pas encore recherchées";
$LNG['se_show_tech_without_research_center'] = "Afficher les technologies avant la construction du centre de recherche";
$LNG['se_show_ships_without_shipyard'] = "Afficher les vaisseaux avant la construction du chantier spatial";

//###########################################################//

/*$LNG['se_name']                            		= 'Nom';*/
//---------------	MODERATION	------------------------//
//	PERMISSIONS
$LNG['mod_title'] = 'Pouvoirs Admin';
$LNG['mod_range'] = 'Grade';
$LNG['mod_power_view'] = 'Pouvoir d\'observation';
$LNG['mod_power_edit'] = 'Editer Pouvoirs';
$LNG['mod_power_config'] = 'Pouvoir configurer le jeu';
$LNG['mod_power_tools'] = 'Pouvoir manipuler les outils';
$LNG['mod_power_loog'] = 'Vos actions sur le panneau de configuration seront sauvées dans le fichier historique.';

//	AUTHLEVELS
$LNG['ad_authlevel_insert_id'] = 'Entrer manuellement ID (Optionnel)';

//###########################################################//
/*$LNG['ff_flying_fleets']        			= 'Flottes en Vol';*/

//---------------	FLYING FLEETS	------------------------//


//###########################################################//
/*
$LNG['ff_ammount']                			= 'Nombre';
$LNG['ff_beginning']            			= 'Joueur';
$LNG['ff_departure']            			= 'Originaire de';
$LNG['ff_departure_hour']        			= 'Heure de départ';
$LNG['ff_objective']            			= 'Objectif';
$LNG['ff_arrival']                			= 'Destination';
$LNG['ff_hold_position']        			= 'Maintien Position';
$LNG['ff_arrival_hour']        				= 'Heure d\'arrivée';
$LNG['ff_go_back_now']            			= 'Retour';
$LNG['ff_delete_succes']        			= 'Vol supprimé avec succès!';
$LNG['ff_goback_succes']        			= 'La Flotte retourne maintenant à son point d\'origine';
*/
//###########################################################//

//---------------	UPDATE STATS	------------------------//
$LNG['sb_top_memory'] = 'Crête Mémoire: %p KB / max. %m KB <br>';
$LNG['sb_final_memory'] = 'Mémoire utilisée à la fin : %e KB / max. %m KB<br>';
$LNG['sb_start_memory'] = 'Mémoire utilisée au début : %i KB / max. %m KB<br>';
$LNG['sb_stats_update'] = 'Durée : %s secondes';
$LNG['sb_stats_updated'] = 'Points recalculés.';
$LNG['sb_sql_counts'] = 'Requêtes SQL : %d';

//###########################################################//

//---------------	LISTA DE USUARIOS - USERS LIST	------------------------//
$LNG['ul_sure_you_want_dlte'] = 'Etes-vous sûr de vouloir supprimer ?';
//###########################################################//

//---------------	MENU	------------------------//
$LNG['mu_flying_fleets'] = 'Flottes en vol';
$LNG['mu_user_list'] = 'Liste des joueurs';
$LNG['mu_planet_list'] = 'Liste des Planètes';
$LNG['mu_manual_points_update'] = 'Mettre à jour les Points manuellement';
$LNG['mu_chat'] = 'Configuration du chat';
$LNG['mu_module'] = 'Modules';
$LNG['mu_mod_update'] = 'Contrôle Mod Version';
$LNG['mu_game_info'] = 'Information';
$LNG['mu_news'] = 'Actualités';
$LNG['mu_cronjob'] = 'Tâches cron';
$LNG['mu_logs'] = 'Admin-Log';
$LNG['mu_bots'] = "Bots";
$LNG['mu_create_universe'] = "Créer un Nouvel Univers";

$LNG['vt_error'] = 'Le Hash du fichier n\'est pas disponible ! Effectuer une mise à jour';
$LNG['vt_fail'] = 'Fichiers modifiès';
$LNG['vt_info'] = 'Cette liste contient les fichiers qui ont été modifier, et ne pas correspondre à l\'original.<br>Si vous n\'avez pas changé le jeu lui-même, remplacez les fichiers avec les originaux.';
/*$LNG['mu_update']                	= 'Mise à jour du jeu';*/
$LNG['vt_head'] = 'Vèrifier les fichiers du jeu';
$LNG['vt_filephp'] = 'PHP File';
$LNG['vt_filetpl'] = 'Fichiers Template';
$LNG['vt_filecss'] = 'Fichiers CSS';
$LNG['vt_filejs'] = 'Fichiers Java Script';
$LNG['vt_fileimg'] = 'Fichiers Image';
$LNG['vt_filehtaccess'] = 'Fichiers HTACESS';
$LNG['vt_all'] = 'Tous les fichiers';
$LNG['vt_fileok'] = 'Fichiers Ok';
$LNG['vt_filefail'] = 'Fichiers modifier';
$LNG['vt_filenew'] = 'Nouveau fichier';
$LNG['vt_fileerror'] = 'Erreur';
$LNG['vt_loadfile'] = 'Chargement de la listes des fichiers';

//###########################################################//

$LNG['cc_cache_clear'] = 'Cache vidé. Tous les joueurs rechargent les fichiers.';

//---------------	RESET UNIVERSE	------------------------//
$LNG['re_reset_universe'] = 'Reset Univers';
$LNG['re_reset_universe_confirmation'] = 'En cliquant sur OK, vous réinitialisez votre univers à son état par défaut. Cette opération ne peut être inversée ! Il est de votre responsabilité de faire une sauvegarde de votre base de données <br> Toutefois, si vous faites un * Redémarrage * de votre univers, les comptes ne seront pas supprimés.';
$LNG['re_player_and_planets'] = 'Joueurs et planètes';
$LNG['re_reset_player'] = 'Réinitialiser joueur (supprimer tous)';
$LNG['re_reset_planets'] = 'Supprimer les colonies';
$LNG['re_defenses_and_ships'] = 'Vaisseaux et Défenses';
$LNG['re_defenses'] = 'Reset Defenses';
$LNG['re_ships'] = 'Reset Vaisseaux';
$LNG['re_reset_hangar'] = 'Reset Queues Vaisseaux et Défenses';
$LNG['re_buldings'] = 'Bâtiments';
$LNG['re_buildings_pl'] = 'Reset Bâtiments Planétaires';
$LNG['re_buildings_lu'] = 'Reset Bâtiments Lunaires';
$LNG['re_reset_buldings'] = 'Reset Queues Bâtiments';
$LNG['re_inve_ofis'] = 'Recherches et Officiers';
$LNG['re_ofici'] = 'Reset Officiers';
$LNG['re_investigations'] = 'Reset Recherches';
$LNG['re_reset_invest'] = 'Reset Queues Recherches';
$LNG['re_resources'] = 'Ressources';
$LNG['re_resources_dark'] = 'Reset Matière noire';
$LNG['re_resources_met_cry'] = 'Reset métal, cristal et deutérium';
$LNG['re_general'] = 'Général';
$LNG['re_reset_moons'] = 'Supprimer les lunes';
$LNG['re_reset_notes'] = 'Reset Notes';
$LNG['re_reset_rw'] = 'Reset Rapports de Combats';
$LNG['re_reset_buddies'] = 'Reset Listes d\'amis';
$LNG['re_reset_allys'] = 'Supprimer les alliances';
$LNG['re_reset_fleets'] = 'Supprimer les flottes en vol';
$LNG['re_reset_errors'] = 'Reset Listes erreurs';
$LNG['re_reset_banned'] = 'Reset Bannissements';
$LNG['re_reset_messages'] = 'Reset Messages';
$LNG['re_reset_statpoints'] = 'Reset Statistiques';
$LNG['re_reset_all'] = 'Reset Univers';
$LNG['re_reset_excess'] = 'Options redémarrées avec Succès !';
//###########################################################//

//---------------	INFORMACI�N DE CUENTAS - DATA ACCOUNTS	------------------------//
$LNG['ac_user_id_required'] = 'Vous devez sélectionner un Joueur !';
$LNG['ac_select_one_id'] = 'SVP choisissez seulement un Joueur !';
$LNG['ac_no_character'] = 'Pas de lettres, seulement des nombres !';
$LNG['ac_select_id_num'] = 'Ecrire ID# manuellement (Optionnel)';
$LNG['ac_select_username'] = 'Sélectionnez Joueur';
$LNG['ac_username_doesnt'] = 'Pas de Joueur correspondant!';
$LNG['ac_title'] = 'Détails Compte';
$LNG['ac_title_entry'] = 'Detaillé';
$LNG['ac_more'] = '(Plus)';
$LNG['ac_no_ally'] = 'Pas d\'Alliance';
$LNG['ac_moon'] = 'Lune';
$LNG['ac_enter_user_id'] = 'Selectionnez Joueurs';
$LNG['ac_minimize_maximize'] = 'Réduire/Agrandir';
$LNG['ac_account_data'] = 'Données Utilisateur';
$LNG['ac_name'] = 'Nom';
$LNG['ac_checkip_title'] = 'Vérification IP';
$LNG['ac_mail'] = 'Email';
$LNG['ac_perm_mail'] = 'Email Permanent';
$LNG['ac_auth_level'] = 'Grade';
$LNG['ac_on_vacation'] = 'En mode Vacances ?';
$LNG['ac_banned'] = 'Bannis ?';
$LNG['ac_alliance'] = 'Alliance';
$LNG['ac_reg_ip'] = 'Enregistrement IP';
$LNG['ac_last_ip'] = 'Dernière IP';
$LNG['ac_home_planet_id'] = 'ID Planète Mère';
$LNG['ac_home_planet_coord'] = 'Coordonnées de la planète Mère';
$LNG['ac_user_system'] = 'Information Joueur';
$LNG['ac_detailed_planet_moon_info'] = 'Détails des Planètes et Lunes';
$LNG['ac_id_names_coords'] = 'ID, Nom and Coordonnées';
$LNG['ac_coords'] = 'Coordonnées';
$LNG['ac_diameter'] = 'Diamètre';
$LNG['ac_fields'] = 'Cases';
$LNG['ac_temperature'] = 'Temp.';
$LNG['ac_officers_research'] = 'Recherches et Officiers';
$LNG['ac_recent_destroyed_planets'] = 'Planètes détruites récemment';
$LNG['ac_no_moons'] = 'Le Joueur n\'a pas de Lunes';
$LNG['ac_total_points'] = 'Total : ';
$LNG['ac_points_count'] = 'Score | Compte';
$LNG['ac_ranking'] = 'Classement';
$LNG['ac_see_ranking'] = 'Voir Statistiques';
$LNG['ac_ally_ranking'] = 'Statistiques Alliances';
$LNG['ac_user_ranking'] = 'Statistiques Joueur';
$LNG['ac_register_time'] = 'Enregistré';
$LNG['ac_register_ally_time'] = 'Date Création';
$LNG['ac_act_time'] = 'Date de la dernière activité';
$LNG['ac_info_ally'] = 'Infos Alliance';
$LNG['ac_leader'] = 'Leader';
$LNG['ac_tag'] = 'TAG';
$LNG['ac_name_ali'] = 'Nom Complet';
$LNG['ac_ext_text'] = 'Texte externe';
$LNG['ac_int_text'] = 'Texte interne';
$LNG['ac_sol_text'] = 'Texte de candidature';
$LNG['ac_image'] = 'Logs Alliance';
$LNG['ac_ally_web'] = 'Website Alliance';
$LNG['ac_total_members'] = 'Nombre de Membres';
$LNG['ac_no_text_ext'] = 'L\'Alliance n\a pas de Texte externe';
$LNG['ac_no_text_int'] = 'L\'Alliance n\a pas de Texte interne';
$LNG['ac_no_text_sol'] = 'L\'Alliance n\a pas de Texte de candidature';
$LNG['ac_no_img'] = 'L\'Alliance n\a pas de Logo';
$LNG['ac_no_web'] = 'L\'Alliance n\a pas de Site Internet';
$LNG['ac_view_image'] = 'Voir image dans une autre fenêtre';
$LNG['ac_view_image2'] = 'Voir Image';
$LNG['ac_view_text_ext'] = 'Montrer Texte externe';
$LNG['ac_view_text_int'] = 'Montrer Texte interne';
$LNG['ac_view_text_sol'] = 'Montrer Application Text';
$LNG['ac_moons_no'] = '<font color=red>(Pas de Lune)</font>';
$LNG['ac_urlnow'] = 'URL: ';
$LNG['ac_time_destroyed'] = 'Date de la Destruction Totale';
$LNG['ac_is_not_destroyed'] = '<font color=red>(Il n\'y a pas eu de Planètes détruites récemment)</font>';
$LNG['ac_no_alliance'] = '<font color=red>(Pas d\'Alliance)</font>';
$LNG['ac_ali_text_11'] = 'Texte externe';
$LNG['ac_ali_text_22'] = 'Texte interne';
$LNG['ac_ali_text_33'] = 'Texte de candidature';
$LNG['ac_ali_logo_11'] = 'Logs Alliance';
$LNG['ac_ali_idid'] = 'ID:';
$LNG['ac_suspended_title'] = 'Bannissements';
$LNG['ac_suspended_time'] = 'Bannis';
$LNG['ac_suspended_longer'] = 'Jusqu\'à';
$LNG['ac_suspended_reason'] = 'Raison';
$LNG['ac_suspended_autor'] = 'Bannis pour';
$LNG['ac_note_k'] = '<table><tr><th width=10%><font color=lime>T+</font></th><th>Dépasse les Milliards</th></tr>';
$LNG['ac_leyend'] = '[ Légende ]';
$LNG['ac_no_rank_level'] = 'Vous n\'avez pas l\' autorisation suffisante pour voir les informations sur ce joueur !';
/*
$LNG['ac_note_k']					.= '<tr><th width=10%><font color=lime>T</font></th><th>Mille Milliards et Plus</th></tr>';
$LNG['ac_note_k']					.= '<tr><th width=10%><font color=lime>B</font></th><th>Milliards et Plus</th></tr>';
$LNG['ac_note_k']					.= '<tr><th width=10%><font color=lime>M</font></th><th>Millions et Plus</th></tr>';
$LNG['ac_note_k']					.= '<tr><th width=10%><font color=lime>K</font></th><th>Mille et Plus</th></tr></table>';
*/
//###########################################################//

//---------------	ADVANCED SEARCH	------------------------//
$LNG['se_no_data'] = "Il n\'y a pas de données";
$LNG['se_intro'] = 'Mot ou mot-clé';
$LNG['se_users'] = 'Joueurs';
$LNG['se_planets'] = 'Planètes';
$LNG['se_moons'] = 'Lunes';
$LNG['se_allys'] = 'Alliances';
$LNG['se_suspended'] = 'Bannis';
$LNG['se_vacations'] = 'Vacances';
$LNG['se_authlevels'] = 'Administrateurs';
$LNG['se_inactives'] = 'Inactifs';
$LNG['se_planets_act'] = 'Planètes Actives';
$LNG['se_type_typee'] = 'Taper';
$LNG['se_type_all'] = 'Recherche normal';
$LNG['se_type_exact'] = 'Expression exacte';
$LNG['se_type_last'] = 'Commencer avec n\'importe quels termes';
$LNG['se_type_first'] = 'finir avec n\'importe quels termes';
$LNG['se_search'] = 'Chercher';
$LNG['se_name'] = 'Nom';
$LNG['se_id_owner'] = 'ID du propriétaire';
$LNG['se_galaxy'] = 'Galaxie';
$LNG['se_system'] = 'Système';
$LNG['se_planet'] = 'Planète';
$LNG['se_tag'] = 'TAG';
$LNG['se_email'] = 'Email';
$LNG['se_auth'] = 'Grade';
$LNG['se_activity'] = 'Dernière activité';
$LNG['se_ban'] = 'Bannis';
$LNG['se_vacat'] = 'Vacances';
$LNG['se_ban_reason'] = 'Raison';
$LNG['se_ban_time'] = 'Bannis';
$LNG['se_ban_limit'] = 'Jusqu\'à';
$LNG['se_ban_author'] = 'Bannis pour';
$LNG['se_search_title'] = 'Recherche avancée';
$LNG['se_order_list_now'] = 'Ordre de la recherche';
$LNG['se_input_name'] = 'Nom';
$LNG['se_input_g'] = 'Galaxie';
$LNG['se_input_s'] = 'Système';
$LNG['se_input_p'] = 'Planète';
$LNG['se_input_inacti'] = 'Inactivité';
$LNG['se_input_submit'] = 'Soumettre';
$LNG['se_input_authlevel'] = 'Autorité';
$LNG['se_input_email'] = 'EMail';
$LNG['se_input_time'] = 'Temps';
$LNG['se_input_longer'] = 'Durée';
$LNG['se_input_authlevel'] = 'Autorité';
$LNG['se_input_prop'] = 'Propriétaire';
$LNG['se_input_asc'] = 'Croissant';
$LNG['se_input_desc'] = 'Décroissant';
$LNG['se_input_activity'] = 'Activité';
$LNG['se_input_register'] = 'Enregistrement';
$LNG['se_input_members'] = 'Nombre de Membres';
$LNG['se_input_members2'] = 'Membres';
$LNG['se_input_have_moon'] = 'A-t\'il une Lune? ';
$LNG['se_input_ip'] = 'IP';
$LNG['se_input_a'] = 'A';
$LNG['se_input_d'] = 'D';
$LNG['se_input_hay'] = 'Il y a ';
$LNG['se_input_inact'] = 'inactif(s)';
$LNG['se_input_susss'] = ' bannis';
$LNG['se_input_admm'] = ' Administrateurs';
$LNG['se_input_allyy'] = ' Alliances';
$LNG['se_input_planett'] = ' Planètes';
$LNG['se_input_moonn'] = ' Lunes';
$LNG['se_input_userss'] = ' Utilisateurs';
$LNG['se_input_vacatii'] = ' Utilisateurs en vacances';
$LNG['se_input_connect'] = ' Utilisateurs en ligne';
$LNG['se_input_act_pla'] = ' Planètes actives';
$LNG['se_filter_title'] = 'Filtrer';
$LNG['se_search_in'] = 'Pour';
$LNG['online_users'] = 'En Ligne';
$LNG['se_limit'] = 'Limite';
$LNG['se_pagees'] = 'Pages';
$LNG['se_time_of_page'] = 'Page créée en ';
$LNG['se_expand'] = 'Développer';
$LNG['se_contrac'] = 'Réduire';
$LNG['se__next'] = 'Suivant';
$LNG['se__before'] = 'Précédent';
$LNG['se_search_info'] = 'Chercher';
$LNG['se_asc_desc'] = 'Croissant/Décroissant';
$LNG['se_search_order'] = 'Ordre';
$LNG['se_search_edit'] = 'Editer';
$LNG['se_delete_succes_p'] = 'Supprimé avec succès';
$LNG['se_confirm_planet'] = 'La Planète (principale ou colonie) sélectionnée va être complètement supprimée, souhaitez-vous continuez ? Nom de la Planète :';

// B�SQUEDA EN TABLA DE USUARIOS
$LNG['se_search_users_0'] = 'ID';
$LNG['se_search_users_1'] = 'Nom';
$LNG['se_search_users_2'] = 'Email';
$LNG['se_search_users_3'] = 'Dernière Activité';
$LNG['se_search_users_4'] = 'Date d\'enregistrement';
$LNG['se_search_users_5'] = 'Dernière IP';
$LNG['se_search_users_6'] = 'Autorité';
$LNG['se_search_users_7'] = 'Bannis ?';
$LNG['se_search_users_8'] = 'Vaccances ?';

// B�SQUEDA EN TABLA DE PLANETAS
$LNG['se_search_planets_0'] = 'ID';
$LNG['se_search_planets_1'] = 'Nom';
$LNG['se_search_planets_2'] = "Porpiétaire";
$LNG['se_search_planets_3'] = "Dernière Activité";
$LNG['se_search_planets_4'] = "Galaxie";
$LNG['se_search_planets_5'] = "Système";
$LNG['se_search_planets_6'] = "Planète";
$LNG['se_search_planets_7'] = "A-t\'il une Lune ?";

// B�SQUEDA EN TABLA DE SUSPENDIDOS
$LNG['se_search_banned_0'] = 'ID';
$LNG['se_search_banned_1'] = 'Nom';
$LNG['se_search_banned_2'] = "Date de bannissement";
$LNG['se_search_banned_3'] = "Date de débannissement";
$LNG['se_search_banned_4'] = "Raison";
$LNG['se_search_banned_5'] = "Auteur";

// B�SQUEDA EN TABLA DE LA ALIANZA
$LNG['se_search_alliance_0'] = 'ID';
$LNG['se_search_alliance_1'] = 'Nom';
$LNG['se_search_alliance_2'] = "TAG";
$LNG['se_search_alliance_3'] = "Leader";
$LNG['se_search_alliance_4'] = "Date de Création";
$LNG['se_search_alliance_5'] = "Nombre de Membres";
//###########################################################//

//---------------	CREADOR - MAKER	------------------------//
$LNG['new_creator_title'] = 'Créateur';
$LNG['new_creator_title_u'] = 'Créer/supprimer Joueurs';
$LNG['new_creator_title_p'] = 'Créer/supprimer Planètes';
$LNG['new_creator_title_l'] = 'Créer/supprimer Lunes';
$LNG['new_creator_coor'] = 'Coordonnées';
$LNG['new_creator_go_back'] = '[ Retour au Menu ]';
$LNG['new_creator_refresh'] = '[ Actualiser ]';
$LNG['uni_reg'] = 'Univers';
$LNG['user_reg'] = 'Nom';
$LNG['pass_reg'] = 'Mots de passe';
$LNG['pass2_reg'] = 'Mots de passe (2éme fois)';
$LNG['email_reg'] = 'Email';
$LNG['email2_reg'] = 'Email (2éme fois)';
$LNG['lang_reg'] = 'Langue';

//	CREADOR DE USUARIOS - USERS MAKER
$LNG['new_title'] = 'Ajouter un nouvel utilisateur';
$LNG['new_user_success'] = 'Utilisateur créé avec succès';
$LNG['new_add_user'] = 'Ajouter un utilisateur';
$LNG['new_range'] = 'Grade';
$LNG['new_coord'] = 'Coordonnées';
$LNG['new_email'] = 'E-mail';
$LNG['new_pass'] = 'Mot de passe';
$LNG['new_name'] = 'Nom';
/*
$LNG['new_only_numbers']				= 'Les coordonnées ne doivent contenir que des nombres !';
$LNG['new_error_coord']					= "Les Coordonnées sont incorrectes !";
$LNG['new_complete_all']				= 'Insérer toutes les données';
$LNG['new_error_name']					= 'Le nom d\'utilisateur est déjà utilisé !';
$LNG['new_error_email']					= 'Email déjà utilisé !';
$LNG['new_error_email2']				= 'Email invalide !';
$LNG['new_error_passw']					= 'Le Mot de passe doit contenir au moins 4 caractères ou chiffres!';
$LNG['new_error_galaxy']				= 'Les coordonnées spécifiées sont déjà utilisées!';
*/

//	CREADOR DE PLANETAS - PLANETS MAKER
$LNG['po_galaxy'] = 'Galaxie';
$LNG['po_system'] = 'Système solaire';
$LNG['po_planet'] = 'Planète';
$LNG['po_colony'] = 'Colonie';
$LNG['po_fields_max'] = 'Cases';
$LNG['po_coor_1'] = 'Coordonnées';
$LNG['po_add_planet'] = 'Ajouter Planète';
$LNG['po_delete_planet'] = 'Supprimer Planète';
$LNG['po_name_planet'] = 'Nom de la Planète';
$LNG['po_complete_all'] = 'Données invalides ou coordonnées déjà utilisées !';
$LNG['po_complete_all2'] = 'Erreur dans les coordonnées !';
$LNG['po_complete_succes'] = 'Planète créée avec succès ! | <a href="AccountEditorPage.php">Editer planète</a>';
/*
$LNG['po_complete_invalid']				=	'Données Invalides !';
$LNG['po_complete_invalid2']				=	'La Planète n\'existe pas !';
$LNG['po_complete_invalid3']				=	'Les Planètes ne peuvent être que supprimées !';
$LNG['po_complete_succes2']				=	'Planète supprimée avec succès! ';
*/

//	CREADOR DE LUNAS - MOON MAKER
$LNG['po_add_moon'] = 'Ajouter une Lune';
//###########################################################//
/*
$LNG['mo_moon_deleted']         			= 'Moon deleted successfully.';
$LNG['mo_moon_doesnt_exist']    			= 'La Lune n\'existe pas !';
$LNG['mo_moon_only']            			= 'Les Lunes ne peuvent être que supprimées !';
$LNG['mo_temperature']          			= 'Température';
$LNG['po_delete_moon']          			= 'Supprimer une Lune';
*/
// Support

$LNG['sp_admin_answer'] = '%s (Admin) a écrit sur %s<br><br><font color="red">%s</font>';
$LNG['sp_answer_message_title'] = 'Réponse à ton ticket #%d';
$LNG['sp_answer_message'] = 'Sur Votre ticket #%d une réponse a été postée!';
$LNG['sp_admin_closed'] = '%s (Admin) a fermé le ticket le %s !';
$LNG['sp_admin_open'] = '%s (Admin) a ouvert le ticket le %s !';

// QuickEditor
$LNG['qe_id'] = 'ID';
$LNG['qe_input'] = 'Entrée';
$LNG['qe_info'] = 'Information';


//----------------------------------------------------------------------------//
//FacebookSettingPage.php
$LNG['fb_settings'] = 'Paramètres de Facebook Connect';
$LNG['fb_active'] = 'Activer la Facebook Connect?';
$LNG['fb_api_key'] = 'Facebook API Clé';
$LNG['fb_secrectkey'] = 'Clé Secrète Facebook';
$LNG['fb_info'] = 'Avec Facebook Connect, les utilisateurs qui sont connectés sur Facebook peuvent se connecter en un clic, ou s\'inscrire. <br> Pour utiliser cette fonctionnalité, vous devez être inscrit à Faceebok lui-même. En outre, vous devez créer une demande. Informations : <a href="%s" target="_blank"> %s </ a>. Vous devez vous connecter en entrant l\'URL de la partie. Ensuite, vous portez ici les clés et votre jeu devrait être prêt pour Facebook. <font color="red"> <br> Pour FB Connect, la distribution du courrier sera disponible ! (paramètres SMTP) </ font> ';
$LNG['fb_curl_yes'] = '<span style="color:green">cURL installé!</span>';
$LNG['fb_curl_no'] = '<span style="color:red">cURL n\'est pas installé! Nécessite l\'extension cURL Facebook au boulot!</span>';

//----------------------------------------------------------------------------//
//GameModule.php
$LNG['modul_0'] = 'Alliance';
$LNG['modul_39'] = 'Simulateur de combat';
$LNG['modul_2'] = 'Construction - Bâtiments';
$LNG['modul_3'] = 'Construction - Recherches';
$LNG['modul_4'] = 'Construction - Flottes';
$LNG['modul_5'] = 'Construction - Défense';
$LNG['modul_6'] = 'Liste d\'amis';
$LNG['modul_7'] = 'Chat';
$LNG['modul_8'] = 'Banque Matière noire';
$LNG['modul_9'] = 'Flottes';
$LNG['modul_10'] = 'Flotte - Événements';
$LNG['modul_40'] = 'Attaque de missiles';
$LNG['modul_11'] = 'Galaxie';
$LNG['modul_12'] = 'Panthéon';
$LNG['modul_13'] = 'Marchand';
$LNG['modul_14'] = 'Infos';
$LNG['modul_15'] = 'Empire';
$LNG['modul_32'] = 'Mission - Recycler';
$LNG['modul_1'] = 'Mission - Attaquer';
$LNG['modul_31'] = 'Mission - Rechercher de la Matière noire';
$LNG['modul_30'] = 'Mission - Expédition';
$LNG['modul_33'] = 'Mission - Stationner';
$LNG['modul_35'] = 'Mission - Coloniser';
$LNG['modul_24'] = 'Mission - Espionner';
$LNG['modul_36'] = 'Mission - Déployer';
$LNG['modul_34'] = 'Mission - Transporter';
$LNG['modul_29'] = 'Mission - Détruire';
$LNG['modul_42'] = 'Mission - Attaque groupée';
$LNG['modul_16'] = 'Messages';
$LNG['modul_17'] = 'Notes';
$LNG['modul_18'] = 'Officiers';
$LNG['modul_19'] = 'Phalange';
$LNG['modul_20'] = 'Profil';
$LNG['modul_21'] = 'Pilori';
$LNG['modul_22'] = 'Records';
$LNG['modul_23'] = 'Ressources';
$LNG['modul_38'] = 'Ferrailleur';
$LNG['modul_25'] = 'Statistiques';
$LNG['modul_37'] = 'Bannière Statistiques';
$LNG['modul_26'] = 'Rechercher';
$LNG['modul_27'] = 'Tickets Support';
$LNG['modul_28'] = 'Technologies';
$LNG['modul_41'] = 'Raccourcis de flotte';
$LNG['modul_45'] = "Forum" ;
$LNG['mod_module'] = 'Modules';
$LNG['mod_info'] = 'Modules dans le Jeu';
$LNG['mod_active'] = 'Actif';
$LNG['mod_deactive'] = 'Inactif';
$LNG['mod_change_active'] = 'Activé';
$LNG['mod_change_deactive'] = 'Désactivé';

//News

$LNG['nws_news'] = 'Actualités';
$LNG['nws_head_create'] = 'Créer une actualité';
$LNG['nws_head_edit'] = 'Modifier l’actualité %s';
$LNG['nws_id'] = 'ID';
$LNG['nws_title'] = 'Titre';
$LNG['nws_date'] = 'Date';
$LNG['nws_from'] = 'de';
$LNG['nws_del'] = 'Supprimer';
$LNG['nws_confirm'] = 'Etes vous sûr de vouloir supprimer le message %s ?';
$LNG['nws_create'] = 'Créer une actualité';
$LNG['nws_total'] = 'Total %d Actualités disponibles';
$LNG['nws_content'] = 'Contenu';

//Mod Versions Control

$LNG['mvc_title'] = 'Titre';
$LNG['mvc_author'] = 'Auteur';
$LNG['mvc_version'] = 'Version';
$LNG['mvc_link'] = 'Lien';
$LNG['mvc_update_yes'] = 'Une mise à jour est disponible !';
$LNG['mvc_update_no'] = 'La dernière version est insatllée !';
$LNG['mvc_update_version'] = 'Dernière version';
$LNG['mvc_update_date'] = 'Publiée';
$LNG['mvc_announcement'] = 'Annonce';
$LNG['mvc_download'] = 'Télécharger';
$LNG['mvc_desc'] = 'Description';

//Universe Page
$LNG['uvs_id'] = 'ID';
$LNG['uvs_name'] = 'Nom';
$LNG['uvs_speeds'] = 'Vitesses';
$LNG['uvs_speeds_full'] = 'Facteur de vitesses(Jeu/Flotte/Resources/Expédition)';
$LNG['uvs_players'] = 'Joueurs';
$LNG['uvs_inactive'] = 'Inactif(s)';
$LNG['uvs_open'] = 'Ouvrir';
$LNG['uvs_export'] = 'Exporter';
$LNG['uvs_delete'] = 'Supprimer';
$LNG['uvs_actions'] = 'Actions';
$LNG['uvs_on'] = 'On';
$LNG['uvs_off'] = 'Off';
$LNG['uvs_new'] = 'Créer un Univers';
$LNG['uvs_planets'] = 'Planétes';
$LNG['uvs_upload'] = 'Envoyer';
$LNG['uvs_error'] = 'Importer un fichier non valide!';
$LNG['uvs_reload'] = 'Rechargement';
$LNG['uvs_back'] = 'Retour';
/*
$LNG['uvs_import']						= 'Importer un Univers';
*/
//Update Page
$LNG['up_weiter'] = 'Autre';
$LNG['up_kein_update'] = 'Pas de mise à jour disponible !';
$LNG['up_ok_update'] = 'OK! - Mis à jour';
$LNG['up_error_update'] = 'ERREUR!';
$LNG['up_delete_file'] = 'Supprimé avec succès';
$LNG['up_error_delete_file'] = 'ERREUR! - Impossible de supprimer le fichier';
$LNG['up_update_ok_rev'] = 'UPDATE: OK! A la Révision : ';
$LNG['up_download_patch_files'] = 'Télécharger Fichiers Patch';
$LNG['up_aktuelle_updates'] = 'Mises à jour en cours';
$LNG['up_momentane_version'] = 'Version momentanée';
$LNG['up_alte_updates'] = 'Anciennes mises à jour';
$LNG['up_revision'] = 'Révision ';
$LNG['up_add'] = 'Ajouter :';
$LNG['up_edit'] = 'Editer :';
$LNG['up_del'] = 'Supprimer :';
$LNG['up_submit'] = 'Envoyer';
$LNG['up_version'] = 'Version';
$LNG['up_chmod_error'] = 'Aucune permission d\'écriture pour le dossier:\n\n';
$LNG['up_need_curl'] = 'Erreur: cURL n\'est pas disponible.<br />ultimateXnova système de mise à jour nécessite cURL, pour charger les données réelles téléchargées.';
$LNG['up_no_xml_ext'] = 'Erreur: XML Parser n\'est pas présent.<br>Le maintien de ultimateXnova exige Parser XML pour traiter les fichiers présents.';
$LNG['up_offline'] = 'Mise a jour serveur non disponible.';
/*
$LNG['up_error_fsockopen']				= 'Fonction file_get_contents fsockopen désactivé';
*/
//Chat Page
$LNG['ch_socket_chatid_info'] = 'Cet ID peut être utilisée pour distinguer entre les différentes installations de chat en utilisant le serveur même socket';
$LNG['ch_socket_port_info'] = 'Définit le port du serveur socket';
$LNG['ch_socket_ip_info'] = 'Définit l\'adresse IP du serveur de socket utilisé pour connecter d\'un côté serveur pour diffuser un message mise à jours';
$LNG['ch_socket_host_info'] = 'Définit le nom d\'hôte du serveur de socket utilisé pour se connecter à partir du côté client (le nom du serveur est utilisé si la valeur null)';
$LNG['ch_socket_chatid'] = 'Socket ChatID';
$LNG['ch_socket_port'] = 'Socket Port';
$LNG['ch_socket_ip'] = 'Socket IP';
$LNG['ch_socket_host'] = 'Socket Hostname';
$LNG['ch_socket_active'] = 'Socket active?';
$LNG['ch_socket'] = 'Les paramètres du serveur Socket';
$LNG['ch_closed'] = 'Chat fermé?';
$LNG['ch_allowchan'] = 'Autoriser canaux privés';
$LNG['ch_allowmes'] = 'Autoriser messages privés';
$LNG['ch_allowcelmes'] = 'Supprimer des messages propres';
$LNG['ch_logmessage'] = 'Activer les messages du journal';
$LNG['ch_nickchange'] = 'Autoriser le changement de Pseudo';
$LNG['ch_botname'] = 'Nom de bot';
$LNG['ch_channelname'] = 'Nom de canal par défaut';

//Active Page
$LNG['ap_id'] = 'ID';
$LNG['ap_username'] = 'Nom d\'utilisateur';
$LNG['ap_datum'] = 'Date';
$LNG['ap_email'] = 'E-Mail';
$LNG['ap_ip'] = 'IP';
$LNG['ap_aktivieren'] = 'Activer';
$LNG['ap_status'] = 'Etat';
$LNG['ap_del'] = 'Supprimer';
$LNG['ap_sicher'] = 'Etes-vous sûr ?';
$LNG['ap_entfernen'] = ' à supprimer ?';
$LNG['ap_insgesamt'] = 'total ';
$LNG['ap_nicht_aktivierte'] = ' utilisateur plus disponible.';
$LNG['ap_nicht_aktivierte_user'] = 'L\'utilisateur ne s\'est pas activé';

//MultiIPPage
$LNG['mip_ip'] = 'IP';
$LNG['mip_user'] = 'Utilisateur';
$LNG['mip_known'] = 'Approuvé?';

//Admin Log
$LNG['log_log'] = 'Connexion';
$LNG['log_menu'] = 'Menu de Connexion';
$LNG['log_admin'] = 'Administrateur';
$LNG['log_time'] = 'Date';
$LNG['log_target_user'] = 'Changer joueur';
$LNG['log_target_planet'] = 'Changer Planète';
$LNG['log_target_universe'] = 'Changer Univers';
$LNG['log_id'] = 'ID';
$LNG['log_view'] = 'Voir';
$LNG['log_info'] = 'Info';
$LNG['log_element'] = 'Element';
$LNG['log_old'] = 'Avant';
$LNG['log_new'] = 'Après';
$LNG['log_player'] = 'Edités joueurs';
$LNG['log_planet'] = 'Edités planètes';
$LNG['log_settings'] = 'Options';
$LNG['log_cat'] = 'Choisissez une catégorie pour vous inscrire:';
$LNG['log_no_data'] = 'Il n\'existe aucunes données à partir du journal available!';
$LNG['log_ssettings'] = 'Configuration du serveur';
$LNG['log_usettings'] = 'Configuration de l\'Univers';
$LNG['log_statsettings'] = 'Options Statistiques';
$LNG['log_chatsettings'] = 'Options du chat';
$LNG['log_uni_short'] = 'Uni';
$LNG['log_universe'] = 'Univers';
$LNG['log_present'] = 'Distribuè';
$LNG['log_disclamersettings'] = 'Mentions légales';

//Cronjobs
$LNG['cronName_referral'] = 'Bonus de parrainage';
$LNG['cronName_statistic'] = 'Statistiques';
$LNG['cronName_daily'] = 'Tâches journaliéres';
$LNG['cronName_cleaner'] = 'Supprimer les anciennes données';
$LNG['cronName_inactive'] = 'Supprimer inactive';
$LNG['cronName_tracking'] = 'Envoyer des statistiques globaux du serveur';
$LNG['cronName_databasedump'] = 'Backup de base de données';

$LNG['cronjob_id'] = 'ID';
$LNG['cronjob_name'] = 'Nom';
$LNG['cronjob_min'] = 'Minute';
$LNG['cronjob_hours'] = 'Heure';
$LNG['cronjob_dom'] = 'Jour';
$LNG['cronjob_month'] = 'Mois';
$LNG['cronjob_dow'] = 'Jour de la semaine';
$LNG['cronjob_class'] = 'Tâche';
$LNG['cronjob_nextTime'] = 'Prochaine fois';
$LNG['cronjob_inActive'] = 'Active';
$LNG['cronjob_lock'] = 'Verouillage';
$LNG['cronjob_edit'] = 'Edition';
$LNG['cronjob_delete'] = 'Supprimer';
$LNG['cronjob_headline'] = 'Cronjob ID';
$LNG['cronjob_new'] = 'Créer un nouveau cronjob';

$LNG['cronjob_desc'] = 'Ici suit l\'entrée du temps d\'invocation des Cronjobs. Les conditions sont et connectés, ce qui signifie que le Cronjobs ne fonctionnera que si toutes les conditions sont remplies. La sélection simultanée des valeurs individuelles "Wochentag" et "Tag" peut etre la cause que le Cronjobs s\'exectue irréguliérement. Ici l\'option "Alle" doit etre utilisé lorsque au moins une condition est séléctionnée.<br>"Alle" aura la priorité et remplacera les paramétres de la liste de sélection.';
$LNG['cronjob_desc_name'] = 'Nom au choix pour identifer les Cronjobs.';
$LNG['cronjob_desc_class'] = 'Entrée de la classe a etre invoquée. Includes/classes/cronjobs/foo.class.php appeller "foo" doit etre entréé.';

$LNG['cronjob_error_name'] = 'Il n\'avait pas de nom entrer';
$LNG['cronjob_error_min'] = 'Aucune minutes définie!';
$LNG['cronjob_error_hours'] = 'Aucune heure définie!';
$LNG['cronjob_error_month'] = 'Aucun mois défini!';
$LNG['cronjob_error_dow'] = 'Pas de jours de la semaine défini!';
$LNG['cronjob_error_dom'] = 'Aucun jours défini!';
$LNG['cronjob_error_class'] = 'Aucune classes définie!';
$LNG['cronjob_error_filenotfound'] = 'Le fichier demandé n\'a pas été trouvé: ';
$LNG['cronjob_selectall'] = 'Tous';

$LNG['cronjob_lock'] = 'Verrouiller';
$LNG['cronjob_is_lock'] = 'Oui';
$LNG['cronjob_is_unlock'] = 'Non';

$LNG['cronjob_inactive'] = 'Oui';
$LNG['cronjob_active'] = 'Non';

// Giveaway
$LNG['ga_success'] = 'Succés!';
$LNG['ga_selectplanettype'] = 'Sélectionne au moins un type de planète !';
$LNG['ga_definetarget'] = 'Définir cible';
$LNG['ga_planettypes'] = 'Type de Planéte';
$LNG['ga_homecoordinates'] = 'Seulement principal planéte';
$LNG['ga_no_inactives'] = 'Seulement les joueurs actifs<br>Ne sera pas offert aux joueurs inactifs';

// Old SupportTicket Keys

$LNG['supp_header'] = 'Systéme de support';
$LNG['supp_header_g'] = 'Tickets férmé';
$LNG['ticket_id'] = 'ID de ticket';
$LNG['subject'] = 'Sujet';
$LNG['status'] = 'Statut';
$LNG['ticket_posted'] = 'Ticket de';
$LNG['ticket_new'] = 'Nouveau Ticket';
$LNG['input_text'] = 'Description :';
$LNG['answer_new'] = 'Laissez une réponse:';
$LNG['text'] = 'Détails';
$LNG['message_a'] = 'Status du message:';
$LNG['sendit_a'] = 'Envoi de message a été ajouté.';
$LNG['message_t'] = 'Status du Ticket:';
$LNG['supp_send'] = 'Envoi';
$LNG['sendit_t'] = 'Le ticket a été envoyé.';
$LNG['close_t'] = 'Le ticket a été fermé.';
$LNG['sendit_error'] = 'Erreur:';
$LNG['sendit_error_msg'] = 'Veuillez insérer quelque chose!';
$LNG['supp_admin_system'] = 'Support de panneau d\'administration';
$LNG['close_ticket'] = 'Ticket fermé';
$LNG['open_ticket'] = 'Ticket ouvert';
$LNG['player'] = 'Joueur';
$LNG['supp_ticket_close'] = 'Ticket fermé';
$LNG['supp_close'] = 'Fermé';
$LNG['supp_open'] = 'Ouvert';
$LNG['supp_admin_answer'] = 'Réponse de l\'administrateur';
$LNG['supp_player_write'] = '%s écrit le %s';
$LNG['supp_player_answer'] = 'Réponse du joueur';

// SQL-Dumper
$LNG['du_header'] = 'Backup base de données';
$LNG['du_submit'] = 'Envoi';
$LNG['du_select_all_tables'] = 'Toutes les tables';
$LNG['du_choose_tables'] = 'Sélectionner les tables';
$LNG['du_success'] = 'Backup creer avec succes! Fichier: %s';
$LNG['du_not_tables_selected'] = 'Vous n\'avez pas séléctioner de tables pour le backup!';

$LNG['theme_orange'] = 'Orange';
$LNG['theme_amber'] = 'Ambre';
$LNG['theme_red'] = 'Rouge';
$LNG['theme_pink'] = 'Rose';
$LNG['theme_violet'] = 'Violet';
$LNG['theme_blue'] = 'Bleu';
$LNG['theme_cyan'] = 'Cyan';
$LNG['theme_teal'] = 'Turquoise';
$LNG['theme_green'] = 'Vert';
$LNG['theme_lime'] = 'Vert citron';
$LNG['theme_adm_menu'] = 'Design et couleurs';
$LNG['theme_adm_title'] = 'Design et couleurs';
$LNG['theme_adm_intro'] = 'Key colour of the interface for this universe. It applies to the game, the start page and the admin centre.';
$LNG['theme_adm_color'] = 'Couleur principale';
$LNG['theme_adm_custom'] = 'Couleur libre (sélecteur)';
$LNG['theme_adm_preview'] = 'The preview applies to this page right away; it is stored when you save.';
$LNG['theme_adm_players'] = 'Joueurs';
$LNG['theme_adm_user_choice'] = 'Les joueurs peuvent choisir leur couleur dans les options';
$LNG['theme_adm_user_hint'] = '%d players currently use their own colour. With this option off everyone sees the universe colour.';
$LNG['theme_adm_reset'] = 'Réinitialiser les couleurs de tous les joueurs';
$LNG['bot_lang_title'] = 'Langues des bots';
$LNG['bot_lang_intro'] = 'Combien de bots écrivent dans quelle langue. Les valeurs sont des poids (le total ne doit pas faire 100). Chaque bot garde sa langue ; les nouveaux sont répartis selon ces parts. Autres langues : ajoute un dossier includes/data/bots/<language> avec ses propres textes.';
$LNG['bot_lang_now'] = '%d bots';
$LNG['bot_lang_redistribute'] = 'Redistribuer les langues à tous les bots selon ces parts';
$LNG['bot_voice_intro'] = 'Chaque bot a aussi un style d’écriture fixe (caractère) : décontracté, avec emojis, soigné, laconique, bruyant, avec fautes de frappe ou mêlé d’anglais. Il s’applique au chat, aux messages privés et aux réponses aux candidatures.';
$LNG['bot_col_voice'] = 'Style d’écriture';
$LNG['bot_lang_de'] = 'Allemand';
$LNG['bot_lang_en'] = 'Anglais';
$LNG['bot_lang_es'] = 'Espagnol';
$LNG['bot_voice_casual'] = 'décontracté';
$LNG['bot_voice_emoji'] = 'emojis';
$LNG['bot_voice_proper'] = 'soigné';
$LNG['bot_voice_terse'] = 'laconique';
$LNG['bot_voice_loud'] = 'bruyant';
$LNG['bot_voice_typos'] = 'fautes de frappe';
$LNG['bot_voice_denglish'] = 'franglais';
$LNG['mod_intro'] = 'Switch features on and off for this universe. Switched-off areas disappear from the menu and the game; admins can still open them.';
$LNG['mod_search'] = 'Chercher un module …';
$LNG['mod_only_off'] = 'désactivés seulement';
$LNG['mod_group_economy'] = 'Économie et construction';
$LNG['mod_group_military'] = 'Flotte et militaire';
$LNG['mod_group_community'] = 'Communauté et communication';
$LNG['mod_group_bots'] = 'Bots';
$LNG['mod_group_login'] = 'Accueil et connexion';
$LNG['mod_group_system'] = 'Serveur';
$LNG['mod_group_premium'] = 'Extensions premium';
$LNG['mod_premium_hint'] = 'Fourni en paquet premium dans le dossier premium/';
$LNG['mod_not_installed'] = 'paquet premium non installé';
$LNG['mod_admin_note'] = 'Premium modules live in the folder premium/<name>/, which is not part of the public repository. Without the package they stay off.';
$LNG['modul_65'] = 'Bots';
$LNG['modul_66'] = 'Discussions des bots dans le chat';
$LNG['modul_67'] = 'Passerelle Discord';
$LNG['modul_68'] = 'Sauvegardes automatiques';
$LNG['modul_69'] = 'Connexion avec GitHub, Microsoft, Twitch, GitLab';
$LNG['modul_70'] = 'Double authentification';
$LNG['modul_71'] = 'Couleur propre aux joueurs';
$LNG['modul_72'] = 'Messages des bots (combats, candidatures)';
$LNG['theme_adm_bg'] = 'Image de fond';
$LNG['theme_adm_bg_intro'] = '"Matching the colour" picks the image that suits the key colour (orange → Mars, blue → Blue night, green → Canyon …). Players can choose their own image in their settings.';
$LNG['theme_adm_bg_auto'] = 'Assortie à la couleur';
$LNG['theme_adm_bg_custom'] = 'Image perso';
$LNG['theme_adm_bg_upload'] = 'Envoyer ta propre image';
$LNG['theme_adm_bg_upload_hint'] = 'JPG, PNG ou WebP, au moins 640×360, %d Mo maximum. Idéalement 1920×1080 ou plus.';
$LNG['theme_adm_upload_failed'] = 'Image inutilisable : uniquement JPG, PNG ou WebP, au moins 640×360 pixels et %d Mo maximum.';
$LNG['theme_bg_mars'] = 'Mars';
$LNG['theme_bg_light_green'] = 'Canyon vert';
$LNG['theme_bg_intense_blue'] = 'Nuit bleue';
$LNG['theme_bg_dark_blue'] = 'Nébuleuse';
$LNG['theme_bg_mountains'] = 'Montagnes';
$LNG['theme_bg_orbit'] = 'Orbite';
$LNG['theme_bg_supernova'] = 'Supernova';
$LNG['theme_bg_spaceport'] = 'Port spatial';
$LNG['adm_zone_uni'] = 'Univers';
$LNG['adm_zone_global'] = 'Serveur · tous les univers';
$LNG['adm_scope_uni'] = 'S’applique à : %s';
$LNG['adm_scope_global'] = 'S’applique à : tous les univers';
$LNG['adm_tag_global'] = 's’applique à tous les univers';
$LNG['modul_73'] = 'Multivers (un compte, plusieurs univers)';
$LNG['mod_core'] = 'Standard';
$LNG['mod_core_hint'] = 'Module standard : fait partie du jeu, toujours actif';
$LNG['mod_all_unis'] = 'appliquer à tous les univers';
$LNG['bot_talk'] = 'Bavardage dans le chat';
$LNG['bot_talk_levels'] = 'Muet|Rarement|De temps en temps|Normal|Bavard|Pipelettes';
$LNG['mod_bundle_build'] = 'Construction';
$LNG['mod_bundle_trade'] = 'Commerce et officiers';
$LNG['mod_bundle_missions'] = 'Missions';
$LNG['mod_bundle_fleetview'] = 'Vue et alerte de flotte';
$LNG['mod_bundle_sims'] = 'Simulateurs';
$LNG['mod_bundle_rankings'] = 'Classements';
$LNG['mod_bundle_help'] = 'Aide et infos';
$LNG['mod_bundle_bots'] = 'Bots';
$LNG['mod_bundle_loginpages'] = 'Pages de connexion';
$LNG['mod_bundle_signin'] = 'Connexion et sécurité';

// ---- translations added 2026-12 ----
$LNG['es_factors'] = 'Facteurs';
$LNG['es_factor_resources'] = 'Facteur de ressources obtenues par le joueur (1 = standard, 2 = double, 0.5 = moitié)';
$LNG['es_factor_ships'] = 'Facteur de vaisseaux obtenus par le joueur (1 = standard, 2 = double, 0.5 = moitié)';
$LNG['es_probabilities'] = 'Probabilités';
$LNG['es_chances_percent_resources'] = 'Ressources';
$LNG['es_chances_percent_darkmatter'] = 'Matière noire';
$LNG['es_chances_percent_ships'] = 'Vaisseaux';
$LNG['es_chances_percent_pirates'] = 'Pirates';
$LNG['es_darkmatter_yield'] = 'Rendement en matière noire';
$LNG['ad_infos_title'] = 'Informations';
$LNG['ad_infos_copy'] = 'Copier pour un rapport de bug';
$LNG['ad_infos_copied'] = 'Copié';
$LNG['ad_infos_ext'] = 'Extensions';
$LNG['ml_deleted'] = 'Message supprimé';
$LNG['se_storage_producion_speed'] = 'Multiplicateur de stockage des ressources';
$LNG['se_messages'] = 'Messages';
$LNG['se_message_delete_behavior'] = 'Suppression des messages';
$LNG['se_message_delete_behavior_0'] = 'Supprimer les messages immédiatement';
$LNG['se_message_delete_behavior_1'] = 'Supprimer les messages après un certain temps';
$LNG['se_message_delete_days'] = 'Retirer les messages supprimés après';
$LNG['se_daily_bonus_dm'] = 'Bonus de connexion : matière noire par jour (0 = désactivé)';
$LNG['se_daily_bonus_streak_dm'] = 'Bonus de connexion : supplément par jour consécutif';
$LNG['se_daily_bonus_streak_max'] = 'Bonus de connexion : série comptée jusqu\'au jour';
$LNG['se_disclaimerName'] = 'Nom / société (avec forme juridique)';
$LNG['se_disclaimerResponsible'] = 'Responsable selon le § 18 (2) MStV (nom et adresse, vide = comme ci-dessus)';
$LNG['se_disclaimerRegister'] = 'Inscription au registre (tribunal et numéro, le cas échéant)';
$LNG['se_disclaimerVat'] = 'N° de TVA (le cas échéant)';
$LNG['an_menu'] = 'Statistiques & visiteurs';
$LNG['an_title'] = 'Statistiques & visiteurs';
$LNG['an_range'] = 'Période';
$LNG['an_days'] = 'jours';
$LNG['an_visitors_today'] = 'Visiteurs aujourd\'hui';
$LNG['an_visitors_range'] = 'Visiteurs sur la période';
$LNG['an_mobile_share'] = 'Part mobile';
$LNG['an_online_now'] = 'En ligne (15 min)';
$LNG['an_dau'] = 'Joueurs actifs aujourd\'hui';
$LNG['an_wau'] = 'Actifs sur 7 jours';
$LNG['an_mau'] = 'Actifs sur 30 jours';
$LNG['an_regs_range'] = 'Inscriptions';
$LNG['an_active_share'] = 'Joueurs actifs (30 jours)';
$LNG['an_chart_visits'] = 'Visites des pages publiques';
$LNG['an_chart_players'] = 'Activité des joueurs';
$LNG['an_uniques'] = 'Visiteurs';
$LNG['an_views'] = 'Pages vues';
$LNG['an_active'] = 'Joueurs actifs';
$LNG['an_regs'] = 'Inscriptions';
$LNG['an_top'] = 'Joueurs les plus actifs';
$LNG['an_player'] = 'Joueur';
$LNG['an_days_active'] = 'Jours actifs';
$LNG['an_points'] = 'Points';
$LNG['an_last'] = 'Dernière connexion';
$LNG['an_weekdays'] = 'Activité par jour de la semaine';
$LNG['an_pages'] = 'Pages';
$LNG['an_page'] = 'Page';
$LNG['an_refs'] = 'Sources';
$LNG['an_source'] = 'Source';
$LNG['an_empty'] = 'Aucune donnée sur cette période pour l\'instant.';
$LNG['an_no_refs'] = 'Aucun visiteur venant d\'autres sites pour l\'instant.';
$LNG['an_privacy'] = 'Aucun cookie et aucune adresse IP enregistrée. Les bots ne sont pas comptés.';
$LNG['an_page_index'] = 'Page d\'accueil';
$LNG['an_page_register'] = 'Inscription';
$LNG['an_page_news'] = 'Actualités';
$LNG['an_page_rules'] = 'Règlement';
$LNG['an_page_battleHall'] = 'Panthéon';
$LNG['an_page_disclaimer'] = 'Mentions légales';
$LNG['an_page_privacy'] = 'Confidentialité';
$LNG['adm_unis_title'] = 'Univers';
$LNG['adm_unis_saved'] = 'Noms enregistrés.';
$LNG['adm_unis_name'] = 'Nom';
$LNG['adm_unis_players'] = 'Joueurs';
$LNG['adm_unis_active'] = 'Actifs (7 jours)';
$LNG['adm_unis_state'] = 'État';
$LNG['adm_unis_open'] = 'Ouvert';
$LNG['adm_unis_closed'] = 'Fermé';
$LNG['adm_unis_main'] = 'Univers principal';
$LNG['adm_unis_settings'] = 'Paramètres';
$LNG['adm_unis_save'] = 'Enregistrer les noms';
$LNG['adm_unis_create_q'] = 'Vraiment créer un nouvel univers ?';
$LNG['se_search_all'] = 'Tous les champs';
$LNG['se_search_placeholder'] = 'Nom, e-mail, ID ou IP …';
$LNG['modul_43'] = 'Discord';
$LNG['modul_44'] = 'Mission - COMMERCE';
$LNG['modul_46'] = 'Mission - TRANSFERT';
$LNG['modul_47'] = 'Infos serveur';
$LNG['modul_48'] = 'Alerte d\'attaque';
$LNG['modul_49'] = 'Déplacer';
$LNG['modul_50'] = 'Expédition automatique';
$LNG['modul_51'] = 'Collecter les mines';
$LNG['modul_52'] = 'Simulateur de vol';
$LNG['modul_53'] = 'Journal des modifications';
$LNG['modul_54'] = 'Connexion - Actualités';
$LNG['modul_55'] = 'Connexion - Captures d\'écran';
$LNG['modul_56'] = 'Connexion - Liste des bannis';
$LNG['modul_57'] = 'Connexion - Hall of Fame';
$LNG['modul_58'] = 'Connexion - Mentions légales';
$LNG['modul_59'] = 'Connexion - Google';
$LNG['modul_60'] = 'Connexion - Discord';
$LNG['modul_61'] = 'Page des questions';
$LNG['modul_62'] = 'Sélecteur de planète';
$LNG['modul_63'] = 'Trouver des débris';
$LNG['modul_64'] = 'Place de marché';
$LNG['theme_adm_login'] = 'Connexion & page d\'accueil';
$LNG['theme_adm_login_same'] = 'Même couleur que l\'univers';
$LNG['theme_adm_bg_3d'] = 'Espace 3D';
$LNG['se_bot'] = 'Bot';
$LNG['se_bot_hint'] = 'Joueur contrôlé par l\'ordinateur';
$LNG['se_bot_count'] = '(dont %d bots)';
$LNG['bot_col_stance'] = 'Attitude';
$LNG['bot_stance_aggressive'] = 'Agressif';
$LNG['bot_stance_neutral'] = 'Neutre';
$LNG['bot_stance_passive'] = 'Passif';
$LNG['nws_scope'] = 'Visibilité';
$LNG['nws_scope_both'] = 'Public et en jeu';
$LNG['nws_scope_public'] = 'Public';
$LNG['nws_scope_ingame'] = 'En jeu';
$LNG['nws_style'] = 'Style';
$LNG['nws_style_default'] = 'Par défaut';
$LNG['nws_style_info'] = 'Infos';
$LNG['nws_style_warn'] = 'Avertissement';
$LNG['nws_style_alert'] = 'Alerte';
$LNG['nws_on_login'] = 'Afficher en avant sur la page de connexion';
$LNG['news_cat_general'] = 'Général';
$LNG['news_cat_update'] = 'Mise à jour';
$LNG['news_cat_event'] = 'Événement';
$LNG['news_cat_maintenance'] = 'Maintenance';
$LNG['news_cat_community'] = 'Communauté';
$LNG['nws_category'] = 'Catégorie';
$LNG['nws_lang_add'] = 'Ajouter une langue';
$LNG['nws_lang_base'] = 'Langue principale';
$LNG['nws_ed_bold'] = 'Gras';
$LNG['nws_ed_italic'] = 'Italique';
$LNG['nws_ed_underline'] = 'Souligné';
$LNG['nws_ed_strike'] = 'Barré';
$LNG['nws_ed_heading'] = 'Titre';
$LNG['nws_ed_paragraph'] = 'Paragraphe';
$LNG['nws_ed_ul'] = 'Liste à puces';
$LNG['nws_ed_ol'] = 'Liste numérotée';
$LNG['nws_ed_quote'] = 'Citation';
$LNG['nws_ed_link'] = 'Insérer un lien';
$LNG['nws_ed_unlink'] = 'Supprimer le lien';
$LNG['nws_ed_clear'] = 'Effacer la mise en forme';
$LNG['nws_ed_url'] = 'Adresse du lien';

$LNG['pa_password'] = 'Mot de passe';
$LNG['pa_log_password'] = 'Mot de passe';
$LNG['pa_delete'] = 'Supprimer';
$LNG['pa_saved'] = 'Enregistré.';
$LNG['pa_twofa'] = 'Double authentification par e-mail';
$LNG['pa_l_settings'] = 'Options';
$LNG['pa_message'] = 'Message';
$LNG['pa_player'] = 'Joueur';
$LNG['pa_reason'] = 'Motif';
$LNG['pa_log_reason'] = 'Motif';
$LNG['pa_f_bots'] = 'Bots';
$LNG['pa_s_galaxy'] = 'Galaxie';
$LNG['pa_name'] = 'Nom';
$LNG['pa_log_username'] = 'Nom';
$LNG['pa_log_name'] = 'Nom';
$LNG['pa_log_ally_name'] = 'Nom';
$LNG['pa_alliance'] = 'Alliance';
$LNG['pa_points'] = 'Points';
$LNG['pa_nav_support'] = 'Support';
$LNG['pa_state'] = 'Statut';
$LNG['pa_f_players'] = 'Joueurs';
$LNG['pa_l_player'] = 'Joueurs';
$LNG['adm_grp_uni'] = 'Univers';
$LNG['pa_no_right'] = 'Tu n’as pas l’autorisation pour cela.';
$LNG['pa_expired'] = 'Ce formulaire a expiré. Recharge la page.';
$LNG['pa_sent'] = 'Message envoyé.';
$LNG['pa_created'] = 'Créé.';
$LNG['pa_deleted'] = '%s a été supprimé.';
$LNG['pa_signed_out'] = 'Déconnecté partout.';
$LNG['pa_sure'] = 'Vraiment supprimer ?';
$LNG['pa_ago_now'] = 'à l’instant';
$LNG['pa_ago_min'] = '%d minutes';
$LNG['pa_ago_hour'] = '%d heures';
$LNG['pa_ago_day'] = '%d jours';
$LNG['pa_sender'] = 'Expéditeur';
$LNG['pa_recipient'] = 'Destinataire';
$LNG['pa_ago_min1'] = '1 minute';
$LNG['pa_ago_hour1'] = '1 heure';
$LNG['pa_ago_day1'] = '1 jour';
$LNG['pa_forever'] = 'Permanent';
$LNG['pa_nav_everywhere'] = 'Tous les univers';
$LNG['pa_f_several'] = 'Dans plusieurs univers';
$LNG['pa_nav_multi'] = 'Même IP';
$LNG['pa_same_ip'] = 'Même IP';
$LNG['pa_nav_pending'] = 'Inscriptions en attente';
$LNG['pa_nav_create'] = 'Créer';
$LNG['pa_create'] = 'Créer';
$LNG['pa_nav_alliances'] = 'Alliances';
$LNG['pa_l_alliance'] = 'Alliances';
$LNG['pa_search'] = 'Nom, e-mail, IP, ID ou coordonnées';
$LNG['pa_total'] = '%s résultats';
$LNG['pa_nobody'] = 'Aucun joueur trouvé.';
$LNG['pa_none'] = 'Aucune entrée.';
$LNG['pa_f_online'] = 'En ligne';
$LNG['pa_f_inactive'] = 'Inactifs';
$LNG['pa_f_banned'] = 'Bannis';
$LNG['pa_banned'] = 'Banni';
$LNG['pa_f_vacation'] = 'Vacances';
$LNG['pa_f_leaving'] = 'En suppression';
$LNG['pa_f_unverified'] = 'Non confirmés';
$LNG['pa_f_staff'] = 'Équipe';
$LNG['pa_f_bot'] = 'Bot';
$LNG['pa_planets'] = 'Planètes';
$LNG['pa_l_planet'] = 'Planètes';
$LNG['pa_t_planets'] = 'Planètes';
$LNG['pa_seen'] = 'Dernière activité';
$LNG['pa_joined'] = 'Inscrit';
$LNG['pa_vacation'] = 'Mode vacances';
$LNG['pa_log_vacation_mode'] = 'Mode vacances';
$LNG['pa_leaving'] = 'Suppression demandée';
$LNG['pa_log_delete_mode'] = 'Suppression demandée';
$LNG['pa_unverified'] = 'E-mail non confirmé';
$LNG['pa_multi_known'] = 'Multicompte connu';
$LNG['pa_mail_ok'] = 'E-mail confirmé';
$LNG['pa_log_email_verified'] = 'E-mail confirmé';
$LNG['pa_protect'] = 'Protection contre les attaques';
$LNG['pa_log_authattack'] = 'Protection contre les attaques';
$LNG['pa_until'] = 'jusqu’au';
$LNG['pa_account'] = 'Compte';
$LNG['pa_mail'] = 'E-mail';
$LNG['pa_log_email'] = 'E-mail';
$LNG['pa_t_mail'] = 'E-mail';
$LNG['pa_mail_2'] = 'E-mail permanent';
$LNG['pa_log_email_2'] = 'E-mail permanent';
$LNG['pa_lang'] = 'Langue';
$LNG['pa_log_lang'] = 'Langue';
$LNG['pa_save'] = 'Enregistrer';
$LNG['pa_signin'] = 'Connexion';
$LNG['pa_ip_last'] = 'Dernière IP';
$LNG['pa_ip_reg'] = 'IP à l’inscription';
$LNG['pa_wins'] = 'Victoires';
$LNG['pa_losses'] = 'Défaites';
$LNG['pa_draws'] = 'Matchs nuls';
$LNG['pa_related'] = 'Joueurs liés';
$LNG['pa_same_account'] = 'Même compte';
$LNG['pa_p_build'] = 'Bâtiments';
$LNG['pa_p_tech'] = 'Recherche';
$LNG['pa_research'] = 'Recherche';
$LNG['pa_p_fleet'] = 'Flotte';
$LNG['pa_p_defs'] = 'Défense';
$LNG['pa_levels'] = 'Recherche et officiers';
$LNG['pa_officers'] = 'Officiers';
$LNG['pa_fleets'] = 'Flottes';
$LNG['pa_no_fleets'] = 'Aucune flotte en vol.';
$LNG['pa_history'] = 'Modifications';
$LNG['pa_changes'] = 'Modifications';
$LNG['pa_actions'] = 'Actions';
$LNG['pa_mission'] = 'Mission';
$LNG['pa_from'] = 'De';
$LNG['pa_to'] = 'Vers';
$LNG['pa_ships'] = 'Vaisseaux';
$LNG['pa_arrival'] = 'Arrivée';
$LNG['pa_ban'] = 'Bannir';
$LNG['pa_unban'] = 'Lever le bannissement';
$LNG['ipb_nav'] = 'Blocages IP';
$LNG['ipb_add'] = 'Bloquer une adresse IP';
$LNG['ipb_address'] = 'Adresse IP';
$LNG['ipb_player'] = 'Bannir le joueur';
$LNG['ipb_err_address'] = 'Cette adresse IP n’est pas valide.';
$LNG['ipb_err_wide'] = 'Cette plage est trop grande. La limite est /16, et /32 pour les adresses longues.';
$LNG['ipb_err_self'] = 'C’est ta propre adresse.';
$LNG['pa_log_ip_ban'] = 'Blocage IP';
$LNG['pa_duration'] = 'Durée';
$LNG['pa_ban_vacation'] = 'Mettre en mode vacances';
$LNG['pa_subject'] = 'Objet';
$LNG['pa_text'] = 'Texte';
$LNG['pa_send'] = 'Envoyer';
$LNG['pa_amount'] = 'Quantité';
$LNG['pa_give'] = 'Créditer';
$LNG['pa_take'] = 'Déduire';
$LNG['pa_password_new'] = 'Nouveau mot de passe';
$LNG['pa_signout'] = 'Déconnecter partout';
$LNG['pa_delete_confirm'] = 'Tape « %s » pour supprimer';
$LNG['pa_coords'] = 'Coordonnées';
$LNG['pa_log_coords'] = 'Coordonnées';
$LNG['pa_auto'] = 'Automatique';
$LNG['pa_rank'] = 'Rang';
$LNG['pa_log_authlevel'] = 'Rang';
$LNG['pa_log_rank'] = 'Rang';
$LNG['pa_planet'] = 'Planète';
$LNG['pa_log_planet'] = 'Planète';
$LNG['pa_moon'] = 'Lune';
$LNG['pa_owner'] = 'Propriétaire';
$LNG['pa_name_or_id'] = 'Nom ou ID';
$LNG['pa_fields'] = 'Cases';
$LNG['pa_log_field_max'] = 'Cases';
$LNG['pa_diameter'] = 'Diamètre';
$LNG['pa_log_diameter'] = 'Diamètre';
$LNG['pa_err_name'] = 'Le nom n’est pas valide.';
$LNG['pa_err_name_taken'] = 'Ce nom est déjà pris.';
$LNG['pa_err_mail'] = 'L’adresse e-mail n’est pas valide.';
$LNG['pa_err_mail_taken'] = 'Cette adresse e-mail est déjà utilisée.';
$LNG['pa_err_player'] = 'Joueur introuvable.';
$LNG['pa_err_planet'] = 'Planète introuvable.';
$LNG['pa_err_moon'] = 'Il y a déjà une lune.';
$LNG['pa_err_position'] = 'Ces coordonnées n’existent pas.';
$LNG['pa_err_position_taken'] = 'Cette position est occupée.';
$LNG['pa_err_time'] = 'La durée n’est pas valide.';
$LNG['pa_err_amount'] = 'Saisis une quantité.';
$LNG['pa_err_text'] = 'Saisis un texte.';
$LNG['pa_err_action'] = 'Action inconnue.';
$LNG['pa_err_root'] = 'L’administrateur principal est protégé.';
$LNG['pa_err_confirm'] = 'Le nom ne correspond pas.';
$LNG['pa_err_fleets'] = 'Des flottes sont encore en route vers ou depuis cette planète.';
$LNG['pa_err_home'] = 'La planète mère ne peut pas être supprimée.';
$LNG['pa_log_banaday'] = 'Banni jusqu’au';
$LNG['pa_log_darkmatter'] = 'Matière noire';
$LNG['pa_s_login_bonus'] = 'Matière noire';
$LNG['pa_log_twofa_mail'] = 'Double authentification';
$LNG['pa_log_multi'] = 'Multicompte';
$LNG['pa_log_metal'] = 'Métal';
$LNG['pa_log_crystal'] = 'Cristal';
$LNG['pa_log_deuterium'] = 'Deutérium';
$LNG['pa_log_debris_metal'] = 'Débris : métal';
$LNG['pa_log_debris_crystal'] = 'Débris : cristal';
$LNG['pa_log_queue_building'] = 'File de construction';
$LNG['pa_log_queue_shipyard'] = 'File du chantier spatial';
$LNG['pa_log_owner'] = 'Chef';
$LNG['pa_log_member'] = 'Membre';
$LNG['pa_resources'] = 'Ressources';
$LNG['pa_search_planet'] = 'Nom, propriétaire, ID ou coordonnées';
$LNG['pa_search_alliance'] = 'Nom, sigle ou chef';
$LNG['pa_moons'] = 'Lunes';
$LNG['pa_add_moon'] = 'Créer une lune';
$LNG['pa_home'] = 'Planète mère';
$LNG['pa_temp'] = 'Température';
$LNG['pa_debris'] = 'Champ de débris';
$LNG['pa_fields_max'] = 'Cases sans extensions';
$LNG['pa_empty_queue'] = 'Vider la file';
$LNG['pa_sure_queue'] = 'Vider la file ? Les ressources ne sont pas remboursées.';
$LNG['pa_move'] = 'Déplacer';
$LNG['pa_members'] = 'Membres';
$LNG['pa_founded'] = 'Fondée le';
$LNG['pa_no_leader'] = 'Sans chef';
$LNG['pa_tag'] = 'Sigle';
$LNG['pa_log_ally_tag'] = 'Sigle';
$LNG['pa_web'] = 'Site web';
$LNG['pa_log_ally_web'] = 'Site web';
$LNG['pa_about'] = 'Description';
$LNG['pa_log_ally_description'] = 'Description';
$LNG['pa_internal'] = 'Texte interne';
$LNG['pa_log_ally_text'] = 'Texte interne';
$LNG['pa_request'] = 'Modèle de candidature';
$LNG['pa_log_ally_request'] = 'Modèle de candidature';
$LNG['pa_closed'] = 'Candidatures fermées';
$LNG['pa_log_ally_request_notallow'] = 'Candidatures fermées';
$LNG['pa_kick'] = 'Retirer';
$LNG['pa_sure_kick'] = 'Retirer ce membre ?';
$LNG['pa_add'] = 'Ajouter';
$LNG['pa_err_alliance'] = 'Alliance introuvable.';
$LNG['pa_err_has_alliance'] = 'Ce joueur est déjà dans une alliance.';
$LNG['pa_fl_out'] = 'Aller';
$LNG['pa_fl_back'] = 'Retour';
$LNG['pa_fl_hold'] = 'En stationnement';
$LNG['pa_fl_broken'] = 'Événement manquant';
$LNG['pa_search_fleet'] = 'Joueur, planète, coordonnées ou #ID';
$LNG['pa_all'] = 'Tous';
$LNG['pa_way'] = 'Trajet';
$LNG['pa_locked'] = 'Suspendue';
$LNG['pa_lock'] = 'Suspendre';
$LNG['pa_unlock'] = 'Laisser repartir';
$LNG['pa_err_fleet'] = 'Flotte introuvable.';
$LNG['pa_log_fleet_lock'] = 'Flotte suspendue';
$LNG['pa_nav_staff'] = 'Équipe et droits';
$LNG['pa_staff_add'] = 'Ajouter un membre d’équipe';
$LNG['pa_staff_remove'] = 'Retirer de l’équipe';
$LNG['pa_sure_staff'] = 'Retirer ce membre de l’équipe ?';
$LNG['pa_staff_member'] = 'Par';
$LNG['pa_rights'] = 'Droits';
$LNG['pa_log_rights'] = 'Droits';
$LNG['pa_all_rights'] = 'Tous les droits';
$LNG['pa_err_fixed'] = 'Le rang de ce compte est protégé.';
$LNG['pa_open_player'] = 'Fiche joueur';
$LNG['pa_r_players'] = 'Voir les joueurs';
$LNG['pa_r_players_edit'] = 'Modifier les joueurs';
$LNG['pa_r_players_ban'] = 'Bannir des joueurs';
$LNG['pa_r_players_create'] = 'Créer joueurs, planètes et lunes';
$LNG['pa_r_players_delete'] = 'Supprimer des joueurs';
$LNG['pa_r_planets_edit'] = 'Modifier les planètes';
$LNG['pa_r_alliances_edit'] = 'Modifier les alliances';
$LNG['pa_l_giveaway'] = 'Cadeaux';
$LNG['pa_nav_gifts'] = 'Cadeaux';
$LNG['pa_l_transport'] = 'Transports';
$LNG['pa_search_log'] = 'Équipe, joueur, planète ou champ';
$LNG['pa_target'] = 'Cible';
$LNG['pa_nav_reset'] = 'Réinitialiser';
$LNG['pa_nav_rules'] = 'Règles du jeu';
$LNG['pa_nav_system'] = 'Système';
$LNG['pa_err_values'] = 'À vérifier :';
$LNG['pa_no_change'] = 'Aucun changement.';
$LNG['pa_saved_n'] = '%d valeurs enregistrées.';
$LNG['pa_all_unis'] = 'tous les univers';
$LNG['pa_u_sec'] = 's';
$LNG['pa_u_min'] = 'min';
$LNG['pa_v_m'] = 'min';
$LNG['pa_u_hour'] = '/ h';
$LNG['pa_v_per_h'] = '/ h';
$LNG['pa_u_hours'] = 'h';
$LNG['pa_v_h'] = 'h';
$LNG['pa_u_days'] = 'jours';
$LNG['pa_u_dm'] = 'matière noire';
$LNG['pa_t_general'] = 'Général';
$LNG['pa_t_economy'] = 'Vitesse et économie';
$LNG['pa_t_combat'] = 'Combat et protection';
$LNG['pa_t_start'] = 'Nouvelles colonies';
$LNG['pa_t_expedition'] = 'Expéditions';
$LNG['pa_t_bonus'] = 'Bonus';
$LNG['pa_t_imprint'] = 'Mentions légales';
$LNG['pa_s_position'] = 'Position';
$LNG['pa_s_notes'] = 'Notes par joueur';
$LNG['pa_s_access'] = 'Accès';
$LNG['pa_s_display'] = 'Affichage';
$LNG['pa_s_speed'] = 'Vitesse';
$LNG['pa_s_income'] = 'Revenus';
$LNG['pa_s_build'] = 'Construction';
$LNG['pa_s_trade'] = 'Marchand';
$LNG['pa_s_debris'] = 'Débris et lunes';
$LNG['pa_s_protection'] = 'Protection';
$LNG['pa_s_colonies'] = 'Colonies';
$LNG['pa_s_relocate'] = 'Déménagement';
$LNG['pa_s_fields'] = 'Taille des planètes';
$LNG['pa_s_sizes'] = 'Cases par position';
$LNG['pa_s_events'] = 'Événements';
$LNG['pa_s_game'] = 'Jeu';
$LNG['pa_s_ga'] = 'Google Analytics';
$LNG['pa_s_cleanup'] = 'Nettoyage';
$LNG['pa_s_stats'] = 'Statistiques';
$LNG['pa_s_captcha_login'] = 'À la connexion';
$LNG['pa_s_captcha_register'] = 'À l’inscription';
$LNG['pa_s_set'] = 'Enregistré – laisse vide pour le garder';
$LNG['pa_search_setting'] = 'Chercher une option';
$LNG['pa_g_factor'] = 'Facteur de coût';
$LNG['pa_g_max_level'] = 'Niveau maximal';
$LNG['pa_g_attack'] = 'Attaque';
$LNG['pa_g_defend'] = 'Bouclier';
$LNG['pa_g_capacity'] = 'Soute';
$LNG['pa_g_speed1'] = 'Vitesse';
$LNG['pa_g_speed2'] = 'Vitesse (propulsion améliorée)';
$LNG['pa_g_consumption1'] = 'Carburant';
$LNG['pa_g_consumption2'] = 'Carburant (propulsion améliorée)';
$LNG['pa_g_rapidfire'] = 'Tir rapide';
$LNG['pa_g_require'] = 'Prérequis';
$LNG['pa_g_defaults'] = 'Valeurs par défaut';
$LNG['pa_g_restored'] = 'Valeurs par défaut rétablies';
$LNG['pa_g_sure'] = 'Remettre toutes les valeurs de cette section par défaut ?';
$LNG['pa_g_element'] = 'Unité';
$LNG['pa_g_needs'] = 'Nécessite';
$LNG['pa_g_level'] = 'Niveau';
$LNG['pa_g_shots'] = 'Tirs';
$LNG['pa_gift_for'] = 'Destinataires';
$LNG['pa_gift_home'] = 'Planètes mères uniquement';
$LNG['pa_gift_active'] = 'Joueurs actifs uniquement';
$LNG['pa_gift_bots'] = 'Les bots aussi';
$LNG['pa_gift_send'] = 'Offrir';
$LNG['pa_gift_sure'] = 'Offrir à tous les joueurs sélectionnés ?';
$LNG['pa_gift_done'] = '%s joueurs ont reçu le cadeau.';
$LNG['pa_reset_sure'] = 'La sélection sera supprimée définitivement. Continuer ?';
$LNG['pa_reset_confirm'] = 'Tape « %s » pour confirmer';
$LNG['pa_reset_done'] = 'Réinitialisé.';
$LNG['pa_err_reset_fleets'] = 'Les colonies et les lunes ne peuvent être réinitialisées qu’avec les flottes.';
$LNG['pa_f_errors'] = 'Rapports d’erreur';
$LNG['pa_search_ticket'] = 'Objet, joueur ou #numéro';
$LNG['pa_last_answer'] = 'Dernière réponse';
$LNG['pa_answer'] = 'Réponse';
$LNG['pa_search_message'] = 'Joueur, objet ou texte';
$LNG['pa_c_class'] = 'Tâche';
$LNG['pa_c_times'] = 'Horaires';
$LNG['pa_c_next'] = 'Prochaine exécution';
$LNG['pa_c_last'] = 'Dernière exécution';
$LNG['pa_c_late'] = 'en retard';
$LNG['pa_c_running'] = 'en cours';
$LNG['pa_c_release'] = 'Lever le verrou';
$LNG['pa_c_on'] = 'Activer';
$LNG['pa_c_off'] = 'Désactiver';
$LNG['pa_y_care'] = 'Entretien';
$LNG['pa_y_cache'] = 'Vider le cache';
$LNG['pa_y_stats'] = 'Recalculer les points';
$LNG['pa_s_find_small'] = 'Petite trouvaille';
$LNG['pa_s_find_large'] = 'Grande trouvaille';
$LNG['pa_s_find_vlarge'] = 'Très grande trouvaille';
$LNG['pa_v_presets'] = 'Préréglages';
$LNG['pa_v_undo'] = 'Reprendre la valeur enregistrée';
$LNG['pa_v_mine'] = 'Niveau de la mine de métal';
$LNG['pa_v_build'] = 'Temps de construction';
$LNG['pa_v_prod'] = 'Production';
$LNG['pa_v_full'] = 'Hangars pleins après';
$LNG['pa_v_fly'] = 'Vol vers le système voisin';
$LNG['pa_v_far'] = 'Vol vers la galaxie voisine';
$LNG['pa_v_robo'] = 'avec usine de robots %s';
$LNG['pa_v_store'] = 'Hangar de métal %s';
$LNG['pa_v_cargo'] = 'Petit transporteur';
$LNG['pa_v_per_d'] = 'par jour';
$LNG['pa_v_loss'] = 'Unités détruites d’une valeur de';
$LNG['pa_v_points'] = 'Points du joueur';
$LNG['pa_v_debris'] = 'Débris des flottes';
$LNG['pa_v_debris_def'] = 'Débris des défenses';
$LNG['pa_v_moon'] = 'Chance de lune';
$LNG['pa_v_noob'] = 'Protection des débutants';
$LNG['pa_v_at_most'] = '%s max.';
$LNG['pa_v_safe'] = 'Protégé';
$LNG['pa_v_open'] = 'Attaquable';
$LNG['pa_v_safe_from'] = 'contre les joueurs de plus de %s points';
$LNG['pa_v_open_all'] = 'par tous les joueurs';
$LNG['pa_v_planets'] = 'Planètes dans l’univers';
$LNG['pa_v_size'] = 'Taille des colonies';
$LNG['pa_v_fields'] = 'cases';
$LNG['pa_v_colonies'] = 'Colonies par niveau d’astrophysique';
$LNG['pa_v_astro'] = 'Astrophysique %s';
$LNG['pa_v_over'] = 'Plus de 100 % au total : les derniers événements arrivent moins souvent, voire jamais.';
$LNG['pa_v_x_loss'] = 'Perte de flotte';
$LNG['pa_v_x_time'] = 'Autre temps de vol';
$LNG['pa_v_x_none'] = 'Rien';
$LNG['pa_v_daily'] = 'Bonus quotidien sur 30 jours d’affilée';
$LNG['pa_v_day'] = 'Jour %s';
$LNG['pa_v_week'] = 'Dans 7 jours';
$LNG['pa_v_month'] = 'Dans 30 jours';
$LNG['pa_v_friend'] = 'Par ami';
$LNG['pa_v_friend_at'] = 'à partir de %s points';
$LNG['pa_v_off'] = 'désactivé';
$LNG['pa_v_d'] = 'j';
$LNG['pa_v_s'] = 's';
$LNG['pa_v_p_classic'] = 'Classique';
$LNG['pa_v_p_brisk'] = 'Dynamique';
$LNG['pa_v_p_fast'] = 'Rapide';
$LNG['pa_v_p_turbo'] = 'Turbo';
$LNG['pa_v_p_calm'] = 'Paisible';
$LNG['pa_v_p_war'] = 'Guerre';
$LNG['adm_project_home'] = 'Page du projet';
$LNG['gsc_tab_visits'] = 'Visiteurs et joueurs';
$LNG['gsc_tab_search'] = 'Recherche Google';
$LNG['gsc_clicks'] = 'Clics';
$LNG['gsc_shown'] = 'Impressions';
$LNG['gsc_ctr'] = 'Taux de clics';
$LNG['gsc_place'] = 'Position';
$LNG['gsc_versus'] = 'Par rapport à la période précédente';
$LNG['gsc_queries'] = 'Termes de recherche';
$LNG['gsc_query'] = 'Terme de recherche';
$LNG['gsc_countries'] = 'Pays';
$LNG['gsc_country'] = 'Pays';
$LNG['gsc_devices'] = 'Appareils';
$LNG['gsc_device'] = 'Appareil';
$LNG['gsc_device_desktop'] = 'Ordinateur';
$LNG['gsc_device_mobile'] = 'Mobile';
$LNG['gsc_device_tablet'] = 'Tablette';
$LNG['gsc_map_errors'] = 'Erreurs / avertissements';
$LNG['gsc_map_read'] = 'Dernière lecture';
$LNG['gsc_setup'] = 'Se connecter à la Google Search Console';
$LNG['gsc_missing'] = 'Il manque curl ou openssl au serveur.';
$LNG['gsc_step1'] = 'Activez l’API Search Console :';
$LNG['gsc_step2'] = 'Créez un compte de service, puis une nouvelle clé JSON sous « Clés » :';
$LNG['gsc_step3'] = 'Envoyez ici le fichier de clé :';
$LNG['gsc_step4'] = 'Ajoutez l’adresse e-mail du compte de service comme utilisateur (« Limité » suffit) :';
$LNG['gsc_file'] = 'Fichier de clé (JSON)';
$LNG['gsc_connect'] = 'Connecter';
$LNG['gsc_connected'] = 'Connecté.';
$LNG['gsc_disconnect'] = 'Déconnecter';
$LNG['gsc_disconnected'] = 'Déconnecté.';
$LNG['gsc_not_connected'] = 'La Google Search Console n’est pas encore connectée.';
$LNG['gsc_none'] = 'Ajoutez ce compte de service comme utilisateur dans la Search Console :';
$LNG['gsc_open'] = 'Ouvrir la Search Console';
$LNG['gsc_asof'] = 'Données au %s';
$LNG['gsc_site'] = 'Site web';
$LNG['gsc_refresh'] = 'Recharger';
$LNG['gsc_err_file'] = 'Ce n’est pas le fichier de clé d’un compte de service.';
$LNG['gsc_err_key'] = 'Google n’accepte pas la clé.';
$LNG['gsc_err_access'] = 'Le compte de service n’a pas le droit de lire ce site.';
$LNG['gsc_err_api'] = 'L’API Search Console n’est pas encore activée.';
$LNG['gsc_err_limit'] = 'Trop de requêtes, réessayez dans 15 minutes.';
$LNG['gsc_err_net'] = 'Google est injoignable pour le moment.';
$LNG['app_title'] = 'Application Android';
$LNG['app_package'] = 'Nom du paquet';
$LNG['app_prints'] = 'Empreintes SHA-256';
$LNG['app_prints_info'] = 'Une par ligne : la clé de la Play Console (signature d’application) et votre propre clé d’importation.';
$LNG['ios_title'] = 'Application iPhone';
$LNG['ios_bundle'] = 'Identifiant de l’application (Bundle ID)';
$LNG['ios_team'] = 'Identifiant d’équipe';
$LNG['ios_key_id'] = 'Identifiant de la clé';
$LNG['ios_key'] = 'Clé pour les messages push';
$LNG['ios_key_info'] = 'Contenu du fichier .p8 du compte développeur Apple. Cochez « Apple Push Notifications service (APNs) » et « Sign in with Apple » en créant la clé.';

$LNG['modul_75'] = 'Jouer tout de suite (accès invité)';
$LNG['modul_74'] = 'Protection invisible contre les robots';
$LNG['modul_76'] = 'Les nouveaux visiteurs voient toujours la langue par défaut';
$LNG['sec_mail_fixed'] = 'Le compte de messagerie est défini dans includes/config.php et ne peut être ni lu ni modifié ici.';
$LNG['pa_s_quick'] = 'Démarrage rapide';
$LNG['se_first_steps'] = 'Objectifs récompensés pour les nouveaux joueurs';
$LNG['se_quick_start'] = 'Les premiers niveaux se construisent plus vite';
$LNG['aw_menu'] = 'Wiki';
