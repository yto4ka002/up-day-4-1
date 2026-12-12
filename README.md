# Учусь.РФ

## ER-диаграмма

```mermaid
erDiagram
    users ||--o{ enrollments : submits
    users {
        bigint id PK
        string login UK
        string name
        string phone
        string email UK
        string password
        boolean is_admin
    }
    enrollments {
        bigint id PK
        bigint user_id FK
        string course
        date starts_on
        string payment
        string status
        text review "необязательный"
    }
```

