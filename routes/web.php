<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TypeProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| DỰ ÁN CŨ: BANHANG (Dùng để nộp bài)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'getIndex'])->name('trang-chu');
Route::get('index', [PageController::class, 'getIndex']);
Route::get('tat-ca-san-pham', [PageController::class, 'getAllProducts'])->name('tatcasanpham');

Route::get('loai-san-pham/{type}', [PageController::class, 'getProductType'])->name('loaisanpham');
Route::get('chi-tiet-san-pham/{id}', [PageController::class, 'getProductDetail'])->name('chitietsanpham');
Route::get('lien-he', [PageController::class, 'getContact'])->name('lienhe');
Route::get('gioi-thieu', [PageController::class, 'getAbout'])->name('gioithieu');
Route::get('search', [PageController::class, 'getSearch'])->name('search');

// Giỏ hàng dự án cũ
Route::post('them-vao-gio/{id}', [PageController::class, 'addToCart'])->name('them-vao-gio');
Route::get('gio-hang', [PageController::class, 'getCart'])->name('gio-hang');
Route::get('xoa-san-pham/{id}', [PageController::class, 'removeFromCart'])->name('xoa-san-pham');
Route::get('cap-nhat-gio-hang/{id}/{qty}', [PageController::class, 'updateCart'])->name('cap-nhat-gio-hang');
Route::get('dat-hang', [PageController::class, 'getCheckout'])->name('dat-hang');
Route::post('dat-hang', [PageController::class, 'postCheckout'])->name('post-dat-hang');

// Auth dự án cũ
Route::get('dang-nhap', [PageController::class, 'getLogin'])->name('login');
Route::post('dang-nhap', [PageController::class, 'postLogin']);
Route::get('dang-ky', [PageController::class, 'getSignup'])->name('signup');
Route::post('dang-ky', [PageController::class, 'postSignup']);
Route::get('dang-xuat', [PageController::class, 'getLogout'])->name('logout');

// Admin dự án cũ
Route::group(['prefix' => 'admin'], function() {
    Route::get('login', [AdminController::class, 'getLogin'])->name('admin-login');
    Route::post('login', [AdminController::class, 'postLogin']);
    Route::get('logout', [AdminController::class, 'getLogout'])->name('admin-logout');
    Route::get('dashboard', [AdminController::class, 'getDashboard'])->name('admin-dashboard')->middleware('auth');
    
    Route::resource('typeproduct', TypeProductController::class);
    Route::resource('product', ProductController::class);
    Route::resource('user', UserController::class);
    Route::resource('order', OrderController::class);
});


/*
|--------------------------------------------------------------------------
| DỰ ÁN MỚI: PC STORE (Tạm thời chuyển sang prefix /pc-store)
|--------------------------------------------------------------------------
*/
Route::prefix('pc-store')->group(function() {
    Route::get('/', [\App\Http\Controllers\FrontendController::class, 'index'])->name('pc.home');
    Route::get('/san-pham/{slug}', [\App\Http\Controllers\FrontendController::class, 'productDetail'])->name('pc.product.detail');
    Route::get('/danh-muc/{slug}', [\App\Http\Controllers\FrontendController::class, 'category'])->name('pc.category.show');
    Route::get('/tim-kiem', [\App\Http\Controllers\FrontendController::class, 'search'])->name('pc.search');
    
    Route::get('/lien-he', [\App\Http\Controllers\FrontendController::class, 'getContact'])->name('pc.contact');
    Route::post('/lien-he', [\App\Http\Controllers\FrontendController::class, 'postContact']);

    // Giỏ hàng PC Store
    Route::prefix('gio-hang')->name('pc.cart.')->group(function() {
        Route::get('/', [\App\Http\Controllers\CartController::class, 'index'])->name('index');
        Route::post('/them/{id}', [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    });

    // Auth & Profile PC Store
    Route::get('/dang-nhap', [\App\Http\Controllers\AuthPCController::class, 'getLogin'])->name('pc.login');
    Route::post('/dang-nhap', [\App\Http\Controllers\AuthPCController::class, 'postLogin']);
    
    Route::middleware('auth')->group(function() {
        Route::get('/lich-su-don-hang', [\App\Http\Controllers\FrontendController::class, 'getOrderHistory'])->name('pc.order_history');
        Route::get('/tai-khoan', [\App\Http\Controllers\FrontendController::class, 'getProfile'])->name('pc.profile');
    });
});

// Admin PC Store (Giữ nguyên prefix pc-admin)
Route::prefix('pc-admin')->name('pc_admin.')->middleware('admin')->group(function() {
    Route::get('/', [\App\Http\Controllers\AdminPC\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', \App\Http\Controllers\AdminPC\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\AdminPC\ProductController::class);
    Route::resource('orders', \App\Http\Controllers\AdminPC\OrderController::class);
});