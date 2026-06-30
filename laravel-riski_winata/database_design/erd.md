# Entity Relationship Diagram (ERD) - Modul Produk

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamps created_at_updated_at
    }

    PRODUCTS {
        bigint id PK
        string name
        decimal price
        integer stock
        string category
        timestamps created_at_updated_at
    }