<div align="center">

<img src="jers_logo.jpg" alt="Jer's Burger Logo" width="96" style="border-radius: 16px;" />

# Jer's Burger — Self-Order Kiosk, POS & Kitchen Operations Suite

**A full-stack restaurant ordering, counter POS, Kitchen Display System (KDS), and store management platform built with CodeIgniter 4, Bootstrap 5, and MySQL.**

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MySQLi-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

</div>

<p align="center">
  <img src="docs/screenshots/01-customer-kiosk.png" alt="Jer's Burger Self-Order Kiosk" width="100%" />
</p>

---

## Overview

**Jer's Burger** is an end-to-end quick-service restaurant (QSR) web platform designed to connect the customer counter experience with real-time kitchen fulfillment and store administration. Customers can browse the menu and place Dine-In or Take-Out orders on a 3-column self-order kiosk, cashiers can ring up walk-in orders on the POS Register, kitchen staff can track and bump live tickets on the Kitchen Display System (KDS), and store admins can manage menus, categories, staff accounts, and revenue reports from a unified operations portal.

---

## Project Highlights

| | |
| :--- | :--- |
| **Role** | Full-Stack Developer |
| **Category** | Web Application · POS & Kitchen Operations Suite |
| **Core Stack** | PHP 8.2+, CodeIgniter 4, MySQL, Bootstrap 5, JavaScript, Chart.js |
| **Engineering Focus** | Atomic server-validated checkout & RBAC state transitions under rush-hour load |

- **Unified Counter-to-Kitchen Flow**: Connects a 3-column customer self-order kiosk, fast counter POS register, and color-coded Kitchen Display queue (`pending` → `preparing` → `ready` → `completed`).
- **Transactional Integrity**: Server-side price, stock, and quantity validation inside database transactions (`ORD-YYYYMMDD-XXXXXX`) with CSRF protection.
- **Store Command & Reporting**: Real-time shift KPIs, instant live kiosk menu availability toggles, RBAC staff management, and date-filtered CSV/PDF sales exports.

---

## Interface Showcase

### Customer Self-Order Kiosk & Store Command Dashboard
| Self-Order Kiosk (`/`) | Store Command Dashboard (`/dashboard`) |
| :---: | :---: |
| ![Customer Kiosk](docs/screenshots/01-customer-kiosk.png) | ![Operations Dashboard](docs/screenshots/03-operations-dashboard.png) |

### Counter POS Register & Kitchen Display System (KDS)
| Counter POS Register (`/staff/orders`) | Kitchen Display Queue (`/staff/orders/list`) |
| :---: | :---: |
| ![POS Register](docs/screenshots/04-pos-register.png) | ![Kitchen Queue](docs/screenshots/05-kitchen-queue.png) |

### Store Administration & Revenue Analytics
| Menu & Availability Management (`/admin/menu`) | Sales Reports & Exports (`/admin/sales`) |
| :---: | :---: |
| ![Admin Menu](docs/screenshots/06-admin-menu.png) | ![Sales Reports](docs/screenshots/07-sales-reports.png) |

---

## Key Features

### Customer Self-Order Kiosk (`/`)
- **3-Column Kiosk Layout**: Dedicated category rail, photo-rich menu stage, and persistent **My Order** tray modeled after modern QSR kiosks.
- **Dine-In / Take-Out Switch & Live Search**: Instant filtering across Burgers, Pizza, Sides, and Drinks.
- **Authoritative Server-Side Checkout**: Prices, item availability, and quantities (`1–99`) are re-validated on the server inside a database transaction (`ORD-YYYYMMDD-XXXXXX`), with CSRF protection and an instant order number confirmation modal.

### Counter POS & Kitchen Display System (`/staff/*`)
- **POS Register (`/staff/orders`)**: Fast tap-to-add counter register with category tabs, keyboard-friendly search, live ticket builder, and one-click submission straight to the kitchen.
- **Kitchen Display System (`/staff/orders/list`)**: Color-coded live order tickets with status filters (**All**, **Pending**, **Preparing**, **Ready**, **Done**), dark mode toggle, aging alerts, and a one-tap status progression workflow (`pending` → `preparing` → `ready` → `completed`).

