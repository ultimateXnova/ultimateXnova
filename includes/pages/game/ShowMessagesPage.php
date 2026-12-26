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

    public function __construct()
    {
        parent::__construct();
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
}
