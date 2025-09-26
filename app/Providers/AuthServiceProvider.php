<?php

namespace App\Providers;

use App\Domain\Dto\Policy\TaskIdDto;
use App\Models\UserModel;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('taskMember', function (UserModel $user, TaskIdDto $taskIdDto) {
            return $user->tasks->contains($taskIdDto->id);
        });
    }
}
