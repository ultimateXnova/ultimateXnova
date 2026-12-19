<center><img src="styles/resource/images/ultimatexnova.svg" width="50%" style="margin: 0 auto;"></center>

# Welcome to ultimateXnova

ultimateXnova is an open-source browser-based space exploration and conquest game. It provides a platform for players to build and manage their own interstellar empires, engage in diplomacy and warfare with other players, and explore the vastness of space.

## How to play

You can either play on an existing server or you can host your own server.

Official server: [game.ultimatexnova.de](https://game.ultimatexnova.de)

*If you want your server added here, feel free to open a new discussion [here](https://github.com/ultimatexnova/ultimatexnova/discussions)*

## How to install your own server

### Custom webserver
To install ultimateXnova, copy all the files onto you webserver via FTP.
Make sure the file "ENABLE_INSTALL_TOOL" (without any extension) exists in the "/includes/" folder.
Afterwards you can open https://*yourserver.tld*/install and follow the install wizard step by step. After you are finished, make sure to remove the file "ENABLE_INSTALL_TOOL" from the "/includes/" folder via FTP.

#### Upgrading an existing ultimateXnova installation
This version is based on [steemnova-1.8-x](https://github.com/koraykarakus/steemnova-1.8-x), which renamed many tables and columns. `install/migrations/migration_10.sql` converts an existing ultimateXnova database (dbVersion 8 or 9) to the new schema:
1. Make a full backup of the database (e.g. with phpMyAdmin) and of the old files.
2. Upload the new files (keep your `includes/config.php`).
3. Create the file `includes/ENABLE_INSTALL_TOOL` and open https://*yourserver.tld*/install/index.php?page=upgrade.
4. After the upgrade check the PHP error log: failed statements are logged there and skipped.
5. Remove `includes/ENABLE_INSTALL_TOOL` again.

The migration also converts all tables to InnoDB/utf8mb4, renumbers the module switches, disables Google/Discord login until it is configured and replaces the game data tables (`vars`, `vars_rapidfire`, `vars_requirements`) with the new defaults. The TeamSpeak cronjob and the Facebook/Steemconnect login data are removed.

#### Requirements
* PHP 8.2, 8.3 or 8.4
* MySQL / MariaDB Database
* SMTP credentials for sending of e-mails (optional)

### Local installation (XAMPP)
1. Download and install [XAMPP](https://www.apachefriends.org/) and set the Apache document root to the folder of this repository.
2. Open [localhost/phpmyadmin](http://localhost/phpmyadmin) and create a new database (and, if necessary, a user with full privileges).
3. Create the file `includes/ENABLE_INSTALL_TOOL` (without any extension).
4. Open http://localhost/ in your browser. The installation process will start automatically.

### Docker
If you have docker installed, you can run ultimateXnova by opening the docker-compose.yml in the root folder of this repository. Make sure to change the MySQL user, root-password and password if you running it in a public environment.

The default port is set to 3838. To access the installer, just open http://localhost:3838. After you are finished, make sure to remove the file "ENABLE_INSTALL_TOOL" from the "/includes/" folder.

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


## Contributions

This game is based on SteemNova 1.8-x by Koray Karakuş, a cleaned up and bug-fixed version of SteemNova (PHP 8.2, Smarty 4).

For more information about SteemNova 1.8, you can visit the official repository on GitHub: [SteemNova 1.8 Repository](https://github.com/koraykarakus/steemnova-1.8-x)

## References

- Original SteemNova project: [https://github.com/steemnova/steemnova](https://github.com/steemnova/steemnova)
- 2Moons Forum: [https://2moons.de/](https://2moons.de/)
