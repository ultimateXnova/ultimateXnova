<?php

/**
 *  ultimateXnova
 *  Wiki of the admin centre: all pages, their fields and what they do
 */

class ShowWikiPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        $areas = [];
        foreach (AdminWiki::pages() as $key => $page)
        {
            $areas[$page['area']][AdminWiki::anchor($key)] = $page;
        }
        $this->assign(['areas' => $areas]);
        $this->display('page.wiki.default.tpl');
    }
}
