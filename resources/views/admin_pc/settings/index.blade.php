@extends('admin_pc.layouts.app')

@section('title', 'Cài đặt hệ thống')

@section('content')
    <h1 class="page-title">Cài đặt hệ thống</h1>

    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    <div style="max-width: 600px;">
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Cấu hình Vận chuyển</h3>
            
            <form action="{{ route('pc_admin.settings.update_shipping') }}" method="POST">
                @csrf
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 500;">Phí vận chuyển (đ) *</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="number" name="shipping_fee" value="{{ (int)$shipping_fee }}" required 
                            style="flex: 1; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-size: 18px; font-weight: 700;">
                        <span style="color: var(--text-muted);">VNĐ</span>
                    </div>
                    <p style="margin-top: 10px; font-size: 13px; color: var(--text-muted);">
                        Lưu ý: Số tiền này sẽ được cộng trực tiếp vào tổng hóa đơn của khách hàng tại trang thanh toán.
                    </p>
                </div>

                <button type="submit" style="padding: 12px 30px; background: var(--primary-color); color: #fff; border:none; border-radius: 8px; font-weight: 700; cursor:pointer;">
                    LƯU CÀI ĐẶT
                </button>
            </form>
        </div>
    </div>
@endsection
