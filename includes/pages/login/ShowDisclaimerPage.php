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

class ShowDisclaimerPage extends AbstractLoginPage
{
    public static int $require_module = MODULE_LOGIN_DISCLAIMER;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        $config = Config::get();
        $this->assign([
            'disclaimer_address' => makebr($config->disclaimer_address),
            'disclaimer_phone'   => $config->disclaimer_phone,
            'disclaimer_mail'    => $config->disclaimer_mail,
            'disclaimer_notice'  => makebr($config->disclaimer_notice),
            'disclaimer_name'        => $config->disclaimer_name,
            'disclaimer_responsible' => makebr($config->disclaimer_responsible),
            'disclaimer_register'    => makebr($config->disclaimer_register),
            'disclaimer_vat'         => $config->disclaimer_vat,
        ]);

        $this->display('page.disclaimer.default.tpl');
    }
}
