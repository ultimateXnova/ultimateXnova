<?php

// Traduction Française by BigTwoProduction (KickXAss4Ever & Apocalypto2202) - All rights reserved (C) 2016
// Web : http://www.big-two.tk
// Version 1.0 - Initial release
// Version 1.1 - Decode accent HTML to UTF-8 format & small spellchecking

//General
// Site Title
$LNG['siteTitleIndex'] = 'Accueil';
$LNG['siteTitleRegister'] = 'S\'inscrire';
$LNG['siteTitleScreens'] = 'Captures d\'écran';
$LNG['siteTitleBanList'] = 'Bannis';
$LNG['siteTitleBattleHall'] = 'Panthéon';
$LNG['siteTitleRules'] = 'Règles';
$LNG['siteTitleNews'] = 'Actualités';
$LNG['siteTitleDisclaimer'] = 'Mentions légales';
$LNG['siteTitleLostPassword'] = 'Mot de passe perdu ?';
/* ------------------------------------------------------------------------------------------ */
// Menu
$LNG['forum'] = 'Forum';
$LNG['menu_index'] = 'Accueil';
$LNG['menu_news'] = 'News';
$LNG['menu_rules'] = 'Règles';
$LNG['menu_banlist'] = 'Bannis';
$LNG['menu_battlehall'] = 'Hall of Fame';
$LNG['menu_disclamer'] = 'Contacter un administrateur';
$LNG['menu_register'] = 'S\'enregistrer';

// Universe select
$LNG['chose_a_uni'] = 'Choisir un univers';
$LNG['universe'] = 'Univers';
$LNG['uni_closed'] = ' (fermée)';

// Button
$LNG['buttonRegister'] = 'S\'enregistrer maintenant!';
$LNG['buttonScreenshot'] = 'Capture d\'écran';
$LNG['buttonLostPassword'] = 'Mot de passe perdu ?';

// Start
$LNG['gameInformations'] = "Un jeu de conquête spatial en temps réel.\nJeu connu et joué par des milliers d'utilisateurs par univers.\nPas de téléchargement requis (hors application) juste un navigateur internet.\nS'enregistrer gratuitement";

// Login
$LNG['loginHeader'] = 'Connexion';
$LNG['loginUsername'] = 'Login';
$LNG['loginPassword'] = 'Mot de passe';
$LNG['loginButton'] = 'Se connecter';
$LNG['loginInfo'] = 'En me connectant j\'accepte les %s.';
$LNG['loginWelcome'] = 'Bienvenue sur %s';
$LNG['loginServerDesc'] = '%s est un jeu de stratégie spatiale pour le navigateur. Conquérez des planètes, construisez votre flotte et combattez d\'autres joueurs.<br><b>Open source et gratuit.</b>';

// Register
$LNG['registerFacebookAccount'] = 'Se connecter avec son compte Facebook';
$LNG['registerUsername'] = 'Login';
$LNG['registerUsernameDesc'] = 'Le login doit contenir au moins 3 et au maximum 25 caractères et points, et peut se composer de chiffres, lettres, underscores et espace';
$LNG['registerPassword'] = 'Mot de passe';
$LNG['registerPasswordDesc'] = 'Le mot de passe doit comporter au moins %s caractéres.';
$LNG['registerPasswordReplay'] = 'Répéter le mot de passe';
$LNG['registerPasswordReplayDesc'] = 'S\'il vous plaît entrez une seconde fois le mot de passe.';
$LNG['registerEmail'] = 'E-mail';
$LNG['registerEmailDesc'] = 'Entrer votre adresse e-Mail s\'il vous plaît!';
$LNG['registerEmailReplay'] = 'Répéter l\'adresse e-Mail';
$LNG['registerEmailReplayDesc'] = 'S\'il vous plaît entrez une seconde fois l\'adresse e-Mail!';
$LNG['registerLanguage'] = 'Langue';
$LNG['registerReferral'] = 'Parrainé par :';
$LNG['registerCaptcha'] = 'Code de sècuritè:';
$LNG['registerCaptchaDesc'] = 'S\'il vous plaît entrez les caractères ci-dessous dans le champ vide. Il n\'y a pas de sensibilitè à la casse';
$LNG['registerCaptchaReload'] = 'Recharger Captcha.';
$LNG['registerRules'] = 'Règles';
$LNG['registerRulesDesc'] = 'Je suis d\'accord avec les %s';

