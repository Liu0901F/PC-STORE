<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị | PC Store Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #38bdf8;
            --accent: #818cf8;
            --danger: #f43f5e;
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.8);
            --border: rgba(56, 189, 248, 0.15);
            --text: #e2e8f0;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated background */
        .bg-orbs {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: drift 10s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: var(--primary); top: -120px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: var(--accent); bottom: -80px; right: -80px; animation-delay: 3s; }
        .orb-3 { width: 300px; height: 300px; background: #34d399; top: 50%; right: 25%; animation-delay: 6s; }

        @keyframes drift {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%       { transform: translate(30px, 20px) scale(1.05); }
        }

        /* Grid dots pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(56, 189, 248, 0.08) 1px, transparent 1px);
            background-size: 32px 32px;
            z-index: 0;
        }

        /* Card */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px 40px;
            backdrop-filter: blur(24px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
            animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Logo / Header */
        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }
        .logo-icon-wrap {
            width: 72px;
            height: 72px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #fff;
            box-shadow: 0 8px 24px rgba(56, 189, 248, 0.4);
        }
        .login-logo h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
        }
        .login-logo p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Alert */
        .alert-error {
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.3);
            color: #fda4af;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .alert-success {
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.3);
            color: #6ee7b7;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            padding: 13px 14px 13px 42px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            color: var(--text);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12);
        }
        .form-control::placeholder { color: var(--text-muted); font-size: 14px; }

        /* Toggle password */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            font-size: 15px;
            background: none;
            border: none;
            outline: none;
            transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--primary); }

        /* Submit */
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.35);
            letter-spacing: 0.3px;
            margin-top: 8px;
        }
        .btn-login:hover  { opacity: 0.92; transform: translateY(-1px); box-shadow: 0 10px 28px rgba(56, 189, 248, 0.45); }
        .btn-login:active { transform: translateY(0); }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 12.5px;
            color: var(--text-muted);
        }
        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        .login-footer a:hover { text-decoration: underline; }

        /* Security badge */
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
            font-size: 11.5px;
            color: rgba(148, 163, 184, 0.6);
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <!-- Logo -->
            <div class="login-logo">
                <div class="logo-icon-wrap">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1>PC Store Admin</h1>
                <p>Cổng đăng nhập dành cho Quản trị viên</p>
            </div>

            <!-- Alerts -->
            @if ($errors->any())
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 1px; flex-shrink: 0;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="admin-name">Tên đăng nhập</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input
                            id="admin-name"
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Nhập tên đăng nhập..."
                            value="{{ old('name') }}"
                            autocomplete="username"
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin-password">Mật khẩu</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input
                            id="admin-password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Nhập mật khẩu..."
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-pw" onclick="togglePassword()" title="Hiện/Ẩn mật khẩu">
                            <i class="fa-solid fa-eye" id="pw-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i> &nbsp;ĐĂNG NHẬP QUẢN TRỊ
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Quay về trang khách hàng</a>
            </div>

            <div class="security-badge">
                <i class="fa-solid fa-lock"></i> Kết nối bảo mật SSL · Chỉ dành cho quản trị viên
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('admin-password');
            const icon  = document.getElementById('pw-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-solid fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fa-solid fa-eye';
            }
        }
    </script>
</body>
</html>
