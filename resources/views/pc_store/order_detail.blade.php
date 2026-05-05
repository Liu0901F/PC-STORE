@extends('pc_store.layouts.master')

@section('title', 'Chi tiết đơn hàng #ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <div style="margin-bottom: 25px;">
        <a href="{{ url()->previous() }}" style="color: var(--text-muted); text-decoration: none; font-size: 14px;">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 24px; font-weight: 800;">Chi tiết đơn hàng #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
        <div>
            @if($order->status == 0) <span style="background: #fffbeb; color: #d97706; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid #fde68a;">ĐANG CHỜ XÁC NHẬN</span>
            @elseif($order->status == 1) <span style="background: #eff6ff; color: #2563eb; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid #bfdbfe;">ĐANG GIAO HÀNG</span>
            @elseif($order->status == 2) <span style="background: #f0fdf4; color: #16a34a; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid #bbf7d0;">GIAO HÀNG THÀNH CÔNG</span>
            @else <span style="background: #fef2f2; color: #dc2626; padding: 6px 15px; border-radius: 20px; font-size: 13px; font-weight: 700; border: 1px solid #fecaca;">ĐÃ HỦY ĐƠN</span>
            @endif
        </div>
    </div>

    <!-- Tiến trình đơn hàng -->
    <div style="background: #fff; padding: 40px; border-radius: 12px; box-shadow: var(--shadow-pv); margin-bottom: 30px; display: flex; justify-content: space-between; position: relative;">
        <div style="position: absolute; top: 58px; left: 10%; right: 10%; height: 2px; background: #e2e8f0; z-index: 1;"></div>
        
        @php
            $steps = [
                ['icon' => 'fa-clipboard-list', 'title' => 'Đã đặt hàng', 'active' => true],
                ['icon' => 'fa-check-double', 'title' => 'Đã xác nhận', 'active' => $order->status >= 1 || $order->status == 2],
                ['icon' => 'fa-truck', 'title' => 'Đang giao', 'active' => $order->status == 1 || $order->status == 2],
                ['icon' => 'fa-box-open', 'title' => 'Đã giao', 'active' => $order->status == 2],
            ];
        @endphp

        @foreach($steps as $index => $step)
        <div style="text-align: center; width: 20%; z-index: 2;">
            <div style="width: 40px; height: 40px; border-radius: 50%; background: {{ $step['active'] ? 'var(--pv-blue)' : '#fff' }}; color: {{ $step['active'] ? '#fff' : '#cbd5e1' }}; border: 2px solid {{ $step['active'] ? 'var(--pv-blue)' : '#e2e8f0' }}; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                <i class="fa-solid {{ $step['icon'] }}"></i>
            </div>
            <div style="font-size: 12px; font-weight: 600; color: {{ $step['active'] ? '#1e293b' : '#94a3b8' }};">{{ $step['title'] }}</div>
        </div>
        @endforeach
    </div>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
        <!-- Danh sách sản phẩm -->
        <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: var(--shadow-pv);">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">Sản phẩm đã mua</h3>
            @foreach($order->details as $item)
            <div style="display: flex; gap: 15px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #fafafa;">
                @php $pImg = Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('images/'.$item->product->image); @endphp
                <img src="{{ $pImg }}" style="width: 80px; height: 80px; object-fit: contain; border: 1px solid #f1f5f9; border-radius: 6px;">
                <div style="flex: 1;">
                    <a href="{{ route('product.detail', $item->product->slug) }}" style="text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; display: block; margin-bottom: 5px;">{{ $item->product->name }}</a>
                    <div style="font-size: 13px; color: var(--text-muted);">Số lượng: {{ $item->quantity }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-weight: 700; color: var(--pv-red);">{{ number_format($item->price, 0, ',', '.') }}đ</div>
                    <div style="font-size: 12px; color: #94a3b8; text-decoration: line-through;">{{ number_format($item->product->price, 0, ',', '.') }}đ</div>
                </div>
            </div>
            @endforeach

            <div style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #64748b; font-size: 14px;">
                    <span>Tiền hàng:</span>
                    <span>{{ number_format($order->total_price - $order->shipping_fee + $order->discount_amount, 0, ',', '.') }}đ</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #64748b; font-size: 14px;">
                    <span>Phí vận chuyển:</span>
                    <span>+ {{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
                </div>
                @if($order->discount_amount > 0)
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #ef4444; font-size: 14px; font-weight: 600;">
                    <span>Giảm giá ({{ $order->coupon_code }}):</span>
                    <span>- {{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 2px solid #f1f5f9;">
                    <span style="font-size: 16px; font-weight: 700;">Tổng thanh toán:</span>
                    <span style="font-size: 24px; font-weight: 800; color: var(--pv-red);">{{ number_format($order->total_price, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>

        <!-- Thông tin vận chuyển -->
        <div>
            <div style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: var(--shadow-pv); margin-bottom: 20px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 15px;">Thông tin nhận hàng</h3>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 12px; color: var(--text-muted); display: block;">Người nhận:</label>
                    <div style="font-weight: 600;">{{ $order->full_name }}</div>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 12px; color: var(--text-muted); display: block;">Số điện thoại:</label>
                    <div style="font-weight: 600;">{{ $order->phone }}</div>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 12px; color: var(--text-muted); display: block;">Email:</label>
                    <div style="font-weight: 600;">{{ $order->email }}</div>
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block;">Địa chỉ nhận hàng:</label>
                    <div style="font-weight: 600;">{{ $order->address }}</div>
                </div>
            </div>

            <div style="background: #f8fafc; border: 1px dashed #cbd5e1; padding: 20px; border-radius: 12px;">
                <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 10px;">Ghi chú từ khách hàng</h3>
                <p style="font-size: 13px; color: #475569; font-style: italic;">
                    {{ $order->note ?: 'Không có ghi chú' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
