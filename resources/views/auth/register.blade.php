@extends('layouts.app')

@section('content')
<div style="background: #f6f8fa; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="login-container">
        <div class="login-title">Register</div>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" required>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password-confirm">Konfirmasi Password</label>
                <input class="form-control" type="password" id="password-confirm" name="password_confirmation" required>
            </div>
            <button class="btn-login" type="submit">Register</button>
        </form>
        <div class="login-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</div>

<style>
    .login-container {
        max-width: 400px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        padding: 32px 28px;
    }
    .login-title {
        font-size: 2rem;
        font-weight: 700;
        color: #463C74;
        margin-bottom: 24px;
        text-align: center;
    }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; margin-bottom: 6px; color: #463C74; font-weight: 500; }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dfe2e1;
        border-radius: 6px;
        font-size: 1rem;
    }
    .btn-login {
        width: 100%;
        padding: 12px;
        background: #B4D51E;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: background 0.2s;
    }
    .btn-login:hover { background: #9ab812; }
    .login-footer { text-align: center; margin-top: 18px; color: #888; font-size: 0.95rem; }
    .invalid-feedback { color: #e3342f; font-size: 0.95em; margin-top: 4px; }
</style>
@endsection
