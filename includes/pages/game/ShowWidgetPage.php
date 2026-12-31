<?php

/**
 *  ultimateXnova
 *
 * Hands the app the key its home screen widgets read with, see AppWidgets. Android: the player is asked first (keep.js).
 *
 * @package ultimateXnova
 */

require_once 'includes/classes/AppWidgets.php';

class ShowWidgetPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER, $LNG;
        // an admin who looks into an account must not take its key along
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty(Session::load()->impersonatorId))
        {
            $this->sendJSON(['key' => '', 'title' => $LNG['ask_widget'], 'text' => $LNG['ask_widget_t'], 'yes' => $LNG['ask_widget_yes'], 'no' => $LNG['ask_no']]);
        }
        $data = json_decode((string) file_get_contents('php://input'), true);
        if (($data['app'] ?? '') === 'android')
        {
            $this->sendJSON(['key' => AppWidgets::link((int) $USER['id'])]);
        }
        $this->sendJSON(['key' => AppWidgets::issue((int) $USER['id'], is_string($data['key'] ?? null) ? $data['key'] : '')]);
    }
}
