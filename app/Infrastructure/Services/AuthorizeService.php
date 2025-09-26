<?php

namespace App\Infrastructure\Services;

use App\Domain\Dto\Policy\TaskIdDto;
use App\Domain\Services\Auth\AuthorizeServiceInterface;
use Illuminate\Support\Facades\Gate;

class AuthorizeService implements AuthorizeServiceInterface
{

    public function authorizeTaskMember(TaskIdDto $taskIdDto): void
    {
        Gate::authorize('taskMember', $taskIdDto);
    }
}
