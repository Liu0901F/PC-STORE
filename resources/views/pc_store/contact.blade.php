@extends('pc_store.layouts.master')

@section('title', 'Liên hệ với PC Store')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; color: var(--text-muted); font-size: 13px;">
        <a href="{{ route('home') }}">Trang chủ</a> <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> <span>Liên hệ</span>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; background: #fff; padding: 40px; border-radius: 8px; box-shadow: var(--shadow-pv);">
        <!-- Information -->
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: var(--pv-blue); margin-bottom: 20px;">Gửi yêu cầu hỗ trợ cho chúng tôi</h1>
            <p style="color: #666; line-height: 1.6; margin-bottom: 30px;">Nếu bạn có thắc mắc về sản phẩm, chính sách bảo hành hoặc cần báo giá cho doanh nghiệp, đừng ngần ngại để lại thông tin. Đội ngũ PC Store sẵn sàng hỗ trợ bạn.</p>
            
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #f1f5f9; display:flex; align-items:center; justify-content:center; color: var(--pv-blue);"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                    <h4 style="font-size: 15px; font-weight: 700;">Địa chỉ</h4>
                    <p style="color: var(--text-muted); font-size: 14px;">123 Đường Công Nghệ, Phường 10, Quận 1, TP. HCM</p>
                </div>
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #f1f5f9; display:flex; align-items:center; justify-content:center; color: var(--pv-blue);"><i class="fa-solid fa-phone"></i></div>
                <div>
                    <h4 style="font-size: 15px; font-weight: 700;">Hotline</h4>
                    <p style="color: var(--text-muted); font-size: 14px;">1800 6867 (Miễn phí)</p>
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #f1f5f9; display:flex; align-items:center; justify-content:center; color: var(--pv-blue);"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <h4 style="font-size: 15px; font-weight: 700;">Email hỗ trợ</h4>
                    <p style="color: var(--text-muted); font-size: 14px;">support@pcstore.com.vn</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div>
            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #10b981; color: #059669; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('pc.contact') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500;">Họ tên của bạn *</label>
                    <input type="text" name="name" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; outline:none;" placeholder="Nguyễn Văn A">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500;">Địa chỉ Email *</label>
                    <input type="email" name="email" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; outline:none;" placeholder="email@example.com">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom:8px; font-weight:500;">Nội dung cần hỗ trợ *</label>
                    <textarea name="content" rows="5" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; outline:none; font-family: inherit;" placeholder="Bạn đang thắc mắc về điều gì?"></textarea>
                </div>

                <button type="submit" style="width:100%; padding:15px; background: var(--pv-blue); color:#fff; border:none; border-radius:4px; font-weight:700; cursor:pointer; font-size:16px;">
                    GỬI YÊU CẦU
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
