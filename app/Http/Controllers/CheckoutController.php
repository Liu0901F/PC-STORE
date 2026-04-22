<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('pc_store.checkout', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home');
        }

        $totalPrice = 0;
        foreach($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        DB::beginTransaction();
        try {
            // Lưu Đơn hàng
            $order = Order::create([
                'user_id' => auth()->id() ?? null,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'note' => $request->note,
                'total_price' => $totalPrice,
                'status' => 0 // Đơn mới
            ]);

            // Lưu Chi tiết đơn hàng
            foreach($cart as $id => $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }

            DB::commit();
            Session::forget('cart'); // Xóa giỏ hàng sau khi đặt thành công
            
            // Xử lý gửi email tính sau (Yêu cầu giáo viên: Gửi email khi đặt hàng thành công)
            
            return redirect()->route('home')->with('success', 'Đặt hàng thành công! Mã đơn: #ORD-'.str_pad($order->id, 4, '0', STR_PAD_LEFT));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại! ('.$e->getMessage().')');
        }
    }
}
