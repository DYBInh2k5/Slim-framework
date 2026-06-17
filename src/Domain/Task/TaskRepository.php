<?php

declare(strict_types=1);

namespace App\Domain\Task;

interface TaskRepository
{
    /**
     * @return Task[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Task;

    public function create(string $title, string $description, bool $completed): Task;

    public function update(int $id, string $title, string $description, bool $completed): ?Task;

    public function delete(int $id): bool;
}
