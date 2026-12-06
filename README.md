# 👥 p2y2-contacts

A customisable contacts manager for Yii2, with a contact directory, viewer/editor and validation-list management. This is an early-development foundation, not a complete sales CRM. The host supplies authentication and assigns the configured management permission; tenant-specific access policies and workflow remain application responsibilities.

See [🗂️ the data dictionary](docs/data.md) for tables, extension boundaries, ISO prerequisites, migration commands and Gii guidance. UI message category: `p2m/cts`.

See [🎭 demo data and loading](docs/demo.md) for the optional fictitious dataset, development-only console loader and isolated safeguard tests. Installation never loads demo contacts automatically.

## 📦 Installation

Requires PHP 8.0 or newer and a Yii2 application. PHP 8.0 is the code's minimum, not a recommendation to deploy an unsupported PHP release.

Composer automatically installs the following dependencies:

* [p2y2-things](https://github.com/p2made/p2y2-things) (required by most p2y2 packages)
* [p2y2-iso-tables](https://github.com/p2made/p2y2-iso-tables)

From the Yii application directory, run:

```sh
composer require p2made/p2y2-contacts dev-main
```

Alternatively, add the package to the `require` section of `composer.json`:

```json
        "p2made/p2y2-contacts": "dev-main"
```

Then run:

```sh
composer update
```

The contacts package includes a schema migration. First apply the ISO schema and reference-data migrations:

```sh
php yii migrate --migrationPath=@vendor/p2made/p2y2-iso-tables/migrations
```

Then run the migration for `p2y2-contacts`:

```sh
php yii migrate --migrationPath=@vendor/p2made/p2y2-contacts/migrations
```

Both packages must use the same database connection and table prefix. Yii skips migrations already recorded as applied, so the ISO command can safely be repeated.

For production copy the `contacts` folder from `views/` to your chosen location in your Yii app, and add this to your Yii config:

```php
    'controllerMap' => [
        'contacts' => [
            'class' => \p2m\contacts\controllers\ContactsController::class,
            'viewPath' => '@app/views/contacts', // Or the developer's chosen directory.
            'permission' => 'manageContacts',
        ],
    ],
```

This is host application configuration, not an edit to the package controller. No additional params entry is needed. Keep the host's layout, register the `manageContacts` permission and configure the `p2m/cts` message source as described in [🧩 host integration](docs/ui.md#-host-application-configuration). Do not merge the development preview configuration in production.

## 🧪 Migration smoke test

Run with PHP, PDO SQLite and an existing Yii2 application's Composer dependencies:

```sh
CTS_TEST_AUTOLOAD=/absolute/path/to/application/vendor/autoload.php \
php tests/migration-smoke.php
```

The test uses only new in-memory SQLite databases, with fictitious contacts. It does not load application configuration or touch a configured site database. MySQL execution must be verified separately on a disposable development database.

## 🔎 Development preview

The integrated [👥 contacts workspace](docs/ui.md) is at `/contacts`: a searchable directory and contact card with repeatable editing. See that guide for explicit host view-copy configuration, access control, save safeguards and current limits.

Merge `config/contacts.php` into a **development** web application's configuration when selecting the contacts preview. It maps the package controllers and views, uses a package-owned Bootstrap 5 layout and registers `p2m/cts` messages. It replaces the host's `site` controller and disables the host theme for that preview.

Open `/contacts` for the contacts workspace and its validation-list footer. Routes include `/contacts/categories`, `/contacts/channel-types`, `/contacts/languages` and `/contacts/places`. The preview landing page is `/site/index`. The host's usual pretty-URL rewrite setup is required. No demo records are imported.

Every preview controller rejects requests unless `YII_ENV_DEV` is true. That is not an authentication system: keep the development site private. Production hosts use `ContactsController`, which denies guests and users without the configured permission. The integrated editor whitelists submitted fields and assigns audit metadata on save; the retired Gii forms are not exposed by this configuration.

Additional isolated checks (same `CTS_TEST_AUTOLOAD` environment variable):

```sh
php tests/preview-smoke.php
php tests/preview-smoke.php --production
```

These render 11 pages with an empty in-memory database, test six missing-record paths and ISO lookup validation, and check that production denies all preview controllers. They do not test browser JavaScript, MySQL or production permissions.

## ☕️ Buy me a coffee

If my work helps you earn a living, saves you time on a paid project, or becomes part of something you sell, please consider [💛 buying me a coffee](https://buymeacoffee.com/p_squared).

It’s a small way to give something back and help me keep useful bits coming. No obligation — I’m glad the work is useful to you.

Over the years, I’ve had lovely messages from people using my work in projects far bigger than my own. It’s a pleasure to know these useful bits find a life beyond what I built them for.

## 📜 Version history

* **2026-12-02** - 0.1-dev
	- Contacts browser, viewer, and editor.
	- Browsers and editors for validation lists.

