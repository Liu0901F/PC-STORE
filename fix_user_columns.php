<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

if (Schema::hasTable('users')) {
    Schema::table('users', function (Blueprint $table) {
        // Thêm cột name nếu chưa có
        if (!Schema::hasColumn('users', 'name')) {
            $table->string('name')->nullable()->after('id');
        }
    });

    // Đồng bộ dữ liệu từ full_name sang name
    DB::statement("UPDATE users SET name = full_name WHERE name IS NULL OR name = ''");
    echo "Synchronized 'full_name' to 'name' in 'users' table.\n";
}
