<?php

namespace App\Domain\Services;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;

class TaskService
{
    private TaskRepositoryInterface $task;

    public function __construct(TaskRepositoryInterface $task)
    {
        $this->task = $task;
    }

    public function createTask(string $title, ?string $description, bool $isCompleted): Task
    {

        try {
            $task = Task::create(
                id: null,
                title: $title,
                description: $description,
                isCompleted: $isCompleted
            );

            $this->task->save($task);

            return $task;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function updateTask(int $id, string $title, ?string $description, bool $isCompleted): bool
    {

        $task = $this->task->findById($id);

        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        $updatedTask = Task::create(
            id: $task->getId(),
            title: $title,
            description: $description,
            isCompleted: $isCompleted
        );

        $this->task->update($updatedTask);

        return true;
    }

    public function setTaskCompleted(int $id): bool
    {

        $task = $this->task->findById($id);

        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        $task->markAsCompleted();
        $this->task->update($task);

        return true;
    }


    public function deleteTask(int $id): bool
    {
        $task = $this->task->findById($id);

        if (!$task) {
            throw new \Exception('Tarefa não encontrada');
        }

        $this->task->delete($id);

        return true;
    }

    public function listAllTasks(): array
    {
        return $this->task->findAll();
    }

    public function getTaskById(int $id): ?Task
    {
        return $this->task->findById($id);
    }
}
