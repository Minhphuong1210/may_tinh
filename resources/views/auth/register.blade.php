<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Laptop World</title>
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
            overflow-x: hidden;
        }

        /* ---- Left panel ---- */
        .auth-left {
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
        .auth-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            top: -100px; left: -100px;
        }
        .brand-logo {
            position: relative; z-index: 1;
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.08);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 24px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }
        .brand-name {
            position: relative; z-index: 1;
            font-size: 1.8rem; font-weight: 700; color: #fff;
            text-align: center; margin-bottom: 30px;
        }
        .brand-features {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; gap: 12px;
        }
        .brand-feature {
            display: flex; align-items: center; gap: 10px;
            color: rgba(255,255,255,0.9); font-size: .85rem;
        }
        .brand-feature i { color: var(--accent); }

        /* ---- Right panel ---- */
        .auth-right {
            width: 480px;
            background: #0f172a;
            display: flex; align-items: center; justify-content: center;
            padding: 40px;
            border-left: 1px solid #1e293b;
            overflow-y: auto;
        }
        .auth-form-wrap { width: 100%; max-width: 380px; }
        .auth-title { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 4px; }
        .auth-desc  { color: #64748b; font-size: .85rem; margin-bottom: 24px; }

        .form-label { color: #94a3b8; font-size: .75rem; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .03em; }
        .input-wrap { position: relative; margin-bottom: 16px; }
        .input-icon { position: absolute; left: 14px; top: 12px; color: #475569; font-size: 1rem; }
        .form-input {
            width: 100%;
            background: #1e293b;
            border: 1.5px solid #334155;
            color: #f1f5f9;
            border-radius: 10px;
            padding: 10px 14px 10px 42px;
            font-size: .9rem;
            transition: all .2s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(12, 52, 131, 0.25);
        }
        
        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none; color: #fff;
            border-radius: 10px;
            padding: 12px;
            font-size: .95rem; font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            margin-top: 10px;
        }
        .btn-auth:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(12, 52, 131, 0.4); }

        .auth-footer { text-align: center; margin-top: 24px; font-size: .85rem; color: #64748b; }
        .auth-link { color: var(--accent); text-decoration: none; font-weight: 600; }
        .auth-link:hover { text-decoration: underline; }

        .alert-err { background: rgba(248, 113, 113, 0.1); border: 1px solid rgba(248, 113, 113, 0.2); color: #f87171; border-radius: 10px; padding: 10px 14px; font-size: .82rem; margin-bottom: 20px; }

        @media(max-width: 850px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="auth-left">
        <div class="brand-logo"><i class="bi bi-laptop"></i></div>
        <div class="brand-name">Laptop World</div>
        <div class="brand-features">
            <div class="brand-feature"><i class="bi bi-person-plus"></i> Đăng ký nhanh chóng</div>
            <div class="brand-feature"><i class="bi bi-shield-check"></i> Bảo mật thông tin tuyệt đối</div>
            <div class="brand-feature"><i class="bi bi-gift"></i> Nhận ngay voucher ưu đãi</div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-wrap">
            <div class="auth-title">Tham gia cùng chúng tôi!</div>
            <div class="auth-desc">Tạo tài khoản để trải nghiệm mua sắm tốt nhất</div>

            @if($errors->any())
                <div class="alert-err"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <label class="form-label">Họ và tên</label>
                <div class="input-wrap">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="Nguyễn Văn A" required>
                </div>

                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="name@example.com" required>
                </div>

                <label class="form-label">Số điện thoại</label>
                <div class="input-wrap">
                    <i class="bi bi-phone input-icon"></i>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="0987xxxxxx" required>
                </div>

                <label class="form-label">Mật khẩu</label>
                <div class="input-wrap">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>

                <label class="form-label">Xác nhận mật khẩu</label>
                <div class="input-wrap">
                    <i class="bi bi-shield-lock input-icon"></i>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-auth">TẠO TÀI KHOẢN</button>
            </form>

            <div class="auth-footer">
                Đã có tài khoản? <a href="{{ route('login') }}" class="auth-link">Đăng nhập ngay</a>
            </div>
        </div>
    </div>
</body>
</html>
