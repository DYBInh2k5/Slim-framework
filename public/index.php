<?php

declare(strict_types=1);

use App\Application\Handlers\HttpErrorHandler;
use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

if (file_exists(__DIR__ . '/../.env')) {
    Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->load();
}

$containerBuilder = new ContainerBuilder();
(require __DIR__ . '/../config/dependencies.php')($containerBuilder);
$container = $containerBuilder->build();

AppFactory::setContainer($container);
$app = $container->get(\Slim\App::class);

(require __DIR__ . '/../config/middleware.php')($app);
(require __DIR__ . '/../config/routes.php')($app);

$errorMiddleware = $app->addErrorMiddleware(
    (bool) ($_ENV['DISPLAY_ERROR_DETAILS'] ?? false),
    true,
    true
);
$errorMiddleware->setDefaultErrorHandler(
    new HttpErrorHandler($app->getCallableResolver(), $app->getResponseFactory())
);

$app->run();
