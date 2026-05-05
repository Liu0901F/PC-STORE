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

        /* Dropdown Catalog */
        .dropdown-catalog { position: relative; height: 100%; }
        .dropdown-catalog-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            min-width: 240px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 0 0 8px 8px;
            z-index: 2000;
            border: 1px solid #eee;
            padding: 10px 0;
        }
        .dropdown-catalog:hover .dropdown-catalog-content { display: block; }
        .dropdown-catalog-content a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: #333;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }
        .dropdown-catalog-content a:hover { background: #f8fafc; color: var(--pv-blue); }
        .dropdown-catalog-content a i { color: #64748b; width: 18px; text-align: center; }
        
        .btn-catalog-standalone {
            background-color: #f1f5f9;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            height: 40px;
            padding: 0 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: var(--text-main);
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s;
        }
        .btn-catalog-standalone:hover {
            background-color: #e2e8f0;
            border-color: var(--pv-blue);
            color: var(--pv-blue);
        }

        .search-btn {
            background: transparent;
            border: none;
            padding: 0 15px;
            color: var(--text-muted);
            cursor: pointer;
        }

        /* Custom Pagination */
        .pagination { display: flex; list-style: none; padding: 0; justify-content: center; margin-top: 30px; gap: 5px; }
        .page-item .page-link { display: flex; align-items: center; justify-content: center; min-width: 35px; height: 35px; padding: 0 10px; background: #fff; border: 1px solid #ddd; border-radius: 4px; color: var(--text-main); text-decoration: none; font-size: 14px; font-weight: 500; transition: 0.2s; }
        .page-item .page-link:hover { border-color: var(--pv-blue); color: var(--pv-blue); }
        .page-item.active .page-link { background: var(--pv-blue); border-color: var(--pv-blue); color: #fff; }
        .page-item.disabled .page-link { background: #f5f5f5; color: #aaa; border-color: #ddd; cursor: not-allowed; }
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

        /* Product UI (Global) */
        .pv-title { font-size: 20px; font-weight: 700; margin: 30px 0 20px 0; color: #1e293b; text-transform:uppercase; border-left: 4px solid var(--pv-blue); padding-left: 15px; }
        
        .pv-product-grid {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 30px;
        }
        .pv-product-card {
            background: #fff; border-radius: 8px; padding: 15px; box-shadow: var(--shadow-pv);
            display: flex; flex-direction: column; transition: 0.2s; border: 1px solid transparent;
            position: relative;
        }
        .pv-product-card:hover { border-color: var(--pv-blue); box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
        
        .pv-p-img { width: 100%; height: 160px; object-fit: contain; margin-bottom: 15px; }
        .pv-p-name { font-size: 13px; line-height: 1.5; font-weight: 500; height: 39px; overflow: hidden; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .pv-p-name a { color: var(--text-main); }
        .pv-p-name a:hover { color: var(--pv-blue); }
        
        .pv-p-price { font-size: 16px; font-weight: 700; color: var(--pv-red); margin-bottom: 4px; }
        .pv-p-old { font-size: 12px; color: var(--text-muted); text-decoration: line-through; margin-bottom: 15px; }
        
        .pv-discount { position: absolute; top: 10px; right: 10px; background: var(--pv-red); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px; z-index: 10; }
        .pv-hot-label { position: absolute; top: 10px; left: 10px; background: #f59e0b; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px; z-index: 10; }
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
            <a href="{{ route('pc.track_order') }}"><i class="fa-solid fa-truck-fast"></i> Tra cứu đơn hàng</a>
            <a href="#"><i class="fa-regular fa-newspaper"></i> Tin công nghệ</a>
            <a href="#"><i class="fa-solid fa-screwdriver-wrench"></i> Xây dựng cấu hình</a>
            <a href="#"><i class="fa-solid fa-tags"></i> Khuyến mãi</a>
            <a href="{{ route('pc.all_products') }}"><i class="fa-solid fa-boxes-stacked"></i> Tất cả sản phẩm</a>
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
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div class="dropdown-catalog">
                        <button type="button" class="btn-catalog-standalone">
                            <i class="fa-solid fa-bars"></i> Danh mục
                        </button>
                        <div class="dropdown-catalog-content">
                            @isset($pc_categories)
                                @foreach($pc_categories as $cat)
                                <a href="{{ route('category.show', $cat->slug) }}">
                                    <i class="fa-solid fa-microchip"></i> {{ $cat->name }}
                                </a>
                                @endforeach
                            @endisset
                            <hr style="margin: 5px 0; border: 0; border-top: 1px solid #eee;">
                            <a href="{{ route('pc.all_products') }}"><i class="fa-solid fa-boxes-stacked"></i> Tất cả sản phẩm</a>
                        </div>
                    </div>

                    <form action="{{ route('search') }}" method="GET" class="search-bar-wrapper" style="flex: 1; overflow: hidden;">
                        <input type="text" name="keyword" class="search-input" placeholder="Bạn muốn mua gì hôm nay..." value="{{ request('keyword') }}">
                        <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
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
                <a href="{{ route('wishlist.index') }}" class="action-item">
                    <div class="action-icon-circle"><i class="fa-regular fa-heart"></i></div>
                    <div class="action-text">
                        Yêu thích<br>
                        <strong>Sản phẩm</strong>
                    </div>
                </a>
                <a href="{{ route('pc.login') }}" class="action-item">
                    <div class="action-icon-circle"><i class="fa-regular fa-user"></i></div>
                    <div class="action-text">
                        Đăng nhập<br>
                        <strong>Đăng ký</strong>
                    </div>
                </a>
                @else
                <a href="{{ route('wishlist.index') }}" class="action-item">
                    <div class="action-icon-circle"><i class="fa-solid fa-heart" style="color: var(--pv-red);"></i></div>
                    <div class="action-text">
                        Yêu thích<br>
                        <strong>Sản phẩm</strong>
                    </div>
                </a>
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

    <!-- TOAST NOTIFICATION -->
    @if(session('success'))
    <div id="toast-success" class="pv-toast shadow">
        <div class="pv-toast-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="pv-toast-content">
            <div class="pv-toast-title">Thành công!</div>
            <div class="pv-toast-msg">{{ session('success') }}</div>
        </div>
        <button onclick="document.getElementById('toast-success').style.display='none'" class="pv-toast-close">&times;</button>
    </div>
    @endif

    <style>
        .pv-toast {
            position: fixed;
            top: 100px;
            right: 20px;
            background: #ffffff;
            border-left: 5px solid #10b981;
            padding: 15px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 9999;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            animation: slideIn 0.5s ease forwards;
            min-width: 300px;
        }
        .pv-toast-icon { color: #10b981; font-size: 24px; }
        .pv-toast-title { font-weight: 700; color: #1e293b; font-size: 14px; }
        .pv-toast-msg { color: #64748b; font-size: 13px; margin-top: 2px; }
        .pv-toast-close { background: none; border: none; color: #94a3b8; font-size: 20px; cursor: pointer; margin-left: auto; }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>

    <script>
        // Tự động ẩn toast sau 4 giây
        setTimeout(function() {
            var toast = document.getElementById('toast-success');
            if (toast) {
                toast.style.transition = '0.5s';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }
        }, 4000);
    </script>

    <!-- Facebook Messenger Chat Integration -->
    <div id="fb-root"></div>
    <div id="fb-customer-chat" class="fb-customerchat"></div>

    <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "61562842697643"); 
      chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <script>
      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v18.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>

    <script>
        // Hàm hiển thị thông báo Toast
        function showToast(title, message, status = 'success') {
            const toastContainer = document.createElement('div');
            toastContainer.className = 'pv-toast';
            if (status === 'info') toastContainer.style.borderLeftColor = '#3b82f6';
            if (status === 'error') toastContainer.style.borderLeftColor = '#ef4444';
            
            toastContainer.innerHTML = `
                <div class="pv-toast-icon">
                    <i class="fa-solid ${status === 'success' ? 'fa-circle-check' : (status === 'info' ? 'fa-circle-info' : 'fa-circle-xmark')}"></i>
                </div>
                <div>
                    <div class="pv-toast-title">${title}</div>
                    <div class="pv-toast-msg">${message}</div>
                </div>
                <button class="pv-toast-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            document.body.appendChild(toastContainer);
            setTimeout(() => {
                toastContainer.style.opacity = '0';
                toastContainer.style.transition = '0.5s';
                setTimeout(() => toastContainer.remove(), 500);
            }, 4000);
        }

        // Xử lý thêm vào danh sách yêu thích bằng AJAX
        function addToWishlist(productId) {
            fetch(`/wishlist/add/${productId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'error') {
                    showToast('Lỗi', data.message, 'error');
                    setTimeout(() => {
                        window.location.href = "{{ route('pc.login') }}";
                    }, 1500);
                } else {
                    showToast(data.status === 'success' ? 'Thành công' : 'Thông báo', data.message, data.status);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Lỗi', 'Có lỗi xảy ra, vui lòng thử lại sau.', 'error');
            });
        }
    </script>
    <!-- ====== CHAT WIDGET ====== -->
    <style>
        #chat-widget { position: fixed; bottom: 24px; right: 24px; z-index: 9999; font-family: 'Roboto', sans-serif; }
        #chat-toggle {
            width: 60px; height: 60px; border-radius: 50%;
            background: transparent;
            color: #fff; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 18px rgba(0,132,255,0.45);
            transition: transform 0.2s, box-shadow 0.2s; position: relative;
            padding: 0;
        }
        #chat-toggle:hover { transform: scale(1.1); box-shadow: 0 8px 28px rgba(0,132,255,0.6); }
        #chat-badge {
            position: absolute; top: -4px; right: -4px;
            background: #ef4444; color: #fff; font-size: 11px; font-weight: 700;
            min-width: 18px; height: 18px; border-radius: 9px;
            display: none; align-items: center; justify-content: center;
            padding: 0 4px; border: 2px solid #fff;
        }
    </style>

    <div id="chat-widget">
        <a href="https://www.messenger.com/e2ee/t/7619055144788868?locale=vi_VN" target="_blank" id="chat-toggle" title="Chat qua Messenger" style="display: flex; text-decoration: none;">
            <!-- Persistent Gradient Definition -->
            <svg width="0" height="0" style="position:absolute;">
                <defs>
                    <linearGradient id="msg-blue-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#00B2FF"/>
                        <stop offset="100%" stop-color="#006AFF"/>
                    </linearGradient>
                </defs>
            </svg>
            
            <!-- SVG logo Messenger Classic Blue -->
            <svg id="chat-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 28" width="60" height="60">
                <path fill="url(#msg-blue-grad)" d="M14 0C6.268 0 0 5.728 0 12.793c0 4.025 2.062 7.595 5.285 9.775V28l5.228-2.868c1.127.313 2.316.483 3.487.483 7.732 0 14-5.728 14-12.793S21.732 0 14 0z"/>
                <path fill="white" d="M5.56 16.03l5.064-8.034 4.835 5.305 5.485-2.984-5.064 8.034-4.835-5.305-5.485 2.984z"/>
            </svg>
        </a>
    </div>

    <!-- Script badge check đã được gỡ bỏ vì chuyển sang dùng Messenger ngoài -->
</body>
</html>
