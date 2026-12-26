<?php

/**
 *  ultimateXnova
 *
 * The wiki for visitors: the same topics as in the game (see Wiki), without links into the game
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowWikiPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG, $RESOURCE, $RESLIST, $PRICELIST, $COMBATCAPS, $PRODGRID, $REQUIREMENTS;

        $LNG->includeData(['TECH', 'CUSTOM']);
        require 'includes/vars.php';
        require_once 'includes/classes/BuildFunctions.php';

        $config = Config::get();
        $guest = ['id' => 0, 'universe' => Universe::current(), 'lang' => $LNG->getLanguage(), 'timezone' => $config->timezone, 'authlevel' => AUTH_USR, 'ally_id' => 0];

        $sections = Wiki::sections($guest);
        foreach ($sections as &$section)
        {
            foreach ($section['topics'] as &$topic)
            {
                unset($topic['page']);
                foreach ($topic['items'] ?? [] as $i => $item)
                {
                    $topic['items'][$i]['link'] = true; // the window with the details needs a player
                }
            }
            unset($topic);
        }
        unset($section);

        $this->assign(['wiki' => $sections, 'wiki_unis' => $this->getUniverseSelector(), 'wiki_uni' => Universe::current()]);
        $this->tpl_obj->addTemplateDir('styles/templates/game/');
        $this->display('page.wiki.default.tpl');
    }
}
