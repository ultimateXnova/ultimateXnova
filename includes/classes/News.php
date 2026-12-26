<?php

/**
 * ultimateXnova: news. Each one says where it appears (public pages, in the game or both), how it looks
 * (default, info, warning, alert) and whether it is also shown as a notice on the login page.
 * In the game the newest one is pinned on top of the overview, every player can close it.
 */

class News
{
    public const SCOPES = ['both', 'public', 'ingame'];

    public const STYLES = ['default', 'info', 'warn', 'alert'];

    /** the news of a list the account has not closed yet */
    public static function notClosed(array $news, int $account_id): array
    {
        if ($news === [] || $account_id <= 0)
        {
            return $news;
        }
        $closed = array_column(Database::get()->select('SELECT news_key FROM %%NEWS_CLOSED%% WHERE account_id = :a;', [':a' => $account_id]), 'news_key');

        return array_values(array_filter($news, static fn (array $n): bool => !in_array((string) $n['key'], $closed, true)));
    }

    /** closes news for the account, on every device and in every universe */
    public static function close(int $account_id, array $keys): void
    {
        foreach (array_slice($keys, 0, 20) as $key)
        {
            if ($account_id > 0 && is_string($key) && preg_match('/^[\w.-]{1,40}$/', $key))
            {
                Database::get()->insert('INSERT IGNORE INTO %%NEWS_CLOSED%% SET account_id = :a, news_key = :k;', [':a' => $account_id, ':k' => $key]);
            }
        }
    }

    /** categories with their icon */
    public const CATEGORIES = ['general' => 'bi-megaphone', 'update' => 'bi-arrow-repeat', 'event' => 'bi-stars', 'maintenance' => 'bi-tools', 'community' => 'bi-people'];

    public static function category(string $value): string
    {
        return isset(self::CATEGORIES[$value]) ? $value : 'general';
    }

    /** labels of the categories in the current language */
    public static function categoryLabels(): array
    {
        global $LNG;
        $out = [];
        foreach (array_keys(self::CATEGORIES) as $key) {
            $out[$key] = $LNG['news_cat_'.$key] ?? ucfirst($key);
        }

        return $out;
    }

    /** allowed languages: code => name */
    public static function languages(): array
    {
        return Language::getAllowedLangs(false);
    }

    public static function lang(string $value, string $fallback = 'de'): string
    {
        return isset(self::languages()[$value]) ? $value : $fallback;
    }

    /** translations of the given news: [news_id][lang] = [title, text] */
    public static function translations(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if ($ids === [])
        {
            return [];
        }
        $out = [];
        foreach (Database::get()->select('SELECT news_id, lang, title, `text` FROM %%NEWS_LANG%% WHERE news_id IN ('.implode(',', $ids).');') as $row)
        {
            $out[(int) $row['news_id']][$row['lang']] = ['title' => $row['title'], 'text' => $row['text']];
        }

        return $out;
    }

    /** the visitor's language first, then English, then the language the news was written in */
    private static function localize(array $rows): array
    {
        global $LNG;
        $want = $LNG instanceof Language ? $LNG->getLanguage() : 'en';
        $tr = self::translations(array_column($rows, 'id'));
        foreach ($rows as &$row)
        {
            $list = $tr[(int) $row['id']] ?? [];
            foreach ([$want, 'en', (string) ($row['lang'] ?? '')] as $code)
            {
                if (isset($list[$code]) && $list[$code]['title'] !== '')
                {
                    $row['title'] = $list[$code]['title'];
                    $row['text'] = $list[$code]['text'];
                    break;
                }
            }
        }
        unset($row);

        return $rows;
    }

    /** tags the editor may produce; everything else is unwrapped (script, style and the like dropped with their content) */
    private const TAGS = ['p', 'br', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote', 'a'];
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'template', 'noscript', 'link', 'meta'];

