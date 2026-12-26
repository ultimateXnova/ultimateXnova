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

require_once 'includes/classes/cronjob/CronjobTask.interface.php';

class InactiveMailCronjob
{
    public function run()
    {
        global $LNG;

        $config = Config::get(ROOT_UNI);

        if ($config->mail_active == 1)
        {
            /** @var Language[] $langObjects */
            $langObjects = [];

            require_once 'includes/classes/Mail.php';

            $sql = 'SELECT `id`, `username`, `lang`, `email`, `onlinetime`, `timezone`, `universe`
			FROM %%USERS%% WHERE `inactive_mail` = 0 AND `is_bot` = 0 AND `email` <> \'\' AND `onlinetime` < :time;';

            $inactiveUsers = Database::get()->select($sql, [
                ':time' => TIMESTAMP - $config->del_user_sendmail * 24 * 60 * 60,
            ]);

            foreach ($inactiveUsers as $user)
            {
                if ((string) $user['email'] === '')
                {
                    continue; // guests and players of other services
                }
                if (!isset($langObjects[$user['lang']]))
                {
                    $langObjects[$user['lang']] = new Language($user['lang']);
                    $langObjects[$user['lang']]->includeData(['L18N', 'INGAME', 'PUBLIC', 'CUSTOM']);
                }

                $userConfig = Config::get($user['universe']);

                $LNG = $langObjects[$user['lang']];

                $MailSubject = sprintf($LNG['spec_mail_inactive_title'], $userConfig->game_name.' - '.$userConfig->uni_name);
                $MailRAW = $LNG->getTemplate('email_inactive');

                $MailContent = str_replace([
                    '{USERNAME}',
                    '{GAMENAME}',
                    '{LASTDATE}',
                    '{HTTPPATH}',
                ], [
                    $user['username'],
                    $userConfig->game_name.' - '.$userConfig->uni_name,
                    _date($LNG['php_tdformat'], $user['onlinetime'], $user['timezone']),
                    HTTP_PATH,
                ], $MailRAW);

                Mail::send($user['email'], $user['username'], $MailSubject, $MailContent);

                $sql = 'UPDATE %%USERS%% SET `inactive_mail` = 1 WHERE `id` = :userId;';
                Database::get()->update($sql, [
                    ':userId' => $user['id'],
                ]);
            }
        }
    }
}
