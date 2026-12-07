# Campus Canteen Pre-Order System — UML Diagrams

## 1. Use Case Diagram

```mermaid
flowchart LR
    Student(["Student / Customer"])
    Staff(["Canteen Staff"])

    subgraph System["Campus Canteen Pre-Order System"]
        UC1["Submit Pre-Order"]
        UC2["View Recent Orders"]
        UC3["Filter Orders by Status"]
        UC4["Update Order Status"]
        UC5["Delete Order"]
    end

    Student --> UC1
    Student --> UC2
    Student --> UC3

    Staff --> UC2
    Staff --> UC3
    Staff --> UC4
    Staff --> UC5

    UC1 -.->|"<<includes>>"| UC2
