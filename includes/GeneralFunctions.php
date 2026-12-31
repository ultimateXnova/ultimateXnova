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

// $Type unused, remove
function getFactors(array $USER, $Type = 'basic', int $time = 0): array
{
    global $RESOURCE, $PRICELIST, $RESLIST;
    if ($time == 0)
    {
        $time = TIMESTAMP;
    }

    $bonus_list = BuildFunctions::getBonusList();
    $factor = ArrayUtil::combineArrayWithSingleElement(array_merge($bonus_list, BuildFunctions::EXTRA_FACTORS), 0);

    foreach ($RESLIST['bonus'] as $element_id)
    {
        $bonus = $PRICELIST[$element_id]['bonus'];

        if (isset($USER[$RESOURCE[$element_id]]))
        {
            $element_level = $USER[$RESOURCE[$element_id]];
        }
        /* this is not inside planet table, but user table, commented out.
        elseif (isset($PLANET[$RESOURCE[$element_id]]))
        {
            $element_level = $PLANET[$RESOURCE[$element_id]];
        }
        */ else
        {
            continue;
        }

        if (in_array($element_id, $RESLIST['dmfunc']))
        {
            if (DMExtra($element_level, $time, false, true))
            {
                continue;
            }

            foreach ($bonus_list as $bonus_key)
            {
                $factor[$bonus_key] += $bonus[$bonus_key][0];
            }
        }
        else
        {
            foreach ($bonus_list as $bonus_key)
            {
                $factor[$bonus_key] += $element_level * $bonus[$bonus_key][0];
            }
        }
    }

    // premium modules (timed item boosters) add to the factors
    foreach (Modules::fire('user.factors', $USER, $time) as $add)
    {
        foreach (is_array($add) ? $add : [] as $key => $value)
        {
            if (isset($factor[$key]))
            {
                $factor[$key] += $value;
            }
        }
    }

    return $factor;
}

/** Queue length of a player: the universe limit (0 = no limit) plus slots that premium items add */
function queueLimit(int $base, array $user, string $queue): int
{
    if ($base <= 0)
    {
        return 0;
    }
    foreach (Modules::fire('queue.extra', $user, $queue) as $extra)
    {
        $base += (int) $extra;
    }

    return $base;
}

/** Why a fleet may not fly to a player right now (a premium planet shield, a cloak), or '' */
function fleetBlocked(array $user, int $target_user_id, int $mission): string
{
    foreach (Modules::fire('fleet.block', $user, $target_user_id, $mission) as $reason)
    {
        if (is_string($reason) && $reason !== '')
        {
            return $reason;
        }
    }

    return '';
}

function userStatus(array $data, array $noob_protection = []): array
{
    $result = [];

    if (isset($data['banaday'])
        && $data['banaday'] > TIMESTAMP)
    {
        $result[] = 'banned';
    }

    if (isset($data['vacation_mode'])
        && $data['vacation_mode'] == 1)
    {
        $result[] = 'vacation';
    }

    if (isset($data['onlinetime'])
        && $data['onlinetime'] < TIMESTAMP - INACTIVE_LONG)
    {
        $result[] = 'longinactive';
    }
    elseif (isset($data['onlinetime'])
        && $data['onlinetime'] < TIMESTAMP - INACTIVE)
    {
        $result[] = 'inactive';
    }

    if (!empty($noob_protection)
        && $noob_protection['NoobPlayer'])
    {
        $result[] = 'noob';
    }

    if (!empty($noob_protection)
        && $noob_protection['StrongPlayer'])
    {
        $result[] = 'strong';
    }

    if (isset($data['authlevel'])
        && $data['authlevel'] == AUTH_ADM)
    {
        $result[] = 'admin';
    }

    return $result;
}

/** the words for what userStatus() found */
function status_names(): array
{
    global $LNG;

    return [
        'vacation'     => $LNG['gl_vacation'],
        'banned'       => $LNG['gl_banned'],
        'inactive'     => $LNG['gl_inactive_seven'],
        'longinactive' => $LNG['gl_inactive_twentyeight'],
        'noob'         => $LNG['gl_week_player'],
        'strong'       => $LNG['gl_strong_player'],
        'admin'        => $LNG['user_level_3'],
    ];
}

