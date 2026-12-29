<?php

/**
 *  ultimateXnova
 *
 * Catalogue of the switchable features ("modules"). Every module can be turned on and off
 * per universe (config moduls). Premium modules ship their code separately in the folder
 * premium/<name>/ that is not part of the public repository (see .gitignore): without that
 * folder they show up as "not installed" and stay off.
 *
 * A premium package is a folder premium/<name>/ with a module.php:
 *     return ['id' => 67, 'name' => 'Discord bridge', 'version' => '1.0', 'boot' => 'boot.php'];
 * "id" is the module it provides (one of the MODULE_* ids marked premium below, or an id of
 * 100 and up for modules that exist only as premium packages); "boot" is included on every
 * request and registers what the package adds.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class Modules
{
    public const PREMIUM_DIR = 'premium/';

    /**
     * Modules whose code is delivered as a premium package. Empty: everything that is in
     * the repository is free. Move an id here once its code lives in premium/<name>/.
     */
    public const PREMIUM = [MODULE_CHAT, MODULE_DISCORD_BRIDGE, MODULE_AUTH_OAUTH,
        MODULE_BOTS, MODULE_BOT_CHAT, MODULE_BOT_MESSAGES];

    /** group => module ids, in the order shown in the admin centre */
    public const GROUPS = [
        'economy'   => [MODULE_BUILDING, MODULE_RESEARCH, MODULE_SHIPYARD_FLEET, MODULE_SHIPYARD_DEFENSIVE, MODULE_RESSOURCE_LIST,
            MODULE_TRADER, MODULE_FLEET_TRADER, MODULE_MARKET_PLACE, MODULE_OFFICERS, MODULE_DMEXTRAS, MODULE_COLLECT_MINES,
            MODULE_RELOCATE, MODULE_IMPERIUM, MODULE_TECHTREE, MODULE_PLANET_SELECTOR],
        'military'  => [MODULE_MISSION_ATTACK, MODULE_MISSION_ACS, MODULE_MISSION_SPY, MODULE_MISSION_DESTROY, MODULE_MISSION_EXPEDITION,
            MODULE_AUTOEXPEDITION, MODULE_MISSION_DARKMATTER, MODULE_MISSION_RECYCLE, MODULE_MISSION_HOLD, MODULE_MISSION_TRANSPORT,
            MODULE_MISSION_COLONY, MODULE_MISSION_STATION, MODULE_MISSION_TRADE, MODULE_MISSION_TRANSFER, MODULE_MISSILEATTACK,
            MODULE_FLEET_TABLE, MODULE_FLEET_EVENTS, MODULE_ATTACK_ALERT, MODULE_PHALANX, MODULE_SIMULATOR, MODULE_FLIGHT_SIMULATOR,
            MODULE_FIND_DEBRIS, MODULE_GALAXY],
        'community' => [MODULE_ALLIANCE, MODULE_CHAT, MODULE_MESSAGES, MODULE_BUDDYLIST, MODULE_NOTICE, MODULE_PLAYERCARD,
            MODULE_SEARCH, MODULE_STATISTICS, MODULE_RECORDS, MODULE_BATTLEHALL, MODULE_BANLIST, MODULE_SUPPORT, MODULE_QUESTIONS,
            MODULE_FORUM, MODULE_DISCORD, MODULE_BANNER, MODULE_SHORTCUTS, MODULE_INFORMATION,
            MODULE_SERVER_INFO, MODULE_CHANGELOG, MODULE_THEME_CHOICE],
        'bots'      => [MODULE_BOTS, MODULE_BOT_CHAT, MODULE_BOT_MESSAGES],
        'login'     => [MODULE_LOGIN_NEWS, MODULE_LOGIN_SCREENSHOTS, MODULE_LOGIN_BANLIST, MODULE_LOGIN_BATTLEHALL,
            MODULE_LOGIN_DISCLAIMER, MODULE_GUEST, MODULE_AUTH_GOOGLE, MODULE_AUTH_DISCORD, MODULE_AUTH_OAUTH, MODULE_TWOFA, MODULE_SHIELD, MODULE_FIXED_LANG],
        'system'    => [MODULE_BACKUP, MODULE_MULTIVERSE, MODULE_DISCORD_BRIDGE],
    ];

    /** Modules shown together as one switch with its parts folded away */
    public const BUNDLES = [
        'build'    => [MODULE_BUILDING, MODULE_RESEARCH, MODULE_SHIPYARD_FLEET, MODULE_SHIPYARD_DEFENSIVE, MODULE_RESSOURCE_LIST],
        'trade'    => [MODULE_TRADER, MODULE_FLEET_TRADER, MODULE_MARKET_PLACE, MODULE_OFFICERS, MODULE_DMEXTRAS],
        'missions' => [MODULE_MISSION_ATTACK, MODULE_MISSION_ACS, MODULE_MISSION_SPY, MODULE_MISSION_DESTROY, MODULE_MISSION_EXPEDITION,
            MODULE_AUTOEXPEDITION, MODULE_MISSION_DARKMATTER, MODULE_MISSION_RECYCLE, MODULE_MISSION_HOLD, MODULE_MISSION_TRANSPORT,
            MODULE_MISSION_COLONY, MODULE_MISSION_STATION, MODULE_MISSION_TRADE, MODULE_MISSION_TRANSFER, MODULE_MISSILEATTACK],
        'fleetview' => [MODULE_FLEET_TABLE, MODULE_FLEET_EVENTS, MODULE_ATTACK_ALERT, MODULE_PHALANX],
        'sims'     => [MODULE_SIMULATOR, MODULE_FLIGHT_SIMULATOR],
        'rankings' => [MODULE_STATISTICS, MODULE_RECORDS, MODULE_BATTLEHALL, MODULE_BANLIST, MODULE_BANNER],
        'help'     => [MODULE_SUPPORT, MODULE_QUESTIONS, MODULE_INFORMATION, MODULE_SERVER_INFO, MODULE_CHANGELOG],
        'bots'     => [MODULE_BOTS, MODULE_BOT_CHAT, MODULE_BOT_MESSAGES],
        'loginpages' => [MODULE_LOGIN_NEWS, MODULE_LOGIN_SCREENSHOTS, MODULE_LOGIN_BANLIST, MODULE_LOGIN_BATTLEHALL, MODULE_LOGIN_DISCLAIMER],
        'signin'   => [MODULE_GUEST, MODULE_AUTH_GOOGLE, MODULE_AUTH_DISCORD, MODULE_AUTH_OAUTH, MODULE_TWOFA, MODULE_SHIELD],
    ];

    /** Standard modules: the game needs them, they are always on */
    public const CORE = [MODULE_BUILDING, MODULE_RESEARCH, MODULE_SHIPYARD_FLEET, MODULE_SHIPYARD_DEFENSIVE,
        MODULE_RESSOURCE_LIST, MODULE_MESSAGES, MODULE_FLEET_TABLE, MODULE_GALAXY, MODULE_MISSION_TRANSPORT,
        MODULE_MISSION_STATION, MODULE_MISSION_COLONY, MODULE_INFORMATION];

    /** groups that belong to the whole server: stored with the first universe, valid for all */
    public const GLOBAL_GROUPS = ['login', 'system', 'premium'];

    public static function isCore(int $id): bool
    {
        return in_array($id, self::CORE, true);
    }

    public static function isGlobal(int $id): bool
    {
        if ($id >= 100)
        {
            return true; // premium-only modules are set for the whole server
        }
        foreach (self::GLOBAL_GROUPS as $group)
        {
            if (in_array($id, self::GROUPS[$group] ?? [], true))
            {
                return true;
            }
        }

        return false;
    }

    /** Bootstrap icons for the admin list */
    public const ICONS = [
        'economy' => 'bi-buildings', 'military' => 'bi-rocket-takeoff', 'community' => 'bi-people',
        'bots' => 'bi-robot', 'login' => 'bi-box-arrow-in-right', 'system' => 'bi-hdd-stack', 'premium' => 'bi-gem',
    ];

    private static ?array $packages = null;

    /** event => callables, registered by premium packages in their boot.php */
    private static array $hooks = [];

    /** "adm"|"game"|"login" => page class => file */
    private static array $pages = [];

    /**
     * Hook points of the core:
     *   register.fields()            HTML below e-mail and password in the introduction and on the page that secures a game
     *   account.secured($id, $mail, $post) the player gave the account an address and a password
     *   secure.services($user)       HTML: links to services a guest can connect
     *   register.verified($id, $row) the new player exists now; $row is the stored sign-up
     *   account.created($id, $mail)  a new central account
     *   settings.fields($user)       HTML for the game settings
     *   settings.logins($user)       HTML for the settings, linked sign-in services
     *   settings.save($user)         the settings form was sent
     *   admin.nav()                  [section key => [[label, icon, params, permission], …]]
     *   tick()                       on game page loads (background work)
     *   game.overview.top(), game.overview()  HTML at the top and at the end of the overview
     *   production.cuts($user, $from, $to)  moments at which the production of a player changed
     *   vars.elements()              buildings a package brings along (see vars.php)
     *   lang.tech($lang, $texts)     their names and texts: ['tech' => [id => name], 'shortDescription' => …]
     *   element.allowed($user, $id)  false = this player cannot build that element
     *   element.image($id)           web path of a picture
     *   player.tags($ids, $universe)      a label beside the players: ['label' => 'Volk', 'tags' => [user id => html]]
     *   filter chat.group($group, $user)  a room of the chat for a group of players: ['id' => 1, 'name' => '…']
     *   admin.theme($universe), admin.theme.save($universe)  more panels on the page for colour and background
     *   game.gate($user)             address the player has to see first, or ''
     *   loot.share($planet)          factor on what attackers may take (1 = all of it)
     *   fleet.hidden($column)        SQL condition that is true for fleets the target may already see
     *   fleet.seen($column, $from, $to)  SQL condition for fleets that came into sight in that time (push messages)
     *   filter fleet.missions($missions, $info, $planet), spy.classes($classes, $user, $planet)
     *   filter spy.photo($url, $target)  picture on the spy card for a place that is no planet
     *   spy.after($fleet, $planet)   probes have looked at a planet
     *   galaxy.view($galaxy, $system)    HTML above the planets of a system
     *   battle.losses($lost, $fleet) ships every player lost: [user id => [ship id => amount]]
     *   filter tour.steps, tour.areas, base.view, build.group, theme.default: value first, see filter()
     */
    public static function on(string $event, callable $callback): void
    {
        self::$hooks[$event][] = $callback;
    }

    /** Runs all callbacks of an event; returns their results */
    public static function fire(string $event, ...$args): array
    {
        $out = [];
        foreach (self::$hooks[$event] ?? [] as $callback)
        {
            try
            {
                $out[] = $callback(...$args);
            }
            catch (Throwable $e)
            {
                reportError($e, 'premium:'.$event, true);
            }
        }

        return $out;
    }

    /** Hands a value through all callbacks of an event; each gets what the one before returned (null = unchanged) */
    public static function filter(string $event, $value, ...$args)
    {
        foreach (self::$hooks[$event] ?? [] as $callback)
        {
            try
            {
                $value = $callback($value, ...$args) ?? $value;
            }
            catch (Throwable $e)
            {
                reportError($e, 'premium:'.$event, true);
            }
        }

        return $value;
    }

    /** SQL that leaves out fleets their target cannot see yet, to append to a WHERE */
    public static function fleetFilter(string $column): string
    {
        return implode('', array_map(static fn (string $sql): string => ' AND '.$sql, array_filter(self::fire('fleet.hidden', $column), 'is_string')));
    }

    /** SQL that adds fleets which came into sight between two times */
    public static function fleetSeen(string $column, int $from, int $to): string
    {
        return implode('', array_map(static fn (string $sql): string => ' OR '.$sql, array_filter(self::fire('fleet.seen', $column, $from, $to), 'is_string')));
    }

    /** Joined HTML of an event */
    public static function html(string $event, ...$args): string
    {
        return implode('', array_filter(self::fire($event, ...$args), 'is_string'));
    }

    /** "game"|"adm"|"login" page of a package; it wins over a core page of the same name */
    public static function addPage(string $area, string $class, string $file): void
    {
        self::$pages[$area][$class] = $file;
    }

    /** File of a page a package adds, or null */
    public static function pagePath(string $area, string $class): ?string
    {
        $file = self::$pages[$area][$class] ?? null;

        return $file !== null && is_file($file) ? $file : null;
    }

    /** name => template file of a package, shown only while its module is on */
    private static array $views = [];

    public static function addView(string $name, string $file, int $module): void
    {
        self::$views[$name] = [$file, $module];
    }

    /** name => "file:<path>" for templates: {if isset($premium_views.x)}{include file=$premium_views.x}{/if} */
    public static function views(): array
    {
        $out = [];
        foreach (self::$views as $name => [$file, $module])
        {
            if (is_file($file) && isModuleAvailable($module))
            {
                $out[$name] = 'file:'.$file;
            }
        }

        return $out;
    }

    /** Web path of a file inside a package, e.g. for scripts and models */
    public static function url(string $file): string
    {
        return str_replace(ROOT_PATH, '', str_replace('\\', '/', $file));
    }

    /**
     * Text of a premium admin page. The German text is the key; the other languages
     * come from premium/<name>/lang/admin/<language>.php, missing ones appear in English.
     */
    public static function say(string $text, mixed ...$args): string
    {
        $LNG = $GLOBALS['LNG'] ?? null;
        $say = self::texts($LNG instanceof Language ? $LNG->getLanguage() : 'en')[$text] ?? $text;

        return $args ? vsprintf($say, $args) : $say;
    }

    /** All texts of the premium admin pages in one language */
    public static function texts(string $language): array
    {
        static $cache = [];
        if (!isset($cache[$language]))
        {
            $cache[$language] = [];
            foreach (array_unique([in_array($language, ['de', 'bar'], true) ? 'de' : 'en', basename($language)]) as $code)
            {
                foreach (glob(ROOT_PATH.self::PREMIUM_DIR.'*/lang/admin/'.$code.'.php') ?: [] as $file)
                {
                    $cache[$language] = (array) (include $file) + $cache[$language];
                }
            }
        }

        return $cache[$language];
    }

    /** Installed premium packages: module id => manifest */
    public static function packages(): array
    {
        if (self::$packages !== null)
        {
            return self::$packages;
        }
        self::$packages = [];
        $manifests = [];
        $replaced = [];
        foreach (glob(ROOT_PATH.self::PREMIUM_DIR.'*/module.php') ?: [] as $file)
        {
            $manifests[$file] = include $file;
            $replaced = array_merge($replaced, (array) ($manifests[$file]['replaces'] ?? []));
        }
        foreach ($manifests as $file => $manifest)
        {
            // an older package that is part of a newer one now may still lie there after an update
            if (in_array(basename(dirname($file)), $replaced, true))
            {
                continue;
            }
            if (is_array($manifest) && (isset($manifest['id']) || isset($manifest['ids'])))
            {
                // one package may bring several modules ('ids'); the first one names it
                $manifest['dir'] = dirname($file).'/';
                $manifest['ids'] = array_map('intval', (array) ($manifest['ids'] ?? [$manifest['id']]));
                $manifest['id'] = $manifest['ids'][0];
                foreach ($manifest['ids'] as $id)
                {
                    self::$packages[$id] = $manifest;
                }
            }
        }

        return self::$packages;
    }

    /** Includes the boot files of all installed premium packages (once per request) */
    public static function bootPremium(): void
    {
        $booted = [];
        foreach (self::packages() as $manifest)
        {
            if (isset($booted[$manifest['dir']]))
            {
                continue;
            }
            $booted[$manifest['dir']] = true;
            if (!empty($manifest['boot']) && is_file($manifest['dir'].basename($manifest['boot'])))
            {
                require_once $manifest['dir'].basename($manifest['boot']);
            }
        }
    }

    public static function isPremium(int $id): bool
    {
        return in_array($id, self::PREMIUM, true) || $id >= 100;
    }

    /** Pictures of the premium modules (styles/theme/nextgen/img/setup), shown in the setup and in the admin centre */
    public const PICTURES = [
        MODULE_CHAT => 'chat', MODULE_BOTS => 'bots', MODULE_BOT_CHAT => 'bots', MODULE_BOT_MESSAGES => 'bots', MODULE_DISCORD_BRIDGE => 'discord', MODULE_AUTH_OAUTH => 'oauth',
        100 => 'newsletter', 101 => 'views3d', 102 => 'shop', 103 => 'achievements', 104 => 'achievements', 106 => 'items', 107 => 'coupons',
        108 => 'allianceplus', 110 => 'stealth', 111 => 'immersive', 112 => 'races', 113 => 'pirates', 114 => 'traders', 115 => 'chat', 116 => 'events',
    ];

    /** A free module is always installed, a premium one only with its package */
    public static function installed(int $id): bool
    {
        return !self::isPremium($id) || isset(self::packages()[$id]);
    }

    /** Off until an admin switches it on: a list of switches written before it existed does not count as yes */
    public static function first(int $id): int
    {
        return in_array($id, [MODULE_GUEST, MODULE_FIXED_LANG], true) ? 0 : 1;
    }

    /** Highest module id in use, premium packages included */
    public static function amount(): int
    {
        $ids = array_keys(self::packages());

        return max(MODULE_AMOUNT, $ids ? max($ids) + 1 : 0);
    }

    /** group => [id => [name, state, premium, installed]] for the admin centre */
    public static function catalogue(Config $config, $LNG): array
    {
        $states = explode(';', (string) $config->moduls);
        $root = explode(';', (string) Config::get(ROOT_UNI)->moduls);
        $entry = static function (int $id, string $name) use ($states, $root): array {
            $state = self::isGlobal($id) ? $root : $states;

            return [
                'name'      => $name,
                'core'      => self::isCore($id),
                'global'    => self::isGlobal($id),
                'state'     => self::isCore($id) || ((int) ($state[$id] ?? self::first($id)) === 1 && self::installed($id)),
                'premium'   => self::isPremium($id),
                'installed' => self::installed($id),
                'image'     => self::PICTURES[$id] ?? '',
            ];
        };

        $list = [];
        $seen = [];
        foreach (self::GROUPS as $group => $ids)
        {
            foreach ($ids as $id)
            {
                $list[$group][$id] = $entry($id, $LNG['modul_'.$id] ?? 'Modul '.$id);
                $seen[$id] = true;
            }
        }
        for ($id = 0; $id < MODULE_AMOUNT; $id++)
        {
            if (!isset($seen[$id]))
            {
                $list['system'][$id] = $entry($id, $LNG['modul_'.$id] ?? 'Modul '.$id);
            }
        }
        foreach (self::packages() as $id => $manifest)
        {
            if ($id >= MODULE_AMOUNT)
            {
                $names = (array) ($manifest['names'] ?? []);
                $list['premium'][$id] = $entry($id, self::say((string) ($names[$id] ?? $manifest['name'] ?? 'Premium '.$id)));
            }
        }

        // fold bundles into one entry, at the place of their first member
        foreach ($list as $group => $mods)
        {
            $out = [];
            foreach ($mods as $id => $m)
            {
                $bundle = null;
                foreach (self::BUNDLES as $key => $ids)
                {
                    if (in_array($id, $ids, true))
                    {
                        $bundle = $key;
                        break;
                    }
                }
                if ($bundle === null)
                {
                    $out[$id] = $m;
                    continue;
                }
                $bkey = 'b_'.$bundle;
                if (!isset($out[$bkey]))
                {
                    $out[$bkey] = ['bundle' => true, 'name' => $LNG['mod_bundle_'.$bundle] ?? $bundle, 'children' => [], 'on' => 0, 'locked' => true];
                }
                $out[$bkey]['children'][$id] = $m;
                $out[$bkey]['on'] += $m['state'] ? 1 : 0;
                $out[$bkey]['locked'] = $out[$bkey]['locked'] && ($m['core'] || !$m['installed']);
            }
            $list[$group] = $out;
        }

        return $list;
    }

    /** Labels the packages show beside players: ['label' => heading, 'tags' => [user id => html]] */
    public static function playerTags(array $ids, int $universe): array
    {
        $out = ['label' => '', 'tags' => []];
        foreach (self::fire('player.tags', $ids, $universe) as $part)
        {
            if (!empty($part['tags']))
            {
                $out['label'] = $out['label'] !== '' ? $out['label'] : (string) $part['label'];
                foreach ($part['tags'] as $id => $html)
                {
                    $out['tags'][$id] = trim(($out['tags'][$id] ?? '').' '.$html);
                }
            }
        }

        return $out;
    }
}
