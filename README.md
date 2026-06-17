# Slim Task API

A small but production-shaped REST API built with [Slim 4](https://www.slimframework.com/). It manages a list of **tasks** (CRUD) backed by SQLite, with dependency injection (PHP-DI), JSON request parsing, validation, and structured JSON error responses.

## Features

- Slim 4 routing with grouped routes
- PHP-DI container for dependency injection
- SQLite persistence (auto-creates the database and schema on first run)
- Repository pattern (`TaskRepository` interface + `SqliteTaskRepository`)
- JSON body parsing middleware
- Centralized JSON error handling (validation, not found, method not allowed)
- PHPUnit test suite

## Requirements

- PHP 8.1+
- Composer
- PHP extensions: `pdo`, `pdo_sqlite`

## Setup

```bash
composer install
cp .env.example .env   # optional, sensible defaults are used otherwise
```

## Run

```bash
composer start
# or
php -S localhost:8080 -t public
```

The API is then available at `http://localhost:8080`.

## API

| Method | Path           | Description           |
| ------ | -------------- | --------------------- |
| GET    | `/`            | API info              |
| GET    | `/health`      | Health check          |
| GET    | `/tasks`       | List all tasks        |
| POST   | `/tasks`       | Create a task         |
| GET    | `/tasks/{id}`  | Get a single task     |
| PUT    | `/tasks/{id}`  | Update a task         |
| DELETE | `/tasks/{id}`  | Delete a task         |

### Task shape

```json
{
  "id": 1,
  "title": "Buy milk",
  "description": "From the store",
  "completed": false,
  "created_at": "2024-01-01 12:00:00",
  "updated_at": "2024-01-01 12:00:00"
}
```

### Examples

```bash
# Create
curl -X POST http://localhost:8080/tasks \
  -H 'Content-Type: application/json' \
  -d '{"title":"Buy milk","description":"From the store"}'

# List
curl http://localhost:8080/tasks

# Get one
curl http://localhost:8080/tasks/1

# Update
curl -X PUT http://localhost:8080/tasks/1 \
  -H 'Content-Type: application/json' \
  -d '{"title":"Buy milk","description":"2 liters","completed":true}'

# Delete
curl -X DELETE http://localhost:8080/tasks/1
```

### Error responses

Errors are returned as JSON, e.g. a validation error (HTTP 422):

```json
{
  "error": {
    "type": "VALIDATION_ERROR",
    "message": "Validation failed.",
    "details": { "title": "Title is required and cannot be empty." }
  }
}
```

## Tests

```bash
composer test
```

## Project structure

```
public/index.php                     # Front controller
config/                              # settings, DI, middleware, routes
src/Domain/Task/                     # Entity, repository interface, exceptions
src/Infrastructure/Persistence/      # SQLite database + repository implementation
src/Application/Handlers/            # Controller + error handler
src/Application/Middleware/          # JSON body parser middleware
tests/                              # PHPUnit tests
```
