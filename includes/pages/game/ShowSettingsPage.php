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

require_once ROOT_PATH.'includes/classes/StatBanner.php';

class ShowSettingsPage extends AbstractGamePage
{
    public static int $require_module = 0;

    /**
     * ultimateXnova: available background images of the nextgen design
     * (styles/theme/nextgen/img/background/<name>.webp), stored in users.bg_img
     */
    public const BACKGROUND_IMAGES = [
        'mars',
        'light_green',
        'intense_blue',
        'dark_blue',
        'mountains',
        'orbit',
        'supernova',
        'spaceport',
    ];

    public function __construct()
    {
        parent::__construct();
    }

    public function showVacation(): void
    {
        global $LNG, $USER;

        $this->assign([
            'vacation_until' => _date(
                $LNG['php_tdformat'],
                $USER['vacation_until'],
                $USER['timezone']
            ),
            'delete'           => $USER['delete_mode'],
            'can_end_vacation' => ($USER['authlevel'] > AUTH_USR) || ($USER['vacation_until'] < TIMESTAMP),
        ]);

        $this->display('page.settings.vacation.tpl');
    }

    private const PUSH_ICONS = ['attack' => 'bi-shield-exclamation', 'spy' => 'bi-eye', 'message' => 'bi-envelope', 'build' => 'bi-building',
        'research' => 'bi-lightbulb', 'fleet' => 'bi-send'];

    public function show(): void
    {
        global $USER, $LNG, $config;
        if ($USER['vacation_mode'] == 1)
        {
            $this->showVacation();
            return;
        }

        // ultimateXnova: create a linked account (users.child_of) in another universe
        $new_uni_msg = false;
        $start_in_uni = HTTP::_GP('startinuni', 0);
        if ($start_in_uni > 0)
        {
            $new_uni_msg = $this->createAccountInUniverse($start_in_uni);
        }

        $available_universes = $this->getFreeUniverses();

        $this->assign([
            'Selectors' => [
                'timezones' => get_timezone_selector(),
                'Sort'      => [
                    0 => $LNG['op_sort_normal'],
                    1 => $LNG['op_sort_koords'],
                    2 => $LNG['op_sort_abc']],
                'SortUpDown' => [
                    0 => $LNG['op_sort_up'],
                    1 => $LNG['op_sort_down'],
                ],
                'lang' => $LNG->getAllowedLangs(false),
            ],
            'adminProtection' => $USER['authattack'],
            'userAuthlevel'   => $USER['authlevel'],
            'changeNickTime'  => ($USER['uctime'] + USERNAME_CHANGETIME) - TIMESTAMP,
            'username'        => $USER['username'],
            'email'           => $USER['email'],
            'permaEmail'      => $USER['email_2'],
            'twofa_mail'      => (int) $USER['twofa_mail'],
            'twofa_available' => $this->twofaAvailable(),
            'settings_extra'  => Modules::html('settings.fields', $USER),
            'settings_top'    => Modules::html('settings.top', $USER),
            'settings_logins' => Modules::html('settings.logins', $USER),
            'theme_choice'    => (int) Config::get()->theme_user_choice === 1 && isModuleAvailable(MODULE_THEME_CHOICE),
            'theme_own'       => ThemeColor::normalize((string) $USER['theme_color']),
            'theme_uni'       => ThemeColor::resolve(),
            'theme_presets'   => array_map(static fn ($key) => $GLOBALS['LNG'][$key], ThemeColor::PRESETS),
            'pw_hint'         => $this->passwordHint(),
            'userLang'        => $USER['lang'],
            'planetSort'      => $USER['planet_sort'],
            'planetOrder'     => $USER['planet_sort_order'],
            'spycount'        => $USER['spio_anz'],
            'fleetActions'    => $USER['settings_fleetactions'],
            'timezone'        => $USER['timezone'],
            'delete'          => $USER['delete_mode'],
            'queueMessages'   => $USER['hof'],
            'spy_message_mode' => $USER['spy_message_mode'],
            'galaxySpy'       => $USER['settings_esp'],
            'galaxyBuddyList' => $USER['settings_bud'],
            'galaxyMissle'    => $USER['settings_mis'],
            'galaxyMessage'   => $USER['settings_wri'],
            'blockPM'         => $USER['settings_blockPM'],
            'userid'          => $USER['id'],
            'ref_active'      => $config->ref_active,
            'SELF_URL'        => PROTOCOL.HTTP_HOST.HTTP_ROOT,
            'bg_img'          => (string) ($USER['bg_img'] ?? ''),
            'bg_auto'         => ThemeColor::universeBackground(Universe::current(), ThemeColor::resolve(0, $USER)),
            'bg_images'       => self::BACKGROUND_IMAGES,
            'banner_style'    => StatBanner::style((string) ($USER['banner_style'] ?? '')),
            'banner_styles'   => array_combine(StatBanner::STYLES, array_map(fn ($s) => $LNG['ub_style_'.$s] ?? $s, StatBanner::STYLES)),
            'is_multi_universe'   => count(Universe::getAvailableUniverses()) > 1,
            'available_universes' => $available_universes,
            'new_uni_msg'         => $new_uni_msg,
        ]);

        // push notifications: the choices of this player, the event list and the hours for the quiet time
        require_once 'includes/classes/PushService.php';
        $push_prefs = PushService::available() ? PushService::prefs((int) $USER['id']) : ['events' => [], 'quiet_from' => -1, 'quiet_to' => -1, 'quiet_attacks' => 1];
        $push_events = [];
        foreach (PushService::EVENTS as $ev) {
            $push_events[$ev] = ['label' => $LNG['push_ev_'.$ev], 'icon' => self::PUSH_ICONS[$ev], 'on' => in_array($ev, $push_prefs['events'], true)];
        }
        $this->assign([
            'push_ok'     => PushService::available(),
            'push_prefs'  => $push_prefs,
            'push_events' => $push_events,
            'push_hours'  => range(0, 23),
            // the background pictures to choose from (file name => label)
            'bg_list'     => ['mars' => 'Orange Mars', 'light_green' => 'Green Canyon', 'intense_blue' => 'Blue Nightsky', 'dark_blue' => 'Dark Horizon',
                'mountains' => 'Foggy Mountains', 'orbit' => 'Orbit', 'supernova' => 'Supernova', 'spaceport' => 'Spaceport'],
        ]);

        $this->display('page.settings.default.tpl');
    }

