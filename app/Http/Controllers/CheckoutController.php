<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;

class CheckoutController extends Controller
{
    public function index()
    {
        $shippingFee = (int)Setting::get('shipping_fee', 30000);
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $shipping = $shippingFee;
        $discount = 0;
        $couponCode = Session::get('coupon.code');

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid($total)) {
                $discount = $coupon->calculateDiscount($total);
            } else {
                Session::forget('coupon');
                $couponCode = null;
            }
        }

        $grandTotal = $total + $shipping - $discount;

        return view('pc_store.checkout', compact('cart', 'total', 'shipping', 'discount', 'grandTotal', 'couponCode'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required']);
        
        $coupon = Coupon::where('code', $request->coupon_code)->where('status', 1)->first();
        
        if (!$coupon) {
            return redirect()->back()->with('error', 'Mã giảm giá không tồn tại.');
        }

        $cart = Session::get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if (!$coupon->isValid($total)) {
            return redirect()->back()->with('error', 'Mã giảm giá đã hết hạn hoặc không đủ điều kiện áp dụng.');
        }

        Session::put('coupon', [
            'code' => $coupon->code,
            'discount' => $coupon->calculateDiscount($total)
        ]);

        return redirect()->back()->with('success', 'Áp dụng mã giảm giá thành công!');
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
            $currentUserId = auth()->id();
            
            $shipping = (int)Setting::get('shipping_fee', 30000);
            $discount = Session::get('coupon.discount', 0);
            $couponCode = Session::get('coupon.code');

            $orderData = [
                'user_id' => $currentUserId,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'note' => $request->note,
                'total_price' => $totalPrice + $shipping - $discount,
                'shipping_fee' => $shipping,
                'coupon_code' => $couponCode,
                'discount_amount' => $discount,
                'status' => 0,
            ];

            try {
                $order = Order::create($orderData);
            } catch (\Exception $e) {
                // Nếu lỗi khóa ngoại (User ID không khớp), thử lại với user_id = null
                if (str_contains($e->getMessage(), 'foreign key constraint fails')) {
                    $orderData['user_id'] = null;
                    $order = Order::create($orderData);
                } else {
                    throw $e;
                }
            }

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
            Session::forget('cart');
            Session::forget('coupon');
            
            // Gửi email thông báo đơn hàng
            try {
                Mail::to($order->email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                // Nếu lỗi gửi mail thì vẫn cho đặt hàng thành công, chỉ ghi log lỗi
                \Log::error('Lỗi gửi email đơn hàng: ' . $e->getMessage());
            }
            
            return redirect()->route('home')->with('success', 'Đặt hàng thành công! Mã đơn: #ORD-'.str_pad($order->id, 4, '0', STR_PAD_LEFT));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: '.$e->getMessage())->withInput();
        }
    }
}
