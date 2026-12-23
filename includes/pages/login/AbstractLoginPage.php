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

abstract class AbstractLoginPage
{
    /**
     * reference of the template object
     * @var template
     */
    protected $tpl_obj = null;
    protected string $window;
    public $default_window = 'normal';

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

    protected function getUniverseSelector(): array
    {
        $uni_sel = [];
        foreach (Universe::getAvailableUniverses() as $c_uni_id)
        {
            $uni_sel[$c_uni_id] = Config::get($c_uni_id)->uni_name;
        }

        return $uni_sel;
    }

    /**
     * ultimateXnova: universe selection on login/register is only shown
     * when more than one universe is available.
     */
    protected function isMultiverse(): bool
    {
        return count(Universe::getAvailableUniverses()) > 1;
    }

    protected function initTemplate(): void
    {
        if (isset($this->tpl_obj))
        {
            return;
        }

        $this->tpl_obj = new template();
        list($tpl_dir) = $this->tpl_obj->getTemplateDir();
        // ultimateXnova: the nextgen login design lives in styles/templates/login/
        $this->tpl_obj->setTemplateDir($tpl_dir.'login/');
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
        $config = Config::get();

        $this->tpl_obj->assign_vars([
            'recaptchaEnable'        => $config->google_recaptcha_active,
            'recaptchaPublicKey'     => $config->google_recaptcha_public_key,
            'use_recaptcha_on_login' => $config->use_recaptcha_on_login,
            'gameName'               => $config->game_name,
            'siteUrl'                => PROTOCOL.HTTP_HOST.'/',
            'mailEnable'             => $config->mail_active,
            'reg_close'              => $config->reg_closed,
            'referralEnable'         => $config->ref_active,
            'analyticsEnable'        => $config->ga_active,
            'analyticsUID'           => $config->ga_key,
            'lang'                   => $LNG->getLanguage(),
            'UNI'                    => Universe::current(),
            'VERSION'                => $config->version,
            'REV'                    => substr($config->version, -4),
            'languages'              => Language::getAllowedLangs(false),
            'loginInfo'              => sprintf($LNG['loginInfo'], '<a href="index.php?page=rules">'.$LNG['menu_rules'].'</a>'),
            'universeSelect'         => $this->getUniverseSelector(),
            'isMultiUniverse'        => $this->isMultiverse(),
            'page'                   => HTTP::_GP('page', ''),
            // passing ships in the 3D login background come from the premium 3D package, if installed
            'login3d_ships'          => is_file(ROOT_PATH.'premium/views3d/models/ship202.mesh') ? 'premium/views3d/models/' : '',
        ]);
    }

    protected function printMessage(
        string $msg,
        $redirect_btns = null,
        $redirect = null,
        bool $full = true
    ): void {
        $this->assign([
            'message'          => $msg,
            'redirect_buttons' => $redirect_btns,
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

        if (UNIS_WILDCAST)
        {
            $host_parts = explode('.', HTTP_HOST);
            if (preg_match('/uni[0-9]+/', $host_parts[0]))
            {
                array_shift($host_parts);
            }
            $host = implode('.', $host_parts);
            $base_path = PROTOCOL.$host.HTTP_BASE;
        }
        else
        {
            $base_path = PROTOCOL.HTTP_HOST.HTTP_BASE;
        }

        $this->assign([
            'lang'            => $LNG->getLanguage(),
            'theme_style'     => ThemeColor::style(0, null, ThemeColor::loginColor()),
            'premium_views'   => Modules::views(),
            'bodyclass'       => $this->getWindow(),
            'basepath'        => $base_path,
            'isMultiUniverse' => $this->isMultiverse(),
            'unisWildcast'    => UNIS_WILDCAST,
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
