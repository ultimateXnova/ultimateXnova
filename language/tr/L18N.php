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

// Turkce'ye Ibrahim Senyer tarafindan cevirilmistir. Butun Haklari saklidir (C) 2013
// Copyright (C) 2010-2012 Slaver
// Translated into Turkish by Ibraihm Senyer . All rights reversed (C) 2013
// Copyright (C) 2010-2012 Slaver

setlocale(LC_ALL, 'de_DE', 'German'); // http://msdn.microsoft.com/en-us/library/39cwe7zf%28vs.71%29.aspx
setlocale(LC_NUMERIC, 'C');

//SERVER GENERALS
$LNG['dir'] = 'ltr';
$LNG['week_day'] = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
$LNG['months'] = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
$LNG['js_tdformat'] = '[d] [M] [D] [H]:[i]:[s]';
$LNG['php_timeformat'] = 'H:i:s';
$LNG['php_dateformat'] = 'd. M Y';
$LNG['php_tdformat'] = 'd. M Y, H:i:s';
$LNG['short_day'] = 'g';
$LNG['short_hour'] = 'sa';
$LNG['short_minute'] = 'dk';
$LNG['short_second'] = 'sn';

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

$LNG['timezones']['-12'] = '[UTC - 12] Baker Adası Saati';
$LNG['timezones']['-11'] = '[UTC - 11] Niue Saati, Samoa Standart Saati';
$LNG['timezones']['-10'] = '[UTC - 10] Hawaii-Aleut Standart Saati, Cook Adaları Saati';
$LNG['timezones']['-9.5'] = '[UTC - 9:30] Markiz Adaları Saati';
$LNG['timezones']['-9'] = '[UTC - 9] Alaska Standart Saati, Gambier Adaları Saati';
$LNG['timezones']['-8'] = '[UTC - 8] Pasifik Standart Saati';
$LNG['timezones']['-7'] = '[UTC - 7] Dağ Standart Saati';
$LNG['timezones']['-6'] = '[UTC - 6] Merkezi Standart Saat';
$LNG['timezones']['-5'] = '[UTC - 5] Doğu Standart Saati';
$LNG['timezones']['-4.5'] = '[UTC - 4:30] Venezuela Standart Saati';
$LNG['timezones']['-4'] = '[UTC - 4] Atlantik Standart Saati';
$LNG['timezones']['-3.5'] = '[UTC - 3:30] Newfoundland Standart Saati';
$LNG['timezones']['-3'] = '[UTC - 3] Amazon Standart Saati, Orta Grönland Saati';
$LNG['timezones']['-2'] = '[UTC - 2] Fernando de Noronha Saati, Güney Georgia &amp; Güney Sandwich Adaları Saati';
$LNG['timezones']['-1'] = '[UTC - 1] Azorlar Standart Saati, Yeşil Burun Saati, Doğu Grönland Saati';
$LNG['timezones'][0] = '[UTC] Batı Avrupa Saati, Greenwich Ortalama Saati';
$LNG['timezones'][1] = '[UTC + 1] Orta Avrupa Saati, Batı Afrika Saati';
$LNG['timezones'][2] = '[UTC + 2] Doğu Avrupa Saati, Orta Afrika Saati';
$LNG['timezones'][3] = '[UTC + 3] Moskova Standart Saati, Doğu Afrika Saati';
$LNG['timezones']['3.5'] = '[UTC + 3:30] İran Standart Saati';
$LNG['timezones'][4] = '[UTC + 4] Körfez Standart Saati, Samara Standart Saati';
$LNG['timezones']['4.5'] = '[UTC + 4:30] Afganistan Saati';
$LNG['timezones'][5] = '[UTC + 5] Pakistan Standart Saati, Yekaterinburg Standart Saati';
$LNG['timezones']['5.5'] = '[UTC + 5:30] Hindistan Standart Saati, Sri Lanka Saati';
$LNG['timezones']['5.75'] = '[UTC + 5:45] Nepal Saati';
$LNG['timezones'][6] = '[UTC + 6] Bangladeş Saati, Butan Saati, Novosibirsk Standart Saati';
$LNG['timezones']['6.5'] = '[UTC + 6:30] Cocos Adaları Saati, Myanmar Saati';
$LNG['timezones'][7] = '[UTC + 7] Hindiçin Saati, Krasnoyarsk Standart Saati';
$LNG['timezones'][8] = '[UTC + 8] Çin Standart Saati, Avustralya Batı Standart Saati, İrkutsk Standart Saati';
$LNG['timezones']['8.75'] = '[UTC + 8:45] Güneydoğu Batı Avustralya Standart Saati';
$LNG['timezones'][9] = '[UTC + 9] Japonya Standart Saati, Kore Standart Saati, Çita Standart Saati';
$LNG['timezones']['9.5'] = '[UTC + 9:30] Avustralya Orta Standart Saati';
$LNG['timezones'][10] = '[UTC + 10] Avustralya Doğu Standart Saati, Vladivostok Standart Saati';
$LNG['timezones']['10.5'] = '[UTC + 10:30] Lord Howe Standart Saati';
$LNG['timezones'][11] = '[UTC + 11] Solomon Adaları Saati, Magadan Standart Saati';
$LNG['timezones']['11.5'] = '[UTC + 11:30] Norfolk Adası Saati';
$LNG['timezones'][12] = '[UTC + 12] Yeni Zelanda Saati, Fiji Saati, Kamçatka Standart Saati';
$LNG['timezones']['12.75'] = '[UTC + 12:45] Chatham Adaları Saati';
$LNG['timezones'][13] = '[UTC + 13] Tonga Saati, Phoenix Adaları Saati';
$LNG['timezones'][14] = '[UTC + 14] Line Adaları Saati';
