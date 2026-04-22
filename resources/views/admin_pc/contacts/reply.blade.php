@extends('admin_pc.layouts.app')

@section('title', 'Phản hồi liên hệ')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.contacts.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Chi Tiết & Phản Hồi Liên Hệ</h1>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Thông tin khách gửi -->
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Nội dung khách gửi</h3>
            
            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px; display:block;">Họ tên khách hàng:</label>
                <div style="font-weight: 600;">{{ $contact->name }}</div>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px; display:block;">Địa chỉ Email:</label>
                <div style="font-weight: 600;">{{ $contact->email }}</div>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="color: var(--text-muted); font-size: 13px; display:block;">Ngày gửi:</label>
                <div>{{ \Carbon\Carbon::parse($contact->created_at)->format('d/m/Y H:i:s') }}</div>
            </div>

            <div style="padding: 15px; background: rgba(255,255,255,0.03); border-radius: 8px; border: 1px solid var(--border-color);">
                <label style="color: var(--text-muted); font-size: 12px; display:block; margin-bottom: 10px;">Nội dung yêu cầu:</label>
                <div style="line-height: 1.6;">{{ $contact->content }}</div>
            </div>
        </div>

        <!-- Form phản hồi -->
        <div class="glass-card">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">Phản hồi cho khách</h3>
            
            <form action="{{ route('pc_admin.contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 500;">Nội dung phản hồi *</label>
                    <textarea name="reply" rows="8" required style="width: 100%; padding: 15px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-family: inherit;">{{ $contact->reply }}</textarea>
                </div>

                <div style="background: rgba(56, 189, 248, 0.1); padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 13px; color: var(--primary-color);">
                    <i class="fa-solid fa-info-circle"></i> Khi bạn nhấn nút bên dưới, trạng thái sẽ tự động chuyển thành <strong>"Đã liên hệ"</strong>.
                </div>

                <button type="submit" style="width: 100%; padding: 15px; background: var(--primary-color); color: #fff; border:none; border-radius: 8px; font-weight: 700; cursor:pointer; font-size: 16px;">
                    CẬP NHẬT PHẢN HỒI
                </button>
            </form>
        </div>
    </div>
@endsection
