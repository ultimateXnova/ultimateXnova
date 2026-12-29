# Premium modules

Premium modules are not part of the public repository. Each one is a folder here:

    premium/<name>/module.php   returns ['id' => <module id>, 'name' => '...', 'version' => '1.0', 'boot' => 'boot.php']
    premium/<name>/boot.php     included on every request; registers what the module adds

The module then shows up in the admin centre under Spielkonfiguration → Module and can be
switched on per universe. Everything in this folder except this file is ignored by git.

## Manifest (module.php)

| Key        | Meaning |
|------------|---------|
| `id`       | module id the package provides (an id from `Modules::PREMIUM`, or 100 and up) |
| `ids`      | several module ids in one package; the first one names it |
| `name`     | name in the admin centre (German, translated through `Modules::say()`) |
| `names`    | `[id => name]` for packages with several ids |
| `version`  | shown in the admin centre |
| `boot`     | file inside the package that is included on every request |
| `replaces` | folder names of older packages this one contains; those are skipped |

## What boot.php can use

```php
Modules::on('event', function (...$args) { ... });          // a hook, see the list below
Modules::addPage('game', 'ShowFooPage', __DIR__.'/pages/ShowFooPage.php'); // "game" | "adm" | "login"; wins over a core page of the same name
Modules::addView('base_view', __DIR__.'/tpl/base.tpl', 112);  // template part, only while module 112 is on
Modules::url(__DIR__.'/js/foo.js');                         // web path of a file in the package
Modules::say('Deutscher Text %s', $x);                       // text of an admin page, see lang/admin/<code>.php
```

Templates include a view with `{if isset($premium_views.x)}{include file=$premium_views.x}{/if}`.
The core uses the views `base_view`, `hangar`, `lab`, `galaxy_system` (these are left out when the
player turned 3D off, or `game.plain` asks for it) and `chat_dock`.

A hook runs whether its module is switched on or not. Check `isModuleAvailable(<id>)` in the
callback yourself. If a callback throws, the error is logged (`premium:<event>`) and the other
callbacks still run.

## Hooks

There are four kinds of hooks. Which one an event is decides what the core does with the return value:

| Kind        | Called with | Return value |
|-------------|-------------|--------------|
| **action**  | `Modules::fire()`   | ignored |
| **collect** | `Modules::fire()`   | every callback's result is collected; how they are combined is given per hook |
| **filter**  | `Modules::filter()` | gets the value first and returns the changed value; `null` = unchanged |
| **html**    | `Modules::html()`   | an HTML string; all strings are joined, anything else is dropped |

`$user` is always a full row of `%%USERS%%`, and `$planet` a row of `%%PLANETS%%`, unless noted otherwise.

### Request and game frame

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `game.gate` | collect | `$user, $page` (lowercase page name) | the first non-empty string is an address the player is sent to first. Only on full GET pages, never on onboarding, logout or multiverse | `game.php` |
| `game.load` | action | – | once per full game page (goals, achievements …) | `AbstractGamePage::getNavigationData` |
| `tick` | action | – | background work. Runs after a non-AJAX game page has been sent, and in `cronjob.php` | `game.php`, `cronjob.php` |
| `game.head` | html | `$user` (may be `[]`) | added to `<head>` (styles, scripts) | `AbstractGamePage` |
| `game.topbar` | html | `$daily` (daily bonus info or `null`) | added to the top bar. If the HTML contains `ng-daily-streak`, the core no longer shows its own daily bonus | `AbstractGamePage` |
| `game.quick` | html | – | quick actions in the navigation | `AbstractGamePage` |
| `game.nav` | collect | – | list of menu entries `['page', 'icon', 'label', 'badge', 'group']`. `group` is `'empire'` or `'trade'` (default `'trade'`) | `AbstractGamePage` |
| `game.plain` | collect | `$user` | `true` = plain view without 3D scenes (stealth mode) | `AbstractGamePage::plainView` |
| `game.overview.top` | html | – | cards at the top of the overview page | `ShowOverviewPage` |
| `game.overview` | html | – | cards at the end of the overview page | `ShowOverviewPage` |

