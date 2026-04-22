@extends('admin.layout.master')

@section('content')
<div id="content" class="space-top-none">
    <div class="main-content">
        <div class="space60">&nbsp;</div>
        <div class="container">
            <h2 style="margin-bottom: 30px;">Bảng điều khiển quản trị</h2>
            
            <div class="row">
                <!-- Thống kê sản phẩm -->
                <div class="col-sm-4">
                    <div style="background: #f1f5f9; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <i class="fa fa-cubes" style="font-size: 40px; color: #3b82f6; margin-bottom: 15px;"></i>
                        <h4 style="font-size: 18px; color: #64748b;">Tổng sản phẩm</h4>
                        <p style="font-size: 32px; font-weight: 700; color: #1e293b;">{{ $total_products }}</p>
                        <a href="{{ route('product.index') }}" style="color: #3b82f6; font-size: 14px; text-decoration: none;">Quản lý ngay →</a>
                    </div>
                </div>

                <!-- Thống kê loại sản phẩm -->
                <div class="col-sm-4">
                    <div style="background: #f1f5f9; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <i class="fa fa-list" style="font-size: 40px; color: #10b981; margin-bottom: 15px;"></i>
                        <h4 style="font-size: 18px; color: #64748b;">Loại sản phẩm</h4>
                        <p style="font-size: 32px; font-weight: 700; color: #1e293b;">{{ $total_types }}</p>
                        <a href="{{ route('typeproduct.index') }}" style="color: #10b981; font-size: 14px; text-decoration: none;">Quản lý ngay →</a>
                    </div>
                </div>

                <!-- Thống kê người dùng -->
                <div class="col-sm-4">
                    <div style="background: #f1f5f9; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                        <i class="fa fa-users" style="font-size: 40px; color: #f59e0b; margin-bottom: 15px;"></i>
                        <h4 style="font-size: 18px; color: #64748b;">Khách hàng</h4>
                        <p style="font-size: 32px; font-weight: 700; color: #1e293b;">{{ $total_users }}</p>
                        <a href="{{ route('user.index') }}" style="color: #f59e0b; font-size: 14px; text-decoration: none;">Quản lý ngay →</a>
                    </div>
                </div>
            </div>

            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12">
                    <div style="background: #fff; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h4 style="margin-bottom: 15px;">Chào mừng bạn đến với hệ thống Quản trị!</h4>
                        <p>Tại đây bạn có thể quản lý tất cả các hoạt động của cửa hàng bánh ngọt của mình. Hãy chọn một mục ở phía trên để bắt đầu làm việc.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
