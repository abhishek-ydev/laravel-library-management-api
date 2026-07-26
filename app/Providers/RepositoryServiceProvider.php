<?php

namespace App\Providers;

use App\Repositories\BookRepository;
use App\Repositories\BorrowRepository;
use App\Repositories\Contracts\BookRepositoryInterface;
use App\Repositories\Contracts\BorrowRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * Binds repository interfaces to their Eloquent implementations.
     * This enables dependency injection and makes the data layer swappable
     * (e.g., for testing or switching to a different ORM).
     */
    public function register(): void
    {
        $this->app->bind(
            BookRepositoryInterface::class,
            BookRepository::class
        );

        $this->app->bind(
            BorrowRepositoryInterface::class,
            BorrowRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
