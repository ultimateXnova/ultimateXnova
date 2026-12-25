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

/**
 * Key colour of the interface. Every universe has one (config theme_color); when the universe
 * allows it (config theme_user_choice) a player can pick his own (users theme_color).
 * The stylesheets use five shades of it as CSS variables (RGB triplets):
 * --ng-a (key colour), --ng-a-l (lighter), --ng-a-s (soft, for text), --ng-a-d (dark), --ng-a-dd (very dark).
 */
class ThemeColor
{
    public const DEFAULT = '#ff8000';

    /** colour => language key of its name */
    public const PRESETS = [
        '#ff8000' => 'theme_orange',
        '#ffb000' => 'theme_amber',
        '#e8402a' => 'theme_red',
        '#ff3d8b' => 'theme_pink',
        '#a35cff' => 'theme_violet',
        '#2f8cff' => 'theme_blue',
        '#18c8e8' => 'theme_cyan',
        '#14d1a5' => 'theme_teal',
        '#3ccf4e' => 'theme_green',
        '#a8e02a' => 'theme_lime',
    ];

    /** background images of the nextgen design: styles/theme/nextgen/img/background/<name>.webp */
    public const BACKGROUNDS = ['mars', 'light_green', 'intense_blue', 'dark_blue', 'mountains', 'orbit', 'supernova', 'spaceport'];

    public const BG_DIR = 'styles/theme/nextgen/img/background/';

    /** uploads of the admins, one per universe (not in git) */
    public const BG_CUSTOM_DIR = 'styles/theme/nextgen/img/background/custom/';

    /** live 3D space with the main planet (the default); the rendered picture is its fallback */
    public const SPACE3D = 'space3d';
    public const SPACE3D_IMAGE = 'deep_space';

    /** Whether the game shows the live 3D space: the player's own choice, else the one of the universe */
    /** The player switched the 3D views off on this device (settings, cookie) */
    public static function no3d(): bool
    {
        return ($_COOKIE['ng_no3d'] ?? '') === '1';
    }

    public static function uses3d(int $universe = 0, ?array $user = null): bool
    {
        $own = (string) ($user['bg_img'] ?? '');
        if ($own !== '')
        {
            return $own === self::SPACE3D;
        }
        try
        {
            return (string) (Config::get($universe)->theme_background ?? '') === self::SPACE3D;
        }
        catch (Throwable $e)
        {
            return false;
        }
    }

    /** URL (relative to the site root) of the picture behind the game for a player */
    public static function gameBackground(int $universe, ?array $user): string
    {
        $own = (string) ($user['bg_img'] ?? '');
        if (self::uses3d($universe, $user))
        {
            return self::BG_DIR.self::SPACE3D_IMAGE.'.webp';
        }
        if (in_array($own, self::BACKGROUNDS, true))
        {
            return self::BG_DIR.$own.'.webp';
        }

        return self::universeBackground($universe, self::resolve($universe, $user));
    }

    /** The background that suits a key colour, chosen by hue */
    public static function backgroundFor(string $color): string
    {
        $color = self::normalize($color) ?: self::DEFAULT;
        [$r, $g, $b] = [hexdec(substr($color, 1, 2)) / 255, hexdec(substr($color, 3, 2)) / 255, hexdec(substr($color, 5, 2)) / 255];
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        if ($max - $min < 0.12)
        {
            return 'orbit'; // grey picks: neutral space
        }
        $d = $max - $min;
        $hue = match ($max) {
            $r => 60 * fmod(($g - $b) / $d + 6, 6),
            $g => 60 * (($b - $r) / $d + 2),
            default => 60 * (($r - $g) / $d + 4),
        };

        return match (true) {
            $hue < 50 || $hue >= 340 => 'mars',
            $hue < 150 => 'light_green',
            $hue < 178 => 'mountains',
            $hue < 198 => 'spaceport',
            $hue < 236 => 'intense_blue',
            default => 'dark_blue',
        };
    }

    /** URL (relative to the site root) of the universe background: upload, fixed image or by colour */
    public static function universeBackground(int $universe, string $color): string
    {
        try
        {
            $setting = (string) (Config::get($universe)->theme_background ?? '');
        }
        catch (Throwable $e)
        {
            $setting = '';
        }
        if (str_starts_with($setting, 'custom:'))
        {
            $file = basename(substr($setting, 7));
            if ($file !== '' && is_file(ROOT_PATH.self::BG_CUSTOM_DIR.$file))
            {
                return self::BG_CUSTOM_DIR.$file;
            }
            $setting = '';
        }
        if ($setting === self::SPACE3D)
        {
            $setting = self::SPACE3D_IMAGE;
        }
        elseif (!in_array($setting, self::BACKGROUNDS, true))
        {
            $setting = self::backgroundFor($color);
        }

        return self::BG_DIR.$setting.'.webp';
    }

