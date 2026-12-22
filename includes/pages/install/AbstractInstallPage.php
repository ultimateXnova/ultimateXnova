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

abstract class AbstractInstallPage
{
    /**
     * reference of the template object
     * @var template
     */
    protected object $tpl_obj;
    protected string $window;
    public $default_window = 'full';

    protected function __construct()
    {
        if (!AJAX_REQUEST)
        {
            $this->setWindow($this->default_window);
            $this->initTemplate();
        }
        else
        {
            $this->setWindow('ajax');
        }
    }

    protected function initTemplate(): void
    {
        if (isset($this->tpl_obj))
        {
            return;
        }

        $this->tpl_obj = new template();
        list($tpl_dir) = $this->tpl_obj->getTemplateDir();
        $this->tpl_obj->setTemplateDir($tpl_dir.'install/');
    }

    protected function setWindow(string $window): void
    {
        $this->window = $window;
    }

    protected function getWindow(): string
    {
        return $this->window;
    }

    protected function getQueryString(): string
    {
        $query_string = [];
        $page = HTTP::_GP('page', '');

        if (!empty($page))
        {
            $query_string['page'] = $page;
        }

        $mode = HTTP::_GP('mode', '');
        if (!empty($mode))
        {
            $query_string['mode'] = $mode;
        }

        return http_build_query($query_string);
    }

    protected function AssignPageData(): void
    {
        global $LNG;

        $this->tpl_obj->assign_vars([
            'lang'       => $LNG->getLanguage(),
            'Selector'   => $LNG->getAllowedLangs(false),
            'title'      => $LNG['title_install'] . ' &bull; ultimateXnova',
            'header'     => $LNG['menu_install'],
            'canUpgrade' => file_exists('includes/config.php') && filesize('includes/config.php') !== 0,
        ]);
    }

    protected function printMessage(
        string $msg,
        $redirect_btns = null,
        $redirect = null,
        bool $full = true
    ): void {
        $this->assign([
            'msg'           => $msg,
            'redirect_btns' => $redirect_btns,
        ]);

        if (isset($redirect))
        {
            $this->tpl_obj->gotoside($redirect[0], $redirect[1]);
        }

        $this->display('error.default.tpl');
    }

    protected function assign(
        array $array,
        bool $nocache = true
    ): void {
        $this->tpl_obj->assign_vars($array, $nocache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        if ($this->getWindow() !== 'ajax')
        {
            $this->AssignPageData();
        }

        $this->assign([
            'lang'      => $LNG->getLanguage(),
            'bodyclass' => $this->getWindow(),
        ]);

        $this->assign([
            'LNG' => $LNG,
        ], false);

        $this->tpl_obj->display('extends:layout.'.$this->getWindow().'.tpl|'.$file);
        exit;
    }

    protected function sendJSON($data): void
    {
        echo json_encode($data);
        exit;
    }

    protected function redirectTo(string $url): void
    {
        HTTP::redirectTo($url);
        exit;
    }
}
