# Admin tests
> Created by Copilot

These standalone PHP regression tests check the LOOPIS Admin plugin loading
across different WordPress contexts using WordPress stubs rather than a running
installation or database.

Run commands from the monorepo root directory (`loopis-app`):

```sh
for context in frontend mainsite subsite; do
    php tests/loopis-admin/plugin-loading.php "$context"
done
```

The `plugin-loading.php` test checks plugin initialization, common hooks,
styles, and menu setup for frontend, main-site, and subsite contexts.
A successful run prints a `... passed` message; failures throw an exception
and exit with an error.
