<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Lấy danh sách người dùng (loại bỏ admin nếu cần hoặc hiển thị hết)
        $users = User::orderBy('id', 'desc')->paginate(10);
        return view('admin_pc.user.index', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->role == 'admin') {
            return back()->with('error', 'Không thể xóa tài khoản Quản trị viên!');
        }
        $user->delete();
        return back()->with('success', 'Đã xóa khách hàng thành công.');
    }
}
