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

        $sql = "SELECT `date`, `title`, `text`, `user` 
        FROM %%NEWS%% ORDER BY `id` DESC;";

        $news_data = Database::get()->select($sql);

        $news_list = [];
        foreach ($news_data as $c_news)
        {
            $news_list[] = [
                'title' => $c_news['title'],
                'from'  => sprintf($LNG['news_from'], _date($LNG['php_tdformat'], $c_news['date']), $c_news['user']),
                'text'  => makebr($c_news['text']),
            ];
        }

        $this->assign([
            'news_list' => $news_list,
        ]);

        $this->display('page.news.default.tpl');
    }
}
