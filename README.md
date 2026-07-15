# Employee Information System (PHP + MySQL)

A simple, self-contained Employee Information System built with plain PHP
(PDO + MySQLi-free, prepared statements throughout), MySQL, and Bootstrap 5.

## Features
- Secure login (passwords hashed with `password_hash`, sessions for auth)
- Dashboard with employee/department stats
- Employee management: add, edit, view, delete, search & filter by
  department/status
- Department management: add, edit, delete (blocked if employees are
  still assigned to it)
- Responsive Bootstrap UI

## Requirements
- PHP 8.0+
- MySQL or MariaDB
- A web server (Apache/Nginx) or PHP's built-in server for local testing

## Setup

1. **Create the database.**
   Import `database.sql` into MySQL:
   ```
   mysql -u root -p < database.sql
   ```
   or use phpMyAdmin's Import tab.

2. **Configure the connection.**
   Edit `config/database.php` and set your MySQL host/username/password
   if they differ from the defaults (`localhost` / `root` / empty password).

3. **Create your first admin account.**
   Start the app and open `create_admin.php` in your browser once:
   ```
   php -S localhost:8000
   ```
   then visit `http://localhost:8000/create_admin.php`, fill in the form,
   and submit. **Delete `create_admin.php` afterwards** — it's only meant
   to be run once.

4. **Log in.**
   Visit `login.php` (or just `/`, which redirects there) and sign in
   with the account you just created.

## Folder structure
```
config/database.php      Database connection (PDO)
includes/                 Shared header, footer, auth, helpers, form partial
employees/                Employee list, add, edit, view, delete
departments/               Department list + add/edit/delete (modal-based)
assets/css/style.css      Custom styling on top of Bootstrap
database.sql              Schema + seed departments
create_admin.php          One-time admin account creator (delete after use)
```

## Notes
- All queries use PDO prepared statements to prevent SQL injection.
- Deleting a department that still has employees assigned to it is blocked;
  reassign or delete those employees first.
- Employee codes (e.g. `EMP-0001`) are auto-suggested on the Add form but
  can be edited before saving.
