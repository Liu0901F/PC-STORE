<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function getLogin()
    {
        // Nếu đã đăng nhập với role Admin thì chuyển thẳng vào Dashboard
        if (Auth::check() && Auth::user()->role == 1) {
            return redirect()->route('pc_admin.dashboard');
        }
        return view('admin_pc.auth.login');
    }

    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'name'     => 'required|string',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Kiểm tra xem có phải Admin không
            if (Auth::user()->role == 1) {
                $request->session()->regenerate();
                return redirect()->route('pc_admin.dashboard')->with('success', 'Chào mừng quay trở lại, Quản trị viên!');
            }
            // Đăng nhập thành công nhưng không phải admin -> đăng xuất ngay
            Auth::logout();
        }

        return back()->withErrors([
            'name' => 'Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản không có quyền Quản trị.',
        ])->onlyInput('name');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Đã đăng xuất khỏi trang Quản trị.');
    }
}
