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
    public static function send($mailTarget, $mailTargetName, $mailSubject, $mailContent)
    {
        $mail = self::getMailObject();

        $mail->CharSet = 'UTF-8';
        $mail->Subject = $mailSubject;
        $mail->Body = $mailContent;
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
                $mail->Password = $config->smtp_pass;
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
