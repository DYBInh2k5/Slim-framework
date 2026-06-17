<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use PDO;

final class Database
{
    private PDO $connection;

    public function __construct(string $path)
    {
        $isMemory = $path === ':memory:';

        if (!$isMemory) {
            $directory = dirname($path);
            if (!is_dir($directory)) {
                mkdir($directory, 0o775, true);
            }
        }

        $this->connection = new PDO('sqlite:' . $path);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $this->migrate();
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function migrate(): void
    {
        $this->connection->exec(
            'CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT NOT NULL DEFAULT \'\',
                completed INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
                updated_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
            )'
        );
    }
}
