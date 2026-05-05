<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasTable('product_images')) {
    Schema::create('product_images', function (Blueprint $table) {
        $table->id();
        $table->bigInteger('product_id')->unsigned();
        $table->string('image');
        $table->timestamps();
    });
    echo "Table 'product_images' created successfully (without foreign key for compatibility).\n";
}
