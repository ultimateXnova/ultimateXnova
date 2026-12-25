<?php

/**
 *  ultimateXnova
 *
 * The wiki: everything about the game to read up on, see Wiki
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowWikiPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER;

        $this->assign(['wiki' => Wiki::sections($USER)]);
        $this->display('page.wiki.default.tpl');
    }
}
