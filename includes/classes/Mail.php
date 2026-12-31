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

class Mail
{
    /** picture with the logo on top of every mail; it travels inside the mail */
    private const HEADER = 'styles/resource/images/mail/header.jpg';
    private const HEADER_CID = 'uxnheader';

    public static function send($mailTarget, $mailTargetName, $mailSubject, $mailContent)
    {
        $mail = self::getMailObject();

        $mail->CharSet = 'UTF-8';
        $mail->Subject = $mailSubject;
        $mail->isHTML(true);
        $html = self::frame((string) $mailSubject, (string) $mailContent);
        if (str_contains($html, 'cid:'.self::HEADER_CID))
        {
            $mail->addEmbeddedImage(ROOT_PATH.(is_file(ROOT_PATH.'brand/'.self::HEADER) ? 'brand/' : '').self::HEADER, self::HEADER_CID, 'ultimatexnova.jpg', 'base64', 'image/jpeg');
        }
        $mail->Body = self::embedImages($mail, $html);
        $mail->AltBody = self::plain((string) $mailContent);
        $mail->AddAddress($mailTarget, $mailTargetName);
        $mail->Send();
    }

    public static function multiSend($mailTargets, $mailSubject, $mailContent = null)
    {
        $mail = self::getMailObject();

        $mail->Subject = $mailSubject;

        foreach ($mailTargets as $address => $data)
        {
            $content = isset($data['body']) ? $data['body'] : $mailContent;
            if (!empty($data['embed']))
            {
                $content = self::embedImages($mail, $content);
            }

            foreach ($data['headers'] ?? [] as $name => $value)
            {
                $mail->addCustomHeader($name, $value);
            }

            $mail->AddAddress($address, $data['username']);
            $mail->MsgHTML($content);
            $mail->Send();
            $mail->ClearAddresses();
            $mail->clearAttachments();
            $mail->clearCustomHeaders();
        }
    }

    /**
     * One look for every mail of the game: picture with the logo, subject as headline, text, button, code box.
     * Texts are plain (language/<lang>/templates) or short HTML. On a line of their own
     * [Label](https://...) or <a href="...">Label</a> become a button, **1234** or <b>1234</b> a code box.
     */
    public static function frame(string $subject, string $content): string
    {
        global $LNG;

        if (stripos($content, '<html') !== false)
        {
            return $content;
        }
        $e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8', false);
        $content = trim(preg_replace('/^\xEF\xBB\xBF/', '', $content));
        if ($content === strip_tags($content))
        {
            $content = $e($content);
            $content = preg_replace('~\[([^\]\n]+)\]\((https?://[^\s)]+)\)~', '<a href="$2">$1</a>', $content);
            $content = preg_replace('~\*\*([^*\n]+)\*\*~', '<b>$1</b>', $content);
            $content = nl2br($content);
        }
        $lang = is_object($LNG) ? (string) $LNG->getLanguage() : 'en';
        $start = $lang === 'ar' ? 'right' : 'left';
        $font = "Rajdhani,'Segoe UI',Arial,sans-serif";
        $html = '';
        foreach (preg_split('~(?:<br\s*/?>\s*){2,}~i', $content) as $part)
        {
            foreach (preg_split('~(<a\b[^>]*>.*?</a>|<b\b[^>]*>.*?</b>)(?=\s*(?:<br|$))~is', trim($part), -1, PREG_SPLIT_DELIM_CAPTURE) as $piece)
            {
                $piece = trim(preg_replace('~^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$~i', '', trim($piece)));
                if ($piece === '')
                {
                    continue;
                }
                if (preg_match('~^<a\b[^>]*href="([^"]+)"[^>]*>(.*?)</a>$~is', $piece, $m) && preg_match('~^https?://~i', $m[1]))
                {
                    $label = trim(strip_tags($m[2]));
                    $label = preg_match('~^https?://~i', $label) ? (string) parse_url($label, PHP_URL_HOST) : $label;
                    $html .= '<table role="presentation" cellspacing="0" cellpadding="0" align="center" style="margin:26px auto"><tr><td bgcolor="#e86f00" style="background-color:#e86f00;background-image:linear-gradient(180deg,#ffa040,#e06a00);border:1px solid #ffb066">'
                        .'<a href="'.$m[1].'" style="display:inline-block;padding:15px 38px;color:#ffffff;font-family:'.$font.';font-size:16px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;text-decoration:none">'.$label.'</a></td></tr></table>';
                }
                elseif (preg_match('~^<b\b[^>]*>(.*?)</b>$~is', $piece, $m))
                {
                    $html .= '<div style="margin:22px 0;padding:18px 12px;background:#0a0d11;border:1px solid #2a313b;border-left:3px solid #ff8000;text-align:center;font-family:Consolas,Menlo,monospace;font-size:28px;line-height:1.2;font-weight:700;letter-spacing:.18em;color:#ffffff;word-break:break-all">'.trim(strip_tags($m[1])).'</div>';
                }
                else
                {
                    $html .= '<p style="margin:0 0 16px;line-height:1.6;color:#c3c9d1">'.$piece.'</p>';
                }
            }
        }
        $name = $e((string) Config::get(ROOT_UNI)->game_name);

        return '<!DOCTYPE html><html lang="'.$e($lang).'" dir="'.($lang === 'ar' ? 'rtl' : 'ltr').'"><head><meta charset="UTF-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            // already dark: mail programs in dark mode must not turn the colours round
            .'<meta name="color-scheme" content="dark"><meta name="supported-color-schemes" content="dark"><title>'.$e($subject).'</title>'
            .'<style>:root{color-scheme:dark;supported-color-schemes:dark}body{margin:0;padding:0;background:#05070a}</style>'
            .'</head><body style="margin:0;padding:0;background:#05070a" bgcolor="#05070a">'
            .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#05070a" style="background:#05070a"><tr><td align="center" style="padding:24px 12px">'
            .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#0e1116" style="max-width:600px;background:#0e1116;border:1px solid #1f252d">'
            .'<tr><td><a href="'.$e(HTTP_PATH).'"><img src="'.(is_file(ROOT_PATH.self::HEADER) ? 'cid:'.self::HEADER_CID : '').'" alt="'.$name.'" width="600" style="display:block;width:100%;max-width:600px;height:auto;border:0;color:#ffffff;font-size:24px"></a></td></tr>'
            .'<tr><td align="'.$start.'" style="padding:28px 30px 16px;font-family:'."'Segoe UI'".',Arial,sans-serif;font-size:16px;color:#c3c9d1">'
            .'<h1 style="margin:0 0 20px;font-family:'.$font.';font-size:25px;line-height:1.25;font-weight:700;color:#ffffff">'.$e($subject).'</h1>'
            .$html.'</td></tr>'
            .'<tr><td align="center" bgcolor="#0a0d11" style="padding:16px 24px;background:#0a0d11;border-top:1px solid #1f252d;font-family:'."'Segoe UI'".',Arial,sans-serif;font-size:13px">'
            .'<a href="'.$e(HTTP_PATH).'" style="color:#ff8000;text-decoration:none;font-weight:700">'.$name.'</a></td></tr>'
            .'</table></td></tr></table></body></html>';
    }

