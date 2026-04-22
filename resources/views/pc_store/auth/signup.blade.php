@extends('pc_store.layouts.master')

@section('title', 'Đăng ký tài khoản')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px; display: flex; justify-content: center;">
    <div style="background: #fff; width: 100%; max-width: 450px; padding: 40px; border-radius: 8px; box-shadow: var(--shadow-pv); border: 1px solid var(--border-color);">
        <h2 style="font-size: 24px; font-weight: 700; color: var(--pv-blue); text-align: center; margin-bottom: 10px;">ĐĂNG KÝ</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px; font-size: 14px;">Trở thành thành viên của PC Store để nhận ưu đãi</p>

        <form action="{{ route('pc.signup') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Họ và tên</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Nhập họ tên của bạn">
                @error('name') <span style="color:red; font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Ví dụ: email@gmail.com">
                @error('email') <span style="color:red; font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Nhập mật khẩu">
                @error('password') <span style="color:red; font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline: none;" placeholder="Nhập lại mật khẩu">
            </div>

            <button type="submit" style="width: 100%; padding: 14px; background: var(--pv-blue); color: #fff; border: none; border-radius: 4px; font-size: 16px; font-weight: 700; cursor: pointer;">
                ĐĂNG KÝ NGAY
            </button>
        </form>

        <div style="margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px; font-size: 14px; color: var(--text-muted);">
            Bạn đã có tài khoản? <a href="{{ route('pc.login') }}" style="color: var(--pv-blue); font-weight: 700;">Đăng nhập</a>
        </div>
    </div>
</div>
@endsection