    /**
     * ultimateXnova: universes the player has no (linked) account in yet
     * universe id => universe name
     */
    private function getFreeUniverses(): array
    {
        global $USER;

        $player_util = new PlayerUtil();
        $free_universes = $player_util->getFreeUniverses($USER['id']);

        return is_array($free_universes) ? $free_universes : [];
    }

    /**
     * ultimateXnova: clone the current account into another universe (child account)
     * returns the message for the settings page
     */
    private function createAccountInUniverse(int $universe_id): string
    {
        global $USER, $LNG;

        $msg_success = isset($LNG['multiUniverseCreated']) ?
            $LNG['multiUniverseCreated'] :
            'Your account has been created in the new universe.';
        $msg_error = isset($LNG['multiUniverseError']) ?
            $LNG['multiUniverseError'] :
            'An error occurred while creating your account in the new universe.';

        if (!array_key_exists($universe_id, $this->getFreeUniverses()))
        {
            return $msg_error;
        }

        try
        {
            $player_util = new PlayerUtil();
            $result = $player_util->duplicatePlayer($USER['id'], $universe_id);
        }
        catch (Exception $e)
        {
            return $msg_error;
        }

        return ($result === false) ? $msg_error : $msg_success;
    }

    private function CheckVMode(): bool
    {
        global $USER, $PLANET;

        if (!empty($USER['b_tech'])
            || !empty($PLANET['b_building'])
            || !empty($PLANET['b_shipyard']))
        {
            return false;
        }

        $db = Database::get();

        $sql = "SELECT COUNT(*) as state FROM %%FLEETS%% WHERE `fleet_owner` = :userID;";
        $fleets = $db->selectSingle($sql, [
            ':userID' => $USER['id'],
        ], 'state');

        if ($fleets != 0)
        {
            return false;
        }

        $sql = "SELECT * FROM %%PLANETS%% 
        WHERE id_owner = :userID AND id != :planetID AND destroyed = 0;";

        $planets = $db->select($sql, [
            ':userID'   => $USER['id'],
            ':planetID' => $PLANET['id'],
        ]);

        foreach ($planets as $c_planet)
        {
            list($USER, $c_planet) = $this->eco_obj->CalcResource($USER, $c_planet, true);

            if (!empty($c_planet['b_building'])
                || !empty($c_planet['b_shipyard']))
            {
                return false;
            }

            unset($c_planet);
        }

        return true;
    }

