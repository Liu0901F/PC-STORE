<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->ensureTableExists();
    }

    private function ensureTableExists()
    {
        if (Schema::hasTable('wishlists')) {
            // Tạm thời xóa khóa ngoại cũ nếu có để có thể thay đổi kiểu dữ liệu
            try {
                Schema::table('wishlists', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            } catch (\Exception $e) {}

            try {
                Schema::table('wishlists', function (Blueprint $table) {
                    $table->dropForeign(['product_id']);
                });
            } catch (\Exception $e) {}

            try {
                Schema::table('wishlists', function (Blueprint $table) {
                    $table->dropForeign('wishlists_ibfk_1');
                });
            } catch (\Exception $e) {}

            try {
                Schema::table('wishlists', function (Blueprint $table) {
                    $table->dropForeign('wishlists_ibfk_2');
                });
            } catch (\Exception $e) {}

            // Đảm bảo kiểu dữ liệu đồng nhất để tránh lỗi
            Schema::table('wishlists', function (Blueprint $table) {
                if (Schema::hasColumn('wishlists', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->change();
                }
                if (Schema::hasColumn('wishlists', 'product_id')) {
                    $table->unsignedBigInteger('product_id')->change();
                }
                if (!Schema::hasColumn('wishlists', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('wishlists', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function index()
    {
        $categories = Category::where('status', 1)->get();
        if (!Auth::check()) {
            return redirect()->route('pc.login')->with('error', 'Vui lòng đăng nhập để xem sản phẩm yêu thích.');
        }

        $wishlist = Wishlist::with('product')->where('user_id', Auth::id())->get();
        return view('pc_store.wishlist', compact('categories', 'wishlist'));
    }

    public function add(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào danh mục yêu thích.']);
        }

        $exists = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->exists();
        if ($exists) {
            $msg = 'Sản phẩm này đã có trong danh sách yêu thích của bạn.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'info', 'message' => $msg]);
            }
            return redirect()->back()->with('info', $msg);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $id
        ]);

        $msg = 'Đã thêm vào danh sách yêu thích!';
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => $msg]);
        }
        return redirect()->back()->with('success', $msg);
    }

    public function remove($id)
    {
        if (!Auth::check()) {
            return redirect()->route('pc.login');
        }

        Wishlist::where('user_id', Auth::id())->where('product_id', $id)->delete();
        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích.');
    }
}
