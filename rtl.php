<?php

/**
 * ultimateXnova: a stylesheet of the game mirrored for languages written from right to left, kept in cache/.
 */
require __DIR__.'/includes/classes/Rtl.php';

$file = (string) ($_GET['f'] ?? '');
$path = preg_match('~^(?:styles|premium)/[\w./-]+\.css$~', $file) && !str_contains($file, '..') ? __DIR__.'/'.$file : '';
if ($path === '' || !is_file($path))
{
    http_response_code(404);
    exit;
}
$made = __DIR__.'/cache/rtl-'.md5($file.filemtime($path).filemtime(__DIR__.'/includes/classes/Rtl.php')).'.css';
$css = is_file($made) ? (string) file_get_contents($made) : '';
if ($css === '')
{
    $css = Rtl::css((string) file_get_contents($path), dirname($file).'/');
    @file_put_contents($made, $css, LOCK_EX);
}
header('Content-Type: text/css; charset=utf-8');
header('Cache-Control: '.(($_GET['v'] ?? '') !== '' ? 'public, max-age=31536000, immutable' : 'no-cache'));
if (extension_loaded('zlib') && !ini_get('zlib.output_compression'))
{
    ob_start('ob_gzhandler');
}
echo $css;
