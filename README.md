# Pokhara Cafe — redesigned website

Aesthetic professional cafe website in plain HTML, CSS, JavaScript and PHP/MySQL.
Warm cream/coffee design, menu with search + category filters, gallery, table
reservations with booking reference, contact/feedback, and a secure admin panel.

## Run locally (XAMPP)
1. Copy this folder into `htdocs/cafe` and start Apache + MySQL.
2. Import `database.sql` in phpMyAdmin.
3. Copy `config/config.example.php` to `config/config.php`; fill DB details.
4. Create admin password hash:
   `php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"`
   then insert into `admin_users` (see end of database.sql), or paste the hash
   as `admin_password_hash` in config.php.
5. Open `http://localhost/cafe/` and `http://localhost/cafe/admin.php`.

Without a database the site still renders in demo mode with seed menu data
(`data/seed.json`); reservations/messages are validated but not saved.

## Deploy (cPanel / PHP hosting)
Upload files to `public_html`, create MySQL database + user, import
`database.sql`, set `config/config.php` (never commit real passwords).

## GitHub Pages
PHP does not run on GitHub Pages. `index.html` is a static preview of the same
design with sample menu; forms work on the PHP version.

## Before real use
Replace sample menu prices, placeholder gallery tiles, phone/social links, and
email with the cafe's real details. Add real photos via admin gallery paths.
