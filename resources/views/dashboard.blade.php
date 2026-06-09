@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="container" style="max-width: 1100px;">
    <h2>Dashboard Pengunjung</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 30px;">Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Di sini Anda dapat melihat status reservasi dan riwayat foto Anda.</p>
    <hr>

    <!-- Section 1: Reservasi Saya -->
    <div style="margin: 40px 0; text-align: left;">
        <h3 style="font-family: 'Special Elite', cursive; color: #5a4634; margin-bottom: 15px;"><i class="fa-solid fa-receipt"></i> Reservasi Sewa Saya</h3>
        
        @if($bookings->isEmpty())
            <div style="background: #fff8ef; border: 1px dashed #d8c3a5; padding: 25px; border-radius: 12px; text-align: center; color: #8a7155;">
                <p>Anda belum mengajukan reservasi sewa photobooth fisik.</p>
                <a href="{{ route('booking.create') }}" class="nav-btn" style="display: inline-block; margin-top: 15px;"><i class="fa-solid fa-calendar-plus"></i> Buat Reservasi Sekarang</a>
            </div>
        @else
            <div style="overflow-x: auto; background: white; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eae2d5;">
                <table class="vintage-table">
                    <thead>
                        <tr>
                            <th>No. Reservasi</th>
                            <th>Tanggal</th>
                            <th>Jenis Acara</th>
                            <th>Paket</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>#{{ $booking->id }}</td>
                                <td>{{ date('d F Y', strtotime($booking->event_date)) }}</td>
                                <td>{{ $booking->event_type }}</td>
                                <td>{{ $booking->package_name }}</td>
                                <td>
                                    @if($booking->status == 'pending')
                                        <span class="status-badge pending">Menunggu Konfirmasi</span>
                                    @elseif($booking->status == 'approved')
                                        <span class="status-badge approved">Disetujui Admin</span>
                                    @else
                                        <span class="status-badge cancelled">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <hr>

    <!-- Section 2: Galeri Foto Saya -->
    <div style="margin: 40px 0; text-align: left;">
        <h3 style="font-family: 'Special Elite', cursive; color: #5a4634; margin-bottom: 15px;"><i class="fa-solid fa-images"></i> Jepretan Kamera Saya</h3>
        
        @if($photos->isEmpty())
            <div style="background: #fff8ef; border: 1px dashed #d8c3a5; padding: 25px; border-radius: 12px; text-align: center; color: #8a7155;">
                <p>Anda belum memiliki jepretan foto tersimpan.</p>
                <a href="{{ route('booth') }}" class="nav-btn" style="display: inline-block; margin-top: 15px;"><i class="fa-solid fa-camera"></i> Pergi ke Kamera</a>
            </div>
        @else
            <div class="my-photos-grid">
                @foreach($photos as $photo)
                    <div class="my-photo-card">
                        <img src="{{ asset($photo->filepath) }}" alt="{{ $photo->title }}">
                        <div class="my-photo-details">
                            <h5>{{ $photo->title ?: 'Kenangan Manis' }}</h5>
                            <p style="font-size: 13px; color: #8a7155; margin-bottom: 10px;">{{ $photo->created_at->format('d M Y - H:i') }}</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 14px; color: #8b6b4a;"><i class="fa-solid fa-heart"></i> {{ $photo->likes }} Suka</span>
                                <form action="{{ route('gallery.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini secara permanen dari galeri dan server?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="photo-del-btn"><i class="fa-solid fa-trash-can"></i> Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    /* Table Styling */
    .vintage-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-weight: bold;
    }
    
    .vintage-table th {
        background: #fff8ef;
        border-bottom: 2px solid #d8c3a5;
        padding: 15px;
        color: #5a4634;
        font-family: 'Special Elite', cursive;
        font-size: 16px;
    }
    
    .vintage-table td {
        padding: 15px;
        border-bottom: 1px solid #eae2d5;
        color: #5a4634;
    }
    
    .vintage-table tr:hover {
        background: #faf6ee;
    }

    /* Badges */
    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 14px;
        font-family: 'Special Elite', cursive;
        display: inline-block;
    }
    .status-badge.pending {
        background: #fdf3e7;
        color: #b76e1f;
        border: 1px solid #b76e1f;
    }
    .status-badge.approved {
        background: #f0f7f2;
        color: #8b6b4a;
        border: 1px solid #8b6b4a;
    }
    .status-badge.cancelled {
        background: #fdf3f2;
        color: #a34e36;
        border: 1px solid #a34e36;
    }

    /* Photos Grid */
    .my-photos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .my-photo-card {
        background: white;
        border: 1px solid #eae2d5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        transition: 0.3s;
    }
    .my-photo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }
    .my-photo-card img {
        width: 100%;
        height: auto;
        border: none;
        border-radius: 0;
        margin: 0;
        box-shadow: none;
    }
    .my-photo-details {
        padding: 15px;
    }
    .my-photo-details h5 {
        font-family: 'Special Elite', cursive;
        font-size: 16px;
        color: #5a4634;
        margin-bottom: 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .photo-del-btn {
        background: none;
        border: none;
        color: #a34e36;
        cursor: pointer;
        font-family: 'Special Elite', cursive;
        font-size: 13px;
        padding: 0;
    }
    .photo-del-btn:hover {
        text-decoration: underline;
    }
</style>
@endsection
