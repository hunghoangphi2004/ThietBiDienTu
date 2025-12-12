<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ProductCategory;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share layoutProductsCategory cho tất cả views
        View::composer('*', function ($view) {
            $layoutProductsCategory = ProductCategory::where('deleted', false)
                ->where('status', 'active')
                ->whereNull('parent_id')
                ->with('children')
                ->orderBy('position', 'asc')
                ->get();

            $view->with('layoutProductsCategory', $layoutProductsCategory);
        });
    }
}