    /** the same text for mail programs without HTML, links written out */
    private static function plain(string $content): string
    {
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $content = preg_replace('~\[([^\]\n]+)\]\((https?://[^\s)]+)\)~', "$1:\n$2", $content);
        $content = preg_replace_callback('~<a\b[^>]*href="([^"]+)"[^>]*>(.*?)</a>~is', static fn (array $m): string => ($m[1] === $m[2] ? '' : strip_tags($m[2]).":\n").$m[1], $content);
        $content = str_replace('**', '', preg_replace('~<br\s*/?>\s*~i', "\n", $content));

        return trim(html_entity_decode(strip_tags($content), ENT_QUOTES, 'UTF-8'));
    }

    /** images from this server go into the mail itself, so they show without loading anything */
    private static function embedImages(PHPMailer $mail, string $html): string
    {
        $done = [];

        return preg_replace_callback('/(<img\b[^>]*\bsrc=")([^"]+)(")/i', static function ($m) use ($mail, &$done) {
            $url = html_entity_decode($m[2], ENT_QUOTES);
            $parts = parse_url($url);
            if (empty($parts['host']) || strcasecmp($parts['host'], HTTP_HOST) !== 0 || empty($parts['path'])) {
                return $m[0];
            }
            $rel = ltrim(str_starts_with($parts['path'], HTTP_BASE) ? substr($parts['path'], strlen(HTTP_BASE)) : $parts['path'], '/');
            $file = realpath(ROOT_PATH.$rel);
            $root = realpath(ROOT_PATH);
            if ($file === false || !str_starts_with($file, $root.DIRECTORY_SEPARATOR) || !preg_match('/\.(png|jpe?g|gif)$/i', $file) || !is_file($file)) {
                return $m[0];
            }
            $cid = 'img'.substr(md5($file), 0, 16);
            if (!isset($done[$cid])) {
                $mail->addEmbeddedImage($file, $cid, basename($file));
                $done[$cid] = true;
            }

            return $m[1].'cid:'.$cid.$m[3];
        }, $html);
    }

    private static function getMailObject()
    {
        require_once ROOT_PATH.'includes/libs/phpmailer/class.phpmailer.php';
        require_once ROOT_PATH.'includes/libs/phpmailer/class.smtp.php'; // nothing loads it by itself

        ini_set('zend.exception_ignore_args', '1'); // no password in an error report
        $mail = new PHPMailer(true);
        $mail->PluginDir = ROOT_PATH.'includes/libs/phpmailer/';

        $config = Config::get();

        if ($config->mail_use == 2)
        {
            $mail->IsSMTP();
            $mail->SMTPSecure = $config->smtp_ssl;
            $mail->Host = $config->smtp_host;
            $mail->Port = $config->smtp_port;

            if ($config->smtp_user != '')
            {
                $mail->SMTPAuth = true;
                $mail->Username = $config->smtp_user;
                $mail->Password = Config::mailPassword();
            }
        }
        elseif ($config->mail_use == 0)
        {
            $mail->IsMail();
        }
        else
        {
            throw new Exception("sendmail is deprecated, use SMTP instead!");
        }

        $mailFromAddress = $config->smtp_sendmail;
        $mailFromName = $config->game_name;

        $mail->CharSet = 'UTF-8';
        $mail->SetFrom($mailFromAddress, $mailFromName);
        // our own domain in the greeting to the mail server and in the Message-ID, not the web host's name
        $mail->Hostname = substr((string) strrchr((string) $mailFromAddress, '@'), 1) ?: '';

        return $mail;
    }
}
