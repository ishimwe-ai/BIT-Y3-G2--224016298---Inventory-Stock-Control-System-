# Inventory & Stock Control System

**Student:** ISHIMWE CLAUTILDE  
**Registration number:** 224016298

## Description

The system tracks products, suppliers, stock movements, stock levels, and low-stock alerts.

## Technology

- HTML5 and CSS3
- JavaScript DOM, events, Fetch/AJAX
- PHP sessions, MVC structure, server-side validation
- MySQL/MariaDB with 3NF tables and PDO prepared statements
- CSRF protection and password hashing

## Requirements and XAMPP Setup

Requirements:

- XAMPP with PHP 8.1 or later and the PDO MySQL extension enabled
- Apache and MySQL/MariaDB
- A modern web browser

Setup:

1. Place the project folder inside XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. In phpMyAdmin, import `database/schema.sql`, followed by `database/seed.sql`. The schema creates the `inventory_stock_control` database.
4. Verify database credentials in `config/config.php`.
5. Open `http://localhost/mini_I%26SCS/` (adjust the folder name in the URL if you renamed the project directory).

Default database credentials use:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `inventory_stock_control`
- User: `root`
- Password: empty

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@inventory.local` | `Admin123!` |
| Staff | `staff@inventory.local` | `Staff123!` |

## Main Routes

- Home: `public/index.php?page=home`
- About: `public/index.php?page=about`
- Contact: `public/index.php?page=contact`
- Login: `public/index.php?page=login`
- Register: `public/index.php?page=register` (creates staff accounts only)
- Dashboard: `public/index.php?page=dashboard`
- My account: `public/index.php?page=account` (requires sign-in)
- Reports: `public/index.php?page=reports` (requires sign-in)
- Products: `public/index.php?page=products`
- Suppliers: `public/index.php?page=suppliers`
- Stock movements: `public/index.php?page=movements` (record, edit, or delete stock-in and stock-out movements)
- Live search API: `public/index.php?page=api-products&q=USB`

The public Home, About, and Contact pages introduce the project and link to sign in or register. Public registration creates staff accounts only; administrator access is not available through self-registration. After signing in, the dashboard shows live inventory totals, low-stock alerts, recent stock movements, and a user guide.

## Project Structure

The implementation follows the requested MVC layout. Existing nested view folders and controller/model folders remain the main working code; flat view wrappers and public asset aliases are compatibility entry points.
