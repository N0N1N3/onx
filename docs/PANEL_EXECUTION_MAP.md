# PANEL Execution Map (Understand-First Baseline)

## 1) Main Admin UI Flow

1. `index.php` is the admin entrypoint and requires `load2.php`.  
2. `load2.php` initializes core runtime (`Db`, `Session`, `Auth`, `Input`, options, arrays, autoloader).  
3. Back in `index.php`, auth is checked via `$intro->auth->auth_admin()`.  
4. Requested route is resolved as:
   - app module = `$intro->app`
   - action = `$intro->act`
5. Module file is loaded from `apps/<app>.php`, class name convention:
   - `<App>_AppAdmin` (ucfirst after building string).
6. Method dispatch:
   - `$class->$act()` if method exists.

## 2) Route Shape

- Admin routes follow:
  - `index.php/<app>/<action>`
- Parser source:
  - `load2.php` autoloader constructor resolves `PATH_INFO` / `REQUEST_URI` segments.

## 3) Secondary Entry Points

### API v4-ish
- `api/reset.php` includes `../load2.php` and dispatches mode methods.
- Other API files under `api/` are independent request surfaces.

### V6
- `V6/API-V6.php` and `V6/API6Core.php` provide separate API execution stack.
- Contains direct DB calls, cache writes, and optional remote movie API relay.

## 4) Runtime Object Graph (Core)

From `load2.php`:
- `$intro->db = new Db()`
- `$intro->sess = new Session(...)`
- `$intro->sec = new Security()`
- `$intro->input = new Input()`
- `$intro->auth = new Auth($db)`

This graph is globally shared by app modules.

## 5) Practical Implication

Because routing is dynamic and module classes are loaded by app name, hardening must be:
- centralized at bootstrap and DB/shell wrappers, and
- followed by module-specific security remediation in high-risk handlers.
