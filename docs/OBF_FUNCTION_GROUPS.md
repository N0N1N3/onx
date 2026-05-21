# `_obf_*` Function Groups (Phase 1.5 Classification)

Based on inventory output (`docs/obf_inventory.json`) and code usage patterns.

## Group 1: UI/Presentation Helpers (Low Risk, High Volume)

Typical behaviors:
- render select/options
- return button styles/classes
- pager/table HTML fragments

Use in many admin pages; safer to migrate later.

## Group 2: Routing/Utility Helpers (Medium Risk)

Typical behaviors:
- URL helpers
- date/time/string wrappers
- panel utility glue

Migrate after critical security paths are stabilized.

## Group 3: Auth/Session/Policy Adjacent (High Risk)

Typical behaviors:
- permission checks
- login-related transformations
- admin policy wrappers

Must be traced and aliased early because logic errors here break security.

## Group 4: DB/Query/Mutation Helpers (High Risk)

Typical behaviors:
- data transforms fed into SQL
- query/result wrapper functions

Prioritize for runtime tracing + aliasing due to injection/logic risk.

## Group 5: System/Remote/Execution Adjacent (Critical)

Typical behaviors:
- server management actions
- shell/SSH command composition
- payload/encoding wrappers

This group has highest incident impact and should be addressed first in Phase 2+.

## Recommended Deobf Order

1. Group 5 (system/remote execution)
2. Group 3 (auth/policy)
3. Group 4 (DB mutation/query helpers)
4. Group 2 (general utility)
5. Group 1 (UI render helpers)
