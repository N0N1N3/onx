# ONX

ONX is a legacy PHP administration panel for managing streaming servers. This repository documents how the panel works and tracks maintenance work on request logging, database access, backups and server administration.

## Network behavior

Admin login uses the local database. The panel uses the configured Xtream server registry for management requests. Restrict writes to that registry and enforce the approved addresses and ports at the firewall. Restrict inbound admin access separately. Review existing database URLs, cached responses and credentials before deployment. Updating the repository does not change an installed database or remove obsolete files from a running server.

Remote media lookups, outbound email recovery, FTP uploads and arbitrary SSH setup are disabled. Use local uploads. V6 modes that depended exclusively on a remote catalog return empty results. Test your clients and playback against your own Xtream configuration before deployment.

## Start here

To trace an admin action, start in [index.php](index.php). It loads [load2.php](load2.php) to initialize the runtime, checks administrator access and dispatches the action to a module under `apps/`. Follow the [execution map](docs/PANEL_EXECUTION_MAP.md) for the routing conventions.

| Maintenance question | Where to look |
| --- | --- |
| How can I follow a request across actions and database calls? | [Logging analysis](docs/PANEL_LOGGING_ANALYSIS.md), [PanelLogger](includes/PanelLogger.php) and [Db](includes/Db.php) |
| Which operations cross a trust boundary? | [Trust boundaries](docs/PANEL_TRUST_BOUNDARIES.md) |
| Where is a legacy helper defined and called? | [Helper inventory](docs/obf_inventory.json) and [function groups](docs/OBF_FUNCTION_GROUPS.md) |
| Which maintenance tasks are still planned? | [Remediation plan](docs/PANEL_REMEDIATION_ORDER.md) |

## Maintenance history

[Pull request #1](https://github.com/N0N1N3/onx/pull/1), merged on 21 May 2026, introduced request and query logging, changed how firewall and backup commands handle input, and added a PHP tool for mapping legacy helper functions. The [inventory guide](docs/OBF_DEOBF_PHASE1.md) explains how to regenerate the report.

## Reviewing a change

Use an isolated development environment with synthetic data. Keep the panel off the public internet during testing. Treat logs and database exports as sensitive.

For a first check, run the PHP syntax checker from the repository root.

```sh
php -l includes/PanelLogger.php
php -l includes/Db.php
php -l tools/list_obf.php
```

Syntax checks do not exercise the application. For a behavior change, describe the affected action, give steps to reproduce the original problem and record the expected and observed results after the fix. Include a failure case. For example, when changing logging, check that a failed action can be traced without exposing credentials.

Remove secrets, customer records and server addresses from examples before posting an issue or pull request.

## License

ONX is licensed under the [MIT License](LICENSE). Bundled third-party components retain their respective licenses and copyright notices.
