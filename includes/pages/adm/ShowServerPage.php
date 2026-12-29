<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/pages/adm/AbstractSettingsPage.php';
require_once 'includes/classes/ServerStore.php';

/** Settings that count for every universe */
class ShowServerPage extends AbstractSettingsPage
{
    protected string $address = 'server';
    protected int $log_target = 0;

    public function __construct()
    {
        parent::__construct();
    }

    /** Fingerprints of the Android app, one per line; null when something else was entered */
    public static function prints(string $text): ?string
    {
        preg_match_all('/\b(?:[0-9A-F]{2}:){31}[0-9A-F]{2}\b/i', $text, $found);

        return $text !== '' && $found[0] === [] ? null : strtoupper(implode("\n", array_unique($found[0])));
    }

    /** The key file for push messages without its frame, whatever the line breaks have become */
    public static function p8(string $text): ?string
    {
        $key = preg_replace('/-----[^-]+-----|\s+/', '', $text) ?? '';

        return preg_match('~^[A-Za-z0-9+/=]{100,300}$~', $key) ? $key : null;
    }

    /** The values of the apps are kept by the server, not by a universe */
    protected function read(string $name): string
    {
        if ($name === 'ios.key')
        {
            return ServerStore::getSecret($name);
        }

        return preg_match('/^(android|ios)\./', $name) ? ServerStore::get($name) : parent::read($name);
    }

    protected function write(array $changed): void
    {
        foreach ($changed as $name => $value)
        {
            if (preg_match('/^(android|ios)\./', $name))
            {
                $name === 'ios.key' ? ServerStore::setSecret($name, $value) : ServerStore::set($name, $value);
                ServerStore::forget('ios.jwt');
                unset($changed[$name]);
            }
        }
        parent::write($changed);
    }

