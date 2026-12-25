<?php

/**
 *  ultimateXnova
 *  Presents for all players of the universe
 */

require_once 'includes/classes/PlayerAdmin.php';

class ShowGiveawayPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    /** title => ids; the first two are kept with the player, the others on the planet */
    private static function groups(): array
    {
        global $RESLIST;

        return ['pa_resources' => array_merge($RESLIST['resstype'][1], $RESLIST['resstype'][3]), 'pa_p_fleet' => FleetFunctions::withoutCopies($RESLIST['fleet']), 'pa_p_defs' => $RESLIST['defense'],
            'pa_p_build' => $RESLIST['build'], 'pa_p_tech' => $RESLIST['tech'], 'pa_officers' => $RESLIST['officers']];
    }

    public function show(): void
    {
        global $LNG;
        $groups = [];
        foreach (self::groups() as $title => $ids)
        {
            $groups[] = ['label' => $LNG[$title], 'items' => array_map(static fn ($id): array => ['id' => $id, 'name' => $LNG['tech'][$id]], $ids)];
        }
        $this->assign(['groups' => $groups]);
        $this->display('page.giveaway.default.tpl');
    }

    public function send(): void
    {
        global $LNG, $RESOURCE, $RESLIST;
        self::requirePost();
        $url = 'admin.php?page=giveaway';
        $types = array_keys(array_filter(['1' => self::post('planet') === '1', '3' => self::post('moon') === '1']));
        if ($types === [])
        {
            $this->done($LNG['ga_selectplanettype'], $url, false);
        }
        $give = [];
        foreach (array_merge(...array_values(self::groups())) as $id)
        {
            $amount = (int) max(0, round((float) str_replace(['.', ' ', ','], '', self::post('element_'.$id))));
            if ($amount > 0)
            {
                $give[$id] = $amount;
            }
        }
        if ($give === [])
        {
            $this->done($LNG['pa_err_amount'], $url, false);
        }
        $where = ' p.universe = :uni AND p.destroyed = 0 AND p.planet_type IN ('.implode(', ', array_map(static fn ($t): string => "'".(int) $t."'", $types)).')'
            .(self::post('home') === '1' ? ' AND p.id = u.id_planet' : '')
            .(self::post('active') === '1' ? ' AND u.onlinetime > '.(TIMESTAMP - INACTIVE) : '')
            .(self::post('bots') === '1' ? '' : ' AND u.is_bot = 0');
        // research, officers and dark matter belong to the player and count once
        $own = array_merge($RESLIST['tech'], $RESLIST['officers'], $RESLIST['resstype'][3]);
        $sets = ['p' => [], 'u' => []];
        $fields = 0;
        foreach ($give as $id => $amount)
        {
            $sets[in_array($id, $own) ? 'u' : 'p'][] = '`'.$RESOURCE[$id].'` = `'.$RESOURCE[$id].'` + '.$amount;
            $fields += in_array($id, $RESLIST['build']) ? $amount : 0;
        }
        if ($fields > 0)
        {
            $sets['p'][] = 'field_current = field_current + '.$fields;
        }
        $db = Database::get();
        $params = [':uni' => Universe::getEmulated()];
        $players = (int) $db->selectSingle('SELECT COUNT(DISTINCT u.id) AS c FROM %%PLANETS%% p INNER JOIN %%USERS%% u ON u.id = p.id_owner WHERE'.$where.';', $params, 'c');
        if ($sets['p'] !== [])
        {
            $db->update('UPDATE %%PLANETS%% p INNER JOIN %%USERS%% u ON u.id = p.id_owner SET '.preg_replace('/`(\w+)`/', 'p.`$1`', str_replace('field_current', '`field_current`', implode(', ', $sets['p']))).' WHERE'.$where.';', $params);
        }
        if ($sets['u'] !== [])
        {
            $db->update('UPDATE %%USERS%% x INNER JOIN (SELECT DISTINCT u.id FROM %%PLANETS%% p INNER JOIN %%USERS%% u ON u.id = p.id_owner WHERE'.$where.') g ON g.id = x.id SET '
                .preg_replace('/`(\w+)`/', 'x.`$1`', implode(', ', $sets['u'])).';', $params);
        }
        PlayerAdmin::log(4, 0, [], $give);
        $this->done(sprintf($LNG['pa_gift_done'], pretty_number($players)), $url);
    }
}
