@extends('layouts.app')

@section('content')
<div style="background: #f6f8fa; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="login-container">
        <div class="login-title">Login</div>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" required autocomplete="current-password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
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
            <div class="divider">
                <span>atau</span>
            </div>
            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/><path d="M1 1h22v22H1z" fill="none"/></svg>
                <span>Login dengan Google</span>
            </a>
        </form>
        <div class="login-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>
</div>

<style>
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
    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px;
        background: #fff;
        color: #444;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
        text-decoration: none;
    }
    .btn-google:hover {
        background: #f5f5f5;
        border-color: #ccc;
    }
    .btn-google svg {
        margin-right: 12px;
    }
    .divider {
        text-align: center;
        margin: 25px 0;
        color: #aaa;
        display: flex;
        align-items: center;
    }
    .divider span {
        padding: 0 15px;
    }
    .divider::before, .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #eee;
    }
    .login-footer { text-align: center; margin-top: 25px; color: #888; font-size: 0.95rem; }
    .login-footer a { color: #B4D51E; text-decoration: none; transition: color 0.2s; }
    .login-footer a:hover { color: #9ab812; }
    .remember-me { margin-bottom: 15px; display: flex; align-items: center; }
    .remember-me input { margin-right: 8px; }
    .forgot-password { text-align: right; margin-top: -10px; margin-bottom: 20px; }
    .forgot-password a { color: #888; text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
    .forgot-password a:hover { color: #B4D51E; }
    .invalid-feedback { color: #e3342f; font-size: 0.95em; margin-top: 4px; }
</style>
@endsection
