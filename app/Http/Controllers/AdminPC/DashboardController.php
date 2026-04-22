<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        // Thống kê thật từ Database
        $total_orders = Order::count();
        $total_revenue = Order::where('status', 2)->sum('total_price'); // Chỉ tính doanh thu đơn Đã giao
        $total_products = Product::count();
        $total_users = User::where('role', 0)->count(); // Chỉ đếm khách hàng
        
        $recent_orders = Order::orderBy('id', 'desc')->take(5)->get();
        $new_contacts = Contact::where('status', 0)->count();

        // Chuẩn bị dữ liệu cho biểu đồ (Ví dụ: 7 ngày gần nhất)
        $chart_data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chart_data[] = [
                'date' => date('d/m', strtotime($date)),
                'orders' => Order::whereDate('created_at', $date)->count(),
                'revenue' => Order::whereDate('created_at', $date)->where('status', 2)->sum('total_price') / 1000000 // Chuyển sang triệu đồng
            ];
        }

        return view('admin_pc.dashboard', compact(
            'total_orders', 
            'total_revenue', 
            'total_products', 
            'total_users', 
            'recent_orders',
            'new_contacts',
            'chart_data'
        ));
    }
}
