<?php

declare(strict_types=1);

namespace App\Application\Handlers;

use App\Domain\Task\TaskNotFoundException;
use App\Domain\Task\TaskRepository;
use App\Domain\Task\ValidationException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class TaskController
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function index(Request $request, Response $response): Response
    {
        return $this->json($response, $this->tasks->findAll());
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $task = $this->tasks->findById($id);

        if ($task === null) {
            throw new TaskNotFoundException($id);
        }

        return $this->json($response, $task);
    }

    public function create(Request $request, Response $response): Response
    {
        $data = (array) $request->getParsedBody();
        $this->validate($data, requireTitle: true);

        $task = $this->tasks->create(
            trim((string) ($data['title'] ?? '')),
            trim((string) ($data['description'] ?? '')),
            (bool) ($data['completed'] ?? false),
        );

        return $this->json($response, $task, 201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $existing = $this->tasks->findById($id);

        if ($existing === null) {
            throw new TaskNotFoundException($id);
        }

        $data = (array) $request->getParsedBody();
        $this->validate($data, requireTitle: true);

        $task = $this->tasks->update(
            $id,
            trim((string) ($data['title'] ?? '')),
            trim((string) ($data['description'] ?? '')),
            (bool) ($data['completed'] ?? false),
        );

        return $this->json($response, $task);
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        if (!$this->tasks->delete($id)) {
            throw new TaskNotFoundException($id);
        }

        return $response->withStatus(204);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function validate(array $data, bool $requireTitle): void
    {
        $errors = [];

        if ($requireTitle) {
            $title = trim((string) ($data['title'] ?? ''));
            if ($title === '') {
                $errors['title'] = 'Title is required and cannot be empty.';
            } elseif (mb_strlen($title) > 255) {
                $errors['title'] = 'Title must be at most 255 characters.';
            }
        }

        if (isset($data['completed']) && !is_bool($data['completed'])) {
            $errors['completed'] = 'Completed must be a boolean.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }

    private function json(Response $response, mixed $data, int $status = 200): Response
    {
        $response->getBody()->write((string) json_encode($data, JSON_PRETTY_PRINT));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
