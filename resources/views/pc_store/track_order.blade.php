@extends('pc_store.layouts.master')

@section('title', 'Tra cứu đơn hàng')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 100px;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: var(--shadow-pv);">
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 70px; height: 70px; background: #f0f7ff; color: var(--pv-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 30px;">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <h1 style="font-size: 24px; font-weight: 800; color: #1e293b;">Theo dõi đơn hàng</h1>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">Vui lòng nhập mã đơn hàng và số điện thoại bạn đã dùng khi đặt hàng.</p>
        </div>

        @if(session('error'))
        <div style="background: #fef2f2; color: #dc2626; padding: 12px 15px; border-radius: 6px; font-size: 13px; margin-bottom: 20px; border: 1px solid #fee2e2;">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('pc.track_order') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #475569;">Mã đơn hàng *</label>
                <input type="text" name="order_id" required placeholder="Ví dụ: ORD-0001" style="width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; transition: 0.2s;" onfocus="this.style.borderColor='var(--pv-blue)';" onblur="this.style.borderColor='#e2e8f0';">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #475569;">Số điện thoại *</label>
                <input type="text" name="phone" required placeholder="Số điện thoại đặt hàng" style="width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; transition: 0.2s;" onfocus="this.style.borderColor='var(--pv-blue)';" onblur="this.style.borderColor='#e2e8f0';">
            </div>

            <button type="submit" style="width: 100%; background: var(--pv-blue); color: #fff; border: none; padding: 14px; border-radius: 6px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.2s;" onmouseover="this.style.opacity='0.9';" onmouseout="this.style.opacity='1';">
                TRA CỨU NGAY
            </button>
        </form>

        <div style="margin-top: 30px; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            <p style="font-size: 13px; color: var(--text-muted);">
                Bạn đã có tài khoản? <a href="{{ route('pc.login') }}" style="color: var(--pv-blue); font-weight: 600; text-decoration: none;">Đăng nhập</a> để xem đầy đủ lịch sử.
            </p>
        </div>
    </div>
</div>
@endsection
