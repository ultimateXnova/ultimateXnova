<?php

/**
 *  ultimateXnova
 *
 * What a test expects. Every check says in words what should be, so that a failure explains itself.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Check
{
    private static int $done = 0;
    private static int $wrong = 0;

    public static function same(string $what, mixed $expected, mixed $found): void
    {
        self::that($what, $expected === $found, $expected, $found);
    }

    /** Numbers may differ a little: the game rounds, and a second can pass meanwhile */
    public static function near(string $what, float $expected, float $found, float $may = 1): void
    {
        self::that($what, abs($expected - $found) <= $may, $expected, $found);
    }

    public static function yes(string $what, bool $found): void
    {
        self::that($what, $found, true, $found);
    }

    public static function finish(): never
    {
        echo self::$wrong === 0 ? '' : self::$wrong.' wrong of ', self::$done, " checks\n";
        exit(self::$wrong === 0 ? 0 : 1);
    }

    private static function that(string $what, bool $good, mixed $expected, mixed $found): void
    {
        self::$done++;
        if ($good)
        {
            return;
        }
        self::$wrong++;
        $at = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1];
        echo 'wrong: ', $what, "\n   expected ", self::show($expected), "\n   found    ", self::show($found), "\n   ", basename($at['file']), ':', $at['line'], "\n";
    }

    private static function show(mixed $value): string
    {
        return is_string($value) ? '"'.$value.'"' : str_replace("\n", ' ', var_export($value, true));
    }
}
