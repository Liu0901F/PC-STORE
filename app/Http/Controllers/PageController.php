<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    public function getIndex()
    {
        $slide = Slide::all();
        $new_product = Product::where('new', 1)->get();
        $sanpham_khuyenmai = Product::where('promotion_price', '<>', 0)->get();
        
        return view('banhang.index', compact('slide', 'new_product', 'sanpham_khuyenmai'));
    }

    public function getProductType($type)
    {
        $type_product = Product::where('id_type', $type)->get();
        $other_product = Product::where('id_type', '<>', $type)->paginate(3);
        $type_name = \App\Models\ProductType::where('id', $type)->first();
        return view('banhang.product_type', compact('type_product', 'other_product', 'type_name'));
    }

    public function getProductDetail($id)
    {
        $sanpham = Product::where('id', $id)->first();
        $sp_tuongtu = Product::where('id_type', $sanpham->id_type)->paginate(3);
        $new_product = Product::where('new', 1)->take(4)->get();
        return view('banhang.product-detail', compact('sanpham', 'sp_tuongtu', 'new_product'));
    }

    // ===== GIỎ HÀNG =====

    public function addToCart(Request $req, $id)
    {
        $sanpham = Product::find($id);
        if (!$sanpham) {
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');
        }

        $qty = (int) $req->input('qty', 1);
        if ($qty < 1) $qty = 1;

        $oldCart = Session()->has('cart') ? Session()->get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->addMany($sanpham, $id, $qty);

        Session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Đã thêm "' . $sanpham->name . '" vào giỏ hàng!');
    }

    public function getCart()
    {
        if (!Session()->has('cart') || !Session()->get('cart')->items) {
            return redirect()->route('trang-chu')->with('error', 'Giỏ hàng của bạn đang trống!');
        }
        $cart = Session()->get('cart');
        return view('banhang.cart', compact('cart'));
    }

    public function updateCart($id, $qty)
    {
        $oldCart = Session()->has('cart') ? Session()->get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->update($id, $qty);
        Session()->put('cart', $cart);
        return redirect()->back();
    }

    public function removeFromCart($id)
    {
        $oldCart = Session()->has('cart') ? Session()->get('cart') : null;
        if ($oldCart && isset($oldCart->items[$id])) {
            $cart = new Cart($oldCart);
            $cart->removeItem($id);
            if (empty($cart->items)) {
                Session()->forget('cart');
            } else {
                Session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function getCheckout()
    {
        if (!Session()->has('cart') || !Session()->get('cart')->items) {
            return redirect()->route('trang-chu')->with('error', 'Giỏ hàng trống!');
        }
        $cart = Session()->get('cart');
        return view('banhang.checkout', compact('cart'));
    }

    public function postCheckout(Request $req)
    {
        $cart = Session()->get('cart');
        if (!$cart) return redirect()->route('trang-chu');

        $req->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'address' => 'required|string',
            'phone'   => 'required|string',
        ]);

        // 1. Lưu Customer
        $customer = new Customer();
        $customer->name = $req->name;
        $customer->gender = $req->gender;
        $customer->email = $req->email;
        $customer->address = $req->address;
        $customer->phone_number = $req->phone;
        $customer->note = $req->notes;
        $customer->save();

        // 2. Lưu Bill
        $bill = new Bill();
        $bill->id_customer = $customer->id;
        $bill->date_order = date('Y-m-d');
        $bill->total = $cart->totalPrice;
        $bill->payment = $req->payment_method;
        $bill->note = $req->notes;
        $bill->save();

        // 3. Lưu BillDetail
        foreach ($cart->items as $id => $detail) {
            $billDetail = new BillDetail();
            $billDetail->id_bill = $bill->id;
            $billDetail->id_product = $id;
            $billDetail->quantity = $detail['qty'];
            $billDetail->unit_price = $detail['price'] / $detail['qty'];
            $billDetail->save();
        }

        Session()->forget('cart');
        return redirect()->route('trang-chu')->with('success', 'Đặt hàng thành công!');
    }

    // ===== CHỨC NĂNG KHÁC =====

    public function getSearch(Request $req)
    {
        $product = Product::where('name', 'like', '%' . $req->key . '%')
            ->orWhere('unit_price', $req->key)
            ->get();
        return view('banhang.search', compact('product'));
    }

    public function getAllProducts()
    {
        $products = Product::paginate(12);
        return view('banhang.all_products', compact('products'));
    }

    public function getHistory()
    {
        if (!Auth::check()) return redirect()->route('login');
        $email = Auth::user()->email;
        $bills = Bill::whereHas('customer', function($query) use ($email) {
            $query->where('email', $email);
        })->with(['bill_detail.product'])->orderBy('date_order', 'desc')->get();
        return view('banhang.order_history', compact('bills'));
    }

    public function getContact()
    {
        return view('banhang.contact');
    }

    public function getAbout()
    {
        return view('banhang.about');
    }

    // ===== AUTHENTICATION =====

    public function getLogin() { return view('banhang.login'); }
    public function postLogin(Request $req)
    {
        $credentials = $req->only('email', 'password');
        if (Auth::attempt($credentials)) return redirect()->route('trang-chu');
        return redirect()->back()->with(['error' => 'Đăng nhập thất bại.']);
    }

    public function getSignup() { return view('banhang.signup'); }
    public function postSignup(Request $req)
    {
        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->phone = $req->phone;
        $user->address = $req->address;
        $user->save();
        return redirect()->route('login')->with('success', 'Tạo tài khoản thành công!');
    }

    public function getLogout() { Auth::logout(); return redirect()->route('trang-chu'); }
}
