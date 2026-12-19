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

class ShowErrorPage extends AbstractGamePage
{
    public static int $require_module = 0;

    protected bool $disable_eco_system = true;

    public function __construct()
    {
        parent::__construct();
    }

    public static function printError(string $msg, $is_full = true, $redirect = []): void
    {
        $page_obj = new self();
        $page_obj->printMessage($msg, [], $redirect, $is_full);
    }

    public function show(): void
    {

    }
}
