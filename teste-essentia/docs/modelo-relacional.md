# Modelo relacional

O sistema possui uma entidade principal: clientes.

## customers

| Campo | Tipo | Restricoes |
| --- | --- | --- |
| id | BIGINT UNSIGNED | PK, auto incremento |
| name | VARCHAR(255) | obrigatorio |
| email | VARCHAR(255) | obrigatorio, unico |
| phone | VARCHAR(30) | obrigatorio |
| photo | VARCHAR(255) | obrigatorio |
| created_at | TIMESTAMP | gerenciado pelo Laravel |
| updated_at | TIMESTAMP | gerenciado pelo Laravel |

```mermaid
erDiagram
    CUSTOMERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        varchar photo
        timestamp created_at
        timestamp updated_at
    }
```