$LNG['registerBack'] = 'Retour';
$LNG['registerNext'] = 'Suivant';

$LNG['registerErrorUniClosed'] = 'Les enregistrements sont fermèes sur cet univers.!';
$LNG['registerErrorUsernameEmpty'] = 'Vous devez renseignez un login!';
$LNG['registerErrorUsernameChar'] = 'Votre login peut seulement contenir des nombres, lettres, espaces, _, -, . Seulement!';
$LNG['registerErrorUsernameExist'] = 'Le login est dèjà pris!';
$LNG['registerErrorPasswordLength'] = 'Le mot de passe doit comporter au moins %s caractères!';
$LNG['registerErrorPasswordSame'] = 'Les deux mots de passe entrès ne sont pas les mêmes!';
$LNG['registerErrorMailEmpty'] = 'Vous devez spècifier une adresse e-mail!';
$LNG['registerErrorMailInvalid'] = 'Adresse e-Mail invalide!';
$LNG['registerErrorMailSame'] = 'Les deux adresses e-Mail renseignèes ne sont pas les mêmes!';
$LNG['registerErrorMailExist'] = 'L\'adresse e-mail est dèjà enregistrè!';
$LNG['registerErrorRules'] = 'Vous devez accepter les règles!';
$LNG['registerErrorCaptcha'] = 'Le code de sécurité est incorrect !';

$LNG['registerMailVerifyTitle'] = 'Active ton compte sur %s';
$LNG['registerMailVerifyError'] = 'Impossible d\'envoyer l\'e-Mail: %s';

$LNG['reg_complete_mail_title'] = 'Bienvenue sur %s!';

$LNG['registerSendComplete'] = 'Merci pour votre enregistrement. Vous devez consulter vos e-Mail (Attention peut-etre dans les SPAM) avec plus d\'informations.';

$LNG['reg_welcome_msg_sender'] = 'Administrateur';
$LNG['reg_welcome_msg_subject'] = 'Bienvenue';
$LNG['reg_welcome_msg_text'] = 'Bienvenue sur %s! D\'abord vous devez construire une centrale solaire, parce que l\'ènergie est nècessaire pour la production de matières premières. Pour en construire une, clic gauche dans le menu «bâtiments». Puis construire le 4e bâtiment à partir du haut. </br>Lorsque vous avez de l\'énergie, vous pouvez commencer 	à construire des mines. Aller aux bâtiments dans le menu et de construire une mine de métal, suivie d\'une mine de cristal.</br></br>Afin d\'être en mesure de construire des vaisseaux, vous devez avoir un chantier naval. Pour voir ce qui est nécessaire pour débloquer la construction vous pouvez jeter un oeil à Technologies dans le menu de gauche.</br>Si vous avez plus de questions, vous pouvez consulter le guide des débutants, notre forum ou ouvrir un ticket de support.</br></br>L\'équipe vous souhaite beaucoup de plaisir à explorez l\'univers!';

//Verify

$LNG['verify_no_user_found'] = 'Requête invalide!';
$LNG['verify_success'] = 'Le login "%s" est actif!';

//lostpassword
$LNG['passwordInfo'] = 'Saisis ton nom d\'utilisateur et ton adresse e-mail. Nous t\'enverrons un lien.';
$LNG['passwordUsername'] = 'Nom d\'utilisateur';
$LNG['passwordMail'] = 'E-mail';
$LNG['passwordCaptcha'] = 'Code de sécurité';
$LNG['passwordSubmit'] = 'Envoyer';
$LNG['passwordErrorUsernameEmpty'] = 'Vous n\'avez pas spécifié le login!';
$LNG['passwordErrorMailEmpty'] = 'Vous n\'avez pas saisi d\'adresse e-mail !';
$LNG['passwordErrorUnknown'] = 'Votre compte n\'a pas pu être trouvé avec les donnéces fournies (veuillez contrôller les champs renseignécs).';
$LNG['passwordErrorOnePerDay'] = 'Le mot de passe de ce compte a été demandé 24 heures avant. Vous ne pouvez donc pas demander de mot de passe pour ce compte pendant les prochaines 24 heures.';

