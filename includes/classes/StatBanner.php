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
 * Statistics banner for forums and websites (userpic.php?id=…).
 * Every player picks a design in the settings (users.banner_style); '' is the first one.
 */
class StatBanner
{
    /** the designs a player can pick, the first is the default */
    public const STYLES = ['nebula', 'hud', 'planet', 'carbon', 'elite', 'crimson'];

    private const W = 560;
    private const H = 95;

    /** @var GdImage */
    private $im;

    private array $font = [];

    public static function style(?string $style): string
    {
        return in_array($style, self::STYLES, true) ? $style : self::STYLES[0];
    }

    public function GetData(int $id): array
    {
        $sql = 'SELECT user.username, user.wons, user.loos, user.draws, user.banner_style,
		stat.total_points, stat.total_rank, stat.total_old_rank, stat.fleet_rank,
		planet.name, planet.galaxy, planet.system, planet.planet, planet.image,
		config.game_name, config.uni_name, config.users_amount, config.ttf_file,
		IFNULL(ally.ally_tag, \'\') AS ally_tag
		FROM %%USERS%% AS user
		INNER JOIN %%USER_POINTS%% AS stat ON stat.id_owner = user.id
		INNER JOIN %%PLANETS%% AS planet ON planet.id = user.id_planet
		INNER JOIN %%CONFIG%% AS config ON config.uni = user.universe
		LEFT JOIN %%ALLIANCE%% AS ally ON ally.id = user.ally_id
		WHERE user.id = :user_id;';

        $user = Database::get()->selectSingle($sql, [
            ':user_id' => $id,
        ]);

        if ($user === false)
        {
            return [];
        }

        return $user;
    }

    public function create(array $data, string $style): void
    {
        $style = self::style($style);
        $dir = ROOT_PATH.'styles/resource/fonts/banner/';
        $this->font = [
            'title' => $dir.'Orbitron-Bold.ttf',
            'bold'  => $dir.'Barlow-Bold.ttf',
            'label' => $dir.'BarlowCondensed-SemiBold.ttf',
            'sub'   => $dir.'BarlowCondensed-Medium.ttf',
        ];
        foreach ($this->font as $file)
        {
            if (!is_file($file))
            {
                $this->BannerError('TTF Font missing!');
            }
        }

        $this->im = imagecreatetruecolor(self::W, self::H);
        imagealphablending($this->im, true);
        // no imageantialias(): with it GD draws lines without their transparency

        $d = $this->facts($data);
        $this->{'draw'.ucfirst($style)}($d);

        if (!isset($_GET['debug']))
        {
            HTTP::sendHeader('Content-type', 'image/png');
        }

        imagepng($this->im, null, 7);
        imagedestroy($this->im);
    }

    /** the numbers every design shows, already formatted */
    private function facts(array $data): array
    {
        global $LNG;
        $fights = (int) $data['wons'] + (int) $data['loos'] + (int) $data['draws'];
        $rank = (int) $data['total_rank'];
        $old = (int) $data['total_old_rank'];

        return [
            'name'   => (string) $data['username'],
            'tag'    => (string) $data['ally_tag'],
            'rank'   => $rank > 0 ? '#'.number_format($rank, 0, ',', '.') : '-',
            'delta'  => ($old > 0 && $rank > 0) ? $old - $rank : 0,
            'points' => $this->num((float) $data['total_points']),
            'fights' => $this->num($fights),
            'wins'   => $this->num((int) $data['wons']),
            'quote'  => number_format($fights > 0 ? $data['wons'] / $fights * 100 : 0, 1, ',', '.').' %',
            'planet' => (string) $data['name'],
            'coords' => '['.$data['galaxy'].':'.$data['system'].':'.$data['planet'].']',
            'game'   => (string) $data['game_name'],
            'uni'    => (string) $data['uni_name'],
            'image'  => preg_match('/^[a-z0-9_]+$/', (string) $data['image']) ? (string) $data['image'] : '',
            'fleet'  => (int) $data['fleet_rank'] > 0 ? '#'.number_format((int) $data['fleet_rank'], 0, ',', '.') : '-',
            'seed'   => crc32($data['username']),
            'l'      => [
                'rank'   => $LNG['ub_rank'],
                'points' => $LNG['ub_points'],
                'fights' => $LNG['ub_fights'],
                'quote'  => $LNG['ub_quote'],
                'wins'   => $LNG['ub_wins'] ?? 'Wins',
                'fleet'  => $LNG['ub_fleets'],
            ],
        ];
    }

    private function num(float $n): string
    {
        if ($n < 10000000)
        {
            return number_format($n, 0, ',', '.');
        }

        return html_entity_decode(shortly_number($n, 1));
    }

    // ---- drawing helpers ------------------------------------------------------------------------

    private function c(int $rgb, int $alpha = 0): int
    {
        return imagecolorallocatealpha($this->im, ($rgb >> 16) & 255, ($rgb >> 8) & 255, $rgb & 255, max(0, min(127, $alpha)));
    }

    private static function mix(int $a, int $b, float $t): int
    {
        $r = (int) round((($a >> 16) & 255) + ((($b >> 16) & 255) - (($a >> 16) & 255)) * $t);
        $g = (int) round((($a >> 8) & 255) + ((($b >> 8) & 255) - (($a >> 8) & 255)) * $t);
        $bl = (int) round(($a & 255) + (($b & 255) - ($a & 255)) * $t);
        return ($r << 16) | ($g << 8) | $bl;
    }

    /** vertical gradient, top colour to bottom colour */
    private function vgrad(int $x0, int $y0, int $x1, int $y1, int $top, int $bottom, int $alpha = 0): void
    {
        $h = max(1, $y1 - $y0);
        for ($y = $y0; $y <= $y1; $y++)
        {
            imageline($this->im, $x0, $y, $x1, $y, $this->c(self::mix($top, $bottom, ($y - $y0) / $h), $alpha));
        }
    }

    /** horizontal fade with its own opacity at both ends (127 = clear) */
    private function hfade(int $x0, int $x1, int $rgb, int $alpha0, int $alpha1, int $y0 = 0, int $y1 = self::H - 1): void
    {
        $w = max(1, $x1 - $x0);
        for ($x = $x0; $x <= $x1; $x++)
        {
            imageline($this->im, $x, $y0, $x, $y1, $this->c($rgb, (int) round($alpha0 + ($alpha1 - $alpha0) * ($x - $x0) / $w)));
        }
    }

    /** soft round light: many faint discs on top of each other */
    private function glow(int $cx, int $cy, int $r, int $rgb, float $squash = 0.6, int $steps = 26): void
    {
        for ($i = $steps; $i > 0; $i--)
        {
            $rr = (int) round($r * $i / $steps);
            imagefilledellipse($this->im, $cx, $cy, 2 * $rr, (int) round(2 * $rr * $squash), $this->c($rgb, 122));
        }
    }

    private function stars(int $seed, int $count, int $tint = 0xffffff): void
    {
        mt_srand($seed);
        for ($i = 0; $i < $count; $i++)
        {
            $x = mt_rand(0, self::W - 1);
            $y = mt_rand(0, self::H - 1);
            imagesetpixel($this->im, $x, $y, $this->c(self::mix($tint, 0xffffff, mt_rand(0, 100) / 100), mt_rand(20, 100)));
            if (mt_rand(0, 30) === 0)
            {
                $c = $this->c(0xffffff, 70);
                imagesetpixel($this->im, $x - 1, $y, $c);
                imagesetpixel($this->im, $x + 1, $y, $c);
                imagesetpixel($this->im, $x, $y - 1, $c);
                imagesetpixel($this->im, $x, $y + 1, $c);
                imagesetpixel($this->im, $x, $y, $this->c(0xffffff, 0));
            }
        }
        mt_srand();
    }

    private function grain(int $seed, int $count, int $alpha): void
    {
        mt_srand($seed ^ 0x5bd1e995);
        for ($i = 0; $i < $count; $i++)
        {
            imagesetpixel($this->im, mt_rand(0, self::W - 1), mt_rand(0, self::H - 1), $this->c(mt_rand(0, 1) ? 0xffffff : 0x000000, $alpha));
        }
        mt_srand();
    }

    /** Orbitron has no umlauts: names with other letters use Barlow */
    private function titleFont(string $text): string
    {
        return preg_match('/^[\x20-\x7E]*$/', $text) ? $this->font['title'] : $this->font['bold'];
    }

    private function width(float $size, string $font, string $text): int
    {
        $b = imagettfbbox($size, 0, $font, $text);
        return (int) ($b[2] - $b[0]);
    }

    /** text with an optional soft shadow; align l, r or c; returns its width */
    private function text(float $size, int $x, int $y, int $rgb, string $font, string $text, string $align = 'l', int $alpha = 0, int $shadow = 60): int
    {
        $w = $this->width($size, $font, $text);
        if ($align === 'r')
        {
            $x -= $w;
        }
        elseif ($align === 'c')
        {
            $x -= intdiv($w, 2);
        }

        if ($shadow < 127)
        {
            imagettftext($this->im, $size, 0, $x + 1, $y + 1, $this->c(0x000000, $shadow), $font, $text);
        }
        imagettftext($this->im, $size, 0, $x, $y, $this->c($rgb, $alpha), $font, $text);

        return $w;
    }

    /** name in the title font, alliance tag next to it */
    private function name(array $d, int $x, int $y, float $size, int $rgb, int $tagRgb, int $maxW = 330): void
    {
        $font = $this->titleFont($d['name']);
        while ($size > 10 && $this->width($size, $font, $d['name']) > $maxW)
        {
            $size -= 1;
        }
        $w = $this->text($size, $x, $y, $rgb, $font, $d['name']);
        if ($d['tag'] !== '')
        {
            $this->text(12, $x + $w + 8, $y - 1, $tagRgb, $this->font['label'], '['.$d['tag'].']');
        }
    }

    /** small triangle and number: places won (up) or lost (down) since the last update */
    private function delta(int $x, int $y, int $delta, string $align = 'l'): void
    {
        if ($delta === 0)
        {
            return;
        }
        $up = $delta > 0;
        $col = $up ? 0x4fdc7b : 0xff5a5a;
        $txt = (string) abs($delta);
        $w = 9 + $this->width(9, $this->font['label'], $txt);
        if ($align === 'r')
        {
            $x -= $w;
        }
        $pts = $up ? [$x, $y, $x + 7, $y, $x + 3, $y - 6] : [$x, $y - 6, $x + 7, $y - 6, $x + 3, $y];
        imagefilledpolygon($this->im, $pts, $this->c($col));
        $this->text(9, $x + 9, $y + 1, $col, $this->font['label'], $txt, 'l', 0, 127);
    }

    /** label above, value below */
    private function stat(int $x, int $y, string $label, string $value, int $labelRgb, int $valueRgb, string $align = 'l', float $size = 12.5): void
    {
        $this->text(8, $x, $y, $labelRgb, $this->font['label'], mb_strtoupper($label), $align, 0, 127);
        $this->text($size, $x, $y + 16, $valueRgb, $this->font['bold'], $value, $align);
    }

    private function statRow(array $d, array $cols, int $x, int $labelRgb, int $valueRgb): void
    {
        foreach ($cols as [$key, $value])
        {
            $this->stat($x, 70, $d['l'][$key], $value, $labelRgb, $valueRgb);
            $x += max(92, $this->width(12.5, $this->font['bold'], $value) + 26);
        }
    }

    /** the standard arrangement: name and planet on the left, numbers below, rank large on the right */
    private function layoutHero(array $d, array $t): void
    {
        $x = $t['x'] ?? 22;
        $this->name($d, $x, 32, 17, $t['name'], $t['accent']);
        $this->text(10.5, $x, 50, $t['sub'], $this->font['sub'], $d['planet'].'  '.$d['coords'].'  ·  '.$d['uni'], 'l', 0, 90);
        $this->statRow($d, $t['cols'] ?? [['points', $d['points']], ['fights', $d['fights']], ['quote', $d['quote']]], $x, $t['label'], $t['value']);

        $r = self::W - 18;
        $label = mb_strtoupper($d['l']['rank']);
        $this->text(8, $r, 22, $t['label'], $this->font['label'], $label, 'r', 0, 127);
        $size = 25;
        while ($size > 14 && $this->width($size, $this->font['title'], $d['rank']) > 150)
        {
            $size -= 1;
        }
        $this->text($size, $r, 56, $t['rank'], $this->font['title'], $d['rank'], 'r', 0, 40);
        $this->delta($r - $this->width(8, $this->font['label'], $label) - 8, 22, $d['delta'], 'r');
        $this->logo($r, 68, 20, $t['logo'] ?? null, 90);
    }

    /** boxes in a row along the bottom */
    private function boxes(array $items, int $y0, int $y1, int $fill, int $fillA, int $line, int $lineA, int $labelRgb, int $valueRgb, int $x0 = 14, int $x1 = self::W - 14, int $gap = 6): void
    {
        $n = count($items);
        $w = (int) floor(($x1 - $x0 - $gap * ($n - 1)) / $n);
        foreach (array_values($items) as $i => [$label, $value, $hl])
        {
            $bx = $x0 + $i * ($w + $gap);
            imagefilledrectangle($this->im, $bx, $y0, $bx + $w, $y1, $this->c($fill, $fillA));
            imagerectangle($this->im, $bx, $y0, $bx + $w, $y1, $this->c($line, $lineA));
            imageline($this->im, $bx, $y0, $bx + 10, $y0, $this->c($line, 0));
            $this->text(7.5, $bx + 8, $y0 + 12, $labelRgb, $this->font['label'], mb_strtoupper($label), 'l', 0, 127);
            $this->text(12, $bx + 8, $y1 - 6, $hl ?: $valueRgb, $this->font['bold'], $value, 'l', 0, 80);
        }
    }

    private function frame(int $rgb, int $alpha = 0, int $inset = 0): void
    {
        imagerectangle($this->im, $inset, $inset, self::W - 1 - $inset, self::H - 1 - $inset, $this->c($rgb, $alpha));
    }

    /** the game logo (white, or tinted), its right edge at $right */
    private function logo(int $right, int $top, int $height, ?int $tint = null, int $opacity = 100): void
    {
        $file = ROOT_PATH.'styles/resource/images/banner/logo.png';
        $src = is_file($file) ? @imagecreatefrompng($file) : false;
        if (!$src)
        {
            return;
        }
        $w = (int) round(imagesx($src) * $height / imagesy($src));
        $logo = imagecreatetruecolor($w, $height);
        imagealphablending($logo, false);
        imagesavealpha($logo, true);
        imagefilledrectangle($logo, 0, 0, $w, $height, imagecolorallocatealpha($logo, 0, 0, 0, 127));
        imagecopyresampled($logo, $src, 0, 0, 0, 0, $w, $height, imagesx($src), imagesy($src));
        imagedestroy($src);
        if ($tint !== null || $opacity < 100)
        {
            for ($y = 0; $y < $height; $y++)
            {
                for ($x = 0; $x < $w; $x++)
                {
                    $px = imagecolorat($logo, $x, $y);
                    $a = ($px >> 24) & 127;
                    if ($a === 127)
                    {
                        continue;
                    }
                    $rgb = $tint ?? ($px & 0xffffff);
                    $a = (int) round(127 - (127 - $a) * $opacity / 100);
                    imagesetpixel($logo, $x, $y, imagecolorallocatealpha($logo, ($rgb >> 16) & 255, ($rgb >> 8) & 255, $rgb & 255, $a));
                }
            }
        }
        imagecopy($this->im, $logo, $right - $w, $top, 0, 0, $w, $height);
        imagedestroy($logo);
    }

    private function subline(array $d): string
    {
        return $d['planet'].' '.$d['coords'].' · '.$d['uni'];
    }

    // ---- the designs ----------------------------------------------------------------------------

    /** violet and blue nebula, stars, orange edge */
    private function drawNebula(array $d): void
    {
        $this->vgrad(0, 0, self::W - 1, self::H - 1, 0x0b0820, 0x150a2c);
        $this->glow(430, 10, 230, 0x7b3fe4, 0.55);
        $this->glow(150, 100, 210, 0x1f63d8, 0.5);
        $this->glow(530, 90, 90, 0xe8892c, 0.7, 18);
        $this->glow(300, 40, 120, 0xc0389a, 0.4, 14);
        $this->stars($d['seed'], 190, 0xbfc8ff);
        $this->hfade(0, 260, 0x05040e, 50, 127);
        $this->hfade(0, 4, 0xe8892c, 0, 0);
        $this->frame(0x6f55c8, 90);
        $this->layoutHero($d, ['name' => 0xffffff, 'accent' => 0xffa64d, 'sub' => 0xb9b3e0, 'label' => 0x9d93d6, 'value' => 0xffffff, 'rank' => 0xffc078]);
    }

    /** cockpit display: grid, scan lines, cyan brackets and value boxes */
    private function drawHud(array $d): void
    {
        $this->vgrad(0, 0, self::W - 1, self::H - 1, 0x04101a, 0x0a1d2c);
        $this->glow(470, 30, 160, 0x0f5f8a, 0.5, 18);
        for ($x = 0; $x < self::W; $x += 14)
        {
            imageline($this->im, $x, 0, $x, self::H, $this->c(0x2aa8d8, 116));
        }
        for ($y = 4; $y < self::H; $y += 14)
        {
            imageline($this->im, 0, $y, self::W, $y, $this->c(0x2aa8d8, 116));
        }
        // radar in the top right corner
        $rx = self::W - 40;
        foreach ([24, 16, 8] as $r)
        {
            imageellipse($this->im, $rx, 26, 2 * $r, 2 * $r, $this->c(0x3fd0ff, 85));
        }
        imageline($this->im, $rx - 26, 26, $rx + 26, 26, $this->c(0x3fd0ff, 100));
        imageline($this->im, $rx, 2, $rx, 50, $this->c(0x3fd0ff, 100));
        imagefilledarc($this->im, $rx, 26, 48, 48, 300, 345, $this->c(0x3fd0ff, 95), IMG_ARC_PIE);
        mt_srand($d['seed']);
        for ($i = 0; $i < 3; $i++)
        {
            imagefilledellipse($this->im, $rx + mt_rand(-16, 16), 26 + mt_rand(-14, 14), 3, 3, $this->c(0xffb347, 0));
        }
        mt_srand();
        for ($y = 0; $y < self::H; $y += 3)
        {
            imageline($this->im, 0, $y, self::W, $y, $this->c(0x000000, 108));
        }
        // corner brackets
        $b = $this->c(0x3fd0ff, 0);
        foreach ([[2, 2, 1, 1], [self::W - 3, 2, -1, 1], [2, self::H - 3, 1, -1], [self::W - 3, self::H - 3, -1, -1]] as [$x, $y, $sx, $sy])
        {
            imageline($this->im, $x, $y, $x + 12 * $sx, $y, $b);
            imageline($this->im, $x, $y, $x, $y + 9 * $sy, $b);
        }

        $this->name($d, 16, 28, 15, 0xe6f7ff, 0x3fd0ff, 300);
        $this->text(9.5, 16, 44, 0x7fb6cf, $this->font['sub'], $this->subline($d), 'l', 0, 127);
        $this->logo(self::W - 80, 4, 15, 0xbfeeff, 95);
        $this->text(8, self::W - 80, 28, 0x7fb6cf, $this->font['label'], 'ONLINE  ·  '.date('d.m.Y'), 'r', 30, 127);
        $this->delta(self::W - 80, 42, $d['delta'], 'r');

        $this->boxes([
            [$d['l']['rank'], $d['rank'], 0xffc46b],
            [$d['l']['points'], $d['points'], 0],
            [$d['l']['fleet'], $d['fleet'], 0],
            [$d['l']['fights'], $d['fights'], 0],
            [$d['l']['quote'], $d['quote'], 0],
        ], 54, 86, 0x0b2a3e, 40, 0x3fd0ff, 70, 0x6fb3d0, 0xe6f7ff);
    }

    /** the player's home planet fills the right side */
    private function drawPlanet(array $d): void
    {
        $this->vgrad(0, 0, self::W - 1, self::H - 1, 0x07090e, 0x0d1118);
        $file = ROOT_PATH.'styles/theme/nextgen/planeten/banner/'.$d['image'].'.jpg';
        $src = ($d['image'] !== '' && is_file($file)) ? @imagecreatefromjpeg($file) : false;
        $dw = 380;
        if ($src)
        {
            // a wide strip from the middle of the square picture
            $sw = imagesx($src);
            $sh = imagesy($src);
            $cropH = (int) round($sw * self::H / $dw);
            imagecopyresampled($this->im, $src, self::W - $dw, 0, 0, (int) (($sh - $cropH) * 0.45), $dw, self::H, $sw, $cropH);
            imagedestroy($src);
        }
        else
        {
            $this->glow(470, 50, 160, 0x2f6fb0, 0.6);
            $this->stars($d['seed'], 120);
        }
        $this->hfade(self::W - $dw, self::W - 110, 0x07090e, 0, 127);
        $this->hfade(self::W - 190, self::W - 1, 0x07090e, 127, 45);
        $this->vgrad(0, 62, self::W - 1, self::H - 1, 0x07090e, 0x07090e, 95);
        $this->hfade(0, 3, 0x6fc3ff, 0, 0);
        $this->layoutHero($d, ['name' => 0xffffff, 'accent' => 0x8fd3ff, 'sub' => 0xa9b8c8, 'label' => 0x9fb6cc, 'value' => 0xffffff, 'rank' => 0xffffff]);
    }

    /** dark carbon weave, orange stripe, flat value boxes */
    private function drawCarbon(array $d): void
    {
        imagefilledrectangle($this->im, 0, 0, self::W, self::H, $this->c(0x111317));
        $a = $this->c(0x181b20);
        $b = $this->c(0x0c0e11);
        for ($y = 0; $y < self::H; $y += 4)
        {
            for ($x = 0; $x < self::W; $x += 4)
            {
                $odd = (($x >> 2) + ($y >> 2)) & 1;
                imagefilledrectangle($this->im, $x, $y, $x + 1, $y + 3, $odd ? $a : $b);
                imagefilledrectangle($this->im, $x + 2, $y, $x + 3, $y + 3, $odd ? $b : $a);
            }
        }
        $this->vgrad(0, 0, self::W - 1, 44, 0xffffff, 0xffffff, 122);
        imagefilledrectangle($this->im, 0, 0, 5, self::H, $this->c(0xe8892c));
        imageline($this->im, 6, 0, 6, self::H, $this->c(0xffb36b, 40));
        imageline($this->im, 0, self::H - 1, self::W, self::H - 1, $this->c(0xe8892c, 50));

        $this->name($d, 20, 29, 15, 0xffffff, 0xe8892c, 320);
        $this->text(9.5, 20, 45, 0x8c9299, $this->font['sub'], $this->subline($d), 'l', 0, 127);
        $this->logo(self::W - 14, 6, 18);
        $this->delta(self::W - 14, 38, $d['delta'], 'r');

        $this->boxes([
            [$d['l']['rank'], $d['rank'], 0xe8892c],
            [$d['l']['points'], $d['points'], 0],
            [$d['l']['fights'], $d['fights'], 0],
            [$d['l']['wins'], $d['wins'], 0],
            [$d['l']['quote'], $d['quote'], 0],
        ], 54, 86, 0x1b1e23, 10, 0x30353d, 0, 0x7e858e, 0xf1f1f1, 20);
    }

    /** black and gold, the rank on a medal */
    private function drawElite(array $d): void
    {
        $this->vgrad(0, 0, self::W - 1, self::H - 1, 0x0d0b07, 0x1b150b);
        $this->glow(120, 0, 220, 0x7a5a1e, 0.45, 20);
        for ($x = -self::H; $x < self::W; $x += 9)
        {
            imageline($this->im, $x, self::H, $x + self::H, 0, $this->c(0xd4a64a, 123));
        }
        $this->frame(0xd4a64a, 20, 2);
        $this->frame(0x8a6a2a, 50, 5);

        // medal
        $mx = self::W - 58;
        $my = 47;
        for ($r = 34; $r > 0; $r--)
        {
            imagefilledellipse($this->im, $mx, $my, 2 * $r, 2 * $r, $this->c(self::mix(0x7a5a1e, 0xf6dc8a, (34 - $r) / 34)));
        }
        imageellipse($this->im, $mx, $my, 58, 58, $this->c(0x5a3f10, 30));
        imageellipse($this->im, $mx, $my, 72, 72, $this->c(0xf6dc8a, 40));
        $size = 16;
        while ($size > 8 && $this->width($size, $this->font['title'], $d['rank']) > 52)
        {
            $size -= 1;
        }
        $this->text($size, $mx, $my + (int) ($size / 2), 0x2a1c04, $this->font['title'], $d['rank'], 'c', 0, 127);
        $this->text(7.5, $mx, $my + 22, 0x4a3410, $this->font['label'], mb_strtoupper($d['l']['rank']), 'c', 0, 127);
        $this->delta($mx - 44, 88, $d['delta'], 'r');

        $this->name($d, 22, 33, 17, 0xf6e7c1, 0xd4a64a, 300);
        $this->text(10.5, 22, 51, 0xb79b62, $this->font['sub'], $d['planet'].'  '.$d['coords'].'  ·  '.$d['uni'], 'l', 0, 100);
        $this->statRow($d, [['points', $d['points']], ['fights', $d['fights']], ['quote', $d['quote']]], 22, 0xc9a557, 0xfff1cc);
        $this->logo($mx - 46, 8, 18, 0xe9c877);
    }

    /** battle red with warning stripes, the fights first */
    private function drawCrimson(array $d): void
    {
        $this->vgrad(0, 0, self::W - 1, self::H - 1, 0x12050a, 0x26080f);
        $this->glow(0, 40, 240, 0x8a0f22, 0.5, 22);
        $this->glow(self::W, 0, 160, 0x5a0a18, 0.6, 16);
        $this->grain($d['seed'], 1400, 100);
        // stripes along the bottom edge
        $y0 = self::H - 7;
        imagefilledrectangle($this->im, 0, $y0, self::W, self::H, $this->c(0x0a0204));
        for ($x = -10; $x < self::W; $x += 16)
        {
            imagefilledpolygon($this->im, [$x, self::H, $x + 8, self::H, $x + 15, $y0, $x + 7, $y0], $this->c(0xd8233a, 20));
        }
        imageline($this->im, 0, $y0 - 1, self::W, $y0 - 1, $this->c(0xff3b4a, 40));
        $this->hfade(0, 4, 0xff3b4a, 0, 0, 0, $y0 - 2);

        $this->layoutHero($d, [
            'name' => 0xffffff, 'accent' => 0xff5a68, 'sub' => 0xd2a0a6, 'label' => 0xe0707c, 'value' => 0xffffff, 'rank' => 0xff6b78,
            'cols' => [['fights', $d['fights']], ['wins', $d['wins']], ['quote', $d['quote']], ['points', $d['points']]],
        ]);
    }

    public function BannerError(string $msg): void
    {
        HTTP::sendHeader('Content-type', 'image/jpg');
        $im = imagecreate(450, 80);
        $text_color = imagecolorallocate($im, 233, 14, 91);
        imagestring($im, 3, 5, 5, $msg, $text_color);
        imagejpeg($im);
        imagedestroy($im);
        exit;
    }
}
