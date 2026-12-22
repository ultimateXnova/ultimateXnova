<?php

/**
 *  ultimateXnova
 *  Messages of all players in the universe
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowMessageListPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();
        $search = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $from = ' FROM %%MESSAGES%% m LEFT JOIN %%USERS%% o ON o.id = m.message_owner LEFT JOIN %%USERS%% s ON s.id = m.message_sender WHERE m.message_universe = :uni';
        $params = [':uni' => Universe::getEmulated()];
        if ($search !== '')
        {
            $from .= " AND CONCAT_WS(' ', o.username, s.username, m.message_from, m.message_subject, m.message_text) LIKE :q";
            $params[':q'] = '%'.addcslashes($search, '%_\\').'%';
        }
        $counts = array_column($db->select('SELECT m.message_type AS t, COUNT(*) AS c'.$from.' GROUP BY m.message_type;', $params), 'c', 't');
        $type = HTTP::_GP('type', 100);
        $type = isset($LNG['mg_type'][$type]) && $type !== 999 ? $type : 100;
        $chips = [['id' => 100, 'label' => $LNG['pa_all'], 'count' => (int) array_sum($counts)]];
        foreach ($LNG['mg_type'] as $id => $label)
        {
            if ($id !== 100 && $id !== 999 && (isset($counts[$id]) || $id === $type))
            {
                $chips[] = ['id' => $id, 'label' => $label, 'count' => (int) ($counts[$id] ?? 0)];
            }
        }
        $total = $type === 100 ? (int) array_sum($counts) : (int) ($counts[$type] ?? 0);
        $pages = max(1, (int) ceil($total / PlayerAdmin::PER_PAGE));
        $page = min(max(1, HTTP::_GP('p', 1)), $pages);
        $rows = [];
        foreach ($db->select('SELECT m.*, o.username AS owner_name, s.username AS sender_name'.$from.($type === 100 ? '' : ' AND m.message_type = '.$type)
            .' ORDER BY m.message_time DESC, m.message_id DESC LIMIT '.(($page - 1) * PlayerAdmin::PER_PAGE).', '.PlayerAdmin::PER_PAGE.';', $params) as $row)
        {
            // reports hold HTML of the game; only the text is of interest here
            $plain = static fn ($html): string => trim(preg_replace('/\s*\n\s*/', "\n", html_entity_decode(strip_tags(preg_replace('~<(br|/tr|/div|/p|/li)\b[^>]*>~i', "\n", (string) $html)), ENT_QUOTES, 'UTF-8')));
            $rows[] = [
                'id' => (int) $row['message_id'], 'from' => self::esc($row['sender_name'] ?? $plain($row['message_from'])), 'from_id' => $row['sender_name'] === null ? 0 : (int) $row['message_sender'],
                'to' => self::esc($row['owner_name'] ?? '–'), 'to_id' => (int) $row['message_owner'], 'subject' => htmlspecialchars($plain($row['message_subject']), ENT_QUOTES, 'UTF-8') ?: '–',
                'text' => htmlspecialchars($plain($row['message_text']), ENT_QUOTES, 'UTF-8'), 'type' => $LNG['mg_type'][(int) $row['message_type']] ?? '', 'deleted' => $row['message_deleted'] !== null,
                'unread' => (int) $row['message_unread'] === 1, 'time' => $this->when($row['message_time']), 'ago' => $this->ago($row['message_time']),
            ];
        }
        $this->assign(['rows' => $rows, 'chips' => $chips, 'type' => $type, 'q' => self::esc($search), 'total' => sprintf($LNG['pa_total'], pretty_number($total)), 'may_players' => allowedTo('ShowPlayersPage'),
            'pager' => self::pager(['page' => 'messagelist', 'type' => $type, 'q' => $search], $page, $pages)]);
        $this->display('page.messagelist.default.tpl');
    }
}
