<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Store - @yield('title', 'Admin Dashboard')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #0f172a; /* Dark Blue / Navy */
            --surface-color: #1e293b;
            --primary-color: #38bdf8; /* Cyan */
            --accent-color: #818cf8; /* Indigo/Purple */
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --danger: #f43f5e;
            --success: #10b981;
            --warning: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar-header {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-header .logo-icon {
            font-size: 24px;
            color: var(--primary-color);
            filter: drop-shadow(0 0 8px rgba(56, 189, 248, 0.5));
        }

        .sidebar-header h2 {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 1px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            list-style: none;
            padding: 20px 0;
            flex: 1;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-main);
            background: rgba(56, 189, 248, 0.1);
            border-left-color: var(--primary-color);
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-wrapper {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 70px;
            padding: 0 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .content {
            padding: 32px;
            flex: 1;
        }

        /* Utility Classes for Dashboard Elements */
        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 24px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3), 0 0 10px rgba(56, 189, 248, 0.2);
            border-color: rgba(56, 189, 248, 0.3);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            color: white;
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.4);
        }

        .btn-primary:hover {
            opacity: 0.9;
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.6);
        }

        /* Status Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .badge-new { background: rgba(56, 189, 248, 0.15); color: var(--primary-color); }
        .badge-success { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .badge-warning { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
        .badge-danger { background: rgba(244, 63, 94, 0.15); color: var(--danger); }

        /* Pagination for Dark Theme */
        .pagination { display: flex; list-style: none; padding: 0; margin: 0; gap: 8px; justify-content: flex-end; }
        .page-item .page-link { display: flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; background: rgba(30, 41, 59, 0.6); border: 1px solid var(--border-color); border-radius: 6px; color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; cursor: pointer; }
        .page-item .page-link:hover { background: rgba(56, 189, 248, 0.1); border-color: var(--primary-color); color: var(--text-main); }
        .page-item.active .page-link { background: var(--primary-color); border-color: var(--primary-color); color: #fff; cursor: default; box-shadow: 0 0 10px rgba(56,189,248,0.3); }
        .page-item.disabled .page-link { opacity: 0.5; cursor: not-allowed; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-microchip logo-icon"></i>
            <h2>PC STORE</h2>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('pc_admin.dashboard') }}" class="nav-link {{ request()->routeIs('pc_admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.orders.index') }}" class="nav-link {{ request()->routeIs('pc_admin.orders.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cart-shopping"></i> <span>Đơn hàng</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.products.index') }}" class="nav-link {{ request()->routeIs('pc_admin.products.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box-open"></i> <span>Sản phẩm</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.banners.index') }}" class="nav-link {{ request()->routeIs('pc_admin.banners.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-images"></i> <span>Ảnh bìa (Banner)</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.chats.index') }}" class="nav-link {{ request()->routeIs('pc_admin.chats.*') ? 'active' : '' }}" style="position: relative;">
                    <i class="fa-solid fa-comments"></i>
                    <span>Chat hỗ trợ</span>
                    <span id="admin-chat-badge" style="display:none; margin-left: auto; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 10px; min-width: 18px; text-align: center;"></span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.categories.index') }}" class="nav-link {{ request()->routeIs('pc_admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list"></i> <span>Loại Sản Phẩm</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.users.index') }}" class="nav-link {{ request()->routeIs('pc_admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> <span>Khách hàng</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.contacts.index') }}" class="nav-link {{ request()->routeIs('pc_admin.contacts.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-envelope"></i> <span>Liên hệ khách hàng</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pc_admin.settings.coupons.index') }}" class="nav-link {{ request()->routeIs('pc_admin.settings.coupons.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ticket"></i> <span>Mã giảm giá</span>
                </a>
            </li>
            <li class="nav-item" style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px;">
                <a href="{{ route('pc_admin.settings.index') }}" class="nav-link {{ request()->routeIs('pc_admin.settings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i> <span>Cài đặt hệ thống</span>
                </a>
            </li>
        </ul>
        <div style="padding: 20px; display: flex; flex-direction: column; gap: 10px;">
            <a href="/" target="_blank" class="btn" style="width:100%; background:rgba(255,255,255,0.05); color:var(--text-muted); justify-content:center;">
                <i class="fa-solid fa-globe"></i> Xem Website
            </a>
            <a href="{{ route('admin.logout') }}" class="btn" style="width:100%; background:rgba(244, 63, 94, 0.1); color:#f43f5e; justify-content:center; border: 1px solid rgba(244, 63, 94, 0.2);">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="topbar">
            <div>
                <h3 style="font-weight: 500; color: var(--text-muted)">Welcome Admin</h3>
            </div>
            <div class="user-profile">
                <div style="text-align: right;">
                    <div style="font-size: 0.9rem; font-weight: 600;">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div style="font-size: 11px; color: var(--text-muted);">Quản trị viên</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>

<script>
    // Tự động cập nhật badge tin nhắn chưa đọc
    function updateChatBadge() {
        fetch('{{ route("pc_admin.chats.unread") }}')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('admin-chat-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }).catch(() => {});
    }
    updateChatBadge();
    setInterval(updateChatBadge, 10000);
</script>
</body>
</html>
