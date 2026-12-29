<?php

/**
 *  ultimateXnova
 *  Resets parts of a universe. Every option stands on its own.
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowResetPage extends AbstractAdminPage
{
    /** group => options => text */
    private const OPTIONS = [
        're_player_and_planets' => ['players' => 're_reset_player', 'planets' => 're_reset_planets', 'moons' => 're_reset_moons'],
        're_defenses_and_ships' => ['ships' => 're_ships', 'defenses' => 're_defenses', 'shipyard' => 're_reset_hangar', 'fleets' => 're_reset_fleets'],
        're_buldings'           => ['buildings' => 're_buildings_pl', 'moonbuildings' => 're_buildings_lu', 'queue' => 're_reset_buldings'],
        're_inve_ofis'          => ['tech' => 're_investigations', 'officers' => 're_ofici', 'techqueue' => 're_reset_invest'],
        're_resources'          => ['resources' => 're_resources_met_cry', 'darkmatter' => 're_resources_dark'],
        're_general'            => ['alliances' => 're_reset_allys', 'friends' => 're_reset_buddies', 'messages' => 're_reset_messages', 'notes' => 're_reset_notes', 'battles' => 're_reset_rw', 'bans' => 're_reset_banned'],
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /** @return array<array{label: string, options: array<string, string>}> */
    public static function groups(): array
    {
        global $LNG;
        $groups = [];
        foreach (self::OPTIONS as $title => $options)
        {
            $groups[] = ['label' => $LNG[$title], 'options' => array_map(static fn (string $key): string => trim(preg_replace('/^Reset\s+/i', '', $LNG[$key])), $options)];
        }

        return $groups;
    }

    public function show(): void
    {
        $this->assign(['groups' => self::groups(), 'uni' => Universe::getName(Universe::getEmulated())]);
        $this->display('page.reset.default.tpl');
    }

    public function send(): void
    {
        global $LNG, $RESLIST, $RESOURCE;
        self::requirePost();
        $uni = Universe::getEmulated();
        $url = 'admin.php?page=reset';
        $chosen = array_filter(is_array($_POST['do'] ?? null) ? $_POST['do'] : [], 'is_string');
        $do = static fn (string $name): bool => in_array($name, $chosen, true);
        if ($chosen === [])
        {
            $this->done($LNG['pa_no_change'], $url, false);
        }
        if (self::post('confirm') !== html_entity_decode(Universe::getName($uni), ENT_QUOTES, 'UTF-8'))
        {
            $this->done($LNG['pa_err_confirm'], $url, false);
        }
        // a fleet on its way to a planet that is gone would never arrive
        if (($do('planets') || $do('moons')) && !$do('fleets'))
        {
            $this->done($LNG['pa_err_reset_fleets'], $url, false);
        }
        @set_time_limit(600);
        $db = Database::get();
        $config = Config::get($uni);
        $p = [':uni' => $uni];
        $zero = static fn (array $ids): string => implode(', ', array_map(static fn ($id): string => '`'.$RESOURCE[$id].'` = 0', $ids));

        if ($do('fleets'))
        {
            $db->delete('DELETE FROM %%FLEETS_EVENT%% WHERE fleetID IN (SELECT fleet_id FROM %%FLEETS%% WHERE fleet_universe = :uni);', $p);
            $db->delete('DELETE FROM %%FLEETS%% WHERE fleet_universe = :uni;', $p);
        }
        if ($do('players'))
        {
            // bots stay: they are managed on their own page
            foreach ($db->select('SELECT * FROM %%USERS%% WHERE universe = :uni AND authlevel = 0 AND is_bot = 0;', $p) as $player)
            {
                PlayerAdmin::delete($player);
            }
        }
        if ($do('planets'))
        {
            $db->delete("DELETE m FROM %%PLANETS%% m INNER JOIN %%PLANETS%% p ON p.id_moon = m.id AND p.planet_type = '1' LEFT JOIN %%USERS%% u ON u.id_planet = p.id WHERE p.universe = :uni AND u.id IS NULL;", $p);
            $db->delete("DELETE p FROM %%PLANETS%% p LEFT JOIN %%USERS%% u ON u.id_planet = p.id WHERE p.universe = :uni AND p.planet_type = '1' AND u.id IS NULL;", $p);
        }
        if ($do('moons'))
        {
            $db->delete("DELETE FROM %%PLANETS%% WHERE universe = :uni AND planet_type = '3';", $p);
            $db->update('UPDATE %%PLANETS%% SET id_moon = 0 WHERE universe = :uni;', $p);
        }
        foreach (['ships' => $RESLIST['fleet'], 'defenses' => array_merge($RESLIST['defense'], $RESLIST['missile'])] as $name => $ids)
        {
            if ($do($name))
            {
                $db->update('UPDATE %%PLANETS%% SET '.$zero($ids).' WHERE universe = :uni;', $p);
            }
        }
        if ($do('shipyard'))
        {
            $db->update("UPDATE %%PLANETS%% SET b_shipyard = 0, b_shipyard_id = '' WHERE universe = :uni;", $p);
        }
        foreach (['buildings' => '1', 'moonbuildings' => '3'] as $name => $type)
        {
            if ($do($name))
            {
                $db->update('UPDATE %%PLANETS%% SET '.$zero($RESLIST['build']).', field_current = 0 WHERE universe = :uni AND planet_type = :type;', $p + [':type' => $type]);
            }
        }
        if ($do('queue'))
        {
            $db->update("UPDATE %%PLANETS%% SET b_building = 0, b_building_id = '' WHERE universe = :uni;", $p);
        }
        foreach (['tech', 'officers'] as $name)
        {
            if ($do($name))
            {
                $db->update('UPDATE %%USERS%% SET '.$zero($RESLIST[$name]).' WHERE universe = :uni;', $p);
            }
        }
        if ($do('techqueue'))
        {
            $db->update("UPDATE %%USERS%% SET b_tech_planet = 0, b_tech = 0, b_tech_id = 0, b_tech_queue = '' WHERE universe = :uni;", $p);
        }
        if ($do('resources'))
        {
            $db->update('UPDATE %%PLANETS%% SET metal = :m, crystal = :c, deuterium = :d WHERE universe = :uni;', $p + [':m' => (int) $config->metal_start, ':c' => (int) $config->crystal_start, ':d' => (int) $config->deuterium_start]);
        }
        if ($do('darkmatter'))
        {
            $db->update('UPDATE %%USERS%% SET darkmatter = :d WHERE universe = :uni;', $p + [':d' => (int) $config->darkmatter_start]);
        }
        if ($do('alliances'))
        {
            $db->delete('DELETE FROM %%ALLIANCE%% WHERE ally_universe = :uni;', $p);
            $db->update('UPDATE %%USERS%% SET ally_id = 0, ally_register_time = 0, ally_rank_id = 0 WHERE universe = :uni;', $p);
        }
        if ($do('bans'))
        {
            $db->delete('DELETE FROM %%BANNED%% WHERE universe = :uni;', $p);
            $db->update("UPDATE %%USERS%% SET bana = '0', banaday = 0 WHERE universe = :uni;", $p);
        }
        foreach (['friends' => '%%BUDDY%% WHERE universe', 'messages' => '%%MESSAGES%% WHERE message_universe', 'notes' => '%%NOTES%% WHERE universe', 'battles' => '%%TOPKB%% WHERE universe'] as $name => $table)
        {
            if ($do($name))
            {
                $db->delete('DELETE FROM '.$table.' = :uni;', $p);
            }
        }
        $texts = array_merge(...array_values(self::OPTIONS));
        PlayerAdmin::log(3, 7, [], [$LNG['pa_nav_reset'] => implode(', ', array_map(static fn (string $n): string => $LNG[$texts[$n]], array_values(array_intersect($chosen, array_keys($texts)))))]);
        ClearCache();
        $this->done($LNG['pa_reset_done'], $url);
    }
}
