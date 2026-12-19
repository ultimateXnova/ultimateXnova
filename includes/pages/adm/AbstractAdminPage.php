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

abstract class AbstractAdminPage
{
    /**
     * reference of the template object
     * @var template
     */
    protected object $tpl_obj;

    /** @var string $window */
    protected string $window;

    protected function __construct()
    {
        if (!allowedTo(str_replace([dirname(__FILE__), '\\', '/', '.php'], '', __FILE__)))
        {
            throw new Exception("Permission error!");
        }

        if (!AJAX_REQUEST)
        {
            $this->setWindow('full');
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
        list($tplDir) = $this->tpl_obj->getTemplateDir();

        $this->tpl_obj->setTemplateDir($tplDir. '/adm');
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
        global $USER;

        $universe_select = [];
        foreach (Universe::getAvailableUniverses() as $uni_id)
        {
            $config = Config::get($uni_id);
            $universe_select[$uni_id] = sprintf('%s (ID: %d)', $config->uni_name, $uni_id);
        }

        $sql = "SELECT COUNT(*) as count FROM %%TICKETS%% 
        WHERE universe = :universe AND status = 0;";

        $number_tickets = Database::get()->selectSingle($sql, [
            ':universe' => Universe::getEmulated(),
        ], 'count');

        $this->assign([
            'title'         => 'pageTitle',
            'authlevel'     => $USER['authlevel'],
            'AvailableUnis' => $universe_select,
            'UNI'           => Universe::getEmulated(),
            'sid'           => session_id(),
            'id'            => $USER['id'],
            'supportticks'  => $number_tickets,
            'page'          => HTTP::_GP('page', ''),
            'mode'          => HTTP::_GP('mode', ''),
            'search'        => HTTP::_GP('search', ''),
        ]);
    }

    protected function createButtonBack(): array
    {
        global $LNG;
        $btn = [];
        $btn[] = [
            'url'   => $_SERVER['HTTP_REFERER'] ?? '',
            'label' => $LNG['uvs_back'] ?? '',
        ];
        return $btn;
    }

    protected function printMessage(
        string $msg,
        $btns = null,
        $redirect = null,
        bool $full = true
    ): void {

        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $btns,
        ]);

        if (isset($redirect))
        {
            $this->tpl_obj->gotoside($redirect[0], $redirect[1]);
        }

        if (!$full)
        {
            $this->setWindow('popup');
        }

        $this->display('error.default.tpl');
    }

    protected function assign(array $array, bool $no_cache = true): void
    {
        $this->tpl_obj->assign_vars($array, $no_cache);
    }

    protected function display(string $file): void
    {
        global $LNG;

        if ($this->getWindow() !== 'ajax')
        {
            $this->AssignPageData();
        }

        $this->assign([
            'lang'       => $LNG->getLanguage(),
            'scripts'    => $this->tpl_obj->jsscript,
            'execscript' => implode("\n", $this->tpl_obj->script),
            'basepath'   => PROTOCOL.HTTP_HOST.HTTP_BASE,
            'bodyclass'  => $this->getWindow(),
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
