@extends('admin_pc.layouts.app')

@section('title', 'Quản lý Đơn Hàng')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 class="page-title" style="margin-bottom: 0;">Quản lý Đơn Hàng</h1>
    </div>

    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass-card" style="padding: 0;">
        
        <!-- Tabs Styles -->
        <style>
            .order-tabs {
                display: flex;
                border-bottom: 1px solid var(--border-color);
                padding: 0 24px;
                overflow-x: auto;
            }
            .order-tab {
                padding: 16px 20px;
                color: var(--text-muted);
                text-decoration: none;
                font-weight: 500;
                border-bottom: 2px solid transparent;
                transition: all 0.3s;
                position: relative;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .order-tab:hover {
                color: var(--text-main);
            }
            .order-tab.active {
                color: var(--primary-color);
                border-bottom-color: var(--primary-color);
            }
            .tab-badge {
                background: rgba(255,255,255,0.1);
                color: var(--text-main);
                padding: 2px 8px;
                border-radius: 12px;
                font-size: 0.75rem;
            }
            .order-tab.active .tab-badge {
                background: var(--primary-color);
                color: white;
            }
            
            /* Action Dropdown */
            .action-select {
                background: rgba(30, 41, 59, 0.8);
                color: var(--text-main);
                border: 1px solid var(--border-color);
                padding: 6px 12px;
                border-radius: 6px;
                outline: none;
            }
            .action-select:focus { border-color: var(--primary-color); }
        </style>

        <!-- Tabs Navigation -->
        <div class="order-tabs">
            <a href="{{ route('pc_admin.orders.index', ['tab' => 'new']) }}" class="order-tab {{ $tab == 'new' ? 'active' : '' }}">
                Đơn Mới <span class="tab-badge">{{ $counts['new'] }}</span>
            </a>
            <a href="{{ route('pc_admin.orders.index', ['tab' => 'delivering']) }}" class="order-tab {{ $tab == 'delivering' ? 'active' : '' }}">
                Đang Giao <span class="tab-badge">{{ $counts['delivering'] }}</span>
            </a>
            <a href="{{ route('pc_admin.orders.index', ['tab' => 'delivered']) }}" class="order-tab {{ $tab == 'delivered' ? 'active' : '' }}">
                Đã Giao <span class="tab-badge">{{ $counts['delivered'] }}</span>
            </a>
            <a href="{{ route('pc_admin.orders.index', ['tab' => 'cancelled']) }}" class="order-tab {{ $tab == 'cancelled' ? 'active' : '' }}">
                Đã Hủy <span class="tab-badge">{{ $counts['cancelled'] }}</span>
            </a>
        </div>

        <!-- Table Data -->
        <div style="padding: 24px; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color); text-align: left; color: var(--text-muted);">
                        <th style="padding: 12px 16px; font-weight: 500;">Mã Đơn</th>
                        <th style="padding: 12px 16px; font-weight: 500;">Khách Hàng (SĐT)</th>
                        <th style="padding: 12px 16px; font-weight: 500;">Ngày Đặt</th>
                        <th style="padding: 12px 16px; font-weight: 500;">Tổng Tiền</th>
                        <th style="padding: 12px 16px; font-weight: 500; text-align: center;">Thao Tác Trạng Thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                        <td style="padding: 16px; font-weight: 600; color: var(--primary-color);">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td style="padding: 16px;">
                            <div>{{ $order->full_name }}</div>
                            <div style="color: var(--text-muted); font-size: 0.85rem;">{{ $order->phone }}</div>
                        </td>
                        <td style="padding: 16px; color: var(--text-muted);">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                        <td style="padding: 16px; font-weight: 600;">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                        <td style="padding: 16px; text-align: center;">
                            <div style="display: flex; gap: 10px; justify-content: center; align-items: center;">
                                <a href="{{ route('pc_admin.orders.show', $order->id) }}" class="btn" style="background: rgba(56, 189, 248, 0.1); color: var(--primary-color); padding: 5px 10px; border-radius: 4px; font-size: 13px;">
                                    <i class="fa-solid fa-eye"></i> Chi tiết
                                </a>
                                <!-- Dropdown Update Status -->
                                <select class="action-select" onchange="window.location.href=this.value" style="font-size: 13px;">
                                    <option value="" disabled selected>-- Trạng thái --</option>
                                    @if($order->status != 0) <option value="{{ route('pc_admin.orders.update_status', [$order->id, 0]) }}">Mới</option> @endif
                                    @if($order->status != 1) <option value="{{ route('pc_admin.orders.update_status', [$order->id, 1]) }}">Đang giao</option> @endif
                                    @if($order->status != 2) <option value="{{ route('pc_admin.orders.update_status', [$order->id, 2]) }}">Đã giao</option> @endif
                                    @if($order->status != 3) <option value="{{ route('pc_admin.orders.update_status', [$order->id, 3]) }}">Hủy đơn</option> @endif
                                </select>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-muted);">
                            <i class="fa-solid fa-box-open" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.5;"></i>
                            <p>Không có đơn hàng nào trong phân loại này.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination (if needed) -->
            <div style="margin-top: 20px;">
                {{ $orders->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
