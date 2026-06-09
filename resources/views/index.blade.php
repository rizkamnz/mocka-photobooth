@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <div class="hero">
        <h1 style="font-size: 55px; line-height: 1.2;">Abadikan Senyuman Klasik Anda</h1>
        <p>Rasakan pengalaman berfoto dengan kamera interaktif berselimut filter vintage sepia, hitam putih, dan strip film bergaya abad ke-19.</p>
        <div style="margin-top: 20px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('booth') }}" class="start-btn"><i class="fa-solid fa-camera"></i> Mulai Virtual Booth</a>
            <a href="{{ route('booking.create') }}" class="start-btn" style="background: #5a4634;"><i class="fa-solid fa-calendar-days"></i> Sewa Booth Fisik</a>
        </div>
    </div>

    <!-- About Section -->
    <div class="about">
        <h2>Tentang Vintage Photobooth</h2>
        <hr>
        <p style="font-size: 20px; line-height: 1.6; text-align: justify; color: #5a4634;">
            Selamat datang di <strong>Vintage Photobooth</strong>, tempat di mana teknologi modern bersatu dengan estetika klasik. Kami menyediakan layanan photobooth virtual interaktif yang memungkinkan Anda mengambil gambar menggunakan webcam Anda dengan efek polaroid dan strip film vintage yang menawan secara gratis.
        </p>
        <p style="font-size: 20px; line-height: 1.6; text-align: justify; color: #5a4634; margin-top: 15px;">
            Selain photobooth virtual, kami juga melayani penyewaan alat photobooth fisik untuk memeriahkan acara Anda seperti Pernikahan, Hari Ulang Tahun, Acara Korporat, dan lainnya. Dilengkapi dengan cetakan foto polaroid instan dan berbagai pilihan dekorasi klasik.
        </p>
    </div>

    <!-- Pricing Section -->
    <div style="margin: 60px 0;">
        <h2 style="font-size: 36px; text-transform: uppercase;">Paket Sewa Photobooth Fisik</h2>
        <p style="font-size: 20px; color: #6b5644; margin-bottom: 40px;">Bawa keseruan studio foto vintage langsung ke lokasi pesta Anda!</p>
        
        <div class="pricing-container">
            <!-- Paket 1 -->
            <div class="pricing-card">
                <h3>Classic Polaroid</h3>
                <div class="price">Rp 350.000</div>
                <hr>
                <ul class="features-list">
                    <li><i class="fa-solid fa-clock"></i> Durasi Sewa 1 Jam</li>
                    <li><i class="fa-solid fa-print"></i> Cetakan Polaroid Unlimited</li>
                    <li><i class="fa-solid fa-user-tie"></i> 1 Operator Booth Ramah</li>
                    <li><i class="fa-solid fa-hat-wizard"></i> Properti Klasik Standar</li>
                    <li><i class="fa-solid fa-envelope"></i> Softcopy via Email</li>
                </ul>
                <a href="{{ route('booking.create', ['package' => 'Classic Polaroid']) }}" class="book-btn">Pilih Paket</a>
            </div>

            <!-- Paket 2 (Recommended) -->
            <div class="pricing-card recommended">
                <div class="badge">Terpopuler</div>
                <h3>Retro Film Strip</h3>
                <div class="price">Rp 500.000</div>
                <hr>
                <ul class="features-list">
                    <li><i class="fa-solid fa-clock"></i> Durasi Sewa 2 Jam</li>
                    <li><i class="fa-solid fa-print"></i> Cetakan Film Strip Unlimited</li>
                    <li><i class="fa-solid fa-user-tie"></i> 1 Operator & 1 Asisten</li>
                    <li><i class="fa-solid fa-hat-wizard"></i> Properti Vintage Premium</li>
                    <li><i class="fa-solid fa-cloud"></i> Akses Galeri Online (7 Hari)</li>
                </ul>
                <a href="{{ route('booking.create', ['package' => 'Retro Film Strip']) }}" class="book-btn" style="background: #8b6b4a;">Pilih Paket</a>
            </div>

            <!-- Paket 3 -->
            <div class="pricing-card">
                <h3>Grand Vintage</h3>
                <div class="price">Rp 850.000</div>
                <hr>
                <ul class="features-list">
                    <li><i class="fa-solid fa-clock"></i> Durasi Sewa 4 Jam</li>
                    <li><i class="fa-solid fa-print"></i> Cetak Custom Layout Unlimited</li>
                    <li><i class="fa-solid fa-user-tie"></i> 2 Operator Profesional</li>
                    <li><i class="fa-solid fa-image"></i> Mini Backdrop Vintage</li>
                    <li><i class="fa-solid fa-cloud-arrow-down"></i> Google Drive Softcopy</li>
                </ul>
                <a href="{{ route('booking.create', ['package' => 'Grand Vintage']) }}" class="book-btn">Pilih Paket</a>
            </div>
        </div>
    </div>

    <!-- Style khusus untuk Pricing Grid -->
    <style>
        .pricing-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .pricing-card {
            background: #fff8ef;
            border: 2px solid #d8c3a5;
            border-radius: 20px;
            padding: 30px;
            width: 320px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .pricing-card.recommended {
            border: 3px solid #8b6b4a;
            transform: scale(1.03);
            box-shadow: 0 8px 25px rgba(139,107,74,0.15);
        }
        .pricing-card.recommended:hover {
            transform: scale(1.03) translateY(-8px);
        }
        .pricing-card.recommended .badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: #8b6b4a;
            color: white;
            padding: 5px 15px;
            font-family: 'Special Elite', cursive;
            border-radius: 20px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .pricing-card h3 {
            font-size: 24px;
            color: #5a4634;
            margin-bottom: 10px;
        }
        .pricing-card .price {
            font-size: 28px;
            font-weight: bold;
            color: #8b6b4a;
            margin-bottom: 20px;
            font-family: 'Special Elite', cursive;
        }
        .features-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: left;
            flex-grow: 1;
        }
        .features-list li {
            margin-bottom: 12px;
            font-size: 18px;
            color: #5a4634;
        }
        .features-list li i {
            color: #8b6b4a;
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .book-btn {
            background: #5a4634;
            color: white;
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
            font-family: 'Special Elite', cursive;
            font-size: 16px;
            margin-top: 15px;
            transition: 0.3s;
            text-align: center;
            display: block;
        }
        .book-btn:hover {
            background: #3e3124;
            transform: translateY(-2px);
            text-decoration: none;
        }
    </style>
@endsection
