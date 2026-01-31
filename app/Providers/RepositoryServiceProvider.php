<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ActivityLogRepository;
use App\Repositories\Contracts\ActivityLogRepositoryContract;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register repository bindings.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            ActivityLogRepositoryContract::class,
            ActivityLogRepository::class
        );
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
