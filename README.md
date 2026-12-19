<p align="center">
  <img src=".github/banner.png" alt="Taselo Soon: a waiting page worth the wait." width="100%">
</p>

# Taselo Soon

A beautiful waiting page while your site is on the way, closed for works or on holiday. Visitors see the waiting page; you, and the people you choose, keep seeing the real site.

Coming soon or closed for now, and Google is told the right thing. 100 layouts in nine groups, one for each screen, and 99 ready examples. Preview links with a name, a last day and a password, closures planned ahead, sign-ups kept on your own site with an email when the site opens, a countdown, your contacts and social pages. All of it free: there is no Pro version, no locked option, no advert in your dashboard.

| | |
|---|---|
| ![A waiting page in the Poster layout, on a computer and on a phone.](.github/screenshot-1.jpg) | ![The first page of Soon: the switch, the closures, the preview links.](.github/screenshot-2.jpg) |
| A waiting page worth the wait. | On, off, planned, shared. |
| ![The 100 layouts, in nine groups.](.github/screenshot-3.jpg) | ![Door sign, Shop front and Gone fishing on a phone.](.github/screenshot-4.jpg) |
| 100 layouts, in nine groups. | One for each kind of day. |

This is the source code of the free plugin [Taselo Soon](https://wordpress.org/plugins/taselo-soon/), with its JavaScript and CSS as we write them (on WordPress.org the same files are minified), plus the `tokens/` folder (see below) and the pictures of this page (`.github/`).

## Source code

Every JavaScript and CSS file is human-readable here, as it was written: nothing is bundled or transpiled. The plugin on WordPress.org has the same files, under the same names, minified one by one with [esbuild](https://esbuild.github.io):

```
npx esbuild@0.28.2 $(find . -name '*.js') --minify --target=esnext --charset=utf8 --outdir=. --outbase=. --allow-overwrite
npx esbuild@0.28.2 $(find . -name '*.css') --minify-whitespace --target=esnext --charset=utf8 --outdir=. --outbase=. --allow-overwrite
```

It works without this step too. Put this folder in `wp-content/plugins/taselo-soon` and it works.

- `taselo-soon.php` – the plugin.
- `includes/` – the PHP of the plugin: the panel (`Editor.php`), the waiting page in front of the site (`Site.php`), what the site does and who sees it (`State.php`), the settings, the sign-ups (`People.php`), the numbers and the forms sent by visitors (`Visitors.php`), and the opening email (`Mail.php`).
- `layouts/` – the PHP and CSS of each of the 100 layouts, one folder each.
- `assets/js/` – the panel (`tsl-editor.js`, `tsl-editor-frame.js`) and the waiting page (`tsl-soon.js`).
- `assets/engine/` – the scripts shared with other Taselo plugins: the admin pages and the panel.
- `assets/css/` – the styles.
- `framework/` – the PHP shared with other Taselo plugins, with its namespace and text domain changed to this plugin's (`Taselo\Soon\Framework`, `taselo-soon`).

Two files are written by a tool, and both are plain text you can read:

- `assets/css/tsl-tokens.css` – the colours, type and sizes of the design of Taselo, as CSS custom properties. Its source is `tokens/tokens.json`, and `tokens/tokens.py` writes it (Python 3, nothing to install). The `tokens/` folder is only here, not in the plugin on WordPress.org:

  ```bash
  python3 tokens/tokens.py
  ```

- `languages/taselo-soon.pot` – the list of the texts to translate, made from the PHP files with `xgettext` (GNU gettext). WP-CLI makes the same list:

  ```bash
  wp i18n make-pot . languages/taselo-soon.pot
  ```

## Contributing

Issues and pull requests are welcome. The plugin is made in a larger repository with the other Taselo products: a change accepted here is brought there and comes back with the next version.

## License

GPLv2 or later. See [LICENSE](LICENSE).
