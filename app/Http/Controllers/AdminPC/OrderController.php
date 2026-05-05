<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusUpdated;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Lấy tab hiện tại (mặc định là đơn mới)
        $tab = $request->get('tab', 'new');
        
        // Đếm số lượng cho từng trạng thái để hiển thị lên Badge
        $counts = [
            'new' => Order::where('status', 0)->count(),
            'delivering' => Order::where('status', 1)->count(),
            'delivered' => Order::where('status', 2)->count(),
            'cancelled' => Order::where('status', 3)->count(),
        ];

        $query = Order::orderBy('id', 'desc');

        // Lọc dữ liệu theo tab
        if ($tab == 'new') $query->where('status', 0);
        elseif ($tab == 'delivering') $query->where('status', 1);
        elseif ($tab == 'delivered') $query->where('status', 2);
        elseif ($tab == 'cancelled') $query->where('status', 3);

        $orders = $query->paginate(10);
        
        return view('admin_pc.orders.index', compact('orders', 'tab', 'counts'));
    }

    public function show($id)
    {
        $order = Order::with('orderDetails.product')->findOrFail($id);
        return view('admin_pc.orders.show', compact('order'));
    }

    public function updateStatus($id, $status)
    {
        $order = Order::findOrFail($id);
        $order->status = $status;
        $order->save();
        
        // Gửi email thông báo cho khách hàng về trạng thái mới
        try {
            Mail::to($order->email)->send(new OrderStatusUpdated($order));
        } catch (\Exception $e) {
            \Log::error('Lỗi gửi email cập nhật trạng thái: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('pc_admin.orders.index')->with('success', 'Đã xóa đơn hàng.');
    }
}
