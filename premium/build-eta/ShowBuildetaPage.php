<?php

class ShowBuildetaPage extends AbstractAdminPage
{
    private const URL = 'admin.php?page=buildeta';
    protected string $page_scope = 'global';

    public function __construct()
    {
        global $LNG, $USER;

        if ((int) $USER['authlevel'] !== AUTH_ADM)
        {
            ShowErrorPage::printError($LNG['pa_no_right']);
        }
        parent::__construct();
    }

    public function show(): void
    {
        $this->assign(['build_eta' => BuildEta::settings(), 'max_minutes' => BuildEta::MAX_MINUTES]);
        $this->display(__DIR__.'/settings.tpl');
    }

    public function save(): void
    {
        global $LNG;

        self::requirePost();
        $showFrom = filter_var(self::post('show_from'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => BuildEta::MAX_MINUTES]]);
        $longFrom = filter_var(self::post('long_from'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => BuildEta::MAX_MINUTES]]);
        if ($showFrom === false || $longFrom === false || $longFrom < $showFrom)
        {
            $this->done(Modules::say('Gib gültige ganze Minuten ein. „Zu lange ab“ muss mindestens 1 und mindestens so groß wie „Anzeigen ab“ sein.'), self::URL, false);
        }

        BuildEta::saveSettings($showFrom, $longFrom);
        $this->done($LNG['sec_msg_saved'], self::URL);
    }
}
