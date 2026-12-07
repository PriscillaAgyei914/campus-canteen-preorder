# Sprint Plan & Risk Register
## Campus Canteen Pre-Order System (`campus-canteen-preorder`)

**Version:** 1.0  
**Date:** December 7, 2026  
**Environment:** XAMPP (`htdocs/CANTEEN`), Apache, PHP, MySQL  
**Repository:** `PriscillaAgyei914/campus-canteen-preorder` (`main` branch)

---

## 1. Purpose & Planning Approach
This document outlines a structured sprint plan, team responsibility breakdown, and risk register for the **Campus Canteen Pre-Order System**. It aligns development in `htdocs/CANTEEN` (`index.php` and MySQL) with documentation and issue tracking on GitHub (`main` branch).

---

## 2. Sprint Plan

### Sprint 1: Foundation, Schema & Core Order Submission
* **Goal:** Set up the local XAMPP environment (`htdocs/CANTEEN`), initialize the MySQL database/table, and implement order submission and recent orders display.
* **Key Deliverables:**
  * Local Apache & MySQL setup under `htdocs/CANTEEN` with `orders` table schema.
  * Order creation flow (`POST`) and recent orders list view (`GET`) in `index.php`.
  * Initial repository structure and baseline `README.md`.
* **Definition of Done:** A user can submit a valid order and see it appear in the recent orders list backed by MySQL.

### Sprint 2: Status Filtering, Updates & Order Deletion
* **Goal:** Complete order management operations so canteen staff can filter orders, advance order statuses, and delete orders safely.
* **Key Deliverables:**
  * Status filtering (`GET` filter by status and reset to all orders).
  * Order status updates (`POST` updating status and persisting across page reloads).
  * Order deletion (`POST` removing orders from the UI and MySQL).
  * Input validation and HTML escaping (`htmlspecialchars`).
* **Definition of Done:** All core CRUD and filtering workflows work end-to-end without PHP warnings or broken states.

### Sprint 3: Documentation, Testing & Final Submission Readiness
* **Goal:** Standardize project documentation in `docs/`, execute test cases, resolve open GitHub issues, and prepare the final presentation.
* **Key Deliverables:**
  * `docs/UML_Diagrams.md`
  * `docs/Architecture_Diagram.md`
  * `docs/SRS.md`
  * `docs/System_Design.md`
  * `docs/Test_Plan.md`
  * `docs/Sprint_Plan_and_Risks.md`
  * Updated `README.md` and 10-minute group presentation script.
* **Definition of Done:** All documentation files are committed on `main`, test cases are executed and logged, and the team is ready for final review/demo.

---

## 3. Suggested Group Role & Task Allocation
Adapt these role assignments to your team members:

| Role / Member | Primary Focus Areas | Key Artifacts |
| :--- | :--- | :--- |
| **Team Lead & Documentation Owner** | Repository coordination, requirements, system architecture & design docs, sprint/risk tracking | `docs/UML_Diagrams.md`, `docs/Architecture_Diagram.md`, `docs/SRS.md`, `docs/System_Design.md`, `docs/Sprint_Plan_and_Risks.md` |
| **Backend & Database Developer** | `index.php` request routing, MySQL `orders` schema, prepared statements, CRUD & status filter logic | `index.php`, SQL schema & queries |
| **Frontend & UI Developer** | Order form layout, status filter controls, recent orders table/list, status badges & feedback messages | HTML/CSS/JS views in `index.php` |
| **QA & Presentation Lead** | Executing test cases (`TC-01` to `TC-08`), logging test outcomes, `README.md` polish, live demo & presentation script | `docs/Test_Plan.md`, `README.md`, presentation script |

---

## 4. Risk Register

| Risk ID | Risk Description | Likelihood | Impact | Mitigation & Contingency Plan | Owner |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **R-01** | **XAMPP / MySQL Service or Port Issues:** Apache or MySQL fails to start or uses a different port on a team member's machine. | Medium | High | Document exact XAMPP (`htdocs/CANTEEN`) setup steps in `README.md` and verify both services before demos/testing. | Backend / QA |
| **R-02** | **Invalid or Malformed Form Inputs:** Empty fields, non-positive quantities, or special characters cause errors or display issues. | Medium | Medium | Validate required fields and allowed statuses server-side in `index.php`; escape output with `htmlspecialchars()`. | Backend Dev |
| **R-03** | **SQL Injection or Broken Queries:** Unparameterized queries or mismatched column/status names cause query failures or security flaws. | Low | High | Use prepared statements (`PDO` / `mysqli`) and verify column/enum names against `docs/System_Design.md`. | Backend Dev |
| **R-04** | **Merge Conflicts or Out-of-Sync Docs on `main`:** Concurrent edits to `README.md`, `index.php`, or `docs/*` create conflicts or stale specs. | Medium | Medium | Pull latest `main` changes before editing, commit small focused updates, and cross-check docs against `index.php`. | Team Lead |
| **R-05** | **Incomplete Testing Before Demo:** Edge cases (filtering, status reload persistence, deletion) are untested when presenting. | Medium | Medium | Run all test cases in `docs/Test_Plan.md` (`TC-01` to `TC-08`) ahead of time and keep sample test orders ready for a clean walkthrough. | QA Lead |
