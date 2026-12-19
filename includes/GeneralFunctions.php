<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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
    $factor = ArrayUtil::combineArrayWithSingleElement($bonus_list, 0);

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

    return $factor;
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

    if (isset($data['onlinetime'])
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

function CheckNoobProtec(
    array $owner_player,
    array $target_player,
    array $player
): array {
    $config = Config::get();
    if (
        $config->noob_protection == 0
        || $config->noob_protection_max_points == 0
        || $config->noob_protection_multiplier == 0
        || $player['banaday'] > TIMESTAMP
        || $player['onlinetime'] < TIMESTAMP - INACTIVE
    ) {
        return ['NoobPlayer' => false, 'StrongPlayer' => false];
    }

    return [
        'NoobPlayer' => (
            /* WAHR:
                Wenn Spieler mehr als 25000 Punkte hat UND
                Wenn ZielSpieler weniger als 80% der Punkte des Spieler hat.
                ODER weniger als 5.000 hat.
            */
            // Addional Comment: Letzteres ist eigentlich sinnfrei, bitte testen.a
            ($target_player['total_points'] <= $config->noob_protection_max_points) // Default: 25.000
            && ($owner_player['total_points'] > $target_player['total_points'] * $config->noob_protection_multiplier)
        ),
        'StrongPlayer' => (
            /* WAHR:
                Wenn Spieler weniger als 5000 Punkte hat UND
                Mehr als das funfache der eigende Punkte hat
            */
            ($owner_player['total_points'] < $config->noob_protection_max_points) // Default: 5.000
            && ($owner_player['total_points'] * $config->noob_protection_multiplier < $target_player['total_points'])
        ),
    ];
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

function isModuleAvailable(int $id): bool
{
    // global $USER;
    $modules = explode(';', Config::get()->moduls);

    if (!isset($modules[$id]))
    {
        $modules[$id] = 1;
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
    || (isset($USER['rights']) && $USER['rights'][$side] == 1));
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

/*
 * Handler for exceptions
 *
 * @param object
 * @return Exception
 */
function exceptionHandler($exception): void
{
    /** @var $exception ErrorException|Exception */

    if (!headers_sent())
    {
        if (!class_exists('HTTP', false))
        {
            require_once('includes/classes/HTTP.php');
        }

        HTTP::sendHeader('HTTP/1.1 503 Service Unavailable');
    }

    if (method_exists($exception, 'getSeverity'))
    {
        $errno = $exception->getSeverity();
    }
    else
    {
        $errno = E_USER_ERROR;
    }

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
        E_DEPRECATED        => 'DEPRECATED ERROR',
    ];

    if (file_exists(ROOT_PATH . 'install/VERSION'))
    {
        $VERSION = file_get_contents(ROOT_PATH . 'install/VERSION') . ' (FILE)';
    }
    else
    {
        $VERSION = 'UNKNOWN';
    }
    $gameName = '-';

    if (MODE !== 'INSTALL')
    {
        try
        {
            $config = Config::get();
            $gameName = $config->game_name;
            $VERSION = $config->version;
        }
        catch (ErrorException $e)
        {
        }
    }

    $DIR = MODE == 'INSTALL' ? '..' : '.';
    ob_start();
    echo '<!DOCTYPE html>
    <head>
	<title>' . $gameName . ' - Error</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<link rel="stylesheet" type="text/css" href="' . $DIR . '/styles/resource/css/base/boilerplate.css?v=' . $VERSION . '">
	<link rel="stylesheet" type="text/css" href="' . $DIR . '/styles/resource/css/base/jquery.css?v=' . $VERSION . '">
	<link rel="stylesheet" type="text/css" href="' . $DIR . '/styles/theme/formate.css?v=' . $VERSION . '">
	<link rel="shortcut icon" href="./favicon.ico" type="image/x-icon">
	<script type="text/javascript">
	var ServerTimezoneOffset = -3600;
	var serverTime 	= new Date(2012, 2, 12, 14, 43, 36);
	var startTime	= serverTime.getTime();
	var localTime 	= serverTime;
	var localTS 	= startTime;
	var Gamename	= document.title;
	var Ready		= "Fertig";
	var Skin		= "' . $DIR . '/styles/theme/";
	var Lang		= "de";
	var head_info	= "Information";
	var auth		= 3;
	var days 		= ["So","Mo","Di","Mi","Do","Fr","Sa"]
	var months 		= ["Jan","Feb","Mar","Apr","Mai","Jun","Jul","Aug","Sep","Okt","Nov","Dez"] ;
	var tdformat	= "[M] [D] [d] [H]:[i]:[s]";
	var queryString	= "";
    var relativeTime = Math.floor(Date.now() / 1000);

    setInterval(function() {
	if(relativeTime < Math.floor(Date.now() / 1000)) {
	    serverTime.setSeconds(serverTime.getSeconds()+1);
	    relativeTime++;
	}
    }, 1);
	</script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/jquery.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/jquery.ui.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/jquery.cookie.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/jquery.fancybox.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/jquery.validationEngine.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/base/tooltip.js?v=2123"></script>
	<script type="text/javascript" src="' . $DIR . '/scripts/game/base.js?v=2123"></script>
    </head>
    <body id="overview" class="full">
    <table class="">
        <tr>
            <th>Unknown error</th>
        </tr>
        <tr>
		<td class="left">
			<b>Message: </b>' . $exception->getMessage() . '<br>
			<b>File: </b>' . $exception->getFile() . '<br>
			<b>Line: </b>' . $exception->getLine() . '<br>
			<b>URL: </b>' . PROTOCOL . HTTP_HOST . $_SERVER['REQUEST_URI'] . '<br>
			<b>PHP-Version: </b>' . PHP_VERSION . '<br>
			<b>PHP-API: </b>' . php_sapi_name() . '<br>
			<b>2Moons Version: </b>' . $VERSION . '<br>
			<b>Debug Backtrace:</b><br>' . makebr(htmlspecialchars($exception->getTraceAsString())) . '
		</td>
	</tr>
    </table>
    </body>
    </html>';

    echo str_replace(['\\', ROOT_PATH, substr(ROOT_PATH, 0, 15)], ['/', '/', 'FILEPATH '], ob_get_clean());

    $errorText = date("[d-M-Y H:i:s]", TIMESTAMP) . ' ' . $errorType[$errno] . ': "' . strip_tags($exception->getMessage()) . "\"\r\n";
    $errorText .= 'File: ' . $exception->getFile() . ' | Line: ' . $exception->getLine() . "\r\n";
    $errorText .= 'URL: ' . PROTOCOL . HTTP_HOST . $_SERVER['REQUEST_URI'] . ' | Version: ' . $VERSION . "\r\n";
    $errorText .= "Stack trace:\r\n";
    $errorText .= str_replace(ROOT_PATH, '/', htmlspecialchars(str_replace('\\', '/', $exception->getTraceAsString()))) . "\r\n";

    if (is_writable('includes/error.log'))
    {
        file_put_contents('includes/error.log', $errorText, FILE_APPEND);
    }

    /* Debug via Support Ticket */
    global $USER;
    if (isset($USER))
    {
        $ErrSource = $USER['id'];
        $ErrName = $USER['username'];
    }
    else
    {
        $ErrSource = 1;
        $ErrName = 'System';
    }
    require 'includes/classes/SupportTickets.php';
    $ticketObj = new SupportTickets();
    $ticketID = $ticketObj->createTicket($ErrSource, '1', $errorType[$errno]);
    $ticketObj->createAnswer($ticketID, $ErrSource, $ErrName, $errorType[$errno], $errorText, 0);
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
            error_log('Deprecated: ' . $errstr . ' in ' . $errfile . ' on line ' . $errline);
        }

        return true;
    }

    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
}
