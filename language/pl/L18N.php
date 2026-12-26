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

setlocale(LC_ALL, 'pl_PL', 'polish'); // http://msdn.microsoft.com/en-us/library/39cwe7zf%28vs.71%29.aspx
setlocale(LC_NUMERIC, 'C');

//SERVER GENERALS
$LNG['dir'] = 'ltr';
$LNG['week_day'] = ['Nied', 'Pon', 'Wto', 'Śro', 'Czw', 'Pt', 'Sob'];
$LNG['months'] = ['Sty', 'Lut', 'Mar', 'Kwi', 'Maj', 'Cze', 'Lip', 'Sie', 'Wrz', 'Paź', 'Lis', 'Gru'];
$LNG['js_tdformat'] = '[D] [d] [M] [H]:[i]:[s]';
$LNG['php_timeformat'] = 'H:i:s';
$LNG['php_dateformat'] = 'd. M Y';
$LNG['php_tdformat'] = 'd. M Y, H:i:s';
$LNG['short_day'] = 'd';
$LNG['short_hour'] = 'h';
$LNG['short_minute'] = 'm';
$LNG['short_second'] = 's';

//Note for the translators, use the phpBB Translation file (LANG/common.php) instead of your own translations

$LNG['timezones'] = [
    '-12'   => '[UTC - 12] Baker Island Time',
    '-11'   => '[UTC - 11] Niue Time, Samoa Standard Time',
    '-10'   => '[UTC - 10] Hawaii-Aleutian Standard Time, Cook Island Time',
    '-9.5'  => '[UTC - 9:30] Marquesas Islands Time',
    '-9'    => '[UTC - 9] Alaska Standard Time, Gambier Island Time',
    '-8'    => '[UTC - 8] Pacific Standard Time',
    '-7'    => '[UTC - 7] Mountain Standard Time',
    '-6'    => '[UTC - 6] Central Standard Time',
    '-5'    => '[UTC - 5] Eastern Standard Time',
    '-4.5'  => '[UTC - 4:30] Venezuelan Standard Time',
    '-4'    => '[UTC - 4] Atlantic Standard Time',
    '-3.5'  => '[UTC - 3:30] Newfoundland Standard Time',
    '-3'    => '[UTC - 3] Amazon Standard Time, Central Greenland Time',
    '-2'    => '[UTC - 2] Fernando de Noronha Time, South Georgia &amp; the South Sandwich Islands Time',
    '-1'    => '[UTC - 1] Azores Standard Time, Cape Verde Time, Eastern Greenland Time',
    '0'     => '[UTC] Westeuropäische Zeit, Greenwich Mean Time',
    '1'     => '[UTC + 1] Mitteleuropäische Zeit, West African Time',
    '2'     => '[UTC + 2] Osteuropäische Zeit, Central African Time',
    '3'     => '[UTC + 3] Moscow Standard Time, Eastern African Time',
    '3.5'   => '[UTC + 3:30] Iran Standard Time',
    '4'     => '[UTC + 4] Gulf Standard Time, Samara Standard Time',
    '4.5'   => '[UTC + 4:30] Afghanistan Time',
    '5'     => '[UTC + 5] Pakistan Standard Time, Yekaterinburg Standard Time',
    '5.5'   => '[UTC + 5:30] Indian Standard Time, Sri Lanka Time',
    '5.75'  => '[UTC + 5:45] Nepal Time',
    '6'     => '[UTC + 6] Bangladesh Time, Bhutan Time, Novosibirsk Standard Time',
    '6.5'   => '[UTC + 6:30] Cocos Islands Time, Myanmar Time',
    '7'     => '[UTC + 7] Indochina Time, Krasnoyarsk Standard Time',
    '8'     => '[UTC + 8] Chinese Standard Time, Australian Western Standard Time, Irkutsk Standard Time',
    '8.75'  => '[UTC + 8:45] Southeastern Western Australia Standard Time',
    '9'     => '[UTC + 9] Japan Standard Time, Korea Standard Time, Chita Standard Time',
    '9.5'   => '[UTC + 9:30] Australian Central Standard Time',
    '10'    => '[UTC + 10] Australian Eastern Standard Time, Vladivostok Standard Time',
    '10.5'  => '[UTC + 10:30] Lord Howe Standard Time',
    '11'    => '[UTC + 11] Solomon Island Time, Magadan Standard Time',
    '11.5'  => '[UTC + 11:30] Norfolk Island Time',
    '12'    => '[UTC + 12] New Zealand Time, Fiji Time, Kamchatka Standard Time',
    '12.75' => '[UTC + 12:45] Chatham Islands Time',
    '13'    => '[UTC + 13] Tonga Time, Phoenix Islands Time',
    '14'    => '[UTC + 14] Line Island Time',
];

