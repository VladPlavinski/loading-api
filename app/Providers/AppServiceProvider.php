<?php

namespace App\Providers;

use App\Models\Income;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Stock;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->alias(Order::class, 'order');
        $this->app->alias(Sale::class, 'sale');
        $this->app->alias(Income::class, 'income');
        $this->app->alias(Stock::class, 'stock');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
