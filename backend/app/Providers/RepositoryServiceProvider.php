<?php

namespace App\Providers;

use App\Repositories\AuthRepository;
use App\Repositories\AuthRepositoryInterface;
use App\Repositories\CategoryRepository;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\MoleculeRepository;
use App\Repositories\MoleculeRepositoryInterface;
use App\Repositories\ProductDraftRepository;
use App\Repositories\ProductDraftRepositoryInterface;
use App\Repositories\ProductPublishRepository;
use App\Repositories\ProductPublishRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class
        );

        $this->app->bind(
            MoleculeRepositoryInterface::class,
            MoleculeRepository::class
        );
        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
        );
        $this->app->bind(
            ProductDraftRepositoryInterface::class,
            ProductDraftRepository::class
        );
        $this->app->bind(
            ProductPublishRepositoryInterface::class,
            ProductPublishRepository::class
        );

    }

    public function boot(): void
    {
        //
    }
}
