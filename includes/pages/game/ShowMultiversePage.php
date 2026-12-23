<?php

/**
 *  ultimateXnova
 *
 * Multiverse: the universes of the account, switching between them and joining new ones.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowMultiversePage extends AbstractGamePage
{
    public static int $require_module = MODULE_MULTIVERSE;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER;

        $this->assign([
            'mv_list' => Multiverse::overview($USER),
            'mv_msg'  => HTTP::_GP('msg', ''),
        ]);
        $this->display('page.multiverse.default.tpl');
    }

    /** On with the account's game in another universe; notifications name the page to open there */
    public function switch(): void
    {
        global $USER;

        // not HTTP::_GP: the "uni" cookie of the start page would win over the link
        $universe = (int) ($_GET['uni'] ?? 0);
        $go = preg_match('/^[A-Za-z]{2,30}$/', (string) ($_GET['go'] ?? '')) ? $_GET['go'] : 'overview';
        if ($universe === (int) $USER['universe'])
        {
            HTTP::redirectTo('game.php?page='.$go);
        }
        if (!Multiverse::switchTo($USER, $universe))
        {
            HTTP::redirectTo('game.php?page=multiverse&msg=no_account');
        }
        HTTP::redirectTo(Multiverse::gameUrl($universe, 'page='.$go), true);
    }

    /** First time in a universe: the account gets its home planet there, then switch */
    public function join(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
        {
            HTTP::redirectTo('game.php?page=multiverse');
        }
        $universe = (int) ($_POST['uni'] ?? 0);
        if (Multiverse::join($USER, $universe) === 0 || !Multiverse::switchTo($USER, $universe))
        {
            HTTP::redirectTo('game.php?page=multiverse&msg=join_failed');
        }
        HTTP::redirectTo(Multiverse::gameUrl($universe, 'page=overview&mv=joined'), true);
    }
}
