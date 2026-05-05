<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

try {
    if (!Schema::hasTable('order_details')) {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->double('price');
            $table->timestamps();
        });
        echo "Thành công: Đã tạo bảng order_details!";
    } else {
        echo "Bảng order_details đã tồn tại rồi.";
    }
} catch (\Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
