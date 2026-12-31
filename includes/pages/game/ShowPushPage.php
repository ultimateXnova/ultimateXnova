<?php

/**
 * ultimateXnova: switch push notifications on and off per device and choose what they are for.
 * Called by the settings page with fetch(); answers with JSON.
 */

require_once 'includes/classes/PushService.php';

class ShowPushPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        $this->setWindow('ajax');
    }

    private function input(): array
    {
        $raw = file_get_contents('php://input');
        $data = json_decode((string) $raw, true);
        return is_array($data) ? $data : [];
    }

    private function guard(): array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJSON(['ok' => false, 'error' => 'method']);
        }
        if (!PushService::available()) {
            $this->sendJSON(['ok' => false, 'error' => 'server']);
        }
        return $this->input();
    }

    public function show(): void
    {
        global $USER;
        $this->sendJSON(['ok' => PushService::available(), 'ios' => PushService::appleReady(), 'key' => PushService::available() ? PushService::publicKey() : '',
            'prefs' => PushService::prefs((int) $USER['id']), 'devices' => PushService::devices((int) $USER['id'])]);
    }

    public function subscribe(): void
    {
        global $USER;
        $d = $this->guard();
        $ok = PushService::subscribe((int) $USER['id'], (string) ($d['endpoint'] ?? ''), (string) ($d['keys']['p256dh'] ?? ''),
            (string) ($d['keys']['auth'] ?? ''), (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $this->sendJSON(['ok' => $ok, 'prefs' => PushService::prefs((int) $USER['id']), 'devices' => PushService::devices((int) $USER['id'])]);
    }

    public function unsubscribe(): void
    {
        global $USER;
        $d = $this->guard();
        PushService::unsubscribe((int) $USER['id'], (string) ($d['endpoint'] ?? ''));
        $this->sendJSON(['ok' => true, 'devices' => PushService::devices((int) $USER['id'])]);
    }

    public function prefs(): void
    {
        global $USER;
        $d = $this->guard();
        PushService::savePrefs((int) $USER['id'], array_map('strval', (array) ($d['events'] ?? [])), (int) ($d['quiet_from'] ?? -1),
            (int) ($d['quiet_to'] ?? -1), !empty($d['quiet_attacks']));
        $this->sendJSON(['ok' => true, 'prefs' => PushService::prefs((int) $USER['id'])]);
    }

    public function test(): void
    {
        global $USER, $LNG;
        $this->guard();
        $n = PushService::notify((int) $USER['id'], 'test', (string) Config::get()->game_name, $LNG['push_test_body'], '/game.php?page=settings', 'test');
        $this->sendJSON(['ok' => $n > 0, 'sent' => $n]);
    }
}
