# 🗂️ Contacts data structure

Initial schema for `p2y2-contacts`. This is a contact-management foundation, not a complete sales CRM. Review this structure before applying it to a persistent database. The migration creates empty tables and does not import contacts.

## 🧭 Boundaries and conventions

* Reusable contact identity, names, channels, places, addresses, categories,   relationships and notes belong here. Application-specific workflows and qualification belong in related application tables, not new package columns.
* All table names are singular and start with `cts_`. Yii's connection prefix is added before that: `{{%cts_contact}}` becomes `p2_cts_contact`, or `sw_cts_contact`. This avoids taking over an existing `sw_contact` table.
* Integer `id` values are internal, permanent keys, not row positions or public lead numbers. Names are not unique identifiers. Never merge by name alone.
* `code` fields are stable, untranslated machine keys; `name` fields are editable human labels. Do not use numeric seed IDs as application constants.
* All text uses Unicode. MySQL tables use InnoDB and `utf8mb4_unicode_ci`, matching the ISO package. Phone numbers, postal codes and ISO codes remain strings.
* `created_at`, `updated_at` and `last_verified_at` are nullable UTC Unix seconds. `started_on` and `ended_on` are calendar dates. The application must populate audit timestamps; there are no timestamp triggers or automatic model behaviours in this schema-only stage. Nullable string audit actor IDs accept different host identity implementations without creating a dependency on a particular user table.
* `is_active` disables a record for normal selection, not permission to read it. Referenced lookup rows should normally be deactivated rather than deleted.
* User-visible package messages and future generated attribute labels use `Yii::t('p2m/cts', '…')`. Migration diagnostics and machine codes are not UI labels. User-entered data is not automatically translated. Application-owned labels may have their own translation strategy; translated contact names use the name table.

## 🌐 ISO dependency

Apply **both** `p2y2-iso-tables` migrations first, on the same database connection and with the same table prefix as contacts. The contacts migration requires the SQL reference tables even though the ISO package can otherwise work from PHP data. It never changes the ISO tables.

* Countries reference `iso_country.alpha_2` (for example `AU`).
* Specific languages reference `iso_language.iso639_3` (for example `eng`).
* ISO statistical regions are **not** a city or administrative-subdivision table. `cts_place` supplies an application-managed hierarchy instead.

## 👤 `cts_contact`

One identifiable person, organisation or not-yet-classified identity. An online profile is a channel of that identity; it is not automatically a separate person. Importers may retain an uncertain identity until it can be resolved.

Column         | Meaning
-------------- | -------
`id`           | Internal primary key
`kind`         | `person`, `organisation`, or `unknown` (default)
`display_name` | Required readable name; does not require Western first/last-name splitting
`raw_name`     | Optional original source spelling, retained unchanged
`primary_language_id` | Optional reference to `cts_language`
`place_id`     | Optional most-specific known base/residence; does not assert nationality or origin
`is_active`    | Available for normal use; defaults true
`notes`        | Short overall working summary
`created_at`   | Audit metadata
`updated_at`   | Audit metadata
`created_by`   | Audit metadata
`updated_by`   | Audit metadata

A contact can have many categories and relationships. Worker, guide and operator are facets rather than mutually exclusive identity kinds. An organisation and its operator can be separate contacts connected by a relationship.

There is deliberately no `also_english` column in the generic core. Steppe West can store a nullable boolean on its contact extension record: unknown / yes / no. That preserves its simple interface without giving English special significance for every website using the package.

## 💬 `cts_language`

A primary-language **identification** lookup, separate from site translation and locale configuration. Only one primary classification is selected per contact.

Column        | Meaning
------------- | -------
`id`          | Primary key, unique machine code and readable label
`code`        | Unique machine code
`name`        | Readable label
`kind`        | `language`, `family`, or `unresolved`
`iso639_3`    | Optional unique reference to an ISO language; prohibited for family/unresolved rows
`description` | Explanation of the identification
`is_active`   | Selection availability
`sort_order`  | Display ordering

Examples: `kazakh` / language / `kaz`; `turkic` / family / NULL; `unclear` / unresolved / NULL. Turkic is less uncertain than Unclear but is not misrepresented as a specific language. NULL on the contact means not yet assessed; an explicit unresolved row means assessed but unidentified. No language selections are seeded by the migration, and nothing enables a website translation language.

## 🗺️ `cts_place`

