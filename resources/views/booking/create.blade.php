@extends('layouts.app')

@section('title', 'Sewa Photobooth')

@section('content')
<div class="container" style="max-width: 700px;">
    <h2>Reservasi Sewa Photobooth</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 25px;">Isi formulir di bawah ini untuk memesan unit photobooth fisik di acara spesial Anda.</p>
    <hr>

    <form action="{{ route('booking.store') }}" method="POST" style="text-align: left; margin-top: 20px;">
        @csrf
        
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <p style="margin-bottom: 5px;"><i class="fa-solid fa-triangle-exclamation"></i> Mohon perbaiki kesalahan berikut:</p>
                <ul style="padding-left: 20px; font-size: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-group">
            <label for="customer_name"><i class="fa-solid fa-user"></i> Nama Lengkap:</label>
            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', Auth::check() ? Auth::user()->name : '') }}" required placeholder="Nama Anda...">
        </div>

        <div class="form-group">
            <label for="customer_email"><i class="fa-solid fa-envelope"></i> Alamat Email:</label>
            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', Auth::check() ? Auth::user()->email : '') }}" required placeholder="Email Anda...">
        </div>

        <div class="form-group-row">
            <div class="form-group col">
                <label for="event_date"><i class="fa-solid fa-calendar-days"></i> Tanggal Acara:</label>
                <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}" required min="{{ date('Y-m-d') }}">
            </div>
            
            <div class="form-group col">
                <label for="event_type"><i class="fa-solid fa-glass-cheers"></i> Jenis Acara:</label>
                <select id="event_type" name="event_type" required>
                    <option value="" disabled selected>-- Pilih Acara --</option>
                    <option value="Wedding" {{ old('event_type') == 'Wedding' ? 'selected' : '' }}>Pernikahan (Wedding)</option>
                    <option value="Birthday" {{ old('event_type') == 'Birthday' ? 'selected' : '' }}>Hari Ulang Tahun</option>
                    <option value="Corporate" {{ old('event_type') == 'Corporate' ? 'selected' : '' }}>Acara Kantor / Korporat</option>
                    <option value="Wisuda" {{ old('event_type') == 'Wisuda' ? 'selected' : '' }}>Wisuda / Kelulusan</option>
                    <option value="Gathering" {{ old('event_type') == 'Gathering' ? 'selected' : '' }}>Gathering Sosial</option>
                    <option value="Lainnya" {{ old('event_type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="package_name"><i class="fa-solid fa-box-open"></i> Pilihan Paket Sewa:</label>
            <select id="package_name" name="package_name" required>
                <option value="" disabled selected>-- Pilih Paket --</option>
                <option value="Classic Polaroid" {{ old('package_name', request('package')) == 'Classic Polaroid' ? 'selected' : '' }}>Classic Polaroid - Rp 350.000</option>
                <option value="Retro Film Strip" {{ old('package_name', request('package')) == 'Retro Film Strip' ? 'selected' : '' }}>Retro Film Strip - Rp 500.000 (Terpopuler)</option>
                <option value="Grand Vintage" {{ old('package_name', request('package')) == 'Grand Vintage' ? 'selected' : '' }}>Grand Vintage - Rp 850.000</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes"><i class="fa-solid fa-comment-dots"></i> Catatan Khusus (Lokasi, Tema Dekorasi, Jam Mulai):</label>
            <textarea id="notes" name="notes" placeholder="Tuliskan detail lokasi acara, jam operasional booth yang diinginkan, atau permintaan khusus dekorasi backdrop..." rows="4">{{ old('notes') }}</textarea>
        </div>

        <div style="text-align: center; margin-top: 25px;">
            <button type="submit" class="action-btn" style="width: 100%; max-width: 300px;"><i class="fa-solid fa-paper-plane"></i> Ajukan Reservasi</button>
        </div>
    </form>
</div>

<style>
    .form-group {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }
    
    .form-group label {
        font-family: 'Special Elite', cursive;
        font-size: 16px;
        color: #5a4634;
        margin-bottom: 8px;
    }
    
    .form-group input, 
    .form-group select,
    .form-group textarea {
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
        transition: 0.3s;
    }

    .form-group input:focus, 
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #8b6b4a;
        background: #fff;
        outline: none;
        box-shadow: 0 0 8px rgba(139,107,74,0.15);
    }
    
    .form-group textarea {
        resize: vertical;
    }
    
    .form-group-row {
        display: flex;
        gap: 20px;
    }
    
    .form-group-row .col {
        flex: 1;
    }

    @media(max-width: 600px) {
        .form-group-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>
@endsection
