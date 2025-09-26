<?php

namespace App\Domain\UseCase\Task;

use App\Domain\Entities\Task\AbstractTask;

interface TaskRepositoryInterface
{
    public function save(AbstractTask $task): AbstractTask;

    public function update(AbstractTask $task): void;

    public function findById(int $id): ?AbstractTask;

    public function delete(int $id): void;

    /**
     * @return AbstractTask[]
     */
    public function findAll(int $userId): array;
}
