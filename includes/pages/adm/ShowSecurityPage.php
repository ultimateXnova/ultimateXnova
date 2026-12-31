<?php

/**
 *  ultimateXnova
 *
 * Admin centre: sign-in security and the mailbox the game sends from.
 * Password rules, lockout after failed sign-ins, two-factor codes by
 * e-mail, and the SMTP account (with a test mail).
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/SecureLogin.php';

class ShowSecurityPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        $config = Config::get();
        $db = Database::get();
        $this->assign([
            'sec'          => SecureLogin::settings(true),
            'smtp'         => [
                'fixed'         => Config::fixedMail() !== [],
                'mail_active'   => (int) $config->mail_active,
                'mail_use'      => (int) $config->mail_use,
                'smtp_host'     => $config->smtp_host,
                'smtp_port'     => $config->smtp_port,
                'smtp_user'     => $config->smtp_user,
                'smtp_pass_set' => $config->smtp_pass !== '',
                'smtp_ssl'      => $config->smtp_ssl,
                'smtp_sendmail' => $config->smtp_sendmail,
            ],
            'twofa_users'  => (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE twofa_mail = 1;', [], 'c'),
            'locked_now'   => (int) $db->selectSingle('SELECT COUNT(DISTINCT data) AS c FROM %%LOGIN_TOKENS%% WHERE purpose = \'fail\' AND expires > :now;', [':now' => TIMESTAMP], 'c'),
            'sec_msg'      => HTTP::_GP('msg', ''),
        ]);
        $this->display('page.security.default.tpl');
    }

    public function saveRules(): void
    {
        Database::get()->update('UPDATE %%SECURITY_SETTINGS%% SET pw_min_len = :len, pw_mixed = :mixed, pw_common = :common,
            max_failures = :fail, lock_minutes = :lock, twofa_players = :tp, twofa_staff = :ts WHERE id = 1;', [
            ':len'    => max(6, min(64, HTTP::_GP('pw_min_len', 8))),
            ':mixed'  => HTTP::_GP('pw_mixed', 'off') === 'on' ? 1 : 0,
            ':common' => HTTP::_GP('pw_common', 'off') === 'on' ? 1 : 0,
            ':fail'   => max(0, min(50, HTTP::_GP('max_failures', 3))),
            ':lock'   => max(1, min(1440, HTTP::_GP('lock_minutes', 5))),
            ':tp'     => HTTP::_GP('twofa_players', 'off') === 'on' ? 1 : 0,
            ':ts'     => HTTP::_GP('twofa_staff', 'off') === 'on' ? 1 : 0,
        ]);
        HTTP::redirectTo('admin.php?page=security&msg=saved');
    }

    public function saveMail(): void
    {
        $config = Config::get();
        $before = ['mail_active' => $config->mail_active, 'mail_use' => $config->mail_use, 'smtp_host' => $config->smtp_host,
            'smtp_port' => $config->smtp_port, 'smtp_user' => $config->smtp_user, 'smtp_ssl' => $config->smtp_ssl,
            'smtp_sendmail' => $config->smtp_sendmail];

        $config->mail_active = HTTP::_GP('mail_active', 'off') === 'on' ? 1 : 0;
        if (Config::fixedMail() !== [])
        {
            $config->save();
            HTTP::redirectTo('admin.php?page=security&msg=mailsaved');
        }
        $config->mail_use = HTTP::_GP('mail_use', 2) === 0 ? 0 : 2;
        $config->smtp_host = trim(HTTP::_GP('smtp_host', ''));
        $config->smtp_port = max(1, min(65535, HTTP::_GP('smtp_port', 587)));
        $config->smtp_user = trim(html_entity_decode(HTTP::_GP('smtp_user', '', true), ENT_QUOTES, 'UTF-8'));
        $config->smtp_ssl = in_array(HTTP::_GP('smtp_ssl', ''), ['', 'ssl', 'tls'], true) ? HTTP::_GP('smtp_ssl', '') : 'tls';
        $sender = trim(HTTP::_GP('smtp_sendmail', ''));
        $config->smtp_sendmail = filter_var($sender, FILTER_VALIDATE_EMAIL) ? $sender : $config->smtp_sendmail;
        // The password field stays empty in the form; only a new entry replaces it
        $pass = html_entity_decode(HTTP::_GP('smtp_pass', '', true), ENT_QUOTES, 'UTF-8');
        if ($pass !== '')
        {
            $config->smtp_pass = $pass;
        }
        $config->save();

        $log = new Log(3);
        $log->target = 0;
        $log->old = $before;
        $log->new = ['mail_active' => $config->mail_active, 'mail_use' => $config->mail_use, 'smtp_host' => $config->smtp_host,
            'smtp_port' => $config->smtp_port, 'smtp_user' => $config->smtp_user, 'smtp_ssl' => $config->smtp_ssl,
            'smtp_sendmail' => $config->smtp_sendmail];
        $log->save();
        HTTP::redirectTo('admin.php?page=security&msg=mailsaved');
    }

    public function testMail(): void
    {
        global $USER;
        require_once 'includes/classes/Mail.php';
        try
        {
            Mail::send($USER['email'], $USER['username'], Config::get()->game_name.': Testmail',
                'Diese Testmail bestätigt, dass das SMTP-Postfach funktioniert.<br><br>This test mail confirms that the SMTP mailbox works.');
            HTTP::redirectTo('admin.php?page=security&msg=testok');
        }
        catch (Throwable $e)
        {
            error_log('SMTP test: '.$e->getMessage());
            HTTP::redirectTo('admin.php?page=security&msg=testfail');
        }
    }

    public function unlockAll(): void
    {
        Database::get()->delete('DELETE FROM %%LOGIN_TOKENS%% WHERE purpose = \'fail\';');
        HTTP::redirectTo('admin.php?page=security&msg=unlocked');
    }
}
