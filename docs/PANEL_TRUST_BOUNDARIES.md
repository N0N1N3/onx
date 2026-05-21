# PANEL Trust Boundaries & High-Risk Data Flows

## Boundary A: HTTP Request -> App Method

- Source: user/admin request data (`GET/POST`, route segments).
- Sink: dynamic method execution (`$class->$act()`).
- Risk: unsafe handlers in modules may run high-privilege operations.

## Boundary B: Request Input -> SQL

Examples:
- direct string-concatenated SQL exists in multiple modules.
- API reset/login flow queries admin table directly.

Risks:
- SQL injection when input is not consistently escaped/parameterized.

## Boundary C: Request/Input -> Shell Commands

Examples:
- firewall module executes iptables/grep commands.
- server module executes many SSH root commands.

Risks:
- command injection
- privilege escalation
- lateral compromise of streaming nodes

## Boundary D: Panel -> Remote Hosts (SSH Root)

Examples:
- `apps/servers.php` uses `Net_SSH2` to run system commands, update packages, reboot, modify sshd config, etc.

Risks:
- if panel is compromised, all managed servers are exposed.
- remote command content may become persistence mechanism.

## Boundary E: Panel -> External HTTP(S)

Examples:
- remote downloads and API calls (including non-TLS `http://` references).

Risks:
- MITM / tampered payloads
- data exfiltration to untrusted endpoints

## Boundary F: Sensitive Data -> Logs

Examples:
- reset API failure logging path includes plaintext credential artifacts.

Risks:
- credential leakage from logs
- post-incident lateral movement using leaked secrets

## Immediate Control Priorities

1. Enforce strict validation + allowlists on shell-facing handlers.
2. Parameterize SQL in high-risk modules first (auth/reset/firewall/servers).
3. Remove insecure remote execution and remote payload patterns.
4. Eliminate plaintext secret logging and mask sensitive fields globally.
5. Restrict/monitor API entrypoints (`api/*`, `V6/*`) separately from admin UI.
