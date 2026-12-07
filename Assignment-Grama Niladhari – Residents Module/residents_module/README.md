# Grama Niladhari – Residents Module (ITE2722 Assignment 2)

PHP + MySQL module to add, search, modify and delete resident records.

## Requirements
PHP 8.0+ with the `pdo_mysql` extension, and MySQL 5.7+/MariaDB 10.3+.
(XAMPP / WAMP / MAMP / Laragon all work.)

## Setup
1. Copy the `residents_module` folder into your web root (e.g. `C:\xampp\htdocs\`).
2. Import the database:
   - phpMyAdmin: Import tab -> choose `residents.sql` -> Go, or
   - CLI: `mysql -u root -p < residents.sql`
   This creates `resident_database`, the `residents` table and 10 sample residents.
3. Edit `config.php` if your MySQL host/user/password differ (default: localhost, root, no password).
4. Open `http://localhost/residents_module/` in a browser.
   (Without a web server: `php -S localhost:8000` inside this folder, then open http://localhost:8000.)

## Usage
- **Register Resident** (home page): fill in the form; inputs are validated on the server and errors are shown beside each field. Duplicate NICs are rejected.
- **Search Residents**: choose Full Name, Address (partial match) or NIC, enter text, press Search. Results appear in a table.
- **Modify**: the Modify button opens a pre-filled form; saving validates again.
- **Delete**: the Delete button opens a confirmation page; only "Yes, Delete" removes the record.

## Files
`index.php` register form · `search.php` search/results · `edit.php` modify · `delete.php` delete confirmation ·
`validate.php` validation · `db.php`/`config.php` database · `header.php`/`footer.php`/`form_fields.php` shared UI ·
`assets/style.css` · `residents.sql` database script.

## Screenshots
Place screenshots in a `screenshots/` folder: registration form, search results, modify page,
delete confirmation, `DESCRIBE residents;` output, and `SELECT * FROM residents;` output.
