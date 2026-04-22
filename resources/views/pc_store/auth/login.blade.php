@extends('pc_store.layouts.master')

@section('title', 'Đăng nhập tài khoản')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px; display: flex; justify-content: center;">
    <div style="background: #fff; width: 100%; max-width: 450px; padding: 40px; border-radius: 8px; box-shadow: var(--shadow-pv); border: 1px solid var(--border-color);">
        <h2 style="font-size: 24px; font-weight: 700; color: var(--pv-blue); text-align: center; margin-bottom: 10px;">ĐĂNG NHẬP</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px; font-size: 14px;">Chào mừng bạn quay trở lại với PC Store</p>

        @if($errors->any())
            <div style="background: #fef2f2; color: #dc2626; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('pc.login') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tên tài khoản</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Nhập tên đăng ký của bạn">
            </div>

            <div style="margin-bottom: 10px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mật khẩu</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Nhập mật khẩu">
            </div>

            <div style="text-align: right; margin-bottom: 30px;">
                <a href="#" style="font-size: 13px; color: var(--pv-blue);">Quên mật khẩu?</a>
            </div>

            <button type="submit" style="width: 100%; padding: 14px; background: var(--pv-blue); color: #fff; border: none; border-radius: 4px; font-size: 16px; font-weight: 700; cursor: pointer;">
                ĐĂNG NHẬP
            </button>
        </form>

        <div style="margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px; font-size: 14px; color: var(--text-muted);">
            Bạn chưa có tài khoản? <a href="{{ route('pc.signup') }}" style="color: var(--pv-red); font-weight: 700;">Đăng ký ngay</a>
        </div>
    </div>
</div>
@endsection
