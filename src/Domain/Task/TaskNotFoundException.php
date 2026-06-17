<?php

declare(strict_types=1);

namespace App\Domain\Task;

use RuntimeException;

final class TaskNotFoundException extends RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct(sprintf('Task with id %d was not found.', $id));
    }
}
