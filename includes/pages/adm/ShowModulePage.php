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
class ShowModulePage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;

        $config = Config::get(Universe::getEmulated());

        $module = explode(';', $config->moduls);

        $ids = range(0, MODULE_AMOUNT - 1);

        $modules = [];
        foreach ($ids as $c_id => $c_name)
        {
            $modules[$c_id] = [
                'name'  => $LNG['modul_'.$c_id],
                'state' => isset($module[$c_id]) ? $module[$c_id] : 1,
            ];
        }

        asort($modules);

        $this->assign([
            'Modules' => $modules,
        ]);

        $this->display('page.modules.default.tpl');
    }

    public function change(): void
    {
        global $LNG;

        $config = Config::get(Universe::getEmulated());

        $type = HTTP::_GP('type', '');
        $id = HTTP::_GP('id', 0);
        $module = explode(';', $config->moduls);

        if ($type == 'activate')
        {
            $module[$id] = 1;
        }
        else
        {
            $module[$id] = 0;
        }

        $config->moduls = implode(";", $module);
        $config->save();
        ClearCache();

        $redirect_button = [];
        $redirect_button[] = [
            'url'   => 'admin.php?page=module&mode=show',
            'label' => $LNG['uvs_back'],
        ];

        $this->printMessage($LNG['settings_successful'], $redirect_button);
    }

}
