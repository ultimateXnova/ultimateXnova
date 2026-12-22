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

abstract class AbstractReportPage
{
    /**
     * reference of the template object
     * @var template
     */
    protected object $tplObj;

    public function __construct()
    {
        $this->initTemplate();
    }

    public function initTemplate(): void
    {
        if (isset($this->tplObj))
        {
            return;
        }

        $this->tplObj = new template();
        list($tpl_dir) = $this->tplObj->getTemplateDir();

        $this->tplObj->setTemplateDir($tpl_dir . "/game");
    }

    protected function printMessage(
        string $msg,
        $redirect_buttons = null,
        $redirect = null,
        bool $full = true
    ): void {
        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $redirect_buttons,
        ]);

        if (isset($redirect))
        {
            $this->tplObj->gotoside($redirect[0], $redirect[1]);
        }

        $this->display('error.default.tpl');
    }

    protected function assign(
        array $array,
        bool $not_cache = true
    ): void {
        $this->tplObj->assign_vars($array, $not_cache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        $this->assign([
            'lang' => $LNG->getLanguage(),
        ]);

        $this->assign([
            'dpath' => './styles/theme/nextgen/',
            'LNG'   => $LNG,
        ], false);

        $this->tplObj->display('extends:layout.battlereport.tpl|' . $file);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        HTTP::redirectTo($url);
        exit;
    }
}
