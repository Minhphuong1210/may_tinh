<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Laptop World</title>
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

        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            min-height: 100vh;
            background: #0f172a;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Roboto', sans-serif;
            padding: 20px;
        }

        .auth-card {
            width: 100%; max-width: 440px;
            background: #1e293b;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.05);
            position: relative; overflow: hidden;
        }
        .auth-card::before {
            content:''; position:absolute; top:-50px; left:-50px; width:150px; height:150px;
            background: rgba(31, 209, 249, 0.05); border-radius: 50%; blur: 40px;
        }

        .brand-logo {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            margin: 0 auto 24px;
            box-shadow: 0 10px 20px rgba(12, 52, 131, 0.4);
        }

        .auth-title { color: #fff; font-size: 1.5rem; font-weight: 700; text-align: center; margin-bottom: 8px; }
        .auth-desc  { color: #94a3b8; font-size: .9rem; text-align: center; margin-bottom: 30px; line-height: 1.5; }

        .form-label { color: #64748b; font-size: .75rem; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: .05em; }
        .input-wrap { position: relative; margin-bottom: 24px; }
        .input-icon { position: absolute; left: 14px; top: 12px; color: #475569; font-size: 1rem; }
        .form-input {
            width: 100%;
            background: #0f172a;
            border: 1.5px solid #334155;
            color: #f1f5f9;
            border-radius: 12px;
            padding: 11px 14px 11px 44px;
            font-size: .95rem;
            transition: all .2s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(12, 52, 131, 0.2);
        }

        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none; color: #fff;
            border-radius: 12px;
            padding: 13px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 12px rgba(12, 52, 131, 0.3);
        }
        .btn-auth:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(12, 52, 131, 0.45); }

        .alert-ok { background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); color: #86efac; border-radius: 12px; padding: 14px; font-size: .88rem; margin-bottom: 20px; }
        .alert-err { background: rgba(248, 113, 113, 0.1); border: 1px solid rgba(248, 113, 113, 0.2); color: #f87171; border-radius: 12px; padding: 14px; font-size: .88rem; margin-bottom: 20px; }

        .back-link { display: block; text-align: center; margin-top: 24px; color: #64748b; text-decoration: none; font-size: .9rem; transition: color .2s; }
        .back-link:hover { color: #fff; }
        .back-link i { margin-right: 6px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="brand-logo"><i class="bi bi-key-fill"></i></div>
        <div class="auth-title">Khôi phục mật khẩu</div>
        <div class="auth-desc">Nhập email của bạn để nhận hướng dẫn thiết lập lại mật khẩu.</div>

        @if(session('success'))
            <div class="alert-ok"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-err"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <label class="form-label">Email tài khoản</label>
            <div class="input-wrap">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" class="form-input" placeholder="example@mail.com" required autofocus>
            </div>

            <button type="submit" class="btn-auth">GỬI HƯỚNG DẪN</button>
        </form>

        <a href="{{ route('login') }}" class="back-link"><i class="bi bi-arrow-left"></i>Quay lại đăng nhập</a>
    </div>
</body>
</html>
