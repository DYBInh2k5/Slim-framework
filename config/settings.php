<?php

declare(strict_types=1);

return [
    'displayErrorDetails' => (bool) ($_ENV['DISPLAY_ERROR_DETAILS'] ?? true),
    'database' => [
        'path' => $_ENV['DATABASE_PATH'] ?? __DIR__ . '/../var/database.sqlite',
    ],
];