$LNG['passwordValidMailTitle'] = 'Nouveau mot de passe pour %s';
$LNG['passwordValidMailSend'] = 'Vous recevrez sous peu un e-mail contenant des informations complémentaires.';

$LNG['passwordValidInValid'] = 'Requête invalide!';
$LNG['passwordChangedMailSend'] = 'Vous recevrez sous peu un e-mail contenant votre mot de passe.';
$LNG['passwordChangedMailTitle'] = 'Ton nouveau mot de passe pour %s';

$LNG['passwordBack'] = 'Retour';
$LNG['passwordNext'] = 'Suivant';

//case default

$LNG['login_error_1'] = "E-mail non saisi !";
$LNG['login_error_2'] = "Le mot de passe n'est pas saisi !";
$LNG['login_error_3'] = "Votre session a expiré. Veuillez vous reconnecter.";
$LNG['login_error_4'] = "ReCaptcha n'est pas correct !";
$LNG['login_error_5'] = "Le mot de passe saisi est erroné !";
//Rules
$LNG['rulesHeader'] = 'Règles';

//NEWS
$LNG['news_overview'] = 'News';
$LNG['news_from'] = 'Le %s par %s';
$LNG['news_does_not_exist'] = 'Pas de news disponible!';

//Impressum
$LNG['disclamerLabelAddress'] = 'Adresse du jeu:';
$LNG['disclamerLabelPhone'] = 'Num. de téléphone:';
$LNG['disclamerLabelMail'] = 'Email support:';
$LNG['loginRememberMe'] = 'Se souvenir de moi';
$LNG['loginOr'] = 'ou';
$LNG['loginShowPassword'] = 'Afficher le mot de passe';
$LNG['registerSectionAccount'] = 'Identifiants';
$LNG['registerSectionSecurity'] = 'Sécurité du compte';
$LNG['disclamerLabelNotice'] = 'Plus d\'informations';

