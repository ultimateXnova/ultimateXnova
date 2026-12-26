<?php

/**
 *  ultimateXnova
 *
 * Multiverse: one account for every universe. The account has a game state per universe (a row in
 * users with its planets, research and points); switching only changes which of them is on screen.
 * See Accounts for what is the same everywhere.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Multiverse
{
    public static function enabled(): bool
    {
        return count(Universe::getAvailableUniverses()) > 1 && isModuleAvailable(MODULE_MULTIVERSE, ROOT_UNI);
    }

    /** universe => players of the last seven days, counted once an hour */
    public static function active(): array
    {
        $list = json_decode(ServerStore::get('universe_active'), true);
        if (!is_array($list))
        {
            $list = array_map('intval', array_column(Database::get()->select('SELECT universe, COUNT(*) AS c FROM %%USERS%%
                WHERE is_bot = 0 AND onlinetime > :t GROUP BY universe;', [':t' => TIMESTAMP - 7 * 86400]), 'c', 'universe'));
            ServerStore::set('universe_active', (string) json_encode($list), 3600);
        }

        return $list;
    }

    /** The one of these universes where most people play; the first one if nobody plays anywhere */
    public static function busiest(array $universes): int
    {
        $active = self::active();
        $best = (int) reset($universes);
        foreach ($universes as $uni)
        {
            if (($active[$uni] ?? 0) > ($active[$best] ?? 0))
            {
                $best = (int) $uni;
            }
        }

        return $best;
    }

    /** universe => game state (id, username, universe, bana, onlinetime) of this account */
    public static function accounts(array $user): array
    {
        $account_id = Accounts::ofUser($user);

        return $account_id > 0 ? Accounts::players($account_id) : [(int) $user['universe'] => $user];
    }

    /** Every universe with name, state and whether this account has started there */
    public static function overview(array $user): array
    {
        $accounts = self::accounts($user);
        $list = [];
        foreach (Universe::getAvailableUniverses() as $uni)
        {
            $config = Config::get($uni);
            $list[] = [
                'id'       => (int) $uni,
                'name'     => (string) $config->uni_name,
                'current'  => (int) $uni === (int) $user['universe'],
                'member'   => isset($accounts[$uni]),
                'closed'   => (int) $config->game_disable === 1 && (int) $user['authlevel'] === AUTH_USR,
                'reg_closed' => (int) $config->reg_closed === 1,
                'speed'    => round((float) $config->game_speed / 2500, 1),
                'players'  => (int) Database::get()->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE universe = :u;', [':u' => $uni], 'c'),
            ];
        }

        return $list;
    }

    /** Shows the account's game in $universe from now on; false if it has not started there */
    public static function switchTo(array $user, int $universe): bool
    {
        $accounts = self::accounts($user);
        if (!isset($accounts[$universe]) || (int) $accounts[$universe]['bana'] === 1)
        {
            return false;
        }
        $session = Session::load();
        $session->userId = (int) $accounts[$universe]['id'];
        $session->planetId = 0;
        $session->emulatedUniverse = $universe; // the admin centre opens where the account is playing
        $session->save();

        return true;
    }

    /** Starts the account's game in $universe: a home planet there; returns the id of the game state or 0 */
    public static function join(array $user, int $universe): int
    {
        if (!Universe::exists($universe) || isset(self::accounts($user)[$universe]))
        {
            return 0;
        }
        $config = Config::get($universe);
        if ((int) $config->reg_closed === 1 || (int) $config->game_disable === 1)
        {
            return 0;
        }

        [$user_id] = PlayerUtil::createPlayer($universe, self::freeName($user), (string) $user['password'], (string) $user['email'], (string) $user['lang'],
            account_id: Accounts::ofUser($user));
        return (int) $user_id;
    }

    /** The name of the account; with a number only where another account had it before names were unique */
    private static function freeName(array $user): string
    {
        $username = $name = (string) $user['username'];
        $account_id = Accounts::ofUser($user);
        for ($i = 2; $i < 100 && Accounts::nameTaken($name, $account_id, (int) $user['id']); $i++)
        {
            $name = mb_substr($username, 0, 28).$i;
        }

        return $name;
    }

    /** One password for the whole account */
    public static function setPassword(int $user_id, string $hash): void
    {
        RememberMe::forgetAll($user_id);
        $account_id = Accounts::ofUser(['id' => $user_id]);
        if ($account_id > 0)
        {
            Accounts::setPassword($account_id, $hash);
        }
        else
        {
            Database::get()->update('UPDATE %%USERS%% SET password = :p WHERE id = :id;', [':p' => $hash, ':id' => $user_id]);
        }
    }

    /** URL of game.php; the universe follows from the signed-in player, so the address stays the same everywhere */
    public static function gameUrl(int $universe, string $query = 'page=overview'): string
    {
        return PROTOCOL.HTTP_HOST.HTTP_BASE.'game.php?'.$query;
    }
}
