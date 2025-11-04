<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(
            \App\Repositories\Interfaces\BranchRepositoryInterface::class,
            \App\Repositories\BranchRepository::class
        );

        // Service bindings
        $this->app->bind(
            \App\Services\Interfaces\BranchServiceInterface::class,
            \App\Services\BranchService::class
        );

        

        /// Product bağımlılık eşleştirmesi
        $this->app->bind(
            \App\Repositories\Interfaces\ProductRepositoryInterface::class,
            \App\Repositories\ProductRepository::class
        );

        $this->app->bind(
            \App\Services\Interfaces\ProductServiceInterface::class,
            \App\Services\ProductService::class
        );
        // Stock module bindings
        $this->app->bind(
            \App\Repositories\Interfaces\StockRepositoryInterface::class,
            \App\Repositories\StockRepository::class
        );

        $this->app->bind(
            \App\Services\Interfaces\StockServiceInterface::class,
            \App\Services\StockService::class
        );
        
        // StockTransfer Module Bindings
        $this->app->bind(
            \App\Repositories\Interfaces\StockTransferRepositoryInterface::class,
            \App\Repositories\StockTransferRepository::class
        );

        $this->app->bind(
            \App\Services\Interfaces\StockTransferServiceInterface::class,
            \App\Services\StockTransferService::class
        );

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
