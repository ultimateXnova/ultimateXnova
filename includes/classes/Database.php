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

class Database
{
    protected ?PDO $dbHandle = null;
    protected array $dbTableNames = [];
    protected bool|string $lastInsertId = false;
    protected bool|int $rowCount = false;
    protected int $queryCounter = 0;
    protected static Database $instance;

    public static function get(): self
    {
        if (!isset(self::$instance))
        {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getDbTableNames(): array
    {
        return $this->dbTableNames;
    }

    public function getMySQLServerVersion(): string
    {
        $res = $this->dbHandle->getAttribute(PDO::ATTR_SERVER_VERSION);
        if ($res === null)
        {
            throw new Exception("Failed getAttribute : getMySQLServerVersion");
        }
        return $res;
    }

    public function getMySQLClientVersion(): string
    {
        $res = $this->dbHandle->getAttribute(PDO::ATTR_CLIENT_VERSION);
        if ($res === null)
        {
            throw new Exception("Failed getAttribute : getMySQLClientVersion");
        }
        return $res;
    }

    private function __clone()
    {

    }

    protected function __construct()
    {
        $database = [];
        require 'includes/config.php';
        //Connect
        $db = new PDO("mysql:host=".$database['host'].";port=".$database['port'].";dbname=".$database['databasename'], $database['user'], $database['userpw'], [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET CHARACTER SET utf8mb4, NAMES utf8mb4, sql_mode = 'STRICT_ALL_TABLES'",
            // Defence in depth: one statement per query, so an injection can never
            // append a second one. The installer runs install.sql in one go.
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => defined('MODE') && MODE === 'INSTALL',
        ]);
        //error behaviour
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
        // $db->query("set character set utf8");
        // $db->query("set names utf8");
        // $db->query("SET sql_mode = 'STRICT_ALL_TABLES'");
        $this->dbHandle = $db;

        $dbTableNames = [];

        include 'includes/dbtables.php';

        foreach ($dbTableNames as $key => $name)
        {
            $this->dbTableNames['keys'][] = '%%'.$key.'%%';
            $this->dbTableNames['names'][] = $name;
        }
    }

    public function disconnect(): void
    {
        $this->dbHandle = null;
    }

    public function getHandle(): PDO|null
    {
        return $this->dbHandle;
    }

    public function lastInsertId()
    {
        return $this->lastInsertId;
    }

    public function rowCount()
    {
        return $this->rowCount;
    }

    protected function _query(string $qry, array $params, string $type): PDOStatement|bool
    {
        if (in_array($type, ["insert", "select", "update", "delete", "replace", "alter"]) === false)
        {
            throw new Exception("Unsupported Query Type");
        }

        $this->lastInsertId = false;
        $this->rowCount = false;

        $qry = str_replace($this->dbTableNames['keys'], $this->dbTableNames['names'], $qry);

        /** @var PDOStatement $stmt */
        $stmt = $this->dbHandle->prepare($qry);

        if (isset($params[':limit']) || isset($params[':offset']))
        {
            foreach ($params as $param => $value)
            {
                if ($param == ':limit' || $param == ':offset')
                {
                    $stmt->bindValue($param, (int) $value, PDO::PARAM_INT);
                }
                else
                {
                    $stmt->bindValue($param, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
                }
            }
        }

        try
        {
            $success = (count($params) !== 0 && !isset($params[':limit']) && !isset($params[':offset'])) ? $stmt->execute($params) : $stmt->execute();
        }
        catch (PDOException $e)
        {
            if ((string) $e->getCode() === '42S02')
            {
                self::forgetSetup();
            }
            throw new Exception($e->getMessage()."<br>\r\n<br>\r\nQuery-Code:".str_replace(array_keys($params), array_values($params), $qry));
        }

        $this->queryCounter++;

        if (!$success)
        {
            return false;
        }

        if ($type === "insert")
        {
            $this->lastInsertId = $this->dbHandle->lastInsertId();
        }
        $this->rowCount = $stmt->rowCount();

        return ($type === "select") ? $stmt : true;
    }

    protected function getQueryType(string $qry): string
    {
        if (!preg_match('!^(\S+)!', $qry, $match))
        {
            throw new Exception("Invalid query $qry!");
        }

        if (!isset($match[1]))
        {
            throw new Exception("Invalid query $qry!");
        }

        return strtolower($match[1]);
    }

    public function delete(string $qry, array $params = []): PDOStatement|bool
    {
        if (($type = $this->getQueryType($qry)) !== "delete")
        {
            throw new Exception("Incorrect Delete Query");
        }

        return $this->_query($qry, $params, $type);
    }

    public function replace(string $qry, array $params = []): PDOStatement|bool
    {
        if (($type = $this->getQueryType($qry)) !== "replace")
        {
            throw new Exception("Incorrect Replace Query");
        }

        return $this->_query($qry, $params, $type);
    }

    public function update(string $qry, array $params = []): PDOStatement|bool
    {
        if (($type = $this->getQueryType($qry)) !== "update")
        {
            throw new Exception("Incorrect Update Query");
        }

        return $this->_query($qry, $params, $type);
    }

    public function insert(string $qry, array $params = []): PDOStatement|bool
    {
        if (($type = $this->getQueryType($qry)) !== "insert")
        {
            throw new Exception("Incorrect Insert Query");
        }

        return $this->_query($qry, $params, $type);
    }

    public function select(string $qry, array $params = []): array
    {
        if (($type = $this->getQueryType($qry)) !== "select")
        {
            throw new Exception("Incorrect Select Query");
        }

        $stmt = $this->_query($qry, $params, $type);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectSingle(string $qry, array $params = [], $field = false)
    {
        if (($type = $this->getQueryType($qry)) !== "select")
        {
            throw new Exception("Incorrect Select Query");
        }

        $stmt = $this->_query($qry, $params, $type);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        return ($field === false || (empty($res))) ? $res : $res[$field];
    }

    /**
     * Lists column values of a table
     * with desired key from the
     * database as an array.
     *
     * @param  string 		$table
     * @param  string 		$column
     * @param  string|null 	$key
     * @return array
     */
    public function lists(string $table, string $column, ?string $key = null): array
    {
        $selects = implode(', ', is_null($key) ? [$column] : [$column, $key]);

        $qry = "SELECT {$selects} FROM %%{$table}%%;";
        $stmt = $this->_query($qry, [], 'select');

        $results = [];
        if (is_null($key))
        {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $results[] = $row[$column];
            }
        }
        else
        {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $results[$row[$key]] = $row[$column];
            }
        }

        return $results;
    }

    // ---------------------------------------------------------------- table setup, once per version

    /** @var array<string, int>|null what has already been set up in this database by this version of the game */
    protected static ?array $setup = null;
    protected static array $setupNew = [];

    protected static function setupFile(): string
    {
        return (defined('CACHE_PATH') ? CACHE_PATH : 'cache/').'dbsetup.php';
    }

    protected function setupKey(string $what): string
    {
        return md5(DB_NAME.'|'.DB_PREFIX.'|'.(defined('ASSET_VERSION') ? ASSET_VERSION : '').'|'.$what);
    }

    /** Has this setup step already run? Modules create their tables on first use; without this they asked the database on every page. */
    public function isSetUp(string $what): bool
    {
        if (self::$setup === null)
        {
            $file = self::setupFile();
            $known = is_file($file) ? @include $file : [];
            self::$setup = is_array($known) ? $known : [];
        }
        return isset(self::$setup[$this->setupKey($what)]);
    }

    public function markSetUp(string $what): void
    {
        $key = $this->setupKey($what);
        if (self::$setupNew === [])
        {
            register_shutdown_function([self::class, 'saveSetup']);
        }
        self::$setupNew[$key] = 1;
        self::$setup = (self::$setup ?? []) + [$key => 1];
    }

    public static function saveSetup(): void
    {
        if (self::$setupNew === [])
        {
            return;
        }
        $file = self::setupFile();
        $known = is_file($file) ? @include $file : [];
        $all = self::$setupNew + (is_array($known) ? $known : []);
        self::$setupNew = [];
        $tmp = $file.'.'.bin2hex(random_bytes(4));
        if (@file_put_contents($tmp, '<?php return '.var_export(count($all) > 600 ? [] : $all, true).';') !== false)
        {
            @rename($tmp, $file) || @unlink($tmp);
            function_exists('opcache_invalidate') && @opcache_invalidate($file, true);
        }
    }

    /** A table is missing after all (backup restored, table removed): set everything up again with the next page. */
    public static function forgetSetup(): void
    {
        self::$setup = [];
        self::$setupNew = [];
        @unlink(self::setupFile());
        function_exists('opcache_invalidate') && @opcache_invalidate(self::setupFile(), true);
    }

    protected function isTableSetup(string $qry): bool
    {
        return stripos(ltrim($qry), 'CREATE TABLE IF NOT EXISTS') === 0;
    }

    public function query(string $qry): void
    {
        $tableSetup = $this->isTableSetup($qry);
        if ($tableSetup && $this->isSetUp($qry))
        {
            return;
        }
        $this->lastInsertId = false;
        $this->rowCount = false;
        $this->rowCount = $this->dbHandle->exec($qry);
        $this->queryCounter++;
        $tableSetup && $this->markSetUp($qry);
    }

    public function nativeQuery(string $qry): array|bool
    {
        $this->lastInsertId = false;
        $this->rowCount = false;

        $qry = str_replace($this->dbTableNames['keys'], $this->dbTableNames['names'], $qry);

        $tableSetup = $this->isTableSetup($qry);
        if ($tableSetup && $this->isSetUp($qry))
        {
            return true;
        }

        /** @var PDOStatement $stmt */
        try
        {
            $stmt = $this->dbHandle->query($qry);
        }
        catch (PDOException $e)
        {
            if ((string) $e->getCode() === '42S02')
            {
                self::forgetSetup();
            }
            throw $e;
        }
        $tableSetup && $this->markSetUp($qry);

        $this->rowCount = $stmt->rowCount();

        $this->queryCounter++;
        return in_array($this->getQueryType($qry), ['select', 'show']) ? $stmt->fetchAll(PDO::FETCH_ASSOC) : true;
    }

    public function getQueryCounter(): int
    {
        return $this->queryCounter;
    }

    public static function formatDate(int $time): string
    {
        return date('Y-m-d H:i:s', $time);
    }

    public function quote(string $str)
    {
        return $this->dbHandle->quote($str);
    }

    public function columnExists(string $table, string $column): bool
    {
        $qry = "SHOW COLUMNS FROM {$table} LIKE " . $this->quote($column) . ";";
        $qry = str_replace($this->dbTableNames['keys'], $this->dbTableNames['names'], $qry);
        $stmt = $this->dbHandle->query($qry);
        $this->queryCounter++;

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function checkAndCreateColumn(string $table, string $column, string $data_type = 'VARCHAR(255)'): void
    {
        if ($this->columnExists($table, $column))
        {
            return;
        }

        $this->_query("ALTER TABLE {$table} ADD `{$column}` {$data_type};", [], 'alter');
    }
}
