<?php

require_once('./includes/enums/Register.class.php');
require_once('./includes/enums/Login.class.php');

class LoginService
{
    private $referral_id = 0;
    public $validation_id = 0;
    private $validation_key = 0;
    public $verify_url = '';

    /** Set by OAuth logins (google, discord, github, ...) before register() */
    public ?string $external_method = null;

    /** Language key of the broken password rule, see SecureLogin::passwordProblem() */
    public string $password_problem = '';
    public $login_id = 0;

    private function isRegisterDisabled(): bool
    {
        return Config::get()->reg_closed === 1;
    }

    private function isGameDisabled(): bool
    {
        return Config::get()->game_disable === 1;
    }

    private function checkSecretQuestion($sec_quest_id, $sec_quest_ans): int
    {
        global $LNG;
        if (!array_key_exists($sec_quest_id, $LNG['registerSecretQuestionArray']))
        {
            return Register::wrong_secret_question;
        }

        if (empty($sec_quest_ans))
        {
            return Register::empty_secret_question_ans;
        }

        if (strlen($sec_quest_ans) > 64)
        {
            return Register::too_long_secret_quest_ans;
        }

        return Register::secret_question_success;
    }

    private function createSecretQuestionAndAnswer(&$id, &$answer): void
    {
        global $LNG;
        $id = mt_rand(0, count($LNG['registerSecretQuestionArray']) - 1);
        $numbers = '0123456789';
        $upper_case = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        $result = '';

        for ($i = 0; $i < 4; $i++)
        {
            $result .= $numbers[random_int(0, strlen($numbers) - 1)];
        }

        for ($i = 0; $i < 4; $i++)
        {
            $result .= $upper_case[random_int(0, strlen($upper_case) - 1)];
        }

        $answer = $result;
    }

    private function checkFormInput($user_name, $password, $email, $rules_checked, $universe)
    {
        if (empty($user_name))
        {
            return Register::user_name_empty;
        }

        // started through a service or as a guest: the address can follow in the game
        $no_mail = $this->external_method !== null && $email === '';
        if (empty($email) && !$no_mail)
        {
            return Register::mail_empty;
        }

        if (!PlayerUtil::isNameValid($user_name))
        {
            return Register::user_name_not_valid;
        }

        if (!NameGuard::allows((string) $user_name))
        {
            return Register::user_name_not_allowed;
        }

        if (!$no_mail && !PlayerUtil::isMailValid($email))
        {
            return Register::mail_not_valid;
        }

        if (strlen($email) > 64)
        {
            return Register::mail_too_long;
        }

        // Rules from the admin centre (Sicherheit): length, letters and digits, common passwords
        require_once 'includes/classes/SecureLogin.php';
        $this->password_problem = SecureLogin::passwordProblem((string) $password, (string) $user_name, (string) $email);
        if ($this->password_problem !== '')
        {
            return Register::pass_too_short;
        }

        if (strlen($password) > 128)
        {
            return Register::pass_too_long;
        }

        if ($rules_checked === 0)
        {
            return Register::rules_not_checked;
        }

        if (!in_array($universe, Universe::getAvailableUniverses()))
        {
            return Register::wrong_universe;
        }

        return Register::form_is_valid;
    }

    private function createUserName(&$user_name): void
    {
        // only until the player picks a name in the introduction
        do
        {
            $user_name = 'Pilot '.random_int(1000, 99999);
        }
        while ($this->existsUserNameInDB($user_name));
    }

    private function createPassword(&$password): void
    {
        $numbers = '0123456789';
        $upper_case = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower_case = 'abcdefghijklmnopqrstuvwxyz';
        $symbols = '!@#$%&*_+';

        $result = '';

        // 8 num
        for ($i = 0; $i < 8; $i++)
        {
            $result .= $numbers[random_int(0, strlen($numbers) - 1)];
        }

        // 1x upper
        $result .= $upper_case[random_int(0, strlen($upper_case) - 1)];

        // 1x lower
        $result .= $lower_case[random_int(0, strlen($lower_case) - 1)];

        // 1x special
        $result .= $symbols[random_int(0, strlen($symbols) - 1)];

        // plus 16 random hex characters, so it passes any length rule
        $password = bin2hex(random_bytes(8)).$result;
    }

