<?php

/**
 *  ultimateXnova
 *  Staff: who has a rank, and what every operator or moderator may do. Administrators only.
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowStaffPage extends AbstractAdminPage
{
    private const LIST_URL = 'admin.php?page=staff';
    /** rights inside a page, next to the rights to open one: menu group => right => text */
    private const EXTRA = [
        'adm_grp_players' => ['players_edit' => 'pa_r_players_edit', 'players_ban' => 'pa_r_players_ban', 'players_create' => 'pa_r_players_create', 'players_delete' => 'pa_r_players_delete',
            'planets_edit' => 'pa_r_planets_edit', 'alliances_edit' => 'pa_r_alliances_edit'],
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /** group label => [right => label]; taken from the menu, so new pages show up on their own */
    private function rights(): array
    {
        global $LNG;
        $groups = [];
        foreach ($this->adminSections(true, 0) as $section)
        {
            $rights = [];
            $items = [];
            foreach ($section[2] as $item)
            {
                array_push($items, $item, ...($item[6] ?? []));
            }
            foreach ($items as $item)
            {
                if (is_string($item[3]) && !isset(self::EXTRA[$section[0]][$item[3]]))
                {
                    $rights[$item[3]][] = $item[0];
                }
            }
            $list = array_map(static fn (array $labels): string => implode(', ', $labels), $rights);
            if ($section[0] === 'adm_grp_players')
            {
                $list['ShowPlayersPage'] = $LNG['pa_r_players'];
            }
            foreach (self::EXTRA[$section[0]] ?? [] as $right => $label)
            {
                $list[$right] = $LNG[$label];
            }
            if ($list !== [])
            {
                $groups[] = ['label' => $LNG[$section[0]] ?? $section[0], 'icon' => $section[1], 'rights' => $list];
            }
        }

        return $groups;
    }

    private static function stored(array $user): array
    {
        $rights = @unserialize((string) $user['rights'], ['allowed_classes' => false]);

        return is_array($rights) ? array_keys(array_filter($rights)) : [];
    }

    public function show(): void
    {
        global $LNG, $USER;
        $known = [];
        foreach ($this->rights() as $group)
        {
            $known += $group['rights'];
        }
        $staff = [];
        foreach (Database::get()->select('SELECT id, username, universe, authlevel, rights, onlinetime FROM %%USERS%% WHERE authlevel > 0 ORDER BY authlevel DESC, username;') as $row)
        {
            $staff[] = [
                'id' => (int) $row['id'], 'name' => self::esc($row['username']), 'uni' => self::esc(Universe::getName((int) $row['universe'])), 'level' => (int) $row['authlevel'], 'rank' => $LNG['rank_'.$row['authlevel']],
                'rights' => (int) $row['authlevel'] === AUTH_ADM ? $LNG['pa_all_rights'] : count(array_intersect(self::stored($row), array_keys($known))).' / '.count($known),
                'ago' => $this->ago($row['onlinetime']), 'fixed' => $this->isFixed($row),
            ];
        }
        $unis = [];
        foreach (Universe::getAvailableUniverses() as $uni)
        {
            $unis[$uni] = Universe::getName((int) $uni);
        }
        $this->assign(['staff' => $staff, 'unis' => $unis, 'uni_now' => Universe::getEmulated(), 'ranks' => [AUTH_MOD => $LNG['rank_1'], AUTH_OPS => $LNG['rank_2'], AUTH_ADM => $LNG['rank_3']]]);
        $this->display('page.staff.list.tpl');
    }

    /** the first account and your own keep their rank */
    private function isFixed(array $user): bool
    {
        global $USER;

        return (int) $user['id'] === (int) ROOT_USER || (int) $user['id'] === (int) $USER['id'];
    }

    private function member(bool $write): array
    {
        global $LNG;
        if ($write)
        {
            self::requirePost();
        }
        $user = Database::get()->selectSingle('SELECT id, username, universe, authlevel, rights FROM %%USERS%% WHERE id = :id;', [':id' => HTTP::_GP('id', 0)]) ?: [];
        if ($user === [] || ($write && $this->isFixed($user)))
        {
            $this->done($user === [] ? $LNG['pa_err_player'] : $LNG['pa_err_fixed'], self::LIST_URL, false);
        }

        return $user;
    }

    public function view(): void
    {
        global $LNG;
        $user = $this->member(false);
        if ((int) $user['authlevel'] === AUTH_USR)
        {
            $this->redirectTo(self::LIST_URL);
        }
        $this->assign([
            'member' => ['id' => (int) $user['id'], 'name' => self::esc($user['username']), 'uni' => self::esc(Universe::getName((int) $user['universe'])), 'level' => (int) $user['authlevel'], 'fixed' => $this->isFixed($user)],
            'groups' => $this->rights(), 'stored' => array_fill_keys(self::stored($user), true), 'ranks' => [AUTH_MOD => $LNG['rank_1'], AUTH_OPS => $LNG['rank_2'], AUTH_ADM => $LNG['rank_3']],
        ]);
        $this->display('page.staff.view.tpl');
    }

    public function add(): void
    {
        global $LNG;
        self::requirePost();
        $name = self::post('player');
        $user = Database::get()->selectSingle('SELECT id, username, universe, authlevel, rights, is_bot FROM %%USERS%% WHERE universe = :u AND (username = :n OR id = :id) ORDER BY username = :n2 DESC LIMIT 1;', [
            ':u' => (int) self::post('uni', (string) Universe::getEmulated()), ':n' => $name, ':id' => ctype_digit($name) ? $name : '0', ':n2' => $name,
        ]) ?: [];
        if ($user === [] || (int) $user['is_bot'] === 1 || $this->isFixed($user))
        {
            $this->done($LNG[$user !== [] && $this->isFixed($user) ? 'pa_err_fixed' : 'pa_err_player'], self::LIST_URL, false);
        }
        $this->setRank($user, max(AUTH_MOD, min(AUTH_ADM, (int) self::post('level', '1'))));
        $this->done($LNG['pa_saved'], self::LIST_URL.'&mode=view&id='.$user['id']);
    }

    private function setRank(array $user, int $level): void
    {
        global $LNG;
        Database::get()->update('UPDATE %%USERS%% SET authlevel = :l WHERE id = :id;', [':l' => $level, ':id' => $user['id']]);
        PlayerAdmin::log(1, (int) $user['id'], ['rank' => $LNG['rank_'.$user['authlevel']]], ['rank' => $LNG['rank_'.$level]]);
    }

    public function save(): void
    {
        global $LNG;
        $user = $this->member(true);
        $labels = [];
        foreach ($this->rights() as $group)
        {
            $labels += $group['rights'];
        }
        $sent = is_array($_POST['r'] ?? null) ? array_keys($_POST['r']) : [];
        $rights = array_values(array_intersect(array_keys($labels), $sent));
        Database::get()->update('UPDATE %%USERS%% SET rights = :r WHERE id = :id;', [':r' => serialize(array_fill_keys($rights, 1)), ':id' => $user['id']]);
        $names = static fn (array $keys): string => implode(', ', array_intersect_key($labels, array_flip($keys)));
        PlayerAdmin::log(1, (int) $user['id'], ['rights' => $names(self::stored($user))], ['rights' => $names($rights)]);
        $level = (int) self::post('level', (string) $user['authlevel']);
        if ($level !== (int) $user['authlevel'] && in_array($level, [AUTH_MOD, AUTH_OPS, AUTH_ADM], true))
        {
            $this->setRank($user, $level);
        }
        $this->done($LNG['pa_saved'], self::LIST_URL.'&mode=view&id='.$user['id']);
    }

    /** Back to an ordinary player */
    public function remove(): void
    {
        global $LNG;
        $user = $this->member(true);
        Database::get()->update('UPDATE %%USERS%% SET rights = :r WHERE id = :id;', [':r' => serialize([]), ':id' => $user['id']]);
        $this->setRank($user, AUTH_USR);
        $this->done($LNG['pa_saved'], self::LIST_URL);
    }
}
