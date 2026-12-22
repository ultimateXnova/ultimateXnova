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
            MODULE_LOGIN_DISCLAIMER, MODULE_AUTH_GOOGLE, MODULE_AUTH_DISCORD, MODULE_AUTH_OAUTH, MODULE_TWOFA],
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
        'signin'   => [MODULE_AUTH_GOOGLE, MODULE_AUTH_DISCORD, MODULE_AUTH_OAUTH, MODULE_TWOFA],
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
     *   register.fields()            HTML for the sign-up form (inputs with data-register-extra are sent along)
     *   register.sent($email, $ok)   after a sign-up was stored
     *   register.verified($id, $row) the new player exists now; $row is the stored sign-up
     *   account.created($id, $mail)  a new central account
     *   settings.fields($user)       HTML for the game settings
     *   settings.logins($user)       HTML for the settings, linked sign-in services
     *   settings.save($user)         the settings form was sent
     *   admin.nav()                  [section key => [[label, icon, params, permission], …]]
     *   tick()                       on game page loads (background work)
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

    /** Installed premium packages: module id => manifest */
    public static function packages(): array
    {
        if (self::$packages !== null)
        {
            return self::$packages;
        }
        self::$packages = [];
        foreach (glob(ROOT_PATH.self::PREMIUM_DIR.'*/module.php') ?: [] as $file)
        {
            $manifest = include $file;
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

    /** A free module is always installed, a premium one only with its package */
    public static function installed(int $id): bool
    {
        return !self::isPremium($id) || isset(self::packages()[$id]);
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
                'state'     => self::isCore($id) || ((int) ($state[$id] ?? 1) === 1 && self::installed($id)),
                'premium'   => self::isPremium($id),
                'installed' => self::installed($id),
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
                $list['premium'][$id] = $entry($id, (string) ($names[$id] ?? $manifest['name'] ?? 'Premium '.$id));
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
}