    private function setRulesAsChecked(&$rules_checked): void
    {
        $rules_checked = 1;
    }

    private function existsUserNameInDB($user_name): bool
    {
        return Accounts::nameTaken((string) $user_name);
    }

    /**
     * Also counts players of other universes: accounts are shared by e-mail, so a second sign-up
     * with the same address would join that account without its password. Players of an account
     * join further universes in the game.
     */
    private function existsEmailInDB($email, $universe): bool
    {
        $sql = "SELECT COUNT(*) as count
        FROM %%USERS%%
		WHERE (universe = :universe OR account_id > 0)
		AND (email = :email OR email_2 = :email);";

        $count = Database::get()->selectSingle($sql, [
            ':universe' => $universe,
            ':email'    => $email,
        ]);

        if ($count === false)
        {
            // db error
            return true;
        }

        return (((int) $count['count']) ?? 0) > 0;
    }

    private function existsEmailInVerificationTable($email, $universe): bool
    {
        $sql = "SELECT COUNT(*) as count 
			FROM %%USERS_VALID%%
			WHERE universe = :universe
			AND email = :email";

        $count = Database::get()->selectSingle($sql, [
            ':universe' => $universe,
            ':email'    => $email,
        ]);

        if ($count === false)
        {
            throw new Exception('db error');
        }

        if (isset($count['count'])
            && $count['count'] > 0)
        {
            $this->refreshVerification($email);
            return true;
        }

        return false;
    }

    private function isCorrectCaptcha($external_auth): bool
    {
        $config = Config::get();

        if (($external_auth === true && $this->external_method !== 'guest')
            || BotShield::on()
            || (int) $config->google_recaptcha_active !== 1
            || !$config->use_recaptcha_on_register)
        {
            return true;
        }

        require_once('./includes/libs/reCAPTCHA/src/autoload.php');

        $recaptcha = new \ReCaptcha\ReCaptcha($config->google_recaptcha_private_key);
        $resp = $recaptcha->verify(HTTP::_GP('g-recaptcha-response', ''), Session::getClientIp());
        if (!$resp->isSuccess())
        {
            return false;
        }

        return true;
    }

    private function setReferralID($id): void
    {
        if (Config::get()->ref_active != 1
            || $id === 0)
        {
            $this->referral_id = 0;
            return;
        }

        $sql = "SELECT COUNT(*) as state FROM %%USERS%%
        WHERE id = :referral_id;";

        $count = Database::get()->selectSingle($sql, [
            ':referral_id' => $id,
        ]);

        if ($count === false)
        {
            $this->referral_id = 0;
            return;
        }

        if ((((int) $count['state']) ?? 0) > 0)
        {
            $this->referral_id = $id;
        }
    }

    /** the real address of the registration (also for the recruiting check) */
    private static function regIp(): string
    {
        require_once 'includes/classes/SecureLogin.php';
        return SecureLogin::clientIp();
    }

    private function saveToValidationTable(
        $user_name,
        $password,
        $email,
        $language,
        $user_secret_question_id,
        $user_secret_question_answer,
        $universe
    ): void {
        $this->validation_key = md5(uniqid('2m'));

        $sql = "INSERT INTO %%USERS_VALID%% SET
				`username` = :user_name,
				`validation_key` = :validation_key,
				`password` = :password,
				`email` = :email,
				`date` = :timestamp,
				`ip` = :ip,
				`language` = :language,
				`universe` = :universe,
				`referral_id` = :referral_id,
				`external_auth_uid` = :external_auth_uid,
				`external_auth_method` = :external_auth_method,
				`user_secret_question_id` = :user_secret_question_id,
				`user_secret_question_answer` = :user_secret_question_answer;";

        Database::get()->insert($sql, [
            ':user_name'                   => $user_name,
            ':validation_key'              => $this->validation_key,
            ':password'                    => PlayerUtil::cryptPassword($password),
            ':email'                       => $email,
            ':timestamp'                   => TIMESTAMP,
            ':ip'                          => self::regIp(),
            ':language'                    => $language,
            ':universe'                    => $universe,
            ':referral_id'                 => $this->referral_id,
            ':external_auth_uid'           => null,
            ':external_auth_method'        => $this->external_method,
            ':user_secret_question_id'     => $user_secret_question_id,
            ':user_secret_question_answer' => $user_secret_question_answer,
        ]);

        $id = Database::get()->lastInsertId();

        if ($id !== false)
        {
            $this->validation_id = $id;
        }

    }