    /** saved from the page by fetch: answers as JSON instead of the message screen */
    private bool $ajax = false;

    protected function printMessage(string $msg, array $redirect_buttons = [], array $redirect = [], bool $full = true): void
    {
        if ($this->ajax)
        {
            global $LNG;
            $this->sendJSON(['ok' => $msg === $LNG['op_options_changed'], 'msg' => $msg]);
        }
        parent::printMessage($msg, $redirect_buttons, $redirect, $full);
    }

    public function send(): void
    {
        global $USER;
        $this->ajax = (int) HTTP::_GP('ajax', 0) === 1;
        Modules::fire('settings.save', $USER);
        if ($USER['vacation_mode'] == 1)
        {
            $this->sendVacation();
        }
        else
        {
            $this->sendDefault();
        }
    }

    private function sendVacation(): void
    {
        global $USER, $LNG, $PLANET;

        $delete = HTTP::_GP('delete', 0);
        $vacation = HTTP::_GP('vacation', 0);

        $db = Database::get();

        if ($vacation == 1
            && ($USER['vacation_until'] <= TIMESTAMP || $USER['authlevel'] > AUTH_USR))
        {
            $sql = "UPDATE %%USERS%% SET
						vacation_mode = '0',
						vacation_until = '0'
						WHERE id = :userID;";
            $db->update($sql, [
                ':userID' => $USER['id'],
            ]);

            $sql = "UPDATE %%PLANETS%% SET
						last_update = :timestamp,
						energy_used = '10',
						energy = '10',
						metal_mine_percent = '10',
						crystal_mine_percent = '10',
						deuterium_synthesizer_percent = '10',
						solar_plant_percent = '10',
						fusion_plant_percent = '10',
						solar_satellite_percent = '10'
						WHERE id_owner = :userID;";
            $db->update($sql, [
                ':userID'    => $USER['id'],
                ':timestamp' => TIMESTAMP,
            ]);

            $PLANET['last_update'] = TIMESTAMP;
        }

        if ($delete == 1)
        {
            $sql = "UPDATE %%USERS%% SET delete_mode = :timestamp WHERE id = :userID;";
            $db->update($sql, [
                ':userID'    => $USER['id'],
                ':timestamp' => TIMESTAMP,
            ]);
        }
        else
        {
            $sql = "UPDATE %%USERS%% SET delete_mode = 0 WHERE id = :userID;";
            $db->update($sql, [
                ':userID' => $USER['id'],
            ]);
        }

        $this->printMessage($LNG['op_options_changed'], [[
            'label' => $LNG['sys_forward'],
            'url'   => 'game.php?page=settings',
        ]]);
    }

