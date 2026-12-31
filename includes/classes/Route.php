<?php

/**
 *  ultimateXnova
 *
 * Short addresses: /news instead of index.php?page=news, /game/shipyard/fleet instead of game.php?page=shipyard&mode=fleet.
 * The rules in .htaccess send them to index.php and game.php and set UXN_PRETTY (nginx: see nginx.md); start() turns the address
 * back into the long one before anything else reads it. Without the rules everything keeps its long address, which stays valid
 * in any case. scripts/base/keep.js does the same for the address bar.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
class Route
{
    /** public pages with a short address; the same list is in .htaccess, nginx.md and keep.js */
    public const PUBLIC = ['register', 'news', 'wiki', 'rules', 'disclaimer', 'privacy', 'banList', 'battleHall', 'screens', 'lostPassword'];

    private static bool $on = false;
    private static bool $short = false;

    public static function start(): void
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $base = str_replace(['\\', '//'], '/', dirname((string) $_SERVER['SCRIPT_NAME']).'/');
        $file = basename((string) $_SERVER['SCRIPT_NAME']);
        self::$on = !empty($_SERVER['UXN_PRETTY'] ?? $_SERVER['REDIRECT_UXN_PRETTY'] ?? $_SERVER['REDIRECT_REDIRECT_UXN_PRETTY'] ?? '')
            && !preg_match('~/uni\d+/~', $path);
        if (!str_starts_with($path, $base) || !in_array($file, ['index.php', 'game.php'], true))
        {
            return;
        }

        $rest = substr($path, strlen($base));
        if ($file === 'game.php' && preg_match('~^game/([A-Za-z0-9-]+)(?:/([A-Za-z0-9_-]+))?/?$~', $rest, $m))
        {
            $query = ['page' => self::name($m[1])] + (isset($m[2]) ? ['mode' => $m[2]] : []);
        }
        elseif ($file === 'index.php' && preg_match('~^([a-z-]+)/?$~', $rest, $m) && in_array(self::name($m[1]), self::PUBLIC, true))
        {
            $query = ['page' => self::name($m[1])];
        }
        else
        {
            return;
        }

        self::$short = true;
        $_GET = $query + $_GET;
        $_REQUEST = $query + $_REQUEST;
        $_SERVER['QUERY_STRING'] = http_build_query($_GET);
        $_SERVER['REQUEST_URI'] = $base.$file.'?'.$_SERVER['QUERY_STRING'];
    }

    public static function on(): bool
    {
        return self::$on;
    }

    private static function slug(string $page): string
    {
        return strtolower((string) preg_replace('~(?<=[a-z0-9])[A-Z]~', '-$0', $page));
    }

    private static function name(string $slug): string
    {
        return (string) preg_replace_callback('~-([a-z0-9])~', static fn (array $m): string => strtoupper($m[1]), $slug);
    }

    /** index.php?page=news&x=1 => news?x=1; anything without a short address stays as it is */
    public static function nice(string $url): string
    {
        if (!self::$on || !preg_match('~^(?:\./)?index\.php(?:\?([^#]*))?(#.*)?$~', $url, $m))
        {
            return $url;
        }
        parse_str($m[1] ?? '', $query);
        $page = ($query['page'] ?? '') === '' ? 'index' : $query['page'];
        if (isset($query['ajax']) || !is_string($page) || ($page !== 'index' && !in_array($page, self::PUBLIC, true)))
        {
            return $url;
        }
        unset($query['page']);

        return ($page === 'index' ? './' : self::slug($page)).($query === [] ? '' : '?'.http_build_query($query)).($m[2] ?? '');
    }

    /** the links of a public page with their short addresses */
    public static function links(string $html): string
    {
        return !self::$on ? $html : (string) preg_replace_callback('~(<a\b[^>]*?\shref=")((?:\./)?(?:index\.php)?\?[^"]*|(?:\./)?index\.php)(")~',
            static function (array $m): string {
                $url = html_entity_decode($m[2], ENT_QUOTES);

                return $m[1].htmlspecialchars(self::nice($url[0] === '?' ? 'index.php'.$url : $url), ENT_QUOTES).$m[3];
            }, $html);
    }

    /** relative addresses count from the main folder, no matter how deep the short address is */
    public static function baseTag(string $file): string
    {
        return self::$on ? '<base href="'.htmlspecialchars(HTTP_BASE.$file, ENT_QUOTES).'" data-nice>' : '';
    }

    /** an old address of a public page is sent on for good, so that search engines only know the short one */
    public static function moveOn(string $page): void
    {
        if (self::$on && !self::$short && $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['page']) && !isset($_GET['mode']) && !isset($_GET['ajax'])
            && ($page === 'index' || in_array($page, self::PUBLIC, true)))
        {
            $url = self::nice('index.php?'.http_build_query($_GET));
            header('Location: '.PROTOCOL.HTTP_HOST.HTTP_BASE.preg_replace('~^\./~', '', $url), true, 301);
            exit;
        }
    }
}
