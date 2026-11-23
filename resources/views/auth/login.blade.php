<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Festival Ticketing</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #121417;
            color: #E4E6EB;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #1C1F24;
            border: 1px solid #2C313A;
            border-radius: 16px;
            padding: 35px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 26px;
            color: #818CF8;
        }

        .logo p {
            color: #9AA0A6;
            margin-top: 8px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            background: #121417;
            border: 1px solid #2C313A;
            border-radius: 8px;
            color: #E4E6EB;
            outline: none;
        }

        input:focus {
            border-color: #6366F1;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #6366F1;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #4F46E5;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #9AA0A6;
        }

        a {
            color: #818CF8;
            text-decoration: none;
        }

        .error {
            color: #F87171;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #3B2024;
            border: 1px solid #7F3039;
            padding: 12px;
            border-radius: 8px;
            color: #FCA5A5;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">
        <h1>FESTIVAL.</h1>
        <p>Masuk untuk melanjutkan pemesanan tiket</p>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

</body>
</html>