function getLanguage($language = null, $user_id = null): object
{
    if (is_null($language)
        && !is_null($user_id))
    {
        $sql = 'SELECT `lang` FROM %%USERS%% WHERE id = :id;';
        $language = Database::get()->selectSingle($sql, [
            ':id' => $user_id,
        ], 'lang');
    }

    $LNG = new Language($language);
    $LNG->includeData(['L18N', 'FLEET', 'TECH', 'CUSTOM', 'INGAME']);
    return $LNG;
}

function getPlanets(array $USER): array
{
    if (isset($USER['PLANETS']))
    {
        return $USER['PLANETS'];
    }

    $order = $USER['planet_sort_order'] == 1 ? "DESC" : "ASC";

    $sql = "SELECT id, id_moon, `name`, galaxy, `system`, planet,
    planet_type, image, b_building, b_building_id, field_current, 
    field_max, temp_max, temp_min, diameter 
    FROM %%PLANETS%% WHERE id_owner = :user_id AND destroyed = :destroyed ORDER BY ";

    switch ($USER['planet_sort'])
    {
        case 0:
            $sql .= 'id ' . $order;
            break;
        case 1:
            $sql .= 'galaxy ' . $order . ', `system` ' . $order . ', planet ' . $order . ', planet_type ' . $order;
            break;
        case 2:
            $sql .= '`name` ' . $order;
            break;
    }

    $planets_result = Database::get()->select($sql, [
        ':user_id'   => $USER['id'],
        ':destroyed' => 0,
    ]);

    $planets_list = [];

    foreach ($planets_result as $c_planet)
    {
        $planets_list[$c_planet['id']] = $c_planet;
    }

    return $planets_list;
}

function get_timezone_selector(): array
{
    // New Timezone Selector, better support for changes in tzdata (new russian timezones, e.g.)
    // http://www.php.net/manual/en/datetimezone.listidentifiers.php

    $timezones = [];
    $timezone_identifiers = DateTimeZone::listIdentifiers();

    // All regions, incl. Africa, Antarctica and Australia (Oceania = Australia + Pacific), plus UTC.
    foreach ($timezone_identifiers as $value)
    {
        $ex = explode('/', $value); //obtain continent,city
        if (!isset($ex[1]))
        {
            $timezones[$value][$value] = $value; // UTC
            continue;
        }
        $city = isset($ex[2]) ? $ex[1] . ' - ' . $ex[2] : $ex[1]; //in case a timezone has more than one
        $timezones[$ex[0]][$value] = str_replace('_', ' ', $city);
    }
    return $timezones;
}

function locale_date_format($format, $time, $LNG = null): string
{
    // Workaround for locale Names.

    if (!isset($LNG))
    {
        global $LNG;
    }

    $week_day = date('w', (int) $time);
    $months = date('n', (int) $time) - 1;

    $format = str_replace(['D', 'M'], ['$D$', '$M$'], $format);
    $format = str_replace('$D$', addcslashes($LNG['week_day'][$week_day], 'A..z'), $format);
    $format = str_replace('$M$', addcslashes($LNG['months'][$months], 'A..z'), $format);

    return $format;
}

function _date($format, $time = null, $to_time_zone = null, $LNG = null): string
{
    if (!isset($time))
    {
        $time = TIMESTAMP;
    }

    if (isset($to_time_zone))
    {
        $date = new DateTime();
        if (method_exists($date, 'setTimestamp'))	// PHP > 5.3
        {
            $date->setTimestamp((int)$time);
        }
        else
        {
            // PHP < 5.3
            $tempDate = getdate((int) $time);
            $date->setDate($tempDate['year'], $tempDate['mon'], $tempDate['mday']);
            $date->setTime($tempDate['hours'], $tempDate['minutes'], $tempDate['seconds']);
        }

        $time -= $date->getOffset();
        try
        {
            $date->setTimezone(new DateTimeZone($to_time_zone));
        }
        catch (Exception $e)
        {
        }
        $time += $date->getOffset();
    }

    $format = locale_date_format($format, $time, $LNG);
    return date($format, (int) $time);
}

function ValidateAddress(string $address): bool
{
    return filter_var($address, FILTER_VALIDATE_EMAIL) !== false;
}

