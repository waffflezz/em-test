<?php

namespace App\Domain\Services\Auth;

use App\Domain\Dto\Policy\TaskIdDto;

interface AuthorizeServiceInterface
{
    public function authorizeTaskMember(TaskIdDto $taskIdDto): void;
}
