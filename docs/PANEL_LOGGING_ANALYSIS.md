# Panel Logging & Hardening Analysis

## Scope
- Added full-request runtime logging coverage for admin panel execution paths.
- Focused on preserving current Xtream-like project structure (`index.php -> apps/*.php -> includes/*.php`).

## What is now logged
- **Request lifecycle**
  - `REQUEST_START`: app/action, request method, GET/POST key names.
  - `REQUEST_END`: duration and peak memory usage.
- **Controller execution**
  - `APP_METHOD`: resolved class and method called.
- **Database activity**
  - `DB_QUERY`: normalized SQL (trimmed/truncated), duration, DB error text.
- **Runtime failures**
  - `PHP_ERROR`, `EXCEPTION`, and fatal shutdown (`FATAL`).

## Security improvements included
- SQL log sanitization for common sensitive assignment patterns:
  - `password=...`, `passwd=...`, `api_pass=...`, `smtp_password=...`, `ftp_pass=...`
- Avoided hard type dependency on `\Throwable` in logger exception method to improve compatibility with older environments.

## Current log format
- File: `logs/panel_audit.log`
- Format: JSON Lines (one JSON object per line)
- Rotation: automatic archive when file exceeds `10MB`.

## Coverage mapping for obfuscated panel functions
- Obfuscated flow resolution is now possible by correlating:
  1. `REQUEST_START` (app/action)
  2. `APP_METHOD` (controller method)
  3. surrounding `DB_QUERY` records
  4. `PHP_ERROR`/`EXCEPTION` records

This gives a deterministic way to identify which obfuscated method produced an issue.

## Known limitations (for follow-up PRs)
1. **No UI log viewer yet** — logs are file-based only.
2. **No login/session anomaly signal yet** (e.g., repeated failed auth from same IP).
3. **No command execution audit wrapper yet** for `shell_exec`/SSH actions in risky modules.
4. **PII minimization can be stricter** (optional masking for selected POST values beyond key-only capture).

## Recommended next finalization steps
1. Add `apps/logs_audit.php` viewer with filters (`event`, `rid`, `ip`, `admin_id`, date range).
2. Add alerting thresholds:
   - `DB_QUERY` duration > X ms
   - repeated `PHP_ERROR`/`EXCEPTION` bursts
3. Add per-module security event markers in critical areas:
   - auth/login
   - firewall actions
   - server provisioning actions
4. Add retention cleanup job for archived logs.
