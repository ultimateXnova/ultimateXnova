<?php

/**
 * Mock Config Class for Tests
 * Provides minimal database configuration
 */
class Config
{
    public static $db_host = 'localhost';
    public static $db_user = 'root';
    public static $db_userpw = '';
    public static $db_name = 'ultimatexnova_test';
    public static $db_port = 3306;

    public function __construct()
    {
        // Mock constructor
    }

    public static function get($key, $default = null)
    {
        $map = [
            'db_host' => self::$db_host,
            'db_user' => self::$db_user,
            'db_userpw' => self::$db_userpw,
            'db_name' => self::$db_name,
            'db_port' => self::$db_port,
        ];
        
        return $map[$key] ?? $default;
    }
}
