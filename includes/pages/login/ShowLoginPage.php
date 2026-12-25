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

require_once('./includes/enums/Login.class.php');

class ShowLoginPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {
        // ultimateXnova: the "email" field accepts the e-mail address or the username
        // (username fallback is handled in LoginService::verifyLogin()).
        $email = HTTP::_GP('email', '', true);
        $password = HTTP::_GP('password', '', true);
        $remember_me = HTTP::_GP('remember_me', 'false');
        $universe = HTTP::_GP('universe', 0);
        $external_auth = false;

        require_once 'includes/classes/SecureLogin.php';
        $wait = SecureLogin::lockedFor($email);
        if ($wait > 0)
        {
            global $LNG;
            $this->sendJSON(['status' => 'fail', 'msg' => sprintf($LNG['login_locked'], (int) ceil($wait / 60))]);
        }

        $login_service = new LoginService();

        $result = $login_service->Login(
            $email,
            $password,
            '',
            '',
            '',
            $universe,
            $external_auth
        );

        $target = 'game.php?page=overview';
        if ($result == Login::success)
        {
            SecureLogin::clearFailures($email);
            RememberMe::want($remember_me === 'true');
            // Asks for the e-mailed code when two-factor sign-in is on
            $finish = SecureLogin::finish((int) $login_service->login_id);
            $target = $finish === 'game.php' ? $target : $finish;
        }

        // every wrong name/password counts, not empty fields or a missed captcha
        elseif (!in_array($result, [Login::mail_empty, Login::password_empty, Login::login_captcha_wrong, Login::wrong_universe]))
        {
            SecureLogin::recordFailure($email);
        }

        $data = $login_service->getJsonDataByResultLogin($result);
        // the attempt that reached the limit already says how long the lock lasts
        if ($result != Login::success && ($wait = SecureLogin::lockedFor($email)) > 0)
        {
            global $LNG;
            $data = ['status' => 'fail', 'msg' => sprintf($LNG['login_locked'], (int) ceil($wait / 60))];
        }
        if ($result == Login::success)
        {
            $data['url'] = $target;
            // background picture of the game, so the login animation can end on it
            $row = Database::get()->selectSingle('SELECT universe, bg_img FROM %%USERS%% WHERE id = :id;', [':id' => (int) $login_service->login_id]);
            $data['bg'] = ThemeColor::uses3d((int) $row['universe'], $row) ? '' : ThemeColor::gameBackground((int) $row['universe'], $row);
            // the main planet the fly-out heads for
            $data['home'] = PlanetLook::home((int) $login_service->login_id);
        }
        $this->sendJSON($data);
    }
}
