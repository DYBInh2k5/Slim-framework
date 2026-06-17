<?php

declare(strict_types=1);

namespace App\Application\Handlers;

use App\Domain\Task\TaskNotFoundException;
use App\Domain\Task\ValidationException;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpNotFoundException;
use Slim\Handlers\ErrorHandler;
use Throwable;

final class HttpErrorHandler extends ErrorHandler
{
    protected function respond(): \Psr\Http\Message\ResponseInterface
    {
        $exception = $this->exception;
        $statusCode = 500;
        $payload = [
            'error' => [
                'type' => 'SERVER_ERROR',
                'message' => 'An internal error has occurred.',
            ],
        ];

        if ($exception instanceof ValidationException) {
            $statusCode = 422;
            $payload['error'] = [
                'type' => 'VALIDATION_ERROR',
                'message' => $exception->getMessage(),
                'details' => $exception->getErrors(),
            ];
        } elseif ($exception instanceof TaskNotFoundException) {
            $statusCode = 404;
            $payload['error'] = [
                'type' => 'NOT_FOUND',
                'message' => $exception->getMessage(),
            ];
        } elseif ($exception instanceof HttpNotFoundException) {
            $statusCode = 404;
            $payload['error'] = [
                'type' => 'NOT_FOUND',
                'message' => 'Resource not found.',
            ];
        } elseif ($exception instanceof HttpMethodNotAllowedException) {
            $statusCode = 405;
            $payload['error'] = [
                'type' => 'METHOD_NOT_ALLOWED',
                'message' => 'Method not allowed.',
            ];
        } elseif ($exception instanceof Throwable && $this->displayErrorDetails) {
            $payload['error']['message'] = $exception->getMessage();
        }

        $response = $this->responseFactory->createResponse($statusCode);
        $response->getBody()->write((string) json_encode($payload, JSON_PRETTY_PRINT));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
