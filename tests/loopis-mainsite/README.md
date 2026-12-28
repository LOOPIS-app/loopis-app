# LOOPIS Mainsite theme tests

Run from the monorepo root:

```sh
php tests/loopis-mainsite/reset-pending-primary-blog.php
php tests/loopis-mainsite/user-areas.php
php tests/loopis-mainsite/user-primary-blog-edit.php
php tests/loopis-mainsite/area-post-user.php
php tests/loopis-mainsite/webmaster-loading.php
```

The tests use WordPress stubs to check the pending-user area reset, profile site memberships, primary blog editor, area post counts, and webmaster loading in both themes.