    /** Colour variables plus the background for a page; the player's own background choice wins */
    public static function style(int $universe = 0, ?array $user = null, string $override = '', bool $login = false): string
    {
        $color = $override !== '' ? $override : self::resolve($universe, $user);
        $url = $user !== null ? self::gameBackground($universe, $user) : self::universeBackground($universe, $color);
        if ($login)
        {
            $url = 'styles/theme/nextgen/img/login/login_cabin.webp'; // a still of the 3D cabin, whatever the universe shows
        }
        $url = './'.str_replace(['"', '\\', "\n"], '', $url);

        $css = self::css($color);
        // :root:root beats the html.<name> classes of the stylesheets
        $css .= ':root:root{background-image:url("'.$url.'")}.login-background .bg-1{background-image:url("'.$url.'")}';
        if ($color !== self::DEFAULT)
        {
            $css .= '.login-background .bg-3{display:none}'; // the orange glow of the start page
        }

        return $css;
    }

    /** Key colour of the login and start pages ('' = the one of the universe) */
    public static function loginColor(): string
    {
        try
        {
            $config = Config::get(ROOT_UNI);
            return isset($config->login_theme_color) ? self::normalize((string) $config->login_theme_color) : '';
        }
        catch (Throwable $e)
        {
            return '';
        }
    }

    /** '#rrggbb' or '' when the value is no colour */
    public static function normalize(string $value): string
    {
        $value = strtolower(trim($value));
        if (preg_match('/^#?([0-9a-f]{3})$/', $value, $m))
        {
            $value = '#'.$m[1][0].$m[1][0].$m[1][1].$m[1][1].$m[1][2].$m[1][2];
        }

        return preg_match('/^#?[0-9a-f]{6}$/', $value) ? '#'.ltrim($value, '#') : '';
    }

    /** The colour for this universe and player */
    public static function resolve(int $universe = 0, ?array $user = null): string
    {
        try
        {
            $config = Config::get($universe);
            $color = isset($config->theme_color) ? self::normalize($config->theme_color) : '';
            if ($user !== null)
            {
                // a package can suggest a colour (the people of the player); the player's own choice still wins
                $color = self::normalize((string) Modules::filter('theme.default', $color, $user)) ?: $color;
            }
            if ($user !== null && isset($config->theme_user_choice) && (int) $config->theme_user_choice === 1
                && isModuleAvailable(MODULE_THEME_CHOICE, $universe))
            {
                $own = self::normalize((string) ($user['theme_color'] ?? ''));
                if ($own !== '')
                {
                    $color = $own;
                }
            }
        }
        catch (Throwable $e)
        {
            $color = '';
        }

        return $color !== '' ? $color : self::DEFAULT;
    }

    /** CSS for a <style> element; empty for the default colour, which the stylesheets already carry */
    public static function css(string $color): string
    {
        $color = self::normalize($color);
        if ($color === '' || $color === self::DEFAULT)
        {
            return '';
        }

        $rgb = [hexdec(substr($color, 1, 2)), hexdec(substr($color, 3, 2)), hexdec(substr($color, 5, 2))];

        // very dark picks would vanish on the dark interface: lift them to a minimum brightness
        $luma = 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
        if ($luma < 90)
        {
            $rgb = self::mix($rgb, [255, 255, 255], (90 - $luma) / 255 * 1.6);
        }

        $vars = [
            '--ng-a'    => $rgb,
            '--ng-a-l'  => self::mix($rgb, [255, 255, 255], 0.16),
            '--ng-a-s'  => self::mix($rgb, [255, 255, 255], 0.35),
            '--ng-a-d'  => self::mix($rgb, [0, 0, 0], 0.34),
            '--ng-a-dd' => self::mix($rgb, [0, 0, 0], 0.76),
        ];

        $css = ':root{';
        foreach ($vars as $name => $value)
        {
            $css .= $name.':'.implode(',', $value).';';
        }

        return $css.'}';
    }

    /** @return int[] */
    private static function mix(array $from, array $to, float $amount): array
    {
        $amount = max(0.0, min(1.0, $amount));

        return array_map(static fn ($a, $b) => (int) round($a + ($b - $a) * $amount), $from, $to);
    }
}
