<?php

namespace App\Infraestructure\Repositories;

use App\Domain\Repositories\TaskRepositoryInterface;
use App\Domain\Entities\Task;
use App\Models\Tasks as EloquentTasksModel;

class EloquentTasksRepository implements TaskRepositoryInterface
{
    public function findById(int $id): ?Task
    {
        $userModel = EloquentTasksModel::find($id);

        return $userModel ? $this->toDomain($userModel) : null;
    }

    public function findAll(): array
    {
        $models = EloquentTasksModel::all();
        return $models->map(fn($model) => $this->toDomain($model))->toArray();
    }

    public function save(Task $task): void
    {

        $eloquent = EloquentTasksModel::create(
            [
                'title' => $task->getTitle(),
                'description' => $task->getDescription(),
                'is_completed' => $task->isCompleted(),
            ]
        );


        $task->setId($eloquent->id);
    }



    public function update(Task $task): void
    {
        $eloquent = EloquentTasksModel::find($task->getId());
        if ($eloquent) {
            $eloquent->title = $task->getTitle();
            $eloquent->description = $task->getDescription();
            $eloquent->is_completed = $task->isCompleted();
            $eloquent->save();
        }
    }
    public function delete(int $id): void
    {
        $eloquent = EloquentTasksModel::find($id);
        if ($eloquent) {
            $eloquent->delete();
        }
    }

    private function toDomain(EloquentTasksModel $model): Task
    {
        return Task::create(
            id: $model->id,
            title: $model->title,
            description: $model->description,
            isCompleted: $model->is_completed
        );
    }
}
