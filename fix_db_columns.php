<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

if (Schema::hasTable('products')) {
    Schema::table('products', function (Blueprint $table) {
        // Thêm cột slug nếu chưa có (Dự án mới dùng slug để làm link)
        if (!Schema::hasColumn('products', 'slug')) {
            $table->string('slug')->nullable()->after('name');
        }
        if (!Schema::hasColumn('products', 'price')) {
            $table->double('price')->default(0)->after('unit_price');
        }
        if (!Schema::hasColumn('products', 'promo_price')) {
            $table->double('promo_price')->default(0);
        }
        if (!Schema::hasColumn('products', 'status')) {
            $table->tinyInteger('status')->default(1);
        }
        if (!Schema::hasColumn('products', 'hot')) {
            $table->tinyInteger('hot')->default(0);
        }
    });

    // Đồng bộ dữ liệu và tạo Slug từ Tên sản phẩm
    $products = DB::table('products')->get();
    foreach ($products as $p) {
        $slug = Str::slug($p->name);
        DB::table('products')->where('id', $p->id)->update([
            'slug' => $slug,
            'price' => $p->price == 0 ? $p->unit_price : $p->price,
            'promo_price' => $p->promo_price == 0 ? $p->promotion_price : $p->promo_price
        ]);
    }
}

// Đảm bảo bảng categories cũng tương thích
if (Schema::hasTable('categories')) {
    if (!Schema::hasColumn('categories', 'slug')) {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });
    }
    $cats = DB::table('categories')->get();
    foreach ($cats as $c) {
        DB::table('categories')->where('id', $c->id)->update(['slug' => Str::slug($c->name)]);
    }
}

echo "All systems integrated. Database is now fully compatible with both projects.\n";
