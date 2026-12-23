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

define('MODE', 'BANNER');
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/common.php';

if (!extension_loaded('gd'))
{
    clearGIF();
}

$id = HTTP::_GP('id', 0);

if (!isModuleAvailable(MODULE_BANNER)
    || $id == 0)
{
    clearGIF();
}

$LNG = new Language();
$LNG->getUserAgentLanguage();
$LNG->includeData(['L18N', 'BANNER', 'CUSTOM']);

require 'includes/classes/StatBanner.php';

$banner = new StatBanner();
$Data = $banner->GetData($id);
if (empty($Data))
{
    clearGIF();
}

// the design the player picked; ?s= shows another one (the previews in the settings)
$style = StatBanner::style(isset($_GET['s']) ? (string) $_GET['s'] : (string) $Data['banner_style']);

$ETag = md5(implode('', $Data).$style.date('Ymd'));
header('ETag: '.$ETag);

if (isset($_SERVER['HTTP_IF_NONE_MATCH'])
    && $_SERVER['HTTP_IF_NONE_MATCH'] == $ETag)
{
    HTTP::sendHeader('HTTP/1.0 304 Not Modified');
    exit;
}

header('Cache-Control: public, max-age=600');
$banner->create($Data, $style);
