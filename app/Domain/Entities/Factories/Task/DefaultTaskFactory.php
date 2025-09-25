<?php

namespace App\Domain\Entities\Factories\Task;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\Task;
use App\Domain\Entities\Task\TaskStatus;

class DefaultTaskFactory extends TaskFactory
{

    public function create(string $title, ?string $description, ?TaskStatus $taskStatus): AbstractTask
    {
        return new Task(
            null,
            $title,
            $description ?? null,
            $taskStatus ?? TaskStatus::Todo,
        );
    }
}
