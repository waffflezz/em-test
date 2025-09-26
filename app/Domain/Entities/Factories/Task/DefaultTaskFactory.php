<?php

namespace App\Domain\Entities\Factories\Task;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\Task;
use App\Domain\Entities\Task\TaskStatus;

class DefaultTaskFactory extends TaskFactory
{
    public static function create(string $title, ?string $description, ?TaskStatus $taskStatus, int $userId): AbstractTask
    {
        return new Task(
            null,
            $title,
            $description ?? null,
            $taskStatus ?? TaskStatus::Todo,
            $userId,
        );
    }

    public static function reconstitute(int $id, string $title, ?string $description, ?TaskStatus $taskStatus, int $userId): AbstractTask
    {
        return new Task(
            $id,
            $title,
            $description ?? null,
            $taskStatus ?? TaskStatus::Todo,
            $userId,
        );
    }
}