// ---- translations added 2026-12 ----
$LNG['login_email'] = 'E-mail / Nom d\'utilisateur';
$LNG['log_err_0'] = 'La connexion a échoué. Veuillez réessayer.';
$LNG['log_err_1'] = 'Jeton CSRF invalide, actualisez la page et réessayez.';
$LNG['log_err_2'] = 'Le mot de passe est vide.';
$LNG['log_err_3'] = 'L\'e-mail / nom d\'utilisateur est vide.';
$LNG['log_err_4'] = 'Identifiants introuvables !';
$LNG['log_err_5'] = 'Données incorrectes, la vérification a échoué.';
$LNG['log_err_6'] = 'Le captcha de connexion est incorrect.';
$LNG['log_suc_1'] = 'Succès.';
$LNG['reg_err_1'] = 'Le jeu est désactivé, vous ne pouvez pas vous inscrire pour le moment.';
$LNG['reg_err_2'] = 'Les inscriptions sont fermées dans cet univers !';
$LNG['reg_err_3'] = 'Vous avez choisi une question secrète invalide !';
$LNG['reg_err_4'] = 'La réponse à la question secrète ne peut pas être vide !';
$LNG['reg_err_5'] = 'La réponse à la question secrète ne peut pas dépasser 64 caractères !';
$LNG['reg_err_6'] = 'Vous devez saisir un nom d\'utilisateur !';
$LNG['reg_err_7'] = 'Votre nom d\'utilisateur ne peut contenir que des chiffres, des lettres, des espaces, _, - et . !';
$LNG['reg_err_8'] = 'Le mot de passe doit contenir au moins %s caractères !';
$LNG['reg_err_9'] = 'Le mot de passe est trop long';
$LNG['reg_err_10'] = 'Adresse e-mail invalide !';
$LNG['reg_err_11'] = 'L\'e-mail ne peut pas être vide.';
$LNG['reg_err_12'] = 'L\'e-mail est trop long.';
$LNG['reg_err_13'] = 'Vous devez accepter le règlement !';
$LNG['reg_err_14'] = 'Jeton CSRF invalide, actualisez la page et réessayez.';
$LNG['reg_err_15'] = 'Ce nom d\'utilisateur est déjà pris !';
$LNG['reg_err_16'] = 'Cette adresse e-mail est déjà enregistrée !';
$LNG['reg_err_17'] = 'reCAPTCHA incorrect';
$LNG['reg_err_18'] = 'Univers modifié ou invalide dans le formulaire, actualisez la page et réessayez';
$LNG['reg_suc_1'] = 'Merci pour votre inscription. Consultez vos e-mails pour vérifier votre compte.';
$LNG['reg_suc_2'] = 'Votre compte attend sa vérification, un nouvel e-mail a été envoyé !';
$LNG['registerPrivacyDesc'] = 'J\'ai lu et pris connaissance de : %s.';
$LNG['registerSecretQuestionText'] = 'Veuillez choisir une question secrète';
$LNG['registerSecretQuestionAnswerText'] = 'Réponse à votre question secrète';
$LNG['registerSecretQuestionArray'][0] = 'Dans quelle ville êtes-vous né ?';
$LNG['registerSecretQuestionArray'][1] = 'Quel est le nom de votre animal de compagnie préféré ?';
$LNG['registerSecretQuestionArray'][2] = 'Quel est le nom de jeune fille de votre mère ?';
$LNG['registerSecretQuestionArray'][3] = 'Quel lycée avez-vous fréquenté ?';
$LNG['registerSecretQuestionArray'][4] = 'Comment s\'appelait votre école primaire ?';
$LNG['registerSecretQuestionArray'][5] = 'Quelle était la marque de votre première voiture ?';
$LNG['registerSecretQuestionArray'][6] = 'Quel était votre plat préféré enfant ?';
$LNG['verifyAdminMessage'] = 'Le nom d\'utilisateur "%s" a été activé !';
$LNG['bh_no_battles'] = 'Aucun combat pour l\'instant.';
$LNG['login_bye_title'] = 'Déconnecté, à bientôt !';
$LNG['login_bye_text'] = 'Votre session est terminée.';
$LNG['imprintProvider'] = 'Informations conformément au § 5 DDG';
$LNG['imprintContact'] = 'Contact';
$LNG['imprintMail'] = 'E-mail';
$LNG['imprintPhone'] = 'Téléphone';
$LNG['imprintRegister'] = 'Registre & fiscalité';
$LNG['imprintRegisterEntry'] = 'Inscription au registre';
$LNG['imprintVat'] = 'N° de TVA (§ 27a UStG)';
$LNG['imprintResponsible'] = 'Responsable selon le § 18 (2) MStV';
$LNG['imprintDispute'] = 'Règlement des litiges de consommation';
$LNG['imprintDisputeText'] = 'Nous ne sommes ni disposés ni tenus de participer à une procédure de règlement des litiges devant un organisme de médiation de la consommation.';
$LNG['imprintMissing'] = 'Ces informations seront ajoutées prochainement.';
$LNG['siteTitlePrivacy'] = 'Confidentialité';
$LNG['privacyTitle'] = 'Politique de confidentialité';
$LNG['privacyController'] = 'Responsable du traitement (art. 4 (7) RGPD)';
$LNG['privacyContact'] = 'Contact pour la protection des données';
$LNG['privacyUpdated'] = 'Dernière mise à jour';
$LNG['privacyMissing'] = 'Les coordonnées du responsable du traitement seront ajoutées prochainement.';
$LNG['consentTitle'] = 'Cookies & confidentialité';
$LNG['consentText'] = 'Nous utilisons uniquement des cookies techniquement nécessaires pour la connexion. Aucun suivi, aucune publicité.';
$LNG['consentTextStats'] = 'Nous utilisons des cookies nécessaires pour la connexion. Avec votre accord, nous utilisons aussi Google Analytics pour améliorer le site.';
$LNG['consentMore'] = 'En savoir plus';
$LNG['consentOk'] = 'Compris';
$LNG['consentAll'] = 'Tout accepter';
$LNG['consentEssential'] = 'Nécessaires uniquement';
$LNG['privacy_sections']['overview'][0] = 'bi-shield-lock';
$LNG['privacy_sections']['overview'][1] = 'En bref';
$LNG['privacy_sections']['overview'][2] = 'Nous ne traitons que les données nécessaires au fonctionnement du jeu. Nous ne vendons pas de données, n\'affichons pas de publicité et n\'utilisons aucun service de suivi ou d\'analyse.';
$LNG['privacy_sections']['hosting'][0] = 'bi-hdd-network';
$LNG['privacy_sections']['hosting'][1] = 'Hébergement et journaux serveur';
$LNG['privacy_sections']['hosting'][2] = 'Lorsque vous ouvrez nos pages, le serveur traite des données techniquement nécessaires : adresse IP, date et heure, page demandée, navigateur et système d\'exploitation. Cela garantit la sécurité et la stabilité du service (art. 6 (1) (f) RGPD). Les journaux serveur sont supprimés au plus tard après 14 jours, sauf s\'ils sont nécessaires pour enquêter sur un incident de sécurité.';
$LNG['privacy_sections']['account'][0] = 'bi-person-vcard';
$LNG['privacy_sections']['account'][1] = 'Compte de jeu';
$LNG['privacy_sections']['account'][2] = 'Lors de l\'inscription, nous enregistrons votre nom d\'utilisateur, votre adresse e-mail, votre mot de passe (uniquement sous forme de hachage sécurisé), votre langue, la date d\'inscription et l\'adresse IP à la connexion, ainsi que vos données de jeu : planètes, flottes, recherches, messages, alliance et points. La base légale est l\'exécution du contrat d\'utilisation (art. 6 (1) (b) RGPD). Nous utilisons aussi les adresses IP pour détecter les comptes multiples et les abus (art. 6 (1) (f) RGPD).';
$LNG['privacy_sections']['chat'][0] = 'bi-chat-dots';
$LNG['privacy_sections']['chat'][1] = 'Chat et messages';
$LNG['privacy_sections']['chat'][2] = 'Le chat et les messages en jeu sont enregistrés pour que les destinataires puissent les lire. Les messages signalés peuvent être consultés par les modérateurs pour vérifier les infractions au règlement (art. 6 (1) (b) et (f) RGPD). Lorsque la passerelle Discord est active, les messages du chat global sont envoyés avec les noms d\'utilisateur vers notre serveur Discord.';
$LNG['privacy_sections']['cookies'][0] = 'bi-cookie';
$LNG['privacy_sections']['cookies'][1] = 'Cookies et stockage local';
$LNG['privacy_sections']['cookies'][2] = 'Nous ne plaçons que des cookies techniquement nécessaires : un cookie de session pour la connexion et, si vous choisissez « Se souvenir de moi », un cookie qui reconnaît votre appareil. Les réglages comme la disposition de la barre de menu sont conservés dans le stockage local de votre navigateur. Votre choix dans le bandeau cookies y est aussi enregistré. Aucun consentement n\'est requis pour cela (§ 25 (2) n° 2 TDDDG).';
$LNG['privacy_sections']['mail'][0] = 'bi-envelope';
$LNG['privacy_sections']['mail'][1] = 'E-mails';
$LNG['privacy_sections']['mail'][2] = 'Nous envoyons des e-mails pour l\'inscription, la réinitialisation du mot de passe, les liens de connexion et les avis importants concernant votre compte. Vous recevez des actualités uniquement si vous ne les avez pas désactivées dans les options, et vous pouvez vous désabonner à tout moment.';
$LNG['privacy_sections']['security'][0] = 'bi-key';
$LNG['privacy_sections']['security'][1] = 'Double authentification et connexion via des tiers';
$LNG['privacy_sections']['security'][2] = 'Si vous activez la connexion à deux facteurs, nous enregistrons la clé secrète de façon chiffrée. Si vous vous connectez via un tiers comme Discord, nous recevons de sa part votre identifiant, votre nom et éventuellement votre adresse e-mail. La politique de confidentialité du fournisseur s\'applique également.';
$LNG['privacy_sections']['cdn'][0] = 'bi-cloud-arrow-down';
$LNG['privacy_sections']['cdn'][1] = 'Bibliothèques externes';
$LNG['privacy_sections']['cdn'][2] = 'Certaines bibliothèques (Bootstrap, icônes) sont chargées depuis le réseau de diffusion de contenu jsDelivr, qui reçoit votre adresse IP. Nous avons un intérêt légitime à une diffusion rapide et fiable (art. 6 (1) (f) RGPD).';
$LNG['privacy_sections']['stats'][0] = 'bi-graph-up';
$LNG['privacy_sections']['stats'][1] = 'Statistiques de visite sans cookies';
$LNG['privacy_sections']['stats'][2] = 'Nous comptons les visites de nos pages publiques avec notre propre méthode, sur notre serveur. Pour ne compter un visiteur qu\'une fois par jour, nous créons une somme de contrôle à partir de l\'adresse IP, de l\'identifiant du navigateur et d\'une valeur aléatoire qui change chaque jour. L\'adresse IP n\'est pas enregistrée ; la valeur aléatoire et les sommes de contrôle sont supprimées le lendemain, si bien qu\'aucune conclusion sur des personnes n\'est possible. Nous enregistrons aussi le nom du site d\'où vous venez. Dans le jeu, nous comptons les pages vues par joueur et par jour pour évaluer l\'activité ; ces données sont supprimées après 180 jours. La base légale est notre intérêt légitime à améliorer le service (art. 6 (1) (f) RGPD).';
$LNG['privacy_sections']['recaptcha'][0] = 'bi-robot';
$LNG['privacy_sections']['recaptcha'][1] = 'Google reCAPTCHA';
$LNG['privacy_sections']['recaptcha'][2] = 'Pour nous protéger des inscriptions automatisées, nous utilisons Google reCAPTCHA (Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irlande). Votre adresse IP et des informations sur votre navigateur, entre autres, sont transmises à Google, y compris aux États-Unis. La base légale est notre intérêt légitime à prévenir les abus (art. 6 (1) (f) RGPD).';
$LNG['privacy_sections']['storage'][0] = 'bi-hourglass-split';
$LNG['privacy_sections']['storage'][1] = 'Durée de conservation';
$LNG['privacy_sections']['storage'][2] = 'Nous conservons vos données tant que votre compte existe. Si vous supprimez votre compte ou s\'il reste longtemps inactif, les données du compte sont supprimées après le délai annoncé dans le jeu. Les obligations légales de conservation restent inchangées.';
$LNG['privacy_sections']['rights'][0] = 'bi-person-check';
$LNG['privacy_sections']['rights'][1] = 'Vos droits';
$LNG['privacy_sections']['rights'][2] = 'Vous disposez d\'un droit d\'accès (art. 15), de rectification (art. 16), d\'effacement (art. 17), de limitation du traitement (art. 18), de portabilité des données (art. 20) et d\'opposition au traitement fondé sur l\'intérêt légitime (art. 21 RGPD). Contactez-nous à l\'adresse ci-dessus. Vous pouvez aussi introduire une réclamation auprès d\'une autorité de contrôle de la protection des données (art. 77 RGPD).';
$LNG['privacy_sections']['minors'][0] = 'bi-people';
$LNG['privacy_sections']['minors'][1] = 'Enfants';
$LNG['privacy_sections']['minors'][2] = 'Vous devez avoir au moins 16 ans pour utiliser le jeu, ou disposer du consentement de vos parents (art. 8 RGPD).';
$LNG['news_close'] = 'Fermer';
$LNG['news_cat_general'] = 'Général';
$LNG['news_cat_update'] = 'Mise à jour';
$LNG['news_cat_event'] = 'Événement';
$LNG['news_cat_maintenance'] = 'Maintenance';
$LNG['news_cat_community'] = 'Communauté';
$LNG['news_all'] = 'Tout';

$LNG['registerErrorPrivacy'] = 'Confirme que tu as lu la politique de confidentialité.';
$LNG['meta_title'] = 'ultimateXnova | Stratégie spatiale dans ton navigateur';
$LNG['meta_desc'] = 'Jeu de stratégie spatiale gratuit sur navigateur : développe tes planètes, construis des flottes, combats avec des alliances. Sur PC et mobile.';
$LNG['nav_close'] = 'Fermer';

$LNG['regTitle'] = 'Nouvelle partie';
$LNG['regStart'] = 'Jouer tout de suite';
$LNG['regStartHint'] = 'Tu choisis ton nom, ton e-mail et ton mot de passe plus tard, dans le jeu.';
$LNG['regWith'] = 'ou avec';
$LNG['regGoOn'] = 'Continuer avec %s';
$LNG['regHave'] = 'J’ai déjà un compte';
$LNG['regConsent'] = 'En commençant, tu acceptes les %s et confirmes avoir lu la %s.';
$LNG['regErrShield'] = 'Ton navigateur n’a pas pu être vérifié. Recharge la page et réessaie.';
$LNG['regErrMany'] = 'Plusieurs parties ont déjà été lancées aujourd’hui depuis ta connexion. Utilise l’un des services ou réessaie demain.';
