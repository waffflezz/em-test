<?php

namespace App\Domain\Entities\Task;

enum TaskStatus: int
{
    case Todo = 0;
    case InProgress = 1;
    case Done = 2;
}
