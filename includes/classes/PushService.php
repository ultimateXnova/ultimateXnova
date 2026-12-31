<?php

require_once 'includes/classes/ServerStore.php';

/**
 * ultimateXnova: browser push notifications (Web Push, RFC 8030/8291/8292), written without external libraries.
 *
 * Players switch it on per device in the settings and pick the events they want and a quiet time.
 * Events are found by a short scan that runs at most once a minute in the background of page views and the cronjob:
 * incoming attacks and spies, new messages, finished buildings, ships and research, returning fleets. Premium packages add
 * their own kinds ('push.kinds') and what happened ('push.scan').
 *
 * The tag of a message begins with its kind ("attack-…"): the Android app sorts them into its channels by that.
 * The iPhone app has no web push: its devices are kept as "apns:production:<token>" and reached through Apple (sendApple).
 */
class PushService
{
    /** kind => icon in the settings */
    private const KINDS = ['attack' => 'bi-shield-exclamation', 'spy' => 'bi-eye', 'message' => 'bi-envelope', 'group' => 'bi-people', 'build' => 'bi-building',
        'shipyard' => 'bi-rocket', 'research' => 'bi-lightbulb', 'fleet' => 'bi-send'];
    /** the kinds of the time when only the chosen ones were stored */
    private const FIRST = ['attack', 'spy', 'message', 'build', 'research', 'fleet'];
    /** kinds with a picture of their own in img/push */
    private const SCENES = ['attack', 'spy', 'build', 'shipyard', 'research', 'fleet'];

    private const SCAN_EVERY = 60;   // seconds between two scans
    private const APNS = 'apns:(production|sandbox):([0-9a-f]{64,200})'; // a device with the iPhone app: way and token
    private const FLEET_AHEAD = 90;  // returning fleets are announced this long before they land (the row is gone after)

    private static bool $ready = false;

    private static function t(string $name): string
    {
        return '`'.DB_PREFIX.'push_'.$name.'`';
    }

    /** what can be chosen: kind => [icon, label] */
    public static function kinds(): array
    {
        global $LNG;
        $kinds = [];
        foreach (self::KINDS as $kind => $icon) {
            if ($kind !== 'group' || class_exists('ChatService')) {
                $kinds[$kind] = ['icon' => $icon, 'label' => $LNG['push_ev_'.$kind] ?? $kind];
            }
        }
        return Modules::filter('push.kinds', $kinds);
    }

    /** Devices and choices of a player who leaves */
    public static function forget(int $user_id): void
    {
        self::ensureTables();
        foreach (['subs', 'prefs'] as $name)
        {
            Database::get()->delete('DELETE FROM '.self::t($name).' WHERE user_id = :id;', [':id' => $user_id]);
        }
    }

