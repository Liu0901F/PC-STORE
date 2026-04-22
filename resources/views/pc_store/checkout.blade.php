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

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 30px; align-items: flex-start;">
            
            <!-- User Info Form -->
            <div style="flex: 2; background: #fff; border: 1px solid var(--border); border-radius: 8px; box-shadow: var(--shadow-sm); padding: 30px;">
                <h3 style="margin-bottom: 25px; font-size: 18px; color: var(--text-dark); border-bottom: 1px solid var(--border); padding-bottom: 15px;">Thông Tin Khách Hàng</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Họ tên đầy đủ *</label>
                        <input type="text" name="full_name" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 4px; outline:none;" placeholder="Nguyễn Văn A">
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Số điện thoại *</label>
                        <input type="text" name="phone" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 4px; outline:none;" placeholder="0901234567">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Địa chỉ Email *</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 4px; outline:none;" placeholder="email@gmail.com">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Địa chỉ nhận hàng chi tiết *</label>
                    <input type="text" name="address" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 4px; outline:none;" placeholder="Số nhà, Tên đường, Phường/Xã, Quận/Huyện, Tỉnh/TP">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500; font-size:14px;">Ghi chú thêm (Tùy chọn)</label>
                    <textarea name="note" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 4px; outline:none; font-family: inherit;" placeholder="Ghi chú về thời gian giao hàng..."></textarea>
                </div>
                
                <h3 style="margin-top: 30px; margin-bottom: 15px; font-size: 16px; color: var(--text-dark);">Phương Thức Thanh Toán</h3>
                <div style="border: 1px solid var(--primary); padding: 15px; border-radius: 4px; background: #eff6ff; display:flex; align-items:center; gap: 10px;">
                    <input type="radio" checked>
                    <span style="font-weight: 500; color: var(--primary);">Thanh toán khi nhận hàng (COD)</span>
                </div>
            </div>

            <!-- Order Review -->
            <div style="flex: 1; background: #f9fafb; border: 1px solid var(--border); border-radius: 8px; padding: 25px;">
                <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--text-dark);">Chi Tiết Đơn Hàng</h3>
                
                <div style="border-bottom: 1px solid var(--border); padding-bottom: 20px; margin-bottom: 20px; max-height: 250px; overflow-y: auto;">
                    @foreach($cart as $item)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; align-items:center;">
                        <div style="display:flex; gap: 10px; align-items:center;">
                            <span style="font-weight: 600; color: var(--primary);">x{{ $item['quantity'] }}</span>
                            <span style="font-size: 14px; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $item['name'] }}</span>
                        </div>
                        <span style="font-weight: 600;">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</span>
                    </div>
                    @endforeach
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: var(--text-muted);">
                    <span>Tạm tính</span>
                    <span>{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; color: var(--text-muted);">
                    <span>Phí vận chuyển</span>
                    <span>Miễn phí</span>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 30px; border-top: 1px solid var(--border); padding-top: 15px;">
                    <span style="font-weight: 500; font-size: 16px;">TỔNG THANH TOÁN</span>
                    <span style="font-weight: 700; font-size: 22px; color: var(--secondary);">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>

                <button type="submit" style="width: 100%; background: var(--secondary); color: #fff; padding: 16px; border: none; font-size:16px; border-radius: 4px; font-weight: 700; cursor: pointer; transition: 0.2s;">LIÊN HỆ ĐẶT HÀNG</button>
            </div>
        </div>
    </form>
</div>
@endsection
