# CAT Reloaded Tasks

A collection of three programming assignments covering a Laravel REST API, array deduplication, and a SQL join. Each task can be used independently.

## Project structure

```text
Task-Manager-Api/                    Laravel task management API
Task 2 PS/
  Duplicated.cpp                     C++ array deduplication
  Duplicated.js                      JavaScript array deduplication
Task 3 SQL/
  customers_orders_query.sql         Customer and order join
```

## Task 1 — Task Manager API

A Laravel API backed by MySQL. It creates, lists, filters, updates the status of, and deletes tasks.

### Requirements

- PHP 8.3 or newer, compatible with the installed Composer dependencies
- Composer
- MySQL


### Endpoints

| Method | Path | Purpose | Success |
| --- | --- | --- | --- |
| POST | `/tasks` | Create a task | 201 |
| GET | `/tasks` | List tasks, newest ID first | 200 |
| GET | `/tasks?status=completed` | Filter by status | 200 |
| PATCH | `/tasks/{task}` | Update task status | 200 |
| DELETE | `/tasks/{task}` | Delete a task | 204 |


## Task 2 — Remove Duplicate Array Values

Both implementations preserve the first occurrence of each value.

### C++
```text
Task 2 PS/
  Duplicated.cpp                     C++ array deduplication
```
### JavaScript
```text
Task 2 PS/
  Duplicated.js                      JavaScript array deduplication
```


## Task 3 — Customers and Orders SQL Query

`Task 3 SQL/customers_orders_query.sql` uses an inner join on `customer_id` to return each matching order's ID, total, and customer name.
