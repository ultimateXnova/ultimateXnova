<?php

/**
 *  ultimateXnova
 *  Alliances: list with search, and one page per alliance with its data and members.
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowAlliancesPage extends AbstractAdminPage
{
    private const LIST_URL = 'admin.php?page=alliances';

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $sorts = ['name' => ['a.ally_name', 'ASC'], 'points' => ['s.total_points', 'DESC'], 'members' => ['members', 'DESC'], 'founded' => ['a.ally_register_time', 'DESC']];
        $sort = HTTP::_GP('sort', 'points');
        $sort = isset($sorts[$sort]) ? $sort : 'points';
        $dir = strtoupper(HTTP::_GP('dir', $sorts[$sort][1])) === 'ASC' ? 'ASC' : 'DESC';
        $search = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $params = [':u' => Universe::getEmulated()];
        $where = 'a.ally_universe = :u';
        if ($search !== '')
        {
            $where .= " AND CONCAT_WS(' ', a.ally_name, a.ally_tag, o.username) LIKE :q";
            $params[':q'] = '%'.addcslashes($search, '%_\\').'%';
        }
        $db = Database::get();
        $from = ' FROM %%ALLIANCE%% a LEFT JOIN %%USERS%% o ON o.id = a.ally_owner LEFT JOIN %%ALLIANCE_POINTS%% s ON s.id_owner = a.id WHERE '.$where;
        $total = (int) $db->selectSingle('SELECT COUNT(*) AS c'.$from.';', $params, 'c');
        $pages = max(1, (int) ceil($total / PlayerAdmin::PER_PAGE));
        $page = min(max(1, HTTP::_GP('p', 1)), $pages);
        $rows = [];
        foreach ($db->select('SELECT a.id, a.ally_name, a.ally_tag, a.ally_owner, a.ally_register_time, o.username, s.total_points, s.total_rank,
            (SELECT COUNT(*) FROM %%USERS%% m WHERE m.ally_id = a.id) AS members'.$from.' ORDER BY '.$sorts[$sort][0].' '.$dir.', a.id LIMIT '.(($page - 1) * PlayerAdmin::PER_PAGE).', '.PlayerAdmin::PER_PAGE.';', $params) as $row)
        {
            $rows[] = ['id' => (int) $row['id'], 'name' => self::esc($row['ally_name']), 'tag' => self::esc($row['ally_tag']), 'owner_id' => (int) $row['ally_owner'], 'owner' => self::esc($row['username'] ?? ''),
                'points' => pretty_number((float) $row['total_points']), 'rank' => (int) $row['total_rank'], 'members' => (int) $row['members'], 'founded' => $this->when($row['ally_register_time'])];
        }
        $query = ['page' => 'alliances', 'q' => $search];
        $this->assign([
            'rows' => $rows, 'q' => self::esc($search), 'total' => sprintf($LNG['pa_total'], pretty_number($total)),
            'heads' => self::heads(['name' => $LNG['pa_alliance'], 'points' => $LNG['pa_points'], 'members' => $LNG['pa_members'], 'owner' => $LNG['pa_log_owner'], 'founded' => $LNG['pa_founded']],
                $query, $sort, $dir, array_map(static fn (array $s): string => $s[1], $sorts)),
            'pager' => self::pager($query + ['sort' => $sort, 'dir' => $dir], $page, $pages),
        ]);
        $this->display('page.alliances.list.tpl');
    }

    private function alliance(bool $write): array
    {
        global $LNG;
        if ($write)
        {
            self::requirePost();
        }
        $alliance = Database::get()->selectSingle('SELECT a.*, s.total_points, s.total_rank FROM %%ALLIANCE%% a LEFT JOIN %%ALLIANCE_POINTS%% s ON s.id_owner = a.id WHERE a.id = :id AND a.ally_universe = :u;', [
            ':id' => HTTP::_GP('id', 0), ':u' => Universe::getEmulated(),
        ]) ?: [];
        if ($alliance === [])
        {
            $this->done($LNG['pa_err_alliance'], self::LIST_URL, false);
        }
        if ($write && !allowedTo('alliances_edit'))
        {
            $this->done($LNG['pa_no_right'], self::LIST_URL.'&mode=view&id='.$alliance['id'], false);
        }

        return $alliance;
    }

    private static function members(int $ally_id): array
    {
        return Database::get()->select('SELECT u.id, u.username, u.onlinetime, u.ally_register_time, u.authlevel, r.rank_name, s.total_points FROM %%USERS%% u
            LEFT JOIN %%ALLIANCE_RANK%% r ON r.rank_id = u.ally_rank_id AND r.alliance_id = u.ally_id LEFT JOIN %%USER_POINTS%% s ON s.id_owner = u.id
            WHERE u.ally_id = :id ORDER BY s.total_points DESC, u.username;', [':id' => $ally_id]);
    }

    public function view(): void
    {
        $alliance = $this->alliance(false);
        $owner = (int) $alliance['ally_owner'];
        $members = [];
        $leaders = [];
        foreach (self::members((int) $alliance['id']) as $row)
        {
            $leaders[(int) $row['id']] = self::esc($row['username']);
            $members[] = ['id' => (int) $row['id'], 'name' => self::esc($row['username']), 'owner' => (int) $row['id'] === $owner, 'rank' => self::esc($row['rank_name'] ?? ''), 'points' => pretty_number((float) $row['total_points']),
                'since' => $this->when($row['ally_register_time']), 'ago' => $this->ago($row['onlinetime']), 'state' => (int) $row['onlinetime'] >= TIMESTAMP - 900 ? 'is-on' : ((int) $row['onlinetime'] >= TIMESTAMP - INACTIVE ? 'is-away' : 'is-off')];
        }
        $this->assign([
            'ally' => ['id' => (int) $alliance['id'], 'name' => self::esc($alliance['ally_name']), 'tag' => self::esc($alliance['ally_tag']), 'web' => self::esc($alliance['ally_web']), 'owner' => $owner,
                'about' => self::esc($alliance['ally_description']), 'text' => self::esc($alliance['ally_text']), 'request' => self::esc($alliance['ally_request']), 'closed' => (int) $alliance['ally_request_notallow'] === 1,
                'points' => pretty_number((float) $alliance['total_points']), 'rank' => (int) $alliance['total_rank'], 'founded' => $this->when($alliance['ally_register_time'])],
            'members' => $members, 'leaders' => $leaders, 'may_edit' => allowedTo('alliances_edit'), 'may_players' => self::mayOpen('ShowPlayersPage'),
        ]);
        $this->display('page.alliances.view.tpl');
    }

    private function back(array $alliance, string $error = ''): void
    {
        global $LNG;
        $this->done($error === '' ? $LNG['pa_saved'] : $LNG[$error], self::LIST_URL.'&mode=view&id='.$alliance['id'], $error === '');
    }

    public function save(): void
    {
        $alliance = $this->alliance(true);
        $db = Database::get();
        $name = HTTP::_GP('name', '', true);
        $tag = HTTP::_GP('tag', '', true);
        $owner = HTTP::_GP('owner', 0);
        if ($name === '' || $tag === '')
        {
            $this->back($alliance, 'pa_err_name');
        }
        if ((int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%ALLIANCE%% WHERE ally_universe = :u AND id <> :id AND (ally_name = :n OR ally_tag = :t);', [
            ':u' => $alliance['ally_universe'], ':id' => $alliance['id'], ':n' => $name, ':t' => $tag,
        ], 'c') > 0)
        {
            $this->back($alliance, 'pa_err_name_taken');
        }
        $web = HTTP::_GP('web', '');
        $new = [
            'ally_name' => mb_substr($name, 0, 50), 'ally_tag' => mb_substr($tag, 0, 20), 'ally_web' => preg_match('#^https?://#i', $web) ? $web : '',
            'ally_description' => HTTP::_GP('about', '', true), 'ally_text' => HTTP::_GP('text', '', true), 'ally_request' => mb_substr(HTTP::_GP('request', '', true), 0, 1000),
            'ally_request_notallow' => HTTP::_GP('closed', 0) === 1 ? 1 : 0,
        ];
        $db->update('UPDATE %%ALLIANCE%% SET ally_name = :n, ally_tag = :t, ally_web = :w, ally_description = :d, ally_text = :x, ally_request = :r, ally_request_notallow = :c WHERE id = :id;', [
            ':n' => $new['ally_name'], ':t' => $new['ally_tag'], ':w' => $new['ally_web'], ':d' => $new['ally_description'], ':x' => $new['ally_text'], ':r' => $new['ally_request'], ':c' => $new['ally_request_notallow'], ':id' => $alliance['id'],
        ]);
        PlayerAdmin::log(6, (int) $alliance['id'], $alliance, $new);

        $names = array_column(self::members((int) $alliance['id']), 'username', 'id');
        if ($owner !== (int) $alliance['ally_owner'] && isset($names[$owner]))
        {
            // the former leader takes over the rank of the new one
            $rank = (int) $db->selectSingle('SELECT ally_rank_id FROM %%USERS%% WHERE id = :id;', [':id' => $owner], 'ally_rank_id');
            $db->update('UPDATE %%USERS%% SET ally_rank_id = :r WHERE id = :id;', [':r' => $rank, ':id' => $alliance['ally_owner']]);
            $db->update('UPDATE %%USERS%% SET ally_rank_id = 0 WHERE id = :id;', [':id' => $owner]);
            $db->update('UPDATE %%ALLIANCE%% SET ally_owner = :o WHERE id = :id;', [':o' => $owner, ':id' => $alliance['id']]);
            PlayerAdmin::log(6, (int) $alliance['id'], ['owner' => $names[$alliance['ally_owner']] ?? ''], ['owner' => $names[$owner]]);
        }
        $this->back($alliance);
    }

    public function addMember(): void
    {
        $alliance = $this->alliance(true);
        $db = Database::get();
        $name = self::post('player');
        $player = $db->selectSingle('SELECT id, username, ally_id FROM %%USERS%% WHERE universe = :u AND (username = :n OR id = :id) ORDER BY username = :n2 DESC LIMIT 1;', [
            ':u' => $alliance['ally_universe'], ':n' => $name, ':id' => ctype_digit($name) ? $name : '0', ':n2' => $name,
        ]) ?: [];
        if ($player === [])
        {
            $this->back($alliance, 'pa_err_player');
        }
        if ((int) $player['ally_id'] > 0)
        {
            $this->back($alliance, 'pa_err_has_alliance');
        }
        $db->update('UPDATE %%USERS%% SET ally_id = :a, ally_rank_id = 0, ally_register_time = :t WHERE id = :id;', [':a' => $alliance['id'], ':t' => TIMESTAMP, ':id' => $player['id']]);
        $db->update('UPDATE %%USER_POINTS%% SET id_ally = :a WHERE id_owner = :id;', [':a' => $alliance['id'], ':id' => $player['id']]);
        $db->delete('DELETE FROM %%ALLIANCE_REQUEST%% WHERE user_id = :id;', [':id' => $player['id']]);
        $this->countMembers((int) $alliance['id']);
        PlayerAdmin::log(6, (int) $alliance['id'], ['member' => ''], ['member' => $player['username']]);
        $this->back($alliance);
    }

    public function kick(): void
    {
        $alliance = $this->alliance(true);
        $db = Database::get();
        $user_id = (int) self::post('user', '0');
        $names = array_column(self::members((int) $alliance['id']), 'username', 'id');
        if (!isset($names[$user_id]) || $user_id === (int) $alliance['ally_owner'])
        {
            $this->back($alliance, 'pa_err_player');
        }
        $db->update('UPDATE %%USERS%% SET ally_id = 0, ally_register_time = 0, ally_rank_id = 0 WHERE id = :id;', [':id' => $user_id]);
        $db->update('UPDATE %%USER_POINTS%% SET id_ally = 0 WHERE id_owner = :id;', [':id' => $user_id]);
        $this->countMembers((int) $alliance['id']);
        PlayerAdmin::log(6, (int) $alliance['id'], ['member' => $names[$user_id]], ['member' => '']);
        $this->back($alliance);
    }

    private function countMembers(int $id): void
    {
        Database::get()->update('UPDATE %%ALLIANCE%% SET ally_members = (SELECT COUNT(*) FROM %%USERS%% WHERE ally_id = :a) WHERE id = :id;', [':a' => $id, ':id' => $id]);
    }

    public function delete(): void
    {
        global $LNG;
        $alliance = $this->alliance(true);
        $id = (int) $alliance['id'];
        if (HTTP::_GP('confirm', '', true) !== $alliance['ally_tag'])
        {
            $this->back($alliance, 'pa_err_confirm');
        }
        $db = Database::get();
        $db->update('UPDATE %%USERS%% SET ally_id = 0, ally_register_time = 0, ally_rank_id = 0 WHERE ally_id = :id;', [':id' => $id]);
        $db->update('UPDATE %%USER_POINTS%% SET id_ally = 0 WHERE id_ally = :id;', [':id' => $id]);
        $db->delete('DELETE FROM %%ALLIANCE_POINTS%% WHERE id_owner = :id;', [':id' => $id]);
        $db->delete('DELETE FROM %%ALLIANCE_REQUEST%% WHERE alliance_id = :id;', [':id' => $id]);
        $db->delete('DELETE FROM %%ALLIANCE_RANK%% WHERE alliance_id = :id;', [':id' => $id]);
        $db->delete('DELETE FROM %%DIPLO%% WHERE owner_1 = :id OR owner_2 = :id2;', [':id' => $id, ':id2' => $id]);
        $db->delete('DELETE FROM %%ALLIANCE%% WHERE id = :id;', [':id' => $id]);
        Modules::fire('alliance.deleted', $id);
        PlayerAdmin::log(6, $id, ['ally_name' => $alliance['ally_name']], ['ally_name' => '—']);
        $this->done(sprintf($LNG['pa_deleted'], self::esc($alliance['ally_name'])), self::LIST_URL);
    }
}
