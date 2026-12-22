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

class ShowRegisterPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('light');
    }

    public function show(): void
    {
        global $LNG, $config;
        $referral_data = ['id' => 0, 'name' => ''];
        $account_name = "";
        $referral_id = HTTP::_GP('referralID', 0);

        if ($config->ref_active == 1
            && !empty($referral_id))
        {
            $db = Database::get();

            $sql = "SELECT username FROM %%USERS%% WHERE id = :referralID AND universe = :universe;";
            $referral_account_name = $db->selectSingle($sql, [
                ':referralID' => $referral_id,
                ':universe'   => Universe::current(),
            ], 'username');

            if (!empty($referral_account_name))
            {
                $referral_data = ['id' => $referral_id, 'name' => $referral_account_name];
            }
        }

        // with the multiverse the universe is picked on the first visit; sign up in the current or the first open one
        $open = array_values(array_filter(Universe::getAvailableUniverses(), static fn ($uni) => (int) Config::get($uni)->reg_closed === 0));
        $this->assign([
            'uni_later'                 => Multiverse::enabled(),
            'register_uni'              => in_array(Universe::current(), $open) || $open === [] ? Universe::current() : $open[0],
            'use_recaptcha_on_register' => $config->use_recaptcha_on_register,
            'referral_data'             => $referral_data,
            'account_name'              => $account_name,
            'register_password_desc'    => sprintf($LNG['registerPasswordDesc'], 6),
            'register_extra'            => Modules::html('register.fields'),
            'register_rules_desc'       => sprintf($LNG['registerRulesDesc'], '<a href="index.php?page=rules">'.$LNG['menu_rules'].'</a>'),
            'register_privacy_desc'     => sprintf($LNG['registerPrivacyDesc'], '<a href="index.php?page=privacy" target="_blank" rel="noopener">'.$LNG['privacyTitle'].'</a>'),
        ]);

        $this->display('page.register.default.tpl');
    }

    public function send(): void
    {
        $user_name = HTTP::_GP('userName', '', UTF8_SUPPORT);
        $password = HTTP::_GP('password', '', true);
        $email = HTTP::_GP('email', '', true);
        $language = HTTP::_GP('language', '');
        $rules_checked = HTTP::_GP('rules', 0);
        $user_secret_question_id = HTTP::_GP('secretQuestion', 0);
        $user_secret_question_answer = HTTP::_GP('secretQuestionAnswer', '', true);
        $referral_id = HTTP::_GP('referralID', 0);
        $universe = HTTP::_GP('universe', ROOT_UNI);
        $external_auth = false;

        // the privacy policy must be acknowledged before an account is created
        if ((int) HTTP::_GP('privacy', 0) !== 1)
        {
            global $LNG;
            $this->sendJSON(['status' => 'fail', 'msg' => $LNG['registerErrorPrivacy']]);
        }

        $service_obj = new LoginService();

        $result = $service_obj->register(
            $user_name,
            $password,
            $email,
            $language,
            $rules_checked,
            $user_secret_question_id,
            $user_secret_question_answer,
            $referral_id,
            $universe,
            $external_auth
        );

        $data = $service_obj->getJsonDataByResult($result);
        // extra fields of premium packages (sent as one query string)
        parse_str((string) HTTP::_GP('extra', '', true), $extra);
        Modules::fire('register.sent', mb_strtolower(trim($email)), in_array($result, [
            Register::register_success_no_verify, Register::register_success_verify_with_mail, Register::register_success_verify_with_mail_existing,
        ], true), $extra);

        $this->sendJSON($data);
    }
}
