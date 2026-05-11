## Computer Laboratory Inventory System (PHP + MySQL)

### Features
- Login/logout (PHP sessions)
- Dashboard totals:
  - Computer sets in use
  - Computer sets under maintenance
  - Laboratories in use
  - Inventory under storage/stock
  - Computer sets critically damaged
- Statistics page (basic counts)
- Sidebar navigation:
  - Dashboard
  - Laboratories (CRUD)
  - Preventive Maintenance (CRUD)
  - Computers (CRUD)
  - Inventory (CRUD)

### Requirements
- PHP 8.0+ (PDO enabled)
- MySQL/MariaDB

### Setup (XAMPP/WAMP)
1. Create a database (example: `lab_inventory`).
2. Import `schema.sql` into that database.
3. Edit `config.php` and set your DB credentials.
4. Put this project folder in your web root (e.g. `htdocs/inventory system`).
5. Open `http://localhost/inventory%20system/setup.php` to create your first admin user.
6. Then open `http://localhost/inventory%20system/` and log in.

### Notes
- If your project is inside a subfolder (like `/inventory system`), set `app.base_path` in `config.php`.
- After creating an admin, you can delete/rename `setup.php` for safety.

