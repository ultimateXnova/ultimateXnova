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

class ShowErrorPage extends AbstractReportPage
{
    public static int $requireModule = 0;

    protected $disableEcoSystem = true;

    public function __construct()
    {
        parent::__construct();
        $this->initTemplate();
    }

    public static function printError(
        string $msg,
        bool $is_full = true,
        $redirect = null
    ): void {
        $page_obj = new self();
        $page_obj->printMessage($msg, $is_full, $redirect);
    }

    public function show(): void
    {

    }
}
