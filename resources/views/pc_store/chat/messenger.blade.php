<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messenger - Hỗ trợ trực tuyến</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: #ffffff; overflow: hidden; }
        :root { --border-color: #e5e5e5; --text-muted: #65676B; }

        .ms-container { display: flex; height: 100vh; background: #ffffff; width: 100vw; }
        .ms-sidebar { width: 340px; border-right: 1px solid var(--border-color); display: flex; flex-direction: column; background: #ffffff; flex-shrink: 0; }
        .ms-sidebar-header { padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .ms-sidebar-title { font-size: 24px; font-weight: 700; color: #050505; }
        .ms-search-bar { padding: 0 16px 12px; }
        .ms-search-input { width: 100%; padding: 10px 16px 10px 36px; background: #f0f2f5; border-radius: 20px; border: none; outline: none; font-size: 14px; background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="%2365676b"><path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/></svg>'); background-repeat: no-repeat; background-position: 12px center; }
        .ms-chat-list { flex: 1; overflow-y: auto; padding: 0 8px; }
        .ms-chat-item { display: flex; align-items: center; padding: 10px 8px; border-radius: 8px; cursor: pointer; transition: background 0.2s; background: #eaf3ff; }
        .ms-chat-avatar { width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #00B2FF, #006AFF); color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .ms-chat-info { margin-left: 12px; flex: 1; overflow: hidden; }
        .ms-chat-name { font-weight: 600; font-size: 15px; color: #050505; margin-bottom: 4px; }
        .ms-chat-preview { font-size: 13px; color: #65676B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .ms-main { flex: 1; display: flex; flex-direction: column; background: #ffffff; min-width: 0; }
        .ms-main-header { padding: 12px 16px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; }
        .ms-header-info { display: flex; align-items: center; cursor: pointer; }
        .ms-header-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #00B2FF, #006AFF); color: white; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .ms-header-name { margin-left: 10px; font-weight: 600; font-size: 15px; color: #050505; }
        .ms-header-status { font-size: 12px; color: #65676B; }

        .ms-messages { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 6px; }
        .ms-intro { text-align: center; margin-bottom: 30px; }
        .ms-intro-avatar { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #00B2FF, #006AFF); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 10px; }
        .ms-intro-name { font-size: 20px; font-weight: 600; color: #050505; }
        .ms-intro-desc { font-size: 13px; color: #65676B; margin-top: 4px; }
        .ms-bubble { max-width: 65%; padding: 10px 14px; font-size: 14.5px; line-height: 1.4; word-wrap: break-word; }
        .ms-user { background: #0084ff; color: #fff; align-self: flex-end; border-radius: 18px 18px 4px 18px; }
        .ms-admin { background: #f0f2f5; color: #050505; align-self: flex-start; border-radius: 18px 18px 18px 4px; }
        .ms-time { font-size: 11px; margin-top: 2px; opacity: 0.6; }
        .ms-user .ms-time { color: #e4e6eb; text-align: right; }
        .ms-admin .ms-time { color: #65676b; text-align: left; }

        .ms-input-area { padding: 16px; display: flex; align-items: flex-end; gap: 8px; border-top: 1px solid rgba(0,0,0,0.05); }
        .ms-input-wrapper { flex: 1; background: #f0f2f5; border-radius: 20px; padding: 8px 12px; display: flex; align-items: center; }
        .ms-input { flex: 1; border: none; background: transparent; outline: none; font-size: 15px; resize: none; max-height: 100px; font-family: inherit; }
        .ms-send-btn { width: 36px; height: 36px; border-radius: 50%; background: transparent; color: #0084ff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 20px; transition: 0.2s; flex-shrink: 0; }
        .ms-send-btn:hover { background: #eaf3ff; }

        .ms-right { width: 320px; border-left: 1px solid var(--border-color); display: flex; flex-direction: column; background: #ffffff; flex-shrink: 0; }
        .ms-right-header { padding: 24px 20px 16px; text-align: center; border-bottom: 1px solid var(--border-color); }
        .ms-right-avatar { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #00B2FF, #006AFF); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 12px; }
        .ms-right-name { font-size: 18px; font-weight: 600; color: #050505; margin-bottom: 4px; }
        .ms-right-desc { font-size: 13px; color: #65676B; }
        .ms-right-menu { padding: 12px; }
        .ms-right-item { padding: 12px; border-radius: 8px; font-weight: 600; font-size: 14px; color: #050505; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.2s; }
        .ms-right-item:hover { background: #f2f2f2; }

        /* Nút quay lại trang chủ */
        .ms-back-home { position: absolute; top: 18px; left: 18px; z-index: 100; font-size: 20px; color: #65676B; cursor: pointer; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: background 0.2s; }
        .ms-back-home:hover { background: #f0f2f5; }

        @media (max-width: 991px) {
            .ms-sidebar { display: none; }
            .ms-right { display: none; }
        }
    </style>
</head>
<body>

    @if(!Auth::check() && !session()->has('chat_guest_name'))
        <!-- Bấm nút quay lại -->
        <a href="/" class="ms-back-home" title="Trở về cửa hàng"><i class="fa-solid fa-arrow-left"></i></a>

        <!-- Guest Name Prompt -->
        <div style="max-width: 400px; margin: 100px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); text-align: center; border: 1px solid var(--border-color);">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #00B2FF, #006AFF); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; margin: 0 auto 24px;">
                <i class="fa-brands fa-facebook-messenger"></i>
            </div>
            <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 12px; color: #050505;">Chat với PC Store</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Vui lòng cho chúng tôi biết tên của bạn để bắt đầu cuộc trò chuyện.</p>
            <form action="{{ route('chat.send') }}" method="POST" id="guest-chat-form">
                @csrf
                <input type="text" id="guest_name" name="guest_name" placeholder="Tên của bạn..." style="width: 100%; padding: 14px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 16px; outline: none; font-size: 15px; background: #f0f2f5;" required>
                <input type="hidden" name="message" value="Xin chào! Tôi cần hỗ trợ.">
                <button type="button" onclick="startGuestChat()" style="width: 100%; padding: 14px; background: #0084ff; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer; transition: 0.2s;">Bắt đầu Chat</button>
            </form>
        </div>
        <script>
            function startGuestChat() {
                const name = document.getElementById('guest_name').value.trim();
                if (!name) { document.getElementById('guest_name').focus(); return; }
                fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ message: 'Xin chào! Tôi cần hỗ trợ.', guest_name: name }),
                }).then(() => window.location.reload());
            }
            document.getElementById('guest_name').addEventListener('keydown', function(e) {
                if (e.key === 'Enter') { e.preventDefault(); startGuestChat(); }
            });
        </script>
    @else
        <!-- Full Messenger Interface -->
        <div class="ms-container">
            <!-- Left Sidebar -->
            <div class="ms-sidebar">
                <div class="ms-sidebar-header">
                    <a href="/" title="Trở về trang chủ" style="color: #050505; text-decoration: none; margin-right: 12px; font-size: 20px; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #f0f2f5;"><i class="fa-solid fa-arrow-left"></i></a>
                    <div class="ms-sidebar-title" style="flex:1;">Đoạn chat</div>
                    <div style="width: 36px; height: 36px; background: #f0f2f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #050505; cursor: pointer;"><i class="fa-solid fa-pen-to-square"></i></div>
                </div>
                <div class="ms-search-bar">
                    <input type="text" class="ms-search-input" placeholder="Tìm kiếm trên Messenger">
                </div>
                <div class="ms-chat-list">
                    <!-- Tài khoản đang chat (PC Store) -->
                    <div class="ms-chat-item">
                        <div class="ms-chat-avatar"><i class="fa-solid fa-store"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">PC Store <i class="fa-solid fa-circle-check" style="color: #0084ff; font-size: 12px; margin-left: 4px;"></i></div>
                            <div class="ms-chat-preview">Chúng tôi luôn sẵn sàng hỗ trợ...</div>
                        </div>
                    </div>
                    
                    <!-- Các tài khoản ảo để trang trí -->
                    <div class="ms-chat-item" style="background: transparent;">
                        <div class="ms-chat-avatar" style="background: #e4e6eb; color: #050505;"><i class="fa-solid fa-user"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">Nguyễn Văn Nam</div>
                            <div class="ms-chat-preview">Ê ông ơi, cái card màn hình... · 2 giờ</div>
                        </div>
                    </div>
                    
                    <div class="ms-chat-item" style="background: transparent;">
                        <div class="ms-chat-avatar" style="background: #e4e6eb; color: #050505;"><i class="fa-solid fa-user"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">Trần Thị Mai</div>
                            <div class="ms-chat-preview">Bạn: OK bạn nhé! · 1 ngày</div>
                        </div>
                    </div>

                    <div class="ms-chat-item" style="background: transparent;">
                        <div class="ms-chat-avatar" style="background: #e4e6eb; color: #050505;"><i class="fa-solid fa-user-group"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">Lớp Kỹ thuật phần mềm</div>
                            <div class="ms-chat-preview">Thầy bảo nộp bài tập chat... · 3 giờ</div>
                        </div>
                    </div>

                    <div class="ms-chat-item" style="background: transparent;">
                        <div class="ms-chat-avatar" style="background: #e4e6eb; color: #050505;"><i class="fa-solid fa-user"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">Lê Minh Tuấn</div>
                            <div class="ms-chat-preview">Cuối tuần đi net không? · 5 ngày</div>
                        </div>
                    </div>

                    <div class="ms-chat-item" style="background: transparent;">
                        <div class="ms-chat-avatar" style="background: #e4e6eb; color: #050505;"><i class="fa-solid fa-user"></i></div>
                        <div class="ms-chat-info">
                            <div class="ms-chat-name">Hoàng Anh</div>
                            <div class="ms-chat-preview">Bạn đã gửi một ảnh. · 1 tuần</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Chat Area -->
            <div class="ms-main">
                <div class="ms-main-header">
                    <div class="ms-header-info">
                        <div class="ms-header-avatar"><i class="fa-solid fa-store"></i></div>
                        <div style="margin-left: 10px;">
                            <div class="ms-header-name">PC Store <i class="fa-solid fa-circle-check" style="color: #0084ff; font-size: 12px;"></i></div>
                            <div class="ms-header-status">Thường trả lời trong vài phút</div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px; color: #0084ff; font-size: 20px; cursor: pointer;">
                        <i class="fa-solid fa-phone"></i>
                        <i class="fa-solid fa-video"></i>
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                </div>

                <div class="ms-messages" id="ms-messages">
                    <div class="ms-intro">
                        <div class="ms-intro-avatar"><i class="fa-solid fa-store"></i></div>
                        <div class="ms-intro-name">PC Store <i class="fa-solid fa-circle-check" style="color: #0084ff; font-size: 16px;"></i></div>
                        <div class="ms-intro-desc">Mua sắm & bán lẻ • Chuyên thiết bị công nghệ</div>
                        <div style="font-size: 12px; color: #65676B; margin-top: 15px;">
                            Bạn đã bắt đầu đoạn chat với PC Store. Chúng tôi sẽ dùng thông tin từ đoạn chat này để cải thiện trải nghiệm của bạn.
                        </div>
                    </div>
                    <!-- Messages loaded via JS -->
                </div>

                <div class="ms-input-area">
                    <i class="fa-solid fa-circle-plus" style="color: #0084ff; font-size: 24px; cursor: pointer; padding: 6px;"></i>
                    <i class="fa-solid fa-image" style="color: #0084ff; font-size: 24px; cursor: pointer; padding: 6px;"></i>
                    <i class="fa-solid fa-note-sticky" style="color: #0084ff; font-size: 24px; cursor: pointer; padding: 6px;"></i>
                    <div class="ms-input-wrapper">
                        <textarea id="ms-input" class="ms-input" placeholder="Aa" rows="1"></textarea>
                        <i class="fa-solid fa-face-smile" style="color: #0084ff; font-size: 20px; cursor: pointer; margin-left: 8px;"></i>
                    </div>
                    <button class="ms-send-btn" id="ms-send" onclick="sendMsg()"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="ms-right">
                <div class="ms-right-header">
                    <div class="ms-right-avatar"><i class="fa-solid fa-store"></i></div>
                    <div class="ms-right-name">PC Store <i class="fa-solid fa-circle-check" style="color: #0084ff; font-size: 14px;"></i></div>
                    <div class="ms-right-desc">pcstorevietnam</div>
                    <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
                        <div style="text-align: center; cursor: pointer;">
                            <div style="width: 36px; height: 36px; background: #f0f2f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; color: #050505;"><i class="fa-brands fa-facebook" style="font-size: 18px;"></i></div>
                            <div style="font-size: 12px; font-weight: 500;">Trang cá nhân</div>
                        </div>
                        <div style="text-align: center; cursor: pointer;">
                            <div style="width: 36px; height: 36px; background: #f0f2f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; color: #050505;"><i class="fa-solid fa-magnifying-glass" style="font-size: 16px;"></i></div>
                            <div style="font-size: 12px; font-weight: 500;">Tìm kiếm</div>
                        </div>
                    </div>
                </div>
                <div class="ms-right-menu">
                    <div class="ms-right-item"><span>Thông tin về đoạn chat</span> <i class="fa-solid fa-chevron-down"></i></div>
                    <div class="ms-right-item"><span>File phương tiện và file</span> <i class="fa-solid fa-chevron-down"></i></div>
                    <div class="ms-right-item"><span>Quyền riêng tư và hỗ trợ</span> <i class="fa-solid fa-chevron-down"></i></div>
                </div>
            </div>
        </div>

        <script>
        (function() {
            const CSRF  = '{{ csrf_token() }}';
            let lastCount = 0;
            const msgsDiv = document.getElementById('ms-messages');
            const inputEl = document.getElementById('ms-input');

            function fmtTime(str) {
                const d = new Date(str);
                return d.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
            }

            function renderMsg(msg) {
                const cls = msg.sender === 'user' ? 'ms-user' : 'ms-admin';
                return `<div class="ms-bubble ${cls}">
                    <div>${msg.message.replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
                    <div class="ms-time">${fmtTime(msg.created_at)}</div>
                </div>`;
            }

            function loadMessages() {
                fetch('/chat/messages')
                .then(r => r.json())
                .then(data => {
                    if (data.messages.length > 0) {
                        const intro = msgsDiv.querySelector('.ms-intro').outerHTML;
                        msgsDiv.innerHTML = intro + data.messages.map(renderMsg).join('');
                        msgsDiv.scrollTop = msgsDiv.scrollHeight;
                        lastCount = data.messages.length;
                    }
                }).catch(() => {});
            }

            function startPolling() {
                setInterval(() => {
                    fetch('/chat/messages')
                    .then(r => r.json())
                    .then(data => {
                        if (data.messages.length > lastCount) {
                            const newMsgs = data.messages.slice(lastCount);
                            newMsgs.forEach(m => msgsDiv.insertAdjacentHTML('beforeend', renderMsg(m)));
                            msgsDiv.scrollTop = msgsDiv.scrollHeight;
                            lastCount = data.messages.length;
                        }
                    }).catch(() => {});
                }, 4000);
            }

            window.sendMsg = function() {
                const msg = inputEl.value.trim();
                if (!msg) return;
                inputEl.value = '';
                fetch('/chat/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ message: msg }),
                }).then(() => loadMessages());
            };

            inputEl.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMsg(); }
            });

            loadMessages();
            startPolling();
        })();
        </script>
    @endif

</body>
</html>
