<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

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
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();

        // Chia sẻ danh mục sản phẩm PC Store cho toàn bộ View
        View::composer('*', function ($view) {
            if (Schema::hasTable('categories')) {
                $categories = Category::where('status', 1)->get();
                $view->with('pc_categories', $categories);
            }
        });
    }
}
