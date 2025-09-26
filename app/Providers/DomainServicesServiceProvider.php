<?php

namespace App\Providers;

use App\Domain\Services\Auth\AuthorizeServiceInterface;
use App\Domain\Services\Utils\Hasher\HasherInterface;
use App\Infrastructure\Services\AuthorizeService;
use App\Infrastructure\Services\LaravelHasher;
use Illuminate\Support\ServiceProvider;

class DomainServicesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HasherInterface::class, LaravelHasher::class);
        $this->app->bind(AuthorizeServiceInterface::class, AuthorizeService::class);
    }
}
