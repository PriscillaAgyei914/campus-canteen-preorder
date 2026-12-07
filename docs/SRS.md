# Software Requirements Specification (SRS)
## Campus Canteen Pre-Order System (`campus-canteen-preorder`)

**Version:** 1.0  
**Date:** December 7, 2026  
**Environment:** XAMPP (`htdocs/CANTEEN`), Apache, PHP, MySQL  
**Repository:** `PriscillaAgyei914/campus-canteen-preorder` (`main` branch)

---

## 1. Introduction

### 1.1 Purpose
The purpose of this Software Requirements Specification (SRS) is to define the functional and non-functional requirements for the **Campus Canteen Pre-Order System**. It provides a clear baseline for developers, canteen staff, testers, and project collaborators working on the application in `htdocs/CANTEEN` and tracking progress in GitHub.

### 1.2 Scope
The Campus Canteen Pre-Order System is a web-based application hosted locally on XAMPP (`htdocs/CANTEEN`) using PHP and MySQL. It enables students/customers to submit pre-orders ahead of peak canteen hours and view recent orders, while allowing canteen staff to monitor recent orders, filter orders by status, update order statuses, and delete orders.

### 1.3 Definitions, Acronyms, and Abbreviations
* **CRUD:** Create, Read, Update, Delete.
* **HTTP GET / POST:** Web request methods used by the browser to retrieve filtered views or submit form/action requests to `index.php`.
* **MySQL:** Relational database management system used to persist orders and statuses.
* **PHP:** Server-side scripting language powering `index.php` and database interactions.
* **SRS:** Software Requirements Specification.
* **XAMPP:** Local development stack providing Apache and MySQL under `htdocs/CANTEEN`.

### 1.4 References
* Repository: `PriscillaAgyei914/campus-canteen-preorder` (`README.md`, `index.php`)
* UML Diagrams: `docs/UML_Diagrams.md`
* Architecture & Deployment Diagram: `docs/Architecture_Diagram.md`

---

## 2. Overall Description

### 2.1 Product Perspective
The application operates as a client-server web system within a local XAMPP environment (`htdocs/CANTEEN`), with source code and project documentation version-controlled in GitHub on the `main` branch. A web browser sends HTTP requests to Apache/PHP (`index.php`), which executes SQL operations against MySQL and returns rendered HTML views.

### 2.2 Product Functions (Core Features)
1. **Order Submission:** Allow users to enter pre-order details and submit a new order to the database.
2. **Recent Orders List:** Display recent orders in a structured list/table so users and staff can see current order activity.
3. **Status Filtering:** Filter displayed orders by order status (e.g., all orders or a specific status such as pending, preparing, ready, completed, or cancelled).
4. **Status Updates:** Allow canteen staff to update an existing order's status as preparation progresses.
5. **Order Deletion:** Allow removal of an order record from the active list and database.

### 2.3 User Classes and Characteristics
* **Student / Customer:** Submits pre-orders, views recent orders, and filters orders by status to check progress.
* **Canteen Staff:** Views recent orders, filters orders by status, updates order statuses, and deletes orders when needed.
* **Developer / Maintainer:** Deploys and maintains `index.php` and the database schema inside XAMPP (`htdocs/CANTEEN`) and manages documentation and issues on GitHub.

### 2.4 Operating Environment
* **Web & Database Stack:** XAMPP with Apache HTTP Server and MySQL.
* **Application Directory:** `htdocs/CANTEEN` (`index.php`).
* **Client:** Modern desktop or mobile web browser.
* **Version Control:** Git / GitHub (`PriscillaAgyei914/campus-canteen-preorder`, `main` branch).

### 2.5 Design and Implementation Constraints
* Must run locally on XAMPP (`htdocs/CANTEEN`) using PHP and MySQL.
* Changes to core application functionality and documentation should align with GitHub issues and commits on `main`.

---

## 3. Functional Requirements

