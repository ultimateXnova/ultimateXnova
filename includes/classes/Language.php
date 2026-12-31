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

class Language implements ArrayAccess
{
    private array $container = [];
    private string $language = 'en';
    private static array $allLanguages = [];

    public static function getAllowedLangs(bool $only_key = true): array
    {
        if (empty(self::$allLanguages))
        {
            $cache = Cache::get();
            $cache->add('language', 'LanguageBuildCache');
            self::$allLanguages = $cache->getData('language');
        }

        if ($only_key)
        {
            return array_keys(self::$allLanguages);
        }

        return self::$allLanguages;
    }

    public function getUserAgentLanguage(): string
    {
        // the choice in the address first: in $_REQUEST the cookie with the old choice may win
        $wish = $_GET['lang'] ?? $_POST['lang'] ?? $_REQUEST['lang'] ?? null;
        if ($wish !== null && in_array($wish, self::getAllowedLangs(), true))
        {
            HTTP::sendCookie('lang', $wish, 2147483647);
            $this->setLanguage($wish);
            return $wish;
        }

        if ((MODE === 'LOGIN'
            || MODE === 'INSTALL')
            && isset($_COOKIE['lang'])
            && in_array($_COOKIE['lang'], self::getAllowedLangs()))
        {
            $this->setLanguage($_COOKIE['lang']);
            return $_COOKIE['lang'];
        }

        // the server wants new visitors to start in its own language (module switch); no cookie: only a real choice is kept
        if (MODE !== 'INSTALL' && isModuleAvailable(MODULE_FIXED_LANG, ROOT_UNI))
        {
            $this->setLanguage((string) Config::get(ROOT_UNI)->lang);

            return $this->getLanguage();
        }

        if (empty($_SERVER['HTTP_ACCEPT_LANGUAGE']))
        {
            return 'en';
        }

        $accepted_languages = preg_split('/,\s*/', $_SERVER['HTTP_ACCEPT_LANGUAGE']);

        $language = $this->getLanguage();

        foreach ($accepted_languages as $accepted_language)
        {
            $isValid = preg_match('!^([a-z]{1,8}(?:-[a-z]{1,8})*)(?:;\s*q=(0(?:\.[0-9]{1,3})?|1(?:\.0{1,3})?))?$!i', $accepted_language, $matches);

            if ($isValid !== 1)
            {
                continue;
            }

            list($code) = explode('-', strtolower($matches[1]));

            if (in_array($code, self::getAllowedLangs()))
            {
                $language = $code;
                break;
            }
        }

        HTTP::sendCookie('lang', $language, 2147483647);
        $this->setLanguage($language);

        return $language;
    }

    public function __construct(string $language = 'en')
    {
        $this->setLanguage($language);
    }

    public function setLanguage(string $language): void
    {
        if (!is_null($language)
            && in_array($language, self::getAllowedLangs()))
        {
            $this->language = $language;
        }
        elseif (MODE !== 'INSTALL')
        {
            $this->language = Config::get()->lang;
        }
        else
        {
            $this->language = DEFAULT_LANG;
        }
    }

    public function addData(array $data): void
    {
        $this->container = array_replace_recursive($this->container, $data);
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function getTemplate(string $templateName): string
    {
        if (file_exists('language/'.$this->getLanguage().'/templates/'.$templateName.'.txt'))
        {
            $res = file_get_contents('language/' . $this->getLanguage() . '/templates/' . $templateName . '.txt');
            if ($res !== false)
            {
                return $res;
            }
            else
            {
                // throw exception or log
                return '### Template "' .
                $templateName .
                '" on language "' .
                $this->getLanguage() .
                '" not found! ###';
            }
        }
        else
        {
            return '### Template "' .
            $templateName .
            '" on language "' .
            $this->getLanguage() .
            '" not found! ###';
        }
    }

    public function includeData(array $files): void
    {
        // Fixed BOM problems.
        ob_start();
        $LNG = [];

        //FALLBACK
        $path = 'language/en/';
        foreach ($files as $file)
        {
            $filePath = $path.$file.'.php';
            if (file_exists($filePath))
            {
                require $filePath;
            }
        }

        $DEFAULT = $LNG;

        // Get current client language
        $path = 'language/'.$this->getLanguage().'/';
        foreach ($files as $file)
        {
            $filePath = $path . $file . '.php';
            if (file_exists($filePath))
            {
                require $filePath;
            }
        }

        // Build missing language data from English to client language
        foreach ($DEFAULT as $TextKey => $TextData)
        {
            if (is_array($TextData))
            {
                foreach ($TextData as $Element => $ElementText)
                {
                    if (array_key_exists($Element, $LNG[$TextKey]))
                    {
                        continue;
                    }
                    $LNG[$TextKey][$Element] = $ElementText;
                }
            }
        }

        ob_end_clean();

        // names and texts of elements from premium packages
        if (in_array('TECH', $files, true))
        {
            foreach (Modules::fire('lang.tech', $this->getLanguage(), $LNG) as $add)
            {
                foreach (is_array($add) ? $add : [] as $key => $texts)
                {
                    $LNG[$key] = $texts + ($LNG[$key] ?? []);
                }
            }
            // the only number in the descriptions that is a setting of the universe
            if (defined('MODE') && MODE === 'INGAME')
            {
                foreach (['shortDescription', 'longDescription'] as $key)
                {
                    if (isset($LNG[$key][6]))
                    {
                        $LNG[$key][6] = preg_replace('/\d+(?=\s*%)/u', (string) (float) Config::get()->factor_university, $LNG[$key][6]);
                    }
                }
            }
        }

        $this->addData($LNG);
    }

    /** ArrayAccess Functions **/

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (is_null($offset))
        {
            $this->container[] = $value;
        }
        else
        {
            $this->container[$offset] = $value;
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return isset($this->container[$offset]) ? $this->container[$offset] : $offset;
    }
}
