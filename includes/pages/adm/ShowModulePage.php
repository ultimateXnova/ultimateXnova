<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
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

        $this->assign([
            'module_groups' => Modules::catalogue(Config::get(Universe::getEmulated()), $LNG),
            'module_icons'  => Modules::ICONS,
            'module_global_groups' => Modules::GLOBAL_GROUPS,
            'module_unis'   => count(Universe::getAvailableUniverses()),
            'module_msg'    => HTTP::_GP('msg', ''),
        ]);
        $this->display('page.modules.default.tpl');
    }

    /** Stores all switches at once (unchecked = off); premium modules without package stay off */
    public function save(): void
    {
        $on = (array) ($_POST['module'] ?? []);
        $value = static fn (int $id): int => Modules::isCore($id) || (!empty($on[$id]) && Modules::installed($id)) ? 1 : 0;

        // universe modules: this universe, or every universe when asked
        $targets = HTTP::_GP('all_universes', 0) === 1 ? Universe::getAvailableUniverses() : [Universe::getEmulated()];
        foreach ($targets as $universe)
        {
            $config = Config::get((int) $universe);
            $states = explode(';', (string) $config->moduls);
            for ($id = 0; $id < Modules::amount(); $id++)
            {
                if (!Modules::isGlobal($id))
                {
                    $states[$id] = $value($id);
                }
            }
            $config->moduls = implode(';', $states);
            $config->save();
        }

        // server modules live with the first universe
        $root = Config::get(ROOT_UNI);
        $states = explode(';', (string) $root->moduls);
        for ($id = 0; $id < Modules::amount(); $id++)
        {
            if (Modules::isGlobal($id))
            {
                $states[$id] = $value($id);
            }
        }
        $root->moduls = implode(';', $states);
        $root->save();
        ClearCache();

        HTTP::redirectTo('admin.php?page=module&msg=saved');
    }

    /** Old single switch links keep working */
    public function change(): void
    {
        $config = Config::get(Universe::getEmulated());
        $id = HTTP::_GP('id', 0);
        $states = explode(';', (string) $config->moduls);
        $states[$id] = (HTTP::_GP('type', '') === 'activate' && Modules::installed($id)) ? 1 : 0;
        $config->moduls = implode(';', $states);
        $config->save();
        ClearCache();

        HTTP::redirectTo('admin.php?page=module&msg=saved');
    }
}
