@extends('admin_pc.layouts.app')

@section('title', 'Quản lý Liên Hệ')

@section('content')
    <h1 class="page-title">Quản lý Liên Hệ & Phản Hồi</h1>

    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass-card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); text-align: left; color: var(--text-muted);">
                    <th style="padding: 12px 16px;">Khách Hàng</th>
                    <th style="padding: 12px 16px;">Nội Dung</th>
                    <th style="padding: 12px 16px;">Ngày Gửi</th>
                    <th style="padding: 12px 16px;">Trạng Thái</th>
                    <th style="padding: 12px 16px; text-align: right;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                    <td style="padding: 16px;">
                        <div style="font-weight: 600;">{{ $contact->name }}</div>
                        <div style="font-size: 13px; color: var(--text-muted);">{{ $contact->email }}</div>
                    </td>
                    <td style="padding: 16px;">
                        <div style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text-muted);">
                            {{ $contact->content }}
                        </div>
                    </td>
                    <td style="padding: 16px; color: var(--text-muted); font-size: 13px;">
                        {{ \Carbon\Carbon::parse($contact->created_at)->format('d/m/Y H:i') }}
                    </td>
                    <td style="padding: 16px;">
                        @if($contact->status == 1)
                            <span class="badge badge-success">Đã liên hệ</span>
                        @else
                            <span class="badge badge-warning">Chưa liên hệ</span>
                        @endif
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <a href="{{ route('pc_admin.contacts.show', $contact->id) }}" class="btn" style="background: rgba(56, 189, 248, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-reply"></i> Phản hồi
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-muted);">Chưa có yêu cầu liên hệ nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div style="margin-top: 20px;">
            {{ $contacts->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
