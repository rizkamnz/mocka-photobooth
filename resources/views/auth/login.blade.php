@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="container" style="max-width: 450px; padding: 40px 30px;">
    <h2 style="margin-bottom: 5px;"><i class="fa-solid fa-lock"></i> Masuk Studio</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 25px;">Masukkan kredensial vintage Anda untuk masuk.</p>
    <hr>

    <form action="{{ route('login') }}" method="POST" style="text-align: left; margin-top: 20px;">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger" style="padding: 10px 15px; font-size: 15px; margin-bottom: 20px;">
                <i class="fa-solid fa-triangle-exclamation"></i> Kredensial tidak cocok.
            </div>
        @endif

        <div class="form-group">
            <label for="email"><i class="fa-solid fa-envelope"></i> Alamat Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
        </div>

        <div class="form-group" style="margin-bottom: 10px;">
            <label for="password"><i class="fa-solid fa-key"></i> Kata Sandi:</label>
            <input type="password" id="password" name="password" required placeholder="Kata sandi...">
        </div>

        <div style="margin-bottom: 20px; text-align: left; font-size: 16px; color: #5a4634;">
            <label style="cursor: pointer;">
                <input type="checkbox" name="remember" style="width: auto; margin-right: 5px;">
                Ingat Saya
            </label>
        </div>

        <button type="submit" class="action-btn" style="width: 100%; margin: 10px 0 0;"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
    </form>

    <div style="margin-top: 25px; font-size: 16px; color: #5a4634; text-align: center;">
        Belum memiliki akun? <a href="{{ route('register') }}" style="color: #8b6b4a; text-decoration: underline;">Daftar di sini</a>
    </div>
</div>

<style>
    .form-group {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        font-family: 'Special Elite', cursive;
        font-size: 15px;
        color: #5a4634;
        margin-bottom: 6px;
    }
    
    .form-group input {
        width: 100%;
        margin: 0;
        border: 1px solid #d6c0a7;
        border-radius: 10px;
        padding: 12px;
        background: #fdfcf7;
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-weight: bold;
        color: #5a4634;
    }

    .form-group input:focus {
        border-color: #8b6b4a;
        outline: none;
        background: #fff;
    }
</style>
@endsection