function message($mes, $dest = "", $time = "3", $topnav = false): void
{
    require_once('includes/classes/template.php');
    $template = new template();
    $template->message($mes, $dest, $time, !$topnav);
    exit;
}

function CalculateMaxPlanetFields(array $planet): int
{
    global $RESOURCE;
    return $planet['field_max'] + ($planet[$RESOURCE[33]] * FIELDS_BY_TERRAFORMER) + ($planet[$RESOURCE[41]] * FIELDS_BY_MOONBASIS_LEVEL);
}

function pretty_time(int $seconds): string
{
    global $LNG;

    $day = floor($seconds / 86400);

    $hour = floor((int)($seconds / 3600) % 24);
    $minute = floor((int)($seconds / 60) % 60);
    $second = floor((int) $seconds % 60);

    $time = '';

    if ($day > 0)
    {
        $time .= sprintf('%d%s ', $day, $LNG['short_day']);
    }

    return $time . sprintf(
        '%02d%s %02d%s %02d%s',
        $hour,
        $LNG['short_hour'],
        $minute,
        $LNG['short_minute'],
        $second,
        $LNG['short_second']
    );
}

function pretty_fly_time(int $seconds): string
{

    $hour = $seconds / 3600;
    $hour = floor($hour);

    $minute = floor($seconds / 60) % 60;
    $second = (int) $seconds % 60;

    return sprintf('%02d:%02d:%02d', $hour, $minute, $second);
}

function GetStartAddressLink(array $fleet_row, string $fleet_type = ''): string
{
    return '<a href="game.php?page=galaxy&amp;galaxy=' .
    $fleet_row['fleet_start_galaxy'] .
    '&amp;system=' .
    $fleet_row['fleet_start_system'] .
    '" class="' .
    $fleet_type .
    '">[' .
    $fleet_row['fleet_start_galaxy'] .
    ':' .
    $fleet_row['fleet_start_system'] .
    ':' .
    $fleet_row['fleet_start_planet'] .
    ']</a>';
}

function GetTargetAddressLink(array $fleet_row, string $fleet_type = ''): string
{
    return '<a href="game.php?page=galaxy&amp;galaxy=' .
    $fleet_row['fleet_end_galaxy'] .
    '&amp;system=' .
    $fleet_row['fleet_end_system'] .
    '" class="' .
    $fleet_type .
    '">[' .
    $fleet_row['fleet_end_galaxy'] .
    ':' .
    $fleet_row['fleet_end_system'] .
    ':' .
    $fleet_row['fleet_end_planet'] .
    ']</a>';
}

function BuildPlanetAddressLink(array $planet): string
{
    $galaxy = $planet['galaxy'];
    $system = $planet['system'];
    $position = $planet['planet'];

    return '<a href="game.php?page=galaxy&amp;galaxy=' .
    $galaxy .
    '&amp;system=' .
    $system .
    '">[' .
    $galaxy .
    ':' .
    $system .
    ':' .
    $position .
    ']</a>';
}

function pretty_number($n, $dec = 0): string
{
    return number_format(floatToString($n, $dec), $dec, ',', '.');
}

/** a text cut to a length, always after a whole word, with … when something is missing */
function shorten_text(string $text, int $length): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    if (mb_strlen($text) <= $length)
    {
        return $text;
    }
    $cut = mb_substr($text, 0, $length - 1);
    // the cut falls into a word: back to the last space (Chinese writes without spaces and may be cut anywhere)
    if (mb_substr($text, $length - 1, 1) !== ' ' && preg_match('/^(.+)\s\S*$/u', $cut, $m) && mb_strlen($m[1]) > $length / 2)
    {
        $cut = $m[1];
    }

    return preg_replace('/[\s,;:.!?–-]+$/u', '', $cut).'…';
}

// TODO: fix return type
function GetUserByID($user_id, $get_info = "*"): bool|array
{
    if (is_array($get_info))
    {
        $part_query = implode(', ', $get_info);
    }
    else
    {
        $part_query = $get_info;
    }

    $sql = 'SELECT ' . $part_query . ' FROM %%USERS%% WHERE id = :user_id';

    $user = Database::get()->selectSingle($sql, [
        ':user_id' => $user_id,
    ]);

    return $user;
}

