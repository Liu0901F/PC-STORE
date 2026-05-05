@extends('admin_pc.layouts.app')

@section('title', 'Quản lý mã giảm giá')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 class="page-title" style="margin-bottom: 0;">Mã giảm giá</h1>
        <a href="{{ route('pc_admin.settings.coupons.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Thêm mã mới
        </a>
    </div>

    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass-card">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Mã</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Loại giảm</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Giá trị</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Đơn tối thiểu</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Hạn sử dụng</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Trạng thái</th>
                    <th style="padding: 15px; font-weight: 600; color: var(--text-muted);">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 15px; font-weight: bold; color: var(--primary-color);">{{ $coupon->code }}</td>
                    <td style="padding: 15px;">
                        @if($coupon->type == 'fixed')
                            <span class="badge badge-warning">Tiền mặt</span>
                        @else
                            <span class="badge badge-new">Phần trăm</span>
                        @endif
                    </td>
                    <td style="padding: 15px; font-weight: 600;">
                        {{ $coupon->type == 'fixed' ? number_format($coupon->value, 0, ',', '.') . 'đ' : $coupon->value . '%' }}
                    </td>
                    <td style="padding: 15px;">{{ number_format($coupon->min_order_value, 0, ',', '.') }}đ</td>
                    <td style="padding: 15px;">{{ $coupon->expiry_date ? date('d/m/Y', strtotime($coupon->expiry_date)) : 'Không giới hạn' }}</td>
                    <td style="padding: 15px;">
                        @if($coupon->status == 1)
                            <span class="badge badge-success">Kích hoạt</span>
                        @else
                            <span class="badge badge-danger">Đã khóa</span>
                        @endif
                    </td>
                    <td style="padding: 15px;">
                        <a href="{{ route('pc_admin.settings.coupons.destroy', $coupon->id) }}" onclick="return confirm('Bạn có chắc chắn muốn xóa mã này?');" style="color: var(--danger); text-decoration: none;">
                            <i class="fa-solid fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 30px; text-align: center; color: var(--text-muted);">
                        Chưa có mã giảm giá nào. Hãy tạo mới ngay!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
