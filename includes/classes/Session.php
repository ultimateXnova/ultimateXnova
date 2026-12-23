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

class Session
{
    private static $obj = null;
    private static $ini_set = false;
    private $data = null;

    /**
     * Set PHP session settings
     *
     * @return bool
     */

    public static function init(): bool
    {
        if (self::$ini_set === true)
        {
            return false;
        }
        self::$ini_set = true;

        ini_set('session.use_cookies', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', 0);
        ini_set('session.auto_start', '0');
        ini_set('session.serialize_handler', 'php');
        ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
        ini_set('session.gc_probability', '1');
        ini_set('session.gc_divisor', '1000');
        ini_set('session.bug_compat_warn', '0');
        ini_set('session.bug_compat_42', '0');
        ini_set('session.cookie_httponly', true);
        if (!is_dir(CACHE_PATH.'sessions'))
        {
            @mkdir(CACHE_PATH.'sessions', 0775, true);
        }
        ini_set('session.save_path', CACHE_PATH.'sessions');
        ini_set('upload_tmp_dir', CACHE_PATH.'sessions');

        // multiverse: one sign-in for every universe, so the cookie lives at the site root, not in uniN/
        $HTTP_ROOT = MODE === 'INSTALL' ? dirname(HTTP_ROOT) : HTTP_BASE;

        session_set_cookie_params(SESSION_LIFETIME, $HTTP_ROOT, null, HTTPS, true);
        session_cache_limiter('nocache');
        session_name('ultimateXnova');

        return true;
    }

    private static function getTempPath()
    {
        require_once 'includes/libs/wcf/BasicFileUtil.class.php';
        return BasicFileUtil::getTempFolder();
    }

    /**
     * Create an empty session
     *
     * @return String
     */

    public static function getClientIp()
    {
        $ip_address = 'UNKNOWN';

        if (!empty($_SERVER['HTTP_CLIENT_IP']))
        {
            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
        }
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
        {
            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        elseif (!empty($_SERVER['HTTP_X_FORWARDED']))
        {
            $ip_address = $_SERVER['HTTP_X_FORWARDED'];
        }
        elseif (!empty($_SERVER['HTTP_FORWARDED_FOR']))
        {
            $ip_address = $_SERVER['HTTP_FORWARDED_FOR'];
        }
        elseif (!empty($_SERVER['HTTP_FORWARDED']))
        {
            $ip_address = $_SERVER['HTTP_FORWARDED'];
        }
        elseif (!empty($_SERVER['REMOTE_ADDR']))
        {
            $ip_address = $_SERVER['REMOTE_ADDR'];
        }

        return $ip_address;
    }

    /**
     * Create an empty session
     *
     * @return Session
     */

    public static function create()
    {
        if (!self::existsActiveSession())
        {
            self::$obj = new self();
            register_shutdown_function([self::$obj, 'save']);

            @session_start();
        }

        return self::$obj;
    }

    /**
     * Wake an active session
     *
     * @return Session
     */

    public static function load()
    {
        if (!self::existsActiveSession())
        {
            self::init();
            if (session_status() == PHP_SESSION_NONE)
            {
                session_start();
            }
            if (isset($_SESSION['obj']))
            {
                self::$obj = unserialize($_SESSION['obj']);
                register_shutdown_function([self::$obj, 'save']);
            }
            else
            {
                self::create();
            }
        }

        return self::$obj;
    }

    /**
     * Check if an active session exists
     *
     * @return bool
     */

    public static function existsActiveSession()
    {
        return isset(self::$obj);
    }

    public function __construct()
    {
        self::init();
    }

    public function __sleep()
    {
        return ['data'];
    }

    public function __wakeup()
    {

    }

    public function __set($name, $value)
    {
        $this->data[$name] = $value;
    }

    public function __get($name)
    {
        if (isset($this->data[$name]))
        {
            return $this->data[$name];
        }
        else
        {
            return null;
        }
    }

    public function __isset($name)
    {
        return isset($this->data[$name]);
    }

    public function save()
    {
        // do not save an empty session
        $session_id = session_id();
        if (empty($session_id))
        {
            return;
        }

        // sessions require an valid user.
        if (empty($this->data['userId']))
        {
            $this->delete();
        }

        $user_ip_address = self::getClientIp();

        $sql = 'REPLACE INTO %%SESSION%% SET
		sessionID	= :session_id,
		userID		= :user_id,
		lastonline	= :last_activity,
		created		= :created,
		userIP		= :user_address;';

        $db = Database::get();

        $sql_created = 'SELECT created FROM %%SESSION%% WHERE sessionID = :session_id 
        AND userID = :user_id;';

        $created = $db->selectSingle($sql_created, [
            ':session_id' => session_id(),
            ':user_id'    => $this->data['userId'],
        ], 'created');

        if (empty($created))
        {
            $created = time();
        }

        $db->replace($sql, [
            ':session_id'    => session_id(),
            ':user_id'       => $this->data['userId'],
            ':last_activity' => TIMESTAMP,
            ':created'       => $created,
            ':user_address'  => $user_ip_address,
        ]);

        $sql = 'UPDATE %%USERS%% SET
		onlinetime	= :last_activity,
		user_lastip = :user_address
		WHERE
		id = :user_id;';

        $db->update($sql, [
            ':user_address'  => $user_ip_address,
            ':last_activity' => TIMESTAMP,
            ':user_id'       => $this->data['userId'],
        ]);

        // Remove multisessions
        if (PREVENT_MULTISESSIONS == true)
        {
            $sql = 'DELETE FROM %%SESSION%% 
            WHERE (userID = :user_id AND sessionID != :session_id);';
            $db->delete($sql, [
                ':user_id'    => $this->data['userId'],
                ':session_id' => session_id(),
            ]);
        }

        // Remove old sessions
        if ($created + SESSION_LIFETIME < time())
        {
            $sql = 'DELETE FROM %%SESSION%% WHERE (userID = :user_id AND sessionID = :session_id);';

            $db->delete($sql, [
                ':user_id'    => $this->data['userId'],
                ':session_id' => session_id(),
            ]);
        }

        $this->data['last_activity'] = TIMESTAMP;
        $this->data['session_id'] = session_id();
        $this->data['user_ip_address'] = $user_ip_address;
        $this->data['request_path'] = $this->getRequestPath();

        $_SESSION['obj'] = serialize($this);

        @session_write_close();

    }

    public function delete()
    {
        $sql = 'DELETE FROM %%SESSION%% WHERE sessionID = :session_id;';

        Database::get()->delete($sql, [
            ':session_id' => session_id(),
        ]);

        @session_destroy();
    }

    public function isValidSession()
    {
        // if($this->compareIpAddress($this->data['user_ip_address'], self::getClientIp(), COMPARE_IP_BLOCKS) === false)
        // {
        // return false;
        // }

        if (!isset($_SESSION["obj"]))
        {
            return false;
        }

        if ($this->data['last_activity'] < TIMESTAMP - SESSION_LIFETIME)
        {
            return false;
        }

        $sql = 'SELECT COUNT(*) as record FROM %%SESSION%% WHERE sessionID = :session_id;';
        $db = Database::get();

        $sessionCount = $db->selectSingle($sql, [
            ':session_id' => session_id(),
        ], 'record');

        if ($sessionCount == 0)
        {
            return false;
        }

        return true;
    }

    public function selectActivePlanet()
    {
        $http_data = HTTP::_GP('cp', 0);

        if (!empty($http_data))
        {
            $sql = 'SELECT id FROM %%PLANETS%% WHERE id = :planet_id AND id_owner = :userId;';

            $db = Database::get();
            $planet_id = $db->selectSingle($sql, [
                ':userId'    => $this->data['userId'],
                ':planet_id' => $http_data,
            ], 'id');

            if (!empty($planet_id))
            {
                $this->data['planetId'] = $planet_id;
            }
        }
    }

    private function getRequestPath()
    {
        return HTTP_ROOT.(!empty($_SERVER['QUERY_STRING']) ? '?'.$_SERVER['QUERY_STRING'] : '');
    }

    private function compareIpAddress($ip1, $ip2, $blockCount)
    {
        if (strpos($ip2, ':') !== false && strpos($ip1, ':') !== false)
        {
            $s_ip = $this->short_ipv6($ip1, $blockCount);
            $u_ip = $this->short_ipv6($ip2, $blockCount);
        }
        else
        {
            $s_ip = implode('.', array_slice(explode('.', $ip1), 0, $blockCount));
            $u_ip = implode('.', array_slice(explode('.', $ip2), 0, $blockCount));
        }

        return ($s_ip == $u_ip);
    }

    private function short_ipv6($ip, $length)
    {
        if ($length < 1)
        {
            return '';
        }

        $blocks = substr_count($ip, ':') + 1;
        if ($blocks < 9)
        {
            $ip = str_replace('::', ':' . str_repeat('0000:', 9 - $blocks), $ip);
        }
        if ($ip[0] == ':')
        {
            $ip = '0000' . $ip;
        }
        if ($length < 4)
        {
            $ip = implode(':', array_slice(explode(':', $ip), 0, 1 + $length));
        }

        return $ip;
    }
}
