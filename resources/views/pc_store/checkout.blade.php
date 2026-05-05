@extends('pc_store.layouts.master')

@section('title', 'Thanh Toán Đơn Hàng')

@section('content')
<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <h2 class="section-title">ĐẶT HÀNG & THANH TOÁN</h2>

    @if($errors->any())
    <div style="background: #fef2f2; color: #b91c1c; border: 1px solid #ef4444; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        <ul style="margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('error'))
    <div style="background: #fff1f2; color: #e11d48; border: 1px solid #fda4af; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px; font-weight: 500;">
        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
    </div>
    @endif

    <div style="display: flex; gap: 30px; align-items: flex-start;">
        
        <!-- User Info Form -->
        <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" style="flex: 2;">
            @csrf
            <div style="background: #fff; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: var(--shadow-pv); padding: 30px;">
                <h3 style="margin-bottom: 25px; font-size: 18px; color: var(--text-main); border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Thông Tin Khách Hàng</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Họ tên đầy đủ *</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="Nguyễn Văn A">
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Số điện thoại *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="0901234567">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Địa chỉ Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="email@gmail.com">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Địa chỉ nhận hàng chi tiết *</label>
                    <input type="text" name="address" value="{{ old('address') }}" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="Số nhà, Tên đường, Phường/Xã, Quận/Huyện, Tỉnh/TP">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Ghi chú thêm (Tùy chọn)</label>
                    <textarea name="note" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px; outline:none; font-family: inherit;" placeholder="Ghi chú về thời gian giao hàng...">{{ old('note') }}</textarea>
                </div>
                
                <h3 style="margin-top: 30px; margin-bottom: 15px; font-size: 16px; color: var(--text-main);">Phương Thức Thanh Toán</h3>
                <div style="border: 1px solid var(--pv-blue); padding: 15px; border-radius: 4px; background: #eff6ff; display:flex; align-items:center; gap: 10px;">
                    <input type="radio" checked>
                    <span style="font-weight: 500; color: var(--pv-blue);">Thanh toán khi nhận hàng (COD)</span>
                </div>
            </div>
        </form>

        <!-- Order Review -->
            <div style="flex: 1; background: #f9fafb; border: 1px solid var(--border-color); border-radius: 8px; padding: 25px;">
                <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--text-main);">Chi Tiết Đơn Hàng</h3>
                
                <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 20px; max-height: 250px; overflow-y: auto;">
                    @foreach($cart as $item)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; align-items:center;">
                        <div style="display:flex; gap: 10px; align-items:center;">
                            <span style="font-weight: 600; color: var(--pv-blue);">x{{ $item['quantity'] }}</span>
                            <span style="font-size: 14px; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $item['name'] }}</span>
                        </div>
                        <span style="font-weight: 600;">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</span>
                    </div>
                    @endforeach
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; color: var(--text-muted); font-size: 14px;">
                    <span>Tạm tính hàng hóa:</span>
                    <span>{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>

                <!-- Voucher Section -->
                <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
                    <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 10px; color: #475569;">Mã giảm giá</h4>
                    <form action="{{ route('apply_coupon') }}" method="POST" style="display: flex; gap: 8px;">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Nhập mã..." value="{{ $couponCode }}" style="flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 4px; outline: none; font-size: 13px;">
                        <button type="submit" style="background: var(--pv-blue); color: #fff; border: none; padding: 0 12px; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 12px;">ÁP DỤNG</button>
                    </form>
                    @if($couponCode)
                        <div style="margin-top: 8px; font-size: 12px; color: #10b981; font-weight: 600;">
                            <i class="fa-solid fa-circle-check"></i> Đã áp dụng mã: {{ $couponCode }}
                        </div>
                    @endif
                </div>

                <!-- Price Summary -->
                <div style="border-top: 1px solid #eee; padding-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: #64748b; font-size: 14px;">
                        <span>Tiền hàng:</span>
                        <span>{{ number_format($total, 0, ',', '.') }}đ</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: #64748b; font-size: 14px;">
                        <span>Phí vận chuyển:</span>
                        <span>+ {{ number_format($shipping, 0, ',', '.') }}đ</span>
                    </div>
                    @if($discount > 0)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: #ef4444; font-size: 14px; font-weight: 600;">
                        <span>Giảm giá:</span>
                        <span>- {{ number_format($discount, 0, ',', '.') }}đ</span>
                    </div>
                    @endif
                    
                    <div style="display: flex; flex-direction: column; align-items: flex-end; margin-top: 20px; padding-top: 15px; border-top: 2px solid #f1f5f9;">
                        <span style="font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 5px;">TỔNG THANH TOÁN:</span>
                        <span style="font-size: 26px; font-weight: 800; color: var(--pv-red); line-height: 1;">{{ number_format($grandTotal, 0, ',', '.') }}đ</span>
                    </div>
                </div>

                <button type="submit" form="checkout-form" style="width: 100%; background: var(--pv-red); color: #fff; border: none; padding: 16px; border-radius: 6px; font-size: 18px; font-weight: 800; cursor: pointer; margin-top: 25px; text-transform: uppercase; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);">
                    Xác nhận đặt hàng
                </button>
            </div>
    </div>
</div>
@endsection
