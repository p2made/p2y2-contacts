# 🎭 Fictitious demo data

`demo/data/contacts.php` returns one array with twelve sections. It is optional example data, not installation data. No migration imports it. Use the explicitly registered development console command below, not the reference SQL.

The dataset retains the SQL sample's 25 contact identities and categories, with corrected PHP syntax, Australian English schema values, symbolic references, fictitious address text and reserved `.example` web/email domains. Names describe imaginary contacts; any resemblance to real people or businesses is coincidental. The phone is a demonstration 555-01xx number. The handle is illustrative, not a verified or reserved account; do not contact it. Place names and ISO codes are real reference geography, not fabricated people/contact details.

## 🔑 Symbolic references

Every row has a readable fixture key. These keys are not stored as database IDs. The loader inserts parent records first, captures their IDs and resolves these reference fields before insertion:

Section              | Reference fields → target sections
-------------------- | ----------------------------------
`languages`          | `iso639_3` is an ISO code, not a fixture key
`places`             | `parent` → places (parents precede children); `country_code` is an ISO code
`channel_types`      | None
`categories`         | None
`relationship_types` | None
`contacts`           | `primary_language` → languages; `place` → places
`contact_categories` | `contact` → contacts; `category` → categories
`addresses`          | `contact` → contacts; `place` → places
`channels`           | `contact` → contacts; `type` → channel_types
`names`              | `contact` → contacts; `language_code` is an ISO code
`relationships`      | `contact`, `related_contact` → contacts; `type` → relationship_types
`notes`              | `contact` → contacts

NULL references remain NULL. Ordinary fields retain their schema names. Audit fields are omitted from the fixture: the loader assigns one UTC Unix timestamp to `created_at` and `updated_at`, and NULL to `created_by` and `updated_by`, wherever those columns exist. It rejects fixture-supplied IDs and audit values. Employment dates and `last_verified_at` remain illustrative dataset values, not real events. All twelve sections are exercised, including alternative/native names, shared channels, ended employment, an inactive contact and family/unresolved language classifications available for selection.

## 🧪 Check without importing

From the application directory, with PHP and PDO SQLite available:

```sh
CTS_TEST_AUTOLOAD=./vendor/autoload.php \
php ./vendor/p2made/p2y2-contacts/tests/demo-data-smoke.php
```

This checks ISO codes through the installed ISO dependency, resolves references and inserts the dataset into an in-memory copy of the actual contacts schema. It checks counts and foreign keys, then rolls back. It tests empty and `demo_` prefixes. It does not read application configuration or connect to a site database. This is separate from the real loader's safeguard tests below.

## 🚀 Register the optional console command

Both packages' schema migrations and ISO reference-data import must already be applied. The connection must enforce foreign keys. The command is not automatically registered by Composer and is never registered by the web preview configuration.

Merge `config/console-demo.php` into the **console** application's configuration, not the web configuration. In a Yii advanced application, one option is to change `console/config/main.php` from directly returning its configuration array to assigning that existing array to `$config`, then add this at the end:

```php
return \yii\helpers\ArrayHelper::merge(
    $config,
    require dirname(__DIR__, 2) . '/vendor/p2made/p2y2-contacts/config/console-demo.php'
);
```

Keep the existing configuration entries and controller mappings. This merge adds `contacts-demo` and the `p2m/cts` message source. Enable it only in the development application. The local console entry point must define `YII_ENV` as `dev`; do not change a production application's environment to permit this command.

From the application directory, first inspect the configured target:

```sh
php yii contacts-demo/check
```

This reports the database, prefix and section counts and checks prerequisites, fixture references, ISO parent rows and empty contacts tables. It inserts nothing. It is not a complete model-validation or dry-run insertion test.

Then, if that is the intended disposable development database:

```sh
php yii contacts-demo/load
```

The command displays the target again and requires confirmation (default **No**). Noninteractive loading is deliberately refused. The loader resolves fixture keys to newly assigned IDs and inserts all twelve sections in one transaction. It never truncates, resets, merges or modifies existing records. If any contacts-package table is nonempty, the load is refused, even if it contains only lookup rows. ISO tables are checked but never modified. A second load is also refused.

Keep other database writers stopped during loading. MySQL loads require InnoDB and use a database advisory lock to exclude another instance of this demo loader; that lock does **not** block unrelated web requests or direct SQL writers. The empty-table checks are repeated inside the transaction. Failure rolls back inserts, although MySQL auto-increment values may still advance and need not start at 1.

All writes are direct schema-level inserts, not ActiveRecord `save()` calls, so model behaviours and validation are not invoked. The fixture smoke test and DB constraints supply checks for this curated dataset. This is not a general importer. The loader currently supports MySQL and SQLite. Production and non-console use are refused; development mode alone is not evidence that a database is safe to use. Back up any data you care about and verify the configured connection first.

## 🧪 Loader safeguard tests

From the application directory:

```sh
CTS_TEST_AUTOLOAD=./vendor/autoload.php \
php ./vendor/p2made/p2y2-contacts/tests/demo-loader-smoke.php

CTS_TEST_AUTOLOAD=./vendor/autoload.php \
php ./vendor/p2made/p2y2-contacts/tests/demo-loader-smoke.php --production
```

These tests run only against new in-memory SQLite databases. They cover command registration, read-only preflight, cancellation, noninteractive refusal, missing prerequisites, missing ISO rows, bad references, disabled foreign keys, existing transactions, occupied tables, repeated loads, audit fields and a late insertion failure rolling back earlier sections. Both empty and `demo_` prefixes are tested. Production refusal is tested without opening a database connection. MySQL execution, InnoDB checks and advisory locks remain to be verified separately on a disposable MySQL development database.

