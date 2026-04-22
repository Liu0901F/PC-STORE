<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Slide;
use App\Models\Contact;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FrontendController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 1)->get();
        $new_products = Product::where('status', 1)->orderBy('created_at', 'desc')->take(8)->get();
        $promo_products = Product::where('status', 1)->where('promo_price', '>', 0)->orderBy('id', 'desc')->take(8)->get();
        $recommended_products = Product::where('status', 1)->where('hot', 1)->orderBy('updated_at', 'desc')->take(8)->get();
        $all_products = Product::where('status', 1)->paginate(12);
        $slides = Slide::where('status', 1)->get();

        return view('pc_store.home', compact('categories', 'new_products', 'promo_products', 'recommended_products', 'all_products', 'slides'));
    }

    public function category($slug)
    {
        $categories = Category::where('status', 1)->get();
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->where('status', 1)->paginate(12);

        return view('pc_store.category', compact('categories', 'category', 'products'));
    }

    public function productDetail($slug)
    {
        $categories = Category::where('status', 1)->get();
        $product = Product::with('category', 'images')->where('slug', $slug)->firstOrFail();
        $related_products = Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();

        return view('pc_store.product_detail', compact('categories', 'product', 'related_products'));
    }

    public function search(Request $request)
    {
        $categories = Category::where('status', 1)->get();
        $keyword = $request->get('keyword');
        $results = Product::where('status', 1)->where('name', 'LIKE', '%' . $keyword . '%')->paginate(12);
        return view('pc_store.search', compact('categories', 'results', 'keyword'));
    }

    public function getContact()
    {
        $categories = Category::where('status', 1)->get();
        return view('pc_store.contact', compact('categories'));
    }

    public function postContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string',
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
            'status' => 0,
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn! Chúng tôi đã nhận được thông tin và sẽ phản hồi sớm nhất.');
    }

    // Lịch sử đơn hàng
    public function getOrderHistory()
    {
        $categories = Category::where('status', 1)->get();
        // Lấy các đơn hàng của user hiện tại qua email
        $orders = Order::where('email', Auth::user()->email)->orderBy('id', 'desc')->get();
        return view('pc_store.auth.order_history', compact('categories', 'orders'));
    }

    // Hồ sơ cá nhân
    public function getProfile()
    {
        $categories = Category::where('status', 1)->get();
        $user = Auth::user();
        return view('pc_store.auth.profile', compact('categories', 'user'));
    }

    public function postProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name,'.$user->id,
            'full_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->full_name = $request->full_name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }
}
