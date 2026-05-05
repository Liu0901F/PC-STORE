@extends('admin_pc.layouts.app')
@section('title', 'Chat với ' . ($chat->user->name ?? $chat->guest_name ?? 'Khách'))

@section('content')
@php
    $name = $chat->user_id ? ($chat->user->name ?? 'Người dùng') : ($chat->guest_name ?: 'Khách vãng lai');
@endphp
<style>
    .chat-shell {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 160px);
        min-height: 500px;
    }
    .chat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        flex-shrink: 0;
    }
    .chat-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: rgba(15,23,42,0.3);
    }
    .chat-footer {
        padding: 16px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }
    .msg-bubble {
        max-width: 70%;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        position: relative;
    }
    .msg-user  { background: rgba(255,255,255,0.07); color: var(--text); border-radius: 12px 12px 12px 2px; align-self: flex-start; }
    .msg-admin { background: linear-gradient(135deg,#6366f1,#8b5cf6); color: #fff; border-radius: 12px 12px 2px 12px; align-self: flex-end; }
    .msg-time  { font-size: 11px; opacity: 0.55; margin-top: 4px; }
    .msg-sender-label { font-size: 11px; font-weight: 600; margin-bottom: 4px; color: var(--text-muted); }
    .chat-input {
        flex: 1;
        background: rgba(15,23,42,0.6);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: var(--text);
        padding: 12px 16px;
        font-size: 14px;
        resize: none;
        outline: none;
        font-family: inherit;
        transition: border-color 0.2s;
    }
    .chat-input:focus { border-color: var(--primary); }
    .btn-send {
        padding: 0 24px;
        background: linear-gradient(135deg,var(--primary), #818cf8);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-send:hover { opacity: 0.88; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg,#6366f1,#8b5cf6); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
</style>

<div style="margin-bottom: 16px;">
    <a href="{{ route('pc_admin.chats.index') }}" style="color: var(--text-muted); font-size: 13px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
    </a>
</div>

<div class="card chat-shell">
    <!-- Header -->
    <div class="chat-header">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div class="avatar-sm">{{ strtoupper(substr($name, 0, 1)) }}</div>
            <div>
                <div style="font-weight: 700; font-size: 15px;">{{ $name }}</div>
                <div style="font-size: 12px; color: var(--text-muted);">
                    {{ $chat->user_id ? '👤 Thành viên đã đăng ký' : '👥 Khách vãng lai' }}
                    &nbsp;·&nbsp; {{ $chat->messages->count() }} tin nhắn
                </div>
            </div>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            @if($chat->status === 'open')
                <a href="{{ route('pc_admin.chats.close', $chat->id) }}"
                   style="padding: 7px 14px; background: rgba(239,68,68,0.1); color: #ef4444; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none;">
                    <i class="fa-solid fa-xmark"></i> Đóng hội thoại
                </a>
            @else
                <span style="color: var(--text-muted); font-size: 13px;">⚫ Đã đóng</span>
            @endif
        </div>
    </div>

    <!-- Messages body -->
    <div class="chat-body" id="chat-body">
        @forelse($chat->messages as $msg)
            <div style="display: flex; flex-direction: column; align-items: {{ $msg->sender === 'admin' ? 'flex-end' : 'flex-start' }};">
                <div class="msg-sender-label">{{ $msg->sender === 'admin' ? '🛡️ Admin' : '👤 ' . $name }}</div>
                <div class="msg-bubble {{ $msg->sender === 'admin' ? 'msg-admin' : 'msg-user' }}">
                    {{ $msg->message }}
                    <div class="msg-time">{{ $msg->created_at->format('H:i · d/m') }}</div>
                </div>
            </div>
        @empty
            <div style="text-align: center; color: var(--text-muted); margin: auto;">Chưa có tin nhắn nào.</div>
        @endforelse
    </div>

    <!-- Footer input -->
    @if($chat->status === 'open')
    <div class="chat-footer">
        <textarea id="reply-input" class="chat-input" rows="2" placeholder="Nhập tin nhắn trả lời..."></textarea>
        <button class="btn-send" id="send-btn">
            <i class="fa-solid fa-paper-plane"></i> Gửi
        </button>
    </div>
    @else
    <div class="chat-footer" style="justify-content: center; color: var(--text-muted); font-size: 14px;">
        Cuộc hội thoại đã đóng.
    </div>
    @endif
</div>

<script>
const chatId    = {{ $chat->id }};
const replyUrl  = "{{ route('pc_admin.chats.reply', $chat->id) }}";
const pollUrl   = "{{ route('pc_admin.chats.messages', $chat->id) }}";
const csrfToken = "{{ csrf_token() }}";
let lastCount   = {{ $chat->messages->count() }};

const body    = document.getElementById('chat-body');
const input   = document.getElementById('reply-input');
const sendBtn = document.getElementById('send-btn');

function scrollToBottom() {
    body.scrollTop = body.scrollHeight;
}
scrollToBottom();

function renderMessage(msg) {
    const isAdmin = msg.sender === 'admin';
    const time = new Date(msg.created_at).toLocaleTimeString('vi-VN', {hour:'2-digit', minute:'2-digit'});
    return `<div style="display:flex; flex-direction:column; align-items:${isAdmin ? 'flex-end' : 'flex-start'};">
        <div class="msg-sender-label">${isAdmin ? '🛡️ Admin' : '👤 {{ $name }}'}</div>
        <div class="msg-bubble ${isAdmin ? 'msg-admin' : 'msg-user'}">
            ${msg.message.replace(/</g,'&lt;').replace(/>/g,'&gt;')}
            <div class="msg-time">${time}</div>
        </div>
    </div>`;
}

// Gửi tin nhắn
if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
        const msg = input.value.trim();
        if (!msg) return;
        sendBtn.disabled = true;
        try {
            const res = await fetch(replyUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
                body: JSON.stringify({ message: msg }),
            });
            if (res.ok) {
                const data = await res.json();
                body.insertAdjacentHTML('beforeend', renderMessage(data.message));
                input.value = '';
                scrollToBottom();
                lastCount++;
            }
        } finally {
            sendBtn.disabled = false;
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendBtn.click(); }
    });
}

// Auto-poll tin nhắn mới
async function pollMessages() {
    try {
        const res  = await fetch(pollUrl);
        const data = await res.json();
        if (data.messages.length > lastCount) {
            const newMsgs = data.messages.slice(lastCount);
            newMsgs.forEach(m => body.insertAdjacentHTML('beforeend', renderMessage(m)));
            lastCount = data.messages.length;
            scrollToBottom();
        }
    } catch {}
}
setInterval(pollMessages, 4000);
</script>
@endsection
