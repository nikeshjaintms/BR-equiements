<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Products;
use App\Models\ClientCategory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer(['*'], function ($view) {
            $products = Products::get();
            $clientCategories = ClientCategory::get();
            $view->with(['products' => $products, 'clientCategories' => $clientCategories]);
        });
    }
}