function makebr($text): string
{
    // XHTML FIX for PHP 5.3.0
    // Danke an Meikel

    $BR = "<br>\n";
    return (version_compare(PHP_VERSION, "5.3.0", ">=")) ? nl2br($text, false) : strtr($text, ["\r\n" => $BR, "\r" => $BR, "\n" => $BR]);
}

/** Level a feature (messages, chat, ally_join, ally_found) needs that the user lacks; 0 = allowed */
function featureLockedLevel(array $user, string $feature): int
{
    $need = 0;
    foreach (Modules::fire('feature.level', $user, $feature) as $level) {
        $need = max($need, (int) $level);
    }

    return $need;
}

/** Level protection: a player with at least LEVEL_GUARD_FACTOR times the level and LEVEL_GUARD_GAP levels more may not attack the other, nor the weaker the stronger */
const LEVEL_GUARD_FACTOR = 2;
const LEVEL_GUARD_GAP = 10;

function levelGuard(array $owner_player, array $target_player): array
{
    $none = ['LevelNoob' => false, 'LevelStrong' => false, 'OwnLevel' => 0, 'TargetLevel' => 0];
    if (!defined('MODULE_ACHIEVEMENTS') || !class_exists('AchievementService', false) || !isModuleAvailable(MODULE_ACHIEVEMENTS))
    {
        return $none;
    }
    $owner_id = (int) ($owner_player['id'] ?? 0);
    $target_id = (int) ($target_player['userid'] ?? $target_player['id_owner'] ?? $target_player['id'] ?? 0);
    if ($owner_id <= 0 || $target_id <= 0 || $owner_id === $target_id)
    {
        return $none;
    }
    $own = AchievementService::userLevel($owner_id);
    $target = AchievementService::userLevel($target_id);

    return [
        'LevelNoob'   => $own >= $target * LEVEL_GUARD_FACTOR && $own - $target >= LEVEL_GUARD_GAP,
        'LevelStrong' => $target >= $own * LEVEL_GUARD_FACTOR && $target - $own >= LEVEL_GUARD_GAP,
        'OwnLevel'    => $own,
        'TargetLevel' => $target,
    ];
}

function CheckNoobProtec(
    array $owner_player,
    array $target_player,
    array $player
): array {
    $config = Config::get();
    $result = ['NoobPlayer' => false, 'StrongPlayer' => false, 'PointsNoob' => false, 'PointsStrong' => false, 'LevelNoob' => false, 'LevelStrong' => false, 'OwnLevel' => 0, 'TargetLevel' => 0];
    // banned and inactive players have no protection
    if (($player['banaday'] ?? 0) > TIMESTAMP
        || ($player['onlinetime'] ?? TIMESTAMP) < TIMESTAMP - INACTIVE)
    {
        return $result;
    }

    if ($config->noob_protection != 0
        && $config->noob_protection_max_points != 0
        && $config->noob_protection_multiplier != 0)
    {
        // target below the point limit and the attacker has more than multiplier times its points
        $result['PointsNoob'] = ($target_player['total_points'] <= $config->noob_protection_max_points)
            && ($owner_player['total_points'] > $target_player['total_points'] * $config->noob_protection_multiplier);
        // attacker below the point limit and the target has more than multiplier times its points
        $result['PointsStrong'] = ($owner_player['total_points'] < $config->noob_protection_max_points)
            && ($owner_player['total_points'] * $config->noob_protection_multiplier < $target_player['total_points']);
    }

    $result = array_merge($result, levelGuard($owner_player, $target_player));
    $result['NoobPlayer'] = $result['PointsNoob'] || $result['LevelNoob'];
    $result['StrongPlayer'] = $result['PointsStrong'] || $result['LevelStrong'];

    return $result;
}

