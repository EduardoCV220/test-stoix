<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Task;

interface TaskRepositoryInterface
{
    public function findById(int $id): ?Task;

    public function save(Task $task): void;

    public function update(Task $task): void;

    public function delete(int $id): void;

    public function findAll(): array;
}
