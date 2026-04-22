<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use App\Models\ProductType;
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
        $type_product = ProductType::all(); // Lấy tất cả loại sản phẩm cho sidebar
        $sp_theoloai = Product::where('id_type', $type)->get();
        $sp_khac = Product::where('id_type', '<>', $type)->paginate(3);
        $loai = ProductType::where('id', $type)->first();
        
        return view('banhang.product_type', compact('sp_theoloai', 'sp_khac', 'type_product', 'loai'));
    }

    public function getProductDetail($id)
    {
        $sanpham = Product::where('id', $id)->first();
        $sp_tuongtu = Product::where('id_type', $sanpham->id_type)->paginate(3);
        $new_product = Product::where('new', 1)->take(4)->get();
        return view('banhang.product-detail', compact('sanpham', 'sp_tuongtu', 'new_product'));
    }

    // ===== GIỎ HÀNG =====

    // Thêm sản phẩm vào giỏ hàng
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

    // Xem giỏ hàng / trang đặt hàng
    public function getCheckout()
    {
        if (!Session()->has('cart') || !Session()->get('cart')->items) {
            return redirect()->route('trang-chu')->with('error', 'Giỏ hàng của bạn đang trống!');
        }
        $cart = Session()->get('cart');
        return view('banhang.checkout', compact('cart'));
    }

    // Xóa một sản phẩm khỏi giỏ hàng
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
        return redirect()->route('dat-hang')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    // Xử lý đặt hàng (POST)
    public function postCheckout(Request $req)
    {
        if (!Session()->has('cart') || !Session()->get('cart')->items) {
            return redirect()->route('trang-chu')->with('error', 'Giỏ hàng trống!');
        }

        $req->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'address' => 'required|string',
            'phone'   => 'required|string',
        ], [
            'name.required'    => 'Vui lòng nhập họ tên.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Email không hợp lệ.',
            'address.required' => 'Vui lòng nhập địa chỉ.',
            'phone.required'   => 'Vui lòng nhập số điện thoại.',
        ]);

        $cart = Session()->get('cart');

        // 1. Lưu thông tin khách hàng
        $customer = new \App\Models\Customer();
        $customer->name = $req->name;
        $customer->gender = $req->gender;
        $customer->email = $req->email;
        $customer->address = $req->address;
        $customer->phone_number = $req->phone;
        $customer->note = $req->notes;
        $customer->save();

        // 2. Lưu đơn hàng (Bill)
        $bill = new \App\Models\Bill();
        $bill->id_customer = $customer->id;
        $bill->date_order = date('Y-m-d');
        $bill->total = $cart->totalPrice;
        $bill->payment = $req->payment_method;
        $bill->note = $req->notes;
        $bill->save();

        // 3. Lưu chi tiết đơn hàng (BillDetail)
        foreach ($cart->items as $id => $detail) {
            $billDetail = new \App\Models\BillDetail();
            $billDetail->id_bill = $bill->id;
            $billDetail->id_product = $id;
            $billDetail->quantity = $detail['qty'];
            $billDetail->unit_price = $detail['price'] / $detail['qty'];
            $billDetail->save();
        }

        Session()->forget('cart');

        return redirect()->route('trang-chu')->with('success', 'Đặt hàng thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.');
    }

    public function getCart()
    {
        if (!Session()->has('cart') || !Session()->get('cart')->items) {
            return redirect()->route('trang-chu')->with('error', 'Giỏ hàng của bạn đang trống!');
        }
        $cart = Session::get('cart');
        return view('banhang.cart', compact('cart'));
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

    public function getLogin()
    {
        return view('banhang.login');
    }

    public function postLogin(Request $req)
    {
        $req->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min'      => 'Mật khẩu ít nhất 6 ký tự.',
        ]);

        $credentials = [
            'email'    => $req->email,
            'password' => $req->password,
        ];

        if (Auth::attempt($credentials)) {
            return redirect()->route('trang-chu')->with(['success' => 'Đăng nhập thành công!']);
        } else {
            return redirect()->back()->with(['error' => 'Đăng nhập thất bại. Vui lòng kiểm tra lại email hoặc mật khẩu.']);
        }
    }

    public function getSignup()
    {
        return view('banhang.signup');
    }

    public function postSignup(Request $req)
    {
        $req->validate([
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6|max:20',
            'fullname'         => 'required',
            're_password'      => 'required|same:password',
            'phone'            => 'required',
            'address'          => 'required',
        ], [
            'email.required'       => 'Vui lòng nhập email',
            'email.email'          => 'Không đúng định dạng email',
            'email.unique'         => 'Email đã có người sử dụng',
            'password.required'    => 'Vui lòng nhập mật khẩu',
            're_password.same'     => 'Mật khẩu không giống nhau',
            'password.min'         => 'Mật khẩu ít nhất 6 kí tự',
            'fullname.required'    => 'Vui lòng nhập họ tên',
            'phone.required'       => 'Vui lòng nhập số điện thoại',
            'address.required'     => 'Vui lòng nhập địa chỉ',
        ]);

        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->phone = $req->phone;
        $user->address = $req->address;
        $user->save();

        return redirect()->route('login')->with('success', 'Tạo tài khoản thành công! Vui lòng đăng nhập.');
    }

    public function getLogout()
    {
        Auth::logout();
        return redirect()->route('trang-chu');
    }

    public function getSearch(Request $req)
    {
        $product = Product::where('name', 'like', '%' . $req->key . '%')
            ->orWhere('unit_price', $req->key)
            ->get();
        return view('banhang.search', compact('product'));
    }

    public function updateCart($id, $qty)
    {
        $oldCart = Session()->has('cart') ? Session()->get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->update($id, $qty);
        Session()->put('cart', $cart);
        return redirect()->back();
    }

    public function getAllProducts()
    {
        $products = Product::paginate(12);
        return view('banhang.all_products', compact('products'));
    }
}
