<?php

/**
 *  ultimateXnova
 *
 * Multiverse: one account, several universes. An account is every (non-bot) player with the
 * same e-mail address; each universe keeps its own player row, so the game logic stays per
 * universe. Players switch between their universes without signing in again and can join
 * universes they are not in yet (same name if free, same password).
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

    /** universe => player row (id, username, universe, bana, onlinetime) of this account */
    public static function accounts(array $user): array
    {
        $account_id = Accounts::ofUser($user);

        return $account_id > 0 ? Accounts::players($account_id) : [(int) $user['universe'] => $user];
    }

    /** Every universe with name, state and whether this account plays there */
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
                'username' => $accounts[$uni]['username'] ?? '',
                'closed'   => (int) $config->game_disable === 1 && (int) $user['authlevel'] === AUTH_USR,
                'reg_closed' => (int) $config->reg_closed === 1,
                'speed'    => round((float) $config->game_speed / 2500, 1),
                'players'  => (int) Database::get()->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE universe = :u;', [':u' => $uni], 'c'),
            ];
        }

        return $list;
    }

    /** Moves the session to the player of this account in $universe; false if there is none */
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
        $session->save();

        return true;
    }

    /** Creates a player of this account in $universe; returns the new user id or 0 */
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

        $db = Database::get();
        $name = self::freeName((string) $user['username'], $universe);

        [$user_id] = PlayerUtil::createPlayer($universe, $name, (string) $user['password'], (string) $user['email'], (string) $user['lang']);
        // the look of the account comes along
        $db->update('UPDATE %%USERS%% SET theme_color = :c, bg_img = :b WHERE id = :id;', [
            ':c'  => (string) ($user['theme_color'] ?? ''),
            ':b'  => (string) ($user['bg_img'] ?? ''),
            ':id' => (int) $user_id,
        ]);

        return (int) $user_id;
    }

    /** The same name if it is free in $universe, otherwise the name with a number */
    public static function freeName(string $username, int $universe): string
    {
        $db = Database::get();
        $name = $username;
        for ($i = 2; $i < 100; $i++)
        {
            $taken = $db->selectSingle('SELECT COUNT(*) AS c FROM %%USERS%% WHERE universe = :u AND username = :n;', [':u' => $universe, ':n' => $name], 'c')
                + $db->selectSingle('SELECT COUNT(*) AS c FROM %%USERS_VALID%% WHERE universe = :u AND username = :n;', [':u' => $universe, ':n' => $name], 'c');
            if ((int) $taken === 0)
            {
                break;
            }
            $name = mb_substr($username, 0, 28).$i;
        }

        return $name;
    }

    /** One password for the whole account */
    public static function setPassword(int $user_id, string $hash): void
    {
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
