@extends('admin_pc.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="page-title">Tổng quan hệ thống</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Tổng Đơn Hàng</div>
            <div class="stat-value">{{ number_format($total_orders) }}</div>
            <div style="font-size: 12px; color: var(--primary-color); margin-top: 8px;"><i class="fa-solid fa-arrow-trend-up"></i> +{{ $total_orders > 0 ? 1 : 0 }} đơn mới hôm nay</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Doanh Thu (Thực thu)</div>
            <div class="stat-value">{{ number_format($total_revenue, 0, ',', '.') }}đ</div>
            <div style="font-size: 12px; color: var(--success); margin-top: 8px;">Dựa trên đơn đã giao</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tổng Sản Phẩm</div>
            <div class="stat-value">{{ number_format($total_products) }}</div>
            <div style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">Đang kinh doanh</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Khách Hàng</div>
            <div class="stat-value">{{ number_format($total_users) }}</div>
            <div style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">Tài khoản đăng ký</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; margin-top: 24px;">
        <!-- Đơn hàng gần đây -->
        <div class="glass-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: 700;">Đơn hàng mới nhất</h3>
                <a href="{{ route('pc_admin.orders.index') }}" style="color: var(--primary-color); font-size: 13px; text-decoration: none;">Xem tất cả</a>
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                        <th style="padding: 12px 0;">Mã</th>
                        <th style="padding: 12px 0;">Khách hàng</th>
                        <th style="padding: 12px 0;">Số tiền</th>
                        <th style="padding: 12px 0;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_orders as $order)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                        <td style="padding: 14px 0; color: var(--primary-color); font-weight: 600;">#{{ $order->id }}</td>
                        <td style="padding: 14px 0;">{{ $order->full_name }}</td>
                        <td style="padding: 14px 0;">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                        <td style="padding: 14px 0;">
                            @if($order->status == 0) <span class="badge badge-warning">Mới</span>
                            @elseif($order->status == 1) <span class="badge badge-primary">Giao hàng</span>
                            @elseif($order->status == 2) <span class="badge badge-success">Thành công</span>
                            @else <span class="badge badge-danger">Hủy</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Tin nhắn mới -->
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: 700;">Thông báo nhanh</h3>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div style="background: rgba(56, 189, 248, 0.1); border-left: 4px solid var(--primary-color); padding: 15px; border-radius: 4px;">
                    <div style="font-weight: 600; color: var(--primary-color); margin-bottom: 5px;">Yêu cầu hỗ trợ mới</div>
                    <div style="font-size: 13px;">Bạn đang có <strong>{{ $new_contacts }}</strong> yêu cầu liên hệ chưa phản hồi.</div>
                    <a href="{{ route('pc_admin.contacts.index') }}" style="display: inline-block; margin-top: 10px; font-size: 12px; color: var(--text-main); font-weight: 700;">Xử lý ngay →</a>
                </div>
                
                <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); padding: 15px; border-radius: 4px;">
                    <div style="font-weight: 600; color: var(--success); margin-bottom: 5px;">Mục tiêu doanh thu</div>
                    <div style="font-size: 13px;">Cửa hàng đang hoạt động ổn định với {{ $total_products }} sản phẩm.</div>
                </div>
            </div>
        </div>
    </div>
@endsection
