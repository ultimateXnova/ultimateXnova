<?php

/**
 * ultimateXnova: languages written from right to left (Arabic). The page is turned with dir="rtl", the stylesheets are
 * mirrored on request (rtl.php), so there is only one set of stylesheets to look after.
 * Rules between "rtl:off" and "rtl:on" comments stay as they are (places a script works out from the left).
 */
class Rtl
{
    public const LANGUAGES = ['ar'];

    /** a finished page: direction in <html>, mirrored stylesheets */
    public static function page(string $html): string
    {
        $html = preg_replace('/<html lang="([a-z]+)"(?![^>]*\bdir=)/', '<html lang="$1" dir="rtl"', $html, 1);

        $html = preg_replace('~</head>~i', '<link rel="stylesheet" href="./styles/theme/nextgen/css/rtl.css?mirrored='.(defined('ASSET_REV') ? ASSET_REV : 1).'" data-ng-keep></head>', $html, 1);

        return preg_replace('~(<link\b[^>]*\bhref=")(?:\./)?((?:styles|premium)/[\w./-]+\.css)(?:\?v=([^"]*))?"~', '$1./rtl.php?f=$2&amp;v=$3"', $html);
    }

    /** the mirrored stylesheet; $base = its folder, for the pictures and fonts it names */
    public static function css(string $css, string $base): string
    {
        // what must not be touched is put aside: quoted text, addresses, the parts that are switched off
        $kept = [];
        $keep = static function (array $m) use (&$kept, $base): string {
            $kept[] = preg_replace_callback('~url\(\s*(["\']?)(?!data:|https?:|/|#)([^"\')]+)\1\s*\)~', static fn (array $u): string => 'url("'.$base.$u[2].'")', $m[0]);

            return "\x01".(count($kept) - 1)."\x02";
        };
        $css = preg_replace_callback('~/\*\s*rtl:off\s*\*/.*?/\*\s*rtl:on\s*\*/~s', $keep, $css);
        $css = preg_replace('~/\*.*?\*/~s', '', $css);
        $css = preg_replace_callback('~url\((?:"[^"]*"|\'[^\']*\'|[^)"\']*)\)|"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'~s', $keep, $css);
        $css = preg_replace_callback('~(?<=[{;])(\s*)([a-z-]+)(\s*:\s*)([^;{}]+)(?=[;}])~i', static function (array $m): string {
            $name = strtolower($m[2]);

            return $m[1].self::name($name).$m[3].self::value($name, $m[4]);
        }, $css);

        return preg_replace_callback("~\x01(\d+)\x02~", static fn (array $m): string => $kept[(int) $m[1]], $css);
    }

    private static function name(string $name): string
    {
        return preg_match('/^(?:margin|padding|scroll-margin|scroll-padding|border)-(?:left|right)|^(?:left|right)$|^border-(?:top|bottom)-(?:left|right)-radius$/', $name) ? self::swap($name) : $name;
    }

    private static function swap(string $text): string
    {
        return strtr($text, ['left' => 'right', 'right' => 'left']);
    }

    private static function value(string $name, string $value): string
    {
        if (in_array($name, ['text-align', 'float', 'clear', 'transform-origin', 'perspective-origin', 'text-align-last'], true))
        {
            return self::swap($value);
        }
        if (in_array($name, ['margin', 'padding', 'inset', 'border-width', 'border-color', 'border-style', 'scroll-padding', 'scroll-margin'], true))
        {
            [$text, $important] = self::important($value);
            $p = self::split($text, ' ');

            return count($p) === 4 ? "$p[0] $p[3] $p[2] $p[1]".$important : $value;
        }
        if ($name === 'border-radius' && !str_contains($value, '/'))
        {
            [$text, $important] = self::important($value);
            $p = self::split($text, ' ');

            return match (count($p)) {
                2       => "$p[1] $p[0]",
                3       => "$p[1] $p[0] $p[1] $p[2]",
                4       => "$p[1] $p[0] $p[3] $p[2]",
                default => $text,
            }.$important;
        }
        if ($name === 'transform')
        {
            $value = preg_replace_callback('~\b(translate3d|translateX|translate|rotate|skewX|skew)(?=\()~', static fn (array $m): string => $m[0], $value);

            return self::calls($value, ['translate', 'translateX', 'translate3d', 'rotate', 'skewX', 'skew'], static fn (array $a): array => [self::minus($a[0])] + $a);
        }
        if ($name === 'translate')
        {
            $p = self::split(trim($value), ' ');
            $p[0] = $p[0] === 'none' ? 'none' : self::minus($p[0]);

            return implode(' ', $p);
        }
        if (in_array($name, ['box-shadow', '-webkit-box-shadow', 'text-shadow'], true))
        {
            return implode(', ', array_map(static fn (string $s): string => preg_replace_callback('~(?<![\w(#.,-])-?(?:\d*\.)?\d+(?:px|r?em)?(?=\s+-?(?:\d*\.)?\d)~', static fn (array $m): string => self::minus($m[0]), $s, 1), self::split($value, ',')));
        }
        if (str_contains($name, 'clip-path') || str_contains($name, 'background') || str_contains($name, 'mask'))
        {
            $value = self::calls($value, ['polygon'], static fn (array $points): array => array_map(static function (string $p): string {
                $xy = self::split(trim($p), ' ');
                if (count($xy) !== 2)
                {
                    return $p;
                }

                return match (true) {
                    in_array($xy[0], ['0', '0%', '0px'], true) => '100%',
                    $xy[0] === '100%' => '0',
                    default           => 'calc(100% - '.(str_starts_with($xy[0], 'calc(') ? substr($xy[0], 4) : $xy[0]).')',
                }.' '.$xy[1];
            }, $points));
            $value = self::calls($value, ['linear-gradient', 'repeating-linear-gradient', '-webkit-linear-gradient'], static function (array $a): array {
                $a[0] = preg_match('~^\s*(-?[\d.]+)deg\s*$~', $a[0], $m) ? rtrim(rtrim(number_format(360 - (float) $m[1], 2, '.', ''), '0'), '.').'deg' : (preg_match('~^\s*to\s~', $a[0]) ? self::swap($a[0]) : $a[0]);

                return $a;
            });
            if ($name === 'background-position' || $name === 'background' || $name === 'mask-position')
            {
                $value = preg_replace_callback('~(?<![\w-])(?:left|right)(?![\w-])~', static fn (array $m): string => self::swap($m[0]), preg_replace('~\bto (left|right)\b~', 'to_$1', $value));
                $value = str_replace(['to_left', 'to_right'], ['to left', 'to right'], $value);
            }
        }

        return $value;
    }

    /** "… !important" apart from the value */
    private static function important(string $value): array
    {
        return preg_match('~^(.*?)(\s*!important\s*)$~s', $value, $m) ? [trim($m[1]), $m[2]] : [trim($value), ''];
    }

    private static function minus(string $x): string
    {
        $x = trim($x);
        if (preg_match('~^([+-]?)((?:\d*\.)?\d+)([a-z%]*)$~i', $x, $m))
        {
            return (float) $m[2] === 0.0 ? $x : ($m[1] === '-' ? '' : '-').$m[2].$m[3];
        }

        return 'calc(-1 * '.(str_starts_with($x, 'calc(') ? substr($x, 4) : $x).')';
    }

    /** splits at a separator outside of brackets */
    private static function split(string $text, string $at): array
    {
        $out = [''];
        $deep = 0;
        foreach (str_split($text) as $c)
        {
            $deep += $c === '(' ? 1 : ($c === ')' ? -1 : 0);
            if ($deep === 0 && ($c === $at || ($at === ' ' && ctype_space($c))))
            {
                $out[] = '';
            }
            else
            {
                $out[count($out) - 1] .= $c;
            }
        }

        return $at === ' ' ? array_values(array_filter($out, static fn (string $p): bool => $p !== '')) : $out;
    }

    /** lets a function change the arguments of css functions with these names */
    private static function calls(string $value, array $names, callable $change): string
    {
        return preg_replace_callback('~(?<![\w-])('.implode('|', array_map('preg_quote', $names)).')(\((?:[^()]++|(?2))*\))~i', static function (array $m) use ($change): string {
            return $m[1].'('.implode(',', $change(self::split(substr($m[2], 1, -1), ','))).')';
        }, $value);
    }
}
