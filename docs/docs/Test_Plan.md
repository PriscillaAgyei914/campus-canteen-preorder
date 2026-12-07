# Test Plan, Test Results & Verification Guide
## Campus Canteen Pre-Order System (`campus-canteen-preorder`)

**Version:** 1.0  
**Date:** December 7, 2026  
**Environment:** XAMPP (`htdocs/CANTEEN`), Apache, PHP, MySQL  
**Repository:** `PriscillaAgyei914/campus-canteen-preorder` (`main` branch)

---

## 1. Test Objective & Scope
This document defines the test strategy, functional and non-functional test cases, execution checklist, and verification script for the **Campus Canteen Pre-Order System**.

### In-Scope Features
* **FR-1 (Order Submission):** Submitting a new pre-order via `index.php` and persisting it to MySQL.
* **FR-2 (Recent Orders List):** Loading and displaying recent orders ordered by recency.
* **FR-3 (Status Filtering):** Filtering orders by workflow status (`PENDING`, `PREPARING`, `READY`, `COMPLETED`, `CANCELLED`) or viewing all orders.
* **FR-4 (Status Updates):** Updating an existing order's status and verifying persistence across reloads.
* **FR-5 (Order Deletion):** Deleting an order record and verifying removal from both the UI and MySQL.
* **NFR (Validation & Security):** Handling invalid/empty form inputs safely and escaping HTML output.

---

## 2. Test Environment Setup (XAMPP — `htdocs/CANTEEN`)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Confirm the application is accessible at `http://localhost/CANTEEN/index.php` (or your configured local port/virtual host).
3. Ensure the database and `orders` table exist (as defined in `docs/System_Design.md`).
4. Open browser Developer Tools (`F12` -> Console / Network) to verify clean HTTP status codes (`200` / `302`) and absence of console or PHP runtime warnings.

---

## 3. Functional & Non-Functional Test Cases

| Test ID | Requirement | Test Scenario | Steps to Execute | Expected Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | **FR-1** | Valid Order Submission | Fill in valid customer name, item name, quantity (`>= 1`), and price; submit form. | Confirmation feedback appears; order is saved with initial status `PENDING` and shown in recent orders. | *Pending Run* |
| **TC-02** | **FR-1 / NFR** | Invalid / Missing Input Handling | Submit form with missing customer name, empty item name, or `quantity <= 0`. | Validation error message is shown; no invalid record is inserted into MySQL. | *Pending Run* |
| **TC-03** | **FR-2** | Recent Orders Display | Open `index.php` after creating multiple orders. | Orders display with newest orders appearing first and expected fields visible. | *Pending Run* |
| **TC-04** | **FR-3** | Filter Orders by Status | Select a specific status filter (e.g., `PENDING` or `READY`) and apply. | Only orders matching the chosen status are displayed. | *Pending Run* |
| **TC-05** | **FR-3** | Reset / View All Orders | Switch status filter back to `All` (or clear filter). | Full recent orders list is restored cleanly. | *Pending Run* |
| **TC-06** | **FR-4** | Update Order Status | Change a target order's status (e.g., `PENDING` -> `PREPARING` -> `READY`) and submit. | Status updates in the UI and remains updated after refreshing the page (`F5`). | *Pending Run* |
| **TC-07** | **FR-5** | Delete Order | Trigger delete on a test order. | Order is removed from the displayed list and no longer present in MySQL after reload. | *Pending Run* |
| **TC-08** | **NFR** | HTML / XSS Output Safety | Submit a test customer or item label containing special characters (e.g., `<script>alert(1)</script>` or quotes). | Characters render safely as text (`htmlspecialchars`) without executing scripts or breaking page layout. | *Pending Run* |

---

## 4. Test Execution Log Template
Record actual test runs here during group testing and before final submission:

| Run Date | Tester | Test Case(s) Executed | Actual Outcome | Notes / Follow-up Issue |
| :--- | :--- | :--- | :--- | :--- |
| `2026-12-07` | `[Name]` | `TC-01` to `TC-08` | `[Pass / Fail]` | `[Add notes or GitHub issue reference]` |

---

## 5. Quick CLI Smoke-Check Script (PHP + MySQL)
You can run a quick local verification script from your terminal against your MySQL database to verify table existence and CRUD round-trip integrity before/after testing `index.php`:

```php
<?php
// Save temporarily outside web root or run via CLI: php verify_db.php
$host = '127.0.0.1';
$db   = 'canteen_preorder';
$user = 'root';$pass = ''; // Update if your XAMPP MySQL root password is set

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$pdo = new PDO($dsn, $user,$pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// 1. Verify table exists
$stmt =$pdo->query("SHOW TABLES LIKE 'orders'");
if (!$stmt->fetch()) {
    fwrite(STDERR, "FAIL: 'orders' table not found.\n");
    exit(1);
}

// 2. Insert test order
$insert =$pdo->prepare(
    "INSERT INTO orders (customer_name, item_name, quantity, total_price, status)
     VALUES (:customer, :item, :qty, :price, 'PENDING')"
);
$insert->execute([
    ':customer' => 'Smoke Test Student',
    ':item'     => 'Jollof & Chicken',
    ':qty'      => 2,
    ':price'    => 50.00,
]);
$id = (int)$pdo->lastInsertId();

// 3. Update status
$update =$pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
$update->execute([':status' => 'PREPARING', ':id' =>$id]);

// 4. Read back
$select =$pdo->prepare("SELECT * FROM orders WHERE id = :id");
$select->execute([':id' =>$id]);
$row =$select->fetch();

if (!$row \vert{}\vert{}$row['status'] !== 'PREPARING') {
    fwrite(STDERR, "FAIL: Order read/update mismatch.\n");
    exit(1);
}

// 5. Clean up test row
$delete =$pdo->prepare("DELETE FROM orders WHERE id = :id");
$delete->execute([':id' =>$id]);

echo "PASS: Database schema and CRUD round-trip verified (test order #$id cleaned up).\n";