    private function refreshVerification($email): void
    {
        $this->validation_key = md5(uniqid('2m'));

        $sql = "SELECT validation_id, username FROM %%USERS_VALID%% WHERE email = :email;";
        $data = Database::get()->selectSingle($sql, [
            ':email' => $email,
        ]);

        if (!empty($data)
            && isset($data['validationID'])
            && $data['userName'])
        {
            $this->validation_key = md5(uniqid('2m'));
            $this->validation_id = $data['validation_id'];

            $sql = "UPDATE %%USERS_VALID%%
               SET validation_key = :validation_key,
               date = :date_now
               WHERE validation_id = :validation_id";

            Database::get()->update($sql, [
                ':validation_key' => $this->validation_key,
                ':validation_id'  => $data['validation_id'],
                ':date_now'       => TIMESTAMP,
            ]);

            if ($this->shouldVerifyWithMail())
            {
                $this->sendVerificationMail($email, $data['username']);
            }
        }
    }

    private function shouldVerifyWithMail(): bool
    {
        $config = Config::get();
        return (int) $config->user_valid === 1
                && (int) $config->mail_active === 1
                && (int) $config->mail_use !== 1; // 1 was sendmail, which is gone
    }

    private function sendVerificationMail($email, $user_name): void
    {
        global $LNG;
        $config = Config::get();
        require_once 'includes/classes/Mail.php';
        $MailRAW = $LNG->getTemplate('email_vaild_reg');
        $MailContent = str_replace([
            '{USERNAME}',
            '{GAMENAME}',
            '{VERIFYURL}',
            '{GAMEMAIL}',
        ], [
            $user_name,
            $config->game_name.' - '.$config->uni_name,
            HTTP_PATH.$this->verify_url,
            $config->smtp_sendmail,
        ], $MailRAW);

        $subject = sprintf($LNG['registerMailVerifyTitle'], $config->game_name);
        Mail::send($email, $user_name, $subject, $MailContent);
    }

    public function register(
        $user_name = '',
        $password = '',
        $email = '',
        $language = 'en',
        $rules_checked = 0,
        $user_secret_question_id = 0,
        $user_secret_question_answer = '',
        $referral_id = 0,
        $universe = ROOT_UNI,
        $external_auth = false
    ): int {

        if ($this->isGameDisabled())
        {
            return Register::game_disabled;
        }

        if ($this->isRegisterDisabled())
        {
            return Register::register_disabled;
        }

        if (IpBan::current() !== null)
        {
            return Register::address_blocked;
        }

        // nobody is asked for a secret question any more, and the name can follow in the introduction
        if ((string) $user_secret_question_answer === '')
        {
            $this->createSecretQuestionAndAnswer(
                $user_secret_question_id,
                $user_secret_question_answer
            );
        }

        if ((string) $user_name === '')
        {
            $this->createUserName($user_name);
        }

        if ($external_auth === true)
        {
            $this->createPassword($password);
            $this->setRulesAsChecked($rules_checked);
        }

        $result = $this->checkSecretQuestion(
            $user_secret_question_id,
            $user_secret_question_answer
        );

        if ($result != Register::secret_question_success)
        {
            return $result;
        }

        $result = $this->checkFormInput($user_name, $password, $email, $rules_checked, $universe);

        if ($result != Register::form_is_valid)
        {
            return $result;
        }

        if ($this->existsUserNameInDB($user_name))
        {
            return Register::username_exists_in_db;
        }

        // TODO: inform, someone tried to register with your mail..
        if ($email !== '' && $this->existsEmailInDB($email, $universe))
        {
            return Register::email_exists_in_db;
        }

        if ($email !== '' && $this->existsEmailInVerificationTable($email, $universe))
        {
            return Register::register_success_verify_with_mail_existing;
        }

        if (!$this->isCorrectCaptcha($external_auth))
        {
            return Register::recaptcha_error;
        }

        $this->setReferralID($referral_id);

        $this->saveToValidationTable(
            $user_name,
            $password,
            $email,
            $language,
            $user_secret_question_id,
            $user_secret_question_answer,
            $universe
        );

        $this->verify_url = 'index.php?page=verify&i=' .
        $this->validation_id .
        '&k=' .
        $this->validation_key;

        // a service has confirmed its address itself
        if ($this->external_method === null && $this->shouldVerifyWithMail())
        {
            $this->sendVerificationMail($email, $user_name);
            return Register::register_success_verify_with_mail;
        }

        return Register::register_success_no_verify;
    }

