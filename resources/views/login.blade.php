<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('themes/indotoko/assets/css/main.css') }}">
    <style>
        body { background: #f6f8fa; }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 40px 32px;
        }
        .login-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #463C74;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; color: #555; font-weight: 500; font-size: 0.95rem; }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s ease-in-out;
        }
        .form-control:focus {
            outline: none;
            border-color: #B4D51E;
            box-shadow: 0 0 0 3px rgba(180, 213, 30, 0.2);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #B4D51E;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.15rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-login:hover { background: #9ab812; }
        .login-footer { text-align: center; margin-top: 25px; color: #888; font-size: 0.95rem; }
        .login-footer a { color: #B4D51E; text-decoration: none; transition: color 0.2s; }
        .login-footer a:hover { color: #9ab812; }
        .remember-me { margin-bottom: 15px; display: flex; align-items: center; }
        .remember-me input { margin-right: 8px; }
        .forgot-password { text-align: right; margin-top: -10px; margin-bottom: 20px; }
        .forgot-password a { color: #888; text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .forgot-password a:hover { color: #B4D51E; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-title">Login</div>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Remember Me</label>
            </div>
            <div class="forgot-password">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>
            <button class="btn-login" type="submit">Login</button>
        </form>
        <div class="login-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>
</body>
</html>