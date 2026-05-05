<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PC STORE - MAIN ROUTES
|--------------------------------------------------------------------------
*/

// Front-end Routes
Route::get('/', [\App\Http\Controllers\FrontendController::class, 'index'])->name('home');
Route::get('/tim-kiem', [\App\Http\Controllers\FrontendController::class, 'search'])->name('search');
Route::get('/tat-ca-san-pham', [\App\Http\Controllers\FrontendController::class, 'allProducts'])->name('pc.all_products');
Route::get('/san-pham/{slug}', [\App\Http\Controllers\FrontendController::class, 'productDetail'])->name('product.detail');
Route::get('/danh-muc/{slug}', [\App\Http\Controllers\FrontendController::class, 'category'])->name('category.show');
Route::get('/lien-he', [\App\Http\Controllers\FrontendController::class, 'getContact'])->name('pc.contact');
Route::post('/lien-he', [\App\Http\Controllers\FrontendController::class, 'postContact']);

// Khách hàng & Đơn hàng (Cần đăng nhập)
Route::middleware('auth')->group(function() {
    Route::get('/lich-su-don-hang', [\App\Http\Controllers\FrontendController::class, 'getOrderHistory'])->name('pc.order_history');
    Route::get('/don-hang/{id}', [\App\Http\Controllers\FrontendController::class, 'getOrderDetail'])->name('pc.order_detail');
    Route::get('/tai-khoan', [\App\Http\Controllers\FrontendController::class, 'getProfile'])->name('pc.profile');
    Route::post('/tai-khoan', [\App\Http\Controllers\FrontendController::class, 'postProfile']);
    // Sản phẩm yêu thích
    Route::get('/san-pham-yeu-thich', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{id}', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::get('/wishlist/remove/{id}', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
});

// Tra cứu đơn hàng
Route::get('/tra-cuu-don-hang', [\App\Http\Controllers\FrontendController::class, 'getTrackOrder'])->name('pc.track_order');
Route::post('/tra-cuu-don-hang', [\App\Http\Controllers\FrontendController::class, 'postTrackOrder']);

// Giỏ hàng & Thanh toán
Route::prefix('gio-hang')->name('cart.')->group(function() {
    Route::get('/', [\App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/them/{id}', [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::post('/cap-nhat/{id}', [\App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::get('/xoa/{id}', [\App\Http\Controllers\CartController::class, 'remove'])->name('remove');
});

Route::get('/thanh-toan', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/thanh-toan', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
Route::post('/apply-coupon', [\App\Http\Controllers\CheckoutController::class, 'applyCoupon'])->name('apply_coupon');

// Authentication
Route::get('/dang-nhap', [\App\Http\Controllers\AuthPCController::class, 'getLogin'])->name('pc.login');
Route::post('/dang-nhap', [\App\Http\Controllers\AuthPCController::class, 'postLogin']);
Route::get('/dang-ky', [\App\Http\Controllers\AuthPCController::class, 'getSignup'])->name('pc.signup');
Route::post('/dang-ky', [\App\Http\Controllers\AuthPCController::class, 'postSignup']);
Route::get('/dang-xuat', [\App\Http\Controllers\AuthPCController::class, 'logout'])->name('pc.logout');

// Chat Routes đã được gỡ bỏ để chuyển sang dùng link Messenger trực tiếp


/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES (Trang đăng nhập riêng cho Admin)
|--------------------------------------------------------------------------
*/
Route::get('/pc-admin/login', [\App\Http\Controllers\AdminPC\AdminAuthController::class, 'getLogin'])->name('admin.login');
Route::post('/pc-admin/login', [\App\Http\Controllers\AdminPC\AdminAuthController::class, 'postLogin'])->name('admin.login.post');
Route::get('/pc-admin/logout', [\App\Http\Controllers\AdminPC\AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('pc-admin')->name('pc_admin.')->middleware('admin')->group(function() {
    Route::get('/', [\App\Http\Controllers\AdminPC\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', \App\Http\Controllers\AdminPC\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\AdminPC\ProductController::class);
    Route::resource('banners', \App\Http\Controllers\AdminPC\BannerController::class);
    Route::get('products/image/{id}/delete', [\App\Http\Controllers\AdminPC\ProductController::class, 'deleteImage'])->name('products.delete_image');
    Route::resource('users', \App\Http\Controllers\AdminPC\UserController::class);
    Route::resource('orders', \App\Http\Controllers\AdminPC\OrderController::class);
    Route::get('orders/{id}/status/{status}', [\App\Http\Controllers\AdminPC\OrderController::class, 'updateStatus'])->name('orders.update_status');
    Route::resource('contacts', \App\Http\Controllers\AdminPC\ContactController::class);
    
    // Cài đặt hệ thống
    Route::get('/cai-dat', [\App\Http\Controllers\AdminPC\SettingController::class, 'index'])->name('settings.index');
    Route::post('/cai-dat/shipping', [\App\Http\Controllers\AdminPC\SettingController::class, 'updateShipping'])->name('settings.update_shipping');

    // Quản lý mã giảm giá
    Route::get('/ma-giam-gia', [\App\Http\Controllers\AdminPC\CouponController::class, 'index'])->name('settings.coupons.index');
    Route::get('/ma-giam-gia/them', [\App\Http\Controllers\AdminPC\CouponController::class, 'create'])->name('settings.coupons.create');
    Route::post('/ma-giam-gia', [\App\Http\Controllers\AdminPC\CouponController::class, 'store'])->name('settings.coupons.store');
    Route::get('/ma-giam-gia/{id}/xoa', [\App\Http\Controllers\AdminPC\CouponController::class, 'destroy'])->name('settings.coupons.destroy');

    // Quản lý Chat
    Route::get('/chats', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{id}', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{id}/reply', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'reply'])->name('chats.reply');
    Route::get('/chats/{id}/messages', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'getMessages'])->name('chats.messages');
    Route::get('/chats/{id}/close', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'close'])->name('chats.close');
    Route::delete('/chats/{id}', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'destroy'])->name('chats.destroy');
    Route::get('/chats-unread', [\App\Http\Controllers\AdminPC\AdminChatController::class, 'unreadCount'])->name('chats.unread');
});