    private function sendDefault(): void
    {
        global $USER, $LNG, $config;

        $adminprotection = HTTP::_GP('adminprotection', 0);

        $username = HTTP::_GP('username', $USER['username'], UTF8_SUPPORT);
        $password = HTTP::_GP('password', '');

        $newpassword = HTTP::_GP('newpassword', '');
        $newpassword2 = HTTP::_GP('newpassword2', '');

        $email = HTTP::_GP('email', $USER['email']);

        $timezone = HTTP::_GP('timezone', '');
        $language = HTTP::_GP('language', '');

        $planetSort = HTTP::_GP('planetSort', 0);
        $planetOrder = HTTP::_GP('planetOrder', 0);

        $queueMessages = HTTP::_GP('queueMessages', 0);

        // 3D views off: a setting of this device, kept in a cookie for ten years
        $no3d = HTTP::_GP('no3d', 0) == 1;
        setcookie('ng_no3d', $no3d ? '1' : '', ['expires' => $no3d ? TIMESTAMP + 315360000 : TIMESTAMP - 3600, 'path' => '/', 'secure' => HTTP::isHTTPS(), 'httponly' => false, 'samesite' => 'Lax']);
        $_COOKIE['ng_no3d'] = $no3d ? '1' : '';
        $spy_message_mode = HTTP::_GP('spy_message_mode', 0);

        $spycount = HTTP::_GP('spycount', 1.0);
        $fleetactions = HTTP::_GP('fleetactions', 5);

        $galaxySpy = HTTP::_GP('galaxySpy', 0);
        $galaxyMessage = HTTP::_GP('galaxyMessage', 0);
        $galaxyBuddyList = HTTP::_GP('galaxyBuddyList', 0);
        $galaxyMissle = HTTP::_GP('galaxyMissle', 0);
        $blockPM = HTTP::_GP('blockPM', 0);

        $vacation = HTTP::_GP('vacation', 0);
        $delete = HTTP::_GP('delete', 0);

        // ultimateXnova: background image of the nextgen design
        $bg_img = HTTP::_GP('user_background_image', '');

        // design of the statistics banner ('' = the default one)
        $banner_style = StatBanner::style(HTTP::_GP('banner_style', (string) ($USER['banner_style'] ?? '')));
        $banner_style = $banner_style === StatBanner::STYLES[0] ? '' : $banner_style;

        // Verify

        // '' = follow the universe (its upload or the image that suits the key colour)
        if ($bg_img === 'auto')
        {
            $bg_img = '';
        }
        elseif ($bg_img !== ThemeColor::SPACE3D && !in_array($bg_img, self::BACKGROUND_IMAGES, true))
        {
            $bg_img = (string) ($USER['bg_img'] ?? '');
        }

        $adminprotection = ($adminprotection == 1 && $USER['authlevel'] != AUTH_USR) ? $USER['authlevel'] : 0;

        $spycount = min(max(round($spycount), 1), 4294967295);
        $fleetactions = min(max($fleetactions, 1), 99);

        $language = array_key_exists($language, $LNG->getAllowedLangs(false)) ? $language : $LNG->getLanguage();

        $db = Database::get();

        if (!empty($username)
            && $USER['username'] != $username)
        {
            if (!PlayerUtil::isNameValid($username))
            {
                $this->printMessage($LNG['op_user_name_no_alphanumeric'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=settings',
                ]]);
            }
            elseif ($USER['uctime'] >= TIMESTAMP - USERNAME_CHANGETIME)
            {
                $this->printMessage($LNG['op_change_name_pro_week'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=settings',
                ]]);
            }
            else
            {
                $sql = "SELECT
					(SELECT COUNT(*) FROM %%USERS%% WHERE universe = :universe AND username = :username) +
					(SELECT COUNT(*) FROM %%USERS_VALID%% WHERE universe = :universe AND username = :username)
				AS count";
                $Count = $db->selectSingle($sql, [
                    ':universe' => Universe::current(),
                    ':username' => $username,
                ], 'count');

                if (!empty($Count))
                {
                    $this->printMessage(sprintf($LNG['op_change_name_exist'], $username), [[
                        'label' => $LNG['sys_back'],
                        'url'   => 'game.php?page=settings',
                    ]]);
                }
                else
                {
                    $sql = "UPDATE %%USERS%% SET username = :username, uctime = :timestamp WHERE id = :userID;";
                    $db->update($sql, [
                        ':username'  => $username,
                        ':userID'    => $USER['id'],
                        ':timestamp' => TIMESTAMP,
                    ]);

                    Session::load()->delete();
                }
            }
        }

        require_once 'includes/classes/SecureLogin.php';
        if (!empty($newpassword))
        {
            $problem = $newpassword !== $newpassword2 ? 'pw_rule_repeat'
                : SecureLogin::passwordProblem($newpassword, $USER['username'], $USER['email']);
            if ($problem === '' && !password_verify($password, $USER['password']))
            {
                $problem = 'pw_rule_current';
            }
            if ($problem !== '')
            {
                $this->printMessage($LNG[$problem], [['label' => $LNG['sys_back'], 'url' => 'game.php?page=settings']]);
            }
        }

        // own key colour, when the universe allows it ('' = colour of the universe)
        if ((int) Config::get()->theme_user_choice === 1 && isModuleAvailable(MODULE_THEME_CHOICE))
        {
            $theme = HTTP::_GP('theme_mode', 'uni') === 'own' ? ThemeColor::normalize(HTTP::_GP('theme_color', '')) : '';
            if ($theme !== ThemeColor::normalize((string) $USER['theme_color']))
            {
                $db->update('UPDATE %%USERS%% SET theme_color = :c WHERE id = :id;', [':c' => $theme, ':id' => $USER['id']]);
            }
        }

        // Two-factor sign-in with a code by e-mail
        $twofa = HTTP::_GP('twofa_mail', 0) === 1 ? 1 : 0;
        if ($twofa !== (int) $USER['twofa_mail'])
        {
            $db->update('UPDATE %%USERS%% SET twofa_mail = :t WHERE id = :id;', [':t' => $twofa, ':id' => $USER['id']]);
        }

        if (!empty($newpassword)
            && !empty($password)
            && password_verify($password, $USER['password'])
            && $newpassword == $newpassword2)
        {
            $newpass = PlayerUtil::cryptPassword($newpassword);
            Multiverse::setPassword((int) $USER['id'], $newpass);
            $sql = "UPDATE %%USERS%% SET password = :newpass WHERE id = :userID;";
            $db->update($sql, [
                ':newpass' => $newpass,
                ':userID'  => $USER['id'],
            ]);
            Session::load()->delete();
        }

        if (!empty($email)
            && $email != $USER['email'])
        {
            if (!password_verify($password, $USER['password']))
            {
                $this->printMessage($LNG['op_need_pass_mail'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=settings',
                ]]);
            }
            elseif (!ValidateAddress($email))
            {
                $this->printMessage($LNG['op_not_vaild_mail'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=settings',
                ]]);
            }
            else
            {
                $sql = "SELECT
							(SELECT COUNT(*) FROM %%USERS%% WHERE id != :userID AND universe = :universe AND (email = :email OR email_2 = :email)) +
							(SELECT COUNT(*) FROM %%USERS_VALID%% WHERE universe = :universe AND email = :email)
						as count";
                $Count = $db->selectSingle($sql, [
                    ':universe' => Universe::current(),
                    ':userID'   => $USER['id'],
                    ':email'    => $email,
                ], 'count');
                // the address must not belong to another account in any universe
                $Count += (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%ACCOUNTS%% WHERE email = :m AND id <> :a;', [
                    ':m' => mb_strtolower($email),
                    ':a' => Accounts::ofUser($USER),
                ], 'c');

                if (!empty($Count))
                {
                    $this->printMessage(sprintf($LNG['op_change_mail_exist'], $email), [[
                        'label' => $LNG['sys_back'],
                        'url'   => 'game.php?page=settings',
                    ]]);
                }
                else
                {
                    // a new address has to be confirmed again before chatting
                    $sql = "UPDATE %%USERS%% SET email = :email, setmail = :time, email_verified = 0 WHERE id = :userID;";
                    $db->update($sql, [
                        ':email'  => $email,
                        ':time'   => (TIMESTAMP + 604800),
                        ':userID' => $USER['id'],
                    ]);
                    // the account and its players in the other universes follow
                    Accounts::setEmail(Accounts::ofUser($USER), $email);
                }
            }
        }

        if ($vacation == 1)
        {
            if (!$this->CheckVMode())
            {
                $this->printMessage($LNG['op_cant_activate_vacation_mode'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'game.php?page=settings',
                ]]);
            }
            else
            {
                $sql = "UPDATE %%USERS%% SET vacation_mode = '1', vacation_until = :time WHERE id = :userID";
                $db->update($sql, [
                    ':userID' => $USER['id'],
                    ':time'   => (TIMESTAMP + Config::get()->vmode_min_time),
                ]);

                $sql = "UPDATE %%PLANETS%% SET energy_used = '0', energy = '0', metal_mine_percent = '0', crystal_mine_percent = '0', deuterium_synthesizer_percent = '0', solar_plant_percent = '0', fusion_plant_percent = '0', solar_satellite_percent = '0', metal_perhour = '0', crystal_perhour = '0', deuterium_perhour = '0' WHERE id_owner = :userID;";
                $db->update($sql, [
                    ':userID' => $USER['id'],
                ]);
            }
        }

        if ($delete == 1)
        {
            $sql = "UPDATE %%USERS%% SET delete_mode = :timestamp WHERE id = :userID;";
            $db->update($sql, [
                ':userID'    => $USER['id'],
                ':timestamp' => TIMESTAMP,
            ]);
        }
        else
        {
            $sql = "UPDATE %%USERS%% SET delete_mode = 0 WHERE id = :userID;";
            $db->update($sql, [
                ':userID' => $USER['id'],
            ]);
        }

        $sql = "UPDATE %%USERS%% SET
		timezone				= :timezone,
		planet_sort				= :planetSort,
		planet_sort_order		= :planetOrder,
		spio_anz				= :spyCount,
		settings_fleetactions	= :fleetActions,
		settings_esp			= :galaxySpy,
		settings_wri			= :galaxyMessage,
		settings_bud			= :galaxyBuddyList,
		settings_mis			= :galaxyMissle,
		settings_blockPM		= :blockPM,
		authattack				= :adminProtection,
		lang					= :language,
		hof						= :queueMessages,
		spy_message_mode		= :spy_message_mode,
		bg_img					= :bg_img,
		banner_style			= :banner_style
		WHERE id = :userID;";

        $db->update($sql, [
            ':timezone'         => $timezone,
            ':planetSort'       => $planetSort,
            ':planetOrder'      => $planetOrder,
            ':spyCount'         => $spycount,
            ':fleetActions'     => $fleetactions,
            ':galaxySpy'        => $galaxySpy,
            ':galaxyMessage'    => $galaxyMessage,
            ':galaxyBuddyList'  => $galaxyBuddyList,
            ':galaxyMissle'     => $galaxyMissle,
            ':blockPM'          => $blockPM,
            ':adminProtection'  => $adminprotection,
            ':language'         => $language,
            ':queueMessages'    => $queueMessages,
            ':spy_message_mode' => $spy_message_mode,
            ':bg_img'           => $bg_img,
            ':banner_style'     => $banner_style,
            ':userID'           => $USER['id'],
        ]);

        $this->printMessage($LNG['op_options_changed'], [[
            'label' => $LNG['sys_forward'],
            'url'   => 'game.php?page=settings',
        ]]);
    }

    private function twofaAvailable(): bool
    {
        require_once 'includes/classes/SecureLogin.php';
        return (int) Config::get()->mail_active === 1 && (int) SecureLogin::settings()['twofa_players'] === 1;
    }

    private function passwordHint(): string
    {
        require_once 'includes/classes/SecureLogin.php';
        return SecureLogin::passwordHint();
    }
}
