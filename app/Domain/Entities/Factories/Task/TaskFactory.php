<?php

namespace App\Domain\Entities\Factories\Task;

use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\TaskStatus;

abstract class TaskFactory
{
    abstract public function create(string $title, string $description, TaskStatus $taskStatus): AbstractTask;
}
