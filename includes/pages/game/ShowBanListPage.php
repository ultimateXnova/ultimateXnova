<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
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

class ShowBanListPage extends AbstractGamePage
{
    public static int $require_module = MODULE_BANLIST;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        // the pillory is a view of the statistics page now
        $this->redirectTo('game.php?page=statistics&who=5&side='.(int) HTTP::_GP('side', 1));
    }

    /** One page of the pillory */
    public static function collect(): array
    {
        global $USER, $LNG;

        $page = HTTP::_GP('side', 1);
        $db = Database::get();

        $sql = "SELECT COUNT(*) as count FROM %%BANNED%% 
        WHERE universe = :universe ORDER BY time DESC;";

        $ban_count = $db->selectSingle($sql, [
            ':universe' => Universe::current(),
        ], 'count');

        $max_page = max(1, (int) ceil($ban_count / BANNED_USERS_PER_PAGE));
        $page = max(1, min($page, $max_page));

        $sql = "SELECT * FROM %%BANNED%% 
        WHERE universe = :universe 
        ORDER BY `time` DESC LIMIT :offset, :limit;";

        $ban_result = $db->select($sql, [
            ':universe' => Universe::current(),
            ':offset'   => (($page - 1) * BANNED_USERS_PER_PAGE),
            ':limit'    => BANNED_USERS_PER_PAGE,
        ]);

        $ban_list = [];

        foreach ($ban_result as $c_ban)
        {
            $ban_list[] = [
                'player' => $c_ban['who'],
                'theme'  => $c_ban['theme'],
                'from'   => _date($LNG['php_tdformat'], $c_ban['time'], $USER['timezone']),
                'to'     => _date($LNG['php_tdformat'], $c_ban['longer'], $USER['timezone']),
                'admin'  => $c_ban['author'],
                'mail'   => $c_ban['email'],
                'info'   => sprintf($LNG['bn_writemail'], $c_ban['author']),
            ];
        }

        return [
            'ban_list'    => $ban_list,
            'ban_count'   => $ban_count,
            'page_number' => $page,
            'max_page'    => $max_page,
        ];
    }
}
