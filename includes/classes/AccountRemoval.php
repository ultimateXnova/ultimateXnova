<?php

/**
 *  ultimateXnova
 *
 * Deletion that a player asked for in the settings, carried out by the daily job. Some days after the
 * last visit (del_user_manually) everything personal goes: name, e-mail, password, addresses, messages,
 * notes, sign-ins. The planets stay in the game for good, without a name and without a way in.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class AccountRemoval
{
    public static function graceDays(): int
    {
        return max(1, (int) Config::get(ROOT_UNI)->del_user_manually);
    }

    /** When an account that asks for deletion now is due, if the player does not come back */
    public static function due(): int
    {
        return TIMESTAMP + self::graceDays() * 86400;
    }

    public static function run(): void
    {
        $db = Database::get();
        $limit = TIMESTAMP - self::graceDays() * 86400;
        // whoever still plays, in any universe, keeps the account until the visits stop
        $rows = $db->select("SELECT u.id FROM %%USERS%% u WHERE u.is_bot = 0 AND u.authlevel = 0 AND u.password <> '' AND u.delete_mode > 0
            AND u.delete_mode < :a AND u.onlinetime < :b
            AND NOT EXISTS (SELECT 1 FROM %%USERS%% o WHERE o.account_id = u.account_id AND u.account_id > 0
                AND (o.onlinetime >= :c OR o.delete_mode = 0 OR o.delete_mode >= :d OR o.authlevel > 0));",
            [':a' => $limit, ':b' => $limit, ':c' => $limit, ':d' => $limit]);
        // a guest who has not been here for as long cannot come back in: the key of the device has run out
        $days = max(self::graceDays(), RememberMe::DAYS + 1) * 86400;
        $guests = $db->select('SELECT u.id FROM %%USERS%% u INNER JOIN %%ACCOUNTS%% a ON a.id = u.account_id WHERE a.guest = 1 AND u.authlevel = 0 AND u.is_bot = 0
            AND NOT EXISTS (SELECT 1 FROM %%USERS%% o WHERE o.account_id = a.id AND o.onlinetime >= :t);', [':t' => TIMESTAMP - $days]);
        foreach (array_merge($rows, $guests) as $row)
        {
            self::safely(static fn () => self::anonymise((int) $row['id']), (int) $row['id']);
        }
    }

    /** One account that fails must not stop the others */
    private static function safely(callable $step, int $id): void
    {
        try
        {
            $step();
        }
        catch (Throwable $e)
        {
            error_log('Account removal of player '.$id.': '.$e->getMessage());
        }
    }

    /** Empties the player in one universe; the last one takes the account itself with it */
    public static function anonymise(int $id): void
    {
        $db = Database::get();
        $user = $db->selectSingle('SELECT id, username, email, universe, account_id, ally_id FROM %%USERS%% WHERE id = :id;', [':id' => $id]);
        if (empty($user) || $id === (int) ROOT_USER)
        {
            return;
        }
        $LNG = new Language((string) Config::get((int) $user['universe'])->lang);
        $LNG->includeData(['INGAME']);
        $name = mb_substr(sprintf($LNG['ar_name'], $id), 0, 32);
        $old = (string) $user['username'];
        $me = [':id' => $id];

        PlayerUtil::leaveAlliance($id);

        // sent and received messages, notes, friends, support requests
        $db->delete('DELETE FROM %%MESSAGES%% WHERE message_owner = :id OR (message_sender = :id2 AND message_type = 1);', [':id' => $id, ':id2' => $id]);
        $db->update('UPDATE %%MESSAGES%% SET message_from = :n WHERE message_sender = :id;', [':n' => $name] + $me);
        $db->delete('DELETE FROM %%NOTES%% WHERE owner = :id;', $me);
        $db->delete('DELETE FROM %%BUDDY%% WHERE owner = :id OR sender = :id2;', [':id' => $id, ':id2' => $id]);
        $db->delete('DELETE FROM %%ALLIANCE_REQUEST%% WHERE user_id = :id;', $me);
        $db->delete('DELETE FROM %%TICKETS_ANSWER%% WHERE ticket_id IN (SELECT ticket_id FROM %%TICKETS%% WHERE owner_id = :id);', $me);
        $db->delete('DELETE FROM %%TICKETS%% WHERE owner_id = :id;', $me);
        $db->delete('DELETE FROM %%CHAT_GROUP_MEMBER%% WHERE user_id = :id;', $me);

        // every way in
        foreach (['SESSION' => 'userID', 'REMEMBER_ME' => 'user_id', 'LOGIN_TOKENS' => 'user_id', 'LOSTPASSWORD' => 'user_id', 'MULTI' => 'user_id'] as $table => $column)
        {
            $db->delete('DELETE FROM %%'.$table.'%% WHERE '.$column.' = :id;', $me);
        }

        require_once 'includes/classes/PushService.php';
        PushService::forget($id);
        require_once 'includes/classes/AppWidgets.php';
        AppWidgets::forget($id);

        // the name in the hall of fame, in battle reports and in the list of bans
        $db->update('UPDATE %%TOPKB_USERS%% SET username = :n WHERE uid = :id AND username <> \'\';', [':n' => $name] + $me);
        foreach ($db->select('SELECT rid, raport FROM %%RW%% WHERE FIND_IN_SET(:id, attacker) OR FIND_IN_SET(:id2, defender);', [':id' => $id, ':id2' => $id]) as $row)
        {
            $report = ReportStore::unpack($row['raport']);
            if (isset($report['players'][$id]['name']))
            {
                $report['players'][$id]['name'] = $name;
                $db->update('UPDATE %%RW%% SET raport = :r WHERE rid = :rid;', [':r' => ReportStore::pack($report), ':rid' => $row['rid']]);
            }
        }
        $db->delete('DELETE FROM %%BANNED%% WHERE who = :w AND universe = :u;', [':w' => $old, ':u' => (int) $user['universe']]);

        // planet names are the player's own words
        $db->update('UPDATE %%PLANETS%% SET name = IF(planet_type = 3, :m, :p) WHERE id_owner = :id;', [':m' => $LNG['fcm_moon'], ':p' => $LNG['fcm_planet']] + $me);

        // chat and other modules clean up their own tables
        Modules::fire('player.anonymised', $id, $name);

        $db->update("UPDATE %%USERS%% SET username = :n, password = '', email = '', email_2 = '', email_verify_key = '', user_lastip = '', ip_at_reg = '',
            user_secret_question_answer = '', twofa_mail = 0, inactive_mail = 1, hof = 0, account_id = 0, delete_mode = 0 WHERE id = :id;", [':n' => $name] + $me);

        $account = (int) $user['account_id'];
        if ($account > 0 && (int) $db->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE account_id = :a;', [':a' => $account], 'c') === 0)
        {
            Modules::fire('account.deleted', $account, (string) $user['email']);
            $db->delete('DELETE FROM %%NEWS_CLOSED%% WHERE account_id = :a;', [':a' => $account]);
            $db->delete('DELETE FROM %%ACCOUNTS%% WHERE id = :a;', [':a' => $account]);
        }
    }
}
