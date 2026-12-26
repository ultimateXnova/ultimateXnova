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

class ShowVerifyPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    private function _activeUser(): array
    {
        global $LNG;

        $validation_id = HTTP::_GP('i', 0);
        $validation_key = HTTP::_GP('k', '');

        $db = Database::get();

        $sql = "SELECT * FROM %%USERS_VALID%%
		WHERE validation_id	= :validation_id
		AND validation_key	= :validation_key;";

        $user_data = $db->selectSingle($sql, [
            ':validation_id'  => $validation_id,
            ':validation_key' => $validation_key,
        ]);

        if (empty($user_data))
        {
            $this->printMessage($LNG['verify_no_user_found']);
        }

        $config = Config::get();

        $sql = "DELETE FROM %%USERS_VALID%% WHERE validation_id = :validation_id;";
        $db->delete($sql, [
            ':validation_id' => $validation_id,
        ]);

        list($user_id, $planet_id) = PlayerUtil::createPlayer(
            $user_data['universe'],
            $user_data['username'],
            $user_data['password'],
            $user_data['email'],
            $user_data['language'],
            0,
            0,
            0,
            null,
            0,
            null,
            $user_data['user_secret_question_id'],
            $user_data['user_secret_question_answer']
        );

        // Confirmed: through a mailed link, or the player came from another service; a guest is nobody yet
        $method = (string) ($user_data['external_auth_method'] ?? '');
        $has_mail = (string) $user_data['email'] !== '';
        if ($method !== '')
        {
            Accounts::markAuto(Accounts::ofUser(['id' => $user_id]), $method === 'guest');
        }
        $mail_confirmed = $method === 'guest' ? false : ((int) $config->user_valid === 1 && (int) $config->mail_active === 1 && (int) $config->mail_use !== 1)
            || $method !== '';
        $db->update('UPDATE %%USERS%% SET email_verified = :v WHERE id = :id;', [
            ':v' => $mail_confirmed ? 1 : 0, ':id' => $user_id,
        ]);
        Modules::fire('register.verified', (int) $user_id, $user_data);
        Onboarding::begin((int) $user_id);

        if ($config->mail_active == 1 && $has_mail)
        {
            require_once 'includes/classes/Mail.php';
            $mail_subject = sprintf(
                $LNG['reg_complete_mail_title'],
                $config->game_name,
                Universe::current()
            );
            $mail_raw = $LNG->getTemplate('email_reg_done');
            $mail_content = str_replace([
                '{USERNAME}',
                '{GAMENAME}',
                '{GAMEMAIL}',
                '{HTTPPATH}',
            ], [
                $user_data['username'],
                $config->game_name.' - '.$config->uni_name,
                $config->smtp_sendmail,
                HTTP_PATH,
            ], $mail_raw);

            try
            {
                Mail::send(
                    $user_data['email'],
                    $user_data['username'],
                    $mail_subject,
                    $mail_content
                );
            }
            catch (Exception $e)
            {
                // This mail is wayne.
            }
        }

        // recruited through a player's link: bonus for the new player, the recruiter is paid at level 2
        Referral::onRegister((int) $user_id, (int) ($user_data['referral_id'] ?? 0), (int) $user_data['universe'], (string) ($user_data['ip'] ?? ''));

        $sender_name = $LNG['reg_welcome_msg_sender'];
        $subject = $LNG['reg_welcome_msg_subject'];
        $message = sprintf($LNG['reg_welcome_msg_text'], $config->game_name, $user_data['universe']);

        PlayerUtil::sendMessage($user_id, 1, $sender_name, 1, $subject, $message, TIMESTAMP);

        return [
            'user_id'   => $user_id,
            'userName'  => $user_data['username'],
            'planet_id' => $planet_id,
        ];
    }

    public function show(): void
    {
        $user_data = $this->_activeUser();

        require_once 'includes/classes/SecureLogin.php';
        SecureLogin::createSession((int) $user_data['user_id']);

        HTTP::redirectTo('game.php');
    }

    public function json(): void
    {
        global $LNG;
        $user_data = $this->_activeUser();
        $this->sendJSON(sprintf($LNG['verify_success'], $user_data['username']));
    }
}