### FR-1: Order Submission
* **Description:** The system shall allow a user to submit a new canteen pre-order via a web form handled by `index.php`.
* **Inputs:** Customer/student identifier or name, selected item(s)/quantity or order details, and initial order status (defaulting to an initial/pending state if not explicitly chosen).
* **Processing:** Validate required fields, insert the new order record into MySQL, and refresh or render the updated order view.
* **Outputs:** Confirmation feedback and visibility of the newly created order in the recent orders list.

### FR-2: Recent Orders List
* **Description:** The system shall retrieve and display recent orders from MySQL on `index.php`.
* **Inputs:** Page load or post-action render request.
* **Processing:** Query recent order records ordered chronologically/by recency.
* **Outputs:** A readable list/table displaying key order attributes (such as order ID, customer, item/details, status, and timestamp/action controls).

### FR-3: Status Filtering
* **Description:** The system shall allow users and staff to filter orders by status.
* **Inputs:** Selected status filter option (e.g., `All` or a specific status value).
* **Processing:** Query MySQL with the selected status filter criteria (or return all/recent records when unfiltered).
* **Outputs:** A rendered list containing only orders matching the selected status filter.

### FR-4: Status Updates
* **Description:** The system shall allow canteen staff to update the status of an existing order.
* **Inputs:** Target order identifier and new status value.
* **Processing:** Validate the target order and status value, execute a MySQL update statement, and re-render the order view.
* **Outputs:** Updated order status reflected immediately in the displayed orders list and persisted in MySQL.

### FR-5: Order Deletion
* **Description:** The system shall allow authorized/staff users to delete an existing order.
* **Inputs:** Target order identifier selected for deletion.
* **Processing:** Remove the corresponding order record from MySQL and re-render the updated orders list.
* **Outputs:** Confirmation that the order was removed and absence of the deleted order from subsequent queries/views.

---

## 4. Non-Functional Requirements

### 4.1 Usability
* Forms, status filters, status update controls, and delete actions should be clear, intuitive, and easy to use during busy canteen periods.
* Users should receive immediate visual feedback after submitting, filtering, updating, or deleting an order.

### 4.2 Performance & Responsiveness
* Standard CRUD operations (order submission, recent orders retrieval, status filtering, status updates, and deletion) should complete promptly on a local XAMPP setup with minimal perceived delay.

### 4.3 Reliability & Data Integrity
* Every order creation, status update, and deletion should persist accurately in MySQL so refreshing the browser or navigating views reflects the true database state.
* Missing or invalid form inputs should be handled gracefully without crashing `index.php`.

### 4.4 Security & Input Handling
* User-supplied form and query inputs handled in `index.php` should be validated/sanitized and use parameterized queries or safe escaping before SQL execution and HTML output to prevent SQL injection and XSS.

### 4.5 Maintainability & Portability
* Code in `htdocs/CANTEEN` should be cleanly structured, and project artifacts (`README.md`, `docs/UML_Diagrams.md`, `docs/Architecture_Diagram.md`, `docs/SRS.md`) should remain consistent and up to date in GitHub.

---

## 5. System Interfaces & Data Model Summary

### 5.1 User Interface
* Single-entry web interface served via `index.php` containing:
  * Order submission form
  * Status filter controls
  * Recent/filtered orders display with per-order status update and delete controls

### 5.2 Database Interface (MySQL)
* **`orders` table (conceptual structure):**
  * Primary identifier (`id`)
  * Customer/order details (`customer_name`, `item_name` / order items, `quantity`, `total_price` as applicable)
  * Workflow state (`status`: e.g., Pending, Preparing, Ready, Completed, Cancelled)
  * Audit timestamp (`created_at`)

---

## 6. Acceptance Criteria
* A user can submit a new order and see it appear in the recent orders list.
* Filtering by a status displays only orders with that status and resets cleanly when viewing all orders.
* Updating an order's status changes its displayed status and persists across page reloads.
* Deleting an order removes it from both the UI list and the MySQL database.
* All core flows run cleanly in XAMPP (`htdocs/CANTEEN`) with Apache and MySQL active.
