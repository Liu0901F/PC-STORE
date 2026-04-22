<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function getLogin()
    {
        return view('admin.login');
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
            'role'     => 1, // Only allow admin role
        ];

        if (Auth::attempt($credentials)) {
            return redirect()->route('admin-dashboard')->with(['success' => 'Chào mừng Admin!']);
        } else {
            return redirect()->back()->with(['error' => 'Đăng nhập Admin thất bại.']);
        }
    }

    public function getLogout()
    {
        Auth::logout();
        return redirect()->route('admin-login');
    }


    public function getDashboard()
    {
        if (Auth::user()->role != 1) {
            Auth::logout();
            return redirect()->route('admin-login')->with('error', 'Bạn không có quyền truy cập trang này.');
        }

        $total_products = \App\Models\Product::count();
        $total_users = \App\Models\User::where('role', 0)->count();
        $total_types = \App\Models\ProductType::count();

        return view('admin.dashboard', compact('total_products', 'total_users', 'total_types'));
    }
}
