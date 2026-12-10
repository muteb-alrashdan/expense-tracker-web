# Personal Budget and Expense Tracker

PHP + MySQL web application with a 3-layered architecture.

## Setup (XAMPP)
1. Copy the `expense-tracker-web` folder into `C:\xampp\htdocs`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open http://localhost/phpmyadmin, choose **Import**, and run `database/schema.sql`.
4. Open http://localhost/expense-tracker-web/public/
5. Log in with `demo` / `demo1234`.

Database settings are in `data/db.php` (default XAMPP: user `root`, empty password).

## Structure
| Folder | Layer |
|---|---|
| `public/` | Presentation: pages, CSS, JavaScript |
| `business/` | Business logic: login, validation, totals |
| `data/` | Data access: SQL queries |
| `database/` | Database script |
| `docs/` | Wireframes and architecture diagram |
| `lighthouse/` | Audit reports and the first version of the changed files |
