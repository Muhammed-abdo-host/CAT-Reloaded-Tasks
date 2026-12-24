# Task 1 Manager API

A small REST API for managing tasks, built with Laravel and MySQL.

## Requirements
- PHP 8.3+
- Composer
- MySQL

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create the databases and user:
```sql
CREATE DATABASE task_manager;
CREATE DATABASE task_manager_test;
CREATE USER 'task_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON task_manager.* TO 'task_user'@'localhost';
GRANT ALL PRIVILEGES ON task_manager_test.* TO 'task_user'@'localhost';
```

Set `DB_PASSWORD` in `.env`, then:
```bash
php artisan migrate
php artisan serve
```

## Endpoints
| Method | URL | Description | Success |
|---|---|---|---|
| POST | `/tasks` | Create a task | 201 |
| GET | `/tasks` | List tasks, newest first | 200 |
| GET | `/tasks?status=pending\|completed` | Filter by status | 200 |
| PATCH | `/tasks/{id}` | Update status | 200 |
| DELETE | `/tasks/{id}` | Delete a task | 204 |

## Fields
| Field | Rules |
|---|---|
| `title` | required, max 255 |
| `priority` | required: `low`, `medium`, `high` |
| `status` | `pending` (default) or `completed` |
| `description` | optional, max 5000 |
| `due_date` | optional, `Y-m-d`, today or later |

## Example
```bash
curl -X POST http://127.0.0.1:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Study Laravel","priority":"high"}'
```

Errors are returned as JSON: `422` for validation, `404` for missing tasks or routes.

## Design Decisions
- `PATCH /tasks/{id}` was added so a task can be marked as completed.
- `due_date` was added as an optional feature.
- Enums define the allowed values for status and priority.

## Possible Improvements
- Pagination
- Authentication

## Tests
```bash
php artisan test
```
