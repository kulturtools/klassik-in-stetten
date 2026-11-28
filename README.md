# Klassik in Stetten e. V. · Concert Management

The live system supports the concert series run by Klassik in Stetten e. V., a registered association in Germany.

This WordPress plugin imports a JSON programme into concert drafts and assigns each concert to a season. It adapts the concert and season model used by the Klassik in Stetten website.

The original system also handles reservations, ticket PDFs, and cash and bank postings with receipt management. [System overview and original code excerpts](SYSTEM.md).

The site operator confirms that the original system is live and the documented workflows are in regular use without known operational issues. The test commands below cover the packaged examples.

See the [WordPress module index](MODULES.md) for contracts, poster and letter generation, participation requests, analytics and bank reconciliation.

Start with [the sample programme](fixtures/concerts.json), then follow it through [input validation and block conversion](src/import.php) to [draft creation and season assignment](concert-management.php). [The original registration function](original/source-excerpts.php) shows where the content model comes from.

## Run locally

Use PHP 7.4 or newer, WordPress 5.5 or newer, and WP-CLI in a fresh local WordPress installation. Place this folder in `wp-content/plugins/concert-management`. Add `define('WP_ENVIRONMENT_TYPE', 'local');` to the local WordPress configuration before WordPress loads.

```sh
wp plugin activate concert-management
wp concert-portfolio import wp-content/plugins/concert-management/fixtures/concerts.json
php wp-content/plugins/concert-management/tests/import-test.php
```

The repository is named `klassik-in-stetten`. Use `concert-management` as the installed plugin directory, as shown above.

Open **Concerts** in the admin menu. The demo concert appears as a draft with the synthetic Demo Season assigned. Running the import again in the same installation skips the existing slug. If you publish the demo draft and the archive returns a 404, resave the local permalink settings.

## WordPress integration check

For an integration check, activate the plugin in a fresh disposable local database and run `wp eval-file wp-content/plugins/concert-management/tests/wordpress-smoke.php` before importing manually. The test imports twice and checks the saved draft, taxonomy term and blocks.

## Provenance

The concert post type, season taxonomy and JSON migration originally live in the production theme. This repository contains selected source excerpts and a standalone plugin with a local CLI import. See [CHANGELOG](CHANGELOG.md) and [ARCHITECTURE](ARCHITECTURE.md). Confirm distribution rights before publishing the source excerpts.
