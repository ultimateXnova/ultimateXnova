<?php

/**
 *  ultimateXnova
 *  Settings pages: a child class lists its fields, this class shows and saves them.
 *
 *  Tab     [key, icon, label, panels]
 *  Panel   [title, fields, layout]     layout: '' (rows), 'elements' (cards with pictures) or 'range' (min and max per position)
 *  Field   [name, type, label, options]
 *          types: int, float, bool, text, area, select, secret, ships
 *          options: unit, min, max, len, scale, options, info, default, id (picture), raw (keep the text as typed), check (function that gives the value to store or null),
 *          slide: 'a,b,c' (stops of the slider) or [from, to, step]; a percentage gets one by itself
 */

require_once 'includes/classes/PlayerAdmin.php';

abstract class AbstractSettingsPage extends AbstractAdminPage
{
    /** value of "page" in the address */
    protected string $address = '';
    /** target number in the log */
    protected int $log_target = 1;

    abstract protected function tabs(): array;

    /** The fields without opening the page, for the wiki */
    public static function fields(): array
    {
        return (new ReflectionClass(static::class))->newInstanceWithoutConstructor()->tabs();
    }

    /** What the previews need to know: 'tabs' (which have one), 'l' (texts) and the numbers for scripts/admin/settings.js */
    protected function known(): array
    {
        return ['tabs' => []];
    }

    protected function read(string $name): string
    {
        return (string) Config::get(Universe::getEmulated())->$name;
    }

    /** @param array $changed name => value */
    protected function write(array $changed): void
    {
        $config = Config::get(Universe::getEmulated());
        foreach ($changed as $name => $value)
        {
            $config->$name = $value;
        }
        $config->save();
    }

    private static function plain(string $value, float $scale = 1): string
    {
        return is_numeric($value) ? rtrim(rtrim(number_format((float) $value / $scale, 4, '.', ''), '0'), '.') : $value;
    }

    public function show(): void
    {
        global $LNG, $RESLIST;
        $tabs = [];
        foreach ($this->tabs() as [$key, $icon, $label, $panels])
        {
            $has_defaults = false;
            $shown = [];
            foreach ($panels as $panel)
            {
                $fields = [];
                foreach ($panel[1] as $field)
                {
                    [$name, $type, $text] = $field;
                    $opt = $field[3] ?? [];
                    $value = $this->read($name);
                    $has_defaults = $has_defaults || isset($opt['default']);
                    $ships = [];
                    $slide = $opt['slide'] ?? (($opt['unit'] ?? '') === '%' && ($opt['max'] ?? 0) === 100 ? [0, 100, 1] : null);
                    $stops = is_string($slide) ? $slide : '';
                    $slide = is_string($slide) ? [0, substr_count($slide, ','), 'any'] : $slide;
                    if ($type === 'ships')
                    {
                        $picked = array_filter(explode(',', $value));
                        foreach (FleetFunctions::withoutCopies($RESLIST['fleet']) as $id)
                        {
                            $ships[] = ['id' => $id, 'name' => $LNG['tech'][$id], 'on' => in_array((string) $id, $picked, true)];
                        }
                    }
                    $fields[] = [
                        'name' => $name, 'type' => $type, 'label' => $text, 'unit' => $opt['unit'] ?? '', 'info' => trim(strip_tags((string) ($opt['info'] ?? ''))),
                        'value' => in_array($type, ['int', 'float'], true) ? self::plain($value, (float) ($opt['scale'] ?? 1)) : ($type === 'secret' ? '' : self::esc($value)),
                        'set' => $value !== '', 'on' => $type === 'bool' && (int) $value === 1, 'min' => $opt['min'] ?? 0, 'max' => $opt['max'] ?? '', 'len' => $opt['len'] ?? 255,
                        'options' => $opt['options'] ?? [], 'current' => $value, 'default' => isset($opt['default']) ? (string) $opt['default'] : null, 'ships' => $ships, 'id' => $opt['id'] ?? 0,
                        'slide' => $slide, 'stops' => $stops, 'title' => $opt['title'] ?? '', 'top' => $opt['top'] ?? 0,
                    ];
                }
                $shown[] = ['title' => $panel[0], 'fields' => $fields, 'layout' => $panel[2] ?? ''];
            }
            $tabs[] = ['key' => $key, 'icon' => $icon, 'label' => $label, 'panels' => $shown, 'defaults' => $has_defaults];
        }
        $known = $this->known();
        $this->assign(['live' => $known['tabs'], 'known' => json_encode($known, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'tabs' => $tabs, 'tab' => preg_replace('/\W/', '', HTTP::_GP('t', '')), 'address' => $this->address]);
        $this->display('page.settings.form.tpl');
    }

    /** @return string|null the value to store, or null when it is not valid */
    private static function clean(string $type, string $value, array $opt)
    {
        global $RESLIST;
        switch ($type)
        {
            case 'bool':
                return $value === '1' ? '1' : '0';
            case 'int':
            case 'float':
                $value = str_replace(',', '.', $value);
                if (!is_numeric($value))
                {
                    return null;
                }
                $number = max((float) ($opt['min'] ?? 0), (float) $value);
                $number = (isset($opt['max']) ? min((float) $opt['max'], $number) : $number) * (float) ($opt['scale'] ?? 1);

                return self::plain((string) ($type === 'int' || isset($opt['scale']) ? round($number) : $number));
            case 'select':
                $all = [];
                array_walk_recursive($opt['options'], static function ($label, $key) use (&$all): void { $all[] = (string) $key; });

                return in_array($value, $all, true) ? $value : null;
            case 'ships':
                return implode(',', array_intersect($RESLIST['fleet'], explode(',', $value)));
            case 'secret':
                $value = mb_substr($value, 0, $opt['len'] ?? 255);

                return isset($opt['check']) ? $opt['check']($value) : $value;
            default:
                if (isset($opt['check']))
                {
                    return $opt['check']($value);
                }

                return mb_substr(isset($opt['raw']) ? $value : htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false), 0, $opt['len'] ?? 255);
        }
    }