    /** Services a player can sign in with: [key, name, icon, url]; $new = from the page for new players, starts right away */
    public static function services(bool $new = false): array
    {
        $out = [];
        if (class_exists('OAuthLogin', false))
        {
            // the account that is on the device anyway comes first
            $agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
            $own = str_contains($agent, 'Android') ? 'google' : (preg_match('/iPhone|iPad|Macintosh/', $agent) ? 'apple' : '');
            $all = method_exists('OAuthLogin', 'offered') ? OAuthLogin::offered() : OAuthLogin::enabled();
            foreach ((isset($all[$own]) ? [$own => $all[$own]] : []) + $all as $key => $p)
            {
                $out[] = ['own' => $key === $own, 'key' => $key, 'name' => $p['name'], 'icon' => $p['icon'], 'url' => 'index.php?page=oauth&mode=show&p='.$key.($new ? '&new=1' : '')];
            }

            return $out;
        }
        foreach (['google' => [MODULE_AUTH_GOOGLE, 'GOOGLE_AUTH', 'Google'], 'discord' => [MODULE_AUTH_DISCORD, 'DISCORD_AUTH', 'Discord']] as $key => [$module, $table, $name])
        {
            if (!isModuleAvailable($module) || ($key === 'google' && !class_exists('Google_Client')))
            {
                continue;
            }
            $row = Database::get()->selectSingle('SELECT * FROM %%'.$table.'%% LIMIT 1;') ?: [];
            if (!empty($row['client_id']) && !empty($row['client_secret']) && !empty($row['callback_url']))
            {
                $out[] = ['own' => false, 'key' => $key, 'name' => $name, 'icon' => 'bi-'.$key, 'url' => 'index.php?page='.$key.'Auth&mode=show'];
            }
        }

        return $out;
    }

    public function getJsonDataByResult($result): array
    {
        global $LNG;
        $data = [];
        $data['status'] = "fail";
        $data['msg'] = '';
        switch ($result)
        {
            case Register::game_disabled:
                $data['msg'] = $LNG['reg_err_1'];
                break;
            case Register::register_disabled:
                $data['msg'] = $LNG['reg_err_2'];
                break;
            case Register::wrong_secret_question:
                $data['msg'] = $LNG['reg_err_3'];
                break;
            case Register::empty_secret_question_ans:
                $data['msg'] = $LNG['reg_err_4'];
                break;
            case Register::too_long_secret_quest_ans:
                $data['msg'] = $LNG['reg_err_5'];
                break;
            case Register::user_name_empty:
                $data['msg'] = $LNG['reg_err_6'];
                break;
            case Register::user_name_not_valid:
                $data['msg'] = $LNG['reg_err_7'];
                break;
            case Register::address_blocked:
                $data['msg'] = $LNG['ipb_blocked'];
                break;
            case Register::user_name_not_allowed:
                $data['msg'] = $LNG['name_not_allowed'];
                break;
            case Register::pass_too_short:
                $data['msg'] = $this->password_problem === 'pw_rule_length' || $this->password_problem === ''
                    ? sprintf($LNG['reg_err_8'], (int) SecureLogin::settings()['pw_min_len'])
                    : $LNG[$this->password_problem];
                break;
            case Register::pass_too_long:
                $data['msg'] = $LNG['reg_err_9'];
                break;
            case Register::mail_not_valid:
                $data['msg'] = $LNG['reg_err_10'];
                break;
            case Register::mail_empty:
                $data['msg'] = $LNG['reg_err_11'];
                break;
            case Register::mail_too_long:
                $data['msg'] = $LNG['reg_err_12'];
                break;
            case Register::rules_not_checked:
                $data['msg'] = $LNG['reg_err_13'];
                break;
            case Register::wrong_universe:
                $data['msg'] = $LNG['reg_err_18'];
                break;
            case Register::username_exists_in_db:
                $data['msg'] = $LNG['reg_err_15'];
                break;
            case Register::email_exists_in_db:
                $data['msg'] = $LNG['reg_err_16'];
                break;
            case Register::recaptcha_error:
                $data['msg'] = $LNG['reg_err_17'];
                break;
            case Register::register_success_verify_with_mail:
                $data['status'] = "success";
                $data['msg'] = $LNG['reg_suc_1'];
                break;
            case Register::register_success_no_verify:
                $data['status'] = "redirect";
                $data['url'] = $this->verify_url;
                break;
            case Register::register_success_verify_with_mail_existing:
                $data['status'] = "success";
                $data['msg'] = $LNG['reg_err_18'];
                break;
            default:
                $data['status'] = "fail";
                break;
        }
        return $data;
    }

