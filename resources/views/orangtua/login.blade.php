<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Orang Tua - Diandra Daycare</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: linear-gradient(135deg, #e6f3fd 0%, #fff6e5 50%, #fde9ee 100%);
        }

        .card {
            width: 100%;
            max-width: 380px;
            background: #fff;
            border-top: 4px solid #e8a84b;
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .logo { width: 160px; margin: 0 auto 16px; display: block; }

        h1 { text-align: center; font-size: 20px; font-weight: 800; color: #1a2238; margin-bottom: 6px; }

        p.desc { text-align: center; font-size: 12px; color: #6b7280; margin-bottom: 20px; line-height: 1.5; }

        .alert {
            background: #fff1f1;
            border: 1px solid #f26b6b;
            color: #d62828;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        label { display: block; font-size: 12px; font-weight: 800; color: #1a2238; margin-bottom: 6px; }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            background: #fafafa;
            margin-bottom: 16px;
            outline: none;
        }

        input:focus { border-color: #e8a84b; background: #fff; }

        .btn-login {
            width: 100%;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            color: #fff;
            background: #e8a84b;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 3px 0 #b8325a;
        }

        .btn-login:hover { filter: brightness(1.05); }
        .btn-login:active { transform: translateY(2px); box-shadow: 0 1px 0 #b8325a; }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            font-size: 12px;
            color: #9ca3af;
        }

        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e5e7eb; }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: #1a2238;
            background: #fff;
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-google:hover { background: #fafafa; }
        .g-icon { width: 18px; height: 18px; }

        .register-link {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        .register-link a {
            color: #b8325a;
            font-weight: 800;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <img class="logo" src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare">

        <h1>Login Orang Tua</h1>
        <p class="desc">Masuk untuk memantau aktivitas buah hati Anda.</p>

        @if (session('error') || $errors->any())
            <div class="alert">{{ session('error') ?? $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('parent.login.submit') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="divider">atau</div>

        <a href="{{ route('auth.google') }}" class="btn-google">
            <img class="g-icon" alt=""
                 src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg">
            Lanjutkan dengan Google
        </a>

        <p class="register-link">
            Belum punya akun?
            <a href="{{ route('parent.register') }}">Buat akun</a>
        </p>
    </div>
</body>
</html>