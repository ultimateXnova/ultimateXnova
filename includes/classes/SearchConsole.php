<?php

require_once 'includes/classes/ServerStore.php';

/**
 *  ultimateXnova
 *
 * Figures of the Google Search Console for the statistics of the admin centre, without external libraries.
 * Access works with a service account: its key file is uploaded once, its e-mail address is added as a user in the
 * Search Console. Only reading is asked for. Answers are kept for some hours.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
class SearchConsole
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const API = 'https://www.googleapis.com/webmasters/v3/sites';
    private const SCOPE = 'https://www.googleapis.com/auth/webmasters.readonly';
    private const KEEP = 4 * 3600;

    /** countries as Google names them (three letters) => two letters */
    private const COUNTRIES = 'afgAF albAL dzaDZ andAD agoAO argAR armAM ausAU autAT azeAZ bhrBH bgdBD blrBY belBE blzBZ benBJ bolBO bihBA bwaBW braBR brnBN bgrBG bfaBF bdiBI khmKH cmrCM canCA cpvCV cafCF tcdTD chlCL chnCN colCO comKM cogCG codCD criCR civCI hrvHR cubCU cypCY czeCZ dnkDK djiDJ domDO ecuEC egyEG slvSV estEE ethET finFI fraFR gabGA gmbGM geoGE deuDE ghaGH grcGR gtmGT ginGN guyGY htiHT hndHN hkgHK hunHU islIS indIN idnID irnIR irqIQ irlIE isrIL itaIT jamJM jpnJP jorJO kazKZ kenKE korKR kwtKW kgzKG laoLA lvaLV lbnLB lbyLY lieLI ltuLT luxLU macMO mdgMG mwiMW mysMY mdvMV mliML mltMT mrtMR musMU mexMX mdaMD mcoMC mngMN mneME marMA mozMZ mmrMM namNA nplNP nldNL nzlNZ nicNI nerNE ngaNG mkdMK norNO omnOM pakPK psePS panPA pryPY perPE phlPH polPL prtPT priPR qatQA reuRE rouRO rusRU rwaRW sauSA senSN srbRS sgpSG svkSK svnSI somSO zafZA espES lkaLK sdnSD surSR sweSE cheCH syrSY twnTW tjkTJ tzaTZ thaTH tgoTG ttoTT tunTN turTR tkmTM ugaUG ukrUA areAE gbrGB usaUS uryUY uzbUZ venVE vnmVN yemYE zmbZM zweZW xkkXK';

    /** @var callable|null for tests: takes the place of the requests to Google, fn(array $requests): array */
    public static $transport = null;

    public static function available(): bool
    {
        return function_exists('curl_multi_init') && function_exists('openssl_sign');
    }

    // ---------------------------------------------------------------- connection

    private static function account(): array
    {
        $account = json_decode(ServerStore::getSecret('gsc.account'), true);

        return is_array($account) ? $account : [];
    }

    /** e-mail address of the service account, '' when nothing is connected */
    public static function email(): string
    {
        return (string) (self::account()['client_email'] ?? '');
    }

    /** Takes the key file of a service account; false when it is something else */
    public static function connect(string $json): bool
    {
        $data = json_decode($json, true);
        if (!is_array($data) || ($data['type'] ?? '') !== 'service_account' || !filter_var($data['client_email'] ?? '', FILTER_VALIDATE_EMAIL)
            || !is_string($data['private_key'] ?? null) || !openssl_pkey_get_private($data['private_key']))
        {
            return false;
        }
        self::disconnect();
        ServerStore::setSecret('gsc.account', json_encode(['client_email' => $data['client_email'], 'private_key' => $data['private_key'], 'kid' => (string) ($data['private_key_id'] ?? '')], JSON_THROW_ON_ERROR));

        return true;
    }

    public static function disconnect(): void
    {
        ServerStore::forget('gsc.');
    }

    /** Next look asks Google again */
    public static function refresh(): void
    {
        ServerStore::forget('gsc.kept.');
    }

    private static function token(): string
    {
        $token = ServerStore::getSecret('gsc.token');
        if ($token !== '')
        {
            return $token;
        }
        $account = self::account();
        $encode = static fn (string $s): string => rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
        $now = time();
        $jwt = $encode(json_encode(array_filter(['alg' => 'RS256', 'typ' => 'JWT', 'kid' => $account['kid'] ?? '']), JSON_THROW_ON_ERROR))
            .'.'.$encode(json_encode(['iss' => $account['client_email'], 'scope' => self::SCOPE, 'aud' => self::TOKEN_URL, 'iat' => $now, 'exp' => $now + 3600], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        $signature = '';
        if (!openssl_sign($jwt, $signature, $account['private_key'], OPENSSL_ALGO_SHA256))
        {
            throw new SearchConsoleError('key');
        }
        [$answer] = self::ask([['url' => self::TOKEN_URL, 'form' => ['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt.'.'.$encode($signature)]]]);
        if ($answer['status'] === 0)
        {
            throw new SearchConsoleError('net');
        }
        if (empty($answer['data']['access_token']))
        {
            throw new SearchConsoleError('key', (string) ($answer['data']['error_description'] ?? ''));
        }
        ServerStore::setSecret('gsc.token', $answer['data']['access_token'], max(60, (int) ($answer['data']['expires_in'] ?? 3600) - 120));

        return $answer['data']['access_token'];
    }

    // ---------------------------------------------------------------- requests

    /** Several requests at the same time; each: url, optional form (POST fields), json (POST body) and token */
    private static function ask(array $requests): array
    {
        if (self::$transport !== null)
        {
            return (self::$transport)($requests);
        }
        $multi = curl_multi_init();
        $handles = [];
        foreach ($requests as $i => $request)
        {
            $head = ['Accept: application/json'];
            $curl = curl_init($request['url']);
            curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 12, CURLOPT_FOLLOWLOCATION => false, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]);
            if (isset($request['token']))
            {
                $head[] = 'Authorization: Bearer '.$request['token'];
            }
            if (isset($request['json']))
            {
                $head[] = 'Content-Type: application/json';
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($request['json'], JSON_THROW_ON_ERROR));
            }
            elseif (isset($request['form']))
            {
                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($request['form']));
            }
            curl_setopt($curl, CURLOPT_HTTPHEADER, $head);
            curl_multi_add_handle($multi, $curl);
            $handles[$i] = $curl;
        }
        do
        {
            $state = curl_multi_exec($multi, $running);
            if ($running)
            {
                curl_multi_select($multi, 1);
            }
        }
        while ($running && $state === CURLM_OK);
        $answers = [];
        foreach ($handles as $i => $curl)
        {
            $data = json_decode((string) curl_multi_getcontent($curl), true);
            $answers[$i] = ['status' => (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), 'data' => is_array($data) ? $data : []];
            curl_multi_remove_handle($multi, $curl);
        }
        curl_multi_close($multi);

        return $answers;
    }

    /** Asks with the token of the account and turns refusals into an error the page can explain */
    private static function api(array $requests): array
    {
        $token = self::token();
        $answers = self::ask(array_map(static fn (array $r): array => $r + ['token' => $token], $requests));
        foreach ($answers as $answer)
        {
            if ($answer['status'] === 200)
            {
                continue;
            }
            $error = $answer['data']['error'] ?? [];
            $text = is_array($error) ? (string) ($error['message'] ?? '') : '';
            if ($answer['status'] === 401)
            {
                ServerStore::forget('gsc.token');
            }
            $off = $answer['status'] === 403 && preg_match('/accessNotConfigured|SERVICE_DISABLED|has not been used/', json_encode($error) ?: '');
            throw new SearchConsoleError($answer['status'] === 0 || $answer['status'] >= 500 ? 'net' : ($off ? 'api' : ($answer['status'] === 429 ? 'limit' : 'access')), $text);
        }

        return array_column($answers, 'data');
    }

    // ---------------------------------------------------------------- what the page shows

    /** Addresses of the properties the account may read */
    public static function sites(): array
    {
        $kept = json_decode(ServerStore::get('gsc.kept.sites'), true);
        if (is_array($kept))
        {
            return $kept;
        }
        [$data] = self::api([['url' => self::API]]);
        $sites = [];
        foreach ($data['siteEntry'] ?? [] as $entry)
        {
            if (($entry['permissionLevel'] ?? '') !== 'siteUnverifiedUser' && !isset($entry['platformProperty']))
            {
                $sites[] = (string) $entry['siteUrl'];
            }
        }
        sort($sites);
        // an account that was just added should not wait for hours
        if ($sites !== [])
        {
            ServerStore::set('gsc.kept.sites', json_encode($sites, JSON_THROW_ON_ERROR), self::KEEP);
        }

        return $sites;
    }

    /** The chosen property; without a choice the one that fits the address of the game */
    public static function site(array $sites): string
    {
        $chosen = ServerStore::get('gsc.site');
        if (in_array($chosen, $sites, true))
        {
            return $chosen;
        }
        $host = strtolower((string) parse_url('//'.HTTP_HOST, PHP_URL_HOST));
        foreach ($sites as $site)
        {
            if ((string) parse_url($site, PHP_URL_HOST) === $host)
            {
                return $site;
            }
        }
        foreach ($sites as $site)
        {
            if (str_starts_with($site, 'sc-domain:') && str_ends_with('.'.$host, '.'.substr($site, 10)))
            {
                return $site;
            }
        }

        return $sites[0] ?? '';
    }

    public static function choose(string $site): void
    {
        ServerStore::set('gsc.site', $site);
    }

    private static function sum(array $days): array
    {
        $clicks = array_sum(array_column($days, 'clicks'));
        $shown = array_sum(array_column($days, 'shown'));
        $place = 0;
        foreach ($days as $day)
        {
            $place += $day['place'] * $day['shown'];
        }

        return ['clicks' => (int) $clicks, 'shown' => (int) $shown, 'ctr' => $shown > 0 ? $clicks / $shown * 100 : 0, 'place' => $shown > 0 ? $place / $shown : 0];
    }

    /** Figures of one property: days, sums (now and before) and the lists */
    public static function report(string $site, int $days): array
    {
        $name = 'gsc.kept.'.$days.'.'.substr(hash('sha256', $site), 0, 24);
        $kept = json_decode(ServerStore::get($name), true);
        if (is_array($kept))
        {
            return $kept;
        }

        // Google counts days in Californian time; the last full day is the end
        $end = new DateTimeImmutable('yesterday', new DateTimeZone('America/Los_Angeles'));
        $from = $end->modify('-'.($days - 1).' days');
        $before = $from->modify('-'.$days.' days');
        $url = self::API.'/'.rawurlencode($site);
        $query = static fn (string $by, DateTimeImmutable $start, int $rows): array => ['url' => $url.'/searchAnalytics/query',
            'json' => ['startDate' => $start->format('Y-m-d'), 'endDate' => $end->format('Y-m-d'), 'dimensions' => [$by], 'type' => 'web', 'dataState' => 'all', 'rowLimit' => $rows]];
        $data = self::api([$query('date', $before, 1000), $query('query', $from, 15), $query('page', $from, 10), $query('country', $from, 10), $query('device', $from, 3), ['url' => $url.'/sitemaps']]);

        $all = [];
        for ($day = $before; $day <= $end; $day = $day->modify('+1 day'))
        {
            $all[$day->format('Y-m-d')] = ['clicks' => 0, 'shown' => 0, 'place' => 0];
        }
        $last = '';
        foreach ($data[0]['rows'] ?? [] as $row)
        {
            $all[$row['keys'][0]] = ['clicks' => (int) $row['clicks'], 'shown' => (int) $row['impressions'], 'place' => (float) ($row['position'] ?? 0)];
            $last = max($last, $row['keys'][0]);
        }
        $now = array_slice($all, $days, null, true);
        $list = static fn (array $answer): array => array_map(static fn (array $row): array => ['key' => (string) $row['keys'][0], 'clicks' => (int) $row['clicks'], 'shown' => (int) $row['impressions'],
            'ctr' => round($row['ctr'] * 100, 1), 'place' => round((float) ($row['position'] ?? 0), 1)], $answer['rows'] ?? []);
        $countries = [];
        foreach (explode(' ', self::COUNTRIES) as $pair)
        {
            $countries[substr($pair, 0, 3)] = substr($pair, 3);
        }
        $report = ['days' => $now, 'last' => $last, 'now' => self::sum($now), 'before' => self::sum(array_slice($all, 0, $days, true)),
            'queries' => $list($data[1]), 'pages' => $list($data[2]), 'devices' => $list($data[4]), 'sitemaps' => [],
            'countries' => array_map(static fn (array $row): array => ['key' => $countries[$row['key']] ?? strtoupper($row['key'])] + $row, $list($data[3]))];
        foreach ($data[5]['sitemap'] ?? [] as $map)
        {
            $report['sitemaps'][] = ['path' => (string) $map['path'], 'read' => isset($map['lastDownloaded']) ? (int) strtotime($map['lastDownloaded']) : 0,
                'urls' => array_sum(array_map('intval', array_column($map['contents'] ?? [], 'submitted'))), 'errors' => (int) ($map['errors'] ?? 0), 'warnings' => (int) ($map['warnings'] ?? 0)];
        }
        ServerStore::set($name, json_encode($report, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE), self::KEEP);

        return $report;
    }
}

/** kind: key, access, api, limit or net; the message is the text of Google */
class SearchConsoleError extends RuntimeException
{
    public string $kind;

    public function __construct(string $kind, string $message = '')
    {
        parent::__construct($message);
        $this->kind = $kind;
    }
}
