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

    /** Keeps who recruited the player until the game has started, also on the way over another service */
    private const REFERRAL = 'uxn_ref';

    /** Guests from one address within a day; secured games do not count */
    private const GUESTS_A_DAY = 4;

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('light');
    }

    public function show(): void
    {
        global $LNG, $config;

        $referral = ['id' => 0, 'name' => ''];
        $referral_id = HTTP::_GP('referralID', 0);
        if ((int) $config->ref_active === 1 && $referral_id > 0)
        {
            $name = Database::get()->selectSingle('SELECT username FROM %%USERS%% WHERE id = :id;', [':id' => $referral_id], 'username');
            if (!empty($name))
            {
                $referral = ['id' => $referral_id, 'name' => $name];
                setcookie(self::REFERRAL, (string) $referral_id, ['expires' => TIMESTAMP + 86400, 'path' => HTTP_BASE, 'secure' => HTTP::isHTTPS(), 'httponly' => true, 'samesite' => 'Lax']);
            }
        }

        $this->assign(['reg_referral' => $referral['name']] + self::box());
        $this->display('page.register.default.tpl');
    }

    /** What shared.start.tpl needs, on the start page and on this one */
    public static function box(): array
    {
        $config = Config::get();

        return [
            'reg_open'     => (int) $config->reg_closed === 0 || (int) Config::get(self::universe())->reg_closed === 0,
            'reg_services' => LoginService::services(true),
            'reg_uni'      => self::universe(),
            'reg_shield'   => BotShield::fields('start'),
            'reg_guest'    => isModuleAvailable(MODULE_GUEST),
            'reg_captcha'  => !BotShield::on() && (int) $config->google_recaptcha_active === 1 && (int) $config->use_recaptcha_on_register === 1,
            'reg_consent'  => self::consent(),
        ];
    }

    /** The form again, with the reason and what was typed */
    private function again(string $text): never
    {
        $this->assign(['reg_referral' => '', 'reg_error' => $text, 'reg_mail' => HTTP::_GP('email', '', true)] + self::box());
        $this->display('page.register.default.tpl');
        exit;
    }

    /** One sentence instead of two boxes to tick: starting is the consent */
    public static function consent(): string
    {
        global $LNG;

        return sprintf($LNG['regConsent'], '<a href="index.php?page=rules" target="_blank" rel="noopener">'.$LNG['menu_rules'].'</a>',
            '<a href="index.php?page=privacy" target="_blank" rel="noopener">'.$LNG['privacyTitle'].'</a>');
    }

    /** With several universes the player picks one in the introduction; until then the game starts where the recruiter plays, otherwise where most people play */
    public static function universe(): int
    {
        $open = array_values(array_filter(Universe::getAvailableUniverses(), static fn ($uni) => (int) Config::get($uni)->reg_closed === 0));

        if (count($open) < 2)
        {
            return $open[0] ?? Universe::current();
        }
        $recruiter = self::referral() ?: HTTP::_GP('referralID', 0);
        $home = $recruiter > 0 ? (int) Database::get()->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => $recruiter], 'universe') : 0;

        return in_array($home, $open, true) ? $home : Multiverse::busiest($open);
    }

    public static function referral(): int
    {
        return (int) ($_COOKIE[self::REFERRAL] ?? 0);
    }

    /** A new calculation for shield.js */
    public function task(): void
    {
        header('Cache-Control: no-store');
        $this->sendJSON(BotShield::task(HTTP::_GP('form', '')));
    }

    private function fail(string $text): void
    {
        global $LNG;
        $this->printMessage($text, [['label' => $LNG['sys_back'], 'url' => 'index.php?page=register']]);
    }

    /** Straight into the game: the name follows in the introduction, as a guest address and password do too */
    public function start(): void
    {
        global $LNG;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
        {
            HTTP::redirectTo('index.php?page=register');
        }
        // already playing in this browser: no second game by accident
        if (!empty($_COOKIE['ultimateXnova']) && Session::load()->isValidSession()
            && Database::get()->selectSingle('SELECT id FROM %%USERS%% WHERE id = :id;', [':id' => (int) Session::load()->userId], 'id') > 0)
        {
            HTTP::redirectTo('game.php?page=overview');
        }
        if (!BotShield::passed('start'))
        {
            $this->fail($LNG['regErrShield']);
        }
        $guest = isModuleAvailable(MODULE_GUEST);
        $many = !$guest ? 0 : (int) Database::get()->selectSingle('SELECT COUNT(DISTINCT u.account_id) AS c FROM %%USERS%% u INNER JOIN %%ACCOUNTS%% a ON a.id = u.account_id
            WHERE a.guest = 1 AND u.ip_at_reg = :ip AND u.register_time > :t;', [':ip' => Session::getClientIp(), ':t' => TIMESTAMP - 86400], 'c');
        if ($many >= self::GUESTS_A_DAY)
        {
            $this->fail($LNG['regErrMany']);
        }

        $service = new LoginService();
        $service->external_method = $guest ? 'guest' : null;
        $universe = HTTP::_GP('universe', 0);
        $result = $service->register('', $guest ? null : HTTP::_GP('password', '', true), $guest ? '' : mb_strtolower(trim(HTTP::_GP('email', '', true))), $LNG->getLanguage(), 1, null, null, self::referral(),
            in_array($universe, Universe::getAvailableUniverses(), true) && (int) Config::get($universe)->reg_closed === 0 ? $universe : self::universe(), $guest);
        if ($result === Register::register_success_verify_with_mail || $result === Register::register_success_verify_with_mail_existing)
        {
            $this->printMessage($LNG[$result === Register::register_success_verify_with_mail ? 'reg_suc_1' : 'reg_suc_2'], [['label' => $LNG['sys_back'], 'url' => 'index.php']]);
        }
        if ($result !== Register::register_success_no_verify)
        {
            $this->again($service->getJsonDataByResult($result)['msg'] ?: $LNG['oauth_err_register']);
        }
        RememberMe::want($guest); // this device is the only key of a guest
        HTTP::redirectTo($service->verify_url);
    }
}
