# Pokhara Cafe — professional website (HTML/CSS/JS/PHP/MySQL)

Premium editorial cafe website: hero, story, searchable menu with category
filters, gallery, table reservations with booking reference, contact/feedback,
and a full admin panel.

## Live version (GitHub Pages) — fully functional on device
`index.html` + `admin.html` + `assets/js/db.js` run a complete local database
in the browser (localStorage): seeded menu/categories/gallery/settings,
reservations saved with reference, feedback inbox, admin login
(demo: `admin` / `admin123`, change it in Settings) with full CRUD for menu,
reservations, gallery, messages and settings. Every button works and data
persists on that device.

Honest limit: GitHub Pages cannot run PHP/MySQL, so this live data is
per-browser, not shared across phones. For one shared database for everyone,
use the PHP/MySQL version below on hosting, or connect Supabase (needs the
owner's Supabase account).

## PHP/MySQL version — shared database, auto-setup
1. Upload all files to PHP/MySQL hosting (XAMPP `htdocs` or cPanel `public_html`).
2. Open `setup.php` in the browser, enter DB details + admin username/password.
   It creates the database, tables, menu seed and admin account, and writes
   `config/config.php` automatically.
3. **Delete `setup.php`** after setup.
4. Website: `index.php` · Admin: `admin.php` (secure `password_verify` login,
   PDO prepared statements, CSRF protection).
5. `database.sql` is included for manual import if preferred.

## Before real launch
Replace sample prices, placeholder phone/email, and gallery tiles with real
cafe details and photos (admin panel → Menu / Gallery / Settings).
