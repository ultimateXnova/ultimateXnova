<?php

/**
 *  ultimateXnova
 *
 * First steps: a short chain of goals for new players, each one pays for the next. The last one waits for the next day.
 * users.first_steps = number of goals that are done, OFF = nothing to show.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class FirstSteps
{
    public const OFF = 255;

    /** hours after the registration until the last goal is reached */
    private const RETURN_HOURS = 18;

    /** pages that show the goal */
    private const PAGES = ['overview', 'buildings', 'research', 'shipyard'];

    /** [element (0 = any ship, -1 = come back), level, reward] */
    private const STEPS = [
        [4, 1, [901 => 150, 902 => 75]],
        [1, 2, [901 => 200, 902 => 100]],
        [2, 2, [901 => 300, 902 => 150]],
        [4, 3, [901 => 400, 902 => 150]],
        [3, 1, [901 => 900, 902 => 300, 903 => 600]],
        [14, 2, [901 => 200, 902 => 400, 903 => 200]],
        [31, 1, [902 => 1000, 903 => 400]],
        [113, 1, [901 => 600, 902 => 300, 903 => 700]],
        [115, 1, [901 => 500, 902 => 300, 903 => 200]],
        [21, 1, [901 => 3000, 902 => 1000]],
        [0, 1, [921 => 250]],
        [-1, 1, [921 => 500]],
    ];

    /** What the bar shows, null = nothing */
    public static function card(array $user, array $planet, string $page): ?array
    {
        global $LNG, $RESOURCE, $RESLIST;

        $n = self::step($user);
        if ($n === null || !in_array($page, self::PAGES, true) || Onboarding::state($user) === Onboarding::CHOOSE)
        {
            return null;
        }
        [$id, $goal, $reward] = self::STEPS[$n];
        $card = [
            'n' => $n + 1, 'of' => count(self::STEPS), 'reward' => [], 'done' => self::reached($n, $user, $planet), 'page' => $page,
            'id' => $id, 'form' => '', 'field' => '', 'left' => 0, 'link' => '', 'image' => '', 'note' => '', 'why' => '',
        ];
        foreach ($reward as $res => $amount)
        {
            $card['reward'][] = ['img' => [901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 921 => 'darkmatter'][$res], 'name' => $LNG['tech'][$res], 'amount' => pretty_number($amount)];
        }
        if ($id === -1)
        {
            $card['title'] = $LNG['fs_tomorrow'];
            $card['icon'] = 'bi-calendar-check';
            $card['note'] = $card['done'] ? '' : sprintf($LNG['fs_from'], _date($LNG['php_tdformat'], self::returnAt($user), $user['timezone']));

            return $card;
        }
        if ($id === 0)
        {
            $card['title'] = $LNG['fs_ship'];
            $card['icon'] = 'bi-rocket-takeoff';
            $card['link'] = $page === 'shipyard' && HTTP::_GP('mode', 'fleet') !== 'defense' ? '' : 'game.php?page=shipyard&mode=fleet';

            return $card;
        }
        $tech = in_array($id, $RESLIST['tech'], true);
        $card['title'] = sprintf($LNG['fs_level'], $LNG['tech'][$id], $goal);
        $card['image'] = template::elementImage($id);
        $card['why'] = trim(strip_tags((string) ($LNG['shortDescription'][$id] ?? '')));
        if ($card['done'])
        {
            return $card;
        }
        $queue = $tech ? ($user['b_tech_queue'] ?? '') : ($planet['b_building_id'] ?? '');
        $queue = $queue ? (unserialize($queue, ['allowed_classes' => false]) ?: []) : [];
        foreach ($queue as $row)
        {
            if ((int) $row[0] === $id)
            {
                $card['left'] = max(1, (int) $row[3] - TIMESTAMP);

                return $card;
            }
        }
        if (BuildFunctions::isTechnologieAccessible($user, $planet, $id) && BuildFunctions::isElementBuyable($user, $planet, $id))
        {
            $card['form'] = $tech ? 'research' : 'buildings';
            $card['field'] = $tech ? 'tech' : 'building';
        }
        else
        {
            $card['note'] = $LNG['fs_wait'];
        }

        return $card;
    }

    /** Pays for the goal that is reached; true when something was paid */
    public static function take(array &$user, array &$planet): bool
    {
        global $RESOURCE;

        $n = self::step($user);
        if ($n === null || !self::reached($n, $user, $planet))
        {
            return false;
        }
        $db = Database::get();
        $next = $n + 1 < count(self::STEPS) ? $n + 1 : self::OFF;
        $db->update('UPDATE %%USERS%% SET first_steps = :n WHERE id = :id AND first_steps = :o;', [':n' => $next, ':id' => (int) $user['id'], ':o' => (int) $user['first_steps']]);
        if ((int) $db->rowCount() !== 1)
        {
            return false; // a second tab was faster
        }
        $user['first_steps'] = $next;
        foreach (self::STEPS[$n][2] as $res => $amount)
        {
            $col = $RESOURCE[$res];
            if ($res === 921)
            {
                $db->update('UPDATE %%USERS%% SET `'.$col.'` = `'.$col.'` + :a WHERE id = :id;', [':a' => $amount, ':id' => (int) $user['id']]);
                $user[$col] += $amount;
            }
            else
            {
                $db->update('UPDATE %%PLANETS%% SET `'.$col.'` = `'.$col.'` + :a WHERE id = :id;', [':a' => $amount, ':id' => (int) $planet['id']]);
                $planet[$col] += $amount;
            }
        }

        return true;
    }

    /** Number of goals that are done, null = no first steps (any more); for the story that goes along with them */
    public static function done(array $user): ?int
    {
        return self::step($user);
    }

    /** The day after: the last goal can be fetched */
    public static function back(array $user): bool
    {
        $n = self::step($user);

        return $n !== null && self::STEPS[$n][0] === -1 && TIMESTAMP >= self::returnAt($user);
    }

    /** Is the player still in the first goals? (other notices wait that long) */
    public static function early(array $user): bool
    {
        return (self::step($user) ?? self::OFF) < 3;
    }

    /** number of the goal the player is at; goals that do not exist in this universe are left out */
    private static function step(array $user): ?int
    {
        global $RESLIST;

        $n = (int) ($user['first_steps'] ?? self::OFF);
        if ($n === self::OFF || !(int) (Config::get((int) $user['universe'])->first_steps ?? 0))
        {
            return null;
        }
        while (isset(self::STEPS[$n]) && self::STEPS[$n][0] > 0 && !in_array(self::STEPS[$n][0], $RESLIST['build'], true) && !in_array(self::STEPS[$n][0], $RESLIST['tech'], true))
        {
            $n++;
        }

        return isset(self::STEPS[$n]) ? $n : null;
    }

    private static function returnAt(array $user): int
    {
        return (int) $user['register_time'] + self::RETURN_HOURS * 3600;
    }

    private static function reached(int $n, array $user, array $planet): bool
    {
        global $RESOURCE, $RESLIST;

        [$id, $goal] = self::STEPS[$n];
        if ($id === -1)
        {
            return TIMESTAMP >= self::returnAt($user);
        }
        if ($id === 0)
        {
            foreach ($RESLIST['fleet'] as $ship)
            {
                if ((float) ($planet[$RESOURCE[$ship]] ?? 0) > 0)
                {
                    return true;
                }
            }

            return false;
        }

        return (int) ($user[$RESOURCE[$id]] ?? $planet[$RESOURCE[$id]] ?? 0) >= $goal;
    }
}
