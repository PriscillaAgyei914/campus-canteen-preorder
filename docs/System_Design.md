# System Design Document
## Campus Canteen Pre-Order System (`campus-canteen-preorder`)

**Version:** 1.0  
**Date:** December 7, 2026  
**Environment:** XAMPP (`htdocs/CANTEEN`), Apache, PHP, MySQL  
**Repository:** `PriscillaAgyei914/campus-canteen-preorder` (`main` branch)

---

## 1. Purpose & Scope
This System Design Document translates the requirements in `docs/SRS.md` and the visual models in `docs/UML_Diagrams.md` and `docs/Architecture_Diagram.md` into concrete technical specifications for the **Campus Canteen Pre-Order System**. It covers system architecture, database schema design, request handling in `index.php`, UI layout structure, error handling, and security considerations.

---

## 2. System Architecture & Component Design

### 2.1 Three-Tier Architecture
* **Presentation Tier (Web Browser):** Displays the pre-order submission form, status filter controls, recent orders list, and per-order status update / delete controls rendered by `index.php`.
* **Application Tier (`index.php` on Apache + PHP):** Processes incoming HTTP `GET` and `POST` requests, validates and sanitizes user inputs, executes SQL queries against MySQL, and generates HTML output.
* **Data Tier (MySQL Database):** Persists order records and order lifecycle statuses in the `orders` table under the local XAMPP database.

### 2.2 Core Logical Components (`index.php`)
* **Request Dispatcher:** Checks request method (`POST` vs. `GET`) and action/parameter keys to route order creation, status filtering, status updates, or order deletion.
* **Input Validator & Sanitizer:** Validates required fields, normalizes strings, enforces numeric/status rules, and escapes output with `htmlspecialchars()`.
* **Order Data Access Layer:** Executes parameterized queries (`INSERT`, `SELECT`, `UPDATE`, `DELETE`) against MySQL.
* **View Renderer:** Renders feedback alerts (success/error/validation messages), the order creation form, status filter controls, and the orders table/list.

---

## 3. Database Design (MySQL)

### 3.1 Schema Definition (`orders` Table)

```sql
CREATE DATABASE IF NOT EXISTS canteen_preorder
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE canteen_preorder;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status ENUM('PENDING', 'PREPARING', 'READY', 'COMPLETED', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);
