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

class ShowMessagesPage extends AbstractGamePage
{
    public static int $require_module = MODULE_MESSAGES;

    protected $returnData;

    public function __construct()
    {
        parent::__construct();
    }

    private function sendData(int $Code, string $Message): void
    {
        $this->returnData['code'] = $Code;
        $this->returnData['mess'] = $Message;
        $this->sendJSON($this->returnData);
    }

    public function deleteMessage(): void
    {
        global $LNG, $USER;

        $db = Database::get();

        $this->initTemplate();

        $this->setWindow('ajax');

        $delMessID = HTTP::_GP('delMessID', 0);

        if (empty($delMessID))
        {
            $this->sendData(0, $LNG['error']);
        }

        $sql = 'DELETE FROM %%MESSAGES%% WHERE message_id = :messID AND message_owner = :userId;';

        $db->delete($sql, [
            ':userId' => $USER['id'],
            ':messID' => $delMessID,
        ]);

        $this->sendData($delMessID, $LNG['mg_deleted']);
    }

    public function action(): void
    {
        global $USER;

        $db = Database::get();

        $MessCategory = HTTP::_GP('messcat', 100);
        $messagePage = HTTP::_GP('page', 1);
        $messageIDs = HTTP::_GP('messageID', []);
        // Keys are the message ids and go into IN (...): only plain numbers
        $clean_ids = [];
        foreach ((array) $messageIDs as $message_key => $message_value)
        {
            if (ctype_digit((string) $message_key) && is_numeric($message_value))
            {
                $clean_ids[(int) $message_key] = (int) $message_value;
            }
        }
        $messageIDs = $clean_ids;

        $redirectUrl = 'game.php?page=messages&category='.$MessCategory.'&side='.$messagePage;

        $action = false;

        if (isset($_POST['submitTop']))
        {
            $action = HTTP::_GP('actionTop', '');
        }
        elseif (isset($_POST['submitBottom']))
        {
            $action = HTTP::_GP('actionBottom', '');
        }
        else
        {
            $this->redirectTo($redirectUrl);
        }

        if ($action == 'deleteunmarked' && empty($messageIDs))
        {
            $action = 'deletetypeall';
        }

        if ($action == 'deletetypeall' && $MessCategory == 100)
        {
            $action = 'deleteall';
        }

        if ($action == 'readtypeall' && $MessCategory == 100)
        {
            $action = 'readall';
        }

        switch ($action)
        {
            case 'readall':
                $sql = "UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_owner = :userID AND message_type NOT IN (0, 3, 15);";
                $db->update($sql, [
                    ':userID' => $USER['id'],
                ]);
                break;
            case 'readtypeall':
                $sql = "UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_owner = :userID AND message_type = :messCategory;";
                $db->update($sql, [
                    ':userID'       => $USER['id'],
                    ':messCategory' => $MessCategory,
                ]);
                break;
            case 'readmarked':
                if (empty($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                $messageIDs = array_filter($messageIDs, 'is_numeric');

                if (empty($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                $sql = 'UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_id IN ('.implode(',', array_keys($messageIDs)).') AND message_owner = :userID;';
                $db->update($sql, [
                    ':userID' => $USER['id'],
                ]);
                break;
            case 'deleteall':
                if (Config::get()->message_delete_behavior == 1)
                {
                    $sql = "UPDATE %%MESSAGES%% SET message_deleted = :timestamp WHERE message_owner = :userID AND message_type NOT IN (0, 3, 15);";
                    $db->update($sql, [
                        ':timestamp' => TIMESTAMP,
                        ':userID'    => $USER['id'],
                    ]);
                }
                else
                {
                    $sql = "DELETE FROM %%MESSAGES%% WHERE message_owner = :userID AND message_type NOT IN (0, 3, 15);";
                    $db->delete($sql, [
                        ':userID' => $USER['id'],
                    ]);
                }
                break;
            case 'deletetypeall':
                if (Config::get()->message_delete_behavior == 1)
                {
                    $sql = "UPDATE %%MESSAGES%% SET message_deleted = :timestamp WHERE message_owner = :userID AND message_type = :messCategory;";
                    $db->update($sql, [
                        ':timestamp'    => TIMESTAMP,
                        ':userID'       => $USER['id'],
                        ':messCategory' => $MessCategory,
                    ]);
                }
                else
                {
                    $sql = "DELETE FROM %%MESSAGES%% WHERE message_owner = :userID AND message_type = :messCategory;";
                    $db->delete($sql, [
                        ':userID'       => $USER['id'],
                        ':messCategory' => $MessCategory,
                    ]);
                }
                break;
            case 'deletemarked':
                if (empty($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                $messageIDs = array_filter($messageIDs, 'is_numeric');

                if (empty($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                if (Config::get()->message_delete_behavior == 1)
                {
                    $sql = 'UPDATE %%MESSAGES%% SET message_deleted = :timestamp WHERE message_id IN (' . implode(',', array_keys($messageIDs)) . ') AND message_owner = :userId;';
                    $db->update($sql, [
                        ':timestamp' => TIMESTAMP,
                        ':userId'    => $USER['id'],
                    ]);
                }
                else
                {
                    $sql = 'DELETE FROM %%MESSAGES%% WHERE message_id IN (' . implode(',', array_keys($messageIDs)) . ') AND message_owner = :userId;';
                    $db->delete($sql, [
                        ':userId' => $USER['id'],
                    ]);
                }
                break;
            case 'deleteunmarked':
                if (empty($messageIDs) || !is_array($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                $messageIDs = array_filter($messageIDs, 'is_numeric');

                if (empty($messageIDs))
                {
                    $this->redirectTo($redirectUrl);
                }

                if (Config::get()->message_delete_behavior == 1)
                {
                    $sql = 'UPDATE %%MESSAGES%% SET message_deleted = :timestamp WHERE message_id NOT IN (' . implode(',', array_keys($messageIDs)) . ') AND message_owner = :userId;';
                    $db->update($sql, [
                        ':timestamp' => TIMESTAMP,
                        ':userId'    => $USER['id'],
                    ]);
                }
                else
                {
                    $sql = 'DELETE FROM %%MESSAGES%% WHERE message_id NOT IN ('.implode(',', array_keys($messageIDs)).') AND message_owner = :userId;';
                    $db->delete($sql, [
                        ':userId' => $USER['id'],
                    ]);
                }
                break;
        }
        $this->redirectTo($redirectUrl);
    }

    public function send(): void
    {
        global $USER, $LNG;
        $receiverID = HTTP::_GP('id', 0);
        $subject = HTTP::_GP('subject', $LNG['mg_no_subject'], true);
        $text = HTTP::_GP('text', '', true);
        $senderName = $USER['username'].' ['.$USER['galaxy'].':'.$USER['system'].':'.$USER['planet'].']';

        $text = makebr($text);

        if (($level = featureLockedLevel($USER, 'messages')) > 0)
        {
            $this->sendJSON(sprintf($LNG['lvl_locked'], $level));
        }

        $session = Session::load();

        if (empty($receiverID) || empty($text) || !isset($session->messageToken) || $session->messageToken != md5($USER['id'].'|'.$receiverID))
        {
            $this->sendJSON($LNG['mg_error']);
        }

        $session->messageToken = null;

        PlayerUtil::sendMessage($receiverID, $USER['id'], $senderName, 1, $subject, $text, TIMESTAMP);
        $this->sendJSON($LNG['mg_message_send']);
    }

    public function write(): void
    {
        global $LNG, $USER;
        $this->setWindow('popup');
        $this->initTemplate();

        $db = Database::get();

        $receiverID = HTTP::_GP('id', 0);
        $Subject = HTTP::_GP('subject', $LNG['mg_no_subject'], true);

        $sql = "SELECT a.galaxy, a.system, a.planet, b.username, b.id_planet, b.settings_blockPM
        FROM %%PLANETS%% as a, %%USERS%% as b WHERE b.id = :receiverId AND a.id = b.id_planet;";

        $receiverRecord = $db->selectSingle($sql, [
            ':receiverId' => $receiverID,
        ]);

        if (!$receiverRecord)
        {
            $this->printMessage($LNG['mg_error']);
        }

        if ($receiverRecord['settings_blockPM'] == 1)
        {
            $this->printMessage($LNG['mg_receiver_block_pm']);
        }

        if (($level = featureLockedLevel($USER, 'messages')) > 0)
        {
            $this->printMessage(sprintf($LNG['lvl_locked'], $level));
        }

        Session::load()->messageToken = md5($USER['id'].'|'.$receiverID);

        $this->assign([
            'subject'     => $Subject,
            'id'          => $receiverID,
            'OwnerRecord' => $receiverRecord,
        ]);

        $this->display('page.messages.write.tpl');
    }

    public function show(): void
    {
        // the messages page is gone: every message is a card in the command centre, players talk in the chat
        $map = [0 => 'spy', 3 => 'battle', 15 => 'expedition', 4 => 'fleet', 5 => 'fleet', 99 => 'build', 1 => 'system', 2 => 'system', 50 => 'system'];
        $this->redirectTo('game.php?page=command&f='.($map[HTTP::_GP('category', -1)] ?? 'all'));
    }

    /** the old messages page, kept for reference; not reachable any more */
    private function legacyShow(): void
    {
        global $LNG, $USER;

        $messageCategory = HTTP::_GP('category', -1);
        $messagePage = HTTP::_GP('side', 1);

        // spy, combat and expedition reports are shown in the command centre
        if (in_array((int) $messageCategory, CommandCenter::TYPES, true)) {
            $this->redirectTo('game.php?page=command');
        }

        $db = Database::get();

        $MessageList = $MessagesID = [];

        $TitleColor = [
            0   => '#FFFF00',
            1   => '#FF6699',
            2   => '#FF3300',
            3   => '#FF9900',
            4   => '#773399',
            5   => '#009933',
            15  => '#6495ed',
            50  => '#666600',
            99  => '#007070',
            100 => '#ABABAB',
            999 => '#CCCCCC',
        ];

        $sql = "SELECT COUNT(*) as state FROM %%MESSAGES%%
        WHERE message_sender = :userID AND message_type != 50;";

        $MessOut = $db->selectSingle($sql, [
            ':userID' => $USER['id'],
        ], 'state');

        $Total = [
            0   => 0,
            1   => 0,
            2   => 0,
            3   => 0,
            4   => 0,
            5   => 0,
            15  => 0,
            50  => 0,
            99  => 0,
            100 => 0,
            999 => 0,
        ];

        $UnRead = [
            0   => 0,
            1   => 0,
            2   => 0,
            3   => 0,
            4   => 0,
            5   => 0,
            15  => 0,
            50  => 0,
            99  => 0,
            100 => 0,
            999 => 0,
        ];

        $sql = "SELECT message_type, SUM(message_unread) as message_unread, COUNT(*) as count FROM %%MESSAGES%%
        WHERE message_owner = :userID AND message_deleted IS NULL GROUP BY message_type;";

        $CategoryResult = $db->select($sql, [
            ':userID' => $USER['id'],
        ]);

        foreach ($CategoryResult as $CategoryRow)
        {
            $UnRead[$CategoryRow['message_type']] = $CategoryRow['message_unread'];
            $Total[$CategoryRow['message_type']] = $CategoryRow['count'];
        }

        foreach (CommandCenter::TYPES as $report_type) {
            unset($TitleColor[$report_type], $UnRead[$report_type], $Total[$report_type]);
        }

        $UnRead[100] = array_sum($UnRead);
        $Total[100] = array_sum($Total);

        $Total[999] = $MessOut;

        $CategoryList = [];

        foreach ($TitleColor as $CategoryID => $CategoryColor)
        {
            $CategoryList[$CategoryID] = [
                'color'  => $CategoryColor,
                'unread' => $UnRead[$CategoryID],
                'total'  => $Total[$CategoryID],
            ];
        }

        if ($messageCategory == 999)
        {

            $sql = "SELECT COUNT(*) as state FROM %%MESSAGES%%
        WHERE message_sender = :userId AND message_type != 50 AND message_deleted IS NULL;";

            $MessageCount = $db->selectSingle($sql, [
                ':userId' => $USER['id'],
            ], 'state');

            $maxPage = max(1, ceil($MessageCount / MESSAGES_PER_PAGE));
            $messagePage = max(1, min($messagePage, $maxPage));

            $sql = "SELECT message_id, message_time, CONCAT(username, ' [',galaxy, ':', `system`, ':', planet,']')
        as message_from, message_subject, message_sender, message_type, message_unread, message_text
  			FROM %%MESSAGES%% INNER JOIN %%USERS%% ON id = message_owner
  			WHERE message_sender = :userId AND message_type != 50 AND message_deleted IS NULL
  			ORDER BY message_time DESC
			  LIMIT :offset, :limit;";

            $MessageResult = $db->select($sql, [
                ':userId' => $USER['id'],
                ':offset' => (($messagePage - 1) * MESSAGES_PER_PAGE),
                ':limit'  => MESSAGES_PER_PAGE,
            ]);

        }
        else
        {
            if ($messageCategory == 100)
            {
                $sql = "SELECT COUNT(*) as state FROM %%MESSAGES%%
          WHERE message_owner = :userId AND message_deleted IS NULL AND message_type NOT IN (0, 3, 15);";

                $MessageCount = $db->selectSingle($sql, [
                    ':userId' => $USER['id'],
                ], 'state');

                $maxPage = max(1, ceil($MessageCount / MESSAGES_PER_PAGE));
                $messagePage = max(1, min($messagePage, $maxPage));

                $sql = "SELECT message_id, message_time, message_from, message_subject, message_sender, message_type, message_unread, message_text
                  FROM %%MESSAGES%%
                  WHERE message_owner = :userId AND message_deleted IS NULL AND message_type NOT IN (0, 3, 15)
                  ORDER BY message_time DESC
                  LIMIT :offset, :limit";

                $MessageResult = $db->select($sql, [
                    ':userId' => $USER['id'],
                    ':offset' => (($messagePage - 1) * MESSAGES_PER_PAGE),
                    ':limit'  => MESSAGES_PER_PAGE,
                ]);
            }
            else
            {
                $sql = "SELECT COUNT(*) as state FROM %%MESSAGES%%
        WHERE message_owner = :userId AND message_type = :messageCategory AND message_deleted IS NULL;";

                $MessageCount = $db->selectSingle($sql, [
                    ':userId'          => $USER['id'],
                    ':messageCategory' => $messageCategory,
                ], 'state');

                $sql = "SELECT message_id, message_time, message_from, message_subject, message_sender, message_type, message_unread, message_text
                FROM %%MESSAGES%%
                WHERE message_owner = :userId AND message_type = :messageCategory AND message_deleted IS NULL
                ORDER BY message_time DESC
                LIMIT :offset, :limit";

                $maxPage = max(1, ceil($MessageCount / MESSAGES_PER_PAGE));
                $messagePage = max(1, min($messagePage, $maxPage));

                $MessageResult = $db->select($sql, [
                    ':userId'          => $USER['id'],
                    ':messageCategory' => $messageCategory,
                    ':offset'          => (($messagePage - 1) * MESSAGES_PER_PAGE),
                    ':limit'           => MESSAGES_PER_PAGE,
                ]);
            }
        }

        // battle reports get a button for the 3D replay (premium module views3d), also in older messages
        $replay = isset(Modules::views()['battle_replay']);

        foreach ($MessageResult as $MessageRow)
        {
            $MessagesID[] = $MessageRow['message_id'];
            // reports from the old game point to a page that no longer exists
            $MessageRow['message_text'] = preg_replace('/game\.php\?page=raport&(?:amp;)?raport=([a-f0-9]{32})/', 'report.php?page=report&amp;id=$1', (string) $MessageRow['message_text']);
            if ($replay && (int) $MessageRow['message_type'] === 3
                && preg_match('/(?:page=raport&(?:amp;)?raport|page=report&(?:amp;)?id)=([a-f0-9]{32})/', (string) $MessageRow['message_text'], $m))
            {
                $MessageRow['message_text'] .= '<a class="ng-br-msg" href="report.php?page=report&amp;mode=replay&amp;id='.$m[1].'" target="_blank" rel="noopener"><i class="bi bi-play-circle-fill"></i> '.$LNG['br_open'].'</a>';
            }

            $MessageList[] = [
                'id'      => $MessageRow['message_id'],
                'time'    => _date($LNG['php_tdformat'], $MessageRow['message_time'], $USER['timezone']),
                'from'    => $MessageRow['message_from'],
                'subject' => $MessageRow['message_subject'],
                'sender'  => $MessageRow['message_sender'],
                'type'    => $MessageRow['message_type'],
                'unread'  => $MessageRow['message_unread'],
                'text'    => $MessageRow['message_text'],
            ];
        }

        if (!empty($MessagesID) && $messageCategory != 999)
        {
            $sql = 'UPDATE %%MESSAGES%% SET message_unread = 0 WHERE message_id IN ('.implode(',', $MessagesID).') AND message_owner = :userID;';
            $db->update($sql, [
                ':userID' => $USER['id'],
            ]);
        }

        $this->tpl_obj->loadscript('message.js');
        $this->assign([
            'MessID'       => $messageCategory,
            'MessageCount' => $MessageCount,
            'MessageList'  => $MessageList,
            'CategoryList' => $CategoryList,
            'ngMsgIco'     => [0 => 'eye', 1 => 'person', 2 => 'people', 3 => 'bullseye', 4 => 'gear', 5 => 'box-seam', 15 => 'rocket-takeoff', 50 => 'controller', 99 => 'cone-striped', 100 => 'inboxes', 999 => 'send'],
            'messagePage'  => $messagePage,
            'maxPage'      => $maxPage,
        ]);

        $this->display('page.messages.default.tpl');
    }
}
