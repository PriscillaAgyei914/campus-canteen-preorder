# campus-canteen-preorder
Group Project : Campus Canteen Pre-order System
# Campus Canteen Pre-Order System

A web-based pre-order management system built with **PHP**, **MySQL**, and **Apache** on **XAMPP** (`htdocs/CANTEEN`), designed to help students place canteen pre-orders and help canteen staff view, filter, update order statuses, and manage orders.

**Repository:** `PriscillaAgyei914/campus-canteen-preorder` (`main` branch)

---

## Key Features
* **Order Submission (`index.php`):** Submit pre-orders with customer details, item selection, quantity, and pricing/order information.
* **Recent Orders View:** View recent orders ordered chronologically so staff can track incoming requests quickly.
* **Status Filtering:** Filter orders by workflow state (such as `PENDING`, `PREPARING`, `READY`, `COMPLETED`, `CANCELLED`) or return to viewing all orders.
* **Order Status Updates:** Update order progress and verify persistence across page reloads.
* **Order Deletion:** Remove cancelled or unwanted orders from the interface and MySQL database.

---

## Tech Stack & Environment
* **Web Server:** Apache (via XAMPP)
* **Backend & View:** PHP (`index.php`)
* **Database:** MySQL (via XAMPP)
* **Local Project Path:** `htdocs/CANTEEN`
* **Documentation Format:** Markdown & Mermaid.js (`docs/`)

---

## Local Setup Guide (XAMPP — `htdocs/CANTEEN`)

1. **Place Project Files:** Ensure the project files (including `index.php` and `docs/`) are located inside your XAMPP `htdocs/CANTEEN` directory.
2. **Start Services:** Open the **XAMPP Control Panel** and start both **Apache** and **MySQL**.
3. **Create Database & Table:** Create the database and `orders` table in MySQL/phpMyAdmin (see `docs/System_Design.md` for the SQL schema definition).
4. **Configure Database Connection:** Verify that your database connection settings in `index.php` match your local MySQL credentials and database name.
5. **Open in Browser:** Navigate to `http://localhost/CANTEEN/index.php` (adjusting port numbers if Apache/MySQL use custom ports).

---

## Project Documentation (`docs/`)
All standardized project documentation lives in the `docs/` folder:

| Document | Description |
| :--- | :--- |
| `docs/Architecture_Diagram.md` | System architecture overview and tier responsibilities |
| `docs/UML_Diagrams.md` | UML diagrams illustrating system actors, flows, and interactions |
| `docs/SRS.md` | Software Requirements Specification (functional/non-functional requirements, interfaces, and acceptance criteria) |
| `docs/System_Design.md` | Three-tier design, MySQL `orders` schema, `index.php` request flows, security/error handling, and traceability matrix |
| `docs/Test_Plan.md` | Test cases (`TC-01` to `TC-08`), test execution log template, and database smoke-check script |
| `docs/Sprint_Plan_and_Risks.md` | Sprint roadmap, suggested group role responsibilities, and project risk register |

---

## Team & Submission Notes
* Keep `index.php` and `docs/*` synchronized on the `main` branch.
* Run the test checklist in `docs/Test_Plan.md` before final submission or live demonstration.
