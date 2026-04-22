<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillDetail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Bill::with('customer')->orderBy('created_at', 'desc')->get();
        return view('admin.order.list', compact('orders'));
    }

    public function show($id)
    {
        $order = Bill::with(['customer', 'bill_detail.product'])->findOrFail($id);
        return view('admin.order.detail', compact('order'));
    }

    public function destroy($id)
    {
        $order = Bill::findOrFail($id);
        // Xóa chi tiết đơn hàng trước
        BillDetail::where('id_bill', $id)->delete();
        $order->delete();
        
        return redirect()->route('order.index')->with('success', 'Xóa đơn hàng thành công!');
    }
}