    protected function tabs(): array
    {
        global $LNG;
        $f = static fn (string $name, string $type, string $label, array $opt = []): array => [$name, $type, $LNG[$label] ?? $label, $opt + ['info' => $LNG[$label.'_info'] ?? '']];
        $days = $LNG['pa_u_days'];
        $ten = static fn (string $v): ?string => $v === '' || preg_match('/^[A-Z0-9]{10}$/', $v) ? $v : null;

        return [
            ['general', 'bi-hdd-network', $LNG['pa_t_general'], [
                [$LNG['pa_s_game'], [
                    $f('game_name', 'text', 'se_game_name', ['len' => 30]), $f('timezone', 'select', 'se_timzone', ['options' => get_timezone_selector()]),
                    $f('ga_active', 'bool', 'pa_s_ga'), $f('ga_key', 'text', 'se_google_key', ['len' => 42]),
                ]],
                [$LNG['app_title'], [
                    $f('android.package', 'text', 'app_package', ['len' => 150, 'check' => static fn (string $v): ?string => $v === '' || preg_match('/^[a-z]\w*(\.[a-z]\w*)+$/i', $v) ? $v : null]),
                    $f('android.prints', 'area', 'app_prints', ['len' => 1000, 'check' => [self::class, 'prints']]),
                ]],
                [$LNG['ios_title'], [
                    $f('ios.bundle', 'text', 'ios_bundle', ['len' => 150, 'check' => static fn (string $v): ?string => $v === '' || preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/i', $v) ? $v : null]),
                    $f('ios.team', 'text', 'ios_team', ['len' => 10, 'check' => $ten]), $f('ios.key_id', 'text', 'ios_key_id', ['len' => 10, 'check' => $ten]),
                    $f('ios.key', 'secret', 'ios_key', ['len' => 600, 'check' => [self::class, 'p8']]),
                ]],
                [$LNG['pa_s_cleanup'], [
                    $f('del_oldstuff', 'int', 'se_del_oldstuff', ['unit' => $days, 'max' => 255]), $f('message_delete_behavior', 'select', 'se_message_delete_behavior', ['options' => [0 => $LNG['se_message_delete_behavior_0'], 1 => $LNG['se_message_delete_behavior_1']]]),
                    $f('message_delete_days', 'int', 'se_message_delete_days', ['unit' => $days, 'max' => 255]), $f('del_user_manually', 'int', 'se_del_user_manually', ['unit' => $days, 'max' => 255]),
                    $f('del_user_automatic', 'int', 'se_del_user_automatic', ['unit' => $days, 'max' => 255]), $f('del_user_sendmail', 'int', 'se_del_user_sendmail', ['unit' => $days, 'max' => 255]),
                ]],
                [$LNG['pa_s_stats'], [
                    $f('stat_settings', 'int', 'cs_point_per_resources_used', ['unit' => $LNG['cs_resources'], 'min' => 1]), $f('stat', 'select', 'cs_points_to_zero', ['options' => [0 => $LNG['cs_no'], 1 => $LNG['cs_yes'], 2 => $LNG['cs_no_view']]]),
                    $f('stat_level', 'select', 'cs_access_lvl', ['options' => [1 => $LNG['rank_1'], 2 => $LNG['rank_2'], 3 => $LNG['rank_3']]]),
                ]],
            ]],
            ['mail', 'bi-envelope-at', $LNG['pa_t_mail'], Config::fixedMail() !== [] ? [[$LNG['pa_t_mail'], [$f('mail_active', 'bool', 'se_mail_active')]]] : [
                [$LNG['pa_t_mail'], [
                    $f('mail_active', 'bool', 'se_mail_active'), $f('mail_use', 'select', 'se_mail_use', ['options' => [0 => $LNG['se_mail_sel_0'], 1 => $LNG['se_mail_sel_1'], 2 => $LNG['se_mail_sel_2']]]), $f('smtp_sendmail', 'text', 'se_smtp_sendmail', ['len' => 64]),
                ]],
                ['SMTP', [
                    $f('smtp_host', 'text', 'se_smtp_host', ['len' => 64]), $f('smtp_ssl', 'select', 'se_smtp_ssl', ['options' => ['' => $LNG['se_smtp_ssl_1'], 'ssl' => $LNG['se_smtp_ssl_2'], 'tls' => $LNG['se_smtp_ssl_3']]]),
                    $f('smtp_port', 'int', 'se_smtp_port', ['max' => 32767]), $f('smtp_user', 'text', 'se_smtp_user', ['len' => 64]), $f('smtp_pass', 'secret', 'se_smtp_pass', ['len' => 32]),
                ]],
            ]],
            ['recaptcha', 'bi-shield-check', 'reCAPTCHA', [
                ['reCAPTCHA', [
                    $f('google_recaptcha_active', 'bool', 'se_recaptcha_active'), $f('google_recaptcha_public_key', 'text', 'se_recaptcha_public', ['len' => 42]), $f('google_recaptcha_private_key', 'secret', 'se_recaptcha_private', ['len' => 42]),
                    $f('use_recaptcha_on_login', 'bool', 'pa_s_captcha_login'), $f('use_recaptcha_on_register', 'bool', 'pa_s_captcha_register'),
                ]],
            ]],
            ['imprint', 'bi-file-earmark-text', $LNG['pa_t_imprint'], [
                [$LNG['pa_t_imprint'], [
                    $f('disclaimer_name', 'text', 'se_disclaimerName'), $f('disclaimer_address', 'area', 'se_disclaimerAddress', ['len' => 512]), $f('disclaimer_phone', 'text', 'se_disclaimerPhone'), $f('disclaimer_mail', 'text', 'se_disclaimerMail'),
                    $f('disclaimer_responsible', 'area', 'se_disclaimerResponsible', ['len' => 512]), $f('disclaimer_register', 'text', 'se_disclaimerRegister'), $f('disclaimer_vat', 'text', 'se_disclaimerVat', ['len' => 64]), $f('disclaimer_notice', 'area', 'se_disclaimerNotice', ['len' => 20000]),
                ], 'wide'],
            ]],
        ];
    }
}
