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

setlocale(LC_ALL, 'de_DE', 'german'); // http://msdn.microsoft.com/en-us/library/39cwe7zf%28vs.71%29.aspx
setlocale(LC_NUMERIC, 'C');

//SERVER GENERALS
$LNG['dir'] = 'ltr';
$LNG['week_day'] = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$LNG['months'] = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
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

$LNG['timezones']['-12'] = '[UTC - 12] Hora da Ilha Baker';
$LNG['timezones']['-11'] = '[UTC - 11] Hora de Niue, Hora Padrão de Samoa';
$LNG['timezones']['-10'] = '[UTC - 10] Hora Padrão do Havai-Aleutas, Hora das Ilhas Cook';
$LNG['timezones']['-9.5'] = '[UTC - 9:30] Hora das Ilhas Marquesas';
$LNG['timezones']['-9'] = '[UTC - 9] Hora Padrão do Alasca, Hora da Ilha Gambier';
$LNG['timezones']['-8'] = '[UTC - 8] Hora Padrão do Pacífico';
$LNG['timezones']['-7'] = '[UTC - 7] Hora Padrão das Montanhas';
$LNG['timezones']['-6'] = '[UTC - 6] Hora Padrão Central';
$LNG['timezones']['-5'] = '[UTC - 5] Hora Padrão do Leste';
$LNG['timezones']['-4.5'] = '[UTC - 4:30] Hora Padrão da Venezuela';
$LNG['timezones']['-4'] = '[UTC - 4] Hora Padrão do Atlântico';
$LNG['timezones']['-3.5'] = '[UTC - 3:30] Hora Padrão da Terra Nova';
$LNG['timezones']['-3'] = '[UTC - 3] Hora Padrão do Amazonas, Hora da Gronelândia Central';
$LNG['timezones']['-2'] = '[UTC - 2] Hora de Fernando de Noronha, Hora da Geórgia do Sul &amp; Sandwich do Sul';
$LNG['timezones']['-1'] = '[UTC - 1] Hora Padrão dos Açores, Hora de Cabo Verde, Hora da Gronelândia Oriental';
$LNG['timezones'][0] = '[UTC] Hora da Europa Ocidental, Hora de Greenwich';
$LNG['timezones'][1] = '[UTC + 1] Hora da Europa Central, Hora da África Ocidental';
$LNG['timezones'][2] = '[UTC + 2] Hora da Europa Oriental, Hora da África Central';
$LNG['timezones'][3] = '[UTC + 3] Hora Padrão de Moscovo, Hora da África Oriental';
$LNG['timezones']['3.5'] = '[UTC + 3:30] Hora Padrão do Irão';
$LNG['timezones'][4] = '[UTC + 4] Hora Padrão do Golfo, Hora Padrão de Samara';
$LNG['timezones']['4.5'] = '[UTC + 4:30] Hora do Afeganistão';
$LNG['timezones'][5] = '[UTC + 5] Hora Padrão do Paquistão, Hora Padrão de Ecaterimburgo';
$LNG['timezones']['5.5'] = '[UTC + 5:30] Hora Padrão da Índia, Hora do Sri Lanka';
$LNG['timezones']['5.75'] = '[UTC + 5:45] Hora do Nepal';
$LNG['timezones'][6] = '[UTC + 6] Hora do Bangladesh, Hora do Butão, Hora Padrão de Novosibirsk';
$LNG['timezones']['6.5'] = '[UTC + 6:30] Hora das Ilhas Cocos, Hora de Myanmar';
$LNG['timezones'][7] = '[UTC + 7] Hora da Indochina, Hora Padrão de Krasnoiarsk';
$LNG['timezones'][8] = '[UTC + 8] Hora Padrão da China, Hora Padrão da Austrália Ocidental, Hora Padrão de Irkutsk';
$LNG['timezones']['8.75'] = '[UTC + 8:45] Hora Padrão do Sudeste da Austrália Ocidental';
$LNG['timezones'][9] = '[UTC + 9] Hora Padrão do Japão, Hora Padrão da Coreia, Hora Padrão de Chita';
$LNG['timezones']['9.5'] = '[UTC + 9:30] Hora Padrão da Austrália Central';
$LNG['timezones'][10] = '[UTC + 10] Hora Padrão da Austrália Oriental, Hora Padrão de Vladivostok';
$LNG['timezones']['10.5'] = '[UTC + 10:30] Hora Padrão de Lord Howe';
$LNG['timezones'][11] = '[UTC + 11] Hora das Ilhas Salomão, Hora Padrão de Magadan';
$LNG['timezones']['11.5'] = '[UTC + 11:30] Hora da Ilha Norfolk';
$LNG['timezones'][12] = '[UTC + 12] Hora da Nova Zelândia, Hora das Fiji, Hora Padrão de Kamchatka';
$LNG['timezones']['12.75'] = '[UTC + 12:45] Hora das Ilhas Chatham';
$LNG['timezones'][13] = '[UTC + 13] Hora de Tonga, Hora das Ilhas Fénix';
$LNG['timezones'][14] = '[UTC + 14] Hora das Ilhas da Linha';
