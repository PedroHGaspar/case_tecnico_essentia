# Customer System

Sistema simples de cadastro de clientes feito com Laravel, Blade, MySQL, migrations, Eloquent ORM e storage nativo para upload de fotos.

## Requisitos

- PHP 8.2 ou superior
- Composer
- MySQL
- Laravel 12.x

## Instalacao

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure o banco no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customer_system
DB_USERNAME=root
DB_PASSWORD=
```

Crie o banco informado em `DB_DATABASE` e execute:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Acesse:

```text
http://localhost:8000/customers
```

## Funcionalidades

- Listagem de clientes com miniatura da foto
- Cadastro de cliente com upload obrigatório de imagem
- Edicao de dados mantendo a foto atual quando nenhuma nova imagem for enviada
- Substituicao da foto antiga ao enviar uma nova imagem
- Exclusao do cliente removendo tambem a foto do storage

## Modelo relacional

O modelo esta documentado em `docs/modelo-relacional.md`.
