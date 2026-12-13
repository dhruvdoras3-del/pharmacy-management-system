# 💊 MediCare — Pharmacy Management System

A complete Pharmacy Management System built with **PHP + MySQL**, featuring a modern, attractive Bootstrap 5 UI, dashboards with live charts, billing/POS, inventory tracking, and reports.

---

## ✨ Features

- **Secure Login** (session based)
- **Dashboard** — stock value, low-stock alerts, expiring medicines, sales trend chart, category distribution chart
- **Medicine Inventory** — add / edit / delete / search medicines, batch & expiry tracking, low-stock & expiry badges
- **Categories** management
- **Suppliers** management
- **Customers** management
- **Billing / POS** — searchable medicine grid, live cart, auto tax/discount calculation, stock auto-deduction
- **Sales History** with printable invoices
- **Purchases** — record stock received from suppliers (auto stock increment)
- **Reports** — revenue, purchase cost, top-selling medicines, monthly sales chart, expiry report

---

## 🛠 Tech Stack

| Layer      | Technology                          |
|------------|--------------------------------------|
| Frontend   | HTML5, CSS3 (custom), Bootstrap 5, Font Awesome, Chart.js |
| Backend    | PHP 8 (mysqli, prepared statements) |
| Database   | MySQL / MariaDB                      |

---

## 📂 Project Structure

```
pharmacy_management/
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── database/
│   └── pharmacy_db.sql        ← Import this into MySQL
├── includes/
│   ├── config.php             ← DB connection settings
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php
├── index.php                  ← Login page
├── dashboard.php
├── medicines.php / add_medicine.php / edit_medicine.php / delete_medicine.php
├── categories.php
├── suppliers.php
├── customers.php
├── billing.php                ← POS / New Sale
├── sales.php / invoice.php
├── purchases.php
├── reports.php
└── logout.php
```

---

## 🚀 Setup Instructions (XAMPP / WAMP)

1. **Install XAMPP** (or WAMP/MAMP) — https://www.apachefriends.org/
2. Copy the `pharmacy_management` folder into your server's web root:
   - XAMPP (Windows): `C:\xampp\htdocs\pharmacy_management`
   - XAMPP (Mac/Linux): `/opt/lampp/htdocs/pharmacy_management`
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
5. Click **Import** → choose `database/pharmacy_db.sql` → click **Go**.
   - This creates the `pharmacy_db` database, all tables, and sample demo data.
6. Open `includes/config.php` and confirm the DB credentials match your MySQL setup (defaults `root` / no password work for most XAMPP installs).
7. Visit the app: `http://localhost/pharmacy_management/`

### Demo Login
```
Username: admin
Password: 123
```
(Second demo account: username `john`, password `123`, role Pharmacist)

---

## 🔐 Notes on Security

This is an educational/academic project. For production use you should:
- Replace MD5 password hashing with `password_hash()` / `password_verify()`
- Add CSRF tokens to forms
- Add input validation & rate-limiting on login
- Use HTTPS and environment variables for DB credentials

---

## 📸 Modules Overview

- **Dashboard** — real-time KPIs and visual charts
- **Billing** — click medicines to add to cart, adjust quantity, apply discount, checkout → stock is deducted automatically and an invoice is generated
- **Reports** — analyze revenue, top medicines, and expiry risk at a glance

---

## 📄 License

Free to use and modify for academic / learning purposes.
