<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Exceptions\Task\TaskNotFoundException;
use App\Domain\UseCase\Task\TaskRepositoryInterface;
use App\Models\TaskModel;

class TaskRepository implements TaskRepositoryInterface
{
    public function save(AbstractTask $task): AbstractTask
    {
        $model = TaskModel::create([
            'title' => $task->getTitle(),
            'description' => $task->getDescription(),
            'status' => $task->getStatus(),
            'user_id' => $task->getUserId(),
        ]);

        return $model->toDomain();
    }

    /**
     * @throws TaskNotFoundException
     */
    public function update(AbstractTask $task): void
    {
        /** @var TaskModel|null $model */
        $model = TaskModel::find($task->getId());

        if (!$model) {
            throw new TaskNotFoundException("Task with id {$task->getId()} not found");
        }

        $model->update([
            'title' => $task->getTitle(),
            'description' => $task->getDescription(),
            'status' => $task->getStatus(),
        ]);
    }

    public function findById(int $id): ?AbstractTask
    {
        $model = TaskModel::find($id);

        return $model ? $model->toDomain() : null;
    }

    public function delete(int $id): void
    {
        TaskModel::destroy($id);
    }

    public function findAll(int $userId): array
    {
        return TaskModel::query()
            ->where('user_id', $userId)
            ->get()
            ->map(fn(TaskModel $model) => $model->toDomain())
            ->all();
    }
}
