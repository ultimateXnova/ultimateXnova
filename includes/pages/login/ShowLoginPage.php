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

    public function generateRememberMeToken(int $universe): array
    {
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));

        return [
            'selector'  => $selector,
            'validator' => $validator,
            'full'      => $universe . ':' . $selector . ':' . $validator,
        ];
    }

    public function validate(): void
    {
        // ultimateXnova: the "email" field accepts the e-mail address or the username
        // (username fallback is handled in LoginService::verifyLogin()).
        $email = HTTP::_GP('email', '', true);
        $password = HTTP::_GP('password', '', true);
        $remember_me = HTTP::_GP('remember_me', 'false');
        $token_val = HTTP::_GP('remembered_token_validator', '');
        $token_sel = HTTP::_GP('remembered_token_selector', '');
        $mem_email = HTTP::_GP('remembered_email', '');
        $universe = HTTP::_GP('universe', 0);
        $external_auth = false;
        $with_password = $token_val === '';

        require_once 'includes/classes/SecureLogin.php';
        $wait = $with_password ? SecureLogin::lockedFor($email) : 0;
        if ($wait > 0)
        {
            global $LNG;
            $this->sendJSON(['status' => 'fail', 'msg' => sprintf($LNG['login_locked'], (int) ceil($wait / 60))]);
        }

        $login_service = new LoginService();

        $result = $login_service->Login(
            $email,
            $password,
            $token_val,
            $token_sel,
            $mem_email,
            $universe,
            $external_auth
        );

        $target = 'game.php?page=overview';
        if ($result == Login::success)
        {
            if ($with_password)
            {
                SecureLogin::clearFailures($email);
                // Asks for the e-mailed code when two-factor sign-in is on
                $finish = SecureLogin::finish((int) $login_service->login_id);
                $target = $finish === 'game.php' ? $target : $finish;
            }
            else
            {
                // remembered device: no second factor
                SecureLogin::createSession((int) $login_service->login_id);
            }

            $db = Database::get();
            // the universe the player was sent to (the form no longer picks one)
            $universe = (int) $db->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => (int) $login_service->login_id], 'universe');
            if ($remember_me == 'true')
            {
                $token = $this->generateRememberMeToken($universe);

                //set a cookie
                HTTP::sendCookie('remember_me', $token['full'], TIMESTAMP + 60 * 60 * 24 * 30);

                //delete old remember me data

                $sql = "DELETE FROM %%REMEMBER_ME%% WHERE `user_id` = :user_id;";

                $db->delete($sql, [
                    ':user_id' => (int) $login_service->login_id,
                ]);

                //insert new remember data,

                $sql = "INSERT INTO %%REMEMBER_ME%% (`selector`,`hashed_validator`, `expiration_date`, `user_id`,`universe`)
				VALUES (:selector,:hashed_validator,:expiration_date,:user_id,:universe);";

                $db->insert($sql, [
                    ':selector'         => $token['selector'],
                    ':hashed_validator' => password_hash($token['validator'], PASSWORD_DEFAULT),
                    ':expiration_date'  => TIMESTAMP + 60 * 60 * 24 * 30, //30 days
                    ':user_id'          => (int) $login_service->login_id,
                    ':universe'         => $universe,
                ]);

            }

            if ($remember_me == "false")
            {
                $sql = "DELETE FROM %%REMEMBER_ME%% WHERE user_id = :user_id;";
                $db->delete($sql, [
                    ':user_id' => (int) $login_service->login_id,
                ]);
            }
        }

        // every wrong name/password counts, not empty fields or a missed captcha
        elseif ($with_password && !in_array($result, [Login::mail_empty, Login::password_empty, Login::login_captcha_wrong, Login::wrong_universe]))
        {
            SecureLogin::recordFailure($email);
        }

        $data = $login_service->getJsonDataByResultLogin($result);
        // the attempt that reached the limit already says how long the lock lasts
        if ($result != Login::success && $with_password && ($wait = SecureLogin::lockedFor($email)) > 0)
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
