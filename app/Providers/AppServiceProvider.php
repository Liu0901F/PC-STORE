<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use App\Models\ProductType;
use Illuminate\Support\Facades\View;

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

        // Chia sẻ dữ liệu loại sản phẩm cho toàn bộ View
        View::composer('*', function ($view) {
            $type_product_header = ProductType::all();
            $view->with('type_product_header', $type_product_header);
        });
    }
}
