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
 *
 */
class ShowNewsPage extends AbstractAdminPage
{
    protected string $page_scope = 'global';

    public function __construct()
    {
        parent::__construct();
    }

    /** list of all news with the form on top: empty for a new one, filled when one is edited */
    public function show(array $edit = []): void
    {
        global $LNG, $USER;

        $news_list = [];
        foreach (Database::get()->select('SELECT * FROM %%NEWS%% ORDER BY `date` DESC, id DESC;') as $c_news)
        {
            $news_list[] = [
                'id'       => (int) $c_news['id'],
                'title'    => $c_news['title'],
                'date'     => _date($LNG['php_tdformat'], $c_news['date'], $USER['timezone']),
                'user'     => $c_news['user'],
                'scope'    => $LNG['nws_scope_'.News::scope((string) $c_news['scope'])],
                'style'    => News::style((string) $c_news['style']),
                'style_l'  => $LNG['nws_style_'.News::style((string) $c_news['style'])],
                'on_login' => (int) $c_news['on_login'] === 1,
                'category' => News::categoryLabels()[News::category((string) $c_news['category'])],
                'confirm'  => sprintf($LNG['nws_confirm'], $c_news['title']),
            ];
        }

        // one block per language: the admin's own language and English by default, plus every translation the news has
        $all = News::languages();
        $base = News::lang((string) ($edit['lang'] ?? $USER['lang']), 'de');
        $tr = !empty($edit['id']) ? (News::translations([(int) $edit['id']])[(int) $edit['id']] ?? []) : [];
        if (!empty($edit['id']) && !isset($tr[$base]))
        {
            $tr[$base] = ['title' => $edit['title'], 'text' => $edit['text']];
        }
        $codes = array_values(array_unique(array_merge([$base, 'en'], array_keys($tr))));
        $news_langs = [];
        foreach ($codes as $code)
        {
            if (!isset($all[$code]))
            {
                continue;
            }
            $news_langs[] = ['code' => $code, 'name' => $all[$code], 'base' => $code === $base, 'title' => $tr[$code]['title'] ?? '', 'text' => htmlspecialchars(News::html((string) ($tr[$code]['text'] ?? '')), ENT_QUOTES, 'UTF-8')];
        }

        $this->assign([
            'news_langs'  => $news_langs,
            'news_more'   => array_diff_key($all, array_flip($codes)),
            'news_base'   => $base,
            'news_editor' => json_encode([
                'bold' => $LNG['nws_ed_bold'], 'italic' => $LNG['nws_ed_italic'], 'underline' => $LNG['nws_ed_underline'], 'strike' => $LNG['nws_ed_strike'],
                'h3' => $LNG['nws_ed_heading'], 'p' => $LNG['nws_ed_paragraph'], 'ul' => $LNG['nws_ed_ul'], 'ol' => $LNG['nws_ed_ol'], 'quote' => $LNG['nws_ed_quote'],
                'link' => $LNG['nws_ed_link'], 'unlink' => $LNG['nws_ed_unlink'], 'clear' => $LNG['nws_ed_clear'], 'url' => $LNG['nws_ed_url'],
                'title' => $LNG['nws_title'], 'content' => $LNG['nws_content'],
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE),
            'news_list'   => $news_list,
            'news_edit'   => $edit + ['id' => 0, 'title' => '', 'text' => '', 'scope' => 'both', 'style' => 'default', 'on_login' => 0, 'category' => 'general'],
            'news_cats'   => News::categoryLabels(),
            'news_scopes' => array_combine(News::SCOPES, array_map(static fn ($s) => $LNG['nws_scope_'.$s], News::SCOPES)),
            'news_styles' => array_combine(News::STYLES, array_map(static fn ($s) => $LNG['nws_style_'.$s], News::STYLES)),
        ]);

        $this->display('page.news.default.tpl');
    }

    public function create(): void
    {
        $this->show();
    }

    public function edit(): void
    {
        $news = Database::get()->selectSingle('SELECT * FROM %%NEWS%% WHERE id = :id;', [':id' => HTTP::_GP('id', 0)]);
        if (empty($news))
        {
            $this->printMessage('wrong id!');
        }
        $this->show($news);
    }

    /** texts per language from the form: [lang => [title, text]], empty ones left out */
    private function texts(): array
    {
        $titles = HTTP::_GP('title', [''], true);
        // the text comes as HTML from the editor: raw here, News::sanitize keeps only the safe tags
        $texts = isset($_POST['text']) && is_array($_POST['text']) ? $_POST['text'] : [];
        $all = News::languages();
        $out = [];
        foreach ($titles as $code => $title)
        {
            $code = (string) $code;
            $title = mb_substr((string) $title, 0, 64);
            $text = is_string($texts[$code] ?? null) ? News::sanitize($texts[$code]) : '';
            if (trim(strip_tags(str_replace('&nbsp;', ' ', $text))) === '')
            {
                $text = '';
            }
            if (!isset($all[$code]) || ($title === '' && $text === ''))
            {
                continue;
            }
            $out[$code] = ['title' => $title !== '' ? $title : '…', 'text' => $text];
        }

        return $out;
    }

    /** the news row keeps the text of its base language (or the first one given) */
    private function fields(array $texts, string $base): array
    {
        $main = $texts[$base] ?? reset($texts) ?: ['title' => '', 'text' => ''];

        return [
            ':title'    => $main['title'],
            ':news_text' => $main['text'],
            ':lang'     => $base,
            ':scope'    => News::scope((string) HTTP::_GP('scope', 'both')),
            ':style'    => News::style((string) HTTP::_GP('style', 'default')),
            ':on_login' => HTTP::_GP('on_login', 0) ? 1 : 0,
            ':category' => News::category((string) HTTP::_GP('category', 'general')),
            ':action_time' => TIMESTAMP,
        ];
    }

    private function saveTexts(int $id, array $texts): void
    {
        $db = Database::get();
        $db->delete('DELETE FROM %%NEWS_LANG%% WHERE news_id = :id;', [':id' => $id]);
        foreach ($texts as $code => $t)
        {
            $db->insert('INSERT INTO %%NEWS_LANG%% SET news_id = :id, lang = :lang, title = :title, `text` = :text;', [':id' => $id, ':lang' => $code, ':title' => $t['title'], ':text' => $t['text']]);
        }
    }

    public function createSend(): void
    {
        global $USER;

        $texts = $this->texts();
        if ($texts === [])
        {
            $this->redirectTo('admin.php?page=news');
        }
        $base = News::lang((string) HTTP::_GP('base', ''), News::lang((string) $USER['lang'], 'de'));
        $db = Database::get();
        $db->insert('INSERT INTO %%NEWS%% SET `user` = :user_name, `date` = :action_time, title = :title, `text` = :news_text, lang = :lang,
            scope = :scope, style = :style, on_login = :on_login, category = :category;', $this->fields($texts, $base) + [':user_name' => $USER['username']]);
        $this->saveTexts((int) $db->lastInsertId(), $texts);
        $this->redirectTo('admin.php?page=news');
    }

    public function editSend(): void
    {
        global $USER;

        $id = HTTP::_GP('id', 0);
        $texts = $this->texts();
        if ($texts === [])
        {
            $this->redirectTo('admin.php?page=news&mode=edit&id='.$id);
        }
        $base = News::lang((string) HTTP::_GP('base', ''), News::lang((string) $USER['lang'], 'de'));
        Database::get()->update('UPDATE %%NEWS%% SET title = :title, `text` = :news_text, lang = :lang, `date` = :action_time,
            scope = :scope, style = :style, on_login = :on_login, category = :category WHERE id = :edit_id;', $this->fields($texts, $base) + [':edit_id' => $id]);
        $this->saveTexts($id, $texts);
        $this->redirectTo('admin.php?page=news');
    }

    public function delete(): void
    {
        $id = HTTP::_GP('id', 0);
        Database::get()->delete('DELETE FROM %%NEWS%% WHERE `id` = :news_id;', [':news_id' => $id]);
        Database::get()->delete('DELETE FROM %%NEWS_LANG%% WHERE news_id = :news_id;', [':news_id' => $id]);
        $this->redirectTo('admin.php?page=news');
    }
}
