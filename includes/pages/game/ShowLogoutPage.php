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

class ShowLogoutPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('popup');
    }

    public function show(): void
    {
        global $USER, $LNG;
        // nobody can sign in to a guest game again: ask once
        if (Accounts::isGuest($USER ?? []) && HTTP::_GP('sure', 0) !== 1)
        {
            $this->printMessage($LNG['sec_leave'], [
                ['label' => $LNG['sec_go'], 'url' => 'game.php?page=secure'],
                ['label' => $LNG['sec_leave_yes'], 'url' => 'game.php?page=logout&sure=1'],
            ]);
        }
        require_once 'includes/classes/AppWidgets.php';
        AppWidgets::endHere();
        RememberMe::forget();
        Session::load()->delete();
        // back to the start page, which greets the player with a short notice
        HTTP::redirectTo('index.php?bye=1');
    }
}
