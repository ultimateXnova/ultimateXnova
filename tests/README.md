# Tests

```
php tests/run.php              all tests
php tests/run.php battle fleets   only these
```

With the Docker setup of the project:

```
docker compose exec -u www-data web php tests/run.php
```

Every test makes its own copy of the game in the temp folder and its own new database, runs the real setup there and removes both at the end. Your own game and its database are not touched. The tests need a MySQL user that may create databases; other values than those of `docker-compose.yml` come from `TEST_DB_HOST`, `TEST_DB_PORT`, `TEST_DB_USER` and `TEST_DB_PASSWORD`.

| Test | What it checks |
| --- | --- |
| setup | a new installation has every table and the administrator |
| economy | production, storage, energy, prices and building times |
| queues | buildings, shipyard and research go on while nobody looks |
| fleets | flight times, transport, calling back, spying, recycling, colonies |
| battle | losses, loot, debris, defence |
| accounts | sign-in, passwords, names, deleting an account |
| languages | no text the game uses is missing, no translation can stop a page |
| pages | every page opens for a player and for the administrator |

A new test is a new file in `tests/cases/`. `World` puts players, planets and fleets into the game and lets time pass, `Check` says what should be.
