# OBF De-Obfuscation Phase 1 (Inventory)

## Goal
Build a **safe, read-only inventory** of all `_obf_*` functions and where they are used, before any functional refactor.

## Deliverables
1. `tools/list_obf.php` scanner script.
2. `docs/obf_inventory.json` generated report with:
   - function name
   - definition file/line
   - argument count/signature snapshot
   - usage count
   - sample call sites

## How to run
```bash
php tools/list_obf.php
```

Optional custom repo root:
```bash
php tools/list_obf.php /path/to/repo
```

## What this enables
- Accurate map of obfuscated helpers without behavior changes.
- Prioritization of high-impact functions for Phase 2 tracing and aliasing.
- Baseline artifact for reviewers/security analysis.

## Suggested prioritization after inventory
1. Functions used in auth/session/login flows.
2. Functions used in server/SSH/shell actions.
3. Functions used in DB query construction.
4. UI-only helpers last.
