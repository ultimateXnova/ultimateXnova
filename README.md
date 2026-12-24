<center><img src="styles/resource/images/ultimatexnova.svg" width="50%" style="margin: 0 auto;"></center>

# Welcome to ultimateXnova

ultimateXnova is an open-source browser-based space exploration and conquest game. It provides a platform for players to build and manage their own interstellar empires, engage in diplomacy and warfare with other players, and explore the vastness of space.

## How to play

You can either play on an existing server or you can host your own server.

Official server: [game.ultimatexnova.de](https://game.ultimatexnova.de)

*If you want your server added here, feel free to open a new discussion [here](https://github.com/ultimatexnova/ultimatexnova/discussions)*

## Features

Everything in this list is part of this repository and free.

**Planet**
- Buildings, facilities, storage and resource settings on one page, with a build queue
- Research shows the effect of the next level, which ships get faster and what it unlocks
- Hangar and defences, officers, colonies, moons and an empire overview

**Fleets and battles**
- Attack, alliance attack, espionage, transport, deployment, holding, recycling, colonising, expeditions, missiles and moon destruction
- Command centre with espionage and battle reports, warnings and quick launch
- Battle simulator and flight simulator

**Community**
- Alliances with ranks and diplomacy, friends, private messages, support tickets
- Statistics, records, hall of fame and a signature banner in several designs
- Trader, fleet dealer and marketplace
- Daily bonus and invite links for friends

**Accounts**
- One account for all universes of a server, switch between them in the game
- Two-factor sign-in with e-mail codes, sign-in with Google and Discord
- Short tour for new players

**Interface**
- Responsive layout with its own navigation on phones, push messages for attacks
- Pages change without a reload, selectable accent colour
- 12 languages: English, German, Spanish, French, Italian, Polish, Portuguese, Russian, Turkish, Chinese, Arabic and Bavarian

**Administration**
- Guided setup and updater with an automatic database backup
- Universe settings with sliders, presets and a live preview
- Players, planets, alliances, team, logs, news, visitor statistics and backups
- Features can be switched on and off per universe

### Screenshots

<table>
<tr>
<td align="center" width="50%"><img src="screenshots/overview.webp" alt="Overview"><br>Overview</td>
<td align="center" width="50%"><img src="screenshots/buildings.webp" alt="Buildings"><br>Buildings</td>
</tr>
<tr>
<td align="center" width="50%"><img src="screenshots/research.webp" alt="Research"><br>Research</td>
<td align="center" width="50%"><img src="screenshots/hangar.webp" alt="Hangar"><br>Hangar</td>
</tr>
<tr>
<td align="center" width="50%"><img src="screenshots/galaxy.webp" alt="Galaxy"><br>Galaxy</td>
<td align="center" width="50%"><img src="screenshots/login.webp" alt="Login"><br>Login</td>
</tr>
<tr>
<td align="center" width="50%"><img src="screenshots/admin-universe.webp" alt="Universe settings"><br>Universe settings</td>
<td align="center" width="50%"><img src="screenshots/admin-modules.webp" alt="Module switches"><br>Module switches</td>
</tr>
</table>

<table>
<tr>
<td align="center" width="33%"><img src="screenshots/phone-overview.webp" alt="Overview on a phone"><br>Overview on a phone</td>
<td align="center" width="33%"><img src="screenshots/phone-buildings.webp" alt="Buildings on a phone"><br>Buildings on a phone</td>
<td align="center" width="33%"><img src="screenshots/phone-galaxy.webp" alt="Galaxy on a phone"><br>Galaxy on a phone</td>
</tr>
</table>

### Premium modules

These modules are not part of this repository. More at [ultimatexnova.de](https://ultimatexnova.de).

- **3D views**: base, hangar, lab and galaxy in 3D
- **Immersive Mode**: the 3D scenes fill the whole screen, also on phones
- **More modules**: achievements and levels, chat, bots, items, build and fleet boosters, alliance extras, coupons, shop, player e-mails, stealth mode, Discord bridge and more sign-in services

<table>
<tr>
<td align="center" width="50%"><img src="screenshots/premium-immersive.webp" alt="Immersive Mode: base"><br>Immersive Mode: base</td>
<td align="center" width="50%"><img src="screenshots/premium-galaxy.webp" alt="3D galaxy"><br>3D galaxy</td>
</tr>
<tr>
<td align="center" width="50%"><img src="screenshots/premium-hangar.webp" alt="Immersive Mode: hangar"><br>Immersive Mode: hangar</td>
<td align="center" width="50%"><img src="screenshots/premium-lab.webp" alt="Immersive Mode: lab"><br>Immersive Mode: lab</td>
</tr>
</table>

<p align="center"><img src="screenshots/premium-phone.webp" width="33%" alt="Immersive Mode on a phone"><br>Immersive Mode on a phone</p>

## How to install your own server

### Custom webserver
1. Copy all files onto your web server.
2. Create a database and a user for it.
3. Create the empty file `includes/ENABLE_INSTALL_TOOL`.
4. Open https://*yourserver.tld*/install/ and follow the six steps. The administrator account is part of them.

The setup belongs to the browser that starts it and locks itself afterwards. The file is only valid for one hour.

Apache needs `AllowOverride All` for the `.htaccess`, it protects private files. For nginx use the rules in [nginx.md](nginx.md).

#### Cron job (recommended)
Statistics, backups and push messages also run without visitors if the server opens this address every 5 minutes: https://*yourserver.tld*/cronjob.php?key=*CRON_KEY*. The setup writes the key into `includes/config.php`. Older installations add it themselves: `define('CRON_KEY', '...');` with at least 16 random characters.

#### Upgrading an existing ultimateXnova installation
The updater runs every missing step on its own, from 1.8.1 (dbVersion 8 or 9) and 1.8.2 (dbVersion 10) to the current version:
1. Make a full backup of the database (e.g. with phpMyAdmin) and of the old files.
2. Upload the new files (keep your `includes/config.php`).
3. Create the file `includes/ENABLE_INSTALL_TOOL` and open https://*yourserver.tld*/install/. Sign in as administrator to start the update. The setup saves the database to `includes/backups/` first.
4. Check `includes/error.log`: statements that failed are listed there and skipped. "Duplicate column" is harmless, the column was already there.

Players with the same e-mail address in several universes become one account. If two accounts share a name, sign in with the e-mail address.

From 1.8.1 the update also converts all tables to InnoDB/utf8mb4, renumbers the module switches, disables Google/Discord login until it is configured and replaces the game data tables (`vars`, `vars_rapidfire`, `vars_requirements`) with the new defaults. The TeamSpeak cronjob and the Facebook/Steemconnect login data are removed.

#### Requirements
* PHP 8.2, 8.3 or 8.4
* MySQL / MariaDB Database
* SMTP credentials for sending of e-mails (optional)

### Local installation (XAMPP)
1. Download and install [XAMPP](https://www.apachefriends.org/) and set the Apache document root to the folder of this repository.
2. Open [localhost/phpmyadmin](http://localhost/phpmyadmin) and create a new database (and, if necessary, a user with full privileges).
3. Create the file `includes/ENABLE_INSTALL_TOOL` (without any extension).
4. Open http://localhost/install/ in your browser.

### Docker
If you have docker installed, you can run ultimateXnova by opening the docker-compose.yml in the root folder of this repository. Make sure to change the MySQL user, root-password and password if you running it in a public environment.

The default port is set to 3838. Create the file `includes/ENABLE_INSTALL_TOOL` and open http://localhost:3838/install/. The database server is called `db`.

## Roadmap

### Top priority

* Adding more responsive optimizations for mobile devices
* More UI improvements
* Fixing major bugs

### Medium priority

* Adding new configuration settings to the administration panel
* Adding option to upload custom logos for administrators

### Low priority

* Discord-Bot

