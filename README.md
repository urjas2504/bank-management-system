# Royal Crest Bank Management System

A PHP and MySQL banking management project designed to run locally with XAMPP. It includes customer registration and account management, deposits and withdrawals, transactions, loan and card requests, and an admin area for account and request management.

## Requirements

- XAMPP with Apache, PHP, and MySQL/MariaDB
- A web browser

## Local setup

1. Copy this folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `bank_management` and import [`database/schema.sql`](database/schema.sql).
5. Check the MySQL connection values in [`Php/db_connect.php`](Php/db_connect.php). The defaults are for a local XAMPP installation with the `root` user and a blank password.
6. Visit `http://localhost/BANK%20MANAGEMENT%20SYSTEM/`.

## Admin account

The admin login reads from the `admins` table. Add a local development account in phpMyAdmin before signing in. The current admin login code compares passwords directly, so use this project only with local demo data and do not expose it to the internet or use real banking or customer information.

## Project layout

- `Admin/` — administrative pages and account, card, loan, and KYC actions
- `User/` — customer registration, login, dashboard, transactions, cards, and loans
- `Php/` — database connection and shared customer/transaction handlers
- `Css/`, `Js/`, `Images/` — styles, browser scripts, and logo assets
- `Xhtml/` — original static page prototypes
- `database/schema.sql` — schema for the tables used by the PHP pages

This is an educational/demo project. It is not production banking software.
