@extends('admin_pc.layouts.app')
@section('title', 'Quản lý Chat')

@section('content')
<style>
    .chat-list-table { width: 100%; border-collapse: collapse; }
    .chat-list-table th, .chat-list-table td { padding: 12px 16px; border-bottom: 1px solid var(--border); font-size: 14px; text-align: left; }
    .chat-list-table th { font-weight: 600; color: var(--text-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
    .chat-list-table tr:hover td { background: rgba(99, 102, 241, 0.04); }
    .badge-unread { display: inline-block; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 10px; min-width: 20px; text-align: center; }
    .badge-open   { display: inline-block; background: rgba(34,197,94,0.12); color: #16a34a; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
    .badge-closed { display: inline-block; background: rgba(100,116,139,0.12); color: #64748b; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg,#6366f1,#8b5cf6); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
    .name-wrap { display: flex; align-items: center; gap: 10px; }
    .last-msg   { color: var(--text-muted); font-size: 13px; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div>
        <h2 style="font-size: 22px; font-weight: 700;">💬 Quản lý Chat</h2>
        <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
            Tổng chưa đọc: <strong style="color:#ef4444;">{{ $totalUnread }}</strong> tin nhắn
        </p>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3); color:#16a34a; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="card">
    @if($chats->count() > 0)
    <table class="chat-list-table">
        <thead>
            <tr>
                <th>Khách hàng</th>
                <th>Tin nhắn cuối</th>
                <th>Thời gian</th>
                <th>Trạng thái</th>
                <th>Chưa đọc</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($chats as $chat)
            @php
                $name = $chat->user_id ? ($chat->user->name ?? 'Người dùng') : ($chat->guest_name ?: 'Khách vãng lai');
                $unread = $chat->unreadAdminCount();
            @endphp
            <tr>
                <td>
                    <div class="name-wrap">
                        <div class="avatar-sm">{{ strtoupper(substr($name, 0, 1)) }}</div>
                        <div>
                            <div style="font-weight: 600;">{{ $name }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                {{ $chat->user_id ? '👤 Thành viên' : '👥 Khách vãng lai' }}
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="last-msg">
                        {{ $chat->latestMessage?->message ?? '(chưa có tin nhắn)' }}
                    </span>
                </td>
                <td style="color: var(--text-muted); font-size: 13px; white-space: nowrap;">
                    {{ $chat->last_message_at?->diffForHumans() ?? $chat->created_at->diffForHumans() }}
                </td>
                <td>
                    @if($chat->status === 'open')
                        <span class="badge-open">🟢 Đang mở</span>
                    @else
                        <span class="badge-closed">⚫ Đã đóng</span>
                    @endif
                </td>
                <td>
                    @if($unread > 0)
                        <span class="badge-unread">{{ $unread }}</span>
                    @else
                        <span style="color: var(--text-muted); font-size: 13px;">—</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('pc_admin.chats.show', $chat->id) }}"
                       style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: var(--primary); color: #fff; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none;">
                        <i class="fa-solid fa-reply"></i> Trả lời
                    </a>
                    <form action="{{ route('pc_admin.chats.destroy', $chat->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Xóa cuộc hội thoại này?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="margin-left: 6px; padding: 6px 12px; background: rgba(239,68,68,0.1); color: #ef4444; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding: 16px;">{{ $chats->links() }}</div>
    @else
    <div style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
        <i class="fa-regular fa-comment-dots" style="font-size: 48px; margin-bottom: 16px; display: block; opacity: 0.4;"></i>
        <p>Chưa có cuộc hội thoại nào.</p>
    </div>
    @endif
</div>
@endsection
