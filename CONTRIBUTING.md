# Contributing to ONX

Start from a clean checkout of master. You can run both checks with PHP 8.4 CLI from the repository root without an Xtream server, database, or panel credentials.

```sh
php tests/helper_regression.php
php -n tests/local_login.php
```

Expect `Helper checks passed` and `Local login checks passed`. The login test uses an in-memory database stub. These checks do not verify live playback or API compatibility.

## Good first contributions

- Reproduce a date or renewal edge case with synthetic inputs in `tests/helper_regression.php`. Show the expected result and why it is correct.
- Extend the local login fixture to check that unsuccessful authentication never writes a login timestamp. Verify the SQL operation as well as the query count.
- Trace one admin action using [the execution map](docs/PANEL_EXECUTION_MAP.md) and correct any discrepancy you can reproduce.

## Reporting and testing changes

For a bug report, include the commit, PHP version, minimal reproduction, expected behavior and actual result. For API or V6 changes, include a synthetic request and the expected response shape. Use an isolated environment for integration tests.

Keep credentials, production dumps, real playlist links and identifying logs out of issues and patches. Report sensitive security findings privately to the maintainers.

Open a focused pull request against master. Explain the user impact, list the commands you ran and flag anything you could not test.
