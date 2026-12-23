Nginx does not read .htaccess files. Without the rules below, backups, sessions and source files can be downloaded from your server.

Insert them into the `server` block of your configuration, before the block that hands `.php` files to PHP:

```
    # hidden files such as .git
    location ~ /\.(?!well-known/) { deny all; }

    # caches, sessions, sources, backups, templates
    location ~ ^/(cache|includes|language|tests|vendor|external|install/migrations|styles/templates)/ { deny all; }

    # notes and settings for developers, database files
    location ~* ^/(install/VERSION|install/install\.sql|Dockerfile|docker-compose[^/]*|composer\.[a-z]+|test\.txt|[a-z]+\.md)$ { deny all; }

    # premium modules: scripts and images yes, sources no
    location ~* ^/premium/.*\.(php|tpl|sql|md|json)$ { deny all; }
```

The rules are for a game at the root of the domain. If it lives in a folder, put the folder in front of each path.
