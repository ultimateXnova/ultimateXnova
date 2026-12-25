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

class ShowTicketPage extends AbstractGamePage
{
    public static int $require_module = MODULE_SUPPORT;

    private object $ticket_obj;

    public function __construct()
    {
        parent::__construct();
        require('includes/classes/SupportTickets.php');
        $this->ticket_obj = new SupportTickets();
    }

    public function show(): void
    {
        global $USER, $LNG;

        $db = Database::get();

        $sql = "SELECT t.*, COUNT(a.ticket_id) as answer
		FROM %%TICKETS%% t
		INNER JOIN %%TICKETS_ANSWER%% a USING (ticket_id)
		WHERE t.owner_id = :user_id AND t.category_id <> ".SupportTickets::ERROR_CATEGORY."
		GROUP BY a.ticket_id ORDER BY t.ticket_id DESC;";

        $ticket_result = $db->select($sql, [
            ':user_id' => $USER['id'],
        ]);

        $ticket_list = [];

        foreach ($ticket_result as $c_ticket)
        {
            $c_ticket['time'] = _date(
                $LNG['php_tdformat'],
                $c_ticket['time'],
                $USER['timezone']
            );

            $ticket_list[$c_ticket['ticket_id']] = $c_ticket;
        }

        // help and support on one page: the FAQ above the own tickets
        $show_faq = isModuleAvailable(MODULE_QUESTIONS);
        if ($show_faq)
        {
            $this->assign(['questions' => Wiki::questions($USER)]);
        }

        $this->assign([
            'ticket_list' => $ticket_list,
            'show_faq'    => $show_faq,
        ]);

        $this->display('page.ticket.default.tpl');
    }

    public function create(): void
    {
        $category_list = $this->ticket_obj->getCategoryList();

        $this->assign([
            'category_list' => $category_list,
        ]);

        $this->display('page.ticket.create.tpl');
    }

    public function send(): void
    {
        global $USER, $LNG;

        $ticket_id = HTTP::_GP('id', 0);
        $category_id = HTTP::_GP('category', 0);
        $message = HTTP::_GP('message', '', true);
        $subject = HTTP::_GP('subject', '', true);

        if (empty($message))
        {
            if (empty($ticket_id))
            {
                $this->redirectTo('game.php?page=ticket&mode=create');
            }
            else
            {
                $this->redirectTo('game.php?page=ticket&mode=view&id='.$ticket_id);
            }
        }

        if (empty($ticket_id))
        {
            if (empty($subject))
            {
                $this->printMessage($LNG['ti_error_no_subject'], [[
                    'label' => $LNG['sys_back'],
                    'url'   => 'javascript:window.history.back()',
                ]]);
            }

            if (!isset($this->ticket_obj->getCategoryList()[$category_id]))
            {
                $this->redirectTo('game.php?page=ticket&mode=create');
            }

            $ticket_id = $this->ticket_obj->createTicket($USER['id'], $category_id, $subject);
        }
        else
        {
            $db = Database::get();

            // only own tickets can be answered, error reports not at all
            $sql = "SELECT status FROM %%TICKETS%% WHERE ticket_id = :ticket_id
            AND owner_id = :owner_id AND category_id <> ".SupportTickets::ERROR_CATEGORY.";";
            $ticket_status = $db->selectSingle($sql, [
                ':ticket_id' => $ticket_id,
                ':owner_id'  => $USER['id'],
            ], 'status');

            if ($ticket_status === false)
            {
                $this->redirectTo('game.php?page=ticket');
            }

            if ($ticket_status == 2)
            {
                $this->printMessage($LNG['ti_error_closed']);
            }
        }

        $this->ticket_obj->createAnswer(
            $ticket_id,
            $USER['id'],
            $USER['username'],
            $subject,
            $message,
            0
        );

        $this->redirectTo('game.php?page=ticket&mode=view&id='.$ticket_id);
    }

    public function view(): void
    {
        global $USER, $LNG;

        require_once 'includes/classes/BBCode.php';

        $db = Database::get();

        $ticket_id = HTTP::_GP('id', 0);

        $sql = "SELECT a.*, t.category_id, t.status 
        FROM %%TICKETS_ANSWER%% a INNER JOIN %%TICKETS%% t USING(ticket_id) 
        WHERE a.ticket_id = :ticket_id AND t.owner_id = :owner_id
        AND t.category_id <> ".SupportTickets::ERROR_CATEGORY." ORDER BY a.answer_id;";

        $answer_result = $db->select($sql, [
            ':ticket_id' => $ticket_id,
            ':owner_id'  => $USER['id'],
        ]);

        $answer_list = [];

        if (empty($answer_result))
        {
            $this->printMessage(sprintf($LNG['ti_not_exist'], $ticket_id), [[
                'label' => $LNG['sys_back'],
                'url'   => 'game.php?page=ticket',
            ]]);
        }

        $ticket_status = 0;

        foreach ($answer_result as $c_answer)
        {
            $c_answer['time'] = _date($LNG['php_tdformat'], $c_answer['time'], $USER['timezone']);
            $c_answer['message'] = BBCode::parse($c_answer['message']);
            $answer_list[$c_answer['answer_id']] = $c_answer;
            if (empty($ticket_status))
            {
                $ticket_status = $c_answer['status'];
            }
        }

        $category_list = $this->ticket_obj->getCategoryList();

        $this->assign([
            'ticket_id'     => $ticket_id,
            'category_list' => $category_list,
            'answer_list'   => $answer_list,
            'status'        => $ticket_status,
        ]);

        $this->display('page.ticket.view.tpl');
    }
}
