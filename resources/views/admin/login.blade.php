<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin Daycare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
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
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .logo { display: block; width: 160px; margin: 0 auto 16px; }

        h1 {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: #1a2238;
            margin-bottom: 18px;
        }

        .alert {
            background: #fff1f1;
            border: 1px solid #f26b6b;
            color: #d62828;
            font-size: 12px;
            font-weight: 700;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #1a2238;
            margin-bottom: 6px;
        }

        input {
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

        button {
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

        button:hover { filter: brightness(1.05); }
        button:active { transform: translateY(2px); box-shadow: 0 1px 0 #b8325a; }
    </style>
</head>
<body>
    <div class="card">
        <img class="logo" src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare">

        <h1>Login Admin Daycare</h1>

        @if (session('error') || $errors->any())
            <div class="alert">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label for="email">Email Admin</label>
            <input type="text" id="email" name="email"
                   value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk ke Dashboard Admin</button>
        </form>
    </div>
</body>
</html>