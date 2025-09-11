<?php
namespace App\Providers;

use App\Repositories\BoxItemRepository;
use App\Repositories\BoxRepository;
use App\Repositories\BoxSizeRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind interfaces to implementations
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);

        // Bind repositories directly
        $this->app->bind(BoxRepository::class);
        $this->app->bind(BoxItemRepository::class);
        $this->app->bind(BoxSizeRepository::class);
        $this->app->bind(OrderRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
