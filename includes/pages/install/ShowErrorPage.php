<?php

/**
 *  ultimateXnova
 *   by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowErrorPage extends AbstractInstallPage
{
    public static string $default_controller = 'printError';

    public function __construct()
    {
        parent::__construct();
    }

    public static function printError(
        string $msg,
        bool $is_full = true,
        $redirect = null
    ): void {
        $page_obj = new self();
        $page_obj->printMessage($msg, $is_full, $redirect);
    }
}
