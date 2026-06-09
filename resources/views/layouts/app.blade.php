<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mocka Photobooth') - Sentuhan Klasik</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Static Stylesheet (Bypass Node.js/Vite completely!) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* CSS Tambahan untuk Menyempurnakan Layout */
        .nav-link-item {
            margin: 0 15px;
            color: #5a4634;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .nav-link-item:hover {
            color: #8b6b4a;
            text-decoration: underline;
        }
        .content-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 15px;
            min-height: 70vh;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: left;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            font-family: 'Cormorant Garamond', serif;
            font-weight: bold;
        }
        .alert-success {
            background-color: #f0f7f2;
            border: 1px solid #8b6b4a;
            color: #5a4634;
        }
        .alert-danger {
            background-color: #fdf3f2;
            border: 1px solid #a34e36;
            color: #a34e36;
        }
        .nav-btn-logout {
            background: #a34e36; 
            color: white; 
            border-radius: 10px; 
            padding: 8px 15px; 
            font-size: 15px; 
            border: none; 
            cursor: pointer;
            font-family: 'Special Elite', cursive;
            transition: 0.3s;
        }
        .nav-btn-logout:hover {
            background: #853f2b;
            transform: translateY(-2px);
        }
        .logo a {
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        /* Animasi mengkilap di latar belakang */
        .sparkle-decorations {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <!-- Background Sparkles -->
    <div class="sparkle-decorations">
        <div class="sparkle"></div>
        <div class="sparkle"></div>
        <div class="sparkle"></div>
    </div>

    <!-- Navigation Header -->
    <nav class="navbar">
        <div class="logo">
            <a href="{{ route('home') }}" style="color: #5a4634; text-decoration: none;">
                <i class="fa-solid fa-camera-retro"></i> MOCKA BOOTH
            </a>
        </div>
        <div style="display: flex; align-items: center; flex-wrap: wrap; justify-content: center;">
            <a href="{{ route('home') }}" class="nav-link-item">Beranda</a>
            <a href="{{ route('booth') }}" class="nav-link-item">Virtual Booth</a>
            <a href="{{ route('gallery') }}" class="nav-link-item">Galeri</a>
            <a href="{{ route('booking.create') }}" class="nav-link-item">Sewa Booth</a>
            
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-btn"><i class="fa-solid fa-gauge"></i> Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="nav-btn"><i class="fa-solid fa-user"></i> Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0 0 0 10px;">
                    @csrf
                    <button type="submit" class="nav-btn-logout"><i class="fa-solid fa-sign-out"></i> Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-btn"><i class="fa-solid fa-sign-in"></i> Masuk</a>
                <a href="{{ route('register') }}" class="nav-btn" style="background: #5a4634; margin-left: 5px;"><i class="fa-solid fa-user-plus"></i> Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="content-wrapper">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Newspaper Style Footer -->
    <footer class="footer">
        <hr>
        <p>&copy; {{ date('Y') }} Mocka Photobooth. Mengabadikan Senyuman Klasik Sejak Zaman Dahulu.</p>
        <p style="font-size: 13px; margin-top: 5px; opacity: 0.8; font-family: 'Special Elite', cursive;">Teknologi Modern &times; Estetika Klasik</p>
    </footer>
</body>
</html>
