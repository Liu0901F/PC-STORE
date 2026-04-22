<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class PCStoreSeeder extends Seeder
{
    public function run()
    {
        // 1. Tạo Danh Mục
        $cat1 = Category::create(['name' => 'Laptop Gaming', 'slug' => 'laptop-gaming', 'status' => 1]);
        $cat2 = Category::create(['name' => 'Card Màn Hình (VGA)', 'slug' => 'vga-card-man-hinh', 'status' => 1]);
        $cat3 = Category::create(['name' => 'CPU - Bộ Vi Xử Lý', 'slug' => 'cpu-bo-vi-xu-ly', 'status' => 1]);
        $cat4 = Category::create(['name' => 'Màn Hình Máy Tính', 'slug' => 'man-hinh-may-tinh', 'status' => 1]);

        // 2. Tạo Sản phẩm cho Laptop
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Laptop MSI Cyborg 15 A12VE-240VN (i7-12650H/RTX 4050)',
            'slug' => Str::slug('Laptop MSI Cyborg 15 A12VE-240VN'),
            'description' => 'Laptop Gaming hiệu năng cao với card đồ họa RTX 4050 mới nhất.',
            'content' => 'Chi tiết kỹ thuật: CPU i7-12650H, RAM 16GB, SSD 512GB, Screen 15.6 inch 144Hz.',
            'price' => 24990000,
            'promo_price' => 21990000,
            'status' => 1,
            'hot' => 1
        ]);

        // 3. Tạo Sản phẩm cho VGA
        Product::create([
            'category_id' => $cat2->id,
            'name' => 'ASUS ROG Strix GeForce RTX 4090 OC Edition 24GB',
            'slug' => Str::slug('ASUS ROG Strix GeForce RTX 4090 OC'),
            'description' => 'Card đồ họa mạnh nhất thế giới thời điểm hiện tại.',
            'content' => 'Kiến trúc Ada Lovelace, DLSS 3, tản nhiệt 3 quạt cực mát.',
            'price' => 59900000,
            'promo_price' => 55000000,
            'status' => 1,
            'hot' => 1
        ]);

        // 4. Tạo Sản phẩm cho CPU
        Product::create([
            'category_id' => $cat3->id,
            'name' => 'Intel Core i9-14900K (Up to 6.0GHz, 24 Nhân 32 Luồng)',
            'slug' => Str::slug('Intel Core i9 14900K'),
            'description' => 'Vi xử lý hàng đầu cho game thủ và nhà sáng tạo nội dung.',
            'price' => 15500000,
            'status' => 1,
            'hot' => 0
        ]);

        // 4. Tạo Sản phẩm cho CPU... (giữ nguyên)

        // 5. Tạo tài khoản Admin & Khách mẫu
        \App\Models\User::create([
            'name' => 'Quản Trị Viên',
            'email' => 'admin@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123456'),
            'role' => 1 // ADMIN
        ]);

        \App\Models\User::create([
            'name' => 'Khách Hàng Test',
            'email' => 'khach@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123456'),
            'role' => 0 // CUSTOMER
        ]);
    }
}
