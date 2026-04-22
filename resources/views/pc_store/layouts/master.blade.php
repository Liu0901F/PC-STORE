<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Store - @yield('title', 'Laptop, Linh kiện, Điện thoại chính hãng')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --pv-blue: #1435c3; /* Phong Vũ Dark Blue */
            --pv-blue-light: #2151f5;
            --pv-red: #e31837;
            --pv-bg: #f5f5f5;
            --text-main: #333333;
            --text-muted: #82869e;
            --border-color: #e5e5e5;
            --font-main: 'Roboto', sans-serif;
            --shadow-pv: 0 1px 1px 0 rgba(0,0,0,.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--pv-bg);
            color: var(--text-main);
            font-family: var(--font-main);
            font-size: 14px;
        }

        a { text-decoration: none; color: inherit; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 15px; }

        /* HEADER BLUE TOP BAR */
        .top-bar {
            background-color: var(--pv-blue);
            color: white;
            font-size: 12px;
            padding: 6px 0;
        }
        .top-bar .container {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }
        .top-bar a {
            color: white;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar a:hover { opacity: 0.8; }

        /* MAIN HEADER WHITE */
        .main-header {
            background-color: #ffffff;
            padding: 15px 0;
            box-shadow: var(--shadow-pv);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
        }
        .main-header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        /* Logo */
        .logo { display: flex; align-items: center; gap: 8px; color: var(--pv-blue); }
        .logo i { font-size: 32px; }
        .logo span { font-size: 26px; font-weight: 700; letter-spacing: -0.5px; }

        /* Search Section */
        .search-container { flex: 1; max-width: 600px; position: relative; }
        .search-bar-wrapper {
            display: flex;
            height: 40px;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            background: #fff;
        }
        
        .btn-catalog {
            background-color: #f1f5f9;
            border: none;
            border-right: 1px solid var(--border-color);
            padding: 0 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: var(--text-main);
            cursor: pointer;
            white-space: nowrap;
        }
        
        .search-input {
            flex: 1;
            border: none;
            padding: 0 15px;
            outline: none;
            font-size: 13px;
        }
        
        .search-btn {
            background: transparent;
            border: none;
            padding: 0 15px;
            color: var(--text-muted);
            cursor: pointer;
        }
        
        .search-hints {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
            display: flex;
            gap: 12px;
            margin-left: 20px;
        }
        .search-hints a:hover { color: var(--pv-blue); }

        /* Header Actions User/Cart */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            position: relative; /* Thêm position relative */
        }

        /* Dropdown Menu CSS */
        .dropdown { position: relative; }
        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 1000;
            border: 1px solid #eee;
            padding: 5px 0;
            margin-top: 5px;
        }
        .dropdown-content a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
            transition: 0.2s;
        }
        .dropdown-content a:hover { background: #f8fafc; color: var(--pv-blue); }
        .dropdown-content a i { width: 18px; margin-right: 8px; color: #64748b; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown:hover .action-icon-circle { background: #e0f2fe; color: var(--pv-blue); }
        
        .action-icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pv-blue);
            font-size: 16px;
            position: relative;
        }
        
        .action-text {
            font-size: 12px;
            line-height: 1.4;
            color: var(--text-main);
        }
        
        .action-text strong {
            display: block;
            font-weight: 500;
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--pv-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CATEGORY SIDEBAR (For Layout use depending on page) */
        .page-content-wrapper { margin-top: 15px; }

        /* FOOTER */
        .footer {
            background: #fff;
            padding: 40px 0;
            margin-top: 40px;
            border-top: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container">
            <a href="#"><i class="fa-solid fa-store"></i> Hệ thống Showroom</a>
            <a href="#"><i class="fa-solid fa-briefcase"></i> Dành Cho Doanh Nghiệp</a>
            <a href="#"><i class="fa-brands fa-apple"></i> Apple Education</a>
            <a href="{{ route('pc.contact') }}"><i class="fa-solid fa-headset"></i> Liên hệ / Hỗ trợ</a>
            <a href="#"><i class="fa-regular fa-newspaper"></i> Tin công nghệ</a>
            <a href="#"><i class="fa-solid fa-screwdriver-wrench"></i> Xây dựng cấu hình</a>
            <a href="#"><i class="fa-solid fa-tags"></i> Khuyến mãi</a>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <header class="main-header">
        <div class="container">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="logo">
                <i class="fa-solid fa-cube"></i>
                <span>PC STORE</span>
            </a>

            <!-- Search Area -->
            <div class="search-container">
                <form action="{{ route('search') }}" method="GET" class="search-bar-wrapper">
                    <button type="button" class="btn-catalog">
                        <i class="fa-solid fa-bars"></i> Danh mục sản phẩm
                    </button>
                    <input type="text" name="keyword" class="search-input" placeholder="Bạn muốn mua gì hôm nay..." value="{{ request('keyword') }}">
                    <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <div class="search-hints">
                    <a href="#">MacBook Air M5</a>
                    <a href="#">MacBook Neo</a>
                    <a href="#">iPhone 17</a>
                    <a href="#">Laptop</a>
                    <a href="#">Màn Hình</a>
                    <a href="#">VGA</a>
                    <a href="#">Build PC</a>
                </div>
            </div>

            <!-- Actions -->
            <div class="header-actions">
                @guest
                <a href="{{ route('pc.login') }}" class="action-item">
                    <div class="action-icon-circle"><i class="fa-regular fa-user"></i></div>
                    <div class="action-text">
                        Đăng nhập<br>
                        <strong>Đăng ký</strong>
                    </div>
                </a>
                @else
                <div class="action-item dropdown">
                    <div class="action-icon-circle"><i class="fa-solid fa-user-check"></i></div>
                    <div class="action-text">
                        Xin chào,<br>
                        <strong>{{ Auth::user()->name }} <i class="fa-solid fa-caret-down" style="font-size: 10px;"></i></strong>
                    </div>
                    <div class="dropdown-content" style="right: 0; min-width: 180px;">
                        <a href="{{ route('pc.profile') }}"><i class="fa-solid fa-id-card"></i> Hồ sơ của tôi</a>
                        <a href="{{ route('pc.order_history') }}"><i class="fa-solid fa-clock-rotate-left"></i> Lịch sử đơn hàng</a>
                        @if(Auth::user()->role == 1)
                        <a href="{{ route('pc_admin.dashboard') }}" style="color: #2563eb; font-weight: 700; background: #eff6ff;"><i class="fa-solid fa-shield-halved"></i> QUẢN TRỊ VIÊN</a>
                        @endif
                        <hr style="margin: 5px 0; border: 0; border-top: 1px solid #eee;">
                        <a href="{{ route('pc.logout') }}" style="color: var(--pv-red);"><i class="fa-solid fa-power-off"></i> Đăng xuất</a>
                    </div>
                </div>
                @endguest

                <div class="action-item">
                    <div class="action-icon-circle"><i class="fa-regular fa-bell"></i></div>
                </div>

                @if(Auth::check() && Auth::user()->role == 1)
                <a href="{{ route('pc_admin.dashboard') }}" class="action-item" style="margin-left: 15px; padding-left: 15px; border-left: 1px solid var(--border-color);">
                    <div class="action-icon-circle" style="color: var(--pv-red);"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="action-text">
                        Trang<br>
                        <strong>QUẢN TRỊ</strong>
                    </div>
                </a>
                @endif

                <a href="{{ route('cart.index') }}" class="action-item">
                    <div class="action-icon-circle">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="cart-badge">{{ count(session('cart', [])) }}</span>
                    </div>
                    <div class="action-text">
                        Giỏ hàng của bạn<br>
                        <strong>({{ count(session('cart', [])) }}) sản phẩm</strong>
                    </div>
                </a>
                
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="page-content-wrapper">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container" style="display: flex; justify-content: space-between;">
            <div>
                <h3 style="margin-bottom: 15px; color: var(--pv-blue);"><i class="fa-solid fa-cube"></i> PC STORE</h3>
                <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6;">
                    Hệ thống bán lẻ linh kiện máy tính toàn quốc.<br>
                    Website sao chép giao diện Phong Vũ.
                </p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 24px; font-weight: 700; color: var(--pv-red);">1800 6867</p>
                <p style="color: var(--text-muted); font-size: 12px;">Hotline hỗ trợ miễn phí</p>
                <!-- Nút test admin -->
                <a href="{{ route('pc_admin.dashboard') }}" style="display:inline-block; margin-top: 15px; padding: 6px 15px; border: 1px solid var(--border-color); border-radius: 4px; font-size: 12px;"><i class="fa-solid fa-shield-halved"></i> Vào Trang Quản Trị</a>
            </div>
        </div>
    </footer>

</body>
</html>
