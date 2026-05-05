<?php

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Lấy 1 sản phẩm bất kỳ để làm mẫu
$product = Product::first();
if (!$product) {
    echo "Lỗi: Bạn cần có ít nhất 1 sản phẩm trong database để tạo đơn hàng mẫu.";
    exit;
}

DB::beginTransaction();
try {
    // Tạo 3 đơn hàng mẫu với 3 trạng thái khác nhau
    $statuses = [0, 1, 2]; // Mới, Đang giao, Đã giao
    $names = ['Nguyễn Văn A', 'Trần Thị B', 'Lê Văn C'];
    
    foreach($statuses as $index => $status) {
        $order = Order::create([
            'user_id' => null,
            'full_name' => $names[$index],
            'email' => 'test'.($index+1).'@gmail.com',
            'phone' => '098765432'.($index+1),
            'address' => 'Địa chỉ số '.($index+1).', Hà Nội',
            'note' => 'Đơn hàng chạy thử hệ thống',
            'total_price' => $product->price * 2,
            'status' => $status
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => $product->price
        ]);
    }

    DB::commit();
    echo "Thành công: Đã tạo 3 đơn hàng mẫu để bạn chạy thử!";
} catch (\Exception $e) {
    DB::rollBack();
    echo "Lỗi: " . $e->getMessage();
}
