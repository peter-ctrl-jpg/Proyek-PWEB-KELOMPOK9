<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Festival Ticketing</title>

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
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 440px;
            background: #1C1F24;
            border: 1px solid #2C313A;
            border-radius: 16px;
            padding: 35px;
        }

        h1 {
            text-align: center;
            color: #818CF8;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #9AA0A6;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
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
            color: white;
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
            margin-top: 24px;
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
            margin-top: 5px;
        }

        .alert {
            background: #3B2024;
            padding: 12px;
            border-radius: 8px;
            color: #FCA5A5;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="register-container">

    <h1>FESTIVAL.</h1>

    <p class="subtitle">
        Buat akun untuk mulai memesan tiket
    </p>

    @if($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama lengkap"
                maxlength="100"
                autocomplete="name"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Email aktif"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp</label>
            <input
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx"
                autocomplete="tel"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">Buat Akun</button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </div>

</div>

</body>
</html>
