<?php

namespace App\Domain\Entities\Task;

enum TaskStatus
{
    case Todo;
    case InProgress;
    case Done;
}
