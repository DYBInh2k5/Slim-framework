<?php

declare(strict_types=1);

namespace Tests;

use App\Infrastructure\Persistence\Database;
use App\Infrastructure\Persistence\SqliteTaskRepository;
use PHPUnit\Framework\TestCase;

final class SqliteTaskRepositoryTest extends TestCase
{
    private SqliteTaskRepository $repository;

    protected function setUp(): void
    {
        $database = new Database(':memory:');
        $this->repository = new SqliteTaskRepository($database->getConnection());
    }

    public function testCreateAndFindById(): void
    {
        $task = $this->repository->create('Buy milk', 'From the store', false);

        self::assertNotNull($task->getId());
        self::assertSame('Buy milk', $task->getTitle());
        self::assertSame('From the store', $task->getDescription());
        self::assertFalse($task->isCompleted());

        $found = $this->repository->findById((int) $task->getId());
        self::assertNotNull($found);
        self::assertSame('Buy milk', $found->getTitle());
    }

    public function testFindAllReturnsTasks(): void
    {
        $this->repository->create('Task A', '', false);
        $this->repository->create('Task B', '', true);

        $tasks = $this->repository->findAll();
        self::assertCount(2, $tasks);
    }

    public function testUpdateChangesFields(): void
    {
        $task = $this->repository->create('Old title', 'old', false);
        $updated = $this->repository->update((int) $task->getId(), 'New title', 'new', true);

        self::assertNotNull($updated);
        self::assertSame('New title', $updated->getTitle());
        self::assertSame('new', $updated->getDescription());
        self::assertTrue($updated->isCompleted());
    }

    public function testUpdateMissingReturnsNull(): void
    {
        self::assertNull($this->repository->update(999, 'x', 'y', false));
    }

    public function testDelete(): void
    {
        $task = $this->repository->create('To delete', '', false);

        self::assertTrue($this->repository->delete((int) $task->getId()));
        self::assertFalse($this->repository->delete((int) $task->getId()));
        self::assertNull($this->repository->findById((int) $task->getId()));
    }
}
