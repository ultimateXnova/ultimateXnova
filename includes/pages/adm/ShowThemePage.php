<?php

/**
 *  ultimateXnova
 *
 * Admin centre: key colour of the interface.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

/**
 * Key colour of the interface for the selected universe, and whether players may pick their own.
 */
class ShowThemePage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;

        $config = Config::get(Universe::getEmulated());
        $presets = [];
        foreach (ThemeColor::PRESETS as $color => $key)
        {
            $presets[$color] = $LNG[$key] ?? $color;
        }

        $setting = (string) ($config->theme_background ?? '');
        $custom = str_starts_with($setting, 'custom:') && is_file(ROOT_PATH.ThemeColor::BG_CUSTOM_DIR.basename(substr($setting, 7)))
            ? ThemeColor::BG_CUSTOM_DIR.basename(substr($setting, 7)) : '';
        $auto = [];
        foreach (array_keys(ThemeColor::PRESETS) as $color)
        {
            $auto[$color] = ThemeColor::backgroundFor($color);
        }

        $this->assign([
            'theme_bg'        => $custom !== '' ? 'custom' : (in_array($setting, ThemeColor::BACKGROUNDS, true) || $setting === ThemeColor::SPACE3D ? $setting : ''),
            'theme_space3d'   => ThemeColor::SPACE3D_IMAGE,
            'theme_bg_custom' => $custom,
            'theme_bg_list'   => ThemeColor::BACKGROUNDS,
            'theme_bg_dir'    => ThemeColor::BG_DIR,
            'theme_bg_auto'   => ThemeColor::backgroundFor(ThemeColor::resolve(Universe::getEmulated())),
            'theme_bg_map'    => $auto,
            'theme_upload_max' => self::UPLOAD_MAX >> 20,
            'theme_color'   => ThemeColor::resolve(Universe::getEmulated()),
            'theme_user'    => (int) $config->theme_user_choice,
            'theme_presets' => $presets,
            'theme_players' => (int) Database::get()->selectSingle(
                "SELECT COUNT(*) AS c FROM %%USERS%% WHERE universe = :u AND theme_color <> '';",
                [':u' => Universe::getEmulated()],
                'c'
            ),
            'theme_msg'     => HTTP::_GP('msg', ''),
            'theme_extra'   => implode('', array_filter(Modules::fire('admin.theme', Universe::getEmulated()), 'is_string')),
            'theme_login'   => ThemeColor::loginColor(),
        ]);
        $this->display('page.theme.default.tpl');
    }

    /** largest upload for a background image */
    private const UPLOAD_MAX = 8 << 20;

    public function save(): void
    {
        $universe = Universe::getEmulated();
        $color = ThemeColor::normalize(HTTP::_GP('theme_color', ''));
        $config = Config::get($universe);

        // background: '' (by colour), a built-in image, or an upload of this universe
        $msg = 'saved';
        $choice = HTTP::_GP('theme_bg', '');
        $current = (string) ($config->theme_background ?? '');
        $file = $_FILES['theme_bg_file'] ?? null;
        if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE)
        {
            $stored = $this->storeUpload($file, $universe);
            if ($stored === '')
            {
                $msg = 'upload_failed';
            }
            else
            {
                $config->theme_background = 'custom:'.$stored;
            }
        }
        elseif ($choice === 'custom' && str_starts_with($current, 'custom:'))
        {
            // keep the upload
        }
        else
        {
            $config->theme_background = in_array($choice, ThemeColor::BACKGROUNDS, true) || $choice === ThemeColor::SPACE3D ? $choice : '';
            $this->removeUploads($universe, '');
        }

        $config->theme_color = $color !== '' ? $color : ThemeColor::DEFAULT;
        $config->theme_user_choice = HTTP::_GP('theme_user_choice', 0) === 1 ? 1 : 0;
        // login and start pages: own key colour or the one of the universe ('' ), saved for all universes
        $config->login_theme_color = HTTP::_GP('login_same', 0) === 1 ? '' : ThemeColor::normalize(HTTP::_GP('login_theme_color', ''));
        $config->save();
        Modules::fire('admin.theme.save', $universe);

        if (HTTP::_GP('reset_players', 0) === 1)
        {
            Database::get()->update("UPDATE %%USERS%% SET theme_color = '' WHERE universe = :u;", [':u' => Universe::getEmulated()]);
        }

        HTTP::redirectTo('admin.php?page=theme&msg='.$msg);
    }

    /** Checks and stores an uploaded background; returns the file name or '' */
    private function storeUpload(array $file, int $universe): string
    {
        if ((int) $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])
            || (int) $file['size'] <= 0 || (int) $file['size'] > self::UPLOAD_MAX)
        {
            return '';
        }
        $info = @getimagesize($file['tmp_name']);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($types[$info[2]]) || $info[0] < 640 || $info[1] < 360)
        {
            return '';
        }
        $dir = ROOT_PATH.ThemeColor::BG_CUSTOM_DIR;
        if (!is_dir($dir) && !mkdir($dir, 0755, true))
        {
            return '';
        }
        // the name is ours: universe, time and the real image type, never the name of the upload
        $name = 'bg'.$universe.'_'.TIMESTAMP.'.'.$types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], $dir.$name))
        {
            return '';
        }
        @chmod($dir.$name, 0644);
        $this->removeUploads($universe, $name);

        return $name;
    }

    /** Deletes older uploads of this universe */
    private function removeUploads(int $universe, string $keep): void
    {
        foreach (glob(ROOT_PATH.ThemeColor::BG_CUSTOM_DIR.'bg'.$universe.'_*') ?: [] as $old)
        {
            if (basename($old) !== $keep)
            {
                @unlink($old);
            }
        }
    }
}
