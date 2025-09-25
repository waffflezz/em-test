<?php

namespace App\Domain\UseCase\Task;

use App\Domain\Entities\Task\Task;
use App\Domain\Entities\Task\TaskStatus;

interface TaskUseCaseInterface
{
    public function create(string $title, ?string $description, ?TaskStatus $taskStatus): Task;
    public function get(int $id): Task;
    public function update(int $id, string $title, ?string $description, ?TaskStatus $taskStatus): Task;
    public function delete(int $id): Task;
}
