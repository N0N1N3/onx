# Panel Remediation Order (Execution Plan)

## Phase A — Stabilize & Contain
1. Keep blocked legacy backdoor execution paths disabled.
2. Restrict panel access (IP allowlist / VPN).
3. Rotate all credentials (DB/admin/API/SSH/root).

## Phase B — Understand Before Refactor (Current)
1. Execution map (`docs/PANEL_EXECUTION_MAP.md`).
2. Trust boundary map (`docs/PANEL_TRUST_BOUNDARIES.md`).
3. Obf inventory/classification (`docs/obf_inventory.json`, `docs/OBF_FUNCTION_GROUPS.md`).

## Phase C — Critical Path Hardening
1. Secure `api/reset.php` endpoint:
   - remove plaintext credential logging
   - add rate limit and source controls
2. Parameterize high-risk SQL paths (firewall, reset/auth-adjacent, server admin actions).
3. Harden or remove unsafe remote fetches (`http://` -> trusted `https://` + integrity checks).

## Phase D — Controlled De-obfuscation
1. Add alias layer (`ObfAliases`) with no behavior changes.
2. Replace calls module-by-module:
   - first `apps/servers.php`, `apps/firewall.php`
   - then auth/policy modules
3. After each module:
   - run smoke checks
   - compare logger traces before/after

## Phase E — Monitoring & Operations
1. Build audit log viewer in panel (filter by `SECURITY_BLOCK`, app/action, admin, IP).
2. Add alert thresholds for repeated blocked attempts and error bursts.
3. Add retention/rotation jobs and secure log file permissions.