    // LOGIN
    private function checkLoginInput($email, $password, $universe)
    {
        if (empty($email))
        {
            return Login::mail_empty;
        }

        if (empty($password))
        {
            return Login::password_empty;
        }

        // 0 = no universe chosen: the player is sent to the universe played last
        if ((int) $universe !== 0 && !in_array($universe, Universe::getAvailableUniverses()))
        {
            return Login::wrong_universe;
        }

        return Login::form_is_valid;
    }

    private function verifyLogin(
        $email,
        $universe,
        $password,
        $token_val,
        $token_sel,
        $mem_email,
        $external_auth
    ) {
        // universe 0: no choice on the login form, take the player that was online last
        // (only universes that are open, so a closed one never wins)
        $auto = (int) $universe === 0;
        $unis = implode(',', array_map('intval', Universe::getAvailableUniverses())) ?: '0';
        $where_uni = $auto ? 'universe IN ('.$unis.') ORDER BY onlinetime DESC LIMIT 1' : 'universe = :universe';
        $params = $auto ? [] : [':universe' => $universe];

        $login_data = Database::get()->selectSingle("SELECT id, email, password FROM %%USERS%% WHERE email = :email AND ".$where_uni.";",
            $params + [':email' => $email]);

        // ultimateXnova: allow login with the username as well
        if (empty($login_data) && $external_auth !== true)
        {
            $login_data = Database::get()->selectSingle("SELECT id, email, password FROM %%USERS%% WHERE username = :user_name AND ".$where_uni.";",
                $params + [':user_name' => $email]);
        }

        // ultimateXnova: central account; no player in this universe -> the one played last
        if (empty($login_data))
        {
            $account = Accounts::byLogin((string) $email);
            if (!empty($account))
            {
                $login_data = Database::get()->selectSingle('SELECT id, email, password FROM %%USERS%%
                    WHERE account_id = :a AND universe IN ('.$unis.') ORDER BY universe = :u DESC, onlinetime DESC LIMIT 1;', [
                    ':a' => (int) $account['id'],
                    ':u' => (int) $universe,
                ]);
            }
        }

        if (empty($login_data))
        {
            return Login::login_data_not_found;
        }

        $result = Login::unset_id;
        if ($external_auth === true)
        {
            $result = $this->verifyLoginExternal($login_data);
        }
        else
        {
            if (!empty($token_val)
                && !empty($token_sel)
                && $mem_email == $email)
            {
                // compare against the account's real e-mail (login may have used the username)
                $result = $this->verifyLoginWithToken($token_sel, $token_val, $login_data['email']);
            }
            else
            {
                $result = $this->verifyLoginStandart($login_data, $password);
            }
        }

        if ($result == Login::verify_success_token
            || $result == Login::verify_success_st
            || $result == Login::verify_success_external)
        {
            $this->login_id = $login_data['id'];
        }

