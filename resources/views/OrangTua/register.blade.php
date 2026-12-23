<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun Orang Tua - Diandra Daycare</title>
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

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 13px;
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            background: #fafafa;
            margin-bottom: 14px;
            outline: none;
        }

        input:focus { border-color: #e8a84b; background: #fff; }

        .btn-submit {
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
            margin-top: 4px;
        }

        .btn-submit:hover { filter: brightness(1.05); }
        .btn-submit:active { transform: translateY(2px); box-shadow: 0 1px 0 #b8325a; }

        .login-link {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        .login-link a {
            color: #b8325a;
            font-weight: 800;
            text-decoration: none;
        }

        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <img class="logo" src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare">

        <h1>Buat Akun Orang Tua</h1>
        <p class="desc">Daftar akun untuk memantau aktivitas buah hati Anda.</p>

        @if (session('error') || $errors->any())
            <div class="alert">{{ session('error') ?? $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('parent.register.submit') }}">
            @csrf

            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

            <label for="no_telpon">No. Telepon / WhatsApp</label>
            <input type="text" id="no_telpon" name="no_telpon" value="{{ old('no_telpon') }}" required>
           
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <button type="submit" class="btn-submit">Daftar</button>
        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="{{ route('parent.login') }}">Masuk</a>
        </p>
    </div>
</body>
</html>