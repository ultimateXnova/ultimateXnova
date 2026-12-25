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


class ShowIndexPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('light');
        HTTP::sendCookie('uni', ROOT_UNI, TIMESTAMP + 3600);
    }

    public function changeUni(): void
    {
        $universe = HTTP::_GP('uni', 0);
        if (!in_array($universe, Universe::getAvailableUniverses()))
        {
            return;
        }
        HTTP::sendCookie('uni', $universe, TIMESTAMP + 3600);
        $this->sendJSON([1 => 'success']);
    }

    public function show(): void
    {
        global $LNG, $config;

        $ref = (string) HTTP::_GP('ref', '', true);

        if ($ref !== '')
        {
            $referral_id = Referral::resolve($ref, Universe::current());
            $this->redirectTo('index.php?page=register'.($referral_id > 0 ? '&referralID='.$referral_id : ''));
        }

        $code = HTTP::_GP('code', 0);
        $login_code = false;
        if (isset($LNG['login_error_'.$code]))
        {
            $login_code = $LNG['login_error_'.$code];
        }

        // staying signed in on this device: straight into the game (RememberMe::resume opened the session)
        if (!empty($_COOKIE[RememberMe::COOKIE]) && HTTP::_GP('bye', 0) !== 1 && Session::load()->isValidSession())
        {
            HTTP::redirectTo('game.php?page=overview');
        }

        $this->assign([
            'code'                   => $login_code,
            'logged_out'             => HTTP::_GP('bye', 0) == 1,
            'login_news'             => array_map(static fn ($n) => ['text' => News::html((string) $n['text'])] + $n, News::forLogin()),
            'use_recaptcha_on_login' => $config->use_recaptcha_on_login,
            'mem_uni_id'             => Universe::current(),
            'google_auth_enabled'    => $this->isGoogleAuthConfigured(),
            'discord_auth_enabled'   => $this->isDiscordAuthConfigured(),
            // more sign-in providers come from the premium package "oauth"
            'oauth_providers'        => class_exists('OAuthLogin', false) ? array_map(fn ($p) => ['name' => $p['name'], 'icon' => $p['icon']], array_diff_key(OAuthLogin::enabled(), array_flip(OAuthLogin::LEGACY))) : [],
            'mail_link_enabled'      => (int) Config::get()->mail_active === 1,
        ]);

        $this->display('page.index.default.tpl');
    }

    // The login buttons are only shown once the admin has entered the credentials,
    // using the same checks as ShowGoogleAuthPage/ShowDiscordAuthPage::show().
    private function isGoogleAuthConfigured(): bool
    {
        if (class_exists('OAuthLogin', false))
        {
            return OAuthLogin::config('google') !== null;
        }

        if (!isModuleAvailable(MODULE_AUTH_GOOGLE)
            || !class_exists('Google_Client'))
        {
            return false;
        }

        $auth_info = Database::get()->selectSingle(
            "SELECT client_id, client_secret, callback_url FROM %%GOOGLE_AUTH%% LIMIT 1;"
        );

        return $auth_info
            && !empty($auth_info['client_id'])
            && !empty($auth_info['client_secret'])
            && !empty($auth_info['callback_url']);
    }

    private function isDiscordAuthConfigured(): bool
    {
        if (class_exists('OAuthLogin', false))
        {
            return OAuthLogin::config('discord') !== null;
        }

        if (!isModuleAvailable(MODULE_AUTH_DISCORD))
        {
            return false;
        }

        $auth_info = Database::get()->selectSingle(
            "SELECT client_id, client_secret, redirect_url, callback_url FROM %%DISCORD_AUTH%% LIMIT 1;"
        );

        return $auth_info
            && !empty($auth_info['client_id'])
            && !empty($auth_info['client_secret'])
            && !empty($auth_info['redirect_url'])
            && !empty($auth_info['callback_url']);
    }
}