$LNG['timezones']['-12'] = '[UTC - 12] Czas Wyspy Baker';
$LNG['timezones']['-11'] = '[UTC - 11] Czas Niue, czas standardowy Samoa';
$LNG['timezones']['-10'] = '[UTC - 10] Czas hawajsko-aleucki, czas Wysp Cooka';
$LNG['timezones']['-9.5'] = '[UTC - 9:30] Czas Markizów';
$LNG['timezones']['-9'] = '[UTC - 9] Czas alaskański, czas Wysp Gambiera';
$LNG['timezones']['-8'] = '[UTC - 8] Czas pacyficzny';
$LNG['timezones']['-7'] = '[UTC - 7] Czas górski';
$LNG['timezones']['-6'] = '[UTC - 6] Czas centralny';
$LNG['timezones']['-5'] = '[UTC - 5] Czas wschodni';
$LNG['timezones']['-4.5'] = '[UTC - 4:30] Czas wenezuelski';
$LNG['timezones']['-4'] = '[UTC - 4] Czas atlantycki';
$LNG['timezones']['-3.5'] = '[UTC - 3:30] Czas nowofundlandzki';
$LNG['timezones']['-3'] = '[UTC - 3] Czas amazoński, czas środkowej Grenlandii';
$LNG['timezones']['-2'] = '[UTC - 2] Czas Fernando de Noronha, czas Georgii Południowej i Sandwicha Południowego';
$LNG['timezones']['-1'] = '[UTC - 1] Czas azorski, czas Zielonego Przylądka, czas wschodniej Grenlandii';
$LNG['timezones'][0] = '[UTC] Czas zachodnioeuropejski, czas Greenwich';
$LNG['timezones'][1] = '[UTC + 1] Czas środkowoeuropejski, czas zachodnioafrykański';
$LNG['timezones'][2] = '[UTC + 2] Czas wschodnioeuropejski, czas środkowoafrykański';
$LNG['timezones'][3] = '[UTC + 3] Czas moskiewski, czas wschodnioafrykański';
$LNG['timezones']['3.5'] = '[UTC + 3:30] Czas irański';
$LNG['timezones'][4] = '[UTC + 4] Czas Zatoki Perskiej, czas samarski';
$LNG['timezones']['4.5'] = '[UTC + 4:30] Czas afgański';
$LNG['timezones'][5] = '[UTC + 5] Czas pakistański, czas jekaterynburski';
$LNG['timezones']['5.5'] = '[UTC + 5:30] Czas indyjski, czas Sri Lanki';
$LNG['timezones']['5.75'] = '[UTC + 5:45] Czas nepalski';
$LNG['timezones'][6] = '[UTC + 6] Czas Bangladeszu, czas Bhutanu, czas nowosybirski';
$LNG['timezones']['6.5'] = '[UTC + 6:30] Czas Wysp Kokosowych, czas Mjanmy';
$LNG['timezones'][7] = '[UTC + 7] Czas indochiński, czas krasnojarski';
$LNG['timezones'][8] = '[UTC + 8] Czas chiński, czas zachodnioaustralijski, czas irkucki';
$LNG['timezones']['8.75'] = '[UTC + 8:45] Czas południowo-wschodniej Australii Zachodniej';
$LNG['timezones'][9] = '[UTC + 9] Czas japoński, czas koreański, czas czytyjski';
$LNG['timezones']['9.5'] = '[UTC + 9:30] Czas środkowoaustralijski';
$LNG['timezones'][10] = '[UTC + 10] Czas wschodnioaustralijski, czas władywostocki';
$LNG['timezones']['10.5'] = '[UTC + 10:30] Czas Lord Howe';
$LNG['timezones'][11] = '[UTC + 11] Czas Wysp Salomona, czas magadański';
$LNG['timezones']['11.5'] = '[UTC + 11:30] Czas wyspy Norfolk';
$LNG['timezones'][12] = '[UTC + 12] Czas nowozelandzki, czas Fidżi, czas kamczacki';
$LNG['timezones']['12.75'] = '[UTC + 12:45] Czas Wysp Chatham';
$LNG['timezones'][13] = '[UTC + 13] Czas Tonga, czas Wysp Feniks';
$LNG['timezones'][14] = '[UTC + 14] Czas Line Islands';