    public function save(): void
    {
        global $LNG;
        self::requirePost();
        $old = $new = $log_old = $log_new = $wrong = [];
        foreach ($this->tabs() as $tab)
        {
            foreach ($tab[3] as $panel)
            {
                foreach ($panel[1] as $field)
                {
                    [$name, $type, $label] = $field;
                    $sent = $_POST['s'][$name] ?? null;
                    if ($type === 'ships' && is_array($sent))
                    {
                        $sent = implode(',', array_filter($sent, 'is_string'));
                    }
                    if (!is_string($sent) || !mb_check_encoding($sent, 'UTF-8') || ($type === 'secret' && $sent === ''))
                    {
                        continue;
                    }
                    $value = self::clean($type, trim(str_replace(["\r\n", "\0"], ["\n", ''], $sent)), $field[3] ?? []);
                    if ($value === null)
                    {
                        $wrong[] = $label;
                        continue;
                    }
                    $before = $this->read($name);
                    if ($value === $before || (is_numeric($value) && is_numeric($before) && abs((float) $value - (float) $before) < 0.00001))
                    {
                        continue;
                    }
                    $old[$name] = $before;
                    $new[$name] = $value;
                    $scale = (float) ($field[3]['scale'] ?? 1);
                    $log_old[$label] = $type === 'secret' ? '' : self::plain($before, $scale);
                    $log_new[$label] = $type === 'secret' ? '•••' : self::plain($value, $scale);
                }
                // a lower end above the upper one would stop the game from drawing a number between them
                foreach (($panel[2] ?? '') === 'range' ? array_chunk($panel[1], 2) : [] as [$low, $high])
                {
                    if ((float) ($new[$low[0]] ?? $this->read($low[0])) > (float) ($new[$high[0]] ?? $this->read($high[0])))
                    {
                        $wrong[] = $low[3]['title'] ?? $low[2];
                    }
                }
            }
        }
        $url = 'admin.php?page='.$this->address.'&t='.preg_replace('/\W/', '', self::post('tab'));
        if ($wrong !== [])
        {
            $this->done($LNG['pa_err_values'].' '.self::esc(implode(', ', $wrong)), $url, false);
        }
        if ($new !== [])
        {
            $this->write($new);
            PlayerAdmin::log(3, $this->log_target, $log_old, $log_new);
            $this->saved($new);
        }
        $this->done($new === [] ? $LNG['pa_no_change'] : sprintf($LNG['pa_saved_n'], count($new)), $url);
    }

    /** After values were stored; for settings that need more than a new value */
    protected function saved(array $changed): void
    {
    }
}
