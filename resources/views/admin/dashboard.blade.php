@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container" style="max-width: 1150px;">
    <h2>Dashboard Administrasi</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 30px;">Halaman pengelolaan pesanan, foto galeri, dan data pengguna sistem.</p>
    <hr>

    <!-- Statistik Ringkas -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fa-solid fa-calendar-check icon"></i>
            <div>
                <div class="num">{{ $bookingsCount }}</div>
                <div class="label">Total Reservasi</div>
            </div>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-images icon"></i>
            <div>
                <div class="num">{{ $photosCount }}</div>
                <div class="label">Foto Diunggah</div>
            </div>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-users icon"></i>
            <div>
                <div class="num">{{ $usersCount }}</div>
                <div class="label">Pengguna Terdaftar</div>
            </div>
        </div>
    </div>

    <!-- Pilihan Tab Menu -->
    <div class="tab-container" style="margin-top: 40px;">
        <button class="tab-btn active" onclick="openTab(event, 'bookings-tab')"><i class="fa-solid fa-receipt"></i> Reservasi</button>
        <button class="tab-btn" onclick="openTab(event, 'photos-tab')"><i class="fa-solid fa-image"></i> Kelola Galeri</button>
        <button class="tab-btn" onclick="openTab(event, 'users-tab')"><i class="fa-solid fa-users"></i> Pengguna</button>
    </div>

    <!-- TAB 1: RESERVASI -->
    <div id="bookings-tab" class="tab-content" style="display: block;">
        <h3 style="font-family: 'Special Elite', cursive; color: #5a4634; margin: 25px 0 15px;"><i class="fa-solid fa-receipt"></i> Daftar Reservasi Layanan</h3>
        @if($bookings->isEmpty())
            <p style="text-align: center; color: #8a7155; font-style: italic; padding: 30px;">Belum ada pesanan masuk.</p>
        @else
            <div style="overflow-x: auto; background: white; border-radius: 12px; border: 1px solid #eae2d5;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Detail Acara</th>
                            <th>Paket</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>#{{ $booking->id }}</td>
                                <td>
                                    <strong>{{ $booking->customer_name }}</strong><br>
                                    <span style="font-size: 13px; color: #8a7155;">{{ $booking->customer_email }}</span>
                                </td>
                                <td>{{ date('d M Y', strtotime($booking->event_date)) }}</td>
                                <td>
                                    <strong>{{ $booking->event_type }}</strong><br>
                                    <span style="font-size: 13px; color: #8a7155;">{{ Str::limit($booking->notes, 40) }}</span>
                                </td>
                                <td>{{ $booking->package_name }}</td>
                                <td>
                                    @if($booking->status == 'pending')
                                        <span class="status-badge pending">Pending</span>
                                    @elseif($booking->status == 'approved')
                                        <span class="status-badge approved">Disetujui</span>
                                    @else
                                        <span class="status-badge cancelled">Batal</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        @if($booking->status !== 'approved')
                                            <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" style="margin:0;">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="action-btn-mini approve" title="Setujui"><i class="fa-solid fa-check"></i></button>
                                            </form>
                                        @endif
                                        @if($booking->status !== 'cancelled')
                                            <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" style="margin:0;">
                                                @csrf
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="action-btn-mini cancel" title="Batalkan"><i class="fa-solid fa-xmark"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- TAB 2: KELOLA FOTO -->
    <div id="photos-tab" class="tab-content" style="display: none;">
        <h3 style="font-family: 'Special Elite', cursive; color: #5a4634; margin: 25px 0 15px;"><i class="fa-solid fa-image"></i> Kelola Foto Galeri Publik</h3>
        @if($photos->isEmpty())
            <p style="text-align: center; color: #8a7155; font-style: italic; padding: 30px;">Belum ada foto yang diunggah.</p>
        @else
            <div class="admin-photos-grid">
                @foreach($photos as $photo)
                    <div class="admin-photo-card">
                        <img src="{{ asset($photo->filepath) }}" alt="{{ $photo->title }}">
                        <div class="meta-info">
                            <strong>{{ Str::limit($photo->title, 25) }}</strong>
                            <p style="font-size: 13px; color: #8a7155;">Oleh: {{ $photo->user ? $photo->user->name : 'Anonim' }}</p>
                            <p style="font-size: 13px; color: #8a7155;">{{ $photo->likes }} Suka | Filter: {{ $photo->filter_type }}</p>
                            
                            <form action="{{ route('gallery.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini secara permanen dari galeri?');" style="margin-top: 8px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn-mini cancel" style="width: 100%; border-radius: 6px; padding: 5px; height: auto;"><i class="fa-solid fa-trash"></i> Hapus Foto</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- TAB 3: PENGGUNA -->
    <div id="users-tab" class="tab-content" style="display: none;">
        <h3 style="font-family: 'Special Elite', cursive; color: #5a4634; margin: 25px 0 15px;"><i class="fa-solid fa-users"></i> Daftar Pengguna Sistem</h3>
        <div style="overflow-x: auto; background: white; border-radius: 12px; border: 1px solid #eae2d5;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pengguna</th>
                        <th>Alamat Email</th>
                        <th>Hak Akses (Role)</th>
                        <th>Terdaftar Sejak</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role-badge {{ $user->role === 'admin' ? 'admin' : 'user' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y - H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Stats grid styling */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
        text-align: left;
    }
    
    .stat-card {
        background: #fff8ef;
        border: 2px solid #d8c3a5;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .stat-card .icon {
        font-size: 45px;
        color: #8b6b4a;
    }
    .stat-card .num {
        font-size: 32px;
        font-weight: bold;
        font-family: 'Special Elite', cursive;
        color: #5a4634;
        line-height: 1;
    }
    .stat-card .label {
        font-size: 16px;
        color: #8a7155;
        font-weight: bold;
    }

    /* Tab styles */
    .tab-container {
        display: flex;
        border-bottom: 2px solid #d8c3a5;
        gap: 10px;
    }
    .tab-btn {
        background: #fff8ef;
        border: 2px solid #d8c3a5;
        border-bottom: none;
        border-radius: 12px 12px 0 0;
        padding: 10px 20px;
        font-family: 'Special Elite', cursive;
        font-size: 16px;
        color: #8a7155;
        cursor: pointer;
        transition: 0.3s;
    }
    .tab-btn.active, .tab-btn:hover {
        background: #8b6b4a;
        color: white;
        border-color: #8b6b4a;
    }
    
    /* Tables for Admin */
    .admin-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-weight: bold;
    }
    .admin-table th {
        background: #fff8ef;
        border-bottom: 2px solid #d8c3a5;
        padding: 12px;
        color: #5a4634;
        font-family: 'Special Elite', cursive;
        font-size: 15px;
    }
    .admin-table td {
        padding: 12px;
        border-bottom: 1px solid #eae2d5;
        color: #5a4634;
        vertical-align: middle;
    }
    .admin-table tr:hover {
        background: #faf6ee;
    }

    /* Badges */
    .status-badge {
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 12px;
        font-family: 'Special Elite', cursive;
    }
    .status-badge.pending { background: #fdf3e7; color: #b76e1f; border: 1px solid #b76e1f; }
    .status-badge.approved { background: #f0f7f2; color: #8b6b4a; border: 1px solid #8b6b4a; }
    .status-badge.cancelled { background: #fdf3f2; color: #a34e36; border: 1px solid #a34e36; }

    .role-badge {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-family: 'Special Elite', cursive;
    }
    .role-badge.admin { background: #fdf3f2; color: #a34e36; border: 1px solid #a34e36; }
    .role-badge.user { background: #fff8ef; color: #8b6b4a; border: 1px solid #d8c3a5; }

    /* Action Buttons */
    .action-btn-mini {
        background: #8b6b4a;
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: 0.3s;
    }
    .action-btn-mini:hover {
        transform: scale(1.1);
    }
    .action-btn-mini.approve { background: #8b6b4a; }
    .action-btn-mini.approve:hover { background: #6d5238; }
    .action-btn-mini.cancel { background: #a34e36; }
    .action-btn-mini.cancel:hover { background: #853f2b; }

    /* Admin photos grid */
    .admin-photos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
    }
    .admin-photo-card {
        background: white;
        border: 1px solid #eae2d5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }
    .admin-photo-card img {
        width: 100%;
        height: auto;
        border: none;
        border-radius: 0;
        margin: 0;
        box-shadow: none;
    }
    .admin-photo-card .meta-info {
        padding: 12px;
        text-align: left;
    }
</style>

<script>
function openTab(evt, tabName) {
    const tabContents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < tabContents.length; i++) {
        tabContents[i].style.display = "none";
    }

    const tabButtons = document.getElementsByClassName("tab-btn");
    for (let i = 0; i < tabButtons.length; i++) {
        tabButtons[i].classList.remove("active");
    }

    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.classList.add("active");
}
</script>
@endsection
