<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\Services\TaskService;

class TaskController extends Controller
{
    private TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = $this->taskService->listAllTasks();

        return response()->json([
            'status' => 'Ok',
            'data' => $tasks
        ]);
    }

    public function store(Request $request)
    {
        $task = $this->taskService->createTask(
            title: $request['title'],
            description: $request['description'] ?? null,
            isCompleted: $request['isCompleted'] ?? false
        );

        return response()->json([
            'status' => 'Ok',
            'message' => 'Tarefa criada com sucesso',
            'data' => [
                'id' => $task->getId(),
                'title' => $task->getTitle(),
                'description' => $task->getDescription(),
                'isCompleted' => $task->isCompleted()
            ]
        ]);
    }

    public function update(Request $request, int $id)
    {
        $this->taskService->updateTask(
            id: $id,
            title: $request['title'],
            description: $request['description'] ?? null,
            isCompleted: $request['isCompleted'] ?? false
        );

        return response()->json([
            'status' => 'Ok',
            'message' => 'Tarefa Atualizada com sucesso'
        ]);
    }

    public function destroy(int $id)
    {
        $this->taskService->deleteTask($id);

        return response()->json([
            'status' => 'Ok',
            'message' => 'Tarefa deletada com sucesso'
        ]);
    }

    public function show(int $id)
    {
        $task = $this->taskService->getTaskById($id);

        return response()->json([
            'status' => 'Ok',
            'data' => $task
        ]);
    }

    public function markAsCompleted(int $id)
    {
        $this->taskService->setTaskCompleted($id);

        return response()->json([
            'status' => 'Ok',
            'message' => 'Tarefa marcada como completa com sucesso'
        ]);
    }
}
