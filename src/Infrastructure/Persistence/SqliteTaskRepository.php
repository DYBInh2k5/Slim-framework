<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Task;
use App\Domain\Task\TaskRepository;
use PDO;

final class SqliteTaskRepository implements TaskRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT * FROM tasks ORDER BY id DESC');
        $rows = $statement->fetchAll();

        return array_map(fn (array $row): Task => $this->hydrate($row), $rows);
    }

    public function findById(int $id): ?Task
    {
        $statement = $this->pdo->prepare('SELECT * FROM tasks WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function create(string $title, string $description, bool $completed): Task
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO tasks (title, description, completed) VALUES (:title, :description, :completed)'
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'completed' => $completed ? 1 : 0,
        ]);

        $id = (int) $this->pdo->lastInsertId();

        /** @var Task $task */
        $task = $this->findById($id);

        return $task;
    }

    public function update(int $id, string $title, string $description, bool $completed): ?Task
    {
        if ($this->findById($id) === null) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'UPDATE tasks
             SET title = :title, description = :description, completed = :completed, updated_at = datetime(\'now\')
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'completed' => $completed ? 1 : 0,
        ]);

        return $this->findById($id);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): Task
    {
        return new Task(
            (int) $row['id'],
            (string) $row['title'],
            (string) $row['description'],
            (bool) $row['completed'],
            (string) $row['created_at'],
            (string) $row['updated_at'],
        );
    }
}
