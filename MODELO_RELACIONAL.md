# Modelo Relacional

## Tabela: customers

| Campo | Tipo | Restricao |
| --- | --- | --- |
| id | BIGINT UNSIGNED | Chave primaria, auto incremento |
| name | VARCHAR(255) | Obrigatorio |
| email | VARCHAR(255) | Obrigatorio, unico |
| phone | VARCHAR(30) | Obrigatorio |
| photo | VARCHAR(255) | Obrigatorio |
| created_at | TIMESTAMP | Gerenciado pelo Laravel |
| updated_at | TIMESTAMP | Gerenciado pelo Laravel |

## Relacionamentos

Nesta versao do sistema existe apenas a entidade principal `customers`.

Nao ha relacionamentos entre tabelas.