function shortly_number($number, $decial = null): string
{
    if ($number < 1000)
    {
        return $number;
    }

    $negate = $number < 0 ? -1 : 1;
    $number = abs($number);
    $unit = ["", "K", "M", "B", "T", "Q", "Q+", "S", "S+", "O", "N"];
    $key = 0;

    if ($number >= 1000000)
    {
        ++$key;
        while ($number >= 1000000)
        {
            ++$key;
            $number = $number / 1000000;
        }
    }
    elseif ($number >= 1000)
    {
        ++$key;
        $number = $number / 1000;
    }

    $decial = !is_numeric($decial) ? ((int) (((int) $number != $number) && $key != 0 && $number != 0 && $number < 100)) : $decial;
    return pretty_number($negate * $number, $decial) . $unit[$key];
}

function floatToString($number, $Pro = 0, $output = false): string
{
    return $output ? str_replace(",", ".", sprintf("%." . $Pro . "f", $number)) : sprintf("%." . $Pro . "f", $number);
}

function isModuleAvailable(int $id, int $universe = 0): bool
{
    // premium modules need their package in premium/
    if (!Modules::installed($id))
    {
        return false;
    }
    if (Modules::isCore($id))
    {
        return true;
    }

    // server modules are set once for all universes
    $modules = explode(';', Config::get(Modules::isGlobal($id) ? ROOT_UNI : $universe)->moduls);

    if (!isset($modules[$id]))
    {
        $modules[$id] = Modules::first($id);
    }

    return $modules[$id] == 1; // || (isset($USER['authlevel']) && $USER['authlevel'] > AUTH_USR);
}

function ClearCache(): void
{
    $dirs = ['cache/', 'cache/templates/'];
    foreach ($dirs as $c_dir)
    {
        $files = array_diff(scandir($c_dir), ['..', '.', '.htaccess']);
        foreach ($files as $c_file)
        {
            if (is_dir(ROOT_PATH . $c_dir . $c_file))
            {
                continue;
            }

            unlink(ROOT_PATH . $c_dir . $c_file);
        }
    }

    $template = new template();
    $template->clearAllCache();

    require_once 'includes/classes/Cronjob.php';
    Cronjob::reCalculateCronjobs();

    $sql = 'UPDATE %%PLANETS%% SET eco_hash = :ecoHash;';
    Database::get()->update($sql, [
        ':ecoHash' => '',
    ]);
    clearstatcache();

    /* does no work on git.

    // Find currently Revision

    $REV = 0;

    $iterator = new RecursiveDirectoryIterator(ROOT_PATH);
    foreach(new RecursiveIteratorIterator($iterator, RecursiveIteratorIterator::CHILD_FIRST) as $file) {
        if (false == $file->isDir()) {
            $CONTENT	= file_get_contents($file->getPathname());

            preg_match('!\$'.'Id: [^ ]+ ([0-9]+)!', $CONTENT, $match);

            if(isset($match[1]) && is_numeric($match[1]))
            {
                $REV	= max($REV, $match[1]);
            }
        }
    }

    $config->version	= $version[0].'.'.$version[1].'.'.$REV;
    */

    // Keep the version shown in the game in step with the installed files (install/VERSION),
    // instead of turning e.g. 1.8.2 into 1.8.git.
    $config = Config::get();
    $version_file = ROOT_PATH . 'install/VERSION';
    if (is_file($version_file))
    {
        $config->version = trim(file_get_contents($version_file));
        $config->save();
    }
}

function allowedTo(string $side): bool
{
    global $USER;

    return ($USER['authlevel'] == AUTH_ADM
    || (is_array($USER['rights'] ?? null) && (int) ($USER['rights'][$side] ?? 0) === 1));
}

function isactiveDMExtra($extra, $time): bool
{
    return $time - $extra <= 0;
}

function DMExtra($extra, $time, $true, $false): bool
{
    return isactiveDMExtra($extra, $time) ? $true : $false;
}

function getRandomString(): string
{
    return md5(uniqid());
}

function inVacationMode(array $USER): bool
{
    return $USER['vacation_mode'] == 1;
}

function limitText(string $text, int $length = 15): string
{
    if (mb_strlen($text, 'UTF-8') > $length)
    {
        return mb_substr($text, 0, $length, 'UTF-8') . '...';
    }

    return $text;
}

function clearGIF(): void
{
    header('Cache-Control: no-cache');
    header('Content-type: image/gif');
    header('Content-length: 43');
    header('Expires: 0');
    echo("\x47\x49\x46\x38\x39\x61\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\x00\x00\x00\x21\xF9\x04\x01\x00\x00\x00\x00\x2C\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02\x44\x01\x00\x3B");
    exit;
}

