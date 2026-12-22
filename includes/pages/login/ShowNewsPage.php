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

class ShowNewsPage extends AbstractLoginPage
{
    public static int $require_module = MODULE_LOGIN_NEWS;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;

        // public news only (or those for both); in-game news stay in the game. Filter by category.
        $all = News::forScope('public');
        $cat = (string) HTTP::_GP('cat', '');
        $cat = isset(News::CATEGORIES[$cat]) ? $cat : '';

        $counts = [];
        foreach ($all as $c_news)
        {
            $counts[$c_news['category']] = ($counts[$c_news['category']] ?? 0) + 1;
        }
        $cats = [['key' => '', 'label' => $LNG['news_all'], 'icon' => 'bi-grid', 'count' => count($all), 'on' => $cat === '']];
        foreach (News::categoryLabels() as $key => $label)
        {
            if (!empty($counts[$key]))
            {
                $cats[] = ['key' => $key, 'label' => $label, 'icon' => News::CATEGORIES[$key], 'count' => $counts[$key], 'on' => $cat === $key];
            }
        }

        $news_list = [];
        foreach ($all as $c_news)
        {
            $news_list[] = [
                'title'     => $c_news['title'],
                'from'      => sprintf($LNG['news_from'], _date($LNG['php_tdformat'], $c_news['date']), $c_news['user']),
                'text'      => News::html((string) $c_news['text']),
                'color'     => ['default' => '', 'info' => '#4ea8ff', 'warn' => '#f5c542', 'alert' => '#ff5a5a'][$c_news['style']],
                'category'  => $c_news['category'],
                'cat_label' => $c_news['cat_label'],
                'cat_icon'  => $c_news['cat_icon'],
                // all news stay in the page, the filter switches them without a reload
                'hidden'    => $cat !== '' && $c_news['category'] !== $cat,
            ];
        }

        $this->assign([
            'news_list' => $news_list,
            'news_cats' => count($cats) > 2 ? $cats : [],
        ]);

        $this->display('page.news.default.tpl');
    }
}
