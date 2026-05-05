@extends('pc_store.layouts.master')

@section('title', 'Lịch sử đơn hàng')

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
                    <a href="{{ route('pc.profile') }}" style="font-size: 12px; color: var(--text-muted);">Sửa hồ sơ</a>
                </div>
            </div>
            
            <a href="{{ route('pc.profile') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; color: var(--text-main); text-decoration: none; border-radius: 4px; font-size: 14px;">
                <i class="fa-regular fa-user" style="width: 20px;"></i> Thông tin tài khoản
            </a>
            <a href="{{ route('pc.order_history') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; background: #f1f5f9; color: var(--pv-blue); text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: 700;">
                <i class="fa-solid fa-list-ul" style="width: 20px;"></i> Quản lý đơn hàng
            </a>
            <a href="{{ route('pc.logout') }}" style="display: flex; align-items: center; gap: 10px; padding: 12px; color: var(--pv-red); text-decoration: none; border-radius: 4px; font-size: 14px; margin-top: 10px;">
                <i class="fa-solid fa-arrow-right-from-bracket" style="width: 20px;"></i> Đăng xuất
            </a>
        </div>

        <!-- Nội dung chính -->
        <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: var(--shadow-pv);">
            <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 25px;">Đơn hàng của tôi</h2>

            @if($orders->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: var(--text-muted); border-bottom: 1px solid #eee; font-size: 13px;">
                        <th style="padding: 12px;">Mã đơn</th>
                        <th style="padding: 12px;">Ngày đặt</th>
                        <th style="padding: 12px;">Tổng tiền</th>
                        <th style="padding: 12px;">Trạng thái</th>
                        <th style="padding: 12px; text-align: right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="border-bottom: 1px solid #fafafa;">
                        <td style="padding: 15px 12px; font-weight: 600; color: var(--pv-blue);">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td style="padding: 15px 12px; font-size: 13px;">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                        <td style="padding: 15px 12px; font-weight: 700; color: var(--pv-red);">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                        <td style="padding: 15px 12px;">
                            @if($order->status == 0) <span style="background: #fffbeb; color: #d97706; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">ĐANG CHỜ</span>
                            @elseif($order->status == 1) <span style="background: #eff6ff; color: #2563eb; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">ĐANG GIAO</span>
                            @elseif($order->status == 2) <span style="background: #f0fdf4; color: #16a34a; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">THÀNH CÔNG</span>
                            @else <span style="background: #fef2f2; color: #dc2626; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">ĐÃ HỦY</span>
                            @endif
                        </td>
                        <td style="padding: 15px 12px; text-align: right;">
                            <a href="{{ route('pc.order_detail', $order->id) }}" style="color: var(--pv-blue); font-size: 13px; font-weight: 500;">Chi tiết</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align: center; padding: 40px;">
                <img src="https://i.imgur.com/83pL6mP.png" style="width: 120px; opacity: 0.3; margin-bottom: 20px;">
                <p style="color: var(--text-muted);">Bạn chưa có đơn hàng nào.</p>
                <a href="{{ route('home') }}" style="display: inline-block; margin-top: 15px; background: var(--pv-blue); color: #fff; padding: 10px 25px; border-radius: 4px; text-decoration: none;">Tiếp tục mua sắm</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
