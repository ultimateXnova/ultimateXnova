<?php

/**
 * ultimateXnova
 * Privacy policy (Datenschutzerklärung). The texts live in the language files;
 * the controller's name, address and contact come from the imprint settings.
 *
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowPrivacyPage extends AbstractLoginPage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG;

        $config = Config::get();
        $controller = trim($config->disclaimer_name."\n".$config->disclaimer_address);
        $contact = trim($config->disclaimer_mail.($config->disclaimer_phone !== '' ? "\n".$config->disclaimer_phone : ''));

        // sections that only apply when the feature is switched on
        $skip = [];
        if (empty($config->google_recaptcha_active) || (empty($config->use_recaptcha_on_login) && empty($config->use_recaptcha_on_register)))
        {
            $skip[] = 'recaptcha';
        }

        if (!isModuleAvailable(MODULE_SHIELD))
        {
            $skip[] = 'shield';
        }

        $sections = [];
        foreach ($LNG['privacy_sections'] as $key => $section)
        {
            if (in_array($key, $skip, true))
            {
                continue;
            }
            $sections[] = ['key' => $key, 'icon' => $section[0], 'title' => $section[1], 'text' => $section[2]];
        }

        $this->assign([
            'privacy_controller' => $controller !== '' ? makebr($controller) : '',
            'privacy_contact'    => makebr($contact),
            'privacy_sections'   => $sections,
            'privacy_updated'    => _date($LNG['php_dateformat'] ?? 'd.m.Y', filemtime(__FILE__), $config->timezone ?? null),
        ]);

        $this->display('page.privacy.default.tpl');
    }
}
