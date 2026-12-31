<?php

/**
 *  ultimateXnova
 *
 * Keeps insults, racist and Nazi terms out of player names, also when they are written with digits,
 * accents, look-alike letters, repeated letters, gaps or a typing mistake.
 * The words are in includes/data/blocked_names.php.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class NameGuard
{
    /** What may stand for a letter; a capital letter in the word list means exactly this letter */
    private const LETTERS = [
        'a' => '[a4]+', 'b' => '[b8]+', 'c' => '[ck]+', 'e' => '[e3]+', 'g' => '[g9q]+', 'i' => '[i1yj]+', 'k' => '[kq]+', 'l' => '[l1]+',
        'o' => '[o0]+', 's' => '[s5z]+', 't' => '[t7]+', 'u' => '[uv]+', 'w' => '[wv]+', 'x' => '(?:x+|[ck]+s+)', 'z' => '[z2s]+',
        'Z' => '[z2]+', 'S' => '[s5]+',
    ];

    private const DIGITS = ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b', '9' => 'g'];

    /** Accents and Cyrillic or Greek letters that look like Latin ones */
    private const PLAIN = [
        'a' => 'àáâãäåāăąǎαа', 'b' => 'ƀβвь', 'c' => 'çćĉċčсϲ', 'd' => 'ďđðԁ', 'e' => 'èéêëēĕėęěεеёєҽ', 'f' => 'ƒ', 'g' => 'ĝğġģǧɡ', 'h' => 'ĥħһн',
        'i' => 'ìíîïĩīĭįıǐιіїɩ', 'j' => 'ĵј', 'k' => 'ķĸκкқ', 'l' => 'ĺļľŀłӏ', 'm' => 'м', 'n' => 'ñńņňŉηпи', 'o' => 'òóôõöøōŏőǒοоө', 'p' => 'ρрþ',
        'r' => 'ŕŗřг', 's' => 'śŝşšșѕ', 't' => 'ţťŧțτт', 'u' => 'ùúûüũūŭůűųǔυц', 'v' => 'νѵ', 'w' => 'ŵωшщԝ', 'x' => 'χх', 'y' => 'ýÿŷγуў', 'z' => 'źżžƶ',
        'ss' => 'ß', 'ae' => 'æ', 'oe' => 'œ',
    ];

    /** Latin letters and digits that look like Cyrillic ones */
    private const CYRILLIC = [
        'a' => 'а', 'b' => 'в', 'c' => 'с', 'e' => 'е', 'h' => 'н', 'k' => 'к', 'm' => 'м', 'o' => 'о', 'p' => 'р', 't' => 'т', 'x' => 'х', 'y' => 'у',
        'ё' => 'е', 'і' => 'и', '0' => 'о', '3' => 'з', '4' => 'ч', '6' => 'б',
    ];

    private static ?array $words = null;

    public static function allows(string $name): bool
    {
        $words = self::words();
        foreach (array_unique([$name, preg_replace('/(?<=\p{Ll})(?=\p{Lu})/u', ' ', $name)]) as $reading)
        {
            $reading = mb_strtolower(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $reading));
            // "f u c k" is one word
            $reading = preg_replace_callback('/(?<![^ ])[^ ](?: [^ ])+(?![^ ])/u', static fn (array $m): string => str_replace(' ', '', $m[0]), trim($reading));

            foreach ($words['exact'] as $i => $pattern)
            {
                $text = $i === 0 ? str_replace(' ', '', $reading) : $reading;
                if (preg_match($pattern, $text) || preg_match($pattern, strtr($text, self::CYRILLIC)))
                {
                    return false;
                }
            }

            $latin = strtr($reading, $words['plain']);
            foreach ([$latin, strtr($latin, ['ae' => 'a', 'oe' => 'o'])] as $text)
            {
                $text = preg_replace($words['safe'], ' ', $text);
                if (preg_match($words['pattern'], $text)
                    || preg_match($words['joined'], str_replace(' ', '', $text))
                    || self::misspelt($text, $words['typo'], $words['no_typo']))
                {
                    return false;
                }
            }
        }

        return true;
    }

    /** One letter wrong, missing or too many in one of the long words */
    private static function misspelt(string $text, array $typo, array $fine): bool
    {
        foreach (preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY) as $part)
        {
            $part = strtr(trim($part, '0..9'), self::DIGITS);
            if (strlen($part) < 5 || isset($fine[$part]))
            {
                continue;
            }
            foreach ($typo as $word)
            {
                if ($part[0] === $word[0] && abs(strlen($part) - strlen($word)) < 2 && levenshtein($part, $word) < 2)
                {
                    return true;
                }
            }
        }

        return false;
    }

    private static function words(): array
    {
        if (self::$words !== null)
        {
            return self::$words;
        }
        $list = require __DIR__.'/../data/blocked_names.php';

        $plain = [];
        foreach (self::PLAIN as $letter => $others)
        {
            foreach (mb_str_split($others) as $other)
            {
                $plain[$other] = $letter;
            }
        }

        $anywhere = array_map([self::class, 'pattern'], $list['anywhere']);
        $long = array_map([self::class, 'pattern'], array_filter($list['anywhere'], static fn (string $word): bool => strlen($word) > 5));
        $begin = array_map([self::class, 'pattern'], $list['begin']);
        $whole = array_map([self::class, 'pattern'], $list['whole']);

        return self::$words = [
            'plain'   => $plain,
            'pattern' => '/'.implode('|', $anywhere).'|(?<![a-z])(?:'.implode('|', $begin).')|(?<![a-z])(?:'.implode('|', $whole).')(?![a-z])/',
            'joined'  => '/'.implode('|', $long).'|^[0-9]*(?:'.implode('|', $whole).')[0-9]*$/',
            'safe'    => '/'.implode('|', $list['safe']).'/',
            'typo'    => $list['typo'],
            'no_typo' => array_flip($list['no_typo']),
            'exact'   => [
                '/'.implode('|', $list['exact']).'/u',
                '/(?<!\p{L})(?:'.implode('|', $list['exact_begin']).')/u',
                '/(?<!\p{L})(?:'.implode('|', $list['exact_whole']).')(?!\p{L})/u',
            ],
        ];
    }

    private static function pattern(string $word): string
    {
        $word = preg_replace_callback('/sch|ck|([a-z])\1|[a-zA-Z]/', static function (array $m): string {
            $letter = $m[0][0];

            return match (true)
            {
                $m[0] === 'sch'     => '[s5z]+[ck]*h+',
                $m[0] === 'ck'      => '(?:[ck]+k|kk)+',
                strlen($m[0]) === 2 => str_replace('+', '{2,}', self::LETTERS[$letter] ?? $letter.'+'),
                $m[0] === 'f'       => '(?:f|ph)+',
                default             => self::LETTERS[$letter] ?? strtolower($letter).'+',
            };
        }, $word);

        return $word;
    }
}
