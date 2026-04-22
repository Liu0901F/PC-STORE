@extends('pc_store.layouts.master')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 30px;">
        <!-- Sidebar Tài khoản -->
        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: var(--shadow-pv); height: fit-content;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: var(--pv-blue); font-size: 20px;">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <div style="font-weight: 700; font-size: 14px;">{{ Auth::user()->name }}</div>
                    <span style="font-size: 12px; color: var(--text-muted);">Khách hàng thân thiết</span>
                </div>
            </div>
            
            <a href="{{ route('pc.profile') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #f1f5f9; color: var(--pv-blue); text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: 700;">
                <i class="fa-solid fa-user" style="width: 20px;"></i> Thông tin tài khoản
            </a>
            <a href="{{ route('pc.order_history') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; color: var(--text-main); text-decoration: none; border-radius: 4px; font-size: 14px;">
                <i class="fa-solid fa-list-ul" style="width: 20px;"></i> Quản lý đơn hàng
            </a>
            <a href="{{ route('pc.logout') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; color: var(--pv-red); text-decoration: none; border-radius: 4px; font-size: 14px; margin-top: 10px;">
                <i class="fa-solid fa-arrow-right-from-bracket" style="width: 20px;"></i> Đăng xuất
            </a>
        </div>

        <!-- Nội dung chính -->
        <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: var(--shadow-pv);">
            <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 25px;">Hồ sơ của tôi</h2>

            @if(session('success'))
            <div style="background: #f0fdf4; border: 1px solid #16a34a; color: #16a34a; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('pc.profile') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Tên đăng nhập</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
                        @error('name') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Email (Không thể sửa)</label>
                        <input type="text" value="{{ $user->email }}" disabled style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 4px; background: #f8f9fa; color: #999;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Họ và tên</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" placeholder="Nhập họ tên đầy đủ" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Nhập số điện thoại" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Địa chỉ nhận hàng mặc định</label>
                    <textarea name="address" rows="3" placeholder="Số nhà, tên đường, Phường/Xã..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none; font-family: inherit;">{{ old('address', $user->address) }}</textarea>
                </div>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
                
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px;">Thay đổi mật khẩu (Để trống nếu không đổi)</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Mật khẩu mới</label>
                        <input type="password" name="password" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Xác nhận mật khẩu</label>
                        <input type="password" name="password_confirmation" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
                    </div>
                </div>

                <button type="submit" style="background: var(--pv-blue); color: #fff; border: none; padding: 12px 40px; border-radius: 4px; font-weight: 700; cursor: pointer;">
                    LƯU THAY ĐỔI
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