Column         | Meaning
-------------- | -------
`id`           | Key; repeated names are allowed
`name`         | Readable place name; repeated names are allowed
`kind`         | `country`, `region`, `locality`, or `other`
`parent_id`    | Optional self-relation for the containing place
`country_code` | Optional country reference, normally on a country-level place
`notes`        | Explanation
`is_active`    | Availability

The hierarchy is optional. A locality can be entered without inventing unknown parents. A contact stores a single `place_id`, so its locality cannot contradict a second independently selected region field. Display ancestors to disambiguate same-named places. The closest ancestor with `country_code` supplies a country when the child has none; if both exist, model validation must require agreement.

Before saving a new parent, the future model/service must reject **all cycles**, including direct self-parenting. This is not enforced by the schema: MySQL does not allow a CHECK expression referencing the auto-increment primary key. Parentage is an application-curated geographic classification, not a declaration of ethnic identity, citizenship or political recognition. Do not seed disputed hierarchies as universal facts. Renaming a place must not change its key.

## 📝 `cts_contact_name`

Additional names without duplicating contact identity.

* `id`, `contact_id`, `name` (required).
* `kind`: `alias`, `native`, `translation`, `transliteration`, or `former`.
* Optional `language_code` references an actual ISO language, not a family.
* `sort_order` controls presentation. The main name remains `display_name`.

The language of a name is independent of the contact's primary language. This table does not yet replace the host's public contact translations, biographies or role translations; migrating those requires a separate application adapter.

## 🔗 `cts_channel_type` and `cts_contact_channel`

Channel types have `id`, unique `code`, `name`, `value_kind`, `is_active` and `sort_order`. `value_kind` is one of `url`, `email`, `phone`, `handle`, `text`. These describe canonical storage format, not protocol-specific validation rules. Examples: Website → url, Email → email, Phone → phone. For a messaging service, choose the canonical form your application will actually store.

Channel records contain:

* `id`, required `contact_id`, required `channel_type_id`.
* `value`: required canonical address/link/identifier, up to 2048 characters.
* `display_value`: optional readable handle, **not a substitute for the stored URL**.
* `label`: optional Work/Home/Bookings-style description.
* `is_active`, `sort_order`, `last_verified_at`, `notes` and audit metadata.

Multiple channels of a type are allowed. Lower `sort_order`, then `id`, gives a deterministic preference order; there is no conditional unique-primary flag. Different contacts may legitimately share a phone, email or organisation website. Shared channel values are duplicate-review evidence, not proof of duplicate identity.

The database checks only the value-kind keyword. Models must validate actual values and detect within-contact duplicates. Do not lowercase URL paths or email local parts indiscriminately. Protocol-specific normalization and an optional normalized search index can be added when implementing the channel services. Instagram and Threads should be separate channel types, not a combined value.

## 📬 `cts_contact_address`

Repeatable postal/physical addresses: `id`, `contact_id`, optional `label`, required freeform `address`, optional `place_id`, optional string `postal_code`, `is_active`, `sort_order` and audit metadata. Freeform address text preserves international address formats instead of requiring a particular country's layout. The address place can differ from the contact's base location.

## 🏷️ `cts_category` and `cts_contact_category`

Categories contain `id`, unique `code`, `name`, optional `description`, `is_active` and `sort_order`. The junction has the composite primary key `(contact_id, category_id)`, preventing duplicate assignment.

Use for searchable facets such as Worker, Guide, Supplier or Content Creator. These values belong to host seed data, not package installation. Categories are not authorization roles and must not grant access to the website.

## 🤝 `cts_relationship_type` and `cts_contact_relationship`

Relationship types have `id`, unique `code`, `name`, required `inverse_name`, optional `description`, `is_active` and `sort_order`.

A relationship has `id`, required `contact_id`, `related_contact_id` and `relationship_type_id`, optional `role_title`, `started_on`, `ended_on`, `notes` and audit metadata. Direction is explicit: A **works for** B; B **employs** A. Store one relationship, not two inverse duplicates. For symmetric relationships, use matching forward/inverse labels and canonical endpoint ordering in the model.

Self-links and reversed date intervals are prohibited. Repeat relationships are allowed (a person can return to the same organisation). Model validation must distinguish legitimate periods from accidental duplicates. Deleting either contact is restricted while a relationship references it; use deactivation or an explicit merge/removal service.

## 📓 `cts_contact_note`

