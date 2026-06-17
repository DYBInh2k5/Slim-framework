<?php

declare(strict_types=1);

use App\Domain\Task\TaskRepository;
use App\Infrastructure\Persistence\Database;
use App\Infrastructure\Persistence\SqliteTaskRepository;
use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;
use Slim\App;
use Slim\Factory\AppFactory;

use function DI\autowire;
use function DI\factory;

return function (ContainerBuilder $containerBuilder): void {
    $settings = require __DIR__ . '/settings.php';

    $containerBuilder->addDefinitions([
        'settings' => $settings,

        App::class => factory(function (ContainerInterface $c): App {
            AppFactory::setContainer($c);
            return AppFactory::create();
        }),

        Database::class => factory(function (ContainerInterface $c): Database {
            $settings = $c->get('settings');
            return new Database($settings['database']['path']);
        }),

        PDO::class => factory(function (ContainerInterface $c): PDO {
            return $c->get(Database::class)->getConnection();
        }),

        TaskRepository::class => autowire(SqliteTaskRepository::class),
    ]);
};
