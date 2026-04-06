<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\HelloController;
use App\Http\Controllers\EquationController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\RestaurantController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello');
});

// Route::get('/hello2', [HelloController::class, 'showHello']);

Route::get('/b4', [EquationController::class, 'index']);
Route::post('/b4', [EquationController::class, 'solve'])->name('solve.equation');

Route::resource('cars', CarController::class);
Route::resource('restaurants', RestaurantController::class)->only(['index', 'create', 'store', 'show']);

Route::get('/add-2-cars', function () {
    // Nếu sản phẩm đã tồn tại, ta sẽ cập nhật ảnh cho chúng
    $sh = \App\Models\Car::where('model', 'Honda SH 150i')->first();
    $shImg = 'https://images.pexels.com/photos/170811/pexels-photo-170811.jpeg';
    if ($sh) {
        $sh->update(['image' => $shImg]);
    } else {
        \App\Models\Car::create([
            'description' => 'Mẫu xe tay ga cao cấp, thiết kế thanh lịch', 
            'model' => 'Honda SH 150i', 
            'produced_on' => '2023-05-10',
            'image' => $shImg
        ]);
    }

    $porsche = \App\Models\Car::where('model', 'Porsche Macan')->first();
    $porscheImg = 'https://images.pexels.com/photos/3729464/pexels-photo-3729464.jpeg';
    if ($porsche) {
        $porsche->update(['image' => $porscheImg]);
    } else {
        \App\Models\Car::create([
            'description' => 'Xe hơi thể thao gầm cao, nội thất sang trọng', 
            'model' => 'Porsche Macan', 
            'produced_on' => '2024-01-20',
            'image' => $porscheImg
        ]);
    }

    return 'Đã cập nhật ảnh thành công cho 2 sản phẩm!';
});