# IT Ticketing System (PHP + MySQL)

A helpdesk app for logging IT problems, assigning them to technicians and signing them off, with an equipment inventory and an audit log of every change. I built the first version in 2023 as university coursework and went back in 2026 to fix the security problems I'd missed the first time.

## What it does

Three roles, each with its own view:

| Role | Can do |
|---|---|
| USER | Raise tickets, edit or delete their own tickets |
| TECHNICAL | See tickets assigned to them, mark them complete, manage equipment |
| ADMINISTRATOR | Manage accounts, assign tickets, approve completed work, manage equipment |

Ticket lifecycle: `Pending` → `On going` (assigned) → `For Approval` (technician done) → `Closed` (admin approved).

Every create, update, delete, assign and approve writes a row to `tbllogs` with who did it and when.

## Security fixes (2026 review)

The original passed its coursework demo but had the usual student-project holes. Here's what I found and what changed:

| Problem in the original | Fix |
|---|---|
| Passwords stored and compared in plain text | `password_hash()` on create/update, `password_verify()` at login |
| DB username and password hardcoded in `config.php` | Credentials come from an untracked `config.local.php` or environment variables |
| Any signed-in user could open admin pages and delete accounts by posting the form directly | `require_role()` check at the top of every page |
| A USER could edit or delete anyone's ticket by changing the ticket number in the request (IDOR) | Ownership check against `createdBy` |
| The ticket page embedded every ticket's details in hidden HTML for all roles, and filtered "my tickets" with `LIKE '%name%'` (so `tech1` also saw `tech10`'s) | Detail view is admin-only; filters use exact matches |
| Ticket details, usernames and other stored values echoed raw into HTML (stored XSS) | All output goes through `e()` (`htmlspecialchars`, `ENT_QUOTES`) |
| No CSRF protection on any state-changing form | Per-session token checked on every POST |
| Session id kept across login (session fixation) | `session_regenerate_id(true)` after login, strict mode, `HttpOnly` + `SameSite=Lax` cookie |
| Redirect after a failed session check didn't `exit`, so the page kept running | `exit()` after every redirect |
| Two queries used `mysqli_query` | Every query is a prepared statement now |

Functional bugs fixed along the way: ticket delete read the wrong form field and never deleted anything, the equipment year field didn't save, the assign page included `Session-checker.php` (wrong case, so it broke on Linux), and several links pointed at `http://localhost/itc127/`.

## Still not production-ready

I'd want these before putting it on a real network:

- No login rate limiting or lockout, so passwords can be brute-forced
- Dates are stored as strings rather than `DATE`/`DATETIME`
- Passwords have no minimum length or complexity rule
- Nothing forces HTTPS; that's left to the web server
- No automated test suite in the repo (I tested it with a scripted end-to-end run, see below)

## Run it locally

Needs PHP 8 with `mysqli` and MySQL or MariaDB.

```bash
mysql -u root -p -e "CREATE DATABASE ticketing; CREATE USER 'ticketing'@'localhost' IDENTIFIED BY 'change-me'; GRANT ALL ON ticketing.* TO 'ticketing'@'localhost';"
mysql -u root -p ticketing < schema.sql
cp config.example.php config.local.php   # then edit the password
php -S localhost:8000
```

Open http://localhost:8000/login.php. `schema.sql` seeds three demo accounts for local testing: `admin` / `admin123`, `tech1` / `tech123`, `user1` / `user123`. Change or delete them before running it anywhere else.

## How I tested it

A scripted run against PHP 8.3 and MariaDB 10.11 logs in as each role and walks the full ticket lifecycle, equipment add/update/delete and account create/update/deactivate/delete. It also checks the security fixes: a USER can't reach admin pages, see other people's tickets or delete them, a POST without a CSRF token gets a 403, stored HTML is escaped, and passwords are hashed in the database. 31 of 31 checks pass with no PHP warnings in the server log.

## Files

| File | Purpose |
|---|---|
| `config.php` | DB connection, `e()` output escaping, session cookie settings |
| `session-checker.php` | Login check, CSRF token, `require_role()` |
| `login.php`, `logout.php`, `index.php` | Sign in/out and the role-based menu |
| `account-management.php`, `create-account.php`, `update-account.php`, `delete-account.php` | Admin account management |
| `equipment-management.php`, `add-equipment.php`, `update-equipment.php`, `delete-equipment.php` | Equipment inventory |
| `ticket-management.php`, `create-ticket.php`, `update-ticket.php`, `delete-ticket.php` | Tickets |
| `ticket-assign-admin.php`, `complete-ticket.php`, `ticket-approve-admin.php` | Assign, complete, approve |
| `schema.sql` | Tables and demo accounts |
