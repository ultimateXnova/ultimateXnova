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

class Universe
{
    private static int $current_universe = 0;
    private static int $emulated_universe = 0;
    private static $universe_array = [];

    /**
     * Find current universe id using cookies, get parameter or session keys.
     *
     * @return int
     */

    private static function getCurrentUniverse(): int
    {
        if (MODE === 'INSTALL')
        {
            // Installer are always in the first universe.
            return ROOT_UNI;
        }

        $universe = 0;
        $universe_count = count(self::getAvailableUniverses());
        if ($universe_count != 1)
        {
            if (MODE == 'LOGIN')
            {
                if (isset($_COOKIE['uni']))
                {
                    $universe = (int) $_COOKIE['uni'];
                }

                if (isset($_REQUEST['uni']))
                {
                    $universe = (int) $_REQUEST['uni'];
                }
            }
            elseif (MODE == 'ADMIN' && isset($_SESSION['admin_uni']))
            {
                $universe = (int) $_SESSION['admin_uni'];
            }

            // a signed-in player is always in their own universe, the address does not name it
            if ($universe === 0 && !UNIS_WILDCAST && in_array(MODE, ['INGAME', 'ADMIN', 'CRON', 'REPORT'], true))
            {
                $universe = self::ofPlayer();
            }

            if ($universe === 0)
            {
                if (UNIS_WILDCAST)
                {
                    $temp = explode('.', $_SERVER['HTTP_HOST']);
                    $temp = substr($temp[0], 3);
                    if (is_numeric($temp))
                    {
                        $universe = $temp;
                    }
                    else
                    {
                        $universe = ROOT_UNI;
                    }
                }
                else
                {
                    if (isset($_SERVER['REDIRECT_UNI']))
                    {
                        // Apache - faster then preg_match
                        $universe = $_SERVER["REDIRECT_UNI"];
                    }
                    elseif (isset($_SERVER['REDIRECT_REDIRECT_UNI']))
                    {
                        // Patch for www.top-hoster.de - Hoster
                        $universe = $_SERVER["REDIRECT_REDIRECT_UNI"];
                    }
                    elseif (preg_match('!/uni([0-9]+)/!', HTTP_PATH, $match))
                    {
                        if (isset($match[1]))
                        {
                            $universe = $match[1];
                        }
                    }
                    else
                    {
                        $universe = ROOT_UNI;
                    }
                }

                if ($universe === 0
                    || !self::exists($universe))
                {
                    if (UNIS_WILDCAST)
                    {
                        HTTP::redirectToUniverse(ROOT_UNI);
                    }
                    $universe = ROOT_UNI;
                }
            }
        }
        else
        {
            if (HTTP_ROOT != HTTP_BASE)
            {
                HTTP::redirectTo(PROTOCOL.HTTP_HOST.HTTP_BASE.HTTP_FILE, true);
            }

            $universe = ROOT_UNI;
        }

        return $universe;
    }

    /** Universe of the signed-in player, 0 without a sign-in */
    private static function ofPlayer(): int
    {
        if (empty($_COOKIE['ultimateXnova']))
        {
            return 0;
        }
        $user_id = (int) Session::load()->userId;
        $universe = $user_id > 0
            ? (int) Database::get()->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :id;', [':id' => $user_id], 'universe') : 0;

        return self::exists($universe) ? $universe : 0;
    }

    /**
     * Return the current universe id.
     *
     * @return int
     */

    public static function current(): int
    {
        if (self::$current_universe === 0)
        {
            self::$current_universe = self::getCurrentUniverse();
        }

        return self::$current_universe;
    }

    /**
     * User by Config class
     * adds config row inside universe array
     */

    public static function add(int $universe): void
    {
        self::$universe_array[] = $universe;
    }

    public static function getEmulated(): int
    {
        if (self::$emulated_universe === 0)
        {
            $session = Session::load();
            if (isset($session->emulatedUniverse))
            {
                self::setEmulated($session->emulatedUniverse);
            }
            else
            {
                self::setEmulated(self::current());
            }
        }

        return self::$emulated_universe;
    }

    public static function setEmulated(int $universe_id): bool
    {
        if (!self::exists($universe_id))
        {
            throw new Exception('Unknown universe ID: '.$universe_id);
        }

        $session = Session::load();
        $session->emulatedUniverse = $universe_id;
        // Saved by the session's shutdown handler. Saving here closed the PHP
        // session early, so later changes in the same request were lost
        // (e.g. adminAccess set by the admin login never stuck).

        self::$emulated_universe = $universe_id;

        return true;
    }

    /**
     * Return an array of all universe ids
     *
     * @return array
     */

    public static function getAvailableUniverses(): array
    {
        return self::$universe_array;
    }

    /**
     * Find current universe id using cookies, get parameter or session keys.
     *
     * @param int universe id
     *
     * @return bool
     */

    public static function exists(int $universe_id): bool
    {
        return in_array($universe_id, self::getAvailableUniverses());
    }

    /**
     * ultimateXnova: name of a universe (config uni_name)
     *
     * @param int $universe_id
     *
     * @return string
     */

    public static function getName(int $universe_id): string
    {
        return Config::get($universe_id)->uni_name;
    }
}
