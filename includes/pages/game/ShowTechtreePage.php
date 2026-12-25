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

class ShowTechtreePage extends AbstractGamePage
{
    public static int $require_module = MODULE_TECHTREE;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $RESOURCE, $REQUIREMENTS, $RESLIST, $USER, $PLANET, $LNG;

        // category => element ids; the labels are the group headings of the tech language file
        $groups = [
            0   => $RESLIST['build'],
            100 => $RESLIST['tech'],
            200 => $RESLIST['fleet'],
            400 => $RESLIST['defense'],
            500 => $RESLIST['missile'],
            600 => $RESLIST['officers'],
        ];
        $level = function ($id) use ($PLANET, $USER, $RESOURCE) {
            $key = $RESOURCE[$id] ?? null;
            if ($key === null)
            {
                return 0;
            }
            return (int) ($PLANET[$key] ?? $USER[$key] ?? 0);
        };

        $nodes = [];
        $cats = [];
        foreach ($groups as $cat => $ids)
        {
            $cats[] = ['id' => $cat, 'name' => $LNG['tech'][$cat] ?? (string) $cat];
            foreach ($ids as $id)
            {
                if (!isset($RESOURCE[$id]) || !BuildFunctions::isElementAllowed($USER, $id))
                {
                    continue;
                }
                $req = [];
                foreach ($REQUIREMENTS[$id] ?? [] as $rid => $need)
                {
                    $req[] = [(int) $rid, (int) $need, $level($rid)];
                }
                $nodes[] = [
                    'id'    => (int) $id,
                    'cat'   => $cat,
                    'name'  => $LNG['tech'][$id] ?? (string) $id,
                    'img'   => template::elementImage($id),
                    'level' => $level($id),
                    'req'   => $req,
                ];
            }
        }

        $this->assign([
            'tree_nodes' => $nodes,
            'tree_cats'  => $cats,
            'tree_cat'   => (int) HTTP::_GP('cat', 100),
        ]);

        $this->display('page.techTree.default.tpl');
    }
}
