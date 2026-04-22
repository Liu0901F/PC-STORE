@extends('admin_pc.layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.orders.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách đơn hàng</a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="page-title" style="margin-bottom: 0;">Đơn hàng #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <div>
            @if($order->status == 0)
                <a href="{{ route('pc_admin.orders.update_status', ['id' => $order->id, 'status' => 1]) }}" class="btn" style="background: var(--primary-color); color: #fff;">Xác nhận & Giao hàng</a>
            @endif
            @if($order->status == 1)
                <a href="{{ route('pc_admin.orders.update_status', ['id' => $order->id, 'status' => 2]) }}" class="btn" style="background: var(--success); color: #fff;">Đã giao hàng thành công</a>
            @endif
            <a href="{{ route('pc_admin.orders.update_status', ['id' => $order->id, 'status' => 3]) }}" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;" onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- Khách hàng -->
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Thông tin khách hàng</h3>
            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px;">Họ và tên:</label>
                <div style="font-weight: 600;">{{ $order->full_name }}</div>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px;">Số điện thoại:</label>
                <div style="font-weight: 600;">{{ $order->phone }}</div>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px;">Email:</label>
                <div>{{ $order->email }}</div>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px;">Địa chỉ:</label>
                <div style="font-size: 14px;">{{ $order->address }}</div>
            </div>
            <div style="padding: 10px; background: rgba(255,255,255,0.05); border-radius: 6px;">
                <label style="color: var(--text-muted); font-size: 11px; display:block;">Ghi chú từ khách:</label>
                <div style="font-style: italic; font-size: 13px;">{{ $order->note ?? 'Không có ghi chú' }}</div>
            </div>
        </div>

        <!-- Sản phẩm -->
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Sản phẩm trong đơn hàng</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                        <th style="padding: 10px;">SP</th>
                        <th style="padding: 10px;">Giá</th>
                        <th style="padding: 10px;">SL</th>
                        <th style="padding: 10px; text-align: right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderDetails as $detail)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                        <td style="padding: 12px 10px;">
                            <div style="font-weight: 500;">{{ $detail->product->name }}</div>
                        </td>
                        <td style="padding: 12px 10px;">{{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td style="padding: 12px 10px;">x{{ $detail->quantity }}</td>
                        <td style="padding: 12px 10px; text-align: right; font-weight: 600; color: var(--primary-color);">
                            {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top: 30px; text-align: right; border-top: 2px solid var(--border-color); padding-top: 20px;">
                <div style="color: var(--text-muted); margin-bottom: 5px;">TỔNG CỘNG THANH TOÁN</div>
                <div style="color: #ef4444; font-size: 32px; font-weight: 800;">{{ number_format($order->total_price, 0, ',', '.') }} đ</div>
            </div>
        </div>
    </div>
@endsection
