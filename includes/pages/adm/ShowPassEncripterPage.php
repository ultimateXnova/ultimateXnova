<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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

/**
 *
 */
class ShowPassEncripterPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {

        $this->assign([

        ]);

        $this->display('page.passwordencripter.default.tpl');
    }

    public function send(): void
    {
        $pass = HTTP::_GP('md5q', '', true);

        $this->assign([
            'md5_md5' => $pass,
            'md5_enc' => PlayerUtil::cryptPassword($pass),
        ]);

        $this->display('page.passwordencripter.default.tpl');

    }

}