### Store Command & Administration (`/dashboard`, `/admin/*`)
- **Store Command Dashboard (`/dashboard`)**: Real-time shift KPIs including **Completed Sales Today**, **Orders Today**, **Top Seller**, **Peak Order Hour**, **Avg. Prep Time**, and latest kiosk/counter tickets.
- **Menu Items (`/admin/menu`)**: Full CRUD with product photo uploads, category tagging, Philippine Peso (`₱`) pricing, and instant toggle switches to enable/disable items on the live kiosk.
- **Categories (`/admin/categories`)**: Organize menu sections cleanly across kiosk and POS views.
- **Sales Reports (`/admin/sales`)**: Interactive revenue trend chart with **7D / 14D / 30D** presets, custom date-range filtering, and **CSV / PDF** report exports.
- **Staff Accounts (`/admin/users`)**: Role-based account management (`admin` and `staff`) enforced by `AuthFilter` and `AdminFilter`.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | PHP 8.2+, CodeIgniter 4.7 |
| **Database** | MySQL / MariaDB (`MySQLi`), CodeIgniter Migrations & Seeders |
| **Frontend UI** | Bootstrap 5.3, Custom CSS Design System (`Barlow Condensed` + `Plus Jakarta Sans`), Font Awesome 6 |
| **Interactivity & Charts** | Vanilla JavaScript (`fetch` + CSRF token rotation), Chart.js, SweetAlert2 |
| **Security** | Session-based authentication, `password_hash` / `password_verify`, CSRF protection, Role-based route filters (`auth`, `admin`), Transactional server-side order pricing |

---

## Application Routes

| Route | Role | Description |
| :--- | :---: | :--- |
| `GET /` | Public | Customer Self-Order Kiosk |
| `POST /orders/store` | Public / Staff | Transactional order submission (server-validated pricing) |
| `GET / POST /login` | Public | Staff & Admin Portal sign-in |
| `GET /dashboard` | Staff / Admin | Store Command Dashboard with live daily KPIs |
| `GET /staff/orders` | Staff / Admin | Counter POS Register |
| `GET /staff/orders/list` | Staff / Admin | Kitchen Display System (KDS) & live order queue |
| `PUT /staff/orders/:id/status` | Staff / Admin | Update order status (`pending`, `preparing`, `ready`, `completed`) |
| `GET /admin/menu` | Admin | Menu item CRUD & live kiosk availability toggles |
| `GET /admin/categories` | Admin | Menu category management |
| `GET /admin/sales` | Admin | Revenue trend analytics & CSV/PDF exports |
| `GET /admin/users` | Admin | Staff and admin account management |

---

## Getting Started

### Prerequisites
- **PHP** `>= 8.2` with `intl`, `mbstring`, `json`, and `mysqli` extensions enabled
- **Composer**
- **MySQL** or **MariaDB**

### Local Setup

```bash
# 1. Clone the repository
git clone https://github.com/kurtcode19/Jer-s-Burger.git
cd Jer-s-Burger

# 2. Install PHP dependencies
composer install

# 3. Configure environment variables
cp env .env
# Update app.baseURL and database.default.* credentials in .env

# 4. Run database migrations and seeders
php spark migrate
php spark db:seed UserSeeder
php spark db:seed MenuSeeder

# 5. Start the development server
php spark serve
```

Open [http://localhost:8080](http://localhost:8080) to view the **Customer Self-Order Kiosk**, or visit [http://localhost:8080/login](http://localhost:8080/login) for the **Staff & Admin Portal**.

> **Default Seeded Admin Account** *(for local development only — change in production)*:  
> **Username:** `admin` · **Password:** `admin123`

---

## Project Structure

```text
Jer-s-Burger/
├── app/
│   ├── Config/                # Routes, Filters, Database, App configuration
│   ├── Controllers/
│   │   ├── Admin/             # Categories, Menu, Sales, Users controllers
│   │   ├── Staff/             # Orders (POS & KDS) controller
│   │   ├── Auth.php           # Login / Logout authentication
│   │   ├── Dashboard.php      # Live shift KPIs & recent orders
│   │   └── Home.php           # Public Customer Kiosk controller
│   ├── Database/
│   │   ├── Migrations/        # users, categories, menu_items, orders, order_items
│   │   └── Seeds/             # UserSeeder & MenuSeeder
│   ├── Filters/               # AuthFilter & AdminFilter (RBAC)
│   ├── Models/                # CategoryModel, MenuModel, OrderModel, OrderItemModel, UserModel
│   └── Views/
│       ├── admin/             # Menu, Categories, Sales, Users views
│       ├── auth/              # Staff portal login view
│       ├── dashboard/         # Store Command dashboard view
│       ├── layouts/           # Main dark-rail operations layout
│       ├── staff/orders/      # POS Register & Kitchen Display (KDS) views
│       └── customer_menu.php  # 3-column Self-Order Kiosk view
├── docs/screenshots/          # Application UI screenshots
└── public/                    # Entry point, custom CSS/JS, and menu images
```

---

## License

This project is licensed under the MIT License — see [LICENSE](LICENSE) for details.
