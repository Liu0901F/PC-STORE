<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $shipping_fee = (int)Setting::get('shipping_fee', 30000);
        return view('pc_store.cart', compact('cart', 'total', 'shipping_fee'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = Session::get('cart', []);

        $price = $product->promo_price > 0 ? $product->promo_price : $product->price;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $price,
                "image" => $product->image
            ];
        }

        Session::put('cart', $cart);
        return back()->with('success', 'Đã thêm sản phẩm "' . $product->name . '" vào giỏ hàng thành công!');
    }

    public function update(Request $request, $id)
    {
        if($request->id && $request->quantity){
            $cart = Session::get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            Session::put('cart', $cart);
            session()->flash('success', 'Đã cập nhật giỏ hàng thành công!');
        }
        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $cart = Session::get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }
}