        return $result;

    }

    private function verifyLoginStandart($login_data, $password)
    {
        if (!isset($login_data['password']))
        {
            return Login::verify_st_wrong_data;
        }

        // send same msg.
        if (!password_verify($password, $login_data['password']))
        {
            return Login::verify_st_wrong_data;
        }

        return Login::verify_success_st;
    }

    private function verifyLoginExternal()
    {
        return Login::verify_success_external;
    }

    private function verifyLoginWithToken($token_sel, $token_val, $email)
    {
        $sql = "SELECT * FROM %%REMEMBER_ME%% 
        WHERE selector = :selector AND expiration_date > :time_now;";

        $token_full = Database::get()->selectSingle($sql, [
            ':selector' => $token_sel,
            ':time_now' => TIMESTAMP,
        ]);

        if (!$token_full)
        {
            return Login::verify_token_wrong_data;
        }

        if (!isset($token_full['hashed_validator']))
        {
            return Login::verify_token_wrong_data;
        }

        if (!password_verify($token_val, $token_full['hashed_validator']))
        {
            return Login::verify_token_not_match;
        }

        $sql = "SELECT email FROM %%USERS%% WHERE id = :user_id;";

        $email_check = Database::get()->selectSingle($sql, [
            ':user_id' => $token_full['user_id'],
        ], 'email');

        if (empty($email_check))
        {
            return Login::verify_token_no_email;
        }

        if ($email_check != $email)
        {
            return Login::verify_token_email_not_match;
        }

        return Login::verify_success_token;
    }

    public function verifyLoginCaptcha(): bool
    {
        if (BotShield::on())
        {
            return BotShield::passed('login');
        }
        $config = Config::get();
        if ($config->google_recaptcha_active === '1'
            && $config->use_recaptcha_on_login)
        {
            require_once('./includes/libs/reCAPTCHA/src/autoload.php');

            $recaptcha = new \ReCaptcha\ReCaptcha($config->google_recaptcha_private_key);
            $resp = $recaptcha->verify(HTTP::_GP('g_recaptcha_response', ''), Session::getClientIp());
            if (!$resp->isSuccess())
            {
                return false;
            }
        }
        return true;
    }

    public function Login(
        $email = null,
        $password = null,
        $token_val = null,
        $token_sel = null,
        $mem_email = null,
        $universe = null,
        $external_auth = false,
    ) {

        $result = $this->checkLoginInput($email, $password, $universe);

        if ($result != Login::form_is_valid)
        {
            return $result;
        }

        if (!$this->verifyLoginCaptcha())
        {
            return Login::login_captcha_wrong;
        }

        $result = $this->verifyLogin(
            $email,
            $universe,
            $password,
            $token_val,
            $token_sel,
            $mem_email,
            $external_auth
        );

        if (!in_array($result, [Login::verify_success_st, Login::verify_success_token, Login::verify_success_external]))
        {
            return $result;
        }

        return Login::success;
    }

    public function getJsonDataByResultLogin($result): array
    {
        global $LNG;

        $data = [];
        $data['status'] = "fail";
        $data['msg'] = '';

        switch ($result)
        {
            case Login::mail_empty:
                $data['msg'] = $LNG['log_err_3'];
                break;
            case Login::password_empty:
                $data['msg'] = $LNG['log_err_2'];
                break;
            case Login::login_captcha_wrong:
                $data['msg'] = $LNG['log_err_6'];
                break;
            case Login::login_data_not_found:
                $data['msg'] = $LNG['log_err_4'];
                break;
            case Login::unset_id:
                $data['msg'] = $LNG['log_err_0'];
                break;
            case Login::verify_token_wrong_data:
                $data['msg'] = $LNG['log_err_5'];
                break;
            case Login::verify_token_not_match:
                $data['msg'] = $LNG['log_err_5'];
                break;
            case Login::verify_token_no_email:
                $data['msg'] = $LNG['log_err_5'];
                break;
            case Login::verify_token_email_not_match:
                $data['msg'] = $LNG['log_err_5'];
                break;
            case Login::verify_st_wrong_data:
                $data['msg'] = $LNG['log_err_5'];
                break;
            case Login::wrong_universe:
                // same text as registration: universe input modified or wrong
                $data['msg'] = $LNG['reg_err_18'];
                break;
            case Login::success:
                $data['status'] = "redirect";
                $data['msg'] = $LNG['log_suc_1'];
                break;
            default:
                $data['status'] = "fail";
                break;
        }

        return $data;
    }

}
