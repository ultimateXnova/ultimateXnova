<?php

/**
 *  ultimateXnova
 *
 * Second sign-in step: the six-digit code sent by e-mail.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/SecureLogin.php';

class ShowTwofaPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(string $error = ''): void
    {
        $pending = SecureLogin::pending();
        if ($pending === null)
        {
            HTTP::redirectTo('index.php');
        }
        // show the address only partly: m***@example.com
        [$local, $domain] = array_pad(explode('@', $pending['email'], 2), 2, '');
        $this->assign([
            'twofa_mail'  => mb_substr($local, 0, 1).str_repeat('*', max(2, mb_strlen($local) - 1)).'@'.$domain,
            'twofa_error' => $error,
            'twofa_sent'  => HTTP::_GP('sent', 0) === 1,
        ]);
        $this->display('page.twofa.default.tpl');
    }

    public function check(): void
    {
        global $LNG;
        $code = preg_replace('/\D/', '', HTTP::_GP('code', ''));
        $result = SecureLogin::checkCode($code);
        if ($result === 'ok')
        {
            HTTP::redirectTo('game.php');
        }
        if ($result === 'expired')
        {
            $this->printMessage($LNG['twofa_expired'], [['label' => $LNG['sys_back'], 'url' => 'index.php']]);
        }
        $this->show($LNG['twofa_wrong']);
    }

    public function resend(): void
    {
        $pending = SecureLogin::pending();
        if ($pending === null)
        {
            HTTP::redirectTo('index.php');
        }
        SecureLogin::sendCode((int) $pending['user_id'], true);
        HTTP::redirectTo('index.php?page=twofa&sent=1');
    }
}