    /** HTML from the editor, cut down to a few safe tags; links only http(s), mailto or relative */
    public static function sanitize(string $html): string
    {
        $html = trim($html);
        if ($html === '' || !class_exists('DOMDocument'))
        {
            return htmlspecialchars(strip_tags($html), ENT_QUOTES, 'UTF-8');
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="ngroot">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        $root = $doc->getElementById('ngroot');
        if (!$root)
        {
            return htmlspecialchars(strip_tags($html), ENT_QUOTES, 'UTF-8');
        }
        self::clean($root);
        $out = '';
        foreach ($root->childNodes as $child)
        {
            $out .= $doc->saveHTML($child);
        }
        // empty paragraphs at the end (an Enter too many)
        $out = preg_replace('#(<p>(\s|&nbsp;|<br>)*</p>\s*)+$#u', '', trim($out));

        return mb_substr((string) $out, 0, 60000);
    }

    private static function clean(DOMNode $node): void
    {
        for ($child = $node->firstChild; $child; $child = $next)
        {
            $next = $child->nextSibling;
            if ($child instanceof DOMElement)
            {
                $tag = strtolower($child->nodeName);
                if (in_array($tag, self::DROP, true))
                {
                    $node->removeChild($child);
                    continue;
                }
                self::clean($child);
                if (!in_array($tag, self::TAGS, true))
                {
                    // div from the editor becomes a paragraph (unless it holds blocks), anything else is unwrapped
                    $blocks = false;
                    foreach ($child->childNodes as $c)
                    {
                        if ($c instanceof DOMElement && in_array(strtolower($c->nodeName), ['p', 'ul', 'ol', 'h3', 'h4', 'blockquote'], true)) $blocks = true;
                    }
                    if ($tag === 'div' && !$blocks)
                    {
                        $p = $child->ownerDocument->createElement('p');
                        while ($child->firstChild) $p->appendChild($child->firstChild);
                        $node->replaceChild($p, $child);
                        continue;
                    }
                    while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                    $node->removeChild($child);
                    continue;
                }
                $href = $tag === 'a' ? trim($child->getAttribute('href')) : '';
                while ($child->attributes->length) $child->removeAttributeNode($child->attributes->item(0));
                if ($tag === 'a')
                {
                    if ($href === '' || !preg_match('#^(https?://|mailto:|/|\#|(index|game)\.php)#i', $href))
                    {
                        while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                        $node->removeChild($child);
                        continue;
                    }
                    $child->setAttribute('href', $href);
                    if (preg_match('#^https?://#i', $href))
                    {
                        $child->setAttribute('target', '_blank');
                        $child->setAttribute('rel', 'noopener noreferrer');
                    }
                }
            }
            elseif ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE)
            {
                $node->removeChild($child);
            }
        }
    }

    /** news text for output: HTML from the editor as it is, older plain text with line breaks */
    public static function html(string $text): string
    {
        return strpos($text, '<') !== false ? $text : nl2br($text, false);
    }

    public static function scope(string $value): string
    {
        return in_array($value, self::SCOPES, true) ? $value : 'both';
    }

    public static function style(string $value): string
    {
        return in_array($value, self::STYLES, true) ? $value : 'default';
    }

    /** news for the public pages ('public') or the game ('ingame'), newest first */
    public static function forScope(string $where, int $limit = 0, string $category = ''): array
    {
        $cat = $category !== '' && isset(self::CATEGORIES[$category]) ? ' AND category = '.Database::get()->quote($category) : '';
        $rows = Database::get()->select('SELECT id, `user`, `date`, title, `text`, scope, style, on_login, category, lang FROM %%NEWS%%
            WHERE scope IN (\'both\', :w)'.$cat.' ORDER BY `date` DESC, id DESC'.($limit > 0 ? ' LIMIT '.$limit : '').';', [':w' => $where === 'public' ? 'public' : 'ingame']);

        return array_map([self::class, 'present'], self::localize($rows));
    }

    /** notices for the front of the login page */
    public static function forLogin(): array
    {
        $rows = Database::get()->select('SELECT id, `user`, `date`, title, `text`, scope, style, on_login, category, lang FROM %%NEWS%% WHERE on_login = 1 ORDER BY `date` DESC, id DESC LIMIT 3;');

        return array_map([self::class, 'present'], self::localize($rows));
    }

    private static function present(array $row): array
    {
        $row['style'] = self::style((string) $row['style']);
        $row['scope'] = self::scope((string) $row['scope']);
        // a key that changes when the news is edited, so a closed news comes back after a change
        $row['key'] = (int) $row['id'].'-'.(int) $row['date'];
        $row['category'] = self::category((string) ($row['category'] ?? ''));
        $row['cat_label'] = self::categoryLabels()[$row['category']];
        $row['cat_icon'] = self::CATEGORIES[$row['category']];
        $row['icon'] = ['default' => 'bi-megaphone', 'info' => 'bi-info-circle', 'warn' => 'bi-exclamation-triangle', 'alert' => 'bi-exclamation-octagon'][$row['style']];

        return $row;
    }
}