    /** the three tables, created on first use */
    public static function ensureTables(): void
    {
        if (self::$ready) return;
        $db = Database::get();
        $db->query('CREATE TABLE IF NOT EXISTS '.self::t('subs').' (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id INT UNSIGNED NOT NULL,
            endpoint_hash CHAR(40) NOT NULL,
            endpoint TEXT NOT NULL,
            p256dh VARCHAR(120) NOT NULL,
            auth VARCHAR(40) NOT NULL,
            agent VARCHAR(120) NOT NULL DEFAULT \'\',
            created INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (id), UNIQUE KEY endpoint_hash (endpoint_hash), KEY user_id (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;');
        $db->query('CREATE TABLE IF NOT EXISTS '.self::t('prefs').' (
            user_id INT UNSIGNED NOT NULL,
            events VARCHAR(200) NOT NULL DEFAULT \'\',
            quiet_from TINYINT NOT NULL DEFAULT -1,
            quiet_to TINYINT NOT NULL DEFAULT -1,
            quiet_attacks TINYINT NOT NULL DEFAULT 1,
            PRIMARY KEY (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;');
        $db->query('CREATE TABLE IF NOT EXISTS '.self::t('state').' (
            id TINYINT UNSIGNED NOT NULL,
            vapid_public VARCHAR(120) NOT NULL DEFAULT \'\',
            vapid_private TEXT NOT NULL,
            last_scan INT UNSIGNED NOT NULL DEFAULT 0,
            fleet_until INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;');
        self::$ready = true;
    }

    // ---------------------------------------------------------------- keys

    private static function b64u(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    private static function unb64u(string $s): string
    {
        return (string) base64_decode(strtr($s, '-_', '+/').str_repeat('=', (4 - strlen($s) % 4) % 4));
    }

    private static function rawPublic($key): string
    {
        $d = openssl_pkey_get_details($key);
        return "\x04".str_pad($d['ec']['x'], 32, "\0", STR_PAD_LEFT).str_pad($d['ec']['y'], 32, "\0", STR_PAD_LEFT);
    }

    private static function newKey()
    {
        return openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
    }

    /** VAPID key pair of this server, made once */
    private static function vapid(): array
    {
        self::ensureTables();
        $db = Database::get();
        $row = $db->selectSingle('SELECT vapid_public, vapid_private FROM '.self::t('state').' WHERE id = 1;');
        if (!empty($row['vapid_private'])) {
            return ['public' => $row['vapid_public'], 'private' => $row['vapid_private']];
        }
        $key = self::newKey();
        openssl_pkey_export($key, $pem);
        $pub = self::b64u(self::rawPublic($key));
        $db->insert('INSERT INTO '.self::t('state').' SET id = 1, vapid_public = :p, vapid_private = :k, last_scan = :t
            ON DUPLICATE KEY UPDATE vapid_public = VALUES(vapid_public), vapid_private = VALUES(vapid_private);',
            [':p' => $pub, ':k' => $pem, ':t' => TIMESTAMP]);
        return ['public' => $pub, 'private' => $pem];
    }

    public static function publicKey(): string
    {
        return self::vapid()['public'];
    }

    public static function available(): bool
    {
        return function_exists('openssl_pkey_derive') && function_exists('hash_hkdf') && function_exists('curl_init');
    }

    // ---------------------------------------------------------------- subscriptions and choices
    // devices and choices belong to the account: whatever universe they were set in, they count in all

    /** ids of the account for an IN list */
    private static function ids(int $user_id): string
    {
        return implode(',', Accounts::ids($user_id));
    }

    public static function subscribe(int $user_id, string $endpoint, string $p256dh, string $auth, string $agent): bool
    {
        if (str_starts_with($endpoint, 'apns:')) {
            if (!preg_match('/^'.self::APNS.'$/', $endpoint) || self::apple() === null) return false;
            $p256dh = $auth = '';
        } elseif (!preg_match('#^https://#', $endpoint) || strlen(self::unb64u($p256dh)) !== 65 || strlen(self::unb64u($auth)) !== 16) {
            return false;
        }
        self::ensureTables();
        $db = Database::get();
        $db->insert('INSERT INTO '.self::t('subs').' SET user_id = :u, endpoint_hash = :h, endpoint = :e, p256dh = :p, auth = :a, agent = :g, created = :t
            ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), p256dh = VALUES(p256dh), auth = VALUES(auth), agent = VALUES(agent);',
            [':u' => $user_id, ':h' => sha1($endpoint), ':e' => $endpoint, ':p' => $p256dh, ':a' => $auth, ':g' => mb_substr($agent, 0, 120), ':t' => TIMESTAMP]);
        // first device: everything on, the player trims it in the settings
        $db->insert('INSERT IGNORE INTO '.self::t('prefs').' SET user_id = :u, events = :e;', [':u' => Accounts::ids($user_id)[0], ':e' => implode(',', array_keys(self::kinds()))]);
        return true;
    }

    public static function unsubscribe(int $user_id, string $endpoint): void
    {
        self::ensureTables();
        Database::get()->delete('DELETE FROM '.self::t('subs').' WHERE user_id IN ('.self::ids($user_id).') AND endpoint_hash = :h;', [':h' => sha1($endpoint)]);
    }

    public static function devices(int $user_id): int
    {
        self::ensureTables();
        return (int) Database::get()->selectSingle('SELECT COUNT(*) AS n FROM '.self::t('subs').' WHERE user_id IN ('.self::ids($user_id).');', [], 'n');
    }

    public static function prefs(int $user_id): array
    {
        self::ensureTables();
        $row = Database::get()->selectSingle('SELECT * FROM '.self::t('prefs').' WHERE user_id IN ('.self::ids($user_id).') ORDER BY user_id LIMIT 1;');
        if (empty($row)) {
            return ['events' => array_keys(self::kinds()), 'quiet_from' => -1, 'quiet_to' => -1, 'quiet_attacks' => 1];
        }
        // "kind" = wanted, "-kind" = not wanted; a kind that came later and was never asked about is on
        $stored = explode(',', $row['events']);
        $on = static fn (string $kind): bool => in_array($kind, $stored, true) || (!in_array('-'.$kind, $stored, true) && !in_array($kind, self::FIRST, true));
        return ['events' => array_values(array_filter(array_keys(self::kinds()), $on)),
            'quiet_from' => (int) $row['quiet_from'], 'quiet_to' => (int) $row['quiet_to'], 'quiet_attacks' => (int) $row['quiet_attacks']];
    }

    public static function savePrefs(int $user_id, array $events, int $from, int $to, bool $quiet_attacks): void
    {
        self::ensureTables();
        $kinds = array_map('strval', array_keys(self::kinds()));
        $old = (string) Database::get()->selectSingle('SELECT events FROM '.self::t('prefs').' WHERE user_id = :u;', [':u' => Accounts::ids($user_id)[0]], 'events');
        // the choice for a package that is switched off right now is kept
        $keep = array_filter(explode(',', $old), static fn (string $k): bool => $k !== '' && !in_array(ltrim($k, '-'), $kinds, true));
        $events = array_merge(array_map(static fn (string $k): string => (in_array($k, $events, true) ? '' : '-').$k, $kinds), $keep);
        $from = $from >= 0 && $from <= 23 ? $from : -1;
        $to = $to >= 0 && $to <= 23 ? $to : -1;
        $user_id = Accounts::ids($user_id)[0];
        Database::get()->insert('INSERT INTO '.self::t('prefs').' SET user_id = :u, events = :e, quiet_from = :f, quiet_to = :t, quiet_attacks = :q
            ON DUPLICATE KEY UPDATE events = VALUES(events), quiet_from = VALUES(quiet_from), quiet_to = VALUES(quiet_to), quiet_attacks = VALUES(quiet_attacks);',
            [':u' => $user_id, ':e' => implode(',', $events), ':f' => $from, ':t' => $to, ':q' => $quiet_attacks ? 1 : 0]);
    }

    // ---------------------------------------------------------------- sending

    /**
     * push one message to every device of a player that wants this kind of event; returns the devices reached
     * $image: a wide picture, by default the one of the kind; $art: a cut-out picture the device puts in front of it
     */
    public static function notify(int $user_id, string $event, string $title, string $body, string $url, string $tag = '', string $image = '', string $art = ''): int
    {
        if (!self::available()) return 0;
        self::ensureTables();
        $db = Database::get();
        $subs = $db->select('SELECT id, endpoint, p256dh, auth FROM '.self::t('subs').' WHERE user_id IN ('.self::ids($user_id).');');
        if (empty($subs)) return 0;
        if ($event !== 'test') {
            $p = self::prefs($user_id);
            if (!in_array($event, $p['events'], true)) return 0;
            $hard = in_array($event, ['attack', 'spy'], true) && $p['quiet_attacks'];
            if (!$hard && self::quietNow($user_id, $p['quiet_from'], $p['quiet_to'])) return 0;
        }
        if ($event !== 'test' && count(Accounts::ids($user_id)) > 1) {
            // several universes: say which one it is about and open it there
            $uni = (int) $db->selectSingle('SELECT universe FROM %%USERS%% WHERE id = :u;', [':u' => $user_id], 'universe');
            if (Universe::exists($uni)) {
                $title .= ' · '.Universe::getName($uni);
                $tag = $tag === '' ? '' : $tag.'-u'.$uni;
                if (Multiverse::enabled() && preg_match('/[?&]page=([A-Za-z]+)/', $url, $m)) $url = '/game.php?page=multiverse&mode=switch&uni='.$uni.'&go='.$m[1];
            }
        }
        if ($image === '' && in_array($event, self::SCENES, true)) {
            $image = 'styles/theme/nextgen/img/push/'.$event.'.webp?v='.ASSET_VERSION;
        }
        $tag = $event === 'test' ? $tag : $event.'-'.$tag;
        $payload = json_encode(array_filter(['title' => $title, 'body' => $body, 'url' => $url, 'tag' => $tag, 'image' => self::path($image), 'art' => self::path($art)]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $sent = 0;
        foreach ($subs as $s) {
            $code = preg_match('/^'.self::APNS.'$/', $s['endpoint'], $m)
                ? self::sendApple($m[1], $m[2], $event, $title, $body, ['url' => $url, 'image' => self::path($image), 'art' => self::path($art)], $tag)
                : self::send($s['endpoint'], $s['p256dh'], $s['auth'], $payload, in_array($event, ['attack', 'spy'], true) ? 'high' : 'normal');
            if ($code >= 200 && $code < 300) {
                $sent++;
            } elseif ($code === 404 || $code === 410) {
                // the browser dropped this subscription
                $db->delete('DELETE FROM '.self::t('subs').' WHERE id = :i;', [':i' => $s['id']]);
            }
        }
        return $sent;
    }

    /** a picture of this server as an address from the root */
    private static function path(string $file): string
    {
        return $file === '' ? '' : '/'.preg_replace('#^(?:\./|/)+#', '', $file);
    }

    /** the picture of a building, ship or research as this player sees it */
    private static function art(array $user, int $element): string
    {
        if ($element <= 0) return '';
        template::$imageUser = $user;
        $img = template::elementImage($element);
        template::$imageUser = null;
        return str_starts_with($img, '../../../') ? substr($img, 9) : 'styles/theme/nextgen/'.$img;
    }

    private static function quietNow(int $user_id, int $from, int $to): bool
    {
        if ($from < 0 || $to < 0 || $from === $to) return false;
        $tz = (string) Database::get()->selectSingle('SELECT timezone FROM %%USERS%% WHERE id = :u;', [':u' => $user_id], 'timezone');
        try { $now = new DateTime('now', new DateTimeZone($tz ?: date_default_timezone_get())); } catch (Exception $e) { $now = new DateTime(); }
        $h = (int) $now->format('G');
        return $from < $to ? ($h >= $from && $h < $to) : ($h >= $from || $h < $to);
    }

    /** encrypt (aes128gcm) and post one message; returns the HTTP status */
    private static function send(string $endpoint, string $p256dh, string $auth, string $payload, string $urgency): int
    {
        try {
            $body = self::encrypt($p256dh, $auth, $payload);
            if ($body === null) return 410;

            // VAPID: a short signed token for the push service of this endpoint
            $v = self::vapid();
            $p = parse_url($endpoint);
            $aud = $p['scheme'].'://'.$p['host'].(isset($p['port']) ? ':'.$p['port'] : '');
            $head = self::b64u(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
            $claims = self::b64u(json_encode(['aud' => $aud, 'exp' => time() + 12 * 3600, 'sub' => 'https://'.($_SERVER['HTTP_HOST'] ?? 'game.ultimatexnova.de')]));
            openssl_sign($head.'.'.$claims, $der, openssl_pkey_get_private($v['private']), OPENSSL_ALGO_SHA256);
            $jwt = $head.'.'.$claims.'.'.self::b64u(self::derToRaw($der));

            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/octet-stream',
                    'Content-Encoding: aes128gcm',
                    'TTL: 86400',
                    'Urgency: '.$urgency,
                    'Authorization: vapid t='.$jwt.', k='.$v['public'],
                ],
            ]);
            curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            return $code;
        } catch (Throwable $e) {
            return 0;
        }
    }

    /** What Apple needs to know us: app, team and key from Server > iPhone app; null = not set up */
    private static function apple(): ?array
    {
        static $apple = false;
        if ($apple === false) {
            $apple = ['app' => ServerStore::get('ios.bundle'), 'team' => ServerStore::get('ios.team'), 'id' => ServerStore::get('ios.key_id'), 'key' => ServerStore::getSecret('ios.key')];
            if (in_array('', $apple, true)) $apple = null;
        }
        return $apple;
    }

    /** Can devices with the iPhone app be reached? */
    public static function appleReady(): bool
    {
        return self::apple() !== null;
    }

    /** Apple wants the same signed token again for a while: a new one every 45 minutes */
    private static function appleToken(array $apple): string
    {
        $jwt = ServerStore::getSecret('ios.jwt');
        if ($jwt !== '') return $jwt;
        $key = openssl_pkey_get_private("-----BEGIN PRIVATE KEY-----\n".chunk_split($apple['key'], 64, "\n")."-----END PRIVATE KEY-----\n");
        if ($key === false) return '';
        $jwt = self::b64u(json_encode(['alg' => 'ES256', 'kid' => $apple['id']])).'.'.self::b64u(json_encode(['iss' => $apple['team'], 'iat' => time()]));
        openssl_sign($jwt, $der, $key, OPENSSL_ALGO_SHA256);
        $jwt .= '.'.self::b64u(self::derToRaw($der));
        ServerStore::setSecret('ios.jwt', $jwt, 2700);
        return $jwt;
    }

    /** What the iPhone gets: the text for the system, the page to open and the pictures for the app */
    private static function applePayload(string $event, string $title, string $body, array $more): string
    {
        $aps = ['alert' => ['title' => $title, 'body' => $body], 'sound' => 'default', 'thread-id' => $event, 'mutable-content' => 1,
            'interruption-level' => $event === 'attack' ? 'time-sensitive' : 'active'];
        return json_encode(['aps' => $aps] + array_filter($more), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    /** one message to a device with the iPhone app; returns the HTTP status, 410 = the device is gone */
    private static function sendApple(string $way, string $token, string $event, string $title, string $body, array $more, string $tag): int
    {
        try {
            $apple = self::apple();
            $jwt = $apple === null ? '' : self::appleToken($apple);
            if ($jwt === '') return 0;
            $ch = curl_init('https://api.'.($way === 'sandbox' ? 'sandbox.' : '').'push.apple.com/3/device/'.$token);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => self::applePayload($event, $title, $body, $more),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2TLS, // Apple speaks nothing older
                CURLOPT_HTTPHEADER => array_merge([
                    'Content-Type: application/json',
                    'authorization: bearer '.$jwt,
                    'apns-topic: '.$apple['app'],
                    'apns-push-type: alert',
                    'apns-priority: 10',
                    'apns-expiration: '.(time() + 86400),
                ], $tag === '' ? [] : ['apns-collapse-id: '.(strlen($tag) > 64 ? sha1($tag) : $tag)]),
            ]);
            $answer = (string) curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($code >= 200 && $code < 300) return $code;
            $reason = (string) (json_decode($answer, true)['reason'] ?? '');
            if (in_array($reason, ['BadDeviceToken', 'Unregistered', 'ExpiredToken'], true)) return 410;
            if ($code === 403) ServerStore::forget('ios.jwt');
            if ($reason !== '') error_log('push: Apple says '.$reason);
            return $code === 410 || $code === 404 ? 0 : $code;
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function pemFromRaw(string $raw): string
    {
        return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode(hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200').$raw), 64, "\n")."-----END PUBLIC KEY-----\n";
    }

    /** RFC 8291 message encryption (aes128gcm, one record) for the browser key p256dh and its auth secret */
    public static function encrypt(string $p256dh, string $auth, string $payload): ?string
    {
        $ua_pub = self::unb64u($p256dh);
        $auth_secret = self::unb64u($auth);
        if (strlen($ua_pub) !== 65 || strlen($auth_secret) !== 16) return null;
        // ECDH with a fresh key pair
        $as_key = self::newKey();
        $as_pub = self::rawPublic($as_key);
        $shared = openssl_pkey_derive(openssl_pkey_get_public(self::pemFromRaw($ua_pub)), $as_key);
        if ($shared === false) return null;
        $ikm = hash_hkdf('sha256', $shared, 32, "WebPush: info\0".$ua_pub.$as_pub, $auth_secret);
        $salt = random_bytes(16);
        $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);
        $tag = '';
        $cipher = openssl_encrypt($payload."\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        return $salt.pack('N', 4096).chr(65).$as_pub.$cipher.$tag;
    }

    /** ECDSA signature: DER sequence to the plain 64 bytes JWT wants */
    private static function derToRaw(string $der): string
    {
        $pos = 2;
        if (ord($der[1]) & 0x80) $pos += ord($der[1]) & 0x7f;
        $out = '';
        for ($i = 0; $i < 2; $i++) {
            $len = ord($der[$pos + 1]);
            $int = substr($der, $pos + 2, $len);
            $out .= str_pad(ltrim($int, "\0"), 32, "\0", STR_PAD_LEFT);
            $pos += 2 + $len;
        }
        return $out;
    }

    // ---------------------------------------------------------------- finding events

    /** the texts in the language of the player (language/<code>/PUSH.php, English where one is missing) */
    private static function txt(string $lang): array
    {
        static $cache = [];
        if (!isset($cache[$lang])) {
            $LNG = [];
            foreach (['en', basename($lang)] as $code) {
                if (is_file($f = ROOT_PATH.'language/'.$code.'/PUSH.php')) include $f;
            }
            $cache[$lang] = $LNG;
        }
        return $cache[$lang];
    }

    /** at most once a minute: look for what happened since the last look */
    public static function maybeScan(): void
    {
        if (!self::available()) return;
        try {
            self::ensureTables();
            $db = Database::get();
            $state = $db->selectSingle('SELECT last_scan, fleet_until FROM '.self::t('state').' WHERE id = 1;');
            if (empty($state)) { self::vapid(); return; }
            $from = (int) $state['last_scan'];
            $now = TIMESTAMP;
            if ($now - $from < self::SCAN_EVERY) return;
            // claim this scan; a parallel request that loses the race does nothing
            $db->update('UPDATE '.self::t('state').' SET last_scan = :n WHERE id = 1 AND last_scan = :o;', [':n' => $now, ':o' => $from]);
            if ($db->rowCount() < 1) return;
            if ($from < $now - 3600) $from = $now - 3600; // after a long pause only the last hour

            $users = $db->select('SELECT DISTINCT o.id AS user_id FROM '.self::t('subs').' d INNER JOIN %%USERS%% u ON u.id = d.user_id
                INNER JOIN %%USERS%% o ON o.id = u.id OR (u.account_id > 0 AND o.account_id = u.account_id);');
            if (empty($users)) {
                $db->update('UPDATE '.self::t('state').' SET fleet_until = :n WHERE id = 1;', [':n' => $now + self::FLEET_AHEAD]);
                return;
            }
            $ids = implode(',', array_map(static fn ($r) => (int) $r['user_id'], $users));
            $info = [];
            foreach ($db->select('SELECT * FROM %%USERS%% WHERE id IN ('.$ids.');') as $u) $info[(int) $u['id']] = $u;
            $time = static function (int $uid, int $ts) use ($info): string {
                $d = new DateTime('@'.$ts);
                try { $d->setTimezone(new DateTimeZone((string) ($info[$uid]['timezone'] ?? ''))); }
                catch (Throwable $e) { $d->setTimezone(new DateTimeZone(date_default_timezone_get())); }
                return $d->format('H:i');
            };
            $T = static fn (int $uid) => self::txt((string) ($info[$uid]['lang'] ?? 'de'));
            $coord = static fn ($g, $s, $p) => '['.$g.':'.$s.':'.$p.']';

            // incoming attacks, spies, missiles (sent since the last scan)
            $rows = $db->select('SELECT f.fleet_target_owner AS uid, f.fleet_mission AS m, f.fleet_start_time AS at, f.fleet_start_galaxy AS sg, f.fleet_start_system AS ss, f.fleet_start_planet AS sp,
                    f.fleet_end_galaxy AS eg, f.fleet_end_system AS es, f.fleet_end_planet AS ep, f.fleet_end_type AS et
                FROM %%FLEETS%% f WHERE f.fleet_target_owner IN ('.$ids.') AND f.fleet_owner <> f.fleet_target_owner
                AND f.fleet_mission IN (1,2,6,9,10) AND f.fleet_mess = 0 AND ((f.start_time > :f AND f.start_time <= :n'.Modules::fleetFilter('f.fleet_id').')'.Modules::fleetSeen('f.fleet_id', $from, $now).');', [':f' => $from, ':n' => $now]);
            foreach ($rows as $r) {
                $uid = (int) $r['uid']; $t = $T($uid);
                $spy = (int) $r['m'] === 6;
                $title = $spy ? $t['spy'] : ((int) $r['m'] === 10 ? $t['missile'] : $t['attack']);
                $body = sprintf($spy ? $t['spy_b'] : $t['attack_b'], $coord($r['sg'], $r['ss'], $r['sp']), $coord($r['eg'], $r['es'], $r['ep']).((int) $r['et'] === 3 ? ' ☾' : ''), $time($uid, (int) $r['at']));
                self::notify($uid, $spy ? 'spy' : 'attack', $title, $body, '/game.php?page=fleetTable', 'inc-'.$r['eg'].':'.$r['es'].':'.$r['ep']);
            }

            // private messages
            $rows = $db->select('SELECT message_owner AS uid, message_from AS who, message_subject AS sub, message_text AS txt FROM %%MESSAGES%%
                WHERE message_owner IN ('.$ids.') AND message_type = 1 AND message_time > :f AND message_time <= :n;', [':f' => $from, ':n' => $now]);
            foreach ($rows as $r) {
                $uid = (int) $r['uid'];
                $text = trim(html_entity_decode(strip_tags((string) $r['txt']), ENT_QUOTES, 'UTF-8'));
                self::notify($uid, 'message', sprintf($T($uid)['message'], strip_tags((string) $r['who'])), shorten_text($text !== '' ? $text : (string) $r['sub'], 140), '/game.php?page=command&f=system', 'msg');
            }

            // direct messages in the chat (private messages between players live there)
            if (class_exists('ChatService')) {
                $rows = $db->select('SELECT recipient_id AS uid, sender_name AS who, text FROM %%CHAT_MSG%%
                    WHERE channel = \'dm\' AND recipient_id IN ('.$ids.') AND created > :f AND created <= :n;', [':f' => $from, ':n' => $now]);
                foreach ($rows as $r) {
                    $uid = (int) $r['uid'];
                    self::notify($uid, 'message', sprintf($T($uid)['message'], (string) $r['who']), shorten_text((string) $r['text'], 140), '/game.php?page=overview', 'dm');
                }
            }

            // group chats and invitations to them
            if (class_exists('ChatService')) {
                $rows = $db->select('SELECT m.user_id AS uid, c.sender_name AS who, c.text, g.name FROM %%CHAT_MSG%% c INNER JOIN %%CHAT_GROUP%% g ON g.id = c.ally_id
                    INNER JOIN %%CHAT_GROUP_MEMBER%% m ON m.group_id = g.id AND m.joined = 1 AND m.user_id <> c.sender_id
                    WHERE c.channel = \'grp\' AND m.user_id IN ('.$ids.') AND c.created > :f AND c.created <= :n
                    UNION ALL SELECT m.user_id, u.username, \'\', g.name FROM %%CHAT_GROUP_MEMBER%% m INNER JOIN %%CHAT_GROUP%% g ON g.id = m.group_id INNER JOIN %%USERS%% u ON u.id = m.by_id
                    WHERE m.joined = 0 AND m.user_id IN ('.$ids.') AND m.since > :f2 AND m.since <= :n2;', [':f' => $from, ':n' => $now, ':f2' => $from, ':n2' => $now]);
                foreach ($rows as $r) {
                    $uid = (int) $r['uid'];
                    self::notify($uid, 'group', sprintf($T($uid)['message'], (string) $r['who']), shorten_text($r['name'].($r['text'] !== '' ? ': '.$r['text'] : ''), 140), '/game.php?page=overview', 'chat');
                }
            }

            // finished buildings and research
            $names = static function (string $lang) {
                static $cache = [];
                if (!isset($cache[$lang])) {
                    $l = new Language($lang);
                    $l->includeData(['TECH']);
                    $cache[$lang] = is_array($l['tech']) ? $l['tech'] : [];
                }
                return $cache[$lang];
            };
            $rows = $db->select('SELECT id_owner AS uid, name, galaxy, `system`, planet, b_building_id AS q FROM %%PLANETS%%
                WHERE id_owner IN ('.$ids.') AND b_building > :f AND b_building <= :n;', [':f' => $from, ':n' => $now]);
            foreach ($rows as $r) {
                $uid = (int) $r['uid']; $lang = (string) ($info[$uid]['lang'] ?? 'de');
                $q = @unserialize((string) $r['q']);
                $el = is_array($q) && isset($q[0][0]) ? (int) $q[0][0] : 0;
                $nm = $names($lang)[$el] ?? '';
                self::notify($uid, 'build', self::txt($lang)['build'], sprintf(self::txt($lang)['build_b'], $nm ?: '…', $r['name'].' '.$coord($r['galaxy'], $r['system'], $r['planet'])), '/game.php?page=buildings', $r['galaxy'].':'.$r['system'].':'.$r['planet'], '', self::art($info[$uid], $el));
            }
            $rows = $db->select('SELECT id AS uid, b_tech_id AS el FROM %%USERS%% WHERE id IN ('.$ids.') AND b_tech > :f AND b_tech <= :n;', [':f' => $from, ':n' => $now]);
            foreach ($rows as $r) {
                $uid = (int) $r['uid']; $lang = (string) ($info[$uid]['lang'] ?? 'de');
                self::notify($uid, 'research', self::txt($lang)['research'], sprintf(self::txt($lang)['research_b'], $names($lang)[(int) $r['el']] ?? '…'), '/game.php?page=research', '', '', self::art($info[$uid], (int) $r['el']));
            }

            // the shipyard is through with its whole list; the list is only worked off when the player comes by
            $rows = $db->select('SELECT * FROM %%PLANETS%% WHERE id_owner IN ('.$ids.') AND b_shipyard_id <> \'\' AND last_update > :x;', [':x' => $now - 30 * 86400]);
            foreach ($rows as $p) {
                $uid = (int) $p['id_owner']; $lang = (string) ($info[$uid]['lang'] ?? 'de');
                $q = @unserialize((string) $p['b_shipyard_id'], ['allowed_classes' => false]);
                if (!is_array($q) || $q === [] || (int) $info[$uid]['vacation_mode'] === 1) continue;
                $info[$uid]['factor'] ??= getFactors($info[$uid]);
                $end = (int) $p['last_update'] - (int) $p['b_shipyard'];
                foreach ($q as $item) $end += (int) $item[1] * BuildFunctions::getBuildingTime($info[$uid], $p, (int) $item[0]);
                if ($end <= $from || $end > $now) continue;
                $made = [];
                foreach ($q as $item) $made[(int) $item[0]] = ($made[(int) $item[0]] ?? 0) + (int) $item[1];
                $list = implode(', ', array_map(static fn (int $id, int $n): string => pretty_number($n).' × '.($names($lang)[$id] ?? '…'), array_keys($made), $made));
                self::notify($uid, 'shipyard', self::txt($lang)['shipyard'], shorten_text($list, 110).' · '.$p['name'].' '.$coord($p['galaxy'], $p['system'], $p['planet']), '/game.php?page=shipyard&mode=fleet', $p['galaxy'].':'.$p['system'].':'.$p['planet'], '', self::art($info[$uid], (int) $q[0][0]));
            }

            // own fleets on the way home: announced shortly before they land
            $until = $now + self::FLEET_AHEAD;
            $rows = $db->select('SELECT fleet_owner AS uid, fleet_end_time AS at, fleet_start_galaxy AS g, fleet_start_system AS s, fleet_start_planet AS p, fleet_id AS id FROM %%FLEETS%%
                WHERE fleet_owner IN ('.$ids.') AND fleet_mess = 1 AND fleet_end_time > :f AND fleet_end_time <= :u;', [':f' => max((int) $state['fleet_until'], $now - 60), ':u' => $until]);
            foreach ($rows as $r) {
                $uid = (int) $r['uid'];
                self::notify($uid, 'fleet', $T($uid)['fleet'], sprintf($T($uid)['fleet_b'], $coord($r['g'], $r['s'], $r['p']), $time($uid, (int) $r['at'])), '/game.php?page=fleetTable', (string) $r['id']);
            }
            $db->update('UPDATE '.self::t('state').' SET fleet_until = :u WHERE id = 1;', [':u' => $until]);

            // what the premium packages have to tell: [[player, kind, title, body, url, tag, image, art]]
            foreach (Modules::filter('push.scan', [], $info, $from, $now) as $n) self::notify(...array_values($n));
        } catch (Throwable $e) {
            error_log('push: '.$e->getMessage().' '.basename($e->getFile()).':'.$e->getLine()); // notifications must never break a page
        }
    }
}
