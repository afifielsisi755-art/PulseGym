# PulseGym — Gym Management System

A PHP 8 and MySQL gym management project with three roles: Member, Trainer, and Manager. The interface is English and left-to-right (LTR).

## Run with XAMPP
1. Extract the `PulseGym` folder into `C:\xampp\htdocs`, so the path is `C:\xampp\htdocs\PulseGym`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, select `PulseGym/database.sql`, then click **Import**. The script creates `pulsegym_db`.
4. Open `http://localhost/PulseGym/`.

All demo accounts use password `123456`:

| Role | Email |
|---|---|
| Member | `member@gym.com` |
| Trainer | `trainer@gym.com` |
| Manager | `manager@gym.com` |

Additional demo users: `sara@gym.com`, `omar@gym.com`, `nour@gym.com`, `rana@gym.com`, and `hassan@gym.com`.

## Demo flow
1. Log in as `member@gym.com`, open **Membership & Payments**, select a plan, and complete the simulated payment.
2. Open **Book a Session**, choose a trainer and time, then book.
3. Log in as `trainer@gym.com`; mark the new booking complete and add a note.
4. Log in as `manager@gym.com`; review the dashboard, manage plans, members, trainers, and reports.

Payments are simulated. No real payment provider is connected.

## Project structure
`config/db.php` configures PDO. `includes/common.php` contains session, role, navigation, and formatting helpers. `includes/layout.php` provides the role-guarded dashboard layout. `api/` contains JSON endpoints. Each page has its own CSS and JavaScript files alongside shared assets. `database.sql` creates the database and demo data.

## Security notes
The project uses `password_hash()` and `password_verify()`, PDO prepared statements, per-role checks, escaped HTML output, hardened session cookies, session ID regeneration after login, and a transaction with a row lock to prevent concurrent booking conflicts.
