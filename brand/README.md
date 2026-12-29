# Your own logo and pictures

Put a file here under the same path as in the game, and it is delivered instead of the one of the game. Updates never touch this folder.

| File | Where it is seen |
| --- | --- |
| `styles/resource/images/ultimatexnova.svg` | logo on every page |
| `styles/resource/images/og-ultimatexnova.jpg` | preview when somebody shares a link, 1200 x 630 |
| `styles/resource/images/mail/header.jpg` | top of every e-mail, 1200 x 350 |
| `styles/resource/favicon/` | symbol in the browser tab |
| `styles/resource/pwa/` | symbol of the installed app |
| `favicon.ico` | symbol in the admin centre |
| `manifest.json` | name and symbols of the installed app |
| `offline.html` | page without a connection |

This works for `svg`, `png`, `jpg`, `webp`, `avif`, `ico`, `json` and `html`. The name of the game is a setting: admin centre > server.

Apache needs `mod_rewrite`, for nginx see `nginx.md`.
