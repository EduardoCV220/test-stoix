<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use \App\Domain\Repositories\UserRepositoryInterface;
use \App\Infraestructure\Repositories\EloquentUserRepository;
use \App\Infraestructure\Repositories\EloquentTasksRepository;
use \App\Domain\Repositories\TaskRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, EloquentTasksRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
