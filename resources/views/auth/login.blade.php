<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Laptop World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0c3483;
            --primary-light: #1e3a8a;
            --primary-dark: #062152;
            --accent: #1fd1f9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            font-family: 'Roboto', sans-serif;
            overflow: hidden;
        }

        /* ---- Left panel ---- */
        .login-left {
            flex: 1;
            background: linear-gradient(145deg, var(--primary-dark) 0%, var(--primary) 40%, var(--primary-light) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            top: -100px; left: -100px;
        }
        .login-left::after {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            background: rgba(255,255,255,0.02);
            border-radius: 50%;
            bottom: -80px; right: -80px;
        }
        .brand-logo {
            position: relative; z-index: 1;
            width: 90px; height: 90px;
            background: rgba(255,255,255,0.08);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem; color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 28px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }
        .brand-name {
            position: relative; z-index: 1;
            font-size: 2rem; font-weight: 700; color: #fff;
            text-align: center; line-height: 1.2;
            margin-bottom: 12px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .brand-sub {
            position: relative; z-index: 1;
            color: rgba(191, 219, 254, 0.8); font-size: .95rem;
            text-align: center; line-height: 1.6;
        }
        .brand-features {
            position: relative; z-index: 1;
            margin-top: 40px; display: flex; flex-direction: column; gap: 14px;
        }
        .brand-feature {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,0.9); font-size: .9rem;
        }
        .brand-feature i { font-size: 1.1rem; color: var(--accent); opacity: 0.8; }

        /* ---- Right panel ---- */
        .login-right {
            width: 420px;
            background: #0f172a;
            display: flex; align-items: center; justify-content: center;
            padding: 50px 40px;
            border-left: 1px solid #1e293b;
        }
        .login-form-wrap { width: 100%; }
        .login-title { font-size: 1.6rem; font-weight: 700; color: #fff; margin-bottom: 6px; }
        .login-desc  { color: #64748b; font-size: .88rem; margin-bottom: 32px; }

        .form-label { color: #94a3b8; font-size: .82rem; font-weight: 500; margin-bottom: 6px; letter-spacing: .05em; text-transform: uppercase; }
        .input-wrap { position: relative; margin-bottom: 18px; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 1rem; z-index: 2; }
        .form-input {
            width: 100%;
            background: #1e293b;
            border: 1.5px solid #334155;
            color: #f1f5f9;
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            font-size: .95rem;
            transition: all .2s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: #1e293b;
            box-shadow: 0 0 0 3px rgba(12, 52, 131, 0.25);
        }
        .form-input::placeholder { color: #475569; }
        .toggle-pwd {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            color: #475569; cursor: pointer; background: none; border: none; z-index: 2;
        }
        .toggle-pwd:hover { color: var(--accent); }

        .remember-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .custom-check { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .custom-check input { accent-color: var(--primary); width: 15px; height: 15px; cursor: pointer; }
        .custom-check span { color: #64748b; font-size: .85rem; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none; color: #fff;
            border-radius: 10px;
            padding: 13px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            letter-spacing: .03em;
            box-shadow: 0 4px 12px rgba(12, 52, 131, 0.3);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(12, 52, 131, 0.45); }
        .btn-login:active { transform: translateY(0); }

        .divider { display: flex; align-items: center; gap: 12px; margin: 22px 0; }
        .divider::before, .divider::after { content:''; flex:1; height:1px; background:#1e293b; }
        .divider span { color: #475569; font-size: .8rem; }

        .alert-err  { background: rgba(248, 113, 113, 0.1); border: 1px solid rgba(248, 113, 113, 0.2); color: #f87171; border-radius: 10px; padding: 12px 16px; font-size: .87rem; margin-bottom: 18px; }
        .alert-ok   { background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); color: #86efac; border-radius: 10px; padding: 12px 16px; font-size: .87rem; margin-bottom: 18px; }
        .footer-txt { color: #334155; font-size: .78rem; text-align: center; margin-top: 28px; }

        @media(max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 24px; }
        }
    </style>
</head>
<body>
    {{-- Left branding --}}
    <div class="login-left">
        <div class="brand-logo"><i class="bi bi-laptop"></i></div>
        <div class="brand-name">Laptop World</div>
        <div class="brand-sub">Website bán máy tính, laptop<br>và linh kiện uy tín số 1</div>
        <div class="brand-features">
            <div class="brand-feature"><i class="bi bi-shield-check"></i> Sản phẩm chính hãng 100%</div>
            <div class="brand-feature"><i class="bi bi-truck"></i> Miễn phí vận chuyển toàn quốc</div>
            <div class="brand-feature"><i class="bi bi-arrow-repeat"></i> Đổi trả trong 7 ngày</div>
            <div class="brand-feature"><i class="bi bi-headset"></i> Hỗ trợ kỹ thuật 24/7</div>
        </div>
    </div>

    {{-- Right form --}}
    <div class="login-right">
        <div class="login-form-wrap">
            <div class="login-title">Chào mừng trở lại!</div>
            <div class="login-desc">Đăng nhập để tiếp tục vào hệ thống</div>

            @if(session('success'))
                <div class="alert-ok"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-err"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-input"
                           value="{{ old('email') }}" placeholder="admin@example.com" required autofocus>
                </div>

                <label class="form-label">Mật khẩu</label>
                <div class="input-wrap">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" id="pwd-input" class="form-input" placeholder="••••••••" required>
                    <button type="button" class="toggle-pwd" onclick="togglePwd()">
                        <i class="bi bi-eye" id="pwd-icon"></i>
                    </button>
                </div>

                <div class="remember-row">
                    <label class="custom-check">
                        <input type="checkbox" name="remember">
                        <span>Ghi nhớ</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="auth-link" style="font-size: .82rem;">Quên mật khẩu?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Đăng Nhập
                </button>
            </form>

            <div class="auth-footer" style="text-align: center; margin-top: 24px; font-size: .88rem; color: #64748b;">
                Chưa có tài khoản? <a href="{{ route('register') }}" class="auth-link" style="color: var(--accent); text-decoration: none; font-weight: 600;">Đăng ký ngay</a>
            </div>

            <div class="footer-txt">© {{ date('Y') }} Laptop World · Hệ thống quản trị</div>
        </div>
    </div>

    <script>
    function togglePwd() {
        const input = document.getElementById('pwd-input');
        const icon  = document.getElementById('pwd-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
    </script>
</body>
</html>
