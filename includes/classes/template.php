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

require('includes/libs/Smarty/libs/Smarty.class.php');

class template extends Smarty
{
    protected $window = 'full';
    public $jsscript = [];
    public $script = [];

    public function __construct()
    {
        parent::__construct();
        $this->smartySettings();
    }

    private function smartySettings()
    {
        require_once './includes/libs/Smarty/libs/plugins/modifier.number_format.php';
        require_once './includes/libs/Smarty/libs/plugins/modifier.json.php';
        require_once './includes/libs/Smarty/libs/plugins/modifier.time.php';

        //$this->registerPlugin("modifier","htmlspecialchars", "smarty_modifier_htmlspecialchars");
        $this->registerPlugin("modifier", "number", "smarty_modifier_number_format");
        $this->registerPlugin("modifier", "json", "smarty_modifier_json");
        $this->registerPlugin("modifier", "time", "smarty_modifier_time");

        $this->setForceCompile(false);
        $this->setMergeCompiledIncludes(true);
        $this->setCompileCheck(true);#Set false for production!
        //$this->setCacheLifetime(604800);
        $this->cache_lifetime = 604800;
        $this->setCaching(Smarty::CACHING_LIFETIME_CURRENT);
        $this->setCompileDir(is_writable(CACHE_PATH) ? CACHE_PATH : $this->getTempPath());
        $this->setCacheDir($this->getCompileDir().'templates');
        $this->setTemplateDir('styles/templates/');
    }

    private function getTempPath()
    {
        $this->setForceCompile(true);
        $this->setCaching(Smarty::CACHING_OFF);

        require_once 'includes/libs/wcf/BasicFileUtil.class.php';
        return BasicFileUtil::getTempFolder();
    }

    public function assign_vars($var, $nocache = true)
    {
        parent::assign($var, null, $nocache);
    }

    public function loadscript($script)
    {
        $this->jsscript[] = substr($script, 0, -3);
    }

    public function execscript($script)
    {
        $this->script[] = $script;
    }

    private function adm_main()
    {
        global $LNG, $USER;

        $dateTimeServer = new DateTime("now");
        if (isset($USER['timezone']))
        {
            try
            {
                $dateTimeUser = new DateTime("now", new DateTimeZone($USER['timezone']));
            }
            catch (Exception $e)
            {
                $dateTimeUser = $dateTimeServer;
            }
        }
        else
        {
            $dateTimeUser = $dateTimeServer;
        }

        $config = Config::get();

        $this->assign_vars([
            'scripts'   => $this->script,
            'title'     => $config->game_name.' - '.$LNG['adm_cp_title'],
            'fcm_info'  => $LNG['fcm_info'],
            'lang'      => $LNG->getLanguage(),
            'REV'       => substr($config->version, -4),
            'date'      => explode("|", date('Y\|n\|j\|G\|i\|s\|Z', TIMESTAMP)),
            'Offset'    => $dateTimeUser->getOffset() - $dateTimeServer->getOffset(),
            'VERSION'   => $config->version,
            'dpath'     => './styles/theme/',
            'bodyclass' => 'full',
        ]);
    }

    public function show($file)
    {
        global $LNG;

        $this->setTemplateDir(ROOT_PATH.'/styles/templates/');

        $tplDir = $this->getTemplateDir();

        if (MODE === 'INSTALL')
        {
            $this->setTemplateDir($tplDir[0].'install/');
        }
        elseif (MODE === 'ADMIN')
        {
            $this->setTemplateDir($tplDir[0].'adm/');
            $this->adm_main();
        }
        elseif (MODE === 'INGAME'
                || MODE === 'REPORT')
        {
            $this->setTemplateDir($tplDir[0].'game/');

            // ultimateXnova: nextgen background image of the user (users.bg_img)
            global $USER;
            if ($this->getTemplateVars('bg_img') === null)
            {
                $this->assign_vars([
                    'bg_img' => !empty($USER['bg_img']) ? $USER['bg_img'] : 'mars',
                ]);
            }
        }

        $this->assign_vars([
            'scripts'    => $this->jsscript,
            'execscript' => implode("\n", $this->script),
        ]);

        $this->assign_vars([
            'LNG' => $LNG,
        ], false);

        $this->compile_id = $LNG->getLanguage();

        parent::display($file);
    }

    public function display($file = null, $cache_id = null, $compile_id = null, $parent = null)
    {
        global $LNG;

        $this->compile_id = $LNG->getLanguage();
        parent::display($file);
    }

    public function gotoside($dest, $time = 3)
    {
        $this->assign_vars([
            'gotoinsec' => $time,
            'goto'      => $dest,
        ]);
    }

    public function message($mes, $dest = false, $time = 3, $Fatal = false)
    {
        global $LNG;

        $this->assign_vars([
            'mes'      => $mes,
            'fcm_info' => $LNG['fcm_info'],
            'Fatal'    => $Fatal,
            'dpath'    => self::getDpath(),
        ]);

        $this->gotoside($dest, $time);
        $this->show('error_message_body.tpl');
    }

    /**
     * ultimateXnova: nextgen is the only game/login design.
     * Admin and install keep the default asset path.
     */
    public static function getDpath(): string
    {
        if (defined('MODE')
            && (MODE === 'ADMIN' || MODE === 'INSTALL'))
        {
            return './styles/theme/';
        }

        return './styles/theme/nextgen/';
    }

    public static function printMessage($Message, $fullSide = true, $redirect = null)
    {
        $template = new self();
        if (!isset($redirect))
        {
            $redirect = [false, 0];
        }

        $template->message($Message, $redirect[0], $redirect[1], !$fullSide);
        exit;
    }

    /**
    * Workaround  for new Smarty Method to add custom props...
    */

    public function __get($name)
    {
        $allowed = [
            'template_dir' => 'getTemplateDir',
            'config_dir'   => 'getConfigDir',
            'plugins_dir'  => 'getPluginsDir',
            'compile_dir'  => 'getCompileDir',
            'cache_dir'    => 'getCacheDir',
        ];

        if (isset($allowed[$name]))
        {
            return $this->{$allowed[$name]}();
        }
        else
        {
            return $this->{$name};
        }
    }

    public function __set($name, $value)
    {
        $allowed = [
            'template_dir' => 'setTemplateDir',
            'config_dir'   => 'setConfigDir',
            'plugins_dir'  => 'setPluginsDir',
            'compile_dir'  => 'setCompileDir',
            'cache_dir'    => 'setCacheDir',
        ];

        if (isset($allowed[$name]))
        {
            $this->{$allowed[$name]}($value);
        }
        else
        {
            $this->{$name} = $value;
        }
    }
}
