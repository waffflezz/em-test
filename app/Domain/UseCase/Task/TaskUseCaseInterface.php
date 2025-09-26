<?php

namespace App\Domain\UseCase\Task;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\TaskStatus;

interface TaskUseCaseInterface
{
    /**
     * @return AbstractTask[]
     */
    public function getAll(int $userId): array;
    public function create(int $userId, string $title, ?string $description, ?TaskStatus $taskStatus): AbstractTask;
    public function get(int $id): AbstractTask;
    public function update(int $id, string $title, ?string $description, ?TaskStatus $taskStatus): AbstractTask;
    public function delete(int $id): AbstractTask;
}
