<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Products;
use App\Models\ClientCategory;
use App\Models\Brochure;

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
            $request = app()->bound('request') ? request() : null;
            if ($request && $request->attributes->has('_shared_layout_data')) {
                $view->with($request->attributes->get('_shared_layout_data'));
                return;
            }

            $products = Products::get();
            $clientCategories = ClientCategory::get();
            $brochureUrl = null;
            $activeBrochure = null;

            try {
                if (Schema::hasTable('brochures')) {
                    $activeBrochure = Brochure::where('is_active', true)->latest()->first();
                    if ($activeBrochure && !empty($activeBrochure->file) && file_exists(public_path('brochures/' . $activeBrochure->file))) {
                        $brochureUrl = route('brochure');
                    }
                }
            } catch (\Throwable $e) {
                $activeBrochure = null;
                $brochureUrl = null;
            }

            $shared = [
                'products' => $products,
                'clientCategories' => $clientCategories,
                'activeBrochure' => $activeBrochure,
                'brochureUrl' => $brochureUrl,
            ];

            if ($request) {
                $request->attributes->set('_shared_layout_data', $shared);
            }

            $view->with($shared);
        });
    }
}