/**
 * Writes an error to includes/error.log and files it as a team-only support ticket.
 * Used by the error page, by fatal errors at shutdown and by background jobs that catch
 * their own errors. With $throttle the same error adds at most one ticket answer per
 * 15 minutes (the log still gets every occurrence).
 *
 * @return array{ref: string, ticket: int, game: string}
 */
function reportError(Throwable $exception, string $context = '', bool $throttle = false): array
{
    static $busy = false;
    $ref = 'UXN-' . strtoupper(implode('-', str_split(bin2hex(random_bytes(4)), 4)));
    $result = ['ref' => $ref, 'ticket' => 0, 'game' => 'ultimateXnova'];
    if ($busy)
    {
        // an error while reporting an error: only the PHP log
        error_log($ref . ' ' . $exception->getMessage());
        return $result;
    }
    $busy = true;

    $errorType = [
        E_ERROR             => 'ERROR',
        E_WARNING           => 'WARNING',
        E_PARSE             => 'PARSING ERROR',
        E_NOTICE            => 'NOTICE',
        E_CORE_ERROR        => 'CORE ERROR',
        E_CORE_WARNING      => 'CORE WARNING',
        E_COMPILE_ERROR     => 'COMPILE ERROR',
        E_COMPILE_WARNING   => 'COMPILE WARNING',
        E_USER_ERROR        => 'USER ERROR',
        E_USER_WARNING      => 'USER WARNING',
        E_USER_NOTICE       => 'USER NOTICE',
        E_RECOVERABLE_ERROR => 'RECOVERABLE ERROR',
        E_DEPRECATED        => 'DEPRECATED',
        E_USER_DEPRECATED   => 'DEPRECATED',
    ];
    $type = $exception instanceof ErrorException
        ? ($errorType[$exception->getSeverity()] ?? 'ERROR')
        : get_class($exception);

    $VERSION = file_exists(ROOT_PATH . 'install/VERSION') ? trim(file_get_contents(ROOT_PATH . 'install/VERSION')) . ' (FILE)' : 'UNKNOWN';
    if (MODE !== 'INSTALL')
    {
        try
        {
            $config = Config::get();
            $result['game'] = $config->game_name;
            $VERSION = $config->version;
        }
        catch (Throwable $e)
        {
        }
    }

    $clean = static fn (string $text): string => str_replace([ROOT_PATH, '\\'], ['/', '/'], $text);
    $message = strip_tags($exception->getMessage());
    $url = PHP_SAPI === 'cli' ? 'CLI ' . implode(' ', $_SERVER['argv'] ?? []) : PROTOCOL . HTTP_HOST . preg_replace('/([?&](?:key|k|token|code|state)=)[^&]*/', '$1…', $_SERVER['REQUEST_URI'] ?? '');

    $errorText = date('[d-M-Y H:i:s]') . ' ' . $ref . ' ' . $type . ($context !== '' ? ' [' . $context . ']' : '') . ': "' . $message . "\"\r\n";
    $errorText .= 'File: ' . $clean($exception->getFile()) . ' | Line: ' . $exception->getLine() . "\r\n";
    $errorText .= 'URL: ' . $url . ' | Version: ' . $VERSION . "\r\n";
    $errorText .= 'PHP: ' . PHP_VERSION . ' (' . php_sapi_name() . ")\r\n";
    $errorText .= "Stack trace:\r\n" . $clean($exception->getTraceAsString()) . "\r\n";

    if (is_writable('includes/error.log'))
    {
        file_put_contents('includes/error.log', $errorText, FILE_APPEND);
    }

    global $USER;
    if (MODE !== 'INSTALL')
    {
        try
        {
            require_once 'includes/classes/SupportTickets.php';
            $result['ticket'] = (new SupportTickets())->logError(
                $type . ($context !== '' ? ' [' . $context . ']' : ''),
                $message,
                $clean($exception->getFile()) . ':' . $exception->getLine(),
                $ref,
                $errorText,
                isset($USER['id']) ? (int) $USER['id'] : 0,
                isset($USER['username']) ? (string) $USER['username'] : '',
                $throttle
            );
        }
        catch (Throwable $e)
        {
            // database unavailable: the entry in error.log is all we have
        }
    }

    $busy = false;
    return $result;
}

