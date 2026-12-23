<center><img src="styles/resource/images/ultimatexnova.svg" width="50%" style="margin: 0 auto;"></center>

# Welcome to ultimateXnova

ultimateXnova is an open-source browser-based space exploration and conquest game. It provides a platform for players to build and manage their own interstellar empires, engage in diplomacy and warfare with other players, and explore the vastness of space.

## How to play

You can either play on an existing server or you can host your own server.

Official server: [game.ultimatexnova.de](https://game.ultimatexnova.de)

*If you want your server added here, feel free to open a new discussion [here](https://github.com/ultimatexnova/ultimatexnova/discussions)*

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

## Design

###  NextGen UI

<img style="float: right; padding-left: 15px;" src="screenshots/screenshot-nextgen-ui-dashboard-mars.png" width="30%">
The NextGen UI is the design of ultimateXnova. It is a sleek and modern design to completely modernize the look and feel of the game by adding animations and haptics.
<br>
<img style="float: right; padding-left: 15px;" src="screenshots/screenshot-nextgen-ui-login.png" width="30%">
One of the target goals is to get rid of the tables and rewrite the templates with better class names and UIkit. This will also simplify mobile optimizations in the future.

#### Current progress
* New login screen
* New top navigation
* New resource panel
* New main navigation
* User-selectable background image

#### Work in progress
* Mobile optimisation
* New planet panel
* New dashboard
* New buildings, hangar, defense and research panels
* New galaxy view

## Roadmap

### Top priority

* Adding more responsive optimizations for mobile devices
* More UI improvements
* Fixing major bugs
* New version numbering

### Medium priority

* Adding new configuration settings to the administration panel
* Adding option to upload custom logos for administrators
* Adding optional 2-Factor-Authentification for users
* Adding more login options with third party services

### Low priority

* Adding support for predefined custom color schemes for users in the settings
* Adding new isometric, sprite based visual representations of buildings and the hangar
* Adding new pictures for planets, buildings, fleet etc.
* Discord-Bot

