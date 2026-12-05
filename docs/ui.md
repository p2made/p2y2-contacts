# 👥 Contacts workspace

The integrated UI lives in `views/contacts/`. It presents a searchable contact
directory and a distinct single-contact page, with one edit form for identity, categories,
names, contact channels, addresses, outgoing relationships and individual notes.
It uses Bootstrap 5 markup and `p2m\assets\P2SimpleDatatablesAsset`, not Yii GridView.
The package adds behaviour through `ContactsAsset`; it supplies no custom theme CSS
and does not replace the host's Bootstrap/CDN asset configuration.

## 🔎 Development preview

The optional `config/contacts.php` explicitly maps `/contacts` to the development
wrapper and explicitly selects the package's `views/contacts/`. The existing
generated CRUD and lookup screens remain available. No old views have been removed.
Any future retirement will move them to `z_gitignore/views/`, not delete them.

The directory has client-side searching, sorting and pagination through Simple
Datatables. Contact names are normal links, so opening cards does not require an
AJAX API. The search is retained in tab-scoped session storage when available.
The directory opens `/contacts/view?id=…`; Edit opens the same single-contact
shell in edit mode. The `view.php` shell reuses `_card.php` and `_edit.php`, not
the generated DetailView. Back returns to the directory; Cancel and successful
saves return to the selected card. Old directory URLs with `?id=…` redirect to
the new view route. No overlay is implemented yet. With JavaScript unavailable the
directory remains a plain table; adding/removing repeatable rows requires JS.
Search covers the displayed directory columns, not hidden notes or channel values.

Edit switches the selected card into one form. Add creates a pending row. Remove
marks an existing row for deletion; Undo removal restores it before submission.
Nothing is written until Save. Browser-supported unsaved-change warnings are
enabled. Cancel navigates back without saving. To retire a whole contact, use its
Inactive status; this UI intentionally has no whole-contact deletion action.

Outgoing relationships are edited here. Incoming relationships are displayed with
the inverse label and link to the owning contact, where they can be edited. This
avoids storing two copies of the same relationship. Repeated field records are
not merged or deduplicated automatically.

## 🧩 Host application configuration

Production integration replaces/removes the **demo configuration**. It does not
automatically detect copied folders. Copy `views/contacts/` to the host's chosen
views directory, customise that copy, and explicitly select it in the host config:

```php
'controllerMap' => [
    'contacts' => [
        'class' => \p2m\contacts\controllers\ContactsController::class,
        'viewPath' => '@app/views/contacts', // Or the developer's chosen directory.
        'permission' => 'manageContacts',
    ],
],
```

Use the host's layout, authentication and `p2m/cts` message-source registration.
Register the permission and assign it through the host's authorization system.
The controller denies guests and users without that permission by default. For a
different authorization system, subclass and override `canManageContacts()` with
an explicit host policy. Do not use `CtsContactsPreviewController` in production:
it intentionally permits local development access without login.

All code paths in this initial controller expose the entire contacts directory to
the configured management permission. There is no per-contact ownership or tenant
isolation. A multi-tenant host must supply scoped queries and authorization before
using this controller; simply changing the view does not isolate data.

No migrations or additional configuration writes are needed for the new UI. The
controller continues to use the contacts models and the application's prefixed DB.
No live data is imported or changed by enabling the screen alone.

## 🛡️ Save behaviour

`ContactEditor` accepts only the visible identity/child fields, not arbitrary model
attributes or caller-supplied audit fields. Child IDs are checked against the
selected contact before update/removal. Omitted child rows are never treated as
deletion requests; each removal needs its explicit flag. Category selection is a
replacement set. Incoming relationships are not modified by saving this card.

Contact and child writes use one transaction. A failing child validation rolls
back earlier writes and returns the submitted form with errors. Timestamps are
assigned on save and the actor is taken from the authenticated host user, or NULL
for the development guest. No model audit behaviours are installed globally.

A revision token covers the contact, outgoing children and category assignments.
A stale form is refused rather than silently overwriting changes. Reload before
retrying a stale form; there is not yet a merge/conflict-resolution interface.
MySQL saves lock the parent contact during the transactional check. Arbitrary
external writers and legacy child CRUD do not participate in that locking protocol;
this is not a general guarantee against every concurrent direct-SQL change.

The controller applies POST-only saves and normal Yii CSRF validation. Rendering
escapes contact values and only exposes recognised http/https, email and phone
links. The editor supplements Gii rules with kind/status checks, URL/email/phone
validation and relationship date/self-link checks. Other model-wide validation
work (such as place hierarchy management) remains separate.

## 🧪 Tests and initial limitations

From the application directory:

```sh
CTS_TEST_AUTOLOAD=./vendor/autoload.php \
php ./vendor/p2made/p2y2-contacts/tests/workspace-smoke.php
```

The test uses only an in-memory SQLite database: empty/new pages, 50 populated
read/edit pages, aggregate create/update/removal, ownership checks, rollback,
stale edits, audits, guest denial and HTTP-verb restrictions. It does not load
application configuration or write to a site DB. Existing preview/migration/demo
tests remain separate. JavaScript/browser interaction is checked manually in the
local demo without saving records; real MySQL aggregate saves still need verification.

This first version loads the whole directory and lookup selections into memory.
Server-side search/pagination and autocomplete endpoints are needed before using
it for large address books. It is not yet a virtualised desktop-app clone. ISO
codes on alternative names remain optional text inputs, and lookups are maintained
through the existing separate CRUD screens. Host-specific fields, consent/public
publication controls and Steppe West qualification are not part of this view.
