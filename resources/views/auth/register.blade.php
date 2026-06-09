@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container" style="max-width: 450px; padding: 40px 30px;">
    <h2 style="margin-bottom: 5px;"><i class="fa-solid fa-user-plus"></i> Daftar Studio</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 25px;">Buat akun vintage baru Anda secara instan.</p>
    <hr>

    <form action="{{ route('register') }}" method="POST" style="text-align: left; margin-top: 20px;">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger" style="padding: 10px 15px; font-size: 14px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-group">
            <label for="name"><i class="fa-solid fa-user"></i> Nama Lengkap:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda...">
        </div>

        <div class="form-group">
            <label for="email"><i class="fa-solid fa-envelope"></i> Alamat Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
        </div>

        <div class="form-group">
            <label for="password"><i class="fa-solid fa-key"></i> Kata Sandi:</label>
            <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter...">
        </div>

        <div class="form-group">
            <label for="password_confirmation"><i class="fa-solid fa-circle-check"></i> Konfirmasi Kata Sandi:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi...">
        </div>

        <button type="submit" class="action-btn" style="width: 100%; margin: 10px 0 0;"><i class="fa-solid fa-user-plus"></i> Daftar Akun</button>
    </form>

    <div style="margin-top: 25px; font-size: 16px; color: #5a4634; text-align: center;">
        Sudah memiliki akun? <a href="{{ route('login') }}" style="color: #8b6b4a; text-decoration: underline;">Masuk di sini</a>
    </div>
</div>

<style>
    .form-group {
        margin-bottom: 18px;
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