/**
 * Fatal errors (out of memory, time limit, parse errors) skip the error handler:
 * they are picked up here at shutdown and shown and reported like any other error.
 */
function fatalErrorHandler(): void
{
    $error = error_get_last();
    if ($error === null || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true))
    {
        return;
    }

    // a little room to write the report when the memory limit was the cause
    @ini_set('memory_limit', '-1');
    exceptionHandler(new ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']));
}

/*
 * Handler for exceptions
 *
 * @param object
 * @return Exception
 */
function exceptionHandler($exception): void
{
    /** @var $exception Throwable */
    // no error inside the error handling may end up here again
    restore_error_handler();

    if (!headers_sent())
    {
        if (!class_exists('HTTP', false))
        {
            require_once 'includes/classes/HTTP.php';
        }

        HTTP::sendHeader('HTTP/1.1 503 Service Unavailable');
        HTTP::sendHeader('Cache-Control: no-store');
    }

    $report = reportError($exception);
    $ref = $report['ref'];
    $ticketId = $report['ticket'];
    $gameName = $report['game'];

    global $USER;
    $isStaff = isset($USER['authlevel']) && $USER['authlevel'] > AUTH_USR;

    // AJAX calls get a short line instead of a full page
    $isAjax = !empty($_REQUEST['ajax'])
        || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

    $lang = 'en';
    if (isset($GLOBALS['LNG']) && is_object($GLOBALS['LNG']) && method_exists($GLOBALS['LNG'], 'getLanguage'))
    {
        $lang = $GLOBALS['LNG']->getLanguage();
    }
    elseif (stripos($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '', 'de') === 0)
    {
        $lang = 'de';
    }
    $LNG = [];
    foreach (['en', basename($lang)] as $code)
    {
        if (is_file($file = ROOT_PATH.'language/'.$code.'/ERROR.php'))
        {
            include $file;
        }
    }
    $t = $LNG;

    while (ob_get_level() > 0)
    {
        ob_end_clean();
    }

    if ($isAjax)
    {
        if (!headers_sent())
        {
            HTTP::sendHeader('Content-Type: text/plain; charset=UTF-8');
        }
        echo sprintf($t['short'], $ref);
        return;
    }

    $e = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $DIR = MODE == 'INSTALL' ? '..' : '.';
    $home = isset($USER['id']) ? 'game.php' : 'index.php';
    $staffLink = ($isStaff && $ticketId > 0)
        ? '<a class="err-btn" href="admin.php?page=support&amp;mode=view&amp;id=' . $ticketId . '">' . $e($t['staff']) . '</a>'
        : '';

    echo '<!DOCTYPE html>
<html lang="' . $e($lang) . '">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>' . $e($gameName) . ' – ' . $e($t['title']) . '</title>
<link rel="stylesheet" href="' . $DIR . '/styles/theme/nextgen/css/fonts.css">
<link rel="shortcut icon" href="' . $DIR . '/favicon.ico" type="image/x-icon">
<style>
*{box-sizing:border-box}
html,body{margin:0;min-height:100%}
body{min-height:100vh;display:grid;place-items:center;padding:24px;color:#e8e8e8;
 font-family:"Source Sans 3",Rajdhani,system-ui,sans-serif;
 background:#07080a url("' . $DIR . '/styles/resource/images/login/background.jpg") center/cover fixed}
body::before{content:"";position:fixed;inset:0;background:radial-gradient(ellipse at center,rgba(7,8,10,.55),rgba(7,8,10,.92))}
.err{position:relative;width:min(520px,100%);padding:34px 32px 28px;text-align:center;
 background:linear-gradient(165deg,rgba(30,32,38,.92),rgba(8,9,12,.95));border:1px solid rgba(255,128,0,.35);
 clip-path:polygon(18px 0,100% 0,100% calc(100% - 18px),calc(100% - 18px) 100%,0 100%,0 18px)}
.err::before{content:"";position:absolute;left:18px;right:0;top:0;height:1px;background:linear-gradient(90deg,rgb(255,128,0),rgba(255,128,0,0))}
.err img{width:150px;height:auto;margin-bottom:18px}
.err-icon{width:58px;height:58px;margin:0 auto 14px;display:grid;place-items:center;border-radius:50%;
 border:1px solid rgba(255,128,0,.5);color:rgb(255,128,0);font:700 30px Rajdhani,sans-serif;box-shadow:0 0 24px rgba(255,128,0,.25)}
h1{margin:0 0 10px;font:700 1.6rem Rajdhani,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:#fff}
p{margin:0 0 20px;line-height:1.5;color:#c9c9c9}
.err-code{display:inline-flex;align-items:center;gap:10px;padding:10px 14px;margin-bottom:8px;
 background:rgba(0,0,0,.45);border:1px dashed rgba(255,128,0,.55)}
.err-code span{font:700 .72rem Rajdhani,sans-serif;letter-spacing:.16em;text-transform:uppercase;color:#9a9a9a}
.err-code code{font:700 1.15rem ui-monospace,Consolas,monospace;letter-spacing:.08em;color:rgb(255,170,80);user-select:all}
.err-code button{border:0;background:none;color:#9a9a9a;cursor:pointer;font:700 .72rem Rajdhani,sans-serif;letter-spacing:.12em;text-transform:uppercase}
.err-code button:hover{color:#fff}
.err-hint{font-size:.85rem;color:#8d8d8d;margin-bottom:24px}
.err-actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.err-btn{display:inline-block;padding:10px 20px;font:700 .85rem Rajdhani,sans-serif;letter-spacing:.14em;text-transform:uppercase;
 color:#fff;text-decoration:none;border:1px solid rgba(255,128,0,.45);background:rgba(255,128,0,.08);
 clip-path:polygon(8px 0,100% 0,100% calc(100% - 8px),calc(100% - 8px) 100%,0 100%,0 8px);transition:background .2s,border-color .2s}
.err-btn:hover,.err-btn:focus-visible{background:rgba(255,128,0,.25);border-color:rgb(255,128,0);outline:none}
.err-btn.is-main{background:linear-gradient(180deg,rgb(255,140,20),rgb(214,96,0));border-color:rgb(255,150,40)}
</style>
</head>
<body>
<main class="err" role="alert">
 <img src="' . $DIR . '/styles/resource/images/ultimatexnova.svg" alt="' . $e($gameName) . '">
 <div class="err-icon" aria-hidden="true">!</div>
 <h1>' . $e($t['title']) . '</h1>
 <p>' . $e($t['text']) . '</p>
 <div class="err-code"><span>' . $e($t['code']) . '</span><code id="errRef">' . $e($ref) . '</code>
  <button type="button" onclick="navigator.clipboard&&navigator.clipboard.writeText(\'' . $e($ref) . '\').then(()=>{this.textContent=\'' . $e($t['done']) . '\'})">' . $e($t['copy']) . '</button></div>
 <div class="err-hint">' . $e($t['hint']) . '</div>
 <div class="err-actions">
  <a class="err-btn" href="javascript:history.back()">' . $e($t['back']) . '</a>
  <a class="err-btn is-main" href="' . $home . '">' . $e($t['home']) . '</a>
  ' . $staffLink . '
 </div>
</main>
</body>
</html>';
}
/*
 *
 * @throws ErrorException
 *
 * @return bool If its an hidden error.
 *
 */
function errorHandler($errno, $errstr, $errfile, $errline): bool
{
    if (!($errno & error_reporting()))
    {
        return false;
    }

    // Deprecations must not break the game on newer PHP versions (e.g. PHP 8.4 deprecates
    // implicitly nullable parameters, which the bundled libraries still use).
    // Our own code is logged so it can be fixed, the bundled libraries are ignored.
    if ($errno === E_DEPRECATED || $errno === E_USER_DEPRECATED)
    {
        $libs = DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'libs' . DIRECTORY_SEPARATOR;
        if (strpos(str_replace('/', DIRECTORY_SEPARATOR, $errfile), $libs) === false)
        {
            reportError(new ErrorException($errstr, 0, $errno, $errfile, $errline), 'deprecated', true);
        }

        return true;
    }

    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
}
