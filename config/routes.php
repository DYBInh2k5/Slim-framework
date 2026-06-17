<?php

declare(strict_types=1);

use App\Application\Handlers\TaskController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app): void {
    $app->get('/', function (Request $request, Response $response): Response {
        $payload = [
            'name' => 'Slim Task API',
            'version' => '1.0.0',
            'endpoints' => [
                'GET    /health',
                'GET    /tasks',
                'POST   /tasks',
                'GET    /tasks/{id}',
                'PUT    /tasks/{id}',
                'DELETE /tasks/{id}',
            ],
        ];
        $response->getBody()->write((string) json_encode($payload, JSON_PRETTY_PRINT));
        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->get('/health', function (Request $request, Response $response): Response {
        $response->getBody()->write((string) json_encode(['status' => 'ok']));
        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->group('/tasks', function (RouteCollectorProxy $group): void {
        $group->get('', [TaskController::class, 'index']);
        $group->post('', [TaskController::class, 'create']);
        $group->get('/{id}', [TaskController::class, 'show']);
        $group->put('/{id}', [TaskController::class, 'update']);
        $group->delete('/{id}', [TaskController::class, 'delete']);
    });
};
