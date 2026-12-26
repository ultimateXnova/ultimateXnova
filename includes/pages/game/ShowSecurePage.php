<?php

/**
 *  ultimateXnova
 *
 * Address and password for a game that was started without them: guests, and players who only use another service.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowSecurePage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        require_once 'includes/classes/SecureLogin.php';
    }

    private function typed(string $field): string
    {
        return is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }

    public function show(array $bad = []): void
    {
        global $USER, $LNG;

        if (!Accounts::autoPassword($USER))
        {
            $this->redirectTo('game.php?page=settings#set-account');
        }
        $this->assign([
            'sec_guest'    => Accounts::isGuest($USER),
            'sec_email'    => $this->typed('email') ?: (string) $USER['email'],
            'sec_bad'      => array_map(static fn (string $key): string => $LNG[$key], $bad),
            'sec_hint'     => SecureLogin::passwordHint(),
            'sec_services' => Accounts::isGuest($USER) ? Modules::html('secure.services', $USER) : '',
            'sec_extra'    => (string) $USER['email'] === '' ? Modules::html('register.fields') : '',
        ]);
        $this->display('page.secure.default.tpl');
    }

    public function store(): void
    {
        global $USER, $LNG;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Accounts::autoPassword($USER))
        {
            $this->redirectTo('game.php?page=secure');
        }
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $bad = Accounts::secureProblems($USER, $this->typed('email'), $password);
        if ($bad !== [])
        {
            $this->show($bad);
        }
        Accounts::secure($USER, $this->typed('email'), $password);
        $this->printMessage($LNG['sec_done'], [['label' => $LNG['sys_forward'], 'url' => 'game.php?page=overview']]);
    }

    /** The link of the confirmation mail */
    public function confirm(): void
    {
        global $USER, $LNG;

        $key = HTTP::_GP('k', '');
        $ok = preg_match('/^[a-f0-9]{32}$/', $key) && hash_equals((string) $USER['email_verify_key'], $key);
        if ($ok)
        {
            Database::get()->update("UPDATE %%USERS%% SET email_verified = 1, email_verify_key = '' WHERE id = :id;", [':id' => $USER['id']]);
            Accounts::share((int) $USER['id']);
        }
        $this->printMessage($LNG[$ok ? 'sec_confirmed' : 'chat_verify_invalid'], [['label' => $LNG['sys_forward'], 'url' => 'game.php?page=overview']]);
    }
}