Appendable notes with `id`, required `contact_id`, required plain-text `body`, and audit metadata. This is not yet a task scheduler, email archive or immutable audit log. `cts_contact.notes` is the summary; these rows are individual entries.

## 🔐 Integrity, access and deletion

Foreign keys protect references. Contact-owned names, channels, addresses, category assignments and notes cascade on physical deletion. Shared lookups are restricted while referenced. Relationships restrict deleting either endpoint. Rolling back the migration destroys all contacts tables and their contents; back up first.

The schema alone does **not** implement access control, ownership isolation, publication, consent, encryption, audit behaviours, HTML sanitization or workflow. Treat all contacts as private until the host explicitly authorizes publication. There is no `is_public` switch that publishes whole records. Public output needs an allowlist of approved fields, especially for channels and notes. Audit actor columns are not ownership/access-control columns. Do not expose unprotected Gii CRUD on a public site.

CHECK constraints validate enumerated keywords, self-links and date ordering on engines that enforce CHECK. The integrated editors add application validation for names/values, booleans, cycles, country consistency, ISO choices and channel syntax. Duplicate relationship policy and symmetric endpoint canonicalisation remain future work. Generated ActiveRecord rules alone do not implement all these business rules. Older MySQL releases may ignore CHECK constraints.

## 🧩 Application extensions and Steppe West migration

Use related application tables keyed by `contact_id` for qualification, source platform/date, review state, scope tier, content fit, English gap, contactability, priority, `also_english` and deferred public `SW` lead IDs. An application's public identifier must never be recalculated from a contacts row position. Generic provenance/workflow functionality can move into the package later when its reusable contract is defined; this foundation does not prescribe one sales pipeline for every host.

The new schema does not modify existing `sw_contact`, `sw_contact_translation`, `sw_language` or login/social-account tables. Map old keys to new contact keys in a separately reviewed import. Do not assume legacy language IDs match ISO codes. The current legacy leads sheet is source data, not the final generic schema.

## 🚀 Applying and generating

From the local Yii application's directory, using its configured development DB:

```sh
php yii migrate --migrationPath=@vendor/p2made/p2y2-iso-tables/migrations
php yii migrate --migrationPath=@vendor/p2made/p2y2-contacts/migrations
```

Confirm the database target and take a backup first. The contacts migration checks for required ISO tables and refuses to replace existing contacts tables. MySQL DDL can commit implicitly: `safeUp()` does not guarantee rollback of a partly failed schema change. Investigate failures rather than rerunning or dropping blindly.

The package already supplies `Contacts*` models and integrated views. If regenerating base code for development, use `<prefix>cts_*` tables and message category **`p2m/cts`**, review all changes, and preserve custom validators and relations. The optional `config/contacts.php` enables the integrated development preview; see the README for activation. Retired Gii views are reference material under `z_gitignore/views/`, not part of the shipped UI.

### 🛡️ Validation is layered

Yii validators give useful field errors before a write. Database foreign keys, unique keys, required columns and CHECK constraints remain the final protection for all writers, including imports and direct SQL. One does not replace the other. `ContactEditor`, `CategoryEditor` and `LookupEditor` supplement model validation with the integrated UI's business rules and transactional writes. Audit metadata is assigned by `ContactEditor`, not by a database default or global model behaviour. Direct ActiveRecord writes and future imports must use equivalent validation and audit handling; bypassing these services does not inherit their guarantees.

ISO existence validators use the dependency's public read-only lookup API. Its models are not ActiveRecords: the `iso6393`, `countryCode` and `languageCode` getters return ISO records directly, not ActiveQuery relations. Do not use `with()` or `joinWith()` for these getters. Normal contacts-to-contacts relations remain standard ActiveRecord relations.

## 🧪 Fixtures and reference material

Committed tests and any future published demos must use fictitious names and reserved example domains. Steppe West records may be used locally only, outside tracked project files, with deliberate access controls. Demo fixtures must be optional and separate from schema migration and application data imports.

The projects in `z_gitignore/` were reviewed for concepts only. Repeatable emails and phones informed the channel design; grouping informed categories; CRM examples illustrate why sales status belongs outside identity. Fixed email1/email2 columns, Western-only names, hard-coded company strings, login/password fields on contacts and narrow sample-data-sized columns were not adopted. No reference-project code was copied, so their licences have not been treated as permission to redistribute unreviewed code. `z_gitignore/` remains resource material, not runtime code.

