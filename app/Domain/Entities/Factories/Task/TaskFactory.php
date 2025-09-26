<?php

namespace App\Domain\Entities\Factories\Task;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\TaskStatus;

abstract class TaskFactory
{
    abstract public static function create(string $title, string $description, TaskStatus $taskStatus, int $userId): AbstractTask;
    abstract public static function reconstitute(int $id, string $title, string $description, TaskStatus $taskStatus, int $userId): AbstractTask;
}
