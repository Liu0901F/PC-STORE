<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra nếu đã đăng nhập và có role là 1 (Admin)
        if (Auth::check() && Auth::user()->role == 1) {
            return $next($request);
        }

        // Nếu không phải Admin, chuyển hướng về trang đăng nhập Admin
        return redirect()->route('admin.login')->with('error', 'Vui lòng đăng nhập để truy cập trang Quản trị.');
    }
}
