# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs# Campus Canteen Pre-Order System — Architecture & Deployment Diagram

```mermaid
flowchart TB
    subgraph Browser["Client Tier (Web Browser)"]
        Form["Order Form & Status Controls (HTML / CSS / JS)"]
        Views["Recent Orders & Filtered Views"]
    end

    subgraph XAMPP["Local Server Tier (XAMPP — htdocs/CANTEEN)"]
        Apache["Apache HTTP Server"]
        PHP["index.php (Request Router, Validation & Business Logic)"]
        MySQL[("MySQL Database (orders table)")]
    end

    subgraph GitHub["Repository & Documentation (GitHub)"]
        MainBranch["PriscillaAgyei914/campus-canteen-preorder (main)"]
        Docs["docs/UML_Diagrams.md & docs/Architecture_Diagram.md"]
    end

    Form -->|"HTTP POST (Submit Order, Update Status, Delete)"| Apache
    Views -->|"HTTP GET (View Recent / Filter by Status)"| Apache
    Apache --> PHP
    PHP -->|"SQL Queries (INSERT, SELECT, UPDATE, DELETE)"| MySQL
    MySQL -->|"Rows / Confirmation"| PHP
    PHP -->|"Rendered HTML Response"| Views
    PHP -.->|"Source Code & Docs"| MainBranch
    MainBranch --- Docs
