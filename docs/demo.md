# 🎭 Fictitious demo data

`data/contacts.php` returns one array with twelve sections. It is optional example
data, not installation data. No migration imports it, and there is not yet a
development-site loading command. Do not execute the reference SQL on a site DB.

The dataset retains the SQL sample's 25 contact identities and categories, with
corrected PHP syntax, Australian English schema values, symbolic references,
fictitious address text and reserved `.example` web/email domains. Names describe
imaginary contacts; any resemblance to real people or businesses is coincidental.
The phone is a demonstration 555-01xx number. The handle is illustrative, not a
verified or reserved account; do not contact it. Place names and ISO codes are real
reference geography, not fabricated people/contact details.

## 🔑 Symbolic references

Every row has a readable fixture key. These keys are not stored as database IDs.
The eventual loader must insert parent records first, capture their IDs and resolve
these reference fields before insertion:

Section | Reference fields → target sections
--- | ---
`languages` | `iso639_3` is an ISO code, not a fixture key
`places` | `parent` → places (parents precede children); `country_code` is an ISO code
`channel_types`, `categories`, `relationship_types` | None
`contacts` | `primary_language` → languages; `place` → places
`contact_categories` | `contact` → contacts; `category` → categories
`addresses` | `contact` → contacts; `place` → places
`channels` | `contact` → contacts; `type` → channel_types
`names` | `contact` → contacts; `language_code` is an ISO code
`relationships` | `contact`, `related_contact` → contacts; `type` → relationship_types
`notes` | `contact` → contacts

NULL references remain NULL. Ordinary fields retain their schema names. Explicit
timestamps are UTC Unix seconds from the sample; they are not assertions of real
events. All twelve sections are exercised, including alternative/native names,
shared channels, ended employment, an inactive contact and family/unresolved
language classifications available for selection.

## 🧪 Check without importing

From the extension directory, with PHP and PDO SQLite available:

```sh
CTS_TEST_AUTOLOAD=/absolute/path/to/application/vendor/autoload.php \
php tests/demo-data-smoke.php
```

This checks ISO codes through the installed ISO dependency, resolves references
and inserts the dataset into an in-memory copy of the actual contacts schema.
It checks counts and foreign keys, then rolls back. It tests empty and `demo_`
prefixes. It does not read application configuration or connect to a site database.
MySQL and the eventual loader's safeguards need separate tests.

## 🚧 Next: optional loader

Implement a development-only console command which refuses nonempty contacts
tables, confirms the target database and loads all sections in one transaction.
Table names must use Yii `{{%cts_*}}` references. The reference mapping above is
used by the isolated test, but the test script is not a production importer.
No truncation, reset or merge behaviour is implied.
