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

class SupportTickets
{
    /** Category of automatic error reports, visible to the team only */
    public const ERROR_CATEGORY = 99;

    public function createTicket(
        int $owner_id,
        int $category_id,
        string $subject
    ): int {
        $sql = 'INSERT INTO %%TICKETS%% SET
		owner_id	= :owner_id,
		universe	= :universe,
		category_id	= :category_id,
		subject		= :subject,
		time		= :time;';

        Database::get()->insert($sql, [
            ':owner_id'    => $owner_id,
            ':universe'    => Universe::current(),
            ':category_id' => $category_id,
            ':subject'     => $subject,
            ':time'        => TIMESTAMP,
        ]);

        return Database::get()->lastInsertId();
    }

    public function createAnswer(
        int $ticket_id,
        int $owner_id,
        string $owner_name,
        string $subject,
        string $message,
        int $status
    ): int {
        $sql = 'INSERT INTO %%TICKETS_ANSWER%% SET
		ticket_id	= :ticket_id,
		owner_id	= :owner_id,
		owner_name	= :owner_name,
		subject		= :subject,
		message		= :message,
		time		= :time;';

        Database::get()->insert($sql, [
            ':ticket_id'  => $ticket_id,
            ':owner_id'   => $owner_id,
            ':owner_name' => $owner_name,
            ':subject'    => $subject,
            ':message'    => $message,
            ':time'       => TIMESTAMP,
        ]);

        $answer_id = Database::get()->lastInsertId();

        $sql = 'UPDATE %%TICKETS%% SET status = :status WHERE ticket_id = :ticket_id;';

        Database::get()->update($sql, [
            ':status'    => $status,
            ':ticket_id' => $ticket_id,
        ]);

        return $answer_id;
    }

    public function getCategoryList(bool $with_system = false): array
    {
        $sql = 'SELECT * FROM %%TICKETS_CATEGORY%%'.($with_system ? '' : ' WHERE category_id <> '.self::ERROR_CATEGORY).';';

        $category_result = Database::get()->select($sql);
        $category_list = [];

        foreach ($category_result as $c_row)
        {
            $category_list[$c_row['category_id']] = $c_row['name'];
        }

        return $category_list;
    }

    /**
     * Files an error as a team-only ticket. The same error (type, message, place) is collected
     * in one open ticket: every further occurrence is added as an answer with its own code.
     *
     * @return int the ticket id
     */
    public function logError(
        string $type,
        string $message,
        string $place,
        string $ref,
        string $details,
        int $user_id,
        string $user_name,
        bool $throttle = false
    ): int {
        $db = Database::get();
        $signature = substr(sha1($type.'|'.$message.'|'.$place), 0, 8);
        $prefix = '['.$signature.'] ';

        $ticket_id = (int) $db->selectSingle('SELECT ticket_id FROM %%TICKETS%%
            WHERE category_id = :category AND status < 2 AND subject LIKE :subject
            ORDER BY ticket_id DESC LIMIT 1;', [
            ':category' => self::ERROR_CATEGORY,
            ':subject'  => $prefix.'%',
        ], 'ticket_id');

        if ($ticket_id === 0)
        {
            // ticket texts are stored escaped (like player input) and printed as they are
            $subject = $prefix.$type.': '.$message;
            if (mb_strlen($subject) > 160)
            {
                $subject = mb_substr($subject, 0, 159).'…';
            }
            $subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');

            // the ticket list of the team needs an existing account as owner
            $ticket_id = $this->createTicket($user_id > 0 ? $user_id : ROOT_USER, self::ERROR_CATEGORY, $subject);
        }

        elseif ($throttle)
        {
            // recurring background errors: one entry per 15 minutes is enough
            $last = (int) $db->selectSingle('SELECT MAX(time) AS t FROM %%TICKETS_ANSWER%% WHERE ticket_id = :id;', [
                ':id' => $ticket_id,
            ], 't');
            if ($last > time() - 900)
            {
                return $ticket_id;
            }
        }

        $this->createAnswer(
            $ticket_id,
            $user_id > 0 ? $user_id : ROOT_USER,
            mb_substr($user_name !== '' ? $user_name : 'System', 0, 32),
            $ref,
            htmlspecialchars($details, ENT_QUOTES, 'UTF-8'),
            0
        );

        return $ticket_id;
    }
}