### Elements, values and language

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `vars.elements` | collect | – | `[id => definition]` of new elements. A plain entry is a building `[name, cost, factor, max, on, require, production]`. `'class' => 'tech'` is a research, `'class' => 'npc'` a ship nobody can build, `'class' => 'copy'` + `'like' => id` a copy of a ship. See the comment in `vars.php` | `includes/vars.php` |
| `lang.tech` | collect | `$lang_code, $LNG` | `['tech' => [id => name], 'shortDescription' => [...], 'longDescription' => [...]]`. Merged into `$LNG`; texts of the package win | `Language` |
| `element.allowed` | collect | `$user, $element_id` | `false` = this player cannot build it. Only asked for package elements | `BuildFunctions::isElementAllowed` |
| `element.image` | collect | `$element_id, $user` | web path of a picture, relative to the root. The first non-empty one is used | `template::elementImage` |
| `research.effects` | collect | `$element_id, $level_now, $level_next` | `[[icon, label, now, next], ...]` rows in the research info | `ResearchInfo` |
| `user.factors` | collect | `$user, $time` | `[factor => added value]`, e.g. `['Attack' => 0.1]`. Keys: the bonus list of `BuildFunctions` plus `Metal`, `ShipCost`, `DefenseCost`, `Recycle`. Unknown keys are ignored | `getFactors()` |
| `public.factors` | collect | `$owner` (user row) | like `user.factors`, but only what everybody can see (e.g. the people). Used for the target in the battle simulator | `ShowBattleSimulatorPage` |
| `queue.extra` | collect | `$user, $queue` (`'build'`, `'tech'`, `'ship'`) | number of extra slots; added up. Only when the universe has a limit | `queueLimit()` |
| `production.cuts` | collect | `$user, $from, $to` | list of timestamps in that span at which the player's production changed (a bonus began or ended). All lists are merged; production is then calculated piece by piece with the factors of each span | `PlanetRessUpdate::UpdateResource` |
| `feature.level` | collect | `$user, $feature` (`'messages'`, `'chat'`, `'ally_join'`, `'ally_found'`) | the level the player needs; the highest counts, 0 = allowed | `featureLockedLevel()` |

### Fleets, missions and battles

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `fleet.missions` | filter | `$missions, $mission_info, $target_planet` | list of the missions the player may choose | `FleetFunctions::GetAvailableMissions` |
| `fleet.block` | collect | `$user, $target_user_id, $mission` | the first non-empty string is the reason why the fleet may not fly (shield, cloak) | `fleetBlocked()` |
| `fleet.hidden` | collect | `$column` (e.g. `'f.fleet_id'`) | SQL condition that is true for fleets the target may already see. Joined with `AND` | `Modules::fleetFilter()` |
| `fleet.seen` | collect | `$column, $from, $to` | SQL condition for fleets that came into sight in that time. Joined with `OR` (push messages) | `Modules::fleetSeen()` |
| `fleet.card` | collect | `$fleet, $state` | HTML for the controls on the player's **own** fleet cards (fleet boost) | `FlyingFleetsTable` |
| `spy.classes` | filter | `$class_ids, $target_user, $target_planet` | `[class id => [element ids]]` the probes can see | `MissionCaseSpy` |
| `spy.after` | action | `$fleet, $target_planet` | the probes have looked at a planet | `MissionCaseSpy` |
| `spy.photo` | filter | `'', $report_data` | URL of a picture for a spied place that is no planet (`PLANET_SPACE`) | `ShowCommandPage` |
| `loot.share` | collect | `$defender_planet, $attack_fleets` | a factor on the share attackers may take. The share starts at 0.5, all factors are multiplied, and it is capped at 1 | `calculateSteal()` |
| `battle.losses` | action | `$lost` (`[user id => [ship id => amount]]`), `$fleet` | after attacks and moon destructions | `MissionCaseAttack`, `MissionCaseDestruction` |
| `battle.after` | action | `$attackers, $defenders` (`[user id => name]`), `$won` (`'a'`, `'r'`, `'w'`), `$loot` (sum), `$coords` (`'[g:s:p]'`), `$start_time, $universe` | after an attack (bots write a few words) | `MissionCaseAttack` |

