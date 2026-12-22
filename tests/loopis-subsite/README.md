# LOOPIS Subsite theme tests
> Created by Copilot

These standalone PHP regression tests check LOOPIS Subsite functionality using
WordPress stubs rather than a running installation or database.

Run commands from the monorepo root directory (`loopis-app`):

```sh
php tests/loopis-subsite/post-forward.php
php tests/loopis-subsite/gift-form-images.php
php tests/loopis-subsite/mail-settings-submit.php
php tests/loopis-subsite/mail-unsubscribe.php
php tests/loopis-subsite/mass-mail-tips-member-count.php
php tests/loopis-subsite/mass-mail-dispatch.php
for mode in year all empty; do
    php tests/loopis-subsite/location-stats.php "$mode"
done
for mode in create reorder rotate upload-failure invalid stale; do
    php tests/loopis-subsite/gift-form-submit.php "$mode"
done
```

The `post-forward.php` test checks forwarded-post image reuse logic.
The `gift-form-images.php` test validates gift-form image selection.
The mail tests cover mail settings, unsubscribe links, tips-mail recipients,
and role-based mass-mail saving, preview and dispatch.
The `location-stats.php` test checks the recent other-location post list.
The `gift-form-submit.php` test covers form submission with modes for creating,
reordering, rotating, and handling image upload failures, invalid input, and
stale data. A successful run prints a `... passed` message; failures throw an
exception and exit with an error.
