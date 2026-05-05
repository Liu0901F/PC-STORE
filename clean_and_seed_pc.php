<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Làm sạch và nạp dữ liệu PC Gaming
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
DB::table('products')->truncate();
DB::table('categories')->truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$categories = [
    ['name' => 'CPU - Bộ vi xử lý', 'slug' => 'cpu-bo-vi-xu-ly', 'status' => 1],
    ['name' => 'VGA - Card màn hình', 'slug' => 'vga-card-man-hinh', 'status' => 1],
    ['name' => 'RAM - Bộ nhớ trong', 'slug' => 'ram-bo-nho-trong', 'status' => 1],
    ['name' => 'Mainboard - Bo mạch chủ', 'slug' => 'main-bo-mach-chu', 'status' => 1],
];

foreach ($categories as $cat) {
    $catId = DB::table('categories')->insertGetId($cat);
    for ($i = 1; $i <= 4; $i++) {
        DB::table('products')->insert([
            'category_id' => $catId,
            'name' => $cat['name'] . ' Pro Series ' . $i,
            'slug' => Str::slug($cat['name'] . ' pro series ' . $i),
            'price' => rand(3000000, 45000000),
            'promo_price' => rand(0, 1) ? rand(2000000, 25000000) : 0,
            'image' => 'pc_sample.jpg',
            'status' => 1,
            'hot' => 1,
            'description' => 'Sản phẩm linh kiện máy tính cao cấp cho hiệu năng vượt trội.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

echo "Database cleaned and seeded with PC Gaming products successfully!\n";