### Views and pages

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `base.view` | filter | `$view, $user, $planet` | data of the 3D base. The buildings page passes the full view. Shipyard, research, report and command centre pass `[]` and read only `['race']`. `$planet` may be `[]` or `['id' => 0]` for a foreign planet | buildings, shipyard, research, report, command centre |
| `build.group` | filter | `'', $user` | name of the tab for building group 4 (buildings of the package) | `ShowBuildingsPage` |
| `theme.default` | filter | `$color, $user` | suggested colour; the player's own choice still wins | `ThemeColor` |
| `galaxy.view` | html | `$galaxy, $system` | above the planets of a system | `ShowGalaxyPage` |
| `command.areas` | collect | – | more tabs in the command centre: `[['page', 'icon', 'label', 'badge'], ...]` | `CommandCenter` |
| `stats.levels` | collect | `$user_ids` | `[user id => level]` for the statistics | `ShowStatisticsPage` |
| `player.tags` | collect | `$user_ids, $universe` | `['label' => heading, 'tags' => [user id => html]]`. The tags are joined, the first label counts | `Modules::playerTags()` |
| `alliance.home` | collect | `$alliance, $rights` | `['actions' => [['href', 'icon', 'label', 'badge'], ...], 'html' => cards]` | `ShowAlliancePage` |
| `alliance.deleted` | action | `$alliance_id` | the alliance is gone (by its founder, by the last member leaving, or by the admin) | `ShowAlliancePage`, `PlayerUtil`, `ShowAlliancesPage` (adm) |
| `alliance.members` | filter | `$members` (`[user id => [alliance id, language]]`) | the members that count for the language of an alliance (e.g. leave out bots) | `AllianceFinder::all` |
| `wiki.sections` | filter | `$sections, $user` | `['basics' \| 'world' \| 'things' => ['label', 'topics']]`. Sections without topics are dropped | `Wiki` |
| `wiki.darkmatter` | filter | `['wf_dm_get' => [labels], 'wf_dm_use' => [labels]], $user` | ways to earn and spend dark matter | `Wiki` |
| `chat.group` | filter | `$group, $user` | a chat room for a group of players: `['id' => 1, 'name' => '…']`. Fired by the chat package, not by the core | chat package |

### Onboarding and tour

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `onboarding.designs` | collect | `$user` | more views to pick from: `[key, name, hint, image, on]` | `Onboarding::designs` |
| `onboarding.design` | action | `$user, $design_key` | the player picked a view | `ShowOnboardingPage` |
| `tour.steps` | filter | `$steps, $user` | steps of the first tour | `Onboarding::tour` |
| `tour.areas` | filter | `$areas, $user` | areas that are explained once when they open (`'late'`, `'when'`, `'page'`) | `Onboarding` |

### Settings

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `settings.top` | html | `$user` | a section at the top (coupons). If it is not empty, the page gets a link to it | `ShowSettingsPage` |
| `settings.fields` | html | `$user` | more fields in the settings form | `ShowSettingsPage` |
| `settings.logins` | html | `$user` | linked sign-in services | `ShowSettingsPage` |
| `settings.save` | action | `$user` | the form was sent; read `$_POST` yourself | `ShowSettingsPage` |

### Sign-up and accounts

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `register.fields` | html | – | fields below e-mail and password: in the onboarding (guests only) and on the page that secures a game (only while the player has no e-mail address) | `ShowOnboardingPage`, `ShowSecurePage` |
| `secure.services` | html | `$user` | links to services a guest can connect, on the page that secures a game | `ShowSecurePage` |
| `account.secured` | action | `$account_id, $email` (lowercase), `$_POST` | the player gave the account an e-mail address and a password; the fields from `register.fields` are in `$_POST` | `Accounts::secure` |
| `register.verified` | action | `$user_id, $signup_row` | the new player exists now | `ShowVerifyPage` |
| `account.created` | action | `$account_id, $mail` | a new central account | `Accounts` |
| `account.deleted` | action | `$account_id, $email` | the last player of an account is gone; the account is deleted next | `AccountRemoval` |
| `player.anonymised` | action | `$user_id, $new_name` | the personal data of a player is removed; clean up your own tables | `AccountRemoval` |
| `player.logins` | collect | `$account_id` | `[[service, name there, last used (timestamp)], ...]` for the admin player page | `ShowPlayersPage` (adm) |

### Push notifications

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `push.kinds` | filter | `$kinds` (`[kind => ['icon', 'label']]`) | kinds of notifications a player can switch on and off | `PushService::kinds` |
| `push.scan` | filter | `[], $users` (`[user id => user row]` of all players with a device), `$from, $now` | notifications to send: `[[user id, kind, title, body, url, tag, image, art], ...]`. Runs at most once a minute and covers the time since the last scan (at most one hour) | `PushService::maybeScan` |

### Admin centre

| Event | Kind | Arguments | Return / effect | Fired in |
|-------|------|-----------|-----------------|----------|
| `admin.nav` | collect | – | `[section key => [[label, icon, params, permission], ...]]`. Section keys: `adm_grp_players`, `adm_grp_communication`, `adm_grp_uni`, `adm_grp_config`, `adm_grp_server`, `adm_grp_universe`. `mu_bots` and `adm_grp_signin` are old names that still work. `permission` is the page class name or a bool | `AbstractAdminPage` |
| `admin.theme` | collect | `$universe` | HTML panels on the colour and background page | `ShowThemePage` (adm) |
| `admin.theme.save` | action | `$universe` | that page was saved | `ShowThemePage` (adm) |

### Adding a hook

Call `Modules::fire()`, `filter()` or `html()` at the place in the core and add a row to the
table above. Use a name of the form `area.thing`. A hook that returns data should say in the
table how the results of several packages are combined.
