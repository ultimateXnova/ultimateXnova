<?php

/**
 *  ultimateXnova
 *  Support tickets: list, conversation, answer
 */

require_once 'includes/classes/PlayerAdmin.php';
require_once 'includes/classes/SupportTickets.php';

class ShowSupportPage extends AbstractAdminPage
{
    /** filter => [text, colour, condition] */
    private const STATES = [0 => ['ti_status_open', 'is-warn'], 1 => ['ti_status_answer', 'is-info'], 2 => ['ti_status_closed', 'is-muted']];

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();
        $filters = ['open' => [$LNG['ti_status_open'], 't.status = 0 AND t.category_id <> 99'], 'answered' => [$LNG['ti_status_answer'], 't.status = 1 AND t.category_id <> 99'],
            'errors' => [$LNG['pa_f_errors'], 't.status < 2 AND t.category_id = 99'], 'closed' => [$LNG['ti_status_closed'], 't.status = 2'], 'all' => [$LNG['pa_all'], '1 = 1']];
        $search = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $from = ' FROM %%TICKETS%% t LEFT JOIN %%USERS%% u ON u.id = t.owner_id WHERE t.universe = :uni';
        $params = [':uni' => Universe::getEmulated()];
        if ($search !== '')
        {
            $from .= " AND CONCAT_WS(' ', CONCAT('#', t.ticket_id), u.username, t.subject) LIKE :q";
            $params[':q'] = '%'.addcslashes($search, '%_\\').'%';
        }
        $counts = $db->selectSingle('SELECT '.implode(', ', array_map(static fn (string $k, array $f): string => 'COALESCE(SUM('.$f[1].'), 0) AS `'.$k.'`', array_keys($filters), $filters)).$from.';', $params);
        $filter = HTTP::_GP('f', '');
        $filter = isset($filters[$filter]) ? $filter : 'open';
        $total = (int) $counts[$filter];
        $pages = max(1, (int) ceil($total / PlayerAdmin::PER_PAGE));
        $page = min(max(1, HTTP::_GP('p', 1)), $pages);
        $categories = (new SupportTickets())->getCategoryList(true);
        $rows = [];
        foreach ($db->select('SELECT t.*, u.username, (SELECT COUNT(*) FROM %%TICKETS_ANSWER%% a WHERE a.ticket_id = t.ticket_id) AS n, (SELECT MAX(a.time) FROM %%TICKETS_ANSWER%% a WHERE a.ticket_id = t.ticket_id) AS last'
            .$from.' AND '.$filters[$filter][1].' ORDER BY last DESC, t.ticket_id DESC LIMIT '.(($page - 1) * PlayerAdmin::PER_PAGE).', '.PlayerAdmin::PER_PAGE.';', $params) as $row)
        {
            $rows[] = [
                'id' => (int) $row['ticket_id'], 'subject' => self::esc($row['subject']), 'player' => self::esc($row['username'] ?? '–'), 'player_id' => (int) $row['owner_id'], 'answers' => max(0, (int) $row['n'] - 1),
                'category' => self::esc($categories[$row['category_id']] ?? ''), 'state' => $LNG[self::STATES[(int) $row['status']][0] ?? 'ti_status_open'], 'class' => self::STATES[(int) $row['status']][1] ?? '',
                'last' => $this->when($row['last']), 'ago' => $this->ago($row['last']),
            ];
        }
        $chips = [];
        foreach ($filters as $key => [$label])
        {
            $chips[] = ['key' => $key, 'label' => $label, 'count' => (int) $counts[$key]];
        }
        $this->assign(['rows' => $rows, 'chips' => $chips, 'filter' => $filter, 'q' => self::esc($search), 'total' => sprintf($LNG['pa_total'], pretty_number($total)),
            'pager' => self::pager(['page' => 'support', 'f' => $filter, 'q' => $search], $page, $pages)]);
        $this->display('page.ticket.default.tpl');
    }

    private function ticket(int $id): array
    {
        global $LNG;
        $ticket = Database::get()->selectSingle('SELECT t.*, u.username FROM %%TICKETS%% t LEFT JOIN %%USERS%% u ON u.id = t.owner_id WHERE t.ticket_id = :id AND t.universe = :uni;', [':id' => $id, ':uni' => Universe::getEmulated()]);
        if (!$ticket)
        {
            $this->done(sprintf($LNG['ti_not_exist'], $id), 'admin.php?page=support', false);
        }

        return $ticket;
    }

    public function view(): void
    {
        global $LNG;
        $ticket = $this->ticket(HTTP::_GP('id', 0));
        $answers = [];
        foreach (Database::get()->select('SELECT * FROM %%TICKETS_ANSWER%% WHERE ticket_id = :id ORDER BY answer_id;', [':id' => $ticket['ticket_id']]) as $row)
        {
            $answers[] = ['name' => self::esc($row['owner_name']), 'own' => (int) $row['owner_id'] !== (int) $ticket['owner_id'], 'time' => $this->when($row['time']), 'ago' => $this->ago($row['time']), 'text' => BBCode::parse($row['message'])];
        }
        $status = (int) $ticket['status'];
        $this->assign([
            'ticket' => ['id' => (int) $ticket['ticket_id'], 'subject' => self::esc($ticket['subject']), 'player' => self::esc($ticket['username'] ?? '–'), 'player_id' => (int) $ticket['owner_id'],
                'category' => self::esc((new SupportTickets())->getCategoryList(true)[$ticket['category_id']] ?? ''), 'state' => $LNG[self::STATES[$status][0] ?? 'ti_status_open'], 'class' => self::STATES[$status][1] ?? '', 'closed' => $status === 2],
            'answers' => $answers, 'may_players' => allowedTo('ShowPlayersPage'),
        ]);
        $this->display('page.ticket.view.tpl');
    }

    public function send(): void
    {
        global $LNG, $USER;
        self::requirePost();
        $ticket = $this->ticket((int) self::post('id'));
        $id = (int) $ticket['ticket_id'];
        $text = htmlspecialchars(self::post('message'), ENT_QUOTES, 'UTF-8', false);
        $turn = self::post('turn') === '1';
        $url = 'admin.php?page=support&mode=view&id='.$id;
        if ($text === '' && !$turn)
        {
            $this->done($LNG['pa_err_text'], $url, false);
        }
        $service = new SupportTickets();
        $was_closed = (int) $ticket['status'] === 2;
        $status = $turn ? ($was_closed ? 1 : 2) : 1;
        $subject = mb_substr('RE: '.$ticket['subject'], 0, 255);
        $say = static function (string $message) use ($service, $id, $USER, $subject, $status): void {
            $service->createAnswer($id, (int) $USER['id'], $USER['username'], $subject, $message, $status);
        };
        if ($turn && $was_closed)
        {
            $say($LNG['ti_admin_open']);
        }
        if ($text !== '')
        {
            $say($text);
        }
        if ($turn && !$was_closed)
        {
            $say($LNG['ti_admin_close']);
        }
        // error reports are written by the game, nobody waits for an answer
        if ((int) $ticket['category_id'] !== SupportTickets::ERROR_CATEGORY)
        {
            PlayerUtil::sendMessage((int) $ticket['owner_id'], (int) $USER['id'], $USER['username'], 4, sprintf($LNG['sp_answer_message_title'], $id), sprintf($LNG['sp_answer_message'], $id), TIMESTAMP, null, 1, Universe::getEmulated());
        }
        $this->done($LNG['pa_saved'], $status === 2 ? 'admin.php?page=support' : $url);
    }
}
